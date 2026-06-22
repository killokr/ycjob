<?php

/**
 * 验证码生成器类
 * 使用PHP GD库生成图片验证码
 */
class Captcha {
    /**
     * 验证码字符集
     */
    const CHAR_SET = '23456789abcdefghjkmnpqrstuvwxyzABCDEFGHJKMNPQRSTUVWXYZ';
    
    /**
     * 生成并输出验证码图片
     * @param int $length 验证码长度，默认4位
     * @param int $width 图片宽度，默认120
     * @param int $height 图片高度，默认40
     */
    public static function generate($length = 4, $width = 120, $height = 40) {
        // 创建图片画布
        $image = imagecreatetruecolor($width, $height);
        
        // 设置背景颜色（浅灰色）
        $bgColor = imagecolorallocate($image, 245, 245, 245);
        imagefill($image, 0, 0, $bgColor);
        
        // 生成验证码字符串
        $code = self::generateCode($length);
        
        // 将验证码存入Session
        $_SESSION['captcha'] = [
            'code' => strtolower($code),
            'created_at' => time(),
            'expire_time' => time() + 900 // 15分钟有效期
        ];
        
        // 绘制验证码字符
        self::drawCharacters($image, $code, $width, $height);
        
        // 添加干扰线
        self::drawLines($image, $width, $height);
        
        // 添加噪点
        self::drawNoise($image, $width, $height);
        
        // 设置响应头，输出图片
        header('Content-Type: image/png');
        imagepng($image);
        imagedestroy($image);
        exit;
    }
    
    /**
     * 生成验证码字符串
     * @param int $length 长度
     * @return string
     */
    private static function generateCode($length) {
        $code = '';
        $charsetLength = strlen(self::CHAR_SET);
        for ($i = 0; $i < $length; $i++) {
            $code .= self::CHAR_SET[mt_rand(0, $charsetLength - 1)];
        }
        return $code;
    }
    
    /**
     * 绘制验证码字符
     * @param resource $image 图片资源
     * @param string $code 验证码
     * @param int $width 宽度
     * @param int $height 高度
     */
    private static function drawCharacters($image, $code, $width, $height) {
        $fontSize = $height * 0.6; // 字体大小约为高度的60%
        $codeLength = strlen($code);
        $charWidth = $width / ($codeLength + 1); // 字符间距
        
        for ($i = 0; $i < $codeLength; $i++) {
            // 随机颜色（深蓝色系）
            $color = imagecolorallocate($image, 
                mt_rand(10, 80), 
                mt_rand(30, 100), 
                mt_rand(100, 180)
            );
            
            // 随机角度（-15到15度）
            $angle = mt_rand(-15, 15);
            
            // 字符位置
            $x = $charWidth * ($i + 0.5);
            $y = $height / 2 + $fontSize / 3;
            
            // 使用内置字体绘制字符
            imagettftext($image, $fontSize, $angle, $x, $y, $color, 
                self::getFontPath(), $code[$i]);
        }
    }
    
    /**
     * 添加干扰线
     * @param resource $image 图片资源
     * @param int $width 宽度
     * @param int $height 高度
     */
    private static function drawLines($image, $width, $height) {
        // 绘制3-5条干扰线
        $lineCount = mt_rand(3, 5);
        
        for ($i = 0; $i < $lineCount; $i++) {
            $color = imagecolorallocate($image, 
                mt_rand(150, 200), 
                mt_rand(150, 200), 
                mt_rand(150, 200)
            );
            
            // 随机起点和终点
            $x1 = mt_rand(0, $width);
            $y1 = mt_rand(0, $height);
            $x2 = mt_rand(0, $width);
            $y2 = mt_rand(0, $height);
            
            imageline($image, $x1, $y1, $x2, $y2, $color);
        }
    }
    
    /**
     * 添加噪点
     * @param resource $image 图片资源
     * @param int $width 宽度
     * @param int $height 高度
     */
    private static function drawNoise($image, $width, $height) {
        // 添加100-200个噪点
        $noiseCount = mt_rand(100, 200);
        
        for ($i = 0; $i < $noiseCount; $i++) {
            $color = imagecolorallocate($image, 
                mt_rand(180, 220), 
                mt_rand(180, 220), 
                mt_rand(180, 220)
            );
            
            imagesetpixel($image, mt_rand(0, $width), mt_rand(0, $height), $color);
        }
    }
    
    /**
     * 获取字体路径（使用内置字体）
     * @return string
     */
    private static function getFontPath() {
        // 尝试多个常见字体路径
        $fontPaths = [
            '/usr/share/fonts/truetype/dejavu/DejaVuSans-Bold.ttf',
            '/usr/share/fonts/truetype/liberation/LiberationSans-Bold.ttf',
            '/Library/Fonts/Arial Bold.ttf',
            'C:\Windows\Fonts\Arial.ttf',
        ];
        
        foreach ($fontPaths as $path) {
            if (file_exists($path)) {
                return $path;
            }
        }
        
        // 如果都找不到，返回默认字体（GD会使用内置字体）
        return '';
    }
    
    /**
     * 验证验证码
     * @param string $input 用户输入的验证码
     * @param bool $reset 是否验证后重置验证码（默认true）
     * @return bool
     */
    public static function verify($input, $reset = true) {
        // 检查Session中是否有验证码
        if (!isset($_SESSION['captcha'])) {
            return false;
        }
        
        $captcha = $_SESSION['captcha'];
        
        // 检查验证码是否过期
        if (time() > $captcha['expire_time']) {
            if ($reset) {
                unset($_SESSION['captcha']);
            }
            return false;
        }
        
        // 验证验证码（不区分大小写）
        $isValid = strtolower(trim($input)) === $captcha['code'];
        
        // 验证后重置验证码（防止重复使用）
        if ($reset) {
            unset($_SESSION['captcha']);
        }
        
        return $isValid;
    }
    
    /**
     * 获取验证码有效期剩余时间（秒）
     * @return int|null
     */
    public static function getRemainingTime() {
        if (!isset($_SESSION['captcha'])) {
            return null;
        }
        
        $remaining = $_SESSION['captcha']['expire_time'] - time();
        return $remaining > 0 ? $remaining : 0;
    }
}
?>
