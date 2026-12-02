<style>
    /* 1. تنسيق السايدبار الرئيسي */
    #sidebar-wrapper {
        min-width: 280px;
        max-width: 280px;
        background: #ffffff;
        height: 100vh;
        position: sticky;
        top: 0;
        z-index: 2000; /* رفع قيمة z-index ليكون فوق كل شيء */
        transition: all 0.3s ease;
        overflow-y: auto;
        border-left: 1px solid #eee;
    }

    /* 2. طبقة التظليل - جعلناها شفافة جداً وبدون ضباب */
    #sidebar-overlay {
        display: none;
        position: fixed;
        width: 100vw;
        height: 100vh;
        background: rgba(0, 0, 0, 0.3); /* تظليل خفيف جداً للرؤية */
        backdrop-filter: none; /* إلغاء الضباب تماماً */
        z-index: 1500; /* أقل من السايدبار لكي لا يغطيه */
        top: 0;
        right: 0;
    }

    /* 3. تنسيق الروابط */
    #sidebar-wrapper .list-group-item {
        border: none;
        padding: 12px 20px;
        margin: 4px 12px;
        border-radius: 8px;
        color: #444;
        font-weight: 500;
        display: block; /* ضمان أن الرابط يأخذ مساحة الضغط كاملة */
        text-decoration: none;
    }

    #sidebar-wrapper .list-group-item:hover {
        background-color: #f8f9fa !important;
        color: #0d6efd !important;
    }

    #sidebar-wrapper .list-group-item.active {
        background-color: #e7f1ff !important;
        color: #0d6efd !important;
        font-weight: bold;
    }

    /* 4. إعدادات الموبايل */
    @media (max-width: 768px) {
        #sidebar-wrapper {
            position: fixed;
            right: -280px; /* مخفي */
        }
        #wrapper.toggled #sidebar-wrapper {
            right: 0; /* يظهر عند الضغط على الزر */
        }
        #wrapper.toggled #sidebar-overlay {
            display: block;
        }
    }

    /* زر الإغلاق X */
    #closeSidebar {
        background: #f0f0f0;
        border-radius: 50%;
        width: 35px;
        height: 35px;
        border: none;
    }
</style>

<div id="sidebar-overlay"></div>

<div id="sidebar-wrapper">
    <div class="sidebar-heading d-flex justify-content-between align-items-center p-3 border-bottom">
        <span class="fw-bold text-dark"><i class="fas fa-user-shield me-2 text-primary"></i> إدارة المتجر</span>
        <button type="button" class="d-md-none" id="closeSidebar">
            <i class="fas fa-times"></i>
        </button>
    </div>
    
    <div class="list-group list-group-flush mt-3">
        <a href="admin.php" class="list-group-item <?php echo (basename($_SERVER['PHP_SELF']) == 'admin.php') ? 'active' : ''; ?>">
            <i class="fas fa-shopping-bag me-2"></i> المنتجات
        </a>
        <a href="users.php" class="list-group-item <?php echo (basename($_SERVER['PHP_SELF']) == 'users.php') ? 'active' : ''; ?>">
            <i class="fas fa-user-friends me-2"></i> المستخدمين
        </a>
        <a href="admin-order.php" class="list-group-item <?php echo (basename($_SERVER['PHP_SELF']) == 'admin-order.php') ? 'active' : ''; ?>">
            <i class="fas fa-bolt me-2 text-warning"></i> الطلبيات الجديدة
        </a>
        <a href="old_orders.php" class="list-group-item <?php echo (basename($_SERVER['PHP_SELF']) == 'old_orders.php') ? 'active' : ''; ?>">
            <i class="fas fa-history me-2"></i> الأرشيف
        </a>
        
        <div class="mt-4 px-3 pt-4 border-top">
            <a href="logout_script.php" class="list-group-item text-danger bg-light">
                <i class="fas fa-power-off me-2"></i> تسجيل الخروج
            </a>
        </div>
    </div>
</div>