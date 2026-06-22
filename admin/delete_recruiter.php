<?php
require_once __DIR__ . '/../app/helpers/functions.php';

$userId = $_GET['id'] ?? null;
if (!$userId) {
    $_SESSION['error'] = '参数错误';
    redirect(BASE_PATH . '/admin/recruiters.php');
}

$adminController = new AdminController();
$adminController->deleteRecruiter($userId);
?>
