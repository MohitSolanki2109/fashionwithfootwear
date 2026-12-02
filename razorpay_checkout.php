<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/razorpay.php';
requireLogin();

if (isAdmin()) {
    redirect('admin/index.php');
}

$userId = (int) $_SESSION['user_id'];
$orderId = (int) ($_GET['order'] ?? 0);

if ($orderId <= 0) {
    redirect('orders.php');
}

$config = razorpayConfig();
if (!razorpayIsConfigured($config)) {
    redirect('orders.php?payment_error=config');
}

$orderStmt = $pdo->prepare(
    "SELECT o.*, u.username, u.email
     FROM orders o
     JOIN users u ON u.id = o.user_id
     WHERE o.id = :order_id
       AND o.user_id = :user_id
       AND o.payment_method = 'razorpay'
       AND o.status <> 'cancelled'"
);
$orderStmt->execute([
    ':order_id' => $orderId,
    ':user_id' => $userId,
]);
$order = $orderStmt->fetch();

if (!$order || empty($order['razorpay_order_id'])) {
    redirect('orders.php');
}

if ($order['payment_status'] === 'paid') {
    redirect("orders.php?paid={$orderId}");
}

$amountInSubunits = (int) round((float) $order['total'] * 100);
$pageTitle = 'Pay Online';

require_once __DIR__ . '/includes/header.php';
?>

<main class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <h1 class="h3 fw-semibold mb-2">Complete payment</h1>
                        <p class="text-muted mb-4">Order #<?= $orderId ?> is ready for Razorpay test checkout.</p>

                        <div class="d-flex justify-content-between border rounded p-3 mb-4">
                            <span>Total payable</span>
                            <strong><?= htmlspecialchars(strtoupper($config['currency'])) ?> <?= number_format((float) $order['total'], 2) ?></strong>
                        </div>

                        <button type="button" id="rzp-button" class="btn btn-gradient btn-lg w-100">
                            <i class="bi bi-credit-card me-2"></i>Pay with Razorpay
                        </button>
                        <a href="orders.php" class="btn btn-link w-100 mt-2">Back to orders</a>

                        <form id="razorpay-result-form" action="razorpay_verify.php" method="post" class="d-none">
                            <input type="hidden" name="razorpay_payment_id" id="razorpay_payment_id">
                            <input type="hidden" name="razorpay_order_id" id="razorpay_order_id">
                            <input type="hidden" name="razorpay_signature" id="razorpay_signature">
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const options = {
        key: <?= json_encode($config['key_id']) ?>,
        amount: <?= json_encode($amountInSubunits) ?>,
        currency: <?= json_encode(strtoupper($config['currency'])) ?>,
        name: <?= json_encode($config['business_name']) ?>,
        description: <?= json_encode('Order #' . $orderId) ?>,
        order_id: <?= json_encode($order['razorpay_order_id']) ?>,
        prefill: {
            name: <?= json_encode($order['shipping_name'] ?: $order['username']) ?>,
            email: <?= json_encode($order['email'] ?? '') ?>,
            contact: <?= json_encode($order['shipping_phone'] ?? '') ?>
        },
        notes: {
            local_order_id: <?= json_encode((string) $orderId) ?>
        },
        theme: {
            color: '#0d6efd'
        },
        handler(response) {
            document.getElementById('razorpay_payment_id').value = response.razorpay_payment_id || '';
            document.getElementById('razorpay_order_id').value = response.razorpay_order_id || '';
            document.getElementById('razorpay_signature').value = response.razorpay_signature || '';
            document.getElementById('razorpay-result-form').submit();
        },
        modal: {
            ondismiss() {
                window.location.href = 'orders.php?payment_cancelled=<?= $orderId ?>';
            }
        }
    };

    const checkout = new Razorpay(options);
    document.getElementById('rzp-button').addEventListener('click', () => checkout.open());
    checkout.open();
});
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>
