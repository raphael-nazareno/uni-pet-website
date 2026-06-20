<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

unset($_SESSION['user_id'], $_SESSION['user_name'], $_SESSION['user_email']);

$_SESSION['flash_success'] = 'You have been logged out.';

header('Location: index.php');
exit;