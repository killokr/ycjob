<?php
$title = '投递记录';
ob_start();
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">投递记录</h1>
</div>

<div class="card">
    <div class="card-body">
        <?php if (empty($applications)) : ?>
        <div class="text-center py-10">
            <i class="fa fa-inbox text-5xl text-muted"></i>
            <p class="mt-3 text-muted">暂无投递记录</p>
        </div>
        <?php else : ?>
        <table class="table">
            <thead>
                <tr>
                    <th>岗位名称</th>
                    <th>公司名称</th>
                    <th>投递时间</th>
                    <th>状态</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($applications as $app) : ?>
                <tr>
                    <td><?= escape($app['job_title']) ?></td>
                    <td><?= escape($app['company_name']) ?></td>
                    <td><?= escape($app['deliver_time']) ?></td>
                    <td>
                        <?php 
                        $statusClass = '';
                        switch ($app['status']) {
                            case '已投递': $statusClass = 'bg-secondary'; break;
                            case '已查看': $statusClass = 'bg-info'; break;
                            case '面试中': $statusClass = 'bg-warning text-dark'; break;
                            case '录用': $statusClass = 'bg-success'; break;
                            case '拒绝': $statusClass = 'bg-danger'; break;
                        }
                        ?>
                        <span class="badge <?= $statusClass ?>"><?= escape($app['status']) ?></span>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
</div>

<?php
$content = ob_get_clean();
include __DIR__ . '/../layouts/main.php';
?>