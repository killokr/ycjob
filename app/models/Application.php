<?php
class Application {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    public function create($data) {
        $data['status'] = '已投递';
        $data['is_read'] = 0;
        $data['deliver_time'] = date('Y-m-d H:i:s');
        return $this->db->insert('applications', $data);
    }
    
    public function update($id, $data) {
        return $this->db->update('applications', $data, ['id' => $id]);
    }
    
    public function getById($id) {
        return $this->db->fetch("SELECT a.*, j.title as job_title, c.name as company_name, jp.fullname as applicant_name, jp.phone as applicant_phone, jp.education as applicant_education, jp.work_years as applicant_work_years, jp.current_status as applicant_status FROM applications a LEFT JOIN jobs j ON a.job_id = j.id LEFT JOIN companies c ON j.company_id = c.id LEFT JOIN jobseeker_profiles jp ON a.jobseeker_id = jp.user_id WHERE a.id = ?", [$id]);
    }
    
    public function getByJobseeker($jobseekerId) {
        return $this->db->fetchAll("SELECT a.*, j.title as job_title, c.name as company_name FROM applications a LEFT JOIN jobs j ON a.job_id = j.id LEFT JOIN companies c ON j.company_id = c.id WHERE a.jobseeker_id = ? ORDER BY a.deliver_time DESC", [$jobseekerId]);
    }
    
    public function getByJob($jobId) {
        return $this->db->fetchAll("SELECT a.*, j.title as job_title, c.name as company_name, jp.fullname as applicant_name FROM applications a LEFT JOIN jobs j ON a.job_id = j.id LEFT JOIN companies c ON j.company_id = c.id LEFT JOIN jobseeker_profiles jp ON a.jobseeker_id = jp.user_id WHERE a.job_id = ? ORDER BY a.deliver_time DESC", [$jobId]);
    }
    
    public function getByRecruiter($recruiterId) {
        return $this->db->fetchAll("SELECT a.*, j.title as job_title, c.name as company_name, jp.fullname as applicant_name FROM applications a LEFT JOIN jobs j ON a.job_id = j.id LEFT JOIN companies c ON j.company_id = c.id LEFT JOIN jobseeker_profiles jp ON a.jobseeker_id = jp.user_id WHERE j.recruiter_id = ? ORDER BY a.deliver_time DESC", [$recruiterId]);
    }
    
    public function markAsRead($id) {
        return $this->db->update('applications', ['is_read' => 1, 'view_time' => date('Y-m-d H:i:s')], ['id' => $id]);
    }
    
    public function setStatus($id, $status) {
        $data = ['status' => $status];
        if ($status === '已查看') {
            $data['view_time'] = date('Y-m-d H:i:s');
        } elseif ($status === '录用' || $status === '拒绝') {
            $data['result_time'] = date('Y-m-d H:i:s');
        }
        return $this->db->update('applications', $data, ['id' => $id]);
    }
    
    public function getStatsByStatus() {
        return $this->db->fetchAll("SELECT status, COUNT(*) as count FROM applications GROUP BY status");
    }
    
    public function countUnread($recruiterId) {
        $result = $this->db->fetch("SELECT COUNT(*) as count FROM applications a LEFT JOIN jobs j ON a.job_id = j.id WHERE j.recruiter_id = ? AND a.is_read = 0", [$recruiterId]);
        return $result['count'];
    }
    
    public function getStatsByJobseeker($jobseekerId) {
        return $this->db->fetchAll("SELECT status, COUNT(*) as count FROM applications WHERE jobseeker_id = ? GROUP BY status", [$jobseekerId]);
    }
    
    public function countByRecruiter($recruiterId) {
        $result = $this->db->fetch("SELECT COUNT(*) as count FROM applications a LEFT JOIN jobs j ON a.job_id = j.id WHERE j.recruiter_id = ?", [$recruiterId]);
        return $result['count'];
    }
    
    public function countInterviewsByRecruiter($recruiterId) {
        $result = $this->db->fetch("SELECT COUNT(*) as count FROM applications a LEFT JOIN jobs j ON a.job_id = j.id WHERE j.recruiter_id = ? AND a.status = '面试中'", [$recruiterId]);
        return $result['count'];
    }
    
    /**
     * 获取求职者的未处理投递记录
     * 未处理指状态不是'录用'或'拒绝'的投递
     * @param int $jobseekerId 求职者ID
     * @return array
     */
    public function getPendingByUser($jobseekerId) {
        return $this->db->fetchAll("SELECT a.*, j.title as job_title, c.name as company_name FROM applications a LEFT JOIN jobs j ON a.job_id = j.id LEFT JOIN companies c ON j.company_id = c.id WHERE a.jobseeker_id = ? AND a.status NOT IN ('录用', '拒绝') ORDER BY a.deliver_time DESC", [$jobseekerId]);
    }
    
    /**
     * 获取招聘者收到的未处理简历投递
     * 未处理指状态不是'录用'或'拒绝'的投递
     * @param int $recruiterId 招聘者ID
     * @return array
     */
    public function getPendingByRecruiter($recruiterId) {
        return $this->db->fetchAll("SELECT a.*, j.title as job_title, c.name as company_name, jp.fullname as applicant_name FROM applications a LEFT JOIN jobs j ON a.job_id = j.id LEFT JOIN companies c ON j.company_id = c.id LEFT JOIN jobseeker_profiles jp ON a.jobseeker_id = jp.user_id WHERE j.recruiter_id = ? AND a.status NOT IN ('录用', '拒绝') ORDER BY a.deliver_time DESC", [$recruiterId]);
    }
}