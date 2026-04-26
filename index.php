<?php 
session_start();
include 'db_config.php'; 

// 1. حماية الصفحة: التأكد من تسجيل الدخول
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// 2. إعدادات الوقت وتصفير الحضور اليومي تلقائياً
date_default_timezone_set('Asia/Riyadh'); 
$reset_file = 'last_reset.txt';
$current_date = date('Y-m-d');
$last_recorded_date = file_exists($reset_file) ? file_get_contents($reset_file) : '';

if ($last_recorded_date != $current_date) {
    $conn->query("UPDATE students SET status = 'غائب', attendance_time = NULL, attendance_photo = NULL");
    file_put_contents($reset_file, $current_date);
}

// 3. منطق جلب بيانات الطالب (بحث أو عرض عشوائي)
$display_student = null;
$enrolled_subjects = [];

if (isset($_GET['search_query']) && !empty($_GET['search_query'])) {
    $q = mysqli_real_escape_string($conn, $_GET['search_query']);
    $res = $conn->query("SELECT * FROM students WHERE name LIKE '%$q%' OR academic_id = '$q' LIMIT 1");
    if ($res->num_rows > 0) {
        $display_student = $res->fetch_assoc();
    }
} else {
    // عرض طالب عشوائي عند فتح الصفحة لأول مرة
    $res = $conn->query("SELECT * FROM students ORDER BY RAND() LIMIT 1");
    if ($res && $res->num_rows > 0) {
        $display_student = $res->fetch_assoc();
    }
}

