<?php 
include 'includes/db.php'; 
include 'includes/header.php';

// الحصول على الفئة المختارة (إن وجدت)
$category = isset($_GET['category']) ? $_GET['category'] : 'all';
$search = isset($_GET['search']) ? $_GET['search'] : '';

// بناء الاستعلام
$sql = "SELECT * FROM products WHERE 1=1";
$params = [];

if ($category != 'all') {
    $sql .= " AND category = :category";
    $params[':category'] = $category;
}

if (!empty($search)) {
    $sql .= " AND (name LIKE :search OR description LIKE :search)";
    $params[':search'] = "%$search%";
}

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();
?>

<div class="row mb-4">
    <div class="col-md-8">
        <h2 class="fw-bold">جميع المنتجات</h2>
        <p class="text-muted">اكتشف أحدث الأجهزة التكنولوجية</p>
    </div>
    <div class="col-md-4">
        <form method="GET" action="products.php" class="d-flex gap-2">
            <input type="text" name="search" class="form-control" placeholder="ابحث عن منتج..." value="<?php echo htmlspecialchars($search); ?>">
            <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i></button>
        </form>
    </div>
</div>

<div class="row mb-4">
    <div class="col-12">
        <div class="btn-group" role="group">
            <a href="products.php?category=all" class="btn btn-outline-primary <?php echo $category == 'all' ? 'active' : ''; ?>">الكل</a>
            <a href="products.php?category=هواتف" class="btn btn-outline-primary <?php echo $category == 'هواتف' ? 'active' : ''; ?>">هواتف</a>
            <a href="products.php?category=لابتوب" class="btn btn-outline-primary <?php echo $category == 'لابتوب' ? 'active' : ''; ?>">لابتوب</a>
            <a href="products.php?category=سماعات" class="btn btn-outline-primary <?php echo $category == 'سماعات' ? 'active' : ''; ?>">سماعات</a>
            <a href="products.php?category=تابلت" class="btn btn-outline-primary <?php echo $category == 'تابلت' ? 'active' : ''; ?>">تابلت</a>
            <a href="products.php?category=ساعات ذكية" class="btn btn-outline-primary <?php echo $category == 'ساعات ذكية' ? 'active' : ''; ?>">ساعات ذكية</a>
        </div>
    </div>
</div>

<div class="row">
    <?php if(count($products) > 0): ?>
        <?php foreach($products as $product): ?>
            <div class="col-md-4 col-lg-3 mb-4 product-item" data-category="<?php echo $product['category']; ?>">
                <div class="card h-100 shadow-sm product-card">
                    <img src="assets/images/<?php echo $product['image']; ?>" class="card-img-top" alt="<?php echo $product['name']; ?>" onerror="this.src='https://via.placeholder.com/300x200?text=No+Image'">
                    <div class="card-body text-center">
                        <span class="badge bg-secondary mb-2"><?php echo $product['category']; ?></span>
                        <h5 class="card-title"><?php echo $product['name']; ?></h5>
                        <p class="card-text text-primary fw-bold fs-5"><?php echo number_format($product['price']); ?> جنيه</p>
                        <p class="card-text small text-muted"><?php echo mb_substr($product['description'], 0, 60); ?>...</p>
                        <div class="d-flex justify-content-center gap-2">
                            <a href="product-details.php?id=<?php echo $product['id']; ?>" class="btn btn-sm btn-outline-secondary">
                                <i class="fas fa-info-circle"></i> تفاصيل
                            </a>
                            <button class="btn btn-sm btn-dark add-to-cart" 
                                    data-id="<?php echo $product['id']; ?>" 
                                    data-name="<?php echo $product['name']; ?>" 
                                    data-price="<?php echo $product['price']; ?>">
                                <i class="fas fa-cart-plus"></i> أضف
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="col-12 text-center py-5">
            <i class="fas fa-search fa-4x text-muted mb-3"></i>
            <h3>لا توجد منتجات</h3>
            <p>لم نعثر على منتجات مطابقة لبحثك. حاول مرة أخرى!</p>
            <a href="products.php" class="btn btn-primary">عرض جميع المنتجات</a>
        </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>