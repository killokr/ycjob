<?php
require_once __DIR__ . '/../app/helpers/functions.php';
require_once __DIR__ . '/../app/controllers/AdminController.php';

$controller = new AdminController();

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$parts = explode('/', $path);
$companyId = end($parts);

$controller->rejectCompany($companyId);
?>