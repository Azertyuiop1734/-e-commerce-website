<?php
require("common.php");

// التأكد من أن المستخدم مسجل الدخول
if (!isset($_SESSION['user_id'])) {
    header('location: index.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$client_id = $_SESSION['client_id']; 

$query = "
    SELECT
        c.id_commande,
        c.Date_Commande,
        c.Statut,
        lc.Quantite,
        lc.Prix_Unite,
        p.Nom_Produit,
        p.id_produit
    FROM commande c
    JOIN ligne_commande lc ON c.id_commande = lc.id_commande
    JOIN produit p ON lc.id_produit = p.id_produit
    WHERE c.id_client = ?
    ORDER BY c.Date_Commande DESC, c.id_commande DESC
";

$stmt = mysqli_prepare($con, $query);
mysqli_stmt_bind_param($stmt, "i", $client_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$num_rows = mysqli_num_rows($result);

$orders = [];
if ($num_rows > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $orders[$row['id_commande']]['Date'] = $row['Date_Commande'];
        $orders[$row['id_commande']]['Statut'] = $row['Statut'];
        $orders[$row['id_commande']]['Items'][] = [
            'Name' => $row['Nom_Produit'],
            'Price' => $row['Prix_Unite'],
            'Quantity' => $row['Quantite'],
            'Subtotal' => $row['Prix_Unite'] * $row['Quantite']
        ];
    }
}
mysqli_stmt_close($stmt);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تاريخ طلباتي | فطمة للبخور والعطور</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&family=Aref+Ruqaa:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
 <link rel="icon" type="image/jpeg" href="favicon.jpg">
    <style>
        body { font-family: 'Amiri', serif; background-color: #050505; color: #d4af37; }
        .order-card { background: #0a0a0a; border: 1px solid rgba(212, 175, 55, 0.2); }
        .status-badge { border: 1px solid currentColor; }
        .gold-text { color: #d4af37; }
        .gold-gradient-bg { background: linear-gradient(45deg, #bf953f, #fcf6ba, #b38728); color: black; }
    </style>
</head>
<body class="min-h-screen flex flex-col pt-16">
    
    <?php include 'header.php'; ?>
    
    <div class="container mx-auto px-4 py-12 flex-grow">
        <div class="max-w-4xl mx-auto">
            
            <div class="text-center mb-12">
                <h1 class="text-4xl md:text-5xl font-['Aref_Ruqaa'] mb-4">سجل مقتنياتك</h1>
                <div class="w-24 h-1 bg-yellow-600 mx-auto opacity-50"></div>
                <p class="text-gray-500 mt-4">تتبع طلباتك السابقة من أرقى العطور والبخور</p>
            </div>
            
            <?php if ($num_rows > 0) { ?>
                
                <?php foreach ($orders as $commande_id => $order_data) { 
                    $grand_total = 0;
                    
                    // تخصيص الألوان للحالات باللغة العربية
                    $status_label = match ($order_data['Statut']) {
                        'Pending' => 'قيد الانتظار',
                        'Processing' => 'جاري التجهيز',
                        'Delivered' => 'تم التوصيل',
                        default => $order_data['Statut'],
                    };

                    $status_class = match ($order_data['Statut']) {
                        'Pending' => 'text-yellow-500 bg-yellow-500/10 border-yellow-500/20',
                        'Processing' => 'text-blue-400 bg-blue-400/10 border-blue-400/20',
                        'Delivered' => 'text-green-500 bg-green-500/10 border-green-500/20',
                        default => 'text-gray-400 bg-gray-400/10 border-gray-400/20',
                    };
                ?>
                    <div class="order-card rounded-2xl overflow-hidden mb-10 shadow-2xl">
                        
                        <div class="bg-black/40 p-5 flex flex-wrap justify-between items-center gap-4 border-b border-yellow-900/20">
                            <div>
                                <span class="text-gray-500 text-sm block mb-1">رقم الطلب</span>
                                <span class="text-xl font-bold font-mono text-white">#<?php echo $commande_id; ?></span>
                            </div>
                            <div class="text-center md:text-right">
                                <span class="text-gray-500 text-sm block mb-1">تاريخ الطلب</span>
                                <span class="text-gray-300"><?php echo date('Y/m/d', strtotime($order_data['Date'])); ?></span>
                            </div>
                            <div>
                                <span class="px-4 py-1 rounded-full text-xs font-bold status-badge <?php echo $status_class; ?>">
                                    <?php echo $status_label; ?>
                                </span>
                            </div>
                        </div>
                        
                        <div class="p-6">
                            <div class="hidden md:grid grid-cols-4 text-xs font-bold text-gray-500 uppercase tracking-widest mb-4 border-b border-white/5 pb-2 text-center">
                                <div class="text-right">المنتج</div>
                                <div>السعر</div>
                                <div>الكمية</div>
                                <div>المجموع</div>
                            </div>

                            <div class="space-y-4">
                                <?php foreach ($order_data['Items'] as $item) { 
                                    $grand_total += $item['Subtotal'];
                                ?>
                                    <div class="grid grid-cols-1 md:grid-cols-4 items-center gap-4 py-3 border-b border-white/5 last:border-0">
                                        <div class="font-bold text-white text-center md:text-right">
                                            <i class="fa-solid fa-leaf text-[10px] ml-2 text-yellow-700"></i>
                                            <?php echo htmlspecialchars($item['Name']); ?>
                                        </div>
                                        <div class="text-center text-gray-400 md:text-gray-300">
                                            <span class="md:hidden text-xs text-gray-600 ml-1">السعر:</span>
                                            <?php echo number_format($item['Price'], 0); ?> د.ج
                                        </div>
                                        <div class="text-center">
                                            <span class="md:hidden text-xs text-gray-600 ml-1">الكمية:</span>
                                            <span class="bg-white/5 px-3 py-1 rounded text-sm"><?php echo $item['Quantity']; ?></span>
                                        </div>
                                        <div class="text-center font-bold gold-text">
                                            <span class="md:hidden text-xs text-gray-600 ml-1">الإجمالي:</span>
                                            <?php echo number_format($item['Subtotal'], 0); ?> د.ج
                                        </div>
                                    </div>
                                <?php } ?>
                            </div>
                        </div>

                        <div class="bg-yellow-900/5 p-5 flex justify-between items-center border-t border-yellow-900/10">
                            <span class="text-lg font-['Aref_Ruqaa']">إجمالي القيمة المرفوعة</span>
                            <span class="text-2xl font-bold gold-text"><?php echo number_format($grand_total, 0); ?> <small class="text-xs">د.ج</small></span>
                        </div>
                    </div>
                <?php } ?>
                
            <?php } else { ?>
                <div class="order-card py-20 px-6 rounded-3xl text-center border-dashed border-2">
                    <div class="mb-6 opacity-20">
                        <i class="fa-solid fa-box-open text-8xl"></i>
                    </div>
                    <h2 class="text-2xl font-['Aref_Ruqaa'] mb-4">لا توجد طلبات سابقة</h2>
                    <p class="text-gray-500 mb-8 max-w-sm mx-auto">يبدو أنك لم تبدأ رحلتك معنا بعد. استكشف مجموعتنا الفاخرة الآن.</p>
                    <a href="index.php" class="gold-gradient-bg px-10 py-3 rounded-full font-bold transition-all hover:shadow-[0_0_20px_rgba(212,175,55,0.3)]">
                        ابدأ التسوق الآن
                    </a>
                </div>
            <?php } ?>
            
        </div>
    </div>
    
    <?php include("footer.php"); ?>
</body>
</html>