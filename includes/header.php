<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

$db = Database::getInstance();
$cartCount = getCartItemCount();
$isLoggedIn = isLoggedIn();
$username = getUsername();
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle ?? '菜禽直达'; ?> - 菜禽直达</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?php echo getBasePath(); ?>css/style.css">
    <?php if(isset($extraCSS)): ?>
        <?php foreach($extraCSS as $css): ?>
            <link rel="stylesheet" href="<?php echo getBasePath() . $css; ?>">
        <?php endforeach; ?>
    <?php endif; ?>
</head>
<body>
    <header>
        <div class="header-top">
            <div class="container">
                <div class="header-info">
                    <span><i class="fas fa-leaf"></i> 欢迎来到菜禽直达！</span>
                    <span><i class="fas fa-phone-alt"></i> 客服热线：400-888-6666</span>
                </div>
                <div class="header-links">
                    <?php if($isLoggedIn): ?>
                        <span><i class="fas fa-user"></i> 欢迎，<?php echo htmlspecialchars($username); ?></span>
                        <?php if(getUserType() === 'farmer'): ?>
                            <a href="<?php echo getBasePath(); ?>farmer/dashboard.php"><i class="fas fa-tachometer-alt"></i> 农户中心</a>
                        <?php elseif(getUserType() === 'admin'): ?>
                            <a href="<?php echo getBasePath(); ?>admin/dashboard.php"><i class="fas fa-cog"></i> 管理后台</a>
                        <?php else: ?>
                            <a href="<?php echo getBasePath(); ?>pages/orders.php"><i class="fas fa-list-alt"></i> 我的订单</a>
                        <?php endif; ?>
                        <a href="<?php echo getBasePath(); ?>pages/logout.php"><i class="fas fa-sign-out-alt"></i> 退出</a>
                    <?php else: ?>
                        <a href="<?php echo getBasePath(); ?>pages/login.php"><i class="fas fa-sign-in-alt"></i> 登录</a>
                        <a href="<?php echo getBasePath(); ?>pages/register.php"><i class="fas fa-user-plus"></i> 注册</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <div class="header-main">
            <div class="container">
                <div class="logo">
                    <h1><a href="<?php echo getBasePath(); ?>index.php" style="color: #7CB342; text-decoration: none;">菜禽直达</a></h1>
                    <p>新鲜直达 品质保证</p>
                </div>
                <div class="search-bar">
                    <form action="<?php echo getBasePath(); ?>pages/products.php" method="GET">
                        <input type="text" name="keyword" placeholder="搜索您想要的农产品...">
                        <button type="submit"><i class="fas fa-search"></i> 搜索</button>
                    </form>
                </div>
                <div class="header-actions">
                    <div class="cart-info">
                        <a href="<?php echo getBasePath(); ?>pages/cart.php">
                            <i class="fas fa-shopping-cart"></i>
                            <span class="cart-icon">购物车</span>
                            <span class="cart-count"><?php echo $cartCount; ?></span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <nav class="main-nav">
            <div class="container">
                <ul>
                    <li><a href="<?php echo getBasePath(); ?>index.php" <?php echo ($currentPage ?? '') === 'home' ? 'class="active"' : ''; ?>><i class="fas fa-home"></i> 首页</a></li>
                    <li><a href="<?php echo getBasePath(); ?>pages/products.php" <?php echo ($currentPage ?? '') === 'products' ? 'class="active"' : ''; ?>><i class="fas fa-th"></i> 全部商品</a></li>
                    <li><a href="<?php echo getBasePath(); ?>pages/products.php?category=1"><i class="fas fa-carrot"></i> 水培蔬菜区</a></li>
                    <li><a href="<?php echo getBasePath(); ?>pages/products.php?category=2"><i class="fas fa-apple-alt"></i> 传统蔬菜区</a></li>
                    <li><a href="<?php echo getBasePath(); ?>pages/products.php?category=3"><i class="fas fa-seedling"></i> 一起拼</a></li>
                </ul>
            </div>
        </nav>
    </header>
