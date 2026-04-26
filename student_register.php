<?php 
include 'db_config.php'; 

// استقبال معرف الطالب من الرابط
$selected_student_id = isset($_GET['student_id']) ? mysqli_real_escape_string($conn, $_GET['student_id']) : '';

$message = "";

// 1. منطق حذف مادة معينة
if (isset($_POST['remove_subject'])) {
    $student_id = mysqli_real_escape_string($conn, $_POST['student_id']);
    $subject_id = mysqli_real_escape_string($conn, $_POST['subject_id']);
    
    $del_sql = "DELETE FROM student_subjects WHERE student_id = '$student_id' AND subject_id = '$subject_id'";
    if ($conn->query($del_sql)) {
        $message = "<div class='alert info'>🗑️ تم حذف المادة من قائمة الطالب بنجاح.</div>";
    }
}

// 2. منطق تسجيل كافة المواد
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['register_all'])) {
    $student_id = mysqli_real_escape_string($conn, $_POST['student_id']);
    $sql = "INSERT INTO student_subjects (student_id, subject_id)
            SELECT '$student_id', id FROM subjects
            WHERE id NOT IN (SELECT subject_id FROM student_subjects WHERE student_id = '$student_id')";
    
    if ($conn->query($sql)) {
        $count = $conn->affected_rows;
        if ($count > 0) {
            $message = "<div class='alert success'>🎉 تم تسجيل $count مواد جديدة بنجاح.</div>";
        } else {
            $message = "<div class='alert info'>💡 الطالب مسجل بالفعل في جميع المواد المتاحة.</div>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إدارة مواد الطلاب - ثانوية ابن رشد</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Tajawal:wght@400;700&display=swap');

        :root {
            --primary: #0056b3;
            --accent: #ffc107;
            --bg: #f4f7f6;
            --white: #ffffff;
            --text: #2d3436;
            --danger: #d63031;
            --success: #00b894;
        }

        body {
            font-family: 'Tajawal', sans-serif;
            background-color: var(--bg);
            margin: 0;
            padding: 20px;
            display: flex;
            justify-content: center;
        }

        .container {
            width: 100%;
            max-width: 800px;
            background: var(--white);
            padding: 40px;
            border-radius: 25px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
        }

        h2 { font-size: 32px; text-align: center; color: var(--primary); margin-bottom: 30px; }

        .selection-box {
            background: #f9f9f9;
            padding: 25px;
            border-radius: 20px;
            border: 2px dashed #ddd;
            margin-bottom: 30px;
        }

        label { display: block; font-size: 20px; font-weight: bold; margin-bottom: 10px; color: #555; }

        select {
            width: 100%;
            padding: 18px;
            font-size: 22px;
            border: 2px solid #eee;
            border-radius: 15px;
            outline: none;
            cursor: pointer;
        }

        .btn-register {
            width: 100%;
            padding: 20px;
            font-size: 24px;
            font-weight: bold;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 15px;
            cursor: pointer;
            margin-top: 20px;
            box-shadow: 0 8px 15px rgba(0, 86, 179, 0.2);
        }

        .subject-card {
            background: #fff;
            padding: 15px 25px;
            margin-bottom: 12px;
            border-radius: 15px;
            border: 1px solid #eee;
            display: flex;
            align-items: center;
            justify-content: space-between; /* لتوزيع الاسم والزر */
            font-size: 20px;
            font-weight: bold;
            transition: 0.2s;
        }

        .subject-name { display: flex; align-items: center; gap: 15px; color: #444; }

        .btn-delete {
            background: #ffeaea;
            color: var(--danger);
            border: 1px solid #ffcccc;
            padding: 8px 15px;
            border-radius: 10px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
            transition: 0.3s;
        }

        .btn-delete:hover {
            background: var(--danger);
            color: white;
        }

        .alert {
            padding: 20px;
            border-radius: 15px;
            margin-bottom: 25px;
            font-size: 18px;
            font-weight: bold;
            text-align: center;
        }

        .success { background: #d1fae5; color: #065f46; border: 1px solid #10b981; }
        .info { background: #fff3cd; color: #856404; border: 1px solid #ffeeba; }

        .back-link { display: block; text-align: center; margin-top: 30px; text-decoration: none; color: #777; font-size: 18px; }
    </style>
</head>
<body>

<div class="container">
    <h2>إدارة المواد الدراسية 📖</h2>
    
    <?php echo $message; ?>

    <div class="selection-box">
        <label for="student_select">اختر اسم الطالب من القائمة:</label>
        <select id="student_select" onchange="window.location.href='student_register.php?student_id=' + this.value">
            <option value="">-- اضغط للاختيار --</option>
            <?php 
            $students = $conn->query("SELECT id, name FROM students ORDER BY name ASC");
            while($row = $students->fetch_assoc()) {
                $sel = ($row['id'] == $selected_student_id) ? "selected" : "";
                echo "<option value='".$row['id']."' $sel>".$row['name']."</option>";
            }
            ?>
        </select>

        <?php if ($selected_student_id): ?>
        <form method="POST">
            <input type="hidden" name="student_id" value="<?php echo $selected_student_id; ?>">
            <button type="submit" name="register_all" class="btn-register">⚡ تسجيل الطالب في كافة المواد</button>
        </form>
        <?php endif; ?>
    </div>

    <?php if ($selected_student_id): ?>
    <div class="subjects-list">
        <h3 style="font-size: 24px; border-right: 5px solid var(--accent); padding-right: 15px; margin-bottom: 20px;">المواد المسجلة حالياً:</h3>
        <?php 
        $my_subs = $conn->query("SELECT s.id as sub_id, s.subject_name FROM student_subjects ss 
                                JOIN subjects s ON ss.subject_id = s.id 
                                WHERE ss.student_id = '$selected_student_id'");
        if ($my_subs->num_rows > 0) {
            while($ms = $my_subs->fetch_assoc()) {
                echo "
                <div class='subject-card'>
                    <div class='subject-name'>
                        <span>📚</span>
                        <span>".$ms['subject_name']."</span>
                    </div>
                    <form method='POST' onsubmit='return confirm(\"هل أنت متأكد من حذف هذه المادة للطالب؟\");'>
                        <input type='hidden' name='student_id' value='$selected_student_id'>
                        <input type='hidden' name='subject_id' value='".$ms['sub_id']."'>
                        <button type='submit' name='remove_subject' class='btn-delete'>حذف 🗑️</button>
                    </form>
                </div>";
            }
        } else {
            echo "<p style='text-align:center; color:#999; font-size:20px;'>لا توجد مواد مسجلة لهذا الطالب بعد.</p>";
        }
        ?>
    </div>
    <?php endif; ?>

    <a href="index.php" class="back-link">🏠 العودة إلى لوحة التحكم الرئيسية</a>
</div>

</body>
</html>