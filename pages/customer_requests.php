<?php
/**
 * FEMORA - Customer Request Board (pages/customer_requests.php)
 *
 * Customers post what they are looking for; entrepreneurs respond with offers/quotes.
 */
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/auth.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_login();
    if (!verify_csrf()) {
        $errors[] = 'Invalid session token.';
    } else {
        $action = $_POST['action'] ?? '';

        if ($action === 'create_request') {
            $title      = trim($_POST['title'] ?? '');
            $categoryId = (int) ($_POST['category_id'] ?? 0);
            $details    = trim($_POST['details'] ?? '');
            $budget     = trim($_POST['budget'] ?? '');
            $city       = trim($_POST['city'] ?? '');

            if ($title === '' || $details === '') {
                $errors[] = 'Request title and details are required.';
            } else {
                $ins = $pdo->prepare('
                    INSERT INTO customer_requests (user_id, category_id, title, details, budget, city)
                    VALUES (:uid, :cid, :title, :details, :budget, :city)
                ');
                $ins->execute([
                    ':uid'     => current_user_id(),
                    ':cid'     => $categoryId > 0 ? $categoryId : null,
                    ':title'   => $title,
                    ':details' => $details,
                    ':budget'  => $budget !== '' ? $budget : null,
                    ':city'    => $city !== '' ? $city : null,
                ]);
                set_flash('success', 'Your request has been posted to the board!');
                header('Location: ' . base_url('pages/customer_requests.php'));
                exit;
            }
        } elseif ($action === 'respond_request') {
            if (!in_array(current_user_role(), ['entrepreneur', 'admin'], true)) {
                $errors[] = 'Only registered entrepreneurs can respond to customer requests.';
            } else {
                $reqId   = (int) ($_POST['request_id'] ?? 0);
                $message = trim($_POST['message'] ?? '');
                $quote   = $_POST['quoted_price'] !== '' ? (float) $_POST['quoted_price'] : null;

                if ($reqId > 0 && $message !== '') {
                    $ins = $pdo->prepare('
                        INSERT INTO request_responses (request_id, entrepreneur_id, message, quoted_price)
                        VALUES (:rid, :eid, :msg, :quote)
                    ');
                    $ins->execute([
                        ':rid'   => $reqId,
                        ':eid'   => current_user_id(),
                        ':msg'   => $message,
                        ':quote' => $quote,
                    ]);
                    set_flash('success', 'Response sent to the customer!');
                    header('Location: ' . base_url('pages/customer_requests.php'));
                    exit;
                }
                $errors[] = 'Please enter a response message.';
            }
        } elseif ($action === 'mark_fulfilled') {
            $reqId = (int) ($_POST['request_id'] ?? 0);
            $upd = $pdo->prepare("UPDATE customer_requests SET status = 'fulfilled' WHERE id = :id AND user_id = :uid");
            $upd->execute([':id' => $reqId, ':uid' => current_user_id()]);
            set_flash('info', 'Request marked as fulfilled.');
            header('Location: ' . base_url('pages/customer_requests.php'));
            exit;
        }
    }
}

$categories = $pdo->query('SELECT id, name FROM categories ORDER BY name')->fetchAll();
$requests = $pdo->query('
    SELECT cr.*, u.full_name AS customer_name, c.name AS category_name
    FROM customer_requests cr
    JOIN users u ON cr.user_id = u.id
    LEFT JOIN categories c ON cr.category_id = c.id
    ORDER BY cr.status ASC, cr.created_at DESC
')->fetchAll();

$respRows = $pdo->query('
    SELECT rr.*, u.full_name AS entrepreneur_name, b.business_name, b.id AS business_id
    FROM request_responses rr
    JOIN users u ON rr.entrepreneur_id = u.id
    LEFT JOIN businesses b ON b.user_id = u.id
    ORDER BY rr.created_at ASC
')->fetchAll();

$responsesByReq = [];
foreach ($respRows as $r) {
    $responsesByReq[$r['request_id']][] = $r;
}

$pageTitle = 'Customer Request Board';
require_once __DIR__ . '/../includes/header.php';
?>

<section class="container my-4 my-md-5">
    <div class="femora-hero p-4 p-md-5 mb-4">
        <h1 class="h2 fw-bold mb-2"><i class="bi bi-megaphone femora-text-primary"></i> Customer Request Board</h1>
        <p class="text-secondary mb-0">
            Looking for custom cakes, return gifts, stitching, or design work? Post your request and let women entrepreneurs reply!
        </p>
    </div>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger"><?= e(implode(' ', $errors)) ?></div>
    <?php endif; ?>

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card femora-card p-4">
                <h2 class="h5 fw-bold mb-3">Post What You Need</h2>
                <?php if (!is_logged_in()): ?>
                    <p class="small text-muted mb-3">Log in as a customer or member to post a request.</p>
                    <a href="<?= e(base_url('pages/login.php')) ?>" class="btn btn-femora w-100">Log In to Post</a>
                <?php else: ?>
                    <form method="POST" action="<?= e(base_url('pages/customer_requests.php')) ?>" class="needs-validation" novalidate>
                        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                        <input type="hidden" name="action" value="create_request">

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">What are you looking for? *</label>
                            <input type="text" name="title" class="form-control"
                                   placeholder="e.g. 20 handmade candles for wedding" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Category</label>
                            <select name="category_id" class="form-select">
                                <option value="">Any Category</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?= (int) $cat['id'] ?>"><?= e($cat['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <label class="form-label small fw-semibold">Budget</label>
                                <input type="text" name="budget" class="form-control" placeholder="e.g. Rs. 2000">
                            </div>
                            <div class="col-6">
                                <label class="form-label small fw-semibold">City</label>
                                <input type="text" name="city" class="form-control" placeholder="e.g. Delhi">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Details *</label>
                            <textarea name="details" rows="3" class="form-control" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-femora w-100">Post Request</button>
                    </form>
                <?php endif; ?>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="d-flex flex-column gap-4">
                <?php foreach ($requests as $req): ?>
                    <?php $replies = $responsesByReq[$req['id']] ?? []; ?>
                    <div class="card femora-card p-4">
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                            <div class="d-flex flex-wrap gap-1">
                                <span class="badge <?= $req['status'] === 'open' ? 'bg-success' : 'bg-secondary' ?>">
                                    <?= e(ucfirst($req['status'])) ?>
                                </span>
                                <?php if (!empty($req['category_name'])): ?>
                                    <span class="badge rounded-pill badge-femora-soft"><?= e($req['category_name']) ?></span>
                                <?php endif; ?>
                            </div>
                            <span class="small text-muted">
                                <?= !empty($req['budget']) ? 'Budget: ' . e($req['budget']) : '' ?>
                                <?= !empty($req['city']) ? ' &bull; ' . e($req['city']) : '' ?>
                            </span>
                        </div>

                        <h3 class="h5 fw-bold mb-1"><?= e($req['title']) ?></h3>
                        <p class="small text-muted mb-2">Requested by <strong><?= e($req['customer_name']) ?></strong></p>
                        <p class="small text-secondary mb-3"><?= e($req['details']) ?></p>

                        <?php if (is_logged_in() && (int) $req['user_id'] === current_user_id() && $req['status'] === 'open'): ?>
                            <form method="POST" action="<?= e(base_url('pages/customer_requests.php')) ?>" class="mb-3">
                                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                <input type="hidden" name="action" value="mark_fulfilled">
                                <input type="hidden" name="request_id" value="<?= (int) $req['id'] ?>">
                                <button type="submit" class="btn btn-sm btn-outline-success">Mark as Fulfilled</button>
                            </form>
                        <?php endif; ?>

                        <div class="bg-light rounded-3 p-3">
                            <div class="small fw-bold mb-2">Entrepreneur Responses (<?= count($replies) ?>)</div>
                            <?php foreach ($replies as $r): ?>
                                <div class="border-bottom pb-2 mb-2 small">
                                    <strong><?= e($r['business_name'] ?: $r['entrepreneur_name']) ?></strong>
                                    <?php if ($r['quoted_price'] !== null): ?>
                                        <span class="badge bg-white text-dark border ms-1">Quote: <?= e(format_price($r['quoted_price'])) ?></span>
                                    <?php endif; ?>
                                    <?php if (!empty($r['business_id'])): ?>
                                        <a href="<?= e(base_url('pages/business.php?id=' . (int) $r['business_id'])) ?>" class="ms-1 small">View Store</a>
                                    <?php endif; ?>
                                    <div class="mt-1"><?= e($r['message']) ?></div>
                                </div>
                            <?php endforeach; ?>

                            <?php if (is_logged_in() && in_array(current_user_role(), ['entrepreneur', 'admin'], true) && $req['status'] === 'open'): ?>
                                <form method="POST" action="<?= e(base_url('pages/customer_requests.php')) ?>" class="row g-2 mt-2">
                                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                    <input type="hidden" name="action" value="respond_request">
                                    <input type="hidden" name="request_id" value="<?= (int) $req['id'] ?>">
                                    <div class="col-sm-7">
                                        <input type="text" name="message" class="form-control form-control-sm"
                                               placeholder="Reply with how you can help..." required>
                                    </div>
                                    <div class="col-sm-3">
                                        <input type="number" step="0.01" min="0" name="quoted_price" class="form-control form-control-sm"
                                               placeholder="Quote ₹ (opt)">
                                    </div>
                                    <div class="col-sm-2 d-grid">
                                        <button type="submit" class="btn btn-femora btn-sm">Send</button>
                                    </div>
                                </form>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
