<?php
$title = '个人信息';
ob_start();
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">个人信息</h1>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-body">
                <h5 class="card-title">基本信息</h5>
                <form action="<?= BASE_PATH ?>/jobseeker/profile.php" method="post" enctype="multipart/form-data">
                    <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                    
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label class="form-label">姓名</label>
                            <input type="text" name="fullname" class="form-control" value="<?= escape($profile['fullname']) ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">手机号</label>
                            <input type="tel" name="phone" class="form-control" value="<?= escape($profile['phone']) ?>" pattern="1[3-9]\d{9}" placeholder="请输入11位手机号">
                        </div>
                    </div>
                    
                    <div class="row mb-4">
                        <div class="col-md-4">
                            <label class="form-label">学历</label>
                            <select name="education" class="form-control">
                                <option value="">请选择学历</option>
                                <option value="高中" <?= $profile['education'] == '高中' ? 'selected' : '' ?>>高中</option>
                                <option value="专科" <?= $profile['education'] == '专科' ? 'selected' : '' ?>>专科</option>
                                <option value="本科" <?= $profile['education'] == '本科' ? 'selected' : '' ?>>本科</option>
                                <option value="硕士" <?= $profile['education'] == '硕士' ? 'selected' : '' ?>>硕士</option>
                                <option value="博士" <?= $profile['education'] == '博士' ? 'selected' : '' ?>>博士</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">工作年限</label>
                            <input type="number" name="work_years" class="form-control" value="<?= $profile['work_years'] ?>" min="0">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">当前状态</label>
                            <select name="current_status" class="form-control">
                                <option value="">请选择状态</option>
                                <option value="在校生" <?= $profile['current_status'] == '在校生' ? 'selected' : '' ?>>在校生</option>
                                <option value="求职中" <?= $profile['current_status'] == '求职中' ? 'selected' : '' ?>>求职中</option>
                                <option value="在职" <?= $profile['current_status'] == '在职' ? 'selected' : '' ?>>在职</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="row mb-4">
                        <div class="col-md-4">
                            <label class="form-label">意向岗位</label>
                            <input type="text" name="intended_job" class="form-control" value="<?= escape($profile['intended_job']) ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">意向城市</label>
                            <input type="text" name="intended_city" class="form-control" value="<?= escape($profile['intended_city']) ?>">
                        </div>
                    </div>
                    
                    <div class="row mb-4">
                        <div class="col-md-4">
                            <label class="form-label">期望薪资（最低）</label>
                            <input type="number" name="salary_min" class="form-control" value="<?= $profile['salary_min'] ?>" min="0">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">期望薪资（最高）</label>
                            <input type="number" name="salary_max" class="form-control" value="<?= $profile['salary_max'] ?>" min="0">
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label">个人简介</label>
                        <textarea name="bio" class="form-control" rows="4"><?= escape($profile['bio']) ?></textarea>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label">头像（JPG/PNG，不超过100KB）</label>
                        <input type="file" name="avatar" class="form-control" accept="image/jpeg,image/png">
                        <?php if ($profile['avatar']) : ?>
                        <img src="<?= BASE_PATH ?>/file.php?file=<?= $profile['avatar'] ?>" class="mt-2 img-thumbnail" width="100">
                        <?php endif; ?>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label">简历（PDF/DOC/DOCX，不超过5MB）</label>
                        <input type="file" name="resume" class="form-control" accept=".pdf,.doc,.docx">
                        <?php if ($profile['resume_file']) : ?>
                        <p class="mt-2">已上传: <a href="<?= BASE_PATH ?>/file.php?file=<?= $profile['resume_file'] ?>"><?= $profile['resume_file'] ?></a></p>
                        <?php endif; ?>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">保存修改</button>
                </form>
            </div>
        </div>
        
        <div class="card mb-4">
            <div class="card-body">
                <h5 class="card-title">招呼语设置</h5>
                <form action="<?= BASE_PATH ?>/jobseeker/greeting.php" method="post">
                    <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                    <div class="mb-3">
                        <label class="form-label">招呼语内容</label>
                        <textarea name="greeting" class="form-control" rows="3" placeholder="发起沟通时自动发送的招呼语"><?= escape($profile['greeting']) ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-check-label">
                            <input type="checkbox" name="greeting_enabled" class="form-check-input" <?= $profile['greeting_enabled'] ? 'checked' : '' ?>>
                            启用自动招呼语
                        </label>
                    </div>
                    <button type="submit" class="btn btn-primary">保存设置</button>
                </form>
            </div>
        </div>
        
        <div class="card mb-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="card-title">工作经验</h5>
                    <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addWorkModal">添加工作经验</button>
                </div>
                <?php if (empty($workExperiences)) : ?>
                <p class="text-muted">暂无工作经验</p>
                <?php else : ?>
                <div class="list-group">
                    <?php foreach ($workExperiences as $exp) : ?>
                    <div class="list-group-item">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h6><?= escape($exp['company_name']) ?></h6>
                                <p class="text-sm"><?= escape($exp['position']) ?> · <?= $exp['start_date'] ?> - <?= $exp['end_date'] ?: '至今' ?></p>
                                <?php if ($exp['description']) : ?>
                                <p class="text-sm text-muted"><?= escape($exp['description']) ?></p>
                                <?php endif; ?>
                            </div>
                            <div>
                                <button type="button" class="btn btn-sm btn-secondary edit-work-btn" data-id="<?= $exp['id'] ?>">编辑</button>
                                <button type="button" class="btn btn-sm btn-danger delete-work-btn" data-id="<?= $exp['id'] ?>">删除</button>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
        
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="card-title">教育经历</h5>
                    <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addEducationModal">添加教育经历</button>
                </div>
                <?php if (empty($educationExperiences)) : ?>
                <p class="text-muted">暂无教育经历</p>
                <?php else : ?>
                <div class="list-group">
                    <?php foreach ($educationExperiences as $exp) : ?>
                    <div class="list-group-item">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h6><?= escape($exp['school_name']) ?></h6>
                                <p class="text-sm"><?= escape($exp['degree']) ?> · <?= escape($exp['major']) ?> · <?= $exp['start_date'] ?> - <?= $exp['end_date'] ?: '至今' ?></p>
                                <?php if ($exp['description']) : ?>
                                <p class="text-sm text-muted"><?= escape($exp['description']) ?></p>
                                <?php endif; ?>
                            </div>
                            <div>
                                <button type="button" class="btn btn-sm btn-secondary edit-edu-btn" data-id="<?= $exp['id'] ?>">编辑</button>
                                <button type="button" class="btn btn-sm btn-danger delete-edu-btn" data-id="<?= $exp['id'] ?>">删除</button>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
        
        <?php include __DIR__ . '/../shared/change_password_form.php'; ?>
    </div>
