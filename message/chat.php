<?php
require_once __DIR__ . '/../app/helpers/functions.php';

require_login();

$otherUserId = $_GET['id'] ?? $_SERVER['PATH_INFO'] ?? '';
if (preg_match('/\/(\d+)/', $otherUserId, $matches)) {
    $otherUserId = $matches[1];
}

if (!is_numeric($otherUserId)) {
    $_SESSION['error'] = '参数错误';
    redirect(BASE_PATH . '/message');
}

$controller = new MessageController();
$controller->chat((int)$otherUserId);
?>