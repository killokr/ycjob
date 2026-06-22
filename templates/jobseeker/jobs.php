<?php
$title = '搜索岗位';
ob_start();
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">岗位搜索</h1>
</div>

<form method="get" class="mb-4">
    <div class="row">
        <div class="col-md-4">
            <input type="text" name="keyword" class="form-control" placeholder="搜索岗位名称" value="<?= escape($keyword) ?>">
        </div>
        <div class="col-md-3">
            <input type="text" name="city" class="form-control" placeholder="工作城市" value="<?= escape($city) ?>">
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-primary">搜索</button>
        </div>
    </div>
</form>

<div class="row row-cols-1 row-cols-md-4 g-4">
    <?php foreach ($jobs as $job) : ?>
    <div class="col">
        <div class="card h-100">
            <div class="card-body">
                <h6 class="card-title"><?= escape($job['title']) ?></h6>
                <p class="card-text text-muted text-sm"><?= escape($job['company_name']) ?></p>
                <p class="card-text text-primary font-weight-bold">
                    <?php if ($job['salary_negotiable']) : ?>
                        薪资面议
                    <?php else : ?>
                        ¥<?= $job['salary_min'] ?>-<?= $job['salary_max'] ?>/月
                    <?php endif; ?>
                </p>
                <span class="badge bg-secondary"><?= escape($job['city']) ?></span>
                <span class="badge bg-info"><?= escape($job['target_role']) ?></span>
                <a href="<?= BASE_PATH ?>/jobseeker/job/<?= $job['id'] ?>" class="btn btn-primary btn-sm mt-2">查看详情</a>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<?php
$content = ob_get_clean();
include __DIR__ . '/../layouts/main.php';
?>