<?php
include 'db_config.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("خطأ: لم يتم تحديد معرف الطالب.");
}

$id = mysqli_real_escape_string($conn, $_GET['id']);
$res = $conn->query("SELECT * FROM students WHERE id = '$id'");

if (!$res || $res->num_rows == 0) {
    die("خطأ: الطالب غير موجود في النظام.");
}

$student = $res->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>بطاقة طالب - <?php echo $student['name']; ?></title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Tajawal:wght@400;700&display=swap');
        @import url('https://fonts.googleapis.com/css2?family=Reem+Kufi&display=swap');

        body { background-color: #f0f2f5; display: flex; flex-direction: column; align-items: center; margin: 0; padding: 20px 0; font-family: 'Tajawal', sans-serif; }
        .back-nav { margin-bottom: 20px; display: flex; gap: 15px; }
        .btn-back { background-color: #6c757d; color: white; padding: 10px 20px; border-radius: 8px; text-decoration: none; font-weight: bold; }
        .btn-print-action { background-color: #004a99; color: white; padding: 10px 20px; border-radius: 8px; font-weight: bold; border: none; cursor: pointer; }

        .cards-wrapper { display: flex; flex-direction: column; gap: 40px; }

        .id-card { 
            width: 580px; 
            height: 350px; 
            background: white; 
            border-radius: 15px; 
            overflow: hidden; 
            position: relative; 
            border: 2px solid #004a99; 
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }

        .header { background: #004a99; color: white; padding: 0 20px; display: flex; justify-content: space-between; align-items: center; height: 65px; }
        .school-logo { background: white; width: 50px; height: 50px; border-radius: 50%; display: flex; justify-content: center; align-items: center; border: 2.5px solid #004a99; font-size: 24px; }

        /* الوجه الأمامي: تنظيم جديد كلياً */
        .front-main { display: flex; padding: 15px 25px; gap: 20px; align-items: flex-start; height: 210px; }
        .photo-side { width: 140px; }
        .profile-img { width: 135px; height: 165px; border-radius: 10px; border: 2px solid #004a99; object-fit: cover; }
        
        .info-container { flex: 1; padding-top: 5px; }
        .student-name { font-size: 20px; font-weight: 700; color: #004a99; margin-bottom: 12px; line-height: 1.3; border-bottom: 1px solid #eee; padding-bottom: 5px; }
        .info-row { font-size: 16px; color: #333; margin-bottom: 7px; display: flex; align-items: center; }
        .info-row strong { color: #000; margin-right: 8px; }

        /* التوقيع في الزاوية */
        .signature-corner {
            position: absolute;
            bottom: 15px;
            right: 25px;
            text-align: center;
            width: 160px;
        }
        .digital-signature { font-family: 'Reem Kufi', serif; font-size: 20px; color: #002d5c; margin-bottom: -5px; display: block; transform: rotate(-2deg); }
        .sig-line { border-top: 1.2px solid #333; margin: 5px 0; }
        .sig-label { font-size: 11px; font-weight: bold; color: #555; }

        /* الوجه الخلفي: يحتوي على الباركود */
        .back-content { padding: 20px 30px; text-align: right; }
        .warning-title { color: #dc3545; font-weight: bold; font-size: 16px; margin-bottom: 10px; border-bottom: 1px solid #eee; padding-bottom: 5px; }
        .warning-list { font-size: 14px; color: #444; line-height: 1.8; margin: 0; padding-right: 20px; }
        
        .back-footer { 
            position: absolute; bottom: 0; width: 100%; height: 85px;
            background: #f8f9fa; border-top: 1px solid #ddd;
            display: flex; justify-content: space-between; align-items: center; padding: 0 30px; box-sizing: border-box;
        }
        .barcode-img { height: 55px; }
        .contact-info { font-size: 11px; color: #666; line-height: 1.4; }

        @media print { .back-nav { display: none !important; } body { padding: 0; } .id-card { box-shadow: none; border: 1.5px solid #000; page-break-after: always; } }
    </style>
</head>
<body>

    <div class="back-nav">
        <a href="student_profile.php?id=<?php echo $id; ?>" class="btn-back">🔙 العودة</a>
        <button onclick="window.print()" class="btn-print-action">🖨️ طباعة الوجهين</button>
    </div>

    <div class="cards-wrapper">
        <div class="id-card">
            <div class="header">
                <div class="country">دولة السودان</div>
                <div class="school-logo">🎓</div>
                <h2>مدرسة دكتور محمد العالمية</h2>
            </div>

            <div class="front-main">
                <div class="photo-side">
                    <img src="<?php echo (!empty($student['photo_path'])) ? $student['photo_path'] : 'uploads/default.png'; ?>" class="profile-img">
                </div>
                <div class="info-container">
                    <div class="student-name"><?php echo $student['name']; ?></div>
                    <div class="info-row">التخصص: <strong><?php echo (!empty($student['major'])) ? $student['major'] : 'غير محدد'; ?></strong></div>
                    <div class="info-row">الرقم الأكاديمي: <strong><?php echo $student['academic_id']; ?></strong></div>
                    <div class="info-row">رقم الهاتف: <strong><?php echo (!empty($student['parent_phone'])) ? $student['parent_phone'] : '---'; ?></strong></div>
                    <div class="info-row">الدفعة: <strong><?php echo (isset($student['batch'])) ? $student['batch'] : 'الأولى'; ?></strong></div>
                    <div class="info-row">العام الدراسي: <strong>2026 - 2027 م</strong></div>
                </div>
            </div>

            <div class="signature-corner">
                <span class="digital-signature">أ.د. محمد الطيب</span>
                <div class="sig-line"></div>
                <span class="sig-label">توقيع مدير المدرسة</span>
            </div>
        </div>

        <div class="id-card">
            <div class="header">
                <div class="country">Student Rules</div>
                <div class="school-logo">📑</div>
                <h2>تعليمات الأمان والاستخدام</h2>
            </div>

            <div class="back-content">
                <div class="warning-title">⚠️ شروط استخدام البطاقة:</div>
                <ul class="warning-list">
                    <li>يجب إبراز البطاقة عند الدخول للمدرسة أو للامتحانات.</li>
                    <li>هذه البطاقة شخصية؛ إساءة استخدامها تعرضك للمساءلة.</li>
                    <li>في حال العثور عليها، يرجى تسليمها لإدارة المدرسة.</li>
                    <li>يمنع الكشط أو التعديل في بيانات البطاقة نهائياً.</li>
                </ul>
            </div>

            <div class="back-footer">
                <div class="contact-info">
                    📍 الخرطوم - السودان<br>
                    📞 0123456789 | 🌐 drmohamed.com
                </div>
                <img src="https://bwipjs-api.metafloor.com/?bcid=code128&text=<?php echo $student['academic_id']; ?>&scale=3&rotate=N&includetext" class="barcode-img">
            </div>
        </div>
    </div>

</body>
</html>