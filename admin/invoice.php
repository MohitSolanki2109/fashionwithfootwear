<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';
requireAdmin('login.php');

$orderId = (int) ($_GET['id'] ?? 0);
if ($orderId <= 0) {
    redirect('orders.php');
}

$orderStmt = $pdo->prepare(
    "SELECT o.*, u.username, u.email
     FROM orders o
     LEFT JOIN users u ON u.id = o.user_id
     WHERE o.id = :order_id"
);
$orderStmt->execute([':order_id' => $orderId]);
$order = $orderStmt->fetch();

if (!$order) {
    redirect('orders.php');
}

$itemsStmt = $pdo->prepare(
    "SELECT oi.*, p.name
     FROM order_items oi
     LEFT JOIN products p ON p.id = oi.product_id
     WHERE oi.order_id = :order_id
     ORDER BY oi.id ASC"
);
$itemsStmt->execute([':order_id' => $orderId]);
$items = $itemsStmt->fetchAll();

$shippingLabels = [
    'standard' => 'Standard delivery',
    'express' => 'Express delivery',
    'pickup' => 'Store pickup',
];
$paymentMethodLabels = [
    'cash_on_delivery' => 'Cash on delivery',
    'razorpay' => 'Online payment (Razorpay)',
];

$itemsSubtotal = 0.0;
foreach ($items as $item) {
    $itemsSubtotal += (float) $item['price'] * (int) $item['quantity'];
}

$pageTitle = 'Invoice #' . $orderId;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($pageTitle) ?></title>
    <link href="../assets/vendor/bootstrap/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/vendor/bootstrap-icons/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            background: #f5f6f8;
            color: #1f2933;
        }

        .invoice-shell {
            max-width: 900px;
            margin: 32px auto;
            background: #fff;
            padding: 40px;
            box-shadow: 0 12px 40px rgba(15, 23, 42, 0.10);
        }

        .invoice-logo {
            width: 72px;
            height: 54px;
            object-fit: contain;
        }

        @media print {
            body {
                background: #fff;
            }

            .invoice-shell {
                margin: 0;
                max-width: none;
                box-shadow: none;
                padding: 0;
            }

            .no-print {
                display: none !important;
            }
        }
    </style>
</head>
<body>
    <main class="invoice-shell">
        <div class="d-flex justify-content-between align-items-start gap-3 mb-4">
            <div class="d-flex align-items-center gap-3">
                <img src="../Image/logo.png" alt="Fashion with Footwear" class="invoice-logo">
                <div>
                    <h1 class="h4 mb-1">Fashion with Footwear</h1>
                    <div class="text-muted small">Invoice for order #<?= $orderId ?></div>
                </div>
            </div>
            <div class="text-end">
                <div class="text-uppercase text-muted small">Invoice</div>
                <div class="h5 mb-1">#<?= $orderId ?></div>
                <div class="text-muted small"><?= date('d M Y, h:i A', strtotime($order['created_at'])) ?></div>
            </div>
        </div>

        <div class="row g-4 mb-4">
            <div class="col-md-6">
                <h2 class="h6 text-uppercase text-muted">Bill to</h2>
                <p class="mb-1 fw-semibold"><?= htmlspecialchars($order['shipping_name'] ?: ($order['username'] ?? 'Customer')) ?></p>
                <p class="mb-1"><?= htmlspecialchars($order['email'] ?? 'No email') ?></p>
                <p class="mb-1"><?= htmlspecialchars($order['shipping_phone'] ?: 'No phone') ?></p>
                <p class="mb-0"><?= htmlspecialchars($order['shipping_address'] ?: 'No address') ?></p>
            </div>
            <div class="col-md-6 text-md-end">
                <h2 class="h6 text-uppercase text-muted">Order details</h2>
                <p class="mb-1"><strong>Status:</strong> <?= htmlspecialchars(ucfirst($order['status'])) ?></p>
                <p class="mb-1"><strong>Payment:</strong> <?= htmlspecialchars(ucfirst($order['payment_status'])) ?></p>
                <p class="mb-1"><strong>Method:</strong> <?= htmlspecialchars($paymentMethodLabels[$order['payment_method'] ?? ''] ?? 'Payment method') ?></p>
                <p class="mb-1"><strong>Estimated delivery:</strong> <?= !empty($order['estimated_delivery_date']) ? htmlspecialchars(date('d M Y', strtotime($order['estimated_delivery_date']))) : 'Not available' ?></p>
                <p class="mb-0"><strong>Shipping:</strong> <?= htmlspecialchars($shippingLabels[$order['shipping_method'] ?? ''] ?? 'Delivery') ?></p>
            </div>
        </div>

        <div class="table-responsive mb-4">
            <table class="table align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Item</th>
                        <th class="text-center">Qty</th>
                        <th class="text-end">Price</th>
                        <th class="text-end">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($items as $item): ?>
                        <tr>
                            <td><?= htmlspecialchars($item['name'] ?? 'Deleted product') ?><div class="text-muted small">Size: <?= htmlspecialchars($item['selected_size'] ?? 'One Size') ?></div></td>
                            <td class="text-center"><?= (int) $item['quantity'] ?></td>
                            <td class="text-end"><?= formatPrice((float) $item['price']) ?></td>
                            <td class="text-end"><?= formatPrice((float) $item['price'] * (int) $item['quantity']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="row justify-content-end">
            <div class="col-md-5">
                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span>Items subtotal</span>
                    <strong><?= formatPrice($itemsSubtotal) ?></strong>
                </div>
                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span>Shipping</span>
                    <strong><?= (float) $order['shipping_fee'] > 0 ? formatPrice((float) $order['shipping_fee']) : 'Free' ?></strong>
                </div>
                <div class="d-flex justify-content-between py-3 fs-5">
                    <span>Total</span>
                    <strong><?= formatPrice((float) $order['total']) ?></strong>
                </div>
            </div>
        </div>

        <?php if (!empty($order['order_notes'])): ?>
            <div class="border rounded p-3 mt-4">
                <h2 class="h6">Customer notes</h2>
                <p class="mb-0"><?= nl2br(htmlspecialchars($order['order_notes'])) ?></p>
            </div>
        <?php endif; ?>

        <div class="d-flex gap-2 justify-content-end mt-4 no-print">
            <a href="orders.php" class="btn btn-outline-secondary">Back to orders</a>
            <button type="button" class="btn btn-primary" onclick="window.print()">
                <i class="bi bi-printer me-2"></i>Print invoice
            </button>
        </div>
    </main>
    <script>
        window.addEventListener('load', () => window.print());
    </script>
</body>
</html>
