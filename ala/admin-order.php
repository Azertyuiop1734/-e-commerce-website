<?php
// admin_orders.php
require("common.php");

if (!isset($_SESSION['user_id']) || !isset($_SESSION['admin_id'])) {
    header('location: login.php');
    exit();
}

// جلب الطلبيات النشطة
$query = "
    SELECT 
        c.id_commande, 
        c.Date_Commande, 
        c.Statut, 
        u.Nom_User, 
        u.Prenom_User,
        cl.id_client
    FROM commande c
    JOIN client cl ON c.id_client = cl.id_client
    JOIN utilisateur u ON cl.id_user = u.id_user
    ORDER BY c.Date_Commande DESC
";

$result = mysqli_query($con, $query) or die(mysqli_error($con));
$num_rows = mysqli_num_rows($result);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إدارة الطلبيات | لوحة التحكم</title>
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
        .archive-btn { transition: transform 0.2s; }
        .archive-btn:active { transform: scale(0.9); }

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
                <h5 class="mb-0 ms-3 fw-bold">إدارة الطلبيات الحالية</h5>
            </div>
        </nav>

        <div class="container-fluid p-4">
            <div class="card shadow-sm border-0 overflow-hidden">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <?php if ($num_rows > 0) { ?>
                            <table class="table table-hover align-middle text-center mb-0">
                                <thead class="table-dark">
                                    <tr>
                                        <th>رقم الطلب</th>
                                        <th>الزبون</th>
                                        <th>التاريخ</th>
                                        <th>الحالة</th>
                                        <th>إجراءات</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                                        <tr>
                                            <td class="fw-bold text-primary">#<?php echo $row['id_commande']; ?></td>
                                            <td><?php echo htmlspecialchars($row['Prenom_User'] . ' ' . $row['Nom_User']); ?></td>
                                            <td class="text-muted small"><?php echo date('Y-m-d H:i', strtotime($row['Date_Commande'])); ?></td>
                                            <td><span class="badge bg-info text-dark"><?php echo $row['Statut']; ?></span></td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    <a href="order-details.php?id=<?php echo $row['id_commande']; ?>" class="btn btn-outline-primary btn-sm px-3">
                                                        <i class="fas fa-eye"></i> تفاصيل
                                                    </a>
                                                    <button class="btn btn-success btn-sm archive-btn px-3" data-id="<?php echo $row['id_commande']; ?>">
                                                        <i class="fas fa-archive"></i> أرشفة
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        <?php } else { ?>
                            <div class="p-5 text-center">
                                <i class="fas fa-receipt fa-3x text-muted mb-3"></i>
                                <p class="text-muted fs-5">لا توجد طلبيات حالية معلقة.</p>
                            </div>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include('footer_scripts.php'); ?>

<script>
$(document).ready(function() {
    $('.archive-btn').on('click', function() {
        var orderId = $(this).data('id');
        var row = $(this).closest('tr');

        Swal.fire({
            title: 'تأكيد الأرشفة',
            text: "هل أنت متأكد من نقل الطلبية للأرشيف؟",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#28a745',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'نعم، أرشفة',
            cancelButtonText: 'إلغاء',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: 'process_archive_order.php',
                    type: 'GET',
                    data: { id: orderId, ajax: 1 },
                    success: function(response) {
                        if (response.trim() === "success") {
                            Swal.fire({
                                title: 'تمت الأرشفة!',
                                icon: 'success',
                                timer: 1500,
                                showConfirmButton: false
                            });
                            row.fadeOut(500);
                        } else {
                            Swal.fire('تنبيه', response, 'error');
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