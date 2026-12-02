<?php
require_once __DIR__ . '/includes/functions.php';

$_SESSION = [];
session_destroy();

// Start a fresh session just to carry the goodbye message.
session_start();
set_flash('success', 'You have been logged out.');
header('Location: login.php');
exit;
