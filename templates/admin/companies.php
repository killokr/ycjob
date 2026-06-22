<?php
$title = '公司审核';
ob_start();
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">公司审核</h1>
</div>

<div class="card">
    <div class="card-body">
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>公司名称</th>
                    <th>统一社会信用代码</th>
                    <th>状态</th>
                    <th>创建时间</th>
                    <th>操作</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($companies as $company) : ?>
                <tr>
                    <td><?= $company['id'] ?></td>
                    <td><?= escape($company['name']) ?></td>
                    <td><?= escape($company['credit_code']) ?></td>
                    <td>
                        <span class="badge bg-<?= $company['auth_status'] == '已认证' ? 'success' : 'warning' ?>">
                            <?= escape($company['auth_status']) ?>
                        </span>
                    </td>
                    <td><?= escape($company['created_at']) ?></td>
                    <td>
                        <?php if ($company['auth_status'] === '已认证') : ?>
                        <a href="<?= BASE_PATH ?>/admin/company/revoke/<?= $company['id'] ?>" class="btn btn-sm btn-warning" onclick="return confirm('确定要撤回该公司的认证吗？')">撤回认证</a>
                        <?php else : ?>
                        <a href="<?= BASE_PATH ?>/admin/company/verify/<?= $company['id'] ?>" class="btn btn-sm btn-success">通过</a>
                        <a href="<?= BASE_PATH ?>/admin/company/reject/<?= $company['id'] ?>" class="btn btn-sm btn-danger">拒绝</a>
                        <?php endif; ?>
                        <a href="<?= BASE_PATH ?>/admin/company/delete/<?= $company['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('确定要删除该公司记录吗？此操作不可恢复！')">删除</a>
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