<?php
// ابدأ التخزين المؤقت لمنع أي مسافات فارغة من الظهور
ob_start();
require("common.php");

// التأكد من أن الرد سيكون نصاً بسيطاً
header('Content-Type: text/plain');

if (isset($_GET['id'])) {
    $id_commande = (int)$_GET['id'];
    
    // بدء المعاملة
    mysqli_begin_transaction($con);
    
    try {
        // 1. جلب بيانات الطلبية
        $query_info = "SELECT id_client, Date_Commande FROM commande WHERE id_commande = $id_commande";
        $res_info = mysqli_query($con, $query_info);
        $order_data = mysqli_fetch_assoc($res_info);

        if (!$order_data) {
            throw new Exception("الطلبية غير موجودة في قاعدة البيانات.");
        }

        $id_client = $order_data['id_client'];
        $order_date = $order_data['Date_Commande'];

        // 2. حساب السعر الإجمالي
        $query_total = "SELECT SUM(Quantite * Prix_Unite) as total FROM ligne_commande WHERE id_commande = $id_commande";
        $res_total = mysqli_query($con, $query_total);
        $total_price = mysqli_fetch_assoc($res_total)['total'] ?? 0;

        // 3. الأرشفة
        $query_archive = "INSERT INTO old_orders (id_client, total_price, order_date) VALUES (?, ?, ?)";
        $stmt = mysqli_prepare($con, $query_archive);
        mysqli_stmt_bind_param($stmt, "ids", $id_client, $total_price, $order_date);
        mysqli_stmt_execute($stmt);

        // 4. الحذف (الترتيب مهم جداً بسبب القيود)
        mysqli_query($con, "DELETE FROM ligne_commande WHERE id_commande = $id_commande");
        mysqli_query($con, "DELETE FROM commande WHERE id_commande = $id_commande");

        mysqli_commit($con);
        
        // مسح أي مخرجات سابقة وطباعة success فقط
        ob_clean();
        echo "success";
        
    } catch (Exception $e) {
        mysqli_rollback($con);
        ob_clean();
        echo "Error: " . $e->getMessage();
    }
} else {
    echo "ID missing";
}
exit();