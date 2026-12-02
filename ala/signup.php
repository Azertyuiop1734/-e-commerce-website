<?php
require("common.php");
if (isset($_SESSION['email'])) {
    header('location: index.php');
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إنشاء حساب جديد | فطمة للبخور والعطور</title>
     <link rel="icon" type="image/jpeg" href="favicon.jpg">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&family=Aref+Ruqaa:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body {
            font-family: 'Amiri', serif;
            background-color: #050505; /* أسود ملكي */
            color: #d4af37; /* ذهبي */
        }
        .form-container {
            background: linear-gradient(145deg, #0a0a0a, #111111);
            border: 1px solid rgba(212, 175, 55, 0.2);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }
        .gold-input {
            background-color: #0f0f0f;
            border: 1px solid rgba(212, 175, 55, 0.1);
            color: #ffffff;
            transition: all 0.3s ease;
        }
        .gold-input:focus {
            border-color: #d4af37;
            outline: none;
            box-shadow: 0 0 5px rgba(212, 175, 55, 0.3);
        }
        .gold-btn {
            background: linear-gradient(45deg, #bf953f, #fcf6ba, #b38728);
            color: #000;
            font-weight: bold;
            transition: all 0.3s;
        }
        .gold-btn:hover {
            transform: scale(1.02);
            filter: brightness(1.1);
        }
        .decorative-icon {
            background: linear-gradient(45deg, #bf953f, #fcf6ba);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
    </style>
</head>
    
<body class="min-h-screen flex flex-col">
    
    <?php include 'header.php'; ?>
    
    <div class="container mx-auto px-4 py-16 flex-grow flex items-center justify-center">
        
        <div class="max-w-4xl w-full flex flex-col md:flex-row form-container rounded-2xl overflow-hidden">
            
            <div class="w-full md:w-1/3 bg-[#080808] p-8 flex flex-col items-center justify-center text-center border-l border-yellow-900/10">
                <i class="fa-solid fa-crown text-6xl decorative-icon mb-6"></i>
                <h2 class="text-3xl font-['Aref_Ruqaa'] mb-4">انضم إلينا</h2>
                <p class="text-gray-400 text-sm leading-relaxed">
                    سجل الآن لتصلك أرقى أنواع البخور والعطور الفاخرة مباشرة إلى باب منزلك.
                </p>
                <div class="mt-8 flex gap-3">
                    <i class="fa-solid fa-star text-xs opacity-50"></i>
                    <i class="fa-solid fa-star text-xs"></i>
                    <i class="fa-solid fa-star text-xs opacity-50"></i>
                </div>
            </div>
            
            <div class="w-full md:w-2/3 p-8 md:p-12">
                <h2 class="text-2xl font-['Aref_Ruqaa'] mb-8 border-b border-yellow-900/20 pb-4">فتح حساب جديد</h2>
                
                <form action="signup_script.php" method="POST" class="space-y-4">
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs mb-2 opacity-80">الاسم الأول</label>
                            <input class="w-full px-4 py-3 rounded-lg gold-input" placeholder="محمد" name="first_name" required>
                        </div>
                        <div>
                            <label class="block text-xs mb-2 opacity-80">اللقب</label>
                            <input class="w-full px-4 py-3 rounded-lg gold-input" placeholder="أحمد" name="last_name" required>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs mb-2 opacity-80">البريد الإلكتروني</label>
                        <input type="email" class="w-full px-4 py-3 rounded-lg gold-input text-left" placeholder="name@example.com" name="email" required>
                        <?php if(isset($_GET['m1'])) echo '<p class="text-red-500 text-xs mt-1">'.htmlspecialchars($_GET['m1']).'</p>'; ?>
                    </div>
                    
                    <div>
                        <label class="block text-xs mb-2 opacity-80">كلمة المرور</label>
                        <input type="password" class="w-full px-4 py-3 rounded-lg gold-input text-left" placeholder="••••••••" name="password" required>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs mb-2 opacity-80">رقم الهاتف</label>
                            <input type="text" class="w-full px-4 py-3 rounded-lg gold-input text-left" placeholder="05XXXXXXXX" maxlength="10" name="contact" required>
                        </div>
                        <div>
                            <label class="block text-xs mb-2 opacity-80">المدينة</label>
                            <input type="text" class="w-full px-4 py-3 rounded-lg gold-input" placeholder="الجزائر" name="city" required>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs mb-2 opacity-80">عنوان الشحن</label>
                        <input type="text" class="w-full px-4 py-3 rounded-lg gold-input" placeholder="العنوان بالتفصيل" name="address_livraison" required>
                    </div>

                    <div>
                        <label class="block text-xs mb-2 opacity-80">عنوان الفوترة</label>
                        <input type="text" class="w-full px-4 py-3 rounded-lg gold-input" placeholder="نفس عنوان الشحن أو عنوان آخر" name="address_facturation" required>
                    </div>
                    
                    <button type="submit" name="submit" class="w-full gold-btn py-4 rounded-lg mt-6 font-['Aref_Ruqaa'] text-lg shadow-lg">
                        تأكيد التسجيل
                    </button>

                    <div class="text-center mt-6">
                        <p class="text-gray-500 text-sm">لديك حساب بالفعل؟ 
                            <a href="login.php" class="text-[#d4af37] hover:underline">سجل دخولك</a>
                        </p>
                    </div>
                </form>
            </div>
            
        </div>
    </div>
    
    <?php include "footer.php"; ?>
</body>
</html>