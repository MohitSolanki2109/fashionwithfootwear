<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/order_actions.php';
requireLogin();

// Redirect admin users to admin panel
if (isAdmin()) {
    redirect('admin/index.php');
}

$userId = (int) $_SESSION['user_id'];
$pageTitle = 'My Orders';
$messages = [];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'cancel_order') {
    $orderId = (int) ($_POST['order_id'] ?? 0);

    if ($orderId <= 0) {
        $errors[] = 'Invalid order selected.';
    } else {
        try {
            $pdo->beginTransaction();
            cancelOrderAndRestoreStock($pdo, $orderId, $userId);
            $pdo->commit();
            $messages[] = "Order #{$orderId} cancelled successfully.";
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            $errors[] = 'Unable to cancel order: ' . htmlspecialchars($e->getMessage());
        }
    }
}

$orderStmt = $pdo->prepare(
    "SELECT o.*, COUNT(oi.id) as items_count
     FROM orders o
     LEFT JOIN order_items oi ON oi.order_id = o.id
     WHERE o.user_id = :user_id
     GROUP BY o.id
     ORDER BY o.created_at DESC"
);
$orderStmt->execute([':user_id' => $userId]);
$orders = $orderStmt->fetchAll();

$highlightOrder = isset($_GET['placed']) ? (int) $_GET['placed'] : null;
$shippingLabels = [
    'standard' => 'Standard delivery',
    'express'  => 'Express delivery',
    'pickup'   => 'Store pickup',
];
$paymentLabels = [
    'cash_on_delivery' => 'Cash on delivery',
    'razorpay'         => 'Online payment (Razorpay)',
];

require_once __DIR__ . '/includes/header.php';
?>

