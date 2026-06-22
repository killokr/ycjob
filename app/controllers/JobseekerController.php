<?php
require_once __DIR__ . '/../helpers/functions.php';
require_once __DIR__ . '/../models/JobseekerProfile.php';
require_once __DIR__ . '/../models/Job.php';
require_once __DIR__ . '/../models/Application.php';
require_once __DIR__ . '/../models/WorkExperience.php';
require_once __DIR__ . '/../models/EducationExperience.php';

class JobseekerController {
    public function dashboard() {
        require_role('jobseeker');
        $user = get_logged_in_user();
        
        $profileModel = new JobseekerProfile();
        $profile = $profileModel->getByUserId($user['id']);
        
        $jobModel = new Job();
        $jobs = $jobModel->getAll();
        
        $applicationModel = new Application();
        $appStats = $applicationModel->getStatsByJobseeker($user['id']);
        
        include __DIR__ . '/../../templates/jobseeker/dashboard.php';
    }
    
    public function profile() {
        require_role('jobseeker');
        $user = get_logged_in_user();
        
        $profileModel = new JobseekerProfile();
        $profile = $profileModel->getByUserId($user['id']);
        
        $workExperienceModel = new WorkExperience();
        $workExperiences = $workExperienceModel->getByUserId($user['id']);
        
        $educationExperienceModel = new EducationExperience();
        $educationExperiences = $educationExperienceModel->getByUserId($user['id']);
        
        include __DIR__ . '/../../templates/jobseeker/profile.php';
    }
    
    public function updateProfile() {
        require_role('jobseeker');
        $user = get_logged_in_user();
        
        if (!verify_csrf_token($_POST['csrf_token'])) {
            $_SESSION['error'] = '请求无效';
            redirect(BASE_PATH . '/jobseeker/profile.php');
        }
        
        $phone = $_POST['phone'] ?? '';
        if (!empty($phone) && !validate_phone($phone)) {
            $_SESSION['error'] = '请输入有效的11位手机号';
            redirect(BASE_PATH . '/jobseeker/profile.php');
        }
        
        $data = [
            'fullname' => $_POST['fullname'] ?? '',
            'phone' => $phone,
            'education' => $_POST['education'] ?? '',
            'work_years' => $_POST['work_years'] ?? '',
            'current_status' => $_POST['current_status'] ?? '',
            'intended_job' => $_POST['intended_job'] ?? '',
            'intended_city' => $_POST['intended_city'] ?? '',
            'salary_min' => !empty($_POST['salary_min']) ? (int)$_POST['salary_min'] : null,
            'salary_max' => !empty($_POST['salary_max']) ? (int)$_POST['salary_max'] : null,
            'bio' => $_POST['bio'] ?? ''
        ];
        
        if (!empty($_FILES['avatar']['name'])) {
            $result = upload_avatar($_FILES['avatar']);
            if ($result['success']) {
                $data['avatar'] = $result['filename'];
            } else {
                $_SESSION['error'] = $result['message'];
                redirect(BASE_PATH . '/jobseeker/profile.php');
            }
        }
        
        if (!empty($_FILES['resume']['name'])) {
            $result = upload_resume($_FILES['resume']);
            if ($result['success']) {
                $data['resume_file'] = $result['filename'];
            } else {
                $_SESSION['error'] = $result['message'];
                redirect(BASE_PATH . '/jobseeker/profile.php');
            }
        }
        
        $profileModel = new JobseekerProfile();
        $profileModel->update($user['id'], $data);
        $_SESSION['success'] = '个人信息更新成功';
        redirect(BASE_PATH . '/jobseeker/profile.php');
    }
    
    public function jobs() {
        require_role('jobseeker');
        
        $keyword = $_GET['keyword'] ?? '';
        $city = $_GET['city'] ?? '';
        
        $jobModel = new Job();
        $jobs = $jobModel->search($keyword, $city, 0, 999999);
        
        include __DIR__ . '/../../templates/jobseeker/jobs.php';
    }
    
    public function jobDetail($jobId) {
        require_role('jobseeker');
        $user = get_logged_in_user();
        
        $jobModel = new Job();
        $job = $jobModel->getById($jobId);
        
        $profileModel = new JobseekerProfile();
        $profile = $profileModel->getByUserId($user['id']);
        
        include __DIR__ . '/../../templates/jobseeker/job_detail.php';
    }
    
    public function apply($jobId) {
        require_role('jobseeker');
        $user = get_logged_in_user();
        
        $profileModel = new JobseekerProfile();
        $profile = $profileModel->getByUserId($user['id']);
        
        if (empty($profile['resume_file'])) {
            $_SESSION['error'] = '请先上传简历';
            redirect(BASE_PATH . "/jobseeker/job/{$jobId}");
        }
        
        $applicationModel = new Application();
        $applicationModel->create([
            'job_id' => $jobId,
            'jobseeker_id' => $user['id'],
            'resume_file' => $profile['resume_file']
        ]);
        
        $_SESSION['success'] = '简历投递成功';
        redirect(BASE_PATH . '/jobseeker/applications.php');
    }
    
    public function applications() {
        require_role('jobseeker');
        $user = get_logged_in_user();
        
        $applicationModel = new Application();
        $applications = $applicationModel->getByJobseeker($user['id']);
        
        include __DIR__ . '/../../templates/jobseeker/applications.php';
    }
}
?>