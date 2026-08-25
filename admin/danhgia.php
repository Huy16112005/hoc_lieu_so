<?php

require_once __DIR__ . "/includes/admin-auth.php";
require_once __DIR__ . "/../config/database.php";

$page_title = "Quản lý đánh giá";
$admin_page = "danh-gia";

$tu_khoa = trim($_GET["q"] ?? "");
$so_sao_loc = intval($_GET["so_sao"] ?? 0);

if ($so_sao_loc < 0 || $so_sao_loc > 5) {
    $so_sao_loc = 0;
}

$so_dong_moi_trang = 30;
$trang_hien_tai = intval($_GET["trang"] ?? 1);

if ($trang_hien_tai < 1) {
    $trang_hien_tai = 1;
}

$vi_tri_bat_dau = ($trang_hien_tai - 1) * $so_dong_moi_trang;

/*
|--------------------------------------------------------------------------
| Hàm dùng chung để thêm điều kiện lọc vào câu SQL
|--------------------------------------------------------------------------
*/
function themDieuKienLoc(
    string $tu_khoa,
    int $so_sao_loc,
    array &$params,
    string &$params_type
): string {
    $dieu_kien = "";

    if ($tu_khoa !== "") {
        $dieu_kien .= "
            AND (
                dg.noi_dung_nhan_xet LIKE ?
                OR nd.ho_ten LIKE ?
                OR tl.ten_tai_lieu LIKE ?
            )
        ";

        $search = "%" . $tu_khoa . "%";
        $params_type .= "sss";
        $params[] = $search;
        $params[] = $search;
        $params[] = $search;
    }

    if ($so_sao_loc > 0) {
        $dieu_kien .= " AND dg.so_sao = ?";
        $params_type .= "i";
        $params[] = $so_sao_loc;
    }

    return $dieu_kien;
}

/*
|--------------------------------------------------------------------------
| Đếm tổng số đánh giá (áp dụng bộ lọc)
|--------------------------------------------------------------------------
*/
$sql_dem = "
    SELECT COUNT(*) AS tong
    FROM danh_gia dg
    LEFT JOIN nguoi_dung nd ON dg.ma_nguoi_dung = nd.ma_nguoi_dung
    LEFT JOIN tai_lieu tl ON dg.ma_tai_lieu = tl.ma_tai_lieu
    WHERE 1 = 1
";

$params_dem = [];
$params_dem_type = "";

$sql_dem .= themDieuKienLoc(
    $tu_khoa,
    $so_sao_loc,
    $params_dem,
    $params_dem_type
);

$stmt_dem = mysqli_prepare($conn, $sql_dem);

if ($params_dem_type !== "") {
    mysqli_stmt_bind_param(
        $stmt_dem,
        $params_dem_type,
        ...$params_dem
    );
}

mysqli_stmt_execute($stmt_dem);
$result_dem = mysqli_stmt_get_result($stmt_dem);
$tong_danh_gia = intval(
    mysqli_fetch_assoc($result_dem)["tong"] ?? 0
);

$tong_so_trang = max(1, ceil($tong_danh_gia / $so_dong_moi_trang));

/*
|--------------------------------------------------------------------------
| Truy vấn danh sách đánh giá
|--------------------------------------------------------------------------
*/
$sql = "
    SELECT
        dg.ma_danh_gia,
        dg.so_sao,
        dg.noi_dung_nhan_xet,
        dg.ngay_danh_gia,
        dg.ngay_cap_nhat,

        nd.ho_ten AS ten_nguoi_danh_gia,

        tl.ma_tai_lieu,
        tl.ten_tai_lieu

    FROM danh_gia dg

    LEFT JOIN nguoi_dung nd
        ON dg.ma_nguoi_dung = nd.ma_nguoi_dung

    LEFT JOIN tai_lieu tl
        ON dg.ma_tai_lieu = tl.ma_tai_lieu

    WHERE 1 = 1
";

$params = [];
$params_type = "";

$sql .= themDieuKienLoc(
    $tu_khoa,
    $so_sao_loc,
    $params,
    $params_type
);

$sql .= "
    ORDER BY dg.ngay_danh_gia DESC
    LIMIT ? OFFSET ?
";

$params_type .= "ii";
$params[] = $so_dong_moi_trang;
$params[] = $vi_tri_bat_dau;

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param(
    $stmt,
    $params_type,
    ...$params
);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

// Điểm trung bình toàn hệ thống (không áp dụng bộ lọc)
$sql_trung_binh = "SELECT AVG(so_sao) AS trung_binh FROM danh_gia";
$result_trung_binh = mysqli_query($conn, $sql_trung_binh);
$diem_trung_binh = mysqli_fetch_assoc($result_trung_binh)["trung_binh"];

