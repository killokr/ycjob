<?php
// 防暴力破解配置
define('MAX_FAILED_LOGIN', 3);      // 最多失败3次
define('LOCKOUT_TIME', 15);         // 锁定15分钟

class User {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    /**
     * 注册新用户
     */
    public function register($username, $password, $role) {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $data = [
            'username' => $username,
            'password_hash' => $hashedPassword,
            'role' => $role,
            'status' => 1,
            'failed_login' => 0,
            'created_at' => date('Y-m-d H:i:s')
        ];
        return $this->db->insert('users', $data);
    }
    
    /**
     * 用户登录验证
     */
    public function login($username, $password) {
        $user = $this->db->fetch("SELECT * FROM users WHERE username = ? AND status = 1", [$username]);
        if ($user && password_verify($password, $user['password_hash'])) {
            return $user;
        }
        return false;
    }
    
    /**
     * 检查账号是否被锁定（防暴力破解）
     * @param string $username 用户名
     * @return array ['locked'=>bool, 'remaining_time'=>int]
     */
    public function checkLockout($username) {
        $user = $this->db->fetch("SELECT failed_login, last_login FROM users WHERE username = ?", [$username]);
        
        if (!$user) {
            // 用户不存在，不锁定
            return ['locked' => false, 'remaining_time' => 0];
        }
        
        // 检查失败次数是否达到上限
        if ($user['failed_login'] >= MAX_FAILED_LOGIN) {
            // 检查是否在锁定时间内
            if ($user['last_login']) {
                $lastLogin = strtotime($user['last_login']);
                $lockoutEnd = $lastLogin + (LOCKOUT_TIME * 60);
                $now = time();
                
                if ($now < $lockoutEnd) {
                    // 仍在锁定时间内
                    return ['locked' => true, 'remaining_time' => $lockoutEnd - $now];
                }
            }
        }
        
        return ['locked' => false, 'remaining_time' => 0];
    }
    
    /**
     * 增加登录失败次数（防暴力破解）
     * @param string $username 用户名
     */
    public function incrementFailedLogin($username) {
        // 先获取当前失败次数
        $user = $this->db->fetch("SELECT failed_login FROM users WHERE username = ?", [$username]);
        
        if ($user) {
            $newCount = $user['failed_login'] + 1;
            $this->db->update('users', [
                'failed_login' => $newCount,
                'last_login' => date('Y-m-d H:i:s')
            ], ['username' => $username]);
        } else {
            // 用户不存在，创建一个记录（防止枚举用户名攻击）
            $this->db->insert('users', [
                'username' => $username,
                'password_hash' => '',
                'role' => 'jobseeker',
                'status' => 0,
                'failed_login' => 1,
                'last_login' => date('Y-m-d H:i:s'),
                'created_at' => date('Y-m-d H:i:s')
            ]);
        }
    }
    
    /**
     * 重置登录失败次数（登录成功时调用）
     * @param string $username 用户名
     */
    public function resetFailedLogin($username) {
        $this->db->update('users', [
            'failed_login' => 0,
            'last_login' => date('Y-m-d H:i:s')
        ], ['username' => $username]);
    }
    
    public function getById($id) {
        return $this->db->fetch("SELECT * FROM users WHERE id = ? AND is_deleted = 0", [$id]);
    }
    
    /**
     * 根据ID获取用户（包含已删除用户，用于审计）
     * @param int $id 用户ID
     * @return array|false
     */
    public function getByIdIncludeDeleted($id) {
        return $this->db->fetch("SELECT * FROM users WHERE id = ?", [$id]);
    }
    
    public function exists($username) {
        $user = $this->db->fetch("SELECT id FROM users WHERE username = ? AND is_deleted = 0", [$username]);
        return $user !== false;
    }
    
    public function updateStatus($id, $status) {
        return $this->db->update('users', ['status' => $status], ['id' => $id]);
    }
    
    public function promoteToAdmin($id) {
        return $this->db->update('users', ['role' => 'admin'], ['id' => $id]);
    }
    
    public function updateRole($id, $role) {
        return $this->db->update('users', ['role' => $role], ['id' => $id]);
    }
    
    public function updatePassword($id, $newPassword) {
        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
        return $this->db->update('users', ['password_hash' => $hashedPassword], ['id' => $id]);
    }
    
    public function verifyPassword($id, $password) {
        $user = $this->db->fetch("SELECT password_hash FROM users WHERE id = ?", [$id]);
        if ($user) {
            return password_verify($password, $user['password_hash']);
        }
        return false;
    }
    
    public function getAllUsers() {
        return $this->db->fetchAll("SELECT * FROM users WHERE is_deleted = 0 ORDER BY created_at DESC");
    }
    
    public function getCountByRole() {
        return $this->db->fetchAll("SELECT role, COUNT(*) as count FROM users WHERE is_deleted = 0 GROUP BY role");
    }
    
    /**
     * 软删除用户
     * @param int $userId 用户ID
     * @return bool
     */
    public function softDelete($userId) {
        return $this->db->update('users', [
            'is_deleted' => 1,
            'deleted_at' => date('Y-m-d H:i:s')
        ], ['id' => $userId]);
    }
}
?>