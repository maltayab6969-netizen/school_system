<?php
include 'db_config.php';
// مثال لإنشاء معلم جديد (شغل هذا الملف مرة واحدة)
$username = 'admin';
$password = password_hash('123456', PASSWORD_DEFAULT);
$role = 'teacher';

$conn->query("INSERT INTO users (username, password, role) VALUES ('$username', '$password', '$role')");
echo "تم إنشاء حساب المعلم بنجاح!";
?>
