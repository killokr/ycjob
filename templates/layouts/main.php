<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($title) ? $title . ' - ' : '' ?>英才汇简历投递网站</title>
    
    <!-- 夜间模式初始化（必须放在CSS之前，防止闪烁） -->
    <script>
        if (localStorage.getItem('darkMode') === 'enabled') {
            document.documentElement.classList.add('dark');
        }
    </script>
    
    <link rel="stylesheet" href="<?= STATIC_URL ?>/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= STATIC_URL ?>/css/fontawesome.all.min.css">
    <link rel="stylesheet" href="<?= STATIC_URL ?>/css/style.css">
    <script src="<?= STATIC_URL ?>/js/bootstrap.min.js"></script>
    <script src="<?= STATIC_URL ?>/js/charts.js"></script>
    <script src="<?= STATIC_URL ?>/js/main.js"></script>
</head>
<body>
    <?php if (is_logged_in()) : ?>
    <!-- 顶部导航栏 -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary px-2 px-md-3">
        <div class="container-fluid">
            <a class="navbar-brand" href="<?= BASE_PATH ?>/">英才汇</a>
            
            <!-- 汉堡按钮：仅在 lg 断点以下显示 -->
            <button class="navbar-toggler d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar" aria-controls="mobileSidebar">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="navbar-nav ms-auto">
                <span class="nav-link text-white">欢迎, <?= escape($_SESSION['user']['username']) ?>
                    <!-- 角色标识 -->
                    <?php 
                    $role = $_SESSION['user']['role'];
                    if ($role === 'admin') {
                        echo '<span class="badge badge-admin ms-1">管理员</span>';
                    } elseif ($role === 'recruiter') {
                        echo '<span class="badge badge-boss ms-1">BOSS</span>';
                    } elseif ($role === 'jobseeker') {
                        echo '<span class="badge badge-talent ms-1">牛人</span>';
                    }
                    ?>
                </span>
                <!-- 设置按钮 -->
                <button class="btn-sm btn-light me-2 nav-link p-2" data-bs-toggle="modal" data-bs-target="#settingsModal">
                    <i class="fas fa-cog"></i> 设置
                </button>
                <a class="nav-link text-white" href="<?= BASE_PATH ?>/logout.php"><i class="fa fa-sign-out-alt"></i> 退出登录</a>
            </div>
    </nav>
    <?php endif; ?>
    
    <!-- 移动端 Offcanvas 侧边栏：仅在 lg 断点以下显示 -->
    <?php if (is_logged_in()) : ?>
    <?php
    // 获取消息未读数量（仅招聘者和求职者）
    $unreadCount = 0;
    if ($_SESSION['user']['role'] === 'jobseeker' || $_SESSION['user']['role'] === 'recruiter') {
        $messageModel = new Message();
        $unreadCount = $messageModel->getUnreadCount($_SESSION['user']['id']);
    }
    ?>
    <div class="offcanvas offcanvas-start bg-light" tabindex="-1" id="mobileSidebar" aria-labelledby="mobileSidebarLabel">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title" id="mobileSidebarLabel">导航菜单</h5>
            <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body">
            <nav class="nav flex-column">
                <?php include __DIR__ . '/sidebar_' . $_SESSION['user']['role'] . '.php'; ?>
            </nav>
        </div>
    </div>
    <?php endif; ?>
    
    <div class="container-fluid">
        <?php if (is_logged_in()) : ?>
        <!-- 主布局区域：使用 flex 布局 -->
        <div class="row flex-nowrap flex-layout">
            <!-- 桌面端侧边栏：仅在 lg 断点及以上显示 -->
            <nav class="col-md-2 bg-light sidebar d-none d-lg-block">
                <div class="sidebar-sticky">
                    <ul class="nav flex-column">
                        <?php include __DIR__ . '/sidebar_' . $_SESSION['user']['role'] . '.php'; ?>
                    </ul>
                </div>
            </nav>
            
            <!-- 主内容区域：自适应宽度 -->
            <main role="main" class="col-md-10 px-4">
        <?php endif; ?>
        
        <!-- 提示消息 -->
        <?php if (isset($_SESSION['error'])) : ?>
        <div class="alert alert-danger mt-3"><?= escape($_SESSION['error']) ?></div>
        <?php unset($_SESSION['error']); endif; ?>
        
        <?php if (isset($_SESSION['success'])) : ?>
        <div class="alert alert-success mt-3"><?= escape($_SESSION['success']) ?></div>
        <?php unset($_SESSION['success']); endif; ?>
        
        <!-- 页面内容 -->
        <?= $content ?>
        
        <?php if (is_logged_in()) : ?>
            </main>
        </div>
        <?php endif; ?>
    </div>
    
    <!-- 全局设置弹窗 -->
    <div class="modal fade" id="settingsModal" tabindex="-1" aria-labelledby="settingsModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-sm">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="settingsModalLabel">系统设置</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <!-- 1. 夜间模式切换 -->
            <div class="form-check form-switch mb-4">
              <input class="form-check-input" type="checkbox" id="darkModeSwitch">
              <label class="form-check-label" for="darkModeSwitch">
                夜间模式
              </label>
            </div>

            <!-- 2. 角色切换 -->
            <div class="mb-0">
              <label class="form-label">当前身份</label>
              <form id="roleSwitchForm" method="POST" action="<?= BASE_PATH ?>/auth/switch-role">
                <div class="form-check">
                  <input class="form-check-input" type="radio" name="role" id="roleJobseeker" value="jobseeker"
                    <?= $_SESSION['user']['role'] === 'jobseeker' ? 'checked' : '' ?>>
                  <label class="form-check-label" for="roleJobseeker">
                    求职者（牛人）
                  </label>
                </div>
                <div class="form-check mt-2">
                  <input class="form-check-input" type="radio" name="role" id="roleRecruiter" value="recruiter"
                    <?= $_SESSION['user']['role'] === 'recruiter' ? 'checked' : '' ?>>
                  <label class="form-check-label" for="roleRecruiter">
                    招聘者（BOSS）
                  </label>
                </div>
                <button type="submit" class="btn btn-sm btn-primary mt-3">切换身份</button>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
    
</body>
</html>