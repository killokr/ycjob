# 英才汇简历投递网站

## 项目简介

英才汇是一个基于 PHP 的简历投递网站，采用迭代开发思路，先跑通核心的"注册-登录-发岗位-投递简历"闭环。

## 技术栈

- **后端**: PHP 7.3+
- **数据库**: MySQL 5.7+
- **前端**: Bootstrap 5, Font Awesome
- **图表**: Chart.js

## 项目结构

```
.
├── app/
│   ├── controllers/    # 控制器
│   │   ├── AuthController.php
│   │   ├── AdminController.php
│   │   ├── JobseekerController.php
│   │   ├── RecruiterController.php
│   │   └── MessageController.php
│   ├── models/         # 模型
│   │   ├── User.php
│   │   ├── Job.php
│   │   ├── Company.php
│   │   ├── Message.php
│   │   ├── WorkExperience.php
│   │   └── EducationExperience.php
│   └── helpers/        # 工具函数
│       └── functions.php
├── config/             # 配置文件
│   ├── app.php
│   ├── database.php
│   └── blacklist.txt   # 敏感词黑名单
├── public/             # 静态资源
│   ├── css/
│   └── js/
├── templates/          # 视图模板
│   ├── auth/           # 认证页面
│   ├── admin/          # 管理员页面
│   ├── jobseeker/      # 求职者页面
│   ├── recruiter/      # 招聘者页面
│   ├── message/        # 消息模块
│   └── layouts/        # 布局文件
├── uploads/            # 上传文件目录
├── admin/              # 管理员入口
├── jobseeker/          # 求职者入口
├── recruiter/          # 招聘者入口
├── message/            # 消息入口
├── index.php           # 首页入口
├── login.php           # 登录入口
├── register.php        # 注册入口
├── logout.php          # 退出入口
├── select_role.php     # 角色选择入口
├── file.php            # 文件安全访问入口
├── init.sql            # 数据库初始化脚本
└── README.md           # 项目说明
```

## 安装步骤

1. **导入数据库**
   ```bash
   mysql -u root -p < init.sql
   ```

2. **配置数据库**
   修改 `config/database.php` 中的数据库连接信息。

3. **配置项目路径**
   修改 `config/app.php` 中的 `base_path` 配置项。

4. **配置虚拟主机**
   设置网站根目录为项目目录。

## 默认账号

- **管理员**: admin / password

## 功能模块

### 求职者
- 用户注册/登录（注册后选择角色）
- 个人信息管理（工作经验、教育经历）
- 简历上传
- 岗位搜索
- 简历投递
- 投递记录查看
- 消息沟通
- 招呼语设置

### 招聘者
- 用户注册/登录（注册后选择角色）
- 个人信息管理
- 公司信息管理
- 岗位发布/编辑/删除
- 简历投递管理
- 面试安排
- 消息沟通
- 招呼语设置

### 管理员
- 用户管理（提权功能）
- 公司认证审核（支持取消/恢复认证）
- 招聘者认证审核（支持取消/恢复认证）
- 岗位管理
- 操作日志

## 安全特性

- **CSRF Token 防护**：所有表单提交都需要验证 CSRF Token
- **防暴力破解**：连续登录失败3次，账号锁定15分钟
- **密码强度验证**：密码至少8位，包含大小写字母和数字
- **密码哈希存储**：使用 PHP password_hash() 存储密码
- **文件上传校验**：验证文件类型、大小，使用 GD 库重渲染图片防止图片木马
- **安全文件访问**：上传文件通过控制器访问，验证用户登录状态
- **SQL 注入防护**：使用 PDO 预处理语句
- **XSS 防护**：输出时使用 htmlspecialchars() 转义
- **敏感词过滤**：消息内容自动检测和过滤敏感词

## 消息模块

- 消息列表（按最新消息时间排序）
- 未读消息红点提示
- 聊天界面（支持文字消息）
- 简历/联系方式请求功能
- 自动招呼语功能
- 会话单方面删除功能（删除后对方发送新消息自动恢复）

## 新增功能

### 验证码功能
- 登录和注册页面集成图片验证码
- 使用PHP GD库生成，包含干扰线和噪点
- 验证码有效期15分钟，验证后自动重置
- 字符集排除易混淆字符（0/O, 1/I/l等）

### 注销账户申请流程
- 用户可发起账号注销申请
- 需验证原密码和业务状态（无未处理投递/招聘）
- 每7天只能申请一次注销
- 申请提交后等待管理员审核

### 管理员注销账号审核机制
- 管理员查看注销申请列表
- 支持审核通过或拒绝
- 审核通过后执行账号软删除
- 删除用户角色资料并记录操作日志

### 角色切换申请与审核功能
- 用户可在求职者和招聘者之间切换角色
- 发起申请需等待管理员审核
- 每7天只能申请一次角色切换
- 审核通过后自动更新用户角色和资料

## 安装部署说明

### 服务器要求
- Web服务器：Apache 2.4+
- PHP版本：7.3+（需启用GD库）
- 数据库：MySQL 5.7+ 或 MariaDB 10.2+

### Apache配置

1. 启用rewrite模块：
   sudo a2enmod rewrite
   sudo systemctl restart apache2

2. 虚拟主机配置：
   <VirtualHost *:80>
       ServerName yourdomain.com
       DocumentRoot /var/www/html/b16e
       <Directory /var/www/html/b16e>
           Options Indexes FollowSymLinks MultiViews
           AllowOverride All
           Require all granted
       </Directory>
   </VirtualHost>

3. .htaccess配置要求：
   - 项目根目录必须存在.htaccess文件
   - RewriteEngine必须开启
   - RewriteBase设置为项目路径（如/b16e/）
   - 确保AllowOverride All已配置

### Linux服务管理命令

#### Apache服务
启动：sudo systemctl start apache2
停止：sudo systemctl stop apache2
重启：sudo systemctl restart apache2
状态：sudo systemctl status apache2

#### MariaDB服务
启动：sudo systemctl start mariadb
停止：sudo systemctl stop mariadb
重启：sudo systemctl restart mariadb
状态：sudo systemctl status mariadb

### GD库安装

#### Debian/Ubuntu
sudo apt-get update
sudo apt-get install php-gd
sudo systemctl restart apache2

#### CentOS/RHEL
sudo yum install php-gd
sudo systemctl restart httpd

### 验证码字体配置

验证码使用系统字体，支持以下字体路径：
- /usr/share/fonts/truetype/dejavu/DejaVuSans-Bold.ttf
- /usr/share/fonts/truetype/liberation/LiberationSans-Bold.ttf
- /Library/Fonts/Arial Bold.ttf
- C:\Windows\Fonts\Arial.ttf

如果系统中没有上述字体，请确保安装相应的字体包或修改app/helpers/Captcha.php中的字体路径。

## License

MIT License
