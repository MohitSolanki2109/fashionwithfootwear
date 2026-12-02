<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/razorpay.php';
requireLogin();

// Redirect admin users to admin panel
if (isAdmin()) {
    redirect('admin/index.php');
}

$userId = (int) $_SESSION['user_id'];
$pageTitle = 'Checkout';

$cartStmt = $pdo->prepare(
    "SELECT ci.quantity, ci.selected_size, p.*
     FROM cart_items ci
     JOIN products p ON p.id = ci.product_id
     WHERE ci.user_id = :user_id"
);
$cartStmt->execute([':user_id' => $userId]);
$items = $cartStmt->fetchAll();

if (empty($items)) {
    redirect('cart.php?error=empty');
}

$userStmt = $pdo->prepare(
    "SELECT username, email, shipping_phone, shipping_address
     FROM users
     WHERE id = :user_id"
);
$userStmt->execute([':user_id' => $userId]);
$customer = $userStmt->fetch() ?: [];

$shippingMethods = [
    'standard' => [
        'label' => 'Standard delivery',
        'eta'   => '4-6 business days',
        'fee'   => 12.50,
        'days'  => 6,
    ],
    'express' => [
        'label' => 'Express delivery',
        'eta'   => '1-2 business days',
        'fee'   => 24.99,
        'days'  => 2,
    ],
    'pickup' => [
        'label' => 'Store pickup',
        'eta'   => 'Ready within 24 hours',
        'fee'   => 0.00,
        'days'  => 0,
    ],
];

$paymentMethods = [
    'cash_on_delivery' => [
        'label' => 'Cash on delivery',
        'note'  => 'Pay when the order arrives.',
    ],
    'razorpay' => [
        'label' => 'Online payment',
        'note'  => 'Pay online with Razorpay test mode checkout.',
    ],
];

$subTotal = 0.0;
foreach ($items as $item) {
    $subTotal += $item['price'] * $item['quantity'];
}

if ($subTotal >= 150) {
    $shippingMethods['standard']['fee'] = 0.00;
    $shippingMethods['standard']['eta'] .= ' - free over ₹150';
}

$selectedShippingMethod = $_POST['shipping_method'] ?? 'standard';
if (!array_key_exists($selectedShippingMethod, $shippingMethods)) {
    $selectedShippingMethod = 'standard';
}

$selectedPaymentMethod = $_POST['payment_method'] ?? 'cash_on_delivery';
if (!array_key_exists($selectedPaymentMethod, $paymentMethods)) {
    $selectedPaymentMethod = 'cash_on_delivery';
}

