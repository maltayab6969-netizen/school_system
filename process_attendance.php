<?php
include 'db_config.php';

// 1. استقبال البيانات والتأكد من أنها بصيغة JSON
$input = file_get_contents("php://input");
$data = json_decode($input);

if (!$data || !isset($data->image) || !isset($data->id)) {
    die("بيانات غير مكتملة");
}

$id = mysqli_real_escape_string($conn, $data->id);
$img = $data->image;

// 2. معالجة الصورة (إزالة رأس الـ Base64)
try {
    $img = str_replace('data:image/png;base64,', '', $img);
    $img = str_replace(' ', '+', $img);
    $fileData = base64_decode($img);

    // 3. إدارة المجلدات والتأكد من وجودها
    $folderPath = 'attendance_pics/'; // يفضل استخدام اسم مختلف عن صور الطلاب الشخصية
    if (!file_exists($folderPath)) {
        mkdir($folderPath, 0777, true);
    }

    // 4. إنشاء اسم فريد للملف
    $fileName = 'attendance_' . $id . '_' . date('Ymd_His') . '.png';
    $filePath = $folderPath . $fileName;

    // 5. حفظ الملف في المجلد
    if (file_put_contents($filePath, $fileData)) {
        
        // 6. تحديث قاعدة البيانات (التأكد من أسماء الأعمدة)
        date_default_timezone_set('Asia/Riyadh');
        $now = date('Y-m-d H:i:s');

        // ملاحظة: العمود اسمه attendance_photo كما اتفقنا في SQL السابق
        $sql = "UPDATE students 
                SET status = 'حاضر', 
                    attendance_time = '$now', 
                    attendance_photo = '$filePath' 
                WHERE id = '$id'";

        if ($conn->query($sql)) {
            echo "success";
        } else {
            echo "خطأ في قاعدة البيانات: " . $conn->error;
        }
    } else {
        echo "فشل حفظ ملف الصورة في المجلد. تأكد من صلاحيات المجلد.";
    }
} catch (Exception $e) {
    echo "حدث خطأ برمي: " . $e->getMessage();
}
?>