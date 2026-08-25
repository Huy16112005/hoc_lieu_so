<?php

require_once __DIR__ . "/includes/admin-auth.php";
require_once __DIR__ . "/../config/database.php";

$page_title = "Quản lý thảo luận";
$admin_page = "thao-luan";

$tu_khoa = trim($_GET["q"] ?? "");

$so_dong_moi_trang = 30;
$trang_hien_tai = intval($_GET["trang"] ?? 1);

if ($trang_hien_tai < 1) {
    $trang_hien_tai = 1;
}

$vi_tri_bat_dau = ($trang_hien_tai - 1) * $so_dong_moi_trang;

/*
|--------------------------------------------------------------------------
| Đếm tổng số bình luận (áp dụng bộ lọc tìm kiếm)
|--------------------------------------------------------------------------
*/
$sql_dem = "
    SELECT COUNT(*) AS tong
    FROM binh_luan bl
    LEFT JOIN nguoi_dung nd ON bl.ma_nguoi_dung = nd.ma_nguoi_dung
    LEFT JOIN tai_lieu tl ON bl.ma_tai_lieu = tl.ma_tai_lieu
    WHERE 1 = 1
";

$params_dem = [];
$params_dem_type = "";

if ($tu_khoa !== "") {
    $sql_dem .= "
        AND (
            bl.noi_dung LIKE ?
            OR nd.ho_ten LIKE ?
            OR tl.ten_tai_lieu LIKE ?
        )
    ";

    $search = "%" . $tu_khoa . "%";
    $params_dem_type .= "sss";
    $params_dem[] = $search;
    $params_dem[] = $search;
    $params_dem[] = $search;
}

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
$tong_binh_luan = intval(
    mysqli_fetch_assoc($result_dem)["tong"] ?? 0
);

$tong_so_trang = max(1, ceil($tong_binh_luan / $so_dong_moi_trang));

/*
|--------------------------------------------------------------------------
| Truy vấn danh sách bình luận
|--------------------------------------------------------------------------
*/
$sql = "
    SELECT
        bl.ma_binh_luan,
        bl.ma_binh_luan_cha,
        bl.noi_dung,
        bl.ngay_binh_luan,

        nd.ho_ten AS ten_nguoi_binh_luan,

        tl.ma_tai_lieu,
        tl.ten_tai_lieu

    FROM binh_luan bl

    LEFT JOIN nguoi_dung nd
        ON bl.ma_nguoi_dung = nd.ma_nguoi_dung

    LEFT JOIN tai_lieu tl
        ON bl.ma_tai_lieu = tl.ma_tai_lieu

    WHERE 1 = 1
";

$params = [];
$params_type = "";

if ($tu_khoa !== "") {
    $sql .= "
        AND (
            bl.noi_dung LIKE ?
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

$sql .= "
    ORDER BY bl.ngay_binh_luan DESC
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

function taoUrlThaoLuan(int $trang, string $tu_khoa = ""): string
{
    $query = ["trang" => $trang];

    if ($tu_khoa !== "") {
        $query["q"] = $tu_khoa;
    }

    return "thaoluan.php?" . http_build_query($query);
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
                <h1>Quản lý thảo luận</h1>
                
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

                <h2>Danh sách thảo luận</h2>

                <p>
                    Hiện có
                    <strong><?php echo $tong_binh_luan; ?></strong>
                    bình luận / phản hồi trong hệ thống.
                </p>
            </div>

            <div class="admin-document-summary-icon">
                <i class="bi bi-chat-left-text-fill"></i>
            </div>
        </section>

        <section class="admin-panel">
            <div class="admin-document-toolbar">
                <form
                    method="GET"
                    action="thaoluan.php"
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

                    <button type="submit">
                        Tìm kiếm
                    </button>

                    <?php if ($tu_khoa !== ""): ?>
                        <a
                            href="thaoluan.php"
                            class="admin-document-clear"
                        >
                            Xóa lọc
                        </a>
                    <?php endif; ?>
                </form>

                <span class="admin-document-result-count">
                    <?php echo $tong_binh_luan; ?>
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
                                <th>Nội dung</th>
                                <th>Người viết</th>
                                <th>Tài liệu</th>
                                <th>Loại</th>
                                <th>Ngày viết</th>
                                <th class="admin-table-action">
                                    Thao tác
                                </th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php while (
                                $bl = mysqli_fetch_assoc($result)
                            ): ?>
                                <tr
                                    data-comment-row
                                    data-ma-binh-luan="<?php echo intval(
                                        $bl["ma_binh_luan"]
                                    ); ?>"
                                >
                                    <td style="max-width: 320px;">
                                        <?php echo nl2br(htmlspecialchars(
                                            mb_strimwidth(
                                                $bl["noi_dung"],
                                                0,
                                                200,
                                                "..."
                                            )
                                        )); ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars(
                                            $bl["ten_nguoi_binh_luan"]
                                            ?? "Không xác định"
                                        ); ?>
                                    </td>

                                    <td>
                                        <?php if ($bl["ma_tai_lieu"]): ?>
                                            <a
                                                href="chitiettailieu.php?id=<?php echo intval(
                                                    $bl["ma_tai_lieu"]
                                                ); ?>"
                                            >
                                                <?php echo htmlspecialchars(
                                                    mb_strimwidth(
                                                        $bl["ten_tai_lieu"]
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
                                        <?php if (
                                            !empty($bl["ma_binh_luan_cha"])
                                        ): ?>
                                            <span class="admin-share-status private">
                                                <i class="bi bi-reply-fill"></i>
                                                Phản hồi
                                            </span>
                                        <?php else: ?>
                                            <span class="admin-share-status public">
                                                <i class="bi bi-chat-left-text"></i>
                                                Bình luận
                                            </span>
                                        <?php endif; ?>
                                    </td>

                                    <td>
                                        <?php echo date(
                                            "d/m/Y H:i",
                                            strtotime(
                                                $bl["ngay_binh_luan"]
                                            )
                                        ); ?>
                                    </td>

                                    <td class="admin-table-action">
                                        <button
                                            type="button"
                                            class="admin-action-button admin-action-danger"
                                            data-delete-comment
                                            data-ma-binh-luan="<?php echo intval(
                                                $bl["ma_binh_luan"]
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
                                href="<?php echo taoUrlThaoLuan(
                                    $i,
                                    $tu_khoa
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

                    <h3>Không tìm thấy bình luận</h3>

                    <p>
                        Không có bình luận phù hợp với tìm kiếm hiện tại.
                    </p>
                </div>
            <?php endif; ?>
        </section>
    </div>
</main>

<?php include "includes/admin-footer.php"; ?>