<?php
session_start();
include 'db_config.php';

// 1. حماية الصفحة (للمعلمين فقط)
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'teacher') {
    header("Location: login.php"); exit();
}

// 2. منطق الحذف
if (isset($_GET['delete_id'])) {
    $id_to_delete = mysqli_real_escape_string($conn, $_GET['delete_id']);
    
    // مسح ملف الصورة من المجلد أولاً
    $img_res = $conn->query("SELECT photo_path FROM students WHERE id = '$id_to_delete'");
    $img_row = $img_res->fetch_assoc();
    if ($img_row && $img_row['photo_path'] != 'uploads/default.png' && file_exists($img_row['photo_path'])) {
        unlink($img_row['photo_path']);
    }

    $conn->query("DELETE FROM students WHERE id = '$id_to_delete'");
    header("Location: all_students.php?msg=deleted");
    exit();
}

// 3. الفلترة والبحث
$filters = [];
if (!empty($_GET['major'])) $filters[] = "major = '" . mysqli_real_escape_string($conn, $_GET['major']) . "'";
if (!empty($_GET['year'])) $filters[] = "year = '" . mysqli_real_escape_string($conn, $_GET['year']) . "'";

$sql = "SELECT * FROM students";
if (count($filters) > 0) { $sql .= " WHERE " . implode(" AND ", $filters); }
$sql .= " ORDER BY name ASC";
$result = $conn->query($sql);

$majors = ["تقانة معلومات", "طب", "تمريض", "مختبرات", "أسنان", "إدارة أعمال", "علاج طبيعي", "مساعد أسنان", "مساعد طبيب"];
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>سجل الطلاب العام | نظام ابن الطيب</title>
    <style>
        :root { --primary: #004a99; --danger: #dc3545; --success: #28a745; --dark: #343a40; }
        body { font-family: 'Segoe UI', Tahoma, sans-serif; background: #f4f7f6; margin: 0; padding: 20px; }
        .container { max-width: 1200px; margin: auto; background: white; padding: 25px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        
        .header-nav { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; padding-bottom: 15px; border-bottom: 2px solid #eee; }
        .btn-home { background: var(--dark); color: white; text-decoration: none; padding: 10px 20px; border-radius: 8px; font-weight: bold; }
        
        .filter-section { background: #f8f9fa; padding: 15px; border-radius: 10px; margin-bottom: 20px; display: flex; gap: 10px; align-items: flex-end; flex-wrap: wrap; }
        select, button { padding: 10px; border-radius: 5px; border: 1px solid #ddd; }
        .btn-filter { background: var(--primary); color: white; border: none; cursor: pointer; font-weight: bold; }

        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { background: var(--primary); color: white; padding: 15px; text-align: right; }
        td { padding: 12px; border-bottom: 1px solid #eee; }
        .st-img { width: 45px; height: 45px; border-radius: 50%; object-fit: cover; border: 1px solid #ddd; }
        
        .status-badge { padding: 5px 10px; border-radius: 15px; font-size: 12px; font-weight: bold; }
        .present { background: #d4edda; color: #155724; }
        .absent { background: #f8d7da; color: #721c24; }

        .actions a { text-decoration: none; font-weight: bold; margin-left: 10px; padding: 5px 10px; border-radius: 5px; font-size: 13px; }
        .view-link { color: var(--primary); border: 1px solid var(--primary); }
        .delete-link { color: var(--danger); border: 1px solid var(--danger); }
        .delete-link:hover { background: var(--danger); color: white; }
    </style>
</head>
<body>

<div class="container">
    <div class="header-nav">
        <h2 style="margin:0; color: var(--primary);">👥 سجل الطلاب الشامل</h2>
        <a href="index.php" class="btn-home">🏠 الرئيسية</a>
    </div>

    <?php if(isset($_GET['msg']) && $_GET['msg'] == 'deleted'): ?>
        <p style="color: green; background: #e8f5e9; padding: 10px; border-radius: 5px;">تم حذف بيانات الطالب بنجاح ✅</p>
    <?php endif; ?>

    <form class="filter-section" method="GET">
        <div>
            <label style="display:block; font-size: 12px;">التخصص:</label>
            <select name="major">
                <option value="">كل التخصصات</option>
                <?php foreach($majors as $m): ?>
                    <option value="<?php echo $m; ?>" <?php if(@$_GET['major'] == $m) echo 'selected'; ?>><?php echo $m; ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <label style="display:block; font-size: 12px;">السنة:</label>
            <select name="year">
                <option value="">كل السنوات</option>
                <option value="1">الأولى</option><option value="2">الثانية</option><option value="3">الثالثة</option><option value="4">الرابعة</option>
            </select>
        </div>
        <button type="submit" class="btn-filter">تطبيق 🔍</button>
        <a href="all_students.php" style="color: #666; font-size: 12px;">إلغاء</a>
    </form>

    <table>
        <thead>
            <tr>
                <th>الصورة</th>
                <th>الاسم</th>
                <th>التخصص</th>
                <th>المستوى</th>
                <th>حالة الحضور</th>
                <th>الإجراءات</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><img src="<?php echo $row['photo_path'] ?: 'uploads/default.png'; ?>" class="st-img"></td>
                <td>
                    <b><?php echo $row['name']; ?></b><br>
                    <small style="color:#777;"><?php echo $row['academic_id']; ?></small>
                </td>
                <td><?php echo $row['major'] ?: '---'; ?></td>
                <td>سنة <?php echo $row['year'] ?: '-'; ?></td>
                <td>
                    <span class="status-badge <?php echo ($row['status'] == 'حاضر') ? 'present' : 'absent'; ?>">
                        <?php echo $row['status'] ?: 'غير محدد'; ?>
                    </span>
                </td>
                <td class="actions">
                    <a href="student_profile.php?id=<?php echo $row['id']; ?>" class="view-link">👁️ عرض</a>
                    <a href="all_students.php?delete_id=<?php echo $row['id']; ?>" 
                       class="delete-link" 
                       onclick="return confirm('هل أنت متأكد من حذف هذا الطالب نهائياً؟');">🗑️ حذف</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

</body>
</html>