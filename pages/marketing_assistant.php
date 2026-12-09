<?php
/**
 * FEMORA - Marketing Assistant (pages/marketing_assistant.php)
 *
 * Ready-made social captions, WhatsApp promos, and festival marketing ideas
 * with a live JavaScript customizer and one-click copy.
 */
$pageTitle = 'Marketing Assistant';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/auth.php';

require_entrepreneur_only();

require_once __DIR__ . '/../includes/header.php';

$selectedCategory = trim($_GET['category'] ?? '');
$categories = $pdo->query('SELECT DISTINCT category FROM marketing_templates ORDER BY category')->fetchAll(PDO::FETCH_COLUMN);

if ($selectedCategory !== '') {
    $stmt = $pdo->prepare('SELECT * FROM marketing_templates WHERE category = :cat ORDER BY id ASC');
    $stmt->execute([':cat' => $selectedCategory]);
    $templates = $stmt->fetchAll();
} else {
    $templates = $pdo->query('SELECT * FROM marketing_templates ORDER BY id ASC')->fetchAll();
}
?>

<section class="container my-4 my-md-5">
    <div class="femora-hero p-4 p-md-5 mb-4">
        <h1 class="h2 fw-bold mb-2"><i class="bi bi-megaphone-fill femora-text-primary"></i> Marketing Assistant</h1>
        <p class="text-secondary mb-0">
            Ready-to-use captions, WhatsApp broadcasts, and festival marketing templates — personalize them in seconds!
        </p>
    </div>

    <!-- Live JS Personalizer -->
    <div class="card femora-card p-4 mb-4">
        <div class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Your Product Name</label>
                <input type="text" id="mktProduct" class="form-control" placeholder="e.g. Ragi Chocolate Cookies">
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Available Slots / Stock</label>
                <input type="text" id="mktCount" class="form-control" placeholder="e.g. 10">
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Filter Template Type</label>
                <div class="d-flex flex-wrap gap-1">
                    <a href="<?= e(base_url('pages/marketing_assistant.php')) ?>"
                       class="btn btn-sm <?= $selectedCategory === '' ? 'btn-femora' : 'btn-outline-femora' ?>">All</a>
                    <?php foreach ($categories as $cat): ?>
                        <a href="<?= e(base_url('pages/marketing_assistant.php?category=' . urlencode($cat))) ?>"
                           class="btn btn-sm <?= $selectedCategory === $cat ? 'btn-femora' : 'btn-outline-femora' ?>">
                            <?= e($cat) ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <?php foreach ($templates as $tpl): ?>
            <div class="col-md-6">
                <div class="card femora-card h-100 p-4 d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="badge rounded-pill badge-femora-soft"><?= e($tpl['category']) ?></span>
                        <span class="small text-muted"><?= e($tpl['best_for'] ?? '') ?></span>
                    </div>
                    <h2 class="h5 fw-bold mb-2"><?= e($tpl['title']) ?></h2>
                    <p class="bg-light rounded-3 p-3 small text-dark mkt-template-text mb-3"
                       data-raw="<?= e($tpl['template_text']) ?>">
                        <?= e($tpl['template_text']) ?>
                    </p>
                    <button type="button" class="btn btn-outline-femora btn-sm mt-auto align-self-start copy-tpl-btn">
                        <i class="bi bi-clipboard"></i> Copy Caption
                    </button>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Festival Marketing Tips -->
    <div class="card femora-card p-4">
        <h2 class="h5 fw-bold mb-2">Quick Festival Marketing Checklist</h2>
        <ul class="small text-secondary mb-0 ps-3">
            <li>Start sharing pre-order gift hamper photos <strong>10–14 days</strong> before Diwali, Rakhi, Eid, or Christmas.</li>
            <li>Bundle 2–3 small items into a ready gift box with a custom thank-you card.</li>
            <li>Post a short 15-second packing video on WhatsApp Status and Instagram Reels!</li>
        </ul>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const prodInput = document.getElementById('mktProduct');
    const countInput = document.getElementById('mktCount');
    const blocks = document.querySelectorAll('.mkt-template-text');

    function updateTemplates() {
        const prod = prodInput.value.trim() || '[Product Name]';
        const cnt = countInput.value.trim() || '[Number]';
        blocks.forEach((el) => {
            const raw = el.getAttribute('data-raw') || '';
            el.textContent = raw
                .replaceAll('[Product Name]', prod)
                .replaceAll('[Number]', cnt);
        });
    }

    prodInput?.addEventListener('input', updateTemplates);
    countInput?.addEventListener('input', updateTemplates);

    document.querySelectorAll('.copy-tpl-btn').forEach((btn) => {
        btn.addEventListener('click', async () => {
            const text = btn.closest('.card').querySelector('.mkt-template-text').textContent.trim();
            try {
                await navigator.clipboard.writeText(text);
                btn.innerHTML = '<i class="bi bi-check2"></i> Copied!';
                setTimeout(() => { btn.innerHTML = '<i class="bi bi-clipboard"></i> Copy Caption'; }, 2000);
            } catch (err) {
                alert(text);
            }
        });
    });
});
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
