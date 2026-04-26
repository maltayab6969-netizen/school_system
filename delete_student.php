<?php
// 1. الاتصال بقاعدة البيانات
include 'db_config.php';

// 2. التحقق من وصول المعرف (ID) عن طريق الرابط
if (isset($_GET['id'])) {
    $student_id = $_GET['id'];

    // 3. تنفيذ أمر الحذف من جدول الطلاب
    $stmt = $conn->prepare("DELETE FROM students WHERE academic_id = ?");
    $stmt->bind_param("s", $student_id);

    if ($stmt->execute()) {
        // 4. النجاح: العودة تلقائياً لصفحة سجل الغياب
        // تنبيه: تأكد أن اسم ملف الغياب عندك مطابق تماماً لما هو مكتوب أدناه
        header("Location: absent_report.php");
        exit(); 
    } else {
        // في حال وجود خطأ تقني في القاعدة
        die("فشل الحذف: " . $conn->error);
    }
} else {
    // في حال تم فتح الملف مباشرة بدون الضغط على زر حذف
    die("وصول غير مصرح به: لم يتم اختيار طالب.");
}
?>
