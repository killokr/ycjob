-- 账号注销功能数据库变更
-- 创建时间: 2024-01-01
-- 功能: 账号注销申请审核流程

-- 1. 为 users 表添加软删除字段
ALTER TABLE users ADD COLUMN is_deleted TINYINT(1) NOT NULL DEFAULT 0 COMMENT '软删除标记：0-未删除，1-已删除';
ALTER TABLE users ADD COLUMN deleted_at DATETIME DEFAULT NULL COMMENT '删除时间';

-- 2. 创建账号注销申请表
CREATE TABLE IF NOT EXISTS account_cancellation_applications (
    id INT AUTO_INCREMENT PRIMARY KEY COMMENT '申请ID',
    user_id INT NOT NULL COMMENT '申请人ID',
    username VARCHAR(50) NOT NULL COMMENT '申请人用户名',
    role ENUM('jobseeker', 'recruiter') NOT NULL COMMENT '当前角色',
    reason TEXT COMMENT '注销原因',
    status ENUM('pending', 'approved', 'rejected', 'executed') NOT NULL DEFAULT 'pending' COMMENT '申请状态',
    admin_id INT DEFAULT NULL COMMENT '处理管理员ID',
    admin_remark TEXT COMMENT '管理员备注',
    business_check_result TEXT COMMENT '业务状态校验结果(JSON)',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT '申请时间',
    processed_at DATETIME DEFAULT NULL COMMENT '处理时间',
    executed_at DATETIME DEFAULT NULL COMMENT '执行时间',
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (admin_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_status (status),
    INDEX idx_user_id (user_id),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='账号注销申请表';
