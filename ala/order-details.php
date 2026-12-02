<?php
// order-details.php
require("common.php");

if (!isset($_SESSION['user_id']) || !isset($_SESSION['admin_id'])) {
    header('location: login.php');
    exit();
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('location: admin_orders.php?m=' . urlencode('Invalid Order ID.'));
    exit();
}

$order_id = (int)$_GET['id'];
$order_details = [];
$order_items = [];
$total_amount = 0;

// جلب معلومات الطلبية والعميل
$order_query = "
    SELECT 
        c.id_commande, 
        c.Date_Commande, 
        c.Statut, 
        c.id_client,
        u.Nom_User, 
        u.Prenom_User, 
        u.Email,
        u.Telephone
    FROM commande c
    JOIN client cl ON c.id_client = cl.id_client
    JOIN utilisateur u ON cl.id_user = u.id_user
    WHERE c.id_commande = ?
";

$stmt = mysqli_prepare($con, $order_query);
mysqli_stmt_bind_param($stmt, "i", $order_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) === 0) {
    mysqli_stmt_close($stmt);
    header('location: admin_orders.php?m=' . urlencode('Order not found.'));
    exit();
}

$order_details = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

// جلب تفاصيل المنتجات
$items_query = "
    SELECT 
        lc.id_produit, 
        lc.Quantite, 
        lc.Prix_Unite,
        p.Nom_Produit,
        p.Image_Path
    FROM ligne_commande lc
    JOIN produit p ON lc.id_produit = p.id_produit
    WHERE lc.id_commande = ?
";

$stmt_items = mysqli_prepare($con, $items_query);
mysqli_stmt_bind_param($stmt_items, "i", $order_id);
mysqli_stmt_execute($stmt_items);
$order_items_result = mysqli_stmt_get_result($stmt_items);

while ($item = mysqli_fetch_assoc($order_items_result)) {
    $item['Subtotal'] = $item['Quantite'] * $item['Prix_Unite'];
    $total_amount += $item['Subtotal'];
    $order_items[] = $item;
}
mysqli_stmt_close($stmt_items);

