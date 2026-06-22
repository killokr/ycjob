<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>选择角色 - 英才汇</title>
    <link href="<?= STATIC_URL ?>/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= STATIC_URL ?>/css/fontawesome.all.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .role-card {
            cursor: pointer;
            transition: all 0.3s ease;
            border: 2px solid transparent;
        }
        .role-card:hover {
            transform: translateY(-5px);
            border-color: #0d6efd;
        }
        .role-card.selected {
            border-color: #0d6efd;
            background: #e7f3ff;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="bg-white rounded-2xl shadow-2xl p-8">
                    <div class="text-center mb-8">
                        <h1 class="text-3xl font-bold text-gray-800 mb-2">欢迎加入英才汇</h1>
                        <p class="text-gray-500">请选择您的角色</p>
                    </div>

                    <?php if (!empty($error)): ?>
                        <div class="alert alert-danger text-center mb-6"><?= $error ?></div>
                    <?php endif; ?>

                    <form method="POST" action="">
                        <div class="row gap-6">
                            <div class="col-md-6">
                                <div class="role-card rounded-xl p-6 text-center selected" data-role="jobseeker">
                                    <div class="w-20 h-20 mx-auto mb-4 bg-blue-100 rounded-full flex items-center justify-center">
                                        <i class="fa-solid fa-user-graduate text-4xl text-blue-600"></i>
                                    </div>
                                    <h3 class="text-xl font-semibold text-gray-800 mb-2">求职者</h3>
                                    <p class="text-gray-500 text-sm">寻找心仪工作机会</p>
                                    <input type="radio" name="role" value="jobseeker" class="d-none" checked>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="role-card rounded-xl p-6 text-center" data-role="recruiter">
                                    <div class="w-20 h-20 mx-auto mb-4 bg-green-100 rounded-full flex items-center justify-center">
                                        <i class="fa-solid fa-briefcase text-4xl text-green-600"></i>
                                    </div>
                                    <h3 class="text-xl font-semibold text-gray-800 mb-2">招聘者</h3>
                                    <p class="text-gray-500 text-sm">发布岗位招聘人才</p>
                                    <input type="radio" name="role" value="recruiter" class="d-none">
                                </div>
                            </div>
                        </div>

                        <div class="mt-8 text-center">
                            <button type="submit" class="btn btn-primary btn-lg px-8">
                                确认选择
                            </button>
                        </div>
                    </form>

                    <p class="text-center text-gray-400 text-sm mt-6">
                        选择之后仍可更换
                    </p>
                </div>
            </div>
        </div>
    </div>

    <script src="<?= STATIC_URL ?>/js/bootstrap.min.js"></script>
    <script>
        document.querySelectorAll('.role-card').forEach(card => {
            card.addEventListener('click', () => {
                document.querySelectorAll('.role-card').forEach(c => c.classList.remove('selected'));
                card.classList.add('selected');
                card.querySelector('input[type="radio"]').checked = true;
            });
        });
    </script>
</body>
</html>