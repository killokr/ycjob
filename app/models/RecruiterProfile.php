<?php
class RecruiterProfile {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    public function create($userId, $data) {
        $data['user_id'] = $userId;
        $data['auth_status'] = '未认证';
        // 如果没有填写申请时间，默认为当前时间
        if (empty($data['applied_at'])) {
            $data['applied_at'] = date('Y-m-d H:i:s');
        }
        return $this->db->insert('recruiter_profiles', $data);
    }
    
    public function update($userId, $data) {
        return $this->db->update('recruiter_profiles', $data, ['user_id' => $userId]);
    }
    
    public function getByUserId($userId) {
        return $this->db->fetch("SELECT rp.*, c.name as company_name FROM recruiter_profiles rp LEFT JOIN companies c ON rp.company_id = c.id WHERE rp.user_id = ?", [$userId]);
    }
    
    public function getAll() {
        return $this->db->fetchAll("SELECT rp.*, c.name as company_name FROM recruiter_profiles rp LEFT JOIN companies c ON rp.company_id = c.id ORDER BY applied_at DESC");
    }
    
    public function getUnverified() {
        return $this->db->fetchAll("SELECT rp.*, c.name as company_name FROM recruiter_profiles rp LEFT JOIN companies c ON rp.company_id = c.id WHERE rp.auth_status = '未认证' ORDER BY applied_at DESC");
    }
    
    public function verify($userId) {
        return $this->db->update('recruiter_profiles', ['auth_status' => '已认证'], ['user_id' => $userId]);
    }
    
    public function revoke($userId) {
        return $this->db->update('recruiter_profiles', ['auth_status' => '未认证'], ['user_id' => $userId]);
    }
    
    public function getByCompanyId($companyId) {
        return $this->db->fetchAll("SELECT * FROM recruiter_profiles WHERE company_id = ?", [$companyId]);
    }

    /**
     * 删除招聘者资料
     */
    public function delete($userId) {
        return $this->db->delete('recruiter_profiles', ['user_id' => $userId]);
    }

    /**
     * 创建空的招聘者资料（用于角色切换）
     */
    public function createEmpty($userId) {
        return $this->create($userId, [
            'fullname' => '',
            'applied_at' => date('Y-m-d H:i:s')
        ]);
    }
}
?>