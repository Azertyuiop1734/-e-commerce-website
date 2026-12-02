`<?php 
session_start(); 
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>فطمة للبخور والعطور - الأصالة والفخامة</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&family=Aref+Ruqaa:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="icon" type="image/jpeg" href="favicon1.jpg">

 <style>
        body { font-family: 'Amiri', serif; background-color: #050505; color: #f2f2f2; }

        /* تأثير العنوان الرئيسي - فخامة هادئة */
        .brand-title {
            font-family: 'Aref Ruqaa', serif;
            background: linear-gradient(180deg, #f3e5ab 0%, #d4af37 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            filter: drop-shadow(0 2px 4px rgba(0,0,0,0.5));
        }

        /* قسم الهيرو - معالجة الصورة للموبايل */
        .hero-section {
            background: linear-gradient(to bottom, rgba(5,5,5,0.2) 0%, #050505 100%), 
                        url('main.jpg') no-repeat center top;
            background-size: cover;
            height: 70vh;
        }

        /* كروت الأقسام المطورة */
        .collection-card {
            background: #0a0a0a;
            border: 1px solid rgba(212, 175, 55, 0.15);
            transition: 0.3s;
        }
        
        .collection-card:hover {
            border-color: #d4af37;
        }

        @media (max-width: 768px) {
            .hero-section { 
                height: 60vh; 
                background-position: center center; /* تحسين تموضع الصورة في الموبايل */
            }
            .brand-title { font-size: 3rem !important; }
        }

        .gold-border { border-color: rgba(212, 175, 55, 0.3); }
    </style>
    <style>
    /* تأثيرات الزر الخاصة */
    .custom-btn {
        background-color: rgba(212, 175, 55, 0.05); /* لون خلفية خفيف جداً في البداية */
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
    }

    /* عند تمرير الماوس (Hover) أو الضغط (Active/Focus) */
    .custom-btn:hover, .custom-btn:active {
        transform: scale(1.1); /* يكبر بنسبة 10% */
        background-color: #d4af37; /* يتغير اللون للذهبي الكامل */
        color: #000 !important; /* يتغير لون النص للأسود للتباين */
        box-shadow: 0 0 25px rgba(212, 175, 55, 0.5); /* زيادة الإضاءة حوله */
        border-color: #f3e5ab; /* تفتيح لون الحدود قليلاً */
    }

    /* تأثير إضافي عند النقر الفعلي بالإصبع أو الماوس */
    .custom-btn:active {
        transform: scale(0.95); /* ينضغط قليلاً عند النقر لإعطاء شعور بالضغط الحقيقي */
    }
</style>
</head>
<body class="overflow-x-hidden">

<?php include 'header.php'; ?>

<section class="hero-section flex items-center justify-center relative">
    <div class="text-center z-10 px-6 mt-20">
        <span class="text-[#d4af37] tracking-[0.4em] text-sm mb-4 block animate-pulse">منذ عام ١٩٩٥</span>
        <h1 class="brand-title text-5xl md:text-8xl mb-4">فطمة للبخور والعطور</h1>
        <div class="w-32 h-[1px] bg-[#d4af37] mx-auto mb-6 opacity-50"></div>
        <p class="text-gray-300 text-lg md:text-xl max-w-xl mx-auto font-light leading-relaxed mb-10">
            نعتني بأدق تفاصيل عطركم لنهديكم تجربة ملكية لا تُنسى.
        </p>
        
        <div class="flex justify-center">
            <a href="#products-section" 
               class="custom-btn inline-block px-12 py-4 text-[#d4af37] font-bold text-lg rounded-full border-2 border-[#d4af37] transition-all duration-300 ease-in-out">
                <i class="fas fa-shopping-bag me-2"></i> تسوق الآن
            </a>
        </div>
    </div>
</section>



<section id="collections" class="py-24 border-y border-yellow-900/20">
    <div class="container mx-auto px-6">
        <div class="text-center mb-20">
            <span class="text-sm uppercase tracking-[0.3em] text-gray-400">اكتشف</span>
            <h2 class="text-5xl font-['Aref_Ruqaa'] mt-2">أقسامنا المميزة</h2>
            <div class="w-20 h-[1px] bg-[#d4af37] mx-auto mt-6"></div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
            <?php 
            $cats = [
                ['name' => 'دهن العود', 'img' => 'main1.jpg', 'desc' => 'أصالة الماضي'],
                ['name' => 'اشياء تقليدية', 'img' => 'main2.jpg', 'desc' => 'فخامة الضيافة'],
                ['name' => 'عطور خاصة', 'img' => 'main3.jpg', 'desc' => 'تميز بحضورك']
            ];
            foreach($cats as $cat): ?>
            <div class="group relative overflow-hidden border border-yellow-900/30 p-2 bg-black/40 backdrop-blur-sm">
                <div class="relative aspect-[3/4] overflow-hidden">
                    <img src="<?php echo $cat['img']; ?>" class="w-full h-full object-cover grayscale group-hover:grayscale-0 transition duration-700 group-hover:scale-110">
                    <div class="absolute inset-0 bg-gradient-to-t from-black via-transparent to-transparent opacity-80"></div>
                    <div class="absolute bottom-8 right-8 text-right">
                        <h3 class="text-3xl font-['Aref_Ruqaa'] text-white mb-2"><?php echo $cat['name']; ?></h3>
                        <p class="text-[#d4af37] text-sm tracking-widest"><?php echo $cat['desc']; ?></p>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>


<section id="products-section" class="py-20 bg-[#050505]">
    <div class="container mx-auto px-6">
        <div class="text-center mb-20">
            <span class="text-sm uppercase tracking-[0.3em] text-gray-500">اكتشف</span>
            <h2 class="text-5xl font-['Aref_Ruqaa'] mt-2">منتجاتنا المميزة</h2>
            <div class="w-20 h-[1px] bg-[#d4af37] mx-auto mt-6"></div>
        </div>

        <div class="max-w-2xl mx-auto mb-16">
            <div class="relative group">
                <input type="text" id="searchInput" 
                       placeholder="ابحث عن نوع المنتج (مثلاً: عصير، بخور)..." 
                       class="w-full p-5 pr-14 rounded-full bg-black border border-yellow-900/50 text-yellow-500 focus:border-[#d4af37] focus:ring-1 focus:ring-[#d4af37] focus:outline-none text-xl transition-all shadow-2xl">
                <span class="absolute right-5 top-1/2 -translate-y-1/2 text-yellow-600 text-2xl">🔍</span>
            </div>
        </div>

        <div id="productsContainer"></div>
        
        <div id="loadMoreArea" class="text-center mt-10"></div>
    </div>
</section>

<?php include 'footer.php'; ?>

<script>
    const isLoggedIn = <?php echo isset($_SESSION['email']) ? 'true' : 'false'; ?>;
    let currentPage = 0;
    let currentSearch = '';

    $(document).ready(function() {
        // التحميل المبدئي
        loadProducts('', false);

        // البحث
        $('#searchInput').on('keyup', function() {
            currentSearch = $(this).val();
            currentPage = 0; // تصفير العداد عند كل بحث جديد
            loadProducts(currentSearch, false);
        });
    });

    function loadProducts(query, append = false) {
        if (!append) {
            $('#productsContainer').html('<div class="text-center py-10"><i class="fas fa-spinner fa-spin text-4xl text-[#d4af37]"></i></div>');
            $('#loadMoreArea').html(''); 
        }

        $.ajax({
            url: 'fetch_products.php',
            method: 'POST',
            data: { 
                search: query, 
                page: currentPage 
            },
            success: function(data) {
                // إزالة الزر القديم دائماً قبل إضافة محتوى جديد
                $('#loadMoreContainer').remove();

                if (append) {
                    $('#productsContainer').append(data);
                } else {
                    $('#productsContainer').html(data);
                }

                // نقل زر "المزيد" من داخل الداتا إلى منطقة الزر المخصصة (اختياري لكن أنظف)
                if ($('#loadMoreBtn').length > 0) {
                    let btnHtml = $('#loadMoreContainer').detach();
                    $('#loadMoreArea').html(btnHtml);
                } else {
                    $('#loadMoreArea').html('');
                }
            }
        });
    }

    // تفعيل زر المزيد
    $(document).on('click', '#loadMoreBtn', function() {
        $(this).html('<i class="fas fa-spinner fa-spin"></i> جاري التحميل...');
        currentPage++;
        loadProducts(currentSearch, true);
    });

 // وظيفة السلايدر الجديدة
function scrollSlider(id, direction) {
    const container = document.getElementById(id);
    const scrollAmount = 350;
    
    if (direction === 'right') { 
        // سهم اليمين يضغط هنا: نتحرك لليمين (قيمة موجبة في RTL)
        container.scrollBy({ left: scrollAmount, behavior: 'smooth' });
    } else {
        // سهم اليسار يضغط هنا: نتحرك لليسار (قيمة سالبة في RTL)
        container.scrollBy({ left: -scrollAmount, behavior: 'smooth' });
    }
}

    // إضافة للسلة
    $(document).on('submit', '.ajax-cart-form', function(e) {
        e.preventDefault();
        if (!isLoggedIn) {
            Swal.fire({
                title: 'تنبيه',
                text: 'يرجى تسجيل الدخول أولاً',
                icon: 'info',
                confirmButtonText: 'تسجيل الدخول',
                background: '#0a0a0a',
                color: '#d4af37',
                confirmButtonColor: '#d4af37'
            }).then((result) => { if (result.isConfirmed) window.location.href = 'login.php'; });
            return;
        }
        const form = $(this);
        const btn = form.find('button');
        btn.prop('disabled', true).html('<i class="fa-solid fa-circle-notch fa-spin"></i>');
        $.ajax({
            url: 'cart-add.php',
            method: 'POST',
            data: form.serialize(),
            success: function() {
                Swal.fire({ title: 'تمت الإضافة!', icon: 'success', timer: 1500, showConfirmButton: false, background: '#0a0a0a', color: '#d4af37' });
                btn.prop('disabled', false).html('<i class="fas fa-shopping-cart"></i>');
            }
        });
    });
</script>
</body>
</html>`