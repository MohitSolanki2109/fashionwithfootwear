<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

$error = '';
$redirect = $_GET['redirect'] ?? 'products.php';
if (filter_var($redirect, FILTER_VALIDATE_URL)) {
    $redirect = 'products.php';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usernameOrEmail = trim($_POST['username']);
    $password = $_POST['password'] ?? '';

    if ($usernameOrEmail !== '' && $password !== '') {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = :username OR email = :email LIMIT 1");
        $stmt->execute([
            ':username' => $usernameOrEmail,
            ':email'    => $usernameOrEmail,
        ]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            startAuthenticatedSession(
                (int) $user['id'],
                (string) $user['username'],
                (string) ($user['role'] ?? 'customer'),
                $user['profile_pic'] ?? null
            );
            redirect($redirect);
        }
        $error = 'Invalid credentials. Please try again.';
    } else {
        $error = 'Please complete all fields.';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign in - Fashion with Footwear</title>
    <link href="assets/vendor/bootstrap/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/main.css">
</head>
<body class="d-flex align-items-center justify-content-center" style="min-height: 100vh; background: linear-gradient(135deg, rgba(75,52,201,0.95), rgba(111,66,193,0.92));">
    <div class="card shadow-lg border-0" style="width: 100%; max-width: 420px;">
        <div class="card-body p-4 p-md-5">
            <div class="text-center mb-4">
                <h2 class="fw-semibold mb-1">Welcome back</h2>
                <p class="text-muted mb-0">Sign in to access your account</p>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form method="post" autocomplete="off" class="d-grid gap-3">
                <div>
                    <label class="form-label fw-medium">Username or Email</label>
                    <input type="text" name="username" class="form-control form-control-lg" placeholder="e.g. alexsmith" required>
                </div>
                <div>
                    <label class="form-label fw-medium">Password</label>
                    <div class="password-field">
                        <input type="password" id="loginPassword" name="password" class="form-control form-control-lg" placeholder="********" required>
                        <button type="button" class="password-toggle" data-password-toggle="loginPassword" aria-label="Show password" aria-pressed="false">Show</button>
                    </div>
                </div>
                <button type="submit" class="btn btn-gradient btn-lg">Sign in</button>
            </form>

            <p class="text-center text-muted small mt-4 mb-0">
                No account yet?
                <a href="register.php" class="fw-semibold">Create one</a>
            </p>
        </div>
    </div>
    <script src="assets/js/app.js"></script>
</body>
</html>
