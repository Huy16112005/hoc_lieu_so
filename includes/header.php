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

            <?php if (isset($_SESSION["ho_ten"])): ?>
                <div class="header-user-actions">

                    <!-- Chuông thông báo -->
                    <div class="notification-wrapper">
                        <button
                            type="button"
                            class="notification-button"
                            id="notificationButton"
                            aria-label="Mở thông báo"
                            aria-expanded="false">
                            <i class="bi bi-bell"></i>

                            <span
                                class="notification-count"
                                id="notificationCount"
                                hidden>
                                0
                            </span>
                        </button>

                        <!-- Dropdown thông báo -->
                        <div
                            class="notification-dropdown"
                            id="notificationDropdown"
                            hidden>
                            <div class="notification-dropdown-header">
                                <strong>Thông báo</strong>

                                <button
                                    type="button"
                                    class="notification-mark-all"
                                    id="markAllNotificationsRead">
                                    Đã đọc hết
                                </button>
                            </div>

                            <div
                                class="notification-list"
                                id="notificationList">
                                <div class="notification-loading">
                                    Đang tải thông báo...
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Ô xin chào hiện tại -->
                    <div class="user-header">
                        Xin chào,
                        <?php echo htmlspecialchars(
                            $_SESSION["ho_ten"]
                        ); ?>
                    </div>

                </div>
            <?php else: ?>
                <a href="login.php" class="login-btn">
                    Đăng nhập
                </a>
            <?php endif; ?>
        </div>
    </div>