<?php
$pageTitle = '产品中心';
$currentPage = 'products';
$extraCSS = ['css/products.css'];
$extraJS = ['js/products.js'];

require_once __DIR__ . '/../includes/header.php';

$categoryId = $_GET['category'] ?? '';
$keyword = $_GET['keyword'] ?? '';

$sql = "SELECT p.*, f.store_name, c.category_name FROM products p 
    JOIN farmers f ON p.farmer_id = f.farmer_id 
    LEFT JOIN categories c ON p.category_id = c.category_id 
    WHERE p.status = 'active'";

$params = [];

if($categoryId) {
    $sql .= " AND p.category_id = ?";
    $params[] = $categoryId;
}

if($keyword) {
    $sql .= " AND (p.product_name LIKE ? OR p.description LIKE ?)";
    $params[] = "%{$keyword}%";
    $params[] = "%{$keyword}%";
}

$sql .= " ORDER BY p.created_at DESC";
$products = $db->query($sql, $params)->fetchAll();
$categories = $db->select('categories');
?>

<section class="page-banner">
    <div class="container">
        <h1>产品中心</h1>
        <p>新鲜直供 品质保证</p>
    </div>
</section>

<section class="product-categories">
    <div class="container">
        <div class="category-tabs">
            <button class="tab-btn <?php echo empty($categoryId) ? 'active' : ''; ?>" onclick="window.location.href='products.php'">全部产品</button>
            <?php foreach($categories as $category): ?>
            <button class="tab-btn <?php echo $categoryId == $category['category_id'] ? 'active' : ''; ?>" 
                onclick="window.location.href='products.php?category=<?php echo $category['category_id']; ?>'">
                <?php echo htmlspecialchars($category['category_name']); ?>
            </button>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="products-main">
    <div class="container">
        <div class="products-header">
            <div class="products-count">共找到 <span><?php echo count($products); ?></span> 件商品</div>
        </div>
        <div class="products-grid">
            <?php foreach($products as $product): ?>
            <div class="product-item">
                <div class="product-image">
                    <a href="product-detail.php?id=<?php echo $product['product_id']; ?>">
                        <img src="../<?php echo htmlspecialchars($product['image_url']); ?>" alt="<?php echo htmlspecialchars($product['product_name']); ?>">
                    </a>
                    <?php if($product['original_price']): ?>
                    <div class="product-badge">热销</div>
                    <?php endif; ?>
                </div>
                <div class="product-info">
                    <h3><a href="product-detail.php?id=<?php echo $product['product_id']; ?>"><?php echo htmlspecialchars($product['product_name']); ?></a></h3>
                    <p class="product-origin">产地：<?php echo htmlspecialchars($product['origin']); ?></p>
                    <p class="product-desc"><?php echo htmlspecialchars($product['description']); ?></p>
                    <div class="product-specs">
                        <span>规格：<?php echo htmlspecialchars($product['unit']); ?></span>
                        <span>保质期：<?php echo htmlspecialchars($product['shelf_life']); ?></span>
                    </div>
                    <div class="product-price">
                        <span class="current-price">￥<?php echo number_format($product['price'], 2); ?></span>
                        <?php if($product['original_price']): ?>
                        <span class="original-price">￥<?php echo number_format($product['original_price'], 2); ?></span>
                        <?php endif; ?>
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
    fetch('cart_action.php', {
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
    window.location.href = 'product-detail.php?id=' + productId;
}
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
