<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
requireLogin();
requireUserType('user');

$db = Database::getInstance();
$pageTitle = '订单成功';
require_once __DIR__ . '/../includes/header.php';

$orderNumber = $_GET['order_number'] ?? '';

if(!$orderNumber) {
    header('Location: orders.php');
    exit;
}

$order = $db->selectOne('orders', 'order_number = ? AND user_id = ?', [$orderNumber, getUserId()]);

if(!$order) {
    header('Location: orders.php');
    exit;
}
?>

<section class="success-section">
    <div class="container">
        <div class="success-header">
            <div class="success-icon">✓</div>
            <h1>订单提交成功！</h1>
            <p class="order-number">订单号：<?php echo htmlspecialchars($orderNumber); ?></p>
            <p class="success-message">感谢您的购买，我们会尽快为您配送</p>
        </div>
        
        <div class="success-content">
            <div class="order-info-card">
                <h3>订单信息</h3>
                <div class="info-row">
                    <span class="label">订单金额</span>
                    <span class="value amount">￥<?php echo number_format($order['total_amount'], 2); ?></span>
                </div>
                <div class="info-row">
                    <span class="label">订单状态</span>
                    <span class="value">待确认</span>
                </div>
                <div class="info-row">
                    <span class="label">下单时间</span>
                    <span class="value"><?php echo date('Y-m-d H:i:s'); ?></span>
                </div>
            </div>
            
            <div class="delivery-info-card">
                <h3>收货信息</h3>
                <div class="info-row">
                    <span class="label">收货人</span>
                    <span class="value"><?php echo htmlspecialchars($order['recipient_name']); ?></span>
                </div>
                <div class="info-row">
                    <span class="label">联系电话</span>
                    <span class="value"><?php echo htmlspecialchars($order['recipient_phone']); ?></span>
                </div>
                <div class="info-row">
                    <span class="label">收货地址</span>
                    <span class="value"><?php echo htmlspecialchars($order['shipping_address']); ?></span>
                </div>
            </div>
        </div>
        
        <div class="action-buttons">
            <a href="orders.php" class="btn-view-order">查看订单</a>
            <a href="products.php" class="btn-continue-shopping">继续购物</a>
        </div>
    </div>
</section>

<style>
.success-section {
    padding: 60px 0;
    background-color: #f5f5f5;
    min-height: 70vh;
}

.success-section .container {
    max-width: 1200px;
}

.success-header {
    text-align: center;
    margin-bottom: 50px;
}

.success-icon {
    width: 80px;
    height: 80px;
    background-color: #7CB342;
    color: #ffffff;
    font-size: 48px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
}

.success-header h1 {
    font-size: 32px;
    color: #333333;
    margin-bottom: 15px;
}

.order-number {
    font-size: 18px;
    color: #7CB342;
    font-weight: 600;
    margin-bottom: 10px;
}

.success-message {
    font-size: 16px;
    color: #666666;
}

.success-content {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 30px;
    margin-bottom: 40px;
}

.order-info-card,
.delivery-info-card {
    background: #ffffff;
    padding: 30px;
    border-radius: 8px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
}

.order-info-card h3,
.delivery-info-card h3 {
    font-size: 20px;
    color: #333333;
    margin-bottom: 25px;
    padding-bottom: 15px;
    border-bottom: 2px solid #7CB342;
}

.info-row {
    display: flex;
    justify-content: space-between;
    padding: 15px 0;
    border-bottom: 1px solid #f0f0f0;
}

.info-row:last-child {
    border-bottom: none;
}

.info-row .label {
    font-size: 15px;
    color: #666666;
}

.info-row .value {
    font-size: 15px;
    color: #333333;
    font-weight: 500;
    text-align: right;
}

.info-row .amount {
    font-size: 24px;
    color: #FF6347;
    font-weight: 700;
}

.action-buttons {
    display: flex;
    gap: 20px;
    justify-content: center;
}

.btn-view-order,
.btn-continue-shopping {
    padding: 14px 40px;
    border-radius: 4px;
    text-decoration: none;
    font-size: 16px;
    font-weight: 600;
    transition: all 0.3s;
}

.btn-view-order {
    background-color: #7CB342;
    color: #ffffff;
}

.btn-view-order:hover {
    background-color: #689F38;
}

.btn-continue-shopping {
    background-color: #ffffff;
    color: #7CB342;
    border: 2px solid #7CB342;
}

.btn-continue-shopping:hover {
    background-color: #7CB342;
    color: #ffffff;
}

@media (max-width: 768px) {
    .success-content {
        grid-template-columns: 1fr;
    }
}
</style>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
