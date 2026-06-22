<?php
// 引入核心工具函数
require_once __DIR__ . '/../helpers/functions.php';

// 引入 Model 层（数据访问层）
require_once __DIR__ . '/../models/User.php';                  // 用户数据模型
require_once __DIR__ . '/../models/Company.php';               // 公司数据模型
require_once __DIR__ . '/../models/RecruiterProfile.php';      // 招聘者资料模型
require_once __DIR__ . '/../models/JobseekerProfile.php';      // 求职者资料模型
require_once __DIR__ . '/../models/AdminLog.php';              // 管理员操作日志模型
require_once __DIR__ . '/../models/Job.php';                  // 岗位数据模型
require_once __DIR__ . '/../models/Application.php';           // 简历投递模型
require_once __DIR__ . '/../models/RoleSwitchApplication.php'; // 角色切换申请模型
require_once __DIR__ . '/../models/AccountCancellationApplication.php'; // 账号注销申请模型
require_once __DIR__ . '/../models/Message.php';                   // 消息模型

/**
 * 管理员控制器
 * 处理管理员端所有业务逻辑
 */
class AdminController {
    
    /**
     * 仪表盘 - 展示统计数据
     */
    public function dashboard() {
        require_role('admin');           // 权限校验：仅管理员可访问
        $user = get_logged_in_user();    // 获取当前登录管理员信息
        
        // 获取统计数据
        $userModel = new User();
        $userStats = $userModel->getCountByRole();      // 用户按角色统计
        
        $companyModel = new Company();
        $companyStats = $companyModel->getStats();       // 公司统计
        
        $jobModel = new Job();
        $jobCount = count($jobModel->getAll());          // 岗位总数
        
        $applicationModel = new Application();
        $appStats = $applicationModel->getStatsByStatus(); // 投递状态统计
        
        include __DIR__ . '/../../templates/admin/dashboard.php'; // 渲染视图
    }
    
    /**
     * 用户管理列表
     */
    public function users() {
        require_role('admin');
        
        $userModel = new User();
        $users = $userModel->getAllUsers();              // 获取所有用户
        
        include __DIR__ . '/../../templates/admin/users.php';
    }
    
    /**
     * 切换用户状态（启用/禁用）
     */
    public function toggleUserStatus($userId) {
        require_role('admin');
        
        $userModel = new User();
        $user = $userModel->getById($userId);            // 获取用户信息
        
        if ($user) {
            $newStatus = $user['status'] == 1 ? 0 : 1;   // 状态反转
            $userModel->updateStatus($userId, $newStatus);
            
            // 记录操作日志
            $logModel = new AdminLog();
            $logModel->log($_SESSION['user']['id'], 'toggle_user_status', 'user', $userId, '用户状态切换为' . ($newStatus ? '启用' : '禁用'));
        }
        
        $_SESSION['success'] = '操作成功';
        redirect(BASE_PATH . '/admin/users.php');
    }
    
    /**
     * 提权用户为管理员
     */
    public function promoteUser($userId) {
        require_role('admin');
        
        $roleSwitchModel = new RoleSwitchApplication();
        if ($roleSwitchModel->hasPendingApplication($userId)) {
            $_SESSION['error'] = '操作失败：该用户有待处理的角色切换申请，请先处理申请后再提权';
            redirect(BASE_PATH . '/admin/users.php');
            return;
        }
        
        $userModel = new User();
        $user = $userModel->getById($userId);            // 获取用户信息
        
        if ($user && $user['role'] !== 'admin') {
            $userModel->promoteToAdmin($userId);
            
            // 记录操作日志
            $logModel = new AdminLog();
            $logModel->log($_SESSION['user']['id'], 'promote_user', 'user', $userId, '用户提升为管理员');
            
            $_SESSION['success'] = '已将用户提升为管理员';
        } else {
            $_SESSION['error'] = '操作失败，用户不存在或已是管理员';
        }
        
        redirect(BASE_PATH . '/admin/users.php');
    }
    
    /**
     * 公司管理列表
     */
    public function companies() {
        require_role('admin');
        
        $companyModel = new Company();
        $companies = $companyModel->getAll();            // 获取所有公司
        
        include __DIR__ . '/../../templates/admin/companies.php';
    }
    
