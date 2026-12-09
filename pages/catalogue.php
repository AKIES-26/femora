<?php
/**
 * FEMORA - Shareable Digital Catalogue (pages/catalogue.php)
 *
 * Gives each entrepreneur a clean, shareable product catalogue page
 * with one-click copy link, print button, and WhatsApp order links.
 */
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/auth.php';

$businessId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

// If no id given and logged-in entrepreneur owns a business, default to hers
if (!$businessId && is_logged_in()) {
    $ownStmt = $pdo->prepare('SELECT id FROM businesses WHERE user_id = :uid LIMIT 1');
    $ownStmt->execute([':uid' => current_user_id()]);
    $ownId = $ownStmt->fetchColumn();
    if ($ownId) {
        $businessId = (int) $ownId;
    }
}

$business = null;
$products = [];

if ($businessId) {
    $stmt = $pdo->prepare("
        SELECT b.*, c.name AS category_name, u.full_name AS owner_name
        FROM businesses b
        JOIN categories c ON b.category_id = c.id
        JOIN users u ON b.user_id = u.id
        WHERE b.id = :id AND (b.status = 'approved' OR b.user_id = :uid)
        LIMIT 1
    ");
    $stmt->execute([':id' => $businessId, ':uid' => current_user_id()]);
    $business = $stmt->fetch();

    if ($business) {
        $prodStmt = $pdo->prepare('SELECT * FROM products WHERE business_id = :bid AND is_available = 1 ORDER BY id DESC');
        $prodStmt->execute([':bid' => $businessId]);
        $products = $prodStmt->fetchAll();
    }
}

$allApproved = $pdo->query("
    SELECT b.id, b.business_name, b.city, c.name AS category_name
    FROM businesses b
    JOIN categories c ON b.category_id = c.id
    WHERE b.status = 'approved'
    ORDER BY b.business_name ASC
")->fetchAll();

$pageTitle = $business ? $business['business_name'] . ' — Digital Catalogue' : 'Digital Catalogues';
require_once __DIR__ . '/../includes/header.php';
?>

<section class="container my-4 my-md-5">
    <?php if (!$business): ?>
        <div class="femora-hero p-4 p-md-5 mb-4">
            <h1 class="h2 fw-bold mb-2"><i class="bi bi-journal-richtext femora-text-primary"></i> Digital Product Catalogues</h1>
            <p class="text-secondary mb-0">
                Choose any woman-owned business below to open and share her digital product catalogue.
            </p>
        </div>

        <div class="row g-3">
            <?php foreach ($allApproved as $item): ?>
                <div class="col-md-4">
                    <a href="<?= e(base_url('pages/catalogue.php?id=' . (int) $item['id'])) ?>" class="text-decoration-none">
                        <div class="card femora-card p-4 h-100">
                            <span class="badge rounded-pill badge-femora-soft align-self-start mb-2"><?= e($item['category_name']) ?></span>
                            <h2 class="h5 fw-bold text-dark mb-1"><?= e($item['business_name']) ?></h2>
                            <div class="small text-muted"><i class="bi bi-geo-alt"></i> <?= e($item['city']) ?></div>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <!-- Catalogue Banner -->
        <div class="femora-hero p-4 p-md-5 mb-4">
            <div class="row align-items-center gy-3">
                <div class="col-lg-8">
                    <span class="badge rounded-pill badge-femora-soft mb-2"><?= e($business['category_name']) ?></span>
                    <h1 class="h2 fw-bold mb-1"><?= e($business['business_name']) ?></h1>
                    <p class="text-muted mb-2">
                        Digital Catalogue &bull; By <?= e($business['owner_name']) ?> &bull; <?= e($business['city']) ?>
                    </p>
                    <?php if (!empty($business['tagline'])): ?>
                        <p class="small text-secondary mb-0"><?= e($business['tagline']) ?></p>
                    <?php endif; ?>
                </div>
                <div class="col-lg-4 d-flex flex-wrap gap-2 justify-content-lg-end">
                    <button type="button" id="copyCatalogueBtn" class="btn btn-femora btn-sm">
                        <i class="bi bi-share"></i> Copy Share Link
                    </button>
                    <button type="button" onclick="window.print()" class="btn btn-outline-femora btn-sm">
                        <i class="bi bi-printer"></i> Print / PDF
                    </button>
                    <a href="<?= e(base_url('pages/business.php?id=' . (int) $business['id'])) ?>" class="btn btn-outline-secondary btn-sm">
                        Full Profile
                    </a>
                </div>
            </div>
        </div>

        <?php if (empty($products)): ?>
            <div class="card femora-card p-4 text-center text-muted">
                No products are currently listed in this catalogue.
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php $waDigits = preg_replace('/\D+/', '', (string) ($business['whatsapp'] ?? '')); ?>
                <?php foreach ($products as $prod): ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="card femora-card h-100 p-4 d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                                <h2 class="h5 fw-bold mb-0"><?= e($prod['product_name']) ?></h2>
                                <span class="fs-5 fw-bold femora-text-primary"><?= e(format_price($prod['price'])) ?></span>
                            </div>
                            <div class="small text-muted mb-2">Per <?= e($prod['unit'] ?: 'piece') ?></div>
                            <?php if (!empty($prod['description'])): ?>
                                <p class="small text-secondary mb-3"><?= e($prod['description']) ?></p>
                            <?php endif; ?>
                            <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center">
                                <span class="small <?= (int) $prod['stock_qty'] > 0 ? 'text-success' : 'text-warning' ?>">
                                    <?= (int) $prod['stock_qty'] > 0 ? 'In Stock (' . (int) $prod['stock_qty'] . ')' : 'Made to Order' ?>
                                </span>
                                <?php if ($waDigits !== ''): ?>
                                    <?php $waText = rawurlencode('Hi! I saw "' . $prod['product_name'] . '" on your FEMORA Digital Catalogue and would like to order.'); ?>
                                    <a href="https://wa.me/<?= e($waDigits) ?>?text=<?= e($waText) ?>" target="_blank" rel="noopener noreferrer"
                                       class="btn btn-success btn-sm">
                                        <i class="bi bi-whatsapp"></i> Order
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <script>
            document.getElementById('copyCatalogueBtn')?.addEventListener('click', async function () {
                try {
                    await navigator.clipboard.writeText(window.location.href);
                    this.innerHTML = '<i class="bi bi-check2"></i> Link Copied!';
                    setTimeout(() => {
                        this.innerHTML = '<i class="bi bi-share"></i> Copy Share Link';
                    }, 2500);
                } catch (err) {
                    alert('Copy this link from your browser address bar: ' + window.location.href);
                }
            });
        </script>
    <?php endif; ?>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
