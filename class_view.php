<?php
declare(strict_types=1);

require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/nctb_books.php';

$classNumber = isset($_GET['class']) ? (int) $_GET['class'] : 0;

if ($classNumber < 6 || $classNumber > 10) {
    header('Location: index.php');
    exit;
}

$conn = getDBConnection();

$stmt = $conn->prepare('SELECT * FROM classes WHERE class_number = ? LIMIT 1');
$stmt->bind_param('i', $classNumber);
$stmt->execute();
$classData = $stmt->get_result()->fetch_assoc();

if (!$classData) {
    header('Location: index.php');
    exit;
}

$stmt = $conn->prepare('SELECT * FROM subjects WHERE class_id = ? ORDER BY sort_order ASC');
$stmt->bind_param('i', $classData['id']);
$stmt->execute();
$subjects = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

$nctbData = getNctbBooksForClass($classNumber);

$pageTitle = $classData['class_name'] . ' Subjects';
$pageDescription = 'NCTB ' . $classData['class_name'] . ' subjects and textbook downloads';
$activeNav = 'class';

require_once __DIR__ . '/includes/header.php';
?>

<div class="container">
    <div class="page-header">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb breadcrumb-edu">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item active"><?= htmlspecialchars($classData['class_name']) ?></li>
            </ol>
        </nav>
        <h1><?= htmlspecialchars($classData['class_name']) ?> — <?= htmlspecialchars($classData['class_name_bn']) ?></h1>
        <p class="text-muted"><?= htmlspecialchars($classData['description'] ?? '') ?></p>
    </div>

    <!-- NCTB Digital Library Banner -->
    <div class="nctb-banner mb-5">
        <div class="row align-items-center position-relative" style="z-index:1">
            <div class="col-lg-7">
                <h2 class="fw-bold mb-2">
                    <i class="bi bi-book-half me-2"></i>NCTB Digital Library (বই ডাউনলোড)
                </h2>
                <p class="mb-3 opacity-90">
                    Class <?= $classNumber ?> (<?= htmlspecialchars($classData['class_name_bn']) ?>) এর সকল NCTB পাঠ্যপুস্তক
                    জাতীয় শিক্ষাক্রম ও পাঠ্যপুস্তক বোর্ড (NCTB) এর অফিসিয়াল পোর্টাল থেকে ডাউনলোড করুন।
                </p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="<?= htmlspecialchars($nctbData['portal_url']) ?>" target="_blank" rel="noopener" class="nctb-book-btn">
                        <i class="bi bi-download"></i>
                        Class <?= $classNumber ?> Books (NCTB Portal)
                    </a>
                    <a href="<?= htmlspecialchars($nctbData['archive_url']) ?>" target="_blank" rel="noopener"
                       class="nctb-book-btn" style="background:rgba(255,255,255,0.2);color:white;">
                        <i class="bi bi-archive"></i>
                        Full Book Archive
                    </a>
                </div>
            </div>
            <div class="col-lg-5 mt-4 mt-lg-0">
                <div class="text-center">
                    <i class="bi bi-journal-bookmark-fill" style="font-size:5rem;opacity:0.3;"></i>
                </div>
            </div>
        </div>

        <div class="nctb-book-list position-relative" style="z-index:1">
            <?php foreach ($nctbData['books'] as $book): ?>
            <a href="<?= htmlspecialchars($book['url']) ?>" target="_blank" rel="noopener" class="nctb-book-item">
                <i class="bi bi-file-earmark-pdf-fill"></i>
                <?= htmlspecialchars($book['title']) ?>
            </a>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Subjects Grid -->
    <div class="mb-4">
        <h3 class="fw-bold mb-1"><i class="bi bi-grid-3x3-gap me-2 text-success"></i>Subjects</h3>
        <p class="text-muted">Select a subject to watch AI-powered video lessons and take MCQ quiz</p>
    </div>

    <div class="row g-3 mb-5">
        <?php foreach ($subjects as $subject): ?>
        <div class="col-md-6 col-lg-4">
            <a href="lesson_view.php?class=<?= $classNumber ?>&subject=<?= urlencode($subject['subject_name']) ?>"
               class="subject-card">
                <div class="subject-icon">
                    <i class="bi <?= htmlspecialchars($subject['icon']) ?>"></i>
                </div>
                <div>
                    <div class="fw-bold"><?= htmlspecialchars($subject['subject_name']) ?></div>
                    <small class="text-muted"><?= htmlspecialchars($subject['subject_name_bn']) ?></small>
                </div>
                <i class="bi bi-chevron-right ms-auto text-muted"></i>
            </a>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
