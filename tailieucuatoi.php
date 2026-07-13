<?php
include "includes/auth.php";
include "config/database.php";

$ma_nguoi_dung = $_SESSION["ma_nguoi_dung"];
$tu_khoa = isset($_GET["q"]) ? trim($_GET["q"]) : "";
$loc = isset($_GET["loc"]) ? $_GET["loc"] : "tat_ca";
$thong_bao = $_SESSION["flash_success"] ?? "";
$loi = $_SESSION["flash_error"] ?? "";

unset($_SESSION["flash_success"], $_SESSION["flash_error"]);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $hanh_dong = $_POST["hanh_dong"] ?? "";
    $ma_tai_lieu = isset($_POST["ma_tai_lieu"])
        ? intval($_POST["ma_tai_lieu"])
        : 0;

    $sql_check = "
        SELECT *
        FROM tai_lieu
        WHERE ma_tai_lieu = ?
          AND ma_nguoi_dung = ?
    ";

    $stmt_check = mysqli_prepare($conn, $sql_check);
    mysqli_stmt_bind_param(
        $stmt_check,
        "ii",
        $ma_tai_lieu,
        $ma_nguoi_dung
    );
    mysqli_stmt_execute($stmt_check);

    $result_check = mysqli_stmt_get_result($stmt_check);
    $tai_lieu_check = mysqli_fetch_assoc($result_check);

    if (!$tai_lieu_check) {
        $_SESSION["flash_error"] =
            "Bạn không có quyền thao tác với tài liệu này.";

        header("Location: tailieucuatoi.php");
        exit();
    }

    if ($hanh_dong === "doi_che_do") {
        $che_do_moi =
            $tai_lieu_check["che_do_chia_se"] === "cong_khai"
            ? "rieng_tu"
            : "cong_khai";

        $sql_update = "
            UPDATE tai_lieu
            SET che_do_chia_se = ?
            WHERE ma_tai_lieu = ?
              AND ma_nguoi_dung = ?
        ";

        $stmt_update = mysqli_prepare($conn, $sql_update);
        mysqli_stmt_bind_param(
            $stmt_update,
            "sii",
            $che_do_moi,
            $ma_tai_lieu,
            $ma_nguoi_dung
        );

        if (mysqli_stmt_execute($stmt_update)) {
            $ten_che_do =
                $che_do_moi === "cong_khai"
                ? "công khai"
                : "riêng tư";

            $_SESSION["flash_success"] =
                "Đã chuyển tài liệu sang chế độ " . $ten_che_do . ".";
        } else {
            $_SESSION["flash_error"] =
                "Không thể cập nhật chế độ chia sẻ.";
        }

        header("Location: tailieucuatoi.php");
        exit();
    }

    if ($hanh_dong === "xoa") {
        $duong_dan_file = $tai_lieu_check["ten_file_luu"];

        $sql_delete = "
            DELETE FROM tai_lieu
            WHERE ma_tai_lieu = ?
              AND ma_nguoi_dung = ?
        ";

        $stmt_delete = mysqli_prepare($conn, $sql_delete);
        mysqli_stmt_bind_param(
            $stmt_delete,
            "ii",
            $ma_tai_lieu,
            $ma_nguoi_dung
        );

        if (mysqli_stmt_execute($stmt_delete)) {
            if (is_file($duong_dan_file)) {
                unlink($duong_dan_file);
            }

            $_SESSION["flash_success"] =
                "Đã xóa tài liệu.";
        } else {
            $_SESSION["flash_error"] =
                "Không thể xóa tài liệu.";
        }

        header("Location: tailieucuatoi.php");
        exit();
    }

    $_SESSION["flash_error"] = "Thao tác không hợp lệ.";
    header("Location: tailieucuatoi.php");
    exit();
}

$sql_thong_ke = "
    SELECT
        COUNT(*) AS tong_tai_lieu,
        SUM(CASE WHEN che_do_chia_se = 'cong_khai' THEN 1 ELSE 0 END) AS tong_cong_khai,
        SUM(CASE WHEN che_do_chia_se = 'rieng_tu' THEN 1 ELSE 0 END) AS tong_rieng_tu,
        COALESCE(SUM(luot_xem), 0) AS tong_luot_xem,
        COALESCE(SUM(luot_tai), 0) AS tong_luot_tai
    FROM tai_lieu
    WHERE ma_nguoi_dung = ?
";

