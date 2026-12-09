<?php
/**
 * FEMORA - Business Idea Suggester (pages/idea_suggester.php)
 *
 * Open to everyone (including visitors). Users tick their interests,
 * choose skills, budget range, hours per day, and city to get 3 to 5
 * practical business ideas stored in femora_db.
 */
$pageTitle = 'Find a Business Idea';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../includes/header.php';

$interestOptions = [
    'cooking'    => 'Cooking & Tiffins',
    'baking'     => 'Baking & Cakes',
    'art'        => 'Painting & Resin Art',
    'crafts'     => 'Jewellery, Candles & Crafts',
    'sewing'     => 'Sewing & Boutique',
    'teaching'   => 'Teaching & Tuition',
    'beauty'     => 'Beauty, Mehndi & Skincare',
    'farming'    => 'Organic Farming & Plants',
    'technology' => 'Social Media & Technology',
];

$skillOptions = [
    ''             => 'Any Skill',
    'cooking'      => 'Cooking & Food Prep',
    'crafting'     => 'Handmade Crafting / Resin / Candles',
    'painting'     => 'Drawing & Painting',
    'stitching'    => 'Stitching, Crochet & Embroidery',
    'teaching'     => 'Teaching & Explaining',
    'beauty'       => 'Skincare, Soap & Mehndi',
    'farming'      => 'Gardening & Organic Products',
    'social_media' => 'Phones, Canva & Social Media',
];

// Map idea interest_area to a matching directory category slug
$interestToCategorySlug = [
    'cooking'    => 'pickles-homemade-food',
    'baking'     => 'home-bakery-food',
    'art'        => 'painting-fine-art',
    'crafts'     => 'handmade-crafts',
    'sewing'     => 'boutique-tailoring',
    'teaching'   => 'tuition-classes',
    'beauty'     => 'beauty-wellness',
    'farming'    => 'organic-farming',
    'technology' => 'digital-creative',
    'food'       => 'home-bakery-food',
    'fashion'    => 'boutique-tailoring',
    'digital'    => 'digital-creative',
    'education'  => 'tuition-classes',
];

$categoryIdBySlug = [];
foreach ($pdo->query('SELECT id, slug FROM categories')->fetchAll() as $catRow) {
    $categoryIdBySlug[$catRow['slug']] = (int) $catRow['id'];
}

$selectedInterests = array_values(array_intersect(
    array_keys($interestOptions),
    (array) ($_GET['interests'] ?? [])
));
$selectedSkill  = trim($_GET['skill'] ?? '');
$budgetRange    = trim($_GET['budget_range'] ?? 'any');
$hoursPerDay    = trim($_GET['hours'] ?? '3-4');
$city           = trim($_GET['city'] ?? '');
$submitted      = isset($_GET['suggest']);

// Translate user-friendly interest aliases to also match older seed rows ('food','fashion','digital','education')
$interestAliases = [
    'cooking'    => ['cooking', 'food'],
    'baking'     => ['baking', 'food'],
    'sewing'     => ['sewing', 'fashion'],
    'technology' => ['technology', 'digital'],
    'teaching'   => ['teaching', 'education'],
];

$allIdeas = $pdo->query('SELECT * FROM business_ideas ORDER BY min_budget ASC, id ASC')->fetchAll();

// Score every idea so any combination always produces 3 to 5 relevant cards
$scored = [];
foreach ($allIdeas as $idea) {
    $score = 0;
    $area  = strtolower($idea['interest_area']);
    $sk    = strtolower($idea['required_skill']);

    // Interest match
    if (!empty($selectedInterests)) {
        $expanded = [];
        foreach ($selectedInterests as $int) {
            $expanded[] = $int;
            if (!empty($interestAliases[$int])) {
                $expanded = array_merge($expanded, $interestAliases[$int]);
            }
        }
        if (in_array($area, $expanded, true)) {
            $score += 5;
        }
    } else {
        $score += 1;
    }

    // Skill match
    if ($selectedSkill !== '' && $sk === strtolower($selectedSkill)) {
        $score += 4;
    }

    // Budget match
    $minB = (int) $idea['min_budget'];
    $maxB = (int) $idea['max_budget'];
    if ($budgetRange === 'under_5000') {
        if ($minB <= 5000) {
            $score += 4;
        }
    } elseif ($budgetRange === '5000_20000') {
        if ($maxB >= 5000 && $minB <= 20000) {
            $score += 4;
        }
    } elseif ($budgetRange === 'over_20000') {
        if ($maxB >= 20000) {
            $score += 4;
        }
    } else {
        $score += 2;
    }

    // Gentle bonus for home-based when hours per day are 1-2
    if ($hoursPerDay === '1-2' && (int) $idea['home_based_friendly'] === 1) {
        $score += 1;
    }

    $idea['_score'] = $score;
    $scored[] = $idea;
}

usort($scored, function ($a, $b) {
    if ($a['_score'] === $b['_score']) {
        return $a['min_budget'] <=> $b['min_budget'];
    }
    return $b['_score'] <=> $a['_score'];
});

$suggestedIdeas = array_slice($scored, 0, 5);
?>

