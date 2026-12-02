<?php
// بدء التخزين المؤقت للمخرجات لمسح أي أخطاء محتملة
ob_start();

require("common.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // تنظيف البيانات المستلمة
    $id_produit = (int)$_POST['id_produit'];
    $prix_unite = (float)$_POST['prix_unite'];
    $phone = mysqli_real_escape_string($con, $_POST['phone']);
    $full_name = mysqli_real_escape_string($con, $_POST['full_name']);
    $email = !empty($_POST['email']) ? mysqli_real_escape_string($con, $_POST['email']) : "user_" . time() . "@example.com";
    $wilaya = mysqli_real_escape_string($con, $_POST['wilaya']);

    // توليد كلمة سر عشوائية
    $password_plain = substr(str_shuffle("0123456789abcdefghijklmnopqrstuvwxyz"), 0, 8);
    $password_hash = password_hash($password_plain, PASSWORD_DEFAULT);

    mysqli_begin_transaction($con);

    try {
        // 1. إضافة المستخدم لجدول utilisateur
        $q1 = "INSERT INTO utilisateur (Nom_User, Prenom_User, Email, Password_Hash, Telephone) VALUES (?, ?, ?, ?, ?)";
        $st1 = mysqli_prepare($con, $q1);
        mysqli_stmt_bind_param($st1, "sssss", $full_name, $full_name, $email, $password_hash, $phone);
        mysqli_stmt_execute($st1);
        $id_user = mysqli_insert_id($con);

        // 2. إضافة الزبون لجدول client
        $q2 = "INSERT INTO client (Nom_Client, Prenom_Client, Email_Client, Telephone_Client, Adresse_Livraison, id_user) VALUES (?, ?, ?, ?, ?, ?)";
        $st2 = mysqli_prepare($con, $q2);
        mysqli_stmt_bind_param($st2, "sssssi", $full_name, $full_name, $email, $phone, $wilaya, $id_user);
        mysqli_stmt_execute($st2);
        $id_client = mysqli_insert_id($con);

        // 3. إنشاء الطلب في جدول commande
        $date_now = date('Y-m-d H:i:s');
        $q3 = "INSERT INTO commande (Date_Commande, Statut, id_client) VALUES (?, 'Processing', ?)";
        $st3 = mysqli_prepare($con, $q3);
        mysqli_stmt_bind_param($st3, "si", $date_now, $id_client);
        mysqli_stmt_execute($st3);
        $id_commande = mysqli_insert_id($con);

        // 4. إضافة تفاصيل الطلب لجدول ligne_commande
        $q4 = "INSERT INTO ligne_commande (id_commande, id_produit, Quantite, Prix_Unite) VALUES (?, ?, 1, ?)";
        $st4 = mysqli_prepare($con, $q4);
        mysqli_stmt_bind_param($st4, "iid", $id_commande, $id_produit, $prix_unite);
        mysqli_stmt_execute($st4);

        mysqli_commit($con);
        
        // مسح كل المخرجات السابقة وإرسال الكلمة المفتاحية فقط
        ob_clean();
        echo "success";
        exit();

    } catch (Exception $e) {
        mysqli_rollback($con);
        ob_clean();
        echo "خطأ: " . $e->getMessage();
        exit();
    }
}
?>