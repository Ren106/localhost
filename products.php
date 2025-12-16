<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
requireUserType('admin');

$db = Database::getInstance();
$pageTitle = '商品管理';

$products = $db->query(
    "SELECT p.*, f.store_name FROM products p 
    JOIN farmers f ON p.farmer_id = f.farmer_id 
    ORDER BY p.created_at DESC"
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
                <a href="farmers.php">农户管理</a>
                <a href="products.php" class="active">商品管理</a>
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
                            <th>商品名称</th>
                            <th>店铺</th>
                            <th>价格</th>
                            <th>库存</th>
                            <th>状态</th>
                            <th>创建时间</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($products as $product): ?>
                        <tr>
                            <td><?php echo $product['product_id']; ?></td>
                            <td><?php echo htmlspecialchars($product['product_name']); ?></td>
                            <td><?php echo htmlspecialchars($product['store_name']); ?></td>
                            <td>￥<?php echo number_format($product['price'], 2); ?></td>
                            <td><?php echo $product['stock']; ?></td>
                            <td>
                                <span class="status-badge <?php echo $product['status']; ?>">
                                    <?php echo $product['status'] === 'active' ? '在售' : '下架'; ?>
                                </span>
                            </td>
                            <td><?php echo date('Y-m-d', strtotime($product['created_at'])); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</body>
</html>
