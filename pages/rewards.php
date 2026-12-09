<?php
/**
 * FEMORA - Repeat Customer Reward (pages/rewards.php)
 *
 * Customers view their loyalty points earned from women-owned businesses;
 * entrepreneurs can award reward points to returning customers by email.
 */
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/auth.php';

$errors = [];
$userId = current_user_id();
$role   = current_user_role();

// Load entrepreneur's business if applicable
$myBusiness = null;
if (is_logged_in() && in_array($role, ['entrepreneur', 'admin'], true)) {
    $bStmt = $pdo->prepare('SELECT * FROM businesses WHERE user_id = :uid LIMIT 1');
    $bStmt->execute([':uid' => $userId]);
    $myBusiness = $bStmt->fetch();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $myBusiness) {
    if (!verify_csrf()) {
        $errors[] = 'Invalid session token.';
    } else {
        $custEmail = trim($_POST['customer_email'] ?? '');
        $points    = max(1, (int) ($_POST['points'] ?? 10));

        $uStmt = $pdo->prepare('SELECT id, full_name FROM users WHERE email = :email LIMIT 1');
        $uStmt->execute([':email' => $custEmail]);
        $cust = $uStmt->fetch();

        if (!$cust) {
            $errors[] = 'No registered FEMORA user found with that email.';
        } else {
            $ins = $pdo->prepare('
                INSERT INTO customer_rewards (customer_user_id, business_id, points)
                VALUES (:cuid, :bid, :pts)
                ON DUPLICATE KEY UPDATE points = points + VALUES(points)
            ');
            $ins->execute([
                ':cuid' => $cust['id'],
                ':bid'  => $myBusiness['id'],
                ':pts'  => $points,
            ]);
            set_flash('success', 'Awarded ' . $points . ' reward points to ' . $cust['full_name'] . '!');
            header('Location: ' . base_url('pages/rewards.php'));
            exit;
        }
    }
}

function reward_tier(int $points): string
{
    if ($points >= 80) {
        return 'Gold Supporter';
    }
    if ($points >= 30) {
        return 'Silver Supporter';
    }
    return 'Bronze Supporter';
}

$myPoints = [];
if (is_logged_in()) {
    $pStmt = $pdo->prepare('
        SELECT cr.*, b.business_name, b.city
        FROM customer_rewards cr
        JOIN businesses b ON cr.business_id = b.id
        WHERE cr.customer_user_id = :uid
        ORDER BY cr.points DESC
    ');
    $pStmt->execute([':uid' => $userId]);
    $myPoints = $pStmt->fetchAll();
}

$businessCustomers = [];
if ($myBusiness) {
    $bcStmt = $pdo->prepare('
        SELECT cr.*, u.full_name, u.email
        FROM customer_rewards cr
        JOIN users u ON cr.customer_user_id = u.id
        WHERE cr.business_id = :bid
        ORDER BY cr.points DESC
    ');
    $bcStmt->execute([':bid' => $myBusiness['id']]);
    $businessCustomers = $bcStmt->fetchAll();
}

$pageTitle = 'Repeat Customer Rewards';
require_once __DIR__ . '/../includes/header.php';
?>

<section class="container my-4 my-md-5">
    <div class="femora-hero p-4 p-md-5 mb-4">
        <h1 class="h2 fw-bold mb-2"><i class="bi bi-award femora-text-primary"></i> Repeat Customer Rewards</h1>
        <p class="text-secondary mb-0">
            Celebrate loyal supporters! Customers earn points every time they return to a FEMORA business.
        </p>
    </div>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger"><?= e(implode(' ', $errors)) ?></div>
    <?php endif; ?>

    <?php if (!is_logged_in()): ?>
        <div class="card femora-card p-5 text-center">
            <h2 class="h5 fw-bold mb-2">Log In to View Your Reward Points</h2>
            <p class="text-muted small mb-3">
                Supporters earn points when entrepreneurs complete their orders or award loyalty points (Bronze, Silver 30+, Gold 80+).
            </p>
            <div><a href="<?= e(base_url('pages/login.php')) ?>" class="btn btn-femora">Log In</a></div>
        </div>
    <?php else: ?>
        <div class="row g-4">
            <!-- Customer's Own Rewards -->
            <div class="<?= $myBusiness ? 'col-lg-6' : 'col-12' ?>">
                <div class="card femora-card p-4 h-100">
                    <h2 class="h5 fw-bold mb-3">Your Earned Reward Points</h2>
                    <?php if (empty($myPoints)): ?>
                        <p class="small text-muted mb-0">
                            You have not earned any reward points yet. Place an enquiry/order on a business page to start collecting points!
                        </p>
                    <?php else: ?>
                        <div class="list-group list-group-flush">
                            <?php foreach ($myPoints as $row): ?>
                                <div class="list-group-item px-0 d-flex justify-content-between align-items-center">
                                    <div>
                                        <div class="fw-semibold">
                                            <a href="<?= e(base_url('pages/business.php?id=' . (int) $row['business_id'])) ?>" class="text-decoration-none">
                                                <?= e($row['business_name']) ?>
                                            </a>
                                        </div>
                                        <span class="badge rounded-pill badge-femora-soft"><?= e(reward_tier((int) $row['points'])) ?></span>
                                    </div>
                                    <span class="fs-5 fw-bold femora-text-primary"><?= (int) $row['points'] ?> pts</span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Entrepreneur: Award & Track Loyal Customers -->
            <?php if ($myBusiness): ?>
                <div class="col-lg-6">
                    <div class="card femora-card p-4 h-100">
                        <h2 class="h5 fw-bold mb-3">Award Points to a Returning Customer</h2>
                        <form method="POST" action="<?= e(base_url('pages/rewards.php')) ?>" class="row g-2 mb-4">
                            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                            <div class="col-sm-6">
                                <input type="email" name="customer_email" class="form-control form-control-sm"
                                       placeholder="Customer email (e.g. riya@femora.local)" required>
                            </div>
                            <div class="col-sm-3">
                                <input type="number" min="1" max="500" name="points" value="10" class="form-control form-control-sm" required>
                            </div>
                            <div class="col-sm-3 d-grid">
                                <button type="submit" class="btn btn-femora btn-sm">Award Pts</button>
                            </div>
                        </form>

                        <h3 class="h6 fw-bold mb-2">Your Loyal Customers</h3>
                        <?php if (empty($businessCustomers)): ?>
                            <p class="small text-muted mb-0">No repeat customer points awarded yet.</p>
                        <?php else: ?>
                            <div class="list-group list-group-flush small">
                                <?php foreach ($businessCustomers as $bc): ?>
                                    <div class="list-group-item px-0 d-flex justify-content-between">
                                        <span><strong><?= e($bc['full_name']) ?></strong> (<?= e($bc['email']) ?>)</span>
                                        <span class="fw-bold femora-text-primary"><?= (int) $bc['points'] ?> pts</span>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
