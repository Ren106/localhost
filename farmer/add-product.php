<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
requireUserType('farmer');

$db = Database::getInstance();
$pageTitle = '添加商品';

$farmer = $db->query(
    "SELECT farmer_id, store_name FROM farmers WHERE user_id = ?",
    [getUserId()]
)->fetch();

$categories = $db->select('categories');

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $productName = trim($_POST['product_name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price = floatval($_POST['price'] ?? 0);
    $originalPrice = floatval($_POST['original_price'] ?? 0);
    $unit = trim($_POST['unit'] ?? '');
    $stock = intval($_POST['stock'] ?? 0);
    $categoryId = intval($_POST['category_id'] ?? 0);
    $origin = trim($_POST['origin'] ?? '');
    $shelfLife = trim($_POST['shelf_life'] ?? '');
    $imageUrl = trim($_POST['image_url'] ?? '');
    
    if(empty($productName) || $price <= 0 || empty($imageUrl)) {
        $error = '请填写完整信息';
    } else {
        $db->insert('products', [
            'farmer_id' => $farmer['farmer_id'],
            'category_id' => $categoryId,
            'product_name' => $productName,
            'description' => $description,
            'price' => $price,
            'original_price' => $originalPrice > 0 ? $originalPrice : null,
            'unit' => $unit,
            'stock' => $stock,
            'image_url' => $imageUrl,
            'origin' => $origin,
            'shelf_life' => $shelfLife,
            'status' => 'active'
        ]);
        
        $success = '商品添加成功';
    }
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
                <a href="add-product.php" class="active"><i class="fas fa-plus-circle"></i> 添加商品</a>
                <a href="orders.php"><i class="fas fa-shopping-cart"></i> 订单管理</a>
                <a href="store-info.php"><i class="fas fa-store"></i> 店铺信息</a>
                <a href="../pages/logout.php"><i class="fas fa-sign-out-alt"></i> 退出登录</a>
            </nav>
        </aside>
        
        <main class="admin-main">
            <div class="page-header">
                <h1><?php echo $pageTitle; ?></h1>
                <a href="dashboard.php" class="btn-back">返回</a>
            </div>
            
            <?php if(isset($error)): ?>
            <div class="error-message" style="background-color: #ffe0e0; color: #d32f2f; padding: 12px; border-radius: 4px; margin-bottom: 20px;"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            
            <?php if(isset($success)): ?>
            <div class="success-message" style="background-color: #e0f7e0; color: #2e7d32; padding: 12px; border-radius: 4px; margin-bottom: 20px;"><?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>
            
            <div class="form-section">
                <form method="POST">
                    <div class="form-group">
                        <label>商品名称</label>
                        <input type="text" name="product_name" required placeholder="请输入商品名称">
                    </div>
                    
                    <div class="form-group">
                        <label>商品分类</label>
                        <select name="category_id" required>
                            <option value="">请选择分类</option>
                            <?php foreach($categories as $category): ?>
                            <option value="<?php echo $category['category_id']; ?>">
                                <?php echo htmlspecialchars($category['category_name']); ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>商品描述</label>
                        <textarea name="description" rows="4" placeholder="请输入商品描述"></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label>售价</label>
                        <input type="number" name="price" step="0.01" required placeholder="请输入售价">
                    </div>
                    
                    <div class="form-group">
                        <label>原价（选填）</label>
                        <input type="number" name="original_price" step="0.01" placeholder="如有原价请输入">
                    </div>
                    
                    <div class="form-group">
                        <label>规格</label>
                        <input type="text" name="unit" value="500g" placeholder="例如：500g/袋">
                    </div>
                    
                    <div class="form-group">
                        <label>库存</label>
                        <input type="number" name="stock" value="100" placeholder="请输入库存数量">
                    </div>
                    
                    <div class="form-group">
                        <label>产地</label>
                        <input type="text" name="origin" placeholder="请输入产地">
                    </div>
                    
                    <div class="form-group">
                        <label>保质期</label>
                        <input type="text" name="shelf_life" placeholder="例如：7天">
                    </div>
                    
                    <div class="form-group">
                        <label>图片路径</label>
                        <input type="text" name="image_url" required placeholder="例如：images/product-name.jpg">
                        <small style="color: #666; font-size: 12px; margin-top: 5px; display: block;">请将图片放置在项目images目录下，然后填写相对路径</small>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn-submit">添加商品</button>
                        <a href="dashboard.php" class="btn-cancel">取消</a>
                    </div>
                </form>
            </div>
        </main>
    </div>
</body>
</html>
