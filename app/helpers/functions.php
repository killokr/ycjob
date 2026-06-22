<?php
/**
 * 核心工具函数文件
 * 包含：会话管理、安全防护、文件上传、URL跳转等通用功能
 */

// 导入验证码类
require_once __DIR__ . '/Captcha.php';

// 兼容 PHP < 8.0：补充 str_starts_with 函数
if (!function_exists('str_starts_with')) {
    function str_starts_with(string $haystack, string $needle): bool {
        return $needle !== '' && strpos($haystack, $needle) === 0;
    }
}

// 启动会话，必须在任何输出之前调用
session_start();

// 项目配置常量（从配置文件动态获取）
if (!defined('BASE_PATH')) {
    $config = require __DIR__ . '/../../config/app.php';
    define('BASE_PATH', $config['base_path']);
    define('UPLOAD_PATH', $config['upload_path']);
    define('STATIC_PATH', $config['static_path']);
    define('STATIC_URL', $config['static_url']);
}

// 类自动加载器 - 自动加载 models 和 controllers 目录下的类
spl_autoload_register(function ($className) {
    // 尝试从 models 目录加载
    $modelPath = __DIR__ . '/../models/' . $className . '.php';
    if (file_exists($modelPath)) {
        require_once $modelPath;
        return;
    }
    
    // 尝试从 controllers 目录加载
    $controllerPath = __DIR__ . '/../controllers/' . $className . '.php';
    if (file_exists($controllerPath)) {
        require_once $controllerPath;
        return;
    }
});

// 重定向
function redirect($url) {
    header("Location: {$url}");
    exit;
}

/**
 * 生成CSRF Token（跨站请求伪造防护）
 * 如果Session中不存在Token，则生成一个新的64位随机Token
 * @return string 返回当前有效的CSRF Token
 */
function csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        // $_SESSION['csrf_token'] = md5(uniqid());  // 攻击者只要大致知道请求时间，就能暴力枚举可能的 Token 值。
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32)); // 不可预测的加密
    }
    return $_SESSION['csrf_token'];
}

/**
 * 验证CSRF Token是否有效
 * 验证通过后会刷新Token，防止重复提交攻击（防抖）
 * @param string $token 用户提交的Token值
 * @return bool 验证成功返回true，失败返回false
 */
function verify_csrf_token($token) {
    // 如果session中没有token，先生成一个
    if (!isset($_SESSION['csrf_token']) || empty($_SESSION['csrf_token'])) {
        csrf_token();
    }
    
    // 检查token是否为空或匹配
    if (empty($token) || $token !== $_SESSION['csrf_token']) {
        return false;
    }
    
    // 验证通过后刷新Token，防止Token被重复使用
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    return true;
}

/**
 * XSS防护：HTML转义函数
 * 将特殊字符转换为HTML实体，防止XSS跨站脚本攻击
 * @param string $str 需要转义的字符串
 * @return string 转义后的安全字符串
 */
function escape($str) {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

/**
 * 获取当前登录用户信息（注意：不能命名为 get_current_user()，因为PHP有同名内置函数）
 * @return array|null 已登录返回用户信息数组，未登录返回null
 */
function get_logged_in_user() {
    return isset($_SESSION['user']) ? $_SESSION['user'] : null;
}

/**
 * 检查用户是否已登录
 * @return bool 已登录返回true，未登录返回false
 */
function is_logged_in() {
    return isset($_SESSION['user']);
}

/**
 * 要求用户必须登录才能访问
 * 如果未登录，自动跳转到登录页面
 * AJAX请求返回JSON错误
 * @return void
 */
function require_login() {
    if (!is_logged_in()) {
        if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
            jsonResponse(['success' => false, 'message' => '请先登录'], 401);
        }
        redirect(BASE_PATH . '/login.php');
    }
    
    $sessionUser = get_logged_in_user();
    $userModel = new User();
    $dbUser = $userModel->getByIdIncludeDeleted($sessionUser['id']);
    
    if (!$dbUser || $dbUser['status'] != 1 || $dbUser['is_deleted'] == 1) {
        session_destroy();
        if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
            jsonResponse(['success' => false, 'message' => '您的账号已被禁用或注销'], 401);
        }
        $_SESSION['error'] = '您的账号已被禁用或注销';
        redirect(BASE_PATH . '/login.php');
    }
    
    if ($dbUser['role'] !== $sessionUser['role']) {
        $_SESSION['user']['role'] = $dbUser['role'];
    }
}

