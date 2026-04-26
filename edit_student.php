<?php
session_start();
include 'db_config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'teacher') {
    header("Location: index.php"); exit();
}

$id = mysqli_real_escape_string($conn, $_GET['id']);
$student_res = $conn->query("SELECT * FROM students WHERE id = '$id'");
$student = $student_res->fetch_assoc();

$majors = ["تقانة معلومات", "طب", "تمريض", "مختبرات", "أسنان", "إدارة أعمال", "علاج طبيعي", "مساعد أسنان", "مساعد طبيب"];
$batches = ["الأولى", "الثانية", "الثالثة", "الرابعة", "الخامسة"];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $acid = mysqli_real_escape_string($conn, $_POST['academic_id']);
    $phone = mysqli_real_escape_string($conn, $_POST['parent_phone']);
    $major = mysqli_real_escape_string($conn, $_POST['major']);
    $year = mysqli_real_escape_string($conn, $_POST['year']);
    $sem = mysqli_real_escape_string($conn, $_POST['semester']);
    
    // استقبال القيمة بأمان لمنع خطأ Undefined key
    $batch = isset($_POST['batch']) ? mysqli_real_escape_string($conn, $_POST['batch']) : 'الأولى'; 

    $sql = "UPDATE students SET 
            name='$name', 
            academic_id='$acid', 
            parent_phone='$phone', 
            major='$major', 
            year='$year', 
            semester='$sem',
            batch='$batch' 
            WHERE id='$id'";
            
    if ($conn->query($sql)) { 
        header("Location: student_profile.php?id=$id"); 
        exit(); 
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تعديل بيانات الطالب</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f0f2f5; padding: 20px; display: flex; justify-content: center; }
        .card { background: white; padding: 30px; border-radius: 15px; box-shadow: 0 10px 20px rgba(0,0,0,0.1); width: 100%; max-width: 500px; }
        input, select { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 8px; font-family: inherit; box-sizing: border-box; }
        .btn { width: 100%; padding: 12px; background: #004a99; color: white; border: none; border-radius: 8px; cursor: pointer; font-weight: bold; margin-top: 10px; }
        label { font-weight: bold; color: #444; display: block; margin-top: 5px; }
    </style>
</head>
<body>
<div class="card">
    <h3>✏️ تعديل البيانات الإدارية</h3>
    <form method="POST">
        <label>الاسم:</label>
        <input type="text" name="name" value="<?php echo htmlspecialchars($student['name'] ?? ''); ?>" required>
        
        <label>الرقم الأكاديمي:</label>
        <input type="text" name="academic_id" value="<?php echo htmlspecialchars($student['academic_id'] ?? ''); ?>" required>
        
        <label>رقم ولي الأمر:</label>
        <input type="text" name="parent_phone" value="<?php echo htmlspecialchars($student['parent_phone'] ?? ''); ?>">
        
        <label>التخصص:</label>
        <select name="major" required>
            <?php foreach($majors as $m): ?>
                <option value="<?php echo $m; ?>" <?php if(($student['major'] ?? '') == $m) echo 'selected'; ?>><?php echo $m; ?></option>
            <?php endforeach; ?>
        </select>

        <label>الدفعة:</label>
        <select name="batch">
            <?php foreach($batches as $b): ?>
                <option value="<?php echo $b; ?>" <?php if(($student['batch'] ?? '') == $b) echo 'selected'; ?>><?php echo $b; ?></option>
            <?php endforeach; ?>
        </select>

        <label>السنة والسمستر:</label>
        <div style="display:flex; gap:10px;">
            <select name="year">
                <?php for($i=1; $i<=4; $i++) echo "<option value='$i' ".(($student['year'] ?? 0)==$i?'selected':'').">سنة $i</option>"; ?>
            </select>
            <select name="semester">
                <option value="1" <?php if(($student['semester'] ?? '') == '1') echo 'selected'; ?>>سمستر 1</option>
                <option value="2" <?php if(($student['semester'] ?? '') == '2') echo 'selected'; ?>>سمستر 2</option>
            </select>
        </div>
        
        <button type="submit" class="btn">حفظ التغييرات ✅</button>
        <a href="student_profile.php?id=<?php echo $id; ?>" style="display:block; text-align:center; margin-top:15px; color:#666; text-decoration: none;">إلغاء</a>
    </form>
</div>
</body>
</html>