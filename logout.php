<?php
// 1. بدء الجلسة للوصول إلى البيانات المخزنة
session_start();

// 2. إفراغ كافة متغيرات الجلسة (username, role, user_id)
$_SESSION = array();

// 3. تدمير الجلسة بالكامل من الخادم
session_destroy();

// 4. توجيه المستخدم تلقائياً إلى صفحة تسجيل الدخول
header("Location: login.php");
exit();
?>
