<?php
/**
 * FEMORA - Home Page (index.php)
 */
$pageTitle = 'Home';
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/header.php';

// Live platform counts for the stats strip
$approvedCount = (int) $pdo->query("SELECT COUNT(*) FROM businesses WHERE status = 'approved'")->fetchColumn();
$productCount  = (int) $pdo->query("SELECT COUNT(*) FROM products WHERE is_available = 1")->fetchColumn();
$categoryCount = (int) $pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn();

// Fetch all categories
$categories = $pdo->query("SELECT id, name, description FROM categories ORDER BY id ASC")->fetchAll();

// Fetch up to 3 latest approved businesses for the Home showcase
$featuredStmt = $pdo->query("
    SELECT b.*, c.name AS category_name, u.full_name AS owner_name,
           (SELECT COUNT(*) FROM products p WHERE p.business_id = b.id AND p.is_available = 1) AS product_count
    FROM businesses b
    JOIN categories c ON b.category_id = c.id
    JOIN users u ON b.user_id = u.id
    WHERE b.status = 'approved'
    ORDER BY b.created_at DESC
    LIMIT 3
");
$featuredBusinesses = $featuredStmt->fetchAll();
?>

<!-- Hero Section -->
<section class="container my-4 my-md-5">
    <div class="femora-hero p-4 p-md-5 shadow-sm">
        <div class="row align-items-center gy-4">
            <div class="col-lg-7">
                <span class="badge rounded-pill bg-white text-dark border mb-3 px-3 py-2">
                    <i class="bi bi-stars femora-text-primary"></i> Women Entrepreneurship Platform
                </span>
                <h1 class="display-5 fw-bold mb-3">
                    Discover &amp; Support Women-Led Businesses on <span class="femora-text-primary">FEMORA</span>
                </h1>
                <p class="lead text-secondary mb-4">
                    From home-based bakeries and mom-owned studios to boutique designers and digital creators —
                    explore trusted local ventures or launch your own.
                </p>

                <!-- Quick Search Bar (submits directly to Directory) -->
                <form action="<?= e(base_url('pages/directory.php')) ?>" method="GET" class="row g-2 mb-4">
                    <div class="col-sm-8">
                        <input type="text" name="q" class="form-control form-control-lg"
                               placeholder="Search cakes, jewellery, tailoring, city...">
                    </div>
                    <div class="col-sm-4 d-grid">
                        <button type="submit" class="btn btn-femora btn-lg">
                            <i class="bi bi-search"></i> Search
                        </button>
                    </div>
                </form>

                <div class="d-flex flex-wrap gap-2">
                    <a href="<?= e(base_url('pages/directory.php')) ?>" class="btn btn-femora">
                        Explore Directory
                    </a>
                    <a href="<?= e(base_url('pages/about.php')) ?>" class="btn btn-outline-femora">
                        About FEMORA
                    </a>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="row g-3 text-center">
                    <div class="col-4 col-lg-12">
                        <div class="stat-box shadow-sm">
                            <div class="fs-2 fw-bold femora-text-primary"><?= $approvedCount ?></div>
                            <div class="small text-muted">Women-Led Businesses</div>
                        </div>
                    </div>
                    <div class="col-4 col-lg-6">
                        <div class="stat-box shadow-sm">
                            <div class="fs-2 fw-bold femora-text-primary"><?= $productCount ?></div>
                            <div class="small text-muted">Products Listed</div>
                        </div>
                    </div>
                    <div class="col-4 col-lg-6">
                        <div class="stat-box shadow-sm">
                            <div class="fs-2 fw-bold femora-text-primary"><?= $categoryCount ?></div>
                            <div class="small text-muted">Categories</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Browse by Category -->
<section class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h2 class="h4 fw-bold mb-1">Browse by Category</h2>
            <p class="text-muted small mb-0">Find products and services crafted by women entrepreneurs</p>
        </div>
        <a href="<?= e(base_url('pages/directory.php')) ?>" class="btn btn-sm btn-outline-femora">View All</a>
    </div>

    <div class="row g-3">
        <?php foreach ($categories as $cat): ?>
            <div class="col-6 col-md-4 col-lg-2">
                <a href="<?= e(base_url('pages/directory.php?category=' . (int) $cat['id'])) ?>"
                   class="text-decoration-none">
                    <div class="card femora-card h-100 text-center p-3">
                        <div class="fw-semibold femora-text-primary small mb-1"><?= e($cat['name']) ?></div>
                        <div class="text-muted" style="font-size: 0.78rem;"><?= e($cat['description']) ?></div>
                    </div>
                </a>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- Featured Businesses -->
<section class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h2 class="h4 fw-bold mb-1">Featured Women Entrepreneurs</h2>
            <p class="text-muted small mb-0">Verified businesses ready to serve you</p>
        </div>
        <a href="<?= e(base_url('pages/directory.php')) ?>" class="btn btn-sm btn-femora">Full Directory</a>
    </div>

    <?php if (empty($featuredBusinesses)): ?>
        <div class="alert alert-light border">No approved businesses listed yet.</div>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach ($featuredBusinesses as $biz): ?>
                <?php require __DIR__ . '/includes/business_card.php'; ?>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<!-- Platform Highlights -->
<section class="container my-5">
    <div class="card femora-card p-4 p-md-5">
        <div class="text-center mb-4">
            <h2 class="h4 fw-bold">Built for Every Step of a Woman's Business Journey</h2>
            <p class="text-muted small mb-0">Simple, practical tools designed on FEMORA</p>
        </div>
        <div class="row g-4 text-center">
            <div class="col-md-4">
                <i class="bi bi-shop fs-2 femora-text-primary"></i>
                <h3 class="h6 fw-bold mt-2">Verified Business Directory</h3>
                <p class="small text-muted mb-0">
                    Showcase your home-based studio, products, and contact details in one searchable catalogue.
                </p>
            </div>
            <div class="col-md-4">
                <i class="bi bi-people fs-2 femora-text-primary"></i>
                <h3 class="h6 fw-bold mt-2">Collaboration &amp; Community</h3>
                <p class="small text-muted mb-0">
                    Connect with fellow women founders, suppliers, and supporters across cities.
                </p>
            </div>
            <div class="col-md-4">
                <i class="bi bi-lightbulb fs-2 femora-text-primary"></i>
                <h3 class="h6 fw-bold mt-2">Growth &amp; Idea Tools</h3>
                <p class="small text-muted mb-0">
                    Discover business ideas tailored to your budget, take the 30-day challenge, and share your story.
                </p>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
