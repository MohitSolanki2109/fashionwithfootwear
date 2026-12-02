<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';
requireAdmin('login.php');

$pageTitle = 'Admin - Dashboard';

$stats = [
    'products'   => 0,
    'categories' => 0,
    'orders'     => 0,
    'customers'  => 0,
];

try {
    $stats['products'] = (int) $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
    $stats['categories'] = (int) $pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn();
    $stats['orders'] = (int) $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
    $stats['customers'] = (int) $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
} catch (Throwable $e) {
    // Dashboard falls back to zeroes if tables are not ready yet.
}

$recentProductsStmt = $pdo->query(
    "SELECT p.id, p.name, p.price, p.is_active, c.name AS category_name
     FROM products p
     LEFT JOIN categories c ON c.id = p.category_id
     ORDER BY p.updated_at DESC
     LIMIT 5"
);
$recentProducts = $recentProductsStmt->fetchAll();

require_once __DIR__ . '/../includes/header.php';
?>

<main class="py-5">
    <div class="container">
        <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 mb-5">
            <div>
                <span class="badge text-bg-primary mb-2">Admin Control Center</span>
                <h1 class="section-title text-lg-start mb-0">Welcome back, <?= htmlspecialchars($_SESSION['username'] ?? 'Admin') ?></h1>
                <p class="text-muted mb-0">Monitor store activity and manage the catalogue.</p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="../products.php" class="btn btn-outline-secondary"><i class="bi bi-shop me-2"></i>View storefront</a>
                <a href="orders.php" class="btn btn-outline-primary"><i class="bi bi-receipt me-2"></i>Manage orders</a>
                <a href="products.php" class="btn btn-gradient"><i class="bi bi-box-seam me-2"></i>Manage products</a>
            </div>
        </div>

        <div class="row g-4 mb-5">
            <div class="col-md-3 col-sm-6">
                <div class="stats-card h-100 shadow-sm">
                    <div class="feature-icon mb-3"><i class="bi bi-box-seam"></i></div>
                    <h6 class="text-muted text-uppercase small">Products</h6>
                    <p class="display-6 fw-semibold mb-0"><?= $stats['products'] ?></p>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="stats-card h-100 shadow-sm">
                    <div class="feature-icon mb-3"><i class="bi bi-tags"></i></div>
                    <h6 class="text-muted text-uppercase small">Categories</h6>
                    <p class="display-6 fw-semibold mb-0"><?= $stats['categories'] ?></p>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="stats-card h-100 shadow-sm">
                    <div class="feature-icon mb-3"><i class="bi bi-bag-check"></i></div>
                    <h6 class="text-muted text-uppercase small">Orders</h6>
                    <p class="display-6 fw-semibold mb-0"><?= $stats['orders'] ?></p>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="stats-card h-100 shadow-sm">
                    <div class="feature-icon mb-3"><i class="bi bi-people"></i></div>
                    <h6 class="text-muted text-uppercase small">Customers</h6>
                    <p class="display-6 fw-semibold mb-0"><?= $stats['customers'] ?></p>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4">
                    <div>
                        <h5 class="card-title mb-1">Recently updated products</h5>
                        <p class="text-muted small mb-0">Quick shortcuts to the latest catalogue changes.</p>
                    </div>
                    <a href="products.php" class="btn btn-outline-dark mt-3 mt-md-0">Go to products</a>
                </div>
                <?php if (empty($recentProducts)): ?>
                    <p class="text-muted mb-0">No products found. Start by adding your first item.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Category</th>
                                    <th>Status</th>
                                    <th class="text-end">Price</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recentProducts as $product): ?>
                                    <tr>
                                        <td class="fw-semibold"><?= htmlspecialchars($product['name']) ?></td>
                                        <td><?= htmlspecialchars($product['category_name'] ?? 'Uncategorized') ?></td>
                                        <td>
                                            <span class="badge <?= $product['is_active'] ? 'text-bg-success' : 'text-bg-secondary' ?>">
                                                <?= $product['is_active'] ? 'Active' : 'Hidden' ?>
                                            </span>
                                        </td>
                                        <td class="text-end"><?= formatPrice((float) $product['price']) ?></td>
                                        <td class="text-end">
                                            <a href="products.php#product-<?= $product['id'] ?>" class="btn btn-sm btn-outline-primary">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>
