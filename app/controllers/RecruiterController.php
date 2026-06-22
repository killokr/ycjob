<?php
// 引入辅助函数库
require_once __DIR__ . '/../helpers/functions.php';
// 引入招聘者资料模型
require_once __DIR__ . '/../models/RecruiterProfile.php';
// 引入公司模型
require_once __DIR__ . '/../models/Company.php';
// 引入岗位模型
require_once __DIR__ . '/../models/Job.php';
// 引入申请模型
require_once __DIR__ . '/../models/Application.php';

/**
 * 招聘者控制器类
 * 处理招聘者相关的所有业务逻辑
 */
class RecruiterController {
    /**
     * 招聘者仪表盘页面
     * 显示招聘者的个人信息、发布的岗位和未读申请数量
     */
    public function dashboard() {
        // 验证当前用户是否为招聘者角色
        require_role('recruiter');
        // 获取当前登录用户信息
        $user = get_logged_in_user();
        
        // 实例化招聘者资料模型（models/RecruiterProfile.php）
        $profileModel = new RecruiterProfile();
        // 调用 getByUserId() 获取招聘者详细资料
        $profile = $profileModel->getByUserId($user['id']);
        
        // 实例化岗位模型（models/Job.php）
        $jobModel = new Job();
        // 调用 getByRecruiter() 获取该招聘者发布的所有岗位
        $jobs = $jobModel->getByRecruiter($user['id']);
        
        // 实例化申请模型（models/Application.php）
        $applicationModel = new Application();
        // 调用 countUnread() 获取未读申请数量
        $unreadApplicationCount = $applicationModel->countUnread($user['id']);
        // 获取简历投递总数
        $applicationCount = $applicationModel->countByRecruiter($user['id']);
        // 获取面试中数量
        $interviewCount = $applicationModel->countInterviewsByRecruiter($user['id']);
        
        // 加载仪表盘模板
        include __DIR__ . '/../../templates/recruiter/dashboard.php';
    }
    
    /**
     * 招聘者个人资料页面
     * 显示招聘者的基本信息和可选择的公司列表
     */
    public function profile() {
        // 验证当前用户是否为招聘者角色
        require_role('recruiter');
        // 获取当前登录用户信息
        $user = get_logged_in_user();
        
        // 实例化招聘者资料模型（models/RecruiterProfile.php）
        $profileModel = new RecruiterProfile();
        // 调用 getByUserId() 获取招聘者详细资料
        $profile = $profileModel->getByUserId($user['id']);
        
        // 实例化公司模型（models/Company.php）
        $companyModel = new Company();
        // 调用 getAll() 获取所有公司列表（用于选择关联公司）
        $companies = $companyModel->getAll();
        
        // 加载个人资料模板
        include __DIR__ . '/../../templates/recruiter/profile.php';
    }
    
    /**
     * 更新招聘者个人资料
     * 处理个人信息、头像上传和公司关联的更新请求
     */
    public function updateProfile() {
        // 验证当前用户是否为招聘者角色
        require_role('recruiter');
        // 获取当前登录用户信息
        $user = get_logged_in_user();
        
        // 验证 CSRF 令牌（防止跨站请求伪造）
        if (!verify_csrf_token($_POST['csrf_token'])) {
            $_SESSION['error'] = '请求无效';
            redirect(BASE_PATH . '/recruiter/profile.php');
        }
        
        // 验证手机号格式（如果填写了手机号）
        $phone = $_POST['phone'] ?? '';
        if (!empty($phone) && !validate_phone($phone)) {
            $_SESSION['error'] = '请输入有效的11位手机号';
            redirect(BASE_PATH . '/recruiter/profile.php');
        }
        
        // 构建更新数据数组
        $data = [
            'fullname' => $_POST['fullname'] ?? '',  // 真实姓名，为空则设为空字符串
            'phone' => $phone          // 联系电话，为空则设为空字符串
        ];
        
        // 处理头像上传
        if (!empty($_FILES['avatar']['name'])) {
            // 调用 upload_avatar() 上传头像（helpers/functions.php）
            $result = upload_avatar($_FILES['avatar']);
            if ($result['success']) {
                // 上传成功，保存文件名
                $data['avatar'] = $result['filename'];
            } else {
                // 上传失败，显示错误信息
                $_SESSION['error'] = $result['message'];
                redirect(BASE_PATH . '/recruiter/profile.php');
            }
        }
        
        // 如果选择了公司，添加公司ID到更新数据
        if (!empty($_POST['company_id'])) {
            $data['company_id'] = $_POST['company_id'];
        }
        
        // 实例化招聘者资料模型（models/RecruiterProfile.php）
        $profileModel = new RecruiterProfile();
        // 调用 update() 更新招聘者资料
        $profileModel->update($user['id'], $data);
        
        // 设置成功消息并重定向
        $_SESSION['success'] = '个人信息更新成功';
        redirect(BASE_PATH . '/recruiter/profile.php');
    }
    
