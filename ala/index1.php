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
        /* تعديل خلفية الموقع بالكامل */
        body { 
            font-family: 'Amiri', serif; 
            background: 
                linear-gradient(rgba(5, 5, 5, 0.85), rgba(5, 5, 5, 0.85)), /* طبقة داكنة لجعل النص واضحاً */
                url('main.jpg') no-repeat center center fixed; 
            background-size: cover; 
            color: #d4af37; 
            min-height: 100vh;
        }

        /* تحسينات إضافية لجعل الأقسام شفافة قليلاً لتظهر الخلفية */
        section {
            background-color: transparent !important; /* إلغاء الخلفيات الصلبة للسكشنات */
        }

        /* تأثير التدرج الذهبي للنصوص */
        .gold-gradient-text {
            background: linear-gradient(to bottom, #f3e5ab, #d4af37, #a67c00);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        
        .product-card {
            background: rgba(15, 15, 15, 0.8); /* جعل الكروت شبه شفافة لتعطي مظهراً فخماً */
            backdrop-filter: blur(5px); /* تأثير زجاجي خلف الكروت */
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            border: 1px solid rgba(212, 175, 55, 0.1);
        }
        
        .product-card:hover {
            border-color: #d4af37;
            transform: translateY(-5px);
            box-shadow: 0 10px 30px -10px rgba(212, 175, 55, 0.4);
        }

        /* تحسين صورة الـ Hero للموبايل */
        @media (max-width: 768px) {
            body {
                background-attachment: scroll; /* لضمان أداء أفضل على بعض الهواتف */
            }
            .hero-bg h1 {
                font-size: 3.5rem;
            }
        }
    </style>
</head>
<body class="overflow-x-hidden">

<?php include 'header.php'; ?>

<section class="relative h-[80vh] flex items-center justify-center hero-bg">
    <div class="absolute inset-0 opacity-20" style="background-image: url('https://www.transparenttextures.com/patterns/arabesque.png');"></div>
    <div class="text-center z-10 px-4">
        <h1 class="text-6xl md:text-8xl font-['Aref_Ruqaa'] gold-gradient-text mb-6 drop-shadow-lg">فطمة للبخور والعطور</h1>
        <p class="text-xl md:text-2xl text-gray-200 max-w-2xl mx-auto mb-10 font-light tracking-wide drop-shadow-md">
            عبق التراث الأصيل يأتيك في زجاجة.. تجربة عطرية لا تُنسى.
        </p>
        <div class="flex flex-col md:flex-row gap-4 justify-center">
            <a href="#products-section" class="bg-[#d4af37] text-black px-12 py-4 text-lg font-bold hover:bg-yellow-500 transition shadow-[0_0_20px_rgba(212,175,55,0.3)]">
                تسوق الآن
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