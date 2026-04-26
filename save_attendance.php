<?php
// الاتصال بقاعدة البيانات
$conn = mysqli_connect("localhost", "root", "", "اسم_قاعدة_بياناتك");

// استلام بيانات الـ JSON المرسلة من الجافا سكريبت
$input = file_get_contents('php://input');
$data = json_decode($input);

if ($data) {
    $s_id = $data->student_id;
    $status = $data->status;
    $current_date = date("Y-m-d");

    // إدخال البيانات في الجدول
    $query = "INSERT INTO attendance (student_id, status, date) VALUES ('$s_id', '$status', '$current_date')";
    mysqli_query($conn, $query);
    echo "Done";
}
?>