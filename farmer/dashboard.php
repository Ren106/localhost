<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
requireUserType('farmer');

$db = Database::getInstance();
$pageTitle = '农户管理中心';

$farmer = $db->query(
    "SELECT f.*, u.username, u.real_name FROM farmers f 
    JOIN users u ON f.user_id = u.user_id 
    WHERE u.user_id = ?", 
    [getUserId()]
)->fetch();

$products = $db->query(
    "SELECT * FROM products WHERE farmer_id = ? ORDER BY created_at DESC",
    [$farmer['farmer_id']]
)->fetchAll();

$stats = [
    'total_products' => count($products),
    'active_products' => count(array_filter($products, fn($p) => $p['status'] === 'active')),
    'total_stock' => array_sum(array_column($products, 'stock'))
];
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
                <a href="dashboard.php" class="active"><i class="fas fa-tachometer-alt"></i> 工作台</a>
                <a href="products.php"><i class="fas fa-box"></i> 商品管理</a>
                <a href="add-product.php"><i class="fas fa-plus-circle"></i> 添加商品</a>
                <a href="orders.php"><i class="fas fa-shopping-cart"></i> 订单管理</a>
                <a href="store-info.php"><i class="fas fa-store"></i> 店铺信息</a>
                <a href="../pages/logout.php"><i class="fas fa-sign-out-alt"></i> 退出登录</a>
            </nav>
        </aside>
        
        <main class="admin-main">
            <div class="page-header">
                <h1>工作台</h1>
                <a href="../index.php" class="btn-back">返回首页</a>
            </div>
            
            <div class="stats-grid">
                <div class="stat-card">
                    <i class="fas fa-box" style="font-size: 32px; color: #7CB342; margin-bottom: 10px;"></i>
                    <h3>商品总数</h3>
                    <p class="stat-number"><?php echo $stats['total_products']; ?></p>
                </div>
                <div class="stat-card">
                    <i class="fas fa-check-circle" style="font-size: 32px; color: #4CAF50; margin-bottom: 10px;"></i>
                    <h3>在售商品</h3>
                    <p class="stat-number"><?php echo $stats['active_products']; ?></p>
                </div>
                <div class="stat-card">
                    <i class="fas fa-warehouse" style="font-size: 32px; color: #FF9800; margin-bottom: 10px;"></i>
                    <h3>总库存</h3>
                    <p class="stat-number"><?php echo $stats['total_stock']; ?></p>
                </div>
                <div class="stat-card">
                    <i class="fas fa-certificate" style="font-size: 32px; color: #2196F3; margin-bottom: 10px;"></i>
                    <h3>认证状态</h3>
                    <p class="stat-status <?php echo $farmer['certification_status']; ?>">
                        <?php 
                        echo $farmer['certification_status'] === 'approved' ? '已认证' : 
                            ($farmer['certification_status'] === 'pending' ? '待审核' : '未通过');
                        ?>
                    </p>
                </div>
            </div>
            
            <div class="content-section">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                    <h2 style="margin: 0;">商品列表</h2>
                    <button onclick="openAddModal()" class="btn-back" style="background-color: #7CB342;"><i class="fas fa-plus"></i> 添加商品</button>
                </div>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>商品名称</th>
                            <th>价格</th>
                            <th>库存</th>
                            <th>状态</th>
                            <th>操作</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($products as $product): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($product['product_name']); ?></td>
                            <td>￥<?php echo number_format($product['price'], 2); ?></td>
                            <td><?php echo $product['stock']; ?></td>
                            <td>
                                <span class="status-badge <?php echo $product['status']; ?>">
                                    <?php echo $product['status'] === 'active' ? '在售' : '下架'; ?>
                                </span>
                            </td>
                            <td>
                                <button onclick="openEditModal(<?php echo $product['product_id']; ?>)" class="btn-action"><i class="fas fa-edit"></i> 编辑</button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>

    <div id="productModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal()">&times;</span>
            <h2 id="modalTitle">添加商品</h2>
            <form id="productForm" method="POST">
                <input type="hidden" id="productId" name="product_id">
                <input type="hidden" name="action" id="formAction" value="add">
                
                <div class="form-group">
                    <label>商品名称</label>
                    <input type="text" name="product_name" id="productName" required>
                </div>
                
                <div class="form-group">
                    <label>商品分类</label>
                    <select name="category_id" id="categoryId" required>
                        <option value="">请选择分类</option>
                        <?php 
                        $categories = $db->select('categories');
                        foreach($categories as $category): 
                        ?>
                        <option value="<?php echo $category['category_id']; ?>">
                            <?php echo htmlspecialchars($category['category_name']); ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>商品描述</label>
                    <textarea name="description" id="description" rows="3"></textarea>
                </div>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                    <div class="form-group">
                        <label>售价</label>
                        <input type="number" name="price" id="price" step="0.01" required>
                    </div>
                    
                    <div class="form-group">
                        <label>原价</label>
                        <input type="number" name="original_price" id="originalPrice" step="0.01">
                    </div>
                </div>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                    <div class="form-group">
                        <label>规格</label>
                        <input type="text" name="unit" id="unit" value="500g">
                    </div>
                    
                    <div class="form-group">
                        <label>库存</label>
                        <input type="number" name="stock" id="stock" value="100">
                    </div>
                </div>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                    <div class="form-group">
                        <label>产地</label>
                        <input type="text" name="origin" id="origin">
                    </div>
                    
                    <div class="form-group">
                        <label>保质期</label>
                        <input type="text" name="shelf_life" id="shelfLife">
                    </div>
                </div>
                
                <div class="form-group">
                    <label>商品图片</label>
                    <input type="file" name="product_image" id="productImage" accept="image/*" onchange="previewImage(this)">
                    <input type="hidden" name="image_url" id="imageUrl">
                    <div id="imagePreview" style="margin-top: 10px; display: none;">
                        <img id="previewImg" src="" alt="预览" style="max-width: 200px; max-height: 200px; border-radius: 4px; border: 1px solid #ddd;">
                    </div>
                </div>
                
                <div class="form-group" id="statusGroup" style="display: none;">
                    <label>状态</label>
                    <select name="status" id="status">
                        <option value="active">上架</option>
                        <option value="inactive">下架</option>
                    </select>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn-submit"><i class="fas fa-save"></i> 保存</button>
                    <button type="button" class="btn-cancel" onclick="closeModal()"><i class="fas fa-times"></i> 取消</button>
                </div>
            </form>
        </div>
    </div>

    <style>
    .modal {
        display: none;
        position: fixed;
        z-index: 1000;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        overflow: auto;
        background-color: rgba(0,0,0,0.4);
    }
    
    .modal-content {
        background-color: #ffffff;
        margin: 3% auto;
        padding: 30px;
        border-radius: 8px;
        width: 90%;
        max-width: 700px;
        max-height: 85vh;
        overflow-y: auto;
        box-shadow: 0 4px 20px rgba(0,0,0,0.2);
    }
    
    .close {
        color: #aaa;
        float: right;
        font-size: 28px;
        font-weight: bold;
        cursor: pointer;
        line-height: 20px;
    }
    
    .close:hover,
    .close:focus {
        color: #000;
    }
    
    #modalTitle {
        margin-top: 0;
        margin-bottom: 25px;
        color: #333;
    }
    
    #productForm .form-group {
        margin-bottom: 20px;
    }
    
    #productForm .form-group label {
        display: block;
        margin-bottom: 8px;
        font-weight: 500;
        color: #333;
        font-size: 14px;
    }
    
    #productForm input[type="text"],
    #productForm input[type="number"],
    #productForm input[type="file"],
    #productForm select,
    #productForm textarea {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid #ddd;
        border-radius: 4px;
        font-size: 14px;
        transition: border-color 0.3s;
        box-sizing: border-box;
    }
    
    #productForm input[type="text"]:focus,
    #productForm input[type="number"]:focus,
    #productForm input[type="file"]:focus,
    #productForm select:focus,
    #productForm textarea:focus {
        outline: none;
        border-color: #7CB342;
    }
    
    #productForm textarea {
        resize: vertical;
        font-family: inherit;
    }
    
    #productForm select {
        cursor: pointer;
        background-color: #fff;
    }
    
    .form-actions {
        display: flex;
        gap: 10px;
        justify-content: flex-end;
        margin-top: 30px;
        padding-top: 20px;
        border-top: 1px solid #eee;
    }
    
    .btn-submit,
    .btn-cancel {
        padding: 10px 24px;
        border: none;
        border-radius: 4px;
        font-size: 14px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.3s;
    }
    
    .btn-submit {
        background-color: #7CB342;
        color: white;
    }
    
    .btn-submit:hover {
        background-color: #689F38;
    }
    
    .btn-cancel {
        background-color: #f5f5f5;
        color: #666;
    }
    
    .btn-cancel:hover {
        background-color: #e0e0e0;
    }
    </style>

    <script>
    function previewImage(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('previewImg').src = e.target.result;
                document.getElementById('imagePreview').style.display = 'block';
            };
            reader.readAsDataURL(input.files[0]);
        }
    }
    
    function openAddModal() {
        document.getElementById('modalTitle').textContent = '添加商品';
        document.getElementById('formAction').value = 'add';
        document.getElementById('productForm').reset();
        document.getElementById('productId').value = '';
        document.getElementById('imageUrl').value = '';
        document.getElementById('imagePreview').style.display = 'none';
        document.getElementById('statusGroup').style.display = 'none';
        document.getElementById('productModal').style.display = 'block';
    }
    
    function openEditModal(productId) {
        document.getElementById('modalTitle').textContent = '编辑商品';
        document.getElementById('formAction').value = 'edit';
        document.getElementById('statusGroup').style.display = 'block';
        
        fetch('product-action.php?action=get&id=' + productId)
            .then(response => response.json())
            .then(data => {
                if(data.success) {
                    const product = data.product;
                    document.getElementById('productId').value = product.product_id;
                    document.getElementById('productName').value = product.product_name;
                    document.getElementById('categoryId').value = product.category_id;
                    document.getElementById('description').value = product.description || '';
                    document.getElementById('price').value = product.price;
                    document.getElementById('originalPrice').value = product.original_price || '';
                    document.getElementById('unit').value = product.unit;
                    document.getElementById('stock').value = product.stock;
                    document.getElementById('origin').value = product.origin || '';
                    document.getElementById('shelfLife').value = product.shelf_life || '';
                    document.getElementById('imageUrl').value = product.image_url;
                    if(product.image_url) {
                        document.getElementById('previewImg').src = product.image_url;
                        document.getElementById('imagePreview').style.display = 'block';
                    }
                    document.getElementById('status').value = product.status;
                    document.getElementById('productModal').style.display = 'block';
                }
            });
    }
    
    function closeModal() {
        document.getElementById('productModal').style.display = 'none';
    }
    
    window.onclick = function(event) {
        const modal = document.getElementById('productModal');
        if (event.target == modal) {
            closeModal();
        }
    }
    
    document.getElementById('productForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        
        // 如果有上传文件，先上传图片
        const imageFile = document.getElementById('productImage').files[0];
        if(imageFile) {
            const uploadFormData = new FormData();
            uploadFormData.append('image', imageFile);
            
            fetch('upload-image.php', {
                method: 'POST',
                body: uploadFormData
            })
            .then(response => response.json())
            .then(uploadResult => {
                if(uploadResult.success) {
                    formData.set('image_url', uploadResult.path);
                    submitProductForm(formData);
                } else {
                    alert('图片上传失败：' + uploadResult.message);
                }
            })
            .catch(error => {
                alert('图片上传错误');
            });
        } else {
            // 没有上传新图片，直接提交
            submitProductForm(formData);
        }
    });
    
    function submitProductForm(formData) {
        fetch('product-action.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if(data.success) {
                alert(data.message);
                location.reload();
            } else {
                alert(data.message || '操作失败');
            }
        });
    }
    </script>
</body>
</html>
