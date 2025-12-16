<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
requireLogin();
requireUserType('user');

$db = Database::getInstance();
$pageTitle = '订单结算';
$extraCSS = ['css/checkout.css'];
require_once __DIR__ . '/../includes/header.php';

$cart = getCart();

if(empty($cart)) {
    header('Location: cart.php');
    exit;
}

$cartProducts = [];
$total = 0;

$productIds = array_keys($cart);
$placeholders = implode(',', array_fill(0, count($productIds), '?'));
$sql = "SELECT * FROM products WHERE product_id IN ($placeholders)";
$products = $db->query($sql, $productIds)->fetchAll();

foreach($products as $product) {
    $productId = $product['product_id'];
    $quantity = $cart[$productId]['quantity'];
    $subtotal = $product['price'] * $quantity;
    $total += $subtotal;
    
    $cartProducts[] = [
        'product' => $product,
        'quantity' => $quantity,
        'subtotal' => $subtotal
    ];
}

$user = $db->selectOne('users', 'user_id = ?', [getUserId()]);

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $recipientName = trim($_POST['recipient_name'] ?? '');
    $recipientPhone = trim($_POST['recipient_phone'] ?? '');
    $shippingAddress = trim($_POST['shipping_address'] ?? '');
    $orderNote = trim($_POST['order_note'] ?? '');
    
    if(empty($recipientName) || empty($recipientPhone) || empty($shippingAddress)) {
        $error = '请填写完整的收货信息';
    } else {
        try {
            $orderNumber = generateOrderNumber();
            
            $db->insert('orders', [
                'user_id' => getUserId(),
                'order_number' => $orderNumber,
                'total_amount' => $total,
                'recipient_name' => $recipientName,
                'recipient_phone' => $recipientPhone,
                'shipping_address' => $shippingAddress,
                'order_note' => $orderNote,
                'status' => 'pending'
            ]);
            
            $orderId = $db->lastInsertId();
            
            foreach($cartProducts as $item) {
                $db->insert('order_items', [
                    'order_id' => $orderId,
                    'product_id' => $item['product']['product_id'],
                    'quantity' => $item['quantity'],
                    'price' => $item['product']['price'],
                    'subtotal' => $item['subtotal']
                ]);
            }
            
            clearCart();
            
            header('Location: order-success.php?order_number=' . $orderNumber);
            exit;
        } catch(Exception $e) {
            $error = '订单提交失败，请稍后再试';
        }
    }
}
?>

<section class="checkout-section">
    <div class="container">
        <h1 class="page-title">订单结算</h1>
        
        <?php if(isset($error)): ?>
        <div class="error-message"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <form method="POST" class="checkout-form">
            <div class="checkout-content">
                <div class="shipping-info">
                    <h2>收货信息</h2>
                    <div class="form-group">
                        <label>收货人姓名</label>
                        <input type="text" name="recipient_name" required value="<?php echo htmlspecialchars($user['real_name'] ?? ''); ?>">
                    </div>
                    <div class="form-group">
                        <label>联系电话</label>
                        <input type="tel" name="recipient_phone" required value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>">
                    </div>
                    <div class="form-group">
                        <label>收货地址</label>
                        <textarea name="shipping_address" required rows="3"><?php echo htmlspecialchars($user['address'] ?? ''); ?></textarea>
                    </div>
                    <div class="form-group">
                        <label>订单备注</label>
                        <textarea name="order_note" rows="3" placeholder="选填"></textarea>
                    </div>
                </div>
                
                <div class="order-summary">
                    <h2>订单商品</h2>
                    <div class="order-items">
                        <?php foreach($cartProducts as $item): ?>
                        <div class="order-item">
                            <img src="../<?php echo htmlspecialchars($item['product']['image_url']); ?>" alt="">
                            <div class="item-info">
                                <h4><?php echo htmlspecialchars($item['product']['product_name']); ?></h4>
                                <p>￥<?php echo number_format($item['product']['price'], 2); ?> × <?php echo $item['quantity']; ?></p>
                            </div>
                            <div class="item-subtotal">￥<?php echo number_format($item['subtotal'], 2); ?></div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <div class="order-total">
                        <div class="total-row">
                            <span>商品总额</span>
                            <span>￥<?php echo number_format($total, 2); ?></span>
                        </div>
                        <div class="total-row">
                            <span>配送费</span>
                            <span>免费</span>
                        </div>
                        <div class="total-row final-total">
                            <span>应付总额</span>
                            <span>￥<?php echo number_format($total, 2); ?></span>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn-submit-order">提交订单</button>
                </div>
            </div>
        </form>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