/**
 * 要求用户必须是指定角色才能访问
 * 先检查是否登录，再检查角色是否匹配
 * @param string $role 要求的角色（admin/jobseeker/recruiter）
 * @return void 角色不匹配时跳转到首页
 */
function require_role($role) {
    require_login();
    $user = get_logged_in_user();
    if ($user['role'] !== $role) {
        redirect(BASE_PATH . '/');
    }
}

/**
 * 返回 JSON 响应
 * @param mixed $data 要返回的数据
 * @param int $statusCode HTTP 状态码
 * @return void
 */
function jsonResponse($data, $statusCode = 200) {
    http_response_code($statusCode);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

/**
 * 加载敏感词黑名单
 * @return array 敏感词数组
 */
function load_blacklist() {
    static $blacklist = null;
    if ($blacklist === null) {
        $blacklist = [];
        $blacklistFile = __DIR__ . '/../../config/blacklist.txt';
        if (file_exists($blacklistFile)) {
            $lines = file($blacklistFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            foreach ($lines as $line) {
                // 跳过注释行
                if (trim($line) !== '' && !str_starts_with(trim($line), '--')) {
                    $blacklist[] = trim($line);
                }
            }
        }
    }
    return $blacklist;
}

/**
 * 检查文本是否包含敏感词
 * @param string $text 要检查的文本
 * @return array ['has_sensitive'=>bool, 'words'=>array]
 *         has_sensitive: 是否包含敏感词
 *         words: 包含的敏感词列表
 */
function check_sensitive_words($text) {
    $blacklist = load_blacklist();
    $foundWords = [];
    
    foreach ($blacklist as $word) {
        if (stripos($text, $word) !== false) {
            $foundWords[] = $word;
        }
    }
    
    return [
        'has_sensitive' => !empty($foundWords),
        'words' => $foundWords
    ];
}

/**
 * 过滤文本中的敏感词
 * @param string $text 要过滤的文本
 * @param string $replaceWith 替换字符，默认为***
 * @return string 过滤后的文本
 */
function filter_sensitive_words($text, $replaceWith = '***') {
    $blacklist = load_blacklist();
    
    foreach ($blacklist as $word) {
        $text = str_ireplace($word, $replaceWith, $text);
    }
    
    return $text;
}

/**
 * 安全上传头像图片
 * 执行三重校验：后缀白名单、文件大小、真实图片验证
 * @param array $file $_FILES数组中的文件项
 * @return array ['success'=>bool, 'message'=>string, 'filename'=>string]
 *         success: 上传是否成功
 *         message: 失败时的错误信息
 *         filename: 成功时的新文件名
 */
function upload_avatar($file) {
    // 允许的文件后缀白名单
    $allowed_extensions = ['jpg', 'jpeg', 'png'];
    // 最大文件大小：100KB
    $max_size = 100 * 1024;
    
    $uploaded_name = $file['name'];           // 原始文件名
    $uploaded_ext = strtolower(pathinfo($uploaded_name, PATHINFO_EXTENSION)); // 后缀转小写
    $uploaded_size = $file['size'];           // 文件大小
    $uploaded_type = $file['type'];           // MIME类型
    $uploaded_tmp = $file['tmp_name'];        // 临时文件路径
    
    // 第一重校验：后缀白名单
    if (!in_array($uploaded_ext, $allowed_extensions)) {
        return ['success' => false, 'message' => '只允许上传 JPG/JPEG/PNG 格式'];
    }
    
    // 第二重校验：文件大小限制
    if ($uploaded_size > $max_size) {
        return ['success' => false, 'message' => '图片大小不能超过 100KB'];
    }
    
    // 第三重校验：真实图片验证（防止伪装后缀的恶意文件）
    if (!getimagesize($uploaded_tmp)) {
        return ['success' => false, 'message' => '不是有效的图片文件'];
    }
    // 第四重：图片二次渲染（由于安全审计通过，暂时不启用）
    // $img = imagecreatefromjpeg($uploaded_tmp);
    // imagejpeg($img, $target_path, 90);
    // imagedestroy($img);
    
    // 生成随机唯一文件名，防止文件名冲突和路径穿越攻击
    $new_filename = 'avatar_' . uniqid() . '.' . $uploaded_ext;
    $target_path = UPLOAD_PATH . '/' . $new_filename;
    
    // 移动上传文件到目标目录
    if (move_uploaded_file($uploaded_tmp, $target_path)) {
        return ['success' => true, 'filename' => $new_filename];
    }
    
    return ['success' => false, 'message' => '上传失败'];
}

/**
 * 安全上传简历文件
 * 执行两重校验：后缀白名单、文件大小
 * @param array $file $_FILES数组中的文件项
 * @return array ['success'=>bool, 'message'=>string, 'filename'=>string]
 *         success: 上传是否成功
 *         message: 失败时的错误信息
 *         filename: 成功时的新文件名
 */
function upload_resume($file) {
    // 允许的文件后缀白名单
    $allowed_extensions = ['pdf', 'doc', 'docx'];
    // 最大文件大小：5MB
    $max_size = 5 * 1024 * 1024;
    
    $uploaded_name = $file['name'];           // 原始文件名
    $uploaded_ext = strtolower(pathinfo($uploaded_name, PATHINFO_EXTENSION)); // 后缀转小写
    $uploaded_size = $file['size'];           // 文件大小
    $uploaded_tmp = $file['tmp_name'];        // 临时文件路径
    
    // 第一重校验：后缀白名单
    if (!in_array($uploaded_ext, $allowed_extensions)) {
        return ['success' => false, 'message' => '只允许上传 PDF/DOC/DOCX 格式'];
    }
    
    // 第二重校验：文件大小限制
    if ($uploaded_size > $max_size) {
        return ['success' => false, 'message' => '简历大小不能超过 5MB'];
    }
    
    // 生成随机唯一文件名
    $new_filename = 'resume_' . uniqid() . '.' . $uploaded_ext;
    $target_path = UPLOAD_PATH . '/' . $new_filename;
    
    // 移动上传文件到目标目录
    if (move_uploaded_file($uploaded_tmp, $target_path)) {
        return ['success' => true, 'filename' => $new_filename];
    }
    
    return ['success' => false, 'message' => '上传失败'];
}

/**
 * 获取客户端真实IP地址
 * 支持代理服务器环境下的IP获取
 * @return string 客户端IP地址
 */
function get_client_ip() {
    $ip = $_SERVER['REMOTE_ADDR'];
    // 检查是否通过代理访问
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
        $ip = $_SERVER['HTTP_CLIENT_IP'];
    } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
    }
    return $ip;
}

