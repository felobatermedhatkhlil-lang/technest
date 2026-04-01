<?php 
session_start();
include 'includes/db.php';
include 'includes/header.php';

$order_number = isset($_GET['order']) ? $_GET['order'] : (isset($_SESSION['last_order_number']) ? $_SESSION['last_order_number'] : null);
$order = null;

if($order_number) {
    $stmt = $pdo->prepare("SELECT * FROM orders WHERE order_number = :order_number");
    $stmt->execute([':order_number' => $order_number]);
    $order = $stmt->fetch(PDO::FETCH_ASSOC);
}

// مسح رقم الطلب من الجلسة بعد عرضه
unset($_SESSION['last_order_number']);
?>

<div class="row">
    <div class="col-md-8 mx-auto text-center py-5">
        <div class="checkout-form">
            <i class="fas fa-check-circle text-success fa-5x mb-4"></i>
            <h1 class="display-4 fw-bold">تم استلام طلبك!</h1>
            <p class="lead">شكراً لتسوقك مع TechNest</p>
            <hr>
            
            <?php if($order): ?>
                <div class="text-start">
                    <div class="alert alert-success text-center">
                        <strong>رقم الطلب: <?php echo $order['order_number']; ?></strong>
                    </div>
                    
                    <h4>تفاصيل الطلب:</h4>
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>الاسم:</strong> <?php echo htmlspecialchars($order['fullname']); ?></p>
                            <p><strong>الهاتف:</strong> <?php echo htmlspecialchars($order['phone']); ?></p>
                            <p><strong>البريد الإلكتروني:</strong> <?php echo htmlspecialchars($order['email']); ?></p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>طريقة الدفع:</strong> 
                                <?php 
                                $payment_methods = [
                                    'cod' => 'الدفع عند الاستلام',
                                    'card' => 'بطاقة ائتمان',
                                    'instapay' => 'إنستاباي'
                                ];
                                echo $payment_methods[$order['payment_method']] ?? $order['payment_method'];
                                ?>
                            </p>
                            <p><strong>تاريخ الطلب:</strong> <?php echo date('Y-m-d H:i', strtotime($order['created_at'])); ?></p>
                            <p><strong>حالة الطلب:</strong> 
                                <span class="badge bg-warning"><?php echo $order['status']; ?></span>
                            </p>
                        </div>
                    </div>
                    
                    <h5 class="mt-3">المنتجات:</h5>
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                应用
                                    <th>المنتج</th>
                                    <th>الكمية</th>
                                    <th>السعر</th>
                                    <th>الإجمالي</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $items = json_decode($order['items'], true);
                                foreach($items as $item): 
                                ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($item['name']); ?></td>
                                    <td><?php echo $item['quantity']; ?></td>
                                    <td><?php echo number_format($item['price'], 2); ?> جنيه</td>
                                    <td><?php echo number_format($item['price'] * $item['quantity'], 2); ?> جنيه</td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                            <tfoot>
                                <tr class="fw-bold">
                                    <td colspan="3" class="text-end">الإجمالي:</td>
                                    <td><?php echo number_format($order['total'], 2); ?> جنيه</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                    
                    <?php if(!empty($order['notes'])): ?>
                        <p><strong>ملاحظات:</strong> <?php echo htmlspecialchars($order['notes']); ?></p>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <div class="alert alert-info">
                    لم نتمكن من العثور على تفاصيل الطلب. الرجاء التواصل مع خدمة العملاء.
                </div>
            <?php endif; ?>
            
            <div class="mt-4">
                <p>سنقوم بالتواصل معك خلال 24 ساعة لتأكيد الطلب.</p>
                <a href="index.php" class="btn btn-primary btn-lg mt-3">
                    <i class="fas fa-home"></i> العودة للرئيسية
                </a>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>