<?php 
include 'db_config.php'; 

// تحديد نوع الفلتر من الرابط
$filter = isset($_GET['filter']) ? $_GET['filter'] : 'all';

if ($filter == 'present') {
    $title = "قائمة الطلاب الحاضرين اليوم";
    $sql = "SELECT * FROM students WHERE status='حاضر'";
} else {
    $title = "سجل جميع الطلاب";
    $sql = "SELECT * FROM students";
}

$res = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title><?php echo $title; ?></title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #f4f7f6; display: flex; justify-content: center; padding-top: 50px; }
        .report-container { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); width: 80%; max-width: 900px; text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; border: 1px solid #ddd; }
        th { background-color: #007bff; color: white; }
        .status-present { color: green; font-weight: bold; }
        .status-absent { color: red; font-weight: bold; }
        .back-link { display: inline-block; margin-top: 20px; padding: 10px 20px; background: #6c757d; color: white; text-decoration: none; border-radius: 5px; }
    </style>
</head>
<body>
    <div class="report-container">
        <h2><?php echo $title; ?></h2>
        <table>
            <thead>
                <tr>
                    <th>الرقم الأكاديمي</th>
                    <th>الاسم</th>
                    <th>الحالة</th>
                    <th>وقت الحضور</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $res->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['academic_id']; ?></td>
                    <td><?php echo $row['name']; ?></td>
                    <td class="<?php echo ($row['status'] == 'حاضر') ? 'status-present' : 'status-absent'; ?>">
                        <?php echo $row['status']; ?>
                    </td>
                    <td><?php echo $row['attendance_time'] ?? '--:--'; ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        <a href="index.php" class="back-link">العودة للرئيسية</a>
    </div>
</body>
</html>