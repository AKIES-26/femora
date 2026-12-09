<?php
/**
 * FEMORA - Collaboration Corner (pages/collaborations.php)
 *
 * Entrepreneurs post collaboration needs (e.g. baker + photographer)
 * and connect with each other via replies.
 */
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/auth.php';

require_entrepreneur_only();

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $errors[] = 'Invalid form session.';
    } else {
        $action = $_POST['action'] ?? '';

        if ($action === 'create_collab') {
            $title      = trim($_POST['title'] ?? '');
            $lookingFor = trim($_POST['looking_for'] ?? '');
            $city       = trim($_POST['city'] ?? '');
            $desc       = trim($_POST['description'] ?? '');

            if ($title === '' || $lookingFor === '' || $desc === '') {
                $errors[] = 'Title, Looking For, and Description are required.';
            } else {
                // Link user's business automatically if she has one
                $bizStmt = $pdo->prepare('SELECT id FROM businesses WHERE user_id = :uid LIMIT 1');
                $bizStmt->execute([':uid' => current_user_id()]);
                $bizId = $bizStmt->fetchColumn() ?: null;

                $ins = $pdo->prepare('
                    INSERT INTO collaborations (user_id, business_id, title, looking_for, description, city)
                    VALUES (:uid, :bid, :title, :looking_for, :desc, :city)
                ');
                $ins->execute([
                    ':uid'         => current_user_id(),
                    ':bid'         => $bizId,
                    ':title'       => $title,
                    ':looking_for' => $lookingFor,
                    ':desc'        => $desc,
                    ':city'        => $city !== '' ? $city : null,
                ]);
                set_flash('success', 'Collaboration post published!');
                header('Location: ' . base_url('pages/collaborations.php'));
                exit;
            }
        } elseif ($action === 'reply_collab') {
            $collabId = (int) ($_POST['collaboration_id'] ?? 0);
            $message  = trim($_POST['message'] ?? '');
            if ($collabId > 0 && $message !== '') {
                $ins = $pdo->prepare('
                    INSERT INTO collaboration_responses (collaboration_id, user_id, message)
                    VALUES (:cid, :uid, :msg)
                ');
                $ins->execute([
                    ':cid' => $collabId,
                    ':uid' => current_user_id(),
                    ':msg' => $message,
                ]);
                set_flash('success', 'Your collaboration reply has been posted!');
                header('Location: ' . base_url('pages/collaborations.php'));
                exit;
            }
            $errors[] = 'Please write a reply message.';
        } elseif ($action === 'toggle_status') {
            $collabId = (int) ($_POST['collaboration_id'] ?? 0);
            $newStat  = ($_POST['new_status'] ?? 'closed') === 'open' ? 'open' : 'closed';
            $upd = $pdo->prepare('UPDATE collaborations SET status = :st WHERE id = :id AND user_id = :uid');
            $upd->execute([':st' => $newStat, ':id' => $collabId, ':uid' => current_user_id()]);
            set_flash('info', 'Collaboration status updated.');
            header('Location: ' . base_url('pages/collaborations.php'));
            exit;
        }
    }
}

$collabs = $pdo->query('
    SELECT c.*, u.full_name AS author_name, b.business_name
    FROM collaborations c
    JOIN users u ON c.user_id = u.id
    LEFT JOIN businesses b ON c.business_id = b.id
    ORDER BY c.status ASC, c.created_at DESC
')->fetchAll();

// Fetch all responses grouped by collaboration_id
$respRows = $pdo->query('
    SELECT r.*, u.full_name AS responder_name
    FROM collaboration_responses r
    JOIN users u ON r.user_id = u.id
    ORDER BY r.created_at ASC
')->fetchAll();

$responsesByCollab = [];
foreach ($respRows as $row) {
    $responsesByCollab[$row['collaboration_id']][] = $row;
}

$pageTitle = 'Collaboration Corner';
require_once __DIR__ . '/../includes/header.php';
?>

<section class="container my-4 my-md-5">
    <div class="femora-hero p-4 p-md-5 mb-4">
        <h1 class="h2 fw-bold mb-2"><i class="bi bi-people femora-text-primary"></i> Collaboration Corner</h1>
        <p class="text-secondary mb-0">
            Team up with fellow women entrepreneurs — bakers with photographers, boutiques with jewellery makers, and more!
        </p>
    </div>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger"><?= e(implode(' ', $errors)) ?></div>
    <?php endif; ?>

    <div class="row g-4">
        <!-- Left: Post a Collaboration Need -->
        <div class="col-lg-4">
            <div class="card femora-card p-4">
                <h2 class="h5 fw-bold mb-3">Post a Collaboration</h2>
                <?php if (!is_logged_in()): ?>
                    <p class="small text-muted mb-3">Log in to post a collaboration request or reply to founders.</p>
                    <a href="<?= e(base_url('pages/login.php')) ?>" class="btn btn-femora w-100">Log In to Post</a>
                <?php else: ?>
                    <form method="POST" action="<?= e(base_url('pages/collaborations.php')) ?>" class="needs-validation" novalidate>
                        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                        <input type="hidden" name="action" value="create_collab">

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Title *</label>
                            <input type="text" name="title" class="form-control"
                                   placeholder="e.g. Need product photographer for Diwali boxes" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Looking For *</label>
                            <input type="text" name="looking_for" class="form-control"
                                   placeholder="e.g. Photographer / Jewellery Maker" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">City</label>
                            <input type="text" name="city" class="form-control" placeholder="e.g. Jaipur or Remote">
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Details *</label>
                            <textarea name="description" rows="3" class="form-control" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-femora w-100">Post Collaboration</button>
                    </form>
                <?php endif; ?>
            </div>
        </div>

        <!-- Right: Collaboration Feed -->
        <div class="col-lg-8">
            <?php if (empty($collabs)): ?>
                <div class="card femora-card p-4 text-center text-muted">No collaborations posted yet.</div>
            <?php else: ?>
                <div class="d-flex flex-column gap-4">
                    <?php foreach ($collabs as $c): ?>
                        <?php $replies = $responsesByCollab[$c['id']] ?? []; ?>
                        <div class="card femora-card p-4">
                            <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                                <div>
                                    <span class="badge <?= $c['status'] === 'open' ? 'bg-success' : 'bg-secondary' ?> me-1">
                                        <?= e(ucfirst($c['status'])) ?>
                                    </span>
                                    <span class="badge rounded-pill badge-femora-soft">
                                        Looking for: <?= e($c['looking_for']) ?>
                                    </span>
                                </div>
                                <?php if (!empty($c['city'])): ?>
                                    <span class="small text-muted"><i class="bi bi-geo-alt"></i> <?= e($c['city']) ?></span>
                                <?php endif; ?>
                            </div>

                            <h3 class="h5 fw-bold mb-1"><?= e($c['title']) ?></h3>
                            <p class="small text-muted mb-2">
                                Posted by <strong><?= e($c['author_name']) ?></strong>
                                <?= !empty($c['business_name']) ? ' (' . e($c['business_name']) . ')' : '' ?>
                            </p>
                            <p class="small text-secondary mb-3"><?= e($c['description']) ?></p>

                            <?php if (is_logged_in() && (int) $c['user_id'] === current_user_id()): ?>
                                <form method="POST" action="<?= e(base_url('pages/collaborations.php')) ?>" class="mb-3">
                                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                    <input type="hidden" name="action" value="toggle_status">
                                    <input type="hidden" name="collaboration_id" value="<?= (int) $c['id'] ?>">
                                    <input type="hidden" name="new_status" value="<?= $c['status'] === 'open' ? 'closed' : 'open' ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-secondary">
                                        Mark as <?= $c['status'] === 'open' ? 'Closed' : 'Open' ?>
                                    </button>
                                </form>
                            <?php endif; ?>

                            <!-- Replies -->
                            <div class="bg-light rounded-3 p-3">
                                <div class="small fw-bold mb-2">Responses (<?= count($replies) ?>)</div>
                                <?php foreach ($replies as $r): ?>
                                    <div class="border-bottom pb-2 mb-2 small">
                                        <strong><?= e($r['responder_name']) ?>:</strong>
                                        <?= e($r['message']) ?>
                                    </div>
                                <?php endforeach; ?>

                                <?php if (is_logged_in() && $c['status'] === 'open'): ?>
                                    <form method="POST" action="<?= e(base_url('pages/collaborations.php')) ?>" class="d-flex gap-2 mt-2">
                                        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                        <input type="hidden" name="action" value="reply_collab">
                                        <input type="hidden" name="collaboration_id" value="<?= (int) $c['id'] ?>">
                                        <input type="text" name="message" class="form-control form-control-sm"
                                               placeholder="Offer to collaborate..." required>
                                        <button type="submit" class="btn btn-femora btn-sm">Reply</button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
