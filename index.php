<?php include 'includes/db.php'; include 'includes/header.php'; ?>
<!-- Hero Section -->
<div class="p-5 mb-4 bg-light rounded-3 text-center">
    <div class="container-fluid py-5">
        <h1 class="display-5 fw-bold">أحدث الأجهزة التكنولوجية</h1>
        <p class="col-md-8 fs-4 mx-auto">اكتشف مجموعة رائعة من الهواتف الذكية، اللابتوبات، والإكسسوارات بأفضل الأسعار.</p>
        <a href="products.php" class="btn btn-primary btn-lg">تسوق الآن</a>
    </div>
</div>

<h2 class="text-center mb-4">منتجات مميزة</h2>
<div class="row">
    <?php
    $stmt = $pdo->query("SELECT * FROM products LIMIT 4");
    while($row = $stmt->fetch()) {
        echo '<div class="col-md-3 mb-4">';
        echo '  <div class="card h-100 shadow-sm product-card">';
        echo '    <img src="assets/images/'.$row['image'].'" class="card-img-top" alt="'.$row['name'].'" onerror="this.src=\'https://via.placeholder.com/300\'">';
        echo '    <div class="card-body text-center">';
        echo '      <h5 class="card-title">'.$row['name'].'</h5>';
        echo '      <p class="card-text text-primary fw-bold">'.number_format($row['price']).' جنيه</p>';
        echo '      <a href="product-details.php?id='.$row['id'].'" class="btn btn-sm btn-outline-secondary">تفاصيل</a>';
        echo '      <button class="btn btn-sm btn-dark add-to-cart" data-id="'.$row['id'].'" data-name="'.$row['name'].'" data-price="'.$row['price'].'"><i class="fas fa-cart-plus"></i> أضف للسلة</button>';
        echo '    </div>';
        echo '  </div>';
        echo '</div>';
    }
    ?>
</div>
<?php include 'includes/footer.php'; ?>