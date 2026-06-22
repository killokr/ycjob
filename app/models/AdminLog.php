<?php
class AdminLog {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    public function log($adminId, $action, $targetType, $targetId, $description) {
        $data = [
            'admin_id' => $adminId,
            'action' => $action,
            'target_type' => $targetType,
            'target_id' => $targetId,
            'description' => $description,
            'created_at' => date('Y-m-d H:i:s')
        ];
        return $this->db->insert('admin_logs', $data);
    }
    
    public function getAll() {
        return $this->db->fetchAll("SELECT al.*, u.username as admin_name FROM admin_logs al LEFT JOIN users u ON al.admin_id = u.id ORDER BY al.created_at DESC LIMIT 100");
    }
    
    public function getByAdmin($adminId) {
        return $this->db->fetchAll("SELECT * FROM admin_logs WHERE admin_id = ? ORDER BY created_at DESC", [$adminId]);
    }
}
?>