<?php 
include 'includes/db.php'; 
include 'includes/header.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = :id");
$stmt->execute([':id' => $id]);
$product = $stmt->fetch();

if(!$product):
?>
    <div class="text-center py-5">
        <i class="fas fa-box-open fa-4x text-muted mb-3"></i>
        <h3>المنتج غير موجود</h3>
        <a href="products.php" class="btn btn-primary">العودة للمنتجات</a>
    </div>
<?php else: ?>
    <div class="row">
        <div class="col-md-6">
            <img src="assets/images/<?php echo $product['image']; ?>" class="img-fluid rounded shadow" alt="<?php echo $product['name']; ?>" onerror="this.src='https://via.placeholder.com/500x400?text=No+Image'">
        </div>
        <div class="col-md-6">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php">الرئيسية</a></li>
                    <li class="breadcrumb-item"><a href="products.php">المنتجات</a></li>
                    <li class="breadcrumb-item active" aria-current="page"><?php echo $product['name']; ?></li>
                </ol>
            </nav>
            
            <h1 class="display-5 fw-bold"><?php echo $product['name']; ?></h1>
            <div class="mb-3">
                <span class="badge bg-secondary fs-6"><?php echo $product['category']; ?></span>
            </div>
            <p class="lead"><?php echo $product['description']; ?></p>
            
            <div class="bg-light p-3 rounded mb-3">
                <span class="text-primary fw-bold fs-1"><?php echo number_format($product['price']); ?> جنيه</span>
            </div>
            
            <div class="d-flex gap-3">
                <button class="btn btn-dark btn-lg add-to-cart flex-grow-1" 
                        data-id="<?php echo $product['id']; ?>" 
                        data-name="<?php echo $product['name']; ?>" 
                        data-price="<?php echo $product['price']; ?>">
                    <i class="fas fa-cart-plus"></i> أضف إلى السلة
                </button>
                <a href="cart.php" class="btn btn-outline-primary btn-lg">
                    <i class="fas fa-shopping-cart"></i> عرض السلة
                </a>
            </div>
            
            <hr class="my-4">
            
            <h5>معلومات إضافية:</h5>
            <ul class="list-unstyled">
                <li><i class="fas fa-check-circle text-success me-2"></i> ضمان لمدة عام</li>
                <li><i class="fas fa-truck me-2"></i> توصيل مجاني للطلبات فوق 2000 جنيه</li>
                <li><i class="fas fa-credit-card me-2"></i> دفع آمن عبر الإنترنت</li>
            </ul>
        </div>
    </div>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>