<?php
// admin.php
require("common.php");

if (!isset($_SESSION['user_id']) || !isset($_SESSION['admin_id'])) {
    header('location: login.php');
    exit();
}

$total_query = "SELECT COUNT(*) as total FROM produit";
$total_result = mysqli_query($con, $total_query);
$total_data = mysqli_fetch_assoc($total_result);
$total_count = $total_data['total'];
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إدارة المنتجات | فطمة للبخور</title>
     <link rel="icon" type="image/jpeg" href="favicon.jpg">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Cairo', sans-serif; background-color: #f4f7f6; overflow-x: hidden; }
        #wrapper { display: flex; width: 100%; transition: all 0.3s ease; }
        #page-content-wrapper { width: 100%; flex-grow: 1; min-width: 0; }
        #sidebar-wrapper { min-width: 280px; max-width: 280px; min-height: 100vh; background: #212529; transition: all 0.3s ease-in-out; }
        #sidebar-overlay { display: none; position: fixed; width: 100vw; height: 100vh; background: rgba(0, 0, 0, 0.5); z-index: 1040; top: 0; right: 0; }
        .product-thumb { width: 50px; height: 50px; object-fit: cover; border-radius: 8px; border: 1px solid #eee; }
        .card { border: none; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); }
        .search-box { border-radius: 50px; padding-right: 45px; border: 1px solid #ddd; }
        .search-icon { position: absolute; right: 15px; top: 50%; transform: translateY(-50%); color: #aaa; }

        @media (max-width: 768px) {
            #sidebar-wrapper { position: fixed; right: -280px; z-index: 1050; }
            #wrapper.toggled #sidebar-wrapper { right: 0; }
            #wrapper.toggled #sidebar-overlay { display: block; }
            #page-content-wrapper { min-width: 100vw; }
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
                <button class="btn btn-outline-primary" id="sidebarToggle"><i class="fas fa-bars"></i></button>
                <span class="ms-3 fw-bold">لوحة التحكم <i class="fas fa-chevron-left mx-2 small text-muted"></i> إدارة المنتجات</span>
            </div>
        </nav>

        <div class="container-fluid p-4">
            <div class="row mb-4 align-items-center">
                <div class="col-md-4 mb-3">
                    <div class="card p-3 border-start border-primary border-4 shadow-sm">
                        <small class="text-muted d-block mb-1">إجمالي المنتجات المسجلة</small>
                        <h3 class="fw-bold mb-0 text-primary"><?php echo $total_count; ?> صنف</h3>
                    </div>
                </div>
                <div class="col-md-5 mb-3">
                    <div class="position-relative">
                        <i class="fas fa-search search-icon"></i>
                        <input type="text" id="adminSearchInput" class="form-control search-box p-2 shadow-sm" placeholder="ابحث باسم المنتج...">
                    </div>
                </div>
                <div class="col-md-3 text-md-end mb-3">
                    <a href="add-product.php" class="btn btn-success px-4 py-2 rounded-pill shadow">
                        <i class="fas fa-plus me-1"></i> إضافة منتج جديد
                    </a>
                </div>
            </div>

            <div class="card">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 text-center">
                            <thead class="table-light">
                                <tr>
                                    <th>ID</th>
                                    <th>صورة</th>
                                    <th class="text-start">اسم المنتج</th>
                                    <th>السعر</th>
                                    <th>المخزون</th>
                                    <th>إجراءات</th>
                                </tr>
                            </thead>
                            <tbody id="adminProductsBody"></tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div id="loadMoreAdminContainer" class="text-center my-5" style="display:none;">
                <button id="loadMoreAdminBtn" class="btn btn-primary px-5 py-2 rounded-pill shadow">
                    <i class="fas fa-sync-alt me-2"></i> تحميل المزيد
                </button>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    let currentPage = 0;
    let currentSearch = '';

    $(document).ready(function() {
        loadAdminProducts('', false);

        $("#sidebarToggle").click(function(e) {
            e.preventDefault();
            $("#wrapper").toggleClass("toggled");
        });

        $(document).on('click', '#closeSidebar', function() {
            $("#wrapper").removeClass("toggled");
        });

        $("#sidebar-overlay").click(function() {
            $("#wrapper").removeClass("toggled");
        });

        $('#adminSearchInput').on('keyup', function() {
            currentSearch = $(this).val();
            currentPage = 0;
            loadAdminProducts(currentSearch, false);
        });

        $('#loadMoreAdminBtn').on('click', function() {
            currentPage++;
            loadAdminProducts(currentSearch, true);
        });
    });

    // هذه هي الدالة التي كانت ناقصة عندك
    function loadAdminProducts(query, append = false) {
        if (!append) {
            $('#adminProductsBody').html('<tr><td colspan="6" class="p-5 text-center"><i class="fas fa-spinner fa-spin fa-2x text-primary"></i> جاري التحميل...</td></tr>');
        }

        $.ajax({
            url: 'fetch_admin_products.php',
            method: 'POST',
            data: { 
                search: query, 
                page: currentPage 
            },
            success: function(data) {
                if (data.trim() === "EMPTY") {
                    if (!append) {
                        $('#adminProductsBody').html('<tr><td colspan="6" class="p-5 text-muted text-center">لم يتم العثور على منتجات مطابقة.</td></tr>');
                    }
                    $('#loadMoreAdminContainer').hide();
                } else {
                    if (append) {
                        $('#adminProductsBody').append(data);
                    } else {
                        $('#adminProductsBody').html(data);
                    }

                    // التحقق من عدد النتائج لإظهار زر "تحميل المزيد"
                    // نعتمد على كلاس row-count-check الذي وضعناه في ملف fetch
                    let rowsInLastBatch = $(data).filter('.row-count-check').length;
                    if (rowsInLastBatch < 20) {
                        $('#loadMoreAdminContainer').hide();
                    } else {
                        $('#loadMoreAdminContainer').show();
                    }
                }
            },
            error: function() {
                $('#adminProductsBody').html('<tr><td colspan="6" class="text-danger p-5 text-center">حدث خطأ أثناء جلب البيانات.</td></tr>');
            }
        });
    }

    function confirmDelete(id) {
        Swal.fire({
            title: 'هل أنت متأكد؟',
            text: "لن تتمكن من التراجع عن الحذف!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'نعم، حذف المنتج',
            cancelButtonText: 'إلغاء'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = 'delete_product.php?id=' + id;
            }
        });
    }
</script>
</body>
</html>