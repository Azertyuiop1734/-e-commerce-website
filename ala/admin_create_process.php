<?php
session_start();
require("common.php"); // الاتصال بقاعدة البيانات

$nom       = trim($_POST['nom']);
$prenom    = trim($_POST['prenom']);
$email     = trim($_POST['email']);
$password  = trim($_POST['password']);
$telephone = trim($_POST['telephone']);

// 1️⃣ تشفير كلمة السر (صحيح 100%)
$hash = password_hash($password, PASSWORD_DEFAULT);

// 2️⃣ إدخال المستخدم
$stmt = mysqli_prepare($con, "
    INSERT INTO utilisateur (Nom_User, Prenom_User, Email, Password_Hash, Telephone)
    VALUES (?, ?, ?, ?, ?)
");

mysqli_stmt_bind_param($stmt, "sssss",
    $nom,
    $prenom,
    $email,
    $hash,
    $telephone
);

mysqli_stmt_execute($stmt);

// الحصول على id_user الجديد
$id_user = mysqli_insert_id($con);
mysqli_stmt_close($stmt);

// 3️⃣ ربطه كـ Admin
$stmt2 = mysqli_prepare($con, "
    INSERT INTO admin (Nom_Admin, Prenom_Admin, Telephone_Admin, id_user)
    VALUES (?, ?, ?, ?)
");

mysqli_stmt_bind_param($stmt2, "sssi",
    $nom,
    $prenom,
    $telephone,
    $id_user
);

mysqli_stmt_execute($stmt2);
mysqli_stmt_close($stmt2);

// 4️⃣ رسالة نجاح
echo "<h2>✅ تم إنشاء حساب Admin بنجاح</h2>";
echo "<a href='login.php'>الذهاب إلى تسجيل الدخول</a>";