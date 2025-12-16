<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

header('Content-Type: application/json');

$db = Database::getInstance();

if(!isset($_POST['action'])) {
    echo json_encode(['success' => false, 'message' => '无效的操作']);
    exit;
}

$action = $_POST['action'];

switch($action) {
    case 'add':
        $productId = intval($_POST['product_id'] ?? 0);
        $quantity = intval($_POST['quantity'] ?? 1);
        
        if($productId <= 0) {
            echo json_encode(['success' => false, 'message' => '无效的商品ID']);
            exit;
        }
        
        $product = $db->selectOne('products', 'product_id = ? AND status = ?', [$productId, 'active']);
        
        if(!$product) {
            echo json_encode(['success' => false, 'message' => '商品不存在']);
            exit;
        }
        
        addToCart($productId, $quantity);
        echo json_encode(['success' => true, 'cart_count' => getCartItemCount()]);
        break;
        
    case 'update':
        $productId = intval($_POST['product_id'] ?? 0);
        $quantity = intval($_POST['quantity'] ?? 0);
        
        if($productId <= 0) {
            echo json_encode(['success' => false, 'message' => '无效的商品ID']);
            exit;
        }
        
        updateCartQuantity($productId, $quantity);
        echo json_encode(['success' => true, 'cart_count' => getCartItemCount()]);
        break;
        
    case 'remove':
        $productId = intval($_POST['product_id'] ?? 0);
        
        if($productId <= 0) {
            echo json_encode(['success' => false, 'message' => '无效的商品ID']);
            exit;
        }
        
        removeFromCart($productId);
        echo json_encode(['success' => true, 'cart_count' => getCartItemCount()]);
        break;
        
    case 'clear':
        clearCart();
        echo json_encode(['success' => true]);
        break;
        
    default:
        echo json_encode(['success' => false, 'message' => '无效的操作']);
        break;
}
