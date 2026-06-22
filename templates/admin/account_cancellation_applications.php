<?php
$title = '账号注销审核';
ob_start();
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">账号注销审核</h1>
</div>

<?php if (empty($applications)) : ?>
<div class="alert alert-info">暂无待审核的账号注销申请</div>
<?php else : ?>
<div class="table-responsive">
    <table class="table table-striped table-hover">
        <thead>
            <tr>
                <th>ID</th>
                <th>用户</th>
                <th>角色</th>
                <th>注销原因</th>
                <th>申请时间</th>
                <th>操作</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($applications as $app) : ?>
            <tr>
                <td><?= $app['id'] ?></td>
                <td>
                    <strong><?= escape($app['username']) ?></strong>
                    <br><small class="text-muted">ID: <?= $app['user_id'] ?></small>
                </td>
                <td>
                    <span class="badge bg-<?= $app['role'] === 'jobseeker' ? 'primary' : 'success' ?>">
                        <?= $app['role'] === 'jobseeker' ? '求职者' : '招聘者' ?>
                    </span>
                </td>
                <td><?= empty($app['reason']) ? '-' : escape($app['reason']) ?></td>
                <td><?= $app['created_at'] ?></td>
                <td>
                    <button class="btn btn-sm btn-success me-1" data-bs-toggle="modal" 
                            data-bs-target="#approveModal<?= $app['id'] ?>">
                        通过
                    </button>
                    <button class="btn btn-sm btn-danger" data-bs-toggle="modal" 
                            data-bs-target="#rejectModal<?= $app['id'] ?>">
                        拒绝
                    </button>
                </td>
            </tr>
            
            <!-- 通过弹窗 -->
            <div class="modal fade" id="approveModal<?= $app['id'] ?>" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title text-success">确认通过注销申请</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <p>确认通过用户 <strong><?= escape($app['username']) ?></strong> 的账号注销申请？</p>
                            <div class="alert alert-danger">
                                <strong>警告：</strong>此操作将：
                                <ul class="mb-0 mt-2">
                                    <li>永久软删除该用户账号</li>
                                    <li>删除该用户的所有角色资料</li>
                                    <li>该用户将无法再次登录</li>
                                </ul>
                            </div>
                            <div class="mt-3">
                                <label class="form-label">备注（选填）</label>
                                <textarea class="form-control" name="remark" rows="2"></textarea>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">取消</button>
                            <a href="<?= BASE_PATH ?>/admin/account-cancellation/approve/<?= $app['id'] ?>" class="btn btn-success">确认通过</a>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- 拒绝弹窗 -->
            <div class="modal fade" id="rejectModal<?= $app['id'] ?>" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">拒绝注销申请</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <form method="POST" action="<?= BASE_PATH ?>/admin/account-cancellation/reject/<?= $app['id'] ?>">
                            <div class="modal-body">
                                <p>拒绝用户 <strong><?= escape($app['username']) ?></strong> 的账号注销申请？</p>
                                <div class="mt-3">
                                    <label class="form-label">拒绝理由</label>
                                    <textarea class="form-control" name="remark" rows="3" placeholder="请说明拒绝原因..."></textarea>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">取消</button>
                                <button type="submit" class="btn btn-danger">确认拒绝</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php endif; ?>

<?php
$content = ob_get_clean();
include __DIR__ . '/../layouts/main.php';
?>