</div>

<!-- 添加工作经验模态框 -->
<div class="modal fade" id="addWorkModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">添加工作经验</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="addWorkForm" action="<?= BASE_PATH ?>/jobseeker/work_experience.php" method="post">
                <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                <input type="hidden" name="id" id="workId">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">公司名称</label>
                        <input type="text" name="company_name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">职位</label>
                        <input type="text" name="position" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">开始时间</label>
                        <input type="date" name="start_date" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">结束时间</label>
                        <input type="date" name="end_date" class="form-control">
                        <div class="form-check mt-2">
                            <input type="checkbox" name="is_current" class="form-check-input">
                            <label class="form-check-label">至今</label>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">工作描述</label>
                        <textarea name="description" class="form-control" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">取消</button>
                    <button type="submit" class="btn btn-primary">保存</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- 添加教育经历模态框 -->
<div class="modal fade" id="addEducationModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">添加教育经历</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="addEducationForm" action="<?= BASE_PATH ?>/jobseeker/education_experience.php" method="post">
                <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                <input type="hidden" name="id" id="eduId">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">学校名称</label>
                        <input type="text" name="school_name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">学历</label>
                        <select name="degree" class="form-control" required>
                            <option value="高中">高中</option>
                            <option value="专科">专科</option>
                            <option value="本科">本科</option>
                            <option value="硕士">硕士</option>
                            <option value="博士">博士</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">专业</label>
                        <input type="text" name="major" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">开始时间</label>
                        <input type="date" name="start_date" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">结束时间</label>
                        <input type="date" name="end_date" class="form-control">
                        <div class="form-check mt-2">
                            <input type="checkbox" name="is_current" class="form-check-input">
                            <label class="form-check-label">至今</label>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">描述</label>
                        <textarea name="description" class="form-control" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">取消</button>
                    <button type="submit" class="btn btn-primary">保存</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // 删除工作经验
    document.querySelectorAll('.delete-work-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.dataset.id;
            if (confirm('确定删除这条工作经验？')) {
                fetch('<?= BASE_PATH ?>/jobseeker/work_experience.php?id=' + id, {
                    method: 'DELETE',
                    headers: { 'X-CSRF-Token': '<?= csrf_token() ?>' }
                }).then(() => location.reload());
            }
        });
    });
    
    // 删除教育经历
    document.querySelectorAll('.delete-edu-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.dataset.id;
            if (confirm('确定删除这条教育经历？')) {
                fetch('<?= BASE_PATH ?>/jobseeker/education_experience.php?id=' + id, {
                    method: 'DELETE',
                    headers: { 'X-CSRF-Token': '<?= csrf_token() ?>' }
                }).then(() => location.reload());
            }
        });
    });
});
</script>

<?php
$content = ob_get_clean();
include __DIR__ . '/../layouts/main.php';
?>