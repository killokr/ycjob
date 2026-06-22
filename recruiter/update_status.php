<?php
require_once __DIR__ . '/../app/helpers/functions.php';
require_once __DIR__ . '/../app/controllers/RecruiterController.php';

$controller = new RecruiterController();

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$parts = explode('/', $path);
$applicationId = end($parts);

$controller->updateApplicationStatus($applicationId);
?>