$stmt_tk = mysqli_prepare($conn, $sql_thong_ke);
mysqli_stmt_bind_param($stmt_tk, "i", $ma_nguoi_dung);
mysqli_stmt_execute($stmt_tk);
$result_tk = mysqli_stmt_get_result($stmt_tk);
$thong_ke = mysqli_fetch_assoc($result_tk);

$sql = "
    SELECT 
        tl.*,
        hp.ten_hoc_phan,
        hp.ma_hoc_phan_truong,
        ltl.ten_loai_tai_lieu,
        ROUND(AVG(dg.so_sao), 1) AS diem_trung_binh,
        COUNT(DISTINCT dg.ma_danh_gia) AS so_luot_danh_gia
    FROM tai_lieu tl
    LEFT JOIN hoc_phan hp ON tl.ma_hoc_phan = hp.ma_hoc_phan
    LEFT JOIN loai_tai_lieu ltl ON tl.ma_loai_tai_lieu = ltl.ma_loai_tai_lieu
    LEFT JOIN danh_gia dg ON tl.ma_tai_lieu = dg.ma_tai_lieu
    WHERE tl.ma_nguoi_dung = ?
";

$params_type = "i";
$params = [$ma_nguoi_dung];

if ($tu_khoa != "") {
    $sql .= " AND (tl.ten_tai_lieu LIKE ? OR tl.mo_ta LIKE ? OR hp.ten_hoc_phan LIKE ?)";
    $search = "%" . $tu_khoa . "%";
    $params_type .= "sss";
    $params[] = $search;
    $params[] = $search;
    $params[] = $search;
}

if ($loc == "cong_khai") {
    $sql .= " AND tl.che_do_chia_se = 'cong_khai'";
}

if ($loc == "rieng_tu") {
    $sql .= " AND tl.che_do_chia_se = 'rieng_tu'";
}

$sql .= "
    GROUP BY tl.ma_tai_lieu
    ORDER BY tl.ngay_tai_len DESC
";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, $params_type, ...$params);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

function formatFileSize($bytes): string
{
    $bytes = (int)$bytes;

    if ($bytes >= 1048576) {
        return round($bytes / 1048576, 1) . " MB";
    }

    return round($bytes / 1024, 1) . " KB";
}

include "includes/header.php";
include "includes/navbar.php";
?>

