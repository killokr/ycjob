<?php
$title = '招聘者仪表盘';
ob_start();
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">仪表盘</h1>
</div>

<?php if ($profile['auth_status'] !== '已认证') : ?>
<div class="alert alert-warning">
    <i class="fa fa-warning"></i> 您的账号尚未通过认证，请先完成 <a href="<?= BASE_PATH ?>/recruiter/company">公司信息</a> 提交审核。
</div>
<?php endif; ?>

<div class="row">
    <div class="col-md-3">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <h5 class="card-title">发布岗位</h5>
                <p class="card-text display-4"><?= count($jobs) ?></p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-success">
            <div class="card-body">
                <h5 class="card-title">简历投递</h5>
                <p class="card-text display-4"><?= $applicationCount ?></p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-warning">
            <div class="card-body">
                <h5 class="card-title">待查看</h5>
                <p class="card-text display-4"><?= $unreadApplicationCount ?></p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-info">
            <div class="card-body">
                <h5 class="card-title">面试安排</h5>
                <p class="card-text display-4"><?= $interviewCount ?></p>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h5>我的岗位</h5>
            </div>
            <div class="card-body">
                <table class="table">
                    <thead>
                        <tr>
                            <th>岗位名称</th>
                            <th>城市</th>
                            <th>薪资</th>
                            <th>状态</th>
                            <th>操作</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($jobs as $job) : ?>
                        <tr>
                            <td><?= escape($job['title']) ?></td>
                            <td><?= escape($job['city']) ?></td>
                            <td>
                                <?php if ($job['salary_negotiable']) : ?>
                                    面议
                                <?php else : ?>
                                    ¥<?= $job['salary_min'] ?>-<?= $job['salary_max'] ?>
                                <?php endif; ?>
                            </td>
                            <td><span class="badge bg-<?= $job['status'] == '已发布' ? 'success' : 'secondary' ?>"><?= escape($job['status']) ?></span></td>
                            <td>
                                <a href="<?= BASE_PATH ?>/recruiter/job/edit/<?= $job['id'] ?>" class="btn btn-sm btn-primary">编辑</a>
                                <a href="<?= BASE_PATH ?>/recruiter/job/delete/<?= $job['id'] ?>" class="btn btn-sm btn-danger">删除</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
include __DIR__ . '/../layouts/main.php';
?>