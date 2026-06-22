<?php
return [
    'app_name' => '英才汇简历投递网站',
    'app_url' => 'http://localhost:8080',
    'base_path' => '/',  // 项目根路径，所有模板中的资源引用都基于此
    'upload_path' => __DIR__ . '/../uploads',
    'static_path' => __DIR__ . '/../public',
    'static_url' => '../../../../../../public',  // 底层逻辑、不可越域：../多多益善
    'avatar_max_size' => 100 * 1024,
    'resume_max_size' => 5 * 1024 * 1024,
    'csrf_token_expire' => 3600,
    'session_expire' => 7200
];
?>