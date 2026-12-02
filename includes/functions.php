<?php
/**
 * Shared helpers: session, storage, sanitizing, validation, flash messages.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Users are stored as JSON inside a .php file. The first line stops the file
// from ever being shown in a browser, on Apache/XAMPP or PHP's built-in server.
define('USERS_FILE', __DIR__ . '/../data/users.php');
define('USERS_GUARD', "<?php http_response_code(403); exit; ?>\n");

/* ---------- Output / input handling ---------- */

// Escape any value before printing it into HTML.
function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

// Trim and strip tags / control characters from a text input.
function clean_input($value)
{
    $value = trim((string) $value);
    $value = strip_tags($value);
    return preg_replace('/[\x00-\x1F\x7F]/u', '', $value);
}

/* ---------- CSRF protection ---------- */

function csrf_token()
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field()
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function csrf_is_valid()
{
    return isset($_POST['csrf_token'], $_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $_POST['csrf_token']);
}

/* ---------- Flash messages (shown once after a redirect) ---------- */

function set_flash($type, $message)
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function get_flash()
{
    if (!empty($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

/* ---------- Simple JSON file storage ---------- */

function load_users()
{
    if (!file_exists(USERS_FILE)) {
        return [];
    }
    $raw = file_get_contents(USERS_FILE);
    if (strpos($raw, USERS_GUARD) === 0) {
        $raw = substr($raw, strlen(USERS_GUARD));
    }
    $data = json_decode($raw, true);
    return is_array($data) ? $data : [];
}

function save_users(array $users)
{
    if (!is_dir(dirname(USERS_FILE))) {
        mkdir(dirname(USERS_FILE), 0755, true);
    }
    return file_put_contents(USERS_FILE, USERS_GUARD . json_encode($users, JSON_PRETTY_PRINT), LOCK_EX) !== false;
}

function find_user_by_email($email)
{
    $email = strtolower($email);
    foreach (load_users() as $user) {
        if ($user['email'] === $email) {
            return $user;
        }
    }
    return null;
}

/* ---------- Validation rules ---------- */

function validate_name($name)
{
    if ($name === '') {
        return 'Full name is required.';
    }
    if (mb_strlen($name) < 2 || mb_strlen($name) > 50) {
        return 'Full name must be 2 to 50 characters.';
    }
    if (!preg_match("/^[\p{L} .'-]+$/u", $name)) {
        return 'Full name can only contain letters, spaces, dots, apostrophes and hyphens.';
    }
    return null;
}

function validate_email($email)
{
    if ($email === '') {
        return 'Email address is required.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return 'Please enter a valid email address (e.g. name@example.com).';
    }
    return null;
}

function validate_password($password)
{
    if ($password === '') {
        return 'Password is required.';
    }
    $problems = [];
    if (strlen($password) < 8) {
        $problems[] = 'at least 8 characters';
    }
    if (!preg_match('/[A-Z]/', $password)) {
        $problems[] = 'one uppercase letter';
    }
    if (!preg_match('/[a-z]/', $password)) {
        $problems[] = 'one lowercase letter';
    }
    if (!preg_match('/[0-9]/', $password)) {
        $problems[] = 'one number';
    }
    if (!preg_match('/[^A-Za-z0-9]/', $password)) {
        $problems[] = 'one special character';
    }
    if ($problems) {
        return 'Password needs ' . implode(', ', $problems) . '.';
    }
    return null;
}

/* ---------- Auth helpers ---------- */

function is_logged_in()
{
    return !empty($_SESSION['user']);
}

function require_login()
{
    if (!is_logged_in()) {
        set_flash('error', 'Please log in to continue.');
        header('Location: login.php');
        exit;
    }
}

function redirect_if_logged_in()
{
    if (is_logged_in()) {
        header('Location: dashboard.php');
        exit;
    }
}
