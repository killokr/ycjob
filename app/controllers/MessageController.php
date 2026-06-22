<?php
class MessageController {
    private $messageModel;
    private $userModel;
    private $jobseekerProfileModel;
    private $recruiterProfileModel;

    public function __construct() {
        $this->messageModel = new Message();
        $this->userModel = new User();
        $this->jobseekerProfileModel = new JobseekerProfile();
        $this->recruiterProfileModel = new RecruiterProfile();
    }

    /**
     * 消息列表页面
     */
    public function index() {
        require_login();
        $user = get_logged_in_user();
        
        $conversations = $this->messageModel->getConversations($user['id']);
        $unreadCount = $this->messageModel->getUnreadCount($user['id']);

        // 获取用户资料
        if ($user['role'] === 'jobseeker') {
            $profile = $this->jobseekerProfileModel->getByUserId($user['id']);
        } else {
            $profile = $this->recruiterProfileModel->getByUserId($user['id']);
        }

        // 直接包含模板
        include __DIR__ . '/../../templates/message/index.php';
    }

    /**
     * 聊天页面
     */
    public function chat($otherUserId) {
        require_login();
        $user = get_logged_in_user();
        
        // 获取对方用户信息
        $otherUser = $this->userModel->getById($otherUserId);
        if (!$otherUser) {
            $_SESSION['error'] = '用户不存在';
            redirect(BASE_PATH . '/message');
        }

        // 获取对方资料
        if ($otherUser['role'] === 'jobseeker') {
            $otherProfile = $this->jobseekerProfileModel->getByUserId($otherUserId);
        } else {
            $otherProfile = $this->recruiterProfileModel->getByUserId($otherUserId);
        }

        // 获取消息
        $messages = $this->messageModel->getMessages($user['id'], $otherUserId);
        
        // 获取会话锁定状态
        $isLocked = $this->messageModel->getConversationStatus($user['id'], $otherUserId);
        
        // 标记为已读
        $this->messageModel->markAsRead($user['id'], $otherUserId);
        $this->messageModel->clearUnreadCount($user['id'], $otherUserId);

        // 获取当前用户资料
        if ($user['role'] === 'jobseeker') {
            $profile = $this->jobseekerProfileModel->getByUserId($user['id']);
        } else {
            $profile = $this->recruiterProfileModel->getByUserId($user['id']);
        }

        // 获取会话列表用于侧边栏
        $conversations = $this->messageModel->getConversations($user['id']);

        // 直接包含模板
        include __DIR__ . '/../../templates/message/chat.php';
    }

    /**
     * 发送消息
     */
    public function send() {
        require_login();
        $user = get_logged_in_user();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            jsonResponse(['success' => false, 'message' => '请求方法错误']);
        }

        $toUserId = $_POST['to_user_id'] ?? '';
        $content = trim($_POST['content'] ?? '');

        if (!$toUserId || !$content) {
            if ($this->isAjaxRequest()) {
                jsonResponse(['success' => false, 'message' => '参数错误']);
            } else {
                $_SESSION['error'] = '参数错误';
                redirect(BASE_PATH . '/message');
            }
        }

        // 检查对方用户是否存在
        $otherUser = $this->userModel->getById($toUserId);
        if (!$otherUser) {
            if ($this->isAjaxRequest()) {
                jsonResponse(['success' => false, 'message' => '用户不存在']);
            } else {
                $_SESSION['error'] = '用户不存在';
                redirect(BASE_PATH . '/message');
            }
        }

        // 发送消息
        $result = $this->messageModel->send($user['id'], $toUserId, $content);
        
