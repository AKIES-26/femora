<?php
/**
 * FEMORA - Admin Panel (admin/index.php)
 *
 * Lets the Admin approve/reject/remove business listings,
 * activate/deactivate or remove non-admin users, and view contact messages.
 */
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/auth.php';

require_role(['admin']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        set_flash('danger', 'Invalid form session.');
        header('Location: ' . base_url('admin/index.php'));
        exit;
    }

    $action = $_POST['action'] ?? '';

    if ($action === 'set_business_status') {
        $bizId  = (int) ($_POST['business_id'] ?? 0);
        $status = $_POST['status'] ?? '';
        if ($bizId > 0 && in_array($status, ['approved', 'rejected', 'pending'], true)) {
            $stmt = $pdo->prepare('UPDATE businesses SET status = :status WHERE id = :id');
            $stmt->execute([':status' => $status, ':id' => $bizId]);
            set_flash('success', 'Business status updated to ' . $status . '.');
        }
    } elseif ($action === 'delete_business') {
        $bizId = (int) ($_POST['business_id'] ?? 0);
        if ($bizId > 0) {
            $stmt = $pdo->prepare('DELETE FROM businesses WHERE id = :id');
            $stmt->execute([':id' => $bizId]);
            set_flash('info', 'Business listing removed.');
        }
    } elseif ($action === 'toggle_user') {
        $uid = (int) ($_POST['user_id'] ?? 0);
        if ($uid > 0 && $uid !== current_user_id()) {
            $stmt = $pdo->prepare("UPDATE users SET is_active = 1 - is_active WHERE id = :id AND role <> 'admin'");
            $stmt->execute([':id' => $uid]);
            set_flash('success', 'User account status updated.');
        }
    } elseif ($action === 'delete_user') {
        $uid = (int) ($_POST['user_id'] ?? 0);
        if ($uid > 0 && $uid !== current_user_id()) {
            $stmt = $pdo->prepare("DELETE FROM users WHERE id = :id AND role <> 'admin'");
            $stmt->execute([':id' => $uid]);
            set_flash('info', 'User removed.');
        }
    }

    header('Location: ' . base_url('admin/index.php'));
    exit;
}

