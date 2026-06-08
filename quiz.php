<?php
/**
 * EduBengal - Dynamic Quiz System with Automatic YouTube Search
 * (Database + API + HTML + JS + YouTube Automation)
 */

// ==========================================
// ১. ডেটাবেজ কানেকশন এবং ব্যাকএন্ড API লজিক
// ==========================================
$host = "localhost";
$user = "root";       // আপনার ডাটাবেজ ইউজারনেম
$pass = "";           // আপনার ডাটাবেজ পাসওয়ার্ড
$dbname = "edubengal_db"; // আপনার ডাটাবেজ নাম

$conn = new mysqli($host, $user, $pass, $dbname);
$conn->set_charset("utf8mb4"); // বাংলা ফন্ট সাপোর্টের জন্য

if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}

// জাভাস্ক্রিপ্ট যখন ড্রপডাউন চেঞ্জ করবে, তখন এই রিকোয়েস্টটি রান হবে
if (isset($_GET['action']) && $_GET['action'] == 'fetch_questions') {
    header("Content-Type: application/json");
    
    $class = isset($_GET['class']) ? $conn->real_escape_string(trim($_GET['class'])) : '';
    $subject = isset($_GET['subject']) ? $conn->real_escape_string(trim($_GET['subject'])) : '';

    if (empty($class) || empty($subject)) {
        echo json_encode(["error" => "শ্রেণী এবং বিষয় নির্বাচন করা আবশ্যক!"]);
        exit;
    }

    $sql = "SELECT question, option_0, option_1, option_2, option_3, correct_index 
            FROM quiz_questions WHERE class_name = ? AND subject_name = ?";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $class, $subject);
    $stmt->execute();
    $result = $stmt->get_result();

    $questions = [];
    while ($row = $result->fetch_assoc()) {
        $questions[] = [
            "q" => $row['question'],
            "options" => [$row['option_0'], $row['option_1'], $row['option_2'], $row['option_3']],
            "correct" => (int)$row['correct_index']
        ];
    }

    echo json_encode($questions, JSON_UNESCAPED_UNICODE);
    $stmt->close();
    $conn->close();
    exit;
}
?>

