<?php
/**
 * 验证码图片输出入口
 * 访问地址: /captcha
 */
require_once __DIR__ . '/app/helpers/functions.php';

// 启动Session（如果尚未启动）
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 调用验证码生成器
Captcha::generate();
?>
