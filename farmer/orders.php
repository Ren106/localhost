<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
requireUserType('farmer');

$db = Database::getInstance();
$pageTitle = '订单管理';

$farmer = $db->query(
    "SELECT farmer_id, store_name FROM farmers WHERE user_id = ?",
    [getUserId()]
)->fetch();

// 获取该农户的所有订单
$orders = $db->query(
    "SELECT DISTINCT o.*, u.username, u.phone 
    FROM orders o
    JOIN order_items oi ON o.order_id = oi.order_id
    JOIN products p ON oi.product_id = p.product_id
    JOIN users u ON o.user_id = u.user_id
    WHERE p.farmer_id = ?
    ORDER BY o.created_at DESC",
    [$farmer['farmer_id']]
)->fetchAll();

// 为每个订单获取商品详情
foreach($orders as &$order) {
    $order['items'] = $db->query(
        "SELECT oi.*, p.product_name, p.image_url, p.unit
        FROM order_items oi
        JOIN products p ON oi.product_id = p.product_id
        WHERE oi.order_id = ? AND p.farmer_id = ?",
        [$order['order_id'], $farmer['farmer_id']]
    )->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?> - 菜禽直达</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/admin.css">
    <style>
        .order-card {
            background: #ffffff;
            border-radius: 8px;
            margin-bottom: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        
        .order-header {
            background: #f5f5f5;
            padding: 15px 20px;
            border-bottom: 1px solid #e0e0e0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .order-number {
            font-weight: 600;
            color: #333;
        }
        
        .order-time {
            color: #666;
            font-size: 14px;
        }
        
        .order-body {
            padding: 20px;
        }
        
        .order-items {
            margin-bottom: 20px;
        }
        
        .order-item {
            display: flex;
            gap: 15px;
            padding: 15px 0;
            border-bottom: 1px solid #f0f0f0;
        }
        
        .order-item:last-child {
            border-bottom: none;
        }
        
        .item-image {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 4px;
        }
        
        .item-info {
            flex: 1;
        }
        
        .item-name {
            font-weight: 600;
            margin-bottom: 5px;
        }
        
        .item-spec {
            color: #666;
            font-size: 14px;
        }
        
        .item-quantity {
            color: #666;
            margin-right: 20px;
        }
        
        .item-price {
            color: #F44336;
            font-weight: 600;
        }
        
        .order-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 15px;
            border-top: 1px solid #f0f0f0;
        }
        
        .order-info {
            flex: 1;
        }
        
        .info-row {
            display: flex;
            gap: 30px;
            margin-bottom: 8px;
            font-size: 14px;
        }
        
        .info-label {
            color: #666;
        }
        
        .info-value {
            color: #333;
        }
        
        .order-total {
            font-size: 16px;
            margin-bottom: 10px;
        }
        
        .total-amount {
            color: #F44336;
            font-size: 20px;
            font-weight: 700;
        }
        
        .order-actions {
            display: flex;
            gap: 10px;
        }
        
        .btn-ship {
            padding: 8px 20px;
            background-color: #7CB342;
            color: #ffffff;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
            transition: all 0.3s;
        }
        
        .btn-ship:hover {
            background-color: #689F38;
        }
        
        .btn-ship:disabled {
            background-color: #ccc;
            cursor: not-allowed;
        }
        
        .status-badge {
            padding: 5px 12px;
            border-radius: 4px;
            font-size: 13px;
            font-weight: 600;
        }
        
        .status-badge.pending {
            background-color: #FFF3E0;
            color: #F57C00;
        }
        
        .status-badge.shipping {
            background-color: #E3F2FD;
            color: #1976D2;
        }
        
        .status-badge.completed {
            background-color: #E8F5E9;
            color: #388E3C;
        }
        
        .status-badge.cancelled {
            background-color: #FFEBEE;
            color: #D32F2F;
        }
        
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #999;
        }
        
        .empty-state i {
            font-size: 64px;
            margin-bottom: 20px;
            color: #ddd;
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <aside class="admin-sidebar">
            <div class="sidebar-header">
                <h2>农户中心</h2>
                <p><?php echo htmlspecialchars($farmer['store_name']); ?></p>
            </div>
            <nav class="sidebar-nav">
                <a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> 工作台</a>
                <a href="products.php"><i class="fas fa-box"></i> 商品管理</a>
                <a href="add-product.php"><i class="fas fa-plus-circle"></i> 添加商品</a>
                <a href="orders.php" class="active"><i class="fas fa-shopping-cart"></i> 订单管理</a>
                <a href="store-info.php"><i class="fas fa-store"></i> 店铺信息</a>
                <a href="../pages/logout.php"><i class="fas fa-sign-out-alt"></i> 退出登录</a>
            </nav>
        </aside>
        
        <main class="admin-main">
            <div class="page-header">
                <h1>订单管理</h1>
                <a href="dashboard.php" class="btn-back">返回工作台</a>
            </div>
            
            <div class="content-section">
                <?php if(empty($orders)): ?>
                    <div class="empty-state">
                        <i class="fas fa-shopping-cart"></i>
                        <p>暂无订单</p>
                    </div>
                <?php else: ?>
                    <?php foreach($orders as $order): ?>
                        <div class="order-card">
                            <div class="order-header">
                                <div>
                                    <span class="order-number">订单号：<?php echo htmlspecialchars($order['order_number']); ?></span>
                                    <span class="order-time" style="margin-left: 20px;">
                                        <i class="far fa-clock"></i> <?php echo date('Y-m-d H:i', strtotime($order['created_at'])); ?>
                                    </span>
                                </div>
                                <span class="status-badge <?php echo $order['status']; ?>">
                                    <?php 
                                    $statusText = [
                                        'pending' => '待发货',
                                        'confirmed' => '已确认',
                                        'shipping' => '已发货',
                                        'completed' => '已完成',
                                        'cancelled' => '已取消'
                                    ];
                                    echo $statusText[$order['status']] ?? $order['status'];
                                    ?>
                                </span>
                            </div>
                            
                            <div class="order-body">
                                <div class="order-items">
                                    <?php foreach($order['items'] as $item): ?>
                                        <div class="order-item">
                                            <img src="../<?php echo htmlspecialchars($item['image_url']); ?>" 
                                                 alt="<?php echo htmlspecialchars($item['product_name']); ?>" 
                                                 class="item-image">
                                            <div class="item-info">
                                                <div class="item-name"><?php echo htmlspecialchars($item['product_name']); ?></div>
                                                <div class="item-spec"><?php echo htmlspecialchars($item['unit']); ?></div>
                                            </div>
                                            <div style="text-align: right;">
                                                <div class="item-quantity">x <?php echo $item['quantity']; ?></div>
                                                <div class="item-price">￥<?php echo number_format($item['price'], 2); ?></div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                                
                                <div class="order-footer">
                                    <div class="order-info">
                                        <div class="info-row">
                                            <span class="info-label">收货人：</span>
                                            <span class="info-value"><?php echo htmlspecialchars($order['recipient_name']); ?></span>
                                            <span class="info-label">电话：</span>
                                            <span class="info-value"><?php echo htmlspecialchars($order['recipient_phone']); ?></span>
                                        </div>
                                        <div class="info-row">
                                            <span class="info-label">收货地址：</span>
                                            <span class="info-value"><?php echo htmlspecialchars($order['shipping_address']); ?></span>
                                        </div>
                                    </div>
                                    <div style="text-align: right;">
                                        <div class="order-total">
                                            订单金额：<span class="total-amount">￥<?php echo number_format($order['total_amount'], 2); ?></span>
                                        </div>
                                        <div class="order-actions">
                                            <?php if($order['status'] === 'pending'): ?>
                                                <button class="btn-ship" onclick="shipOrder('<?php echo $order['order_id']; ?>')">
                                                    <i class="fas fa-shipping-fast"></i> 立即发货
                                                </button>
                                            <?php elseif($order['status'] === 'shipping'): ?>
                                                <button class="btn-ship" disabled>
                                                    <i class="fas fa-check"></i> 已发货
                                                </button>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </main>
    </div>

    <script>
    function shipOrder(orderId) {
        if(!confirm('确认要发货吗？')) {
            return;
        }
        
        fetch('ship-order.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: 'order_id=' + orderId
        })
        .then(response => response.json())
        .then(data => {
            if(data.success) {
                alert('发货成功！');
                location.reload();
            } else {
                alert(data.message || '发货失败');
            }
        })
        .catch(error => {
            alert('操作失败，请重试');
        });
    }
    </script>
</body>
</html>