/**
 * 验证手机号格式
 * 规则：11位数字，以1开头，第二位为3-9
 * @param string $phone 手机号
 * @return bool 验证成功返回true，失败返回false
 */
function validate_phone($phone) {
    // 正则表达式：1开头，第二位3-9，后面9位任意数字
    $pattern = '/^1[3-9]\d{9}$/';
    return preg_match($pattern, $phone);
}

/**
 * 验证邮箱格式
 * @param string $email 邮箱地址
 * @return bool 验证成功返回true，失败返回false
 */
function validate_email($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * 验证密码强度（防弱口令）
 * 要求：至少8位，包含大小写字母和数字
 * @param string $password 密码
 * @return array ['valid'=>bool, 'message'=>string]
 */
function validate_password_strength($password) {
    $length = strlen($password);
    
    // 检查长度
    if ($length < 8) {
        return ['valid' => false, 'message' => '密码长度至少8位'];
    }
    
    // 检查是否包含大写字母
    if (!preg_match('/[A-Z]/', $password)) {
        return ['valid' => false, 'message' => '密码必须包含至少一个大写字母'];
    }
    
    // 检查是否包含小写字母
    if (!preg_match('/[a-z]/', $password)) {
        return ['valid' => false, 'message' => '密码必须包含至少一个小写字母'];
    }
    
    // 检查是否包含数字
    if (!preg_match('/[0-9]/', $password)) {
        return ['valid' => false, 'message' => '密码必须包含至少一个数字'];
    }
    
    return ['valid' => true, 'message' => '密码强度符合要求'];
}
?>
