-- 消息会话单方面删除功能
-- 在 message_conversations 表添加两个删除标记字段
-- 执行时间：2024-01-03

ALTER TABLE message_conversations 
ADD COLUMN user1_deleted TINYINT(1) DEFAULT 0 COMMENT '用户1是否删除了会话',
ADD COLUMN user2_deleted TINYINT(1) DEFAULT 0 COMMENT '用户2是否删除了会话';

-- 说明：
-- user1_deleted: 当 user1_id 对应的用户删除会话时设置为 1
-- user2_deleted: 当 user2_id 对应的用户删除会话时设置为 1
-- 新消息发送时，自动重置双方的删除状态为 0，会话重新出现在双方列表中