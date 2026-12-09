<?php
/**
 * FEMORA - Reusable Business Card Partial (includes/business_card.php)
 *
 * Expects $biz associative array with:
 * id, business_name, tagline, city, category_name, owner_name,
 * is_home_based, is_mom_entrepreneur, is_supplier, product_count
 */
?>
<div class="col-md-6 col-lg-4">
    <div class="card femora-card h-100">
        <div class="card-body d-flex flex-column p-4">
            <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                <span class="badge rounded-pill badge-femora-soft">
                    <?= e($biz['category_name']) ?>
                </span>
                <span class="text-muted small">
                    <i class="bi bi-geo-alt"></i> <?= e($biz['city']) ?>
                </span>
            </div>

            <h3 class="h5 fw-bold mb-1"><?= e($biz['business_name']) ?></h3>
            <p class="text-muted small mb-2">by <?= e($biz['owner_name']) ?></p>

            <?php if (!empty($biz['tagline'])): ?>
                <p class="small text-secondary mb-3"><?= e($biz['tagline']) ?></p>
            <?php endif; ?>

            <div class="d-flex flex-wrap gap-1 mb-3">
                <?php if ((int) $biz['is_home_based'] === 1): ?>
                    <span class="badge rounded-pill badge-home-based">Home-Based</span>
                <?php endif; ?>
                <?php if ((int) $biz['is_mom_entrepreneur'] === 1): ?>
                    <span class="badge rounded-pill badge-mom">Mom Entrepreneur</span>
                <?php endif; ?>
                <?php if ((int) $biz['is_supplier'] === 1): ?>
                    <span class="badge rounded-pill badge-supplier">Women Supplier</span>
                <?php endif; ?>
            </div>

            <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center">
                <span class="small text-muted">
                    <?= (int) ($biz['product_count'] ?? 0) ?> product(s)
                </span>
                <a href="<?= e(base_url('pages/business.php?id=' . (int) $biz['id'])) ?>"
                   class="btn btn-outline-femora btn-sm">
                    View Details <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
</div>
