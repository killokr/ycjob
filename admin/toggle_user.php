<?php
require_once __DIR__ . '/../app/helpers/functions.php';
require_once __DIR__ . '/../app/controllers/AdminController.php';

$controller = new AdminController();

// 从 GET 参数获取用户 ID（由 .htaccess 规则传递）
$userId = $_GET['id'] ?? 0;

$controller->toggleUserStatus($userId);
?>