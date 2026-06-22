<?php
$title = '编辑岗位';
ob_start();
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">编辑岗位</h1>
</div>

<div class="card">
    <div class="card-body">
        <form action="<?= BASE_PATH ?>/recruiter/job/update/<?= $job['id'] ?>" method="post">
            <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
            
            <div class="row mb-4">
                <div class="col-md-6">
                    <label class="form-label">岗位名称 *</label>
                    <input type="text" name="title" class="form-control" value="<?= escape($job['title']) ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">工作城市</label>
                    <input type="text" name="city" class="form-control" value="<?= escape($job['city']) ?>">
                </div>
            </div>
            
            <div class="mb-4">
                <label class="form-label">岗位描述</label>
                <textarea name="description" class="form-control" rows="4"><?= escape($job['description']) ?></textarea>
            </div>
            
            <div class="mb-4">
                <label class="form-label">岗位要求</label>
                <textarea name="requirements" class="form-control" rows="4"><?= escape($job['requirements']) ?></textarea>
            </div>
            
            <div class="mb-4">
                <label class="form-label">标签（用逗号分隔）</label>
                <input type="text" name="tags" class="form-control" value="<?= escape($job['tags']) ?>">
            </div>
            
            <div class="row mb-4">
                <div class="col-md-4">
                    <label class="form-label">招聘类型</label>
                    <select name="target_role" class="form-control">
                        <option value="在校生" <?= $job['target_role'] == '在校生' ? 'selected' : '' ?>>在校生（实习生）</option>
                        <option value="全职" <?= $job['target_role'] == '全职' ? 'selected' : '' ?>>全职</option>
                        <option value="兼职" <?= $job['target_role'] == '兼职' ? 'selected' : '' ?>>兼职</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">薪资范围（最低）</label>
                    <input type="number" name="salary_min" class="form-control" value="<?= $job['salary_min'] ?>" id="salary_min" <?= $job['salary_negotiable'] ? 'disabled' : '' ?>>
                </div>
                <div class="col-md-4">
                    <label class="form-label">薪资范围（最高）</label>
                    <input type="number" name="salary_max" class="form-control" value="<?= $job['salary_max'] ?>" id="salary_max" <?= $job['salary_negotiable'] ? 'disabled' : '' ?>>
                </div>
            </div>
            
            <div class="mb-4">
                <div class="form-check">
                    <input type="checkbox" name="salary_negotiable" class="form-check-input" id="salary_negotiable" onclick="toggleSalaryInputs()" <?= $job['salary_negotiable'] ? 'checked' : '' ?>>
                    <label class="form-check-label" for="salary_negotiable">薪资面议</label>
                </div>
            </div>
            
            <div class="mb-4">
                <label class="form-label">社保福利</label>
                <input type="text" name="insurance_info" class="form-control" value="<?= escape($job['insurance_info']) ?>">
            </div>
            
            <button type="submit" class="btn btn-primary">保存修改</button>
        </form>
    </div>
</div>

<script>
function toggleSalaryInputs() {
    var checkbox = document.getElementById('salary_negotiable');
    var salaryMin = document.getElementById('salary_min');
    var salaryMax = document.getElementById('salary_max');
    
    if (checkbox.checked) {
        salaryMin.disabled = true;
        salaryMax.disabled = true;
        salaryMin.value = '';
        salaryMax.value = '';
    } else {
        salaryMin.disabled = false;
        salaryMax.disabled = false;
    }
}
</script>

<?php
$content = ob_get_clean();
include __DIR__ . '/../layouts/main.php';
?>