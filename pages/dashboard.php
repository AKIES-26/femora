<?php
/**
 * FEMORA - Entrepreneur Dashboard (pages/dashboard.php)
 *
 * Allows an entrepreneur to create, edit, or delete her business profile,
 * and add, edit, or delete her products.
 */
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/auth.php';

require_role(['entrepreneur', 'admin']);

$userId     = current_user_id();
$categories = $pdo->query('SELECT id, name FROM categories ORDER BY name ASC')->fetchAll();

// Load this user's business (if any)
$bizStmt = $pdo->prepare('SELECT * FROM businesses WHERE user_id = :uid LIMIT 1');
$bizStmt->execute([':uid' => $userId]);
$business = $bizStmt->fetch();

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $errors[] = 'Invalid session token. Please refresh and try again.';
    } else {
        $action = $_POST['action'] ?? '';

        // 1. Create or Update Business Profile
        if ($action === 'save_business') {
            $businessName = trim($_POST['business_name'] ?? '');
            $categoryId   = (int) ($_POST['category_id'] ?? 0);
            $tagline      = trim($_POST['tagline'] ?? '');
            $description  = trim($_POST['description'] ?? '');
            $city         = trim($_POST['city'] ?? '');
            $address      = trim($_POST['address'] ?? '');
            $phone        = trim($_POST['contact_phone'] ?? '');
            $contactEmail = trim($_POST['contact_email'] ?? '');
            $whatsapp     = trim($_POST['whatsapp'] ?? '');
            $isHomeBased  = isset($_POST['is_home_based']) ? 1 : 0;
            $isMom        = isset($_POST['is_mom_entrepreneur']) ? 1 : 0;
            $isSupplier   = isset($_POST['is_supplier']) ? 1 : 0;

            if ($businessName === '' || $categoryId <= 0 || $description === '' || $city === '') {
                $errors[] = 'Business name, category, city, and description are required.';
            }

            if (empty($errors)) {
                if ($business) {
                    $upd = $pdo->prepare('
                        UPDATE businesses
                        SET category_id = :category_id, business_name = :business_name, tagline = :tagline,
                            description = :description, city = :city, address = :address,
                            contact_phone = :phone, contact_email = :email, whatsapp = :whatsapp,
                            is_home_based = :home_based, is_mom_entrepreneur = :mom, is_supplier = :supplier
                        WHERE id = :id AND user_id = :uid
                    ');
                    $upd->execute([
                        ':category_id'   => $categoryId,
                        ':business_name' => $businessName,
                        ':tagline'       => $tagline !== '' ? $tagline : null,
                        ':description'   => $description,
                        ':city'          => $city,
                        ':address'       => $address !== '' ? $address : null,
                        ':phone'         => $phone !== '' ? $phone : null,
                        ':email'         => $contactEmail !== '' ? $contactEmail : null,
                        ':whatsapp'      => $whatsapp !== '' ? $whatsapp : null,
                        ':home_based'    => $isHomeBased,
                        ':mom'           => $isMom,
                        ':supplier'      => $isSupplier,
                        ':id'            => $business['id'],
                        ':uid'           => $userId,
                    ]);
                    set_flash('success', 'Business profile updated!');
                } else {
                    $ins = $pdo->prepare("
                        INSERT INTO businesses (
                            user_id, category_id, business_name, tagline, description, city, address,
                            contact_phone, contact_email, whatsapp, is_home_based, is_mom_entrepreneur, is_supplier, status
                        ) VALUES (
                            :uid, :category_id, :business_name, :tagline, :description, :city, :address,
                            :phone, :email, :whatsapp, :home_based, :mom, :supplier, 'pending'
                        )
                    ");
                    $ins->execute([
                        ':uid'           => $userId,
                        ':category_id'   => $categoryId,
                        ':business_name' => $businessName,
                        ':tagline'       => $tagline !== '' ? $tagline : null,
                        ':description'   => $description,
                        ':city'          => $city,
                        ':address'       => $address !== '' ? $address : null,
                        ':phone'         => $phone !== '' ? $phone : null,
                        ':email'         => $contactEmail !== '' ? $contactEmail : null,
                        ':whatsapp'      => $whatsapp !== '' ? $whatsapp : null,
                        ':home_based'    => $isHomeBased,
                        ':mom'           => $isMom,
                        ':supplier'      => $isSupplier,
                    ]);
                    set_flash('success', 'Business profile created! It is pending Admin approval to appear in the public Directory.');
                }

                header('Location: ' . base_url('pages/dashboard.php'));
                exit;
            }
        }

        // 2. Delete Business Profile
        if ($action === 'delete_business' && $business) {
            $del = $pdo->prepare('DELETE FROM businesses WHERE id = :id AND user_id = :uid');
            $del->execute([':id' => $business['id'], ':uid' => $userId]);
            set_flash('info', 'Your business listing and its products were deleted.');
            header('Location: ' . base_url('pages/dashboard.php'));
            exit;
        }

        // 3. Add or Update Product
        if (($action === 'add_product' || $action === 'edit_product') && $business) {
            $productId   = (int) ($_POST['product_id'] ?? 0);
            $productName = trim($_POST['product_name'] ?? '');
            $prodDesc    = trim($_POST['product_description'] ?? '');
            $price       = (float) ($_POST['price'] ?? 0);
            $stockQty    = max(0, (int) ($_POST['stock_qty'] ?? 0));
            $unit        = trim($_POST['unit'] ?? 'piece');
            $isAvail     = isset($_POST['is_available']) ? 1 : 0;

            if ($productName === '' || $price < 0) {
                $errors[] = 'Product name and a valid non-negative price are required.';
            }

            if (empty($errors)) {
                if ($action === 'edit_product' && $productId > 0) {
                    $updProd = $pdo->prepare('
                        UPDATE products
                        SET product_name = :name, description = :desc, price = :price,
                            stock_qty = :stock, unit = :unit, is_available = :avail
                        WHERE id = :pid AND business_id = :bid
                    ');
                    $updProd->execute([
                        ':name'  => $productName,
                        ':desc'  => $prodDesc !== '' ? $prodDesc : null,
                        ':price' => $price,
                        ':stock' => $stockQty,
                        ':unit'  => $unit !== '' ? $unit : 'piece',
                        ':avail' => $isAvail,
                        ':pid'   => $productId,
                        ':bid'   => $business['id'],
                    ]);
                    set_flash('success', 'Product updated successfully!');
                } else {
                    $insProd = $pdo->prepare('
                        INSERT INTO products (business_id, product_name, description, price, stock_qty, unit, is_available)
                        VALUES (:bid, :name, :desc, :price, :stock, :unit, :avail)
                    ');
                    $insProd->execute([
                        ':bid'   => $business['id'],
                        ':name'  => $productName,
                        ':desc'  => $prodDesc !== '' ? $prodDesc : null,
                        ':price' => $price,
                        ':stock' => $stockQty,
                        ':unit'  => $unit !== '' ? $unit : 'piece',
                        ':avail' => $isAvail,
                    ]);
                    set_flash('success', 'Product added to your business!');
                }

                header('Location: ' . base_url('pages/dashboard.php'));
                exit;
            }
        }

        // 4. Delete Product
        if ($action === 'delete_product' && $business) {
            $productId = (int) ($_POST['product_id'] ?? 0);
            $delProd = $pdo->prepare('DELETE FROM products WHERE id = :pid AND business_id = :bid');
            $delProd->execute([':pid' => $productId, ':bid' => $business['id']]);
            set_flash('info', 'Product removed.');
            header('Location: ' . base_url('pages/dashboard.php'));
            exit;
        }
    }
}

// Fetch products & optional product being edited
$products = [];
$editingProduct = null;
if ($business) {
    $prodStmt = $pdo->prepare('SELECT * FROM products WHERE business_id = :bid ORDER BY id DESC');
    $prodStmt->execute([':bid' => $business['id']]);
    $products = $prodStmt->fetchAll();

    $editId = filter_input(INPUT_GET, 'edit_product', FILTER_VALIDATE_INT);
    if ($editId) {
        foreach ($products as $p) {
            if ((int) $p['id'] === $editId) {
                $editingProduct = $p;
                break;
            }
        }
    }
}

$pageTitle = 'Entrepreneur Dashboard';
require_once __DIR__ . '/../includes/header.php';
?>

<section class="container my-4 my-md-5">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-4">
        <div>
            <h1 class="h2 fw-bold mb-1">My Entrepreneur Dashboard</h1>
            <p class="femora-help-line mb-0">Welcome, <?= e(current_user_name()) ?> — pick a tile below to manage your business and tools.</p>
        </div>
        <?php if ($business): ?>
            <div class="d-flex flex-wrap gap-2">
                <?php if ($business['status'] === 'approved'): ?>
                    <a href="<?= e(base_url('pages/business.php?id=' . (int) $business['id'])) ?>" class="btn btn-outline-femora btn-sm">
                        <i class="bi bi-eye"></i> Public Page
                    </a>
                <?php endif; ?>
                <a href="<?= e(base_url('pages/catalogue.php?id=' . (int) $business['id'])) ?>" class="btn btn-outline-femora btn-sm">
                    <i class="bi bi-journal-richtext"></i> Digital Catalogue
                </a>
                <span class="badge align-self-center fs-6 <?= $business['status'] === 'approved' ? 'bg-success' : ($business['status'] === 'rejected' ? 'bg-danger' : 'bg-warning text-dark') ?>">
                    Status: <?= e(ucfirst($business['status'])) ?>
                </span>
            </div>
        <?php endif; ?>
    </div>

    <!-- 6 Big Dashboard Tiles -->
    <div class="row g-3 mb-5">
        <div class="col-6 col-md-4 col-lg-2">
            <a href="#my-business" class="femora-action-tile">
                <i class="bi bi-shop"></i>
                <span class="fw-bold small">My Business</span>
            </a>
        </div>
        <div class="col-6 col-md-4 col-lg-2">
            <a href="#my-products" class="femora-action-tile">
                <i class="bi bi-box-seam"></i>
                <span class="fw-bold small">My Products</span>
            </a>
        </div>
        <div class="col-6 col-md-4 col-lg-2">
            <a href="<?= e(base_url('pages/business_manager.php')) ?>" class="femora-action-tile">
                <i class="bi bi-kanban"></i>
                <span class="fw-bold small">Enquiries &amp; Orders</span>
            </a>
        </div>
        <div class="col-6 col-md-4 col-lg-2">
            <a href="<?= e(base_url('pages/marketing_assistant.php')) ?>" class="femora-action-tile">
                <i class="bi bi-megaphone-fill"></i>
                <span class="fw-bold small">Marketing Help</span>
            </a>
        </div>
        <div class="col-6 col-md-4 col-lg-2">
            <a href="<?= e(base_url('pages/challenge.php')) ?>" class="femora-action-tile">
                <i class="bi bi-trophy-fill"></i>
                <span class="fw-bold small">30-Day Challenge</span>
            </a>
        </div>
        <div class="col-6 col-md-4 col-lg-2">
            <a href="<?= e(base_url('pages/collaborations.php')) ?>" class="femora-action-tile">
                <i class="bi bi-people-fill"></i>
                <span class="fw-bold small">Collaboration</span>
            </a>
        </div>
    </div>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <ul class="mb-0 ps-3">
                <?php foreach ($errors as $err): ?>
                    <li><?= e($err) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <div class="row g-4">
        <!-- Left Column: Business Profile Form -->
        <div class="col-lg-6" id="my-business">
            <div class="card femora-card p-4">
                <h2 class="h5 fw-bold mb-3">
                    <?= $business ? 'Edit Business Profile' : 'Register Your Business Profile' ?>
                </h2>

                <form method="POST" action="<?= e(base_url('pages/dashboard.php')) ?>" class="needs-validation" novalidate>
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                    <input type="hidden" name="action" value="save_business">

                    <div class="mb-3">
                        <label for="business_name" class="form-label fw-semibold">Business Name *</label>
                        <input type="text" id="business_name" name="business_name" class="form-control"
                               value="<?= e($business['business_name'] ?? '') ?>" required>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-sm-6">
                            <label for="category_id" class="form-label fw-semibold">Category *</label>
                            <select id="category_id" name="category_id" class="form-select" required>
                                <option value="">Select Category</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?= (int) $cat['id'] ?>"
                                        <?= (int) ($business['category_id'] ?? 0) === (int) $cat['id'] ? 'selected' : '' ?>>
                                        <?= e($cat['name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-sm-6">
                            <label for="city" class="form-label fw-semibold">City *</label>
                            <input type="text" id="city" name="city" class="form-control"
                                   value="<?= e($business['city'] ?? '') ?>" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="tagline" class="form-label fw-semibold">Short Tagline</label>
                        <input type="text" id="tagline" name="tagline" class="form-control"
                               placeholder="e.g. Handmade soy candles crafted from home"
                               value="<?= e($business['tagline'] ?? '') ?>">
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label fw-semibold">Description *</label>
                        <textarea id="description" name="description" rows="3" class="form-control" required><?= e($business['description'] ?? '') ?></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="address" class="form-label fw-semibold">Neighbourhood / Address</label>
                        <input type="text" id="address" name="address" class="form-control"
                               value="<?= e($business['address'] ?? '') ?>">
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-sm-4">
                            <label for="contact_phone" class="form-label fw-semibold">Phone</label>
                            <input type="text" id="contact_phone" name="contact_phone" class="form-control"
                                   value="<?= e($business['contact_phone'] ?? '') ?>">
                        </div>
                        <div class="col-sm-4">
                            <label for="whatsapp" class="form-label fw-semibold">WhatsApp</label>
                            <input type="text" id="whatsapp" name="whatsapp" class="form-control"
                                   value="<?= e($business['whatsapp'] ?? '') ?>">
                        </div>
                        <div class="col-sm-4">
                            <label for="contact_email" class="form-label fw-semibold">Business Email</label>
                            <input type="email" id="contact_email" name="contact_email" class="form-control"
                                   value="<?= e($business['contact_email'] ?? '') ?>">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold d-block">Business Tags</label>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" id="is_home_based" name="is_home_based"
                                   <?= !empty($business['is_home_based']) ? 'checked' : '' ?>>
                            <label class="form-check-label small" for="is_home_based">Home-Based</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" id="is_mom_entrepreneur" name="is_mom_entrepreneur"
                                   <?= !empty($business['is_mom_entrepreneur']) ? 'checked' : '' ?>>
                            <label class="form-check-label small" for="is_mom_entrepreneur">Mom Entrepreneur</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" id="is_supplier" name="is_supplier"
                                   <?= !empty($business['is_supplier']) ? 'checked' : '' ?>>
                            <label class="form-check-label small" for="is_supplier">Women Supplier</label>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-femora w-100">
                        <?= $business ? 'Save Business Changes' : 'Create Business Profile' ?>
                    </button>
                </form>

                <?php if ($business): ?>
                    <form method="POST" action="<?= e(base_url('pages/dashboard.php')) ?>" class="mt-3"
                          onsubmit="return confirm('Delete your entire business profile and all its products?');">
                        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                        <input type="hidden" name="action" value="delete_business">
                        <button type="submit" class="btn btn-outline-danger btn-sm w-100">
                            Delete Business Listing
                        </button>
                    </form>
                <?php endif; ?>
            </div>
        </div>

        <!-- Right Column: Products Management -->
        <div class="col-lg-6" id="my-products">
            <?php if (!$business): ?>
                <div class="card femora-card p-4 text-center">
                    <i class="bi bi-box-seam fs-1 text-muted mb-2"></i>
                    <h2 class="h5 fw-bold">Add Your Products Next</h2>
                    <p class="text-muted small mb-0">
                        Save your business profile on the left first, then you can add, edit, and manage your products here.
                    </p>
                </div>
            <?php else: ?>
                <div class="card femora-card p-4 mb-4">
                    <h2 class="h5 fw-bold mb-3">
                        <?= $editingProduct ? 'Edit Product' : 'Add a New Product / Service' ?>
                    </h2>

                    <form method="POST" action="<?= e(base_url('pages/dashboard.php')) ?>" class="needs-validation" novalidate>
                        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                        <input type="hidden" name="action" value="<?= $editingProduct ? 'edit_product' : 'add_product' ?>">
                        <?php if ($editingProduct): ?>
                            <input type="hidden" name="product_id" value="<?= (int) $editingProduct['id'] ?>">
                        <?php endif; ?>

                        <div class="mb-3">
                            <label for="product_name" class="form-label fw-semibold">Product Name *</label>
                            <input type="text" id="product_name" name="product_name" class="form-control"
                                   value="<?= e($editingProduct['product_name'] ?? '') ?>" required>
                        </div>

                        <div class="mb-3">
                            <label for="product_description" class="form-label fw-semibold">Description</label>
                            <textarea id="product_description" name="product_description" rows="2" class="form-control"><?= e($editingProduct['description'] ?? '') ?></textarea>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-sm-4">
                                <label for="price" class="form-label fw-semibold">Price (₹) *</label>
                                <input type="number" step="0.01" min="0" id="price" name="price" class="form-control"
                                       value="<?= e((string) ($editingProduct['price'] ?? '')) ?>" required>
                            </div>
                            <div class="col-sm-4">
                                <label for="stock_qty" class="form-label fw-semibold">Stock Qty</label>
                                <input type="number" min="0" id="stock_qty" name="stock_qty" class="form-control"
                                       value="<?= e((string) ($editingProduct['stock_qty'] ?? '10')) ?>">
                            </div>
                            <div class="col-sm-4">
                                <label for="unit" class="form-label fw-semibold">Unit</label>
                                <input type="text" id="unit" name="unit" class="form-control"
                                       placeholder="piece / pack"
                                       value="<?= e($editingProduct['unit'] ?? 'piece') ?>">
                            </div>
                        </div>

                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" id="is_available" name="is_available"
                                   <?= $editingProduct ? ((int) $editingProduct['is_available'] === 1 ? 'checked' : '') : 'checked' ?>>
                            <label class="form-check-label small" for="is_available">Available for customers</label>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-femora">
                                <?= $editingProduct ? 'Update Product' : 'Add Product' ?>
                            </button>
                            <?php if ($editingProduct): ?>
                                <a href="<?= e(base_url('pages/dashboard.php')) ?>" class="btn btn-outline-secondary">Cancel</a>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>

                <!-- Product List -->
                <div class="card femora-card p-4">
                    <h2 class="h5 fw-bold mb-3">Your Products (<?= count($products) ?>)</h2>
                    <?php if (empty($products)): ?>
                        <p class="text-muted small mb-0">No products added yet.</p>
                    <?php else: ?>
                        <div class="list-group list-group-flush">
                            <?php foreach ($products as $prod): ?>
                                <div class="list-group-item px-0 d-flex justify-content-between align-items-start gap-2">
                                    <div>
                                        <div class="fw-semibold">
                                            <?= e($prod['product_name']) ?>
                                            <?php if ((int) $prod['is_available'] !== 1): ?>
                                                <span class="badge bg-secondary">Hidden</span>
                                            <?php endif; ?>
                                        </div>
                                        <div class="small text-muted">
                                            <?= e(format_price($prod['price'])) ?> / <?= e($prod['unit']) ?>
                                            &bull; Stock: <?= (int) $prod['stock_qty'] ?>
                                        </div>
                                    </div>
                                    <div class="d-flex gap-1">
                                        <a href="<?= e(base_url('pages/dashboard.php?edit_product=' . (int) $prod['id'])) ?>"
                                           class="btn btn-sm btn-outline-primary">Edit</a>
                                        <form method="POST" action="<?= e(base_url('pages/dashboard.php')) ?>"
                                              onsubmit="return confirm('Delete this product?');">
                                            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                            <input type="hidden" name="action" value="delete_product">
                                            <input type="hidden" name="product_id" value="<?= (int) $prod['id'] ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                        </form>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
