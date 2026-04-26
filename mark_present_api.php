<?php
include 'db_config.php';

// التأكد من إرسال معرف الطالب عبر الرابط
if (isset($_GET['id'])) {
    $student_id = mysqli_real_escape_string($conn, $_GET['id']);
    
    // الحصول على الوقت الحالي بتوقيت الرياض
    date_default_timezone_set('Asia/Riyadh');
    $current_time = date('Y-m-d H:i:s');

    // استعلام تحديث الحالة إلى "حاضر" وتسجيل وقت الحضور
    // نستخدم الأسماء البرمجية للأعمدة كما ظهرت في صور قاعدة بياناتك (status, attendance_time)
    $sql = "UPDATE students 
            SET status = 'حاضر', attendance_time = '$current_time' 
            WHERE id = '$student_id'";

    if ($conn->query($sql)) {
        echo "success";
    } else {
        echo "error";
    }
} else {
    echo "no_id_provided";
}
?>