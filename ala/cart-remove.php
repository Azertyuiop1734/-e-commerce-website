<?php
require("common.php");

if (!isset($_SESSION['client_id']) || $_SERVER['REQUEST_METHOD'] != 'POST') {
    header('location: login.php');
    exit();
}

$panier_id = $_POST['panier_id'] ?? null;
$product_id = $_POST['product_id'] ?? null;

if (!$panier_id || !$product_id) {
    header('location: cart.php?m=' . urlencode('Missing cart or product information.'));
    exit();
}

// استخدام Prepared Statement لحذف سطر المنتج من السلة
$delete_query = "DELETE FROM ligne_panier WHERE id_panier = ? AND id_produit = ?";
$stmt = mysqli_prepare($con, $delete_query);

if ($stmt) {
    mysqli_stmt_bind_param($stmt, "ii", $panier_id, $product_id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    
    header('location: cart.php?m=' . urlencode('Product removed successfully.'));
    exit();
} else {
    header('location: cart.php?m=' . urlencode('Database error while deleting item.'));
    exit();
}
?>