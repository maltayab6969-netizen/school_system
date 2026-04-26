<?php
$conn = new mysqli("localhost", "root", "", "school_system");
$conn->set_charset("utf8");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);
?>
