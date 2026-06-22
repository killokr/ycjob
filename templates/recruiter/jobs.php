<?php
$title = '招聘岗位';
ob_start();
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">招聘岗位</h1>
    <a href="<?= BASE_PATH ?>/recruiter/create_job.php" class="btn btn-primary">
        <i class="fa fa-plus"></i> 发布岗位
    </a>
</div>

<div class="card">
    <div class="card-body">
        <table class="table">
            <thead>
                <tr>
                    <th>岗位名称</th>
                    <th>公司</th>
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
                    <td><?= escape($job['company_name']) ?></td>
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

<?php
$content = ob_get_clean();
include __DIR__ . '/../layouts/main.php';
?>