<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';
requireLogin();

// Redirect admin users to admin panel
if (isAdmin()) {
    redirect('admin/index.php');
}

$pageTitle = 'Your Cart';

$userId = (int) $_SESSION['user_id'];
$cartMessage = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? 'add';
    $productId = isset($_POST['product_id']) ? (int) $_POST['product_id'] : 0;
    $cartItemId = isset($_POST['cart_item_id']) ? (int) $_POST['cart_item_id'] : 0;
    $selectedSize = trim($_POST['selected_size'] ?? '');
    $quantity = isset($_POST['quantity']) ? max(1, (int) $_POST['quantity']) : 1;

    if ($action === 'clear') {
        $pdo->prepare('DELETE FROM cart_items WHERE user_id = :user_id')->execute([':user_id' => $userId]);
        redirect('cart.php?cleared=1');
    }

    if ($action === 'add' && $productId > 0) {
        $productStmt = $pdo->prepare('SELECT id, price, stock, sizes FROM products WHERE id = :id AND is_active = 1');
        $productStmt->execute([':id' => $productId]);
        $product = $productStmt->fetch();

        if (!$product) {
            redirect('cart.php?error=invalid');
        }
        if (!in_array($selectedSize, productSizes($product['sizes'] ?? null), true)) {
            redirect('cart.php?error=size');
        }

        $availableStock = (int) $product['stock'];
        if ($availableStock <= 0) {
            redirect('cart.php?error=outofstock');
        }
        $existingStmt = $pdo->prepare(
            'SELECT quantity FROM cart_items WHERE user_id = :user_id AND product_id = :product_id AND selected_size = :selected_size'
        );
        $existingStmt->execute([
            ':user_id' => $userId,
            ':product_id' => $productId,
            ':selected_size' => $selectedSize,
        ]);
        $existingQuantity = (int) ($existingStmt->fetchColumn() ?: 0);
        if ($existingQuantity + $quantity > $availableStock) {
            redirect('cart.php?error=stock');
        }
    }

    switch ($action) {
        case 'add':
            if ($productId <= 0) {
                redirect('cart.php?error=invalid');
            }
            $stmt = $pdo->prepare(
                "INSERT INTO cart_items (user_id, product_id, selected_size, quantity)
                 VALUES (:user_id, :product_id, :selected_size, :quantity)
                 ON DUPLICATE KEY UPDATE quantity = quantity + VALUES(quantity)"
            );
            $stmt->execute([
                ':user_id'       => $userId,
                ':product_id'    => $productId,
                ':selected_size' => $selectedSize,
                ':quantity'      => $quantity,
            ]);
            redirect('cart.php?added=1');

        case 'update':
            if ($cartItemId <= 0) {
                redirect('cart.php?error=invalid');
            }
            $cartProductStmt = $pdo->prepare(
                'SELECT p.stock FROM cart_items ci JOIN products p ON p.id = ci.product_id WHERE ci.id = :id AND ci.user_id = :user_id'
            );
            $cartProductStmt->execute([':id' => $cartItemId, ':user_id' => $userId]);
            $cartProduct = $cartProductStmt->fetch();
            if (!$cartProduct) {
                redirect('cart.php?error=invalid');
            }
            if ((int) $cartProduct['stock'] <= 0) {
                redirect('cart.php?error=outofstock');
            }
            if ($quantity > (int) $cartProduct['stock']) {
                redirect('cart.php?error=stock');
            }
            $stmt = $pdo->prepare(
                'UPDATE cart_items SET quantity = :quantity WHERE id = :id AND user_id = :user_id'
            );
            $stmt->execute([':quantity' => $quantity, ':id' => $cartItemId, ':user_id' => $userId]);
            redirect('cart.php?updated=1');

        case 'remove':
            if ($cartItemId <= 0) {
                redirect('cart.php?error=invalid');
            }
            $stmt = $pdo->prepare('DELETE FROM cart_items WHERE id = :id AND user_id = :user_id');
            $stmt->execute([':id' => $cartItemId, ':user_id' => $userId]);
            redirect('cart.php?removed=1');
    }
}

$cartStmt = $pdo->prepare(
    "SELECT ci.id AS cart_item_id, ci.quantity, ci.selected_size, p.*
     FROM cart_items ci
     JOIN products p ON p.id = ci.product_id
     WHERE ci.user_id = :user_id"
);
$cartStmt->execute([':user_id' => $userId]);
$items = $cartStmt->fetchAll();

$subTotal = 0.0;
foreach ($items as $item) {
    $subTotal += $item['price'] * $item['quantity'];
}

$shipping = $subTotal > 0 ? 12.50 : 0.0;
$grandTotal = $subTotal + $shipping;

$pageTitle = 'Your Cart';
require_once __DIR__ . '/includes/header.php';
?>

