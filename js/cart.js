document.addEventListener('DOMContentLoaded', function() {
    const selectAllCheckbox = document.getElementById('selectAll');
    const itemCheckboxes = document.querySelectorAll('.cart-item input[type="checkbox"]');
    
    selectAllCheckbox.addEventListener('change', function() {
        itemCheckboxes.forEach(checkbox => {
            checkbox.checked = this.checked;
        });
        updateTotal();
    });
    
    itemCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            const allChecked = Array.from(itemCheckboxes).every(cb => cb.checked);
            selectAllCheckbox.checked = allChecked;
            updateTotal();
        });
    });
    
    updateTotal();
});

function changeQuantity(button, change) {
    const cartItem = button.closest('.cart-item');
    const qtyInput = cartItem.querySelector('.qty-input');
    const currentQty = parseInt(qtyInput.value);
    const newQty = Math.max(1, currentQty + change);
    
    qtyInput.value = newQty;
    updateItemTotal(cartItem);
    updateTotal();
}

function updateItemTotal(cartItem) {
    const priceElement = cartItem.querySelector('.current-price');
    const qtyInput = cartItem.querySelector('.qty-input');
    const totalElement = cartItem.querySelector('.total-price');
    
    const price = parseFloat(priceElement.textContent.replace('￥', ''));
    const quantity = parseInt(qtyInput.value);
    const total = price * quantity;
    
    totalElement.textContent = '￥' + total.toFixed(2);
}

function removeItem(button) {
    const cartItem = button.closest('.cart-item');
    cartItem.remove();
    updateItemCount();
    updateTotal();
}

function clearCart() {
    if (confirm('确定要清空购物车吗？')) {
        const cartList = document.getElementById('cartList');
        cartList.innerHTML = '<div class="empty-cart"><p>购物车为空</p><a href="products.html" class="btn-shop">去购物</a></div>';
        updateItemCount();
        updateTotal();
    }
}

function updateItemCount() {
    const cartItems = document.querySelectorAll('.cart-item');
    const itemCountElement = document.getElementById('itemCount');
    itemCountElement.textContent = cartItems.length;
}

function updateTotal() {
    const checkedItems = document.querySelectorAll('.cart-item input[type="checkbox"]:checked');
    let subtotal = 0;
    
    checkedItems.forEach(checkbox => {
        const cartItem = checkbox.closest('.cart-item');
        const totalElement = cartItem.querySelector('.total-price');
        const itemTotal = parseFloat(totalElement.textContent.replace('￥', ''));
        subtotal += itemTotal;
    });
    
    const shipping = subtotal > 0 ? 8.00 : 0;
    const discount = subtotal >= 50 ? 5.00 : 0;
    const total = subtotal + shipping - discount;
    
    document.getElementById('subtotal').textContent = '￥' + subtotal.toFixed(2);
    document.getElementById('shipping').textContent = '￥' + shipping.toFixed(2);
    document.getElementById('discount').textContent = '-￥' + discount.toFixed(2);
    document.getElementById('total').textContent = '￥' + total.toFixed(2);
}

function applyCoupon() {
    const couponCode = document.getElementById('couponCode').value.trim();
    if (!couponCode) {
        alert('请输入优惠券代码');
        return;
    }
    
    const validCoupons = {
        'NEW5': { name: '新用户专享', discount: 5 },
        'SAVE10': { name: '满减优惠', discount: 10 }
    };
    
    if (validCoupons[couponCode]) {
        alert('优惠券使用成功！');
        document.getElementById('couponCode').value = '';
        updateTotal();
    } else {
        alert('优惠券代码无效');
    }
}

function useCoupon(code) {
    document.getElementById('couponCode').value = code;
    applyCoupon();
}

function checkout() {
    const checkedItems = document.querySelectorAll('.cart-item input[type="checkbox"]:checked');
    
    if (checkedItems.length === 0) {
        alert('请选择要结算的商品');
        return;
    }
    
    const total = document.getElementById('total').textContent;
    alert('订单总金额：' + total + '\n即将跳转到支付页面...');
}

document.querySelectorAll('.btn-add-cart').forEach(button => {
    button.addEventListener('click', function() {
        const productCard = this.closest('.product-card');
        const productName = productCard.querySelector('h3').textContent;
        
        this.textContent = '已添加';
        this.style.backgroundColor = '#689F38';
        
        setTimeout(() => {
            this.textContent = '加入购物车';
            this.style.backgroundColor = '#7CB342';
        }, 2000);
        
        console.log('添加到购物车: ' + productName);
    });
});
