<?php
/**
 * FEMORA - Business Detail Page (pages/business.php)
 *
 * Shows a single approved business profile, its contact details,
 * and all available products/services.
 */
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/auth.php';

$businessId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$business   = null;
$products   = [];
$enquiryErr = '';

if ($businessId) {
    $stmt = $pdo->prepare("
        SELECT b.*, c.name AS category_name, u.full_name AS owner_name
        FROM businesses b
        JOIN categories c ON b.category_id = c.id
        JOIN users u ON b.user_id = u.id
        WHERE b.id = :id AND b.status = 'approved'
        LIMIT 1
    ");
    $stmt->execute([':id' => $businessId]);
    $business = $stmt->fetch();

    if ($business) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'send_enquiry') {
            if (!verify_csrf()) {
                $enquiryErr = 'Invalid form session.';
            } else {
                $custName    = trim($_POST['customer_name'] ?? '');
                $custContact = trim($_POST['customer_contact'] ?? '');
                $prodId      = (int) ($_POST['product_id'] ?? 0);
                $qty         = max(1, (int) ($_POST['quantity'] ?? 1));
                $recType     = ($_POST['record_type'] ?? 'enquiry') === 'order' ? 'order' : 'enquiry';
                $notes       = trim($_POST['notes'] ?? '');

                if ($custName === '' || $custContact === '') {
                    $enquiryErr = 'Please enter your name and phone or email.';
                } else {
                    $ins = $pdo->prepare("
                        INSERT INTO orders_enquiries (business_id, product_id, customer_user_id, customer_name, customer_contact, quantity, record_type, status, notes)
                        VALUES (:bid, :pid, :cuid, :cname, :ccontact, :qty, :rtype, 'new', :notes)
                    ");
                    $ins->execute([
                        ':bid'      => $businessId,
                        ':pid'      => $prodId > 0 ? $prodId : null,
                        ':cuid'     => is_logged_in() ? current_user_id() : null,
                        ':cname'    => $custName,
                        ':ccontact' => $custContact,
                        ':qty'      => $qty,
                        ':rtype'    => $recType,
                        ':notes'    => $notes !== '' ? $notes : null,
                    ]);
                    set_flash('success', 'Your ' . $recType . ' has been sent to ' . $business['business_name'] . '!');
                    header('Location: ' . base_url('pages/business.php?id=' . $businessId));
                    exit;
                }
            }
        }

        $prodStmt = $pdo->prepare("
            SELECT *
            FROM products
            WHERE business_id = :business_id AND is_available = 1
            ORDER BY id DESC
        ");
        $prodStmt->execute([':business_id' => $businessId]);
        $products = $prodStmt->fetchAll();
    }
}

$pageTitle = $business ? $business['business_name'] : 'Business Not Found';
require_once __DIR__ . '/../includes/header.php';
?>

<section class="container my-4 my-md-5">
    <div class="mb-3">
        <a href="<?= e(base_url('pages/directory.php')) ?>" class="btn btn-sm btn-outline-femora">
            <i class="bi bi-arrow-left"></i> Back to Directory
        </a>
    </div>

    <?php if (!$business): ?>
        <div class="card femora-card p-5 text-center">
            <h1 class="h4 fw-bold mb-2">Business Not Found</h1>
            <p class="text-muted mb-3">
                This business listing may not exist or is awaiting admin approval.
            </p>
            <div>
                <a href="<?= e(base_url('pages/directory.php')) ?>" class="btn btn-femora">Browse Directory</a>
            </div>
        </div>
    <?php else: ?>
        <!-- Business Header & Profile -->
        <div class="row g-4 mb-5">
            <div class="col-lg-8">
                <div class="card femora-card p-4 p-md-5 h-100">
                    <div class="d-flex flex-wrap gap-2 mb-3">
                        <span class="badge rounded-pill badge-femora-soft">
                            <?= e($business['category_name']) ?>
                        </span>
                        <?php if ((int) $business['is_home_based'] === 1): ?>
                            <span class="badge rounded-pill badge-home-based">Home-Based</span>
                        <?php endif; ?>
                        <?php if ((int) $business['is_mom_entrepreneur'] === 1): ?>
                            <span class="badge rounded-pill badge-mom">Mom Entrepreneur</span>
                        <?php endif; ?>
                        <?php if ((int) $business['is_supplier'] === 1): ?>
                            <span class="badge rounded-pill badge-supplier">Women Supplier</span>
                        <?php endif; ?>
                    </div>

                    <h1 class="h2 fw-bold mb-1"><?= e($business['business_name']) ?></h1>
                    <p class="text-muted mb-3">
                        Founded by <strong><?= e($business['owner_name']) ?></strong> &bull;
                        <i class="bi bi-geo-alt"></i> <?= e($business['city']) ?>
                    </p>

                    <?php if (!empty($business['tagline'])): ?>
                        <p class="lead fs-6 femora-text-primary fw-semibold mb-3">
                            “<?= e($business['tagline']) ?>”
                        </p>
                    <?php endif; ?>

                    <h2 class="h6 fw-bold text-uppercase text-muted mb-2">About the Business</h2>
                    <p class="text-secondary mb-0" style="white-space: pre-line;">
                        <?= e($business['description']) ?>
                    </p>
                </div>
            </div>

            <!-- Contact Details Card -->
            <div class="col-lg-4">
                <div class="card femora-card p-4 h-100">
                    <h2 class="h5 fw-bold mb-3">
                        <i class="bi bi-chat-dots femora-text-primary"></i> Contact Details
                    </h2>

                    <ul class="list-unstyled mb-4">
                        <li class="mb-3">
                            <div class="small text-muted">Location</div>
                            <div class="fw-semibold">
                                <?= e($business['address'] ?: $business['city']) ?>
                            </div>
                        </li>
                        <?php if (!empty($business['contact_phone'])): ?>
                            <li class="mb-3">
                                <div class="small text-muted">Phone</div>
                                <div class="fw-semibold">
                                    <a href="tel:<?= e($business['contact_phone']) ?>" class="text-decoration-none">
                                        <?= e($business['contact_phone']) ?>
                                    </a>
                                </div>
                            </li>
                        <?php endif; ?>
                        <?php if (!empty($business['whatsapp'])): ?>
                            <li class="mb-3">
                                <div class="small text-muted">WhatsApp</div>
                                <div class="fw-semibold text-success">
                                    <i class="bi bi-whatsapp"></i> <?= e($business['whatsapp']) ?>
                                </div>
                            </li>
                        <?php endif; ?>
                        <?php if (!empty($business['contact_email'])): ?>
                            <li class="mb-0">
                                <div class="small text-muted">Email</div>
                                <div class="fw-semibold">
                                    <a href="mailto:<?= e($business['contact_email']) ?>" class="text-decoration-none">
                                        <?= e($business['contact_email']) ?>
                                    </a>
                                </div>
                            </li>
                        <?php endif; ?>
                    </ul>

                    <?php if (!empty($business['whatsapp'])): ?>
                        <?php $waDigits = preg_replace('/\D+/', '', $business['whatsapp']); ?>
                        <a href="https://wa.me/<?= e($waDigits) ?>" target="_blank" rel="noopener noreferrer"
                           class="btn btn-success w-100 mt-auto mb-2">
                            <i class="bi bi-whatsapp"></i> Message on WhatsApp
                        </a>
                    <?php endif; ?>
                    <a href="<?= e(base_url('pages/catalogue.php?id=' . (int) $business['id'])) ?>"
                       class="btn btn-outline-femora w-100">
                        <i class="bi bi-journal-richtext"></i> View Digital Catalogue
                    </a>
                </div>
            </div>
        </div>

        <!-- Products & Services Section -->
        <div>
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="h4 fw-bold mb-0">Products &amp; Services</h2>
                <span class="text-muted small"><?= count($products) ?> item(s)</span>
            </div>

            <?php if (empty($products)): ?>
                <div class="card femora-card p-4 text-center text-muted">
                    No products listed yet for this business.
                </div>
            <?php else: ?>
                <div class="row g-4">
                    <?php foreach ($products as $prod): ?>
                        <div class="col-md-6 col-lg-4">
                            <div class="card femora-card h-100 p-4">
                                <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                                    <h3 class="h6 fw-bold mb-0"><?= e($prod['product_name']) ?></h3>
                                    <span class="badge rounded-pill badge-femora-soft">
                                        <?= e(format_price($prod['price'])) ?> / <?= e($prod['unit'] ?: 'unit') ?>
                                    </span>
                                </div>

                                <?php if (!empty($prod['description'])): ?>
                                    <p class="small text-muted mb-3"><?= e($prod['description']) ?></p>
                                <?php endif; ?>

                                <div class="mt-auto pt-2 border-top d-flex justify-content-between align-items-center small">
                                    <?php if ((int) $prod['stock_qty'] > 0): ?>
                                        <span class="text-success fw-semibold">
                                            <i class="bi bi-check-circle"></i> In Stock (<?= (int) $prod['stock_qty'] ?>)
                                        </span>
                                    <?php else: ?>
                                        <span class="text-warning fw-semibold">Made to Order</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Send Enquiry / Place Order Form -->
        <div class="card femora-card p-4 p-md-5 mt-5">
            <h2 class="h4 fw-bold mb-2">Send an Enquiry or Order Request</h2>
            <p class="text-muted small mb-3">
                Your request goes straight to the entrepreneur's Smart Business Manager. Registered customers earn loyalty points when orders are completed!
            </p>
            <?php if ($enquiryErr !== ''): ?>
                <div class="alert alert-danger"><?= e($enquiryErr) ?></div>
            <?php endif; ?>
            <form method="POST" action="<?= e(base_url('pages/business.php?id=' . (int) $business['id'])) ?>" class="row g-3 needs-validation" novalidate>
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                <input type="hidden" name="action" value="send_enquiry">

                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Your Name *</label>
                    <input type="text" name="customer_name" class="form-control"
                           value="<?= e(current_user_name()) ?>" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Phone or Email *</label>
                    <input type="text" name="customer_contact" class="form-control"
                           value="<?= e($_SESSION['user_email'] ?? '') ?>" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Request Type</label>
                    <select name="record_type" class="form-select">
                        <option value="enquiry">Product Enquiry</option>
                        <option value="order">Place Order</option>
                    </select>
                </div>
                <div class="col-md-5">
                    <label class="form-label small fw-semibold">Product (Optional)</label>
                    <select name="product_id" class="form-select">
                        <option value="">General Enquiry</option>
                        <?php foreach ($products as $prod): ?>
                            <option value="<?= (int) $prod['id'] ?>">
                                <?= e($prod['product_name']) ?> (<?= e(format_price($prod['price'])) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold">Quantity</label>
                    <input type="number" min="1" name="quantity" value="1" class="form-control">
                </div>
                <div class="col-md-5">
                    <label class="form-label small fw-semibold">Notes / Customization</label>
                    <input type="text" name="notes" class="form-control" placeholder="Date needed, flavor, size...">
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-femora">Submit Request</button>
                </div>
            </form>
        </div>
    <?php endif; ?>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
