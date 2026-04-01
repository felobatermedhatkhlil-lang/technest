<?php 
session_start();
include '../includes/db.php';

if(!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: index.php');
    exit;
}

// تحديث حالة الطلب
if(isset($_POST['update_status']) && isset($_POST['order_id']) && isset($_POST['status'])) {
    $order_id = intval($_POST['order_id']);
    $status = $_POST['status'];
    
    $stmt = $pdo->prepare("UPDATE orders SET status = :status WHERE id = :id");
    $stmt->execute([':status' => $status, ':id' => $order_id]);
    
    header('Location: orders.php');
    exit;
}

// حذف جميع الطلبات التي حالتها "تم التسليم"
if(isset($_POST['delete_delivered_orders'])) {
    $stmt = $pdo->prepare("DELETE FROM orders WHERE status = 'delivered'");
    $stmt->execute();
    $deleted_count = $stmt->rowCount();
    header('Location: orders.php?deleted=' . $deleted_count);
    exit;
}

// حذف طلب فردي
if(isset($_GET['delete_single_order']) && isset($_GET['order_id'])) {
    $order_id = intval($_GET['order_id']);
    $checkStmt = $pdo->prepare("SELECT status, order_number FROM orders WHERE id = :id");
    $checkStmt->execute([':id' => $order_id]);
    $order = $checkStmt->fetch(PDO::FETCH_ASSOC);
    
    if($order && $order['status'] == 'delivered') {
        $stmt = $pdo->prepare("DELETE FROM orders WHERE id = :id AND status = 'delivered'");
        $stmt->execute([':id' => $order_id]);
        header('Location: orders.php?deleted_single=' . urlencode($order['order_number']));
        exit;
    } else {
        header('Location: orders.php?error=not_delivered');
        exit;
    }
}
?>