<main class="py-5">
    <div class="container">
        <header class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 mb-4">
            <div>
                <h1 class="section-title text-lg-start mb-0">Order history</h1>
                <p class="text-muted mb-0">Track your purchases and view delivery status.</p>
            </div>
            <a href="products.php" class="btn btn-outline-secondary">
                <i class="bi bi-bag me-2"></i>Continue shopping
            </a>
        </header>

        <?php if ($highlightOrder): ?>
            <div class="alert alert-success auto-dismiss">Order #<?= $highlightOrder ?> placed successfully. We’ll keep you updated!</div>
        <?php endif; ?>

        <?php if (isset($_GET['paid'])): ?>
            <div class="alert alert-success auto-dismiss">Payment received for order #<?= (int) $_GET['paid'] ?>.</div>
        <?php endif; ?>
        <?php if (isset($_GET['payment_cancelled'])): ?>
            <div class="alert alert-warning auto-dismiss">Payment was not completed for order #<?= (int) $_GET['payment_cancelled'] ?>.</div>
        <?php endif; ?>
        <?php if (isset($_GET['payment_failed'])): ?>
            <div class="alert alert-danger">Payment verification failed. Please try again or contact support.</div>
        <?php endif; ?>
        <?php if (($_GET['payment_error'] ?? '') === 'config'): ?>
            <div class="alert alert-danger">Razorpay test keys are not configured yet.</div>
        <?php endif; ?>
        <?php foreach ($messages as $message): ?>
            <div class="alert alert-success auto-dismiss"><?= htmlspecialchars($message) ?></div>
        <?php endforeach; ?>
        <?php foreach ($errors as $error): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endforeach; ?>

        <?php if (empty($orders)): ?>
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center py-5">
                    <i class="bi bi-receipt-cutoff display-4 text-muted mb-3"></i>
                    <h4>No orders yet</h4>
                    <p class="text-muted">Once you make a purchase, your order summary will appear here.</p>
                    <a href="products.php" class="btn btn-gradient mt-3">Browse products</a>
                </div>
            </div>
        <?php else: ?>
            <div class="list-group shadow-sm">
                <?php foreach ($orders as $order): ?>
                    <?php
                    $itemsStmt = $pdo->prepare(
                        "SELECT oi.*, p.name, p.image
                         FROM order_items oi
                         JOIN products p ON p.id = oi.product_id
                         WHERE oi.order_id = :order_id"
                    );
                    $itemsStmt->execute([':order_id' => $order['id']]);
                    $items = $itemsStmt->fetchAll();
                    ?>
                    <div class="list-group-item p-4 <?= $highlightOrder === (int) $order['id'] ? 'border border-success rounded-3' : '' ?>">
                        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start gap-3">
                            <div>
                                <div class="d-flex align-items-center gap-2 mb-1">
                                    <h5 class="mb-0">Order #<?= $order['id'] ?></h5>
                                    <span class="badge <?= $order['status'] === 'completed' ? 'text-bg-success' : ($order['status'] === 'processing' ? 'text-bg-warning' : 'text-bg-secondary') ?>">
                                        <?= ucfirst($order['status']) ?>
                                    </span>
                                    <span class="badge <?= $order['payment_status'] === 'paid' ? 'text-bg-success' : 'text-bg-secondary' ?>">
                                        <?= ucfirst($order['payment_status']) ?>
                                    </span>
                                </div>
                                <?php if (!empty($order['estimated_delivery_date'])): ?>
                                    <div class="text-success small fw-medium">Estimated delivery: <?= date('d M Y', strtotime($order['estimated_delivery_date'])) ?></div>
                                <?php endif; ?>
                                <div class="text-muted small">
                                    Placed on <?= date('d M Y · h:i A', strtotime($order['created_at'])) ?> ·
                                    <?= $order['items_count'] ?> item<?= $order['items_count'] > 1 ? 's' : '' ?>
                                </div>
                            </div>
                            <div class="text-md-end">
                                <div class="fw-semibold"><?= formatPrice((float) $order['total']) ?></div>
                                <div class="text-muted small">Shipping to: <?= htmlspecialchars($order['shipping_name'] ?? 'N/A') ?></div>
                            </div>
                        </div>

                        <div class="d-flex flex-wrap gap-2 mt-3 small">
                            <span class="badge text-bg-light border">
                                <i class="bi bi-truck me-1"></i>
                                <?= htmlspecialchars($shippingLabels[$order['shipping_method'] ?? ''] ?? 'Delivery') ?>
                                <?php if (isset($order['shipping_fee'])): ?>
                                    · <?= (float) $order['shipping_fee'] > 0 ? formatPrice((float) $order['shipping_fee']) : 'Free' ?>
                                <?php endif; ?>
                            </span>
                            <span class="badge text-bg-light border">
                                <i class="bi bi-credit-card me-1"></i>
                                <?= htmlspecialchars($paymentLabels[$order['payment_method'] ?? ''] ?? 'Payment pending') ?>
                            </span>
                        </div>
                        <?php $canPayOnline = ($order['payment_method'] ?? '') === 'razorpay' && $order['payment_status'] !== 'paid' && $order['status'] !== 'cancelled'; ?>
                        <?php if (in_array($order['status'], ['pending', 'processing'], true) || $canPayOnline): ?>
                            <div class="d-flex flex-wrap gap-2 mt-3">
                                <?php if ($canPayOnline): ?>
                                    <a href="razorpay_checkout.php?order=<?= (int) $order['id'] ?>" class="btn btn-sm btn-primary">
                                        <i class="bi bi-credit-card me-1"></i>Pay online
                                    </a>
                                <?php endif; ?>
                                <?php if (in_array($order['status'], ['pending', 'processing'], true)): ?>
                                <form method="post" onsubmit="return confirm('Cancel order #<?= (int) $order['id'] ?>?');">
                                    <input type="hidden" name="action" value="cancel_order">
                                    <input type="hidden" name="order_id" value="<?= (int) $order['id'] ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-x-circle me-1"></i>Cancel order
                                    </button>
                                </form>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>

                        <hr>

                        <div class="row g-3">
                            <?php foreach ($items as $item): ?>
                                <div class="col-md-6 col-lg-4">
                                    <div class="d-flex gap-3 align-items-center border rounded p-2">
                                        <img src="<?= htmlspecialchars($item['image'] ?? 'https://via.placeholder.com/80x80?text=Img') ?>" alt="<?= htmlspecialchars($item['name']) ?>" class="rounded" style="width:80px;height:80px;object-fit:cover;">
                                        <div>
                                            <div class="fw-semibold small"><?= htmlspecialchars($item['name']) ?></div>
                                            <div class="text-muted small">Size: <?= htmlspecialchars($item['selected_size'] ?? 'One Size') ?></div>
                                            <div class="text-muted small">Qty: <?= $item['quantity'] ?></div>
                                            <div class="text-muted small"><?= formatPrice((float) $item['price']) ?></div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>

