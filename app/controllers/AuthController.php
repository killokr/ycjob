<?php
// 引入工具函数文件（escape, redirect, is_logged_in 等）
require_once __DIR__ . '/../helpers/functions.php';
// 引入用户模型文件（models/User.php）
require_once __DIR__ . '/../models/User.php';
// 引入求职者资料模型文件（models/JobseekerProfile.php）
require_once __DIR__ . '/../models/JobseekerProfile.php';
// 引入招聘者资料模型文件（models/RecruiterProfile.php）
require_once __DIR__ . '/../models/RecruiterProfile.php';
// 引入账号注销申请模型文件（models/AccountCancellationApplication.php）
require_once __DIR__ . '/../models/AccountCancellationApplication.php';

class AuthController {
    
    /**
     * 显示角色选择页面
     */
    public function showSelectRole() {
        require_login();
        $user = get_logged_in_user();
        
        // 如果用户已有角色，跳转到对应仪表盘
        if (!empty($user['role'])) {
            $this->redirectByRole($user['role']);
        }
        
        $error = '';
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (isset($_POST['role']) && in_array($_POST['role'], ['jobseeker', 'recruiter'])) {
                $userModel = new User();
                $userModel->updateRole($user['id'], $_POST['role']);
                
                // 初始化对应的用户资料
                if ($_POST['role'] === 'jobseeker') {
                    $profileModel = new JobseekerProfile();
                    $profileModel->create($user['id'], [
                        'fullname' => $user['username'],
                        'updated_at' => date('Y-m-d H:i:s')
                    ]);
                } else {
                    $profileModel = new RecruiterProfile();
                    $profileModel->create($user['id'], [
                        'fullname' => $user['username'],
                        'applied_at' => date('Y-m-d H:i:s')
                    ]);
                }
                
                // 更新session中的角色
                $_SESSION['user']['role'] = $_POST['role'];
                
                // 跳转到对应仪表盘
                $this->redirectByRole($_POST['role']);
            } else {
                $error = '请选择一个角色';
            }
        }
        
