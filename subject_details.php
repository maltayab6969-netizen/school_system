<?php 
include 'db_config.php'; 

$subject_id = isset($_GET['id']) ? mysqli_real_escape_string($conn, $_GET['id']) : '';

// تعريف المتغيرات لتجنب أخطاء Undefined variable
$subject_name = "مادة غير معروفة";
$result = null;

if($subject_id) {
    // جلب اسم المادة
    $sub_res = $conn->query("SELECT subject_name FROM subjects WHERE id = '$subject_id'");
    if($s_row = $sub_res->fetch_assoc()) { $subject_name = $s_row['subject_name']; }

    // جلب الطلاب المسجلين في هذه المادة
    $result = $conn->query("SELECT s.name, s.academic_id, s.status 
                            FROM student_subjects ss 
                            JOIN students s ON ss.student_id = s.id 
                            WHERE ss.subject_id = '$subject_id'");
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>طلاب مادة: <?php echo $subject_name; ?></title>
    <style>
        body { font-family: sans-serif; background: #f0f2f5; padding: 20px; }
        .container { background: white; padding: 20px; border-radius: 10px; max-width: 800px; margin: auto; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: center; }
        th { background: #004a99; color: white; }
    </style>
</head>
<body>
    <div class="container">
        <h2>قائمة الطلاب المسجلين في مادة: <?php echo $subject_name; ?></h2>
        <table>
            <thead>
                <tr>
                    <th>الرقم الأكاديمي</th>
                    <th>اسم الطالب</th>
                    <th>الحالة اليومية</th>
                </tr>
            </thead>
            <tbody>
                <?php if($result && $result->num_rows > 0): ?>
                    <?php while($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $row['academic_id']; ?></td>
                            <td><?php echo $row['name']; ?></td>
                            <td><?php echo $row['status']; ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="3">لا يوجد طلاب مسجلين في هذه المادة.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
        <br>
        <a href="index.php">🏠 العودة للرئيسية</a>
    </div>
</body>
</html>