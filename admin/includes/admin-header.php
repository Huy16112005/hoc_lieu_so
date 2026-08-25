<?php

if (!isset($page_title)) {
    $page_title = "Quản trị hệ thống";
}

if (!isset($admin_page)) {
    $admin_page = "";
}
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        <?php echo htmlspecialchars($page_title); ?>
        - CTU Admin
    </title>

    <!-- Bootstrap Icons -->
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
    >

    <!-- CSS riêng của khu vực admin -->
    <link rel="stylesheet" href="assets/admin.css?v=4">
</head>

<body class="admin-body">

<div class="admin-layout" id="adminLayout">