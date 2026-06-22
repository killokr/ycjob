<?php
require_once __DIR__ . '/../app/helpers/functions.php';
require_once __DIR__ . '/../app/controllers/JobseekerController.php';

$controller = new JobseekerController();

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$parts = explode('/', $path);
$jobId = end($parts);

$controller->jobDetail($jobId);
?>