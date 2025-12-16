<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
requireUserType('farmer');

$db = Database::getInstance();
$pageTitle = '编辑商品';

$productId = intval($_GET['id'] ?? 0);

$farmer = $db->query(
    "SELECT farmer_id, store_name FROM farmers WHERE user_id = ?",
    [getUserId()]
)->fetch();

$product = $db->selectOne('products', 'product_id = ? AND farmer_id = ?', 
    [$productId, $farmer['farmer_id']]);

if(!$product) {
    header('Location: dashboard.php');
    exit;
}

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
    $status = $_POST['status'] ?? 'active';
    
    if(empty($productName) || $price <= 0) {
        $error = '请填写完整信息';
    } else {
        $db->update('products', [
            'product_name' => $productName,
            'description' => $description,
            'price' => $price,
            'original_price' => $originalPrice > 0 ? $originalPrice : null,
            'unit' => $unit,
            'stock' => $stock,
            'category_id' => $categoryId,
            'origin' => $origin,
            'shelf_life' => $shelfLife,
            'status' => $status
        ], 'product_id = ?', [$productId]);
        
        $success = '商品更新成功';
        $product = $db->selectOne('products', 'product_id = ?', [$productId]);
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
                <a href="add-product.php"><i class="fas fa-plus-circle"></i> 添加商品</a>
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
            <div class="error-message"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            
            <?php if(isset($success)): ?>
            <div class="success-message"><?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>
            
            <div class="form-section">
                <form method="POST">
                    <div class="form-group">
                        <label>商品名称</label>
                        <input type="text" name="product_name" required value="<?php echo htmlspecialchars($product['product_name']); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label>商品分类</label>
                        <select name="category_id">
                            <?php foreach($categories as $category): ?>
                            <option value="<?php echo $category['category_id']; ?>" 
                                <?php echo $product['category_id'] == $category['category_id'] ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($category['category_name']); ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>商品描述</label>
                        <textarea name="description" rows="4"><?php echo htmlspecialchars($product['description']); ?></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label>售价</label>
                        <input type="number" name="price" step="0.01" required value="<?php echo $product['price']; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label>原价</label>
                        <input type="number" name="original_price" step="0.01" value="<?php echo $product['original_price'] ?? ''; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label>规格</label>
                        <input type="text" name="unit" value="<?php echo htmlspecialchars($product['unit']); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label>库存</label>
                        <input type="number" name="stock" value="<?php echo $product['stock']; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label>产地</label>
                        <input type="text" name="origin" value="<?php echo htmlspecialchars($product['origin']); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label>保质期</label>
                        <input type="text" name="shelf_life" value="<?php echo htmlspecialchars($product['shelf_life']); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label>状态</label>
                        <select name="status">
                            <option value="active" <?php echo $product['status'] === 'active' ? 'selected' : ''; ?>>上架</option>
                            <option value="inactive" <?php echo $product['status'] === 'inactive' ? 'selected' : ''; ?>>下架</option>
                        </select>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn-submit">保存修改</button>
                        <a href="dashboard.php" class="btn-cancel">取消</a>
                    </div>
                </form>
            </div>
        </main>
    </div>
</body>
</html>
