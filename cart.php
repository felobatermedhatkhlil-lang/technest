<?php include 'includes/header.php'; ?>

<div class="row">
    <div class="col-12">
        <h1 class="display-5 fw-bold mb-4">
            <i class="fas fa-shopping-cart"></i> عربة التسوق
        </h1>
    </div>
</div>

<div id="cart-items" class="row"></div>
<div id="empty-cart" class="alert alert-info text-center d-none">
    <i class="fas fa-cart-shopping fa-3x mb-3"></i>
    <h4>سلة التسوق فارغة</h4>
    <p>أضف بعض المنتجات إلى سلتك لبدء عملية الشراء.</p>
    <a href="products.php" class="btn btn-primary">تصفح المنتجات</a>
</div>

<div id="cart-total" class="text-end mb-3"></div>

<div class="text-end mt-3" id="checkout-section" style="display: none;">
    <a href="checkout.php" class="btn btn-success btn-lg">
        <i class="fas fa-credit-card"></i> إنهاء الطلب
    </a>
</div>

<script>
function loadCart() {
    let cart = JSON.parse(localStorage.getItem('cart')) || [];
    let container = document.getElementById('cart-items');
    let totalContainer = document.getElementById('cart-total');
    let emptyMsg = document.getElementById('empty-cart');
    let checkoutSection = document.getElementById('checkout-section');
    
    container.innerHTML = '';
    
    if (cart.length === 0) {
        emptyMsg.classList.remove('d-none');
        checkoutSection.style.display = 'none';
        totalContainer.innerHTML = '';
        return;
    }
    
    emptyMsg.classList.add('d-none');
    checkoutSection.style.display = 'block';
    
    let total = 0;
    cart.forEach((item, index) => {
        total += item.price * item.quantity;
        container.innerHTML += `
            <div class="col-12 mb-3">
                <div class="card cart-item">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-md-6">
                                <h5 class="mb-1">${escapeHtml(item.name)}</h5>
                                <p class="text-muted mb-0">${item.price.toFixed(2)} جنيه × ${item.quantity}</p>
                            </div>
                            <div class="col-md-3">
                                <div class="d-flex align-items-center gap-2">
                                    <button class="btn btn-sm btn-outline-secondary update-qty" data-index="${index}" data-change="-1">-</button>
                                    <span class="fw-bold fs-5">${item.quantity}</span>
                                    <button class="btn btn-sm btn-outline-secondary update-qty" data-index="${index}" data-change="+1">+</button>
                                </div>
                            </div>
                            <div class="col-md-3 text-md-end">
                                <button class="btn btn-danger remove-item" data-index="${index}">
                                    <i class="fas fa-trash-alt"></i> إزالة
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        `;
    });
    
    totalContainer.innerHTML = `
        <div class="alert alert-success p-3">
            <i class="fas fa-money-bill-wave fa-lg me-2"></i>
            <span class="fw-bold fs-3">${total.toFixed(2)} جنيه</span>
            <span class="text-muted ms-2">(الإجمالي الكلي)</span>
        </div>
    `;
    
    // إضافة الأحداث
    document.querySelectorAll('.remove-item').forEach(btn => {
        btn.addEventListener('click', function() {
            let idx = parseInt(this.dataset.index);
            let cart = JSON.parse(localStorage.getItem('cart'));
            cart.splice(idx, 1);
            localStorage.setItem('cart', JSON.stringify(cart));
            loadCart();
            updateCartCounter();
            showNotification('تم حذف المنتج', 'info');
        });
    });
    
    document.querySelectorAll('.update-qty').forEach(btn => {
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
}

function escapeHtml(str) {
    return str.replace(/[&<>]/g, function(m) {
        if (m === '&') return '&amp;';
        if (m === '<') return '&lt;';
        if (m === '>') return '&gt;';
        return m;
    });
}

loadCart();
</script>

<?php include 'includes/footer.php'; ?>