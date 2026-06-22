<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>登录 - 英才汇简历投递网站</title>
    <link rel="stylesheet" href="<?= STATIC_URL ?>/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= STATIC_URL ?>/css/fontawesome.all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        .login-container {
            margin-top: 100px;
        }
        .card {
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
        }
        .captcha-image {
            cursor: pointer;
            border-radius: 5px;
            transition: opacity 0.2s;
        }
        .captcha-image:hover {
            opacity: 0.8;
        }
    </style>
</head>
<body>
    <div class="container login-container">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card">
                    <div class="card-body p-6">
                        <div class="text-center mb-6">
                            <h1 class="text-primary"><i class="fa fa-briefcase"></i> 英才汇</h1>
                            <p class="text-muted">简历投递平台</p>
                        </div>
                        
                        <?php if (isset($_SESSION['error'])) : ?>
                        <div class="alert alert-danger"><?= escape($_SESSION['error']) ?></div>
                        <?php unset($_SESSION['error']); endif; ?>
                        
                        <?php if (isset($_SESSION['success'])) : ?>
                        <div class="alert alert-success"><?= escape($_SESSION['success']) ?></div>
                        <?php unset($_SESSION['success']); endif; ?>
                        
                        <form action="<?= BASE_PATH ?>/login.php" method="post" id="login-form">
                            <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                            
                            <div class="mb-4">
                                <label class="form-label">用户名</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fa fa-user"></i></span>
                                    <input type="text" name="username" class="form-control" placeholder="请输入用户名" required>
                                </div>
                            </div>
                            
                            <div class="mb-4">
                                <label class="form-label">密码</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fa fa-lock"></i></span>
                                    <input type="password" name="password" class="form-control" placeholder="请输入密码" required>
                                </div>
                            </div>
                            
                            <!-- 验证码 -->
                            <div class="mb-4">
                                <label class="form-label">验证码</label>
                                <div class="input-group">
                                    <input type="text" name="captcha" class="form-control" placeholder="请输入验证码" maxlength="4" required>
                                    <span class="input-group-text bg-white border-left-0">
                                        <img src="<?= BASE_PATH ?>/captcha.php?t=<?= time() ?>" 
                                             class="captcha-image" 
                                             alt="验证码" 
                                             title="点击刷新验证码"
                                             width="100" 
                                             height="40">
                                    </span>
                                </div>
                                <small class="text-muted mt-1 d-block">点击图片可刷新验证码</small>
                            </div>
                            
                            <button type="submit" class="btn btn-primary w-100 py-2">
                                <i class="fa fa-sign-in-alt"></i> 登录
                            </button>
                            
                            <p class="text-center mt-4">
                                还没有账号？<a href="<?= BASE_PATH ?>/register.php">立即注册</a>
                            </p>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        // 验证码刷新功能
        document.addEventListener('DOMContentLoaded', function() {
            const captchaImg = document.querySelector('.captcha-image');
            
            captchaImg.addEventListener('click', function() {
                // 添加时间戳参数防止缓存
                this.src = '<?= BASE_PATH ?>/captcha.php?t=' + Date.now();
            });
            
            // 表单提交验证
            const form = document.getElementById('login-form');
            form.addEventListener('submit', function(e) {
                const username = form.querySelector('input[name="username"]').value.trim();
                const password = form.querySelector('input[name="password"]').value.trim();
                const captcha = form.querySelector('input[name="captcha"]').value.trim();
                
                if (!username) {
                    alert('请输入用户名');
                    e.preventDefault();
                    return;
                }
                
                if (!password) {
                    alert('请输入密码');
                    e.preventDefault();
                    return;
                }
                
                if (!captcha) {
                    alert('请输入验证码');
                    e.preventDefault();
                    return;
                }
                
                if (captcha.length < 4) {
                    alert('验证码必须是4位字符');
                    e.preventDefault();
                    return;
                }
            });
        });
    </script>
</body>
</html>
