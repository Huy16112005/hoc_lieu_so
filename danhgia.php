<?php
include "includes/auth.php";
include "config/database.php";

if (!isset($_GET["id"]) || empty($_GET["id"])) {
    header("Location: index.php");
    exit();
}

$ma_tai_lieu = intval($_GET["id"]);
$ma_nguoi_dung = intval($_SESSION["ma_nguoi_dung"]);
$from = $_GET["from"] ?? $_POST["from"] ?? "hocphan";

// Xử lý xóa đánh giá của chính người dùng
if (
    $_SERVER["REQUEST_METHOD"] === "POST"
    && ($_POST["hanh_dong"] ?? "") === "xoa_danh_gia"
) {
    $sql_xoa_danh_gia = "
        DELETE FROM danh_gia
        WHERE ma_tai_lieu = ?
          AND ma_nguoi_dung = ?
    ";

    $stmt_xoa_danh_gia = mysqli_prepare($conn, $sql_xoa_danh_gia);
    mysqli_stmt_bind_param(
        $stmt_xoa_danh_gia,
        "ii",
        $ma_tai_lieu,
        $ma_nguoi_dung
    );
    mysqli_stmt_execute($stmt_xoa_danh_gia);

    $_SESSION["flash_success"] = "Đã xóa đánh giá của bạn.";

    header(
        "Location: danhgia.php?id=" .
        $ma_tai_lieu .
        "&from=" .
        urlencode($from)
    );
    exit();
}

// Lấy thông tin tài liệu và tổng quan đánh giá
$sql_tai_lieu = "
    SELECT
        tl.ma_tai_lieu,
        tl.ten_tai_lieu,
        tl.ma_hoc_phan,
        tl.ma_nguoi_dung,
        tl.che_do_chia_se,
        tl.trang_thai_duyet,
        hp.ten_hoc_phan,
        hp.ma_hoc_phan_truong,
        ROUND(AVG(dg.so_sao), 1) AS diem_trung_binh,
        COUNT(DISTINCT dg.ma_danh_gia) AS so_luot_danh_gia
    FROM tai_lieu tl
    LEFT JOIN hoc_phan hp
        ON tl.ma_hoc_phan = hp.ma_hoc_phan
    LEFT JOIN danh_gia dg
        ON tl.ma_tai_lieu = dg.ma_tai_lieu
    WHERE tl.ma_tai_lieu = ?
      AND tl.trang_thai_duyet = 'da_duyet'
      AND (
          tl.che_do_chia_se = 'cong_khai'
          OR tl.ma_nguoi_dung = ?
      )
    GROUP BY
        tl.ma_tai_lieu,
        tl.ten_tai_lieu,
        tl.ma_hoc_phan,
        tl.ma_nguoi_dung,
        tl.che_do_chia_se,
        tl.trang_thai_duyet,
        hp.ten_hoc_phan,
        hp.ma_hoc_phan_truong
";

$stmt_tai_lieu = mysqli_prepare($conn, $sql_tai_lieu);
mysqli_stmt_bind_param(
    $stmt_tai_lieu,
    "ii",
    $ma_tai_lieu,
    $ma_nguoi_dung
);
mysqli_stmt_execute($stmt_tai_lieu);

$result_tai_lieu = mysqli_stmt_get_result($stmt_tai_lieu);
$tai_lieu = mysqli_fetch_assoc($result_tai_lieu);

if (!$tai_lieu) {
    header("Location: index.php");
    exit();
}

// Cấu hình phân trang
$so_danh_gia_moi_trang = 10;
$trang_hien_tai = isset($_GET["page"])
    ? max(1, intval($_GET["page"]))
    : 1;

$tong_so_danh_gia = intval($tai_lieu["so_luot_danh_gia"]);

$tong_so_trang = max(
    1,
    (int) ceil($tong_so_danh_gia / $so_danh_gia_moi_trang)
);

if ($trang_hien_tai > $tong_so_trang) {
    $trang_hien_tai = $tong_so_trang;
}

$vi_tri_bat_dau =
    ($trang_hien_tai - 1) * $so_danh_gia_moi_trang;

