<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';

$error = '';
$redirect = $_GET['redirect'] ?? 'index.php';

// Ensure redirect path is safe and relative to admin folder
if (!preg_match('#^[a-zA-Z0-9_\-./]*\.php(\?.*)?$#', $redirect)) {
    $redirect = 'index.php';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    // Admin credentials (simple comparison)
    if ($username === 'admin' && $password === 'admin123') {
        startAuthenticatedSession(1, 'admin', 'admin');
        header('Location: index.php');
        exit;
    } else {
        $error = 'Invalid credentials. Please try again.';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Sign in</title>
    <link href="../assets/vendor/bootstrap/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/main.css">
</head>
<body class="d-flex align-items-center justify-content-center admin-login-bg">
    <div class="card shadow-lg border-0 admin-login-card">
        <div class="card-body p-4 p-md-5">
            <div class="text-center mb-4">
                <span class="badge text-bg-primary mb-2">Admin Panel</span>
                <h2 class="fw-semibold mb-1">Admin sign in</h2>
                <p class="text-muted mb-0">Access catalogue tools, analytics and orders</p>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form method="post" autocomplete="off" class="d-grid gap-3">
                <div>
                    <label class="form-label fw-medium">Username or Email</label>
                    <input type="text" name="username" class="form-control form-control-lg" placeholder="admin" required>
                </div>
                <div>
                    <label class="form-label fw-medium">Password</label>
                    <div class="password-field">
                        <input type="password" id="adminLoginPassword" name="password" class="form-control form-control-lg" placeholder="********" required>
                        <button type="button" class="password-toggle" data-password-toggle="adminLoginPassword" aria-label="Show password" aria-pressed="false">Show</button>
                    </div>
                </div>
                <button type="submit" class="btn btn-gradient btn-lg">Sign in to Admin Panel</button>
            </form>

            <p class="text-center text-muted small mt-4 mb-0">
                Looking for the customer site?
                <a href="../login.php" class="fw-semibold">Go to customer login</a>
            </p>
        </div>
    </div>
    <script src="../assets/js/app.js"></script>
</body>
</html>
