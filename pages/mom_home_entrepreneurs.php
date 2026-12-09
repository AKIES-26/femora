<?php
/**
 * FEMORA - Mom & Home-Based Entrepreneurs Page (pages/mom_home_entrepreneurs.php)
 *
 * Dedicated spotlight page celebrating mothers and home-based women founders.
 */
$pageTitle = 'Mom & Home-Based Entrepreneurs';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/header.php';

$tab = trim($_GET['tab'] ?? 'all');

$sql = "
    SELECT b.*, c.name AS category_name, u.full_name AS owner_name,
           (SELECT COUNT(*) FROM products p WHERE p.business_id = b.id AND p.is_available = 1) AS product_count
    FROM businesses b
    JOIN categories c ON b.category_id = c.id
    JOIN users u ON b.user_id = u.id
    WHERE b.status = 'approved'
";

if ($tab === 'mom') {
    $sql .= ' AND b.is_mom_entrepreneur = 1';
} elseif ($tab === 'home') {
    $sql .= ' AND b.is_home_based = 1';
} else {
    $sql .= ' AND (b.is_home_based = 1 OR b.is_mom_entrepreneur = 1)';
}

$sql .= ' ORDER BY b.created_at DESC';
$businesses = $pdo->query($sql)->fetchAll();
?>

<section class="container my-4 my-md-5">
    <div class="femora-hero p-4 p-md-5 mb-4">
        <div class="row align-items-center gy-3">
            <div class="col-lg-8">
                <h1 class="h2 fw-bold mb-2"><i class="bi bi-house-heart femora-text-primary"></i> Mom &amp; Home-Based Entrepreneurs</h1>
                <p class="text-secondary mb-0">
                    Celebrating flexible, family-friendly businesses run straight from kitchens, living rooms, and home studios across India.
                </p>
            </div>
            <div class="col-lg-4 d-flex flex-wrap gap-2 justify-content-lg-end">
                <a href="<?= e(base_url('pages/mom_home_entrepreneurs.php?tab=all')) ?>"
                   class="btn btn-sm <?= $tab === 'all' ? 'btn-femora' : 'btn-outline-femora' ?>">All (<?= $tab === 'all' ? count($businesses) : 'Show' ?>)</a>
                <a href="<?= e(base_url('pages/mom_home_entrepreneurs.php?tab=mom')) ?>"
                   class="btn btn-sm <?= $tab === 'mom' ? 'btn-femora' : 'btn-outline-femora' ?>">Mom Entrepreneurs</a>
                <a href="<?= e(base_url('pages/mom_home_entrepreneurs.php?tab=home')) ?>"
                   class="btn btn-sm <?= $tab === 'home' ? 'btn-femora' : 'btn-outline-femora' ?>">Home-Based</a>
            </div>
        </div>
    </div>

    <?php if (empty($businesses)): ?>
        <div class="card femora-card p-4 text-center text-muted">No matching home-based or mom entrepreneurs found yet.</div>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach ($businesses as $biz): ?>
                <?php require __DIR__ . '/../includes/business_card.php'; ?>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
