<?php 
session_start();
include '../includes/db.php';

// التحقق من تسجيل الدخول
$admin_logged_in = isset($_SESSION['admin_logged_in']) ? $_SESSION['admin_logged_in'] : false;

// صفحة تسجيل الدخول
if(!$admin_logged_in && ($_SERVER['REQUEST_METHOD'] != 'POST' || !isset($_POST['password']) || $_POST['password'] != 'admin123')):
?>
<!DOCTYPE html>
<html dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تسجيل الدخول - لوحة التحكم</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        .login-card {
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            border: none;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-4">
                <div class="card login-card">
                    <div class="card-header bg-dark text-white text-center py-3">
                        <i class="fas fa-microchip fa-2x"></i>
                        <h4 class="mb-0 mt-2">تسجيل الدخول</h4>
                    </div>
                    <div class="card-body p-4">
                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label">كلمة المرور</label>
                                <input type="password" name="password" class="form-control" required>
                            </div>
                            <button type="submit" class="btn btn-dark w-100 py-2">
                                <i class="fas fa-sign-in-alt"></i> دخول
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
<?php 
exit;
else:
    if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['password']) && $_POST['password'] == 'admin123') {
        $_SESSION['admin_logged_in'] = true;
    }
?>

<!DOCTYPE html>
<html dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>لوحة التحكم - TechNest</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background: #f0f2f5;
        }
        .navbar-brand i {
            margin-left: 8px;
        }
        .product-image {
            width: 50px;
            height: 50px;
            object-fit: cover;
            border-radius: 8px;
            background: #f8f9fa;
        }
        .table th {
            background: #343a40;
            color: white;
            font-weight: 500;
        }
        .table td {
            vertical-align: middle;
        }
        .stats-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
            text-align: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            transition: transform 0.2s;
        }
        .stats-card:hover {
            transform: translateY(-5px);
        }
        .btn-action {
            margin: 0 3px;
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
                <a href="orders.php" class="btn btn-outline-light btn-sm me-2">
                    <i class="fas fa-shopping-cart"></i> الطلبات
                </a>
                <a href="complaints.php" class="btn btn-outline-light btn-sm me-2">
                    <i class="fas fa-exclamation-triangle"></i> الشكاوى
                </a>
                <a href="categories/index.php" class="btn btn-outline-light btn-sm me-2">
                    <i class="fas fa-tags"></i> الفئات
                </a>
                <a href="../index.php" target="_blank" class="btn btn-outline-light btn-sm me-2">
                    <i class="fas fa-globe"></i> عرض الموقع
                </a>
                <a href="logout.php" class="btn btn-outline-danger btn-sm">
                    <i class="fas fa-sign-out-alt"></i> تسجيل خروج
                </a>
            </div>
        </div>
    </nav>
    
    <div class="container mt-4">
        <!-- إحصائيات سريعة -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="stats-card">
                    <i class="fas fa-boxes fa-2x text-primary mb-2"></i>
                    <h3 class="mb-0">
                        <?php
                            $countStmt = $pdo->query("SELECT COUNT(*) as total FROM products");
                            $count = $countStmt->fetch(PDO::FETCH_ASSOC);
                            echo $count['total'];
                        ?>
                    </h3>
                    <p class="text-muted mb-0">إجمالي المنتجات</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card">
                    <i class="fas fa-tags fa-2x text-success mb-2"></i>
                    <h3 class="mb-0">
                        <?php
                            $catStmt = $pdo->query("SELECT COUNT(*) as total FROM categories");
                            $catCount = $catStmt->fetch(PDO::FETCH_ASSOC);
                            echo $catCount['total'];
                        ?>
                    </h3>
                    <p class="text-muted mb-0">الفئات المتاحة</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card">
                    <i class="fas fa-shopping-cart fa-2x text-warning mb-2"></i>
                    <h3 class="mb-0">
                        <?php
                            $orderStmt = $pdo->query("SELECT COUNT(*) as total FROM orders");
                            $orderCount = $orderStmt->fetch(PDO::FETCH_ASSOC);
                            echo $orderCount['total'];
                        ?>
                    </h3>
                    <p class="text-muted mb-0">إجمالي الطلبات</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card">
                    <i class="fas fa-exclamation-triangle fa-2x text-danger mb-2"></i>
                    <h3 class="mb-0">
                        <?php
                            $complaintStmt = $pdo->query("SELECT COUNT(*) as total FROM complaints WHERE status = 'pending'");
                            $complaintCount = $complaintStmt->fetch(PDO::FETCH_ASSOC);
                            echo $complaintCount['total'];
                        ?>
                    </h3>
                    <p class="text-muted mb-0">شكاوى قيد الانتظار</p>
                </div>
            </div>
        </div>
        
        <!-- رأس قسم المنتجات مع أزرار الإدارة -->
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3><i class="fas fa-list"></i> إدارة المنتجات</h3>
            <div>
                <a href="add-product.php" class="btn btn-success">
                    <i class="fas fa-plus"></i> إضافة منتج جديد
                </a>
            </div>
        </div>
        
        <!-- جدول المنتجات -->
        <div class="card shadow-sm">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-dark">
                             发展
                                <th style="width: 60px;">#ID</th>
                                <th style="width: 80px;">الصورة</th>
                                <th>الاسم</th>
                                <th style="width: 120px;">السعر</th>
                                <th style="width: 100px;">الفئة</th>
                                <th>الوصف</th>
                                <th style="width: 130px;">الإجراءات</th>
                             </tr>
                        </thead>
                        <tbody>
                            <?php
                            try {
                                $stmt = $pdo->query("SELECT * FROM products ORDER BY id DESC");
                                $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
                                
                                if(count($products) > 0):
                                    foreach($products as $product):
                                        $id = isset($product['id']) ? $product['id'] : '---';
                                        $name = isset($product['name']) ? $product['name'] : 'غير محدد';
                                        $price = isset($product['price']) ? number_format($product['price']) . ' جنيه' : '0 جنيه';
                                        $category = isset($product['category']) ? $product['category'] : 'غير محدد';
                                        $image = isset($product['image']) ? $product['image'] : 'placeholder.jpg';
                                        $description = isset($product['description']) ? mb_substr($product['description'], 0, 60) : 'لا يوجد وصف';
                            ?>
                             发展
                                <td class="fw-bold"><?php echo $id; ?></td>
                                <td>
                                    <img src="../assets/images/<?php echo htmlspecialchars($image); ?>" 
                                         class="product-image" 
                                         alt="<?php echo htmlspecialchars($name); ?>"
                                         onerror="this.src='https://via.placeholder.com/50?text=No+Image'">
                                </td>
                                <td class="fw-bold"><?php echo htmlspecialchars($name); ?></td>
                                <td class="text-success fw-bold"><?php echo $price; ?></td>
                                <td><span class="badge bg-secondary"><?php echo htmlspecialchars($category); ?></span></td>
                                <td class="text-muted small"><?php echo htmlspecialchars($description); ?>...</td>
                                <td>
                                    <a href="edit-product.php?id=<?php echo $id; ?>" class="btn btn-sm btn-warning btn-action">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="delete-product.php?id=<?php echo $id; ?>" 
                                       class="btn btn-sm btn-danger btn-action" 
                                       onclick="return confirm('هل أنت متأكد من حذف المنتج &quot;<?php echo htmlspecialchars($name); ?>&quot;؟')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                              </tr>
                            <?php 
                                    endforeach;
                                else:
                            ?>
                              <tr>
                                <td colspan="7" class="text-center py-5">
                                    <i class="fas fa-box-open fa-3x text-muted mb-3"></i>
                                    <p class="mb-0">لا توجد منتجات في قاعدة البيانات</p>
                                    <a href="add-product.php" class="btn btn-sm btn-primary mt-3">إضافة منتج جديد</a>
                                </td>
                              </tr>
                            <?php 
                                endif;
                            } catch(PDOException $e) {
                                echo '<tr><td colspan="7" class="text-center text-danger py-3">';
                                echo '<i class="fas fa-database"></i> خطأ في قاعدة البيانات: ' . $e->getMessage();
                                echo '</td></tr>';
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        
        <!-- معلومات إضافية -->
        <div class="row mt-4">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-light">
                        <i class="fas fa-info-circle"></i> تعليمات سريعة
                    </div>
                    <div class="card-body">
                        <ul class="mb-0">
                            <li>لإضافة منتج جديد، اضغط على زر <strong>"إضافة منتج جديد"</strong></li>
                            <li>لإدارة الفئات، اضغط على زر <strong>"الفئات"</strong> في شريط التنقل</li>
                            <li>لعرض وإدارة الطلبات، اضغط على زر <strong>"الطلبات"</strong> في شريط التنقل</li>
                            <li>لإدارة الشكاوى، اضغط على زر <strong>"الشكاوى"</strong> في شريط التنقل</li>
                            <li>لتعديل منتج، اضغط على أيقونة <i class="fas fa-edit text-warning"></i> بجانب المنتج</li>
                            <li>لحذف منتج، اضغط على أيقونة <i class="fas fa-trash text-danger"></i> (لا يمكن التراجع)</li>
                            <li>تأكد من وضع صور المنتجات في مجلد <code>assets/images/</code></li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-light">
                        <i class="fas fa-chart-simple"></i> نصائح للتسويق
                    </div>
                    <div class="card-body">
                        <p class="mb-0">✅ استخدم أسماء وصفية للمنتجات</p>
                        <p class="mb-0">✅ ضع أسعارًا واقعية ومنافسة</p>
                        <p class="mb-0">✅ اكتب وصفًا تفصيليًا للمنتج</p>
                        <p class="mb-0">✅ استخدم صورًا واضحة وجودة عالية</p>
                        <p class="mb-0">✅ نظم المنتجات في فئات مناسبة</p>
                        <p class="mb-0">✅ تابع الطلبات الجديدة والشكاوى باستمرار</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
<?php endif; ?>