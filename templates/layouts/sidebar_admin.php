<?php
// 获取当前请求的路径
$currentUrl = $_SERVER['REQUEST_URI']; // 获取当前请求的完整URL路径
?>
<li class="nav-item">
    <a class="nav-link<?= strpos($currentUrl, '/admin/dashboard') !== false ? ' active' : '' ?>" href="<?= BASE_PATH ?>/admin/dashboard.php">
        <i class="fa fa-tachometer-alt"></i> 仪表盘
    </a>
</li>
<li class="nav-item">
    <a class="nav-link<?= strpos($currentUrl, '/admin/users') !== false ? ' active' : '' ?>" href="<?= BASE_PATH ?>/admin/users.php">
        <i class="fa fa-users"></i> 用户管理
    </a>
</li>
<li class="nav-item">
    <a class="nav-link<?= strpos($currentUrl, '/admin/companies') !== false ? ' active' : '' ?>" href="<?= BASE_PATH ?>/admin/companies.php">
        <i class="fa fa-building"></i> 公司审核
    </a>
</li>
<li class="nav-item">
    <a class="nav-link<?= strpos($currentUrl, '/admin/recruiters') !== false ? ' active' : '' ?>" href="<?= BASE_PATH ?>/admin/recruiters.php">
        <i class="fa fa-user-tie"></i> 招聘者审核
    </a>
</li>
<li class="nav-item">
    <a class="nav-link<?= strpos($currentUrl, '/admin/jobs') !== false ? ' active' : '' ?>" href="<?= BASE_PATH ?>/admin/jobs.php">
        <i class="fa fa-briefcase"></i> 岗位管理
    </a>
</li>
<li class="nav-item">
    <a class="nav-link<?= strpos($currentUrl, '/admin/role-switch-applications') !== false ? ' active' : '' ?>" href="<?= BASE_PATH ?>/admin/role-switch-applications">
        <i class="fa fa-exchange-alt"></i> 角色切换审核
    </a>
</li>
<li class="nav-item">
    <a class="nav-link<?= strpos($currentUrl, '/admin/account-cancellation') !== false ? ' active' : '' ?>" href="<?= BASE_PATH ?>/admin/account-cancellation-applications">
        <i class="fa fa-user-times"></i> 账号注销审核
    </a>
</li>
<li class="nav-item">
    <a class="nav-link<?= strpos($currentUrl, '/admin/logs') !== false ? ' active' : '' ?>" href="<?= BASE_PATH ?>/admin/logs.php">
        <i class="fa fa-file-alt"></i> 操作日志
    </a>
</li>
<li class="nav-item">
    <a class="nav-link<?= strpos($currentUrl, '/auth/change-password') !== false ? ' active' : '' ?>" href="<?= BASE_PATH ?>/auth/change-password">
        <i class="fa fa-key"></i> 修改密码
    </a>
</li>