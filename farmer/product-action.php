<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
requireUserType('farmer');

$db = Database::getInstance();
header('Content-Type: application/json');

$farmer = $db->query(
    "SELECT farmer_id FROM farmers WHERE user_id = ?",
    [getUserId()]
)->fetch();

$action = $_GET['action'] ?? $_POST['action'] ?? '';

if($action === 'get') {
    $productId = intval($_GET['id'] ?? 0);
    $product = $db->selectOne('products', 'product_id = ? AND farmer_id = ?', 
        [$productId, $farmer['farmer_id']]);
    
    if($product) {
        echo json_encode(['success' => true, 'product' => $product]);
    } else {
        echo json_encode(['success' => false, 'message' => '商品不存在']);
    }
    exit;
}

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $productId = intval($_POST['product_id'] ?? 0);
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
    $status = $_POST['status'] ?? 'active';
    
    if(empty($productName) || $price <= 0) {
        echo json_encode(['success' => false, 'message' => '请填写完整信息']);
        exit;
    }
    
    try {
        if($action === 'add') {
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
            echo json_encode(['success' => true, 'message' => '商品添加成功']);
        } elseif($action === 'edit') {
            $product = $db->selectOne('products', 'product_id = ? AND farmer_id = ?', 
                [$productId, $farmer['farmer_id']]);
            
            if(!$product) {
                echo json_encode(['success' => false, 'message' => '商品不存在']);
                exit;
            }
            
            $db->update('products', [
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
                'status' => $status
            ], 'product_id = ?', [$productId]);
            
            echo json_encode(['success' => true, 'message' => '商品更新成功']);
        } else {
            echo json_encode(['success' => false, 'message' => '无效的操作']);
        }
    } catch(Exception $e) {
        echo json_encode(['success' => false, 'message' => '操作失败：' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => '无效的请求']);
}
