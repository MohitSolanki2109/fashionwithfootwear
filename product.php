<?php
declare(strict_types=1);

$productId = (int) ($_GET['id'] ?? 0);

require_once __DIR__ . '/includes/bootstrap.php';

$productStmt = $pdo->prepare(
    "SELECT p.*, c.name AS category_name
     FROM products p
     LEFT JOIN categories c ON c.id = p.category_id
     WHERE p.id = :id AND p.is_active = 1"
);
$productStmt->execute([':id' => $productId]);
$product = $productStmt->fetch();

if (!$product) {
    $pageTitle = 'Product not found';
    require_once __DIR__ . '/includes/header.php';
    ?>
    <main class="py-5">
        <div class="container">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center py-5">
                    <i class="bi bi-bag-x display-4 text-muted mb-3"></i>
                    <h1 class="h3">Product not found</h1>
                    <p class="text-muted">This product is unavailable or has been removed.</p>
                    <a href="products.php" class="btn btn-gradient">Browse products</a>
                </div>
            </div>
        </div>
    </main>
    <?php include __DIR__ . '/includes/footer.php'; ?>
    <?php return; ?>
    <?php
}

$galleryStmt = $pdo->prepare(
    "SELECT image_path
     FROM product_images
     WHERE product_id = :product_id
     ORDER BY sort_order ASC, id ASC"
);
$galleryStmt->execute([':product_id' => $productId]);
$galleryImages = array_column($galleryStmt->fetchAll(), 'image_path');

$gallery = [];
foreach (array_merge([$product['image'] ?? null], $galleryImages) as $imagePath) {
    $imagePath = trim((string) $imagePath);
    if ($imagePath !== '' && !in_array($imagePath, $gallery, true)) {
        $gallery[] = $imagePath;
    }
}

if (empty($gallery)) {
    $gallery[] = null;
}

$relatedParams = [
    ':id' => $productId,
];
$relatedWhere = 'p.id <> :id AND p.is_active = 1';

if (!empty($product['category_id'])) {
    $relatedWhere .= ' AND p.category_id = :category_id';
    $relatedParams[':category_id'] = (int) $product['category_id'];
}

$relatedStmt = $pdo->prepare(
    "SELECT p.*, c.name AS category_name
     FROM products p
     LEFT JOIN categories c ON c.id = p.category_id
     WHERE {$relatedWhere}
     ORDER BY p.is_featured DESC, p.created_at DESC
     LIMIT 4"
);
$relatedStmt->execute($relatedParams);
$relatedProducts = $relatedStmt->fetchAll();

$pageTitle = $product['name'] . ' - Fashion with Footwear';
require_once __DIR__ . '/includes/header.php';
?>

