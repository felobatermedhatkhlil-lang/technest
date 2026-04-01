<?php include 'includes/header.php'; ?>

<div class="row">
    <div class="col-lg-6 mb-4">
        <div class="contact-info">
            <i class="fas fa-map-marker-alt"></i>
            <h4>العنوان</h4>
            <p>مصر الجديدة، القاهرة، مصر</p>
        </div>
        <div class="contact-info">
            <i class="fas fa-phone"></i>
            <h4>الهاتف</h4>
            <p>01234567890</p>
            <p>01123456789</p>
        </div>
        <div class="contact-info">
            <i class="fas fa-envelope"></i>
            <h4>البريد الإلكتروني</h4>
            <p>info@technest.com</p>
            <p>support@technest.com</p>
        </div>
        <div class="contact-info">
            <i class="fas fa-clock"></i>
            <h4>ساعات العمل</h4>
            <p>السبت - الخميس: 9:00 ص - 9:00 م</p>
            <p>الجمعة: مغلق</p>
        </div>
    </div>
    
    <div class="col-lg-6">
        <div class="checkout-form">
            <h3 class="mb-4">تواصل معنا</h3>
            <form action="contact.php" method="POST">
                <div class="mb-3">
                    <label class="form-label">الاسم الكامل</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">البريد الإلكتروني</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">الموضوع</label>
                    <input type="text" name="subject" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">الرسالة</label>
                    <textarea name="message" rows="5" class="form-control" required></textarea>
                </div>
                <button type="submit" class="btn btn-primary w-100">إرسال الرسالة</button>
            </form>
            
            <?php
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                // محاكاة إرسال البريد (في الإنتاج يجب استخدام mail() أو SMTP)
                echo '<div class="alert alert-success mt-3">شكراً لتواصلك! سنرد عليك قريباً.</div>';
            }
            ?>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-12">
        <div class="checkout-form">
            <h4 class="mb-3">موقعنا على الخريطة</h4>
            <iframe 
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d110502.60354689277!2d31.26666525!3d30.06348285!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14583fa60a21beeb%3A0x79dfb296e8423bba!2z2YXYs9mK2YEg2KfZhNiz2YrYp9i02Ykg2KfZhNiz2YrYp9i02Yk!5e0!3m2!1sar!2seg!4v1699999999999!5m2!1sar!2seg" 
                width="100%" 
                height="300" 
                style="border:0;" 
                allowfullscreen="" 
                loading="lazy">
            </iframe>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>