<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
requireUserType('admin');

$db = Database::getInstance();
$pageTitle = '订单管理';

$orders = $db->query(
    "SELECT o.*, u.username FROM orders o 
    JOIN users u ON o.user_id = u.user_id 
    ORDER BY o.created_at DESC"
)->fetchAll();
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?> - 绿野农场</title>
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
                <a href="farmers.php">农户管理</a>
                <a href="products.php">商品管理</a>
                <a href="orders.php" class="active">订单管理</a>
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
                            <th>订单号</th>
                            <th>用户</th>
                            <th>收货人</th>
                            <th>联系电话</th>
                            <th>金额</th>
                            <th>状态</th>
                            <th>创建时间</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(empty($orders)): ?>
                        <tr>
                            <td colspan="7" style="text-align: center; padding: 40px; color: #666;">暂无订单</td>
                        </tr>
                        <?php else: ?>
                        <?php foreach($orders as $order): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($order['order_number']); ?></td>
                            <td><?php echo htmlspecialchars($order['username']); ?></td>
                            <td><?php echo htmlspecialchars($order['recipient_name']); ?></td>
                            <td><?php echo htmlspecialchars($order['recipient_phone']); ?></td>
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
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</body>
</html>
