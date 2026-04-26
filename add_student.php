<?php
session_start();
include 'db_config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'teacher') {
    header("Location: index.php"); exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $acid = mysqli_real_escape_string($conn, $_POST['academic_id']);
    $major = mysqli_real_escape_string($conn, $_POST['major']);
    $year = $_POST['year'];
    $sem = $_POST['semester'];
    
    $photo = 'uploads/default.png';
    if(isset($_FILES['photo']) && $_FILES['photo']['error'] == 0){
        $target = "uploads/st_" . time() . ".jpg";
        if(move_uploaded_file($_FILES['photo']['tmp_name'], $target)) $photo = $target;
    }

    $sql = "INSERT INTO students (name, academic_id, photo_path, status, major, year, semester) VALUES ('$name', '$acid', '$photo', 'غائب', '$major', '$year', '$sem')";
    if ($conn->query($sql)) { header("Location: all_students.php"); exit(); }
}
$majors = ["تقانة معلومات", "طب", "تمريض", "مختبرات", "أسنان", "إدارة أعمال", "علاج طبيعي", "مساعد أسنان", "مساعد طبيب"];
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إضافة طالب جديد</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f0f2f5; padding: 20px; display: flex; justify-content: center; }
        .card { background: white; padding: 30px; border-radius: 15px; box-shadow: 0 10px 20px rgba(0,0,0,0.1); width: 100%; max-width: 500px; }
        input, select { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 8px; }
        .btn { width: 100%; padding: 12px; background: #28a745; color: white; border: none; border-radius: 8px; cursor: pointer; font-weight: bold; }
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
<div class="card">
    <h3>➕ تسجيل طالب جديد</h3>
    <form method="POST" enctype="multipart/form-data">
        <input type="text" name="name" placeholder="اسم الطالب الكامل" required>
        <input type="text" name="academic_id" placeholder="الرقم الأكاديمي" required>
        <select name="major" required>
            <option value="">-- اختر التخصص --</option>
            <?php foreach($majors as $m) echo "<option value='$m'>$m</option>"; ?>
        </select>
        <div style="display:flex; gap:10px;">
            <select name="year"><option value="1">سنة 1</option><option value="2">سنة 2</option><option value="3">سنة 3</option><option value="4">سنة 4</option></select>
            <select name="semester"><option value="1">سمستر 1</option><option value="2">سمستر 2</option></select>
        </div>
        <input type="file" name="photo">
        <button type="submit" class="btn">حفظ الطالب في النظام ✅</button>
        <a href="index.php" class="btn btn-home" style="height: 40px; width: 130px;">🏠 العودة للرئيسية</a>
    </form>
</div>
</body>
</html>