<?php
$pageTitle = '购物车';
$extraCSS = ['css/cart.css'];
require_once __DIR__ . '/../includes/header.php';

$cart = getCart();
$cartProducts = [];
$total = 0;

if(!empty($cart)) {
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
}
?>

<section class="cart-section">
    <div class="container">
        <h1 class="page-title">购物车</h1>
        
        <?php if(empty($cartProducts)): ?>
        <div class="empty-cart">
            <p>购物车是空的</p>
            <a href="products.php" class="btn-continue">继续购物</a>
        </div>
        <?php else: ?>
        <div class="cart-content">
            <table class="cart-table">
                <thead>
                    <tr>
                        <th>商品信息</th>
                        <th>单价</th>
                        <th>数量</th>
                        <th>小计</th>
                        <th>操作</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($cartProducts as $item): ?>
                    <tr>
                        <td class="product-info">
                            <img src="../<?php echo htmlspecialchars($item['product']['image_url']); ?>" alt="<?php echo htmlspecialchars($item['product']['product_name']); ?>">
                            <div class="product-details">
                                <h3><?php echo htmlspecialchars($item['product']['product_name']); ?></h3>
                                <p><?php echo htmlspecialchars($item['product']['unit']); ?></p>
                            </div>
                        </td>
                        <td class="price">￥<?php echo number_format($item['product']['price'], 2); ?></td>
                        <td class="quantity">
                            <div class="quantity-control">
                                <button onclick="updateQuantity(<?php echo $item['product']['product_id']; ?>, <?php echo $item['quantity'] - 1; ?>)">-</button>
                                <input type="number" value="<?php echo $item['quantity']; ?>" readonly>
                                <button onclick="updateQuantity(<?php echo $item['product']['product_id']; ?>, <?php echo $item['quantity'] + 1; ?>)">+</button>
                            </div>
                        </td>
                        <td class="subtotal">￥<?php echo number_format($item['subtotal'], 2); ?></td>
                        <td class="actions">
                            <button class="btn-remove" onclick="removeItem(<?php echo $item['product']['product_id']; ?>)">删除</button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            
            <div class="cart-summary">
                <div class="summary-content">
                    <div class="total-row">
                        <span>商品总额：</span>
                        <span class="total-amount">￥<?php echo number_format($total, 2); ?></span>
                    </div>
                    <div class="cart-actions">
                        <a href="products.php" class="btn-continue">继续购物</a>
                        <?php if(isLoggedIn()): ?>
                        <a href="checkout.php" class="btn-checkout">去结算</a>
                        <?php else: ?>
                        <a href="login.php" class="btn-checkout">登录后结算</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>

<script>
function updateQuantity(productId, quantity) {
    if(quantity < 1) return;
    
    fetch('cart_action.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: 'action=update&product_id=' + productId + '&quantity=' + quantity
    })
    .then(response => response.json())
    .then(data => {
        if(data.success) {
            location.reload();
        }
    });
}

function removeItem(productId) {
    if(!confirm('确定要删除该商品吗？')) return;
    
    fetch('cart_action.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: 'action=remove&product_id=' + productId
    })
    .then(response => response.json())
    .then(data => {
        if(data.success) {
            location.reload();
        }
    });
}
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
