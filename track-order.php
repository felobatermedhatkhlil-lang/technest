<?php 
include 'includes/db.php';
include 'includes/header.php';
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-header bg-primary text-white text-center rounded-top-4">
                    <h3 class="mb-0"><i class="fas fa-search"></i> تتبع طلبك</h3>
                    <p class="mb-0 mt-2">أدخل رقم الطلب لمعرفة حالتك</p>
                </div>
                <div class="card-body p-4">
                    <form method="POST" id="track-form">
                        <div class="mb-4">
                            <label class="form-label fw-bold">رقم الطلب</label>
                            <div class="input-group">
                                <input type="text" name="order_number" class="form-control form-control-lg" 
                                       placeholder="مثال: ORD-20260330-DC385B" required>
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="fas fa-search"></i> تتبع
                                </button>
                            </div>
                            <small class="text-muted">أدخل رقم الطلب الذي تلقيته عبر البريد الإلكتروني</small>
                        </div>
                    </form>
                    
                    <?php
                    if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['order_number'])):
                        $order_number = trim($_POST['order_number']);
                        
                        $stmt = $pdo->prepare("SELECT * FROM orders WHERE order_number = :order_number");
                        $stmt->execute([':order_number' => $order_number]);
                        $order = $stmt->fetch(PDO::FETCH_ASSOC);
                        
                        if($order):
                            $status_names = [
                                'pending' => ['name' => 'قيد المراجعة', 'icon' => 'fa-clock', 'color' => 'warning', 'step' => 1],
                                'processing' => ['name' => 'قيد التجهيز', 'icon' => 'fa-cogs', 'color' => 'info', 'step' => 2],
                                'shipped' => ['name' => 'تم الشحن', 'icon' => 'fa-truck', 'color' => 'primary', 'step' => 3],
                                'delivered' => ['name' => 'تم التسليم', 'icon' => 'fa-check-circle', 'color' => 'success', 'step' => 4],
                                'cancelled' => ['name' => 'ملغي', 'icon' => 'fa-ban', 'color' => 'danger', 'step' => 0]
                            ];
                            $status = $status_names[$order['status']];
                            $current_step = $status['step'];
                    ?>
                    
                    <div class="mt-4 p-3 bg-light rounded-3">
                        <h4 class="text-center mb-4">حالة طلبك: #<?php echo htmlspecialchars($order['order_number']); ?></h4>
                        
                        <!-- تتبع حالة الطلب -->
                        <div class="tracking-steps">
                            <div class="row text-center">
                                <div class="col-md-3">
                                    <div class="step <?php echo $current_step >= 1 ? 'active' : ''; ?>">
                                        <div class="step-icon"><i class="fas fa-clipboard-list"></i></div>
                                        <div class="step-title">قيد المراجعة</div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="step <?php echo $current_step >= 2 ? 'active' : ''; ?>">
                                        <div class="step-icon"><i class="fas fa-cogs"></i></div>
                                        <div class="step-title">قيد التجهيز</div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="step <?php echo $current_step >= 3 ? 'active' : ''; ?>">
                                        <div class="step-icon"><i class="fas fa-truck"></i></div>
                                        <div class="step-title">تم الشحن</div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="step <?php echo $current_step >= 4 ? 'active' : ''; ?>">
                                        <div class="step-icon"><i class="fas fa-home"></i></div>
                                        <div class="step-title">تم التسليم</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="alert alert-<?php echo $status['color']; ?> mt-4 text-center">
                            <i class="fas <?php echo $status['icon']; ?> fa-2x"></i>
                            <h5 class="mt-2">حالة الطلب: <?php echo $status['name']; ?></h5>
                        </div>
                        
                        <div class="card mt-3">
                            <div class="card-body">
                                <h6><i class="fas fa-info-circle"></i> تفاصيل الطلب</h6>
                                <hr>
                                <div class="row">
                                    <div class="col-md-6">
                                        <p><strong>التاريخ:</strong> <?php echo date('Y-m-d H:i', strtotime($order['created_at'])); ?></p>
                                        <p><strong>الإجمالي:</strong> <?php echo number_format($order['total'], 2); ?> ج.م</p>
                                    </div>
                                    <div class="col-md-6">
                                        <p><strong>طريقة الدفع:</strong> 
                                            <?php 
                                            $methods = ['cod' => 'الدفع عند الاستلام', 'card' => 'بطاقة ائتمان', 'instapay' => 'إنستاباي'];
                                            echo $methods[$order['payment_method']] ?? $order['payment_method'];
                                            ?>
                                        </p>
                                        <p><strong>العنوان:</strong> <?php echo htmlspecialchars($order['address']); ?></p>
                                    </div>
                                </div>
                                
                                <h6 class="mt-3"><i class="fas fa-box"></i> المنتجات</h6>
                                <div class="table-responsive">
                                    <table class="table table-sm">
                                        <thead>
                                            <tr>
                                                <th>المنتج</th>
                                                <th>الكمية</th>
                                                <th>السعر</th>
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
                                                <td><?php echo number_format($item['price'], 2); ?> ج.م</td>
                                            </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <style>
                        .tracking-steps .step {
                            text-align: center;
                            padding: 15px;
                            position: relative;
                            opacity: 0.5;
                        }
                        .tracking-steps .step.active {
                            opacity: 1;
                        }
                        .tracking-steps .step .step-icon {
                            width: 50px;
                            height: 50px;
                            background: #e9ecef;
                            border-radius: 50%;
                            display: flex;
                            align-items: center;
                            justify-content: center;
                            margin: 0 auto 10px;
                            font-size: 20px;
                            color: #6c757d;
                        }
                        .tracking-steps .step.active .step-icon {
                            background: #28a745;
                            color: white;
                        }
                        .tracking-steps .step .step-title {
                            font-size: 12px;
                            font-weight: bold;
                        }
                    </style>
                    
                    <?php else: ?>
                        <div class="alert alert-danger mt-4">
                            <i class="fas fa-exclamation-triangle"></i> 
                            لم نتمكن من العثور على طلب برقم: <strong><?php echo htmlspecialchars($order_number); ?></strong>
                            <br>يرجى التأكد من الرقم والمحاولة مرة أخرى.
                        </div>
                    <?php endif; endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>