<?php
declare(strict_types=1);

$pageTitle = $pageTitle ?? 'EduBengal';
$pageDescription = $pageDescription ?? 'AI-Powered NCTB Educational Platform for Bangladesh';
$activeNav = $activeNav ?? 'home';
$basePath = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
if ($basePath === '/' || $basePath === '\\') {
    $basePath = '';
}
?>
<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= htmlspecialchars($pageDescription) ?>">
    <title><?= htmlspecialchars($pageTitle) ?> | EduBengal</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="<?= htmlspecialchars($basePath) ?>/assets/css/style.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-edubengal sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="<?= htmlspecialchars($basePath) ?>/index.php">
                <i class="bi bi-mortarboard-fill"></i>
                EduBengal
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">
                    <li class="nav-item">
                        <a class="nav-link <?= $activeNav === 'home' ? 'active' : '' ?>" href="<?= htmlspecialchars($basePath) ?>/index.php">
                            <i class="bi bi-house-door me-1"></i> Home
                        </a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                            <i class="bi bi-grid me-1"></i> Classes
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-3">
                            <?php for ($c = 6; $c <= 10; $c++): ?>
                            <li>
                                <a class="dropdown-item" href="<?= htmlspecialchars($basePath) ?>/class_view.php?class=<?= $c ?>">
                                    Class <?= $c ?> (<?= ['', '', '', '', '', '', '৬ষ্ঠ', '৭ম', '৮ম', '৯ম', '১০ম'][$c] ?>)
                                </a>
                            </li>
                            <?php endfor; ?>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="https://nctb.gov.bd/en/book-archive" target="_blank" rel="noopener">
                            <i class="bi bi-book me-1"></i> NCTB Books
                        </a>
                    </li>
                    <?php
                    require_once __DIR__ . '/../config/auth.php';
                    if (isLoggedIn()):
                    ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= htmlspecialchars($basePath) ?>/logout.php">
                            <i class="bi bi-box-arrow-right me-1"></i> Logout
                        </a>
                    </li>
                    <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= htmlspecialchars($basePath) ?>/login.php">
                            <i class="bi bi-shield-lock me-1"></i> Login
                        </a>
                    </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>
    <main>
