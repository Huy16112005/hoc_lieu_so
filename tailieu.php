<?php
include "includes/auth.php";
include "config/database.php";

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$ma_tai_lieu = intval($_GET['id']);
$from = $_GET["from"] ?? $_POST["from"] ?? "hocphan";

// Kiểm tra và tăng lượt xem tài liệu

$ma_nguoi_dung = $_SESSION['ma_nguoi_dung'];

$sql_check_view = "
    SELECT thoi_gian_xem
    FROM lich_su_xem
    WHERE ma_tai_lieu = ?
      AND ma_nguoi_dung = ?
    ORDER BY thoi_gian_xem DESC
    LIMIT 1
";

$stmt_check_view = mysqli_prepare($conn, $sql_check_view);
mysqli_stmt_bind_param($stmt_check_view, "ii", $ma_tai_lieu, $ma_nguoi_dung);
mysqli_stmt_execute($stmt_check_view);
$result_check_view = mysqli_stmt_get_result($stmt_check_view);
$last_view = mysqli_fetch_assoc($result_check_view);

$duoc_tinh_luot_xem = false;

if (!$last_view) {
    $duoc_tinh_luot_xem = true;
} else {
    $lan_xem_cuoi = strtotime($last_view['thoi_gian_xem']);
    $hien_tai = time();

    if (($hien_tai - $lan_xem_cuoi) >= 3600) {
        $duoc_tinh_luot_xem = true;
    }
}

if ($duoc_tinh_luot_xem) {
    $sql_update_view = "UPDATE tai_lieu SET luot_xem = luot_xem + 1 WHERE ma_tai_lieu = ?";
    $stmt_update_view = mysqli_prepare($conn, $sql_update_view);
    mysqli_stmt_bind_param($stmt_update_view, "i", $ma_tai_lieu);
    mysqli_stmt_execute($stmt_update_view);

    $sql_insert_view = "INSERT INTO lich_su_xem (ma_tai_lieu, ma_nguoi_dung) VALUES (?, ?)";
    $stmt_insert_view = mysqli_prepare($conn, $sql_insert_view);
    mysqli_stmt_bind_param($stmt_insert_view, "ii", $ma_tai_lieu, $ma_nguoi_dung);
    mysqli_stmt_execute($stmt_insert_view);
}

// Lấy thông tin tài liệu

$sql = "
    SELECT 
        tl.*,
        hp.ten_hoc_phan,
        hp.ma_hoc_phan_truong,
        nd.ho_ten,
        ltl.ten_loai_tai_lieu,
        ROUND(AVG(dg.so_sao), 1) AS diem_trung_binh,
        COUNT(DISTINCT dg.ma_danh_gia) AS so_luot_danh_gia
    FROM tai_lieu tl
    LEFT JOIN hoc_phan hp ON tl.ma_hoc_phan = hp.ma_hoc_phan
    LEFT JOIN nguoi_dung nd ON tl.ma_nguoi_dung = nd.ma_nguoi_dung
    LEFT JOIN loai_tai_lieu ltl ON tl.ma_loai_tai_lieu = ltl.ma_loai_tai_lieu
    LEFT JOIN danh_gia dg ON tl.ma_tai_lieu = dg.ma_tai_lieu
    WHERE tl.ma_tai_lieu = ?
    AND tl.trang_thai_duyet = 'da_duyet'
    AND (
        tl.che_do_chia_se = 'cong_khai'
        OR tl.ma_nguoi_dung = ?
    )
    GROUP BY tl.ma_tai_lieu
";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "ii", $ma_tai_lieu, $_SESSION["ma_nguoi_dung"]);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$tai_lieu = mysqli_fetch_assoc($result);

if (!$tai_lieu) {
    header("Location: index.php");
    exit();
}