    /**
     * 公司信息页面
     * 显示招聘者关联的公司信息或公司创建表单
     */
    public function company() {
        // 验证当前用户是否为招聘者角色
        require_role('recruiter');
        // 获取当前登录用户信息
        $user = get_logged_in_user();
        
        // 实例化招聘者资料模型（models/RecruiterProfile.php）
        $profileModel = new RecruiterProfile();
        // 调用 getByUserId() 获取招聘者详细资料
        $profile = $profileModel->getByUserId($user['id']);
        
        // 如果招聘者已关联公司，获取公司详细信息
        $company = null;
        if ($profile['company_id']) {
            // 实例化公司模型（models/Company.php）
            $companyModel = new Company();
            // 调用 getById() 获取公司详细信息
            $company = $companyModel->getById($profile['company_id']);
        }
        
        // 加载公司信息模板
        include __DIR__ . '/../../templates/recruiter/company.php';
    }
    
    /**
     * 创建公司信息
     * 处理公司注册信息的提交，创建公司并关联到招聘者
     */
    public function createCompany() {
        // 验证当前用户是否为招聘者角色
        require_role('recruiter');
        // 获取当前登录用户信息
        $user = get_logged_in_user();
        
        // 验证 CSRF 令牌（防止跨站请求伪造）
        if (!verify_csrf_token($_POST['csrf_token'])) {
            $_SESSION['error'] = '请求无效';
            redirect(BASE_PATH . '/recruiter/company.php');
        }
        
        // 构建公司数据数组
        $data = [
            'name' => $_POST['name'],                      // 公司全称（必填）
            'short_name' => $_POST['short_name'] ?? '',    // 公司简称（选填）
            'credit_code' => $_POST['credit_code'],        // 统一社会信用代码（必填）
            'type' => $_POST['type'] ?? '',                // 公司类型（选填）
            'industry' => $_POST['industry'] ?? '',        // 所属行业（选填）
            'register_date' => !empty($_POST['register_date']) ? $_POST['register_date'] : null,  // 注册日期（为空则设为null）
            'capital' => $_POST['capital'] ?? '',          // 注册资本（选填）
            'address' => $_POST['address'] ?? '',          // 公司地址（选填）
            'contact_phone' => $_POST['contact_phone'] ?? '',  // 联系电话（选填）
            'legal_person' => $_POST['legal_person'] ?? '' // 法定代表人（选填）
        ];
        
        // 实例化公司模型（models/Company.php）
        $companyModel = new Company();
        // 调用 create() 创建公司，返回新公司ID
        $companyId = $companyModel->create($data);
        
        // 实例化招聘者资料模型（models/RecruiterProfile.php）
        $profileModel = new RecruiterProfile();
        // 调用 update() 将新创建的公司关联到招聘者
        $profileModel->update($user['id'], ['company_id' => $companyId]);
        
        // 设置成功消息并重定向
        $_SESSION['success'] = '公司信息提交成功，等待审核';
        redirect(BASE_PATH . '/recruiter/company.php');
    }
    
    /**
     * 岗位列表页面
     * 显示招聘者发布的所有岗位，支持按状态筛选
     */
    public function jobs() {
        // 验证当前用户是否为招聘者角色
        require_role('recruiter');
        // 获取当前登录用户信息
        $user = get_logged_in_user();
        
        // 获取筛选状态（默认显示已发布）
        $status = $_GET['status'] ?? '已发布';
        
        // 实例化岗位模型（models/Job.php）
        $jobModel = new Job();
        // 调用 getByRecruiter() 获取该招聘者发布的所有岗位
        $jobs = $jobModel->getByRecruiter($user['id']);
        
        // 加载岗位列表模板
        include __DIR__ . '/../../templates/recruiter/jobs.php';
    }
    
