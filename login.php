<?php
require_once __DIR__ . '/app/helpers/functions.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once __DIR__ . '/app/controllers/AuthController.php';
    $controller = new AuthController();
    $controller->login();
} else {
    include __DIR__ . '/templates/auth/login.php';
}
?>