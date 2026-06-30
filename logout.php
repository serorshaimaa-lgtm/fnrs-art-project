<?php
session_start();
session_unset(); // تمسح كل المتغيرات
session_destroy(); // تدمر الجلسة

header("Location: login.php"); // ترجعه للصفحة الرئيسية أو تسجيل الدخول
exit();
?>