// Lấy danh sách đánh giá theo từng trang
$sql_danh_gia = "
    SELECT
        dg.ma_danh_gia,
        dg.ma_nguoi_dung,
        dg.so_sao,
        dg.noi_dung_nhan_xet,
        dg.ngay_danh_gia,
        nd.ho_ten
    FROM danh_gia dg
    LEFT JOIN nguoi_dung nd
        ON dg.ma_nguoi_dung = nd.ma_nguoi_dung
    WHERE dg.ma_tai_lieu = ?
    ORDER BY dg.ngay_danh_gia DESC
    LIMIT ? OFFSET ?
";

$stmt_danh_gia = mysqli_prepare($conn, $sql_danh_gia);
mysqli_stmt_bind_param(
    $stmt_danh_gia,
    "iii",
    $ma_tai_lieu,
    $so_danh_gia_moi_trang,
    $vi_tri_bat_dau
);
mysqli_stmt_execute($stmt_danh_gia);

$result_danh_gia = mysqli_stmt_get_result($stmt_danh_gia);

include "includes/header.php";
include "includes/navbar.php";
?>

<div class="container">
    <div class="card rating-page">
        <a
            href="tailieu.php?id=<?php echo $ma_tai_lieu; ?>&from=<?php echo urlencode($from); ?>"
            class="back-link"
        >
            <i class="bi bi-chevron-left"></i>
            <span>Quay lại</span>
        </a>

        <div class="rating-page-header">
            <div>
                <h2>Tất cả đánh giá</h2>

                <p class="rating-page-document">
                    <?php echo htmlspecialchars($tai_lieu["ten_tai_lieu"]); ?>
                </p>

                <p class="rating-page-course">
                    <?php echo htmlspecialchars($tai_lieu["ten_hoc_phan"]); ?>

                    <?php if (!empty($tai_lieu["ma_hoc_phan_truong"])): ?>
                        (<?php echo htmlspecialchars($tai_lieu["ma_hoc_phan_truong"]); ?>)
                    <?php endif; ?>
                </p>
            </div>

            <div class="rating-page-summary">
                <?php if ($tong_so_danh_gia > 0): ?>
                    <div class="rating-page-average">
                        <i class="bi bi-star-fill"></i>

                        <strong>
                            <?php echo htmlspecialchars($tai_lieu["diem_trung_binh"]); ?>
                        </strong>

                        <span>/5</span>
                    </div>

                    <p>
                        <?php echo $tong_so_danh_gia; ?> lượt đánh giá
                    </p>
                <?php else: ?>
                    <div class="rating-page-average empty-rating-average">
                        <i class="bi bi-star"></i>
                    </div>

                    <p>Chưa có đánh giá</p>
                <?php endif; ?>
            </div>
        </div>

        <div class="rating-page-list">
            <?php if (mysqli_num_rows($result_danh_gia) > 0): ?>
                <?php while ($danh_gia = mysqli_fetch_assoc($result_danh_gia)): ?>
                    <article class="rating-page-item">
                        <div class="rating-page-item-header">
                            <div>
                                <strong>
                                    <?php echo htmlspecialchars(
                                        $danh_gia["ho_ten"] ?? "Người dùng"
                                    ); ?>
                                </strong>

                                <div class="rating-list-stars">
                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                        <?php if ($i <= intval($danh_gia["so_sao"])): ?>
                                            <i class="bi bi-star-fill"></i>
                                        <?php else: ?>
                                            <i class="bi bi-star"></i>
                                        <?php endif; ?>
                                    <?php endfor; ?>
                                </div>
                            </div>

                            <div class="rating-item-actions">
                                <time>
                                    <?php echo date(
                                        "d/m/Y H:i",
                                        strtotime($danh_gia["ngay_danh_gia"])
                                    ); ?>
                                </time>

                                <?php if (
                                    intval($danh_gia["ma_nguoi_dung"])
                                    === $ma_nguoi_dung
                                ): ?>
                                    <form
                                        method="POST"
                                        action="danhgia.php?id=<?php echo $ma_tai_lieu; ?>&page=<?php echo $trang_hien_tai; ?>&from=<?php echo urlencode($from); ?>"
                                        class="rating-delete-form"
                                        onsubmit="return confirm('Bạn có chắc muốn xóa đánh giá này?');"
                                    >
                                        <input
                                            type="hidden"
                                            name="hanh_dong"
                                            value="xoa_danh_gia"
                                        >

                                        <input
                                            type="hidden"
                                            name="from"
                                            value="<?php echo htmlspecialchars($from); ?>"
                                        >

                                        <button
                                            type="submit"
                                            class="rating-delete-btn"
                                            title="Xóa đánh giá"
                                            aria-label="Xóa đánh giá"
                                        >
                                            <i class="bi bi-x-lg"></i>
                                        </button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </div>

                        <?php if (!empty($danh_gia["noi_dung_nhan_xet"])): ?>
                            <p>
                                <?php echo nl2br(
                                    htmlspecialchars(
                                        $danh_gia["noi_dung_nhan_xet"]
                                    )
                                ); ?>
                            </p>
                        <?php else: ?>
                            <p class="rating-page-no-comment">
                                Người dùng không để lại nhận xét.
                            </p>
                        <?php endif; ?>
                    </article>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="rating-empty">
                    <i class="bi bi-star"></i>
                    <p>Chưa có đánh giá cho tài liệu này.</p>
                    <span>Hãy quay lại trang tài liệu để gửi đánh giá đầu tiên.</span>
                </div>
            <?php endif; ?>
        </div>

        <?php if ($tong_so_trang > 1): ?>
            <nav class="pagination rating-pagination">
                <?php if ($trang_hien_tai > 1): ?>
                    <a
                        href="danhgia.php?id=<?php echo $ma_tai_lieu; ?>&page=<?php echo $trang_hien_tai - 1; ?>&from=<?php echo urlencode($from); ?>"
                        title="Trang trước"
                    >
                        <i class="bi bi-chevron-left"></i>
                    </a>
                <?php endif; ?>

                <?php
                $trang_bat_dau = max(1, $trang_hien_tai - 2);
                $trang_ket_thuc = min(
                    $tong_so_trang,
                    $trang_hien_tai + 2
                );
                ?>

                <?php if ($trang_bat_dau > 1): ?>
                    <a
                        href="danhgia.php?id=<?php echo $ma_tai_lieu; ?>&page=1&from=<?php echo urlencode($from); ?>"
                    >
                        1
                    </a>

                    <?php if ($trang_bat_dau > 2): ?>
                        <span class="pagination-dots">...</span>
                    <?php endif; ?>
                <?php endif; ?>

                <?php for (
                    $trang = $trang_bat_dau;
                    $trang <= $trang_ket_thuc;
                    $trang++
                ): ?>
                    <a
                        href="danhgia.php?id=<?php echo $ma_tai_lieu; ?>&page=<?php echo $trang; ?>&from=<?php echo urlencode($from); ?>"
                        class="<?php echo $trang === $trang_hien_tai
                            ? "active"
                            : ""; ?>"
                    >
                        <?php echo $trang; ?>
                    </a>
                <?php endfor; ?>

                <?php if ($trang_ket_thuc < $tong_so_trang): ?>
                    <?php if ($trang_ket_thuc < $tong_so_trang - 1): ?>
                        <span class="pagination-dots">...</span>
                    <?php endif; ?>

                    <a
                        href="danhgia.php?id=<?php echo $ma_tai_lieu; ?>&page=<?php echo $tong_so_trang; ?>&from=<?php echo urlencode($from); ?>"
                    >
                        <?php echo $tong_so_trang; ?>
                    </a>
                <?php endif; ?>

                <?php if ($trang_hien_tai < $tong_so_trang): ?>
                    <a
                        href="danhgia.php?id=<?php echo $ma_tai_lieu; ?>&page=<?php echo $trang_hien_tai + 1; ?>&from=<?php echo urlencode($from); ?>"
                        title="Trang sau"
                    >
                        <i class="bi bi-chevron-right"></i>
                    </a>
                <?php endif; ?>
            </nav>
        <?php endif; ?>
    </div>
</div>

<?php include "includes/footer.php"; ?>