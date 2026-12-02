<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';
requireAdmin('login.php');

$errors = [];
$success = null;

// Simple single file uploader for category image
function uploadSingleImage(array $file): ?string
{
    if (empty($file['name']) || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return null;
    }
    $allowed = ['jpg','jpeg','png','webp','gif'];
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowed, true)) {
        return null;
    }
    $uploadDir = __DIR__ . '/../uploads/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }
    $fileName = uniqid('', true) . '_' . preg_replace('/[^A-Za-z0-9\.\-_]/', '_', $file['name']);
    $target = $uploadDir . $fileName;
    if (move_uploaded_file($file['tmp_name'], $target)) {
        return 'uploads/' . $fileName;
    }
    return null;
}

function categoryNameExists(PDO $pdo, string $name, ?int $parentId, ?int $excludeId = null): bool
{
    $sql = 'SELECT COUNT(*) FROM categories WHERE name = :name';
    $params = [':name' => $name];

    if ($parentId === null) {
        $sql .= ' AND parent_id IS NULL';
    } else {
        $sql .= ' AND parent_id = :parent_id';
        $params[':parent_id'] = $parentId;
    }

    if ($excludeId !== null) {
        $sql .= ' AND id <> :exclude_id';
        $params[':exclude_id'] = $excludeId;
    }

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);

    return (int) $stmt->fetchColumn() > 0;
}

$categoriesStmt = $pdo->query("SELECT id, parent_id, name, image FROM categories ORDER BY parent_id IS NULL, name ASC");
$categories = $categoriesStmt->fetchAll();
$categoryOptions = buildCategoryOptions($categories);

$editCategory = null;
$editId = (int) ($_GET['edit'] ?? 0);
if ($editId > 0) {
    $stmt = $pdo->prepare("SELECT * FROM categories WHERE id = :id");
    $stmt->execute([':id' => $editId]);
    $editCategory = $stmt->fetch() ?: null;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_category'])) {
    $name = trim($_POST['name'] ?? '');
    $parentId = (int) ($_POST['parent_id'] ?? 0) ?: null;
    $uploaded = uploadSingleImage($_FILES['image_file'] ?? []);

    if ($name === '') {
        $errors[] = 'Category name is required.';
    }

    if ($name !== '' && categoryNameExists($pdo, $name, $parentId)) {
        $errors[] = 'A category with this name already exists under the selected parent.';
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare("INSERT INTO categories (parent_id, name, slug, description, image) VALUES (:parent_id, :name, :slug, :description, :image)");
        $stmt->execute([
            ':parent_id' => $parentId,
            ':name' => $name,
            ':slug' => generateSlug($name . '-' . uniqid()),
            ':description' => trim($_POST['description'] ?? ''),
            ':image' => $uploaded,
        ]);
        redirect('categories.php?created=1');
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_category'])) {
    $id = (int) ($_POST['id'] ?? 0);
    $name = trim($_POST['name'] ?? '');
    $parentId = (int) ($_POST['parent_id'] ?? 0) ?: null;
    $uploaded = uploadSingleImage($_FILES['image_file'] ?? []);

    if ($name === '') {
        $errors[] = 'Category name is required.';
    }

    if ($parentId === $id) {
        $errors[] = 'A category cannot be its own parent.';
    }

    if ($name !== '' && categoryNameExists($pdo, $name, $parentId, $id)) {
        $errors[] = 'A category with this name already exists under the selected parent.';
    }

    if (empty($errors)) {
        $currentImageStmt = $pdo->prepare("SELECT image FROM categories WHERE id = :id");
        $currentImageStmt->execute([':id' => $id]);
        $currentImage = $currentImageStmt->fetchColumn() ?: null;

        $stmt = $pdo->prepare("UPDATE categories SET parent_id = :parent_id, name = :name, description = :description, image = :image WHERE id = :id");
        $stmt->execute([
            ':parent_id' => $parentId,
            ':name' => $name,
            ':description' => trim($_POST['description'] ?? ''),
            ':image' => $uploaded ?? $currentImage,
            ':id' => $id,
        ]);
        redirect('categories.php?updated=1');
    }
}

if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    $pdo->prepare("DELETE FROM categories WHERE id = :id")->execute([':id' => $id]);
    redirect('categories.php?deleted=1');
}

