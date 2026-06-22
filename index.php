<?php
require_once __DIR__ . '/app/helpers/functions.php';

if (is_logged_in()) {
    $user = get_logged_in_user();
    switch ($user['role']) {
        case 'admin':
            header('Location: ' . BASE_PATH . '/admin/dashboard.php');
            break;
        case 'jobseeker':
            header('Location: ' . BASE_PATH . '/jobseeker/dashboard.php');
            break;
        case 'recruiter':
            header('Location: ' . BASE_PATH . '/recruiter/dashboard.php');
            break;
    }
    exit;
}

header('Location: ' . BASE_PATH . '/login.php');
?>