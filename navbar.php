<?php
declare(strict_types=1);

ensureSessionStarted();

$cartCount = $cartCount ?? getCartItemCount($pdo);
$searchTerm = trim($_GET['q'] ?? '');
$categoryTree = [];

try {
    if (isset($pdo)) {
        $categoryTree = fetchCategoryTree($pdo);
    }
} catch (Throwable $e) {
    $categoryTree = [];
}

$displayInitial = strtoupper(substr($_SESSION['username'] ?? 'U', 0, 1));
$basePath = $basePath ?? '';
$profilePic = isAdmin() ? null : ($_SESSION['profile_pic'] ?? null);
$profilePicUrl = null;

if ($profilePic) {
    $isExternalProfilePic = preg_match('/^https?:\/\//i', $profilePic) === 1 || str_starts_with($profilePic, '/');
    if ($isExternalProfilePic || file_exists(__DIR__ . '/' . ltrim($profilePic, '/'))) {
        $profilePicUrl = $isExternalProfilePic ? $profilePic : $basePath . ltrim($profilePic, '/');
    }
}
?>
<nav class="navbar navbar-expand-xxl bg-body shadow-sm sticky-top">
  <div class="container-fluid py-2">
    <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="<?= $basePath ?>index.php">
      <img src="<?= $basePath ?>Image/logo.png" alt="Fashion with Footwear" width="52" height="40" class="object-fit-contain">
      <span>Fashion with Footwear</span>
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="mainNavbar">
      <ul class="navbar-nav align-items-xxl-center gap-xxl-2">
        <?php if (isAdmin()): ?>
          <!-- Admin Navigation -->
          <li class="nav-item"><a class="nav-link" href="<?= $basePath ?>admin/index.php">Dashboard</a></li>
          <li class="nav-item"><a class="nav-link" href="<?= $basePath ?>admin/products.php">Products</a></li>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle d-flex align-items-center gap-1" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              Manage <i class="bi bi-chevron-down small"></i>
            </a>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="<?= $basePath ?>admin/products.php">Products</a></li>
              <li><a class="dropdown-item" href="<?= $basePath ?>admin/orders.php">Orders</a></li>
              <li><a class="dropdown-item" href="<?= $basePath ?>admin/categories.php">Categories</a></li>
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item" href="<?= $basePath ?>admin/index.php">Analytics</a></li>
            </ul>
          </li>
        <?php else: ?>
          <!-- Customer Navigation -->
          <li class="nav-item"><a class="nav-link" href="<?= $basePath ?>index.php">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="<?= $basePath ?>products.php">Shop</a></li>
          <li class="nav-item dropdown navbar-categories-menu">
            <a class="nav-link dropdown-toggle d-flex align-items-center gap-1" href="<?= $basePath ?>categories.php" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              Categories <i class="bi bi-chevron-down small"></i>
            </a>
            <ul class="dropdown-menu navbar-categories-dropdown">
              <?php if (!empty($categoryTree)): ?>
                <?php foreach (array_slice($categoryTree, 0, 3) as $parentCategory): ?>
                  <?php $parentChildren = $parentCategory['children'] ?? []; ?>
                    <?php if ($parentChildren !== []): ?>
                    <li class="dropend navbar-category-group">
                      <a class="dropdown-item dropdown-toggle d-flex align-items-center justify-content-between gap-2" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <span><?= htmlspecialchars($parentCategory['name']) ?></span>
                        <i class="bi bi-chevron-right small"></i>
                      </a>
                      <ul class="dropdown-menu navbar-subcategory-dropdown">
                        <li><a class="dropdown-item fw-semibold" href="<?= $basePath ?>products.php?category=<?= (int) $parentCategory['id'] ?>">All <?= htmlspecialchars($parentCategory['name']) ?></a></li>
                        <li><hr class="dropdown-divider"></li>
                        <?php foreach ($parentChildren as $childCategory): ?>
                          <li><a class="dropdown-item" href="<?= $basePath ?>products.php?category=<?= (int) $childCategory['id'] ?>"><?= htmlspecialchars($childCategory['name']) ?></a></li>
                        <?php endforeach; ?>
                      </ul>
                    </li>
                  <?php else: ?>
                    <li><a class="dropdown-item" href="<?= $basePath ?>products.php?category=<?= (int) $parentCategory['id'] ?>"><?= htmlspecialchars($parentCategory['name']) ?></a></li>
                  <?php endif; ?>
                <?php endforeach; ?>
                <li><hr class="dropdown-divider"></li>
              <?php endif; ?>
              <li><a class="dropdown-item" href="<?= $basePath ?>categories.php">View all categories</a></li>
            </ul>
          </li>
          <li class="nav-item"><a class="nav-link" href="<?= $basePath ?>contact.php">Contact</a></li>
        <?php endif; ?>
      </ul>

      <?php if (!isAdmin()): ?>
      <!-- Customer Search Bar - Center -->
      <form class="d-flex ms-xxl-auto my-3 my-xxl-0 flex-grow-1 flex-xxl-grow-0" role="search" action="<?= $basePath ?>products.php" method="get">
        <div class="input-group rounded-pill overflow-hidden shadow-sm">
          <span class="input-group-text bg-white border-0 ps-4">
            <i class="bi bi-search"></i>
          </span>
          <input class="form-control border-0" type="search" name="q" placeholder="Search sneakers, formal, sports..." value="<?= htmlspecialchars($searchTerm) ?>">
          <button class="btn btn-primary px-4" type="submit">Search</button>
        </div>
      </form>
      <?php endif; ?>

      <!-- Right-side elements: Cart & Profile -->
      <ul class="navbar-nav navbar-actions ms-auto align-items-xxl-center gap-xxl-2">

        <?php if (!isAdmin()): ?>
        <li class="nav-item ms-xxl-3">
          <a class="btn btn-outline-dark position-relative" href="<?= $basePath ?>cart.php">
            <i class="bi bi-bag"></i>
            <?php if ($cartCount > 0): ?>
              <span class="badge text-bg-danger position-absolute top-0 start-100 translate-middle rounded-pill"><?= $cartCount ?></span>
            <?php endif; ?>
          </a>
        </li>
        <?php endif; ?>

        <?php if (isLoggedIn()): ?>
          <li class="nav-item dropdown ms-xxl-2">
            <a class="nav-link dropdown-toggle d-flex align-items-center gap-2" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              <?php if ($profilePicUrl): ?>
                <img src="<?= htmlspecialchars($profilePicUrl) ?>" alt="Profile" class="nav-avatar">
              <?php else: ?>
                <span class="nav-avatar nav-avatar__fallback"><?= htmlspecialchars($displayInitial) ?></span>
              <?php endif; ?>
              <i class="bi bi-chevron-down small"></i>
            </a>
            <ul class="dropdown-menu dropdown-menu-end shadow">
              <li>
                <span class="dropdown-item-text fw-semibold text-muted d-flex align-items-center gap-2">
                  <?php if ($profilePicUrl): ?>
                    <img src="<?= htmlspecialchars($profilePicUrl) ?>" alt="Profile" class="nav-avatar nav-avatar--small">
                  <?php else: ?>
                    <span class="nav-avatar nav-avatar__fallback nav-avatar--small"><?= htmlspecialchars($displayInitial) ?></span>
                  <?php endif; ?>
                  <?= htmlspecialchars($_SESSION['username']) ?>
                  <?php if (isAdmin()): ?>
                    <span class="badge text-bg-danger">Admin</span>
                  <?php endif; ?>
                </span>
              </li>
              <li><hr class="dropdown-divider"></li>
              
              <?php if (isAdmin()): ?>
                <!-- Admin Menu -->
                <li><a class="dropdown-item" href="<?= $basePath ?>admin/index.php"><i class="bi bi-speedometer2 me-2"></i>Admin Dashboard</a></li>
                <li><a class="dropdown-item" href="<?= $basePath ?>admin/products.php"><i class="bi bi-box2 me-2"></i>Manage Products</a></li>
                <li><a class="dropdown-item" href="<?= $basePath ?>admin/orders.php"><i class="bi bi-receipt me-2"></i>Manage Orders</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item text-danger" href="<?= $basePath ?>logout.php"><i class="bi bi-box-arrow-right me-2"></i>Logout (Admin)</a></li>
              <?php else: ?>
                <!-- Customer Menu -->
                <li><a class="dropdown-item" href="<?= $basePath ?>profile.php"><i class="bi bi-person me-2"></i>Profile</a></li>
                <li><a class="dropdown-item" href="<?= $basePath ?>wishlist.php"><i class="bi bi-heart me-2"></i>Wishlist</a></li>
                <li><a class="dropdown-item" href="<?= $basePath ?>orders.php"><i class="bi bi-bag-check me-2"></i>Orders</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item text-danger" href="<?= $basePath ?>logout.php"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
              <?php endif; ?>
            </ul>
          </li>
        <?php else: ?>
          <li class="nav-item ms-xxl-2 d-flex align-items-center gap-2">
            <span class="nav-avatar nav-avatar__fallback">
              <i class="bi bi-person"></i>
            </span>
            <a class="btn btn-primary btn-signin d-flex align-items-center gap-2 justify-content-center" href="<?= $basePath ?>login.php">
              Sign In
            </a>
          </li>
          <li class="nav-item ms-xxl-2">
            <a class="btn btn-outline-primary" href="<?= $basePath ?>register.php">Register</a>
          </li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>
