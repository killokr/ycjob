<?php
$title = '消息中心';
ob_start();
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">消息中心</h1>
</div>

<div class="container-fluid">
    <div class="row">
        <!-- 侧边栏 -->
        <div class="col-md-3">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">会话列表</h5>
                </div>
                <div class="card-body p-0">
                    <div class="list-group">
                        <a href="<?= BASE_PATH ?>/message" class="list-group-item list-group-item-action">
                            <i class="fa-solid fa-arrow-left me-2"></i> 返回列表
                        </a>
                        <?php foreach ($conversations as $conv): ?>
                            <?php
                            $otherName = $conv['other_role'] === 'jobseeker' ? ($conv['jobseeker_name'] ?? $conv['other_username']) : ($conv['recruiter_name'] ?? $conv['other_username']);
                            $isActive = $conv['other_user_id'] == $otherUser['id'];
                            ?>
                            <div class="list-group-item d-flex align-items-center gap-2 <?= $isActive ? 'active' : '' ?>">
                                <a href="<?= BASE_PATH ?>/message/chat/<?= $conv['other_user_id'] ?>" 
                                   class="flex-grow-1 text-decoration-none <?= $isActive ? 'text-white' : 'text-dark' ?>">
                                    <?= escape($otherName) ?>
                                    <?php if ($conv['unread_count'] > 0): ?>
                                        <span class="badge bg-danger float-end"><?= $conv['unread_count'] ?></span>
                                    <?php endif; ?>
                                </a>
                                <!-- 删除按钮（不在当前会话上显示） -->
                                <?php if (!$isActive): ?>
                                <button type="button" class="btn btn-sm btn-outline-danger delete-conv-btn" 
                                        data-other-id="<?= $conv['other_user_id'] ?>" 
                                        data-other-name="<?= escape($otherName) ?>"
                                        title="删除会话">
                                    <i class="fa fa-trash"></i>
                                </button>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- 聊天区域 -->
        <div class="col-md-9">
            <div class="card h-100 d-flex flex-column">
                <!-- 聊天头部 -->
                <div class="card-header border-bottom bg-white chat-header">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center gap-3">
                            <?php if ($otherProfile['avatar']): ?>
                            <img src="<?= BASE_PATH ?>/file.php?file=<?= urlencode($otherProfile['avatar']) ?>" 
                                 class="rounded-circle" width="45" height="45" alt="头像">
                            <?php else: ?>
                            <div class="rounded-circle bg-secondary d-flex align-items-center justify-content-center text-white fw-bold" 
                                 style="width:45px;height:45px;font-size:18px;">
                                <?= mb_substr($otherProfile['fullname'] ?? $otherUser['username'], 0, 1, 'utf-8') ?>
                            </div>
                            <?php endif; ?>
                            <div>
                                <h5 class="mb-0"><?= escape($otherProfile['fullname'] ?? $otherUser['username']) ?></h5>
                                <p class="mb-0 small text-muted chat-role">
                                    <?= $otherUser['role'] === 'jobseeker' ? '求职者' : '招聘者' ?>
                                    <?php if ($isLocked == 1): ?>
                                        <span class="badge bg-danger ms-2">会话已锁定</span>
                                    <?php endif; ?>
                                </p>
                            </div>
                        </div>
                        <!-- 删除当前会话按钮 -->
                        <button type="button" class="btn btn-outline-danger btn-sm" id="delete-current-conv-btn" 
                                data-other-id="<?= $otherUser['id'] ?>" 
                                data-other-name="<?= escape($otherProfile['fullname'] ?? $otherUser['username']) ?>"
                                title="删除会话">
                            <i class="fa fa-trash me-1"></i> 删除会话
                        </button>
                    </div>
                </div>

                <!-- 消息列表 -->
                <div class="card-body flex-grow-1 overflow-auto bg-light chat-body" id="message-container">
                    <?php foreach ($messages as $msg): ?>
                        <?php
                        $isSender = $msg['from_user_id'] == $user['id'];
                        $senderName = $msg['sender_role'] === 'jobseeker' ? ($msg['sender_jobseeker_name'] ?? '') : ($msg['sender_recruiter_name'] ?? '');
                        $senderAvatar = $msg['sender_role'] === 'jobseeker' ? $msg['sender_jobseeker_avatar'] : $msg['sender_recruiter_avatar'];
                        ?>
                        <!-- 对方消息 -->
                        <?php if (!$isSender): ?>
                        <div class="mb-4">
                            <div class="d-flex gap-3">
                                <!-- 对方头像在左侧 -->
                                <?php if ($senderAvatar): ?>
                                <img src="<?= BASE_PATH ?>/file.php?file=<?= urlencode($senderAvatar) ?>" 
                                     class="rounded-circle" width="40" height="40" alt="头像">
                                <?php else: ?>
                                <div class="rounded-circle bg-secondary d-flex align-items-center justify-content-center text-white fw-bold" 
                                     style="width:40px;height:40px;font-size:14px;">
                                    <?= mb_substr($senderName, 0, 1, 'utf-8') ?>
                                </div>
                                <?php endif; ?>
                                <div>
                                    <p class="small mb-1 text-muted"><?= escape($senderName) ?></p>
                                    <div class="bg-white border px-4 py-2 rounded-lg rounded-tl-none position-relative chat-bubble">
                                        <?= escape($msg['content']) ?>
                                        <!-- 左侧箭头 -->
                                        <div class="position-absolute" style="left:-8px;top:10px;">
                                            <div class="chat-arrow-border" style="width:0;height:0;border-top:10px solid transparent;border-bottom:10px solid transparent;border-right:8px solid #dee2e6;"></div>
                                            <div class="chat-arrow-bg" style="position:absolute;left:1px;top:-10px;width:0;height:0;border-top:10px solid transparent;border-bottom:10px solid transparent;border-right:8px solid #fff;"></div>
                                        </div>
                                    </div>
                                    <p class="small mt-1 text-muted"><?= $msg['created_at'] ?></p>
                                </div>
                            </div>
                        </div>
                        <?php else: ?>
                        <!-- 己方消息 -->
                        <div class="mb-4">
                            <div class="d-flex gap-3 justify-content-end">
                                <div class="text-right">
                                    <p class="small mb-1 text-muted"><?= escape($profile['fullname'] ?? $user['username']) ?></p>
                                    <div class="bg-primary text-white px-4 py-2 rounded-lg rounded-tr-none position-relative">
                                        <?= escape($msg['content']) ?>
                                        <!-- 右侧箭头 -->
                                        <div class="position-absolute" style="right:-8px;top:10px;">
                                            <div style="width:0;height:0;border-top:10px solid transparent;border-bottom:10px solid transparent;border-left:8px solid #0d6efd;"></div>
                                        </div>
                                    </div>
                                    <p class="small mt-1 text-muted"><?= $msg['created_at'] ?></p>
                                </div>
                                <!-- 己方头像在右侧 -->
                                <?php if ($profile['avatar']): ?>
                                <img src="<?= BASE_PATH ?>/file.php?file=<?= urlencode($profile['avatar']) ?>" 
                                     class="rounded-circle" width="40" height="40" alt="头像">
                                <?php else: ?>
                                <div class="rounded-circle bg-secondary d-flex align-items-center justify-content-center text-white fw-bold" 
                                     style="width:40px;height:40px;font-size:14px;">
                                    <?= mb_substr($profile['fullname'] ?? $user['username'], 0, 1, 'utf-8') ?>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>

                <!-- 输入区域 -->
                <div class="card-footer border-top bg-white chat-footer">
                    <?php if ($isLocked == 1): ?>
                        <!-- 锁定状态下也提供CSRF令牌供删除会话功能使用 -->
                        <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                        <div class="alert alert-warning mb-0">
                            <i class="fa fa-lock me-2"></i> 该会话已被锁定，无法发送新消息
                        </div>
                    <?php else: ?>
                        <form id="message-form" method="POST" action="<?= BASE_PATH ?>/message/send">
                            <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                            <input type="hidden" name="to_user_id" value="<?= $otherUser['id'] ?>">
                            <div class="input-group">
                                <input type="text" name="content" class="form-control" placeholder="输入消息..." required>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fa-solid fa-paper-plane"></i>
                                </button>
                            </div>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // 消息容器滚动到底部
    const container = document.getElementById('message-container');
    if (container) {
        container.scrollTop = container.scrollHeight;
    }

    // 消息发送
    const form = document.getElementById('message-form');
    if (form) {
        form.addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const input = form.querySelector('input[name="content"]');
            const content = input.value.trim();
            
            if (!content) return;

            const response = await fetch('<?= BASE_PATH ?>/message/send', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: new URLSearchParams(new FormData(form))
            });

            const result = await response.json();
            
            if (result.success) {
                input.value = '';
                window.location.reload();
            } else {
                alert(result.message);
            }
        });
    }

    // 删除会话功能
    const csrfTokenInput = document.querySelector('input[name="csrf_token"]');
    const csrfToken = csrfTokenInput ? csrfTokenInput.value : '';
    
    // 删除当前会话按钮
    const deleteCurrentBtn = document.getElementById('delete-current-conv-btn');
    if (deleteCurrentBtn) {
        deleteCurrentBtn.addEventListener('click', function() {
            const otherId = this.dataset.otherId;
            const otherName = this.dataset.otherName;
            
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
                    window.location.href = '<?= BASE_PATH ?>/message';
                } else {
                    alert(data.message);
                }
            })
            .catch(error => {
                alert('删除失败，请重试');
                console.error(error);
            });
        });
    }
    
    // 删除侧边栏其他会话按钮
    document.querySelectorAll('.delete-conv-btn').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            const otherId = this.dataset.otherId;
            const otherName = this.dataset.otherName;
            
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
                    this.closest('.list-group-item').remove();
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
});
</script>

<?php
$content = ob_get_clean();
include __DIR__ . '/../layouts/main.php';
?>
