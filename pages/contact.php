<?php
/**
 * FEMORA - Contact Page (pages/contact.php)
 *
 * Saves submitted contact messages into the `contact_messages` table
 * using a prepared PDO statement.
 */
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/helpers.php';

$errors  = [];
$name    = '';
$email   = '';
$subject = '';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = trim($_POST['name'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($name === '') {
        $errors[] = 'Please enter your name.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }
    if ($subject === '') {
        $errors[] = 'Please enter a subject.';
    }
    if ($message === '') {
        $errors[] = 'Please enter your message.';
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare('
            INSERT INTO contact_messages (name, email, subject, message)
            VALUES (:name, :email, :subject, :message)
        ');
        $stmt->execute([
            ':name'    => $name,
            ':email'   => $email,
            ':subject' => $subject,
            ':message' => $message,
        ]);

        set_flash('success', 'Thank you for contacting FEMORA! Your message has been received.');
        header('Location: ' . base_url('pages/contact.php'));
        exit;
    }
}

$pageTitle = 'Contact Us';
require_once __DIR__ . '/../includes/header.php';
?>

<section class="container my-4 my-md-5">
    <div class="row g-4">
        <div class="col-lg-5">
            <div class="femora-hero p-4 h-100">
                <h1 class="h3 fw-bold mb-3">Get in Touch with <span class="femora-text-primary">FEMORA</span></h1>
                <p class="text-secondary mb-4">
                    Have a question about listing your business, collaborating, or sharing feedback with Alishba &amp; Annie?
                    Send us a message!
                </p>

                <div class="d-flex align-items-start gap-3 mb-3">
                    <i class="bi bi-envelope-fill fs-5 femora-text-primary"></i>
                    <div>
                        <div class="fw-semibold small">Email</div>
                        <div class="text-muted small">hello@femora.local</div>
                    </div>
                </div>
                <div class="d-flex align-items-start gap-3 mb-3">
                    <i class="bi bi-geo-alt-fill fs-5 femora-text-primary"></i>
                    <div>
                        <div class="fw-semibold small">Project Team</div>
                        <div class="text-muted small">Alishba &amp; Annie — College Web Project</div>
                    </div>
                </div>
                <div class="d-flex align-items-start gap-3">
                    <i class="bi bi-clock-fill fs-5 femora-text-primary"></i>
                    <div>
                        <div class="fw-semibold small">Support Hours</div>
                        <div class="text-muted small">Monday – Saturday, 10:00 AM – 6:00 PM</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card femora-card p-4 p-md-5">
                <h2 class="h4 fw-bold mb-3">Send Us a Message</h2>

                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0 ps-3">
                            <?php foreach ($errors as $err): ?>
                                <li><?= e($err) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form method="POST" action="<?= e(base_url('pages/contact.php')) ?>" class="needs-validation" novalidate>
                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold">Your Name</label>
                        <input type="text" id="name" name="name" class="form-control"
                               value="<?= e($name) ?>" required>
                        <div class="invalid-feedback">Please enter your name.</div>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold">Email Address</label>
                        <input type="email" id="email" name="email" class="form-control"
                               value="<?= e($email) ?>" required>
                        <div class="invalid-feedback">Please enter a valid email address.</div>
                    </div>

                    <div class="mb-3">
                        <label for="subject" class="form-label fw-semibold">Subject</label>
                        <input type="text" id="subject" name="subject" class="form-control"
                               value="<?= e($subject) ?>" required>
                        <div class="invalid-feedback">Please enter a subject.</div>
                    </div>

                    <div class="mb-4">
                        <label for="message" class="form-label fw-semibold">Message</label>
                        <textarea id="message" name="message" rows="4" class="form-control" required><?= e($message) ?></textarea>
                        <div class="invalid-feedback">Please write your message.</div>
                    </div>

                    <button type="submit" class="btn btn-femora px-4">
                        <i class="bi bi-send"></i> Send Message
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
