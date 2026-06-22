-- =============================================
-- 英才汇简历投递网站 - 数据库初始化脚本
-- 字符集：utf8mb4（支持完整的Unicode字符，包括emoji）
-- =============================================

-- 创建数据库（如果不存在）
CREATE DATABASE IF NOT EXISTS ycjob DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE ycjob;

-- =============================================
-- 用户表 - 存储系统所有用户基础信息
-- =============================================
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY COMMENT '用户ID，主键自增',
    username VARCHAR(100) NOT NULL UNIQUE COMMENT '用户名，唯一标识',
    password_hash VARCHAR(255) NOT NULL COMMENT '密码哈希值（bcrypt算法）',
    role ENUM('admin', 'jobseeker', 'recruiter') DEFAULT NULL COMMENT '角色：admin-管理员，jobseeker-求职者，recruiter-招聘者',
    status TINYINT DEFAULT 1 COMMENT '状态：0-禁用，1-启用',
    failed_login INT DEFAULT 0 COMMENT '连续登录失败次数',
    last_login DATETIME COMMENT '最后登录时间',
    created_at DATETIME NOT NULL COMMENT '创建时间',
    is_deleted TINYINT(1) NOT NULL DEFAULT 0 COMMENT '软删除标记：0-未删除，1-已删除',
    deleted_at DATETIME DEFAULT NULL COMMENT '删除时间'
);

