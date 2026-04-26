<?php
// 1. الاتصال بقاعدة البيانات
$host = "localhost";
$user = "root";
$pass = "";
$db   = "school_system";

$conn = new mysqli($host, $user, $pass, $db);

// 2. استقبال البيانات من JavaScript
if (isset($_POST['subject_name'])) {
    $subject = $conn->real_escape_string($_POST['subject_name']);

    // 3. أمر الإدخال
    $sql = "INSERT INTO subjects (subject_name) VALUES ('$subject')";

    if ($conn->query($sql) === TRUE) {
        echo "✅ تم تسجيل مادة ($subject) في النظام بنجاح";
    } else {
        echo "❌ خطأ في الإدخال: " . $conn->error;
    }
}
$conn->close();
?>
