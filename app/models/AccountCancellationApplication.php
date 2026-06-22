<?php
/**
 * 账号注销申请模型
 * 处理账号注销申请的创建、查询和状态更新
 */
class AccountCancellationApplication {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    /**
     * 创建注销申请
     * @param int $userId 用户ID
     * @param string $username 用户名
     * @param string $role 用户角色
     * @param string $reason 注销原因
     * @param string $businessCheckResult 业务状态校验结果(JSON字符串)
     * @return int|false 成功返回插入ID，失败返回false
     */
    public function create($userId, $username, $role, $reason = '', $businessCheckResult = '') {
        $data = [
            'user_id' => $userId,
            'username' => $username,
            'role' => $role,
            'reason' => $reason,
            'business_check_result' => $businessCheckResult,
            'status' => 'pending',
            'created_at' => date('Y-m-d H:i:s')
        ];
        return $this->db->insert('account_cancellation_applications', $data);
    }
    
    /**
     * 根据ID获取申请
     * @param int $id 申请ID
     * @return array|false
     */
    public function getById($id) {
        return $this->db->fetch(
            "SELECT * FROM account_cancellation_applications WHERE id = ?",
            [$id]
        );
    }
    
    /**
     * 获取用户的所有申请
     * @param int $userId 用户ID
     * @return array
     */
    public function getByUserId($userId) {
        return $this->db->fetchAll(
            "SELECT * FROM account_cancellation_applications WHERE user_id = ? ORDER BY created_at DESC",
            [$userId]
        );
    }
    
    /**
     * 获取用户的待处理申请
     * @param int $userId 用户ID
     * @return array|false
     */
    public function getPendingByUser($userId) {
        return $this->db->fetch(
            "SELECT * FROM account_cancellation_applications WHERE user_id = ? AND status = 'pending'",
            [$userId]
        );
    }
    
    /**
     * 检查用户是否有最近的注销申请（7天限制）
     * @param int $userId 用户ID
     * @return bool
     */
    public function hasRecentApplication($userId) {
        $sql = "SELECT COUNT(*) as count FROM account_cancellation_applications 
                WHERE user_id = ? AND created_at > DATE_SUB(NOW(), INTERVAL 7 DAY)";
        $result = $this->db->fetch($sql, [$userId]);
        return $result && $result['count'] > 0;
    }
    
    /**
     * 获取所有待审核申请
     * @return array
     */
    public function getAllPending() {
        return $this->db->fetchAll(
            "SELECT a.*, u.username, u.role as user_role 
             FROM account_cancellation_applications a
             LEFT JOIN users u ON a.user_id = u.id
             WHERE a.status = 'pending'
             ORDER BY a.created_at DESC"
        );
    }
    
    /**
     * 获取所有申请（含历史）
     * @return array
     */
    public function getAll() {
        return $this->db->fetchAll(
            "SELECT a.*, u.username, u.role as user_role,
                    admin.username as admin_name
             FROM account_cancellation_applications a
             LEFT JOIN users u ON a.user_id = u.id
             LEFT JOIN users admin ON a.admin_id = admin.id
             ORDER BY a.created_at DESC"
        );
    }
    
    /**
     * 审核通过申请
     * @param int $id 申请ID
     * @param int $adminId 管理员ID
     * @param string $remark 管理员备注
     * @return bool
     */
    public function approve($id, $adminId, $remark = '') {
        return $this->db->update(
            'account_cancellation_applications',
            [
                'status' => 'approved',
                'admin_id' => $adminId,
                'admin_remark' => $remark,
                'processed_at' => date('Y-m-d H:i:s')
            ],
            ['id' => $id]
        );
    }
    
    /**
     * 审核拒绝申请
     * @param int $id 申请ID
     * @param int $adminId 管理员ID
     * @param string $remark 管理员备注
     * @return bool
     */
    public function reject($id, $adminId, $remark = '') {
        return $this->db->update(
            'account_cancellation_applications',
            [
                'status' => 'rejected',
                'admin_id' => $adminId,
                'admin_remark' => $remark,
                'processed_at' => date('Y-m-d H:i:s')
            ],
            ['id' => $id]
        );
    }
    
    /**
     * 标记为已执行
     * @param int $id 申请ID
     * @return bool
     */
    public function markExecuted($id) {
        return $this->db->update(
            'account_cancellation_applications',
            [
                'status' => 'executed',
                'executed_at' => date('Y-m-d H:i:s')
            ],
            ['id' => $id]
        );
    }
    
    /**
     * 统计待审核数量
     * @return int
     */
    public function countPending() {
        $result = $this->db->fetch(
            "SELECT COUNT(*) as count FROM account_cancellation_applications WHERE status = 'pending'"
        );
        return $result ? (int)$result['count'] : 0;
    }
}
?>
