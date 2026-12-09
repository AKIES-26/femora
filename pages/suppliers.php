<?php
/**
 * FEMORA - Women Supplier Finder (pages/suppliers.php)
 *
 * Search for verified women-owned suppliers of packaging, craft supplies,
 * textiles, and wholesale goods by category or city.
 */
$pageTitle = 'Women Supplier Finder';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/header.php';

$search     = trim($_GET['q'] ?? '');
$categoryId = filter_input(INPUT_GET, 'category', FILTER_VALIDATE_INT) ?: 0;
$categories = $pdo->query('SELECT id, name FROM categories ORDER BY name ASC')->fetchAll();

$sql = "
    SELECT b.*, c.name AS category_name, u.full_name AS owner_name,
           (SELECT COUNT(*) FROM products p WHERE p.business_id = b.id AND p.is_available = 1) AS product_count
    FROM businesses b
    JOIN categories c ON b.category_id = c.id
    JOIN users u ON b.user_id = u.id
    WHERE b.status = 'approved' AND b.is_supplier = 1
";
$params = [];

if ($search !== '') {
    $sql .= " AND (b.business_name LIKE :q1 OR b.description LIKE :q2 OR b.city LIKE :q3)";
    $like = '%' . $search . '%';
    $params[':q1'] = $like;
    $params[':q2'] = $like;
    $params[':q3'] = $like;
}
if ($categoryId > 0) {
    $sql .= " AND b.category_id = :cid";
    $params[':cid'] = $categoryId;
}

$sql .= ' ORDER BY b.created_at DESC';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$suppliers = $stmt->fetchAll();
?>

<section class="container my-4 my-md-5">
    <div class="femora-hero p-4 p-md-5 mb-4">
        <h1 class="h2 fw-bold mb-2"><i class="bi bi-truck femora-text-primary"></i> Women Supplier Finder</h1>
        <p class="text-secondary mb-0">
            Source fabrics, packaging, handmade materials, and bulk supplies directly from women-led suppliers.
        </p>
    </div>

    <form method="GET" action="<?= e(base_url('pages/suppliers.php')) ?>" class="card femora-card p-4 mb-4">
        <div class="row g-3 align-items-end">
            <div class="col-md-5">
                <label class="form-label small fw-semibold">Search Keyword or City</label>
                <input type="text" name="q" class="form-control" placeholder="e.g. Kochi, cotton, candles..."
                       value="<?= e($search) ?>">
            </div>
            <div class="col-md-5">
                <label class="form-label small fw-semibold">Category</label>
                <select name="category" class="form-select">
                    <option value="">All Categories</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= (int) $cat['id'] ?>" <?= $categoryId === (int) $cat['id'] ? 'selected' : '' ?>>
                            <?= e($cat['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-femora w-100">Find</button>
                <a href="<?= e(base_url('pages/suppliers.php')) ?>" class="btn btn-outline-secondary">Reset</a>
            </div>
        </div>
    </form>

    <?php if (empty($suppliers)): ?>
        <div class="card femora-card p-4 text-center text-muted">No matching women suppliers found.</div>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach ($suppliers as $biz): ?>
                <?php require __DIR__ . '/../includes/business_card.php'; ?>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
