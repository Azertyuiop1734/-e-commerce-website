<?php
// old_orders.php
require("common.php");

// 1. التحقق من الصلاحيات
if (!isset($_SESSION['user_id']) || !isset($_SESSION['admin_id'])) {
    header('location: login.php');
    exit();
}

// 2. جلب البيانات من جدول old_orders
$query = "
    SELECT 
        oo.id_old_order, 
        oo.total_price, 
        oo.order_date, 
        u.Nom_User, 
        u.Prenom_User
    FROM old_orders oo
    JOIN client cl ON oo.id_client = cl.id_client
    JOIN utilisateur u ON cl.id_user = u.id_user
    ORDER BY oo.order_date DESC
";

$result = mysqli_query($con, $query) or die(mysqli_error($con));
$num_rows = mysqli_num_rows($result);
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>أرشيف الطلبيات | لوحة التحكم</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&display=swap" rel="stylesheet">
    <link rel="icon" type="image/jpeg" href="favicon.jpg">
    <style>
        body { font-family: 'Cairo', sans-serif; background-color: #f8f9fa; overflow-x: hidden; }
        
        #wrapper { display: flex; width: 100%; transition: all 0.3s ease; }
        #page-content-wrapper { width: 100%; flex-grow: 1; min-width: 0; }
        
        #sidebar-wrapper { 
            min-width: 280px; 
            max-width: 280px; 
            min-height: 100vh; 
            background: #212529; 
            transition: margin 0.3s ease-in-out; 
        }

        #sidebar-overlay {
            display: none;
            position: fixed;
            width: 100vw;
            height: 100vh;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1040;
            top: 0;
            right: 0;
        }

        .card { border: none; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        .price-text { color: #198754; font-weight: bold; }

        @media (max-width: 768px) {
            #sidebar-wrapper { margin-right: -280px; position: fixed; z-index: 1050; }
            #wrapper.toggled #sidebar-wrapper { margin-right: 0; }
            #wrapper.toggled #sidebar-overlay { display: block; }
        }
    </style>
</head>
<body>

<div class="d-flex" id="wrapper">
    <div id="sidebar-overlay"></div>
    
    <?php include('sidebar.php'); ?>

    <div id="page-content-wrapper">
        <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom p-3 shadow-sm">
            <div class="container-fluid">
                <button class="btn btn-primary" id="sidebarToggle"><i class="fas fa-bars"></i></button>
                <h5 class="mb-0 ms-3 fw-bold text-muted">سجل الطلبيات المؤرشفة</h5>
            </div>
        </nav>

        <div class="container-fluid p-4">
            <div class="row mb-4">
                <div class="col-md-4">
                    <div class="card p-3 border-start border-primary border-5 h-100">
                        <div class="d-flex align-items-center">
                            <div class="rounded-circle bg-light p-3 me-3">
                                <i class="fas fa-archive text-primary fa-2x"></i>
                            </div>
                            <div>
                                <small class="text-muted d-block">إجمالي الأرشيف</small>
                                <h2 class="mb-0 fw-bold"><?php echo $num_rows; ?></h2>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm border-0 overflow-hidden">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 text-center">
                            <thead class="table-dark">
                                <tr>
                                    <th>رقم الأرشيف</th>
                                    <th>اسم الزبون</th>
                                    <th>السعر الإجمالي</th>
                                    <th>تاريخ الأرشفة</th>
                                    <th>الحالة</th>
                                    <th>إجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($num_rows > 0): ?>
                                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                                        <tr>
                                            <td><span class="badge bg-secondary px-3">ARC-<?php echo $row['id_old_order']; ?></span></td>
                                            <td class="fw-bold"><?php echo htmlspecialchars($row['Prenom_User'] . ' ' . $row['Nom_User']); ?></td>
                                            <td class="price-text"><?php echo number_format($row['total_price'], 2); ?> د.ج</td>
                                            <td>
                                                <div class="small fw-bold"><?php echo date('Y-m-d', strtotime($row['order_date'])); ?></div>
                                                <div class="text-muted smaller"><?php echo date('H:i', strtotime($row['order_date'])); ?></div>
                                            </td>
                                            <td><span class="badge bg-success-subtle text-success border border-success px-3">مكتملة</span></td>
                                            <td>
                                                <button class="btn btn-outline-danger btn-sm delete-btn px-3" data-id="<?php echo $row['id_old_order']; ?>">
                                                    <i class="fas fa-trash-alt me-1"></i> حذف النهائياً
                                                </button>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="6" class="text-center py-5">
                                            <div class="text-muted">
                                                <i class="fas fa-folder-open fa-3x mb-3"></i>
                                                <p>لا يوجد بيانات لعرضها في الأرشيف حالياً.</p>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include('footer_scripts.php'); ?>

<script>
$(document).ready(function() {
    // كود حذف الطلبية من الأرشيف (AJAX)
    $('.delete-btn').on('click', function() {
        var orderId = $(this).data('id');
        var row = $(this).closest('tr');

        Swal.fire({
            title: 'هل أنت متأكد؟',
            text: "سيتم حذف هذه الطلبية نهائياً من الأرشيف ولا يمكن استعادتها!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'نعم، احذف السجل',
            cancelButtonText: 'إلغاء',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: 'delete_old_order.php',
                    type: 'POST',
                    data: { id: orderId },
                    success: function(response) {
                        if (response.indexOf("success") !== -1) {
                            Swal.fire({
                                title: 'تم الحذف!',
                                text: 'تمت إزالة السجل بنجاح.',
                                icon: 'success',
                                timer: 1500,
                                showConfirmButton: false
                            });
                            row.fadeOut(500, function() {
                                $(this).remove();
                            });
                        } else {
                            Swal.fire('تنبيه', 'حدثت مشكلة: ' + response, 'error');
                        }
                    },
                    error: function(xhr, status, error) {
                        Swal.fire('خطأ في الاتصال', 'حدث خطأ في السيرفر', 'error');
                    }
                });
            }
        });
    });
});
</script>

</body>
</html>