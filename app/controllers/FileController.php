<?php
/**
 * 文件访问控制器
 * 提供安全的上传文件访问控制，防止未授权访问和恶意文件执行
 */
require_once __DIR__ . '/../helpers/functions.php';

class FileController {
    
    /**
     * 安全获取上传的文件
     * 验证用户登录状态和文件类型，防止恶意文件执行
     */
    public function getFile() {
        // 验证用户已登录
        if (!is_logged_in()) {
            http_response_code(403);
            echo '未授权访问';
            exit;
        }
        
        // 获取文件名参数
        $filename = $_GET['file'] ?? '';
        
        // 安全检查：防止路径穿越攻击
        if (empty($filename) || strpos($filename, '..') !== false || strpos($filename, '/') !== false || strpos($filename, '\\') !== false) {
            http_response_code(400);
            echo '无效的文件名';
            exit;
        }
        
        // 文件路径
        $filePath = UPLOAD_PATH . '/' . $filename;
        
        // 检查文件是否存在
        if (!file_exists($filePath)) {
            http_response_code(404);
            echo '文件不存在';
            exit;
        }
        
        // 验证文件类型（只允许图片和文档）
        $allowedTypes = [
            'image/jpeg',
            'image/png',
            'application/pdf',
            'application/msword',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document'
        ];
        
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $fileType = $finfo->file($filePath);
        
        if (!in_array($fileType, $allowedTypes)) {
            http_response_code(403);
            echo '不允许访问此类型的文件';
            exit;
        }
        
        // 设置正确的响应头
        $extension = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        $mimeTypes = [
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'pdf' => 'application/pdf',
            'doc' => 'application/msword',
            'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'
        ];
        
        header('Content-Type: ' . ($mimeTypes[$extension] ?? 'application/octet-stream'));
        header('Content-Disposition: inline; filename="' . $filename . '"');
        header('Content-Length: ' . filesize($filePath));
        
        // 输出文件内容
        readfile($filePath);
        exit;
    }
}
?>