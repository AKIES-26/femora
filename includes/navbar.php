<?php
/**
 * FEMORA - Shared Top Navigation Bar (includes/navbar.php)
 */
$currentFile = basename($_SERVER['PHP_SELF'] ?? 'index.php');
$isLoggedIn  = !empty($_SESSION['user_id']);
$userRole    = $_SESSION['user_role'] ?? '';
$userName    = $_SESSION['user_name'] ?? '';
?>
<nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom sticky-top shadow-sm">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2 fw-bold" href="<?= e(base_url('index.php')) ?>">
            <span class="femora-logo-badge">F</span>
            <span class="femora-brand-text">FEMORA</span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#femoraNavbar"
                aria-controls="femoraNavbar" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="femoraNavbar">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-3">
                <li class="nav-item">
                    <a class="nav-link <?= $currentFile === 'index.php' ? 'active fw-semibold' : '' ?>"
                       href="<?= e(base_url('index.php')) ?>">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= in_array($currentFile, ['directory.php', 'business.php'], true) ? 'active fw-semibold' : '' ?>"
                       href="<?= e(base_url('pages/directory.php')) ?>">Directory</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $currentFile === 'about.php' ? 'active fw-semibold' : '' ?>"
                       href="<?= e(base_url('pages/about.php')) ?>">About</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $currentFile === 'contact.php' ? 'active fw-semibold' : '' ?>"
                       href="<?= e(base_url('pages/contact.php')) ?>">Contact</a>
                </li>
            </ul>

            <div class="d-flex align-items-center gap-2">
                <?php if ($isLoggedIn): ?>
                    <span class="text-muted small d-none d-xl-inline">Hi, <?= e($userName) ?></span>
                    <?php if ($userRole === 'admin'): ?>
                        <a class="btn btn-outline-femora btn-sm" href="<?= e(base_url('admin/index.php')) ?>">Admin Panel</a>
                    <?php elseif ($userRole === 'entrepreneur'): ?>
                        <a class="btn btn-outline-femora btn-sm" href="<?= e(base_url('pages/dashboard.php')) ?>">Dashboard</a>
                    <?php endif; ?>
                    <a class="btn btn-femora btn-sm" href="<?= e(base_url('pages/logout.php')) ?>">Logout</a>
                <?php else: ?>
                    <a class="btn btn-outline-femora btn-sm" href="<?= e(base_url('pages/login.php')) ?>">Login</a>
                    <a class="btn btn-femora btn-sm" href="<?= e(base_url('pages/register.php')) ?>">Join FEMORA</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>
