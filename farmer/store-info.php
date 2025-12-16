<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
requireUserType('farmer');

$db = Database::getInstance();
$pageTitle = '店铺信息';

$farmer = $db->query(
    "SELECT f.*, u.real_name, u.email, u.phone FROM farmers f 
    JOIN users u ON f.user_id = u.user_id 
    WHERE u.user_id = ?",
    [getUserId()]
)->fetch();

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $storeName = trim($_POST['store_name'] ?? '');
    $storeDescription = trim($_POST['store_description'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $realName = trim($_POST['real_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    
    if(empty($storeName) || empty($location)) {
        $error = '请填写店铺名称和地址';
    } else {
        $db->update('farmers', [
            'store_name' => $storeName,
            'store_description' => $storeDescription,
            'location' => $location
        ], 'farmer_id = ?', [$farmer['farmer_id']]);
        
        $db->update('users', [
            'real_name' => $realName,
            'email' => $email,
            'phone' => $phone
        ], 'user_id = ?', [getUserId()]);
        
        $success = '信息更新成功';
        
        $farmer = $db->query(
            "SELECT f.*, u.real_name, u.email, u.phone FROM farmers f 
            JOIN users u ON f.user_id = u.user_id 
            WHERE u.user_id = ?",
            [getUserId()]
        )->fetch();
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
                <a href="store-info.php" class="active"><i class="fas fa-store"></i> 店铺信息</a>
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
                <h2 style="margin-bottom: 20px; color: #333;">店铺信息</h2>
                <form method="POST">
                    <div class="form-group">
                        <label>店铺名称</label>
                        <input type="text" name="store_name" required value="<?php echo htmlspecialchars($farmer['store_name']); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label>店铺简介</label>
                        <textarea name="store_description" rows="4"><?php echo htmlspecialchars($farmer['store_description'] ?? ''); ?></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label>所在地区</label>
                        <input type="text" name="location" required value="<?php echo htmlspecialchars($farmer['location']); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label>认证状态</label>
                        <div style="padding: 10px; background-color: #f5f5f5; border-radius: 4px;">
                            <?php 
                            $statusMap = [
                                'approved' => '已认证',
                                'pending' => '待审核',
                                'rejected' => '未通过'
                            ];
                            $statusColor = [
                                'approved' => '#4CAF50',
                                'pending' => '#FF9800',
                                'rejected' => '#F44336'
                            ];
                            echo '<span style="color: ' . $statusColor[$farmer['certification_status']] . '; font-weight: 600;">' . $statusMap[$farmer['certification_status']] . '</span>';
                            ?>
                        </div>
                    </div>
                    
                    <h2 style="margin: 30px 0 20px; color: #333;">个人信息</h2>
                    
                    <div class="form-group">
                        <label>真实姓名</label>
                        <input type="text" name="real_name" value="<?php echo htmlspecialchars($farmer['real_name'] ?? ''); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label>邮箱</label>
                        <input type="email" name="email" value="<?php echo htmlspecialchars($farmer['email'] ?? ''); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label>联系电话</label>
                        <input type="tel" name="phone" value="<?php echo htmlspecialchars($farmer['phone'] ?? ''); ?>">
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
