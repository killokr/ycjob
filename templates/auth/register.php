<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>注册 - 英才汇简历投递网站</title>
    <link rel="stylesheet" href="<?= STATIC_URL ?>/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= STATIC_URL ?>/css/fontawesome.all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        .register-container {
            margin-top: 50px;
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
    <div class="container register-container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body p-6">
                        <div class="text-center mb-6">
                            <h1 class="text-primary"><i class="fa fa-briefcase"></i> 英才汇</h1>
                            <p class="text-muted">简历投递平台 - 用户注册</p>
                        </div>
                        
                        <?php if (isset($_SESSION['error'])) : ?>
                        <div class="alert alert-danger"><?= escape($_SESSION['error']) ?></div>
                        <?php unset($_SESSION['error']); endif; ?>
                        
                        <form action="<?= BASE_PATH ?>/register.php" method="post" id="register-form">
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
                                    <input type="password" name="password" id="password" class="form-control" placeholder="请输入密码" required>
                                </div>
                                <small class="text-muted">密码要求：至少8位，包含大小写字母和数字</small>
                                <div id="password-strength" class="mt-2"></div>
                            </div>
                            
                            <div class="mb-4">
                                <label class="form-label">确认密码</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fa fa-lock"></i></span>
                                    <input type="password" name="confirm_password" class="form-control" placeholder="请再次输入密码" required>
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
                                <i class="fa fa-user-plus"></i> 注册
                            </button>
                            
                            <p class="text-center mt-4">
                                已有账号？<a href="<?= BASE_PATH ?>/login.php">立即登录</a>
                            </p>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        // 密码强度实时验证
        const passwordInput = document.getElementById('password');
        const strengthDiv = document.getElementById('password-strength');
        
        passwordInput.addEventListener('input', function() {
            const password = this.value;
            let strength = 0;
            
            // 检查长度
            if (password.length >= 8) strength++;
            // 检查大写字母
            if (/[A-Z]/.test(password)) strength++;
            // 检查小写字母
            if (/[a-z]/.test(password)) strength++;
            // 检查数字
            if (/[0-9]/.test(password)) strength++;
            
            if (password.length === 0) {
                strengthDiv.innerHTML = '';
            } else if (strength <= 1) {
                strengthDiv.innerHTML = '<span class="text-danger"><i class="fa fa-times-circle"></i> 密码强度：弱</span>';
            } else if (strength <= 2) {
                strengthDiv.innerHTML = '<span class="text-warning"><i class="fa fa-exclamation-circle"></i> 密码强度：中等</span>';
            } else {
                strengthDiv.innerHTML = '<span class="text-success"><i class="fa fa-check-circle"></i> 密码强度：强</span>';
            }
        });
        
        // 验证码刷新功能
        document.addEventListener('DOMContentLoaded', function() {
            const captchaImg = document.querySelector('.captcha-image');
            
            captchaImg.addEventListener('click', function() {
                // 添加时间戳参数防止缓存
                this.src = '<?= BASE_PATH ?>/captcha.php?t=' + Date.now();
            });
            
            // 表单提交验证
            const form = document.getElementById('register-form');
            form.addEventListener('submit', function(e) {
                const username = form.querySelector('input[name="username"]').value.trim();
                const password = form.querySelector('input[name="password"]').value.trim();
                const confirmPassword = form.querySelector('input[name="confirm_password"]').value.trim();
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
                
                if (password.length < 8) {
                    alert('密码至少需要8位');
                    e.preventDefault();
                    return;
                }
                
                if (!confirmPassword) {
                    alert('请输入确认密码');
                    e.preventDefault();
                    return;
                }
                
                if (password !== confirmPassword) {
                    alert('两次输入的密码不一致');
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
