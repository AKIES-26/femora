<?php
/**
 * FEMORA - Shared Top Navigation Bar (includes/navbar.php)
 *
 * Simple top menu for visitors/customers, plus "My Dashboard" and
 * "Growth Tools" shown only to logged-in entrepreneurs.
 */
$currentFile = basename($_SERVER['PHP_SELF'] ?? 'index.php');
$isLoggedIn  = !empty($_SESSION['user_id']);
$userRole    = $_SESSION['user_role'] ?? '';
$userName    = $_SESSION['user_name'] ?? '';
?>
<nav class="navbar navbar-expand-lg femora-navbar sticky-top shadow-sm">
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
                       href="<?= e(base_url('index.php')) ?>"><?= e(t('nav_home')) ?></a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?= $currentFile === 'idea_suggester.php' ? 'active fw-semibold' : '' ?>"
                       href="<?= e(base_url('pages/idea_suggester.php')) ?>"><?= e(t('nav_idea')) ?></a>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle <?= in_array($currentFile, ['directory.php', 'business.php', 'catalogue.php', 'mom_home_entrepreneurs.php', 'suppliers.php'], true) ? 'active fw-semibold' : '' ?>"
                       href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <?= e(t('nav_businesses')) ?>
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="<?= e(base_url('pages/directory.php')) ?>">All Businesses</a></li>
                        <li><a class="dropdown-item" href="<?= e(base_url('pages/mom_home_entrepreneurs.php')) ?>">Mom &amp; Home-Based</a></li>
                        <li><a class="dropdown-item" href="<?= e(base_url('pages/suppliers.php')) ?>">Women Suppliers</a></li>
                        <li><a class="dropdown-item" href="<?= e(base_url('pages/catalogue.php')) ?>">Digital Catalogues</a></li>
                    </ul>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle <?= in_array($currentFile, ['customer_requests.php', 'funding.php', 'opportunities.php', 'stories.php', 'rewards.php', 'info_hub.php'], true) ? 'active fw-semibold' : '' ?>"
                       href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <?= e(t('nav_community')) ?>
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="<?= e(base_url('pages/customer_requests.php')) ?>">Customer Requests</a></li>
                        <li><a class="dropdown-item" href="<?= e(base_url('pages/funding.php')) ?>">Funding &amp; Support</a></li>
                        <li><a class="dropdown-item" href="<?= e(base_url('pages/opportunities.php')) ?>">Opportunity Alerts</a></li>
                        <li><a class="dropdown-item" href="<?= e(base_url('pages/stories.php')) ?>">My First Business Story</a></li>
                        <li><a class="dropdown-item" href="<?= e(base_url('pages/rewards.php')) ?>">Repeat Customer Rewards</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="<?= e(base_url('pages/info_hub.php')) ?>">English / Hindi Guide</a></li>
                    </ul>
                </li>

                <?php if ($isLoggedIn && $userRole === 'entrepreneur'): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= $currentFile === 'dashboard.php' ? 'active fw-semibold' : '' ?>"
                           href="<?= e(base_url('pages/dashboard.php')) ?>"><?= e(t('nav_dashboard')) ?></a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle <?= in_array($currentFile, ['challenge.php', 'business_manager.php', 'marketing_assistant.php', 'collaborations.php'], true) ? 'active fw-semibold' : '' ?>"
                           href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <?= e(t('nav_growth_tools')) ?>
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="<?= e(base_url('pages/challenge.php')) ?>">30-Day Challenge</a></li>
                            <li><a class="dropdown-item" href="<?= e(base_url('pages/business_manager.php')) ?>">Smart Business Manager</a></li>
                            <li><a class="dropdown-item" href="<?= e(base_url('pages/marketing_assistant.php')) ?>">Marketing Assistant</a></li>
                            <li><a class="dropdown-item" href="<?= e(base_url('pages/collaborations.php')) ?>">Collaboration Corner</a></li>
                        </ul>
                    </li>
                <?php endif; ?>

                <li class="nav-item">
                    <a class="nav-link <?= $currentFile === 'about.php' ? 'active fw-semibold' : '' ?>"
                       href="<?= e(base_url('pages/about.php')) ?>"><?= e(t('nav_about')) ?></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $currentFile === 'contact.php' ? 'active fw-semibold' : '' ?>"
                       href="<?= e(base_url('pages/contact.php')) ?>"><?= e(t('nav_contact')) ?></a>
                </li>
            </ul>

            <div class="d-flex align-items-center gap-2 flex-wrap">
                <div class="btn-group btn-group-sm" role="group" aria-label="Language switcher">
                    <a href="<?= e(lang_url('en')) ?>"
                       class="btn <?= current_lang() === 'en' ? 'btn-nav-ivory' : 'btn-nav-outline' ?>">EN</a>
                    <a href="<?= e(lang_url('hi')) ?>"
                       class="btn <?= current_lang() === 'hi' ? 'btn-nav-ivory' : 'btn-nav-outline' ?>">हिं</a>
                </div>

                <?php if ($isLoggedIn): ?>
                    <span class="navbar-text small d-none d-xxl-inline ms-1">Hi, <?= e($userName) ?></span>
                    <?php if ($userRole === 'admin'): ?>
                        <a class="btn btn-nav-ivory btn-sm" href="<?= e(base_url('admin/index.php')) ?>"><?= e(t('nav_admin')) ?></a>
                    <?php endif; ?>
                    <a class="btn btn-nav-outline btn-sm" href="<?= e(base_url('pages/logout.php')) ?>"><?= e(t('nav_logout')) ?></a>
                <?php else: ?>
                    <a class="btn btn-nav-outline btn-sm" href="<?= e(base_url('pages/login.php')) ?>"><?= e(t('nav_login')) ?></a>
                    <a class="btn btn-nav-ivory btn-sm" href="<?= e(base_url('pages/register.php')) ?>"><?= e(t('nav_join')) ?></a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>
