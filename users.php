<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
requireUserType('admin');

$db = Database::getInstance();
$pageTitle = '用户管理';

if(isset($_POST['toggle_status'])) {
    $userId = intval($_POST['user_id']);
    $currentStatus = intval($_POST['current_status']);
    $newStatus = $currentStatus ? 0 : 1;
    $db->update('users', ['status' => $newStatus], 'user_id = ?', [$userId]);
}

$users = $db->query("SELECT * FROM users ORDER BY created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?> - 菜禽直达</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/admin.css">
</head>
<body>
    <div class="admin-container">
        <aside class="admin-sidebar">
            <div class="sidebar-header">
                <h2>管理后台</h2>
                <p>系统管理员</p>
            </div>
            <nav class="sidebar-nav">
                <a href="dashboard.php">数据概览</a>
                <a href="users.php" class="active">用户管理</a>
                <a href="farmers.php">农户管理</a>
                <a href="products.php">商品管理</a>
                <a href="orders.php">订单管理</a>
                <a href="../pages/logout.php">退出登录</a>
            </nav>
        </aside>
        
        <main class="admin-main">
            <div class="page-header">
                <h1><?php echo $pageTitle; ?></h1>
                <a href="dashboard.php" class="btn-back">返回</a>
            </div>
            
            <div class="content-section">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>用户名</th>
                            <th>真实姓名</th>
                            <th>邮箱</th>
                            <th>用户类型</th>
                            <th>注册时间</th>
                            <th>状态</th>
                            <th>操作</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($users as $user): ?>
                        <tr>
                            <td><?php echo $user['user_id']; ?></td>
                            <td><?php echo htmlspecialchars($user['username']); ?></td>
                            <td><?php echo htmlspecialchars($user['real_name'] ?? '-'); ?></td>
                            <td><?php echo htmlspecialchars($user['email'] ?? '-'); ?></td>
                            <td>
                                <?php 
                                echo $user['user_type'] === 'admin' ? '管理员' : 
                                    ($user['user_type'] === 'farmer' ? '农户' : '普通用户');
                                ?>
                            </td>
                            <td><?php echo date('Y-m-d', strtotime($user['created_at'])); ?></td>
                            <td>
                                <span class="status-badge <?php echo $user['status'] ? 'active' : 'inactive'; ?>">
                                    <?php echo $user['status'] ? '正常' : '禁用'; ?>
                                </span>
                            </td>
                            <td>
                                <?php if($user['user_id'] != getUserId()): ?>
                                <form method="POST" style="display: inline;">
                                    <input type="hidden" name="user_id" value="<?php echo $user['user_id']; ?>">
                                    <input type="hidden" name="current_status" value="<?php echo $user['status']; ?>">
                                    <button type="submit" name="toggle_status" class="btn-action <?php echo $user['status'] ? 'btn-danger' : ''; ?>">
                                        <?php echo $user['status'] ? '禁用' : '启用'; ?>
                                    </button>
                                </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</body>
</html>
