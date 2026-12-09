<?php
/**
 * FEMORA - User Registration Page (pages/register.php)
 */
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/auth.php';

if (is_logged_in()) {
    header('Location: ' . base_url('index.php'));
    exit;
}

$errors   = [];
$fullName = '';
$email    = '';
$phone    = '';
$city     = '';
$role     = 'customer';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $errors[] = 'Invalid form session. Please try again.';
    }

    $fullName = trim($_POST['full_name'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $phone    = trim($_POST['phone'] ?? '');
    $city     = trim($_POST['city'] ?? '');
    $role     = ($_POST['role'] ?? 'customer') === 'entrepreneur' ? 'entrepreneur' : 'customer';
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';

    if ($fullName === '') {
        $errors[] = 'Please enter your full name.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }
    if (strlen($password) < 6) {
        $errors[] = 'Password must be at least 6 characters long.';
    }
    if ($password !== $confirm) {
        $errors[] = 'Passwords do not match.';
    }

    if (empty($errors)) {
        // Check if email already exists
        $checkStmt = $pdo->prepare('SELECT id FROM users WHERE email = :email LIMIT 1');
        $checkStmt->execute([':email' => $email]);
        if ($checkStmt->fetch()) {
            $errors[] = 'An account with this email already exists.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $insertStmt = $pdo->prepare('
                INSERT INTO users (full_name, email, password_hash, role, phone, city)
                VALUES (:full_name, :email, :password_hash, :role, :phone, :city)
            ');
            $insertStmt->execute([
                ':full_name'     => $fullName,
                ':email'         => $email,
                ':password_hash' => $hash,
                ':role'          => $role,
                ':phone'         => $phone !== '' ? $phone : null,
                ':city'          => $city !== '' ? $city : null,
            ]);

            $newUserId = (int) $pdo->lastInsertId();
            login_user([
                'id'        => $newUserId,
                'full_name' => $fullName,
                'email'     => $email,
                'role'      => $role,
            ]);

            set_flash('success', 'Welcome to FEMORA, ' . $fullName . '! Your account is ready.');
            $redirect = $role === 'entrepreneur' ? 'pages/dashboard.php' : 'index.php';
            header('Location: ' . base_url($redirect));
            exit;
        }
    }
}

$pageTitle = 'Join FEMORA';
require_once __DIR__ . '/../includes/header.php';
?>

<section class="container my-4 my-md-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card femora-card p-4 p-md-5">
                <h1 class="h3 fw-bold mb-1 text-center">Create Your <span class="femora-text-primary">FEMORA</span> Account</h1>
                <p class="text-muted small text-center mb-4">Join as a Supporter/Customer or register as a Woman Entrepreneur</p>

                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0 ps-3">
                            <?php foreach ($errors as $err): ?>
                                <li><?= e($err) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form method="POST" action="<?= e(base_url('pages/register.php')) ?>" class="needs-validation" novalidate>
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">

                    <div class="mb-3">
                        <label class="form-label fw-semibold">I am joining as</label>
                        <div class="row g-2">
                            <div class="col-6">
                                <input type="radio" class="btn-check" name="role" id="roleCustomer" value="customer"
                                       <?= $role === 'customer' ? 'checked' : '' ?>>
                                <label class="btn btn-outline-femora w-100" for="roleCustomer">
                                    <i class="bi bi-bag-heart"></i> Supporter / Customer
                                </label>
                            </div>
                            <div class="col-6">
                                <input type="radio" class="btn-check" name="role" id="roleEntrepreneur" value="entrepreneur"
                                       <?= $role === 'entrepreneur' ? 'checked' : '' ?>>
                                <label class="btn btn-outline-femora w-100" for="roleEntrepreneur">
                                    <i class="bi bi-shop"></i> Entrepreneur
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="full_name" class="form-label fw-semibold">Full Name</label>
                        <input type="text" id="full_name" name="full_name" class="form-control"
                               value="<?= e($fullName) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold">Email Address</label>
                        <input type="email" id="email" name="email" class="form-control"
                               value="<?= e($email) ?>" required>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-sm-6">
                            <label for="phone" class="form-label fw-semibold">Phone (Optional)</label>
                            <input type="text" id="phone" name="phone" class="form-control"
                                   value="<?= e($phone) ?>">
                        </div>
                        <div class="col-sm-6">
                            <label for="city" class="form-label fw-semibold">City (Optional)</label>
                            <input type="text" id="city" name="city" class="form-control"
                                   value="<?= e($city) ?>">
                        </div>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-sm-6">
                            <label for="password" class="form-label fw-semibold">Password (min 6 chars)</label>
                            <input type="password" id="password" name="password" class="form-control" minlength="6" required>
                        </div>
                        <div class="col-sm-6">
                            <label for="confirm_password" class="form-label fw-semibold">Confirm Password</label>
                            <input type="password" id="confirm_password" name="confirm_password" class="form-control" minlength="6" required>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-femora w-100 py-2">Create Account</button>
                </form>

                <p class="text-center small text-muted mt-3 mb-0">
                    Already registered? <a href="<?= e(base_url('pages/login.php')) ?>">Log in here</a>
                </p>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
