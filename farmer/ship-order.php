<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
requireUserType('farmer');

header('Content-Type: application/json');

$db = Database::getInstance();

$farmer = $db->query(
    "SELECT farmer_id FROM farmers WHERE user_id = ?",
    [getUserId()]
)->fetch();

$orderId = intval($_POST['order_id'] ?? 0);

if(!$orderId) {
    echo json_encode(['success' => false, 'message' => '订单ID无效']);
    exit;
}

// 验证订单是否属于该农户的商品
$orderCheck = $db->query(
    "SELECT o.* FROM orders o
    JOIN order_items oi ON o.order_id = oi.order_id
    JOIN products p ON oi.product_id = p.product_id
    WHERE o.order_id = ? AND p.farmer_id = ? AND o.status = 'pending'
    LIMIT 1",
    [$orderId, $farmer['farmer_id']]
)->fetch();

if(!$orderCheck) {
    echo json_encode(['success' => false, 'message' => '订单不存在或无权操作']);
    exit;
}

// 更新订单状态为已发货
$result = $db->update('orders', 
    ['status' => 'shipping'],
    'order_id = ?',
    [$orderId]
);

if($result) {
    echo json_encode(['success' => true, 'message' => '发货成功']);
} else {
    echo json_encode(['success' => false, 'message' => '发货失败，请重试']);
}
