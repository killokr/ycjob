<?php
$title = '公司信息';
ob_start();
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">公司信息</h1>
</div>

<?php if ($company) : ?>
<div class="card">
    <div class="card-body">
        <div class="row mb-4">
            <div class="col-md-2">
                <?php if ($company['logo']) : ?>
                <img src="<?= BASE_PATH ?>/file.php?file=<?= $company['logo'] ?>" class="img-thumbnail" width="100">
                <?php else : ?>
                <div class="bg-light p-4 text-center">
                    <i class="fa fa-building text-4xl text-muted"></i>
                </div>
                <?php endif; ?>
            </div>
            <div class="col-md-10">
                <h3><?= escape($company['name']) ?></h3>
                <p class="text-muted"><?= escape($company['short_name']) ?></p>
                <span class="badge bg-<?= $company['auth_status'] == '已认证' ? 'success' : 'warning' ?>">
                    <?= escape($company['auth_status']) ?>
                </span>
            </div>
        </div>
        
        <table class="table">
            <tr><th>统一社会信用代码</th><td><?= escape($company['credit_code']) ?></td></tr>
            <tr><th>企业类型</th><td><?= escape($company['type']) ?></td></tr>
            <tr><th>所属行业</th><td><?= escape($company['industry']) ?></td></tr>
            <tr><th>注册日期</th><td><?= escape($company['register_date']) ?></td></tr>
            <tr><th>注册资本</th><td><?= escape($company['capital']) ?></td></tr>
            <tr><th>地址</th><td><?= escape($company['address']) ?></td></tr>
            <tr><th>联系方式</th><td><?= escape($company['contact_phone']) ?></td></tr>
            <tr><th>企业法人</th><td><?= escape($company['legal_person']) ?></td></tr>
            <tr><th>在招岗位</th><td><?= $company['open_job_count'] ?> 个</td></tr>
        </table>
    </div>
</div>
<?php else : ?>
<div class="card">
    <div class="card-body">
        <h3>创建公司信息</h3>
        <p class="text-muted mb-4">请填写公司信息，提交后等待管理员审核</p>
        
        <form action="<?= BASE_PATH ?>/recruiter/company.php" method="post" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
            
            <div class="row mb-4">
                <div class="col-md-6">
                    <label class="form-label">公司名称 *</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">公司简称</label>
                    <input type="text" name="short_name" class="form-control">
                </div>
            </div>
            
            <div class="row mb-4">
                <div class="col-md-6">
                    <label class="form-label">统一社会信用代码 *</label>
                    <input type="text" name="credit_code" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">企业类型</label>
                    <input type="text" name="type" class="form-control">
                </div>
            </div>
            
            <div class="row mb-4">
                <div class="col-md-6">
                    <label class="form-label">所属行业</label>
                    <input type="text" name="industry" class="form-control">
                </div>
                <div class="col-md-6">
                    <label class="form-label">注册日期</label>
                    <input type="date" name="register_date" class="form-control">
                </div>
            </div>
            
            <div class="row mb-4">
                <div class="col-md-6">
                    <label class="form-label">注册资本</label>
                    <input type="text" name="capital" class="form-control">
                </div>
                <div class="col-md-6">
                    <label class="form-label">企业法人</label>
                    <input type="text" name="legal_person" class="form-control">
                </div>
            </div>
            
            <div class="mb-4">
                <label class="form-label">地址</label>
                <input type="text" name="address" class="form-control">
            </div>
            
            <div class="mb-4">
                <label class="form-label">联系方式</label>
                <input type="tel" name="contact_phone" class="form-control">
            </div>
            
            <button type="submit" class="btn btn-primary">提交审核</button>
        </form>
    </div>
</div>
<?php endif; ?>

<?php
$content = ob_get_clean();
include __DIR__ . '/../layouts/main.php';
?>