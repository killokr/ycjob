<?php
$title = '消息中心';
ob_start();
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">消息中心</h1>
</div>

<div class="row">
    <!-- 侧边栏 -->
    <div class="col-md-3">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">会话列表</h5>
                <?php if ($unreadCount > 0): ?>
                <span class="badge bg-danger float-end"><?= $unreadCount ?></span>
                <?php endif; ?>
            </div>
            <div class="card-body p-0">
                <div class="list-group">
                    <?php if (empty($conversations)): ?>
                        <div class="p-4 text-center text-muted">
                            <i class="fa fa-comments fa-3x mb-3"></i>
                            <p>暂无消息</p>
                            <p class="small">
                                <?php if ($user['role'] === 'jobseeker'): ?>
                                投递简历后可以与招聘者沟通
                                <?php else: ?>
                                收到的简历可以进行沟通
                                <?php endif; ?>
                            </p>
                        </div>
                    <?php else: ?>
                        <?php foreach ($conversations as $conv): ?>
                            <?php
                            $otherName = $conv['other_role'] === 'jobseeker' ? ($conv['jobseeker_name'] ?? $conv['other_username']) : ($conv['recruiter_name'] ?? $conv['other_username']);
                            $otherAvatar = $conv['other_role'] === 'jobseeker' ? $conv['jobseeker_avatar'] : $conv['recruiter_avatar'];
                            ?>
                            <div class="list-group-item d-flex align-items-center gap-3 <?php if ($conv['unread_count'] > 0) echo 'bg-light'; ?>">
                                <a href="<?= BASE_PATH ?>/message/chat/<?= $conv['other_user_id'] ?>" 
                                   class="flex-grow-1 d-flex align-items-center gap-3 text-decoration-none">
                                    <?php if ($otherAvatar): ?>
                                    <img src="<?= BASE_PATH ?>/file.php?file=<?= urlencode($otherAvatar) ?>" 
                                         class="rounded-circle" width="50" height="50" alt="头像">
                                    <?php else: ?>
                                    <div class="rounded-circle bg-secondary d-flex align-items-center justify-content-center text-white fw-bold" 
                                         style="width:50px;height:50px;font-size:18px;">
                                        <?= mb_substr($otherName, 0, 1, 'utf-8') ?>
                                    </div>
                                    <?php endif; ?>
                                    <div class="flex-grow-1">
                                        <div class="d-flex justify-content-between">
                                            <span class="fw-medium text-dark"><?= escape($otherName) ?></span>
                                            <?php if ($conv['unread_count'] > 0): ?>
                                                <span class="badge bg-danger"><?= $conv['unread_count'] ?></span>
                                            <?php endif; ?>
                                        </div>
                                        <p class="small text-muted mb-0 text-truncate"><?= escape($conv['last_message']) ?></p>
                                    </div>
                                </a>
                                <!-- 删除按钮 -->
                                <button type="button" class="btn btn-sm btn-outline-danger delete-conversation-btn" 
                                        data-other-id="<?= $conv['other_user_id'] ?>" 
                                        data-other-name="<?= escape($otherName) ?>"
                                        title="删除会话">
                                    <i class="fa fa-trash"></i>
                                </button>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- 聊天区域（空状态） -->
    <div class="col-md-9">
        <div class="card h-100">
            <div class="card-body d-flex align-items-center justify-content-center">
                <div class="text-center">
                    <i class="fa fa-comments fa-6x text-muted mb-4"></i>
                    <h3 class="text-muted">选择一个对话开始聊天</h3>
                    <p class="text-secondary mt-2">点击左侧列表中的对话进行沟通</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- CSRF Token -->
<input type="hidden" id="csrf-token" value="<?= csrf_token() ?>">

<!-- 删除会话脚本 -->
<script>
document.querySelectorAll('.delete-conversation-btn').forEach(btn => {
    btn.addEventListener('click', function(e) {
        e.preventDefault();
        e.stopPropagation();
        
        const otherId = this.dataset.otherId;
        const otherName = this.dataset.otherName;
        const csrfToken = document.getElementById('csrf-token').value;
        
        if (!confirm('确定要删除与 ' + otherName + ' 的会话吗？\n删除后对方仍可发送新消息，会话将自动恢复。')) {
            return;
        }
        
        fetch('<?= BASE_PATH ?>/message/delete/' + otherId, {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Content-Type': 'application/x-www-form-urlencoded'
            },
            body: 'csrf_token=' + encodeURIComponent(csrfToken)
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // 移除会话项
                this.closest('.list-group-item').remove();
                
                // 检查是否还有会话
                const remaining = document.querySelectorAll('.list-group-item');
                if (remaining.length === 0) {
                    document.querySelector('.list-group').innerHTML = `
                        <div class="p-4 text-center text-muted">
                            <i class="fa fa-comments fa-3x mb-3"></i>
                            <p>暂无消息</p>
                        </div>
                    `;
                }
            } else {
                alert(data.message);
            }
        })
        .catch(error => {
            alert('删除失败，请重试');
            console.error(error);
        });
    });
});
</script>

<?php
$content = ob_get_clean();
include __DIR__ . '/../layouts/main.php';
?>