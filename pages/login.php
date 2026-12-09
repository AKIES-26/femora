<?php
/**
 * FEMORA - Login Page (pages/login.php)
 */
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/auth.php';

if (is_logged_in()) {
    header('Location: ' . base_url('index.php'));
    exit;
}

$errors = [];
$email  = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $errors[] = 'Invalid form session. Please try again.';
    }

    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
        $errors[] = 'Please enter a valid email and password.';
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare('SELECT * FROM users WHERE email = :email LIMIT 1');
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch();

        if (!$user || !password_verify($password, $user['password_hash'])) {
            $errors[] = 'Incorrect email or password.';
        } elseif ((int) $user['is_active'] !== 1) {
            $errors[] = 'Your account has been deactivated by an administrator.';
        } else {
            login_user($user);
            set_flash('success', 'Welcome back, ' . $user['full_name'] . '!');

            if ($user['role'] === 'admin') {
                header('Location: ' . base_url('admin/index.php'));
            } elseif ($user['role'] === 'entrepreneur') {
                header('Location: ' . base_url('pages/dashboard.php'));
            } else {
                header('Location: ' . base_url('index.php'));
            }
            exit;
        }
    }
}

$pageTitle = 'Login';
require_once __DIR__ . '/../includes/header.php';
?>

<section class="container my-4 my-md-5">
    <div class="row justify-content-center g-4">
        <div class="col-md-7 col-lg-5">
            <div class="card femora-card p-4 p-md-5">
                <h1 class="h3 fw-bold mb-1 text-center">Log In to <span class="femora-text-primary">FEMORA</span></h1>
                <p class="text-muted small text-center mb-4">Access your dashboard, challenge progress, and community</p>

                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0 ps-3">
                            <?php foreach ($errors as $err): ?>
                                <li><?= e($err) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form method="POST" action="<?= e(base_url('pages/login.php')) ?>" class="needs-validation" novalidate>
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">

                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold">Email Address</label>
                        <input type="email" id="email" name="email" class="form-control"
                               value="<?= e($email) ?>" required>
                    </div>

                    <div class="mb-4">
                        <label for="password" class="form-label fw-semibold">Password</label>
                        <input type="password" id="password" name="password" class="form-control" required>
                    </div>

                    <button type="submit" class="btn btn-femora w-100 py-2">Log In</button>
                </form>

                <p class="text-center small text-muted mt-3 mb-0">
                    New to FEMORA? <a href="<?= e(base_url('pages/register.php')) ?>">Create an account</a>
                </p>
            </div>
        </div>

        <div class="col-md-7 col-lg-4">
            <div class="card femora-card p-4 h-100">
                <h2 class="h6 fw-bold femora-text-primary mb-3">
                    <i class="bi bi-key"></i> Demo Accounts (For Testing)
                </h2>
                <div class="small">
                    <p class="mb-2"><strong>Admin:</strong><br>
                        <code>admin@femora.local</code> / <code>admin123</code></p>
                    <p class="mb-2"><strong>Entrepreneur (Meera):</strong><br>
                        <code>meera@femora.local</code> / <code>femora123</code></p>
                    <p class="mb-0"><strong>Customer (Riya):</strong><br>
                        <code>riya@femora.local</code> / <code>femora123</code></p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
