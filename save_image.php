L<?php
$data = json_decode(file_get_contents("php://input"));
if ($data->image) {
    $image = $data->image;
    // تنظيف البيانات
    $image = str_replace('data:image/png;base64,', '', $image);
    $image = str_replace(' ', '+', $image);
    $data = base64_decode($image);
    // حفظ الصورة
    $file = 'uploads/' . uniqid() . '.png'; // مجلد uploads يجب أن يكون موجوداً
    file_put_contents($file, $data);
    echo "تم تسجيل الحضور وحفظ الصورة";
}
?>