<?php
require_once __DIR__ . '/../app/helpers/functions.php';
require_once __DIR__ . '/../app/controllers/RecruiterController.php';

$controller = new RecruiterController();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller->updateProfile();
} else {
    $controller->profile();
}
?>