function taoUrlDanhGia(
    int $trang,
    string $tu_khoa = "",
    int $so_sao = 0
): string {
    $query = ["trang" => $trang];

    if ($tu_khoa !== "") {
        $query["q"] = $tu_khoa;
    }

    if ($so_sao > 0) {
        $query["so_sao"] = $so_sao;
    }

    return "danhgia.php?" . http_build_query($query);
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
                <h1>Quản lý đánh giá</h1>
            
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

                <h2>Danh sách đánh giá</h2>

                <p>
                    Hiện có
                    <strong><?php echo $tong_danh_gia; ?></strong>
                    đánh giá

                    
                </p>
            </div>

            <div class="admin-document-summary-icon">
                <i class="bi bi-star-fill"></i>
            </div>
        </section>

        <section class="admin-panel">
            <div class="admin-document-toolbar">
                <form
                    method="GET"
                    action="danhgia.php"
                    class="admin-document-search"
                >
                    <div class="admin-document-search-box">
                        <i class="bi bi-search"></i>

                        <input
                            type="text"
                            name="q"
                            placeholder="Tìm theo nội dung, người viết, tài liệu..."
                            value="<?php echo htmlspecialchars(
                                $tu_khoa
                            ); ?>"
                        >
                    </div>

                    <select name="so_sao">
                        <option value="0">Tất cả số sao</option>

                        <?php for ($i = 5; $i >= 1; $i--): ?>
                            <option
                                value="<?php echo $i; ?>"
                                <?php echo $so_sao_loc === $i
                                    ? "selected"
                                    : ""; ?>
                            >
                                <?php echo $i; ?> sao
                            </option>
                        <?php endfor; ?>
                    </select>

                    <button type="submit">
                        Tìm kiếm
                    </button>

                    <?php if (
                        $tu_khoa !== ""
                        || $so_sao_loc > 0
                    ): ?>
                        <a
                            href="danhgia.php"
                            class="admin-document-clear"
                        >
                            Xóa lọc
                        </a>
                    <?php endif; ?>
                </form>

                <span class="admin-document-result-count">
                    <?php echo $tong_danh_gia; ?>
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
                                <th>Số sao</th>
                                <th>Nhận xét</th>
                                <th>Người đánh giá</th>
                                <th>Tài liệu</th>
                                <th>Ngày đánh giá</th>
                                <th class="admin-table-action">
                                    Thao tác
                                </th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php while (
                                $dg = mysqli_fetch_assoc($result)
                            ): ?>
                                <tr
                                    data-rating-row
                                    data-ma-danh-gia="<?php echo intval(
                                        $dg["ma_danh_gia"]
                                    ); ?>"
                                >
                                    <td>
                                        <span style="
                                            color: #f5b301;
                                            white-space: nowrap;
                                            letter-spacing: 1px;
                                        ">
                                            <?php echo str_repeat(
                                                "★",
                                                intval($dg["so_sao"])
                                            ); ?><?php echo str_repeat(
                                                "☆",
                                                5 - intval($dg["so_sao"])
                                            ); ?>
                                        </span>
                                    </td>

                                    <td style="max-width: 280px;">
                                        <?php echo $dg["noi_dung_nhan_xet"]
                                            ? nl2br(htmlspecialchars(
                                                mb_strimwidth(
                                                    $dg["noi_dung_nhan_xet"],
                                                    0,
                                                    180,
                                                    "..."
                                                )
                                            ))
                                            : "<span class=\"admin-table-subtext\">Không có nhận xét</span>"; ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars(
                                            $dg["ten_nguoi_danh_gia"]
                                            ?? "Không xác định"
                                        ); ?>
                                    </td>

                                    <td>
                                        <?php if ($dg["ma_tai_lieu"]): ?>
                                            <a
                                                href="chitiettailieu.php?id=<?php echo intval(
                                                    $dg["ma_tai_lieu"]
                                                ); ?>"
                                            >
                                                <?php echo htmlspecialchars(
                                                    mb_strimwidth(
                                                        $dg["ten_tai_lieu"]
                                                        ?? "—",
                                                        0,
                                                        40,
                                                        "..."
                                                    )
                                                ); ?>
                                            </a>
                                        <?php else: ?>
                                            —
                                        <?php endif; ?>
                                    </td>

                                    <td>
                                        <?php echo date(
                                            "d/m/Y H:i",
                                            strtotime(
                                                $dg["ngay_danh_gia"]
                                            )
                                        ); ?>
                                    </td>

                                    <td class="admin-table-action">
                                        <button
                                            type="button"
                                            class="admin-action-button admin-action-danger"
                                            data-delete-rating
                                            data-ma-danh-gia="<?php echo intval(
                                                $dg["ma_danh_gia"]
                                            ); ?>"
                                        >
                                            <i class="bi bi-trash3"></i>
                                            Xóa
                                        </button>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>

                <?php if ($tong_so_trang > 1): ?>
                    <div class="admin-pagination">
                        <?php for ($i = 1; $i <= $tong_so_trang; $i++): ?>
                            <a
                                href="<?php echo taoUrlDanhGia(
                                    $i,
                                    $tu_khoa,
                                    $so_sao_loc
                                ); ?>"
                                class="<?php echo $i === $trang_hien_tai
                                    ? "active"
                                    : ""; ?>"
                            >
                                <?php echo $i; ?>
                            </a>
                        <?php endfor; ?>
                    </div>
                <?php endif; ?>
            <?php else: ?>
                <div class="admin-empty-state">
                    <i class="bi bi-inbox"></i>

                    <h3>Không tìm thấy đánh giá</h3>

                    <p>
                        Không có đánh giá phù hợp với tìm kiếm hiện tại.
                    </p>
                </div>
            <?php endif; ?>
        </section>
    </div>
</main>

<?php include "includes/admin-footer.php"; ?>