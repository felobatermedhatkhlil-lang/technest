<?php 
include 'includes/db.php';
include 'includes/header.php';

$success = false;
$error = '';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $order_number = isset($_POST['order_number']) ? trim($_POST['order_number']) : null;
    $fullname = trim($_POST['fullname']);
    $phone = trim($_POST['phone']);
    $email = trim($_POST['email']);
    $subject = trim($_POST['subject']);
    $message = trim($_POST['message']);
    
    $errors = [];
    if(empty($fullname)) $errors[] = "الاسم مطلوب";
    if(empty($phone)) $errors[] = "رقم الهاتف مطلوب";
    if(empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "بريد إلكتروني صالح مطلوب";
    if(empty($subject)) $errors[] = "عنوان الشكوى مطلوب";
    if(empty($message)) $errors[] = "نص الشكوى مطلوب";
    
    if(empty($errors)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO complaints (order_number, fullname, phone, email, subject, message, status) 
                                   VALUES (:order_number, :fullname, :phone, :email, :subject, :message, 'pending')");
            $stmt->execute([
                ':order_number' => $order_number,
                ':fullname' => $fullname,
                ':phone' => $phone,
                ':email' => $email,
                ':subject' => $subject,
                ':message' => $message
            ]);
            $success = true;
        } catch(PDOException $e) {
            $error = "حدث خطأ أثناء إرسال الشكوى. الرجاء المحاولة مرة أخرى.";
        }
    } else {
        $error = implode("<br>", $errors);
    }
}
?>

<div class="container py-5">
    <div class="row">
        <div class="col-md-5 mb-4">
            <div class="card shadow-sm border-0 rounded-4 h-100">
                <div class="card-body p-4">
                    <h3 class="mb-3"><i class="fas fa-headset text-primary"></i> مركز المساعدة</h3>
                    <hr>
                    <p>نحن هنا لمساعدتك! يمكنك التواصل معنا عبر:</p>
                    
                    <div class="mt-4">
                        <h5><i class="fas fa-phone-alt text-success"></i> الهاتف</h5>
                        <p>01234567890<br>01123456789</p>
                    </div>
                    
                    <div class="mt-3">
                        <h5><i class="fas fa-envelope text-danger"></i> البريد الإلكتروني</h5>
                        <p>support@technest.com</p>
                    </div>
                    
                    <div class="mt-3">
                        <h5><i class="fas fa-clock text-warning"></i> ساعات العمل</h5>
                        <p>السبت - الخميس: 9ص - 9م<br>الجمعة: مغلق</p>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-7">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-header bg-danger text-white rounded-top-4">
                    <h3 class="mb-0"><i class="fas fa-exclamation-triangle"></i> تقديم شكوى أو اقتراح</h3>
                    <p class="mb-0 mt-2">سنقوم بالرد عليك في أقرب وقت</p>
                </div>
                <div class="card-body p-4">
                    <?php if($success): ?>
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle"></i> تم إرسال شكواك بنجاح!
                            <br>سنقوم بالرد عليك خلال 24 ساعة على البريد الإلكتروني المدخل.
                        </div>
                    <?php endif; ?>
                    
                    <?php if($error): ?>
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                        </div>
                    <?php endif; ?>
                    
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">رقم الطلب (اختياري)</label>
                            <input type="text" name="order_number" class="form-control" placeholder="مثال: ORD-20260330-DC385B">
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">الاسم الكامل *</label>
                                <input type="text" name="fullname" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">رقم الهاتف *</label>
                                <input type="tel" name="phone" class="form-control" required>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">البريد الإلكتروني *</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">عنوان الشكوى *</label>
                            <input type="text" name="subject" class="form-control" required placeholder="مثال: تأخر في الشحن، منتج تالف...">
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">نص الشكوى *</label>
                            <textarea name="message" rows="5" class="form-control" required placeholder="اكتب تفاصيل شكواك هنا..."></textarea>
                        </div>
                        
                        <button type="submit" class="btn btn-danger w-100">
                            <i class="fas fa-paper-plane"></i> إرسال الشكوى
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>