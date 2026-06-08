<?php
declare(strict_types=1);

require_once __DIR__ . '/config/auth.php';

redirectIfLoggedIn(
    sanitizeRedirect($_GET['redirect'] ?? 'index.php')
);

$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $redirect = sanitizeRedirect($_POST['redirect'] ?? 'index.php');

    if ($email === '' || $password === '') {
        $error = 'Please enter both email and password.';
    } elseif (validateCredentials($email, $password)) {
        loginUser($email);
        header('Location: ' . $redirect);
        exit;
    } else {
        $error = 'Invalid email or password. Please try again.';
    }
}

$redirectTarget = sanitizeRedirect($_GET['redirect'] ?? 'index.php');
$pageTitle = 'Login';
$hideMainNav = true;
?>
<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?> | EduBengal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body class="login-page">
    <div class="login-bg-shapes">
        <div class="login-shape login-shape-1"></div>
        <div class="login-shape login-shape-2"></div>
    </div>

    <div class="container">
        <div class="row justify-content-center align-items-center min-vh-100 py-5">
            <div class="col-md-6 col-lg-5 col-xl-4">
                <div class="login-card animate-login">
                    <div class="login-card-header text-center">
                        <div class="login-logo">
                            <i class="bi bi-mortarboard-fill"></i>
                        </div>
                        <h1 class="login-title">EduBengal</h1>
                        <p class="login-subtitle">Science Fair Admin Portal</p>
                    </div>

                    <div class="login-card-body">
                        <?php if ($error !== ''): ?>
                        <div class="alert alert-danger login-alert d-flex align-items-center" role="alert">
                            <i class="bi bi-exclamation-triangle-fill me-2 flex-shrink-0"></i>
                            <span><?= htmlspecialchars($error) ?></span>
                        </div>
                        <?php endif; ?>

                        <form method="post" action="login.php" novalidate>
                            <input type="hidden" name="redirect" value="<?= htmlspecialchars($redirectTarget) ?>">

                            <div class="mb-3">
                                <label for="email" class="form-label fw-semibold">
                                    <i class="bi bi-envelope me-1 text-success"></i> Admin Email
                                </label>
                                <input type="email"
                                       class="form-control login-input"
                                       id="email"
                                       name="email"
                                       value="<?= htmlspecialchars($email) ?>"
                                       placeholder="admin@edu.com"
                                       required
                                       autocomplete="username">
                            </div>

                            <div class="mb-4">
                                <label for="password" class="form-label fw-semibold">
                                    <i class="bi bi-shield-lock me-1 text-success"></i> Password
                                </label>
                                <div class="input-group">
                                    <input type="password"
                                           class="form-control login-input"
                                           id="password"
                                           name="password"
                                           placeholder="Enter your password"
                                           required
                                           autocomplete="current-password">
                                    <button class="btn btn-outline-secondary login-toggle-pw" type="button" id="togglePassword" aria-label="Show password">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-login w-100 mb-3">
                                <i class="bi bi-box-arrow-in-right me-2"></i>Sign In
                            </button>
                        </form>

                        <div class="login-demo-hint text-center">
                            <small class="text-muted">
                                <i class="bi bi-info-circle me-1"></i>
                                Demo: <code>admin@edu.com</code> / <code>adminpassword123</code>
                            </small>
                        </div>
                    </div>
                </div>

                <p class="text-center mt-4">
                    <a href="index.php" class="login-back-link">
                        <i class="bi bi-arrow-left me-1"></i> Back to Home
                    </a>
                </p>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('togglePassword')?.addEventListener('click', function () {
            const input = document.getElementById('password');
            const icon = this.querySelector('i');
            const isPassword = input.type === 'password';
            input.type = isPassword ? 'text' : 'password';
            icon.className = isPassword ? 'bi bi-eye-slash' : 'bi bi-eye';
        });
    </script>
</body>
</html>
