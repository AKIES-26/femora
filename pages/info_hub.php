<?php
/**
 * FEMORA - Multi-Language Info Hub (pages/info_hub.php)
 *
 * Displays key platform information in English and Hindi using config/lang.php.
 */
$pageTitle = 'Multi-Language Info';
require_once __DIR__ . '/../includes/header.php';
?>

<section class="container my-4 my-md-5">
    <div class="femora-hero p-4 p-md-5 mb-4">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div>
                <h1 class="h2 fw-bold mb-2"><?= e(t('info_title')) ?></h1>
                <p class="text-secondary mb-0"><?= e(t('info_subtitle')) ?></p>
            </div>
            <div class="btn-group" role="group" aria-label="Language switcher">
                <?php global $FEMORA_LANGUAGES; foreach ($FEMORA_LANGUAGES as $code => $label): ?>
                    <a href="<?= e(base_url('pages/info_hub.php?lang=' . $code)) ?>"
                       class="btn btn-sm <?= current_lang() === $code ? 'btn-femora' : 'btn-outline-femora' ?>">
                        <?= e($label) ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-6">
            <div class="card femora-card h-100 p-4">
                <h2 class="h5 fw-bold femora-text-primary mb-2"><?= e(t('info_what_title')) ?></h2>
                <p class="text-secondary mb-0"><?= e(t('info_what_body')) ?></p>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card femora-card h-100 p-4">
                <h2 class="h5 fw-bold femora-text-primary mb-2"><?= e(t('info_start_title')) ?></h2>
                <ul class="list-unstyled text-secondary small mb-0">
                    <li class="mb-2"><?= e(t('info_start_1')) ?></li>
                    <li class="mb-2"><?= e(t('info_start_2')) ?></li>
                    <li class="mb-0"><?= e(t('info_start_3')) ?></li>
                </ul>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card femora-card h-100 p-4">
                <h2 class="h5 fw-bold femora-text-primary mb-2"><?= e(t('info_tools_title')) ?></h2>
                <ul class="text-secondary small mb-0 ps-3">
                    <li class="mb-2"><?= e(t('info_tools_1')) ?></li>
                    <li class="mb-2"><?= e(t('info_tools_2')) ?></li>
                    <li class="mb-0"><?= e(t('info_tools_3')) ?></li>
                </ul>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card femora-card h-100 p-4">
                <h2 class="h5 fw-bold femora-text-primary mb-2"><?= e(t('info_safety_title')) ?></h2>
                <p class="text-secondary mb-0"><?= e(t('info_safety_body')) ?></p>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
