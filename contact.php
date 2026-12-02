<?php
declare(strict_types=1);

$pageTitle = 'Contact Us';
require_once __DIR__ . '/includes/header.php';

$submitted = false;
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $message = trim($_POST['message']);

    if ($name === '' || $email === '' || $message === '') {
        $errors[] = 'Please complete all fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please provide a valid email address.';
    } else {
        $submitted = true;
    }
}
?>

<main class="py-5">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-6">
                <h1 class="section-title text-lg-start">We’re here to help</h1>
                <p class="text-muted mb-4">Questions about sizing, delivery or returns? Reach out and our concierge team will respond within 24 hours.</p>

                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <?php if ($submitted && empty($errors)): ?>
                            <div class="alert alert-success">Message received! We’ll get back to you shortly.</div>
                        <?php elseif (!empty($errors)): ?>
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    <?php foreach ($errors as $error): ?>
                                        <li><?= htmlspecialchars($error) ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endif; ?>

                        <div class="alert alert-info d-none" data-emailjs-status role="alert"></div>
                        <form method="post" class="d-grid gap-3" id="contactForm" data-emailjs-form="contact">
                            <div>
                                <label class="form-label fw-medium">Full name</label>
                                <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" required>
                            </div>
                            <div>
                                <label class="form-label fw-medium">Email</label>
                                <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
                            </div>
                            <div>
                                <label class="form-label fw-medium">Message</label>
                                <textarea name="message" rows="5" class="form-control" required><?= htmlspecialchars($_POST['message'] ?? '') ?></textarea>
                            </div>
                            <button type="submit" class="btn btn-gradient">Send message</button>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="stats-card h-100">
                            <div class="feature-icon mb-2"><i class="bi bi-geo-alt"></i></div>
                            <h5>Flagship studio</h5>
                            <p class="text-muted small mb-0">45 Fashion Avenue, New York, NY 10001</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="stats-card h-100">
                            <div class="feature-icon mb-2"><i class="bi bi-clock-history"></i></div>
                            <h5>Support hours</h5>
                            <p class="text-muted small mb-0">Mon–Fri: 9am - 8pm EST</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="stats-card h-100">
                            <div class="feature-icon mb-2"><i class="bi bi-phone"></i></div>
                            <h5>Concierge line</h5>
                            <p class="text-muted small mb-0">+1 (800) 555-9184</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="stats-card h-100">
                            <div class="feature-icon mb-2"><i class="bi bi-envelope"></i></div>
                            <h5>Email</h5>
                            <p class="text-muted small mb-0">support@fashionfootwear.com</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>

