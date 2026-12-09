<?php
/**
 * FEMORA - Shared Page Footer (includes/footer.php)
 */
?>
</main>

<footer class="femora-footer mt-5 py-4 border-top">
    <div class="container">
        <div class="row gy-3 align-items-center">
            <div class="col-md-5">
                <div class="d-flex align-items-center gap-2 mb-1">
                    <span class="femora-logo-badge">F</span>
                    <span class="fw-bold fs-5 femora-brand-text">FEMORA</span>
                </div>
                <p class="text-muted small mb-0">
                    Empowering women entrepreneurs, home-based creators, and mom-led businesses to grow and connect.
                </p>
            </div>
            <div class="col-md-4">
                <div class="d-flex flex-wrap gap-3 small">
                    <a class="footer-link" href="<?= e(base_url('index.php')) ?>">Home</a>
                    <a class="footer-link" href="<?= e(base_url('pages/directory.php')) ?>">Directory</a>
                    <a class="footer-link" href="<?= e(base_url('pages/about.php')) ?>">About</a>
                    <a class="footer-link" href="<?= e(base_url('pages/contact.php')) ?>">Contact</a>
                </div>
            </div>
            <div class="col-md-3 text-md-end">
                <p class="text-muted small mb-0">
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