require_once __DIR__ . '/../includes/header.php';
?>
<main class="py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4 admin-page-header">
            <h1 class="section-title admin-page-title">Manage Categories</h1>
            <a href="../categories.php" class="btn btn-outline-secondary admin-view-btn">View storefront</a>
        </div>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger"><ul class="mb-0"><?php foreach ($errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?></ul></div>
        <?php elseif (isset($_GET['created'])): ?>
            <div class="alert alert-success auto-dismiss">Category created.</div>
        <?php elseif (isset($_GET['updated'])): ?>
            <div class="alert alert-success auto-dismiss">Category updated.</div>
        <?php elseif (isset($_GET['deleted'])): ?>
            <div class="alert alert-success auto-dismiss">Category deleted.</div>
        <?php endif; ?>

        <?php if ($editCategory): ?>
            <div class="card mb-4 border-0 admin-category-panel">
                <div class="card-body admin-category-card-body">
                    <h5 class="card-title admin-category-heading">Edit category</h5>
                    <form method="post" enctype="multipart/form-data" class="admin-category-form row g-3 align-items-end">
                        <input type="hidden" name="id" value="<?= (int) $editCategory['id'] ?>">
                        <div class="col-md-5 col-lg-5">
                            <label class="form-label fw-medium">Name</label>
                            <input type="text" name="name" class="form-control admin-form-control" value="<?= htmlspecialchars($editCategory['name']) ?>" required>
                        </div>
                        <div class="col-md-5 col-lg-5">
                            <label class="form-label fw-medium">Parent</label>
                            <select name="parent_id" class="form-select admin-form-control admin-form-select">
                                <option value="">None</option>
                                <?php foreach ($categoryOptions as $opt): ?>
                                    <option value="<?= $opt['id'] ?>" <?= (int) $editCategory['parent_id'] === (int) $opt['id'] ? 'selected' : '' ?>><?= htmlspecialchars($opt['label']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-medium">Upload image</label>
                            <input type="file" name="image_file" class="form-control admin-form-control admin-file-input">
                        </div>
                        <div class="col-12 d-flex justify-content-end gap-3 admin-category-actions">
                            <button type="submit" name="edit_category" class="btn admin-save-btn btn-gradient">Save changes</button>
                            <a href="<?= $basePath ?>admin/categories.php" class="btn admin-cancel-btn btn-outline-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        <?php endif; ?>

        <div class="card mb-4 border-0 shadow-sm">
            <div class="card-body">
                <h5 class="card-title">Add category</h5>
                <form method="post" enctype="multipart/form-data" class="row g-3">
                    <div class="col-md-6 col-lg-3">
                        <label class="form-label fw-medium">Name</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <label class="form-label fw-medium">Parent</label>
                        <select name="parent_id" class="form-select">
                            <option value="">None</option>
                            <?php foreach ($categoryOptions as $opt): ?>
                                <option value="<?= $opt['id'] ?>"><?= htmlspecialchars($opt['label']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <label class="form-label fw-medium">Upload image</label>
                        <input type="file" name="image_file" class="form-control">
                    </div>
                    <div class="col-md-6 col-lg-3 d-grid d-md-flex justify-content-md-end align-self-end">
                        <button type="submit" name="add_category" class="btn btn-gradient admin-add-btn">Add category</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="row g-4">
            <?php foreach ($categories as $cat): ?>
                <div class="col-md-4">
                    <div class="card h-100 admin-category-card">
                        <img src="<?= htmlspecialchars(imageSrc($cat['image'] ?? null, 'https://via.placeholder.com/400x220?text=Category', $basePath)) ?>" class="card-img-top admin-category-card__image" alt="<?= htmlspecialchars($cat['name']) ?>">
                        <div class="card-body d-flex flex-column justify-content-between">
                            <div>
                                <h5 class="card-title"><?= htmlspecialchars($cat['name']) ?></h5>
                            </div>
                            <div class="mt-3 d-flex gap-2 align-items-center">
                                <a href="<?= $basePath ?>admin/categories.php?edit=<?= $cat['id'] ?>" class="btn btn-outline-secondary btn-sm px-3">Edit</a>
                                <a href="<?= $basePath ?>admin/categories.php?delete=<?= $cat['id'] ?>" class="btn btn-outline-danger btn-sm px-3" onclick="return confirm('Delete this category?');">Delete</a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</main>
<?php include __DIR__ . '/../includes/footer.php';
