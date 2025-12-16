<?php
$pageTitle = '首页';
$currentPage = 'home';
require_once __DIR__ . '/includes/header.php';

$hotProducts = $db->query("SELECT p.*, f.store_name FROM products p 
    JOIN farmers f ON p.farmer_id = f.farmer_id 
    WHERE p.status = 'active' 
    ORDER BY p.created_at DESC LIMIT 6")->fetchAll();
?>

<section class="carousel">
    <div class="carousel-container">
        <div class="carousel-slide active">
            <img src="images/banner1.jpg" alt="新鲜蔬菜">
            <div class="carousel-text">
                <h2>新鲜直达 健康生活</h2>
                <p>从田间到餐桌 只需24小时</p>
                <a href="pages/products.php" class="carousel-cta"><i class="fas fa-shopping-bag"></i> 立即选购</a>
            </div>
        </div>
        <div class="carousel-slide">
            <img src="images/banner2.jpg" alt="有机水果">
            <div class="carousel-text">
                <h2>有机种植 天然无污染</h2>
                <p>严格把控每一道生产环节</p>
                <a href="pages/products.php?category=2" class="carousel-cta"><i class="fas fa-leaf"></i> 查看水果</a>
            </div>
        </div>
    </div>
    <button class="carousel-btn prev" onclick="moveSlide(-1)"><i class="fas fa-chevron-left"></i></button>
    <button class="carousel-btn next" onclick="moveSlide(1)"><i class="fas fa-chevron-right"></i></button>
    <div class="carousel-dots">
        <span class="dot active" onclick="currentSlide(0)"></span>
        <span class="dot" onclick="currentSlide(1)"></span>
    </div>
</section>

<section class="categories">
    <div class="container">
        <h2 class="section-title">商品分类</h2>
        <div class="category-grid">
            <a href="pages/products.php?category=1" class="category-item">
                <div class="category-icon">
                    <i class="fas fa-carrot"></i>
                </div>
                <h3>水培蔬菜</h3>
                <p>绿色有机，营养丰富</p>
            </a>
            <a href="pages/products.php?category=2" class="category-item">
                <div class="category-icon">
                    <i class="fas fa-apple-alt"></i>
                </div>
                <h3>传统果蔬</h3>
                <p>香甜多汁，维C丰富</p>
            </a>
            <a href="pages/products.php?category=3" class="category-item">
                <div class="category-icon">
                    <i class="fas fa-seedling"></i>
                </div>
                <h3>一起拼</h3>
                <p>散养健康，肉质鲜美</p>
            </a>
        </div>
    </div>
</section>

<section class="features" id="features">
    <div class="container">
        <div class="feature-item">
            <div class="feature-icon">
                <i class="fas fa-leaf"></i>
            </div>
            <h3>新鲜直供</h3>
            <p>每日清晨采摘，当天配送到家</p>
        </div>
        <div class="feature-item">
            <div class="feature-icon">
                <i class="fas fa-certificate"></i>
            </div>
            <h3>有机认证</h3>
            <p>通过国家有机产品认证标准</p>
        </div>
        <div class="feature-item">
            <div class="feature-icon">
                <i class="fas fa-shield-alt"></i>
            </div>
            <h3>安全可溯</h3>
            <p>全程可追溯，让您吃得放心</p>
        </div>
        <div class="feature-item">
            <div class="feature-icon">
                <i class="fas fa-shipping-fast"></i>
            </div>
            <h3>快速配送</h3>
            <p>冷链物流，保证产品新鲜度</p>
        </div>
    </div>
</section>

<section class="products">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">热销产品</h2>
            <p class="section-subtitle">精选优质农产品，新鲜直达您的餐桌</p>
            <a href="pages/products.php" class="view-all">查看全部 &gt;</a>
        </div>
        <div class="product-grid">
            <?php foreach($hotProducts as $product): ?>
            <div class="product-card">
                <?php if($product['original_price']): ?>
                <div class="product-badge hot">热销</div>
                <?php endif; ?>
                <a href="pages/product-detail.php?id=<?php echo $product['product_id']; ?>" class="product-image">
                    <img src="<?php echo htmlspecialchars($product['image_url']); ?>" alt="<?php echo htmlspecialchars($product['product_name']); ?>">
                </a>
                <div class="product-info">
                    <div class="product-category"><?php echo $product['category_id'] == 1 ? '水培蔬菜区' : ($product['category_id'] == 2 ? '传统蔬菜区' : '其他'); ?></div>
                    <h3><a href="pages/product-detail.php?id=<?php echo $product['product_id']; ?>"><?php echo htmlspecialchars($product['product_name']); ?></a></h3>
                    <p class="product-desc"><?php echo htmlspecialchars($product['description']); ?></p>
                    <div class="product-rating">
                        <span class="stars">★★★★★</span>
                        <span class="rating-count">(<?php echo rand(50, 200); ?>)</span>
                    </div>
                    <div class="product-price">
                        <span class="price">￥<?php echo number_format($product['price'], 2); ?></span>
                        <?php if($product['original_price']): ?>
                        <span class="original-price">￥<?php echo number_format($product['original_price'], 2); ?></span>
                        <?php endif; ?>
                        <span class="unit">/<?php echo htmlspecialchars($product['unit']); ?></span>
                    </div>
                    <div class="product-actions">
                        <button class="btn-cart" onclick="addToCart(<?php echo $product['product_id']; ?>)">加入购物车</button>
                        <button class="btn-buy" onclick="buyNow(<?php echo $product['product_id']; ?>)">立即购买</button>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<script>
function addToCart(productId) {
    fetch('pages/cart_action.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: 'action=add&product_id=' + productId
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

function buyNow(productId) {
    // 直接跳转到商品详情页，在详情页进行购买
    window.location.href = 'pages/product-detail.php?id=' + productId;
}
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
