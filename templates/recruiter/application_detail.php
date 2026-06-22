<?php
$title = '简历详情';
ob_start();
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">简历详情</h1>
</div>

<div class="card">
    <div class="card-body">
        <div class="row mb-4">
            <div class="col-md-6">
                <h5>基本信息</h5>
                <table class="table table-sm">
                    <tr><th>求职者</th><td><?= escape($application['applicant_name']) ?></td></tr>
                    <tr><th>投递岗位</th><td><?= escape($application['job_title']) ?></td></tr>
                    <tr><th>公司</th><td><?= escape($application['company_name']) ?></td></tr>
                    <tr><th>投递时间</th><td><?= escape($application['deliver_time']) ?></td></tr>
                    <tr><th>状态</th><td>
                        <?php 
                        $statusClass = '';
                        switch ($application['status']) {
                            case '已投递': $statusClass = 'bg-secondary'; break;
                            case '已查看': $statusClass = 'bg-info'; break;
                            case '面试中': $statusClass = 'bg-warning text-dark'; break;
                            case '录用': $statusClass = 'bg-success'; break;
                            case '拒绝': $statusClass = 'bg-danger'; break;
                        }
                        ?>
                        <span class="badge <?= $statusClass ?>"><?= escape($application['status']) ?></span>
                    </td></tr>
                </table>
            </div>
            <div class="col-md-6">
                <h5>求职者信息</h5>
                <table class="table table-sm">
                    <tr><th>联系电话</th><td><?= escape($application['applicant_phone']) ?></td></tr>
                    <tr><th>学历</th><td><?= escape($application['applicant_education']) ?></td></tr>
                    <tr><th>工作年限</th><td><?= escape($application['applicant_work_years']) ?> 年</td></tr>
                    <tr><th>求职状态</th><td><?= escape($application['applicant_status']) ?></td></tr>
                </table>
            </div>
        </div>
        
        <div class="mb-4">
            <h5>简历文件</h5>
            <?php if ($application['resume_file']) : ?>
            <a href="<?= BASE_PATH ?>/file.php?file=<?= $application['resume_file'] ?>" class="btn btn-primary" target="_blank">
                <i class="fa fa-file-pdf"></i> 下载简历
            </a>
            <?php else : ?>
            <p class="text-muted">无简历文件</p>
            <?php endif; ?>
        </div>
        
        <div class="mb-4">
            <h5>状态操作</h5>
            <form action="<?= BASE_PATH ?>/recruiter/application/status/<?= $application['id'] ?>" method="post">
                <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                <select name="status" class="form-control w-50">
                    <option value="已查看" <?= $application['status'] == '已查看' ? 'selected' : '' ?>>已查看</option>
                    <option value="面试中" <?= $application['status'] == '面试中' ? 'selected' : '' ?>>面试中</option>
                    <option value="录用" <?= $application['status'] == '录用' ? 'selected' : '' ?>>录用</option>
                    <option value="拒绝" <?= $application['status'] == '拒绝' ? 'selected' : '' ?>>拒绝</option>
                </select>
                <button type="submit" class="btn btn-primary mt-2">更新状态</button>
            </form>
        </div>
        
        <div class="mb-4">
            <h5>沟通操作</h5>
            <a href="<?= BASE_PATH ?>/message/start.php?user_id=<?= $application['jobseeker_id'] ?>" class="btn btn-success">
                <i class="fa fa-comments"></i> 发起沟通
            </a>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
include __DIR__ . '/../layouts/main.php';
?>