<?php
class WorkExperience {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    /**
     * 获取用户的工作经验列表
     * @param int $userId 用户ID
     * @return array 工作经验列表
     */
    public function getByUserId($userId) {
        return $this->db->fetchAll("SELECT * FROM work_experiences WHERE user_id = ? ORDER BY start_date DESC", [$userId]);
    }

    /**
     * 创建工作经验
     * @param int $userId 用户ID
     * @param array $data 工作经验数据
     * @return int|false 插入的ID或false
     */
    public function create($userId, $data) {
        $data['user_id'] = $userId;
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['updated_at'] = date('Y-m-d H:i:s');
        return $this->db->insert('work_experiences', $data);
    }

    /**
     * 更新工作经验
     * @param int $id 经验ID
     * @param array $data 更新数据
     * @return bool 是否成功
     */
    public function update($id, $data) {
        $data['updated_at'] = date('Y-m-d H:i:s');
        return $this->db->update('work_experiences', $data, ['id' => $id]);
    }

    /**
     * 删除工作经验
     * @param int $id 经验ID
     * @return bool 是否成功
     */
    public function delete($id) {
        return $this->db->delete('work_experiences', ['id' => $id]);
    }
}
?>
