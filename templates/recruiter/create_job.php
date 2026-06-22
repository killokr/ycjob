<?php
$title = '发布岗位';
ob_start();
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">发布岗位</h1>
</div>

<div class="card">
    <div class="card-body">
        <form action="<?= BASE_PATH ?>/recruiter/job/store" method="post">
            <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
            
            <div class="row mb-4">
                <div class="col-md-6">
                    <label class="form-label">岗位名称 *</label>
                    <input type="text" name="title" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">工作城市</label>
                    <input type="text" name="city" class="form-control">
                </div>
            </div>
            
            <div class="mb-4">
                <label class="form-label">岗位描述</label>
                <textarea name="description" class="form-control" rows="4"></textarea>
            </div>
            
            <div class="mb-4">
                <label class="form-label">岗位要求</label>
                <textarea name="requirements" class="form-control" rows="4"></textarea>
            </div>
            
            <div class="mb-4">
                <label class="form-label">标签（用逗号分隔）</label>
                <input type="text" name="tags" class="form-control" placeholder="例如：经验1年,学历本科">
            </div>
            
            <div class="row mb-4">
                <div class="col-md-4">
                    <label class="form-label">招聘类型</label>
                    <select name="target_role" class="form-control">
                        <option value="在校生">在校生（实习生）</option>
                        <option value="全职">全职</option>
                        <option value="兼职">兼职</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">薪资范围（最低）</label>
                    <input type="number" name="salary_min" class="form-control" min="0" id="salary_min">
                </div>
                <div class="col-md-4">
                    <label class="form-label">薪资范围（最高）</label>
                    <input type="number" name="salary_max" class="form-control" min="0" id="salary_max">
                </div>
            </div>
            
            <div class="mb-4">
                <div class="form-check">
                    <input type="checkbox" name="salary_negotiable" class="form-check-input" id="salary_negotiable" onclick="toggleSalaryInputs()">
                    <label class="form-check-label" for="salary_negotiable">薪资面议</label>
                </div>
            </div>
            
            <div class="mb-4">
                <label class="form-label">社保福利</label>
                <input type="text" name="insurance_info" class="form-control">
            </div>
            
            <button type="submit" class="btn btn-primary">发布岗位</button>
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