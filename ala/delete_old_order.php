<?php
// منع ظهور أي تحذيرات قد تفسد الرد
error_reporting(0);
ini_set('display_errors', 0);

require("common.php");

// التأكد من أن الرد نصي فقط
header('Content-Type: text/plain');

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['id'])) {
    $id = (int)$_POST['id'];
    
    // تنفيذ الحذف
    $query = "DELETE FROM old_orders WHERE id_old_order = $id";
    
    if (mysqli_query($con, $query)) {
        // مسح أي مخرجات سابقة (مثل مسافات من ملف common) وطباعة الكلمة المطلوبة
        ob_clean();
        echo "success";
    } else {
        echo "error_db";
    }
} else {
    echo "invalid_request";
}
exit();