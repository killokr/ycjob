<?php
class EducationExperience {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    /**
     * 获取用户的教育经历列表
     * @param int $userId 用户ID
     * @return array 教育经历列表
     */
    public function getByUserId($userId) {
        return $this->db->fetchAll("SELECT * FROM education_experiences WHERE user_id = ? ORDER BY start_date DESC", [$userId]);
    }

    /**
     * 创建教育经历
     * @param int $userId 用户ID
     * @param array $data 教育经历数据
     * @return int|false 插入的ID或false
     */
    public function create($userId, $data) {
        $data['user_id'] = $userId;
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['updated_at'] = date('Y-m-d H:i:s');
        return $this->db->insert('education_experiences', $data);
    }

    /**
     * 更新教育经历
     * @param int $id 经历ID
     * @param array $data 更新数据
     * @return bool 是否成功
     */
    public function update($id, $data) {
        $data['updated_at'] = date('Y-m-d H:i:s');
        return $this->db->update('education_experiences', $data, ['id' => $id]);
    }

    /**
     * 删除教育经历
     * @param int $id 经历ID
     * @return bool 是否成功
     */
    public function delete($id) {
        return $this->db->delete('education_experiences', ['id' => $id]);
    }
}
?>
