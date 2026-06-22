<?php
$title = '简历投递';
ob_start();
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">简历投递</h1>
</div>

<div class="card">
    <div class="card-body">
        <?php if (empty($applications)) : ?>
        <div class="text-center py-10">
            <i class="fa fa-inbox text-5xl text-muted"></i>
            <p class="mt-3 text-muted">暂无简历投递</p>
        </div>
        <?php else : ?>
        <table class="table">
            <thead>
                <tr>
                    <th>求职者</th>
                    <th>岗位名称</th>
                    <th>公司</th>
                    <th>投递时间</th>
                    <th>状态</th>
                    <th>操作</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($applications as $app) : ?>
                <tr>
                    <td><?= escape($app['applicant_name']) ?></td>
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
                        <?php if (!$app['is_read']) : ?>
                        <span class="badge bg-danger ms-1">未读</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <a href="<?= BASE_PATH ?>/recruiter/application/<?= $app['id'] ?>" class="btn btn-sm btn-primary">查看简历</a>
                        <a href="<?= BASE_PATH ?>/message/start.php?user_id=<?= $app['jobseeker_id'] ?>" class="btn btn-sm btn-success ms-1">发起沟通</a>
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