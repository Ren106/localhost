<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
requireUserType('farmer');

header('Content-Type: application/json');

if($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => '无效的请求方法']);
    exit;
}

if(!isset($_FILES['image']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK) {
    echo json_encode(['success' => false, 'message' => '没有上传文件或上传失败']);
    exit;
}

$file = $_FILES['image'];
$allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
$maxSize = 5 * 1024 * 1024; // 5MB

// 验证文件类型
if(!in_array($file['type'], $allowedTypes)) {
    echo json_encode(['success' => false, 'message' => '只支持JPG、PNG、GIF、WEBP格式的图片']);
    exit;
}

// 验证文件大小
if($file['size'] > $maxSize) {
    echo json_encode(['success' => false, 'message' => '图片大小不能超过5MB']);
    exit;
}

// 创建上传目录
$uploadDir = __DIR__ . '/../uploads/products/';
if(!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

// 生成唯一文件名
$extension = pathinfo($file['name'], PATHINFO_EXTENSION);
$fileName = date('YmdHis') . '_' . uniqid() . '.' . $extension;
$filePath = $uploadDir . $fileName;

// 移动文件
if(move_uploaded_file($file['tmp_name'], $filePath)) {
    $relativePath = 'uploads/products/' . $fileName;
    echo json_encode([
        'success' => true, 
        'message' => '上传成功',
        'path' => $relativePath
    ]);
} else {
    echo json_encode(['success' => false, 'message' => '文件保存失败']);
}
