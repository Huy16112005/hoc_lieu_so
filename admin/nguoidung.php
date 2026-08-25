<?php

require_once __DIR__ . "/includes/admin-auth.php";
require_once __DIR__ . "/../config/database.php";

$page_title = "Quản lý người dùng";
$admin_page = "nguoi-dung";

$trang_thai = $_GET["trang_thai"] ?? "tat_ca";
$vai_tro = $_GET["vai_tro"] ?? "tat_ca";
$tu_khoa = trim($_GET["q"] ?? "");

$cac_trang_thai_hop_le = ["tat_ca", "hoat_dong", "bi_khoa"];
$cac_vai_tro_hop_le = ["tat_ca", "sinh_vien", "quan_tri_vien"];

if (!in_array($trang_thai, $cac_trang_thai_hop_le, true)) {
    $trang_thai = "tat_ca";
}

if (!in_array($vai_tro, $cac_vai_tro_hop_le, true)) {
    $vai_tro = "tat_ca";
}

/*
|--------------------------------------------------------------------------
| Đếm số lượng người dùng theo trạng thái
|--------------------------------------------------------------------------
*/
function demNguoiDungTheoTrangThai(
    mysqli $conn,
    ?string $trang_thai = null
): int {
    if ($trang_thai === null) {
        $sql = "SELECT COUNT(*) AS tong FROM nguoi_dung";
        $result = mysqli_query($conn, $sql);
    } else {
        $sql = "
            SELECT COUNT(*) AS tong
            FROM nguoi_dung
            WHERE trang_thai = ?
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

$tong_tat_ca = demNguoiDungTheoTrangThai($conn);
$tong_hoat_dong = demNguoiDungTheoTrangThai($conn, "hoat_dong");
$tong_bi_khoa = demNguoiDungTheoTrangThai($conn, "bi_khoa");

/*
|--------------------------------------------------------------------------
| Truy vấn danh sách người dùng
|--------------------------------------------------------------------------
*/
$sql = "
    SELECT
        nd.ma_nguoi_dung,
        nd.ho_ten,
        nd.email,
        nd.ma_so_sinh_vien,
        nd.khoa_hoc,
        nd.vai_tro,
        nd.trang_thai,
        nd.ngay_tao,

        ng.ten_nganh,
        ng.khoa

    FROM nguoi_dung nd

    LEFT JOIN nganh ng
        ON nd.ma_nganh = ng.ma_nganh

    WHERE 1 = 1
";

$params = [];
$params_type = "";

if ($trang_thai !== "tat_ca") {
    $sql .= " AND nd.trang_thai = ?";
    $params_type .= "s";
    $params[] = $trang_thai;
}

if ($vai_tro !== "tat_ca") {
    $sql .= " AND nd.vai_tro = ?";
    $params_type .= "s";
    $params[] = $vai_tro;
}

if ($tu_khoa !== "") {
    $sql .= "
        AND (
            nd.ho_ten LIKE ?
            OR nd.email LIKE ?
            OR nd.ma_so_sinh_vien LIKE ?
        )
    ";

    $search = "%" . $tu_khoa . "%";

    $params_type .= "sss";

    for ($i = 0; $i < 3; $i++) {
        $params[] = $search;
    }
}

$sql .= " ORDER BY nd.ngay_tao DESC";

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

function taoUrlNguoiDung(
    string $trang_thai,
    string $vai_tro,
    string $tu_khoa = ""
): string {
    $query = [
        "trang_thai" => $trang_thai,
        "vai_tro" => $vai_tro
    ];

    if ($tu_khoa !== "") {
        $query["q"] = $tu_khoa;
    }

    return "nguoidung.php?" . http_build_query($query);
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
                <h1>Quản lý người dùng</h1>
                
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

                <h2>Danh sách người dùng</h2>

                <p>
                    Quản lý tài khoản sinh viên và quản trị viên trong hệ thống.
                </p>
            </div>

            <div class="admin-document-summary-icon">
                <i class="bi bi-people-fill"></i>
            </div>
        </section>

        <section class="admin-document-tabs">
            <a
                href="<?php echo taoUrlNguoiDung(
                    "tat_ca",
                    $vai_tro,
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
                href="<?php echo taoUrlNguoiDung(
                    "hoat_dong",
                    $vai_tro,
                    $tu_khoa
                ); ?>"
                class="<?php echo $trang_thai === "hoat_dong"
                    ? "active"
                    : ""; ?>"
            >
                <i class="bi bi-check-circle"></i>
                Hoạt động
                <span><?php echo $tong_hoat_dong; ?></span>
            </a>

            <a
                href="<?php echo taoUrlNguoiDung(
                    "bi_khoa",
                    $vai_tro,
                    $tu_khoa
                ); ?>"
                class="<?php echo $trang_thai === "bi_khoa"
                    ? "active"
                    : ""; ?>"
            >
                <i class="bi bi-lock-fill"></i>
                Bị khóa
                <span><?php echo $tong_bi_khoa; ?></span>
            </a>
        </section>

        <section class="admin-panel">
            <div class="admin-document-toolbar">
                <form
                    method="GET"
                    action="nguoidung.php"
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
                            placeholder="Tìm theo họ tên, email, MSSV..."
                            value="<?php echo htmlspecialchars(
                                $tu_khoa
                            ); ?>"
                        >
                    </div>

                    <select name="vai_tro">
                        <option
                            value="tat_ca"
                            <?php echo $vai_tro === "tat_ca"
                                ? "selected"
                                : ""; ?>
                        >
                            Tất cả vai trò
                        </option>

                        <option
                            value="sinh_vien"
                            <?php echo $vai_tro === "sinh_vien"
                                ? "selected"
                                : ""; ?>
                        >
                            Sinh viên
                        </option>

                        <option
                            value="quan_tri_vien"
                            <?php echo $vai_tro === "quan_tri_vien"
                                ? "selected"
                                : ""; ?>
                        >
                            Quản trị viên
                        </option>
                    </select>

                    <button type="submit">
                        Tìm kiếm
                    </button>

                    <?php if ($tu_khoa !== "" || $vai_tro !== "tat_ca"): ?>
                        <a
                            href="<?php echo taoUrlNguoiDung(
                                $trang_thai,
                                "tat_ca"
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
                                <th>Người dùng</th>
                                <th>MSSV</th>
                                <th>Ngành</th>
                                <th>Khóa học</th>
                                <th>Vai trò</th>
                                <th>Ngày tạo</th>
                                <th>Trạng thái</th>
                                <th class="admin-table-action">
                                    Thao tác
                                </th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php while (
                                $nguoi_dung = mysqli_fetch_assoc($result)
                            ): ?>
                                <tr
                                    data-user-row
                                    data-ma-nguoi-dung="<?php echo intval(
                                        $nguoi_dung["ma_nguoi_dung"]
                                    ); ?>"
                                >
                                    <td>
                                        <div class="admin-document-cell">
                                            <div class="admin-document-icon">
                                                <i class="bi bi-person-fill"></i>
                                            </div>

                                            <div>
                                                <strong>
                                                    <?php echo htmlspecialchars(
                                                        $nguoi_dung["ho_ten"]
                                                    ); ?>
                                                </strong>

                                                <span>
                                                    <?php echo htmlspecialchars(
                                                        $nguoi_dung["email"]
                                                    ); ?>
                                                </span>
                                            </div>
                                        </div>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars(
                                            $nguoi_dung["ma_so_sinh_vien"]
                                            ?? "—"
                                        ); ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars(
                                            $nguoi_dung["ten_nganh"]
                                            ?? "—"
                                        ); ?>

                                        <?php if (
                                            !empty($nguoi_dung["khoa"])
                                        ): ?>
                                            <small class="admin-table-subtext">
                                                <?php echo htmlspecialchars(
                                                    $nguoi_dung["khoa"]
                                                ); ?>
                                            </small>
                                        <?php endif; ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars(
                                            $nguoi_dung["khoa_hoc"]
                                            ?? "—"
                                        ); ?>
                                    </td>

                                    <td>
                                        <?php if (
                                            $nguoi_dung["vai_tro"]
                                            === "quan_tri_vien"
                                        ): ?>
                                            <span class="admin-share-status public">
                                                <i class="bi bi-person-fill-gear"></i>
                                                Quản trị viên
                                            </span>
                                        <?php else: ?>
                                            <span class="admin-share-status private">
                                                <i class="bi bi-mortarboard-fill"></i>
                                                Sinh viên
                                            </span>
                                        <?php endif; ?>
                                    </td>

                                    <td>
                                        <?php echo date(
                                            "d/m/Y",
                                            strtotime(
                                                $nguoi_dung["ngay_tao"]
                                            )
                                        ); ?>
                                    </td>

                                    <td data-user-status-cell>
                                        <?php if (
                                            $nguoi_dung["trang_thai"]
                                            === "hoat_dong"
                                        ): ?>
                                            <span class="admin-status admin-status-approved">
                                                <i class="bi bi-check-circle"></i>
                                                Hoạt động
                                            </span>
                                        <?php else: ?>
                                            <span class="admin-status admin-status-rejected">
                                                <i class="bi bi-lock-fill"></i>
                                                Bị khóa
                                            </span>
                                        <?php endif; ?>
                                    </td>

                                    <td
                                        class="admin-table-action"
                                        data-user-action-cell
                                    >
                                        <?php if (
                                            intval($nguoi_dung["ma_nguoi_dung"])
                                            === intval(
                                                $_SESSION["ma_nguoi_dung"]
                                                ?? 0
                                            )
                                        ): ?>
                                            <span class="admin-table-subtext">
                                                Tài khoản của bạn
                                            </span>
                                        <?php elseif (
                                            $nguoi_dung["trang_thai"]
                                            === "hoat_dong"
                                        ): ?>
                                            <button
                                                type="button"
                                                class="admin-action-button admin-action-danger"
                                                data-toggle-user-status
                                                data-ma-nguoi-dung="<?php echo intval(
                                                    $nguoi_dung["ma_nguoi_dung"]
                                                ); ?>"
                                                data-trang-thai-moi="bi_khoa"
                                                data-ten-nguoi-dung="<?php echo htmlspecialchars(
                                                    $nguoi_dung["ho_ten"]
                                                ); ?>"
                                            >
                                                <i class="bi bi-lock-fill"></i>
                                                Khóa
                                            </button>
                                        <?php else: ?>
                                            <button
                                                type="button"
                                                class="admin-action-button"
                                                data-toggle-user-status
                                                data-ma-nguoi-dung="<?php echo intval(
                                                    $nguoi_dung["ma_nguoi_dung"]
                                                ); ?>"
                                                data-trang-thai-moi="hoat_dong"
                                                data-ten-nguoi-dung="<?php echo htmlspecialchars(
                                                    $nguoi_dung["ho_ten"]
                                                ); ?>"
                                            >
                                                <i class="bi bi-unlock-fill"></i>
                                                Mở khóa
                                            </button>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="admin-empty-state">
                    <i class="bi bi-inbox"></i>

                    <h3>Không tìm thấy người dùng</h3>

                    <p>
                        Không có người dùng phù hợp với bộ lọc hiện tại.
                    </p>
                </div>
            <?php endif; ?>
        </section>
    </div>
</main>

<?php include "includes/admin-footer.php"; ?>