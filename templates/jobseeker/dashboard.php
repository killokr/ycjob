<?php
$title = '求职者仪表盘';
ob_start();

// 处理投递统计数据
$totalApplications = 0;
$interviewCount = 0;
$pendingCount = 0;
$rejectedCount = 0;

foreach ($appStats as $stat) {
    switch ($stat['status']) {
        case '已投递':
        case '已查看':
            $pendingCount += $stat['count'];
            $totalApplications += $stat['count'];
            break;
        case '面试中':
            $interviewCount += $stat['count'];
            $totalApplications += $stat['count'];
            break;
        case '录用':
            $totalApplications += $stat['count'];
            break;
        case '拒绝':
            $rejectedCount += $stat['count'];
            $totalApplications += $stat['count'];
            break;
    }
}
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">仪表盘</h1>
</div>

<div class="row">
    <div class="col-md-3">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <h5 class="card-title">我的投递</h5>
                <p class="card-text display-4"><?= $totalApplications ?></p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-success">
            <div class="card-body">
                <h5 class="card-title">面试邀请</h5>
                <p class="card-text display-4"><?= $interviewCount ?></p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-warning">
            <div class="card-body">
                <h5 class="card-title">待查看</h5>
                <p class="card-text display-4"><?= $pendingCount ?></p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-info">
            <div class="card-body">
                <h5 class="card-title">已拒绝</h5>
                <p class="card-text display-4"><?= $rejectedCount ?></p>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h5>最新岗位</h5>
            </div>
            <div class="card-body">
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
                                <a href="<?= BASE_PATH ?>/jobseeker/job/<?= $job['id'] ?>" class="btn btn-primary btn-sm mt-2">查看详情</a>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
include __DIR__ . '/../layouts/main.php';
?>