// xử lý yêu thích
if ($_SERVER["REQUEST_METHOD"] == "POST" && ($_POST["hanh_dong"] ?? "") == "doi_yeu_thich") {
    $sql_check_favorite = "
        SELECT ma_yeu_thich
        FROM tai_lieu_yeu_thich
        WHERE ma_nguoi_dung = ?
          AND ma_tai_lieu = ?
        LIMIT 1
    ";

    $stmt_check_favorite = mysqli_prepare($conn, $sql_check_favorite);
    mysqli_stmt_bind_param($stmt_check_favorite, "ii", $ma_nguoi_dung, $ma_tai_lieu);
    mysqli_stmt_execute($stmt_check_favorite);
    $result_check_favorite = mysqli_stmt_get_result($stmt_check_favorite);

    if (mysqli_num_rows($result_check_favorite) > 0) {
        $sql_delete_favorite = "
            DELETE FROM tai_lieu_yeu_thich
            WHERE ma_nguoi_dung = ?
              AND ma_tai_lieu = ?
        ";

        $stmt_delete_favorite = mysqli_prepare($conn, $sql_delete_favorite);
        mysqli_stmt_bind_param($stmt_delete_favorite, "ii", $ma_nguoi_dung, $ma_tai_lieu);
        mysqli_stmt_execute($stmt_delete_favorite);

        $_SESSION["flash_success"] = "Đã bỏ tài liệu khỏi danh sách yêu thích.";
    } else {
        $sql_insert_favorite = "
            INSERT INTO tai_lieu_yeu_thich (ma_nguoi_dung, ma_tai_lieu)
            VALUES (?, ?)
        ";

        $stmt_insert_favorite = mysqli_prepare($conn, $sql_insert_favorite);
        mysqli_stmt_bind_param($stmt_insert_favorite, "ii", $ma_nguoi_dung, $ma_tai_lieu);
        mysqli_stmt_execute($stmt_insert_favorite);

        $_SESSION["flash_success"] = "Đã thêm tài liệu vào danh sách yêu thích.";
    }

    header(
        "Location: tailieu.php?id=" .
            $ma_tai_lieu .
            "&from=" .
            urlencode($from)
    );
    exit();
}

$sql_favorite = "
    SELECT ma_yeu_thich
    FROM tai_lieu_yeu_thich
    WHERE ma_nguoi_dung = ?
      AND ma_tai_lieu = ?
    LIMIT 1
";

$stmt_favorite = mysqli_prepare($conn, $sql_favorite);
mysqli_stmt_bind_param($stmt_favorite, "ii", $ma_nguoi_dung, $ma_tai_lieu);
mysqli_stmt_execute($stmt_favorite);
$result_favorite = mysqli_stmt_get_result($stmt_favorite);

$da_yeu_thich = mysqli_num_rows($result_favorite) > 0;
// xử lý yêu thích xong

$sql_binh_luan = "
    SELECT bl.noi_dung, bl.ngay_binh_luan, nd.ho_ten
    FROM binh_luan bl
    LEFT JOIN nguoi_dung nd ON bl.ma_nguoi_dung = nd.ma_nguoi_dung
    WHERE bl.ma_tai_lieu = ?
    ORDER BY bl.ngay_binh_luan DESC
";

$stmt_bl = mysqli_prepare($conn, $sql_binh_luan);
mysqli_stmt_bind_param($stmt_bl, "i", $ma_tai_lieu);
mysqli_stmt_execute($stmt_bl);
$result_binh_luan = mysqli_stmt_get_result($stmt_bl);

