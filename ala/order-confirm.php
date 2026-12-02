<?php
require("common.php");

// إصلاح الخطأ النحوي في if statement
if (!isset($_SESSION['client_id']) || $_SERVER['REQUEST_METHOD'] != 'POST') {
    header('location: login.php');
    exit();
}

$client_id = $_SESSION['client_id'];
$panier_id = $_POST['panier_id'] ?? null;
$total_amount = $_POST['total_amount'] ?? 0;

// إصلاح الخطأ النحوي في if statement
if (!$panier_id || $total_amount <= 0) {
    header('location: cart.php?m=' . urlencode('Cart is empty or invalid data.'));
    exit();
}

// ----------------------------------------------------
// تنفيذ المعاملة (Transaction) لضمان نجاح كل الخطوات أو فشلها معًا
// ----------------------------------------------------
mysqli_begin_transaction($con);

try {
    // 1. إنشاء الطلبية الجديدة في جدول 'commande'
    $status = 'Pending Payment'; // حالة مبدئية
    $insert_commande_query = "INSERT INTO commande (Date_Commande, Statut, id_client) VALUES (NOW(), ?, ?)";
    $stmt_comm = mysqli_prepare($con, $insert_commande_query);
    mysqli_stmt_bind_param($stmt_comm, "si", $status, $client_id);
    mysqli_stmt_execute($stmt_comm);
    $commande_id = mysqli_insert_id($con);
    mysqli_stmt_close($stmt_comm);

    // 2. نسخ المنتجات من 'ligne_panier' إلى 'ligne_commande'
    $copy_query = "
        INSERT INTO ligne_commande (id_commande, id_produit, Quantite, Prix_Unite)
        SELECT 
            ?, 
            lp.id_produit, 
            lp.Quantite, 
            p.Prix 
        FROM ligne_panier lp
        JOIN produit p ON lp.id_produit = p.id_produit
        WHERE lp.id_panier = ?
    ";
    
    $stmt_copy = mysqli_prepare($con, $copy_query);
    mysqli_stmt_bind_param($stmt_copy, "ii", $commande_id, $panier_id);
    mysqli_stmt_execute($stmt_copy);
    mysqli_stmt_close($stmt_copy);

    // ----------------------------------------------------
    // 3. خصم كمية المنتجات من المخزون في جدول 'produit'
    // ----------------------------------------------------
    
    // أ. جلب قائمة المنتجات والكميات من السلة
    $get_items_query = "SELECT id_produit, Quantite FROM ligne_panier WHERE id_panier = ?";
    $stmt_items = mysqli_prepare($con, $get_items_query);
    mysqli_stmt_bind_param($stmt_items, "i", $panier_id);
    mysqli_stmt_execute($stmt_items);
    $items_result = mysqli_stmt_get_result($stmt_items);
    mysqli_stmt_close($stmt_items);

    // ب. تحديث المخزون لكل منتج
    while ($item = mysqli_fetch_assoc($items_result)) {
        $product_id = $item['id_produit'];
        $quantity_to_deduct = $item['Quantite'];

        // خصم الكمية من Quantite_Stock
        $update_stock_query = "UPDATE produit SET Quantite_Stock = Quantite_Stock - ? WHERE id_produit = ?";
        $stmt_stock = mysqli_prepare($con, $update_stock_query);
        mysqli_stmt_bind_param($stmt_stock, "ii", $quantity_to_deduct, $product_id);
        
        if (!mysqli_stmt_execute($stmt_stock)) {
             // في حالة فشل التحديث (قد يحدث إذا كان المخزون أقل من الكمية المطلوبة، حسب إعدادات DB)
             throw new Exception("Stock update failed for product ID: {$product_id}");
        }
        mysqli_stmt_close($stmt_stock);
    }
    
    // ----------------------------------------------------
    // 4. مسح محتويات السلة بعد التحويل
    // ----------------------------------------------------
    $delete_panier_items_query = "DELETE FROM ligne_panier WHERE id_panier = ?";
    $stmt_delete = mysqli_prepare($con, $delete_panier_items_query);
    mysqli_stmt_bind_param($stmt_delete, "i", $panier_id);
    mysqli_stmt_execute($stmt_delete);
    mysqli_stmt_close($stmt_delete);
    
    // 5. تأكيد المعاملة (إذا نجحت جميع الخطوات)
    mysqli_commit($con);

    // التوجيه إلى صفحة الدفع أو صفحة تأكيد الطلب
    header('location: success.php?order_id=' . $commande_id . '&amount=' . $total_amount);
    exit();

} catch (Exception $e) {
    // التراجع عن المعاملة في حال حدوث أي خطأ في أي خطوة سابقة (بما في ذلك تحديث المخزون)
    mysqli_rollback($con);
    error_log("Order confirmation failed: " . $e->getMessage()); 
    header('location: cart.php?m=' . urlencode('Error processing order: ' . $e->getMessage()));
    exit();
}
?>