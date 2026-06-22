<?php
// 获取当前请求的路径
$currentUrl = $_SERVER['REQUEST_URI'];
?>
<li class="nav-item">
    <a class="nav-link<?= strpos($currentUrl, '/recruiter/dashboard') !== false ? ' active' : '' ?>" href="<?= BASE_PATH ?>/recruiter/dashboard.php">
        <i class="fa fa-tachometer-alt"></i> 仪表盘
    </a>
</li>
<li class="nav-item">
    <a class="nav-link<?= strpos($currentUrl, '/recruiter/jobs') !== false ? ' active' : '' ?>" href="<?= BASE_PATH ?>/recruiter/jobs.php">
        <i class="fa fa-briefcase"></i> 招聘岗位
    </a>
</li>
<li class="nav-item">
    <a class="nav-link<?= strpos($currentUrl, '/recruiter/applications') !== false ? ' active' : '' ?>" href="<?= BASE_PATH ?>/recruiter/applications.php">
        <i class="fa fa-inbox"></i> 简历投递
    </a>
</li>
<li class="nav-item">
    <a class="nav-link<?= strpos($currentUrl, '/message') !== false ? ' active' : '' ?>" href="<?= BASE_PATH ?>/message/index.php">
        <i class="fa fa-comments"></i> 消息
        <?php if (isset($unreadCount) && $unreadCount > 0) : ?>
        <span class="badge bg-danger ms-1"><?= $unreadCount ?></span>
        <?php endif; ?>
    </a>
</li>
<li class="nav-item">
    <a class="nav-link<?= strpos($currentUrl, '/recruiter/profile') !== false ? ' active' : '' ?>" href="<?= BASE_PATH ?>/recruiter/profile.php">
        <i class="fa fa-user"></i> 个人信息
    </a>
</li>
<li class="nav-item">
    <a class="nav-link<?= strpos($currentUrl, '/recruiter/company') !== false ? ' active' : '' ?>" href="<?= BASE_PATH ?>/recruiter/company.php">
        <i class="fa fa-building"></i> 公司信息
    </a>
</li>