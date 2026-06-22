<?php
$title = '发起沟通';
ob_start();
?>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">发起沟通</h4>
                </div>
                <div class="card-body">
                    <?php if ($otherUser): ?>
                    <!-- 对方信息 -->
                    <div class="mb-4 p-4 bg-light rounded">
                        <div class="d-flex align-items-center gap-3">
                            <?php if ($otherProfile['avatar']): ?>
                            <img src="<?= BASE_PATH ?>/file.php?file=<?= urlencode($otherProfile['avatar']) ?>" 
                                 class="rounded-circle" width="60" height="60" alt="头像">
                            <?php else: ?>
                            <div class="rounded-circle bg-secondary d-flex align-items-center justify-content-center text-white fw-bold" 
                                 style="width:60px;height:60px;font-size:24px;">
                                <?= mb_substr($otherProfile['fullname'] ?? $otherUser['username'], 0, 1, 'utf-8') ?>
                            </div>
                            <?php endif; ?>
                            <div>
                                <h5 class="mb-1"><?= escape($otherProfile['fullname'] ?? $otherUser['username']) ?></h5>
                                <p class="text-muted mb-0"><?= $otherUser['role'] === 'jobseeker' ? '求职者' : '招聘者' ?></p>
                            </div>
                        </div>
                    </div>

                    <!-- 发送消息表单 -->
                    <form method="POST" action="<?= BASE_PATH ?>/message/send">
                        <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                        <input type="hidden" name="to_user_id" value="<?= $otherUser['id'] ?>">
                        <div class="mb-3">
                            <label for="content" class="form-label">消息内容</label>
                            <textarea name="content" class="form-control" rows="4" placeholder="输入您想说的话..." required><?= $greeting ?: '' ?></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fa-solid fa-paper-plane me-2"></i> 发送消息
                        </button>
                    </form>
                    <?php else: ?>
                    <div class="text-center py-5">
                        <i class="fa-solid fa-user-slash fa-4x text-muted mb-3"></i>
                        <p class="text-muted">用户不存在或已被删除</p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
include __DIR__ . '/../layouts/main.php';
?>