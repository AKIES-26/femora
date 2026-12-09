<?php
/**
 * FEMORA - Business Idea Suggester (pages/idea_suggester.php)
 *
 * Rule-based matcher that queries `business_ideas` based on
 * interest area, skill, approximate budget, and home-based preference.
 */
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/header.php';

$interest  = trim($_GET['interest'] ?? '');
$skill     = trim($_GET['skill'] ?? '');
$budget    = isset($_GET['budget']) && $_GET['budget'] !== '' ? max(0, (int) $_GET['budget']) : null;
$homeOnly  = isset($_GET['home_only']) ? 1 : 0;
$submitted = isset($_GET['suggest']);

// Load distinct filter options from database
$interests = $pdo->query('SELECT DISTINCT interest_area FROM business_ideas ORDER BY interest_area')->fetchAll(PDO::FETCH_COLUMN);
$skills    = $pdo->query('SELECT DISTINCT required_skill FROM business_ideas ORDER BY required_skill')->fetchAll(PDO::FETCH_COLUMN);

$ideas       = [];
$usedRelaxed = false;

if ($submitted) {
    $sql    = 'SELECT * FROM business_ideas WHERE 1=1';
    $params = [];

    if ($interest !== '') {
        $sql .= ' AND interest_area = :interest';
        $params[':interest'] = $interest;
    }
    if ($skill !== '') {
        $sql .= ' AND required_skill = :skill';
        $params[':skill'] = $skill;
    }
    if ($budget !== null) {
        $sql .= ' AND min_budget <= :budget';
        $params[':budget'] = $budget;
    }
    if ($homeOnly === 1) {
        $sql .= ' AND home_based_friendly = 1';
    }

    $stmt = $pdo->prepare($sql . ' ORDER BY min_budget ASC');
    $stmt->execute($params);
    $ideas = $stmt->fetchAll();

    // Fallback: if exact combo had 0 results, match by budget or interest alone
    if (empty($ideas)) {
        $usedRelaxed = true;
        $fallbackSql = 'SELECT * FROM business_ideas WHERE 1=1';
        $fbParams    = [];
        if ($budget !== null) {
            $fallbackSql .= ' AND min_budget <= :budget';
            $fbParams[':budget'] = $budget;
        }
        $fbStmt = $pdo->prepare($fallbackSql . ' ORDER BY min_budget ASC LIMIT 4');
        $fbStmt->execute($fbParams);
        $ideas = $fbStmt->fetchAll();
    }
} else {
    // Show all ideas initially so visitors can explore right away
    $ideas = $pdo->query('SELECT * FROM business_ideas ORDER BY min_budget ASC')->fetchAll();
}

$pageTitle = 'Business Idea Suggester';
?>

<section class="container my-4 my-md-5">
    <div class="femora-hero p-4 p-md-5 mb-4">
        <h1 class="h2 fw-bold mb-2"><i class="bi bi-lightbulb femora-text-primary"></i> Business Idea Suggester</h1>
        <p class="text-secondary mb-0">
            Tell us your interests, strengths, and starting budget — FEMORA suggests practical ideas you can start right away.
        </p>
    </div>

    <!-- Rule-Based Filter Form -->
    <form method="GET" action="<?= e(base_url('pages/idea_suggester.php')) ?>" class="card femora-card p-4 mb-4">
        <input type="hidden" name="suggest" value="1">
        <div class="row g-3 align-items-end">
            <div class="col-md-3">
                <label for="interest" class="form-label small fw-semibold">Your Interest</label>
                <select id="interest" name="interest" class="form-select">
                    <option value="">Any Interest</option>
                    <?php foreach ($interests as $item): ?>
                        <option value="<?= e($item) ?>" <?= $interest === $item ? 'selected' : '' ?>>
                            <?= e(ucfirst(str_replace('_', ' ', $item))) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-3">
                <label for="skill" class="form-label small fw-semibold">Main Skill</label>
                <select id="skill" name="skill" class="form-select">
                    <option value="">Any Skill</option>
                    <?php foreach ($skills as $sk): ?>
                        <option value="<?= e($sk) ?>" <?= $skill === $sk ? 'selected' : '' ?>>
                            <?= e(ucfirst(str_replace('_', ' ', $sk))) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-3">
                <label for="budget" class="form-label small fw-semibold">Approximate Budget (₹)</label>
                <input type="number" id="budget" name="budget" min="0" step="500" class="form-control"
                       placeholder="e.g. 5000" value="<?= $budget !== null ? e((string) $budget) : '' ?>">
            </div>

            <div class="col-md-3">
                <div class="form-check mb-2">
                    <input class="form-check-input" type="checkbox" id="home_only" name="home_only" value="1"
                           <?= $homeOnly === 1 ? 'checked' : '' ?>>
                    <label class="form-check-label small" for="home_only">Home-based friendly only</label>
                </div>
                <button type="submit" class="btn btn-femora w-100">Suggest Ideas</button>
            </div>
        </div>
    </form>

    <?php if ($usedRelaxed): ?>
        <div class="alert alert-info">
            No exact match was found for that exact combination, so here are budget-friendly alternatives you can try:
        </div>
    <?php endif; ?>

    <!-- Suggested Ideas -->
    <?php if (empty($ideas)): ?>
        <div class="card femora-card p-4 text-center text-muted">
            No ideas matched that budget. Try increasing your approximate budget or resetting the filters.
        </div>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach ($ideas as $idea): ?>
                <div class="col-md-6">
                    <div class="card femora-card h-100 p-4">
                        <div class="d-flex flex-wrap gap-2 mb-2">
                            <span class="badge rounded-pill badge-femora-soft">
                                <?= e(ucfirst($idea['interest_area'])) ?>
                            </span>
                            <span class="badge rounded-pill bg-light text-dark border">
                                Skill: <?= e(ucfirst(str_replace('_', ' ', $idea['required_skill']))) ?>
                            </span>
                            <?php if ((int) $idea['home_based_friendly'] === 1): ?>
                                <span class="badge rounded-pill badge-home-based">Home-Based Friendly</span>
                            <?php endif; ?>
                        </div>

                        <h2 class="h5 fw-bold mb-2"><?= e($idea['title']) ?></h2>
                        <p class="small fw-semibold femora-text-primary mb-2">
                            Estimated Budget: <?= e(format_price($idea['min_budget'])) ?> – <?= e(format_price($idea['max_budget'])) ?>
                        </p>
                        <p class="small text-secondary mb-3"><?= e($idea['description']) ?></p>

                        <div class="mt-auto bg-light rounded-3 p-3 small">
                            <strong class="d-block mb-1">First Steps to Start:</strong>
                            <?= e($idea['first_steps']) ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
