<?php
require_once __DIR__ . '/../app/helpers/functions.php';

$companyId = $_GET['id'] ?? null;
if (!$companyId) {
    $_SESSION['error'] = '参数错误';
    redirect(BASE_PATH . '/admin/companies.php');
}

$adminController = new AdminController();
$adminController->deleteCompany($companyId);
?>
