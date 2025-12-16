<?php
$pageTitle = '商品详情';
$extraCSS = ['css/product-detail.css'];
require_once __DIR__ . '/../includes/header.php';

$productId = intval($_GET['id'] ?? 0);

if(!$productId) {
    header('Location: products.php');
    exit;
}

$product = $db->query(
    "SELECT p.*, f.store_name, c.category_name FROM products p 
    JOIN farmers f ON p.farmer_id = f.farmer_id 
    LEFT JOIN categories c ON p.category_id = c.category_id 
    WHERE p.product_id = ? AND p.status = 'active'",
    [$productId]
)->fetch();

if(!$product) {
    header('Location: products.php');
    exit;
}

$relatedProducts = $db->query(
    "SELECT * FROM products 
    WHERE category_id = ? AND product_id != ? AND status = 'active' 
    LIMIT 4",
    [$product['category_id'], $productId]
)->fetchAll();
?>

<section class="breadcrumb">
    <div class="container">
        <a href="../index.php">首页</a>
        <span class="separator">></span>
        <a href="products.php">全部商品</a>
        <span class="separator">></span>
        <a href="products.php?category=<?php echo $product['category_id']; ?>"><?php echo htmlspecialchars($product['category_name']); ?></a>
        <span class="separator">></span>
        <span class="current"><?php echo htmlspecialchars($product['product_name']); ?></span>
    </div>
</section>

<section class="product-detail">
    <div class="container">
        <div class="product-main">
            <div class="product-gallery">
                <div class="main-image">
                    <img id="mainImage" src="../<?php echo htmlspecialchars($product['image_url']); ?>" alt="<?php echo htmlspecialchars($product['product_name']); ?>">
                    <?php if($product['original_price']): ?>
                    <div class="product-badge hot">热销</div>
                    <?php endif; ?>
                </div>
                
                <div class="service-promise">
                    <div class="promise-item">
                        <span class="promise-icon"><i class="fas fa-check-circle"></i></span>
                        <span class="promise-text">新鲜保证</span>
                    </div>
                    <div class="promise-item">
                        <span class="promise-icon"><i class="fas fa-check-circle"></i></span>
                        <span class="promise-text">品质保障</span>
                    </div>
                    <div class="promise-item">
                        <span class="promise-icon"><i class="fas fa-check-circle"></i></span>
                        <span class="promise-text">极速配送</span>
                    </div>
                    <div class="promise-item">
                        <span class="promise-icon"><i class="fas fa-check-circle"></i></span>
                        <span class="promise-text">无忧退换</span>
                    </div>
                    <div class="promise-item">
                        <span class="promise-icon"><i class="fas fa-shield-alt"></i></span>
                        <span class="promise-text">正品保障</span>
                    </div>
                    <div class="promise-item">
                        <span class="promise-icon"><i class="fas fa-snowflake"></i></span>
                        <span class="promise-text">冷链运输</span>
                    </div>
                    <div class="promise-item">
                        <span class="promise-icon"><i class="fas fa-clock"></i></span>
                        <span class="promise-text">当日达</span>
                    </div>
                    <div class="promise-item">
                        <span class="promise-icon"><i class="fas fa-headset"></i></span>
                        <span class="promise-text">7x24客服</span>
                    </div>
                </div>
            </div>

            <div class="product-summary">
                <div class="merchant-info">
                    <span class="merchant-label">商户：</span>
                    <span class="merchant-name"><?php echo htmlspecialchars($product['store_name']); ?></span>
                    <span class="merchant-badge">官方认证</span>
                </div>
                <h1 class="product-title"><?php echo htmlspecialchars($product['product_name']); ?></h1>
                <p class="product-subtitle"><?php echo htmlspecialchars($product['description']); ?></p>
                
                <div class="product-rating-section">
                    <div class="rating-stars">
                        <span class="stars">★★★★★</span>
                        <span class="rating-score">4.9分</span>
                    </div>
                    <div class="rating-info">
                        <span class="reviews-count"><?php echo rand(50, 200); ?>条评价</span>
                        <span class="sales-count">月销量：<?php echo rand(100, 999); ?>件</span>
                    </div>
                </div>

                <div class="price-section">
                    <div class="price-main">
                        <span class="current-price">￥<?php echo number_format($product['price'], 2); ?></span>
                        <?php if($product['original_price']): ?>
                        <span class="original-price">￥<?php echo number_format($product['original_price'], 2); ?></span>
                        <?php endif; ?>
                    </div>
                    <div class="price-info">
                        <span class="unit-price"><?php echo htmlspecialchars($product['unit']); ?></span>
                        <?php if($product['original_price']): ?>
                        <span class="discount-tag">限时特惠</span>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="product-meta">
                    <div class="meta-item">
                        <span class="meta-label">产地：</span>
                        <span class="meta-value"><?php echo htmlspecialchars($product['origin']); ?></span>
                    </div>
                    <div class="meta-item">
                        <span class="meta-label">保质期：</span>
                        <span class="meta-value"><?php echo htmlspecialchars($product['shelf_life']); ?></span>
                    </div>
                    <div class="meta-item">
                        <span class="meta-label">配送：</span>
                        <span class="meta-value">当日达 · 冷链配送</span>
                    </div>
                </div>

                <div class="quantity-section">
                    <div class="quantity-label">数量：</div>
                    <div class="quantity-control">
                        <button class="quantity-btn minus" onclick="changeQuantity(-1)">-</button>
                        <input type="number" class="quantity-input" id="quantity" value="1" min="1" max="<?php echo $product['stock']; ?>">
                        <button class="quantity-btn plus" onclick="changeQuantity(1)">+</button>
                    </div>
                    <span class="stock-info">库存：<?php echo $product['stock']; ?>件</span>
                </div>

                <div class="action-buttons">
                    <button class="btn-add-cart" onclick="addToCart()"><i class="fas fa-shopping-cart"></i> 加入购物车</button>
                    <button class="btn-buy-now" onclick="buyNow()"><i class="fas fa-bolt"></i> 立即购买</button>
                </div>
            </div>
        </div>

        <div class="product-tabs">
            <div class="tab-headers">
                <button class="tab-header active" data-tab="description">商品详情</button>
                <button class="tab-header" data-tab="specs">产品参数</button>
            </div>

            <div class="tab-content active" id="description">
                <div class="detail-section">
                    <h3>产品介绍</h3>
                    <p><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>
                    <?php if($product['specifications']): ?>
                    <p><?php echo nl2br(htmlspecialchars($product['specifications'])); ?></p>
                    <?php endif; ?>
                </div>
            </div>

            <div class="tab-content" id="specs">
                <table class="specs-table">
                    <tr>
                        <td class="spec-label">商品名称</td>
                        <td class="spec-value"><?php echo htmlspecialchars($product['product_name']); ?></td>
                    </tr>
                    <tr>
                        <td class="spec-label">产地</td>
                        <td class="spec-value"><?php echo htmlspecialchars($product['origin']); ?></td>
                    </tr>
                    <tr>
                        <td class="spec-label">规格</td>
                        <td class="spec-value"><?php echo htmlspecialchars($product['unit']); ?></td>
                    </tr>
                    <tr>
                        <td class="spec-label">保质期</td>
                        <td class="spec-value"><?php echo htmlspecialchars($product['shelf_life']); ?></td>
                    </tr>
                </table>
            </div>
        </div>

        <?php if(!empty($relatedProducts)): ?>
        <div class="recommended-products">
            <h2 class="section-title">相关推荐</h2>
            <div class="products-grid">
                <?php foreach($relatedProducts as $relProd): ?>
                <div class="recommend-item" onclick="window.location.href='product-detail.php?id=<?php echo $relProd['product_id']; ?>'">
                    <div class="recommend-image">
                        <img src="../<?php echo htmlspecialchars($relProd['image_url']); ?>" alt="<?php echo htmlspecialchars($relProd['product_name']); ?>">
                    </div>
                    <h3><?php echo htmlspecialchars($relProd['product_name']); ?></h3>
                    <div class="recommend-price">
                        <span class="price">￥<?php echo number_format($relProd['price'], 2); ?></span>
                        <span class="unit">/<?php echo htmlspecialchars($relProd['unit']); ?></span>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>

