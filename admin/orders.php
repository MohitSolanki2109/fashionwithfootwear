<?php
//declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';
requireAdmin('login.php');

$pageTitle = 'Admin - Orders';
$messages = [];
$errors = [];

$orderStatuses = ['pending', 'processing', 'completed', 'cancelled'];
$paymentStatuses = ['pending', 'paid', 'failed', 'refunded'];
$statusLabels = [
    'pending' => 'Pending',
    'processing' => 'Processing',
    'completed' => 'Completed',
    'cancelled' => 'Cancelled',
];
$paymentLabels = [
    'pending' => 'Pending',
    'paid' => 'Paid',
    'failed' => 'Failed',
    'refunded' => 'Refunded',
];
$shippingLabels = [
    'standard' => 'Standard delivery',
    'express' => 'Express delivery',
    'pickup' => 'Store pickup',
];
$paymentMethodLabels = [
    'cash_on_delivery' => 'Cash on delivery',
    'razorpay' => 'Online payment (Razorpay)',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $orderId = (int) ($_POST['order_id'] ?? 0);

    if ($orderId <= 0) {
        $errors[] = 'Invalid order selected.';
    } else {
        try {
            if ($action === 'update_order') {
                $newStatus = $_POST['status'] ?? '';
                $newPaymentStatus = $_POST['payment_status'] ?? '';

                if (!in_array($newStatus, $orderStatuses, true) || !in_array($newPaymentStatus, $paymentStatuses, true)) {
                    throw new RuntimeException('Please choose valid order and payment statuses.');
                }

                $pdo->beginTransaction();

                $currentStmt = $pdo->prepare("SELECT status FROM orders WHERE id = :order_id FOR UPDATE");
                $currentStmt->execute([':order_id' => $orderId]);
                $currentOrder = $currentStmt->fetch();

                if (!$currentOrder) {
                    throw new RuntimeException('Order not found.');
                }
                if ($currentOrder['status'] === 'cancelled' && $newStatus !== 'cancelled') {
                    throw new RuntimeException('Cancelled orders cannot be reopened from this screen.');
                }

                if ($newStatus === 'cancelled' && $currentOrder['status'] !== 'cancelled') {
                    $itemsStmt = $pdo->prepare(
                        "SELECT product_id, quantity
                         FROM order_items
                         WHERE order_id = :order_id"
                    );
                    $itemsStmt->execute([':order_id' => $orderId]);

                    $restoreStockStmt = $pdo->prepare(
                        "UPDATE products
                         SET stock = stock + :quantity
                         WHERE id = :product_id"
                    );
                    foreach ($itemsStmt->fetchAll() as $item) {
                        $restoreStockStmt->execute([
                            ':quantity' => $item['quantity'],
                            ':product_id' => $item['product_id'],
                        ]);
                    }

                    if ($newPaymentStatus === 'paid') {
                        $newPaymentStatus = 'refunded';
                    }
                }

                $stmt = $pdo->prepare(
                    "UPDATE orders
                     SET status = :status, payment_status = :payment_status
                     WHERE id = :order_id"
                );
                $stmt->execute([
                    ':status' => $newStatus,
                    ':payment_status' => $newPaymentStatus,
                    ':order_id' => $orderId,
                ]);
                $pdo->commit();
                $messages[] = "Order #{$orderId} updated.";
            } elseif ($action === 'cancel_order') {
                $pdo->beginTransaction();

                $orderStmt = $pdo->prepare("SELECT status FROM orders WHERE id = :order_id FOR UPDATE");
                $orderStmt->execute([':order_id' => $orderId]);
                $order = $orderStmt->fetch();

                if (!$order) {
                    throw new RuntimeException('Order not found.');
                }
                if ($order['status'] === 'cancelled') {
                    throw new RuntimeException('This order is already cancelled.');
                }

                $itemsStmt = $pdo->prepare(
                    "SELECT product_id, quantity
                     FROM order_items
                     WHERE order_id = :order_id"
                );
                $itemsStmt->execute([':order_id' => $orderId]);
                $items = $itemsStmt->fetchAll();

                $restoreStockStmt = $pdo->prepare(
                    "UPDATE products
                     SET stock = stock + :quantity
                     WHERE id = :product_id"
                );
                foreach ($items as $item) {
                    $restoreStockStmt->execute([
                        ':quantity' => $item['quantity'],
                        ':product_id' => $item['product_id'],
                    ]);
                }

                $cancelStmt = $pdo->prepare(
                    "UPDATE orders
                     SET status = 'cancelled',
                         payment_status = CASE WHEN payment_status = 'paid' THEN 'refunded' ELSE payment_status END
                     WHERE id = :order_id"
                );
                $cancelStmt->execute([':order_id' => $orderId]);

                $pdo->commit();
                $messages[] = "Order #{$orderId} cancelled and stock restored.";
            }
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            $errors[] = 'Unable to update order: ' . htmlspecialchars($e->getMessage());
        }
    }
}

