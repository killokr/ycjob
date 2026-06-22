<?php
require_once __DIR__ . '/../app/helpers/functions.php';
require_once __DIR__ . '/../app/controllers/AdminController.php';

$controller = new AdminController();
$controller->rejectAccountCancellation($_GET['id'] ?? 0);
?>