<main class="py-5">
    <div class="container">
        <header class="mb-4">
            <h1 class="section-title text-center text-lg-start">Your shopping cart</h1>
            <p class="text-muted text-center text-lg-start">Review items before checkout. Quantities update instantly.</p>
        </header>

        <?php if (isset($_GET['added'])): ?>
            <div class="alert alert-success auto-dismiss">Item added to cart.</div>
        <?php elseif (isset($_GET['removed'])): ?>
            <div class="alert alert-warning auto-dismiss">Item removed from cart.</div>
        <?php elseif (isset($_GET['cleared'])): ?>
            <div class="alert alert-info auto-dismiss">Cart cleared.</div>
        <?php elseif (isset($_GET['updated'])): ?>
            <div class="alert alert-success auto-dismiss">Quantity updated.</div>
        <?php elseif (isset($_GET['error'])): ?>
            <?php
            $errorKey = $_GET['error'];
            $errorMessage = match ($errorKey) {
                'invalid'    => 'We could not find that product. Please refresh and try again.',
                'outofstock' => 'This item is currently out of stock.',
                'stock'      => 'The requested quantity is not available. Reduce the quantity to match current stock before continuing.',
                'size'       => 'Please select an available shoe size before adding the item.',
                'empty'      => 'Your cart is empty. Add items before checking out.',
                default      => 'Unable to modify cart. Please try again.',
            };
            ?>
            <div class="alert alert-danger auto-dismiss"><?= htmlspecialchars($errorMessage) ?></div>
        <?php endif; ?>

        <?php if (empty($items)): ?>
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center py-5">
                    <i class="bi bi-bag-x display-4 text-muted mb-3"></i>
                    <h4>Your cart is empty</h4>
                    <p class="text-muted">Explore our latest collection and add something you love.</p>
                    <a href="products.php" class="btn btn-gradient mt-3">Browse products</a>
                </div>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <?php foreach ($items as $item): ?>
                                <div class="d-flex flex-column flex-md-row align-items-md-center border-bottom py-4 gap-3">
                                    <img src="<?= htmlspecialchars($item['image'] ?? 'https://via.placeholder.com/160x160?text=Footwear') ?>" alt="<?= htmlspecialchars($item['name']) ?>" class="rounded" style="width:120px;height:120px;object-fit:cover;">
                                    <div class="flex-grow-1">
                                        <h5 class="mb-1"><?= htmlspecialchars($item['name']) ?></h5>
                                        <p class="text-muted small mb-2">Size: <?= htmlspecialchars($item['selected_size']) ?></p>
                                        <p class="text-muted small mb-2"><?= htmlspecialchars(mb_strimwidth($item['description'] ?? '', 0, 120, '…')) ?></p>
                                        <div class="d-flex flex-column flex-sm-row align-items-sm-center gap-3">
                                            <form method="post" class="d-flex align-items-center gap-2">
                                                <input type="hidden" name="cart_item_id" value="<?= $item['cart_item_id'] ?>">
                                                <input type="number" name="quantity" min="1" max="<?= (int) $item['stock'] ?>" value="<?= $item['quantity'] ?>" class="form-control" style="width:90px;">
                                                <button type="submit" name="action" value="update" class="btn btn-outline-secondary btn-sm">Update</button>
                                            </form>
                                            <form method="post">
                                                <input type="hidden" name="cart_item_id" value="<?= $item['cart_item_id'] ?>">
                                                <button type="submit" name="action" value="remove" class="btn btn-link text-danger p-0">Remove</button>
                                            </form>
                                        </div>
                                    </div>
                                    <div class="text-end">
                                        <div class="fw-semibold"><?= formatPrice((float) $item['price']) ?></div>
                                        <div class="text-muted small">Subtotal: <?= formatPrice((float) ($item['price'] * $item['quantity'])) ?></div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title">Order summary</h5>
                            <div class="d-flex justify-content-between text-muted small mb-2">
                                <span>Subtotal</span>
                                <span><?= formatPrice($subTotal) ?></span>
                            </div>
                            <div class="d-flex justify-content-between text-muted small mb-2">
                                <span>Shipping</span>
                                <span><?= $shipping > 0 ? formatPrice($shipping) : 'Free' ?></span>
                            </div>
                            <hr>
                            <div class="d-flex justify-content-between fw-semibold">
                                <span>Total</span>
                                <span><?= formatPrice($grandTotal) ?></span>
                            </div>
                            <div class="d-grid mt-4">
                                <a href="checkout.php" class="btn btn-gradient btn-lg">Proceed to Checkout</a>
                                <form method="post" class="mt-3">
                                    <button type="submit" name="action" value="clear" class="btn btn-outline-secondary w-100">Clear cart</button>
                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="card border-0 shadow-sm mt-3">
                        <div class="card-body small text-muted">
                            <p class="mb-2"><i class="bi bi-check-circle me-2 text-success"></i>Secure checkout powered by SSL.</p>
                            <p class="mb-2"><i class="bi bi-arrow-repeat me-2 text-success"></i>Free returns within 30 days.</p>
                            <p class="mb-0"><i class="bi bi-truck me-2 text-success"></i>Express shipping for premium members.</p>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
