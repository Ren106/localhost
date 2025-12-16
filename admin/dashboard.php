<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
requireUserType('admin');

$db = Database::getInstance();
$pageTitle = '管理员后台';

$stats = [
    'total_users' => $db->query("SELECT COUNT(*) as count FROM users")->fetch()['count'],
    'total_farmers' => $db->query("SELECT COUNT(*) as count FROM farmers")->fetch()['count'],
    'total_products' => $db->query("SELECT COUNT(*) as count FROM products")->fetch()['count'],
    'total_orders' => $db->query("SELECT COUNT(*) as count FROM orders")->fetch()['count']
];

$recentUsers = $db->query("SELECT * FROM users ORDER BY created_at DESC LIMIT 10")->fetchAll();
$recentOrders = $db->query(
    "SELECT o.*, u.username FROM orders o 
    JOIN users u ON o.user_id = u.user_id 
    ORDER BY o.created_at DESC LIMIT 10"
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
                <a href="dashboard.php" class="active">数据概览</a>
                <a href="users.php">用户管理</a>
                <a href="farmers.php">农户管理</a>
                <a href="products.php">商品管理</a>
                <a href="orders.php">订单管理</a>
                <a href="../pages/logout.php">退出登录</a>
            </nav>
        </aside>
        
        <main class="admin-main">
            <div class="page-header">
                <h1>数据概览</h1>
                <a href="../index.php" class="btn-back">返回首页</a>
            </div>
            
            <div class="stats-grid">
                <div class="stat-card">
                    <h3>总用户数</h3>
                    <p class="stat-number"><?php echo $stats['total_users']; ?></p>
                </div>
                <div class="stat-card">
                    <h3>农户数量</h3>
                    <p class="stat-number"><?php echo $stats['total_farmers']; ?></p>
                </div>
                <div class="stat-card">
                    <h3>商品总数</h3>
                    <p class="stat-number"><?php echo $stats['total_products']; ?></p>
                </div>
                <div class="stat-card">
                    <h3>订单总数</h3>
                    <p class="stat-number"><?php echo $stats['total_orders']; ?></p>
                </div>
            </div>
            
            <div class="content-section">
                <h2>最近注册用户</h2>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>用户名</th>
                            <th>真实姓名</th>
                            <th>用户类型</th>
                            <th>注册时间</th>
                            <th>状态</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($recentUsers as $user): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($user['username']); ?></td>
                            <td><?php echo htmlspecialchars($user['real_name'] ?? '-'); ?></td>
                            <td>
                                <?php 
                                echo $user['user_type'] === 'admin' ? '管理员' : 
                                    ($user['user_type'] === 'farmer' ? '农户' : '普通用户');
                                ?>
                            </td>
                            <td><?php echo date('Y-m-d H:i', strtotime($user['created_at'])); ?></td>
                            <td>
                                <span class="status-badge <?php echo $user['status'] ? 'active' : 'inactive'; ?>">
                                    <?php echo $user['status'] ? '正常' : '禁用'; ?>
                                </span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            
            <div class="content-section">
                <h2>最近订单</h2>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>订单号</th>
                            <th>用户</th>
                            <th>金额</th>
                            <th>状态</th>
                            <th>创建时间</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($recentOrders as $order): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($order['order_number']); ?></td>
                            <td><?php echo htmlspecialchars($order['username']); ?></td>
                            <td>￥<?php echo number_format($order['total_amount'], 2); ?></td>
                            <td>
                                <span class="status-badge">
                                    <?php 
                                    $statusMap = [
                                        'pending' => '待确认',
                                        'confirmed' => '已确认',
                                        'shipping' => '配送中',
                                        'completed' => '已完成',
                                        'cancelled' => '已取消'
                                    ];
                                    echo $statusMap[$order['status']] ?? $order['status'];
                                    ?>
                                </span>
                            </td>
                            <td><?php echo date('Y-m-d H:i', strtotime($order['created_at'])); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</body>
</html>