<main class="py-5">
    <div class="container">
        <nav class="mb-4 small" aria-label="breadcrumb">
            <a href="products.php" class="text-decoration-none">Products</a>
            <span class="text-muted mx-2">/</span>
            <span class="text-muted"><?= htmlspecialchars($product['name']) ?></span>
        </nav>

        <section class="product-detail">
            <div class="product-detail__gallery">
                <div id="productGallery" class="carousel slide product-gallery-main" data-bs-ride="carousel" data-bs-interval="2500">
                    <div class="carousel-inner">
                        <?php foreach ($gallery as $index => $imagePath): ?>
                            <div class="carousel-item <?= $index === 0 ? 'active' : '' ?>">
                                <img src="<?= htmlspecialchars(imageSrc($imagePath, 'https://via.placeholder.com/700x560?text=Footwear', $basePath)) ?>" alt="<?= htmlspecialchars($product['name']) ?>">
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <?php if (count($gallery) > 1): ?>
                        <button class="carousel-control-prev" type="button" data-bs-target="#productGallery" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Previous</span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#productGallery" data-bs-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Next</span>
                        </button>
                    <?php endif; ?>
                </div>

                <?php if (count($gallery) > 1): ?>
                    <div class="product-gallery-thumbs" aria-label="Product gallery thumbnails">
                        <?php foreach ($gallery as $index => $imagePath): ?>
                            <button type="button" data-bs-target="#productGallery" data-bs-slide-to="<?= $index ?>" class="<?= $index === 0 ? 'active' : '' ?>" aria-label="Show image <?= $index + 1 ?>">
                                <img src="<?= htmlspecialchars(imageSrc($imagePath, 'https://via.placeholder.com/120x120?text=Img', $basePath)) ?>" alt="">
                            </button>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <div class="product-detail__info">
                <?php if ((int) $product['is_featured'] === 1): ?>
                    <span class="badge text-bg-warning mb-3">Featured</span>
                <?php endif; ?>
                <p class="text-muted mb-2"><?= htmlspecialchars($product['category_name'] ?? 'Footwear') ?></p>
                <h1><?= htmlspecialchars($product['name']) ?></h1>
                <p class="product-detail__price"><?= formatPrice((float) $product['price']) ?></p>
                <?php if ((int) $product['stock'] > 0 && (int) $product['stock'] <= 10): ?>
                    <p class="text-muted">Only <?= (int) $product['stock'] ?> left in stock</p>
                <?php endif; ?>
                <p class="product-detail__description"><?= nl2br(htmlspecialchars($product['description'] ?? '')) ?></p>

                <div class="product-detail__actions">
                    <form method="post" action="cart.php" class="product-detail__cart-form">
                        <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">
                        <?php $availableSizes = productSizes($product['sizes'] ?? null); ?>
                        <fieldset class="size-picker">
                            <legend class="visually-hidden">Select shoe size</legend>
                            <?php foreach ($availableSizes as $size): ?>
                                <input type="radio" name="selected_size" value="<?= htmlspecialchars($size) ?>" id="size-<?= (int) $product['id'] ?>-<?= htmlspecialchars($size) ?>" required>
                                <label for="size-<?= (int) $product['id'] ?>-<?= htmlspecialchars($size) ?>"><?= htmlspecialchars($size) ?></label>
                            <?php endforeach; ?>
                        </fieldset>
                        <div class="product-detail__purchase-controls">
                        <input type="number" name="quantity" value="1" min="1" max="<?= max(1, (int) $product['stock']) ?>" class="form-control product-detail__qty" aria-label="Quantity">
                        <button type="submit" name="action" value="add" class="btn btn-add-to-cart">
                            <i class="bi bi-cart-plus"></i>Add to Cart
                        </button>
                        </div>
                    </form>
                    <a href="wishlist.php?add=<?= (int) $product['id'] ?>" class="btn btn-outline-secondary product-detail__wishlist" aria-label="Add to wishlist" title="Add to wishlist">
                        <i class="bi bi-heart"></i>
                    </a>
                </div>
            </div>
        </section>

        <section class="py-5">
            <div class="d-flex justify-content-between align-items-center gap-3 mb-4">
                <h2 class="section-title text-start mb-0">Related products</h2>
                <?php if (!empty($product['category_id'])): ?>
                    <a href="products.php?category=<?= (int) $product['category_id'] ?>" class="btn btn-outline-dark">View category</a>
                <?php endif; ?>
            </div>

            <?php if (empty($relatedProducts)): ?>
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center py-4">
                        <p class="text-muted mb-0">No related products are available yet.</p>
                    </div>
                </div>
            <?php else: ?>
                <div class="row g-3">
                    <?php foreach ($relatedProducts as $related): ?>
                        <div class="col-lg-3 col-md-4 col-6">
                            <div class="product-card card h-100">
                                <a href="product.php?id=<?= (int) $related['id'] ?>" class="product-card__image-link">
                                    <img src="<?= htmlspecialchars(imageSrc($related['image'] ?? null, 'https://via.placeholder.com/400x220?text=Footwear', $basePath)) ?>" alt="<?= htmlspecialchars($related['name']) ?>">
                                </a>
                                <div class="card-body d-flex flex-column">
                                    <h5 class="card-title"><a href="product.php?id=<?= (int) $related['id'] ?>" class="text-decoration-none text-reset"><?= htmlspecialchars($related['name']) ?></a></h5>
                                    <p class="text-muted small mb-1"><?= htmlspecialchars($related['category_name'] ?? 'Footwear') ?></p>
                                    <p class="price mb-2"><?= formatPrice((float) $related['price']) ?></p>
                                    <a href="product.php?id=<?= (int) $related['id'] ?>" class="btn btn-outline-dark btn-sm mt-auto">View Details</a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>
    </div>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
