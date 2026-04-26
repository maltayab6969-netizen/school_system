<?php
include 'db_config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $academic_id = $_POST['academic_id'];
    
    $target_dir = "uploads/";
    $file_ext = pathinfo($_FILES["student_photo"]["name"], PATHINFO_EXTENSION);
    $target_file = $target_dir . $academic_id . "." . $file_ext;

    if (move_uploaded_file($_FILES["student_photo"]["tmp_name"], $target_file)) {
        $stmt = $conn->prepare("INSERT INTO students (academic_id, name, photo_path, status) VALUES (?, ?, ?, 'عايب')");
        $stmt->bind_param("sss", $academic_id, $name, $target_file);
        $stmt->execute();
        header("Location: index.php?status=success");
    } else {
        echo "خطأ في رفع الصورة.";
    }
}
?>
