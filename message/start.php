<?php
require_once __DIR__ . '/../app/helpers/functions.php';

require_login();

$user = get_logged_in_user();

// 根据参数类型和用户角色决定行为
if (isset($_GET['job_id']) && is_numeric($_GET['job_id'])) {
    // 求职者从岗位详情页发起沟通
    $controller = new MessageController();
    $controller->startConversation((int)$_GET['job_id']);
} elseif (isset($_GET['user_id']) && is_numeric($_GET['user_id'])) {
    // 招聘者从简历详情页发起沟通
    $controller = new MessageController();
    $controller->startConversationWithUser((int)$_GET['user_id']);
} else {
    $_SESSION['error'] = '参数错误';
    redirect(BASE_PATH . '/');
}
?>