$shipping = (float) $shippingMethods[$selectedShippingMethod]['fee'];
$grandTotal = $subTotal + $shipping;
$deliveryDays = (int) $shippingMethods[$selectedShippingMethod]['days'];
$estimatedDeliveryDate = (new DateTimeImmutable('today'))->modify("+{$deliveryDays} days")->format('Y-m-d');

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $shippingName = trim($_POST['shipping_name'] ?? '');
    $shippingPhone = trim($_POST['shipping_phone'] ?? '');
    $addressLine1 = trim($_POST['address_line1'] ?? '');
    $addressLine2 = trim($_POST['address_line2'] ?? '');
    $city = trim($_POST['city'] ?? '');
    $state = trim($_POST['state'] ?? '');
    $postalCode = trim($_POST['postal_code'] ?? '');
    $country = trim($_POST['country'] ?? '');
    $orderNotes = trim($_POST['order_notes'] ?? '');
    $saveAddress = isset($_POST['save_address']);

    if ($shippingName === '') {
        $errors[] = 'Please provide the recipient name.';
    }
    if (!preg_match('/^[0-9\-\+\s\(\)]{8,}$/', $shippingPhone)) {
        $errors[] = 'Please provide a valid contact number.';
    }
    if ($addressLine1 === '' || $city === '' || $state === '' || $postalCode === '' || $country === '') {
        $errors[] = 'Complete shipping address is required.';
    }
    if (!array_key_exists($selectedShippingMethod, $shippingMethods)) {
        $errors[] = 'Please select a valid delivery option.';
    }
    if (!array_key_exists($selectedPaymentMethod, $paymentMethods)) {
        $errors[] = 'Please select a valid payment method.';
    }
    foreach ($items as $item) {
        if ((int) $item['quantity'] > (int) $item['stock']) {
            $errors[] = 'Order not placed: ' . $item['name'] . ' has only ' . (int) $item['stock'] . ' available, but your cart requests ' . (int) $item['quantity'] . '. Reduce the quantity and try again.';
        }
    }

    if (empty($errors)) {
        $pdo->beginTransaction();
        try {
            // Online payments remain pending until Razorpay verifies the payment signature.
            $paymentStatus = 'pending';
            $orderStmt = $pdo->prepare(
                "INSERT INTO orders (
                    user_id, total, shipping_method, shipping_fee, payment_method, payment_status,
                    order_notes, shipping_name, shipping_phone, shipping_address, estimated_delivery_date
                 )
                 VALUES (
                    :user_id, :total, :shipping_method, :shipping_fee, :payment_method, :payment_status,
                    :order_notes, :shipping_name, :shipping_phone, :shipping_address, :estimated_delivery_date
                 )"
            );
            $address = implode(', ', array_filter([
                $addressLine1,
                $addressLine2,
                $city,
                $state,
                $postalCode,
                $country,
            ]));
            $orderStmt->execute([
                ':user_id' => $userId,
                ':total'   => $grandTotal,
                ':shipping_method' => $selectedShippingMethod,
                ':shipping_fee'    => $shipping,
                ':payment_method'  => $selectedPaymentMethod,
                ':payment_status'  => $paymentStatus,
                ':order_notes'     => $orderNotes ?: null,
                ':shipping_name'    => $shippingName,
                ':shipping_phone'   => $shippingPhone,
                ':shipping_address' => $address,
                ':estimated_delivery_date' => $estimatedDeliveryDate,
            ]);

            $orderId = (int) $pdo->lastInsertId();

            if ($selectedPaymentMethod === 'razorpay') {
                $razorpayOrder = createRazorpayOrder(razorpayConfig(), $orderId, $grandTotal);
                $razorpayStmt = $pdo->prepare(
                    "UPDATE orders
                     SET razorpay_order_id = :razorpay_order_id
                     WHERE id = :order_id"
                );
                $razorpayStmt->execute([
                    ':razorpay_order_id' => $razorpayOrder['id'],
                    ':order_id' => $orderId,
                ]);
            }

            $itemStmt = $pdo->prepare(
                "INSERT INTO order_items (order_id, product_id, selected_size, quantity, price)
                 VALUES (:order_id, :product_id, :selected_size, :quantity, :price)"
            );

            $updateStockStmt = $pdo->prepare(
                "UPDATE products
                 SET stock = stock - :deduct_quantity
                 WHERE id = :product_id AND stock >= :required_quantity"
            );

            foreach ($items as $item) {
                $itemStmt->execute([
                    ':order_id'   => $orderId,
                    ':product_id' => $item['id'],
                    ':selected_size' => $item['selected_size'],
                    ':quantity'   => $item['quantity'],
                    ':price'      => $item['price'],
                ]);

                $updateStockStmt->execute([
                    ':deduct_quantity'  => $item['quantity'],
                    ':required_quantity' => $item['quantity'],
                    ':product_id'        => $item['id'],
                ]);

                if ($updateStockStmt->rowCount() !== 1) {
                    throw new RuntimeException('Insufficient stock for ' . $item['name']);
                }
            }

            if ($saveAddress) {
                $saveAddressStmt = $pdo->prepare(
                    "UPDATE users
                     SET shipping_phone = :shipping_phone, shipping_address = :shipping_address
                     WHERE id = :user_id"
                );
                $saveAddressStmt->execute([
                    ':shipping_phone' => $shippingPhone,
                    ':shipping_address' => $address,
                    ':user_id' => $userId,
                ]);
            }

            $pdo->prepare("DELETE FROM cart_items WHERE user_id = :user_id")->execute([':user_id' => $userId]);
            $pdo->commit();

            if ($selectedPaymentMethod === 'razorpay') {
                redirect("razorpay_checkout.php?order={$orderId}");
            }

            redirect("orders.php?placed={$orderId}");
        } catch (Throwable $e) {
            $pdo->rollBack();
            error_log('Checkout error: ' . $e->getMessage() . ' | ' . $e->getFile() . ':' . $e->getLine());
            $errors[] = 'Unable to place order: ' . htmlspecialchars($e->getMessage());
        }
    }
}

