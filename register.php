<?php
require_once __DIR__ . '/includes/functions.php';
redirect_if_logged_in();

$errors = [];
$old = ['name' => '', 'email' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = clean_input($_POST['name'] ?? '');
    $email    = strtolower(clean_input($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';          // never altered, only hashed
    $confirm  = $_POST['confirm_password'] ?? '';
    $old = ['name' => $name, 'email' => $email];

    if (!csrf_is_valid()) {
        $errors['form'] = 'Your session expired. Please try again.';
    } else {
        if ($msg = validate_name($name))         $errors['name'] = $msg;
        if ($msg = validate_email($email))       $errors['email'] = $msg;
        if ($msg = validate_password($password)) $errors['password'] = $msg;

        if ($confirm === '') {
            $errors['confirm_password'] = 'Please confirm your password.';
        } elseif ($password !== $confirm) {
            $errors['confirm_password'] = 'Passwords do not match.';
        }

        if (empty($errors['email']) && find_user_by_email($email)) {
            $errors['email'] = 'An account with this email already exists.';
        }
    }

    if (!$errors) {
        $users = load_users();
        $users[] = [
            'name'       => $name,
            'email'      => $email,
            'password'   => password_hash($password, PASSWORD_DEFAULT),
            'created_at' => date('c'),
        ];
        if (save_users($users)) {
            set_flash('success', 'Registration successful! You can now log in, ' . $name . '.');
            header('Location: login.php');
            exit;
        }
        $errors['form'] = 'Could not save your account. Check that the data/ folder is writable.';
    }
}

$pageTitle   = 'Create account';
$sideHeading = 'Hi there, new friend!';
$sideText    = 'Make an account and keep all your cute little study notes in one cozy place.';
require __DIR__ . '/includes/header.php';
?>
<div class="card">
    <?php require __DIR__ . '/includes/side_panel.php'; ?>

    <section class="form-side">
        <h1>Create an account</h1>
        <p class="subtitle">It only takes a minute.</p>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-error" role="alert">
                <?= e($errors['form'] ?? 'Please fix the highlighted fields below.') ?>
            </div>
        <?php endif; ?>

        <form id="registerForm" method="post" action="register.php" novalidate>
            <?= csrf_field() ?>

            <div class="field <?= isset($errors['name']) ? 'has-error' : '' ?>">
                <label for="name">Full name</label>
                <input type="text" id="name" name="name" placeholder="Juan Dela Cruz"
                       value="<?= e($old['name']) ?>" autocomplete="name">
                <small class="error-text"><?= e($errors['name'] ?? '') ?></small>
            </div>

            <div class="field <?= isset($errors['email']) ? 'has-error' : '' ?>">
                <label for="email">Email address</label>
                <input type="email" id="email" name="email" placeholder="you@example.com"
                       value="<?= e($old['email']) ?>" autocomplete="email">
                <small class="error-text"><?= e($errors['email'] ?? '') ?></small>
            </div>

            <div class="field <?= isset($errors['password']) ? 'has-error' : '' ?>">
                <label for="password">Password</label>
                <div class="password-wrap">
                    <input type="password" id="password" name="password" placeholder="Create a password"
                           autocomplete="new-password">
                    <button type="button" class="toggle-pass" aria-label="Show password">Show</button>
                </div>
                <ul class="rules" id="passwordRules">
                    <li data-rule="length">8+ characters</li>
                    <li data-rule="upper">Uppercase</li>
                    <li data-rule="lower">Lowercase</li>
                    <li data-rule="number">Number</li>
                    <li data-rule="special">Special character</li>
                </ul>
                <small class="error-text"><?= e($errors['password'] ?? '') ?></small>
            </div>

            <div class="field <?= isset($errors['confirm_password']) ? 'has-error' : '' ?>">
                <label for="confirm_password">Confirm password</label>
                <div class="password-wrap">
                    <input type="password" id="confirm_password" name="confirm_password"
                           placeholder="Type it again" autocomplete="new-password">
                    <button type="button" class="toggle-pass" aria-label="Show password">Show</button>
                </div>
                <small class="error-text"><?= e($errors['confirm_password'] ?? '') ?></small>
            </div>

            <button type="submit" class="btn">Create account</button>
        </form>

        <p class="switch">Already have an account? <a href="login.php">Log in</a></p>
    </section>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
