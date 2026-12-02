<?php
$basePath = $basePath ?? '';
$footerLogoVersion = @filemtime(__DIR__ . '/../Image/logo1.png') ?: time();
$scriptPath = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
$isAdminPage = str_contains($scriptPath, '/admin/');
?>
<footer class="footer mt-auto pt-5 pb-4 bg-dark text-white">
    <div class="container">
        <div class="row gy-4 align-items-start">
            <div class="col-lg-4">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <img src="<?= $basePath ?>Image/logo1.png?v=<?= $footerLogoVersion ?>" alt="Fashion with Footwear" width="64" height="48" class="object-fit-contain rounded">
                    <div>
                        <h5 class="mb-1">Fashion with Footwear</h5>
                        <p class="small mb-0 text-secondary">Curated luxury & performance footwear delivered with concierge care.</p>
                    </div>
                </div>
                <p class="small text-secondary mb-1">Crafted & maintained by <span class="fw-semibold text-white">Mohit Solanki &amp; Prashant Parmar</span>.</p>
                <p class="small text-secondary mb-0">Building immersive commerce experiences since 2025.</p>
            </div>
            <div class="col-lg-4">
                <h6 class="text-uppercase text-secondary small mb-3">Explore</h6>
                <div class="row">
                    <div class="col-6">
                        <ul class="list-unstyled small mb-0 d-grid gap-2">
                            <li><a href="<?= $basePath ?>index.php" class="link-light link-opacity-75-hover">Home</a></li>
                            <li><a href="<?= $basePath ?>products.php" class="link-light link-opacity-75-hover">Shop</a></li>
                            <li><a href="<?= $basePath ?>categories.php" class="link-light link-opacity-75-hover">Categories</a></li>
                            <?php if (!$isAdminPage): ?>
                                <li><a href="<?= $basePath ?>contact.php" class="link-light link-opacity-75-hover">Owner support</a></li>
                            <?php endif; ?>
                        </ul>
                    </div>
                    <div class="col-6">
                        <ul class="list-unstyled small mb-0 d-grid gap-2">
                            <li><a href="<?= $basePath ?>contact.php" class="link-light link-opacity-75-hover">Contact</a></li>
                            <li><a href="<?= $basePath ?>wishlist.php" class="link-light link-opacity-75-hover">Wishlist</a></li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 text-lg-end">
                <h6 class="text-uppercase text-secondary small mb-3">Connect</h6>
                <p class="small text-secondary mb-3">Follow the journey, discover launch alerts, and get styling tips.</p>
                <div class="d-flex justify-content-lg-end gap-3 fs-5">
                    <a href="#" class="text-secondary"><i class="bi bi-instagram"></i></a>
                    <a href="#" class="text-secondary"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="text-secondary"><i class="bi bi-youtube"></i></a>
                    <a href="#" class="text-secondary"><i class="bi bi-envelope"></i></a>
                </div>
            </div>
        </div>
        <hr class="border-secondary my-4">
        <div class="d-flex flex-column flex-md-row justify-content-between text-center text-md-start small text-secondary">
            <span>&copy; <?= date('Y'); ?> Fashion with Footwear. All rights reserved.</span>
            <span>Designed &amp; developed by <strong>Mohit Solanki &amp; Prashant Parmar</strong>.</span>
        </div>
    </div>
</footer>
<script src="<?= $basePath ?>assets/vendor/bootstrap/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@emailjs/browser@4/dist/email.min.js"></script>
<script src="<?= $basePath ?>assets/js/app.js"></script>
</body>
</html>