    /**
     * 审核通过公司认证
     */
    public function verifyCompany($companyId) {
        require_role('admin');
        
        $companyModel = new Company();
        $companyModel->verify($companyId);               // 更新认证状态
        
        $logModel = new AdminLog();
        $logModel->log($_SESSION['user']['id'], 'verify_company', 'company', $companyId, '公司认证通过');
        
        $_SESSION['success'] = '公司认证通过';
        redirect(BASE_PATH . '/admin/companies.php');
    }
    
    /**
     * 拒绝公司认证
     */
    public function rejectCompany($companyId) {
        require_role('admin');
        
        $companyModel = new Company();
        $companyModel->reject($companyId);               // 拒绝认证
        
        $logModel = new AdminLog();
        $logModel->log($_SESSION['user']['id'], 'reject_company', 'company', $companyId, '公司认证拒绝');
        
        $_SESSION['success'] = '已拒绝公司认证';
        redirect(BASE_PATH . '/admin/companies.php');
    }
    
    /**
     * 撤回公司认证（取消已认证状态）
     */
    public function revokeCompany($companyId) {
        require_role('admin');
        
        $companyModel = new Company();
        $companyModel->revoke($companyId);               // 撤回认证
        
        $logModel = new AdminLog();
        $logModel->log($_SESSION['user']['id'], 'revoke_company', 'company', $companyId, '公司认证撤回');
        
        $_SESSION['success'] = '已撤回公司认证';
        redirect(BASE_PATH . '/admin/companies.php');
    }
    
    /**
     * 删除公司记录
     */
    public function deleteCompany($companyId) {
        require_role('admin');
        
        $companyModel = new Company();
        $company = $companyModel->getById($companyId);
        
        if ($company) {
            $companyModel->delete($companyId);
            
            $logModel = new AdminLog();
            $logModel->log($_SESSION['user']['id'], 'delete_company', 'company', $companyId, '删除公司记录：' . $company['name']);
            
            $_SESSION['success'] = '公司记录已删除';
        } else {
            $_SESSION['error'] = '公司记录不存在';
        }
        
        redirect(BASE_PATH . '/admin/companies.php');
    }
    
    /**
     * 招聘者管理列表
     */
    public function recruiters() {
        require_role('admin');
        
        $recruiterModel = new RecruiterProfile();
        $recruiters = $recruiterModel->getAll();         // 获取所有招聘者
        
        include __DIR__ . '/../../templates/admin/recruiters.php';
    }
    
    /**
     * 审核通过招聘者认证
     */
    public function verifyRecruiter($userId) {
        require_role('admin');
        
        $recruiterModel = new RecruiterProfile();
        $recruiterModel->verify($userId);                // 更新认证状态
        
        $logModel = new AdminLog();
        $logModel->log($_SESSION['user']['id'], 'verify_recruiter', 'recruiter', $userId, '招聘者认证通过');
        
        $_SESSION['success'] = '招聘者认证通过';
        redirect(BASE_PATH . '/admin/recruiters.php');
    }
    
    /**
     * 撤回招聘者认证（取消已认证状态）
     */
    public function revokeRecruiter($userId) {
        require_role('admin');
        
        $recruiterModel = new RecruiterProfile();
        $recruiterModel->revoke($userId);                // 撤回认证
        
        $logModel = new AdminLog();
        $logModel->log($_SESSION['user']['id'], 'revoke_recruiter', 'recruiter', $userId, '招聘者认证撤回');
        
        $_SESSION['success'] = '已撤回招聘者认证';
        redirect(BASE_PATH . '/admin/recruiters.php');
    }
    
    /**
     * 删除招聘者记录
     */
    public function deleteRecruiter($userId) {
        require_role('admin');
        
        $recruiterModel = new RecruiterProfile();
        $recruiter = $recruiterModel->getByUserId($userId);
        
        if ($recruiter) {
            $recruiterModel->delete($userId);
            
            $logModel = new AdminLog();
            $logModel->log($_SESSION['user']['id'], 'delete_recruiter', 'recruiter', $userId, '删除招聘者记录：' . $recruiter['fullname']);
            
            $_SESSION['success'] = '招聘者记录已删除';
        } else {
            $_SESSION['error'] = '招聘者记录不存在';
        }
        
        redirect(BASE_PATH . '/admin/recruiters.php');
    }
    
