<?php
session_start();
include 'db_config.php';

// التأكد من تسجيل الدخول
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php"); exit();
}

$id = mysqli_real_escape_string($conn, $_GET['id']);

// جلب بيانات الطالب مع معالجة خطأ الدفعة إذا لم تكن موجودة
$query = "SELECT * FROM students WHERE id = '$id'";
$result = $conn->query($query);
$student = $result->fetch_assoc();

// حل مشكلة التحذير: إذا لم يوجد مفتاح batch في المصفوفة، اجعل قيمته "غير محدد"
$batch_display = isset($student['batch']) ? $student['batch'] : "غير محدد";
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>بروفايل الطالب | <?php echo htmlspecialchars($student['name'] ?? ''); ?></title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f7f6; margin: 0; padding: 20px; }
        .profile-container { max-width: 800px; margin: auto; background: white; border-radius: 15px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        .profile-header { background: #0056b3; color: white; padding: 40px 20px; text-align: center; position: relative; }
        .profile-header img { width: 120px; height: 120px; border-radius: 50%; border: 5px solid white; object-fit: cover; }
        .student-name { margin-top: 15px; font-size: 24px; font-weight: bold; }
        .info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; padding: 30px; }
        .info-item { background: #f9f9f9; padding: 15px; border-radius: 10px; border-right: 5px solid #0056b3; }
        .info-label { color: #666; font-size: 14px; margin-bottom: 5px; }
        .info-value { font-weight: bold; color: #333; font-size: 16px; }
        .actions { padding: 20px; text-align: center; border-top: 1px solid #eee; }
        .btn { padding: 10px 25px; border-radius: 8px; text-decoration: none; font-weight: bold; margin: 5px; display: inline-block; }
        .btn-edit { background: #28a745; color: white; }
        .btn-card { background: #0056b3; color: white; }
    </style>
</head>
<body>

<div class="profile-container">
    <div class="profile-header">
        <img src="<?php echo !empty($student['photo_path']) ? $student['photo_path'] : 'default_avatar.png'; ?>" alt="صورة الطالب">
        <div class="student-name"><?php echo htmlspecialchars($student['name'] ?? 'اسم غير معروف'); ?></div>
        <div>الرقم الأكاديمي: <?php echo htmlspecialchars($student['academic_id'] ?? '---'); ?></div>
    </div>

    <div class="info-grid">
        <div class="info-item">
            <div class="info-label">التخصص</div>
            <div class="info-value"><?php echo htmlspecialchars($student['major'] ?? 'غير محدد'); ?></div>
        </div>
        <div class="info-item">
            <div class="info-label">الدفعة</div>
            <div class="info-value"><?php echo htmlspecialchars($batch_display); ?></div>
        </div>
        <div class="info-item">
            <div class="info-label">رقم ولي الأمر</div>
            <div class="info-value"><?php echo htmlspecialchars($student['parent_phone'] ?? 'غير مسجل'); ?></div>
        </div>
        <div class="info-item">
            <div class="info-label">المستوى الدراسي</div>
            <div class="info-value">سنة <?php echo htmlspecialchars($student['year'] ?? '-'); ?> (سمستر <?php echo htmlspecialchars($student['semester'] ?? '-'); ?>)</div>
        </div>
    </div>

    <div class="actions">
        <a href="edit_student.php?id=<?php echo $id; ?>" class="btn btn-edit">✏️ تعديل البيانات</a>
        <a href="generate_id.php?id=<?php echo $id; ?>" class="btn btn-card">🪪 عرض بطاقة الطالب</a>
        <a href="index.php" style="color: #666; display: block; margin-top: 15px;">العودة للوحة التحكم</a>
    </div>
</div>

</body>
</html>