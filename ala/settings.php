<?php
require_once("common.php");
if (!isset($_SESSION['email'])) {
    header('location: index.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
     <link rel="icon" type="image/jpeg" href="favicon.jpg">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إعدادات الحساب | فطمة للبخور والعطور</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&family=Aref+Ruqaa:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Amiri', serif; background-color: #050505; color: #d4af37; }
        .gold-border { border: 1px solid rgba(212, 175, 55, 0.3); }
        .gold-btn { background: linear-gradient(45deg, #bf953f, #fcf6ba, #b38728); color: black; transition: all 0.3s ease; }
        .gold-btn:hover { transform: translateY(-2px); filter: brightness(1.1); box-shadow: 0 4px 15px rgba(212, 175, 55, 0.3); }
        .input-field { background: rgba(255, 255, 255, 0.05); border: 1px solid rgba(212, 175, 55, 0.2); color: white; }
        .input-field:focus { border-color: #d4af37; background: rgba(255, 255, 255, 0.1); outline: none; }
        .glass-card { background: #0a0a0a; box-shadow: 0 20px 50px rgba(0,0,0,0.5); }
        /* ستايل نافذة SweetAlert */
        .swal2-popup { border: 1px solid #d4af37 !important; border-radius: 20px !important; background: #0a0a0a !important; }
        .swal2-title { color: #d4af37 !important; font-family: 'Aref Ruqaa', serif !important; }
        .swal2-html-container { color: #eee !important; font-family: 'Amiri', serif !important; }
        .swal2-confirm { background: linear-gradient(45deg, #bf953f, #b38728) !important; color: black !important; font-weight: bold !important; }
    </style>
</head>
<body class="min-h-screen flex flex-col pt-16">
    <?php include 'header.php'; ?>
    <div class="container mx-auto px-4 py-16 flex-grow flex items-center justify-center">
        <div class="max-w-5xl w-full flex flex-col md:flex-row items-center gap-12">
            <div class="w-full md:w-1/2 flex flex-col items-center text-center space-y-6 order-2 md:order-1">
                <img src="settings.jpg" class="w-64 h-64 md:w-80 md:h-80 object-cover rounded-full border-2 border-yellow-900/50 shadow-2xl">
                <h3 class="text-2xl font-['Aref_Ruqaa']">أمن حسابك</h3>
            </div>
            <div class="w-full md:w-1/2 glass-card p-8 md:p-12 rounded-3xl gold-border order-1 md:order-2">
                <h2 class="text-3xl font-['Aref_Ruqaa'] text-white mb-6">تغيير كلمة المرور</h2>
                <form action="settings_script.php" method="POST" class="space-y-6">
                    <input type="password" name="old-password" class="input-field w-full px-4 py-4 rounded-xl" placeholder="كلمة المرور الحالية" required>
                    <input type="password" name="password" class="input-field w-full px-4 py-4 rounded-xl" placeholder="كلمة المرور الجديدة" required>
                    <input type="password" name="password1" class="input-field w-full px-4 py-4 rounded-xl" placeholder="تأكيد كلمة المرور الجديدة" required>
                    <button type="submit" class="gold-btn w-full py-4 rounded-xl font-bold text-xl flex items-center justify-center gap-3">
                        حفظ التغييرات <i class="fa-solid fa-circle-check"></i>
                    </button>
                    <?php if(isset($_GET['error']) && $_GET['error'] != 'success') { ?>
                        <p class="text-red-400 text-center mt-4"><?php echo htmlspecialchars($_GET['error']); ?></p>
                    <?php } ?>
                </form>
            </div>
        </div>
    </div>
    <?php include("footer.php"); ?>

    <script>
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.get('m') === 'success') {
            Swal.fire({
                icon: 'success',
                title: 'تم التحديث!',
                text: 'تم تغيير كلمة السر بنجاح',
                confirmButtonText: 'حسناً',
                width: '90%'
            });
        }
    </script>
</body>
</html>