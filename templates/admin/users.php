<?php
$title = '用户管理';
ob_start();
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">用户管理</h1>
</div>

<div class="card">
    <div class="card-body">
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>用户名</th>
                    <th>角色</th>
                    <th>状态</th>
                    <th>创建时间</th>
                    <th>操作</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $user) : ?>
                <tr>
                    <td><?= $user['id'] ?></td>
                    <td><?= escape($user['username']) ?></td>
                    <td>
                        <?php 
                        $roleClass = '';
                        switch ($user['role']) {
                            case 'admin': $roleClass = 'bg-danger'; break;
                            case 'jobseeker': $roleClass = 'bg-primary'; break;
                            case 'recruiter': $roleClass = 'bg-success'; break;
                        }
                        ?>
                        <span class="badge <?= $roleClass ?> text-white">
                            <?= $user['role'] == 'admin' ? '管理员' : ($user['role'] == 'jobseeker' ? '求职者' : '招聘者') ?>
                        </span>
                    </td>
                    <td>
                        <span class="badge bg-<?= $user['status'] ? 'success' : 'danger' ?>">
                            <?= $user['status'] ? '启用' : '禁用' ?>
                        </span>
                    </td>
                    <td><?= escape($user['created_at']) ?></td>
                    <td>
                        <?php if ($user['role'] !== 'admin'): ?>
                        <a href="<?= BASE_PATH ?>/admin/user/promote/<?= $user['id'] ?>" class="btn btn-sm btn-warning" onclick="return confirm('确定要将该用户提升为管理员吗？')">
                            提权
                        </a>
                        <?php endif; ?>
                        <a href="<?= BASE_PATH ?>/admin/user/toggle/<?= $user['id'] ?>" class="btn btn-sm btn-<?= $user['status'] ? 'outline-danger' : 'outline-success' ?>">
                            <?= $user['status'] ? '禁用' : '启用' ?>
                        </a>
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