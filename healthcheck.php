<?php
/**
 * FEMORA - Quick Environment & Database Healthcheck
 * Visit http://localhost:8000/healthcheck.php to verify PHP + MySQL work!
 */
require_once __DIR__ . '/config/db.php';

$businessCount = (int) $pdo->query('SELECT COUNT(*) FROM businesses')->fetchColumn();
$categoryCount = (int) $pdo->query('SELECT COUNT(*) FROM categories')->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FEMORA - Setup Check</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="card shadow-sm mx-auto" style="max-width: 600px;">
            <div class="card-body p-4 text-center">
                <h1 class="h3 text-primary mb-3">FEMORA Environment Check</h1>
                <p class="text-success fw-semibold">PHP <?= htmlspecialchars(PHP_VERSION, ENT_QUOTES, 'UTF-8') ?> and MySQL/MariaDB are connected!</p>
                <ul class="list-group text-start my-3">
                    <li class="list-group-item d-flex justify-content-between">
                        <span>Database</span>
                        <strong>femora_db</strong>
                    </li>
                    <li class="list-group-item d-flex justify-content-between">
                        <span>Sample Categories Loaded</span>
                        <strong><?= $categoryCount ?></strong>
                    </li>
                    <li class="list-group-item d-flex justify-content-between">
                        <span>Sample Businesses Loaded</span>
                        <strong><?= $businessCount ?></strong>
                    </li>
                </ul>
                <p class="text-muted small mb-0">Made by Alishba &amp; Annie — Ready for Phase 2!</p>
            </div>
        </div>
    </div>
</body>
</html>
