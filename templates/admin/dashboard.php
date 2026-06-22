<?php
$title = '管理员仪表盘';
ob_start();

// 处理用户角色统计数据
$jobseekerCount = 0;
$recruiterCount = 0;
$adminCount = 0;
foreach ($userStats as $stat) {
    switch ($stat['role']) {
        case 'jobseeker': $jobseekerCount = $stat['count']; break;
        case 'recruiter': $recruiterCount = $stat['count']; break;
        case 'admin': $adminCount = $stat['count']; break;
    }
}
$totalUsers = $jobseekerCount + $recruiterCount + $adminCount;

// 处理公司认证状态统计
$verifiedCount = 0;
$unverifiedCount = 0;
foreach ($companyStats as $stat) {
    if ($stat['auth_status'] == '已认证') {
        $verifiedCount = $stat['count'];
    } else {
        $unverifiedCount = $stat['count'];
    }
}
$totalCompanies = $verifiedCount + $unverifiedCount;

// 处理投递统计
$totalApplications = 0;
foreach ($appStats as $stat) {
    $totalApplications += $stat['count'];
}
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">仪表盘</h1>
</div>

<div class="row">
    <div class="col-md-3">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <h5 class="card-title">总用户数</h5>
                <p class="card-text display-4"><?= $totalUsers ?></p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-success">
            <div class="card-body">
                <h5 class="card-title">公司数</h5>
                <p class="card-text display-4"><?= $totalCompanies ?></p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-warning">
            <div class="card-body">
                <h5 class="card-title">岗位数</h5>
                <p class="card-text display-4"><?= $jobCount ?></p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-info">
            <div class="card-body">
                <h5 class="card-title">投递数</h5>
                <p class="card-text display-4"><?= $totalApplications ?></p>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5>用户角色分布</h5>
            </div>
            <div class="card-body">
                <canvas id="roleChart" width="400" height="200"></canvas>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5>公司认证状态</h5>
            </div>
            <div class="card-body">
                <canvas id="companyChart" width="400" height="200"></canvas>
            </div>
        </div>
    </div>
</div>

<script>
var roleCtx = document.getElementById('roleChart').getContext('2d');
var roleChart = new Chart(roleCtx, {
    type: 'pie',
    data: {
        labels: ['求职者', '招聘者', '管理员'],
        datasets: [{
            data: [<?= $jobseekerCount ?>, <?= $recruiterCount ?>, <?= $adminCount ?>],
            backgroundColor: ['#667eea', '#764ba2', '#f093fb']
        }]
    }
});

var companyCtx = document.getElementById('companyChart').getContext('2d');
var companyChart = new Chart(companyCtx, {
    type: 'pie',
    data: {
        labels: ['已认证', '未认证'],
        datasets: [{
            data: [<?= $verifiedCount ?>, <?= $unverifiedCount ?>],
            backgroundColor: ['#10b981', '#f59e0b']
        }]
    }
});
</script>

<?php
$content = ob_get_clean();
include __DIR__ . '/../layouts/main.php';
?>