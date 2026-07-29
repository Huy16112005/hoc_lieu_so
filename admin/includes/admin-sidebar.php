<?php

$admin_page = $admin_page ?? "";
?>

<aside class="admin-sidebar" id="adminSidebar">
    <div class="admin-sidebar-header">
        <a href="index.php" class="admin-brand">
            <div class="admin-brand-logo">
                <img
                    src="../assets/images/logo-ctu.png"
                    alt="Logo Trường Đại học Cần Thơ">
            </div>

            <div class="admin-brand-text">
                <strong>CTU Admin</strong>
                <span>Learning Resources</span>
            </div>
        </a>

        <button
            type="button"
            class="admin-sidebar-collapse"
            id="adminSidebarCollapse"
            title="Thu gọn thanh điều hướng"
            aria-label="Thu gọn thanh điều hướng">
            <i class="bi bi-chevron-left"></i>
        </button>
    </div>

    <nav class="admin-menu">
        <div class="admin-menu-section">
            <span class="admin-menu-label">
                Tổng quan
            </span>

            <a
                href="index.php"
                class="admin-menu-item <?php echo $admin_page === "dashboard"
                                            ? "active"
                                            : ""; ?>"
                title="Tổng quan">
                <i class="bi bi-grid-1x2-fill"></i>
                <span>Tổng quan</span>
            </a>
        </div>

        <div class="admin-menu-section">
            <span class="admin-menu-label">
                Kiểm duyệt
            </span>

            <button
                type="button"
                class="admin-menu-item admin-menu-dropdown-toggle <?php echo in_array(
                                                                        $admin_page,
                                                                        [
                                                                            "tai-lieu",
                                                                            "tai-lieu-cho-duyet",
                                                                            "tai-lieu-da-duyet",
                                                                            "tai-lieu-tu-choi"
                                                                        ],
                                                                        true
                                                                    )
                                                                        ? "active"
                                                                        : ""; ?>"
                data-admin-submenu="documentSubmenu"
                aria-expanded="true"
                title="Quản lý tài liệu">
                <i class="bi bi-file-earmark-text-fill"></i>
                <span>Quản lý tài liệu</span>
                <i class="bi bi-chevron-down admin-menu-arrow"></i>
            </button>

            <div
                class="admin-submenu open"
                id="documentSubmenu">
                <a
                    href="tailieu.php?trang_thai=cho_duyet"
                    class="<?php echo $admin_page === "tai-lieu-cho-duyet"
                                ? "active"
                                : ""; ?>">
                    <i class="bi bi-hourglass-split"></i>
                    <span>Chờ duyệt</span>
                </a>

                <a
                    href="tailieu.php?trang_thai=da_duyet"
                    class="<?php echo $admin_page === "tai-lieu-da-duyet"
                                ? "active"
                                : ""; ?>">
                    <i class="bi bi-check-circle"></i>
                    <span>Đã duyệt</span>
                </a>

                <a
                    href="tailieu.php?trang_thai=tu_choi"
                    class="<?php echo $admin_page === "tai-lieu-tu-choi"
                                ? "active"
                                : ""; ?>">
                    <i class="bi bi-x-circle"></i>
                    <span>Đã từ chối</span>
                </a>
            </div>
        </div>

        <div class="admin-menu-section">
            <span class="admin-menu-label">
                Quản lý hệ thống
            </span>

            <a
                href="nguoidung.php"
                class="admin-menu-item <?php echo $admin_page === "nguoi-dung"
                                            ? "active"
                                            : ""; ?>"
                title="Quản lý người dùng">
                <i class="bi bi-people-fill"></i>
                <span>Người dùng</span>
            </a>

            <a
                href="hocphan.php"
                class="admin-menu-item <?php echo $admin_page === "hoc-phan"
                                            ? "active"
                                            : ""; ?>"
                title="Quản lý học phần">
                <i class="bi bi-journal-bookmark-fill"></i>
                <span>Học phần</span>
            </a>

            <a
                href="loaitailieu.php"
                class="admin-menu-item <?php echo $admin_page === "loai-tai-lieu"
                                            ? "active"
                                            : ""; ?>"
                title="Quản lý loại tài liệu">
                <i class="bi bi-tags-fill"></i>
                <span>Loại tài liệu</span>
            </a>
        </div>

        <div class="admin-menu-section">
            <span class="admin-menu-label">
                Cộng đồng
            </span>

            <a
                href="thaoluan.php"
                class="admin-menu-item <?php echo $admin_page === "thao-luan"
                                            ? "active"
                                            : ""; ?>"
                title="Quản lý thảo luận">
                <i class="bi bi-chat-left-text-fill"></i>
                <span>Thảo luận</span>
            </a>

            <a
                href="danhgia.php"
                class="admin-menu-item <?php echo $admin_page === "danh-gia"
                                            ? "active"
                                            : ""; ?>"
                title="Quản lý đánh giá">
                <i class="bi bi-star-fill"></i>
                <span>Đánh giá</span>
            </a>

            <a
                href="baocao.php"
                class="admin-menu-item <?php echo $admin_page === "bao-cao"
                                            ? "active"
                                            : ""; ?>"
                title="Báo cáo vi phạm">
                <i class="bi bi-flag-fill"></i>
                <span>Báo cáo vi phạm</span>
            </a>
        </div>

        <div class="admin-menu-section">
            <span class="admin-menu-label">
                Theo dõi
            </span>

            <a
                href="nhatky.php"
                class="admin-menu-item <?php echo $admin_page === "nhat-ky"
                                            ? "active"
                                            : ""; ?>"
                title="Nhật ký quản trị">
                <i class="bi bi-clock-history"></i>
                <span>Nhật ký quản trị</span>
            </a>
        </div>
    </nav>

    <div class="admin-sidebar-footer">
        <div class="admin-sidebar-account">
            <div class="admin-sidebar-avatar">
                <i class="bi bi-person-fill-gear"></i>
            </div>

            <div class="admin-sidebar-user">
                <strong>
                    <?php echo htmlspecialchars(
                        $_SESSION["ho_ten"] ?? "Quản trị viên"
                    ); ?>
                </strong>

                <span>Quản trị viên</span>
            </div>
        </div>

        <a
            href="../logout.php"
            class="admin-logout"
            title="Đăng xuất">
            <i class="bi bi-box-arrow-right"></i>
            <span>Đăng xuất</span>
        </a>
    </div>
</aside>