document.addEventListener('DOMContentLoaded', function() {
    const thumbnails = document.querySelectorAll('.thumbnail');
    const mainImage = document.getElementById('mainImage');

    thumbnails.forEach(thumbnail => {
        thumbnail.addEventListener('click', function() {
            thumbnails.forEach(t => t.classList.remove('active'));
            this.classList.add('active');
            
            const imgSrc = this.querySelector('img').src;
            mainImage.src = imgSrc;
        });
    });

    const specButtons = document.querySelectorAll('.spec-btn');
    const currentPriceElement = document.querySelector('.current-price');

    specButtons.forEach(button => {
        button.addEventListener('click', function() {
            specButtons.forEach(btn => btn.classList.remove('active'));
            this.classList.add('active');
            
            const price = this.getAttribute('data-price');
            currentPriceElement.textContent = '￥' + price;
        });
    });

    const quantityInput = document.querySelector('.quantity-input');
    const minusBtn = document.querySelector('.quantity-btn.minus');
    const plusBtn = document.querySelector('.quantity-btn.plus');

    minusBtn.addEventListener('click', function() {
        let value = parseInt(quantityInput.value);
        if (value > 1) {
            quantityInput.value = value - 1;
        }
    });

    plusBtn.addEventListener('click', function() {
        let value = parseInt(quantityInput.value);
        if (value < 99) {
            quantityInput.value = value + 1;
        }
    });

    quantityInput.addEventListener('input', function() {
        let value = parseInt(this.value);
        if (isNaN(value) || value < 1) {
            this.value = 1;
        } else if (value > 99) {
            this.value = 99;
        }
    });

    const addCartBtn = document.querySelector('.btn-add-cart');
    const buyNowBtn = document.querySelector('.btn-buy-now');
    const favoriteBtn = document.querySelector('.btn-favorite');

    if (addCartBtn) {
        addCartBtn.addEventListener('click', function() {
            const productName = document.querySelector('.product-title').textContent;
            const quantity = quantityInput.value;
            const spec = specButtons.length > 0 && document.querySelector('.spec-btn.active') 
                ? document.querySelector('.spec-btn.active').getAttribute('data-spec') 
                : '默认';
            
            const originalText = this.textContent;
            this.textContent = '已添加 ✓';
            this.style.backgroundColor = '#7CB342';
            this.style.color = '#ffffff';
            
            setTimeout(() => {
                this.textContent = originalText;
                this.style.backgroundColor = '';
                this.style.color = '';
            }, 2000);
            
            console.log(`添加到购物车: ${productName} - ${spec} x ${quantity}`);
        });
    }

    // 立即购买按钮的功能在 product-detail.php 页面中定义
    // 这里不需要重复绑定事件

    if (favoriteBtn) {
        let isFavorited = false;
        favoriteBtn.addEventListener('click', function() {
            isFavorited = !isFavorited;
            
            if (isFavorited) {
                this.textContent = '♥ 已收藏';
                this.style.backgroundColor = '#FF6347';
                this.style.color = '#ffffff';
            } else {
                this.textContent = '♡ 收藏';
                this.style.backgroundColor = '';
                this.style.color = '';
            }
        });
    }

    const tabHeaders = document.querySelectorAll('.tab-header');
    const tabContents = document.querySelectorAll('.tab-content');

    tabHeaders.forEach(header => {
        header.addEventListener('click', function() {
            const tabName = this.getAttribute('data-tab');
            
            tabHeaders.forEach(h => h.classList.remove('active'));
            this.classList.add('active');
            
            tabContents.forEach(content => {
                if (content.id === tabName) {
                    content.classList.add('active');
                } else {
                    content.classList.remove('active');
                }
            });
        });
    });

    const recommendItems = document.querySelectorAll('.recommend-item');
    recommendItems.forEach(item => {
        item.addEventListener('click', function() {
            window.location.href = 'product-detail.html';
        });
    });
});
