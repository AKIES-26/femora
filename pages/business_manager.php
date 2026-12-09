<?php
/**
 * FEMORA - Smart Business Manager (pages/business_manager.php)
 *
 * Simple stock tracker, product enquiries, and order status manager
 * for registered entrepreneurs. Completing an order for a registered customer
 * awards +10 Repeat Customer Reward points automatically.
 */
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/auth.php';

require_role(['entrepreneur', 'admin']);

$bizStmt = $pdo->prepare('SELECT * FROM businesses WHERE user_id = :uid LIMIT 1');
$bizStmt->execute([':uid' => current_user_id()]);
$business = $bizStmt->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $business) {
    if (verify_csrf()) {
        $action = $_POST['action'] ?? '';

        if ($action === 'update_stock') {
            $pid = (int) ($_POST['product_id'] ?? 0);
            $qty = max(0, (int) ($_POST['stock_qty'] ?? 0));
            $upd = $pdo->prepare('UPDATE products SET stock_qty = :qty WHERE id = :pid AND business_id = :bid');
            $upd->execute([':qty' => $qty, ':pid' => $pid, ':bid' => $business['id']]);
            set_flash('success', 'Stock quantity updated.');
        } elseif ($action === 'add_record') {
            $custName    = trim($_POST['customer_name'] ?? '');
            $custContact = trim($_POST['customer_contact'] ?? '');
            $prodId      = (int) ($_POST['product_id'] ?? 0);
            $qty         = max(1, (int) ($_POST['quantity'] ?? 1));
            $type        = ($_POST['record_type'] ?? 'enquiry') === 'order' ? 'order' : 'enquiry';
            $notes       = trim($_POST['notes'] ?? '');

            if ($custName !== '' && $custContact !== '') {
                $ins = $pdo->prepare('
                    INSERT INTO orders_enquiries (business_id, product_id, customer_name, customer_contact, quantity, record_type, status, notes)
                    VALUES (:bid, :pid, :cname, :ccontact, :qty, :rtype, \'new\', :notes)
                ');
                $ins->execute([
                    ':bid'      => $business['id'],
                    ':pid'      => $prodId > 0 ? $prodId : null,
                    ':cname'    => $custName,
                    ':ccontact' => $custContact,
                    ':qty'      => $qty,
                    ':rtype'    => $type,
                    ':notes'    => $notes !== '' ? $notes : null,
                ]);
                set_flash('success', 'New ' . $type . ' recorded.');
            }
        } elseif ($action === 'update_order_status') {
            $oid       = (int) ($_POST['order_id'] ?? 0);
            $newStatus = $_POST['status'] ?? 'new';
            $allowed   = ['new', 'in_progress', 'completed', 'cancelled'];

            if ($oid > 0 && in_array($newStatus, $allowed, true)) {
                $curStmt = $pdo->prepare('SELECT status, customer_user_id FROM orders_enquiries WHERE id = :id AND business_id = :bid LIMIT 1');
                $curStmt->execute([':id' => $oid, ':bid' => $business['id']]);
                $existing = $curStmt->fetch();

                if ($existing) {
                    $upd = $pdo->prepare('UPDATE orders_enquiries SET status = :st WHERE id = :id AND business_id = :bid');
                    $upd->execute([':st' => $newStatus, ':id' => $oid, ':bid' => $business['id']]);

                    // Award +10 loyalty points when moving an order to completed for a registered customer
                    if ($newStatus === 'completed' && $existing['status'] !== 'completed' && !empty($existing['customer_user_id'])) {
                        $rew = $pdo->prepare('
                            INSERT INTO customer_rewards (customer_user_id, business_id, points)
                            VALUES (:cuid, :bid, 10)
                            ON DUPLICATE KEY UPDATE points = points + 10
                        ');
                        $rew->execute([':cuid' => $existing['customer_user_id'], ':bid' => $business['id']]);
                    }
                    set_flash('success', 'Status updated!');
                }
            }
        }
    }
    header('Location: ' . base_url('pages/business_manager.php'));
    exit;
}

$products = [];
$orders   = [];
if ($business) {
    $pStmt = $pdo->prepare('SELECT * FROM products WHERE business_id = :bid ORDER BY stock_qty ASC, id DESC');
    $pStmt->execute([':bid' => $business['id']]);
    $products = $pStmt->fetchAll();

    $oStmt = $pdo->prepare('
        SELECT oe.*, p.product_name
        FROM orders_enquiries oe
        LEFT JOIN products p ON oe.product_id = p.id
        WHERE oe.business_id = :bid
        ORDER BY oe.created_at DESC
    ');
    $oStmt->execute([':bid' => $business['id']]);
    $orders = $oStmt->fetchAll();
}

$pageTitle = 'Smart Business Manager';
require_once __DIR__ . '/../includes/header.php';
?>

<section class="container my-4 my-md-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h2 fw-bold mb-1"><i class="bi bi-kanban femora-text-primary"></i> Smart Business Manager</h1>
            <p class="text-muted mb-0">Track your product stock, customer enquiries, and order progress in one place</p>
        </div>
        <a href="<?= e(base_url('pages/dashboard.php')) ?>" class="btn btn-outline-femora btn-sm">Back to Dashboard</a>
    </div>

    <?php if (!$business): ?>
        <div class="card femora-card p-5 text-center">
            <h2 class="h5 fw-bold mb-2">No Business Profile Yet</h2>
            <p class="text-muted mb-3">Create your business profile in the Entrepreneur Dashboard to use Smart Business Manager.</p>
            <div><a href="<?= e(base_url('pages/dashboard.php')) ?>" class="btn btn-femora">Go to Dashboard</a></div>
        </div>
    <?php else: ?>
        <div class="row g-4">
            <!-- Stock Manager & Manual Order Entry -->
            <div class="col-lg-5">
                <div class="card femora-card p-4 mb-4">
                    <h2 class="h5 fw-bold mb-3">Quick Stock Manager</h2>
                    <?php if (empty($products)): ?>
                        <p class="small text-muted mb-0">Add products from your Dashboard first.</p>
                    <?php else: ?>
                        <div class="d-flex flex-column gap-2">
                            <?php foreach ($products as $p): ?>
                                <form method="POST" action="<?= e(base_url('pages/business_manager.php')) ?>"
                                      class="d-flex justify-content-between align-items-center gap-2 border-bottom pb-2">
                                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                    <input type="hidden" name="action" value="update_stock">
                                    <input type="hidden" name="product_id" value="<?= (int) $p['id'] ?>">
                                    <div class="small">
                                        <div class="fw-semibold"><?= e($p['product_name']) ?></div>
                                        <?php if ((int) $p['stock_qty'] <= 3): ?>
                                            <span class="text-danger">Low stock</span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="d-flex gap-1 align-items-center">
                                        <input type="number" min="0" name="stock_qty" class="form-control form-control-sm"
                                               style="width: 75px;" value="<?= (int) $p['stock_qty'] ?>">
                                        <button type="submit" class="btn btn-sm btn-outline-femora">Save</button>
                                    </div>
                                </form>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="card femora-card p-4">
                    <h2 class="h5 fw-bold mb-3">Log New Order / Enquiry</h2>
                    <form method="POST" action="<?= e(base_url('pages/business_manager.php')) ?>" class="needs-validation" novalidate>
                        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                        <input type="hidden" name="action" value="add_record">

                        <div class="mb-2">
                            <label class="form-label small fw-semibold">Type</label>
                            <select name="record_type" class="form-select form-select-sm">
                                <option value="order">Order</option>
                                <option value="enquiry">Enquiry</option>
                            </select>
                        </div>
                        <div class="mb-2">
                            <label class="form-label small fw-semibold">Customer Name *</label>
                            <input type="text" name="customer_name" class="form-control form-control-sm" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label small fw-semibold">Phone / Email *</label>
                            <input type="text" name="customer_contact" class="form-control form-control-sm" required>
                        </div>
                        <div class="row g-2 mb-2">
                            <div class="col-8">
                                <label class="form-label small fw-semibold">Product</label>
                                <select name="product_id" class="form-select form-select-sm">
                                    <option value="">General / Custom</option>
                                    <?php foreach ($products as $p): ?>
                                        <option value="<?= (int) $p['id'] ?>"><?= e($p['product_name']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-4">
                                <label class="form-label small fw-semibold">Qty</label>
                                <input type="number" min="1" name="quantity" value="1" class="form-control form-control-sm">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Notes</label>
                            <input type="text" name="notes" class="form-control form-control-sm" placeholder="Delivery date, flavor, etc.">
                        </div>
                        <button type="submit" class="btn btn-femora btn-sm w-100">Save Entry</button>
                    </form>
                </div>
            </div>

            <!-- Orders & Enquiries Table -->
            <div class="col-lg-7">
                <div class="card femora-card p-4">
                    <h2 class="h5 fw-bold mb-3">Orders &amp; Enquiries (<?= count($orders) ?>)</h2>
                    <?php if (empty($orders)): ?>
                        <p class="small text-muted mb-0">No orders or enquiries recorded yet.</p>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle small mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Customer</th>
                                        <th>Item</th>
                                        <th>Type</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($orders as $o): ?>
                                        <tr>
                                            <td>
                                                <strong><?= e($o['customer_name']) ?></strong><br>
                                                <span class="text-muted"><?= e($o['customer_contact']) ?></span>
                                            </td>
                                            <td>
                                                <?= e($o['product_name'] ?: 'General') ?> &times; <?= (int) $o['quantity'] ?>
                                                <?php if (!empty($o['notes'])): ?>
                                                    <div class="text-muted"><?= e($o['notes']) ?></div>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <span class="badge <?= $o['record_type'] === 'order' ? 'badge-femora-soft' : 'bg-light text-dark border' ?>">
                                                    <?= e(ucfirst($o['record_type'])) ?>
                                                </span>
                                            </td>
                                            <td>
                                                <form method="POST" action="<?= e(base_url('pages/business_manager.php')) ?>" class="d-flex gap-1">
                                                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                                    <input type="hidden" name="action" value="update_order_status">
                                                    <input type="hidden" name="order_id" value="<?= (int) $o['id'] ?>">
                                                    <select name="status" class="form-select form-select-sm">
                                                        <?php foreach (['new', 'in_progress', 'completed', 'cancelled'] as $st): ?>
                                                            <option value="<?= e($st) ?>" <?= $o['status'] === $st ? 'selected' : '' ?>>
                                                                <?= e(ucwords(str_replace('_', ' ', $st))) ?>
                                                            </option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                    <button type="submit" class="btn btn-sm btn-outline-primary">Go</button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    <?php endif; ?>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
