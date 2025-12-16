<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
requireUserType('admin');

$db = Database::getInstance();
$pageTitle = '农户管理';

if(isset($_POST['approve_farmer'])) {
    $farmerId = intval($_POST['farmer_id']);
    $db->update('farmers', ['certification_status' => 'approved'], 'farmer_id = ?', [$farmerId]);
}

if(isset($_POST['reject_farmer'])) {
    $farmerId = intval($_POST['farmer_id']);
    $db->update('farmers', ['certification_status' => 'rejected'], 'farmer_id = ?', [$farmerId]);
}

$farmers = $db->query(
    "SELECT f.*, u.username, u.real_name FROM farmers f 
    JOIN users u ON f.user_id = u.user_id 
    ORDER BY f.created_at DESC"
)->fetchAll();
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
                <a href="users.php">用户管理</a>
                <a href="farmers.php" class="active">农户管理</a>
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
                            <th>店铺名称</th>
                            <th>店主</th>
                            <th>所在地</th>
                            <th>认证状态</th>
                            <th>注册时间</th>
                            <th>操作</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($farmers as $farmer): ?>
                        <tr>
                            <td><?php echo $farmer['farmer_id']; ?></td>
                            <td><?php echo htmlspecialchars($farmer['store_name']); ?></td>
                            <td><?php echo htmlspecialchars($farmer['real_name'] ?? $farmer['username']); ?></td>
                            <td><?php echo htmlspecialchars($farmer['location']); ?></td>
                            <td>
                                <span class="status-badge <?php echo $farmer['certification_status']; ?>">
                                    <?php 
                                    $statusMap = [
                                        'approved' => '已认证',
                                        'pending' => '待审核',
                                        'rejected' => '未通过'
                                    ];
                                    echo $statusMap[$farmer['certification_status']];
                                    ?>
                                </span>
                            </td>
                            <td><?php echo date('Y-m-d', strtotime($farmer['created_at'])); ?></td>
                            <td>
                                <?php if($farmer['certification_status'] !== 'approved'): ?>
                                <form method="POST" style="display: inline;">
                                    <input type="hidden" name="farmer_id" value="<?php echo $farmer['farmer_id']; ?>">
                                    <button type="submit" name="approve_farmer" class="btn-action">通过</button>
                                </form>
                                <?php endif; ?>
                                <?php if($farmer['certification_status'] !== 'rejected'): ?>
                                <form method="POST" style="display: inline;">
                                    <input type="hidden" name="farmer_id" value="<?php echo $farmer['farmer_id']; ?>">
                                    <button type="submit" name="reject_farmer" class="btn-action btn-danger">拒绝</button>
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
