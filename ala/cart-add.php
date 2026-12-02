<?php
require("common.php");

// 1. التحقق من تسجيل الدخول
if (!isset($_SESSION['client_id'])) {
    http_response_code(401);
    exit("Unauthorized");
}

$client_id = $_SESSION['client_id'];
$product_id = $_POST['product_id'] ?? null;
$quantity = 1;

if (!$product_id) {
    http_response_code(400);
    exit("Invalid Product");
}

// 2. التحقق من السلة أو إنشاء واحدة
$panier_query = "SELECT id_panier FROM panier WHERE id_client = ? ORDER BY Date_Creation DESC LIMIT 1";
$stmt = mysqli_prepare($con, $panier_query);
mysqli_stmt_bind_param($stmt, "i", $client_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$panier_row = mysqli_fetch_assoc($result);

$panier_id = $panier_row['id_panier'] ?? null;

if (!$panier_id) {
    $insert_panier = mysqli_prepare($con, "INSERT INTO panier (Date_Creation, id_client) VALUES (NOW(), ?)");
    mysqli_stmt_bind_param($insert_panier, "i", $client_id);
    mysqli_stmt_execute($insert_panier);
    $panier_id = mysqli_insert_id($con);
}

// 3. إضافة المنتج أو تحديث الكمية
$check_ligne = mysqli_prepare($con, "SELECT Quantite FROM ligne_panier WHERE id_panier = ? AND id_produit = ?");
mysqli_stmt_bind_param($check_ligne, "ii", $panier_id, $product_id);
mysqli_stmt_execute($check_ligne);
$res_check = mysqli_stmt_get_result($check_ligne);

if (mysqli_num_rows($res_check) > 0) {
    $update = mysqli_prepare($con, "UPDATE ligne_panier SET Quantite = Quantite + ? WHERE id_panier = ? AND id_produit = ?");
    mysqli_stmt_bind_param($update, "iii", $quantity, $panier_id, $product_id);
    mysqli_stmt_execute($update);
} else {
    $insert = mysqli_prepare($con, "INSERT INTO ligne_panier (id_panier, id_produit, Quantite) VALUES (?, ?, ?)");
    mysqli_stmt_bind_param($insert, "iii", $panier_id, $product_id, $quantity);
    mysqli_stmt_execute($insert);
}

echo "success"; // رد لـ AJAX