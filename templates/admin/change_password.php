<?php
$title = '修改密码';
ob_start();
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">修改密码</h1>
</div>

<div class="row">
    <div class="col-md-6">
        <?php include __DIR__ . '/../shared/change_password_form.php'; ?>
    </div>
</div>

<?php
$content = ob_get_clean();
include __DIR__ . '/../layouts/main.php';
?>
