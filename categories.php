<?php
declare(strict_types=1);

$pageTitle = 'Shop by Categories';
require_once __DIR__ . '/includes/header.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['addCategory'])) {
    requireAdmin();

    $name = trim($_POST['name']);
    $image = trim($_POST['image']);
    $description = trim($_POST['description'] ?? '');

    if ($name === '') {
        $errors[] = 'Category name is required.';
    } else {
        $duplicateStmt = $pdo->prepare('SELECT COUNT(*) FROM categories WHERE name = :name AND parent_id IS NULL');
        $duplicateStmt->execute([':name' => $name]);

        if ((int) $duplicateStmt->fetchColumn() > 0) {
            $errors[] = 'A top-level category with this name already exists.';
        }
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare(
            "INSERT INTO categories (name, slug, description, image)
             VALUES (:name, :slug, :description, :image)"
        );
        $stmt->execute([
            ':name'        => $name,
            ':slug'        => generateSlug($name . '-' . uniqid()),
            ':description' => $description,
            ':image'       => $image ?: null,
        ]);
        redirect('categories.php?created=1');
    }
}

$categories = fetchCategoryTree($pdo);
?>

<main class="py-5">
    <div class="container">
        <header class="page-header">
            <h2 class="section-title">Shop by Categories</h2>
            <p class="text-muted">Browse main categories and jump into subcategories to find the right footwear faster.</p>
            <?php if (isset($_GET['created'])): ?>
                <div class="alert alert-success auto-dismiss">Category added successfully.</div>
            <?php endif; ?>
            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger"><ul class="mb-0"><?php foreach ($errors as $error): ?><li><?= htmlspecialchars($error) ?></li><?php endforeach; ?></ul></div>
            <?php endif; ?>
        </header>

        <?php if (isAdmin()): ?>
            <div class="card mb-5 border-0 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Add category</h5>
                    <form method="post" class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label fw-medium">Name</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        <div class="col-md-5">
                            <label class="form-label fw-medium">Image URL</label>
                            <input type="url" name="image" class="form-control" placeholder="https://example.com/image.jpg">
                        </div>
                        <div class="col-md-12">
                            <label class="form-label fw-medium">Description</label>
                            <textarea name="description" rows="2" class="form-control" placeholder="Tell shoppers what makes this category special."></textarea>
                        </div>
                        <div class="col-md-3 d-grid">
                            <button type="submit" name="addCategory" class="btn btn-gradient">
                                <i class="bi bi-plus-circle me-2"></i>Add category
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        <?php endif; ?>

        <div class="row g-3">
            <?php foreach ($categories as $category): ?>
                <?php $subcategories = $category['children'] ?? []; ?>
                <div class="col-lg-3 col-md-4 col-6">
                    <div class="category-card card h-100">
                        <a href="products.php?category=<?= (int) $category['id'] ?>" class="product-card__image-link" aria-label="Browse <?= htmlspecialchars($category['name']) ?>">
                            <img src="<?= htmlspecialchars($category['image'] ?? 'https://via.placeholder.com/400x220?text=Category') ?>" alt="<?= htmlspecialchars($category['name']) ?>">
                        </a>
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title"><a href="products.php?category=<?= (int) $category['id'] ?>" class="text-decoration-none text-reset"><?= htmlspecialchars($category['name']) ?></a></h5>
                            <p class="text-muted small"><?= htmlspecialchars(mb_strimwidth($category['description'] ?? 'Discover bestsellers in this category.', 0, 90, '…')) ?></p>
                            <?php if ($subcategories !== []): ?>
                                <div class="category-sublist mb-2">
                                    <?php foreach ($subcategories as $subcategory): ?>
                                        <a href="products.php?category=<?= (int) $subcategory['id'] ?>" class="category-sublist__link"><?= htmlspecialchars($subcategory['name']) ?></a>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                            <a href="products.php?category=<?= $category['id'] ?>" class="btn btn-view mt-auto">
                                <i class="bi bi-eye me-1"></i>View all products
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
