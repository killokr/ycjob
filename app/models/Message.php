<?php
class Message {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    /**
     * 发送消息
     * @param int $fromUserId 发送者ID
     * @param int $toUserId 接收者ID
     * @param string $content 消息内容
     * @param string $type 消息类型
     * @return bool 是否发送成功
     */
    public function send($fromUserId, $toUserId, $content, $type = 'text') {
        // 检查会话是否被锁定
        if ($this->isConversationLocked($fromUserId, $toUserId)) {
            return ['success' => false, 'message' => '该会话已被锁定，无法发送消息'];
        }
        
        // 检查敏感词
        $sensitiveCheck = check_sensitive_words($content);
        if ($sensitiveCheck['has_sensitive']) {
            return ['success' => false, 'message' => '消息内容包含敏感词: ' . implode(', ', $sensitiveCheck['words'])];
        }

        // 过滤敏感词
        $content = filter_sensitive_words($content);

        $data = [
            'from_user_id' => $fromUserId,
            'to_user_id' => $toUserId,
            'content' => $content,
            'message_type' => $type,
            'created_at' => date('Y-m-d H:i:s'),
            'is_read' => 0
        ];

        $messageId = $this->db->insert('messages', $data);
        
        if ($messageId) {
            // 更新会话
            $this->updateConversation($fromUserId, $toUserId, $messageId);
            return ['success' => true, 'message_id' => $messageId];
        }
        
        return ['success' => false, 'message' => '发送失败'];
    }

    /**
     * 获取用户的消息会话列表
     * 过滤掉用户已删除的会话
     * @param int $userId 用户ID
     * @return array 会话列表
     */
    public function getConversations($userId) {
        $sql = "SELECT 
                    mc.*,
                    m.content as last_message,
                    m.created_at as last_message_time,
                    u1.id as other_user_id,
                    u1.username as other_username,
                    u1.role as other_role,
                    jp.fullname as jobseeker_name,
                    jp.avatar as jobseeker_avatar,
                    rp.fullname as recruiter_name,
                    rp.avatar as recruiter_avatar
                FROM message_conversations mc
                LEFT JOIN messages m ON mc.last_message_id = m.id
                LEFT JOIN users u1 ON (mc.user1_id = ? AND mc.user2_id = u1.id) OR (mc.user2_id = ? AND mc.user1_id = u1.id)
                LEFT JOIN jobseeker_profiles jp ON u1.id = jp.user_id
                LEFT JOIN recruiter_profiles rp ON u1.id = rp.user_id
                WHERE (mc.user1_id = ? AND mc.user1_deleted = 0) 
                   OR (mc.user2_id = ? AND mc.user2_deleted = 0)
                ORDER BY mc.updated_at DESC";
        
        return $this->db->fetchAll($sql, [$userId, $userId, $userId, $userId]);
    }

    /**
     * 获取对话消息列表
     * @param int $userId 当前用户ID
     * @param int $otherUserId 对方用户ID
     * @param int $limit 条数限制
     * @param int $offset 偏移量
     * @return array 消息列表
     */
    public function getMessages($userId, $otherUserId, $limit = 50, $offset = 0) {
        $sql = "SELECT 
                    m.*,
                    u1.role as sender_role,
                    jp1.fullname as sender_jobseeker_name,
                    jp1.avatar as sender_jobseeker_avatar,
                    rp1.fullname as sender_recruiter_name,
                    rp1.avatar as sender_recruiter_avatar
                FROM messages m
                LEFT JOIN users u1 ON m.from_user_id = u1.id
                LEFT JOIN jobseeker_profiles jp1 ON m.from_user_id = jp1.user_id
                LEFT JOIN recruiter_profiles rp1 ON m.from_user_id = rp1.user_id
                WHERE (m.from_user_id = ? AND m.to_user_id = ?) 
                   OR (m.from_user_id = ? AND m.to_user_id = ?)
                ORDER BY m.created_at ASC
                LIMIT " . intval($limit) . " OFFSET " . intval($offset);
        
        return $this->db->fetchAll($sql, [$userId, $otherUserId, $otherUserId, $userId]);
    }

    /**
     * 标记消息为已读
     * @param int $userId 当前用户ID
     * @param int $otherUserId 对方用户ID
     * @return bool 是否成功
     */
    public function markAsRead($userId, $otherUserId) {
        $sql = "UPDATE messages 
                SET is_read = 1 
                WHERE to_user_id = ? AND from_user_id = ? AND is_read = 0";
        return $this->db->query($sql, [$userId, $otherUserId]);
    }

