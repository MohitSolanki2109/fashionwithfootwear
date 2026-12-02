<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';
requireLogin();

// Redirect admin users to admin panel
if (isAdmin()) {
    redirect('admin/index.php');
}

$userId = (int) $_SESSION['user_id'];

$userStmt = $pdo->prepare("SELECT * FROM users WHERE id = :id");
$userStmt->execute([':id' => $userId]);
$user = $userStmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    redirect('logout.php');
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $username = trim($_POST['username']);

    if ($email === '' || $username === '') {
        $errors[] = 'Please complete all required fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email.';
    } else {
        $profilePic = $user['profile_pic'] ?? null;

        if (!empty($_FILES['profile_pic']['name'])) {
            $uploadDir = __DIR__ . '/uploads/profile/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            $fileName = uniqid() . '_' . preg_replace('/[^A-Za-z0-9\.\-_]/', '_', $_FILES['profile_pic']['name']);
            $targetPath = $uploadDir . $fileName;

            if (move_uploaded_file($_FILES['profile_pic']['tmp_name'], $targetPath)) {
                $profilePic = 'uploads/profile/' . $fileName;
            } else {
                $errors[] = 'Unable to upload profile image.';
            }
        }

        // Check if username or email already exists for other users
        if (empty($errors)) {
            $checkStmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE (username = :username OR email = :email) AND id != :id");
            $checkStmt->execute([
                ':username' => $username,
                ':email'    => $email,
                ':id'       => $userId,
            ]);

            if ((int) $checkStmt->fetchColumn() > 0) {
                $errors[] = 'Username or email already in use.';
            } else {
                $updateStmt = $pdo->prepare(
                    "UPDATE users SET username = :username, email = :email, profile_pic = :profile_pic WHERE id = :id"
                );
                $updateStmt->execute([
                    ':username'    => $username,
                    ':email'       => $email,
                    ':profile_pic' => $profilePic,
                    ':id'          => $userId,
                ]);

                $_SESSION['username'] = $username;
                $_SESSION['profile_pic'] = $profilePic;
                redirect('profile.php?updated=1');
            }
        }
    }
}

$pageTitle = 'Edit Profile';
require_once __DIR__ . '/includes/header.php';

$profilePic = $user['profile_pic'] ?? 'https://via.placeholder.com/140?text=Profile';
?>

<main class="py-5">
    <div class="container" style="max-width: 820px;">
        <div class="card border-0 shadow-lg">
            <div class="card-body p-4 p-md-5">
                <h2 class="fw-semibold mb-4">Edit profile</h2>

                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            <?php foreach ($errors as $error): ?>
                                <li><?= htmlspecialchars($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form method="post" enctype="multipart/form-data" class="row g-4">
                    <div class="col-md-4 text-center">
                        <img src="<?= htmlspecialchars($profilePic) ?>" alt="Profile photo" class="rounded-circle border border-3 border-light shadow-sm mb-3" style="width:160px;height:160px;object-fit:cover;">
                        <div class="text-start">
                            <label class="form-label fw-medium">Profile photo</label>
                            <input type="file" name="profile_pic" class="form-control">
                            <small class="text-muted d-block mt-2">Accepts JPG, PNG up to 2MB.</small>
                        </div>
                    </div>
                    <div class="col-md-8">
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label fw-medium">Email</label>
                                <input type="email" name="email" class="form-control form-control-lg" value="<?= htmlspecialchars($user['email'] ?? '') ?>" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-medium">Username</label>
                                <input type="text" name="username" class="form-control form-control-lg" value="<?= htmlspecialchars($user['username'] ?? '') ?>" required>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 d-flex gap-3 justify-content-end mt-3">
                        <a href="profile.php" class="btn btn-outline-secondary">Cancel</a>
                        <button type="submit" class="btn btn-gradient">
                            <i class="bi bi-check-circle me-2"></i>Save changes
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
