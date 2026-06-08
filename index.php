<?php
declare(strict_types=1);

require_once __DIR__ . '/config/db.php';

$pageTitle = 'Home';
$pageDescription = 'EduBengal - AI-Powered NCTB Educational Platform for Class 6 to 10';
$activeNav = 'home';

$conn = getDBConnection();
$result = $conn->query('SELECT * FROM classes ORDER BY class_number ASC');
$classes = $result->fetch_all(MYSQLI_ASSOC);

require_once __DIR__ . '/includes/header.php';
?>

<section class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <span class="badge-science-fair mb-3">
                    <i class="bi bi-trophy-fill"></i> National Science Fair Project
                </span>
                <h1 class="hero-title mb-3">
                    Smart Learning for<br>Bangladeshi Students
                </h1>
                <p class="hero-subtitle mb-4">
                    AI-powered automated educational platform aligned with NCTB Curriculum (Class 6–10).
                    Watch live tutorials, download textbooks, take instant MCQ quizzes, and chat with Gemini AI Teacher.
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="#classes" class="btn btn-lg btn-success rounded-pill px-4 shadow">
                        <i class="bi bi-play-circle me-2"></i>Explore Classes
                    </a>
                    <a href="https://nctb.gov.bd/en/book-archive" target="_blank" rel="noopener"
                       class="btn btn-lg btn-outline-primary rounded-pill px-4">
                        <i class="bi bi-download me-2"></i>NCTB Books
                    </a>
                </div>
            </div>
            <div class="col-lg-5 mt-5 mt-lg-0">
                <div class="row g-3">
                    <div class="col-6">
                        <div class="stat-card">
                            <div class="stat-number">5</div>
                            <small class="text-muted fw-semibold">Classes</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="stat-card">
                            <div class="stat-number">40+</div>
                            <small class="text-muted fw-semibold">Subjects</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="stat-card">
                            <div class="stat-number">AI</div>
                            <small class="text-muted fw-semibold">Video Engine</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="stat-card">
                            <div class="stat-number">MCQ</div>
                            <small class="text-muted fw-semibold">Auto Quiz</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="classes" class="pb-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Select Your Class</h2>
            <p class="text-muted">NCTB Curriculum — Interactive glassmorphism dashboard</p>
        </div>
        <div class="row g-4 justify-content-center">
            <?php foreach ($classes as $class): ?>
            <div class="col-sm-6 col-lg-4 col-xl class-card-animate">
                <a href="class_view.php?class=<?= (int) $class['class_number'] ?>"
                   class="class-card"
                   style="--card-accent: <?= htmlspecialchars($class['color_theme']) ?>">
                    <div class="class-card-icon">
                        <i class="bi <?= htmlspecialchars($class['icon']) ?>"></i>
                    </div>
                    <div class="class-card-title"><?= htmlspecialchars($class['class_name']) ?></div>
                    <div class="class-card-subtitle"><?= htmlspecialchars($class['class_name_bn']) ?></div>
                    <div class="class-card-arrow">
                        Explore Subjects <i class="bi bi-arrow-right"></i>
                    </div>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="pb-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-4">
                <div class="stat-card h-100 text-start p-4">
                    <div class="subject-icon mb-3"><i class="bi bi-youtube"></i></div>
                    <h5 class="fw-bold">YouTube AI Engine</h5>
                    <p class="text-muted small mb-0">Live API search for top Bangla tutorial videos — no static URLs stored.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card h-100 text-start p-4">
                    <div class="subject-icon mb-3"><i class="bi bi-robot"></i></div>
                    <h5 class="fw-bold">Gemini AI Teacher</h5>
                    <p class="text-muted small mb-0">Floating chat assistant powered by Google Gemini 2.5 Flash in Bengali.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card h-100 text-start p-4">
                    <div class="subject-icon mb-3"><i class="bi bi-patch-check"></i></div>
                    <h5 class="fw-bold">Instant MCQ Quiz</h5>
                    <p class="text-muted small mb-0">NCTB syllabus question bank with real-time AJAX scoring.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
