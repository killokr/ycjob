<?php
require_once '../app/helpers/functions.php';
require_login();
require_role('jobseeker');

$user = get_logged_in_user();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'])) {
        $_SESSION['error'] = '请求无效';
        redirect(BASE_PATH . '/jobseeker/profile.php');
    }
    
    $model = new JobseekerProfile();
    $model->update($user['id'], [
        'greeting' => $_POST['greeting'],
        'greeting_enabled' => isset($_POST['greeting_enabled']) ? 1 : 0
    ]);
    
    $_SESSION['success'] = '招呼语设置保存成功';
    redirect(BASE_PATH . '/jobseeker/profile.php');
}
?>