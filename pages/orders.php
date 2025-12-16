<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
requireLogin();
requireUserType('user');

$db = Database::getInstance();
$pageTitle = '我的订单';
require_once __DIR__ . '/../includes/header.php';

$orders = $db->query(
    "SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC",
    [getUserId()]
)->fetchAll();
?>

<section class="orders-section">
    <div class="container">
        <h1 class="page-title">我的订单</h1>
        
        <?php if(empty($orders)): ?>
        <div class="empty-orders">
            <p>暂无订单</p>
            <a href="products.php" class="btn-continue">去购物</a>
        </div>
        <?php else: ?>
        <div class="orders-list">
            <?php foreach($orders as $order): ?>
            <?php
            $orderItems = $db->query(
                "SELECT oi.*, p.product_name, p.image_url FROM order_items oi 
                JOIN products p ON oi.product_id = p.product_id 
                WHERE oi.order_id = ?",
                [$order['order_id']]
            )->fetchAll();
            ?>
            <div class="order-card">
                <div class="order-header">
                    <div class="order-info">
                        <span class="order-number">订单号：<?php echo htmlspecialchars($order['order_number']); ?></span>
                        <span class="order-date"><?php echo date('Y-m-d H:i', strtotime($order['created_at'])); ?></span>
                    </div>
                    <div class="order-status">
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
                    </div>
                </div>
                
                <div class="order-items">
                    <?php foreach($orderItems as $item): ?>
                    <div class="order-item">
                        <img src="../<?php echo htmlspecialchars($item['image_url']); ?>" alt="<?php echo htmlspecialchars($item['product_name']); ?>">
                        <div class="item-details">
                            <h4><?php echo htmlspecialchars($item['product_name']); ?></h4>
                            <p>￥<?php echo number_format($item['price'], 2); ?> × <?php echo $item['quantity']; ?></p>
                        </div>
                        <div class="item-subtotal">￥<?php echo number_format($item['subtotal'], 2); ?></div>
                    </div>
                    <?php endforeach; ?>
                </div>
                
                <div class="order-footer">
                    <div class="order-address">
                        <strong>收货信息：</strong>
                        <?php echo htmlspecialchars($order['recipient_name']); ?> 
                        <?php echo htmlspecialchars($order['recipient_phone']); ?><br>
                        <?php echo htmlspecialchars($order['shipping_address']); ?>
                    </div>
                    <div class="order-total">
                        <span>订单总额：</span>
                        <span class="total-amount">￥<?php echo number_format($order['total_amount'], 2); ?></span>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</section>

<style>
.orders-section {
    padding: 40px 0;
    background-color: #f5f5f5;
    min-height: 60vh;
}

.page-title {
    font-size: 28px;
    color: #333333;
    margin-bottom: 30px;
}

.empty-orders {
    text-align: center;
    padding: 60px 20px;
    background: #ffffff;
    border-radius: 8px;
}

.empty-orders p {
    font-size: 18px;
    color: #666666;
    margin-bottom: 20px;
}

.btn-continue {
    display: inline-block;
    padding: 12px 30px;
    background-color: #7CB342;
    color: #ffffff;
    text-decoration: none;
    border-radius: 4px;
    transition: background-color 0.3s;
}

.btn-continue:hover {
    background-color: #689F38;
}

.orders-list {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.order-card {
    background: #ffffff;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 2px 4px rgba(0,0,0,0.05);
}

.order-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 15px 20px;
    background-color: #f9f9f9;
    border-bottom: 1px solid #e0e0e0;
}

.order-info {
    display: flex;
    gap: 20px;
}

.order-number {
    font-weight: 600;
    color: #333333;
}

.order-date {
    color: #666666;
    font-size: 14px;
}

.order-status {
    padding: 5px 15px;
    background-color: #7CB342;
    color: #ffffff;
    border-radius: 4px;
    font-size: 14px;
}

.order-items {
    padding: 20px;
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

.order-item img {
    width: 80px;
    height: 80px;
    object-fit: cover;
    border-radius: 4px;
}

.item-details {
    flex: 1;
}

.item-details h4 {
    font-size: 16px;
    color: #333333;
    margin-bottom: 8px;
}

.item-details p {
    color: #666666;
    font-size: 14px;
}

.item-subtotal {
    font-size: 18px;
    color: #8B4513;
    font-weight: 600;
}

.order-footer {
    display: flex;
    justify-content: space-between;
    align-items: flex-end;
    padding: 15px 20px;
    background-color: #f9f9f9;
    border-top: 1px solid #e0e0e0;
}

.order-address {
    font-size: 14px;
    color: #666666;
    line-height: 1.6;
}

.order-total {
    text-align: right;
}

.total-amount {
    font-size: 24px;
    color: #8B4513;
    font-weight: 700;
    margin-left: 10px;
}
</style>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
