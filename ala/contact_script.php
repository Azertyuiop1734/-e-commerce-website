<?php

require("common.php");
// التحقق من الاتصال
if (!$con) {
    die("فشل الاتصال بقاعدة البيانات: " . mysqli_connect_error());
}

// ضبط اللغة العربية لضمان عدم ظهور رموز غريبة
mysqli_set_charset($con, "utf8mb4");

// 2. استقبال البيانات من النموذج
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // تنظيف البيانات (Security Clean) لمنع SQL Injection
    $name    = mysqli_real_escape_string($con, $_POST['name']);
    $email   = mysqli_real_escape_string($con, $_POST['email']);
    $subject = mysqli_real_escape_string($con, $_POST['subject']);
    $message = mysqli_real_escape_string($con, $_POST['message']);

    // 3. استعلام الإدخال
    $query = "INSERT INTO messages (full_name, email, subject, message) 
              VALUES ('$name', '$email', '$subject', '$message')";

 if (mysqli_query($con, $query)) {
    // التوجيه مع حالة نجاح
    header("Location: contact.php?status=success");
} else {
    // التوجيه مع حالة خطأ
    header("Location: contact.php?status=error");
}
exit();
}

// إغلاق الاتصال
mysqli_close($con);
?>