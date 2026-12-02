<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';
requireAdmin('login.php');

$pageTitle = 'Admin - Manage Products';

$errors = [];
$success = null;

function uploadProductImages(array $fileInput, array &$errors): array
{
    $uploadedPaths = [];

    if (empty($fileInput['name'])) {
        return $uploadedPaths;
    }

    $names = is_array($fileInput['name']) ? $fileInput['name'] : [$fileInput['name']];
    $tmpNames = is_array($fileInput['tmp_name']) ? $fileInput['tmp_name'] : [$fileInput['tmp_name']];
    $errorsList = is_array($fileInput['error']) ? $fileInput['error'] : [$fileInput['error']];

    $uploadDir = __DIR__ . '/../uploads/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp', 'gif'];

    foreach ($names as $index => $originalName) {
        if ($originalName === '' || ($errorsList[$index] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            continue;
        }

        if (($errorsList[$index] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
            $errors[] = 'One of the selected images could not be uploaded.';
            continue;
        }

        $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
        if (!in_array($extension, $allowedExtensions, true)) {
            $errors[] = 'Only JPG, PNG, WEBP and GIF images are allowed.';
            continue;
        }

        $fileName = uniqid('', true) . '_' . preg_replace('/[^A-Za-z0-9\.\-_]/', '_', $originalName);
        $targetPath = $uploadDir . $fileName;

        if (move_uploaded_file($tmpNames[$index], $targetPath)) {
            $uploadedPaths[] = 'uploads/' . $fileName;
        } else {
            $errors[] = 'Failed to upload image.';
        }
    }

    return $uploadedPaths;
}

function insertProductImages(PDO $pdo, int $productId, array $imagePaths): void
{
    if (empty($imagePaths)) {
        return;
    }

    $sortStmt = $pdo->prepare("SELECT COALESCE(MAX(sort_order), -1) + 1 FROM product_images WHERE product_id = :product_id");
    $sortStmt->execute([':product_id' => $productId]);
    $sortOrder = (int) $sortStmt->fetchColumn();

    $stmt = $pdo->prepare(
        "INSERT INTO product_images (product_id, image_path, sort_order)
         VALUES (:product_id, :image_path, :sort_order)"
    );

    foreach ($imagePaths as $imagePath) {
        $stmt->execute([
            ':product_id'  => $productId,
            ':image_path'  => $imagePath,
            ':sort_order'  => $sortOrder++,
        ]);
    }
}

$categoriesStmt = $pdo->query("SELECT id, parent_id, name FROM categories ORDER BY parent_id IS NOT NULL, name ASC");
$categories = $categoriesStmt->fetchAll();
$categoryOptions = buildCategoryOptions($categories);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_product'])) {
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $price = max(0, (float) $_POST['price']);
    $stock = max(0, (int) $_POST['stock']);
    $sizes = array_values(array_intersect(['6', '7', '8', '9', '10', '11', '12'], $_POST['sizes'] ?? []));
    $categoryId = (int) ($_POST['category_id'] ?? 0);
    $isFeatured = isset($_POST['is_featured']) ? 1 : 0;
    $isActive = 1;
    $primaryImages = uploadProductImages($_FILES['image'] ?? [], $errors);
    $galleryImages = uploadProductImages($_FILES['gallery_images'] ?? [], $errors);
    $imagePath = $primaryImages[0] ?? $galleryImages[0] ?? null;

    if ($name === '') {
        $errors[] = 'Product name is required.';
    }
    if ($price <= 0) {
        $errors[] = 'Please provide a valid price.';
    }
    if (empty($sizes)) {
        $errors[] = 'Select at least one available shoe size.';
    }

    if (empty($errors)) {
        $pdo->beginTransaction();
        $stmt = $pdo->prepare(
            "INSERT INTO products (category_id, name, slug, description, price, stock, sizes, image, is_featured, is_active)
             VALUES (:category_id, :name, :slug, :description, :price, :stock, :sizes, :image, :is_featured, :is_active)"
        );
        $stmt->execute([
            ':category_id' => $categoryId ?: null,
            ':name'        => $name,
            ':slug'        => generateSlug($name . '-' . uniqid()),
            ':description' => $description,
            ':price'       => $price,
            ':stock'       => $stock,
            ':sizes'       => json_encode($sizes),
            ':image'       => $imagePath,
            ':is_featured' => $isFeatured,
            ':is_active'   => $isActive,
        ]);
        $productId = (int) $pdo->lastInsertId();
        insertProductImages($pdo, $productId, array_values(array_filter(array_merge($primaryImages, $galleryImages))));
        $pdo->commit();
        $success = 'Product created successfully.';
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_product'])) {
    $productId = (int) $_POST['id'];
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $price = max(0, (float) $_POST['price']);
    $stock = max(0, (int) $_POST['stock']);
    $sizes = array_values(array_intersect(['6', '7', '8', '9', '10', '11', '12'], $_POST['sizes'] ?? []));
    $categoryId = (int) ($_POST['category_id'] ?? 0);
    $isFeatured = isset($_POST['is_featured']) ? 1 : 0;
    $isActive = 1;
    $imagePath = $_POST['existing_image'] ?? null;
    $primaryImages = uploadProductImages($_FILES['image'] ?? [], $errors);
    $galleryImages = uploadProductImages($_FILES['gallery_images'] ?? [], $errors);
    if (!empty($primaryImages)) {
        $imagePath = $primaryImages[0];
    }

    if ($name === '') {
        $errors[] = 'Product name is required.';
    }
    if ($price <= 0) {
        $errors[] = 'Please provide a valid price.';
    }
    if (empty($sizes)) {
        $errors[] = 'Select at least one available shoe size.';
    }

    if (empty($errors)) {
        $pdo->beginTransaction();
        $stmt = $pdo->prepare(
            "UPDATE products
             SET category_id = :category_id,
                 name = :name,
                 description = :description,
                 price = :price,
                 stock = :stock,
                 sizes = :sizes,
                 image = :image,
                 is_featured = :is_featured,
                 is_active = :is_active
             WHERE id = :id"
        );
        $stmt->execute([
            ':category_id' => $categoryId ?: null,
            ':name'        => $name,
            ':description' => $description,
            ':price'       => $price,
            ':stock'       => $stock,
            ':sizes'       => json_encode($sizes),
            ':image'       => $imagePath,
            ':is_featured' => $isFeatured,
            ':is_active'   => $isActive,
            ':id'          => $productId,
        ]);
        insertProductImages($pdo, $productId, array_values(array_filter(array_merge($primaryImages, $galleryImages))));
        $pdo->commit();
        $success = 'Product updated successfully.';
    }
}

if (isset($_GET['delete_image'])) {
    $imageId = (int) $_GET['delete_image'];
    $stmt = $pdo->prepare("SELECT product_id, image_path FROM product_images WHERE id = :id");
    $stmt->execute([':id' => $imageId]);
    $image = $stmt->fetch();

    if ($image) {
        $pdo->prepare("DELETE FROM product_images WHERE id = :id")->execute([':id' => $imageId]);
        $primaryStmt = $pdo->prepare("SELECT image FROM products WHERE id = :id");
        $primaryStmt->execute([':id' => $image['product_id']]);
        if ((string) $primaryStmt->fetchColumn() === (string) $image['image_path']) {
            $nextStmt = $pdo->prepare("SELECT image_path FROM product_images WHERE product_id = :product_id ORDER BY sort_order ASC, id ASC LIMIT 1");
            $nextStmt->execute([':product_id' => $image['product_id']]);
            $pdo->prepare("UPDATE products SET image = :image WHERE id = :id")->execute([
                ':image' => $nextStmt->fetchColumn() ?: null,
                ':id'    => $image['product_id'],
            ]);
        }
        redirect('products.php#product-' . (int) $image['product_id']);
    }
}

if (isset($_GET['delete'])) {
    $productId = (int) $_GET['delete'];
    $pdo->prepare("DELETE FROM products WHERE id = :id")->execute([':id' => $productId]);
    redirect('products.php?deleted=1');
}

$productsStmt = $pdo->query(
    "SELECT p.*, c.name AS category_name
     FROM products p
     LEFT JOIN categories c ON c.id = p.category_id
     ORDER BY p.created_at DESC"
);
$products = $productsStmt->fetchAll();

$productImages = [];
if (!empty($products)) {
    $ids = array_map('intval', array_column($products, 'id'));
    $imageStmt = $pdo->query(
        "SELECT * FROM product_images
         WHERE product_id IN (" . implode(',', $ids) . ")
         ORDER BY product_id ASC, sort_order ASC, id ASC"
    );
    foreach ($imageStmt->fetchAll() as $image) {
        $productImages[(int) $image['product_id']][] = $image;
    }
}

if (isset($_GET['deleted'])) {
    $success = 'Product deleted.';
}

require_once __DIR__ . '/../includes/header.php';
?>

<main class="py-5">
    <div class="container">
        <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3 mb-4">
            <div>
                <h1 class="section-title text-lg-start mb-0">Product management</h1>
                <p class="text-muted mb-0">Add, update or remove products from the catalogue.</p>
            </div>
            <a href="../products.php" class="btn btn-outline-secondary">
                <i class="bi bi-shop me-2"></i>View storefront
            </a>
        </div>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                <ul class="mb-0">
                    <?php foreach ($errors as $error): ?>
                        <li><?= htmlspecialchars($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php elseif ($success): ?>
            <div class="alert alert-success auto-dismiss"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>

        <div class="card border-0 shadow-sm mb-5">
            <div class="card-body">
                <h5 class="card-title">Add new product</h5>
                <form method="post" enctype="multipart/form-data" class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-medium">Product name</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-medium">Category</label>
                        <select name="category_id" class="form-select">
                            <option value="">Uncategorized</option>
                            <?php foreach ($categoryOptions as $opt): ?>
                                <option value="<?= $opt['id'] ?>"><?= htmlspecialchars($opt['label']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-medium">Price</label>
                        <input type="number" step="0.01" min="0" name="price" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-medium">Stock</label>
                        <input type="number" min="0" name="stock" class="form-control" value="0">
                    </div>
                    <div class="col-md-4 d-flex align-items-center gap-3">
                        <div class="form-check mt-4">
                            <input class="form-check-input" type="checkbox" name="is_featured" id="newFeatured">
                            <label class="form-check-label" for="newFeatured">Featured</label>
                        </div>
                    </div>
                    <div class="col-md-8">
                        <label class="form-label fw-medium d-block">Available shoe sizes</label>
                        <?php foreach (['6', '7', '8', '9', '10', '11', '12'] as $size): ?>
                            <div class="form-check form-check-inline"><input class="form-check-input" type="checkbox" name="sizes[]" value="<?= $size ?>" id="newSize<?= $size ?>" checked><label class="form-check-label" for="newSize<?= $size ?>"><?= $size ?></label></div>
                        <?php endforeach; ?>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-medium">Description</label>
                        <textarea name="description" rows="3" class="form-control" placeholder="Describe the materials, fit, and unique features."></textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-medium">Image</label>
                        <input type="file" name="image" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-medium">Gallery images</label>
                        <input type="file" name="gallery_images[]" class="form-control" multiple>
                        <div class="form-text">You can upload multiple images for the product gallery.</div>
                    </div>
                    <div class="col-md-6 d-flex align-items-end">
                        <button type="submit" name="add_product" class="btn btn-gradient px-4">
                            <i class="bi bi-plus-circle me-2"></i>Add product
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="row g-4" id="product-grid">
            <?php if (empty($products)): ?>
                <div class="col-12">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body text-center py-5">
                            <i class="bi bi-box-seam display-4 text-muted mb-3"></i>
                            <h4>No products yet</h4>
                            <p class="text-muted mb-0">Add your first product above.</p>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
            <?php foreach ($products as $product): ?>
                <div class="col-md-6 col-xl-4" id="product-<?= $product['id'] ?>">
                    <div class="product-card card h-100">
                        <img src="<?= htmlspecialchars(imageSrc($product['image'] ?? null, 'https://via.placeholder.com/400x220?text=Footwear', $basePath)) ?>" alt="<?= htmlspecialchars($product['name']) ?>">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start">
                                <h5 class="card-title mb-0"><?= htmlspecialchars($product['name']) ?></h5>
                                <span class="badge <?= $product['is_active'] ? 'text-bg-success' : 'text-bg-secondary' ?>">
                                    <?= $product['is_active'] ? 'Active' : 'Hidden' ?>
                                </span>
                            </div>
                            <p class="text-muted small mb-1"><?= htmlspecialchars($product['category_name'] ?? 'Uncategorized') ?></p>
                            <p class="price mb-1"><?= formatPrice((float) $product['price']) ?></p>
                            <p class="text-muted small mb-3">Stock: <?= (int) $product['stock'] ?></p>
                            <p class="text-muted small mb-3">Sizes: <?= htmlspecialchars(implode(', ', productSizes($product['sizes'] ?? null)) ?: 'Not set') ?></p>
                            <p class="card-text text-muted small"><?= htmlspecialchars(mb_strimwidth($product['description'] ?? '', 0, 120, '...')) ?></p>
                        </div>
                        <?php if (!empty($productImages[$product['id']] ?? [])): ?>
                            <div class="card-body pt-0 pb-2">
                                <div class="d-flex gap-2 flex-wrap">
                                    <?php foreach ($productImages[$product['id']] as $img): ?>
                                        <div style="position:relative">
                                            <img src="<?= htmlspecialchars(imageSrc($img['image_path'] ?? null, 'https://via.placeholder.com/64x64?text=Img', $basePath)) ?>" alt="" style="width:64px;height:64px;object-fit:cover;border-radius:4px;border:1px solid #e9e9e9">
                                            <a href="products.php?delete_image=<?= $img['id'] ?>" class="btn btn-sm btn-outline-danger" style="position:absolute;top:-6px;right:-6px;padding:2px 6px;" onclick="return confirm('Delete image?');">&times;</a>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endif; ?>
                        <div class="card-footer bg-white border-0">
                            <form method="post" enctype="multipart/form-data" class="row g-2 align-items-end">
                                <input type="hidden" name="id" value="<?= $product['id'] ?>">
                                <input type="hidden" name="existing_image" value="<?= htmlspecialchars($product['image'] ?? '') ?>">
                                <div class="col-12">
                                    <label class="form-label fw-medium">Name</label>
                                    <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($product['name']) ?>" required>
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-medium">Description</label>
                                    <textarea name="description" class="form-control" rows="2"><?= htmlspecialchars($product['description'] ?? '') ?></textarea>
                                </div>
                                <div class="col-6">
                                    <label class="form-label fw-medium">Price</label>
                                    <input type="number" step="0.01" min="0" name="price" class="form-control" value="<?= htmlspecialchars((string) $product['price']) ?>" required>
                                </div>
                                <div class="col-6">
                                    <label class="form-label fw-medium">Stock</label>
                                    <input type="number" min="0" name="stock" class="form-control" value="<?= (int) $product['stock'] ?>" required>
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-medium">Category</label>
                                    <select name="category_id" class="form-select">
                                        <option value="">Uncategorized</option>
                                        <?php foreach ($categoryOptions as $opt): ?>
                                            <option value="<?= $opt['id'] ?>" <?= (int) $product['category_id'] === (int) $opt['id'] ? 'selected' : '' ?> >
                                                <?= htmlspecialchars($opt['label']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-medium d-block">Available shoe sizes</label>
                                    <?php $selectedSizes = productSizes($product['sizes'] ?? null); ?>
                                    <?php foreach (['6', '7', '8', '9', '10', '11', '12'] as $size): ?>
                                        <div class="form-check form-check-inline"><input class="form-check-input" type="checkbox" name="sizes[]" value="<?= $size ?>" id="size<?= $product['id'] ?>-<?= $size ?>" <?= in_array($size, $selectedSizes, true) ? 'checked' : '' ?>><label class="form-check-label" for="size<?= $product['id'] ?>-<?= $size ?>"><?= $size ?></label></div>
                                    <?php endforeach; ?>
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-medium">Replace image</label>
                                    <input type="file" name="image" class="form-control">
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-medium">Add gallery images</label>
                                    <input type="file" name="gallery_images[]" class="form-control" multiple>
                                </div>
                                <div class="col-12 d-flex gap-3 mt-2">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="is_featured" id="featured<?= $product['id'] ?>" <?= $product['is_featured'] ? 'checked' : '' ?>>
                                        <label class="form-check-label" for="featured<?= $product['id'] ?>">Featured</label>
                                    </div>
                                </div>
                                <div class="col-12 d-flex justify-content-between mt-3">
                                    <button type="submit" name="edit_product" class="btn btn-gradient flex-grow-1 me-2">
                                        <i class="bi bi-save me-2"></i>Save changes
                                    </button>
                                    <a href="products.php?delete=<?= $product['id'] ?>" class="btn btn-outline-danger" onclick="return confirm('Delete this product?');">
                                        <i class="bi bi-trash me-1"></i>
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>
