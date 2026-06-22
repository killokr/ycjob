<?php
require_once __DIR__ . '/../app/helpers/functions.php';
require_once __DIR__ . '/../app/controllers/AuthController.php';

$controller = new AuthController();
$controller->switchRole();
?>