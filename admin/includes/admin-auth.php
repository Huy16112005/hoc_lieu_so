<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Chưa đăng nhập
if (!isset($_SESSION["ma_nguoi_dung"])) {
    header("Location: ../../login.php");
    exit();
}

// Có đăng nhập nhưng không phải quản trị viên
if (($_SESSION["vai_tro"] ?? "") !== "quan_tri_vien") {
    header("Location: ../../index.php");
    exit();
}