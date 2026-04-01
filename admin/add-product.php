<?php 
session_start();
include '../includes/db.php';

if(!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: index.php');
    exit;
}

// جلب جميع الفئات للقائمة المنسدلة
$categoriesStmt = $pdo->query("SELECT * FROM categories ORDER BY name");
$allCategories = $categoriesStmt->fetchAll(PDO::FETCH_ASSOC);

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $price = floatval($_POST['price']);
    $category = trim($_POST['category']);
    $image = trim($_POST['image']);
    $description = trim($_POST['description']);
    
    // التحقق من صحة البيانات
    $errors = [];
    
    if(empty($name)) {
        $errors[] = "اسم المنتج مطلوب";
    }
    if($price <= 0) {
        $errors[] = "السعر يجب أن يكون أكبر من صفر";
    }
    if(empty($category)) {
        $errors[] = "الفئة مطلوبة";
    }
    if(empty($image)) {
        $errors[] = "اسم الصورة مطلوب";
    }
    if(empty($description)) {
        $errors[] = "وصف المنتج مطلوب";
    }
    
    if(empty($errors)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO products (name, price, category, image, description) VALUES (:name, :price, :category, :image, :description)");
            $stmt->execute([
                ':name' => $name,
                ':price' => $price,
                ':category' => $category,
                ':image' => $image,
                ':description' => $description
            ]);
            
            header('Location: index.php');
            exit;
        } catch(PDOException $e) {
            $errors[] = "خطأ في حفظ البيانات: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إضافة منتج جديد - TechNest</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background: #f5f5f5;
        }
        .form-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            padding: 30px;
        }
        .image-preview {
            width: 120px;
            height: 120px;
            object-fit: cover;
            border-radius: 8px;
            border: 2px solid #ddd;
            margin-top: 10px;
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
                        <h2><i class="fas fa-plus-circle text-success"></i> إضافة منتج جديد</h2>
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
                    
                    <form method="POST" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label class="form-label fw-bold required-field">اسم المنتج</label>
                            <input type="text" name="name" class="form-control" required 
                                   placeholder="مثال: iPhone 15 Pro Max"
                                   value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>">
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold required-field">السعر (جنيه)</label>
                                <input type="number" step="0.01" name="price" class="form-control" required 
                                       placeholder="مثال: 49999.00"
                                       value="<?php echo isset($_POST['price']) ? $_POST['price'] : ''; ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold required-field">الفئة</label>
                                <select name="category" class="form-control" required>
                                    <option value="">-- اختر الفئة --</option>
                                    <?php foreach($allCategories as $cat): ?>
                                        <option value="<?php echo htmlspecialchars($cat['name']); ?>"
                                            <?php echo (isset($_POST['category']) && $_POST['category'] == $cat['name']) ? 'selected' : ''; ?>>
                                            <i class="<?php echo $cat['icon']; ?>"></i> <?php echo htmlspecialchars($cat['name']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <?php if(empty($allCategories)): ?>
                                    <small class="text-danger">
                                        لا توجد فئات! <a href="categories/add.php">أضف فئة أولاً</a>
                                    </small>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold required-field">اسم الصورة</label>
                            <input type="text" name="image" class="form-control" required 
                                   placeholder="iphone15.jpg"
                                   value="<?php echo isset($_POST['image']) ? htmlspecialchars($_POST['image']) : ''; ?>">
                            <small class="text-muted">ضع الصورة في مجلد <code>assets/images/</code> وأدخل اسم الملف هنا</small>
                            <div id="imagePreviewContainer" class="mt-2" style="display: none;">
                                <img id="imagePreview" class="image-preview" alt="معاينة الصورة">
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold required-field">وصف المنتج</label>
                            <textarea name="description" rows="5" class="form-control" required 
                                      placeholder="أدخل وصفًا تفصيليًا للمنتج..."><?php echo isset($_POST['description']) ? htmlspecialchars($_POST['description']) : ''; ?></textarea>
                        </div>
                        
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i> 
                            <strong>نصائح:</strong>
                            <ul class="mb-0 mt-2">
                                <li>استخدم صورًا واضحة وجودة عالية (يوصى بحجم 500x500 بكسل)</li>
                                <li>اكتب وصفًا تفصيليًا للمنتج يوضح المواصفات والمميزات</li>
                                <li>تأكد من اختيار الفئة المناسبة للمنتج</li>
                            </ul>
                        </div>
                        
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-save"></i> حفظ المنتج
                            </button>
                            <a href="index.php" class="btn btn-secondary">إلغاء</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        // معاينة الصورة
        const imageInput = document.querySelector('[name="image"]');
        const previewContainer = document.getElementById('imagePreviewContainer');
        const previewImage = document.getElementById('imagePreview');
        
        imageInput.addEventListener('input', function() {
            const fileName = this.value;
            if(fileName) {
                previewImage.src = '../assets/images/' + fileName;
                previewContainer.style.display = 'block';
                previewImage.onerror = function() {
                    this.src = 'https://via.placeholder.com/120?text=Image+Not+Found';
                };
            } else {
                previewContainer.style.display = 'none';
            }
        });
    </script>
</body>
</html>