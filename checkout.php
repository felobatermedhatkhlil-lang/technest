<?php 
session_start();
include 'includes/db.php';
include 'includes/header.php';

// دالة لإنشاء رقم طلب فريد
function generateOrderNumber() {
    return 'ORD-' . date('Ymd') . '-' . strtoupper(uniqid());
}

// دالة لحفظ الطلب في قاعدة البيانات
function saveOrder($pdo, $orderData, $cart) {
    $order_number = generateOrderNumber();
    $items_json = json_encode($cart);
    
    $stmt = $pdo->prepare("INSERT INTO orders (order_number, fullname, phone, email, address, payment_method, notes, items, total) 
                           VALUES (:order_number, :fullname, :phone, :email, :address, :payment_method, :notes, :items, :total)");
    
    $stmt->execute([
        ':order_number' => $order_number,
        ':fullname' => $orderData['fullname'],
        ':phone' => $orderData['phone'],
        ':email' => $orderData['email'],
        ':address' => $orderData['address'],
        ':payment_method' => $orderData['payment_method'],
        ':notes' => $orderData['notes'],
        ':items' => $items_json,
        ':total' => $orderData['total']
    ]);
    
    return $order_number;
}
?>

<div class="row">
    <div class="col-lg-8 mx-auto">
        <div class="checkout-form">
            <h1 class="display-5 fw-bold mb-4 text-center">
                <i class="fas fa-clipboard-list"></i> إنهاء الطلب
            </h1>
            
            <div class="alert alert-info mb-4">
                <i class="fas fa-info-circle me-2"></i>
                يرجى ملء البيانات التالية لإتمام عملية الشراء.
            </div>
            
            <form id="checkout-form" method="POST">
                <div class="mb-3">
                    <label class="form-label fw-bold">الاسم الكامل *</label>
                    <input type="text" name="fullname" class="form-control" required placeholder="أدخل اسمك الكامل">
                </div>
                
                <div class="mb-3">
                    <label class="form-label fw-bold">رقم الهاتف *</label>
                    <input type="tel" name="phone" class="form-control" required placeholder="مثال: 01234567890">
                </div>
                
                <div class="mb-3">
                    <label class="form-label fw-bold">البريد الإلكتروني *</label>
                    <input type="email" name="email" class="form-control" required placeholder="example@email.com">
                </div>
                
                <div class="mb-3">
                    <label class="form-label fw-bold">العنوان بالكامل *</label>
                    <textarea name="address" class="form-control" rows="3" required placeholder="المدينة، المنطقة، الشارع، رقم المبنى"></textarea>
                </div>
                
                <div class="mb-3">
                    <label class="form-label fw-bold">طريقة الدفع *</label>
                    <select name="payment_method" class="form-control" required>
                        <option value="cod">الدفع عند الاستلام (كاش)</option>
                        <option value="card">بطاقة ائتمان (فيزا/ماستركارد)</option>
                        <option value="instapay">إنستاباي</option>
                    </select>
                </div>
                
                <div class="mb-3">
                    <label class="form-label fw-bold">ملاحظات إضافية</label>
                    <textarea name="notes" class="form-control" rows="2" placeholder="أي ملاحظات إضافية تود إضافتها"></textarea>
                </div>
                
                <div id="cart-summary" class="bg-light p-3 rounded mb-3"></div>
                
                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-success btn-lg">
                        <i class="fas fa-check-circle"></i> تأكيد الطلب
                    </button>
                    <a href="cart.php" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-right"></i> العودة للسلة
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function loadCartSummary() {
    let cart = JSON.parse(localStorage.getItem('cart')) || [];
    let summaryDiv = document.getElementById('cart-summary');
    
    if (cart.length === 0) {
        summaryDiv.innerHTML = '<div class="alert alert-danger">سلة التسوق فارغة! <a href="products.php">تسوق الآن</a></div>';
        document.querySelector('#checkout-form button[type="submit"]').disabled = true;
        return;
    }
    
    document.querySelector('#checkout-form button[type="submit"]').disabled = false;
    
    let total = 0;
    let html = '<h5>ملخص الطلب:</h5>';
    html += '<ul class="list-unstyled">';
    cart.forEach(item => {
        let itemTotal = item.price * item.quantity;
        total += itemTotal;
        html += `<li class="mb-2">${escapeHtml(item.name)} × ${item.quantity} = ${itemTotal.toFixed(2)} جنيه</li>`;
    });
    html += '</ul>';
    html += `<hr><div class="fw-bold fs-5 text-success">الإجمالي: ${total.toFixed(2)} جنيه</div>`;
    summaryDiv.innerHTML = html;
    
    // تخزين الإجمالي في hidden field لإرساله مع النموذج
    let totalInput = document.createElement('input');
    totalInput.type = 'hidden';
    totalInput.name = 'total';
    totalInput.value = total;
    document.getElementById('checkout-form').appendChild(totalInput);
}

function escapeHtml(str) {
    return str.replace(/[&<>]/g, function(m) {
        if (m === '&') return '&amp;';
        if (m === '<') return '&lt;';
        if (m === '>') return '&gt;';
        return m;
    });
}

document.getElementById('checkout-form').addEventListener('submit', function(e) {
    e.preventDefault();
    
    let cart = JSON.parse(localStorage.getItem('cart')) || [];
    if (cart.length === 0) {
        alert('سلة التسوق فارغة! أضف منتجات أولاً.');
        window.location.href = 'products.php';
        return;
    }
    
    // جمع بيانات النموذج
    let formData = new FormData(this);
    formData.append('cart', JSON.stringify(cart));
    
    // إرسال البيانات عبر AJAX
    fetch('process-order.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if(data.success) {
            // عرض رسالة نجاح مع رقم الطلب
            alert(`تم استلام طلبك بنجاح!\nرقم الطلب: ${data.order_number}\n\nشكراً لتسوقك مع TechNest. سنقوم بالتواصل معك قريباً.`);
            
            // مسح السلة
            localStorage.removeItem('cart');
            updateCartCounter();
            
            // التوجيه لصفحة نجاح الطلب مع رقم الطلب
            window.location.href = `order-success.php?order=${data.order_number}`;
        } else {
            alert('حدث خطأ أثناء معالجة طلبك. الرجاء المحاولة مرة أخرى.');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('حدث خطأ في الاتصال. الرجاء المحاولة مرة أخرى.');
    });
});

loadCartSummary();
</script>

<?php include 'includes/footer.php'; ?>