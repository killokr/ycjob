<?php
require_once __DIR__ . '/../app/helpers/functions.php';

$controller = new MessageController();

// 获取对方用户ID
$otherUserId = $_GET['id'] ?? null;

if (!$otherUserId) {
    jsonResponse(['success' => false, 'message' => '参数错误']);
}

$controller->deleteConversation($otherUserId);
?>