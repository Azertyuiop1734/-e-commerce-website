<?php
session_start();
// يمكنك لاحقًا وضع شرط: فقط Admin يدخل لهذه الصفحة
?>
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>إنشاء حساب Admin</title>
    <style>
        body { font-family: Arial; background: #f4f4f4; }
        .box {
            width: 400px;
            margin: 80px auto;
            background: #fff;
            padding: 20px;
            border-radius: 6px;
        }
        input, button {
            width: 100%;
            padding: 10px;
            margin-top: 10px;
        }
        button {
            background: #000;
            color: #fff;
            border: none;
            cursor: pointer;
        }
    </style>
</head>
<body>

<div class="box">
    <h2>إنشاء حساب Admin</h2>

    <form method="POST" action="admin_create_process.php">
        <input type="text" name="nom" placeholder="الاسم" required>
        <input type="text" name="prenom" placeholder="اللقب" required>
        <input type="email" name="email" placeholder="الإيميل" required>
        <input type="password" name="password" placeholder="كلمة السر" required>
        <input type="text" name="telephone" placeholder="الهاتف">
        <button type="submit">إنشاء الحساب</button>
    </form>
</div>

</body>
</html>