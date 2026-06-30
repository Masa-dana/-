<?php
$host = "localhost";
$user = "root";
$password = "";
$dbname = "syouri_database"; // الاسم الجديد هنا

$conn = new mysqli($host, $user, $password, $dbname);

// فحص الاتصال والتأكد من الترميز العربي
if ($conn->connect_error) {
    die("فشل الاتصال بقاعدة البيانات: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");
?>