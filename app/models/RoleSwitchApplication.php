<?php

class RoleSwitchApplication {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    /**
     * 创建角色切换申请
     */
    public function create($userId, $currentRole, $targetRole, $reason = '') {
        return $this->db->insert('role_switch_applications', [
            'user_id' => $userId,
            'current_role' => $currentRole,
            'target_role' => $targetRole,
            'status' => 'pending',
            'reason' => $reason,
            'created_at' => date('Y-m-d H:i:s')
        ]);
    }

    /**
     * 检查用户最近7天是否有申请记录
     */
    public function hasRecentApplication($userId) {
        $sevenDaysAgo = date('Y-m-d H:i:s', strtotime('-7 days'));
        $result = $this->db->fetch(
            'SELECT COUNT(*) as count FROM role_switch_applications WHERE user_id = ? AND created_at >= ?',
            [$userId, $sevenDaysAgo]
        );
        return $result['count'] > 0;
    }

    /**
     * 获取用户待处理的申请
     */
    public function getPendingByUser($userId) {
        return $this->db->fetch(
            'SELECT * FROM role_switch_applications WHERE user_id = ? AND status = ?',
            [$userId, 'pending']
        );
    }
    
    public function hasPendingApplication($userId) {
        $result = $this->db->fetch(
            'SELECT COUNT(*) as count FROM role_switch_applications WHERE user_id = ? AND status = ?',
            [$userId, 'pending']
        );
        return $result['count'] > 0;
    }

    /**
     * 获取所有待审核申请
     */
    public function getAllPending() {
        return $this->db->fetchAll(
            'SELECT rsa.*, u.username FROM role_switch_applications rsa 
            JOIN users u ON rsa.user_id = u.id 
            WHERE rsa.status = ? 
            ORDER BY rsa.created_at DESC',
            ['pending']
        );
    }

    /**
     * 获取申请详情
     */
    public function getById($id) {
        return $this->db->fetch(
            'SELECT rsa.*, u.username FROM role_switch_applications rsa 
            JOIN users u ON rsa.user_id = u.id 
            WHERE rsa.id = ?',
            [$id]
        );
    }

    /**
     * 审核通过
     */
    public function approve($id, $adminId, $remark = '') {
        return $this->db->update('role_switch_applications', [
            'status' => 'approved',
            'admin_id' => $adminId,
            'admin_remark' => $remark,
            'processed_at' => date('Y-m-d H:i:s')
        ], ['id' => $id]);
    }

    /**
     * 审核拒绝
     */
    public function reject($id, $adminId, $remark = '') {
        return $this->db->update('role_switch_applications', [
            'status' => 'rejected',
            'admin_id' => $adminId,
            'admin_remark' => $remark,
            'processed_at' => date('Y-m-d H:i:s')
        ], ['id' => $id]);
    }

    /**
     * 获取用户的申请历史
     */
    public function getHistoryByUser($userId) {
        return $this->db->fetchAll(
            'SELECT * FROM role_switch_applications WHERE user_id = ? ORDER BY created_at DESC',
            [$userId]
        );
    }
}
?>