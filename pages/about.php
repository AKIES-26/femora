<?php
/**
 * FEMORA - About Page (pages/about.php)
 */
$pageTitle = 'About Us';
require_once __DIR__ . '/../includes/header.php';
?>

<section class="container my-4 my-md-5">
    <div class="femora-hero p-4 p-md-5 mb-5">
        <h1 class="display-6 fw-bold mb-3">About <span class="femora-text-primary">FEMORA</span></h1>
        <p class="lead text-secondary mb-0">
            FEMORA is a Women Entrepreneurship Platform built to help women, home-based creators,
            and mom entrepreneurs showcase their businesses, learn practical skills, and grow together.
        </p>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-md-6">
            <div class="card femora-card h-100 p-4">
                <h2 class="h5 fw-bold femora-text-primary mb-2">
                    <i class="bi bi-bullseye"></i> Our Mission
                </h2>
                <p class="text-muted mb-0">
                    Many talented women run amazing businesses from their homes — baking, tailoring,
                    crafting, tutoring, and designing — but lack a dedicated, beginner-friendly online space
                    to be discovered. FEMORA bridges that gap with simple tools and a supportive community.
                </p>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card femora-card h-100 p-4">
                <h2 class="h5 fw-bold femora-text-primary mb-2">
                    <i class="bi bi-person-heart"></i> Who FEMORA Serves
                </h2>
                <ul class="text-muted mb-0 ps-3">
                    <li><strong>Visitors &amp; Customers:</strong> Discover trusted women-led brands and send enquiries.</li>
                    <li><strong>Entrepreneurs (including Home-Based &amp; Moms):</strong> List products and manage your brand.</li>
                    <li><strong>Collaborators &amp; Suppliers:</strong> Partner with other women founders.</li>
                </ul>
            </div>
        </div>
    </div>

    <div class="card femora-card p-4 p-md-5">
        <div class="row align-items-center gy-3">
            <div class="col-md-8">
                <h2 class="h5 fw-bold mb-2">Created by Alishba &amp; Annie</h2>
                <p class="text-muted mb-0">
                    FEMORA is developed as a college web development project using HTML, CSS, JavaScript,
                    Bootstrap 5, plain PHP, and MySQL — focusing on clean design, accessibility, and real-world impact.
                </p>
            </div>
            <div class="col-md-4 text-md-end">
                <a href="<?= e(base_url('pages/directory.php')) ?>" class="btn btn-femora me-2">Explore Directory</a>
                <a href="<?= e(base_url('pages/contact.php')) ?>" class="btn btn-outline-femora">Contact Us</a>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
