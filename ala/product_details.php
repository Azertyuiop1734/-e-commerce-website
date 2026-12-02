<?php
require("common.php");

if (!isset($_GET['id'])) {
    die("المنتج غير موجود.");
}

$id_produit = (int)$_GET['id'];

$query = "SELECT * FROM produit WHERE id_produit = ?";
$stmt = mysqli_prepare($con, $query);
mysqli_stmt_bind_param($stmt, "i", $id_produit);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$product = mysqli_fetch_assoc($result);

if (!$product) {
    die("عذراً، المنتج غير متوفر.");
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $product['Nom_Produit']; ?> | طلب شراء</title>
    <link rel="icon" type="image/jpeg" href="favicon.jpg">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&family=Amiri:wght@700&display=swap" rel="stylesheet">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        luxury: '#1a1a1a',
                        gold: '#d4af37',
                        brandGreen: '#28a745',
                    },
                    fontFamily: {
                        cairo: ['Cairo', 'sans-serif'],
                        amiri: ['Amiri', 'serif'],
                    }
                }
            }
        }
    </script>
    
    <style>
        .glass-effect {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(226, 232, 240, 0.8);
        }
        .product-image-container:hover img {
            transform: scale(1.05);
        }
        /* تصميم SweetAlert للهواتف */
        .swal2-popup { font-family: 'Cairo', sans-serif !important; border-radius: 20px !important; }
    </style>
</head>
<body class="bg-gray-50 font-cairo text-gray-800 antialiased">

<?php include 'header.php'; ?>
<br><br><br><br>
<main class="container mx-auto px-4 py-8 lg:py-16">
    <div class="max-w-6xl mx-auto overflow-hidden">
        <div class="flex flex-col lg:flex-row gap-8 lg:gap-12 items-start">
            
            <div class="w-full lg:w-1/2 product-image-container transition duration-500 ease-in-out">
                <div class="relative rounded-3xl overflow-hidden shadow-2xl bg-white aspect-square flex items-center justify-center border border-gray-100">
                    <img src="<?php echo $product['Image_Path']; ?>" 
                         alt="<?php echo $product['Nom_Produit']; ?>" 
                         class="w-full h-full object-cover transition duration-500">
                  
                </div>
            </div>

            <div class="w-full lg:w-1/2">
                <div class="glass-effect rounded-3xl p-6 lg:p-10 shadow-xl">
                    <h1 class="font-amiri text-3xl lg:text-5xl font-bold text-luxury mb-4 leading-tight">
                        <?php echo $product['Nom_Produit']; ?>
                    </h1>
                    
                    <div class="flex items-center gap-4 mb-6">
                        <span class="text-3xl font-bold text-brandGreen tracking-tight">
                            <?php echo number_format($product['Prix'], 2); ?> <small class="text-lg">د.ج</small>
                        </span>
                        <div class="h-6 w-px bg-gray-300"></div>
                        <span class="text-gray-500 text-sm">متوفر في المخزن</span>
                    </div>

                    <p class="text-gray-600 leading-relaxed mb-8 text-lg italic">
                        "<?php echo $product['Description']; ?>"
                    </p>

                    <div class="bg-gray-50 rounded-2xl p-6 border border-gray-200">
                        <h3 class="text-xl font-bold mb-6 flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-gold" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                            </svg>
                            أكمل طلبك الآن
                        </h3>
                        
                        <form id="orderForm" class="space-y-5">
                            <input type="hidden" name="id_produit" value="<?php echo $product['id_produit']; ?>">
                            <input type="hidden" name="prix_unite" value="<?php echo $product['Prix']; ?>">

                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">الاسم الكامل</label>
                                <input type="text" name="full_name" required
                                    class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-gold focus:border-gold outline-none transition duration-200"
                                    placeholder="مثال: أحمد محمد">
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">رقم الهاتف</label>
                                <input type="tel" name="phone" required
                                    class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-gold focus:border-gold outline-none transition duration-200"
                                    placeholder="06XXXXXXXX">
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-1">الولاية / العنوان</label>
                                    <input type="text" name="wilaya"
                                        class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-gold focus:border-gold outline-none transition duration-200"
                                        placeholder="مثال: الجزائر العاصمة">
                                </div>
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-1">الإيميل (اختياري)</label>
                                    <input type="email" name="email"
                                        class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-gold focus:border-gold outline-none transition duration-200"
                                        placeholder="email@example.com">
                                </div>
                            </div>

                            <button type="submit" 
                                class="w-full bg-luxury hover:bg-black text-gold font-bold py-4 rounded-xl shadow-lg transform transition active:scale-95 flex items-center justify-center gap-3 text-lg">
                                تأكيد الشراء - توصيل سريع
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 5l7 7-7 7M5 5l7 7-7 7" />
                                </svg>
                            </button>
                            <p class="text-center text-xs text-gray-500 mt-4">الدفع عند الاستلام في جميع الولايات</p>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>



<script>
$(document).ready(function() {
    $('#orderForm').on('submit', function(e) {
        e.preventDefault();
        
        // تأثير التحميل على الزر
        const btn = $(this).find('button');
        const originalText = btn.html();
        btn.prop('disabled', true).html('<svg class="animate-spin h-5 w-5 text-white inline mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> جاري الإرسال...');

        $.ajax({
            url: 'submit_order.php',
            type: 'POST',
            data: $(this).serialize(),
            success: function(response) {
                var res = response.trim();
                if (res === "success") {
                    Swal.fire({
                        icon: 'success',
                        title: 'تم استلام طلبك!',
                        text: 'شكراً لثقتك، سيتصل بك فريقنا قريباً لتأكيد العنوان.',
                        confirmButtonText: 'ممتاز',
                        confirmButtonColor: '#d4af37',
                    });
                    $('#orderForm')[0].reset();
                } else {
                    Swal.fire({ icon: 'error', title: 'خطأ', text: res });
                }
            },
            error: function() {
                Swal.fire({ icon: 'error', title: 'فشل الاتصال', text: 'تأكد من اتصال الإنترنت' });
            },
            complete: function() {
                btn.prop('disabled', false).html(originalText);
            }
        });
    });
});
</script>

<?php include 'footer.php'; ?>
</body>
</html>