<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إدارة الطلبات - TechNest</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            direction: rtl;
        }
        body {
            background: #f0f2f5;
            font-family: 'Tahoma', 'Segoe UI', system-ui;
        }
        /* بطاقات الإحصائيات */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
            gap: 15px;
            margin-bottom: 25px;
        }
        .stat-card {
            background: white;
            border-radius: 16px;
            padding: 15px 12px;
            text-align: center;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            transition: transform 0.2s, box-shadow 0.2s;
            cursor: pointer;
            border-right: 4px solid;
        }
        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        }
        .stat-card .stat-icon {
            font-size: 28px;
            margin-bottom: 8px;
        }
        .stat-card .stat-number {
            font-size: 28px;
            font-weight: bold;
            margin: 5px 0;
        }
        .stat-card .stat-label {
            font-size: 13px;
            color: #6c757d;
        }
        .stat-card.pending { border-right-color: #ffc107; }
        .stat-card.processing { border-right-color: #17a2b8; }
        .stat-card.shipped { border-right-color: #007bff; }
        .stat-card.delivered { border-right-color: #28a745; }
        .stat-card.cancelled { border-right-color: #dc3545; }
        .stat-card.total { border-right-color: #6c757d; }
        
        /* بطاقات الطلبات */
        .order-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.08);
            margin-bottom: 25px;
            transition: transform 0.2s, box-shadow 0.2s;
            overflow: hidden;
        }
        .order-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.12);
        }
        .order-header {
            background: linear-gradient(135deg, #2c3e50 0%, #1a2632 100%);
            color: white;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }
        .order-number {
            font-size: 18px;
            font-weight: bold;
            font-family: monospace;
            background: rgba(255,255,255,0.2);
            padding: 5px 15px;
            border-radius: 25px;
        }
        .order-date {
            font-size: 13px;
            opacity: 0.8;
        }
        .order-body {
            padding: 20px;
        }
        .customer-info {
            background: #f8f9fa;
            border-radius: 12px;
            padding: 15px;
            margin-bottom: 20px;
        }
        .customer-info h6 {
            color: #2c3e50;
            margin-bottom: 12px;
            border-right: 3px solid #667eea;
            padding-right: 10px;
        }
        .customer-info p {
            margin-bottom: 8px;
            font-size: 14px;
        }
        .customer-info strong {
            display: inline-block;
            width: 70px;
            color: #6c757d;
        }
        .products-table {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            margin-bottom: 15px;
        }
        .products-table table {
            margin-bottom: 0;
        }
        .products-table th {
            background: #e9ecef;
            font-weight: 600;
            font-size: 13px;
        }
        .products-table td {
            font-size: 13px;
            vertical-align: middle;
        }
        .status-badge {
            display: inline-block;
            padding: 5px 15px;
            border-radius: 25px;
            font-size: 12px;
            font-weight: bold;
        }
        .status-pending { background: #ffc107; color: #000; }
        .status-processing { background: #17a2b8; color: #fff; }
        .status-shipped { background: #007bff; color: #fff; }
        .status-delivered { background: #28a745; color: #fff; }
        .status-cancelled { background: #dc3545; color: #fff; }
        .order-actions {
            display: flex;
            gap: 10px;
            justify-content: flex-end;
            margin-top: 15px;
            padding-top: 15px;
            border-top: 1px solid #e9ecef;
        }
        .btn-action {
            padding: 6px 18px;
            border-radius: 25px;
            font-size: 13px;
        }
        .empty-orders {
            text-align: center;
            padding: 60px 20px;
            background: white;
            border-radius: 15px;
        }
        .empty-orders i {
            font-size: 64px;
            color: #cbd5e0;
            margin-bottom: 20px;
        }
        .payment-method {
            background: #e9ecef;
            display: inline-block;
            padding: 3px 12px;
            border-radius: 20px;
            font-size: 12px;
        }
        .filter-active {
            background: #e9ecef;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-dark bg-dark shadow-sm">
        <div class="container">
            <span class="navbar-brand">
                <i class="fas fa-microchip"></i> TechNest | لوحة التحكم
            </span>
            <div>
                <a href="index.php" class="btn btn-outline-light btn-sm me-2">
                    <i class="fas fa-boxes"></i> المنتجات
                </a>
                <a href="categories/index.php" class="btn btn-outline-light btn-sm me-2">
                    <i class="fas fa-tags"></i> الفئات
                </a>
                <a href="logout.php" class="btn btn-outline-danger btn-sm">
                    <i class="fas fa-sign-out-alt"></i> تسجيل خروج
                </a>
            </div>
        </div>
    </nav>
    
    <div class="container mt-4">
        <!-- العنوان -->
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
            <h2 class="mb-0">
                <i class="fas fa-shopping-cart text-primary"></i> إدارة الطلبات
                <small class="text-muted fs-6 me-2">(كل طلب في بطاقة منفصلة)</small>
            </h2>
        </div>
        
        <?php
        // جلب إحصائيات جميع الحالات
        $totalStmt = $pdo->query("SELECT COUNT(*) as count FROM orders");
        $totalCount = $totalStmt->fetch(PDO::FETCH_ASSOC);
        
        $pendingStmt = $pdo->query("SELECT COUNT(*) as count FROM orders WHERE status = 'pending'");
        $pendingCount = $pendingStmt->fetch(PDO::FETCH_ASSOC);
        
        $processingStmt = $pdo->query("SELECT COUNT(*) as count FROM orders WHERE status = 'processing'");
        $processingCount = $processingStmt->fetch(PDO::FETCH_ASSOC);
        
        $shippedStmt = $pdo->query("SELECT COUNT(*) as count FROM orders WHERE status = 'shipped'");
        $shippedCount = $shippedStmt->fetch(PDO::FETCH_ASSOC);
        
        $deliveredStmt = $pdo->query("SELECT COUNT(*) as count FROM orders WHERE status = 'delivered'");
        $deliveredCount = $deliveredStmt->fetch(PDO::FETCH_ASSOC);
        
        $cancelledStmt = $pdo->query("SELECT COUNT(*) as count FROM orders WHERE status = 'cancelled'");
        $cancelledCount = $cancelledStmt->fetch(PDO::FETCH_ASSOC);
        ?>
        
        <!-- بطاقات الإحصائيات لكل حالة -->
        <div class="stats-grid">
            <div class="stat-card total" onclick="filterOrders('all')">
                <div class="stat-icon"><i class="fas fa-chart-line"></i></div>
                <div class="stat-number"><?php echo $totalCount['count']; ?></div>
                <div class="stat-label">إجمالي الطلبات</div>
            </div>
            <div class="stat-card pending" onclick="filterOrders('pending')">
                <div class="stat-icon"><i class="fas fa-clock"></i></div>
                <div class="stat-number"><?php echo $pendingCount['count']; ?></div>
                <div class="stat-label">قيد المراجعة</div>
            </div>
            <div class="stat-card processing" onclick="filterOrders('processing')">
                <div class="stat-icon"><i class="fas fa-cogs"></i></div>
                <div class="stat-number"><?php echo $processingCount['count']; ?></div>
                <div class="stat-label">قيد التجهيز</div>
            </div>
            <div class="stat-card shipped" onclick="filterOrders('shipped')">
                <div class="stat-icon"><i class="fas fa-truck"></i></div>
                <div class="stat-number"><?php echo $shippedCount['count']; ?></div>
                <div class="stat-label">تم الشحن</div>
            </div>
            <div class="stat-card delivered" onclick="filterOrders('delivered')">
                <div class="stat-icon"><i class="fas fa-check-circle"></i></div>
                <div class="stat-number"><?php echo $deliveredCount['count']; ?></div>
                <div class="stat-label">تم التسليم</div>
            </div>
            <div class="stat-card cancelled" onclick="filterOrders('cancelled')">
                <div class="stat-icon"><i class="fas fa-ban"></i></div>
                <div class="stat-number"><?php echo $cancelledCount['count']; ?></div>
                <div class="stat-label">ملغي</div>
            </div>
        </div>
        
        <!-- زر حذف الطلبات المكتملة -->
        <?php if($deliveredCount['count'] > 0): ?>
        <div class="mb-3 text-end">
            <form method="POST" style="display: inline-block;" onsubmit="return confirm('⚠️ تحذير!\n\nسيتم حذف ' + <?php echo $deliveredCount['count']; ?> + ' طلب مكتمل نهائياً.\n\nهل أنت متأكد؟\n\nلا يمكن التراجع!');">
                <button type="submit" name="delete_delivered_orders" class="btn btn-danger btn-sm">
                    <i class="fas fa-trash-alt"></i> حذف جميع الطلبات المكتملة (<?php echo $deliveredCount['count']; ?>)
                </button>
            </form>
        </div>
        <?php endif; ?>
        
        <!-- رسائل التنبيه -->
        <?php if(isset($_GET['deleted'])): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <i class="fas fa-check-circle"></i> تم حذف <?php echo htmlspecialchars($_GET['deleted']); ?> طلب مكتمل بنجاح!
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <?php if(isset($_GET['deleted_single'])): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <i class="fas fa-check-circle"></i> تم حذف الطلب رقم <strong><?php echo htmlspecialchars($_GET['deleted_single']); ?></strong> بنجاح!
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <?php if(isset($_GET['error']) && $_GET['error'] == 'not_delivered'): ?>
            <div class="alert alert-warning alert-dismissible fade show">
                <i class="fas fa-exclamation-triangle"></i> لا يمكن حذف هذا الطلب إلا إذا كانت حالته "تم التسليم"!
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <!-- الفلتر المخفي -->
        <input type="hidden" id="status-filter" value="all">
        
        <!-- عرض الطلبات كبطاقات منفصلة -->
        <div id="orders-container">
            <?php
            $stmt = $pdo->query("SELECT * FROM orders ORDER BY id DESC");
            $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            $payment_methods = [
                'cod' => 'الدفع عند الاستلام',
                'card' => 'بطاقة ائتمان',
                'instapay' => 'إنستاباي'
            ];
            
            $status_names = [
                'pending' => 'قيد المراجعة',
                'processing' => 'قيد التجهيز',
                'shipped' => 'تم الشحن',
                'delivered' => 'تم التسليم',
                'cancelled' => 'ملغي'
            ];
            
            if(count($orders) > 0):
                foreach($orders as $order):
                    $statusClass = 'status-' . $order['status'];
            ?>
            
            <!-- بطاقة الطلب المنفصلة -->
            <div class="order-card" data-status="<?php echo $order['status']; ?>">
                <div class="order-header">
                    <div>
                        <span class="order-number">📋 <?php echo htmlspecialchars($order['order_number']); ?></span>
                        <span class="order-date me-3">
                            <i class="far fa-calendar-alt"></i> <?php echo date('Y-m-d H:i', strtotime($order['created_at'])); ?>
                        </span>
                    </div>
                    <span class="status-badge <?php echo $statusClass; ?>">
                        <?php echo $status_names[$order['status']]; ?>
                    </span>
                </div>
                
                <div class="order-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="customer-info">
                                <h6><i class="fas fa-user-circle"></i> معلومات العميل</h6>
                                <p><strong>الاسم:</strong> <?php echo htmlspecialchars($order['fullname']); ?></p>
                                <p><strong>الهاتف:</strong> <?php echo htmlspecialchars($order['phone']); ?></p>
                                <p><strong>البريد:</strong> <?php echo htmlspecialchars($order['email']); ?></p>
                                <p><strong>العنوان:</strong> <?php echo htmlspecialchars($order['address']); ?></p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="customer-info">
                                <h6><i class="fas fa-credit-card"></i> معلومات الدفع</h6>
                                <p><strong>طريقة الدفع:</strong> 
                                    <span class="payment-method">
                                        <?php echo $payment_methods[$order['payment_method']] ?? $order['payment_method']; ?>
                                    </span>
                                </p>
                                <?php if(!empty($order['notes'])): ?>
                                    <p><strong>ملاحظات:</strong> <?php echo nl2br(htmlspecialchars($order['notes'])); ?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    
                    <div class="products-table">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th style="width: 50px;">#</th>
                                    <th>المنتج</th>
                                    <th style="width: 80px;">الكمية</th>
                                    <th style="width: 100px;">السعر</th>
                                    <th style="width: 120px;">الإجمالي</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $items = json_decode($order['items'], true);
                                $counter = 1;
                                foreach($items as $item): 
                                ?>
                                 <tr>
                                    <td><?php echo $counter++; ?></td>
                                    <td class="text-end"><?php echo htmlspecialchars($item['name']); ?></td>
                                    <td><?php echo $item['quantity']; ?></td>
                                    <td><?php echo number_format($item['price'], 2); ?> ج.م</td>
                                    <td class="fw-bold"><?php echo number_format($item['price'] * $item['quantity'], 2); ?> ج.م</td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                            <tfoot>
                                <tr class="table-light">
                                    <td colspan="4" class="text-end fw-bold">الإجمالي الكلي:</td>
                                    <td class="fw-bold text-success"><?php echo number_format($order['total'], 2); ?> ج.م</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                    
                    <div class="order-actions">
                        <form method="POST" class="d-inline-block">
                            <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                            <select name="status" class="form-select form-select-sm d-inline-block" style="width: auto;">
                                <option value="pending" <?php echo $order['status'] == 'pending' ? 'selected' : ''; ?>>قيد المراجعة</option>
                                <option value="processing" <?php echo $order['status'] == 'processing' ? 'selected' : ''; ?>>قيد التجهيز</option>
                                <option value="shipped" <?php echo $order['status'] == 'shipped' ? 'selected' : ''; ?>>تم الشحن</option>
                                <option value="delivered" <?php echo $order['status'] == 'delivered' ? 'selected' : ''; ?>>تم التسليم</option>
                                <option value="cancelled" <?php echo $order['status'] == 'cancelled' ? 'selected' : ''; ?>>ملغي</option>
                            </select>
                            <button type="submit" name="update_status" class="btn btn-sm btn-primary btn-action">
                                <i class="fas fa-save"></i> تحديث
                            </button>
                        </form>
                        
                        <?php if($order['status'] == 'delivered'): ?>
                            <a href="?delete_single_order=1&order_id=<?php echo $order['id']; ?>" 
                               class="btn btn-sm btn-danger btn-action"
                               onclick="return confirm('⚠️ تحذير!\n\nهل أنت متأكد من حذف الطلب رقم <?php echo $order['order_number']; ?>؟\n\nلا يمكن التراجع!');">
                                <i class="fas fa-trash-alt"></i> حذف الطلب
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <?php 
                endforeach;
            else: 
            ?>
            
            <div class="empty-orders">
                <i class="fas fa-shopping-cart"></i>
                <h4>لا توجد طلبات بعد</h4>
                <p class="text-muted">عندما يقوم العملاء بتقديم طلبات، ستظهر هنا في بطاقات منفصلة.</p>
            </div>
            
            <?php endif; ?>
        </div>
        
        <!-- معلومات عن الحالات -->
        <div class="card mt-4">
            <div class="card-header bg-light">
                <i class="fas fa-info-circle"></i> شرح حالات الطلبات
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-md-2 col-sm-4 mb-2">
                        <span class="status-badge status-pending">قيد المراجعة</span>
                        <p class="small mt-1 mb-0">طلب جديد</p>
                    </div>
                    <div class="col-md-2 col-sm-4 mb-2">
                        <span class="status-badge status-processing">قيد التجهيز</span>
                        <p class="small mt-1 mb-0">يتم التجهيز</p>
                    </div>
                    <div class="col-md-2 col-sm-4 mb-2">
                        <span class="status-badge status-shipped">تم الشحن</span>
                        <p class="small mt-1 mb-0">تم الإرسال</p>
                    </div>
                    <div class="col-md-2 col-sm-4 mb-2">
                        <span class="status-badge status-delivered">تم التسليم</span>
                        <p class="small mt-1 mb-0">يمكن حذفه</p>
                    </div>
                    <div class="col-md-2 col-sm-4 mb-2">
                        <span class="status-badge status-cancelled">ملغي</span>
                        <p class="small mt-1 mb-0">تم الإلغاء</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        // دالة لتصفية الطلبات حسب الحالة
        function filterOrders(status) {
            // تحديث القيمة المخفية
            document.getElementById('status-filter').value = status;
            
            // الحصول على جميع بطاقات الطلبات
            const orders = document.querySelectorAll('.order-card');
            
            orders.forEach(order => {
                const orderStatus = order.getAttribute('data-status');
                
                if(status === 'all' || orderStatus === status) {
                    order.style.display = 'block';
                } else {
                    order.style.display = 'none';
                }
            });
            
            // إضافة تأثير بصري للبطاقة المختارة
            const statCards = document.querySelectorAll('.stat-card');
            statCards.forEach(card => {
                card.style.opacity = '0.7';
                card.style.transform = 'scale(0.98)';
            });
            
            // تمييز البطاقة المختارة
            let selectedCard;
            if(status === 'all') selectedCard = document.querySelector('.stat-card.total');
            else if(status === 'pending') selectedCard = document.querySelector('.stat-card.pending');
            else if(status === 'processing') selectedCard = document.querySelector('.stat-card.processing');
            else if(status === 'shipped') selectedCard = document.querySelector('.stat-card.shipped');
            else if(status === 'delivered') selectedCard = document.querySelector('.stat-card.delivered');
            else if(status === 'cancelled') selectedCard = document.querySelector('.stat-card.cancelled');
            
            if(selectedCard) {
                selectedCard.style.opacity = '1';
                selectedCard.style.transform = 'scale(1)';
                selectedCard.style.boxShadow = '0 8px 20px rgba(0,0,0,0.15)';
            }
        }
    </script>
</body>
</html>