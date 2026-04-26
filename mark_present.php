<?php
include 'db_config.php';

if (isset($_GET['id'])) {
    $student_id = $_GET['id'];
    $current_time = date('H:i:s'); // تسجيل وقت التحضير اليدوي

    // تحديث حالة الطالب بدلاً من حذفه
    $stmt = $conn->prepare("UPDATE students SET status = 'حاضر', attendance_time = ? WHERE academic_id = ?");
    $stmt->bind_param("ss", $current_time, $student_id);

    if ($stmt->execute()) {
        // العودة لصفحة الغياب (سيختفي الطالب منها لأنه لم يعد غائباً)
        header("Location: absent_report.php");
        exit();
    } else {
        echo "خطأ في التحديث: " . $conn->error;
    }
}
?>