function get_status_badge($status) {
    $badge_class = 'bg-secondary';
    switch ($status) {
        case 'Pending Payment': $badge_class = 'bg-warning text-dark'; break;
        case 'Processing': $badge_class = 'bg-info text-dark'; break;
        case 'Shipped': $badge_class = 'bg-primary'; break;
        case 'Delivered': $badge_class = 'bg-success'; break;
        case 'Cancelled': $badge_class = 'bg-danger'; break;
    }
    return "<span class='badge {$badge_class}'>{$status}</span>";
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تفاصيل الطلب #<?php echo $order_id; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&display=swap" rel="stylesheet">
    <link rel="icon" type="image/jpeg" href="favicon.jpg">
    <style>
    body { font-family: 'Cairo', sans-serif; background-color: #f8f9fa; overflow-x: hidden; }
    #wrapper { display: flex; width: 100%; transition: all 0.3s ease; }
    #page-content-wrapper { width: 100%; flex-grow: 1; min-width: 0; }
    
    #sidebar-wrapper { 
        min-width: 280px; max-width: 280px; min-height: 100vh; 
        background: #212529; transition: margin 0.3s ease-in-out; 
    }

    #sidebar-overlay {
        display: none; position: fixed; width: 100vw; height: 100vh;
        background: rgba(0, 0, 0, 0.5); z-index: 1040; top: 0; right: 0;
    }

    /* تحسينات الموبايل */
    @media (max-width: 768px) {
        #sidebar-wrapper { margin-right: -280px; position: fixed; z-index: 1050; }
        #wrapper.toggled #sidebar-wrapper { margin-right: 0; }
        #wrapper.toggled #sidebar-overlay { display: block; }
        
        .navbar h5 { font-size: 0.9rem; } /* تصغير العنوان في الموبايل */
        .btn-print-text { display: none; } /* إخفاء نص "طباعة" وإبقاء الأيقونة فقط */
        .container-fluid { padding: 10px !important; }
    }

    .card { border: none; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }

    /* تنسيقات الطباعة الاحترافية */
    @media print {
        #sidebar-wrapper, #sidebarToggle, #sidebar-overlay, .navbar, .btn, .btn-outline-secondary, footer {
            display: none !important;
        }
        #page-content-wrapper { width: 100% !important; margin: 0 !important; padding: 0 !important; }
        .card { border: 1px solid #eee !important; box-shadow: none !important; margin-bottom: 15px; }
        .print-header { display: block !important; text-align: center; margin-bottom: 20px; border-bottom: 2px solid #000; padding-bottom: 10px; }
        body { background-color: white !important; }
    }
    .print-header { display: none; }
</style>
    
</head>
<body>

<div class="d-flex" id="wrapper">
    <div id="sidebar-overlay"></div>
    
    <?php include('sidebar.php'); ?>

    <div id="page-content-wrapper">
       
<nav class="navbar navbar-light bg-white border-bottom p-2 p-md-3 shadow-sm">
    <div class="container-fluid d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center">
            <button class="btn btn-primary btn-sm me-2" id="sidebarToggle"><i class="fas fa-bars"></i></button>
            <h5 class="mb-0 ms-2 fw-bold">الطلبية #<?php echo $order_id; ?></h5>
        </div>
        
        <button onclick="window.print()" class="btn btn-success btn-sm rounded-pill px-3 shadow-sm">
            <i class="fas fa-print"></i>
            <span class="btn-print-text ms-1">طباعة الفاتورة</span>
        </button>
    </div>
</nav>
        <div class="container-fluid p-4">
            <a href="admin-order.php" class="btn btn-outline-secondary mb-4 rounded-pill">
                <i class="fas fa-arrow-right me-2"></i> العودة للطلبيات
            </a>

            <div class="row">
                <div class="col-lg-5 mb-4">
                    <div class="card h-100 border-start border-primary border-5">
                        <div class="card-header bg-white fw-bold pt-3">ملخص الطلب</div>
                        <div class="card-body">
                            <p><strong>تاريخ الطلب:</strong> <?php echo date('Y-m-d H:i', strtotime($order_details['Date_Commande'])); ?></p>
                            <p><strong>الحالة الحالية:</strong> <?php echo get_status_badge($order_details['Statut']); ?></p>
                            <p><strong>الإجمالي الكلي:</strong> <span class="text-success fw-bold fs-5"><?php echo number_format($total_amount, 2); ?> د.ج</span></p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-7 mb-4">
                    <div class="card h-100 border-start border-info border-5">
                        <div class="card-header bg-white fw-bold pt-3">بيانات العميل</div>
                        <div class="card-body">
                            <p><strong>الاسم الكامل:</strong> <?php echo htmlspecialchars($order_details['Prenom_User'] . ' ' . $order_details['Nom_User']); ?></p>
                            <p><strong>البريد الإلكتروني:</strong> <?php echo htmlspecialchars($order_details['Email']); ?></p>
                            <p><strong>رقم الهاتف:</strong> <?php echo htmlspecialchars($order_details['Telephone']); ?></p>
                        </div>
                    </div>
                </div>
            </div>

            <h3 class="fw-bold mt-4 mb-3">المنتجات المطلوبة</h3>
            <div class="card">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 text-center">
                            <thead class="table-light">
                                <tr>
                                    <th class="text-start ps-4">المنتج</th>
                                    <th>الصورة</th>
                                    <th>سعر الوحدة</th>
                                    <th>الكمية</th>
                                    <th>المجموع الفرعي</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($order_items as $item) { ?>
                                    <tr>
                                        <td class="text-start ps-4 fw-bold"><?php echo htmlspecialchars($item['Nom_Produit']); ?></td>
                                        <td>
                                            <img src="<?php echo htmlspecialchars($item['Image_Path']); ?>" 
                                                 class="rounded" style="width: 50px; height: 50px; object-fit: cover; border: 1px solid #eee;">
                                        </td>
                                        <td><?php echo number_format($item['Prix_Unite'], 2); ?> د.ج</td>
                                        <td><span class="badge bg-light text-dark border px-3"><?php echo $item['Quantite']; ?></span></td>
                                        <td class="fw-bold text-primary"><?php echo number_format($item['Subtotal'], 2); ?> د.ج</td>
                                    </tr>
                                <?php } ?>
                                <tr class="table-dark">
                                    <td colspan="4" class="text-end fw-bold">الإجمالي النهائي:</td>
                                    <td class="fw-bold fs-5"><?php echo number_format($total_amount, 2); ?> د.ج</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include('footer_scripts.php'); ?>

</body>
</html>