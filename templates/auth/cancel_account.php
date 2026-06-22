<?php
$title = '注销账号';
ob_start();
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">注销账号</h1>
</div>

<div class="row">
    <div class="col-md-8">
        <?php include dirname(__DIR__) . '/shared/cancel_account_form.php'; ?>
    </div>
</div>

<?php
$content = ob_get_clean();
include dirname(__DIR__) . '/layouts/main.php';
?>