<div class="container">
    <div class="card">
        <div class="mydoc-header">
            <div>
                <h2>Kho học liệu của tôi</h2>
            </div>

            <a href="upload.php" class="mydoc-upload-btn">+ Tải lên tài liệu</a>
        </div>

        <div class="mydoc-stats">
            <div class="mydoc-stat-card">
                <span>📚</span>
                <strong><?php echo $thong_ke["tong_tai_lieu"] ?? 0; ?></strong>
                <p>Tài liệu</p>
            </div>

            <div class="mydoc-stat-card">
                <span>🌐</span>
                <strong><?php echo $thong_ke["tong_cong_khai"] ?? 0; ?></strong>
                <p>Công khai</p>
            </div>

            <div class="mydoc-stat-card">
                <span>🔒</span>
                <strong><?php echo $thong_ke["tong_rieng_tu"] ?? 0; ?></strong>
                <p>Riêng tư</p>
            </div>

            <div class="mydoc-stat-card">
                <span>👁</span>
                <strong><?php echo $thong_ke["tong_luot_xem"] ?? 0; ?></strong>
                <p>Lượt xem</p>
            </div>

            <div class="mydoc-stat-card">
                <span>⬇</span>
                <strong><?php echo $thong_ke["tong_luot_tai"] ?? 0; ?></strong>
                <p>Lượt tải</p>
            </div>
        </div>

        <div class="mydoc-toolbar">
            <form method="GET" action="tailieucuatoi.php" class="search-form">
                <input type="text" name="q" placeholder="Tìm tài liệu của tôi..." value="<?php echo htmlspecialchars($tu_khoa); ?>">
                <input type="hidden" name="loc" value="<?php echo htmlspecialchars($loc); ?>">
                <button type="submit">Tìm kiếm</button>
            </form>

            <form method="GET" action="tailieucuatoi.php" class="mydoc-filter-form">
                <input type="hidden" name="q" value="<?php echo htmlspecialchars($tu_khoa); ?>">

                <select name="loc" onchange="this.form.submit()">
                    <option value="tat_ca" <?php echo $loc == "tat_ca" ? "selected" : ""; ?>>
                        Tất cả tài liệu
                    </option>

                    <option value="cong_khai" <?php echo $loc == "cong_khai" ? "selected" : ""; ?>>
                        Công khai
                    </option>

                    <option value="rieng_tu" <?php echo $loc == "rieng_tu" ? "selected" : ""; ?>>
                        Riêng tư
                    </option>
                </select>
            </form>
        </div>

        <?php if (mysqli_num_rows($result) > 0): ?>
            <div class="mydoc-list">
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <div class="mydoc-item" data-href="tailieu.php?id=<?php echo $row["ma_tai_lieu"]; ?>&from=mydoc">
                        <div class="mydoc-file-box">
                            <div class="mydoc-file-icon">
                                <?php echo strtoupper(htmlspecialchars($row["dinh_dang_file"])); ?>
                            </div>
                        </div>

                        <div class="mydoc-content">
                            <div class="mydoc-title">
                                <?php echo htmlspecialchars($row["ten_tai_lieu"]); ?>
                            </div>

                            <div class="mydoc-meta">
                                <?php echo htmlspecialchars($row["ma_hoc_phan_truong"] . " - " . $row["ten_hoc_phan"]); ?>
                            </div>

                            <div class="mydoc-meta">
                                <?php echo htmlspecialchars($row["ten_loai_tai_lieu"]); ?>
                                •
                                <?php echo strtoupper(htmlspecialchars($row["dinh_dang_file"])); ?>
                                •
                                <?php echo formatFileSize($row["kich_thuoc_file"]); ?>
                            </div>

                            <div class="mydoc-meta">
                                Ngày đăng:
                                <?php echo date("d/m/Y", strtotime($row["ngay_tai_len"])); ?>
                            </div>

                            <div class="mydoc-stats-line">
                                👁 <?php echo $row["luot_xem"]; ?>
                                &nbsp; ⬇ <?php echo $row["luot_tai"]; ?>
                                &nbsp; ⭐
                                <?php
                                echo $row["diem_trung_binh"]
                                    ? $row["diem_trung_binh"] . "/5 (" . $row["so_luot_danh_gia"] . ")"
                                    : "Chưa có đánh giá";
                                ?>
                            </div>
                        </div>

                        <div class="mydoc-side">
                            <?php if ($row["che_do_chia_se"] == "cong_khai"): ?>
                                <span class="status-badge public">
                                    <span class="badge-dot"></span>
                                    Công khai
                                </span>
                            <?php else: ?>
                                <span class="status-badge private">
                                    <span class="badge-dot"></span>
                                    Riêng tư
                                </span>
                            <?php endif; ?>

                            <div class="mydoc-actions">
                                <form method="POST" action="tailieucuatoi.php" onsubmit="return confirm('Bạn muốn đổi chế độ chia sẻ của tài liệu này?');">
                                    <input type="hidden" name="ma_tai_lieu" value="<?php echo $row["ma_tai_lieu"]; ?>">
                                    <input type="hidden" name="hanh_dong" value="doi_che_do">
                                    <button type="submit" class="btn-change">
                                        <?php echo $row["che_do_chia_se"] == "cong_khai" ? "Riêng tư" : "Công khai"; ?>
                                    </button>
                                </form>

                                <form method="POST" action="tailieucuatoi.php" onsubmit="return confirm('Bạn chắc chắn muốn xóa tài liệu này?');">
                                    <input type="hidden" name="ma_tai_lieu" value="<?php echo $row["ma_tai_lieu"]; ?>">
                                    <input type="hidden" name="hanh_dong" value="xoa">
                                    <button type="submit" class="btn-delete">Xóa</button>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="empty">Bạn chưa có tài liệu phù hợp.</div>
        <?php endif; ?>
    </div>
</div>

<?php if ($thong_bao !== "" || $loi !== ""): ?>
    <div
        id="toast-app"
        data-message="<?php echo htmlspecialchars(
                            $thong_bao !== "" ? $thong_bao : $loi,
                            ENT_QUOTES,
                            "UTF-8"
                        ); ?>"
        data-type="<?php echo $thong_bao !== "" ? "success" : "error"; ?>">
        <transition name="toast">
            <div
                v-if="visible"
                :class="['google-toast', type]">
                <span class="toast-dot"></span>

                <span class="toast-message">
                    {{ message }}
                </span>

                <button
                    type="button"
                    class="toast-close"
                    @click="visible = false">
                    Đóng
                </button>
            </div>
        </transition>
    </div>
<?php endif; ?>

<script src="https://unpkg.com/vue@3/dist/vue.global.prod.js"></script>
<script src="assets/js/toast.js"></script>
<script src="assets/js/tailieucuatoi.js"></script>
<?php include "includes/footer.php"; ?>