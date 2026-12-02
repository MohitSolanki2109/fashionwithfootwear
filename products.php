<?php
declare(strict_types=1);

$pageTitle = 'Shop Footwear';
require_once __DIR__ . '/includes/header.php';

$filters = [];
$params = [];

$allCategories = $pdo->query('SELECT id, parent_id, name FROM categories ORDER BY parent_id IS NULL DESC, name ASC')->fetchAll();
$categoryOptions = buildCategoryOptions($allCategories);

$selectedCategory = isset($_GET['category']) ? (int) $_GET['category'] : null;
$search = trim($_GET['q'] ?? '');
$sort = $_GET['sort'] ?? 'newest';
$minPrice = isset($_GET['min_price']) ? (float) $_GET['min_price'] : null;
$maxPrice = isset($_GET['max_price']) ? (float) $_GET['max_price'] : null;

function getFootwearSearchTerms(string $search): array
{
    $normalizedSearch = strtolower(trim(preg_replace('/\s+/', ' ', $search)));
    $terms = [];
    $stopWords = [
        'a', 'an', 'and', 'for', 'in', 'is', 'me', 'of', 'on', 'or', 'product',
        'products', 'show', 'store', 'the', 'to', 'with',
    ];
    $synonymGroups = [
        ['sneaker', 'sneakers', 'trainer', 'trainers', 'runner', 'runners', 'running', 'jogger', 'joggers', 'tennis', 'casual', 'athletic', 'athletics', 'sport', 'sports', 'sportswear', 'gym'],
        ['formal', 'dress', 'office', 'business', 'executive', 'oxford', 'oxfords', 'derby', 'derbies', 'brogue', 'brogues', 'leather', 'wedding', 'party'],
        ['loafer', 'loafers', 'slip on', 'slip-on', 'slipon', 'moccasin', 'moccasins'],
        ['boot', 'boots', 'hiking', 'trekking', 'trail', 'outdoor', 'work', 'chelsea', 'ankle', 'rugged'],
        ['sandal', 'sandals', 'slide', 'slides', 'slipper', 'slippers', 'open toe', 'open-toe'],
        ['heel', 'heels', 'pump', 'pumps', 'stiletto', 'stilettos', 'wedge', 'wedges'],
        ['men', 'mens', "men's", 'male', 'gent', 'gents'],
        ['kid', 'kids', 'child', 'children', 'boy', 'boys', 'girl', 'girls'],
    ];

    $addTerm = static function (string $term) use (&$terms, $stopWords): void {
        $term = strtolower(trim($term));

        if ($term === '' || in_array($term, $stopWords, true)) {
            return;
        }

        $terms[$term] = $term;
    };

    $addTerm($normalizedSearch);

    foreach (preg_split('/[^a-z0-9\']+/i', $normalizedSearch) ?: [] as $token) {
        $addTerm($token);
    }

    foreach ($synonymGroups as $group) {
        foreach ($group as $synonym) {
            $escapedSynonym = preg_quote($synonym, '/');
            $matchesSynonym = str_contains($synonym, ' ') || str_contains($synonym, '-')
                ? str_contains($normalizedSearch, $synonym)
                : (bool) preg_match("/(^|[^a-z0-9']){$escapedSynonym}($|[^a-z0-9'])/", $normalizedSearch);

            if ($matchesSynonym) {
                foreach ($group as $relatedTerm) {
                    $addTerm($relatedTerm);
                }
                break;
            }
        }
    }

    if (isset($terms['shoe']) || isset($terms['shoes']) || isset($terms['footwear'])) {
        unset($terms['shoe'], $terms['shoes'], $terms['footwear']);
    }

    return array_values($terms);
}

if ($selectedCategory) {
    $categoryIds = getCategoryFilterIds($pdo, $selectedCategory);
    $categoryPlaceholders = [];

    foreach ($categoryIds as $index => $categoryId) {
        $placeholder = ':category_id_' . $index;
        $categoryPlaceholders[] = $placeholder;
        $params[$placeholder] = $categoryId;
    }

    $filters[] = 'p.category_id IN (' . implode(', ', $categoryPlaceholders) . ')';
}

if ($search !== '') {
    $searchFilters = [];

    foreach (getFootwearSearchTerms($search) as $index => $term) {
        $namePlaceholder = ':search_name_' . $index;
        $descriptionPlaceholder = ':search_description_' . $index;
        $categoryPlaceholder = ':search_category_' . $index;
        $categoryDescriptionPlaceholder = ':search_category_description_' . $index;

        $searchFilters[] = "(p.name LIKE {$namePlaceholder}
            OR p.description LIKE {$descriptionPlaceholder}
            OR c.name LIKE {$categoryPlaceholder}
            OR c.description LIKE {$categoryDescriptionPlaceholder})";

        $likeTerm = '%' . $term . '%';
        $params[$namePlaceholder] = $likeTerm;
        $params[$descriptionPlaceholder] = $likeTerm;
        $params[$categoryPlaceholder] = $likeTerm;
        $params[$categoryDescriptionPlaceholder] = $likeTerm;
    }

    if ($searchFilters) {
        $filters[] = '(' . implode(' OR ', $searchFilters) . ')';
    }
}

