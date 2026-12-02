<?php
require_once("common.php");

if (!isset($_SESSION['email'])) {
    header('location: index.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_SESSION['email'];
    $old_pass = mysqli_real_escape_string($con, $_POST['old-password']);
    $new_pass = mysqli_real_escape_string($con, $_POST['password']);
    $confirm_pass = mysqli_real_escape_string($con, $_POST['password1']);

    if ($new_pass != $confirm_pass) {
        header('location: settings.php?error=كلمتا السر غير متطابقتين');
        exit();
    }

    // جلب كلمة السر المشفرة من الجدول utilisateur
    $query = "SELECT Password_Hash FROM utilisateur WHERE Email = ?";
    $stmt = mysqli_prepare($con, $query);
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);

    if ($user && password_verify($old_pass, $user['Password_Hash'])) {
        $new_hashed = password_hash($new_pass, PASSWORD_DEFAULT);
        $update = "UPDATE utilisateur SET Password_Hash = ? WHERE Email = ?";
        $up_stmt = mysqli_prepare($con, $update);
        mysqli_stmt_bind_param($up_stmt, "ss", $new_hashed, $email);
        
        if (mysqli_stmt_execute($up_stmt)) {
            // توجيه مع بارامتر النجاح m=success لتفعيل SweetAlert
            header('location: settings.php?m=success');
        } else {
            header('location: settings.php?error=فشل التحديث');
        }
    } else {
        header('location: settings.php?error=كلمة المرور القديمة خاطئة');
    }
}
?>