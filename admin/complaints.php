<?php 
session_start();
include '../includes/db.php';

if(!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: index.php');
    exit;
}

// تحديث حالة الشكوى
if(isset($_POST['update_status']) && isset($_POST['complaint_id']) && isset($_POST['status'])) {
    $complaint_id = intval($_POST['complaint_id']);
    $status = $_POST['status'];
    
    $stmt = $pdo->prepare("UPDATE complaints SET status = :status WHERE id = :id");
    $stmt->execute([':status' => $status, ':id' => $complaint_id]);
    
    header('Location: complaints.php');
    exit;
}

// إضافة رد
if(isset($_POST['add_reply']) && isset($_POST['complaint_id']) && isset($_POST['reply'])) {
    $complaint_id = intval($_POST['complaint_id']);
    $reply = trim($_POST['reply']);
    
    if(!empty($reply)) {
        $stmt = $pdo->prepare("UPDATE complaints SET reply = :reply, status = 'replied' WHERE id = :id");
        $stmt->execute([':reply' => $reply, ':id' => $complaint_id]);
        
        header('Location: complaints.php');
        exit;
    }
}

// حذف شكوى
if(isset($_GET['delete']) && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $stmt = $pdo->prepare("DELETE FROM complaints WHERE id = :id");
    $stmt->execute([':id' => $id]);
    
    header('Location: complaints.php?deleted=1');
    exit;
}
?>