    /**
     * 创建岗位页面
     * 显示岗位发布表单，需先关联公司并通过认证
     */
    public function createJob() {
        // 验证当前用户是否为招聘者角色
        require_role('recruiter');
        // 获取当前登录用户信息
        $user = get_logged_in_user();
        
        // 实例化招聘者资料模型（models/RecruiterProfile.php）
        $profileModel = new RecruiterProfile();
        // 调用 getByUserId() 获取招聘者详细资料
        $profile = $profileModel->getByUserId($user['id']);
        
        // 验证：必须先关联公司
        if (!$profile['company_id']) {
            $_SESSION['error'] = '请先关联公司';
            redirect(BASE_PATH . '/recruiter/company.php');
        }
        
        // 验证：必须通过认证才能发布岗位
        if ($profile['auth_status'] !== '已认证') {
            $_SESSION['error'] = '您的账号尚未通过认证';
            redirect(BASE_PATH . '/recruiter/dashboard.php');
        }
        
        // 加载创建岗位模板
        include __DIR__ . '/../../templates/recruiter/create_job.php';
    }
    
    /**
     * 保存岗位信息
     * 处理岗位发布表单的提交
     */
    public function storeJob() {
        // 验证当前用户是否为招聘者角色
        require_role('recruiter');
        // 获取当前登录用户信息
        $user = get_logged_in_user();
        
        // 验证 CSRF 令牌（防止跨站请求伪造）
        if (!verify_csrf_token($_POST['csrf_token'])) {
            $_SESSION['error'] = '请求无效';
            redirect(BASE_PATH . '/recruiter/jobs');
        }
        
        // 获取招聘者资料（包含公司ID）
        $profileModel = new RecruiterProfile();
        $profile = $profileModel->getByUserId($user['id']);
        
        // 验证是否已绑定公司
        if (empty($profile['company_id'])) {
            $_SESSION['error'] = '请先绑定公司信息';
            redirect(BASE_PATH . '/recruiter/company');
        }
        
        // 薪资校验
        $salaryNegotiable = isset($_POST['salary_negotiable']) ? 1 : 0;
        $salaryMin = $_POST['salary_min'] ?? 0;
        $salaryMax = $_POST['salary_max'] ?? 0;
        
        if (!$salaryNegotiable) {
            if ($salaryMin > $salaryMax) {
                $_SESSION['error'] = '薪资下限不能大于上限';
                redirect(BASE_PATH . '/recruiter/jobs');
            }
            if ($salaryMax > 100000) {
                $_SESSION['error'] = '薪资上限不能超过100000元/月';
                redirect(BASE_PATH . '/recruiter/jobs');
            }
            if ($salaryMin < 0) {
                $_SESSION['error'] = '薪资下限不能为负数';
                redirect(BASE_PATH . '/recruiter/jobs');
            }
        } else {
            $salaryMin = 0;
            $salaryMax = 0;
        }
        
        // 构建岗位数据数组
        $data = [
            'company_id' => $profile['company_id'],    // 从招聘者资料获取公司ID
            'title' => $_POST['title'],                // 岗位标题
            'city' => $_POST['city'],                  // 工作城市
            'description' => $_POST['description'],    // 岗位描述
            'requirements' => $_POST['requirements'],  // 任职要求
            'tags' => $_POST['tags'],                  // 岗位标签
            'target_role' => $_POST['target_role'],    // 目标人群
            'insurance_info' => $_POST['insurance_info'],  // 保险福利
            'salary_min' => $salaryMin,                // 最低工资
            'salary_max' => $salaryMax,                // 最高工资
            'salary_negotiable' => $salaryNegotiable,  // 是否薪资面议
            'recruiter_id' => $user['id']              // 发布者ID
        ];
        
        // 实例化岗位模型（models/Job.php）
        $jobModel = new Job();
        // 调用 create() 创建岗位
        $jobModel->create($data);
        
        // 设置成功消息并重定向
        $_SESSION['success'] = '岗位发布成功';
        redirect(BASE_PATH . '/recruiter/jobs.php');
    }
    
    /**
     * 编辑岗位页面
     * 显示岗位编辑表单
     * @param int $jobId 岗位ID
     */
    public function editJob($jobId) {
        // 验证当前用户是否为招聘者角色
        require_role('recruiter');
        
        // 实例化岗位模型（models/Job.php）
        $jobModel = new Job();
        // 调用 getById() 获取岗位详细信息
        $job = $jobModel->getById($jobId);
        
        // 加载编辑岗位模板
        include __DIR__ . '/../../templates/recruiter/edit_job.php';
    }
    
