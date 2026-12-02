<?php
declare(strict_types=1);

function cancelOrderAndRestoreStock(PDO $pdo, int $orderId, ?int $userId = null, bool $allowPaidCancel = true): void
{
    $sql = "SELECT status, payment_status FROM orders WHERE id = :order_id";
    $params = [':order_id' => $orderId];

    if ($userId !== null) {
        $sql .= " AND user_id = :user_id";
        $params[':user_id'] = $userId;
    }

    $sql .= " FOR UPDATE";

    $orderStmt = $pdo->prepare($sql);
    $orderStmt->execute($params);
    $order = $orderStmt->fetch();

    if (!$order) {
        throw new RuntimeException('Order not found.');
    }

    if ($order['status'] === 'cancelled') {
        throw new RuntimeException('This order is already cancelled.');
    }

    if ($userId !== null && !in_array($order['status'], ['pending', 'processing'], true)) {
        throw new RuntimeException('Only pending or processing orders can be cancelled from your account.');
    }

    if (!$allowPaidCancel && $order['payment_status'] === 'paid') {
        throw new RuntimeException('Paid orders need support approval before cancellation.');
    }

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

    $cancelStmt = $pdo->prepare(
        "UPDATE orders
         SET status = 'cancelled',
             payment_status = CASE WHEN payment_status = 'paid' THEN 'refunded' ELSE payment_status END
         WHERE id = :order_id"
    );
    $cancelStmt->execute([':order_id' => $orderId]);
}