<section class="container my-4 my-md-5">
    <div class="femora-hero p-4 p-md-5 mb-4">
        <h1 class="h2 fw-bold mb-2">
            <i class="bi bi-lightbulb-fill"></i> <?= e(t('idea_title')) ?>
        </h1>
        <p class="femora-help-line mb-0"><?= e(t('idea_help')) ?></p>
    </div>

    <!-- Simple Idea Matcher Form -->
    <form method="GET" action="<?= e(base_url('pages/idea_suggester.php')) ?>" class="card femora-card p-4 p-md-5 mb-5">
        <input type="hidden" name="suggest" value="1">

        <div class="mb-4">
            <label class="form-label fw-bold d-block mb-2">1. What do you enjoy? (Tick one or more)</label>
            <div class="row g-2">
                <?php foreach ($interestOptions as $val => $label): ?>
                    <div class="col-6 col-md-4 col-lg-3">
                        <div class="form-check bg-light rounded-3 px-3 py-2 border">
                            <input class="form-check-input ms-0 me-2" type="checkbox" name="interests[]"
                                   value="<?= e($val) ?>" id="int_<?= e($val) ?>"
                                   <?= in_array($val, $selectedInterests, true) ? 'checked' : '' ?>>
                            <label class="form-check-label small fw-semibold" for="int_<?= e($val) ?>">
                                <?= e($label) ?>
                            </label>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <label for="skill" class="form-label fw-bold">2. Your Main Skill</label>
                <select id="skill" name="skill" class="form-select form-select-lg">
                    <?php foreach ($skillOptions as $val => $label): ?>
                        <option value="<?= e($val) ?>" <?= $selectedSkill === $val ? 'selected' : '' ?>>
                            <?= e($label) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-4">
                <label for="budget_range" class="form-label fw-bold">3. Starting Budget</label>
                <select id="budget_range" name="budget_range" class="form-select form-select-lg">
                    <option value="any" <?= $budgetRange === 'any' ? 'selected' : '' ?>>Any Budget</option>
                    <option value="under_5000" <?= $budgetRange === 'under_5000' ? 'selected' : '' ?>>Under ₹5,000</option>
                    <option value="5000_20000" <?= $budgetRange === '5000_20000' ? 'selected' : '' ?>>₹5,000 to ₹20,000</option>
                    <option value="over_20000" <?= $budgetRange === 'over_20000' ? 'selected' : '' ?>>Over ₹20,000</option>
                </select>
            </div>

            <div class="col-md-2">
                <label for="hours" class="form-label fw-bold">4. Hours / Day</label>
                <select id="hours" name="hours" class="form-select form-select-lg">
                    <option value="1-2" <?= $hoursPerDay === '1-2' ? 'selected' : '' ?>>1–2 hrs</option>
                    <option value="3-4" <?= $hoursPerDay === '3-4' ? 'selected' : '' ?>>3–4 hrs</option>
                    <option value="5+" <?= $hoursPerDay === '5+' ? 'selected' : '' ?>>5+ hrs</option>
                </select>
            </div>

            <div class="col-md-2">
                <label for="city" class="form-label fw-bold">5. Your City</label>
                <input type="text" id="city" name="city" class="form-control form-control-lg"
                       placeholder="e.g. Pune" value="<?= e($city) ?>">
            </div>
        </div>

        <div class="d-flex flex-wrap gap-2">
            <button type="submit" class="btn btn-femora btn-lg px-4">
                <i class="bi bi-stars"></i> Show My Business Ideas
            </button>
            <a href="<?= e(base_url('pages/idea_suggester.php')) ?>" class="btn btn-outline-femora btn-lg">
                Clear Choices
            </a>
        </div>
    </form>

    <!-- Results Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-3">
        <div>
            <h2 class="h4 fw-bold mb-1">
                <?= $submitted ? 'Top Business Ideas Picked for You' : 'Popular Ideas to Explore' ?>
                <?= $city !== '' ? ' in ' . e($city) : '' ?>
            </h2>
            <p class="small mb-0">
                Showing <?= count($suggestedIdeas) ?> easy-to-start ideas (<?= e($hoursPerDay) ?> hours/day)
            </p>
        </div>
        <?php if (!is_logged_in()): ?>
            <a href="<?= e(base_url('pages/register.php?role=entrepreneur')) ?>" class="btn btn-femora">
                <i class="bi bi-person-plus"></i> Join FEMORA to start
            </a>
        <?php endif; ?>
    </div>

    <!-- 3 to 5 Idea Cards -->
    <div class="row g-4">
        <?php foreach ($suggestedIdeas as $idea): ?>
            <?php
                $areaKey   = strtolower($idea['interest_area']);
                $catSlug   = $interestToCategorySlug[$areaKey] ?? 'handmade-crafts';
                $targetCat = $categoryIdBySlug[$catSlug] ?? 0;
                $dirUrl    = $targetCat > 0
                    ? base_url('pages/directory.php?category=' . $targetCat)
                    : base_url('pages/directory.php?q=' . urlencode($areaKey));
            ?>
            <div class="col-md-6">
                <div class="card femora-card h-100 p-4 d-flex flex-column">
                    <div class="d-flex flex-wrap gap-2 mb-2">
                        <span class="badge rounded-pill badge-femora-soft">
                            <?= e(ucfirst($idea['interest_area'])) ?>
                        </span>
                        <span class="badge rounded-pill badge-home-based">
                            Startup Cost: <?= e(format_price($idea['min_budget'])) ?> – <?= e(format_price($idea['max_budget'])) ?>
                        </span>
                    </div>

                    <h3 class="h4 fw-bold mb-2"><?= e($idea['title']) ?></h3>
                    <p class="mb-3"><?= e($idea['description']) ?></p>

                    <div class="bg-light rounded-3 p-3 border mb-4 small">
                        <strong class="d-block mb-1 femora-text-primary">Simple First Steps:</strong>
                        <?= e($idea['first_steps']) ?>
                    </div>

                    <div class="mt-auto d-flex flex-wrap gap-2">
                        <a href="<?= e($dirUrl) ?>" class="btn btn-outline-femora">
                            <i class="bi bi-shop"></i> See businesses like this
                        </a>
                        <?php if (!is_logged_in()): ?>
                            <a href="<?= e(base_url('pages/register.php?role=entrepreneur')) ?>" class="btn btn-femora">
                                Join FEMORA to start
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
