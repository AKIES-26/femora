<?php
/**
 * FEMORA - Shared Page Footer (includes/footer.php)
 */
?>
</main>

<footer class="femora-footer mt-5 py-4">
    <div class="container">
        <div class="row gy-3 align-items-center">
            <div class="col-md-5">
                <div class="d-flex align-items-center gap-2 mb-1">
                    <span class="femora-logo-badge">F</span>
                    <span class="fw-bold fs-5 femora-brand-text">FEMORA</span>
                </div>
                <p class="small mb-0 opacity-75">
                    <?= e(t('footer_tagline')) ?>
                </p>
            </div>
            <div class="col-md-4">
                <div class="d-flex flex-wrap gap-3 small">
                    <a class="footer-link" href="<?= e(base_url('index.php')) ?>"><?= e(t('nav_home')) ?></a>
                    <a class="footer-link" href="<?= e(base_url('pages/idea_suggester.php')) ?>"><?= e(t('nav_idea')) ?></a>
                    <a class="footer-link" href="<?= e(base_url('pages/directory.php')) ?>"><?= e(t('nav_businesses')) ?></a>
                    <a class="footer-link" href="<?= e(base_url('pages/about.php')) ?>"><?= e(t('nav_about')) ?></a>
                    <a class="footer-link" href="<?= e(base_url('pages/contact.php')) ?>"><?= e(t('nav_contact')) ?></a>
                </div>
            </div>
            <div class="col-md-3 text-md-end">
                <p class="small mb-0 opacity-75">
                    &copy; <?= date('Y') ?> <strong>FEMORA</strong><br>
                    Built by Alishba &amp; Annie
                </p>
            </div>
        </div>
    </div>
</footer>

<!-- Bootstrap 5.3 JS Bundle via CDN -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<!-- Custom FEMORA JavaScript -->
<script src="<?= e(base_url('assets/js/main.js')) ?>"></script>
</body>
</html>
