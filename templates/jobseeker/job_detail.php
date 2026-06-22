<?php
$title = '岗位详情';
ob_start();
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><?= escape($job['title']) ?></h1>
</div>

<div class="card">
    <div class="card-body">
        <div class="row mb-4">
            <div class="col-md-2">
                <?php if ($job['company_logo']) : ?>
                <img src="<?= BASE_PATH ?>/file.php?file=<?= $job['company_logo'] ?>" class="img-thumbnail" width="100">
                <?php else : ?>
                <div class="bg-light p-4 text-center">
                    <i class="fa fa-building text-4xl text-muted"></i>
                </div>
                <?php endif; ?>
            </div>
            <div class="col-md-10">
                <h3><?= escape($job['company_name']) ?></h3>
                <div class="mt-2">
                    <span class="badge bg-primary me-2"><?= escape($job['city']) ?></span>
                    <span class="badge bg-success me-2"><?= escape($job['target_role']) ?></span>
                    <?php if ($job['salary_negotiable']) : ?>
                        <span class="badge bg-warning">薪资: 面议</span>
                    <?php else : ?>
                        <span class="badge bg-warning">薪资: ¥<?= $job['salary_min'] ?>-<?= $job['salary_max'] ?>/月</span>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <div class="mb-4">
            <h5>岗位描述</h5>
            <p><?= nl2br(escape($job['description'])) ?></p>
        </div>
        
        <div class="mb-4">
            <h5>岗位要求</h5>
            <p><?= nl2br(escape($job['requirements'])) ?></p>
        </div>
        
        <div class="mb-4">
            <h5>福利信息</h5>
            <p><?= escape($job['insurance_info']) ?></p>
        </div>
        
        <div class="mb-4">
            <h5>标签</h5>
            <?php foreach (explode(',', $job['tags']) as $tag) : ?>
            <span class="badge bg-secondary"><?= escape(trim($tag)) ?></span>
            <?php endforeach; ?>
        </div>
        
        <div class="d-flex gap-3">
            <form action="<?= BASE_PATH ?>/jobseeker/apply/<?= $job['id'] ?>" method="post">
                <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                <button type="submit" class="btn btn-primary">
                    <i class="fa fa-file-upload"></i> 投递简历
                </button>
            </form>
            <a href="<?= BASE_PATH ?>/message/start.php?job_id=<?= $job['recruiter_id'] ?>" class="btn btn-success">
                <i class="fa fa-comments"></i> 立即沟通
            </a>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
include __DIR__ . '/../layouts/main.php';
?>