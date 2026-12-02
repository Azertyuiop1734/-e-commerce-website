<?php
// منع أي مخرجات غريبة من الظهور
ob_start();

require("common.php"); 

$target_dir = "uploads/";
if (!file_exists($target_dir)) { 
    mkdir($target_dir, 0777, true); 
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("طلب غير مسموح");
}

// استلام البيانات
$nom_produit = mysqli_real_escape_string($con, $_POST['nom_produit']);
$description = mysqli_real_escape_string($con, $_POST['description']);
$type = mysqli_real_escape_string($con, $_POST['type']);
$prix = (float)$_POST['prix'];
$quantite_stock = (int)$_POST['quantite_stock'];

// معالجة الصورة
$image_file = $_FILES['product_image'];
$file_extension = strtolower(pathinfo($image_file['name'], PATHINFO_EXTENSION));
$unique_filename = uniqid('prod_', true) . '.' . $file_extension;
$target_file = $target_dir . $unique_filename;

if (move_uploaded_file($image_file["tmp_name"], $target_file)) {
    
    $insert_query = "INSERT INTO produit (Nom_Produit, Description, Prix, Quantite_Stock, Image_Path, type) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($con, $insert_query);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "ssdiss", $nom_produit, $description, $prix, $quantite_stock, $target_file, $type);
        
        if (mysqli_stmt_execute($stmt)) {
            // مسح أي تحذيرات أو مسافات وطباعة الكلمة المفتاحية فقط
            ob_clean();
            echo "success"; 
        } else {
            unlink($target_file);
            echo "فشل في حفظ البيانات بالقاعدة";
        }
        mysqli_stmt_close($stmt);
    }
} else {
    echo "فشل رفع الصورة للمجلد";
}

ob_end_flush();
?>