<?php
// admin_users.php
require("common.php");

if (!isset($_SESSION['user_id']) || !isset($_SESSION['admin_id'])) {
    header('location: login.php');
    exit();
}

// جلب جميع المستخدمين مع تحديد حالتهم كعملاء أم لا
$query = "
    SELECT
        u.id_user, 
        u.Nom_User, 
        u.Prenom_User, 
        u.Email, 
        u.Telephone,
        c.id_client
    FROM utilisateur u
    LEFT JOIN client c ON u.id_user = c.id_user
    ORDER BY u.id_user DESC
";

$result = mysqli_query($con, $query) or die(mysqli_error($con));
$num_rows = mysqli_num_rows($result);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إدارة المستخدمين | لوحة التحكم</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&display=swap" rel="stylesheet">
    <link rel="icon" type="image/jpeg" href="favicon.jpg">
    <style>
        body { font-family: 'Cairo', sans-serif; background-color: #f8f9fa; overflow-x: hidden; }
        
        /* إعدادات الهيكل الأساسي */
        #wrapper { display: flex; width: 100%; transition: all 0.3s ease; }
        #page-content-wrapper { width: 100%; flex-grow: 1; min-width: 0; }
        
        /* تصميم الـ Sidebar المتجاوب */
        #sidebar-wrapper { 
            min-width: 280px; 
            max-width: 280px; 
            min-height: 100vh; 
            background: #212529; 
            transition: margin 0.3s ease-in-out; 
        }

        /* طبقة التظليل خلف القائمة في الهاتف */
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
        .user-icon { width: 40px; height: 40px; background: #e9ecef; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #6c757d; }

        /* التجاوب مع شاشات الهاتف */
        @media (max-width: 768px) {
            #sidebar-wrapper {
                margin-right: -280px; /* إخفاء القائمة */
                position: fixed;
                z-index: 1050;
            }
            #wrapper.toggled #sidebar-wrapper { margin-right: 0; }
            #wrapper.toggled #sidebar-overlay { display: block; } /* إظهار التظليل */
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
                <h5 class="mb-0 ms-3 fw-bold">إدارة المستخدمين</h5>
            </div>
        </nav>

        <div class="container-fluid p-4">
            <div class="row mb-4">
                <div class="col-md-4">
                    <div class="card p-3 border-start border-info border-5 shadow-sm">
                        <small class="text-muted">إجمالي المسجلين</small>
                        <h3 class="fw-bold mb-0 text-info"><?php echo $num_rows; ?> مستخدم</h3>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm overflow-hidden">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <?php if ($num_rows > 0) { ?>
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="ps-4">المستخدم</th>
                                        <th>البريد الإلكتروني</th>
                                        <th>الهاتف</th>
                                        <th>الرتبة</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($row = mysqli_fetch_assoc($result)) { 
                                        $is_client = !empty($row['id_client']);
                                    ?>
                                        <tr>
                                            <td class="ps-4">
                                                <div class="d-flex align-items-center">
                                                    <div class="user-icon me-3">
                                                        <i class="fas fa-user"></i>
                                                    </div>
                                                    <div>
                                                        <div class="fw-bold"><?php echo htmlspecialchars($row['Prenom_User'] . ' ' . $row['Nom_User']); ?></div>
                                                        <small class="text-muted">ID: #<?php echo $row['id_user']; ?></small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td><?php echo htmlspecialchars($row['Email']); ?></td>
                                            <td><?php echo htmlspecialchars($row['Telephone']); ?></td>
                                            <td>
                                                <?php if($is_client): ?>
                                                    <span class="badge bg-success-subtle text-success border border-success px-3">عميل (Client)</span>
                                                <?php else: ?>
                                                    <span class="badge bg-light text-dark border px-3">مستخدم عادي</span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        <?php } else { ?>
                            <div class="p-5 text-center text-muted">
                                <i class="fas fa-users-slash fa-3x mb-3"></i>
                                <p class="fs-5">لا يوجد مستخدمين مسجلين حالياً.</p>
                            </div>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include('footer_scripts.php'); ?>

</body>
</html>