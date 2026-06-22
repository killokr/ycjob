<?php
class JobseekerProfile {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    public function create($userId, $data) {
        // 过滤无效的 ENUM 值（当字段为空字符串时跳过，让数据库使用默认值）
        $enumFields = ['education', 'current_status'];
        foreach ($enumFields as $field) {
            if (isset($data[$field]) && $data[$field] === '') {
                unset($data[$field]);
            }
        }
        
        $data['user_id'] = $userId;
        $data['updated_at'] = date('Y-m-d H:i:s');
        return $this->db->insert('jobseeker_profiles', $data);
    }
    
    public function update($userId, $data) {
        // 过滤无效的 ENUM 值（当字段为空字符串时跳过）
        $enumFields = ['education', 'current_status'];
        foreach ($enumFields as $field) {
            if (isset($data[$field]) && $data[$field] === '') {
                unset($data[$field]);
            }
        }
        
        // 显式设置默认值，避免依赖数据库默认值（防止编码问题导致乱码）
        if (!isset($data['current_status']) || empty($data['current_status'])) {
            $data['current_status'] = '求职中';
        }
        
        // 先检查记录是否存在
        $existing = $this->getByUserId($userId);
        
        $data['updated_at'] = date('Y-m-d H:i:s');
        
        if ($existing) {
            // 记录存在，执行更新
            return $this->db->update('jobseeker_profiles', $data, ['user_id' => $userId]);
        } else {
            // 记录不存在，执行插入（首次编辑场景）
            return $this->create($userId, $data);
        }
    }
    
    public function getByUserId($userId) {
        return $this->db->fetch("SELECT * FROM jobseeker_profiles WHERE user_id = ?", [$userId]);
    }
    
    public function getAll() {
        return $this->db->fetchAll("SELECT * FROM jobseeker_profiles ORDER BY updated_at DESC");
    }
    
    public function getStats() {
        return $this->db->fetchAll("SELECT current_status, COUNT(*) as count FROM jobseeker_profiles GROUP BY current_status");
    }

    /**
     * 删除求职者资料
     */
    public function delete($userId) {
        return $this->db->delete('jobseeker_profiles', ['user_id' => $userId]);
    }

    /**
     * 创建空的求职者资料（用于角色切换）
     */
    public function createEmpty($userId) {
        return $this->create($userId, [
            'fullname' => '',
            'updated_at' => date('Y-m-d H:i:s')
        ]);
    }
}
?>