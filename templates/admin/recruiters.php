<?php
$title = '招聘者审核';
ob_start();
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">招聘者审核</h1>
</div>

<div class="card">
    <div class="card-body">
        <table class="table">
            <thead>
                <tr>
                    <th>用户ID</th>
                    <th>姓名</th>
                    <th>所属公司</th>
                    <th>状态</th>
                    <th>申请时间</th>
                    <th>操作</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($recruiters as $recruiter) : ?>
                <tr>
                    <td><?= $recruiter['user_id'] ?></td>
                    <td><?= escape($recruiter['fullname']) ?></td>
                    <td><?= escape($recruiter['company_name'] ?? '未关联') ?></td>
                    <td>
                        <span class="badge bg-<?= $recruiter['auth_status'] == '已认证' ? 'success' : 'warning' ?>">
                            <?= escape($recruiter['auth_status']) ?>
                        </span>
                    </td>
                    <td><?= escape($recruiter['applied_at']) ?></td>
                    <td>
                        <?php if ($recruiter['auth_status'] === '已认证') : ?>
                        <a href="<?= BASE_PATH ?>/admin/recruiter/revoke/<?= $recruiter['user_id'] ?>" class="btn btn-sm btn-warning" onclick="return confirm('确定要撤回该招聘者的认证吗？')">撤回认证</a>
                        <?php else : ?>
                        <a href="<?= BASE_PATH ?>/admin/recruiter/verify/<?= $recruiter['user_id'] ?>" class="btn btn-sm btn-success">通过</a>
                        <?php endif; ?>
                        <a href="<?= BASE_PATH ?>/admin/recruiter/delete/<?= $recruiter['user_id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('确定要删除该招聘者记录吗？此操作不可恢复！')">删除</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php
$content = ob_get_clean();
include __DIR__ . '/../layouts/main.php';
?>