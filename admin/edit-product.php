<?php 
session_start();
include '../includes/db.php';

if(!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: index.php');
    exit;
}

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if($id > 0) {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);
}

if(!$product) {
    header('Location: index.php');
    exit;
}

// جلب جميع الفئات
$categoriesStmt = $pdo->query("SELECT * FROM categories ORDER BY name");
$allCategories = $categoriesStmt->fetchAll(PDO::FETCH_ASSOC);

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $price = floatval($_POST['price']);
    $category = trim($_POST['category']);
    $image = trim($_POST['image']);
    $description = trim($_POST['description']);
    
    $errors = [];
    
    if(empty($name)) $errors[] = "اسم المنتج مطلوب";
    if($price <= 0) $errors[] = "السعر يجب أن يكون أكبر من صفر";
    if(empty($category)) $errors[] = "الفئة مطلوبة";
    if(empty($image)) $errors[] = "اسم الصورة مطلوب";
    
    if(empty($errors)) {
        try {
            $stmt = $pdo->prepare("UPDATE products SET name = :name, price = :price, category = :category, image = :image, description = :description WHERE id = :id");
            $stmt->execute([
                ':name' => $name,
                ':price' => $price,
                ':category' => $category,
                ':image' => $image,
                ':description' => $description,
                ':id' => $id
            ]);
            
            header('Location: index.php');
            exit;
        } catch(PDOException $e) {
            $errors[] = "خطأ في تحديث البيانات: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تعديل منتج - TechNest</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background: #f5f5f5; }
        .form-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            padding: 30px;
        }
        .product-image-preview {
            width: 120px;
            height: 120px;
            object-fit: cover;
            border-radius: 8px;
            border: 2px solid #ddd;
        }
        .required-field::after {
            content: "*";
            color: red;
            margin-right: 4px;
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="form-card">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h2><i class="fas fa-edit text-warning"></i> تعديل المنتج</h2>
                        <div>
                            <a href="categories/index.php" class="btn btn-info me-2">
                                <i class="fas fa-tags"></i> إدارة الفئات
                            </a>
                            <a href="index.php" class="btn btn-secondary">
                                <i class="fas fa-arrow-right"></i> العودة
                            </a>
                        </div>
                    </div>
                    
                    <?php if(!empty($errors)): ?>
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                <?php foreach($errors as $error): ?>
                                    <li><?php echo $error; ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>
                    
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label fw-bold required-field">اسم المنتج</label>
                            <input type="text" name="name" class="form-control" required 
                                   value="<?php echo htmlspecialchars($product['name']); ?>">
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold required-field">السعر (جنيه)</label>
                                <input type="number" step="0.01" name="price" class="form-control" required 
                                       value="<?php echo $product['price']; ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold required-field">الفئة</label>
                                <select name="category" class="form-control" required>
                                    <option value="">-- اختر الفئة --</option>
                                    <?php foreach($allCategories as $cat): ?>
                                        <option value="<?php echo htmlspecialchars($cat['name']); ?>"
                                            <?php echo ($product['category'] == $cat['name']) ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($cat['name']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold required-field">اسم الصورة</label>
                            <input type="text" name="image" class="form-control" required 
                                   value="<?php echo htmlspecialchars($product['image']); ?>">
                            <div class="mt-2">
                                <img src="../assets/images/<?php echo $product['image']; ?>" 
                                     class="product-image-preview" 
                                     alt="صورة المنتج"
                                     onerror="this.src='https://via.placeholder.com/120?text=No+Image'">
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold required-field">وصف المنتج</label>
                            <textarea name="description" rows="5" class="form-control" required><?php echo htmlspecialchars($product['description']); ?></textarea>
                        </div>
                        
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-warning">
                                <i class="fas fa-save"></i> تحديث المنتج
                            </button>
                            <a href="index.php" class="btn btn-secondary">إلغاء</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>