$selectedStatus = $_GET['status'] ?? '';
$selectedPayment = $_GET['payment_status'] ?? '';
$search = trim($_GET['q'] ?? '');

$filters = [];
$params = [];

if (in_array($selectedStatus, $orderStatuses, true)) {
    $filters[] = 'o.status = :status';
    $params[':status'] = $selectedStatus;
}
if (in_array($selectedPayment, $paymentStatuses, true)) {
    $filters[] = 'o.payment_status = :payment_status';
    $params[':payment_status'] = $selectedPayment;
}
if ($search !== '') {
    $filters[] = '(o.id = :order_id_search OR u.username LIKE :search_username OR u.email LIKE :search_email OR o.shipping_name LIKE :search_name OR o.shipping_phone LIKE :search_phone)';
    $params[':order_id_search'] = ctype_digit($search) ? (int) $search : 0;
    $params[':search_username'] = '%' . $search . '%';
    $params[':search_email'] = '%' . $search . '%';
    $params[':search_name'] = '%' . $search . '%';
    $params[':search_phone'] = '%' . $search . '%';
}

$whereClause = $filters ? 'WHERE ' . implode(' AND ', $filters) : '';

$ordersStmt = $pdo->prepare(
    "SELECT o.*, u.username, u.email,
        (SELECT COUNT(*) FROM order_items oi WHERE oi.order_id = o.id) AS items_count
     FROM orders o
     LEFT JOIN users u ON u.id = o.user_id
     {$whereClause}
     ORDER BY o.created_at DESC"
);
$ordersStmt->execute($params);
$orders = $ordersStmt->fetchAll();

$itemsByOrder = [];
if ($orders) {
    $orderIds = array_map(static fn(array $order): int => (int) $order['id'], $orders);
    $placeholders = implode(',', array_fill(0, count($orderIds), '?'));
    $itemsStmt = $pdo->prepare(
        "SELECT oi.*, p.name, p.image
         FROM order_items oi
         LEFT JOIN products p ON p.id = oi.product_id
         WHERE oi.order_id IN ({$placeholders})
         ORDER BY oi.order_id DESC, oi.id ASC"
    );
    $itemsStmt->execute($orderIds);
    foreach ($itemsStmt->fetchAll() as $item) {
        $itemsByOrder[(int) $item['order_id']][] = $item;
    }
}

$stats = [
    'total' => 0,
    'pending' => 0,
    'processing' => 0,
    'completed' => 0,
    'cancelled' => 0,
    'revenue' => 0.0,
];
$statsStmt = $pdo->query(
    "SELECT
        COUNT(*) AS total_orders,
        SUM(status = 'pending') AS pending_orders,
        SUM(status = 'processing') AS processing_orders,
        SUM(status = 'completed') AS completed_orders,
        SUM(status = 'cancelled') AS cancelled_orders,
        COALESCE(SUM(CASE WHEN status <> 'cancelled' THEN total ELSE 0 END), 0) AS revenue
     FROM orders"
);
if ($row = $statsStmt->fetch()) {
    $stats['total'] = (int) $row['total_orders'];
    $stats['pending'] = (int) $row['pending_orders'];
    $stats['processing'] = (int) $row['processing_orders'];
    $stats['completed'] = (int) $row['completed_orders'];
    $stats['cancelled'] = (int) $row['cancelled_orders'];
    $stats['revenue'] = (float) $row['revenue'];
}

function adminStatusBadge(string $status): string
{
    return match ($status) {
        'completed', 'paid' => 'text-bg-success',
        'processing', 'pending' => 'text-bg-warning',
        'cancelled', 'failed', 'refunded' => 'text-bg-danger',
        default => 'text-bg-secondary',
    };
}

require_once __DIR__ . '/../includes/header.php';
?>

