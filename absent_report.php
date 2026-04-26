<?php 
include 'db_config.php'; 

// جلب الطلاب الغائبين لهذا اليوم
$sql = "SELECT name, academic_id, parent_phone FROM students WHERE status = 'غائب'";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تنبيهات الغياب - ابن رشد</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, sans-serif; background: #f0f2f5; padding: 20px; }
        .report-card { background: white; padding: 30px; border-radius: 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); max-width: 900px; margin: auto; }
        h2 { color: #d63031; text-align: center; margin-bottom: 30px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { background: #f8f9fa; color: #555; padding: 15px; border-bottom: 2px solid #eee; }
        td { padding: 15px; text-align: center; border-bottom: 1px solid #eee; font-size: 18px; }
        
        .whatsapp-btn {
            background: #25d366;
            color: white;
            text-decoration: none;
            padding: 8px 15px;
            border-radius: 10px;
            font-weight: bold;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: 0.3s;
        }
        .whatsapp-btn:hover { background: #128c7e; transform: scale(1.05); }
        .back-btn { display: inline-block; margin-bottom: 20px; color: #004a99; text-decoration: none; font-weight: bold; }
    </style>
</head>
<body>

<div class="report-card">
    <a href="index.php" class="back-btn">⬅️ العودة للرئيسية</a>
    <h2>📋 قائمة الطلاب الغائبين اليوم</h2>

    <table>
        <thead>
            <tr>
                <th>اسم الطالب</th>
                <th>الرقم الأكاديمي</th>
                <th>رقم ولي الأمر</th>
                <th>إجراء سريع</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): ?>
                    <?php 
                        // تحضير رسالة الواتساب
                        $phone = $row['parent_phone'];
                        $student_name = $row['name'];
                        $message = "عزيزي ولي أمر الطالب: " . $student_name . "، نحيطكم علماً بغياب ابنكم عن المدرسة اليوم " . date('Y-m-d') . ". نرجو التواصل مع الإدارة.";
                        $encoded_msg = urlencode($message);
                        $whatsapp_url = "https://wa.me/" . $phone . "?text=" . $encoded_msg;
                    ?>
                    <tr>
                        <td><strong><?php echo $student_name; ?></strong></td>
                        <td><?php echo $row['academic_id']; ?></td>
                        <td><?php echo $phone ? $phone : 'لا يوجد رقم'; ?></td>
                        <td>
                            <?php if($phone): ?>
                                <a href="<?php echo $whatsapp_url; ?>" target="_blank" class="whatsapp-btn">
                                    تنبيه واتساب 💬
                                </a>
                            <?php else: ?>
                                <span style="color: #ccc;">غير متاح</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="4">لا يوجد طلاب غائبين اليوم، عمل رائع! 🎉</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

</body>
</html>