<?php
// delete_product.php
require("common.php");

if (!isset($_SESSION['user_id']) || !isset($_SESSION['admin_id'])) {
    header('location: login.php');
    exit();
}

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = mysqli_real_escape_string($con, $_GET['id']);

    // 1. حذف الارتباطات في جدول ligne_commande أولاً
    // هذا ضروري لأن id_produit مفتاح أجنبي هناك
    $delete_links = "DELETE FROM ligne_commande WHERE id_produit = '$id'";
    mysqli_query($con, $delete_links);

    // 2. حذف الارتباطات في جدول ligne_panier (إذا وُجدت)
    $delete_cart = "DELETE FROM ligne_panier WHERE id_produit = '$id'";
    mysqli_query($con, $delete_cart);

    // 3. جلب مسار الصورة لحذفها من السيرفر
    $img_query = "SELECT Image_Path FROM produit WHERE id_produit = '$id'";
    $img_res = mysqli_query($con, $img_query);
    $img_data = mysqli_fetch_assoc($img_res);

    // 4. الآن يمكن حذف المنتج من جدول produit بأمان
    $delete_product = "DELETE FROM produit WHERE id_produit = '$id'";
    
    if (mysqli_query($con, $delete_product)) {
        // حذف ملف الصورة من المجلد
        if ($img_data && !empty($img_data['Image_Path']) && file_exists($img_data['Image_Path'])) {
            @unlink($img_data['Image_Path']);
        }
        
        // إعادة التوجيه مع رسالة النجاح
        echo "<script>window.location.href='admin.php?del=success';</script>";
        exit();
    } else {
        echo "خطأ في الحذف: " . mysqli_error($con);
    }
} else {
    header('location: admin.php');
}
?>