-- =============================================
-- 求职者资料表 - 存储求职者详细信息
-- =============================================
CREATE TABLE IF NOT EXISTS jobseeker_profiles (
    user_id INT PRIMARY KEY COMMENT '用户ID，关联users表',
    avatar VARCHAR(255) COMMENT '头像文件路径',
    fullname VARCHAR(100) NOT NULL COMMENT '姓名',
    phone VARCHAR(20) COMMENT '手机号',
    education ENUM('高中', '专科', '本科', '硕士', '博士') COMMENT '学历',
    work_years INT DEFAULT 0 COMMENT '工作年限',
    current_status ENUM('在校生', '求职中', '在职') DEFAULT '求职中' COMMENT '当前状态',
    intended_job VARCHAR(100) COMMENT '意向岗位',
    intended_city VARCHAR(100) COMMENT '意向城市',
    salary_min INT DEFAULT 0 COMMENT '期望薪资下限（元/月）',
    salary_max INT DEFAULT 0 COMMENT '期望薪资上限（元/月）',
    bio TEXT COMMENT '个人简介',
    resume_file VARCHAR(255) COMMENT '简历文件路径',
    greeting TEXT COMMENT '招呼语',
    greeting_enabled TINYINT(1) DEFAULT 1 COMMENT '是否启用自动招呼语：0-禁用，1-启用',
    updated_at DATETIME NOT NULL COMMENT '更新时间',
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- =============================================
-- 工作经验表 - 存储求职者工作经历
-- =============================================
CREATE TABLE IF NOT EXISTS work_experiences (
    id INT AUTO_INCREMENT PRIMARY KEY COMMENT '工作经验ID，主键自增',
    user_id INT NOT NULL COMMENT '用户ID，关联users表',
    company_name VARCHAR(200) NOT NULL COMMENT '公司名称',
    position VARCHAR(100) NOT NULL COMMENT '职位',
    start_date DATE NOT NULL COMMENT '开始日期',
    end_date DATE COMMENT '结束日期（NULL表示当前在职）',
    description TEXT COMMENT '工作描述',
    is_current TINYINT(1) DEFAULT 0 COMMENT '是否当前工作：0-否，1-是',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT '创建时间',
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT '更新时间',
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- =============================================
-- 教育经历表 - 存储求职者教育背景
-- =============================================
CREATE TABLE IF NOT EXISTS education_experiences (
    id INT AUTO_INCREMENT PRIMARY KEY COMMENT '教育经历ID，主键自增',
    user_id INT NOT NULL COMMENT '用户ID，关联users表',
    school_name VARCHAR(200) NOT NULL COMMENT '学校名称',
    degree ENUM('高中', '专科', '本科', '硕士', '博士') NOT NULL COMMENT '学历',
    major VARCHAR(100) COMMENT '专业',
    start_date DATE NOT NULL COMMENT '开始日期',
    end_date DATE COMMENT '结束日期（NULL表示当前在读）',
    is_current TINYINT(1) DEFAULT 0 COMMENT '是否在读：0-否，1-是',
    description TEXT COMMENT '描述',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT '创建时间',
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT '更新时间',
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- =============================================
-- 公司表 - 存储企业信息
-- =============================================
CREATE TABLE IF NOT EXISTS companies (
    id INT AUTO_INCREMENT PRIMARY KEY COMMENT '公司ID，主键自增',
    name VARCHAR(200) NOT NULL COMMENT '公司名称',
    short_name VARCHAR(100) COMMENT '公司简称',
    logo VARCHAR(255) COMMENT '公司Logo文件路径',
    credit_code VARCHAR(50) UNIQUE COMMENT '信用代码（统一社会信用代码）',
    type VARCHAR(50) COMMENT '公司类型（如：有限公司、股份公司）',
    industry VARCHAR(100) COMMENT '所属行业',
    register_date DATE COMMENT '注册日期',
    capital VARCHAR(50) COMMENT '注册资本',
    address VARCHAR(500) COMMENT '公司地址',
    contact_phone VARCHAR(20) COMMENT '联系电话',
    legal_person VARCHAR(100) COMMENT '法人',
    auth_status ENUM('未认证', '已认证') DEFAULT '未认证' COMMENT '认证状态',
    open_job_count INT DEFAULT 0 COMMENT '发布岗位数',
    created_at DATETIME NOT NULL COMMENT '创建时间'
);

-- =============================================
-- 招聘者资料表 - 存储招聘者详细信息
-- =============================================
CREATE TABLE IF NOT EXISTS recruiter_profiles (
    user_id INT PRIMARY KEY COMMENT '用户ID，关联users表',
    avatar VARCHAR(255) COMMENT '头像文件路径',
    fullname VARCHAR(100) NOT NULL COMMENT '姓名',
    phone VARCHAR(20) COMMENT '手机号',
    company_id INT COMMENT '公司ID，关联companies表',
    auth_status ENUM('未认证', '已认证') DEFAULT '未认证' COMMENT '认证状态',
    greeting TEXT COMMENT '招呼语',
    greeting_enabled TINYINT(1) DEFAULT 1 COMMENT '是否启用自动招呼语：0-禁用，1-启用',
    applied_at DATETIME NOT NULL COMMENT '认证申请时间',
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (company_id) REFERENCES companies(id) ON DELETE SET NULL
);

-- =============================================
-- 岗位表 - 存储招聘岗位信息
-- =============================================
CREATE TABLE IF NOT EXISTS jobs (
    id INT AUTO_INCREMENT PRIMARY KEY COMMENT '岗位ID，主键自增',
    company_id INT NOT NULL COMMENT '公司ID，关联companies表',
    title VARCHAR(200) NOT NULL COMMENT '岗位名称',
    city VARCHAR(100) COMMENT '工作城市',
    description TEXT COMMENT '岗位描述',
    requirements TEXT COMMENT '任职要求',
    tags VARCHAR(255) COMMENT '标签（逗号分隔）',
    target_role ENUM('在校生', '全职', '兼职') DEFAULT '全职' COMMENT '目标人群',
    insurance_info VARCHAR(500) COMMENT '社保信息',
    salary_min INT DEFAULT 0 COMMENT '薪资下限（元/月）',
    salary_max INT DEFAULT 0 COMMENT '薪资上限（元/月）',
    salary_negotiable TINYINT(1) NOT NULL DEFAULT 0 COMMENT '是否薪资面议：0-否，1-是',
    status ENUM('已发布', '草稿', '已下架') DEFAULT '已发布' COMMENT '状态',
    recruiter_id INT NOT NULL COMMENT '招聘者ID，关联users表',
    updated_at DATETIME NOT NULL COMMENT '更新时间',
    FOREIGN KEY (company_id) REFERENCES companies(id) ON DELETE CASCADE,
    FOREIGN KEY (recruiter_id) REFERENCES users(id) ON DELETE CASCADE
);

-- =============================================
-- 投递记录表 - 存储简历投递信息
-- =============================================
CREATE TABLE IF NOT EXISTS applications (
    id INT AUTO_INCREMENT PRIMARY KEY COMMENT '投递ID，主键自增',
    job_id INT NOT NULL COMMENT '岗位ID，关联jobs表',
    jobseeker_id INT NOT NULL COMMENT '求职者ID，关联users表',
    resume_file VARCHAR(255) COMMENT '简历文件路径',
    status ENUM('已投递', '已查看', '面试中', '录用', '拒绝') DEFAULT '已投递' COMMENT '状态',
    is_read TINYINT DEFAULT 0 COMMENT '是否已读：0-未读，1-已读',
    deliver_time DATETIME NOT NULL COMMENT '投递时间',
    view_time DATETIME COMMENT '查看时间',
    interview_time DATETIME COMMENT '面试时间',
    result_time DATETIME COMMENT '结果时间',
    hr_remark TEXT COMMENT 'HR备注',
    FOREIGN KEY (job_id) REFERENCES jobs(id) ON DELETE CASCADE,
    FOREIGN KEY (jobseeker_id) REFERENCES users(id) ON DELETE CASCADE
);

-- =============================================
-- 消息表 - 存储用户间消息
-- =============================================
CREATE TABLE IF NOT EXISTS messages (
    id INT AUTO_INCREMENT PRIMARY KEY COMMENT '消息ID，主键自增',
    from_user_id INT NOT NULL COMMENT '发送者ID，关联users表',
    to_user_id INT NOT NULL COMMENT '接收者ID，关联users表',
    content TEXT NOT NULL COMMENT '消息内容',
    message_type ENUM('text', 'resume_request', 'contact_request', 'resume_sent', 'contact_sent') DEFAULT 'text' COMMENT '消息类型',
    is_read TINYINT DEFAULT 0 COMMENT '是否已读：0-未读，1-已读',
    created_at DATETIME NOT NULL COMMENT '发送时间',
    FOREIGN KEY (from_user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (to_user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- =============================================
-- 消息会话表 - 存储用户间会话
-- =============================================
CREATE TABLE IF NOT EXISTS message_conversations (
    id INT AUTO_INCREMENT PRIMARY KEY COMMENT '会话ID，主键自增',
    user1_id INT NOT NULL COMMENT '用户1ID，关联users表',
    user2_id INT NOT NULL COMMENT '用户2ID，关联users表',
    last_message_id INT COMMENT '最后消息ID，关联messages表',
    unread_count INT DEFAULT 0 COMMENT '未读消息数',
    user1_deleted TINYINT(1) DEFAULT 0 COMMENT '用户1是否删除了会话：0-否，1-是',
    user2_deleted TINYINT(1) DEFAULT 0 COMMENT '用户2是否删除了会话：0-否，1-是',
    is_locked TINYINT(1) NOT NULL DEFAULT 0 COMMENT '会话是否被锁定：0-未锁定，1-已锁定（角色切换/账号注销后锁定）',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT '创建时间',
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT '更新时间',
    FOREIGN KEY (user1_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (user2_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (last_message_id) REFERENCES messages(id) ON DELETE SET NULL,
    UNIQUE KEY unique_conversation (user1_id, user2_id) COMMENT '会话唯一性约束（同一对用户只能有一个会话）'
);

-- =============================================
-- 管理员操作日志表 - 存储管理员操作记录
-- =============================================
CREATE TABLE IF NOT EXISTS admin_logs (
    id INT AUTO_INCREMENT PRIMARY KEY COMMENT '日志ID，主键自增',
    admin_id INT NOT NULL COMMENT '管理员ID，关联users表',
    action VARCHAR(50) NOT NULL COMMENT '操作类型（如：verify_company, promote_user, delete_recruiter）',
    target_type VARCHAR(50) COMMENT '目标类型（如：company, user, recruiter）',
    target_id INT COMMENT '目标ID',
    description TEXT COMMENT '操作描述',
    created_at DATETIME NOT NULL COMMENT '操作时间',
    FOREIGN KEY (admin_id) REFERENCES users(id) ON DELETE CASCADE
);

-- =============================================
-- IP黑名单表 - 存储被封禁的IP地址
-- =============================================
CREATE TABLE IF NOT EXISTS ip_blacklist (
    id INT AUTO_INCREMENT PRIMARY KEY COMMENT '记录ID，主键自增',
    ip_address VARCHAR(45) NOT NULL COMMENT 'IP地址（支持IPv4和IPv6）',
    reason VARCHAR(50) COMMENT '拉黑原因',
    blocked_until DATETIME COMMENT '拉黑截止时间（NULL表示永久封禁）',
    created_at DATETIME NOT NULL COMMENT '创建时间'
);

-- =============================================
-- 角色切换申请表 - 存储用户角色切换申请
-- =============================================
CREATE TABLE IF NOT EXISTS role_switch_applications (
    id INT AUTO_INCREMENT PRIMARY KEY COMMENT '申请ID，主键自增',
    user_id INT NOT NULL COMMENT '用户ID，关联users表',
    current_role ENUM('jobseeker', 'recruiter') NOT NULL COMMENT '当前角色',
    target_role ENUM('jobseeker', 'recruiter') NOT NULL COMMENT '目标角色',
    status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending' COMMENT '状态：pending-待审核，approved-已通过，rejected-已拒绝',
    admin_id INT COMMENT '处理管理员ID，关联users表',
    reason TEXT COMMENT '申请原因',
    admin_remark TEXT COMMENT '管理员备注',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT '申请时间',
    processed_at DATETIME COMMENT '处理时间',
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (admin_id) REFERENCES users(id) ON DELETE SET NULL
);

-- =============================================
-- 账号注销申请表 - 存储用户账号注销申请
-- =============================================
CREATE TABLE IF NOT EXISTS account_cancellation_applications (
    id INT AUTO_INCREMENT PRIMARY KEY COMMENT '申请ID，主键自增',
    user_id INT NOT NULL COMMENT '用户ID，关联users表',
    username VARCHAR(50) NOT NULL COMMENT '用户名',
    role ENUM('jobseeker', 'recruiter') NOT NULL COMMENT '用户角色',
    reason TEXT COMMENT '注销原因',
    status ENUM('pending', 'approved', 'rejected', 'executed') NOT NULL DEFAULT 'pending' COMMENT '状态：pending-待审核，approved-已通过，rejected-已拒绝，executed-已执行',
    admin_id INT COMMENT '处理管理员ID，关联users表',
    admin_remark TEXT COMMENT '管理员备注',
    business_check_result TEXT COMMENT '业务检查结果',
    created_at DATETIME NOT NULL COMMENT '申请时间',
    processed_at DATETIME COMMENT '处理时间',
    executed_at DATETIME COMMENT '执行时间',
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (admin_id) REFERENCES users(id) ON DELETE SET NULL
);

-- =============================================
-- 初始化数据
-- =============================================

-- 默认管理员账户（密码：password）
INSERT INTO users (username, password_hash, role, status, created_at) VALUES    
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 1, NOW());