<?php
require_once __DIR__ . '/app/helpers/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once __DIR__ . '/app/controllers/AuthController.php';
    $controller = new AuthController();
    $controller->register();
} else {
    include __DIR__ . '/templates/auth/register.php';
}
?>