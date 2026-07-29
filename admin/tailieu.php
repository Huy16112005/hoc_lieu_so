<?php

require_once __DIR__ . "/includes/admin-auth.php";
require_once __DIR__ . "/../config/database.php";

$page_title = "Quản lý tài liệu";
$admin_page = "documents";

$trang_thai = $_GET["trang_thai"] ?? "tat_ca";
$tu_khoa = trim($_GET["q"] ?? "");

$cac_trang_thai_hop_le = [
    "tat_ca",
    "cho_duyet",
    "da_duyet",
    "tu_choi"
];

if (!in_array($trang_thai, $cac_trang_thai_hop_le, true)) {
    $trang_thai = "tat_ca";
}

/*
|--------------------------------------------------------------------------
| Lấy số lượng theo từng trạng thái
|--------------------------------------------------------------------------
*/
function demTaiLieuTheoTrangThai(
    mysqli $conn,
    ?string $trang_thai = null
): int {
    if ($trang_thai === null) {
        $sql = "SELECT COUNT(*) AS tong FROM tai_lieu";
        $result = mysqli_query($conn, $sql);
    } else {
        $sql = "
            SELECT COUNT(*) AS tong
            FROM tai_lieu
            WHERE trang_thai_duyet = ?
        ";

        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "s", $trang_thai);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
    }

    if (!$result) {
        return 0;
    }

    $row = mysqli_fetch_assoc($result);

    return intval($row["tong"] ?? 0);
}

$tong_tat_ca = demTaiLieuTheoTrangThai($conn);
$tong_cho_duyet = demTaiLieuTheoTrangThai($conn, "cho_duyet");
$tong_da_duyet = demTaiLieuTheoTrangThai($conn, "da_duyet");
$tong_tu_choi = demTaiLieuTheoTrangThai($conn, "tu_choi");

/*
|--------------------------------------------------------------------------
| Truy vấn danh sách tài liệu
|--------------------------------------------------------------------------
*/
$sql = "
    SELECT
        tl.ma_tai_lieu,
        tl.ten_tai_lieu,
        tl.ten_file_goc,
        tl.dinh_dang_file,
        tl.kich_thuoc_file,
        tl.ngay_tai_len,
        tl.trang_thai_duyet,
        tl.che_do_chia_se,
        tl.ly_do_tu_choi,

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

    WHERE 1 = 1
";

$params = [];
$params_type = "";

if ($trang_thai !== "tat_ca") {
    $sql .= " AND tl.trang_thai_duyet = ?";
    $params_type .= "s";
    $params[] = $trang_thai;
}

if ($tu_khoa !== "") {
    $sql .= "
        AND (
            tl.ten_tai_lieu LIKE ?
            OR tl.ten_file_goc LIKE ?
            OR nd.ho_ten LIKE ?
            OR nd.ma_so_sinh_vien LIKE ?
            OR hp.ten_hoc_phan LIKE ?
            OR hp.ma_hoc_phan_truong LIKE ?
        )
    ";

    $search = "%" . $tu_khoa . "%";

    $params_type .= "ssssss";

    for ($i = 0; $i < 6; $i++) {
        $params[] = $search;
    }
}

$sql .= " ORDER BY tl.ngay_tai_len DESC";

$stmt = mysqli_prepare($conn, $sql);

if ($params_type !== "") {
    mysqli_stmt_bind_param(
        $stmt,
        $params_type,
        ...$params
    );
}

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

function formatFileSizeAdmin($bytes): string
{
    $bytes = (int) $bytes;

    if ($bytes >= 1048576) {
        return round($bytes / 1048576, 1) . " MB";
    }

    return round($bytes / 1024, 1) . " KB";
}