    /**
     * 更新岗位信息
     * 处理岗位编辑表单的提交
     * @param int $jobId 岗位ID
     */
    public function updateJob($jobId) {
        // 验证当前用户是否为招聘者角色
        require_role('recruiter');
        
        // 验证 CSRF 令牌（防止跨站请求伪造）
        if (!verify_csrf_token($_POST['csrf_token'])) {
            $_SESSION['error'] = '请求无效';
            redirect(BASE_PATH . "/recruiter/job/edit/{$jobId}");
        }
        
        // 薪资校验
        $salaryNegotiable = isset($_POST['salary_negotiable']) ? 1 : 0;
        $salaryMin = $_POST['salary_min'] ?? 0;
        $salaryMax = $_POST['salary_max'] ?? 0;
        
        if (!$salaryNegotiable) {
            if ($salaryMin > $salaryMax) {
                $_SESSION['error'] = '薪资下限不能大于上限';
                redirect(BASE_PATH . "/recruiter/job/edit/{$jobId}");
            }
            if ($salaryMax > 100000) {
                $_SESSION['error'] = '薪资上限不能超过100000元/月';
                redirect(BASE_PATH . "/recruiter/job/edit/{$jobId}");
            }
            if ($salaryMin < 0) {
                $_SESSION['error'] = '薪资下限不能为负数';
                redirect(BASE_PATH . "/recruiter/job/edit/{$jobId}");
            }
        } else {
            $salaryMin = 0;
            $salaryMax = 0;
        }
        
        // 构建更新数据数组
        $data = [
            'title' => $_POST['title'],                // 岗位标题
            'city' => $_POST['city'],                  // 工作城市
            'description' => $_POST['description'],    // 岗位描述
            'requirements' => $_POST['requirements'],  // 任职要求
            'tags' => $_POST['tags'],                  // 岗位标签
            'target_role' => $_POST['target_role'],    // 目标人群
            'insurance_info' => $_POST['insurance_info'],  // 保险福利
            'salary_min' => $salaryMin,                // 最低工资
            'salary_max' => $salaryMax,                // 最高工资
            'salary_negotiable' => $salaryNegotiable   // 是否薪资面议
        ];
        
        // 实例化岗位模型（models/Job.php）
        $jobModel = new Job();
        // 调用 update() 更新岗位信息
        $jobModel->update($jobId, $data);
        
        // 设置成功消息并重定向
        $_SESSION['success'] = '岗位更新成功';
        redirect(BASE_PATH . '/recruiter/jobs.php');
    }
    
    /**
     * 删除岗位
     * 删除指定的岗位
     * @param int $jobId 岗位ID
     */
    public function deleteJob($jobId) {
        // 验证当前用户是否为招聘者角色
        require_role('recruiter');
        
        // 实例化岗位模型（models/Job.php）
        $jobModel = new Job();
        // 调用 delete() 删除岗位
        $jobModel->delete($jobId);
        
        // 设置成功消息并重定向
        $_SESSION['success'] = '岗位删除成功';
        redirect(BASE_PATH . '/recruiter/jobs.php');
    }
    
    /**
     * 简历申请列表页面
     * 显示投递到该招聘者岗位的所有简历申请
     */
    public function applications() {
        // 验证当前用户是否为招聘者角色
        require_role('recruiter');
        // 获取当前登录用户信息
        $user = get_logged_in_user();
        
        // 实例化申请模型（models/Application.php）
        $applicationModel = new Application();
        // 调用 getByRecruiter() 获取该招聘者收到的所有申请
        $applications = $applicationModel->getByRecruiter($user['id']);
        
        // 加载申请列表模板
        include __DIR__ . '/../../templates/recruiter/applications.php';
    }
    
    /**
     * 查看简历申请详情
     * 显示单个简历申请的详细信息，并标记为已读
     * @param int $applicationId 申请ID
     */
    public function viewApplication($applicationId) {
        // 验证当前用户是否为招聘者角色
        require_role('recruiter');
        
        // 实例化申请模型（models/Application.php）
        $applicationModel = new Application();
        // 调用 getById() 获取申请详细信息
        $application = $applicationModel->getById($applicationId);
        // 调用 markAsRead() 标记为已读
        $applicationModel->markAsRead($applicationId);
        
        // 加载申请详情模板
        include __DIR__ . '/../../templates/recruiter/application_detail.php';
    }
    
    /**
     * 更新简历申请状态
     * 处理申请状态的变更（如：待审核、通过、拒绝）
     * @param int $applicationId 申请ID
     */
    public function updateApplicationStatus($applicationId) {
        // 验证当前用户是否为招聘者角色
        require_role('recruiter');
        
        // 获取新状态
        $status = $_POST['status'];
        
        // 实例化申请模型（models/Application.php）
        $applicationModel = new Application();
        // 调用 setStatus() 更新申请状态
        $applicationModel->setStatus($applicationId, $status);
        
        // 设置成功消息并重定向
        $_SESSION['success'] = '状态更新成功';
        redirect(BASE_PATH . '/recruiter/applications.php');
    }
}
?>