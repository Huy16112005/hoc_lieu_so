<?php

require_once __DIR__ . "/includes/admin-auth.php";
require_once __DIR__ . "/../config/database.php";

$page_title = "Tổng quan";
$admin_page = "dashboard";

/*
|--------------------------------------------------------------------------
| Hàm lấy một giá trị thống kê
|--------------------------------------------------------------------------
*/
function layGiaTriThongKe(mysqli $conn, string $sql): int
{
    $result = mysqli_query($conn, $sql);

    if (!$result) {
        return 0;
    }

    $row = mysqli_fetch_assoc($result);

    return intval($row["tong"] ?? 0);
}

/*
|--------------------------------------------------------------------------
| Thống kê tổng quan
|--------------------------------------------------------------------------
*/

// Tài liệu đang chờ duyệt
$tong_cho_duyet = layGiaTriThongKe(
    $conn,
    "
        SELECT COUNT(*) AS tong
        FROM tai_lieu
        WHERE trang_thai_duyet = 'cho_duyet'
    "
);

// Tài liệu đã duyệt
$tong_da_duyet = layGiaTriThongKe(
    $conn,
    "
        SELECT COUNT(*) AS tong
        FROM tai_lieu
        WHERE trang_thai_duyet = 'da_duyet'
    "
);

// Tài liệu bị từ chối
$tong_tu_choi = layGiaTriThongKe(
    $conn,
    "
        SELECT COUNT(*) AS tong
        FROM tai_lieu
        WHERE trang_thai_duyet = 'tu_choi'
    "
);

// Tổng số sinh viên đang hoạt động
$tong_nguoi_dung = layGiaTriThongKe(
    $conn,
    "
        SELECT COUNT(*) AS tong
        FROM nguoi_dung
        WHERE vai_tro = 'sinh_vien'
          AND trang_thai = 'hoat_dong'
    "
);

// Tổng lượt tải tài liệu
$tong_luot_tai = layGiaTriThongKe(
    $conn,
    "
        SELECT COALESCE(SUM(luot_tai), 0) AS tong
        FROM tai_lieu
    "
);

/*
|--------------------------------------------------------------------------
| Lấy 5 tài liệu chờ duyệt mới nhất
|--------------------------------------------------------------------------
*/
$sql_tai_lieu_moi = "
    SELECT
        tl.ma_tai_lieu,
        tl.ten_tai_lieu,
        tl.ten_file_goc,
        tl.kich_thuoc_file,
        tl.ngay_tai_len,
        tl.trang_thai_duyet,

        nd.ho_ten AS ten_nguoi_dang,
        nd.ma_so_sinh_vien,

        hp.ten_hoc_phan,
        hp.ma_hoc_phan_truong,

        ltl.ten_loai_tai_lieu

    FROM tai_lieu tl

    LEFT JOIN nguoi_dung nd
        ON tl.ma_nguoi_dung = nd.ma_nguoi_dung

    LEFT JOIN hoc_phan hp
        ON tl.ma_hoc_phan = hp.ma_hoc_phan

    LEFT JOIN loai_tai_lieu ltl
        ON tl.ma_loai_tai_lieu = ltl.ma_loai_tai_lieu

    WHERE tl.trang_thai_duyet = 'cho_duyet'

    ORDER BY tl.ngay_tai_len DESC

    LIMIT 5
";

$result_tai_lieu_moi = mysqli_query($conn, $sql_tai_lieu_moi);

include "includes/admin-header.php";
include "includes/admin-sidebar.php";
?>

