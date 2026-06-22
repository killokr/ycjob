<?php
// 获取当前请求的路径
$currentUrl = $_SERVER['REQUEST_URI'];
?>
<li class="nav-item">
    <a class="nav-link<?= strpos($currentUrl, '/jobseeker/dashboard') !== false ? ' active' : '' ?>" href="<?= BASE_PATH ?>/jobseeker/dashboard.php">
        <i class="fa fa-tachometer-alt"></i> 仪表盘
    </a>
</li>
<li class="nav-item">
    <a class="nav-link<?= strpos($currentUrl, '/jobseeker/jobs') !== false ? ' active' : '' ?>" href="<?= BASE_PATH ?>/jobseeker/jobs.php">
        <i class="fa fa-search"></i> 搜索岗位
    </a>
</li>
<li class="nav-item">
    <a class="nav-link<?= strpos($currentUrl, '/jobseeker/applications') !== false ? ' active' : '' ?>" href="<?= BASE_PATH ?>/jobseeker/applications.php">
        <i class="fa fa-file-upload"></i> 投递记录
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
    <a class="nav-link<?= strpos($currentUrl, '/jobseeker/profile') !== false ? ' active' : '' ?>" href="<?= BASE_PATH ?>/jobseeker/profile.php">
        <i class="fa fa-user"></i> 个人信息
    </a>
</li>