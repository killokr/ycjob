<?php
require_once __DIR__ . '/../app/helpers/functions.php';
require_once __DIR__ . '/../app/controllers/RecruiterController.php';

$controller = new RecruiterController();
$controller->applications();
?>