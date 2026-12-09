<?php
/**
 * FEMORA - Opportunity Alerts (pages/opportunities.php)
 *
 * Announcements of government schemes, grants, exhibitions, and workshops
 * for women entrepreneurs. Admin can post or remove alerts.
 */
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_role(['admin']);
    if (verify_csrf()) {
        $action = $_POST['action'] ?? '';
        if ($action === 'add_opportunity') {
            $title    = trim($_POST['title'] ?? '');
            $type     = $_POST['opportunity_type'] ?? 'scheme';
            $org      = trim($_POST['organizer'] ?? '');
            $deadline = trim($_POST['deadline'] ?? '');
            $desc     = trim($_POST['description'] ?? '');
            $link     = trim($_POST['link_url'] ?? '');

            if ($title !== '' && $desc !== '' && in_array($type, ['scheme', 'event', 'grant', 'workshop'], true)) {
                $ins = $pdo->prepare('
                    INSERT INTO opportunities (title, opportunity_type, organizer, deadline, description, link_url)
                    VALUES (:title, :type, :org, :deadline, :desc, :link)
                ');
                $ins->execute([
                    ':title'    => $title,
                    ':type'     => $type,
                    ':org'      => $org !== '' ? $org : null,
                    ':deadline' => $deadline !== '' ? $deadline : null,
                    ':desc'     => $desc,
                    ':link'     => $link !== '' ? $link : null,
                ]);
                set_flash('success', 'Opportunity alert published!');
            }
        } elseif ($action === 'delete_opportunity') {
            $oid = (int) ($_POST['opportunity_id'] ?? 0);
            if ($oid > 0) {
                $del = $pdo->prepare('DELETE FROM opportunities WHERE id = :id');
                $del->execute([':id' => $oid]);
                set_flash('info', 'Opportunity alert removed.');
            }
        }
    }
    header('Location: ' . base_url('pages/opportunities.php'));
    exit;
}

$filterType = trim($_GET['type'] ?? '');
if (in_array($filterType, ['scheme', 'event', 'grant', 'workshop'], true)) {
    $stmt = $pdo->prepare('SELECT * FROM opportunities WHERE opportunity_type = :t ORDER BY deadline ASC, created_at DESC');
    $stmt->execute([':t' => $filterType]);
    $alerts = $stmt->fetchAll();
} else {
    $alerts = $pdo->query('SELECT * FROM opportunities ORDER BY deadline ASC, created_at DESC')->fetchAll();
}

$pageTitle = 'Opportunity Alerts';
require_once __DIR__ . '/../includes/header.php';
?>

<section class="container my-4 my-md-5">
    <div class="femora-hero p-4 p-md-5 mb-4">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div>
                <h1 class="h2 fw-bold mb-2"><i class="bi bi-bell femora-text-primary"></i> Opportunity Alerts</h1>
                <p class="text-secondary mb-0">
                    Stay updated on government schemes, micro-grants, local pop-up exhibitions, and free skill workshops.
                </p>
            </div>
            <div class="d-flex flex-wrap gap-1">
                <a href="<?= e(base_url('pages/opportunities.php')) ?>"
                   class="btn btn-sm <?= $filterType === '' ? 'btn-femora' : 'btn-outline-femora' ?>">All</a>
                <?php foreach (['scheme', 'grant', 'event', 'workshop'] as $t): ?>
                    <a href="<?= e(base_url('pages/opportunities.php?type=' . $t)) ?>"
                       class="btn btn-sm <?= $filterType === $t ? 'btn-femora' : 'btn-outline-femora' ?>">
                        <?= e(ucfirst($t)) ?>s
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <?php if (current_user_role() === 'admin'): ?>
        <div class="card femora-card p-4 mb-4">
            <h2 class="h5 fw-bold mb-3">Admin: Add Opportunity Alert</h2>
            <form method="POST" action="<?= e(base_url('pages/opportunities.php')) ?>" class="row g-3">
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                <input type="hidden" name="action" value="add_opportunity">
                <div class="col-md-5">
                    <input type="text" name="title" class="form-control form-control-sm" placeholder="Title *" required>
                </div>
                <div class="col-md-2">
                    <select name="opportunity_type" class="form-select form-select-sm">
                        <option value="scheme">Scheme</option>
                        <option value="grant">Grant</option>
                        <option value="event">Event</option>
                        <option value="workshop">Workshop</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <input type="text" name="organizer" class="form-control form-control-sm" placeholder="Organizer">
                </div>
                <div class="col-md-2">
                    <input type="date" name="deadline" class="form-control form-control-sm">
                </div>
                <div class="col-md-7">
                    <input type="text" name="description" class="form-control form-control-sm" placeholder="Short description *" required>
                </div>
                <div class="col-md-3">
                    <input type="text" name="link_url" class="form-control form-control-sm" placeholder="URL (optional)">
                </div>
                <div class="col-md-2 d-grid">
                    <button type="submit" class="btn btn-femora btn-sm">Publish Alert</button>
                </div>
            </form>
        </div>
    <?php endif; ?>

    <div class="row g-4">
        <?php foreach ($alerts as $a): ?>
            <div class="col-md-6 col-lg-4">
                <div class="card femora-card h-100 p-4 d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="badge rounded-pill badge-femora-soft"><?= e(ucfirst($a['opportunity_type'])) ?></span>
                        <?php if (!empty($a['deadline'])): ?>
                            <span class="small text-muted">Deadline: <?= e($a['deadline']) ?></span>
                        <?php endif; ?>
                    </div>
                    <h2 class="h5 fw-bold mb-1"><?= e($a['title']) ?></h2>
                    <?php if (!empty($a['organizer'])): ?>
                        <div class="small text-muted mb-2">By <?= e($a['organizer']) ?></div>
                    <?php endif; ?>
                    <p class="small text-secondary mb-3"><?= e($a['description']) ?></p>
                    <div class="mt-auto d-flex justify-content-between align-items-center">
                        <?php if (!empty($a['link_url']) && $a['link_url'] !== '#'): ?>
                            <a href="<?= e($a['link_url']) ?>" target="_blank" rel="noopener noreferrer"
                               class="btn btn-outline-femora btn-sm">Learn More</a>
                        <?php else: ?>
                            <span class="small text-muted">Community Announcement</span>
                        <?php endif; ?>
                        <?php if (current_user_role() === 'admin'): ?>
                            <form method="POST" action="<?= e(base_url('pages/opportunities.php')) ?>">
                                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                <input type="hidden" name="action" value="delete_opportunity">
                                <input type="hidden" name="opportunity_id" value="<?= (int) $a['id'] ?>">
                                <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
