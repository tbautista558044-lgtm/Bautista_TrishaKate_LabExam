<?php
require_once __DIR__ . '/includes/functions.php';
require_login();

$flash     = get_flash();
$user      = $_SESSION['user'];
$pageTitle = 'Dashboard';
require __DIR__ . '/includes/header.php';
?>
<div class="card card-narrow">
    <section class="form-side dashboard">
        <div class="brand brand-dark">
            <img src="assets/img/logo.svg" alt="" width="40" height="40">
            <span>Mochi Notes</span>
        </div>

        <?php if ($flash): ?>
            <div class="alert alert-<?= e($flash['type']) ?>" role="status"><?= e($flash['message']) ?></div>
        <?php endif; ?>

        <h1>Hello, <?= e($user['name']) ?> 👋</h1>
        <p class="subtitle">You are logged in as <strong><?= e($user['email']) ?></strong>.</p>

        <div class="stats">
            <div><span>0</span>Notes</div>
            <div><span>0</span>Subjects</div>
            <div><span>1</span>Day streak</div>
        </div>

        <a class="btn btn-outline" href="logout.php">Log out</a>
    </section>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
