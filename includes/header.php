<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./vendor/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="./vendor/icons-main/font/bootstrap-icons.css">
    <link rel="stylesheet" href="vendor/bootstrap-icons/font/bootstrap-icons.css">
    <link rel="stylesheet" href="./assets/css/style.css?v=<?php echo time(); ?>">
    <title>CTU Learning Resources</title>
</head>

<body>

<div class="header">
    <div class="header-content">
        <div class="brand">
            <img src="./assets/images/logo-ctu.png" class="ctu-logo" alt="CTU Logo">

            <div>
                <h1 class="brand-title">
                    <span class="ctu-text">CTU</span>
                    <span class="system-text">Learning Resources</span>
                </h1>

                <div class="brand-subtitle">
                    Hệ thống học liệu số
                </div>
            </div>
        </div>

        <?php if (isset($_SESSION['ho_ten'])): ?>
            <div class="user-header">
                Xin chào, <?php echo htmlspecialchars($_SESSION['ho_ten']); ?>
            </div>
        <?php else: ?>
            <a href="login.php" class="login-btn">Đăng nhập</a>
        <?php endif; ?>
    </div>
</div>