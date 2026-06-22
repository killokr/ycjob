<div class="card border-danger">
    <div class="card-body">
        <h5 class="card-title text-danger">
            <i class="fa fa-exclamation-triangle me-2"></i>注销账号
        </h5>
        <p class="text-muted small mb-3">
            账号注销后将无法恢复，7天内可联系管理员撤销申请。
        </p>
        <form id="cancel-form" action="<?= BASE_PATH ?>/auth/do-cancel-account" method="post">
            <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
            <div class="mb-3">
                <label class="form-label">请输入当前密码以确认注销</label>
                <input type="password" name="current_password" class="form-control" required 
                       placeholder="请输入当前密码">
            </div>
            <div class="mb-3">
                <label class="form-label">注销原因（选填）</label>
                <textarea name="reason" class="form-control" rows="2" 
                          placeholder="请说明注销原因..."></textarea>
            </div>
            <div class="alert alert-warning small">
                <strong>注意：</strong>注销前请确保已处理所有业务，包括：
                <ul class="mb-0 mt-2">
                    <li>取消所有正在处理的投递记录</li>
                    <li>关闭所有发布的招聘岗位</li>
                    <li>确认已收到所有重要消息</li>
                </ul>
            </div>
            <button type="submit" class="btn btn-danger">
                确认注销
            </button>
        </form>
    </div>
</div>

<script>
document.getElementById('cancel-form').addEventListener('submit', function(e) {
    e.preventDefault();
    
    if (!confirm('确定要申请注销账号吗？此操作需要管理员审核。')) {
        return;
    }
    
    const form = this;
    const formData = new FormData(form);
    
    fetch(form.action, {
        method: 'POST',
        body: formData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.message);
            form.reset();
            window.location.href = '<?= BASE_PATH ?>/';
        } else {
            alert(data.message);
        }
    })
    .catch(error => {
        alert('提交失败，请重试');
        console.error(error);
    });
});
</script>