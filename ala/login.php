<?php
require("common.php");
// توجيه المستخدم إذا كان مسجلاً للدخول بالفعل
if (isset($_SESSION['email'])) {
    header('location: index.php'); // تغيير التوجيه إلى الرئيسية أو صفحة المنتجات حسب مشروعك
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول | فطمة للبخور والعطور</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&family=Aref+Ruqaa:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
 <link rel="icon" type="image/jpeg" href="favicon.jpg">
    <style>
        body {
            font-family: 'Amiri', serif;
            background-color: #050505; /* الخلفية السوداء للمحل */
            color: #d4af37; /* اللون الذهبي */
        }
        .login-bg {
            background: linear-gradient(rgba(0, 0, 0, 0.8), rgba(0, 0, 0, 0.8)), url('main.jpg');
            background-size: cover;
            background-position: center;
        }
        .gold-border {
            border: 1px solid rgba(212, 175, 55, 0.3);
        }
        .gold-input:focus {
            border-color: #d4af37;
            box-shadow: 0 0 10px rgba(212, 175, 55, 0.2);
            outline: none;
        }
        .gold-btn {
            background: linear-gradient(45deg, #bf953f, #fcf6ba, #b38728);
            color: black;
            transition: all 0.3s ease;
        }
        .gold-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(212, 175, 55, 0.4);
            filter: brightness(1.1);
        }
        <style>
    /* لضمان تناسق النافذة مع تصميمك الفخم */
    .swal2-popup {
        border: 1px solid rgba(212, 175, 55, 0.5) !important;
        font-family: 'Amiri', serif !important;
    }
</style>
    </style>
</head>

<body class="min-h-screen flex flex-col login-bg">
    
    <?php include 'header.php'; ?>
    <br>
    <div id="content" class="flex-grow flex items-center justify-center py-12 px-4">
        <div class="w-full max-w-md" id="login-panel">
            
            <div class="bg-[#0a0a0a]/90 backdrop-blur-sm rounded-lg shadow-2xl overflow-hidden gold-border">
                
                <div class="p-6 text-center border-b border-yellow-900/20">
                    <br>
                    <h1 class="text-3xl font-['Aref_Ruqaa'] font-bold text-[#d4af37]">تسجيل الدخول</h1>
                    <p class="text-gray-400 text-sm mt-2 font-['Amiri']">أهلاً بك في عالم الأصالة والفخامة</p>
                </div>
                
                <div class="p-8">
                    <?php if(isset($_GET['error'])) { ?>
                        <div class="mb-6 p-3 bg-red-900/20 border border-red-900/50 text-red-400 text-sm rounded text-center">
                            <i class="fa-solid fa-triangle-exclamation ml-2"></i>
                            <?php echo htmlspecialchars($_GET['error']); ?>
                        </div>
                    <?php } ?>

                    <form action="login_submit.php" method="POST" class="space-y-6 text-right">
                        <div>
                            <label class="block text-[#d4af37] mb-2 mr-1">البريد الإلكتروني</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 right-0 flex items-center pr-3 text-gray-500">
                                    <i class="fa-solid fa-envelope"></i>
                                </span>
                                <input 
                                    type="email" 
                                    name="email" 
                                    required 
                                    placeholder="example@mail.com"
                                    class="w-full bg-[#111] border border-yellow-900/30 text-white rounded-md py-3 pr-10 pl-4 gold-input transition-all"
                                >
                            </div>
                        </div>
                        
                        <div>
                            <label class="block text-[#d4af37] mb-2 mr-1">كلمة المرور</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 right-0 flex items-center pr-3 text-gray-500">
                                    <i class="fa-solid fa-lock"></i>
                                </span>
                                <input 
                                    type="password" 
                                    name="password" 
                                    required 
                                    placeholder="••••••••"
                                    class="w-full bg-[#111] border border-yellow-900/30 text-white rounded-md py-3 pr-10 pl-4 gold-input transition-all"
                                >
                            </div>
                        </div>
                        
                        <button type="submit" name="submit" class="w-full gold-btn font-bold py-3 rounded-md mt-4 font-['Aref_Ruqaa'] text-lg">
                            دخول
                        </button>
                    </form>
                </div>
                
                <div class="bg-black/40 border-t border-yellow-900/20 p-5 text-center">
                    <p class="text-gray-400">ليس لديك حساب؟ 
                        <a href="signup.php" class="text-[#d4af37] hover:underline font-bold mr-1">سجل الآن</a>
                    </p>
                </div>
                
            </div>

            <div class="text-center mt-6">
                <a href="index.php" class="text-gray-500 hover:text-[#d4af37] text-sm transition-colors">
                    <i class="fa-solid fa-arrow-right ml-1"></i> العودة للرئيسية
                </a>
            </div>
        </div>
    </div>


    <?php include 'footer.php'; ?>
</body>
</html>