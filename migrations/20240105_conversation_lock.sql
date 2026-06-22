USE ycjob;

-- 为消息会话表添加会话锁定字段
ALTER TABLE message_conversations ADD COLUMN IF NOT EXISTS is_locked TINYINT(1) NOT NULL DEFAULT 0 COMMENT '会话是否被锁定：0-未锁定，1-已锁定（角色切换/账号注销后锁定）';