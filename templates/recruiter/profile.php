<?php
$title = '个人信息';
ob_start();
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">个人信息</h1>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-body">
                <h5 class="card-title">基本信息</h5>
                <form action="<?= BASE_PATH ?>/recruiter/profile.php" method="post" enctype="multipart/form-data">
                    <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                    
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label class="form-label">姓名</label>
                            <input type="text" name="fullname" class="form-control" value="<?= escape($profile['fullname']) ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">手机号</label>
                            <input type="tel" name="phone" class="form-control" value="<?= escape($profile['phone']) ?>" pattern="1[3-9]\d{9}" placeholder="请输入11位手机号">
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label">所属公司</label>
                        <select name="company_id" class="form-control">
                            <option value="">请选择公司</option>
                            <?php foreach ($companies as $company) : ?>
                            <option value="<?= $company['id'] ?>" <?= $profile['company_id'] == $company['id'] ? 'selected' : '' ?>>
                                <?= escape($company['name']) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                        <p class="text-muted mt-1">若公司未在列表中，请先在"公司信息"页面创建</p>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label">头像（JPG/PNG，不超过100KB）</label>
                        <input type="file" name="avatar" class="form-control" accept="image/jpeg,image/png">
                        <?php if ($profile['avatar']) : ?>
                        <img src="<?= BASE_PATH ?>/file.php?file=<?= $profile['avatar'] ?>" class="mt-2 img-thumbnail" width="100">
                        <?php endif; ?>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label">认证状态</label>
                        <span class="badge bg-<?= $profile['auth_status'] == '已认证' ? 'success' : 'warning' ?>">
                            <?= escape($profile['auth_status']) ?>
                        </span>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">保存修改</button>
                </form>
            </div>
        </div>
        
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">招呼语设置</h5>
                <form action="<?= BASE_PATH ?>/recruiter/greeting.php" method="post">
                    <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                    <div class="mb-3">
                        <label class="form-label">招呼语内容</label>
                        <textarea name="greeting" class="form-control" rows="3" placeholder="发起沟通时自动发送的招呼语"><?= escape($profile['greeting']) ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-check-label">
                            <input type="checkbox" name="greeting_enabled" class="form-check-input" <?= $profile['greeting_enabled'] ? 'checked' : '' ?>>
                            启用自动招呼语
                        </label>
                    </div>
                    <button type="submit" class="btn btn-primary">保存设置</button>
                </form>
            </div>
        </div>
        
        <?php include __DIR__ . '/../shared/change_password_form.php'; ?>
    </div>
</div>

<?php
$content = ob_get_clean();
include __DIR__ . '/../layouts/main.php';
?>