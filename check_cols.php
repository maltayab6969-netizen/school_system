<?php
include 'db_config.php';

$result = $conn->query("SHOW COLUMNS FROM students");

echo "<h3>أعمدة جدول الطلاب المتاحة حالياً:</h3>";
echo "<ul>";
while ($row = $result->fetch_assoc()) {
    echo "<li><strong>" . $row['Field'] . "</strong></li>";
}
echo "</ul>";
?>
