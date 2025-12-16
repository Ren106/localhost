<?php
$pageTitle = '登录';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

$db = Database::getInstance();
$error = '';

if(isLoggedIn()) {
    $userType = getUserType();
    if($userType === 'admin') {
        header('Location: ../admin/dashboard.php');
    } elseif($userType === 'farmer') {
        header('Location: ../farmer/dashboard.php');
    } else {
        header('Location: ../index.php');
    }
    exit;
}

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    
    if(empty($username) || empty($password)) {
        $error = '请输入用户名和密码';
    } else {
        $user = $db->selectOne('users', 'username = ? AND status = 1', [$username]);
        
        if($user && $user['password'] === $password) {
            login($user);
            
            if($user['user_type'] === 'admin') {
                header('Location: ../admin/dashboard.php');
            } elseif($user['user_type'] === 'farmer') {
                header('Location: ../farmer/dashboard.php');
            } else {
                header('Location: ../index.php');
            }
            exit;
        } else {
            $error = '用户名或密码错误';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>登录 - 菜禽直达</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/login.css">
</head>
<body>
    <div class="login-container">
        <div class="login-box">
            <div class="login-header">
                <h1>菜禽直达</h1>
                <p>欢迎登录</p>
            </div>
            
            <?php if($error): ?>
            <div class="error-message"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            
            <form method="POST" class="login-form">
                <div class="form-group">
                    <label>用户名</label>
                    <input type="text" name="username" required placeholder="请输入用户名">
                </div>
                
                <div class="form-group">
                    <label>密码</label>
                    <input type="password" name="password" required placeholder="请输入密码">
                </div>
                
                <button type="submit" class="btn-login">登录</button>
            </form>
            
            <div class="login-footer">
                <p>还没有账号？ <a href="register.php">立即注册</a></p>
                <p><a href="../index.php">返回首页</a></p>
            </div>
            
            <div class="demo-accounts">
                <h4>测试账号</h4>
                <p>管理员：admin / admin123</p>
                <p>农户：farmer1 / farmer123</p>
                <p>用户：user1 / user123</p>
            </div>
        </div>
    </div>
</body>
</html>
