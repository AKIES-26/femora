<?php
/**
 * FEMORA - Funding and Support Board (pages/funding.php)
 *
 * Entrepreneurs publish business growth goals; visitors and supporters
 * express interest in supporting them (pre-orders, mentorship, micro-support).
 */
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/auth.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $errors[] = 'Invalid form session.';
    } else {
        $action = $_POST['action'] ?? '';

        if ($action === 'create_goal') {
            require_role(['entrepreneur', 'admin']);
            $bizStmt = $pdo->prepare('SELECT id FROM businesses WHERE user_id = :uid LIMIT 1');
            $bizStmt->execute([':uid' => current_user_id()]);
            $bizId = (int) $bizStmt->fetchColumn();

            $title  = trim($_POST['title'] ?? '');
            $purpose = trim($_POST['purpose'] ?? '');
            $target = (float) ($_POST['target_amount'] ?? 0);

            if ($bizId <= 0) {
                $errors[] = 'Please create your business profile in the Dashboard first.';
            } elseif ($title === '' || $purpose === '' || $target <= 0) {
                $errors[] = 'Title, purpose, and a positive target amount are required.';
            } else {
                $ins = $pdo->prepare('
                    INSERT INTO funding_goals (business_id, title, purpose, target_amount)
                    VALUES (:bid, :title, :purpose, :target)
                ');
                $ins->execute([
                    ':bid'     => $bizId,
                    ':title'   => $title,
                    ':purpose' => $purpose,
                    ':target'  => $target,
                ]);
                set_flash('success', 'Your funding goal has been published!');
                header('Location: ' . base_url('pages/funding.php'));
                exit;
            }
        } elseif ($action === 'express_interest') {
            $goalId      = (int) ($_POST['funding_goal_id'] ?? 0);
            $suppName    = trim($_POST['supporter_name'] ?? '');
            $suppEmail   = trim($_POST['supporter_email'] ?? '');
            $supportType = trim($_POST['support_type'] ?? '');
            $message     = trim($_POST['message'] ?? '');

            if ($goalId <= 0 || $suppName === '' || !filter_var($suppEmail, FILTER_VALIDATE_EMAIL) || $supportType === '') {
                $errors[] = 'Please provide your name, a valid email, and support type.';
            } else {
                $ins = $pdo->prepare('
                    INSERT INTO funding_interests (funding_goal_id, supporter_name, supporter_email, support_type, message)
                    VALUES (:gid, :name, :email, :stype, :msg)
                ');
                $ins->execute([
                    ':gid'   => $goalId,
                    ':name'  => $suppName,
                    ':email' => $suppEmail,
                    ':stype' => $supportType,
                    ':msg'   => $message !== '' ? $message : null,
                ]);

                $upd = $pdo->prepare('UPDATE funding_goals SET raised_interest_count = raised_interest_count + 1 WHERE id = :gid');
                $upd->execute([':gid' => $goalId]);

                set_flash('success', 'Thank you! Your support interest has been recorded.');
                header('Location: ' . base_url('pages/funding.php'));
                exit;
            }
        }
    }
}

$goals = $pdo->query('
    SELECT fg.*, b.business_name, b.city, u.full_name AS owner_name
    FROM funding_goals fg
    JOIN businesses b ON fg.business_id = b.id
    JOIN users u ON b.user_id = u.id
    ORDER BY fg.status ASC, fg.created_at DESC
')->fetchAll();

$interestRows = $pdo->query('
    SELECT funding_goal_id, supporter_name, support_type, message, created_at
    FROM funding_interests
    ORDER BY created_at DESC
')->fetchAll();

$interestsByGoal = [];
foreach ($interestRows as $row) {
    $interestsByGoal[$row['funding_goal_id']][] = $row;
}

$pageTitle = 'Funding & Support Board';
require_once __DIR__ . '/../includes/header.php';
?>

<section class="container my-4 my-md-5">
    <div class="femora-hero p-4 p-md-5 mb-4">
        <h1 class="h2 fw-bold mb-2"><i class="bi bi-heart-pulse femora-text-primary"></i> Funding &amp; Support Board</h1>
        <p class="text-secondary mb-0">
            Women entrepreneurs share equipment or growth goals — visitors and supporters can express interest via pre-orders, grants info, or mentorship.
        </p>
    </div>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger"><?= e(implode(' ', $errors)) ?></div>
    <?php endif; ?>

    <div class="row g-4">
        <?php if (is_logged_in() && in_array(current_user_role(), ['entrepreneur', 'admin'], true)): ?>
            <div class="col-lg-4">
                <div class="card femora-card p-4">
                    <h2 class="h5 fw-bold mb-3">Publish a Growth Goal</h2>
                    <form method="POST" action="<?= e(base_url('pages/funding.php')) ?>" class="needs-validation" novalidate>
                        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                        <input type="hidden" name="action" value="create_goal">

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Goal Title *</label>
                            <input type="text" name="title" class="form-control"
                                   placeholder="e.g. Commercial Sewing Machine" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Target Amount (₹) *</label>
                            <input type="number" step="100" min="100" name="target_amount" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">How It Helps *</label>
                            <textarea name="purpose" rows="3" class="form-control" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-femora w-100">Publish Goal</button>
                    </form>
                </div>
            </div>
        <?php endif; ?>

        <div class="<?= is_logged_in() && in_array(current_user_role(), ['entrepreneur', 'admin'], true) ? 'col-lg-8' : 'col-12' ?>">
            <div class="row g-4">
                <?php foreach ($goals as $g): ?>
                    <?php $supporters = $interestsByGoal[$g['id']] ?? []; ?>
                    <div class="col-md-6">
                        <div class="card femora-card h-100 p-4 d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="badge badge-femora-soft"><?= e($g['business_name']) ?></span>
                                <span class="badge bg-success"><?= (int) $g['raised_interest_count'] ?> supporter(s)</span>
                            </div>

                            <h3 class="h5 fw-bold mb-1"><?= e($g['title']) ?></h3>
                            <p class="small text-muted mb-2">By <?= e($g['owner_name']) ?> &bull; <?= e($g['city']) ?></p>
                            <p class="fw-bold femora-text-primary mb-2">Target: <?= e(format_price($g['target_amount'])) ?></p>
                            <p class="small text-secondary mb-3"><?= e($g['purpose']) ?></p>

                            <?php if (!empty($supporters)): ?>
                                <div class="bg-light rounded-3 p-2 mb-3 small">
                                    <strong class="d-block mb-1">Recent Support Interests:</strong>
                                    <?php foreach (array_slice($supporters, 0, 3) as $s): ?>
                                        <div class="mb-1">
                                            <strong><?= e($s['supporter_name']) ?></strong>
                                            <span class="text-muted">(<?= e($s['support_type']) ?>)</span>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>

                            <!-- Express Interest Form -->
                            <form method="POST" action="<?= e(base_url('pages/funding.php')) ?>" class="mt-auto border-top pt-3">
                                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                <input type="hidden" name="action" value="express_interest">
                                <input type="hidden" name="funding_goal_id" value="<?= (int) $g['id'] ?>">

                                <div class="small fw-bold mb-2">Express Interest in Supporting</div>
                                <div class="row g-2 mb-2">
                                    <div class="col-6">
                                        <input type="text" name="supporter_name" class="form-control form-control-sm"
                                               placeholder="Your Name" value="<?= e(current_user_name()) ?>" required>
                                    </div>
                                    <div class="col-6">
                                        <input type="email" name="supporter_email" class="form-control form-control-sm"
                                               placeholder="Your Email" value="<?= e($_SESSION['user_email'] ?? '') ?>" required>
                                    </div>
                                </div>
                                <div class="mb-2">
                                    <select name="support_type" class="form-select form-select-sm" required>
                                        <option value="Pre-order Products">Pre-order Products</option>
                                        <option value="Micro-Grant / Sponsorship">Micro-Grant / Sponsorship</option>
                                        <option value="Mentorship & Business Guidance">Mentorship &amp; Guidance</option>
                                        <option value="Bulk Corporate Order">Bulk / Event Order</option>
                                    </select>
                                </div>
                                <div class="d-flex gap-2">
                                    <input type="text" name="message" class="form-control form-control-sm"
                                           placeholder="Optional note...">
                                    <button type="submit" class="btn btn-femora btn-sm text-nowrap">Support</button>
                                </div>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