<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduBengal - Instant MCQ Quiz & Video Lessons</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    
    <style>
        .cursor-pointer { cursor: pointer; }
        .quiz-option { transition: all 0.2s ease; }
        .quiz-option:hover { background-color: #f8f9fa; border-color: #0d6efd !important; }
        .quiz-option.selected { background-color: #e8f0fe; border-color: #1a73e8 !important; font-weight: bold; }
        .correct-answer { background-color: #d1e7dd !important; border-color: #a3cfbb !important; color: #0f5132; }
        .wrong-answer { background-color: #f8d7da !important; border-color: #f5c2c7 !important; color: #842029; }
        .youtube-btn { background-color: #ff0000; color: white; border: none; }
        .youtube-btn:hover { background-color: #cc0000; color: white; }
    </style>
</head>
<body class="bg-light">

<div id="quizApp" class="container py-5">
    <div class="text-center mb-5">
        <h1 class="fw-bold text-primary">EduBengal Quiz & Learning Hub</h1>
        <p class="text-muted">শ্রেণী, বিষয় ও অধ্যায় সিলেক্ট করলেই অটোমেটিক ইউটিউব ক্লাস লোড হবে এবং নিচে কুইজ চলে আসবে!</p>
    </div>
    
    <div class="p-4 bg-white rounded shadow-sm mb-5">
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label fw-bold">১. শ্রেণী নির্বাচন করুন:</label>
                <select id="classSelect" class="form-select">
                    <option value="">-- শ্রেণী সিলেক্ট করুন --</option>
                    <option value="class8">Class 8</option>
                    <option value="class9">Class 9</option>
                    <option value="class10">Class 10</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold">২. বিষয় নির্বাচন করুন:</label>
                <select id="subjectSelect" class="form-select" disabled>
                    <option value="">-- বিষয় সিলেক্ট করুন --</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold">৩. অধ্যায় নির্বাচন করুন:</label>
                <select id="chapterSelect" class="form-select" disabled>
                    <option value="">-- অধ্যায় সিলেক্ট করুন --</option>
                </select>
            </div>
        </div>

        <div id="ytAlert" class="mt-4 p-3 border rounded bg-light d-none align-items-center justify-content-between">
            <div>
                <i class="bi bi-youtube text-danger fs-4 me-2 align-middle"></i>
                <span id="ytSearchText" class="fw-bold text-secondary"></span> এর ক্লাস ভিডিও নতুন ট্যাবে খোঁজা হচ্ছে...
            </div>
            <button id="manualYtBtn" class="btn youtube-btn btn-sm rounded-pill px-3">
                <i class="bi bi-search me-1"></i> আবার খুঁজুন
            </button>
        </div>
    </div>

    <div id="quizQuestionsContainer"></div>

    <div class="text-center">
        <button id="submitQuiz" class="btn btn-primary btn-lg px-5 rounded-pill mt-3 shadow" style="display: none;">
            <i class="bi bi-check-circle me-2"></i>Submit Quiz
        </button>
    </div>

    <div id="quizResult"></div>
</div>

<script>
(function () {
    'use strict';

    const quizApp = document.getElementById('quizApp');
    if (!quizApp) return;

    const submitBtn = document.getElementById('submitQuiz');
    const resultEl = document.getElementById('quizResult');
    const classSelect = document.getElementById('classSelect');
    const subjectSelect = document.getElementById('subjectSelect');
    const chapterSelect = document.getElementById('chapterSelect');
    const questionsContainer = document.getElementById('quizQuestionsContainer');
    
    const ytAlert = document.getElementById('ytAlert');
    const ytSearchText = document.getElementById('ytSearchText');
    const manualYtBtn = document.getElementById('manualYtBtn');

    // কোন ক্লাসে কী সাবজেক্ট আছে তার ম্যাপিং
    const subjectsByClass = {
        "class8": ["math", "science"],
        "class9": ["math", "english"],
        "class10": ["math", "physics"]
    };

    // কোন সাবজেক্টে কী কী অধ্যায় আছে তার ডাইনামিক ম্যাপিং
    const chaptersBySubject = {
        "class8": {
            "math": ["অধ্যায় ১: প্যাটার্ন", "অধ্যায় ২: মুনাফা", "অধ্যায় ৩: পরিমাপ"],
            "science": ["অধ্যায় ১: প্রাণীজগতের শ্রেণীবিন্যাস", "অধ্যায় ২: জীবের বৃদ্ধি ও বংশগতি"]
        },
        "class9": {
            "math": ["অধ্যায় ১: প্রাত্যহিক জীবনে সেট", "অধ্যায় ২: অনুক্রম ও ধারা"],
            "english": ["Chapter 1: Opinion Matters", "Chapter 2: Nature's Poetry"]
        },
        "class10": {
            "math": ["অধ্যায় ৩: বীজগণিতীয় রাশি", "অধ্যায় ৯: ত্রিকোণমিতি"],
            "physics": ["অধ্যায় ১: ভৌত রাশি ও পরিমাপ", "অধ্যায় ২: গতি"]
        }
    };

    let globalSearchQuery = "";

    submitBtn.addEventListener('click', handleSubmit);

    // ১. শ্রেণী পরিবর্তন হলে সাবজেক্ট লোড করা
    classSelect.addEventListener('change', function() {
        const selectedClass = this.value;
        subjectSelect.innerHTML = '<option value="">-- বিষয় সিলেক্ট করুন --</option>';
        chapterSelect.innerHTML = '<option value="">-- অধ্যায় সিলেক্ট করুন --</option>';
        subjectSelect.disabled = true;
        chapterSelect.disabled = true;
        resetQuizUI();

        if (selectedClass && subjectsByClass[selectedClass]) {
            subjectSelect.disabled = false;
            subjectsByClass[selectedClass].forEach(subj => {
                const option = document.createElement('option');
                option.value = subj;
                option.textContent = subj.toUpperCase();
                subjectSelect.appendChild(option);
            });
        }
    });

    // ২. বিষয় পরিবর্তন হলে অধ্যায় ড্রপডাউন একটিভ ও লোড করা
    subjectSelect.addEventListener('change', function() {
        const selectedClass = classSelect.value;
        const selectedSubject = this.value;
        chapterSelect.innerHTML = '<option value="">-- অধ্যায় সিলেক্ট করুন --</option>';
        chapterSelect.disabled = true;
        resetQuizUI();

        if (selectedClass && selectedSubject && chaptersBySubject[selectedClass][selectedSubject]) {
            chapterSelect.disabled = false;
            chaptersBySubject[selectedClass][selectedSubject].forEach(chapter => {
                const option = document.createElement('option');
                option.value = chapter;
                option.textContent = chapter;
                chapterSelect.appendChild(option);
            });
        }
    });

    // ৩. অধ্যায় পরিবর্তন করলেই ম্যাজিক! অটোমেটিক ইউটিউব সার্চ ওপেন হবে এবং কুইজ লোড হবে
    chapterSelect.addEventListener('change', function() {
        const selectedClass = classSelect.value;
        const selectedSubject = subjectSelect.value;
        const selectedChapter = this.value;
        resetQuizUI();

        if (selectedClass && selectedSubject && selectedChapter) {
            
            // --- ইউটিউব অটোমেটিক সার্চ ইন্টিগ্রেশন ---
            // মানুষের পড়ার উপযোগী সুন্দর কিওয়ার্ড তৈরি (যেমন: Class 9 Math অধ্যায় ১: প্রাত্যহিক জীবনে সেট)
            let classNameReadable = selectedClass.replace('class', 'Class ');
            globalSearchQuery = `${classNameReadable} ${selectedSubject.toUpperCase()} ${selectedChapter}`;
            
            // ভিজ্যুয়াল অ্যালার্ট আপডেট করা
            ytSearchText.innerText = globalSearchQuery;
            ytAlert.classList.remove('d-none');
            ytAlert.classList.add('d-flex');

            // অটোমেটিক নতুন ট্যাবে ইউটিউব সার্চ রেজাল্ট ওপেন করা
            let youtubeUrl = `https://www.youtube.com/results?search_query=${encodeURIComponent(globalSearchQuery)}`;
            window.open(youtubeUrl, '_blank');


            // --- কুইজ লোড করা (PHP API থেকে) ---
            fetch(`quiz.php?action=fetch_questions&class=${selectedClass}&subject=${selectedSubject}`)
                .then(response => {
                    if (!response.ok) throw new Error('Network error');
                    return response.json();
                })
                .then(data => {
                    if(data.error) {
                        questionsContainer.innerHTML = `<p class="text-danger text-center">${data.error}</p>`;
                    } else {
                        renderQuestions(data);
                    }
                })
                .catch(err => {
                    console.error(err);
                    questionsContainer.innerHTML = '<p class="text-danger text-center">প্রশ্ন লোড করতে সমস্যা হয়েছে! আবার চেষ্টা করুন।</p>';
                });
        }
    });

    // ম্যানুয়াল সার্চ বাটন ক্লিক হ্যান্ডলার (যদি ব্রাউজার অটো-পপআপ ব্লক করে দেয়)
    manualYtBtn.addEventListener('click', function() {
        if(globalSearchQuery) {
            let youtubeUrl = `https://www.youtube.com/results?search_query=${encodeURIComponent(globalSearchQuery)}`;
            window.open(youtubeUrl, '_blank');
        }
    });

    // ৪. অপশন সিলেক্ট করার লজিক (Event Delegation)
    quizApp.addEventListener('click', function (e) {
        const option = e.target.closest('.quiz-option');
        if (!option) return;

        const questionBlock = option.closest('.quiz-question');
        if (questionBlock.classList.contains('correct') || questionBlock.classList.contains('incorrect')) {
            return;
        }

        questionBlock.querySelectorAll('.quiz-option').forEach((o) => o.classList.remove('selected'));
        option.classList.add('selected');
        option.querySelector('input[type="radio"]').checked = true;
    });

    // ৫. স্ক্রিনে প্রশ্ন সাজানোর ফাংশন
    function renderQuestions(questions) {
        questionsContainer.innerHTML = '';

        if (!questions || questions.length === 0) {
            questionsContainer.innerHTML = '<p class="text-warning text-center fw-bold fs-5">⚠️ এই বিষয়ের কোনো প্রশ্ন এখনো ডাটাবেজে যুক্ত করা হয়নি!</p>';
            submitBtn.style.display = 'none';
            return;
        }

        questions.forEach((q, qIdx) => {
            let optionsHTML = q.options.map((opt, oIdx) => `
                <div class="quiz-option p-3 mb-2 border rounded cursor-pointer d-flex align-items-center bg-white">
                    <input type="radio" name="question-${qIdx}" value="${oIdx}" class="form-check-input me-3" style="display:none;">
                    <span>${opt}</span>
                </div>
            `).join('');

            questionsContainer.innerHTML += `
                <div class="quiz-question card p-4 mb-4 shadow-sm border-0" data-correct="${q.correct}">
                    <h5 class="fw-bold mb-3">${qIdx + 1}. ${q.q}</h5>
                    <div class="quiz-options-list">
                        ${optionsHTML}
                    </div>
                </div>
            `;
        });

        submitBtn.style.display = 'inline-block';
    }

    function resetQuizUI() {
        questionsContainer.innerHTML = '';
        resultEl.innerHTML = '';
        resultEl.className = '';
        ytAlert.classList.remove('d-flex');
        ytAlert.classList.add('d-none');
        submitBtn.disabled = false;
        submitBtn.style.display = 'none';
        submitBtn.innerHTML = '<i class="bi bi-check-circle me-2"></i>Submit Quiz';
    }

    // ৬. সাবমিট ভ্যালিডেশন এবং স্কোর ক্যালকুলেশন
    function handleSubmit() {
        const questions = document.querySelectorAll('.quiz-question');
        let score = 0;
        let answered = 0;

        questions.forEach((qBlock) => {
            const correctIndex = parseInt(qBlock.dataset.correct, 10);
            const selected = qBlock.querySelector('input[type="ready"]:checked');
            // ব্যাকএন্ড ডাইনামিক সিলেক্টরের রেডিও ফিল্টারিং
            const hasChecked = qBlock.querySelector('input[type="radio"]:checked');
            const options = qBlock.querySelectorAll('.quiz-option');

            options.forEach((opt, idx) => {
                opt.classList.remove('correct-answer', 'wrong-answer', 'selected');
                if (idx === correctIndex) {
                    opt.classList.add('correct-answer');
                }
            });

            qBlock.classList.remove('correct', 'incorrect');

            if (hasChecked) {
                answered++;
                const selectedIndex = parseInt(hasChecked.value, 10);

                if (selectedIndex === correctIndex) {
                    score++;
                    qBlock.classList.add('correct');
                } else {
                    qBlock.classList.add('incorrect');
                    options[selectedIndex].classList.add('wrong-answer');
                }
            } else {
                qBlock.classList.add('incorrect');
            }
        });

        if (answered === 0) {
            alert('অনুগ্রহ করে কমপক্ষে একটি প্রশ্নের উত্তর দিন!');
            return;
        }

        const total = questions.length;
        const percentage = Math.round((score / total) * 100);
        showResult(score, total, percentage);

        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="bi bi-check-circle me-2"></i>Submitted';
    }

    // ৭. রেজাল্ট কার্ড জেনারেটর
    function showResult(score, total, percentage) {
        let badgeClass = 'bg-danger';
        let badgeIcon = 'bi-emoji-frown';
        let badgeText = 'Keep Practicing!';

        if (percentage >= 80) {
            badgeClass = 'bg-success';
            badgeIcon = 'bi-trophy-fill';
            badgeText = 'Excellent! Science Fair Ready!';
        } else if (percentage >= 60) {
            badgeClass = 'bg-primary';
            badgeIcon = 'bi-star-fill';
            badgeText = 'Good Job!';
        } else if (percentage >= 40) {
            badgeClass = 'bg-warning text-dark';
            badgeIcon = 'bi-lightning-fill';
            badgeText = 'Not Bad — Keep Learning!';
        }

        resultEl.className = 'quiz-result-badge mt-5 text-center p-4 bg-white rounded shadow-sm';
        resultEl.innerHTML =
            '<div class="mb-3 d-inline-block p-4 rounded-circle text-white fw-bold fs-3 ' + badgeClass + '" style="width:100px; height:100px; display:flex; align-items:center; justify-content:center; margin:0 auto;">' + score + '/' + total + '</div>' +
            '<h3 class="fw-bold mt-3 mb-2"><i class="bi ' + badgeIcon + ' me-2"></i>' + badgeText + '</h3>' +
            '<p class="text-muted mb-3">You scored <strong>' + percentage + '%</strong></p>' +
            '<div class="progress mx-auto mb-4" style="max-width:300px;height:10px;">' +
            '<div class="progress-bar ' + badgeClass + '" style="width:' + percentage + '%"></div></div>' +
            '<button class="btn btn-outline-success rounded-pill px-4 shadow-sm" onclick="window.scrollTo({top:0, behavior:\'smooth\'}); setTimeout(()=>location.reload(), 500);">' +
            '<i class="bi bi-arrow-repeat me-2"></i>Try Again</button>';

        resultEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }
})();
</script>
</body>
</html>