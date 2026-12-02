<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>اتصل بنا | فطمة للبخور والعطور</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&family=Aref+Ruqaa:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
     <link rel="icon" type="image/jpeg" href="favicon.jpg">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Amiri', serif;
            background-color: #050505;
            color: #d4af37;
        }
        .gold-gradient-text {
            background: linear-gradient(to right, #bf953f, #fcf6ba, #b38728, #fbf5b7, #aa771c);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .contact-card {
            background: linear-gradient(145deg, #0f0f0f, #050505);
            border: 1px solid rgba(212, 175, 55, 0.2);
        }
        input, textarea {
            background: #0a0a0a !important;
            border: 1px solid rgba(212, 175, 55, 0.3) !important;
            color: white !important;
        }
        input:focus, textarea:focus {
            border-color: #d4af37 !important;
            outline: none;
            box-shadow: 0 0 10px rgba(212, 175, 55, 0.1);
        }
        /* تخصيص ستايل SweetAlert ليتناسب مع المتجر */
        .swal2-popup {
            background: #0f0f0f !important;
            border: 1px solid #d4af37 !important;
            color: #d4af37 !important;
        }
        .swal2-title, .swal2-html-container { color: white !important; }
        .swal2-confirm { background-color: #d4af37 !important; color: black !important; }
    </style>
</head>
<body class="min-h-screen flex flex-col pt-20">
    
    <?php include 'header.php'; ?>
    
    <div class="container mx-auto px-6 py-12 flex-grow">
        <div class="text-center mb-16">
            <h1 class="text-5xl font-['Aref_Ruqaa'] gold-gradient-text mb-4">تواصل معنا</h1>
            <p class="text-gray-400 max-w-2xl mx-auto">نحن هنا للإجابة على استفساراتكم حول أرقى أنواع العود والبخور. يسعدنا دائماً تقديم المساعدة.</p>
            <div class="w-24 h-1 bg-[#d4af37] mx-auto mt-6"></div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-1 space-y-6">
                <div class="contact-card p-8 rounded-sm">
                    <h2 class="text-2xl font-['Aref_Ruqaa'] text-white mb-6 border-b border-yellow-900/30 pb-3">معلومات المحل</h2>
                    <div class="space-y-6">
                        <div class="flex items-start gap-4">
                            <i class="fa-solid fa-location-dot text-[#d4af37] text-xl mt-1"></i>
                            <div>
                                <p class="text-white font-bold">العنوان</p>
                                <p class="text-gray-400">الجزائر، ولاية المسيلة، وسط المدينة</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4">
                            <i class="fa-solid fa-phone text-[#d4af37] text-xl mt-1"></i>
                            <div>
                                <p class="text-white font-bold">رقم الهاتف</p>
                                <p class="text-gray-400" dir="ltr">0054751002</p>
                            </div>
                        </div>
                    </div>
                    <div class="mt-10 pt-6 border-t border-yellow-900/30 flex justify-center gap-6 text-2xl">
                        <a href="#" class="text-gray-400 hover:text-[#d4af37] transition"><i class="fa-brands fa-instagram"></i></a>
                        <a href="#" class="text-gray-400 hover:text-[#d4af37] transition"><i class="fa-brands fa-whatsapp"></i></a>
                        <a href="#" class="text-gray-400 hover:text-[#d4af37] transition"><i class="fa-brands fa-facebook"></i></a>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-2">
                <div class="contact-card p-8 rounded-sm h-full">
                    <h2 class="text-2xl font-['Aref_Ruqaa'] text-white mb-8 border-b border-yellow-900/30 pb-3">أرسل لنا رسالة</h2>
                    <form action="contact_script.php" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-2">
                            <label class="text-sm text-gray-400">الاسم الكامل</label>
                            <input type="text" name="name" placeholder="مثال: محمد الجزائري" class="w-full px-4 py-3 rounded-sm" required>
                        </div>
                        <div class="space-y-2">
                            <label class="text-sm text-gray-400">البريد الإلكتروني</label>
                            <input type="email" name="email" placeholder="email@example.com" class="w-full px-4 py-3 rounded-sm" required>
                        </div>
                        <div class="md:col-span-2 space-y-2">
                            <label class="text-sm text-gray-400">الموضوع</label>
                            <input type="text" name="subject" placeholder="بخصوص ماذا تريد مراسلتنا؟" class="w-full px-4 py-3 rounded-sm">
                        </div>
                        <div class="md:col-span-2 space-y-2">
                            <label class="text-sm text-gray-400">رسالتك</label>
                            <textarea rows="6" name="message" placeholder="اكتب استفسارك هنا..." class="w-full px-4 py-3 rounded-sm" required></textarea>
                        </div>
                        <div class="md:col-span-2 pt-4">
                            <button type="submit" class="w-full bg-[#d4af37] hover:bg-yellow-500 text-black font-bold py-4 rounded-sm transition duration-300 shadow-[0_0_20px_rgba(212,175,55,0.2)]">
                                <i class="fa-solid fa-paper-plane ml-2"></i> إرسال الرسالة الآن
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <?php include 'footer.php'; ?>

    <script>
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.has('status')) {
            const status = urlParams.get('status');
            
            if (status === 'success') {
                Swal.fire({
                    title: 'تم الإرسال!',
                    text: 'شكراً لتواصلك معنا، سنرد عليك في أقرب وقت.',
                    icon: 'success',
                    confirmButtonText: 'حسناً',
                    customClass: {
                        popup: 'swal2-popup'
                    }
                });
            } else if (status === 'error') {
                Swal.fire({
                    title: 'عذراً!',
                    text: 'حدث خطأ أثناء إرسال الرسالة، يرجى المحاولة لاحقاً.',
                    icon: 'error',
                    confirmButtonText: 'حسناً'
                });
            }
        }
    </script>
</body>
</html>