if ($minPrice !== null) {
    $filters[] = 'p.price >= :min_price';
    $params[':min_price'] = $minPrice;
}

if ($maxPrice !== null && $maxPrice > 0) {
    $filters[] = 'p.price <= :max_price';
    $params[':max_price'] = $maxPrice;
}

$orderBy = match ($sort) {
    'price_low_high' => 'p.price ASC',
    'price_high_low' => 'p.price DESC',
    'popular'        => 'p.is_featured DESC, p.updated_at DESC',
    default          => 'p.created_at DESC',
};

$whereClause = $filters ? 'AND ' . implode(' AND ', $filters) : '';

$productsStmt = $pdo->prepare(
    "SELECT p.*, c.name AS category_name
     FROM products p
     LEFT JOIN categories c ON c.id = p.category_id
     WHERE p.is_active = 1
     {$whereClause}
     ORDER BY {$orderBy}"
);
$productsStmt->execute($params);
$products = $productsStmt->fetchAll();
$isUnavailableSearch = $search !== '' && count($products) === 0;

$addedToCart = isset($_GET['added']) && $_GET['added'] === '1';
$addedToWishlist = isset($_GET['wish']) && $_GET['wish'] === '1';

$displayName = $_SESSION['username'] ?? 'Guest';
$wishlistCount = 0;
$cartItemCount = getCartItemCount($pdo);

if (isLoggedIn()) {
    $wishlistStmt = $pdo->prepare("SELECT COUNT(*) FROM wishlist WHERE user_id = :user_id");
    $wishlistStmt->execute([':user_id' => $_SESSION['user_id']]);
    $wishlistCount = (int) $wishlistStmt->fetchColumn();
}

if ($isUnavailableSearch): ?>
<main class="products-empty-state">
    <div class="container">
        <div class="products-empty-state__content">
            <div class="products-empty-state__icon">
                <i class="bi bi-bag-x"></i>
            </div>
            <h1>Product is unavailable in this store</h1>
            <p>We could not find a match for "<?= htmlspecialchars($search) ?>". Try a different product name or browse the full collection.</p>
            <a href="products.php" class="btn btn-gradient">Browse available products</a>
        </div>
    </div>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
<?php return; ?>
<?php endif; ?>


