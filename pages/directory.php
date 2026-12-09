<?php
/**
 * FEMORA - Women Entrepreneurs Directory (pages/directory.php)
 *
 * Displays all approved women-owned businesses with keyword search,
 * category filter, and entrepreneur type filter (home-based / mom / supplier).
 */
$pageTitle = 'Entrepreneurs Directory';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/header.php';

// Read filter inputs safely from URL query string
$search     = trim($_GET['q'] ?? '');
$categoryId = filter_input(INPUT_GET, 'category', FILTER_VALIDATE_INT) ?: 0;
$typeFilter = trim($_GET['type'] ?? '');

// Load categories for dropdown
$categories = $pdo->query('SELECT id, name FROM categories ORDER BY name ASC')->fetchAll();

// Build SQL query dynamically using prepared statement parameters
$sql = "
    SELECT b.*, c.name AS category_name, u.full_name AS owner_name,
           (SELECT COUNT(*) FROM products p WHERE p.business_id = b.id AND p.is_available = 1) AS product_count
    FROM businesses b
    JOIN categories c ON b.category_id = c.id
    JOIN users u ON b.user_id = u.id
    WHERE b.status = 'approved'
";
$params = [];

if ($search !== '') {
    $sql .= " AND (b.business_name LIKE :q1 OR b.tagline LIKE :q2 OR b.description LIKE :q3 OR b.city LIKE :q4)";
    $likeValue = '%' . $search . '%';
    $params[':q1'] = $likeValue;
    $params[':q2'] = $likeValue;
    $params[':q3'] = $likeValue;
    $params[':q4'] = $likeValue;
}

if ($categoryId > 0) {
    $sql .= " AND b.category_id = :category_id";
    $params[':category_id'] = $categoryId;
}

if ($typeFilter === 'home_based') {
    $sql .= " AND b.is_home_based = 1";
} elseif ($typeFilter === 'mom') {
    $sql .= " AND b.is_mom_entrepreneur = 1";
} elseif ($typeFilter === 'supplier') {
    $sql .= " AND b.is_supplier = 1";
}

$sql .= " ORDER BY b.created_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$businesses = $stmt->fetchAll();
?>

<section class="container my-4 my-md-5">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-2">
        <div>
            <h1 class="h2 fw-bold mb-1">Women Entrepreneurs Directory</h1>
            <p class="text-muted mb-0">Explore verified businesses across India on FEMORA</p>
        </div>
        <span class="badge rounded-pill badge-femora-soft fs-6 px-3 py-2 align-self-start">
            <?= count($businesses) ?> business(es) found
        </span>
    </div>

    <!-- Search & Filter Form -->
    <form method="GET" action="<?= e(base_url('pages/directory.php')) ?>" class="card femora-card p-3 p-md-4 mb-4">
        <div class="row g-3 align-items-end">
            <div class="col-md-4">
                <label for="q" class="form-label small fw-semibold">Search Keyword or City</label>
                <input type="text" id="q" name="q" class="form-control"
                       placeholder="e.g. cake, Jaipur, boutique..."
                       value="<?= e($search) ?>">
            </div>

            <div class="col-md-3">
                <label for="category" class="form-label small fw-semibold">Category</label>
                <select id="category" name="category" class="form-select">
                    <option value="">All Categories</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= (int) $cat['id'] ?>"
                            <?= $categoryId === (int) $cat['id'] ? 'selected' : '' ?>>
                            <?= e($cat['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-3">
                <label for="type" class="form-label small fw-semibold">Entrepreneur Type</label>
                <select id="type" name="type" class="form-select">
                    <option value="">All Types</option>
                    <option value="home_based" <?= $typeFilter === 'home_based' ? 'selected' : '' ?>>Home-Based</option>
                    <option value="mom" <?= $typeFilter === 'mom' ? 'selected' : '' ?>>Mom Entrepreneur</option>
                    <option value="supplier" <?= $typeFilter === 'supplier' ? 'selected' : '' ?>>Women Supplier</option>
                </select>
            </div>

            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-femora w-100">Filter</button>
                <a href="<?= e(base_url('pages/directory.php')) ?>" class="btn btn-outline-secondary" title="Reset filters">
                    Reset
                </a>
            </div>
        </div>
    </form>

    <!-- Directory Results -->
    <?php if (empty($businesses)): ?>
        <div class="card femora-card p-5 text-center">
            <i class="bi bi-search fs-1 text-muted mb-2"></i>
            <h2 class="h5 fw-bold">No matching businesses found</h2>
            <p class="text-muted mb-3">Try clearing your search keyword or selecting another category.</p>
            <div>
                <a href="<?= e(base_url('pages/directory.php')) ?>" class="btn btn-femora btn-sm">Show All Businesses</a>
            </div>
        </div>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach ($businesses as $biz): ?>
                <?php require __DIR__ . '/../includes/business_card.php'; ?>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
