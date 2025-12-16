<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function getUserId() {
    return $_SESSION['user_id'] ?? null;
}

function getUserType() {
    return $_SESSION['user_type'] ?? null;
}

function getUsername() {
    return $_SESSION['username'] ?? null;
}

function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: ' . getBasePath() . 'pages/login.php');
        exit;
    }
}

function requireUserType($type) {
    requireLogin();
    if (getUserType() !== $type) {
        header('Location: ' . getBasePath() . 'index.php');
        exit;
    }
}

function login($user) {
    $_SESSION['user_id'] = $user['user_id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['user_type'] = $user['user_type'];
    $_SESSION['real_name'] = $user['real_name'];
}

function logout() {
    session_destroy();
    header('Location: ' . getBasePath() . 'index.php');
    exit;
}

function getBasePath() {
    $scriptPath = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
    
    if (strpos($scriptPath, '/pages') !== false) {
        $basePath = substr($scriptPath, 0, strpos($scriptPath, '/pages'));
    } elseif (strpos($scriptPath, '/admin') !== false) {
        $basePath = substr($scriptPath, 0, strpos($scriptPath, '/admin'));
    } elseif (strpos($scriptPath, '/farmer') !== false) {
        $basePath = substr($scriptPath, 0, strpos($scriptPath, '/farmer'));
    } else {
        $basePath = $scriptPath;
    }
    
    return rtrim($basePath, '/') . '/';
}

function formatPrice($price) {
    return number_format($price, 2);
}

function formatDate($date) {
    return date('Y-m-d H:i', strtotime($date));
}

function generateOrderNumber() {
    return 'ORD' . date('YmdHis') . rand(1000, 9999);
}

function getCartItemCount() {
    if (!isset($_SESSION['cart'])) {
        return 0;
    }
    return array_sum(array_column($_SESSION['cart'], 'quantity'));
}

function addToCart($productId, $quantity = 1) {
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    
    if (isset($_SESSION['cart'][$productId])) {
        $_SESSION['cart'][$productId]['quantity'] += $quantity;
    } else {
        $_SESSION['cart'][$productId] = [
            'product_id' => $productId,
            'quantity' => $quantity
        ];
    }
}

function updateCartQuantity($productId, $quantity) {
    if ($quantity <= 0) {
        unset($_SESSION['cart'][$productId]);
    } else {
        $_SESSION['cart'][$productId]['quantity'] = $quantity;
    }
}

function removeFromCart($productId) {
    unset($_SESSION['cart'][$productId]);
}

function clearCart() {
    $_SESSION['cart'] = [];
}

function getCart() {
    return $_SESSION['cart'] ?? [];
}
