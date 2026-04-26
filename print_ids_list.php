<?php
include 'db_config.php';

// جلب جميع الطلاب المسجلين في النظام
$query = "SELECT id, name, academic_id, photo_path FROM students ORDER BY name ASC";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إدارة طباعة الهويات - مدرسة دكتور محمد العالمية</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Tajawal:wght@400;700&display=swap');
        body { font-family: 'Tajawal', sans-serif; background-color: #f4f7f6; margin: 0; padding: 20px; }
        .container { max-width: 900px; margin: auto; background: white; padding: 30px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        h1 { color: #004a99; text-align: center; border-bottom: 2px solid #004a99; padding-bottom: 10px; }
        
        .student-table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        .student-table th { background: #004a99; color: white; padding: 12px; text-align: right; }
        .student-table td { padding: 12px; border-bottom: 1px solid #eee; }
        
        .btn-print {
            background: #28a745;
            color: white;
            padding: 8px 15px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: 0.3s;
        }
        .btn-print:hover { background: #218838; transform: scale(1.05); }
        
        .student-img { width: 50px; height: 50px; border-radius: 50%; border: 2px solid #004a99; object-fit: cover; }
        .back-link { display: inline-block; margin-bottom: 20px; color: #666; text-decoration: none; font-size: 14px; }
        .back-link:hover { color: #004a99; }
        .btn-home {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 20px;
    background-color: #ffffff;
    color: #004a99;
    text-decoration: none;
    font-weight: bold;
    border: 2px solid #004a99;
    border-radius: 12px;
    transition: all 0.3s ease;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
}

.btn-home:hover {
    background-color: #004a99;
    color: #ffffff;
    transform: translateY(-2px);
    box-shadow: 0 6px 12px rgba(0, 74, 153, 0.2);
}

    </style>
</head>
<body>

<div class="container">
    <a href="index.php" class="btn-home">🏠 الرئيسية</a>
    <h1>🪪 بوابة طباعة هويات الطلاب</h1>
    
    <table class="student-table">
        <thead>
            <tr>
                <th>الصورة</th>
                <th>اسم الطالب</th>
                <th>الرقم الأكاديمي</th>
                <th>الإجراء</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><img src="<?php echo $row['photo_path']; ?>" class="student-img"></td>
                    <td><strong><?php echo $row['name']; ?></strong></td>
                    <td><?php echo $row['academic_id']; ?></td>
                    <td>
                        <a href="generate_id.php?id=<?php echo $row['id']; ?>" target="_blank" class="btn-print">
                            🖨️ طباعة الكرت
                        </a>
                    </td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4" style="text-align: center; padding: 30px; color: #999;">لا يوجد طلاب مسجلين في قاعدة البيانات حالياً.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

</body>
</html>