function taoUrlTaiLieu(
    string $trang_thai,
    string $tu_khoa = ""
): string {
    $query = [
        "trang_thai" => $trang_thai
    ];

    if ($tu_khoa !== "") {
        $query["q"] = $tu_khoa;
    }

    return "tailieu.php?" . http_build_query($query);
}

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
                <h1>Quản lý tài liệu</h1>
                <p>
                    Theo dõi và kiểm duyệt tài liệu trong hệ thống.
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
        <section class="admin-document-summary">
            <div>
                <span class="admin-document-summary-label">
                    CTU Learning Resources
                </span>

                <h2>Danh sách tài liệu</h2>

                <p>
                    Kiểm tra trạng thái và xử lý các tài liệu được tải lên.
                </p>
            </div>

            <div class="admin-document-summary-icon">
                <i class="bi bi-file-earmark-text"></i>
            </div>
        </section>

        <section class="admin-document-tabs">
            <a
                href="<?php echo taoUrlTaiLieu(
                    "tat_ca",
                    $tu_khoa
                ); ?>"
                class="<?php echo $trang_thai === "tat_ca"
                    ? "active"
                    : ""; ?>"
            >
                <i class="bi bi-collection"></i>
                Tất cả
                <span><?php echo $tong_tat_ca; ?></span>
            </a>

            <a
                href="<?php echo taoUrlTaiLieu(
                    "cho_duyet",
                    $tu_khoa
                ); ?>"
                class="<?php echo $trang_thai === "cho_duyet"
                    ? "active"
                    : ""; ?>"
            >
                <i class="bi bi-hourglass-split"></i>
                Chờ duyệt
                <span><?php echo $tong_cho_duyet; ?></span>
            </a>

            <a
                href="<?php echo taoUrlTaiLieu(
                    "da_duyet",
                    $tu_khoa
                ); ?>"
                class="<?php echo $trang_thai === "da_duyet"
                    ? "active"
                    : ""; ?>"
            >
                <i class="bi bi-check-circle"></i>
                Đã duyệt
                <span><?php echo $tong_da_duyet; ?></span>
            </a>

            <a
                href="<?php echo taoUrlTaiLieu(
                    "tu_choi",
                    $tu_khoa
                ); ?>"
                class="<?php echo $trang_thai === "tu_choi"
                    ? "active"
                    : ""; ?>"
            >
                <i class="bi bi-x-circle"></i>
                Đã từ chối
                <span><?php echo $tong_tu_choi; ?></span>
            </a>
        </section>

        <section class="admin-panel">
            <div class="admin-document-toolbar">
                <form
                    method="GET"
                    action="tailieu.php"
                    class="admin-document-search"
                >
                    <input
                        type="hidden"
                        name="trang_thai"
                        value="<?php echo htmlspecialchars(
                            $trang_thai
                        ); ?>"
                    >

                    <div class="admin-document-search-box">
                        <i class="bi bi-search"></i>

                        <input
                            type="text"
                            name="q"
                            placeholder="Tìm theo tên tài liệu, người đăng, học phần..."
                            value="<?php echo htmlspecialchars(
                                $tu_khoa
                            ); ?>"
                        >
                    </div>

                    <button type="submit">
                        Tìm kiếm
                    </button>

                    <?php if ($tu_khoa !== ""): ?>
                        <a
                            href="<?php echo taoUrlTaiLieu(
                                $trang_thai
                            ); ?>"
                            class="admin-document-clear"
                        >
                            Xóa lọc
                        </a>
                    <?php endif; ?>
                </form>

                <span class="admin-document-result-count">
                    <?php echo mysqli_num_rows($result); ?>
                    kết quả
                </span>
            </div>

            <?php if (
                $result
                && mysqli_num_rows($result) > 0
            ): ?>
                <div class="admin-table-wrapper">
                    <table class="admin-table admin-document-table">
                        <thead>
                            <tr>
                                <th>Tài liệu</th>
                                <th>Người đăng</th>
                                <th>Học phần</th>
                                <th>Loại tài liệu</th>
                                <th>Chia sẻ</th>
                                <th>Ngày tải lên</th>
                                <th>Trạng thái</th>
                                <th class="admin-table-action">
                                    Thao tác
                                </th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php while (
                                $tai_lieu = mysqli_fetch_assoc($result)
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

                                                <small>
                                                    <?php echo strtoupper(
                                                        htmlspecialchars(
                                                            $tai_lieu[
                                                                "dinh_dang_file"
                                                            ]
                                                        )
                                                    ); ?>
                                                    ·
                                                    <?php echo formatFileSizeAdmin(
                                                        $tai_lieu[
                                                            "kich_thuoc_file"
                                                        ]
                                                    ); ?>
                                                </small>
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

                                        <small class="admin-table-subtext">
                                            <?php echo htmlspecialchars(
                                                $tai_lieu[
                                                    "ma_so_sinh_vien"
                                                ]
                                                ?? "Không có MSSV"
                                            ); ?>
                                        </small>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars(
                                            $tai_lieu["ten_hoc_phan"]
                                            ?? "Chưa xác định"
                                        ); ?>

                                        <small class="admin-table-subtext">
                                            <?php echo htmlspecialchars(
                                                $tai_lieu[
                                                    "ma_hoc_phan_truong"
                                                ]
                                                ?? ""
                                            ); ?>
                                        </small>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars(
                                            $tai_lieu[
                                                "ten_loai_tai_lieu"
                                            ]
                                            ?? "Chưa xác định"
                                        ); ?>
                                    </td>

                                    <td>
                                        <?php if (
                                            $tai_lieu[
                                                "che_do_chia_se"
                                            ] === "cong_khai"
                                        ): ?>
                                            <span class="admin-share-status public">
                                                <i class="bi bi-globe2"></i>
                                                Công khai
                                            </span>
                                        <?php else: ?>
                                            <span class="admin-share-status private">
                                                <i class="bi bi-lock-fill"></i>
                                                Riêng tư
                                            </span>
                                        <?php endif; ?>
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
                                        <?php if (
                                            $tai_lieu[
                                                "trang_thai_duyet"
                                            ] === "cho_duyet"
                                        ): ?>
                                            <span class="admin-status admin-status-pending">
                                                <i class="bi bi-clock"></i>
                                                Chờ duyệt
                                            </span>

                                        <?php elseif (
                                            $tai_lieu[
                                                "trang_thai_duyet"
                                            ] === "da_duyet"
                                        ): ?>
                                            <span class="admin-status admin-status-approved">
                                                <i class="bi bi-check-circle"></i>
                                                Đã duyệt
                                            </span>

                                        <?php else: ?>
                                            <span class="admin-status admin-status-rejected">
                                                <i class="bi bi-x-circle"></i>
                                                Đã từ chối
                                            </span>
                                        <?php endif; ?>
                                    </td>

                                    <td class="admin-table-action">
                                        <a
                                            href="chitiettailieu.php?id=<?php
                                                echo intval(
                                                    $tai_lieu[
                                                        "ma_tai_lieu"
                                                    ]
                                                );
                                            ?>"
                                            class="admin-action-button"
                                        >
                                            <i class="bi bi-eye"></i>
                                            Xem
                                        </a>
                                    </td>
                                </tr>

                                <?php if (
                                    $tai_lieu[
                                        "trang_thai_duyet"
                                    ] === "tu_choi"
                                    && !empty(
                                        $tai_lieu["ly_do_tu_choi"]
                                    )
                                ): ?>
                                    <tr class="admin-rejection-row">
                                        <td colspan="8">
                                            <div class="admin-rejection-note">
                                                <i class="bi bi-info-circle"></i>

                                                <div>
                                                    <strong>
                                                        Lý do từ chối
                                                    </strong>

                                                    <span>
                                                        <?php echo nl2br(
                                                            htmlspecialchars(
                                                                $tai_lieu[
                                                                    "ly_do_tu_choi"
                                                                ]
                                                            )
                                                        ); ?>
                                                    </span>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="admin-empty-state">
                    <i class="bi bi-inbox"></i>

                    <h3>Không tìm thấy tài liệu</h3>

                    <p>
                        Không có tài liệu phù hợp với bộ lọc hiện tại.
                    </p>
                </div>
            <?php endif; ?>
        </section>
    </div>
</main>

<?php include "includes/admin-footer.php"; ?>