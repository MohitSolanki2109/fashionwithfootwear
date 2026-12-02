<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    if ($username === '' || $email === '' || $password === '') {
        $error = 'Please complete all fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif ($password !== $confirmPassword) {
        $error = 'Passwords do not match.';
    } else {
        $existingStmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE username = :username OR email = :email");
        $existingStmt->execute([
            ':username' => $username,
            ':email'    => $email,
        ]);

        if ((int) $existingStmt->fetchColumn() > 0) {
            $error = 'Username or email already in use. Try another.';
        } else {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare(
                "INSERT INTO users (username, email, password)
                 VALUES (:username, :email, :password)"
            );
            $stmt->execute([
                ':username' => $username,
                ':email'    => $email,
                ':password' => $hashedPassword,
            ]);
            $success = 'Registration successful! Redirecting to login...';
            header('refresh:2; url=login.php');
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create account - Fashion with Footwear</title>
    <link href="assets/vendor/bootstrap/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/main.css">
</head>
<body class="d-flex align-items-center justify-content-center" style="min-height: 100vh; background: linear-gradient(135deg, rgba(75,52,201,0.95), rgba(111,66,193,0.92));">
    <div class="card shadow-lg border-0" style="width: 100%; max-width: 460px;">
        <div class="card-body p-4 p-md-5">
            <div class="text-center mb-4">
                <h2 class="fw-semibold mb-1">Join Fashion with Footwear</h2>
                <p class="text-muted mb-0">Create an account to save favourites and track orders.</p>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php elseif ($success): ?>
                <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
            <?php endif; ?>

            <form method="post" class="d-grid gap-3" autocomplete="off">
                <div>
                    <label class="form-label fw-medium">Username</label>
                    <input type="text" name="username" class="form-control form-control-lg" value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" required>
                </div>
                <div>
                    <label class="form-label fw-medium">Email</label>
                    <input type="email" name="email" class="form-control form-control-lg" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
                </div>
                <div>
                    <label class="form-label fw-medium">Password</label>
                    <div class="password-field">
                        <input type="password" id="registerPassword" name="password" class="form-control form-control-lg" required>
                        <button type="button" class="password-toggle" data-password-toggle="registerPassword" aria-label="Show password" aria-pressed="false">Show</button>
                    </div>
                </div>
                <div>
                    <label class="form-label fw-medium">Confirm password</label>
                    <div class="password-field">
                        <input type="password" id="registerConfirmPassword" name="confirm_password" class="form-control form-control-lg" required>
                        <button type="button" class="password-toggle" data-password-toggle="registerConfirmPassword" aria-label="Show password" aria-pressed="false">Show</button>
                    </div>
                </div>
                <button type="submit" class="btn btn-gradient btn-lg">Create account</button>
            </form>

            <p class="text-center text-muted small mt-4 mb-0">
                Already registered?
                <a href="login.php" class="fw-semibold">Sign in</a>
            </p>
        </div>
    </div>
    <script src="assets/js/app.js"></script>
</body>
</html>