    /**
     * 操作日志列表
     */
    public function logs() {
        require_role('admin');
        
        $logModel = new AdminLog();
        $logs = $logModel->getAll();                     // 获取所有日志
        
        include __DIR__ . '/../../templates/admin/logs.php';
    }
    
    /**
     * 岗位管理列表
     */
    public function jobs() {
        require_role('admin');
        
        $jobModel = new Job();
        $jobs = $jobModel->getAll();                     // 获取所有岗位
        
        include __DIR__ . '/../../templates/admin/jobs.php';
    }
    
    /**
     * 删除岗位
     */
    public function deleteJob($jobId) {
        require_role('admin');
        
        $jobModel = new Job();
        $jobModel->delete($jobId);                       // 删除岗位
        
        $logModel = new AdminLog();
        $logModel->log($_SESSION['user']['id'], 'delete_job', 'job', $jobId, '删除岗位');
        
        $_SESSION['success'] = '岗位已删除';
        redirect(BASE_PATH . '/admin/jobs.php');
    }
    
    /**
     * 角色切换申请列表
     */
    public function roleSwitchApplications() {
        require_role('admin');
        
        $roleSwitchModel = new RoleSwitchApplication();
        $applications = $roleSwitchModel->getAllPending();      // 获取所有待审核申请
        
        include __DIR__ . '/../../templates/admin/role_switch_applications.php';
    }
    
    /**
     * 审核通过角色切换申请
     */
    public function approveRoleSwitch($applicationId) {
        require_role('admin');
        
        $roleSwitchModel = new RoleSwitchApplication();
        $application = $roleSwitchModel->getById($applicationId);
        
        if (!$application || $application['status'] !== 'pending') {
            $_SESSION['error'] = '申请不存在或已处理';
            redirect(BASE_PATH . '/admin/role-switch-applications');
            return;
        }
        
        $userId = $application['user_id'];
        $currentRole = $application['current_role'];
        $targetRole = $application['target_role'];
        $adminId = $_SESSION['user']['id'];
        
        // 开始事务处理
        $db = Database::getInstance();
        
        try {
            // 审核通过
            $roleSwitchModel->approve($applicationId, $adminId, '审核通过');
            
            // 删除原角色表数据
            if ($currentRole === 'jobseeker') {
                $jobseekerModel = new JobseekerProfile();
                $jobseekerModel->delete($userId);
            } else {
                $recruiterModel = new RecruiterProfile();
                $recruiterModel->delete($userId);
            }
            
            // 创建新角色表数据
            if ($targetRole === 'jobseeker') {
                $jobseekerModel = new JobseekerProfile();
                $jobseekerModel->createEmpty($userId);
            } else {
                $recruiterModel = new RecruiterProfile();
                $recruiterModel->createEmpty($userId);
            }
            
            // 更新用户主表角色
            $userModel = new User();
            $userModel->updateRole($userId, $targetRole);
            
            // 锁定该用户的所有会话（角色切换后，原有会话失效）
            $messageModel = new Message();
            $messageModel->lockConversationsByUser($userId);
            
            // 记录日志
            $logModel = new AdminLog();
            $logModel->log($adminId, 'approve_role_switch', 'user', $userId, 
                "角色切换审核通过：{$currentRole} -> {$targetRole}");
            
            $_SESSION['success'] = '角色切换审核通过，用户角色已更新';
            
        } catch (Exception $e) {
            $_SESSION['error'] = '审核失败：' . $e->getMessage();
        }
        
        redirect(BASE_PATH . '/admin/role-switch-applications');
    }
    
