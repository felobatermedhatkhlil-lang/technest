// تحديث عداد السلة
function updateCartCounter() {
    let cart = JSON.parse(localStorage.getItem('cart')) || [];
    let totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
    let cartCounter = document.getElementById('cart-count');
    if (cartCounter) {
        cartCounter.innerText = totalItems;
    }
}

// إضافة منتج للسلة
function addToCart(id, name, price) {
    let cart = JSON.parse(localStorage.getItem('cart')) || [];
    let existingItem = cart.find(item => item.id == id);
    if (existingItem) {
        existingItem.quantity++;
    } else {
        cart.push({ id, name, price: parseFloat(price), quantity: 1 });
    }
    localStorage.setItem('cart', JSON.stringify(cart));
    updateCartCounter();
    
    // عرض إشعار
    showNotification(`${name} تمت إضافته للسلة!`, 'success');
}

// عرض الإشعارات
function showNotification(message, type = 'info') {
    // إنشاء عنصر الإشعار
    let notification = document.createElement('div');
    notification.className = `alert alert-${type === 'success' ? 'success' : 'danger'} position-fixed top-0 start-50 translate-middle-x mt-3`;
    notification.style.zIndex = '9999';
    notification.style.minWidth = '300px';
    notification.style.textAlign = 'center';
    notification.innerHTML = message;
    document.body.appendChild(notification);
    
    // إزالة الإشعار بعد 3 ثوان
    setTimeout(() => {
        notification.remove();
    }, 3000);
}

// تهيئة الأزرار عند تحميل الصفحة
document.addEventListener('DOMContentLoaded', function() {
    // تحديث العداد
    updateCartCounter();
    
    // إضافة حدث للأزرار
    document.querySelectorAll('.add-to-cart').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            let id = this.dataset.id;
            let name = this.dataset.name;
            let price = this.dataset.price;
            addToCart(id, name, price);
        });
    });
    
    // إضافة تأثيرات للصور
    document.querySelectorAll('.product-card').forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transition = 'all 0.3s ease';
        });
    });
    
    // تصفية المنتجات (إذا كانت موجودة)
    let filterSelect = document.getElementById('category-filter');
    if (filterSelect) {
        filterSelect.addEventListener('change', function() {
            let category = this.value;
            let products = document.querySelectorAll('.product-item');
            products.forEach(product => {
                if (category === 'all' || product.dataset.category === category) {
                    product.style.display = 'block';
                } else {
                    product.style.display = 'none';
                }
            });
        });
    }
});

// وظائف إضافية للصفحات المختلفة

// تحميل السلة (لصفحة cart.php)
if (document.getElementById('cart-items')) {
    window.loadCart = function() {
        let cart = JSON.parse(localStorage.getItem('cart')) || [];
        let container = document.getElementById('cart-items');
        let totalContainer = document.getElementById('cart-total');
        let emptyMsg = document.getElementById('empty-cart');
        let checkoutBtn = document.getElementById('checkout-btn');
        
        container.innerHTML = '';
        
        if (cart.length === 0) {
            if (emptyMsg) emptyMsg.classList.remove('d-none');
            if (checkoutBtn) checkoutBtn.style.display = 'none';
            if (totalContainer) totalContainer.innerHTML = '';
            return;
        }
        
        if (emptyMsg) emptyMsg.classList.add('d-none');
        if (checkoutBtn) checkoutBtn.style.display = 'inline-block';
        
        let total = 0;
        cart.forEach((item, index) => {
            total += item.price * item.quantity;
            container.innerHTML += `
                <div class="cart-item fade-in" data-index="${index}">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <h5 class="mb-1">${item.name}</h5>
                            <p class="text-muted mb-0">${item.price.toFixed(2)} جنيه × ${item.quantity}</p>
                        </div>
                        <div class="col-md-3">
                            <div class="d-flex align-items-center gap-2">
                                <button class="btn btn-sm btn-outline-secondary update-quantity" data-index="${index}" data-change="-1">-</button>
                                <span class="fw-bold">${item.quantity}</span>
                                <button class="btn btn-sm btn-outline-secondary update-quantity" data-index="${index}" data-change="+1">+</button>
                            </div>
                        </div>
                        <div class="col-md-3 text-md-end">
                            <button class="btn btn-danger btn-sm remove-item" data-index="${index}">
                                <i class="fas fa-trash"></i> حذف
                            </button>
                        </div>
                    </div>
                </div>
            `;
        });
        
        totalContainer.innerHTML = `<div class="alert alert-success"><i class="fas fa-money-bill-wave"></i> الإجمالي الكلي: ${total.toFixed(2)} جنيه</div>`;
        
        // إضافة أحداث للأزرار
        document.querySelectorAll('.remove-item').forEach(btn => {
            btn.addEventListener('click', function() {
                let idx = parseInt(this.dataset.index);
                let cart = JSON.parse(localStorage.getItem('cart'));
                cart.splice(idx, 1);
                localStorage.setItem('cart', JSON.stringify(cart));
                loadCart();
                updateCartCounter();
                showNotification('تم حذف المنتج من السلة', 'info');
            });
        });
        
        document.querySelectorAll('.update-quantity').forEach(btn => {
            btn.addEventListener('click', function() {
                let idx = parseInt(this.dataset.index);
                let change = parseInt(this.dataset.change);
                let cart = JSON.parse(localStorage.getItem('cart'));
                if (cart[idx]) {
                    cart[idx].quantity += change;
                    if (cart[idx].quantity <= 0) {
                        cart.splice(idx, 1);
                    }
                    localStorage.setItem('cart', JSON.stringify(cart));
                    loadCart();
                    updateCartCounter();
                }
            });
        });
    };
    
    loadCart();
}