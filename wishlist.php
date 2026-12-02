<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';
requireLogin();

// Redirect admin users to admin panel
if (isAdmin()) {
    redirect('admin/index.php');
}

$userId = (int) $_SESSION['user_id'];
$pageTitle = 'My Wishlist';

if (isset($_GET['add'])) {
    $productId = (int) $_GET['add'];
    if ($productId > 0) {
        $stmt = $pdo->prepare(
            "INSERT IGNORE INTO wishlist (user_id, product_id)
             VALUES (:user_id, :product_id)"
        );
        $stmt->execute([
            ':user_id'    => $userId,
            ':product_id' => $productId,
        ]);
        redirect('wishlist.php?added=1');
    }
}

if (isset($_GET['remove'])) {
    $wishlistId = (int) $_GET['remove'];
    $stmt = $pdo->prepare("DELETE FROM wishlist WHERE id = :id AND user_id = :user_id");
    $stmt->execute([
        ':id'      => $wishlistId,
        ':user_id' => $userId,
    ]);
    redirect('wishlist.php?removed=1');
}

$wishlistStmt = $pdo->prepare(
    "SELECT w.id AS wishlist_id, p.*
     FROM wishlist w
     JOIN products p ON p.id = w.product_id
     WHERE w.user_id = :user_id"
);
$wishlistStmt->execute([':user_id' => $userId]);
$wishlist = $wishlistStmt->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>

<main class="py-5">
    <div class="container">
        <header class="page-header">
            <h2 class="section-title">My Wishlist</h2>
            <p class="text-muted">Keep track of the pairs you love and add them to your cart when you’re ready.</p>
            <?php if (isset($_GET['added'])): ?>
                <div class="alert alert-success auto-dismiss">Saved to your wishlist.</div>
            <?php elseif (isset($_GET['removed'])): ?>
                <div class="alert alert-warning auto-dismiss">Removed from wishlist.</div>
            <?php endif; ?>
        </header>

        <div class="row g-3">
            <?php if (empty($wishlist)): ?>
                <div class="col-12 text-center py-5">
                    <i class="bi bi-heartbreak display-4 text-muted mb-3"></i>
                    <p class="text-muted">Your wishlist is empty. Start exploring to add favourites.</p>
                    <a href="products.php" class="btn btn-gradient">Browse products</a>
                </div>
            <?php else: ?>
                <?php foreach ($wishlist as $item): ?>
                    <div class="col-lg-3 col-md-4 col-6">
                        <div class="wishlist-card card h-100">
                            <a href="product.php?id=<?= (int) $item['id'] ?>" class="product-card__image-link" aria-label="View <?= htmlspecialchars($item['name']) ?>">
                                <img src="<?= htmlspecialchars($item['image'] ?? 'https://via.placeholder.com/400x220?text=Footwear') ?>" alt="<?= htmlspecialchars($item['name']) ?>">
                            </a>
                            <div class="card-body text-center">
                                <h5 class="card-title"><a href="product.php?id=<?= (int) $item['id'] ?>" class="text-decoration-none text-reset"><?= htmlspecialchars($item['name']) ?></a></h5>
                                <p class="text-muted small mb-2"><?= htmlspecialchars(mb_strimwidth($item['description'] ?? '', 0, 110, '…')) ?></p>
                                <p class="price mb-3"><?= formatPrice((float) $item['price']) ?></p>
                                <div class="d-flex justify-content-center gap-2 flex-wrap">
                                    <a href="product.php?id=<?= (int) $item['id'] ?>" class="btn btn-outline-dark">
                                        <i class="bi bi-eye me-1"></i>View Details
                                    </a>
                                    <a href="wishlist.php?remove=<?= $item['wishlist_id'] ?>" class="btn btn-outline-secondary" title="Remove from favourites" aria-label="Remove <?= htmlspecialchars($item['name']) ?> from favourites">
                                        <i class="bi bi-heart-fill"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
