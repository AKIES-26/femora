<?php
/**
 * FEMORA - Home Page (index.php)
 *
 * Clean, beginner-friendly landing page using the Velvet Bouquet palette.
 * Shows only the quick action buttons allowed for the visitor's role.
 */
$pageTitle = 'Home';
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/header.php';

$isLoggedIn = !empty($_SESSION['user_id']);
$userRole   = $_SESSION['user_role'] ?? '';

// Live platform counts
$approvedCount = (int) $pdo->query("SELECT COUNT(*) FROM businesses WHERE status = 'approved'")->fetchColumn();
$productCount  = (int) $pdo->query("SELECT COUNT(*) FROM products WHERE is_available = 1")->fetchColumn();
$categoryCount = (int) $pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn();

// Fetch categories
$categories = $pdo->query("SELECT id, name, description FROM categories ORDER BY id ASC")->fetchAll();

// Fetch up to 6 latest approved businesses
$featuredStmt = $pdo->query("
    SELECT b.*, c.name AS category_name, u.full_name AS owner_name,
           (SELECT COUNT(*) FROM products p WHERE p.business_id = b.id AND p.is_available = 1) AS product_count
    FROM businesses b
    JOIN categories c ON b.category_id = c.id
    JOIN users u ON b.user_id = u.id
    WHERE b.status = 'approved'
    ORDER BY b.created_at DESC, b.id DESC
    LIMIT 6
");
$featuredBusinesses = $featuredStmt->fetchAll();
?>

<!-- Hero: Short Welcome + One Big Search Box -->
<section class="container my-4 my-md-5">
    <div class="femora-hero p-4 p-md-5 shadow-sm">
        <div class="row align-items-center gy-4">
            <div class="col-lg-8">
                <span class="badge rounded-pill badge-femora-soft mb-3 px-3 py-2">
                    <?= e(t('home_welcome_badge')) ?>
                </span>
                <h1 class="display-5 fw-bold mb-3"><?= e(t('home_title')) ?></h1>
                <p class="lead mb-4"><?= e(t('home_subtitle')) ?></p>

                <!-- One Big Search Box -->
                <form action="<?= e(base_url('pages/directory.php')) ?>" method="GET" class="row g-2">
                    <div class="col-sm-8">
                        <input type="text" name="q" class="form-control form-control-lg"
                               placeholder="<?= e(t('home_search_ph')) ?>">
                    </div>
                    <div class="col-sm-4 d-grid">
                        <button type="submit" class="btn btn-femora btn-lg">
                            <i class="bi bi-search"></i> <?= e(t('home_search_btn')) ?>
                        </button>
                    </div>
                </form>
            </div>

            <div class="col-lg-4">
                <div class="row g-3 text-center">
                    <div class="col-4 col-lg-12">
                        <div class="stat-box">
                            <div class="fs-2 fw-bold femora-text-primary"><?= $approvedCount ?></div>
                            <div class="small">Women-Owned Businesses</div>
                        </div>
                    </div>
                    <div class="col-4 col-lg-6">
                        <div class="stat-box">
                            <div class="fs-2 fw-bold femora-text-primary"><?= $productCount ?></div>
                            <div class="small">Products Listed</div>
                        </div>
                    </div>
                    <div class="col-4 col-lg-6">
                        <div class="stat-box">
                            <div class="fs-2 fw-bold femora-text-primary"><?= $categoryCount ?></div>
                            <div class="small">Categories</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Big Role-Aware Action Buttons -->
<section class="container my-4">
    <div class="row g-3">
        <div class="col-sm-6 col-lg-3">
            <a href="<?= e(base_url('pages/idea_suggester.php')) ?>" class="femora-action-tile">
                <i class="bi bi-lightbulb-fill"></i>
                <span class="fw-bold fs-5 mb-1"><?= e(t('tile_idea_title')) ?></span>
                <span class="small tile-sub"><?= e(t('tile_idea_sub')) ?></span>
            </a>
        </div>

        <div class="col-sm-6 col-lg-3">
            <a href="<?= e(base_url('pages/directory.php')) ?>" class="femora-action-tile">
                <i class="bi bi-shop"></i>
                <span class="fw-bold fs-5 mb-1"><?= e(t('tile_biz_title')) ?></span>
                <span class="small tile-sub"><?= e(t('tile_biz_sub')) ?></span>
            </a>
        </div>

        <div class="col-sm-6 col-lg-3">
            <a href="<?= e(base_url('pages/customer_requests.php')) ?>" class="femora-action-tile">
                <i class="bi bi-chat-square-heart-fill"></i>
                <span class="fw-bold fs-5 mb-1"><?= e(t('tile_ask_title')) ?></span>
                <span class="small tile-sub"><?= e(t('tile_ask_sub')) ?></span>
            </a>
        </div>

        <?php if (!$isLoggedIn): ?>
            <div class="col-sm-6 col-lg-3">
                <a href="<?= e(base_url('pages/register.php?role=entrepreneur')) ?>" class="femora-action-tile">
                    <i class="bi bi-rocket-takeoff-fill"></i>
                    <span class="fw-bold fs-5 mb-1"><?= e(t('tile_start_title')) ?></span>
                    <span class="small tile-sub"><?= e(t('tile_start_sub')) ?></span>
                </a>
            </div>
        <?php elseif ($userRole === 'entrepreneur'): ?>
            <div class="col-sm-6 col-lg-3">
                <a href="<?= e(base_url('pages/dashboard.php')) ?>" class="femora-action-tile">
                    <i class="bi bi-grid-1x2-fill"></i>
                    <span class="fw-bold fs-5 mb-1"><?= e(t('tile_dash_title')) ?></span>
                    <span class="small tile-sub"><?= e(t('tile_dash_sub')) ?></span>
                </a>
            </div>
        <?php elseif ($userRole === 'customer'): ?>
            <div class="col-sm-6 col-lg-3">
                <a href="<?= e(base_url('pages/rewards.php')) ?>" class="femora-action-tile">
                    <i class="bi bi-award-fill"></i>
                    <span class="fw-bold fs-5 mb-1"><?= e(t('tile_rewards_title')) ?></span>
                    <span class="small tile-sub"><?= e(t('tile_rewards_sub')) ?></span>
                </a>
            </div>
        <?php elseif ($userRole === 'admin'): ?>
            <div class="col-sm-6 col-lg-3">
                <a href="<?= e(base_url('admin/index.php')) ?>" class="femora-action-tile">
                    <i class="bi bi-shield-lock-fill"></i>
                    <span class="fw-bold fs-5 mb-1"><?= e(t('nav_admin')) ?></span>
                    <span class="small tile-sub">Approve businesses &amp; users</span>
                </a>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Browse by Category -->
<section class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h2 class="h4 fw-bold mb-1"><?= e(t('home_cats_title')) ?></h2>
            <p class="small mb-0"><?= e(t('home_cats_sub')) ?></p>
        </div>
        <a href="<?= e(base_url('pages/directory.php')) ?>" class="btn btn-sm btn-outline-femora"><?= e(t('home_view_all')) ?></a>
    </div>

    <div class="row g-3">
        <?php foreach ($categories as $cat): ?>
            <div class="col-6 col-md-4 col-lg-3">
                <a href="<?= e(base_url('pages/directory.php?category=' . (int) $cat['id'])) ?>"
                   class="text-decoration-none">
                    <div class="card femora-card h-100 p-3">
                        <div class="fw-bold femora-text-primary mb-1"><?= e($cat['name']) ?></div>
                        <div class="small text-muted"><?= e($cat['description']) ?></div>
                    </div>
                </a>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- Featured Women-Owned Businesses -->
<section class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h2 class="h4 fw-bold mb-1"><?= e(t('home_feat_title')) ?></h2>
            <p class="small mb-0"><?= e(t('home_feat_sub')) ?></p>
        </div>
        <a href="<?= e(base_url('pages/directory.php')) ?>" class="btn btn-sm btn-femora"><?= e(t('home_view_all')) ?></a>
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

<?php require_once __DIR__ . '/includes/footer.php'; ?>
