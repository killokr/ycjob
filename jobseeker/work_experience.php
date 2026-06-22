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
    
    $data = [
        'company_name' => $_POST['company_name'],
        'position' => $_POST['position'],
        'start_date' => $_POST['start_date'],
        'end_date' => $_POST['is_current'] ? null : $_POST['end_date'],
        'description' => $_POST['description'],
        'is_current' => $_POST['is_current'] ? 1 : 0
    ];
    
    $model = new WorkExperience();
    if (!empty($_POST['id'])) {
        $model->update($_POST['id'], $data);
    } else {
        $model->create($user['id'], $data);
    }
    
    $_SESSION['success'] = '工作经验保存成功';
    redirect(BASE_PATH . '/jobseeker/profile.php');
} elseif ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    $id = $_GET['id'];
    $model = new WorkExperience();
    $model->delete($id);
    http_response_code(200);
    exit;
}
?>