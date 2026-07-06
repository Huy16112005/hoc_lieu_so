<?php
include "includes/auth.php";
include "config/database.php";

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$ma_tai_lieu = intval($_GET['id']);
$ma_nguoi_dung = $_SESSION['ma_nguoi_dung'];

$sql = "SELECT * FROM tai_lieu WHERE ma_tai_lieu = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $ma_tai_lieu);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$tai_lieu = mysqli_fetch_assoc($result);

if (!$tai_lieu) {
    die("Tài liệu không tồn tại.");
}

$duong_dan_file = $tai_lieu['ten_file_luu'];

if (!file_exists($duong_dan_file)) {
    die("File không tồn tại trên hệ thống.");
}

$sql_check = "SELECT ma_lich_su_tai FROM lich_su_tai WHERE ma_tai_lieu = ? AND ma_nguoi_dung = ? LIMIT 1";
$stmt_check = mysqli_prepare($conn, $sql_check);
mysqli_stmt_bind_param($stmt_check, "ii", $ma_tai_lieu, $ma_nguoi_dung);
mysqli_stmt_execute($stmt_check);
$result_check = mysqli_stmt_get_result($stmt_check);

if (mysqli_num_rows($result_check) == 0) {
    $sql_update = "UPDATE tai_lieu SET luot_tai = luot_tai + 1 WHERE ma_tai_lieu = ?";
    $stmt_update = mysqli_prepare($conn, $sql_update);
    mysqli_stmt_bind_param($stmt_update, "i", $ma_tai_lieu);
    mysqli_stmt_execute($stmt_update);

    $sql_log = "INSERT INTO lich_su_tai (ma_tai_lieu, ma_nguoi_dung) VALUES (?, ?)";
    $stmt_log = mysqli_prepare($conn, $sql_log);
    mysqli_stmt_bind_param($stmt_log, "ii", $ma_tai_lieu, $ma_nguoi_dung);
    mysqli_stmt_execute($stmt_log);
}

header("Content-Description: File Transfer");
header("Content-Type: application/octet-stream");
header("Content-Disposition: attachment; filename=\"" . basename($tai_lieu['ten_file_goc']) . "\"");
header("Content-Length: " . filesize($duong_dan_file));
readfile($duong_dan_file);
exit();
?>