<?php
require("common.php");

$search = $_POST['search'] ?? '';
$page = isset($_POST['page']) ? (int)$_POST['page'] : 0;
$limit = 3; // عدد الأنواع في كل تحميل
$offset = $page * $limit;

// 1. تحديد أنواع المنتجات المطلوبة بناءً على البحث والتقسيم
$searchQuery = "";
if (!empty($search)) {
    $searchQuery = "WHERE type LIKE '%" . mysqli_real_escape_string($con, $search) . "%'";
}

// نجلب أسماء الأنواع الفريدة فقط أولاً مع تحديد العدد
$typeSql = "SELECT DISTINCT type FROM produit $searchQuery ORDER BY type LIMIT $limit OFFSET $offset";
$typeResult = mysqli_query($con, $typeSql);

$types = [];
while ($tRow = mysqli_fetch_assoc($typeResult)) {
    $types[] = $tRow['type'];
}

if (empty($types)) {
    if ($page == 0) {
        echo '<p class="text-center text-gray-500 py-10">لا توجد منتجات تطابق بحثك حالياً.</p>';
    } else {
        echo '<p class="text-center text-gray-500 py-5">لا توجد أنواع أخرى لعرضها.</p>';
    }
    exit;
}

// 2. جلب المنتجات التي تنتمي للأنواع التي اخترناها فقط
$typesList = "'" . implode("','", $types) . "'";
$sql = "SELECT * FROM produit WHERE type IN ($typesList) ORDER BY type";
$result = mysqli_query($con, $sql);

$groups = [];
while ($row = mysqli_fetch_assoc($result)) {
    $groups[$row['type']][] = $row;
}

// 3. عرض المخرجات (نفس التصميم السابق)
foreach ($groups as $type => $products) {
    $sliderId = "slider_" . md5($type);
// ... داخل حلقة الـ foreach الموحدة في ملف fetch_products.php ...

echo '
<div class="mb-16 relative group">
    <h2 class="text-3xl font-[\'Aref_Ruqaa\'] text-[#d4af37] mb-6 border-r-4 border-[#d4af37] pr-4">' . $type . '</h2>
    
    <div class="relative overflow-hidden">
        <button onclick="scrollSlider(\'' . $sliderId . '\', \'left\')" 
            class="absolute left-2 top-1/2 -translate-y-1/2 z-10 bg-black/70 text-[#d4af37] w-10 h-10 rounded-full border border-yellow-900/30 
            opacity-100 md:opacity-0 md:group-hover:opacity-100 transition-opacity flex items-center justify-center">
            <i class="fas fa-chevron-left"></i>
        </button>

        <button onclick="scrollSlider(\'' . $sliderId . '\', \'right\')" 
            class="absolute right-2 top-1/2 -translate-y-1/2 z-10 bg-black/70 text-[#d4af37] w-10 h-10 rounded-full border border-yellow-900/30 
            opacity-100 md:opacity-0 md:group-hover:opacity-100 transition-opacity flex items-center justify-center">
            <i class="fas fa-chevron-right"></i>
        </button>

        <div id="' . $sliderId . '" class="flex overflow-x-auto gap-6 no-scrollbar py-4 px-2 scroll-smooth">
';

// ... تكملة كود المنتجات ...
    foreach ($products as $p) {
        echo '
        <div class="min-w-[280px] max-w-[280px] product-card rounded-xl overflow-hidden flex flex-col">
            <div class="h-60 overflow-hidden">
                <img src="' . $p['Image_Path'] . '" class="w-full h-full object-cover">
            </div>
            <div class="p-5 text-right flex-grow flex flex-col justify-between">
                <div>
                    <h3 class="text-xl font-bold text-white mb-2">' . $p['Nom_Produit'] . '</h3>
                    <p class="text-gray-400 text-sm mb-4">' . $p['Description'] . '</p>
                </div>
                <div class="flex items-center justify-between mt-auto">
                    <span class="text-[#d4af37] text-2xl font-bold">' . $p['Prix'] . ' <small class="text-xs">د.ج</small></span>
                    <form class="ajax-cart-form">
                        <input type="hidden" name="product_id" value="' . $p['id_produit'] . '">
                        <button type="submit" class="bg-[#d4af37] text-black w-10 h-10 rounded-full hover:bg-yellow-500 transition-transform active:scale-90">
                            <i class="fas fa-shopping-cart"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>';
    }
    echo '</div></div></div>';
}

// 4. إضافة زر "عرض المزيد" في نهاية الاستجابة إذا كان هناك احتمالية لوجود المزيد
if (count($types) == $limit) {
    echo '
    <div id="loadMoreContainer" class="text-center mt-10 mb-20">
        <button id="loadMoreBtn" class="px-10 py-3 border border-[#d4af37] text-[#d4af37] rounded-full hover:bg-[#d4af37] hover:text-black transition-all font-bold">
            عرض المزيد من الأنواع
        </button>
    </div>';
}
?>