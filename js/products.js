document.addEventListener('DOMContentLoaded', function() {
    const tabButtons = document.querySelectorAll('.tab-btn');
    const productItems = document.querySelectorAll('.product-item');

    tabButtons.forEach(button => {
        button.addEventListener('click', function() {
            const category = this.getAttribute('data-category');
            
            tabButtons.forEach(btn => btn.classList.remove('active'));
            this.classList.add('active');
            
            productItems.forEach(item => {
                if (category === 'all' || item.getAttribute('data-category') === category) {
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
            });
        });
    });

    const cartButtons = document.querySelectorAll('.btn-cart');
    const buyButtons = document.querySelectorAll('.btn-buy');

    // 购物车和立即购买按钮的功能在 products.php 页面中定义
    // 这里不需要重复绑定事件
});
