<?php
$title = '操作日志';
ob_start();
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">操作日志</h1>
</div>

<div class="card">
    <div class="card-body">
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>管理员</th>
                    <th>操作</th>
                    <th>目标类型</th>
                    <th>目标ID</th>
                    <th>描述</th>
                    <th>时间</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($logs as $log) : ?>
                <tr>
                    <td><?= $log['id'] ?></td>
                    <td><?= escape($log['admin_name']) ?></td>
                    <td><?= escape($log['action']) ?></td>
                    <td><?= escape($log['target_type']) ?></td>
                    <td><?= $log['target_id'] ?></td>
                    <td><?= escape($log['description']) ?></td>
                    <td><?= escape($log['created_at']) ?></td>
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