    /**
     * 获取未读消息数量
     * @param int $userId 用户ID
     * @return int 未读数量
     */
    public function getUnreadCount($userId) {
        $sql = "SELECT COUNT(*) as count FROM messages WHERE to_user_id = ? AND is_read = 0";
        $result = $this->db->fetch($sql, [$userId]);
        return $result['count'] ?? 0;
    }

    /**
     * 更新或创建会话
     * 新消息发送时自动恢复会话（重置双方的删除状态）
     * @param int $user1Id 用户1ID
     * @param int $user2Id 用户2ID
     * @param int $messageId 最新消息ID
     */
    private function updateConversation($user1Id, $user2Id, $messageId) {
        // 检查会话是否存在
        $sql = "SELECT id, unread_count FROM message_conversations 
                WHERE (user1_id = ? AND user2_id = ?) OR (user1_id = ? AND user2_id = ?)";
        $conversation = $this->db->fetch($sql, [$user1Id, $user2Id, $user2Id, $user1Id]);

        if ($conversation) {
            // 更新现有会话，同时重置双方的删除状态（会话重新出现在双方列表）
            $this->db->update('message_conversations', [
                'last_message_id' => $messageId,
                'unread_count' => $conversation['unread_count'] + 1,
                'user1_deleted' => 0,
                'user2_deleted' => 0,
                'updated_at' => date('Y-m-d H:i:s')
            ], ['id' => $conversation['id']]);
        } else {
            // 创建新会话
            $this->db->insert('message_conversations', [
                'user1_id' => $user1Id,
                'user2_id' => $user2Id,
                'last_message_id' => $messageId,
                'unread_count' => 1,
                'user1_deleted' => 0,
                'user2_deleted' => 0,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ]);
        }
    }

    /**
     * 清除会话未读计数
     * @param int $userId 当前用户ID
     * @param int $otherUserId 对方用户ID
     */
    public function clearUnreadCount($userId, $otherUserId) {
        $sql = "UPDATE message_conversations 
                SET unread_count = 0 
                WHERE (user1_id = ? AND user2_id = ?) OR (user1_id = ? AND user2_id = ?)";
        $this->db->query($sql, [$userId, $otherUserId, $otherUserId, $userId]);
    }

    /**
     * 删除会话（单方面删除）
     * 只标记当前用户的删除状态，不影响对方用户
     * @param int $userId 当前用户ID
     * @param int $otherUserId 对方用户ID
     * @return bool 是否成功
     */
    public function deleteConversation($userId, $otherUserId) {
        // 查找会话记录
        $sql = "SELECT id, user1_id, user2_id FROM message_conversations 
                WHERE (user1_id = ? AND user2_id = ?) OR (user1_id = ? AND user2_id = ?)";
        $conversation = $this->db->fetch($sql, [$userId, $otherUserId, $otherUserId, $userId]);

        if (!$conversation) {
            return false;
        }

        // 根据用户在会话中的角色，设置对应的删除标记
        if ($conversation['user1_id'] == $userId) {
            $this->db->update('message_conversations', [
                'user1_deleted' => 1
            ], ['id' => $conversation['id']]);
        } else {
            $this->db->update('message_conversations', [
                'user2_deleted' => 1
            ], ['id' => $conversation['id']]);
        }

        return true;
    }
    
    public function isConversationLocked($userId1, $userId2) {
        $sql = "SELECT is_locked FROM message_conversations 
                WHERE (user1_id = ? AND user2_id = ?) OR (user1_id = ? AND user2_id = ?)";
        $conversation = $this->db->fetch($sql, [$userId1, $userId2, $userId2, $userId1]);
        
        return $conversation && $conversation['is_locked'] == 1;
    }
    
    public function lockConversationsByUser($userId) {
        $sql = "UPDATE message_conversations SET is_locked = 1, updated_at = ? WHERE user1_id = ? OR user2_id = ?";
        return $this->db->query($sql, [date('Y-m-d H:i:s'), $userId, $userId]);
    }
    
    public function unlockConversationsByUser($userId) {
        $sql = "UPDATE message_conversations SET is_locked = 0, updated_at = ? WHERE user1_id = ? OR user2_id = ?";
        return $this->db->query($sql, [date('Y-m-d H:i:s'), $userId, $userId]);
    }
    
    public function getConversationStatus($userId1, $userId2) {
        $sql = "SELECT is_locked FROM message_conversations 
                WHERE (user1_id = ? AND user2_id = ?) OR (user1_id = ? AND user2_id = ?)";
        $conversation = $this->db->fetch($sql, [$userId1, $userId2, $userId2, $userId1]);
        
        return $conversation ? $conversation['is_locked'] : 0;
    }
}
