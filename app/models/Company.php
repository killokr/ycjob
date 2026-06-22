<?php
class Company {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    public function create($data) {
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['auth_status'] = '未认证';
        $data['open_job_count'] = 0;
        return $this->db->insert('companies', $data);
    }
    
    public function update($id, $data) {
        return $this->db->update('companies', $data, ['id' => $id]);
    }
    
    public function getById($id) {
        return $this->db->fetch("SELECT * FROM companies WHERE id = ?", [$id]);
    }
    
    public function getAll() {
        return $this->db->fetchAll("SELECT * FROM companies ORDER BY created_at DESC");
    }
    
    public function getUnverified() {
        return $this->db->fetchAll("SELECT * FROM companies WHERE auth_status = '未认证' ORDER BY created_at DESC");
    }
    
    public function verify($id) {
        return $this->db->update('companies', ['auth_status' => '已认证'], ['id' => $id]);
    }
    
    public function reject($id) {
        return $this->db->update('companies', ['auth_status' => '未认证'], ['id' => $id]);
    }
    
    public function revoke($id) {
        return $this->db->update('companies', ['auth_status' => '未认证'], ['id' => $id]);
    }
    
    public function delete($id) {
        return $this->db->delete('companies', ['id' => $id]);
    }
    
    public function getStats() {
        return $this->db->fetchAll("SELECT auth_status, COUNT(*) as count FROM companies GROUP BY auth_status");
    }
    
    public function search($keyword) {
        return $this->db->fetchAll("SELECT * FROM companies WHERE name LIKE ? OR short_name LIKE ?", ["%{$keyword}%", "%{$keyword}%"]);
    }
}
?>