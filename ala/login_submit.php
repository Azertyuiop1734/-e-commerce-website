<?php
require("common.php");

$email = $_POST['email'] ?? ''; 
$password = $_POST['password'] ?? ''; 

$query = "SELECT u.id_user, u.Password_Hash, c.id_client, a.id_admin  
          FROM utilisateur u
          LEFT JOIN client c ON u.id_user = c.id_user 
          LEFT JOIN admin a ON u.id_user = a.id_user
          WHERE u.Email = ?";

$stmt = mysqli_prepare($con, $query);
mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if ($row = mysqli_fetch_assoc($result)) {
    if (password_verify($password, $row['Password_Hash'])) {
        $_SESSION['email'] = $email;
        $_SESSION['user_id'] = $row['id_user'];

        if (!empty($row['id_admin'])) {
            $_SESSION['admin_id'] = $row['id_admin'];
            header('location: admin.php?login=success'); // إضافة المتغير هنا
        } else {
            $_SESSION['client_id'] = $row['id_client'] ?? null;
            header('location: products.php?login=success'); // إضافة المتغير هنا
        }
        exit();
    }
}

// في حال الفشل
header('location: login.php?error=' . urlencode("خطأ في البيانات"));
exit();
?>