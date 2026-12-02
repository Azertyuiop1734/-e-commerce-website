<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mopile Bot | منصة الشحن الذكية</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;900&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Cairo', sans-serif; background-color: #020617; scroll-behavior: smooth; }
        
        .glass-panel {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.08);
        }

        .image-container {
            transition: all 0.5s ease;
            opacity: 0.8; /* شفافية الصور */
            transform: scale(0.9); /* تصغير الصور قليلاً */
        }

        .active-slide .image-container {
            opacity: 1;
            transform: scale(1);
        }

        .step-number {
            background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-15px); }
            100% { transform: translateY(0px); }
        }
        .float-anim { animation: float 5s ease-in-out infinite; }
    </style>
</head>
<body class="text-white overflow-x-hidden">

    <div class="fixed -top-20 -right-20 w-96 h-96 bg-blue-600/10 rounded-full blur-[100px]"></div>
    <div class="fixed top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] bg-indigo-600/5 rounded-full blur-[120px]"></div>

    <nav class="sticky top-0 z-50 py-6 px-10 flex items-center justify-between max-w-7xl mx-auto">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-blue-600 rounded-xl flex items-center justify-center shadow-lg shadow-blue-600/20">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
            </div>
            <span class="text-2xl font-black tracking-tighter">MOPILE <span class="text-blue-500">BOT</span></span>
        </div>
        <div class="hidden md:flex gap-8 items-center font-bold text-sm">
            <a href="#" class="text-blue-400">الرئيسية</a>
            <a href="#steps" class="hover:text-blue-400 transition">كيفية العمل</a>
            <a href="#" class="hover:text-blue-400 transition"> طرح اسئلة</a>
            <button class="bg-white text-black px-6 py-2 rounded-full font-bold hover:bg-blue-500 hover:text-white transition">ابدأ الآن</button>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-6 grid lg:grid-cols-2 gap-10 items-center min-h-[80vh]">
        <div class="space-y-8 relative z-10">
            <h1 class="text-5xl lg:text-7xl font-black leading-tight">
                أمان، سرعة، <br>
                <span class="text-blue-500 leading-normal">وشحن ذكي.</span>
            </h1>
            <p class="text-lg text-gray-400 max-w-md">
                اختصر وقتك مع Mopile Bot. الخدمة الأسرع لشحن الأرصدة والبطاقات في الجزائر بلمسة واحدة.
            </p>
            <div class="flex gap-4">
                <button class="bg-blue-600 px-8 py-4 rounded-2xl font-bold shadow-xl shadow-blue-600/20 hover:scale-105 transition"> انشاء حساب</button>
                <button class="glass-panel px-8 py-4 rounded-2xl font-bold border border-white/10 hover:bg-white/5 transition">شاهد فيديو</button>
            </div>
        </div>

        <div class="relative float-anim">
            <div class="glass-panel p-6 rounded-[3rem] overflow-hidden border-white/5 shadow-2xl">
                <div id="slider" class="flex transition-transform duration-1000 ease-in-out">
                    <div class="min-w-full flex justify-center items-center p-4">
                        <div class="image-container rounded-2xl overflow-hidden border border-white/10 shadow-2xl">
                            <img src="photo111.jpg" class="w-full max-h-[350px] object-cover opacity-80 hover:opacity-100 transition duration-500">
                        </div>
                    </div>
                    <div class="min-w-full flex justify-center items-center p-4">
                        <div class="image-container rounded-2xl overflow-hidden border border-white/10 shadow-2xl">
                            <img src="photo222.jpg" class="w-full max-h-[350px] object-cover opacity-80 hover:opacity-100 transition duration-500">
                        </div>
                    </div>
                </div>
                
                <div class="flex justify-center gap-4 mt-4">
                    <button onclick="prevSlide()" class="w-10 h-10 rounded-full glass-panel flex items-center justify-center hover:bg-blue-600 transition">&lt;</button>
                    <button onclick="nextSlide()" class="w-10 h-10 rounded-full glass-panel flex items-center justify-center hover:bg-blue-600 transition">&gt;</button>
                </div>
            </div>
        </div>
    </main>

    <section id="steps" class="max-w-7xl mx-auto px-6 py-32 relative">
        <div class="text-center mb-20">
            <h2 class="text-3xl font-bold mb-4">اشحن في 3 خطوات بسيطة</h2>
            <div class="h-1 w-20 bg-blue-600 mx-auto rounded-full"></div>
        </div>

        <div class="grid md:grid-cols-3 gap-8">
            <div class="glass-panel p-10 rounded-[2rem] relative group hover:border-blue-500/50 transition">
                <span class="step-number text-6xl font-black absolute -top-8 right-6 opacity-20 group-hover:opacity-100 transition">01</span>
                <h3 class="text-xl font-bold mb-4">اختر البطاقة</h3>
                <p class="text-gray-400 text-sm leading-relaxed">تصفح قائمة البطاقات المتاحة (فليكسي، إنترنت، بطاقات دولية) واختر ما يناسبك.</p>
            </div>

            <div class="glass-panel p-10 rounded-[2rem] relative group hover:border-blue-500/50 transition border-blue-500/20 shadow-lg shadow-blue-500/5">
                <span class="step-number text-6xl font-black absolute -top-8 right-6 opacity-20 group-hover:opacity-100 transition">02</span>
                <h3 class="text-xl font-bold mb-4">أدخل البيانات</h3>
                <p class="text-gray-400 text-sm leading-relaxed">أدخل رقم الهاتف أو البريد الإلكتروني المراد شحنه بدقة عالية عبر واجهة البوت.</p>
            </div>

            <div class="glass-panel p-10 rounded-[2rem] relative group hover:border-blue-500/50 transition">
                <span class="step-number text-6xl font-black absolute -top-8 right-6 opacity-20 group-hover:opacity-100 transition">03</span>
                <h3 class="text-xl font-bold mb-4">استلم رصيدك</h3>
                <p class="text-gray-400 text-sm leading-relaxed">بمجرد الدفع، يقوم البوت بمعالجة الطلب فوراً وتصلك رسالة تأكيد النجاح.</p>
            </div>
        </div>
    </section>

    <footer class="py-12 border-t border-white/5 text-center text-gray-500 text-sm">
        <div class="flex justify-center gap-6 mb-6">
            <a href="#" class="hover:text-blue-500">فيسبوك</a>
            <a href="#" class="hover:text-blue-500">تليجرام</a>
            <a href="#" class="hover:text-blue-500">واتساب</a>
        </div>
        <p>&copy; 2024 MOPILE BOT - موثوقية وسرعة</p>
    </footer>

    <script>
        let currentSlide = 0;
        const slider = document.getElementById('slider');
        const totalSlides = 2;

        function updateSlider() {
            slider.style.transform = `translateX(${currentSlide * 100}%)`;
            // إضافة كلاس الصور النشطة للتحكم في الحجم والشفافية
            const containers = document.querySelectorAll('.image-container');
            containers.forEach((c, i) => {
                if(i === currentSlide) c.parentElement.classList.add('active-slide');
                else c.parentElement.classList.remove('active-slide');
            });
        }

        function nextSlide() {
            currentSlide = (currentSlide + 1) % totalSlides;
            updateSlider();
        }

        function prevSlide() {
            currentSlide = (currentSlide - 1 + totalSlides) % totalSlides;
            updateSlider();
        }

        updateSlider(); // التشغيل الأول
        setInterval(nextSlide, 5000);
    </script>
</body>
</html>