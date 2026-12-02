<?php
declare(strict_types=1);

$pageTitle = 'Fashion with Footwear | Premium Footwear E-commerce Store';
require_once __DIR__ . '/includes/header.php';

$featuredProductsStmt = $pdo->prepare(
    "SELECT p.*, c.name AS category_name
     FROM products p
     LEFT JOIN categories c ON c.id = p.category_id
     WHERE p.is_active = 1 AND p.is_featured = 1
     ORDER BY p.updated_at DESC
     LIMIT 6"
);
$featuredProductsStmt->execute();
$featuredProducts = $featuredProductsStmt->fetchAll();

$newArrivalsStmt = $pdo->prepare(
    "SELECT p.*, c.name AS category_name
     FROM products p
     LEFT JOIN categories c ON c.id = p.category_id
     WHERE p.is_active = 1
     ORDER BY p.created_at DESC
     LIMIT 6"
);
$newArrivalsStmt->execute();
$newArrivals = $newArrivalsStmt->fetchAll();

$categories = fetchCategoryTree($pdo);
 ?>

<main>
    <section class="hero-carousel mb-5">
        <div id="heroCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="3000">
            <div class="carousel-indicators">
                <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
                <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
        </div>
            <div class="carousel-inner">
                <div class="carousel-item active hero-slide--one">
                    <div class="container">
                        <span class="badge text-white mb-3">Premium Collection 2025</span>
                        <h1>Step into style with curated footwear for every occasion.</h1>
                        <p>Discover sneakers, formal wear and performance shoes handpicked for comfort and style. Free shipping on orders above ₹150.</p>
                        <div class="d-flex flex-column flex-sm-row gap-3 justify-content-center mt-4">
                            <a href="products.php" class="btn btn-add-to-cart px-4">Shop New Arrivals</a>
                            <a href="categories.php" class="btn btn-outline-light px-4">Browse Categories</a>
                        </div>
                    </div>
                </div>
                <div class="carousel-item hero-slide--two">
                    <div class="container">
                        <span class="badge text-white mb-3">Athletic Performance</span>
                        <h1>Engineered cushioning for peak performance on every run.</h1>
                        <p>Lightweight silhouettes, breathable uppers and responsive midsoles designed to move with you.</p>
                        <div class="d-flex flex-column flex-sm-row gap-3 justify-content-center mt-4">
                            <a href="products.php?category=<?= $categories[0]['id'] ?? '' ?>" class="btn btn-add-to-cart px-4">Shop Performance</a>
                            <a href="wishlist.php" class="btn btn-outline-light px-4">Save Favorites</a>
                        </div>
                    </div>
                </div>
                <div class="carousel-item hero-slide--three">
                    <div class="container">
                        <span class="badge text-white mb-3">Member exclusives</span>
                        <h1>Unlock limited drops & concierge styling with membership.</h1>
                        <p>Join our premium circle for early access, custom fitting guides and personal stylist recommendations.</p>
                        <div class="d-flex flex-column flex-sm-row gap-3 justify-content-center mt-4">
                            <a href="register.php" class="btn btn-add-to-cart px-4">Become a Member</a>
                            <a href="contact.php" class="btn btn-outline-light px-4">Talk to Concierge</a>
                        </div>
                    </div>
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="stats-card">
                        <div class="feature-icon mx-auto mb-3"><i class="bi bi-truck"></i></div>
                        <h5>Free Express Shipping</h5>
                        <p class="text-muted small">Complimentary 48-hour delivery on premium orders.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stats-card">
                        <div class="feature-icon mx-auto mb-3"><i class="bi bi-shield-check"></i></div>
                        <h5>Authenticity Guaranteed</h5>
                        <p class="text-muted small">Direct partnerships with leading footwear designers.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stats-card">
                        <div class="feature-icon mx-auto mb-3"><i class="bi bi-arrow-repeat"></i></div>
                        <h5>Easy Returns</h5>
                        <p class="text-muted small">30-day returns with concierge pick-up services.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <h2 class="section-title">Featured Collections</h2>
            <div class="row g-3">
                <?php foreach ($featuredProducts as $product): ?>
                    <div class="col-lg-3 col-md-4 col-6">
                        <div class="product-card card h-100">
                            <a href="product.php?id=<?= (int) $product['id'] ?>" class="product-card__image-link" aria-label="View <?= htmlspecialchars($product['name']) ?>">
                                <img src="<?= htmlspecialchars($product['image'] ?? 'https://via.placeholder.com/400x220?text=Footwear') ?>" alt="<?= htmlspecialchars($product['name']) ?>">
                            </a>
                            <div class="card-body">
                                <span class="badge badge-featured align-self-start">Featured</span>
                                <h5 class="card-title"><a href="product.php?id=<?= (int) $product['id'] ?>" class="text-decoration-none text-reset"><?= htmlspecialchars($product['name']) ?></a></h5>
                                <p class="text-muted small mb-1"><?= htmlspecialchars($product['category_name'] ?? 'Footwear') ?></p>
                                <p class="price mb-2"><?= formatPrice((float) $product['price']) ?></p>
                                <p class="card-text text-muted small flex-grow-1"><?= htmlspecialchars(mb_strimwidth($product['description'] ?? 'Premium footwear crafted with care.', 0, 120, '…')) ?></p>
                                <div class="d-flex gap-2">
                                    <a href="product.php?id=<?= (int) $product['id'] ?>" class="btn btn-outline-dark flex-grow-1">View Details</a>
                                    <a href="wishlist.php?add=<?= $product['id'] ?>" class="btn btn-outline-secondary" title="Save to wishlist"><i class="bi bi-heart"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="text-center mt-4">
                <a href="products.php" class="btn btn-outline-dark px-4">Explore Full Collection</a>
            </div>
        </div>
    </section>

    <section class="py-5 bg-white">
        <div class="container">
            <h2 class="section-title">Trending Categories</h2>
            <div class="row g-3">
                <?php foreach (array_slice($categories, 0, 6) as $category): ?>
                    <?php $subcategories = $category['children'] ?? []; ?>
                    <div class="col-lg-3 col-md-4 col-6">
                        <div class="category-card card text-center h-100">
                            <a href="products.php?category=<?= (int) $category['id'] ?>" class="product-card__image-link" aria-label="Browse <?= htmlspecialchars($category['name']) ?>">
                                <img src="<?= htmlspecialchars($category['image'] ?? 'https://via.placeholder.com/400x220?text=Category') ?>" class="card-img-top" alt="<?= htmlspecialchars($category['name']) ?>">
                            </a>
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title"><a href="products.php?category=<?= (int) $category['id'] ?>" class="text-decoration-none text-reset"><?= htmlspecialchars($category['name']) ?></a></h5>
                                <p class="card-text text-muted small"><?= htmlspecialchars(mb_strimwidth($category['description'] ?? 'Discover premium designs tailored to your lifestyle.', 0, 90, '…')) ?></p>
                                <?php if ($subcategories !== []): ?>
                                    <div class="category-sublist">
                                        <?php foreach ($subcategories as $subcategory): ?>
                                            <a href="products.php?category=<?= (int) $subcategory['id'] ?>" class="category-sublist__link"><?= htmlspecialchars($subcategory['name']) ?></a>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                                <a href="products.php?category=<?= $category['id'] ?>" class="btn btn-gradient mt-auto">View Collection</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <h2 class="section-title">New Arrivals</h2>
            <div class="row g-3">
                <?php foreach ($newArrivals as $product): ?>
                    <div class="col-lg-3 col-md-4 col-6">
                        <div class="product-card card h-100">
                            <a href="product.php?id=<?= (int) $product['id'] ?>" class="product-card__image-link" aria-label="View <?= htmlspecialchars($product['name']) ?>">
                                <img src="<?= htmlspecialchars($product['image'] ?? 'https://via.placeholder.com/400x220?text=New+Arrival') ?>" alt="<?= htmlspecialchars($product['name']) ?>">
                            </a>
                            <div class="card-body">
                                <span class="badge text-bg-primary align-self-start">New</span>
                                <h5 class="card-title"><a href="product.php?id=<?= (int) $product['id'] ?>" class="text-decoration-none text-reset"><?= htmlspecialchars($product['name']) ?></a></h5>
                                <p class="text-muted small mb-1"><?= htmlspecialchars($product['category_name'] ?? 'Footwear') ?></p>
                                <p class="price mb-2"><?= formatPrice((float) $product['price']) ?></p>
                                <p class="card-text text-muted small flex-grow-1"><?= htmlspecialchars(mb_strimwidth($product['description'] ?? '', 0, 120, '…')) ?></p>
                                <div class="d-flex gap-2">
                                    <a href="product.php?id=<?= (int) $product['id'] ?>" class="btn btn-light flex-grow-1">View Details</a>
                                    <a href="wishlist.php?add=<?= $product['id'] ?>" class="btn btn-outline-secondary" title="Save to wishlist"><i class="bi bi-heart"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <?php if (!isLoggedIn()): ?>
    <section class="py-5 bg-white">
        <div class="container">
            <div class="row g-4 align-items-center">
                <div class="col-lg-5">
                    <h2 class="section-title text-lg-start">How it works</h2>
                    <p class="text-muted">A luxury shopping experience built around comfort, personalization and swift delivery.</p>
                    <a href="register.php" class="btn btn-gradient mt-3">Create Account</a>
                </div>
                <div class="col-lg-7">
                    <div class="steps-timeline">
                        <div class="step">
                            <div class="feature-icon"><i class="bi bi-bag-heart"></i></div>
                            <div>
                                <h6 class="fw-semibold mb-1">Browse curated releases</h6>
                                <p class="text-muted small mb-0">Handpicked footwear with detailed fit guides and styling notes.</p>
                                </div>
                                </div>
                        <div class="step">
                            <div class="feature-icon"><i class="bi bi-phone"></i></div>
                            <div>
                                <h6 class="fw-semibold mb-1">Quick checkout</h6>
                                <p class="text-muted small mb-0">Secure payments with saved addresses for express processing.</p>
                            </div>
                        </div>
                        <div class="step">
                            <div class="feature-icon"><i class="bi bi-box-seam"></i></div>
                            <div>
                                <h6 class="fw-semibold mb-1">Fast doorstep delivery</h6>
                                <p class="text-muted small mb-0">Track your shipment in real-time with concierge support.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    </div>
                </div>
    </section>
    <?php endif; ?>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
