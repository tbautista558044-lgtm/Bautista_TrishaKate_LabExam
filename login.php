<?php
require_once __DIR__ . '/includes/functions.php';
redirect_if_logged_in();

$errors = [];
$oldEmail = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = strtolower(clean_input($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';
    $oldEmail = $email;

    if (!csrf_is_valid()) {
        $errors['form'] = 'Your session expired. Please try again.';
    } else {
        if ($msg = validate_email($email)) $errors['email'] = $msg;
        if ($password === '')              $errors['password'] = 'Password is required.';
    }

    if (!$errors) {
        $user = find_user_by_email($email);
        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true);
            $_SESSION['user'] = ['name' => $user['name'], 'email' => $user['email']];
            set_flash('success', 'Login successful! Welcome back, ' . $user['name'] . '!');
            header('Location: dashboard.php');
            exit;
        }
        // Same message for unknown email and wrong password, so accounts can't be guessed.
        $errors['form'] = 'Incorrect email or password.';
    }
}

$flash       = get_flash();
$pageTitle   = 'Log in';
$sideHeading = 'Welcome back!';
$sideText    = 'Your notes missed you. Log in and pick up where you left off.';
require __DIR__ . '/includes/header.php';
?>
<div class="card">
    <?php require __DIR__ . '/includes/side_panel.php'; ?>

    <section class="form-side">
        <h1>Log in</h1>
        <p class="subtitle">Enter your details to continue.</p>

        <?php if ($flash): ?>
            <div class="alert alert-<?= e($flash['type']) ?>" role="status"><?= e($flash['message']) ?></div>
        <?php endif; ?>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-error" role="alert">
                <?= e($errors['form'] ?? 'Please fix the highlighted fields below.') ?>
            </div>
        <?php endif; ?>

        <form id="loginForm" method="post" action="login.php" novalidate>
            <?= csrf_field() ?>

            <div class="field <?= isset($errors['email']) ? 'has-error' : '' ?>">
                <label for="email">Email address</label>
                <input type="email" id="email" name="email" placeholder="you@example.com"
                       value="<?= e($oldEmail) ?>" autocomplete="email">
                <small class="error-text"><?= e($errors['email'] ?? '') ?></small>
            </div>

            <div class="field <?= isset($errors['password']) ? 'has-error' : '' ?>">
                <label for="password">Password</label>
                <div class="password-wrap">
                    <input type="password" id="password" name="password" placeholder="Your password"
                           autocomplete="current-password">
                    <button type="button" class="toggle-pass" aria-label="Show password">Show</button>
                </div>
                <small class="error-text"><?= e($errors['password'] ?? '') ?></small>
            </div>

            <button type="submit" class="btn">Log in</button>
        </form>

        <p class="switch">New to Mochi Notes? <a href="register.php">Create an account</a></p>
    </section>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
