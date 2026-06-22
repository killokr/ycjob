<?php
class Job {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    public function create($data) {
        $data['updated_at'] = date('Y-m-d H:i:s');
        $data['status'] = '已发布';
        
        if (!isset($data['salary_negotiable'])) {
            $data['salary_negotiable'] = 0;
        }
        
        $jobId = $this->db->insert('jobs', $data);
        
        $this->updateCompanyJobCount($data['company_id']);
        return $jobId;
    }
    
    public function update($id, $data) {
        $data['updated_at'] = date('Y-m-d H:i:s');
        
        if (!isset($data['salary_negotiable'])) {
            $data['salary_negotiable'] = 0;
        }
        
        return $this->db->update('jobs', $data, ['id' => $id]);
    }
    
    public function delete($id) {
        $job = $this->getById($id);
        if ($job) {
            $this->updateCompanyJobCount($job['company_id'], -1);
        }
        return $this->db->delete('jobs', ['id' => $id]);
    }
    
    public function getById($id) {
        return $this->db->fetch("SELECT j.*, c.name as company_name, c.logo as company_logo FROM jobs j LEFT JOIN companies c ON j.company_id = c.id WHERE j.id = ?", [$id]);
    }
    
    public function getAll($status = '已发布') {
        return $this->db->fetchAll("SELECT j.*, c.name as company_name FROM jobs j LEFT JOIN companies c ON j.company_id = c.id WHERE j.status = ? ORDER BY j.updated_at DESC", [$status]);
    }
    
    public function getByRecruiter($recruiterId) {
        return $this->db->fetchAll("SELECT j.*, c.name as company_name FROM jobs j LEFT JOIN companies c ON j.company_id = c.id WHERE j.recruiter_id = ? ORDER BY j.updated_at DESC", [$recruiterId]);
    }
    
    public function search($keyword, $city = '', $salaryMin = 0, $salaryMax = 999999) {
        $sql = "SELECT j.*, c.name as company_name FROM jobs j LEFT JOIN companies c ON j.company_id = c.id WHERE j.status = '已发布' AND j.title LIKE ?";
        $params = ["%{$keyword}%"];
        
        if (!empty($city)) {
            $sql .= " AND j.city like ?";
            $params[] = "%".$city."%";
        }
        
        $sql .= " AND (j.salary_negotiable = 1 OR (j.salary_min >= ? AND j.salary_max <= ?))";
        $params[] = $salaryMin;
        $params[] = $salaryMax;
        
        return $this->db->fetchAll($sql, $params);
    }
    
    public function getStatsByCity() {
        return $this->db->fetchAll("SELECT city, COUNT(*) as count FROM jobs WHERE status = '已发布' GROUP BY city ORDER BY count DESC");
    }
    
    public function getStatsBySalary() {
        return $this->db->fetchAll("SELECT ROUND((salary_min + salary_max)/2/1000) as salary_k, COUNT(*) as count FROM jobs WHERE status = '已发布' GROUP BY salary_k ORDER BY salary_k");
    }
    
    private function updateCompanyJobCount($companyId, $delta = 1) {
        $company = $this->db->fetch("SELECT open_job_count FROM companies WHERE id = ?", [$companyId]);
        if ($company) {
            $newCount = $company['open_job_count'] + $delta;
            $this->db->update('companies', ['open_job_count' => $newCount], ['id' => $companyId]);
        }
    }
    
    public function getByCompany($companyId) {
        return $this->db->fetchAll("SELECT * FROM jobs WHERE company_id = ? ORDER BY updated_at DESC", [$companyId]);
    }
}
?>