function formatFileSize(int $bytes): string
{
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
        <?php
        if ($from == "mydoc") {
            $backLink = "tailieucuatoi.php";
        } elseif ($from == "profile") {
            $backLink = "trangcanhan.php";
        } else {
            $backLink = "hocphan.php?id=" . $tai_lieu["ma_hoc_phan"];
        }
        ?>

        <a href="<?php echo $backLink; ?>" class="back-link">
            <i class="bi bi-chevron-left"></i>

            <?php if ($from == "mydoc"): ?>
                <span>Kho học liệu của tôi</span>
            <?php elseif ($from == "profile"): ?>
                <span>Trang cá nhân</span>
            <?php else: ?>
                <span>Danh sách học liệu</span>
            <?php endif; ?>
        </a>

        <div class="tailieu-layout">
            <a href="<?php echo htmlspecialchars($tai_lieu['ten_file_luu']); ?>" target="_blank" class="tailieu-preview-box">
                <div class="tailieu-preview-paper">
                    <div class="tailieu-file-type">
                        <?php echo strtoupper(htmlspecialchars($tai_lieu['dinh_dang_file'])); ?>
                    </div>
                </div>
            </a>

            <div class="tailieu-info">
                <div class="tailieu-title-row">
                    <h2><?php echo htmlspecialchars($tai_lieu['ten_tai_lieu']); ?></h2>
                </div>

                <p class="tailieu-desc">
                    <?php echo htmlspecialchars($tai_lieu['mo_ta']); ?>
                </p>

                <div class="tailieu-meta">
                    <p><strong>Học phần:</strong> <?php echo htmlspecialchars($tai_lieu['ten_hoc_phan']); ?> (<?php echo htmlspecialchars($tai_lieu['ma_hoc_phan_truong']); ?>)</p>
                    <p><strong>Loại tài liệu:</strong> <?php echo htmlspecialchars($tai_lieu['ten_loai_tai_lieu']); ?></p>
                    <p><strong>Người đăng:</strong> <?php echo htmlspecialchars($tai_lieu['ho_ten']); ?></p>
                    <p><strong>Ngày đăng:</strong> <?php echo date("d/m/Y", strtotime($tai_lieu['ngay_tai_len'])); ?></p>
                    <p><strong>Dung lượng:</strong> <?php echo formatFileSize($tai_lieu['kich_thuoc_file']); ?></p>
                    <p><strong>Lượt xem:</strong> <?php echo $tai_lieu['luot_xem']; ?> | <strong>Lượt tải:</strong> <?php echo $tai_lieu['luot_tai']; ?></p>
                    <p>
                        <strong>Đánh giá:</strong>
                        <?php
                        echo $tai_lieu['diem_trung_binh']
                            ? "⭐ " . $tai_lieu['diem_trung_binh'] . "/5 (" . $tai_lieu['so_luot_danh_gia'] . " lượt)"
                            : "Chưa có đánh giá";
                        ?>
                    </p>
                </div>

                <div class="tailieu-actions">

                    <a href="download.php?id=<?php echo $tai_lieu['ma_tai_lieu']; ?>" class="btn-download-file">
                        Tải xuống
                    </a>
                    <form method="POST" action="tailieu.php?id=<?php echo $ma_tai_lieu; ?>&from=<?php echo urlencode($from); ?>" class="favorite-form">
                        <input type="hidden" name="hanh_dong" value="doi_yeu_thich">
                        <input type="hidden" name="from" value="<?php echo htmlspecialchars($from); ?>">
                        <button type="submit" class="favorite-icon-btn" title="<?php echo $da_yeu_thich ? 'Bỏ yêu thích' : 'Thêm vào yêu thích'; ?>">
                            <?php if ($da_yeu_thich): ?>
                                <i class="bi bi-heart-fill"></i>
                            <?php else: ?>
                                <i class="bi bi-heart"></i>
                            <?php endif; ?>
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="comment-section">
            <h3>Bình luận</h3>

            <?php if (mysqli_num_rows($result_binh_luan) > 0): ?>
                <?php while ($bl = mysqli_fetch_assoc($result_binh_luan)): ?>
                    <div class="comment-item">
                        <div class="comment-author">
                            <?php echo htmlspecialchars($bl['ho_ten']); ?>
                        </div>

                        <div class="comment-date">
                            <?php echo date("d/m/Y H:i", strtotime($bl['ngay_binh_luan'])); ?>
                        </div>

                        <p>
                            <?php echo htmlspecialchars($bl['noi_dung']); ?>
                        </p>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="empty">
                    Chưa có bình luận cho tài liệu này.
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include "includes/footer.php"; ?>