        include __DIR__ . '/../../templates/auth/select_role.php';
    }
    
    /**
     * 发起角色切换申请
     */
    public function switchRole() {
        require_login();
        $user = get_logged_in_user();
        
        // 管理员不能切换角色
        if ($user['role'] === 'admin') {
            $error = '管理员不能切换角色';
            if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
                jsonResponse(['success' => false, 'message' => $error]);
            }
            $_SESSION['error'] = $error;
            redirect(BASE_PATH . '/');
            return;
        }
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $error = '请求方式错误';
            if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
                jsonResponse(['success' => false, 'message' => $error]);
            }
            $_SESSION['error'] = $error;
            redirect(BASE_PATH . '/');
            return;
        }
        
        $targetRole = trim($_POST['role'] ?? '');
        $allowRoles = ['jobseeker', 'recruiter'];
        
        if (!in_array($targetRole, $allowRoles)) {
            $error = '无效的身份类型';
            if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
                jsonResponse(['success' => false, 'message' => $error]);
            }
            $_SESSION['error'] = $error;
            redirect(BASE_PATH . '/');
            return;
        }
        
        // 检查是否是相同角色
        if ($user['role'] === $targetRole) {
            $error = '当前已是该角色';
            if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
                jsonResponse(['success' => false, 'message' => $error]);
            }
            $_SESSION['error'] = $error;
            redirect(BASE_PATH . '/');
            return;
        }
        
        $roleSwitchModel = new RoleSwitchApplication();
        
        // 检查是否有待处理的申请
        $pending = $roleSwitchModel->getPendingByUser($user['id']);
        if ($pending) {
            $error = '您已有待审核的角色切换申请，请等待管理员处理';
            if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
                jsonResponse(['success' => false, 'message' => $error]);
            }
            $_SESSION['error'] = $error;
            redirect(BASE_PATH . '/');
            return;
        }
        
        // 检查7天限制
        if ($roleSwitchModel->hasRecentApplication($user['id'])) {
            $error = '每7天只能申请一次角色切换，请稍后再试';
            if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
                jsonResponse(['success' => false, 'message' => $error]);
            }
            $_SESSION['error'] = $error;
            redirect(BASE_PATH . '/');
            return;
        }
        
        // 创建申请记录
        $reason = trim($_POST['reason'] ?? '');
        $roleSwitchModel->create($user['id'], $user['role'], $targetRole, $reason);
        
        $_SESSION['success'] = '角色切换申请已提交，请等待管理员审核';
        
        // 兼容AJAX请求
        if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
            jsonResponse(['success' => true, 'message' => '申请已提交，请等待管理员审核']);
        }
        
        redirect(BASE_PATH . '/');
    }
    
    /**
     * 显示登录页面
     * 步骤：1. 检查是否已登录 → 2. 已登录则根据角色重定向 → 3. 未登录则显示登录页面
     */
    public function showLogin() {
        // 步骤1：检查用户是否已登录
        if (is_logged_in()) {
            // 步骤2：获取当前登录用户信息
            $user = get_logged_in_user();
            // 根据用户角色重定向到对应页面
            $this->redirectByRole($user['role']);
        }
        // 步骤3：显示登录页面模板
        include __DIR__ . '/../../templates/auth/login.php';
    }
    
    /**
     * 显示注册页面
     * 步骤：1. 检查是否已登录 → 2. 已登录则根据角色重定向 → 3. 未登录则显示注册页面
     */
    public function showRegister() {
        // 步骤1：检查用户是否已登录
        if (is_logged_in()) {
            // 步骤2：获取当前登录用户信息
            $user = get_logged_in_user();
            // 根据用户角色重定向到对应页面
            $this->redirectByRole($user['role']);
        }
        // 步骤3：显示注册页面模板
        include __DIR__ . '/../../templates/auth/register.php';
    }
    
    /**
     * 处理用户登录
     * 步骤：1. 验证CSRF令牌 → 2. 验证验证码 → 3. 检查账号是否被锁定 → 4. 获取表单数据 → 5. 调用用户模型验证登录 → 6. 成功则设置Session并重定向
     */
    public function login() {
        // 步骤1：验证CSRF令牌，防止跨站请求伪造
        if (!verify_csrf_token($_POST['csrf_token'])) {
            $_SESSION['error'] = '请求无效';
            redirect(BASE_PATH . '/login.php');
        }
        
        // 步骤2：验证验证码
        $captcha = $_POST['captcha'] ?? '';
        if (!Captcha::verify($captcha)) {
            $_SESSION['error'] = '验证码错误，请重新输入';
            redirect(BASE_PATH . '/login.php');
        }
        
        // 步骤3：获取表单提交的数据
        $username = $_POST['username'];       // 用户名
        $password = $_POST['password'];       // 密码
        
        // 步骤4：检查账号是否被锁定（防暴力破解）
        $userModel = new User();
        $lockStatus = $userModel->checkLockout($username);
        
        if ($lockStatus['locked']) {
            $_SESSION['error'] = '账号已锁定，请 ' . ceil($lockStatus['remaining_time'] / 60) . ' 分钟后再试';
            redirect(BASE_PATH . '/login.php');
        }
        
        // 步骤5：实例化用户模型（models/User.php），验证用户名密码
        $user = $userModel->login($username, $password);
        
        if ($user) {
            // 登录成功：重置失败次数
            $userModel->resetFailedLogin($username);
            
            // 步骤6：将用户信息存入Session
            $_SESSION['user'] = $user;
            
            // 如果角色为null，跳转到角色选择页面
            if ($user['role'] === null) {
                redirect(BASE_PATH . '/select_role.php');
            }
            
            // 根据用户角色重定向到对应页面
            $this->redirectByRole($user['role']);
        } else {
            // 登录失败：增加失败次数
            $userModel->incrementFailedLogin($username);
            
            // 随机延迟，防止暴力破解时间分析攻击
            usleep(rand(2000000, 4000000)); // 2-4秒延迟
            
            // 设置错误信息
            $_SESSION['error'] = '用户名或密码错误';
            redirect(BASE_PATH . '/login.php');
        }
    }
    
    /**
     * 处理用户注册
     * 步骤：1. 验证CSRF令牌 → 2. 验证验证码 → 3. 验证表单数据 → 4. 检查用户名是否已存在 → 5. 创建用户记录（role为null）
     */
    public function register() {
        // 步骤1：验证CSRF令牌，防止跨站请求伪造
        if (!verify_csrf_token($_POST['csrf_token'])) {
            $_SESSION['error'] = '请求无效';
            redirect(BASE_PATH . '/register.php');
        }
        
        // 步骤2：验证验证码
        $captcha = $_POST['captcha'] ?? '';
        if (!Captcha::verify($captcha)) {
            $_SESSION['error'] = '验证码错误，请重新输入';
            redirect(BASE_PATH . '/register.php');
        }
        
        // 步骤3：获取表单提交的数据
        $username = $_POST['username'];           // 用户名
        $password = $_POST['password'];           // 密码
        $confirmPassword = $_POST['confirm_password'];  // 确认密码
        
        // 验证两次密码是否一致
        if ($password !== $confirmPassword) {
            $_SESSION['error'] = '两次输入的密码不一致';
            redirect(BASE_PATH . '/register.php');
        }
        
        // 验证密码强度（防弱口令）
        $passwordStrength = validate_password_strength($password);
        if (!$passwordStrength['valid']) {
            $_SESSION['error'] = $passwordStrength['message'];
            redirect(BASE_PATH . '/register.php');
        }
        
        // 步骤4：实例化用户模型（models/User.php），检查用户名是否已存在
        $userModel = new User();
        if ($userModel->exists($username)) {
            $_SESSION['error'] = '用户名已存在';
            redirect(BASE_PATH . '/register.php');
        }
        
        // 步骤5：调用用户模型的注册方法，创建用户记录（role为null）
        $userId = $userModel->register($username, $password, null);
        
        // 注册成功，设置成功信息并重定向到角色选择页面
        $_SESSION['success'] = '注册成功，请选择角色';
        redirect(BASE_PATH . '/select_role.php');
    }
    
    /**
     * 处理用户退出登录
     * 步骤：1. 销毁Session → 2. 重定向到登录页面
     */
    public function logout() {
        // 步骤1：销毁Session，清除所有会话数据
        session_destroy();
        // 步骤2：重定向到登录页面
        redirect(BASE_PATH . '/login.php');
    }
    
    /**
     * 根据用户角色重定向到对应页面
     * @param string $role 用户角色
     */
    private function redirectByRole($role) {
        switch ($role) {
            case 'admin':
                // 管理员角色，重定向到管理员仪表盘
                redirect(BASE_PATH . '/admin/dashboard.php');
                break;
            case 'jobseeker':
                // 求职者角色，重定向到求职者仪表盘
                redirect(BASE_PATH . '/jobseeker/dashboard.php');
                break;
            case 'recruiter':
                // 招聘者角色，重定向到招聘者仪表盘
                redirect(BASE_PATH . '/recruiter/dashboard.php');
                break;
            default:
                // 未知角色或未设置角色，重定向到角色选择页面
                redirect(BASE_PATH . '/select_role.php');
        }
    }
    
    /**
     * 显示修改密码页面（管理员使用）
     */
    public function showChangePassword() {
        require_login();
        require_role('admin');
        
        include __DIR__ . '/../../templates/admin/change_password.php';
    }
    
    /**
     * 处理修改密码请求
     */
    public function changePassword() {
        require_login();
        
        if (!verify_csrf_token($_POST['csrf_token'])) {
            $_SESSION['error'] = '请求无效';
            $this->redirectBack();
        }
        
        $userId = get_logged_in_user()['id'];
        $currentPassword = $_POST['current_password'];
        $newPassword = $_POST['new_password'];
        $confirmPassword = $_POST['confirm_password'];
        
        $userModel = new User();
        
        // 验证当前密码
        if (!$userModel->verifyPassword($userId, $currentPassword)) {
            $_SESSION['error'] = '当前密码不正确';
            $this->redirectBack();
        }
        
        // 验证新密码强度
        $passwordStrength = validate_password_strength($newPassword);
        if (!$passwordStrength['valid']) {
            $_SESSION['error'] = $passwordStrength['message'];
            $this->redirectBack();
        }
        
        // 验证两次输入的新密码一致
        if ($newPassword !== $confirmPassword) {
            $_SESSION['error'] = '两次输入的新密码不一致';
            $this->redirectBack();
        }
        
        // 更新密码
        $userModel->updatePassword($userId, $newPassword);
        
        $_SESSION['success'] = '密码修改成功';
        $this->redirectBack();
    }
    
    /**
     * 重定向回上一页
     */
    private function redirectBack() {
        $referrer = $_SERVER['HTTP_REFERER'] ?? BASE_PATH;
        redirect($referrer);
    }
    
    /**
     * 显示账号注销申请页面
     */
    public function showCancelAccount() {
        require_login();
        $user = get_logged_in_user();
        
        // 管理员不能申请注销
        if ($user['role'] === 'admin') {
            $_SESSION['error'] = '管理员不能申请注销账号';
            redirect(BASE_PATH . '/');
            return;
        }
        
        include __DIR__ . '/../../templates/auth/cancel_account.php';
    }
    
    /**
     * 提交账号注销申请
     */
    public function cancelAccount() {
        require_login();
        $user = get_logged_in_user();
        
        // 管理员不能申请注销
        if ($user['role'] === 'admin') {
            $this->jsonError('管理员不能申请注销账号');
            return;
        }
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->jsonError('请求方式错误');
            return;
        }
        
        // 验证CSRF令牌
        if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
            $this->jsonError('请求无效');
            return;
        }
        
        // 验证原密码
        $userModel = new User();
        $currentPassword = $_POST['current_password'] ?? '';
        
        if (!$userModel->verifyPassword($user['id'], $currentPassword)) {
            $this->jsonError('密码验证失败');
            return;
        }
        
        // 检查是否有待处理的申请
        $cancelModel = new AccountCancellationApplication();
        $pending = $cancelModel->getPendingByUser($user['id']);
        if ($pending) {
            $this->jsonError('您已有待审核的注销申请，请等待处理');
            return;
        }
        
        // 检查7天限制
        if ($cancelModel->hasRecentApplication($user['id'])) {
            $this->jsonError('每7天只能申请一次注销，请稍后再试');
            return;
        }
        
        // 校验业务状态
        $businessCheck = $this->checkBusinessStatus($user);
        if (!$businessCheck['passed']) {
            $this->jsonError($businessCheck['message']);
            return;
        }
        
        // 创建注销申请
        $reason = trim($_POST['reason'] ?? '');
        $businessCheckResult = json_encode($businessCheck, JSON_UNESCAPED_UNICODE);
        
        $cancelModel->create($user['id'], $user['username'], $user['role'], $reason, $businessCheckResult);
        
        // 注销成功后退出登录
        session_destroy();
        
        $this->jsonSuccess('注销申请已提交，请等待管理员审核');
    }
    
    /**
     * 校验业务状态
     * @param array $user 当前用户
     * @return array ['passed' => bool, 'message' => string, 'details' => array]
     */
    private function checkBusinessStatus($user) {
        $issues = [];
        $userId = $user['id'];
        
        if ($user['role'] === 'jobseeker') {
            // 求职者：检查是否有未处理的投递
            $applicationModel = new Application();
            $pendingApplications = $applicationModel->getPendingByUser($userId);
            if (!empty($pendingApplications)) {
                $issues[] = '您有 ' . count($pendingApplications) . ' 条未处理的简历投递';
            }
        } elseif ($user['role'] === 'recruiter') {
            // 招聘者：检查是否有发布的岗位
            $jobModel = new Job();
            $activeJobs = $jobModel->getByRecruiter($userId);
            if (!empty($activeJobs)) {
                $issues[] = '您有 ' . count($activeJobs) . ' 个发布的招聘岗位';
            }
            
            // 检查是否有未处理的简历投递
            $applicationModel = new Application();
            $pendingApps = $applicationModel->getPendingByRecruiter($userId);
            if (!empty($pendingApps)) {
                $issues[] = '您有 ' . count($pendingApps) . ' 条未处理的简历投递';
            }
        }
        
        // 检查是否有未读消息（可选限制）
        // 消息系统暂不纳入限制
        
        if (empty($issues)) {
            return [
                'passed' => true,
                'message' => '业务状态校验通过',
                'details' => []
            ];
        }
        
        return [
            'passed' => false,
            'message' => '请先处理以下业务：' . implode('；', $issues),
            'details' => $issues
        ];
    }
    
    /**
     * 返回JSON成功响应
     */
    private function jsonSuccess($message) {
        if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
            jsonResponse(['success' => true, 'message' => $message]);
        } else {
            $_SESSION['success'] = $message;
            redirect(BASE_PATH . '/');
        }
    }
    
    /**
     * 返回JSON错误响应
     */
    private function jsonError($message) {
        if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
            jsonResponse(['success' => false, 'message' => $message]);
        } else {
            $_SESSION['error'] = $message;
            redirect(BASE_PATH . '/');
        }
    }
}
?>