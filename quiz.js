// ১. কুইজের সব প্রশ্ন এখানে ক্লাস এবং সাবজেক্ট অনুযায়ী সাজানো থাকবে (Data Database)
const quizData = {
    "class8": {
        "math": [
            { q: "Class 8 Math: প্যাটার্নের পরবর্তী সংখ্যাটি কত? ১, ৪, ৯, ১৬, ...?", options: ["20", "25", "30", "35"], correct: 1 },
            { q: "লাভ-ক্ষতি কিসের ওপর নির্ভর করে হিসাব করা হয়?", options: ["বিক্রয়মূল্য", "বাজারমূল্য", "ক্রয়মূল্য", "ছাড়"], correct: 2 }
        ],
        "science": [
            { q: "কোষের পাওয়ার হাউস (Powerhouse) কাকে বলা হয়?", options: ["নিউক্লিয়াস", "সাইটোপ্লাজম", "মাইটোকন্ড্রিয়া", "লাইসোজোম"], correct: 2 },
            { q: "পরমাণুর কেন্দ্রে কী কী থাকে?", options: ["ইলেক্ট্রন ও প্রোটন", "প্রোটন ও নিউট্রন", "শুধু ইলেক্ট্রন", "শুধু নিউট্রন"], correct: 1 }
        ]
    },
    "class9": {
        "math": [
            { q: "Class 9 Math: log2(8) এর মান কত?", options: ["2", "3", "4", "8"], correct: 1 },
            { q: "সমকোণী ত্রিভুজের অতিভুজ স্কয়ার = কী?", options: ["ভূমি + লম্ব", "ভূমি² + লম্ব²", "ভূমি × লম্ব", "ভূমি - লম্ব"], correct: 1 }
        ],
        "english": [
            { q: "Identify the noun form of 'Beautiful'.", options: ["Beautifully", "Beautify", "Beauty", "Beauteous"], correct: 2 }
        ]
    },
    "class10": {
        "math": [
            { q: "Class 10 Math: sin²θ + cos²θ = কত?", options: ["0", "1", "-1", "2"], correct: 1 }
        ],
        "physics": [
            { q: "বলের আন্তর্জাতিক একক (SI Unit) কী?", options: ["Joule", "Pascal", "Watt", "Newton"], correct: 3 }
        ]
    }
};

// সাবজেক্টের লিস্ট (কোন ক্লাসে কী কী সাবজেক্ট আছে তা অটোমেটিক লোড করার জন্য)
const subjectsByClass = {
    "class8": ["math", "science"],
    "class9": ["math", "english"],
    "class10": ["math", "physics"]
};

// DOM Elements
const classSelect = document.getElementById('class-select');
const subjectSelect = document.getElementById('subject-select');
const startBtn = document.getElementById('start-btn');
const quizBox = document.getElementById('quiz-box');
const questionText = document.getElementById('question-text');
const optionsContainer = document.getElementById('options-container');
const nextBtn = document.getElementById('next-btn');
const resultBox = document.getElementById('result-box');
const scoreText = document.getElementById('score-text');

// গ্লোবাল ভেরিয়েবলসমূহ
let currentQuestions = [];
let currentQuestionIndex = 0;
let score = 0;

// ২. ক্লাস সিলেক্ট করলে অটোমেটিক সাবজেক্ট ড্রপডাউন আপডেট হবে
classSelect.addEventListener('change', function() {
    const selectedClass = this.value;
    subjectSelect.innerHTML = '<option value="">Select Subject</option>'; // রিসেট
    startBtn.disabled = true;
    
    if (selectedClass && subjectsByClass[selectedClass]) {
        subjectSelect.disabled = false;
        subjectsByClass[selectedClass].forEach(subj => {
            const option = document.createElement('option');
            option.value = subj;
            option.textContent = subj.toUpperCase();
            subjectSelect.appendChild(option);
        });
    } else {
        subjectSelect.disabled = true;
    }
});

// সাবজেক্ট সিলেক্ট করলে স্টার্ট বাটন অ্যাক্টিভ হবে
subjectSelect.addEventListener('change', function() {
    startBtn.disabled = this.value === "";
});

// ৩. কুইজ শুরু করার লজিক
startBtn.addEventListener('click', () => {
    const className = classSelect.value;
    const subjectName = subjectSelect.value;
    
    // সিলেক্টেড ক্লাস ও সাবজেক্টের প্রশ্নগুলো সেট করা
    currentQuestions = quizData[className][subjectName];
    currentQuestionIndex = 0;
    score = 0;
    
    document.querySelector('.selection-box').style.display = 'none'; // সিলেকশন বক্স হাইড করা
    quizBox.style.display = 'block'; // কুইজ বক্স দেখানো
    
    showQuestion();
});

// ৪. প্রশ্ন স্ক্রিনে দেখানোর ফাংশন
function showQuestion() {
    resetState();
    let currentQuestion = currentQuestions[currentQuestionIndex];
    questionText.innerText = `${currentQuestionIndex + 1}. ${currentQuestion.q}`;
    
    currentQuestion.options.forEach((option, index) => {
        const button = document.createElement('button');
        button.innerText = option;
        button.classList.add('option-btn');
        // বাটনের সাথে ইনডেক্স সেট করা যাতে চেক করা যায় সঠিক কি না
        button.dataset.index = index; 
        button.addEventListener('click', selectAnswer);
        optionsContainer.appendChild(button);
    });
}

function resetState() {
    nextBtn.style.display = 'none';
    optionsContainer.innerHTML = '';
}

// ৫. উত্তর সঠিক নাকি ভুল তা চেক করার ফাংশن
function selectAnswer(e) {
    const selectedBtn = e.target;
    const selectedIndex = parseInt(selectedBtn.dataset.index);
    const correctIndex = currentQuestions[currentQuestionIndex].correct;
    
    // সব অপশন বাটন ডিসেবল করা যাতে সেকেন্ড টাইম ক্লিক না করা যায়
    const allButtons = optionsContainer.querySelectorAll('.option-btn');
    allButtons.forEach(btn => btn.disabled = true);
    
    if (selectedIndex === correctIndex) {
        selectedBtn.style.backgroundColor = '#28a745'; // Green for correct
        selectedBtn.style.color = 'white';
        score++;
    } else {
        selectedBtn.style.backgroundColor = '#dc3545'; // Red for wrong
        selectedBtn.style.color = 'white';
        // সঠিক উত্তরটিও গ্রিন করে ইউজারকে দেখিয়ে দেওয়া
        allButtons[correctIndex].style.backgroundColor = '#28a745';
        allButtons[correctIndex].style.color = 'white';
    }
    
    // নেক্সট বাটন দেখানো
    nextBtn.style.display = 'block';
}

// ৬. নেক্সট বাটনে ক্লিকের কাজ
nextBtn.addEventListener('click', () => {
    currentQuestionIndex++;
    if (currentQuestionIndex < currentQuestions.length) {
        showQuestion();
    } else {
        showResult();
    }
});

// ৭. রেজাল্ট দেখানোর ফাংশন
function showResult() {
    quizBox.style.display = 'none';
    resultBox.style.display = 'block';
    scoreText.innerText = `You scored ${score} out of ${currentQuestions.length}!`;
}