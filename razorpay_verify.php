<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/razorpay.php';
requireLogin();

if (isAdmin()) {
    redirect('admin/index.php');
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('orders.php');
}

$userId = (int) $_SESSION['user_id'];
$razorpayPaymentId = trim($_POST['razorpay_payment_id'] ?? '');
$razorpayOrderId = trim($_POST['razorpay_order_id'] ?? '');
$razorpaySignature = trim($_POST['razorpay_signature'] ?? '');
$config = razorpayConfig();

if ($razorpayPaymentId === '' || $razorpayOrderId === '' || $razorpaySignature === '' || !razorpayIsConfigured($config)) {
    redirect('orders.php?payment_failed=1');
}

$pdo->beginTransaction();
try {
    $orderStmt = $pdo->prepare(
        "SELECT id, payment_status
         FROM orders
         WHERE razorpay_order_id = :razorpay_order_id
           AND user_id = :user_id
           AND payment_method = 'razorpay'
         FOR UPDATE"
    );
    $orderStmt->execute([
        ':razorpay_order_id' => $razorpayOrderId,
        ':user_id' => $userId,
    ]);
    $order = $orderStmt->fetch();

    if (!$order) {
        throw new RuntimeException('Order not found for this Razorpay payment.');
    }

    $localOrderId = (int) $order['id'];
    if (!verifyRazorpaySignature($razorpayOrderId, $razorpayPaymentId, $razorpaySignature, $config['key_secret'])) {
        $failedStmt = $pdo->prepare(
            "UPDATE orders
             SET payment_status = 'failed',
                 razorpay_payment_id = :payment_id,
                 razorpay_signature = :signature
             WHERE id = :order_id"
        );
        $failedStmt->execute([
            ':payment_id' => $razorpayPaymentId,
            ':signature' => $razorpaySignature,
            ':order_id' => $localOrderId,
        ]);
        $pdo->commit();
        redirect('orders.php?payment_failed=1');
    }

    $paidStmt = $pdo->prepare(
        "UPDATE orders
         SET payment_status = 'paid',
             status = CASE WHEN status = 'pending' THEN 'processing' ELSE status END,
             razorpay_payment_id = :payment_id,
             razorpay_signature = :signature
         WHERE id = :order_id"
    );
    $paidStmt->execute([
        ':payment_id' => $razorpayPaymentId,
        ':signature' => $razorpaySignature,
        ':order_id' => $localOrderId,
    ]);

    $pdo->commit();
    redirect("orders.php?paid={$localOrderId}");
} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    error_log('Razorpay verification error: ' . $e->getMessage());
    redirect('orders.php?payment_failed=1');
}