        if ($result['success']) {
            // 获取发送者资料
            if ($user['role'] === 'jobseeker') {
                $senderProfile = $this->jobseekerProfileModel->getByUserId($user['id']);
            } else {
                $senderProfile = $this->recruiterProfileModel->getByUserId($user['id']);
            }

            if ($this->isAjaxRequest()) {
                // AJAX 请求（聊天页面），返回 JSON
                jsonResponse([
                    'success' => true,
                    'message' => [
                        'id' => $result['message_id'],
                        'content' => $content,
                        'created_at' => date('Y-m-d H:i:s'),
                        'sender_role' => $user['role'],
                        'sender_name' => $senderProfile['fullname'] ?? $user['username'],
                        'sender_avatar' => $senderProfile['avatar'] ?? ''
                    ]
                ]);
            } else {
                // 普通表单提交（发起沟通页面），重定向到聊天页面
                redirect(BASE_PATH . '/message/chat/' . $toUserId);
            }
        } else {
            if ($this->isAjaxRequest()) {
                jsonResponse(['success' => false, 'message' => $result['message']]);
            } else {
                $_SESSION['error'] = $result['message'];
                redirect(BASE_PATH . '/message');
            }
        }
    }
    
    /**
     * 判断是否为 AJAX 请求
     */
    private function isAjaxRequest() {
        return isset($_SERVER['HTTP_X_REQUESTED_WITH']) && 
               strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
    }

    /**
     * 发起沟通（从岗位详情页 - 求职者用）
     */
    public function startConversation($jobId) {
        require_login();
        $user = get_logged_in_user();
        
        // 获取岗位信息，找到招聘者
        $jobModel = new Job();
        $job = $jobModel->getById($jobId);
        
        if (!$job) {
            $_SESSION['error'] = '岗位不存在';
            redirect(BASE_PATH . '/jobseeker/jobs');
        }

        $recruiterId = $job['recruiter_id'];
        
        // 检查是否已有会话
        $conversations = $this->messageModel->getConversations($user['id']);
        $existingConversation = null;
        foreach ($conversations as $conv) {
            if ($conv['other_user_id'] == $recruiterId) {
                $existingConversation = $conv;
                break;
            }
        }

        if ($existingConversation) {
            // 已有会话，跳转到聊天页面
            redirect(BASE_PATH . '/message/chat/' . $recruiterId);
        }

        // 获取招聘者资料
        $recruiterProfile = $this->recruiterProfileModel->getByUserId($recruiterId);
        
        // 获取求职者资料（获取招呼语）
        $jobseekerProfile = $this->jobseekerProfileModel->getByUserId($user['id']);
        $greeting = $jobseekerProfile['greeting_enabled'] ? ($jobseekerProfile['greeting'] ?? '') : '';

        // 设置变量供模板使用
        $otherUser = $this->userModel->getById($recruiterId);
        $otherProfile = $recruiterProfile;
        
        // 直接包含模板
        include __DIR__ . '/../../templates/message/start.php';
    }
    
    /**
     * 发起沟通（从简历详情页 - 招聘者用）
     */
    public function startConversationWithUser($jobseekerId) {
        require_login();
        $user = get_logged_in_user();
        
        // 检查是否已有会话
        $conversations = $this->messageModel->getConversations($user['id']);
        $existingConversation = null;
        foreach ($conversations as $conv) {
            if ($conv['other_user_id'] == $jobseekerId) {
                $existingConversation = $conv;
                break;
            }
        }

        if ($existingConversation) {
            // 已有会话，跳转到聊天页面
            redirect(BASE_PATH . '/message/chat/' . $jobseekerId);
        }

        // 获取求职者资料
        $jobseekerProfile = $this->jobseekerProfileModel->getByUserId($jobseekerId);
        
        // 获取招聘者资料（获取招呼语）
        $recruiterProfile = $this->recruiterProfileModel->getByUserId($user['id']);
        $greeting = $recruiterProfile['greeting_enabled'] ? ($recruiterProfile['greeting'] ?? '') : '';

        // 设置变量供模板使用
        $otherUser = $this->userModel->getById($jobseekerId);
        $otherProfile = $jobseekerProfile;
        
        // 直接包含模板
        include __DIR__ . '/../../templates/message/start.php';
    }

    /**
     * 请求简历
     */
    public function requestResume($toUserId) {
        require_login();
        $user = get_logged_in_user();

        if ($user['role'] !== 'recruiter') {
            jsonResponse(['success' => false, 'message' => '只有招聘者可以请求简历']);
        }

        $result = $this->messageModel->send($user['id'], $toUserId, '我想查看您的简历，请发送简历给我', 'resume_request');
        
        if ($result['success']) {
            jsonResponse(['success' => true, 'message' => '已发送简历请求']);
        } else {
            jsonResponse(['success' => false, 'message' => $result['message']]);
        }
    }

    /**
     * 请求联系方式
     */
    public function requestContact($toUserId) {
        require_login();
        $user = get_logged_in_user();

        if ($user['role'] !== 'recruiter') {
            jsonResponse(['success' => false, 'message' => '只有招聘者可以请求联系方式']);
        }

        $result = $this->messageModel->send($user['id'], $toUserId, '我想获取您的联系方式，请提供', 'contact_request');
        
        if ($result['success']) {
            jsonResponse(['success' => true, 'message' => '已发送联系方式请求']);
        } else {
            jsonResponse(['success' => false, 'message' => $result['message']]);
        }
    }

    /**
     * 删除会话（单方面删除）
     * 只从当前用户的列表中移除，不影响对方用户
     * 新消息发送时会自动恢复会话
     */
    public function deleteConversation($otherUserId) {
        require_login();
        $user = get_logged_in_user();

        // 验证 CSRF 令牌
        if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
            jsonResponse(['success' => false, 'message' => '请求无效']);
            return;
        }

        // 检查对方用户是否存在
        $otherUser = $this->userModel->getById($otherUserId);
        if (!$otherUser) {
            jsonResponse(['success' => false, 'message' => '用户不存在']);
            return;
        }

        // 删除会话
        $result = $this->messageModel->deleteConversation($user['id'], $otherUserId);
        
        if ($result) {
            jsonResponse(['success' => true, 'message' => '会话已删除']);
        } else {
            jsonResponse(['success' => false, 'message' => '会话不存在或删除失败']);
        }
    }
}
?>