<?php
/**
 * FEMORA - 30-Day Business Challenge (pages/challenge.php)
 *
 * Shows 30 daily action tasks and tracks completion per logged-in user.
 */
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/auth.php';

require_entrepreneur_only();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (verify_csrf()) {
        $taskId = (int) ($_POST['task_id'] ?? 0);
        $mode   = $_POST['mode'] ?? 'complete';
        $uid    = current_user_id();

        if ($taskId > 0) {
            if ($mode === 'undo') {
                $del = $pdo->prepare('DELETE FROM challenge_progress WHERE user_id = :uid AND task_id = :tid');
                $del->execute([':uid' => $uid, ':tid' => $taskId]);
            } else {
                $ins = $pdo->prepare('INSERT IGNORE INTO challenge_progress (user_id, task_id) VALUES (:uid, :tid)');
                $ins->execute([':uid' => $uid, ':tid' => $taskId]);
            }
        }
    }
    header('Location: ' . base_url('pages/challenge.php'));
    exit;
}

$tasks = $pdo->query('SELECT * FROM challenge_tasks ORDER BY day_number ASC')->fetchAll();

$completedIds = [];
if (is_logged_in()) {
    $progStmt = $pdo->prepare('SELECT task_id FROM challenge_progress WHERE user_id = :uid');
    $progStmt->execute([':uid' => current_user_id()]);
    $completedIds = array_map('intval', $progStmt->fetchAll(PDO::FETCH_COLUMN));
}

$totalTasks     = count($tasks);
$completedCount = count($completedIds);
$percent        = $totalTasks > 0 ? (int) round(($completedCount / $totalTasks) * 100) : 0;

$pageTitle = '30-Day Business Challenge';
require_once __DIR__ . '/../includes/header.php';
?>

<section class="container my-4 my-md-5">
    <div class="femora-hero p-4 p-md-5 mb-4">
        <div class="row align-items-center gy-3">
            <div class="col-md-8">
                <h1 class="h2 fw-bold mb-2"><i class="bi bi-trophy femora-text-primary"></i> 30-Day Business Challenge</h1>
                <p class="text-secondary mb-0">
                    One small, practical task every day for 30 days to launch or grow your business with confidence.
                </p>
            </div>
            <div class="col-md-4">
                <?php if (is_logged_in()): ?>
                    <div class="stat-box">
                        <div class="d-flex justify-content-between small fw-bold mb-1">
                            <span>Your Progress</span>
                            <span><?= $completedCount ?> / <?= $totalTasks ?> days (<?= $percent ?>%)</span>
                        </div>
                        <div class="progress" style="height: 12px;">
                            <div class="progress-bar bg-success" role="progressbar"
                                 style="width: <?= $percent ?>%;" aria-valuenow="<?= $percent ?>"
                                 aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                    </div>
                <?php else: ?>
                    <a href="<?= e(base_url('pages/login.php')) ?>" class="btn btn-femora w-100">
                        Log In to Save Your Progress
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <?php foreach ($tasks as $task): ?>
            <?php $isDone = in_array((int) $task['id'], $completedIds, true); ?>
            <div class="col-md-6 col-lg-4">
                <div class="card femora-card h-100 p-4 <?= $isDone ? 'border-success' : '' ?>">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="badge rounded-pill <?= $isDone ? 'bg-success' : 'badge-femora-soft' ?>">
                            Day <?= (int) $task['day_number'] ?>
                        </span>
                        <?php if ($isDone): ?>
                            <span class="text-success small fw-semibold">
                                <i class="bi bi-check-circle-fill"></i> Completed
                            </span>
                        <?php endif; ?>
                    </div>

                    <h2 class="h6 fw-bold mb-2"><?= e($task['title']) ?></h2>
                    <p class="small text-secondary mb-2"><?= e($task['description']) ?></p>
                    <?php if (!empty($task['tip'])): ?>
                        <p class="small text-muted fst-italic mb-3">Tip: <?= e($task['tip']) ?></p>
                    <?php endif; ?>

                    <?php if (is_logged_in()): ?>
                        <form method="POST" action="<?= e(base_url('pages/challenge.php')) ?>" class="mt-auto">
                            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                            <input type="hidden" name="task_id" value="<?= (int) $task['id'] ?>">
                            <input type="hidden" name="mode" value="<?= $isDone ? 'undo' : 'complete' ?>">
                            <button type="submit" class="btn btn-sm w-100 <?= $isDone ? 'btn-outline-secondary' : 'btn-femora' ?>">
                                <?= $isDone ? 'Undo Completion' : 'Mark Day Complete' ?>
                            </button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
