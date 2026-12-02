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
$user = $userStmt->fetch();

if (!$user) {
    redirect('logout.php');
}

$pageTitle = 'My Profile';
require_once __DIR__ . '/includes/header.php';

$profilePic = $user['profile_pic'] ?? 'https://via.placeholder.com/140?text=Profile';
?>

<main class="py-5">
    <div class="container" style="max-width: 720px;">
        <div class="card border-0 shadow-lg">
            <div class="card-body p-4 p-md-5">
                <div class="text-center mb-4">
                    <img src="<?= htmlspecialchars($profilePic) ?>" alt="Profile photo" class="rounded-circle border border-4 border-light shadow-sm" style="width:140px;height:140px;object-fit:cover;">
                    <h2 class="fw-semibold mt-3 mb-1"><?= htmlspecialchars($user['username']) ?></h2>
                </div>

                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="p-3 bg-light rounded">
                            <div class="text-muted small mb-1">Username</div>
                            <div class="fw-semibold"><?= htmlspecialchars($user['username']) ?></div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 bg-light rounded">
                            <div class="text-muted small mb-1">Email</div>
                            <div class="fw-semibold"><?= htmlspecialchars($user['email']) ?></div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="p-3 bg-light rounded">
                            <div class="text-muted small mb-1">Member since</div>
                            <div class="fw-semibold"><?= date('d M Y', strtotime($user['created_at'])) ?></div>
                        </div>
                    </div>
                    <?php if (!empty($user['shipping_phone']) || !empty($user['shipping_address'])): ?>
                        <div class="col-12">
                            <div class="p-3 bg-light rounded">
                                <div class="text-muted small mb-1">Saved delivery details</div>
                                <?php if (!empty($user['shipping_phone'])): ?><div><?= htmlspecialchars($user['shipping_phone']) ?></div><?php endif; ?>
                                <?php if (!empty($user['shipping_address'])): ?><div><?= htmlspecialchars($user['shipping_address']) ?></div><?php endif; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="d-flex flex-column flex-md-row gap-3 mt-4">
                    <a href="edit_profile.php" class="btn btn-gradient flex-grow-1"><i class="bi bi-pencil-square me-2"></i>Edit profile</a>
                    <a href="orders.php" class="btn btn-outline-secondary flex-grow-1"><i class="bi bi-bag-check me-2"></i>View orders</a>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
