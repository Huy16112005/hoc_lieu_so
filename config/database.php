<?php

$host = "localhost";
$username = "root";
$password = "";
$database = "hoc_lieu_so";

$conn = mysqli_connect($host, $username, $password, $database);

if (!$conn) {
    die("Không thể kết nối cơ sở dữ liệu: " . mysqli_connect_error());
}

// Thiết lập UTF-8 để hiển thị tiếng Việt
mysqli_set_charset($conn, "utf8mb4");

?>