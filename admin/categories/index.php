<?php 
session_start();
include '../../includes/db.php';

// التحقق من تسجيل الدخول
if(!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: ../index.php');
    exit;
}
?>

<!DOCTYPE html>
<html dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إدارة الفئات - TechNest</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background: #f0f2f5; }
        .category-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
            transition: transform 0.2s, box-shadow 0.2s;
            cursor: pointer;
        }
        .category-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }
        .category-icon {
            font-size: 48px;
            color: #667eea;
            margin-bottom: 15px;
        }
        .category-name {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 8px;
        }
        .category-count {
            font-size: 14px;
            color: #6c757d;
        }
        .action-buttons {
            margin-top: 15px;
        }
        .btn-icon {
            margin: 0 5px;
        }
        .stats-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            text-align: center;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-dark bg-dark shadow-sm">
        <div class="container">
            <span class="navbar-brand"><i class="fas fa-microchip"></i> TechNest | لوحة التحكم</span>
            <div>
                <a href="../index.php" class="btn btn-outline-light btn-sm me-2">
                    <i class="fas fa-arrow-right"></i> عودة للوحة الرئيسية
                </a>
                <a href="../logout.php" class="btn btn-outline-danger btn-sm">
                    <i class="fas fa-sign-out-alt"></i> تسجيل خروج
                </a>
            </div>
        </div>
    </nav>
    
    <div class="container mt-4">
        <!-- رأس الصفحة -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="fas fa-tags"></i> إدارة الفئات</h2>
            <a href="add.php" class="btn btn-success">
                <i class="fas fa-plus"></i> إضافة فئة جديدة
            </a>
        </div>
        
        <!-- إحصائيات -->
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="stats-card">
                    <i class="fas fa-tags fa-2x text-primary mb-2"></i>
                    <h3 class="mb-0">
                        <?php
                            $countStmt = $pdo->query("SELECT COUNT(*) as total FROM categories");
                            $count = $countStmt->fetch(PDO::FETCH_ASSOC);
                            echo $count['total'];
                        ?>
                    </h3>
                    <p class="text-muted mb-0">إجمالي الفئات</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stats-card">
                    <i class="fas fa-boxes fa-2x text-success mb-2"></i>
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
            <div class="col-md-4">
                <div class="stats-card">
                    <i class="fas fa-chart-line fa-2x text-warning mb-2"></i>
                    <h3 class="mb-0">
                        <?php
                            $avgStmt = $pdo->query("SELECT AVG(price) as avg FROM products");
                            $avg = $avgStmt->fetch(PDO::FETCH_ASSOC);
                            echo number_format($avg['avg'], 0);
                        ?>
                    </h3>
                    <p class="text-muted mb-0">متوسط سعر المنتج</p>
                </div>
            </div>
        </div>
        
        <!-- عرض الفئات -->
        <div class="row">
            <?php
            try {
                $stmt = $pdo->query("SELECT * FROM categories ORDER BY id DESC");
                $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
                
                if(count($categories) > 0):
                    foreach($categories as $cat):
                        // حساب عدد المنتجات في هذه الفئة
                        $countStmt = $pdo->prepare("SELECT COUNT(*) as count FROM products WHERE category = :category OR category_id = :id");
                        $countStmt->execute([
                            ':category' => $cat['name'],
                            ':id' => $cat['id']
                        ]);
                        $productCount = $countStmt->fetch(PDO::FETCH_ASSOC);
                        
                        $icon = isset($cat['icon']) ? $cat['icon'] : 'fas fa-tag';
            ?>
                <div class="col-md-4 col-lg-3">
                    <div class="category-card">
                        <div class="text-center">
                            <i class="<?php echo $icon; ?> category-icon"></i>
                            <h5 class="category-name"><?php echo htmlspecialchars($cat['name']); ?></h5>
                            <p class="category-count">
                                <i class="fas fa-box"></i> <?php echo $productCount['count']; ?> منتج
                            </p>
                            <?php if(!empty($cat['description'])): ?>
                                <p class="small text-muted"><?php echo htmlspecialchars($cat['description']); ?></p>
                            <?php endif; ?>
                            <div class="action-buttons">
                                <a href="edit.php?id=<?php echo $cat['id']; ?>" class="btn btn-sm btn-warning btn-icon">
                                    <i class="fas fa-edit"></i> تعديل
                                </a>
                                <a href="delete.php?id=<?php echo $cat['id']; ?>" 
                                   class="btn btn-sm btn-danger btn-icon"
                                   onclick="return confirm('هل أنت متأكد من حذف الفئة &quot;<?php echo htmlspecialchars($cat['name']); ?>&quot;؟\\n\\nملاحظة: المنتجات المرتبطة بهذه الفئة ستبقى ولكن بدون فئة.')">
                                    <i class="fas fa-trash"></i> حذف
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php 
                    endforeach;
                else:
            ?>
                <div class="col-12 text-center py-5">
                    <i class="fas fa-tags fa-4x text-muted mb-3"></i>
                    <h4>لا توجد فئات</h4>
                    <p>أضف فئة جديدة لتنظيم منتجاتك بشكل أفضل</p>
                    <a href="add.php" class="btn btn-primary">إضافة فئة جديدة</a>
                </div>
            <?php 
                endif;
            } catch(PDOException $e) {
                echo '<div class="col-12"><div class="alert alert-danger">خطأ: ' . $e->getMessage() . '</div></div>';
            }
            ?>
        </div>
    </div>
</body>
</html>