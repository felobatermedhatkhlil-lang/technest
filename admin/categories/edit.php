<?php 
session_start();
include '../../includes/db.php';

if(!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: ../index.php');
    exit;
}

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if($id > 0) {
    $stmt = $pdo->prepare("SELECT * FROM categories WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $category = $stmt->fetch(PDO::FETCH_ASSOC);
}

if(!$category) {
    header('Location: index.php');
    exit;
}

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $icon = trim($_POST['icon']);
    
    if(!empty($name)) {
        $stmt = $pdo->prepare("UPDATE categories SET name = :name, description = :description, icon = :icon WHERE id = :id");
        $stmt->execute([
            ':name' => $name,
            ':description' => $description,
            ':icon' => $icon,
            ':id' => $id
        ]);
        
        header('Location: index.php');
        exit;
    } else {
        $error = "يرجى إدخال اسم الفئة";
    }
}
?>

<!DOCTYPE html>
<html dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تعديل فئة - TechNest</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background: #f0f2f5; }
        .form-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            padding: 30px;
        }
        .icon-preview {
            font-size: 48px;
            text-align: center;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 12px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="form-card">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h2><i class="fas fa-edit text-warning"></i> تعديل الفئة</h2>
                        <a href="index.php" class="btn btn-secondary">
                            <i class="fas fa-arrow-right"></i> العودة
                        </a>
                    </div>
                    
                    <?php if(isset($error)): ?>
                        <div class="alert alert-danger"><?php echo $error; ?></div>
                    <?php endif; ?>
                    
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label fw-bold">اسم الفئة *</label>
                            <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($category['name']); ?>" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">أيقونة الفئة</label>
                            <input type="text" name="icon" class="form-control" value="<?php echo htmlspecialchars($category['icon']); ?>">
                            <small class="text-muted">أدخل اسم أيقونة Font Awesome (مثال: fas fa-mobile-alt)</small>
                            <div class="icon-preview mt-2" id="iconPreview">
                                <i class="<?php echo $category['icon']; ?> fa-2x"></i>
                                <span class="d-block mt-2 small">معاينة الأيقونة الحالية</span>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">وصف الفئة</label>
                            <textarea name="description" rows="4" class="form-control"><?php echo htmlspecialchars($category['description']); ?></textarea>
                        </div>
                        
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-warning">
                                <i class="fas fa-save"></i> تحديث الفئة
                            </button>
                            <a href="index.php" class="btn btn-secondary">إلغاء</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        const iconInput = document.querySelector('[name="icon"]');
        const iconPreview = document.getElementById('iconPreview');
        
        iconInput.addEventListener('input', function() {
            const iconClass = this.value;
            if(iconClass) {
                iconPreview.innerHTML = `<i class="${iconClass} fa-2x"></i><span class="d-block mt-2 small">معاينة الأيقونة الجديدة</span>`;
            } else {
                iconPreview.innerHTML = `<i class="fas fa-tag fa-2x"></i><span class="d-block mt-2 small">معاينة الأيقونة</span>`;
            }
        });
    </script>
</body>
</html>