<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إدارة الشكاوى - TechNest</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background: #f0f2f5; }
        .complaint-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.08);
            margin-bottom: 20px;
            overflow: hidden;
            transition: transform 0.2s;
        }
        .complaint-card:hover { transform: translateY(-2px); }
        .complaint-header {
            background: linear-gradient(135deg, #dc3545 0%, #b02a37 100%);
            color: white;
            padding: 12px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
        }
        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
        }
        .status-pending { background: #ffc107; color: #000; }
        .status-read { background: #17a2b8; color: #fff; }
        .status-replied { background: #28a745; color: #fff; }
        .status-resolved { background: #6c757d; color: #fff; }
        .complaint-body { padding: 20px; }
        .reply-box {
            background: #f8f9fa;
            border-radius: 12px;
            padding: 15px;
            margin-top: 15px;
        }
        .stats-card {
            background: white;
            border-radius: 12px;
            padding: 15px;
            text-align: center;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-dark bg-dark shadow-sm">
        <div class="container">
            <span class="navbar-brand"><i class="fas fa-microchip"></i> TechNest | لوحة التحكم</span>
            <div>
                <a href="index.php" class="btn btn-outline-light btn-sm me-2"><i class="fas fa-boxes"></i> المنتجات</a>
                <a href="categories/index.php" class="btn btn-outline-light btn-sm me-2"><i class="fas fa-tags"></i> الفئات</a>
                <a href="orders.php" class="btn btn-outline-light btn-sm me-2"><i class="fas fa-shopping-cart"></i> الطلبات</a>
                <a href="logout.php" class="btn btn-outline-danger btn-sm"><i class="fas fa-sign-out-alt"></i> تسجيل خروج</a>
            </div>
        </div>
    </nav>
    
    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="fas fa-exclamation-triangle text-danger"></i> إدارة الشكاوى</h2>
        </div>
        
        <!-- إحصائيات -->
        <div class="row mb-4">
            <?php
            $pendingStmt = $pdo->query("SELECT COUNT(*) as count FROM complaints WHERE status = 'pending'");
            $pendingCount = $pendingStmt->fetch(PDO::FETCH_ASSOC);
            $repliedStmt = $pdo->query("SELECT COUNT(*) as count FROM complaints WHERE status = 'replied'");
            $repliedCount = $repliedStmt->fetch(PDO::FETCH_ASSOC);
            $totalStmt = $pdo->query("SELECT COUNT(*) as count FROM complaints");
            $totalCount = $totalStmt->fetch(PDO::FETCH_ASSOC);
            ?>
            <div class="col-md-3">
                <div class="stats-card"><h3><?php echo $totalCount['count']; ?></h3><small>إجمالي الشكاوى</small></div>
            </div>
            <div class="col-md-3">
                <div class="stats-card"><h3 class="text-warning"><?php echo $pendingCount['count']; ?></h3><small>قيد الانتظار</small></div>
            </div>
            <div class="col-md-3">
                <div class="stats-card"><h3 class="text-success"><?php echo $repliedCount['count']; ?></h3><small>تم الرد</small></div>
            </div>
        </div>
        
        <?php if(isset($_GET['deleted'])): ?>
            <div class="alert alert-success">تم حذف الشكوى بنجاح!</div>
        <?php endif; ?>
        
        <?php
        $stmt = $pdo->query("SELECT * FROM complaints ORDER BY id DESC");
        $complaints = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        $status_names = [
            'pending' => 'قيد الانتظار',
            'read' => 'تم القراءة',
            'replied' => 'تم الرد',
            'resolved' => 'تم الحل'
        ];
        
        if(count($complaints) > 0):
            foreach($complaints as $complaint):
        ?>
        
        <div class="complaint-card">
            <div class="complaint-header">
                <div>
                    <strong>#<?php echo $complaint['id']; ?></strong>
                    <?php if($complaint['order_number']): ?>
                        <span class="ms-2">| طلب: <?php echo htmlspecialchars($complaint['order_number']); ?></span>
                    <?php endif; ?>
                    <span class="ms-2">| <?php echo date('Y-m-d H:i', strtotime($complaint['created_at'])); ?></span>
                </div>
                <span class="status-badge status-<?php echo $complaint['status']; ?>">
                    <?php echo $status_names[$complaint['status']]; ?>
                </span>
            </div>
            <div class="complaint-body">
                <div class="row">
                    <div class="col-md-6">
                        <p><strong><i class="fas fa-user"></i> الاسم:</strong> <?php echo htmlspecialchars($complaint['fullname']); ?></p>
                        <p><strong><i class="fas fa-phone"></i> الهاتف:</strong> <?php echo htmlspecialchars($complaint['phone']); ?></p>
                    </div>
                    <div class="col-md-6">
                        <p><strong><i class="fas fa-envelope"></i> البريد:</strong> <?php echo htmlspecialchars($complaint['email']); ?></p>
                        <p><strong><i class="fas fa-tag"></i> الموضوع:</strong> <?php echo htmlspecialchars($complaint['subject']); ?></p>
                    </div>
                </div>
                
                <div class="alert alert-light mt-2">
                    <strong><i class="fas fa-comment"></i> نص الشكوى:</strong><br>
                    <?php echo nl2br(htmlspecialchars($complaint['message'])); ?>
                </div>
                
                <?php if($complaint['reply']): ?>
                    <div class="reply-box">
                        <strong><i class="fas fa-reply-all text-success"></i> الرد:</strong><br>
                        <?php echo nl2br(htmlspecialchars($complaint['reply'])); ?>
                    </div>
                <?php endif; ?>
                
                <div class="row mt-3">
                    <div class="col-md-6">
                        <form method="POST" class="d-inline-block w-100">
                            <input type="hidden" name="complaint_id" value="<?php echo $complaint['id']; ?>">
                            <div class="input-group">
                                <input type="text" name="reply" class="form-control" placeholder="اكتب ردك هنا..." <?php echo $complaint['status'] == 'resolved' ? 'disabled' : ''; ?>>
                                <button type="submit" name="add_reply" class="btn btn-success" <?php echo $complaint['status'] == 'resolved' ? 'disabled' : ''; ?>>
                                    <i class="fas fa-paper-plane"></i> إرسال الرد
                                </button>
                            </div>
                        </form>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex gap-2 justify-content-end">
                            <form method="POST" class="d-inline-block">
                                <input type="hidden" name="complaint_id" value="<?php echo $complaint['id']; ?>">
                                <select name="status" class="form-select form-select-sm d-inline-block" style="width: auto;">
                                    <option value="pending" <?php echo $complaint['status'] == 'pending' ? 'selected' : ''; ?>>قيد الانتظار</option>
                                    <option value="read" <?php echo $complaint['status'] == 'read' ? 'selected' : ''; ?>>تم القراءة</option>
                                    <option value="replied" <?php echo $complaint['status'] == 'replied' ? 'selected' : ''; ?>>تم الرد</option>
                                    <option value="resolved" <?php echo $complaint['status'] == 'resolved' ? 'selected' : ''; ?>>تم الحل</option>
                                </select>
                                <button type="submit" name="update_status" class="btn btn-sm btn-primary">تحديث</button>
                            </form>
                            <a href="?delete=1&id=<?php echo $complaint['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('هل أنت متأكد من حذف هذه الشكوى؟')">
                                <i class="fas fa-trash"></i> حذف
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <?php endforeach; else: ?>
            <div class="alert alert-info text-center py-5">
                <i class="fas fa-check-circle fa-3x mb-3"></i>
                <h4>لا توجد شكاوى حتى الآن</h4>
                <p>سيتم عرض الشكاوى هنا عند إرسالها من العملاء.</p>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>