<main class="admin-main">
    <header class="admin-topbar">
        <div class="admin-topbar-left">
            <button
                type="button"
                class="admin-sidebar-toggle"
                id="adminSidebarToggle"
                aria-label="Mở hoặc thu gọn thanh điều hướng"
            >
                <i class="bi bi-list"></i>
            </button>

            <div>
                <h1>Tổng quan</h1>
                <p>
                    Theo dõi hoạt động và quản lý hệ thống học liệu số.
                </p>
            </div>
        </div>

        <div class="admin-account">
            <div class="admin-account-icon">
                <i class="bi bi-person-circle"></i>
            </div>

            <div class="admin-account-info">
                <strong>
                    <?php echo htmlspecialchars(
                        $_SESSION["ho_ten"] ?? "Quản trị viên"
                    ); ?>
                </strong>

                <span>Quản trị viên</span>
            </div>
        </div>
    </header>

    <div class="admin-content">
        <section class="admin-welcome">
            <div>
                <span class="admin-welcome-label">
                    CTU Learning Resources
                </span>

                <h2>
                    Xin chào,
                    <?php echo htmlspecialchars(
                        $_SESSION["ho_ten"] ?? "Quản trị viên"
                    ); ?>
                </h2>

                <p>
                    Hiện có
                    <strong><?php echo $tong_cho_duyet; ?></strong>
                    tài liệu đang chờ bạn kiểm duyệt.
                </p>
            </div>

            <a
                href="tailieu.php?trang_thai=cho_duyet"
                class="admin-primary-button"
            >
                <i class="bi bi-file-earmark-check"></i>
                Duyệt tài liệu
            </a>
        </section>

        <section class="admin-stat-grid">
            <a
                href="tailieu.php?trang_thai=cho_duyet"
                class="admin-stat-card admin-stat-warning"
            >
                <div class="admin-stat-icon">
                    <i class="bi bi-hourglass-split"></i>
                </div>

                <div class="admin-stat-content">
                    <span>Chờ duyệt</span>
                    <strong><?php echo number_format($tong_cho_duyet); ?></strong>
                    <small>Tài liệu cần xử lý</small>
                </div>
            </a>

            <a
                href="tailieu.php?trang_thai=da_duyet"
                class="admin-stat-card admin-stat-success"
            >
                <div class="admin-stat-icon">
                    <i class="bi bi-check-circle"></i>
                </div>

                <div class="admin-stat-content">
                    <span>Đã duyệt</span>
                    <strong><?php echo number_format($tong_da_duyet); ?></strong>
                    <small>Tài liệu đang hiển thị</small>
                </div>
            </a>

            <a
                href="tailieu.php?trang_thai=tu_choi"
                class="admin-stat-card admin-stat-danger"
            >
                <div class="admin-stat-icon">
                    <i class="bi bi-x-circle"></i>
                </div>

                <div class="admin-stat-content">
                    <span>Đã từ chối</span>
                    <strong><?php echo number_format($tong_tu_choi); ?></strong>
                    <small>Tài liệu không đạt yêu cầu</small>
                </div>
            </a>

            <a
                href="nguoidung.php"
                class="admin-stat-card admin-stat-primary"
            >
                <div class="admin-stat-icon">
                    <i class="bi bi-people"></i>
                </div>

                <div class="admin-stat-content">
                    <span>Người dùng</span>
                    <strong><?php echo number_format($tong_nguoi_dung); ?></strong>
                    <small>Sinh viên đang hoạt động</small>
                </div>
            </a>

            <div class="admin-stat-card admin-stat-info">
                <div class="admin-stat-icon">
                    <i class="bi bi-download"></i>
                </div>

                <div class="admin-stat-content">
                    <span>Lượt tải</span>
                    <strong><?php echo number_format($tong_luot_tai); ?></strong>
                    <small>Tổng lượt tải tài liệu</small>
                </div>
            </div>
        </section>

        <section class="admin-panel">
            <div class="admin-panel-header">
                <div>
                    <h2>
                        <i class="bi bi-clock-history"></i>
                        Tài liệu mới chờ duyệt
                    </h2>

                    <p>
                        Danh sách 5 tài liệu được gửi lên gần đây nhất.
                    </p>
                </div>

                <a
                    href="tailieu.php?trang_thai=cho_duyet"
                    class="admin-view-all"
                >
                    Xem tất cả
                    <i class="bi bi-chevron-right"></i>
                </a>
            </div>

            <?php if (
                $result_tai_lieu_moi
                && mysqli_num_rows($result_tai_lieu_moi) > 0
            ): ?>
                <div class="admin-table-wrapper">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Tài liệu</th>
                                <th>Người đăng</th>
                                <th>Học phần</th>
                                <th>Loại tài liệu</th>
                                <th>Ngày tải lên</th>
                                <th>Trạng thái</th>
                                <th class="admin-table-action">Thao tác</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php while (
                                $tai_lieu = mysqli_fetch_assoc(
                                    $result_tai_lieu_moi
                                )
                            ): ?>
                                <tr>
                                    <td>
                                        <div class="admin-document-cell">
                                            <div class="admin-document-icon">
                                                <i class="bi bi-file-earmark-text"></i>
                                            </div>

                                            <div>
                                                <strong>
                                                    <?php echo htmlspecialchars(
                                                        $tai_lieu["ten_tai_lieu"]
                                                    ); ?>
                                                </strong>

                                                <span>
                                                    <?php echo htmlspecialchars(
                                                        $tai_lieu["ten_file_goc"]
                                                    ); ?>
                                                </span>
                                            </div>
                                        </div>
                                    </td>

                                    <td>
                                        <strong>
                                            <?php echo htmlspecialchars(
                                                $tai_lieu["ten_nguoi_dang"]
                                                ?? "Không xác định"
                                            ); ?>
                                        </strong>

                                        <?php if (
                                            !empty(
                                                $tai_lieu["ma_so_sinh_vien"]
                                            )
                                        ): ?>
                                            <small class="admin-table-subtext">
                                                <?php echo htmlspecialchars(
                                                    $tai_lieu[
                                                        "ma_so_sinh_vien"
                                                    ]
                                                ); ?>
                                            </small>
                                        <?php endif; ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars(
                                            $tai_lieu["ten_hoc_phan"]
                                            ?? "Chưa xác định"
                                        ); ?>

                                        <?php if (
                                            !empty(
                                                $tai_lieu[
                                                    "ma_hoc_phan_truong"
                                                ]
                                            )
                                        ): ?>
                                            <small class="admin-table-subtext">
                                                <?php echo htmlspecialchars(
                                                    $tai_lieu[
                                                        "ma_hoc_phan_truong"
                                                    ]
                                                ); ?>
                                            </small>
                                        <?php endif; ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars(
                                            $tai_lieu["ten_loai_tai_lieu"]
                                            ?? "Chưa xác định"
                                        ); ?>
                                    </td>

                                    <td>
                                        <?php echo date(
                                            "d/m/Y H:i",
                                            strtotime(
                                                $tai_lieu["ngay_tai_len"]
                                            )
                                        ); ?>
                                    </td>

                                    <td>
                                        <span class="admin-status admin-status-pending">
                                            <i class="bi bi-clock"></i>
                                            Chờ duyệt
                                        </span>
                                    </td>

                                    <td class="admin-table-action">
                                        <a
                                            href="chitiettailieu.php?id=<?php echo intval(
                                                $tai_lieu["ma_tai_lieu"]
                                            ); ?>"
                                            class="admin-action-button"
                                            title="Xem và kiểm duyệt"
                                        >
                                            <i class="bi bi-eye"></i>
                                            Xem
                                        </a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="admin-empty-state">
                    <i class="bi bi-inbox"></i>

                    <h3>Không có tài liệu chờ duyệt</h3>

                    <p>
                        Tất cả tài liệu mới đã được xử lý.
                    </p>
                </div>
            <?php endif; ?>
        </section>

        <section class="admin-quick-grid">
            <a
                href="tailieu.php?trang_thai=cho_duyet"
                class="admin-quick-card"
            >
                <i class="bi bi-file-earmark-check"></i>

                <div>
                    <strong>Kiểm duyệt tài liệu</strong>
                    <span>Xem tài liệu đang chờ duyệt</span>
                </div>

                <i class="bi bi-chevron-right"></i>
            </a>

            <a href="nguoidung.php" class="admin-quick-card">
                <i class="bi bi-person-gear"></i>

                <div>
                    <strong>Quản lý người dùng</strong>
                    <span>Xem tài khoản trong hệ thống</span>
                </div>

                <i class="bi bi-chevron-right"></i>
            </a>

            <a href="hocphan.php" class="admin-quick-card">
                <i class="bi bi-journal-bookmark"></i>

                <div>
                    <strong>Quản lý học phần</strong>
                    <span>Thêm và cập nhật học phần</span>
                </div>

                <i class="bi bi-chevron-right"></i>
            </a>
        </section>
    </div>
</main>

<?php include "includes/admin-footer.php"; ?>