<script>
const productId = <?php echo $productId; ?>;
const maxStock = <?php echo $product['stock']; ?>;

function changeQuantity(delta) {
    const input = document.getElementById('quantity');
    let value = parseInt(input.value) + delta;
    if(value < 1) value = 1;
    if(value > maxStock) value = maxStock;
    input.value = value;
}

function addToCart() {
    const quantity = parseInt(document.getElementById('quantity').value);
    
    fetch('cart_action.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: 'action=add&product_id=' + productId + '&quantity=' + quantity
    })
    .then(response => response.json())
    .then(data => {
        if(data.success) {
            // 静默添加，刷新页面更新购物车数量
            location.reload();
        } else {
            alert(data.message || '添加失败');
        }
    });
}

function buyNow() {
    const quantity = parseInt(document.getElementById('quantity').value);
    const productId = <?php echo $productId; ?>;
    
    // 直接添加到购物车并跳转到结算页面，不显示alert
    fetch('cart_action.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: 'action=add&product_id=' + productId + '&quantity=' + quantity
    })
    .then(response => response.json())
    .then(data => {
        if(data.success) {
            // 直接跳转到结算页面
            window.location.href = 'checkout.php';
        } else {
            alert(data.message || '添加失败');
        }
    });
}

document.querySelectorAll('.tab-header').forEach(header => {
    header.addEventListener('click', function() {
        document.querySelectorAll('.tab-header').forEach(h => h.classList.remove('active'));
        document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));
        
        this.classList.add('active');
        document.getElementById(this.dataset.tab).classList.add('active');
    });
});
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
