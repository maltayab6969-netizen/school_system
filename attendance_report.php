<?php
session_start();
include 'db_config.php';

// 1. حماية الصفحة: المعلم فقط من يشاهد التقارير
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'teacher') {
    header("Location: login.php");
    exit();
}

// 2. منطق الفلترة (حسب التاريخ أو الاسم)
$where_clause = "WHERE status = 'حاضر'"; // افتراضياً نعرض الحاضرين فقط
$search_date = date('Y-m-d');

if (isset($_GET['filter_date']) && !empty($_GET['filter_date'])) {
    $search_date = mysqli_real_escape_string($conn, $_GET['filter_date']);
    $where_clause .= " AND DATE(attendance_time) = '$search_date'";
}

// 3. جلب البيانات من قاعدة البيانات
$sql = "SELECT * FROM students $where_clause ORDER BY attendance_time DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تقرير الحضور - نظام ابن الطيب</title>
    <style>
        :root { --primary: #004a99; --dark: #343a40; --success: #28a745; }
        body { font-family: 'Segoe UI', Tahoma, sans-serif; background-color: #f4f7f6; margin: 0; display: flex; }
        
        /* Sidebar */
        .sidebar { width: 260px; background: var(--dark); color: white; min-height: 100vh; padding: 20px; position: sticky; top: 0; }
        .sidebar h2 { color: #ffc107; text-align: center; border-bottom: 1px solid #495057; padding-bottom: 10px; }
        .sidebar ul { list-style: none; padding: 0; }
        .sidebar ul li a { color: white; text-decoration: none; display: block; padding: 12px; border-radius: 8px; transition: 0.3s; }
        .sidebar ul li a:hover { background: #495057; }

        /* Main Content */
        .main-content { flex: 1; padding: 30px; }
        .header-box { background: white; padding: 20px; border-radius: 15px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); margin-bottom: 25px; display: flex; justify-content: space-between; align-items: center; }
        
        .filter-form { display: flex; gap: 10px; align-items: center; }
        .filter-form input { padding: 10px; border: 1px solid #ddd; border-radius: 8px; }
        .btn-filter { background: var(--primary); color: white; border: none; padding: 10px 20px; border-radius: 8px; cursor: pointer; }

        /* Table Style */
        .report-table { width: 100%; border-collapse: collapse; background: white; border-radius: 15px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        .report-table th { background: var(--primary); color: white; padding: 15px; text-align: right; }
        .report-table td { padding: 15px; border-bottom: 1px solid #eee; }
        .att-img { width: 60px; height: 60px; border-radius: 8px; object-fit: cover; border: 1px solid #ddd; cursor: pointer; transition: 0.3s; }
        .att-img:hover { transform: scale(3); position: relative; z-index: 10; }

        .no-data { text-align: center; padding: 50px; color: #888; }
        @media print { .sidebar, .filter-form, .btn-print { display: none; } .main-content { padding: 0; } }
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

    <nav class="sidebar">
        <h2>ابن الطيب</h2>
        <ul>
            <li><a href="index.php">🏠 الشاشة الرئيسة</a></li>
            <li><a href="attendance_report.php" style="background: #495057;">📋 تقارير الحضور</a></li>
            <li><a href="student_register.php">📝 تسجيل المواد</a></li>
            <li><a href="logout.php" style="color: #ffc107;">🚪 خروج</a></li>
        </ul>
    </nav>

    <main class="main-content">
        <div class="header-box">
            <h2 style="margin:0; color: var(--primary);">📋 تقرير مطابقة الحضور اليومي</h2>
            
            <form class="filter-form" method="GET">
                <label>تاريخ اليوم:</label>
                <input type="date" name="filter_date" value="<?php echo $search_date; ?>">
                <button type="submit" class="btn-filter">تصفية</button>
                <button type="button" onclick="window.print()" class="btn-filter" style="background: var(--dark);">طباعة 🖨️</button>
            </form>
        </div>

        <table class="report-table">
            <thead>
                <tr>
                    <th>الرقم الأكاديمي</th>
                    <th>اسم الطالب</th>
                    <th>وقت تسجيل الحضور</th>
                    <th>صورة المطابقة (الكاميرا)</th>
                    <th>الحالة</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result && $result->num_rows > 0): ?>
                    <?php while($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><b><?php echo $row['academic_id']; ?></b></td>
                            <td><?php echo $row['name']; ?></td>
                            <td><?php echo date('H:i A', strtotime($row['attendance_time'])); ?></td>
                            <td>
                                <?php if (!empty($row['attendance_photo']) && file_exists($row['attendance_photo'])): ?>
                                    <img src="<?php echo $row['attendance_photo']; ?>" class="att-img" title="اضغط للتكبير">
                                <?php else: ?>
                                    <small style="color:#999;">لا توجد صورة</small>
                                <?php endif; ?>
                            </td>
                            <td><span style="color: var(--success); font-weight: bold;">✅ حاضر</span></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="no-data">
                            <h3>لا توجد سجلات حضور لهذا التاريخ</h3>
                            <p>تأكد من اختيار التاريخ الصحيح أو تسجيل حضور الطلاب أولاً.</p>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
         <a href="index.php" class="btn-home">🏠 الرئيسية</a>
    </main>

</body>
</html>