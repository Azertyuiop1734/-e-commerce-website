<?php
require("common.php");

if (!isset($_SESSION['client_id'])) {
    header('location: login.php?m=' . urlencode('يرجى تسجيل الدخول أولاً.'));
    exit();
}

$client_id = $_SESSION['client_id'];
$panier_id = null;
$total_amount = 0; 

// جلب السلة
$panier_query = "SELECT id_panier FROM panier WHERE id_client = ? ORDER BY Date_Creation DESC LIMIT 1";
$stmt = mysqli_prepare($con, $panier_query);
mysqli_stmt_bind_param($stmt, "i", $client_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$panier_row = mysqli_fetch_assoc($result);

if ($panier_row) { $panier_id = $panier_row['id_panier']; }

$cart_content = null;
if ($panier_id) {
    $cart_items_query = "SELECT lp.*, p.Nom_Produit, p.Prix, p.Image_Path 
                         FROM ligne_panier lp JOIN produit p ON lp.id_produit = p.id_produit 
                         WHERE lp.id_panier = ?";
    $stmt_items = mysqli_prepare($con, $cart_items_query);
    mysqli_stmt_bind_param($stmt_items, "i", $panier_id);
    mysqli_stmt_execute($stmt_items);
    $cart_content = mysqli_stmt_get_result($stmt_items);
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
     <link rel="icon" type="image/jpeg" href="favicon.jpg">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>سلة المقتنيات | فطمة للبخور</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://fonts.googleapis.com/css2?family=Amiri&family=Aref+Ruqaa:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Amiri', serif; background-color: #050505; color: #d4af37; }
        .gold-btn { background: linear-gradient(45deg, #bf953f, #fcf6ba, #b38728); color: #000; transition: 0.3s; cursor: pointer; }
        .gold-btn:hover { transform: scale(1.02); filter: brightness(1.1); }
        .glass-card { background: rgba(15, 15, 15, 0.95); border: 1px solid rgba(212, 175, 55, 0.2); }
        
        /* تخصيص ستايل SweetAlert ليتناسب مع المحل */
        .swal2-popup {
            background-color: #0a0a0a !important;
            border: 1px solid #d4af37 !important;
            border-radius: 1.5rem !important;
        }
        .swal2-title, .swal2-html-container {
            color: #d4af37 !important;
            font-family: 'Amiri', serif !important;
        }
        .swal2-confirm {
            background: linear-gradient(45deg, #bf953f, #fcf6ba, #b38728) !important;
            color: black !important;
            font-weight: bold !important;
        }
    </style>
</head>
<body class="min-h-screen flex flex-col">
    <?php include 'header.php'; ?>
    
    <div class="container mx-auto px-4 py-8 flex-grow mt-14">
        <div class="max-w-4xl mx-auto">
            
            <h2 class="text-3xl md:text-4xl font-['Aref_Ruqaa'] mb-8 text-center md:text-right border-b border-yellow-900/30 pb-4">
                <i class="fa-solid fa-cart-shopping ml-3 opacity-70"></i>سلة التسوق
            </h2>

            <?php if ($panier_id && mysqli_num_rows($cart_content) > 0): ?>
                
                <div class="space-y-4">
                    <?php while ($item = mysqli_fetch_assoc($cart_content)): 
                        $subtotal = $item['Prix'] * $item['Quantite'];
                        $total_amount += $subtotal;
                    ?>
                    <div class="glass-card p-4 rounded-xl flex flex-col sm:flex-row items-center gap-4 relative">
                        <div class="w-24 h-24 flex-shrink-0 bg-white/5 p-2 rounded-lg border border-yellow-900/10">
                            <img src="<?php echo htmlspecialchars($item['Image_Path']); ?>" class="w-full h-full object-contain">
                        </div>

                        <div class="flex-grow text-center sm:text-right">
                            <h3 class="text-xl font-bold text-white"><?php echo htmlspecialchars($item['Nom_Produit']); ?></h3>
                            <p class="text-sm text-gray-500 mt-1">سعر الوحدة: <?php echo number_format($item['Prix'], 0); ?> د.ج</p>
                            
                            <div class="flex items-center justify-center sm:justify-start gap-6 mt-3">
                                <div class="text-sm">الكمية: <span class="text-[#d4af37] font-bold"><?php echo $item['Quantite']; ?></span></div>
                                <div class="text-sm">المجموع: <span class="text-[#d4af37] font-bold"><?php echo number_format($subtotal, 0); ?> د.ج</span></div>
                            </div>
                        </div>

                        <form action="cart-remove.php" method="POST" class="absolute top-4 left-4 sm:static">
                            <input type="hidden" name="panier_id" value="<?php echo $panier_id; ?>">
                            <input type="hidden" name="product_id" value="<?php echo $item['id_produit']; ?>">
                            <button type="submit" class="w-10 h-10 flex items-center justify-center rounded-full bg-red-900/10 text-red-500 hover:bg-red-500 hover:text-white transition-all">
                                <i class="fa-solid fa-trash-can"></i>
                            </button>
                        </form>
                    </div>
                    <?php endwhile; ?>
                </div>

                <div class="mt-10 glass-card p-6 rounded-2xl shadow-2xl">
                    <div class="flex justify-between items-center mb-6">
                        <span class="text-gray-400 text-lg">إجمالي الطلب:</span>
                        <span class="text-3xl font-bold text-[#d4af37]"><?php echo number_format($total_amount, 0); ?> <small class="text-sm">د.ج</small></span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <a href="index.php" class="order-2 sm:order-1 flex items-center justify-center px-6 py-4 border border-yellow-900/30 rounded-xl hover:bg-yellow-900/10 transition">
                            <i class="fa-solid fa-arrow-right ml-2"></i> مواصلة التسوق
                        </a>
                        
                        <form id="orderForm" action="order-confirm.php" method="POST" class="order-1 sm:order-2">
                            <input type="hidden" name="panier_id" value="<?php echo $panier_id; ?>">
                            <input type="hidden" name="total_amount" value="<?php echo $total_amount; ?>">
                            <button type="button" onclick="confirmOrder()" class="gold-btn w-full py-4 rounded-xl font-['Aref_Ruqaa'] text-xl flex items-center justify-center">
                                تأكيد الطلب الآن <i class="fa-solid fa-bag-shopping mr-2"></i>
                            </button>
                        </form>
                    </div>
                </div>

            <?php else: ?>
                <div class="glass-card py-20 px-6 rounded-3xl text-center border-dashed border-2">
                    <div class="w-24 h-24 bg-yellow-900/10 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fa-solid fa-cart-plus text-5xl opacity-30"></i>
                    </div>
                    <h3 class="text-2xl font-['Aref_Ruqaa'] mb-2">سلتك لا تزال فارغة</h3>
                    <p class="text-gray-500 mb-8">استكشف مجموعتنا الفاخرة من البخور والعطور الآن.</p>
                    <a href="index.php" class="gold-btn px-12 py-3 rounded-full inline-block">تصفح المتجر</a>
                </div>
            <?php endif; ?>
            
        </div>
    </div>

    <?php include "footer.php"; ?>

    <script>
    function confirmOrder() {
        Swal.fire({
            title: 'تأكيد الطلب',
            text: "هل أنت متأكد من رغبتك في إتمام الطلب؟",
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'نعم، أكد الطلب',
            cancelButtonText: 'إلغاء',
            reverseButtons: true, // لتبديل أماكن الأزرار لتناسب اللغة العربية
            padding: '2em'
        }).then((result) => {
            if (result.isConfirmed) {
                // إظهار رسالة النجاح
                Swal.fire({
                    title: 'تم تأكيد الطلب بنجاح!',
                    text: 'سوف نتصل بك قريباً لتأكيد التوصيل.',
                    icon: 'success',
                    timer: 3000,
                    showConfirmButton: false,
                    willClose: () => {
                        // إرسال النموذج بعد إغلاق الرسالة أو انتهاء الوقت
                        document.getElementById('orderForm').submit();
                    }
                });
            }
        });
    }
    </script>
</body>
</html>