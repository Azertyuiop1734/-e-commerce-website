<?php
require("common.php");

// 1. التحقق من تسجيل الدخول ووجود البيانات
if (!isset($_SESSION['client_id']) || !isset($_GET['order_id']) || !isset($_GET['amount'])) {
    // في حالة البيانات الناقصة، التوجيه لصفحة المنتجات
    header('location: products.php'); 
    exit();
}

$client_id = $_SESSION['client_id'];
$order_id = $_GET['order_id'];
$total_amount = $_GET['amount'];

$success_message = "Your Order (ID: {$order_id}) has been successfully placed!";
$error_flag = false;

// 2. تحديث حالة الطلب في جدول 'commande'
$new_status = 'Processing'; 
// نستخدم الاستعلام الأكثر أماناً الذي لا يتطلب عمود Date_Confirmation
$update_query = "UPDATE commande SET Statut = ? WHERE id_commande = ? AND id_client = ?";

$stmt = mysqli_prepare($con, $update_query);

if ($stmt) {
    mysqli_stmt_bind_param($stmt, "sii", $new_status, $order_id, $client_id);
    if (!mysqli_stmt_execute($stmt)) {
        // إذا فشل التحديث في قاعدة البيانات
        $error_flag = true;
        $success_message = "Error updating order status in the database.";
    }
    mysqli_stmt_close($stmt);
} else {
    // إذا فشل إعداد الاستعلام
    $error_flag = true;
    $success_message = "Error preparing update query.";
}

// 3. التوجيه إلى الصفحة الرئيسية (index.php) مع بيانات النافذة المنبثقة
$redirect_url = 'index.php?modal_show=true' .
                '&status=' . ($error_flag ? 'error' : 'success') .
                '&order_id=' . urlencode($order_id) .
                '&message=' . urlencode($success_message);

header('location: ' . $redirect_url);
exit();
?>