// Fetch businesses, users, and contact messages
$businesses = $pdo->query("
    SELECT b.*, c.name AS category_name, u.full_name AS owner_name, u.email AS owner_email
    FROM businesses b
    JOIN categories c ON b.category_id = c.id
    JOIN users u ON b.user_id = u.id
    ORDER BY FIELD(b.status, 'pending', 'approved', 'rejected'), b.created_at DESC
")->fetchAll();

$users = $pdo->query("SELECT id, full_name, email, role, city, is_active, created_at FROM users WHERE password_hash <> '!no-login!' ORDER BY created_at DESC")->fetchAll();
$messages = $pdo->query('SELECT * FROM contact_messages ORDER BY created_at DESC LIMIT 10')->fetchAll();

$pendingCount  = count(array_filter($businesses, fn($b) => $b['status'] === 'pending'));
$approvedCount = count(array_filter($businesses, fn($b) => $b['status'] === 'approved'));

$pageTitle = 'Admin Panel';
require_once __DIR__ . '/../includes/header.php';
?>

<section class="container my-4 my-md-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h2 fw-bold mb-1">FEMORA Admin Panel</h1>
            <p class="text-muted mb-0">Moderate business listings, manage users, and view messages</p>
        </div>
    </div>

    <!-- Summary Stats -->
    <div class="row g-3 mb-4 text-center">
        <div class="col-6 col-md-3">
            <div class="stat-box">
                <div class="fs-3 fw-bold femora-text-primary"><?= count($users) ?></div>
                <div class="small text-muted">Total Users</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-box">
                <div class="fs-3 fw-bold text-warning"><?= $pendingCount ?></div>
                <div class="small text-muted">Pending Approval</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-box">
                <div class="fs-3 fw-bold text-success"><?= $approvedCount ?></div>
                <div class="small text-muted">Approved Businesses</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-box">
                <div class="fs-3 fw-bold femora-text-primary"><?= count($messages) ?></div>
                <div class="small text-muted">Recent Messages</div>
            </div>
        </div>
    </div>

    <!-- Manage Businesses -->
    <div class="card femora-card p-4 mb-4">
        <h2 class="h5 fw-bold mb-3">Manage Business Listings</h2>
        <div class="table-responsive">
            <table class="table align-middle table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Business</th>
                        <th>Owner</th>
                        <th>Category / City</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($businesses as $b): ?>
                        <tr>
                            <td>
                                <div class="fw-semibold"><?= e($b['business_name']) ?></div>
                                <div class="small text-muted"><?= e($b['tagline'] ?: '') ?></div>
                            </td>
                            <td class="small">
                                <?= e($b['owner_name']) ?><br>
                                <span class="text-muted"><?= e($b['owner_email']) ?></span>
                            </td>
                            <td class="small">
                                <?= e($b['category_name']) ?><br>
                                <span class="text-muted"><?= e($b['city']) ?></span>
                            </td>
                            <td>
                                <span class="badge <?= $b['status'] === 'approved' ? 'bg-success' : ($b['status'] === 'rejected' ? 'bg-danger' : 'bg-warning text-dark') ?>">
                                    <?= e(ucfirst($b['status'])) ?>
                                </span>
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex flex-wrap gap-1">
                                    <?php if ($b['status'] !== 'approved'): ?>
                                        <form method="POST" action="<?= e(base_url('admin/index.php')) ?>">
                                            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                            <input type="hidden" name="action" value="set_business_status">
                                            <input type="hidden" name="business_id" value="<?= (int) $b['id'] ?>">
                                            <input type="hidden" name="status" value="approved">
                                            <button type="submit" class="btn btn-sm btn-success">Approve</button>
                                        </form>
                                    <?php endif; ?>
                                    <?php if ($b['status'] !== 'rejected'): ?>
                                        <form method="POST" action="<?= e(base_url('admin/index.php')) ?>">
                                            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                            <input type="hidden" name="action" value="set_business_status">
                                            <input type="hidden" name="business_id" value="<?= (int) $b['id'] ?>">
                                            <input type="hidden" name="status" value="rejected">
                                            <button type="submit" class="btn btn-sm btn-outline-warning">Reject</button>
                                        </form>
                                    <?php endif; ?>
                                    <form method="POST" action="<?= e(base_url('admin/index.php')) ?>"
                                          onsubmit="return confirm('Remove this business listing permanently?');">
                                        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                        <input type="hidden" name="action" value="delete_business">
                                        <input type="hidden" name="business_id" value="<?= (int) $b['id'] ?>">
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Remove</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Manage Users -->
    <div class="card femora-card p-4 mb-4">
        <h2 class="h5 fw-bold mb-3">Manage Users</h2>
        <div class="table-responsive">
            <table class="table align-middle table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $u): ?>
                        <tr>
                            <td class="fw-semibold"><?= e($u['full_name']) ?></td>
                            <td class="small"><?= e($u['email']) ?></td>
                            <td><span class="badge badge-femora-soft"><?= e(ucfirst($u['role'])) ?></span></td>
                            <td>
                                <span class="badge <?= (int) $u['is_active'] === 1 ? 'bg-success' : 'bg-secondary' ?>">
                                    <?= (int) $u['is_active'] === 1 ? 'Active' : 'Inactive' ?>
                                </span>
                            </td>
                            <td class="text-end">
                                <?php if ($u['role'] !== 'admin'): ?>
                                    <div class="d-inline-flex gap-1">
                                        <form method="POST" action="<?= e(base_url('admin/index.php')) ?>">
                                            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                            <input type="hidden" name="action" value="toggle_user">
                                            <input type="hidden" name="user_id" value="<?= (int) $u['id'] ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-secondary">
                                                <?= (int) $u['is_active'] === 1 ? 'Deactivate' : 'Activate' ?>
                                            </button>
                                        </form>
                                        <form method="POST" action="<?= e(base_url('admin/index.php')) ?>"
                                              onsubmit="return confirm('Delete this user?');">
                                            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                            <input type="hidden" name="action" value="delete_user">
                                            <input type="hidden" name="user_id" value="<?= (int) $u['id'] ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                        </form>
                                    </div>
                                <?php else: ?>
                                    <span class="text-muted small">Protected Admin</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Recent Contact Messages -->
    <div class="card femora-card p-4">
        <h2 class="h5 fw-bold mb-3">Recent Contact Messages</h2>
        <?php if (empty($messages)): ?>
            <p class="text-muted small mb-0">No contact messages yet.</p>
        <?php else: ?>
            <div class="list-group list-group-flush">
                <?php foreach ($messages as $m): ?>
                    <div class="list-group-item px-0">
                        <div class="d-flex justify-content-between">
                            <strong><?= e($m['subject']) ?></strong>
                            <span class="small text-muted"><?= e($m['created_at']) ?></span>
                        </div>
                        <div class="small text-muted mb-1">From: <?= e($m['name']) ?> (<?= e($m['email']) ?>)</div>
                        <p class="small mb-0"><?= e($m['message']) ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
