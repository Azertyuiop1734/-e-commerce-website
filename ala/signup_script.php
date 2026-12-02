<?php

require("common.php");

// ----------------------------------------------------
// 1. التحقق من إرسال البيانات (لحل تحذيرات Undefined Array Key)
// ----------------------------------------------------
if ($_SERVER["REQUEST_METHOD"] != "POST" || !isset($_POST['email']) || !isset($_POST['password'])) {
    // إذا لم يتم إرسال النموذج بطريقة POST أو كانت الحقول الأساسية مفقودة
    header('location: signup.php');
    exit();
}

// 2. جمع البيانات الجديدة
$first_name = $_POST['first_name'];
$last_name = $_POST['last_name'];
$email = $_POST['email']; 
$password = $_POST['password'];

$contact = $_POST['contact'];
$city = $_POST['city'];

// تأمين ضد الحقول الفارغة أو غير الموجودة
$address_livraison = (isset($_POST['address_livraison']) ? $_POST['address_livraison'] : '') . ', ' . $city;
$address_facturation = (isset($_POST['address_facturation']) ? $_POST['address_facturation'] : '') . ', ' . $city;

// تشفير كلمة المرور
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// 3. التحقق من صحة البيانات (تبقى كما هي)
$regex_email = "/^[_a-z0-9-]+(\.[_a-z0-9-]+)*@[a-z0-9-]+(\.[a-z0-9-]+)*(\.[a-z]{2,3})$/";
$regex_num = "/^[0-9]{10}$/";

// 4. التحقق من وجود البريد الإلكتروني مسبقاً في جدول 'utilisateur'
$check_query = "SELECT id_user FROM utilisateur WHERE Email = ?";
$stmt = mysqli_prepare($con, $check_query);
mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$num = mysqli_num_rows($result);
mysqli_stmt_close($stmt);

if ($num != 0) {
    // البريد الإلكتروني موجود بالفعل
    $m = "<span style='color:red;'>Email Already Exists</span>";
    header('location: signup.php?m1=' . urlencode($m));
    exit();
} else if (!preg_match($regex_email, $email)) {
    // البريد الإلكتروني غير صالح
    $m = "<span style='color:red;'>Not a valid Email Id</span>";
    header('location: signup.php?m1=' . urlencode($m));
    exit();
} else if (!preg_match($regex_num, $contact)) {
    // رقم الهاتف غير صالح
    $m = "<span style='color:red;'>Not a valid phone number</span>";
    header('location: signup.php?m2=' . urlencode($m));
    exit();
} else {
    // 5. تنفيذ عمليتي الإدراج في جدولين باستخدام Transactions

    mysqli_begin_transaction($con);

    try {
        // 5.1. الإدراج في جدول utilisateur
        // Nom_User هو اللقب (Last Name)، Prenom_User هو الاسم الأول (First Name)
        $user_query = "INSERT INTO utilisateur (Nom_User, Prenom_User, Email, Password_Hash, Telephone) VALUES (?, ?, ?, ?, ?)";
        $stmt_user = mysqli_prepare($con, $user_query);
        mysqli_stmt_bind_param($stmt_user, "sssss", $last_name, $first_name, $email, $hashed_password, $contact);
        mysqli_stmt_execute($stmt_user);
        $user_id = mysqli_insert_id($con);
        mysqli_stmt_close($stmt_user);

        // 5.2. الإدراج في جدول client
        // Nom_Client هو اللقب، Prenom_Client هو الاسم الأول
        $client_query = "INSERT INTO client (Nom_Client, Prenom_Client, Email_Client, Telephone_Client, Adresse_Livraison, Adresse_Facturation, id_user) VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt_client = mysqli_prepare($con, $client_query);

        mysqli_stmt_bind_param($stmt_client, "ssssssi", $last_name, $first_name, $email, $contact, $address_livraison, $address_facturation, $user_id);
        mysqli_stmt_execute($stmt_client);
        $client_id = mysqli_insert_id($con);
        mysqli_stmt_close($stmt_client);

        // تأكيد المعاملة
        mysqli_commit($con);

        // 6. إنشاء الجلسات والتوجه لصفحة المنتجات
        $_SESSION['email'] = $email;
        $_SESSION['user_id'] = $user_id;
        $_SESSION['client_id'] = $client_id;
        
        header('location: products.php');

    } catch (Exception $e) {
        // التراجع عن المعاملة في حال حدوث خطأ
        mysqli_rollback($con);
        error_log("Registration failed: " . $e->getMessage()); 
        $m = "<span style='color:red;'>An error occurred during registration. Please try again.</span>";
        header('location: signup.php?m1=' . urlencode($m));
        exit();
    }
}
?>