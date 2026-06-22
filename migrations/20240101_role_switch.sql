-- 角色切换申请表
CREATE TABLE IF NOT EXISTS role_switch_applications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    current_role ENUM('jobseeker', 'recruiter') NOT NULL,
    target_role ENUM('jobseeker', 'recruiter') NOT NULL,
    status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    admin_id INT,
    reason TEXT,
    admin_remark TEXT,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    processed_at DATETIME,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (admin_id) REFERENCES users(id) ON DELETE SET NULL
);

-- 添加索引
CREATE INDEX idx_role_switch_status ON role_switch_applications(status);
CREATE INDEX idx_role_switch_user_id ON role_switch_applications(user_id);