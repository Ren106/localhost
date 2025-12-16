<?php
$pageTitle = '注册';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

$db = Database::getInstance();
$error = '';
$success = '';

if(isLoggedIn()) {
    header('Location: ../index.php');
    exit;
}

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $confirmPassword = trim($_POST['confirm_password'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $realName = trim($_POST['real_name'] ?? '');
    $userType = $_POST['user_type'] ?? 'user';
    $storeName = trim($_POST['store_name'] ?? '');
    $location = trim($_POST['location'] ?? '');
    
    if(empty($username) || empty($password) || empty($confirmPassword) || empty($realName)) {
        $error = '请填写所有必填项';
    } elseif($password !== $confirmPassword) {
        $error = '两次输入的密码不一致';
    } elseif($userType === 'farmer' && (empty($storeName) || empty($location))) {
        $error = '农户注册需要填写店铺名称和地址';
    } else {
        $existingUser = $db->selectOne('users', 'username = ?', [$username]);
        if($existingUser) {
            $error = '用户名已存在';
        } else {
            try {
                $db->insert('users', [
                    'username' => $username,
                    'password' => $password,
                    'email' => $email,
                    'real_name' => $realName,
                    'user_type' => $userType
                ]);
                
                $userId = $db->lastInsertId();
                
                if($userType === 'farmer') {
                    $db->insert('farmers', [
                        'user_id' => $userId,
                        'store_name' => $storeName,
                        'location' => $location,
                        'certification_status' => 'pending'
                    ]);
                }
                
                $success = '注册成功！请登录';
            } catch(Exception $e) {
                $error = '注册失败，请稍后再试';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>注册 - 菜禽直达</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/login.css">
</head>
<body>
    <div class="login-container">
        <div class="login-box">
            <div class="login-header">
                <h1>菜禽直达</h1>
                <p>用户注册</p>
            </div>
            
            <?php if($error): ?>
            <div class="error-message"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            
            <?php if($success): ?>
            <div class="success-message"><?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>
            
            <form method="POST" class="login-form" id="registerForm">
                <div class="form-group">
                    <label>账号类型</label>
                    <select name="user_type" id="userType" onchange="toggleFarmerFields()">
                        <option value="user">普通用户</option>
                        <option value="farmer">农户</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>用户名</label>
                    <input type="text" name="username" required placeholder="请输入用户名">
                </div>
                
                <div class="form-group">
                    <label>真实姓名</label>
                    <input type="text" name="real_name" required placeholder="请输入真实姓名">
                </div>
                
                <div class="form-group">
                    <label>邮箱</label>
                    <input type="email" name="email" placeholder="请输入邮箱地址">
                </div>
                
                <div class="form-group">
                    <label>密码</label>
                    <input type="password" name="password" required placeholder="请输入密码">
                </div>
                
                <div class="form-group">
                    <label>确认密码</label>
                    <input type="password" name="confirm_password" required placeholder="请再次输入密码">
                </div>
                
                <div id="farmerFields" style="display: none;">
                    <div class="form-group">
                        <label>店铺名称</label>
                        <input type="text" name="store_name" id="storeName" placeholder="请输入店铺名称">
                    </div>
                    
                    <div class="form-group">
                        <label>所在地区</label>
                        <input type="text" name="location" id="location" placeholder="请输入所在地区">
                    </div>
                </div>
                
                <button type="submit" class="btn-login">注册</button>
            </form>
            
            <div class="login-footer">
                <p>已有账号？ <a href="login.php">立即登录</a></p>
                <p><a href="../index.php">返回首页</a></p>
            </div>
        </div>
    </div>
    
    <script>
    function toggleFarmerFields() {
        var userType = document.getElementById('userType').value;
        var farmerFields = document.getElementById('farmerFields');
        var storeName = document.getElementById('storeName');
        var location = document.getElementById('location');
        
        if(userType === 'farmer') {
            farmerFields.style.display = 'block';
            storeName.required = true;
            location.required = true;
        } else {
            farmerFields.style.display = 'none';
            storeName.required = false;
            location.required = false;
        }
    }
    </script>
</body>
</html>
