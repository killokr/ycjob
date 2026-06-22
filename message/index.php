<?php
require_once __DIR__ . '/../app/helpers/functions.php';

require_login();
$user = get_logged_in_user();

$controller = new MessageController();
$controller->index();
?>