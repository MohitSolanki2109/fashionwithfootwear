<?php
declare(strict_types=1);

$pageTitle = 'About Fashion with Footwear';
require_once __DIR__ . '/includes/header.php';
?>

<main class="py-5">
    <div class="container">
        <section class="mb-5">
            <div class="row g-4 align-items-center">
                <div class="col-lg-6">
                    <h1 class="section-title text-lg-start">Our story</h1>
                    <p class="text-muted">Fashion with Footwear began as a boutique studio curating luxury footwear from independent designers across the globe. Today, we marry bespoke craftsmanship with modern technology to bring a seamless online shopping experience to style-conscious individuals.</p>
                    <p class="text-muted">Every pair we stock is vetted for comfort, durability and environmental impact. We champion slow fashion principles, partnering with artisans who produce limited runs and sustainable materials.</p>
                </div>
                <div class="col-lg-6">
                    <img src="Image/poster1.jpg" alt="About Fashion with Footwear" class="rounded-4 shadow-lg w-100">
                </div>
            </div>
        </section>

        <section class="py-4 bg-white rounded-4 shadow-sm px-4 px-md-5">
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="feature-icon mb-3"><i class="bi bi-gem"></i></div>
                    <h5>Curated designers</h5>
                    <p class="text-muted">Limited collections from over 30 emerging designers, refreshed monthly.</p>
                </div>
                <div class="col-md-4">
                    <div class="feature-icon mb-3"><i class="bi bi-leaf"></i></div>
                    <h5>Sustainable materials</h5>
                    <p class="text-muted">We prioritise recycled leather, vegan textiles and natural dyes across the catalogue.</p>
                </div>
                <div class="col-md-4">
                    <div class="feature-icon mb-3"><i class="bi bi-emoji-smile"></i></div>
                    <h5>Concierge experience</h5>
                    <p class="text-muted">Dedicated stylists available via chat to advise on fit, pairing and care.</p>
                </div>
            </div>
        </section>

        <section class="mt-5">
            <div class="row g-4 align-items-center">
                <div class="col-lg-5">
                    <h2 class="fw-semibold">Giving back</h2>
                    <p class="text-muted">With every purchase, we contribute 2% of profits to initiatives supporting fair wages and upskilling for footwear artisans worldwide.</p>
                </div>
                <div class="col-lg-7">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title">Our commitments</h5>
                            <ul class="list-unstyled text-muted small mb-0">
                                <li class="mb-2"><i class="bi bi-check2-circle text-primary me-2"></i>Carbon-neutral shipping partners</li>
                                <li class="mb-2"><i class="bi bi-check2-circle text-primary me-2"></i>Transparent sourcing and manufacturing</li>
                                <li><i class="bi bi-check2-circle text-primary me-2"></i>Lifetime repairs on select premium collections</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>

