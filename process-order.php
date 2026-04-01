<?php
session_start();
include 'includes/db.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

// استلام البيانات
$fullname = trim($_POST['fullname'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$email = trim($_POST['email'] ?? '');
$address = trim($_POST['address'] ?? '');
$payment_method = trim($_POST['payment_method'] ?? '');
$notes = trim($_POST['notes'] ?? '');
$cart = json_decode($_POST['cart'] ?? '[]', true);
$total = floatval($_POST['total'] ?? 0);

// التحقق من صحة البيانات
$errors = [];

if(empty($fullname)) $errors[] = "الاسم مطلوب";
if(empty($phone)) $errors[] = "رقم الهاتف مطلوب";
if(empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "بريد إلكتروني صالح مطلوب";
if(empty($address)) $errors[] = "العنوان مطلوب";
if(empty($payment_method)) $errors[] = "طريقة الدفع مطلوبة";
if(empty($cart)) $errors[] = "السلة فارغة";

if(!empty($errors)) {
    echo json_encode(['success' => false, 'message' => implode(', ', $errors)]);
    exit;
}

// حساب الإجمالي للتأكد
$calculated_total = 0;
foreach($cart as $item) {
    $calculated_total += $item['price'] * $item['quantity'];
}

if(abs($calculated_total - $total) > 0.01) {
    echo json_encode(['success' => false, 'message' => 'خطأ في حساب الإجمالي']);
    exit;
}

// إنشاء رقم طلب فريد
function generateOrderNumber() {
    return 'ORD-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -6));
}

$order_number = generateOrderNumber();
$items_json = json_encode($cart);

try {
    $stmt = $pdo->prepare("INSERT INTO orders (order_number, fullname, phone, email, address, payment_method, notes, items, total) 
                           VALUES (:order_number, :fullname, :phone, :email, :address, :payment_method, :notes, :items, :total)");
    
    $stmt->execute([
        ':order_number' => $order_number,
        ':fullname' => $fullname,
        ':phone' => $phone,
        ':email' => $email,
        ':address' => $address,
        ':payment_method' => $payment_method,
        ':notes' => $notes,
        ':items' => $items_json,
        ':total' => $total
    ]);
    
    // تخزين رقم الطلب في الجلسة
    $_SESSION['last_order_number'] = $order_number;
    
    echo json_encode([
        'success' => true,
        'order_number' => $order_number,
        'message' => 'تم استلام الطلب بنجاح'
    ]);
    
} catch(PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'خطأ في قاعدة البيانات: ' . $e->getMessage()]);
}
?>