<main class="py-5">
    <div class="container">
        <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 mb-4">
            <div>
                <span class="badge text-bg-primary mb-2">Admin Orders</span>
                <h1 class="section-title text-lg-start mb-0">Order management</h1>
                <p class="text-muted mb-0">Review order details, update fulfilment, and cancel orders safely.</p>
            </div>
            <a href="index.php" class="btn btn-outline-secondary"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a>
        </div>

        <?php foreach ($messages as $message): ?>
            <div class="alert alert-success auto-dismiss"><?= htmlspecialchars($message) ?></div>
        <?php endforeach; ?>
        <?php foreach ($errors as $error): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endforeach; ?>

        <div class="row g-3 mb-4">
            <div class="col-md-2 col-6"><div class="stats-card h-100 shadow-sm"><h6 class="text-muted small text-uppercase">Orders</h6><p class="h3 mb-0"><?= $stats['total'] ?></p></div></div>
            <div class="col-md-2 col-6"><div class="stats-card h-100 shadow-sm"><h6 class="text-muted small text-uppercase">Pending</h6><p class="h3 mb-0"><?= $stats['pending'] ?></p></div></div>
            <div class="col-md-2 col-6"><div class="stats-card h-100 shadow-sm"><h6 class="text-muted small text-uppercase">Processing</h6><p class="h3 mb-0"><?= $stats['processing'] ?></p></div></div>
            <div class="col-md-2 col-6"><div class="stats-card h-100 shadow-sm"><h6 class="text-muted small text-uppercase">Completed</h6><p class="h3 mb-0"><?= $stats['completed'] ?></p></div></div>
            <div class="col-md-2 col-6"><div class="stats-card h-100 shadow-sm"><h6 class="text-muted small text-uppercase">Cancelled</h6><p class="h3 mb-0"><?= $stats['cancelled'] ?></p></div></div>
            <div class="col-md-2 col-6"><div class="stats-card h-100 shadow-sm"><h6 class="text-muted small text-uppercase">Revenue</h6><p class="h3 mb-0"><?= formatPrice($stats['revenue']) ?></p></div></div>
        </div>

        <form method="get" class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <div class="row g-3 align-items-end">
                    <div class="col-lg-5">
                        <label class="form-label fw-medium">Search</label>
                        <input type="search" name="q" class="form-control" value="<?= htmlspecialchars($search) ?>" placeholder="Order ID, customer, email, phone">
                    </div>
                    <div class="col-lg-3">
                        <label class="form-label fw-medium">Order status</label>
                        <select name="status" class="form-select">
                            <option value="">All statuses</option>
                            <?php foreach ($statusLabels as $value => $label): ?>
                                <option value="<?= $value ?>" <?= $selectedStatus === $value ? 'selected' : '' ?>><?= $label ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-lg-3">
                        <label class="form-label fw-medium">Payment status</label>
                        <select name="payment_status" class="form-select">
                            <option value="">All payments</option>
                            <?php foreach ($paymentLabels as $value => $label): ?>
                                <option value="<?= $value ?>" <?= $selectedPayment === $value ? 'selected' : '' ?>><?= $label ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-lg-1 d-grid">
                        <button class="btn btn-primary admin-order-filter-submit" type="submit"><i class="bi bi-filter"></i></button>
                    </div>
                </div>
            </div>
        </form>

        <?php if (!$orders): ?>
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center py-5">
                    <i class="bi bi-receipt-cutoff display-4 text-muted mb-3"></i>
                    <h4>No orders found</h4>
                    <p class="text-muted mb-0">Try changing the filters or search term.</p>
                </div>
            </div>
        <?php else: ?>
            <div class="accordion shadow-sm" id="adminOrdersAccordion">
                <?php foreach ($orders as $order): ?>
                    <?php $orderItems = $itemsByOrder[(int) $order['id']] ?? []; ?>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#order-<?= $order['id'] ?>" aria-expanded="false" aria-controls="order-<?= $order['id'] ?>">
                                <span class="d-flex flex-wrap align-items-center gap-2 w-100 pe-3">
                                    <span class="fw-semibold">#<?= $order['id'] ?></span>
                                    <span><?= htmlspecialchars($order['shipping_name'] ?: ($order['username'] ?? 'Customer')) ?></span>
                                    <span class="badge <?= adminStatusBadge($order['status']) ?>"><?= htmlspecialchars($statusLabels[$order['status']] ?? ucfirst($order['status'])) ?></span>
                                    <span class="badge <?= adminStatusBadge($order['payment_status']) ?>"><?= htmlspecialchars($paymentLabels[$order['payment_status']] ?? ucfirst($order['payment_status'])) ?></span>
                                    <span class="text-muted small ms-lg-auto"><?= date('d M Y, h:i A', strtotime($order['created_at'])) ?></span>
                                    <span class="fw-semibold"><?= formatPrice((float) $order['total']) ?></span>
                                </span>
                            </button>
                        </h2>
                        <div id="order-<?= $order['id'] ?>" class="accordion-collapse collapse" data-bs-parent="#adminOrdersAccordion">
                            <div class="accordion-body">
                                <div class="row g-4">
                                    <div class="col-lg-7">
                                        <div class="table-responsive">
                                            <table class="table align-middle">
                                                <thead>
                                                    <tr>
                                                        <th>Item</th>
                                                        <th class="text-center">Qty</th>
                                                        <th class="text-end">Price</th>
                                                        <th class="text-end">Subtotal</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php foreach ($orderItems as $item): ?>
                                                        <tr>
                                                            <td>
                                                                <div class="d-flex align-items-center gap-3">
                                                                    <img src="<?= htmlspecialchars($item['image'] ?? 'https://via.placeholder.com/72x72?text=Img') ?>" alt="<?= htmlspecialchars($item['name'] ?? 'Product') ?>" class="rounded" style="width:64px;height:64px;object-fit:cover;">
                                                                    <div>
                                                                        <div class="fw-semibold"><?= htmlspecialchars($item['name'] ?? 'Deleted product') ?></div>
                                                                        <div class="text-muted small">Size: <?= htmlspecialchars($item['selected_size'] ?? 'One Size') ?></div>
                                                                        <div class="text-muted small">Product ID: <?= (int) $item['product_id'] ?></div>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td class="text-center"><?= (int) $item['quantity'] ?></td>
                                                            <td class="text-end"><?= formatPrice((float) $item['price']) ?></td>
                                                            <td class="text-end"><?= formatPrice((float) $item['price'] * (int) $item['quantity']) ?></td>
                                                        </tr>
                                                    <?php endforeach; ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                    <div class="col-lg-5">
                                        <div class="border rounded p-3 mb-3">
                                            <h6 class="fw-semibold">Customer and delivery</h6>
                                            <p class="mb-1"><strong>Name:</strong> <?= htmlspecialchars($order['shipping_name'] ?: 'N/A') ?></p>
                                            <p class="mb-1"><strong>Account:</strong> <?= htmlspecialchars(($order['username'] ?? 'Unknown') . ' / ' . ($order['email'] ?? 'No email')) ?></p>
                                            <p class="mb-1"><strong>Phone:</strong> <?= htmlspecialchars($order['shipping_phone'] ?: 'N/A') ?></p>
                                            <p class="mb-1"><strong>Address:</strong> <?= htmlspecialchars($order['shipping_address'] ?: 'N/A') ?></p>
                                            <p class="mb-1"><strong>Shipping:</strong> <?= htmlspecialchars($shippingLabels[$order['shipping_method'] ?? ''] ?? 'Delivery') ?>, <?= (float) $order['shipping_fee'] > 0 ? formatPrice((float) $order['shipping_fee']) : 'Free' ?></p>
                                            <p class="mb-1"><strong>Estimated delivery:</strong> <?= !empty($order['estimated_delivery_date']) ? htmlspecialchars(date('d M Y', strtotime($order['estimated_delivery_date']))) : 'Not available' ?></p>
                                            <p class="mb-0"><strong>Payment:</strong> <?= htmlspecialchars($paymentMethodLabels[$order['payment_method'] ?? ''] ?? 'Payment method') ?></p>
                                        </div>

                                        <?php if (!empty($order['order_notes'])): ?>
                                            <div class="border rounded p-3 mb-3">
                                                <h6 class="fw-semibold">Customer notes</h6>
                                                <p class="mb-0"><?= nl2br(htmlspecialchars($order['order_notes'])) ?></p>
                                            </div>
                                        <?php endif; ?>

                                        <form method="post" class="border rounded p-3">
                                            <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                                            <input type="hidden" name="action" value="update_order">
                                            <div class="row g-2">
                                                <div class="col-md-6">
                                                    <label class="form-label small fw-medium">Order status</label>
                                                    <select name="status" class="form-select">
                                                        <?php foreach ($statusLabels as $value => $label): ?>
                                                            <option value="<?= $value ?>" <?= $order['status'] === $value ? 'selected' : '' ?>><?= $label ?></option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label small fw-medium">Payment status</label>
                                                    <select name="payment_status" class="form-select">
                                                        <?php foreach ($paymentLabels as $value => $label): ?>
                                                            <option value="<?= $value ?>" <?= $order['payment_status'] === $value ? 'selected' : '' ?>><?= $label ?></option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="d-flex flex-wrap gap-2 mt-3">
                                                <button type="submit" class="btn btn-primary"><i class="bi bi-check2-circle me-2"></i>Save changes</button>
                                                <a href="invoice.php?id=<?= (int) $order['id'] ?>" target="_blank" class="btn btn-outline-secondary"><i class="bi bi-printer me-2"></i>Print invoice</a>
                                            </div>
                                        </form>

                                        <?php if ($order['status'] !== 'cancelled'): ?>
                                            <form method="post" class="mt-3" onsubmit="return confirm('Cancel order #<?= $order['id'] ?> and restore item stock?');">
                                                <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                                                <input type="hidden" name="action" value="cancel_order">
                                                <button type="submit" class="btn btn-outline-danger w-100"><i class="bi bi-x-circle me-2"></i>Cancel order and restore stock</button>
                                            </form>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>