// جلب المواد المسجلة للطالب الحالي
if ($display_student) {
    $s_id = $display_student['id'];
    $sub_res = $conn->query("SELECT s.subject_name FROM student_subjects ss 
                            JOIN subjects s ON ss.subject_id = s.id 
                            WHERE ss.student_id = '$s_id'");
    while($row = $sub_res->fetch_assoc()) {
        $enrolled_subjects[] = $row['subject_name'];
    }
}

// 4. جلب الإحصائيات (للمعلم فقط)
$total_s = $conn->query("SELECT COUNT(*) FROM students")->fetch_row()[0];
$absent_s = $conn->query("SELECT COUNT(*) FROM students WHERE status='غائب'")->fetch_row()[0];
$present_s = $conn->query("SELECT COUNT(*) FROM students WHERE status='حاضر'")->fetch_row()[0];
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>نظام ابن الطيب - لوحة التحكم</title>
    <style>
        :root { --primary: #004a99; --success: #28a745; --danger: #dc3545; --dark: #343a40; --light: #f8f9fa; }
        body { font-family: 'Segoe UI', Tahoma, sans-serif; background-color: #f0f2f5; margin: 0; display: flex; }
        
        /* القائمة الجانبية */
        .sidebar { width: 260px; background: var(--dark); color: white; min-height: 100vh; padding: 20px; position: sticky; top: 0; }
        .sidebar h2 { color: #ffc107; text-align: center; margin-bottom: 30px; border-bottom: 1px solid #495057; padding-bottom: 10px; }
        .sidebar ul { list-style: none; padding: 0; }
        .sidebar ul li a { color: white; text-decoration: none; display: block; padding: 12px; border-radius: 8px; margin-bottom: 5px; transition: 0.3s; }
        .sidebar ul li a:hover { background: #495057; padding-right: 20px; }
        .user-tag { background: #495057; padding: 10px; border-radius: 8px; font-size: 13px; text-align: center; margin-bottom: 20px; color: #ffc107; }

        /* المحتوى الرئيسي */
        .main-content { flex: 1; padding: 25px; overflow-y: auto; }
        .top-header { background: var(--primary); color: white; padding: 20px; border-radius: 15px; text-align: center; margin-bottom: 30px; font-size: 24px; font-weight: bold; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }

        /* البحث والكرت */
        .search-container { background: white; padding: 25px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); margin-bottom: 30px; }
        .search-form { display: flex; gap: 10px; margin-bottom: 25px; }
        .search-form input { flex: 1; padding: 15px; border: 1px solid #ddd; border-radius: 10px; font-size: 16px; outline: none; }
        .btn-search { background: var(--primary); color: white; border: none; padding: 0 30px; border-radius: 10px; cursor: pointer; font-weight: bold; }

        .student-display { display: flex; flex-wrap: wrap; gap: 30px; background: #fafafa; padding: 25px; border-radius: 15px; border: 1px solid #eee; }
        .camera-section { flex: 1; min-width: 300px; text-align: center; }
        #video { width: 100%; max-width: 320px; border-radius: 15px; background: #000; transform: scaleX(-1); border: 3px solid #ddd; }
        .btn-capture { width: 100%; max-width: 320px; background: var(--success); color: white; border: none; padding: 15px; border-radius: 10px; cursor: pointer; font-weight: bold; margin-top: 10px; }

        .student-info { flex: 1.5; min-width: 300px; }
        .profile-img { width: 110px; height: 110px; border-radius: 50%; object-fit: cover; border: 3px solid var(--primary); }
        .info-grid p { margin: 12px 0; font-size: 18px; border-bottom: 1px solid #eee; padding-bottom: 8px; display: flex; justify-content: space-between; }
        .info-grid span { font-weight: bold; color: var(--primary); }

        .actions { display: flex; gap: 10px; margin-top: 25px; }
        .btn-action { padding: 12px 20px; border-radius: 8px; text-decoration: none; font-weight: bold; color: white; flex: 1; text-align: center; border: none; cursor: pointer; }
        .bg-blue { background: #007bff; }
        .bg-gray { background: #6c757d; }
        .bg-green { background: var(--success); }

        /* الإحصائيات */
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-top: 30px; }
        .stat-card { padding: 25px; border-radius: 15px; color: white; text-align: center; }
        .stat-card .num { font-size: 40px; font-weight: bold; }
    </style>
</head>
<body>

    <nav class="sidebar">
        <h2>ابن الطيب</h2>
        <div class="user-tag">
            👤 المستخدم: <?php echo $_SESSION['username']; ?> <br>
            🏷️ الرتبة: <b><?php echo ($_SESSION['role'] == 'teacher') ? 'معلم' : 'طالب'; ?></b>
        </div>
        <ul>
            <li><a href="index.php">🏠 الشاشة الرئيسة</a></li>
            <?php if ($_SESSION['role'] == 'teacher'): ?>
                <li><a href="attendance_report.php">📋 تقرير المطابقة</a></li>
                <li><a href="student_register.php">📝 تسجيل المواد</a></li>
                <li><a href="add_student.php">➕ إضافة طالب</a></li>
                                <li><a href="all_students.php">all_student</a></li>
                <li><a href="print_ids_list.php">🪪 طباعة الهويات</a></li>
            <?php endif; ?>
            <li><a href="logout.php" style="color: #ffc107;">🚪 تسجيل الخروج</a></li>
        </ul>
    </nav>

    <main class="main-content">
        <div class="top-header">نظام إدارة الطلاب والحضور الذكي</div>

        <div class="search-container">
            <form class="search-form" method="GET">
                <input type="text" name="search_query" id="search_input" placeholder="امسح الباركود أو اكتب اسم الطالب..." autofocus>
                <button type="submit" class="btn-search">بحث</button>
            </form>

            <?php if ($display_student): ?>
                <div class="student-display">
                    <div class="camera-section">
                        <video id="video" autoplay muted></video>
                        <canvas id="canvas" width="400" height="300" style="display:none;"></canvas>
                        
                        <?php if($_SESSION['role'] == 'teacher' && $display_student['status'] == 'غائب'): ?>
                            <button id="capture" class="btn-capture">📸 تسجيل حضور بالكاميرا</button>
                        <?php elseif($display_student['status'] == 'حاضر'): ?>
                            <div style="padding: 15px; background: #d4edda; color: #155724; border-radius: 10px; margin-top: 10px; font-weight: bold;">✅ الطالب حاضر اليوم</div>
                        <?php else: ?>
                            <div style="padding: 15px; background: #fff3cd; color: #856404; border-radius: 10px; margin-top: 10px;">⚠️ الحضور يسجل بواسطة المعلم</div>
                        <?php endif; ?>
                    </div>

                    <div class="student-info">
                        <div style="display:flex; align-items:center; gap:20px; margin-bottom:20px;">
                            <img src="<?php echo !empty($display_student['photo_path']) ? $display_student['photo_path'] : 'uploads/default.png'; ?>" class="profile-img">
                            <div>
                                <h3 style="margin:0; color:var(--primary);">
                                    <a href="student_profile.php?id=<?php echo $display_student['id']; ?>" style="text-decoration:none; color:inherit;">
                                        <?php echo $display_student['name']; ?> 🔗
                                    </a>
                                </h3>
                                <small>الرقم الأكاديمي: <?php echo $display_student['academic_id']; ?></small>
                            </div>
                        </div>

                        <div class="info-grid">
                            <p>الحالة اليومية: <span style="color: <?php echo ($display_student['status'] == 'حاضر') ? 'var(--success)' : 'var(--danger)'; ?>"><?php echo $display_student['status']; ?></span></p>
                            <p>وقت الحضور: <span><?php echo $display_student['attendance_time'] ? date('H:i A', strtotime($display_student['attendance_time'])) : '---'; ?></span></p>
                            <p>المواد: <span style="font-size:14px; text-align:left;"><?php echo implode(' | ', $enrolled_subjects) ?: 'غير مسجل بمواد'; ?></span></p>
                        </div>
                        
                        <div class="actions">
                            <a href="index.php" class="btn-action bg-gray">🔄 طالب آخر</a>
                            <?php if($_SESSION['role'] == 'teacher'): ?>
                                <a href="student_register.php?student_id=<?php echo $display_student['id']; ?>" class="btn-action bg-blue">📚 إدارة المواد</a>
                                <?php if($display_student['status'] == 'غائب'): ?>
                                    <button onclick="markManual(<?php echo $display_student['id']; ?>)" class="btn-action bg-green">✅ حضور يدوي</button>
                                <?php endif; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <?php if ($_SESSION['role'] == 'teacher'): ?>
            <div class="stats-grid">
                <div class="stat-card" style="background: var(--primary);"><h3>الطلاب</h3><div class="num"><?php echo $total_s; ?></div></div>
                <div class="stat-card" style="background: var(--danger);"><h3>الغائبين</h3><div class="num"><?php echo $absent_s; ?></div></div>
                <div class="stat-card" style="background: var(--success);"><h3>الحاضرين</h3><div class="num"><?php echo $present_s; ?></div></div>
            </div>

            <div style="margin-top: 40px; background: white; padding: 25px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05);">
                <h3 style="color: var(--danger); margin-bottom: 20px;">⚠️ تنبيه أولياء أمور الغائبين</h3>
                <table style="width: 100%; border-collapse: collapse; text-align: right;">
                    <thead>
                        <tr style="background: #fff5f5; color: #d63031;">
                            <th style="padding: 12px; border-bottom: 2px solid #fed7d7;">اسم الطالب</th>
                            <th style="padding: 12px; border-bottom: 2px solid #fed7d7;">رقم ولي الأمر</th>
                            <th style="padding: 12px; border-bottom: 2px solid #fed7d7;">إجراء</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $absent_list = $conn->query("SELECT name, parent_phone FROM students WHERE status = 'غائب' LIMIT 8");
                        if ($absent_list->num_rows > 0):
                            while($row_abs = $absent_list->fetch_assoc()): 
                                $wa_link = "https://wa.me/" . $row_abs['parent_phone'] . "?text=" . urlencode("نحيطكم علماً بغياب الطالب: " . $row_abs['name'] . " عن حصة اليوم.");
                        ?>
                            <tr>
                                <td style="padding: 12px; border-bottom: 1px solid #eee;"><strong><?php echo $row_abs['name']; ?></strong></td>
                                <td style="padding: 12px; border-bottom: 1px solid #eee;"><?php echo $row_abs['parent_phone'] ?: '---'; ?></td>
                                <td style="padding: 12px; border-bottom: 1px solid #eee;">
                                    <?php if($row_abs['parent_phone']): ?>
                                        <a href="<?php echo $wa_link; ?>" target="_blank" style="background: #25d366; color: white; padding: 5px 12px; border-radius: 8px; text-decoration: none; font-size: 13px; font-weight: bold;">واتساب 💬</a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endwhile; else: ?>
                            <tr><td colspan="3" style="padding: 20px; text-align:center; color: var(--success);">🎉 لا يوجد غيابات حالياً!</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </main>

    <script>
    // تشغيل الكاميرا
    const video = document.getElementById('video');
    if(video) {
        navigator.mediaDevices.getUserMedia({ video: true })
        .then(stream => video.srcObject = stream)
        .catch(err => console.log("الكاميرا غير متصلة"));
    }

    // التقاط الصورة ومعالجة الحضور
    const captureBtn = document.getElementById('capture');
    if(captureBtn) {
        captureBtn.addEventListener('click', () => {
            const canvas = document.getElementById('canvas');
            const context = canvas.getContext('2d');
            context.drawImage(video, 0, 0, 400, 300);
            const imageData = canvas.toDataURL('image/png');
            
            fetch('process_attendance.php', {
                method: 'POST',
                body: JSON.stringify({ image: imageData, id: "<?php echo $display_student['id'] ?? ''; ?>" }),
                headers: { 'Content-Type': 'application/json' }
            }).then(response => response.text()).then(res => {
                if(res.trim() === "success") location.reload();
                else alert("خطأ في تسجيل الحضور: " + res);
            });
        });
    }

    // الحضور اليدوي
    function markManual(id) {
        if(confirm('هل تريد تسجيل حضور الطالب يدوياً؟')) {
            fetch('mark_present_api.php?id=' + id).then(() => location.reload());
        }
    }
    </script>
</body>
</html>