$fieldValues = [
    'shipping_name'  => $_POST['shipping_name'] ?? '',
    'shipping_phone' => $_POST['shipping_phone'] ?? ($customer['shipping_phone'] ?? ''),
    'address_line1'  => $_POST['address_line1'] ?? ($customer['shipping_address'] ?? ''),
    'address_line2'  => $_POST['address_line2'] ?? '',
    'city'           => $_POST['city'] ?? '',
    'state'          => $_POST['state'] ?? '',
    'postal_code'    => $_POST['postal_code'] ?? '',
    'country'        => $_POST['country'] ?? '',
    'order_notes'    => $_POST['order_notes'] ?? '',
];

require_once __DIR__ . '/includes/header.php';
?>

<main class="py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-7">
                <h1 class="section-title text-lg-start">Secure checkout</h1>
                <p class="text-muted mb-4">Review delivery, payment, and shipping details in one place.</p>

                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            <?php foreach ($errors as $error): ?>
                                <li><?= htmlspecialchars($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form method="post" class="card border-0 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">Contact and shipping</h5>
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label fw-medium">Recipient name</label>
                                <input type="text" name="shipping_name" class="form-control" autocomplete="name" value="<?= htmlspecialchars($fieldValues['shipping_name']) ?>" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-medium">Contact number</label>
                                <input type="tel" name="shipping_phone" class="form-control" autocomplete="tel" value="<?= htmlspecialchars($fieldValues['shipping_phone']) ?>" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-medium">Address line 1</label>
                                <input type="text" name="address_line1" class="form-control" autocomplete="address-line1" value="<?= htmlspecialchars($fieldValues['address_line1']) ?>" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-medium">Address line 2 (optional)</label>
                                <input type="text" name="address_line2" class="form-control" autocomplete="address-line2" value="<?= htmlspecialchars($fieldValues['address_line2']) ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-medium">City</label>
                                <input type="text" name="city" class="form-control" autocomplete="address-level2" value="<?= htmlspecialchars($fieldValues['city']) ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-medium">State / Province</label>
                                <input type="text" name="state" class="form-control" autocomplete="address-level1" value="<?= htmlspecialchars($fieldValues['state']) ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-medium">Postal code</label>
                                <input type="text" name="postal_code" class="form-control" autocomplete="postal-code" value="<?= htmlspecialchars($fieldValues['postal_code']) ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-medium">Country</label>
                                <input type="text" name="country" class="form-control" autocomplete="country-name" value="<?= htmlspecialchars($fieldValues['country']) ?>" required>
                            </div>
                            <div class="col-12">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="save_address" id="saveAddress" <?= isset($_POST['save_address']) ? 'checked' : '' ?>>
                                    <label class="form-check-label" for="saveAddress">Save this address to my profile</label>
                                </div>
                            </div>
                        </div>

                        <hr class="my-4">

                        <h5 class="card-title">Delivery method</h5>
                        <div class="checkout-option-grid mb-4">
                            <?php foreach ($shippingMethods as $methodKey => $method): ?>
                                <label class="checkout-option">
                                    <input type="radio" name="shipping_method" value="<?= htmlspecialchars($methodKey) ?>" data-fee="<?= htmlspecialchars((string) $method['fee']) ?>" data-delivery-days="<?= (int) $method['days'] ?>" <?= $selectedShippingMethod === $methodKey ? 'checked' : '' ?>>
                                    <span>
                                        <strong><?= htmlspecialchars($method['label']) ?></strong>
                                        <small><?= htmlspecialchars($method['eta']) ?></small>
                                    </span>
                                    <b><?= (float) $method['fee'] > 0 ? formatPrice((float) $method['fee']) : 'Free' ?></b>
                                </label>
                            <?php endforeach; ?>
                        </div>

                        <h5 class="card-title">Payment method</h5>
                        <div class="checkout-option-grid mb-4">
                            <?php foreach ($paymentMethods as $methodKey => $method): ?>
                                <label class="checkout-option">
                                    <input type="radio" name="payment_method" value="<?= htmlspecialchars($methodKey) ?>" <?= $selectedPaymentMethod === $methodKey ? 'checked' : '' ?>>
                                    <span>
                                        <strong><?= htmlspecialchars($method['label']) ?></strong>
                                        <small><?= htmlspecialchars($method['note']) ?></small>
                                    </span>
                                </label>
                            <?php endforeach; ?>
                        </div>

                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label fw-medium">Order notes (optional)</label>
                                <textarea name="order_notes" rows="3" class="form-control" placeholder="Delivery instructions, preferred time, or landmark"><?= htmlspecialchars($fieldValues['order_notes']) ?></textarea>
                            </div>
                        </div>

                        <div class="d-grid mt-4">
                            <button type="submit" class="btn btn-gradient btn-lg">
                                Place order · <span data-checkout-grand-total><?= formatPrice($grandTotal) ?></span>
                            </button>
                            <a href="cart.php" class="btn btn-link mt-2">Back to cart</a>
                        </div>
                    </div>
                </form>
            </div>
            <div class="col-lg-5">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">Order summary</h5>
                        <div class="list-group list-group-flush">
                            <?php foreach ($items as $item): ?>
                                <div class="list-group-item d-flex gap-3 justify-content-between align-items-start px-0">
                                    <img src="<?= htmlspecialchars($item['image'] ?? 'https://via.placeholder.com/80x80?text=Img') ?>" alt="<?= htmlspecialchars($item['name']) ?>" class="checkout-summary-img">
                                    <div class="flex-grow-1">
                                        <div class="fw-semibold"><?= htmlspecialchars($item['name']) ?></div>
                                        <div class="text-muted small">Qty: <?= $item['quantity'] ?> · <?= formatPrice((float) $item['price']) ?> each</div>
                                    </div>
                                    <div class="fw-semibold"><?= formatPrice((float) ($item['price'] * $item['quantity'])) ?></div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <div class="mt-3">
                            <div class="d-flex justify-content-between text-muted small">
                                <span>Subtotal</span>
                                <span data-checkout-subtotal="<?= htmlspecialchars((string) $subTotal) ?>"><?= formatPrice($subTotal) ?></span>
                            </div>
                            <div class="d-flex justify-content-between text-muted small">
                                <span>Shipping <span class="text-muted" data-checkout-shipping-label>(<?= htmlspecialchars($shippingMethods[$selectedShippingMethod]['label']) ?>)</span></span>
                                <span data-checkout-shipping><?= $shipping > 0 ? formatPrice($shipping) : 'Free' ?></span>
                            </div>
                            <div class="d-flex justify-content-between text-success small fw-medium">
                                <span>Estimated delivery</span>
                                <span data-checkout-delivery-date><?= date('d M Y', strtotime($estimatedDeliveryDate)) ?></span>
                            </div>
                            <hr>
                            <div class="d-flex justify-content-between fw-semibold fs-5">
                                <span>Total due</span>
                                <span data-checkout-grand-total><?= formatPrice($grandTotal) ?></span>
                            </div>
                            <div class="alert alert-info mt-3 mb-0 small">
                                <i class="bi bi-info-circle me-2"></i>
                                <?= htmlspecialchars($paymentMethods[$selectedPaymentMethod]['note']) ?>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card border-0 shadow-sm mt-3">
                    <div class="card-body small text-muted">
                        <p class="mb-2"><i class="bi bi-lock me-2 text-success"></i> Payments secured with industry-standard encryption.</p>
                        <p class="mb-2"><i class="bi bi-arrow-repeat me-2 text-success"></i> Free returns within 30 days of delivery.</p>
                        <p class="mb-0"><i class="bi bi-truck me-2 text-success"></i> Express delivery available in select regions.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
