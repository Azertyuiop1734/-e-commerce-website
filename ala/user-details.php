<?php
// admin_orders.php

require("common.php");
if (!isset($_SESSION['user_id']) || !isset($_SESSION['admin_id'])) {
    header('location: login.php');
    exit();
}
// يمكنك إضافة فحص لصلاحيات المدير هنا
// if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
//     header('location: index.php');
//     exit();
// }

// جلب جميع الطلبيات مع بيانات العميل (الاسم الأول واسم العائلة)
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
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel | Orders Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link href="style.css" rel="stylesheet"> 
    <link rel="icon" type="image/jpeg" href="favicon.jpg">
</head>
<body>
    <div class="d-flex" id="wrapper">
        <div class="bg-dark border-end" id="sidebar-wrapper">
            <div class="sidebar-heading bg-primary text-white p-3 fw-bold">Admin Dashboard</div>
            <div class="list-group list-group-flush">
                  <a href="#" class="list-group-item list-group-item-action list-group-item-dark p-3 active">
                    <i class="fas fa-box me-2"></i> Products
                </a>
                <a href="users.php" class="list-group-item list-group-item-action list-group-item-dark p-3">
                    <i class="fas fa-users me-2"></i> Users
                </a>
                <a href="#admin-order.php" class="list-group-item list-group-item-action list-group-item-dark p-3">
                    <i class="fas fa-receipt me-2"></i> Orders
                </a>
                <a href="logout_script.php" class="list-group-item list-group-item-action list-group-item-dark p-3">
                    <i class="fas fa-sign-out-alt me-2"></i> Logout
                </a>
            </div>
        </div>
        <div id="page-content-wrapper">
            <nav class="navbar navbar-expand-lg navbar-light bg-light border-bottom">
                <div class="container-fluid">
                    <button class="btn btn-primary" id="sidebarToggle">
                        <i class="fas fa-bars"></i>
                    </button>
                    <span class="navbar-brand ms-3">Orders Overview</span>
                </div>
            </nav>

            <div class="container-fluid p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="fw-light">Order List (<?php echo $num_rows; ?> Total)</h2>
                    <a href="#" class="btn btn-info btn-lg shadow-sm">
                        <i class="fas fa-file-export me-2"></i> Export Report
                    </a>
                </div>

                <div class="card shadow-lg">
                    <div class="card-body">
                        <div class="table-responsive">
                            <?php if ($num_rows > 0) { ?>
                                <table class="table table-hover align-middle">
                                    <thead class="table-danger">
                                        <tr>
                                            <th>Order ID</th>
                                            <th>Client Name</th>
                                            <th>Date</th>
                                            <th>Status</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while ($row = mysqli_fetch_assoc($result)) { 
                                            // تحديد لون الشارة حسب حالة الطلبية
                                            $status = htmlspecialchars($row['Statut']);
                                            $badge_class = 'bg-secondary';
                                            switch ($status) {
                                                case 'Pending Payment':
                                                    $badge_class = 'bg-warning text-dark';
                                                    break;
                                                case 'Processing':
                                                    $badge_class = 'bg-info text-dark';
                                                    break;
                                                case 'Shipped':
                                                    $badge_class = 'bg-primary';
                                                    break;
                                                case 'Delivered':
                                                    $badge_class = 'bg-success';
                                                    break;
                                                case 'Cancelled':
                                                    $badge_class = 'bg-danger';
                                                    break;
                                            }
                                        ?>
                                            <tr>
                                                <td class="fw-bold">#<?php echo htmlspecialchars($row['id_commande']); ?></td>
                                                <td>
                                                    <?php echo htmlspecialchars($row['Prenom_User'] . ' ' . $row['Nom_User']); ?>
                                                </td>
                                                <td><?php echo date('Y-m-d H:i', strtotime($row['Date_Commande'])); ?></td>
                                                <td>
                                                    <span class="badge <?php echo $badge_class; ?>">
                                                        <?php echo $status; ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <a href="order-details.php?id=<?php echo $row['id_commande']; ?>" class="btn btn-primary btn-sm me-1" title="View Details">
                                                        <i class="fas fa-search"></i> View
                                                    </a>
                                                    <a href="order-edit.php?id=<?php echo $row['id_commande']; ?>" class="btn btn-warning btn-sm" title="Edit Status">
                                                        <i class="fas fa-sync-alt"></i> Update Status
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
                            <?php } else { ?>
                                <div class="alert alert-info text-center">
                                    No orders found in the database.
                                </div>
                            <?php } ?>
                        </div>
                    </div>
                </div>

            </div>
        </div>
        </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // JavaScript لتبديل الشريط الجانبي (Sidebar Toggle) - مكرر في كل صفحة لضمان عمله
        document.getElementById('sidebarToggle').addEventListener('click', function() {
            document.getElementById('wrapper').classList.toggle('toggled');
        });
    </script>
</body>
</html>