<main class="py-5">
<div class="container">
        <section class="dashboard-hero mb-5">
            <div class="row g-4 align-items-center">
                <div class="col-lg-8">
                    <h1>Welcome back, <?= htmlspecialchars($displayName) ?> 👟</h1>
                    <p>Explore the latest drops, manage your collection, and check out what’s trending right now.</p>
                    <?php if (!isAdmin()): ?>
                        <div class="dashboard-quick">
                            <a href="cart.php" class="dashboard-chip">
                                <i class="bi bi-bag-check"></i>
                                Cart · <?= $cartItemCount ?>
                            </a>
                            <a href="wishlist.php" class="dashboard-chip">
                                <i class="bi bi-heart"></i>
                                Wishlist · <?= $wishlistCount ?>
                            </a>
                            <a href="orders.php" class="dashboard-chip">
                                <i class="bi bi-receipt"></i>
                                Orders
                            </a>
                            <a href="profile.php" class="dashboard-chip">
                                <i class="bi bi-person"></i>
                                Profile
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <div class="text-muted small">Featured picks curated for you</div>
                    <div class="display-6 fw-semibold"><?= count($products) ?> Products</div>
                </div>
            </div>
        </section>

        <header class="mb-4 text-center">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-start gap-3">
                <div class="text-md-start">
                    <h2 class="section-title text-md-start mb-2">Discover premium footwear</h2>
                    <p class="text-muted mb-0">Refine by category, price or search to find the perfect pair.</p>
                </div>
                <button class="btn btn-outline-dark filter-toggle ms-md-auto" type="button" data-bs-toggle="collapse" data-bs-target="#productFilters" aria-expanded="false" aria-controls="productFilters">
                    <i class="bi bi-funnel"></i> Filters
                </button>
            </div>
            <?php if ($addedToCart): ?>
                <div class="alert alert-success auto-dismiss mx-auto" role="alert" style="max-width:600px">
                    Item added to cart successfully.
                </div>
            <?php endif; ?>
            <?php if ($addedToWishlist): ?>
                <div class="alert alert-success auto-dismiss mx-auto" role="alert" style="max-width:600px">
                    Saved to your wishlist.
                </div>
            <?php endif; ?>
        </header>

        <div class="collapse filter-collapse mb-4" id="productFilters">
            <div class="filter-panel">
                <form method="get" class="row g-3 align-items-end">
                        <div class="col-md-6 col-xl-3">
                            <label class="form-label">Category</label>
                            <select name="category" class="form-select">
                                <option value="">All categories</option>
                                <?php foreach ($categoryOptions as $category): ?>
                                    <option value="<?= $category['id'] ?>" <?= $selectedCategory === (int) $category['id'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($category['label']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6 col-xl-3">
                            <label class="form-label">Search</label>
                            <input type="text" name="q" class="form-control" value="<?= htmlspecialchars($search) ?>" placeholder="E.g. sneakers, leather">
                        </div>
                        <div class="col-md-6 col-xl-2">
                                <label class="form-label">Min Price</label>
                                <input type="number" step="0.01" name="min_price" class="form-control" value="<?= $minPrice !== null ? htmlspecialchars((string) $minPrice) : '' ?>">
                        </div>
                        <div class="col-md-6 col-xl-2">
                                <label class="form-label">Max Price</label>
                                <input type="number" step="0.01" name="max_price" class="form-control" value="<?= $maxPrice !== null ? htmlspecialchars((string) $maxPrice) : '' ?>">
                        </div>
                        <div class="col-md-6 col-xl-2">
                            <label class="form-label">Sort by</label>
                            <select name="sort" class="form-select">
                                <option value="newest" <?= $sort === 'newest' ? 'selected' : '' ?>>Newest arrivals</option>
                                <option value="price_low_high" <?= $sort === 'price_low_high' ? 'selected' : '' ?>>Price: Low to High</option>
                                <option value="price_high_low" <?= $sort === 'price_high_low' ? 'selected' : '' ?>>Price: High to Low</option>
                                <option value="popular" <?= $sort === 'popular' ? 'selected' : '' ?>>Featured</option>
                            </select>
                        </div>
                        <div class="col-12 d-flex flex-wrap justify-content-end gap-2">
                            <button type="submit" class="btn btn-gradient">Apply filters</button>
                            <a href="products.php" class="btn btn-outline-secondary">Reset</a>
                        </div>
                    </form>
            </div>
        </div>

        <div class="row g-4 mb-4">
            <div class="col-12">
                <?php if (count($products) === 0): ?>
                    <div class="card border-0 shadow-sm">
                        <div class="card-body text-center py-5">
                            <i class="bi bi-emoji-frown display-4 text-muted mb-3"></i>
                            <h4>No products found</h4>
                            <p class="text-muted">Try removing some filters or search for another term.</p>
                            <a href="products.php" class="btn btn-gradient mt-2">Browse all products</a>
                        </div>
                    </div>
                <?php else: ?>
  <div class="row g-3">
    <?php foreach ($products as $product): ?>
                            <div class="col-lg-3 col-md-4 col-6">
                                <div class="product-card card h-100">
                                    <a href="product.php?id=<?= (int) $product['id'] ?>" class="product-card__image-link" aria-label="View <?= htmlspecialchars($product['name']) ?>">
                                        <img src="<?= htmlspecialchars(imageSrc($product['image'] ?? null, 'https://via.placeholder.com/400x220?text=Footwear', $basePath)) ?>" alt="<?= htmlspecialchars($product['name']) ?>">
                                    </a>
                                    <div class="card-body d-flex flex-column">
                                        <?php if ((int) $product['is_featured'] === 1): ?>
                                            <span class="badge text-bg-warning align-self-start mb-2">Featured</span>
                                        <?php endif; ?>
                                        <h5 class="card-title"><a href="product.php?id=<?= (int) $product['id'] ?>" class="text-decoration-none text-reset"><?= htmlspecialchars($product['name']) ?></a></h5>
                                        <p class="text-muted small mb-1"><?= htmlspecialchars($product['category_name'] ?? 'Footwear') ?></p>
                                        <p class="price mb-2"><?= formatPrice((float) $product['price']) ?></p>
                                        <p class="text-muted small mb-2">Sizes: <?= htmlspecialchars(implode(', ', productSizes($product['sizes'] ?? null)) ?: 'Not set') ?></p>
                                        <p class="card-text text-muted small flex-grow-1"><?= htmlspecialchars(mb_strimwidth($product['description'] ?? '', 0, 110, '…')) ?></p>
                                        <div class="d-flex gap-2">
                                            <a href="product.php?id=<?= (int) $product['id'] ?>" class="btn btn-outline-dark flex-grow-1">View Details</a>
                                            <a href="wishlist.php?add=<?= $product['id'] ?>" class="btn btn-outline-secondary" title="Save to wishlist"><i class="bi bi-heart"></i></a>
                                        </div>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
                <?php endif; ?>
            </div>
  </div>
</div>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