    /**
     * 审核拒绝角色切换申请
     */
    public function rejectRoleSwitch($applicationId) {
        require_role('admin');
        
        $roleSwitchModel = new RoleSwitchApplication();
        $application = $roleSwitchModel->getById($applicationId);
        
        if (!$application || $application['status'] !== 'pending') {
            $_SESSION['error'] = '申请不存在或已处理';
            redirect(BASE_PATH . '/admin/role-switch-applications');
            return;
        }
        
        $userId = $application['user_id'];
        $currentRole = $application['current_role'];
        $targetRole = $application['target_role'];
        $adminId = $_SESSION['user']['id'];
        $remark = trim($_POST['remark'] ?? '');
        
        // 审核拒绝
        $roleSwitchModel->reject($applicationId, $adminId, $remark);
        
        // 记录日志
        $logModel = new AdminLog();
        $logModel->log($adminId, 'reject_role_switch', 'user', $userId, 
            "角色切换审核拒绝：{$currentRole} -> {$targetRole}");
        
        $_SESSION['success'] = '已拒绝角色切换申请';
        
        redirect(BASE_PATH . '/admin/role-switch-applications');
    }
    
    /**
     * 账号注销申请列表
     */
    public function accountCancellationApplications() {
        require_role('admin');
        
        $cancelModel = new AccountCancellationApplication();
        $applications = $cancelModel->getAllPending();
        
        include __DIR__ . '/../../templates/admin/account_cancellation_applications.php';
    }
    
    /**
     * 审核通过账号注销申请
     */
    public function approveAccountCancellation($applicationId) {
        require_role('admin');
        
        $cancelModel = new AccountCancellationApplication();
        $application = $cancelModel->getById($applicationId);
        
        if (!$application || $application['status'] !== 'pending') {
            $_SESSION['error'] = '申请不存在或已处理';
            redirect(BASE_PATH . '/admin/account-cancellation-applications');
            return;
        }
        
        $userId = $application['user_id'];
        $adminId = $_SESSION['user']['id'];
        $remark = trim($_POST['remark'] ?? '');
        
        try {
            // 审核通过
            $cancelModel->approve($applicationId, $adminId, $remark ?: '审核通过');
            
            // 执行账号注销（软删除用户）
            $userModel = new User();
            $userModel->softDelete($userId);
            
            // 删除用户角色资料
            if ($application['role'] === 'jobseeker') {
                $jobseekerModel = new JobseekerProfile();
                $jobseekerModel->delete($userId);
            } else {
                $recruiterModel = new RecruiterProfile();
                $recruiterModel->delete($userId);
            }
            
            // 锁定该用户的所有会话（账号注销后，会话失效）
            $messageModel = new Message();
            $messageModel->lockConversationsByUser($userId);
            
            // 标记为已执行
            $cancelModel->markExecuted($applicationId);
            
            // 记录日志
            $logModel = new AdminLog();
            $logModel->log($adminId, 'approve_account_cancellation', 'user', $userId, 
                "账号注销审核通过，用户已被软删除");
            
            $_SESSION['success'] = '账号注销审核通过，用户已注销';
            
        } catch (Exception $e) {
            $_SESSION['error'] = '审核失败：' . $e->getMessage();
        }
        
        redirect(BASE_PATH . '/admin/account-cancellation-applications');
    }
    
    /**
     * 审核拒绝账号注销申请
     */
    public function rejectAccountCancellation($applicationId) {
        require_role('admin');
        
        $cancelModel = new AccountCancellationApplication();
        $application = $cancelModel->getById($applicationId);
        
        if (!$application || $application['status'] !== 'pending') {
            $_SESSION['error'] = '申请不存在或已处理';
            redirect(BASE_PATH . '/admin/account-cancellation-applications');
            return;
        }
        
        $userId = $application['user_id'];
        $adminId = $_SESSION['user']['id'];
        $remark = trim($_POST['remark'] ?? '');
        
        // 审核拒绝
        $cancelModel->reject($applicationId, $adminId, $remark);
        
        // 记录日志
        $logModel = new AdminLog();
        $logModel->log($adminId, 'reject_account_cancellation', 'user', $userId, '账号注销审核拒绝');
        
        $_SESSION['success'] = '已拒绝账号注销申请';
        
        redirect(BASE_PATH . '/admin/account-cancellation-applications');
    }
}
?>