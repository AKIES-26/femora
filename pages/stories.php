<?php
/**
 * FEMORA - My First Business Story (pages/stories.php)
 *
 * Entrepreneurs share how they started their first venture and the key lesson they learned.
 */
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/auth.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_role(['entrepreneur', 'admin']);
    if (!verify_csrf()) {
        $errors[] = 'Invalid form session.';
    } else {
        $title  = trim($_POST['title'] ?? '');
        $story  = trim($_POST['story_text'] ?? '');
        $lesson = trim($_POST['lesson_learned'] ?? '');

        if ($title === '' || $story === '') {
            $errors[] = 'Story title and story text are required.';
        } else {
            $bizStmt = $pdo->prepare('SELECT id FROM businesses WHERE user_id = :uid LIMIT 1');
            $bizStmt->execute([':uid' => current_user_id()]);
            $bizId = $bizStmt->fetchColumn() ?: null;

            $ins = $pdo->prepare('
                INSERT INTO business_stories (user_id, business_id, title, story_text, lesson_learned)
                VALUES (:uid, :bid, :title, :story, :lesson)
            ');
            $ins->execute([
                ':uid'    => current_user_id(),
                ':bid'    => $bizId,
                ':title'  => $title,
                ':story'  => $story,
                ':lesson' => $lesson !== '' ? $lesson : null,
            ]);
            set_flash('success', 'Thank you for sharing your story on FEMORA!');
            header('Location: ' . base_url('pages/stories.php'));
            exit;
        }
    }
}

$stories = $pdo->query('
    SELECT s.*, u.full_name AS author_name, b.business_name, b.id AS business_id
    FROM business_stories s
    JOIN users u ON s.user_id = u.id
    LEFT JOIN businesses b ON s.business_id = b.id
    ORDER BY s.created_at DESC
')->fetchAll();

$pageTitle = 'My First Business Story';
require_once __DIR__ . '/../includes/header.php';
?>

<section class="container my-4 my-md-5">
    <div class="femora-hero p-4 p-md-5 mb-4">
        <h1 class="h2 fw-bold mb-2"><i class="bi bi-book-half femora-text-primary"></i> My First Business Story</h1>
        <p class="text-secondary mb-0">
            Real journeys of how women founders made their very first sale, overcame doubts, and grew step by step.
        </p>
    </div>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger"><?= e(implode(' ', $errors)) ?></div>
    <?php endif; ?>

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card femora-card p-4">
                <h2 class="h5 fw-bold mb-3">Share Your Story</h2>
                <?php if (is_logged_in() && in_array(current_user_role(), ['entrepreneur', 'admin'], true)): ?>
                    <form method="POST" action="<?= e(base_url('pages/stories.php')) ?>" class="needs-validation" novalidate>
                        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Story Title *</label>
                            <input type="text" name="title" class="form-control"
                                   placeholder="e.g. How I got my first 5 orders" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Your Story *</label>
                            <textarea name="story_text" rows="4" class="form-control" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">One Lesson You Learned</label>
                            <input type="text" name="lesson_learned" class="form-control"
                                   placeholder="e.g. Start small and listen to feedback">
                        </div>
                        <button type="submit" class="btn btn-femora w-100">Publish Story</button>
                    </form>
                <?php else: ?>
                    <p class="mb-3">
                        Sign up or log in with an entrepreneur account to share your story.
                    </p>
                    <?php if (!is_logged_in()): ?>
                        <div class="d-flex flex-wrap gap-2">
                            <a href="<?= e(base_url('pages/register.php?role=entrepreneur')) ?>" class="btn btn-femora">Sign up</a>
                            <a href="<?= e(base_url('pages/login.php')) ?>" class="btn btn-outline-femora">Login</a>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="d-flex flex-column gap-4">
                <?php foreach ($stories as $s): ?>
                    <article class="card femora-card p-4">
                        <h2 class="h4 fw-bold mb-1"><?= e($s['title']) ?></h2>
                        <p class="small text-muted mb-3">
                            By <strong><?= e($s['author_name']) ?></strong>
                            <?php if (!empty($s['business_name'])): ?>
                                &bull; <a href="<?= e(base_url('pages/business.php?id=' . (int) $s['business_id'])) ?>"><?= e($s['business_name']) ?></a>
                            <?php endif; ?>
                        </p>
                        <p class="text-secondary mb-3" style="white-space: pre-line;"><?= e($s['story_text']) ?></p>
                        <?php if (!empty($s['lesson_learned'])): ?>
                            <div class="bg-light rounded-3 p-3 small">
                                <strong class="femora-text-primary">Key Lesson:</strong> <?= e($s['lesson_learned']) ?>
                            </div>
                        <?php endif; ?>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
