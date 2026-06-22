<?php
/**
 * 文件访问入口
 * 通过控制器安全访问上传的文件
 */
require_once __DIR__ . '/app/controllers/FileController.php';

$controller = new FileController();
$controller->getFile();
?>