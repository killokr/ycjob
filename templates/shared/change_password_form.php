<!-- 修改密码表单（共享模板） -->
<div class="card">
    <div class="card-body">
        <h5 class="card-title">修改密码</h5>
        <form action="<?= BASE_PATH ?>/auth/change-password" method="post">
            <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
            <div class="mb-3">
                <label class="form-label">当前密码</label>
                <input type="password" name="current_password" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">新密码</label>
                <input type="password" name="new_password" class="form-control" required>
                <div class="form-text">密码至少8位，包含大小写字母和数字</div>
            </div>
            <div class="mb-3">
                <label class="form-label">确认新密码</label>
                <input type="password" name="confirm_password" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary">修改密码</button>
        </form>
    </div>
</div>

<!-- 注销账号入口 -->
<div class="card border-danger mt-3">
    <div class="card-body">
        <h5 class="card-title text-danger">
            <i class="fa fa-exclamation-triangle me-2"></i>注销账号
        </h5>
        <p class="text-muted small mb-3">
            账号注销后将无法恢复，7天内可联系管理员撤销申请。
        </p>
        <a href="<?= BASE_PATH ?>/auth/cancel-account" class="btn btn-outline-danger btn-sm">
            申请注销账号
        </a>
    </div>
</div>