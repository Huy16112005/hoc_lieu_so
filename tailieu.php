<?php
include "includes/auth.php";
include "config/database.php";

$thong_bao = $_SESSION["flash_success"] ?? "";
$loi = $_SESSION["flash_error"] ?? "";

unset(
    $_SESSION["flash_success"],
    $_SESSION["flash_error"]
);

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$ma_tai_lieu = intval($_GET['id']);
$from = $_GET["from"] ?? $_POST["from"] ?? "hocphan";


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
    AND (
        tl.ma_nguoi_dung = ?
        OR (
            tl.trang_thai_duyet = 'da_duyet'
            AND tl.che_do_chia_se = 'cong_khai'
        )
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

// Người dùng đang đăng nhập
$ma_nguoi_dung = intval(
    $_SESSION["ma_nguoi_dung"]
);

// Kiểm tra người đang xem có phải chủ tài liệu không
$la_chu_tai_lieu =
    intval($tai_lieu["ma_nguoi_dung"])
    === $ma_nguoi_dung;

// Kiểm tra trạng thái duyệt
$da_duyet =
    $tai_lieu["trang_thai_duyet"] === "da_duyet";

$cho_duyet =
    $tai_lieu["trang_thai_duyet"] === "cho_duyet";

$bi_tu_choi =
    $tai_lieu["trang_thai_duyet"] === "tu_choi";

// Kiểm tra và tăng lượt xem tài liệu

if ($da_duyet) {
    $sql_check_view = "
    SELECT thoi_gian_tinh_luot_xem
    FROM lich_su_xem
    WHERE ma_tai_lieu = ?
      AND ma_nguoi_dung = ?
    LIMIT 1
";

    $stmt_check_view = mysqli_prepare($conn, $sql_check_view);
    mysqli_stmt_bind_param(
        $stmt_check_view,
        "ii",
        $ma_tai_lieu,
        $ma_nguoi_dung
    );
    mysqli_stmt_execute($stmt_check_view);

    $result_check_view = mysqli_stmt_get_result($stmt_check_view);
    $last_view = mysqli_fetch_assoc($result_check_view);

    $duoc_tinh_luot_xem = false;

    if (
        !$last_view ||
        $last_view['thoi_gian_tinh_luot_xem'] === null
    ) {
        $duoc_tinh_luot_xem = true;
    } else {
        $lan_tinh_cuoi = strtotime(
            $last_view['thoi_gian_tinh_luot_xem']
        );

        if ((time() - $lan_tinh_cuoi) >= 3600) {
            $duoc_tinh_luot_xem = true;
        }
    }

    // Chỉ tăng tổng lượt xem nếu đã đủ 1 giờ
    if ($duoc_tinh_luot_xem) {
        $sql_update_view = "
        UPDATE tai_lieu
        SET luot_xem = luot_xem + 1
        WHERE ma_tai_lieu = ?
    ";

        $stmt_update_view = mysqli_prepare(
            $conn,
            $sql_update_view
        );

        mysqli_stmt_bind_param(
            $stmt_update_view,
            "i",
            $ma_tai_lieu
        );

        mysqli_stmt_execute($stmt_update_view);
        $tai_lieu["luot_xem"]++;
    }

    // Luôn cập nhật thời gian xem gần nhất
    // Chỉ cập nhật thời gian tính lượt xem khi đủ 1 giờ
    if ($duoc_tinh_luot_xem) {
        $sql_history = "
        INSERT INTO lich_su_xem (
            ma_tai_lieu,
            ma_nguoi_dung,
            thoi_gian_xem,
            thoi_gian_tinh_luot_xem
        )
        VALUES (
            ?,
            ?,
            CURRENT_TIMESTAMP,
            CURRENT_TIMESTAMP
        )
        ON DUPLICATE KEY UPDATE
            thoi_gian_xem = CURRENT_TIMESTAMP,
            thoi_gian_tinh_luot_xem = CURRENT_TIMESTAMP
    ";
    } else {
        $sql_history = "
        INSERT INTO lich_su_xem (
            ma_tai_lieu,
            ma_nguoi_dung,
            thoi_gian_xem
        )
        VALUES (
            ?,
            ?,
            CURRENT_TIMESTAMP
        )
        ON DUPLICATE KEY UPDATE
            thoi_gian_xem = CURRENT_TIMESTAMP
    ";
    }

    $stmt_history = mysqli_prepare(
        $conn,
        $sql_history
    );

    mysqli_stmt_bind_param(
        $stmt_history,
        "ii",
        $ma_tai_lieu,
        $ma_nguoi_dung
    );

    mysqli_stmt_execute($stmt_history);
}


// xử lý yêu thích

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

// lấy đánh giá hiện tại của người dùng
$sql_user_rating = "
    SELECT so_sao, noi_dung_nhan_xet
    FROM danh_gia
    WHERE ma_tai_lieu = ?
      AND ma_nguoi_dung = ?
    LIMIT 1
";

$stmt_user_rating = mysqli_prepare($conn, $sql_user_rating);
mysqli_stmt_bind_param(
    $stmt_user_rating,
    "ii",
    $ma_tai_lieu,
    $ma_nguoi_dung
);
mysqli_stmt_execute($stmt_user_rating);

$result_user_rating = mysqli_stmt_get_result($stmt_user_rating);
$user_rating = mysqli_fetch_assoc($result_user_rating);

$so_sao_cua_toi = $user_rating
    ? intval($user_rating["so_sao"])
    : 0;

$nhan_xet_cua_toi = $user_rating["noi_dung_nhan_xet"] ?? "";

// lấy danh sách đánh giá của tài liệu
$sql_danh_sach_danh_gia = "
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
    ORDER BY
        CASE
            WHEN dg.ma_nguoi_dung = ?
            THEN 0
            ELSE 1
        END,
        dg.ngay_danh_gia DESC
    LIMIT 3
";

$stmt_danh_sach_danh_gia = mysqli_prepare(
    $conn,
    $sql_danh_sach_danh_gia
);
mysqli_stmt_bind_param(
    $stmt_danh_sach_danh_gia,
    "ii",
    $ma_tai_lieu,
    $ma_nguoi_dung
);
mysqli_stmt_execute($stmt_danh_sach_danh_gia);

$result_danh_sach_danh_gia = mysqli_stmt_get_result(
    $stmt_danh_sach_danh_gia
);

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
    <div class="card tailieu-card">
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
            <a
                href="xem-tailieu.php?id=<?php
                                            echo intval(
                                                $tai_lieu["ma_tai_lieu"]
                                            );
                                            ?>"
                target="_blank"
                class="tailieu-preview-box"
                title="Mở bản PDF xem trước">
                <div class="tailieu-preview-paper">
                    <div class="tailieu-file-type">
                        <?php echo strtoupper(
                            htmlspecialchars(
                                $tai_lieu["dinh_dang_file"]
                            )
                        ); ?>
                    </div>
                </div>
            </a>

            <div class="tailieu-info">
                <div class="tailieu-title-row">

                    <h2>
                        <?php echo htmlspecialchars($tai_lieu['ten_tai_lieu']); ?>
                    </h2>

                    <?php if ($la_chu_tai_lieu): ?>
                        <div class="document-review-status">

                            <?php if ($cho_duyet): ?>
                                <span class="document-status-badge pending">
                                    <i class="bi bi-clock-fill"></i>
                                    Chờ duyệt
                                </span>

                            <?php elseif ($bi_tu_choi): ?>
                                <span class="document-status-badge rejected">
                                    <i class="bi bi-x-circle-fill"></i>
                                    Bị từ chối
                                </span>

                            <?php elseif ($da_duyet): ?>
                                <span class="document-status-badge approved">
                                    <i class="bi bi-check-circle-fill"></i>
                                    Đã duyệt
                                </span>

                            <?php endif; ?>

                        </div>
                    <?php endif; ?>

                </div>

                <div class="tailieu-desc">
                    <?= !empty($tai_lieu['mo_ta'])
                        ? htmlspecialchars($tai_lieu['mo_ta'])
                        : '&nbsp;' ?>
                </div>

                <div class="tailieu-meta">
                    <p><strong>Học phần:</strong> <?php echo htmlspecialchars($tai_lieu['ten_hoc_phan']); ?> (<?php echo htmlspecialchars($tai_lieu['ma_hoc_phan_truong']); ?>)</p>
                    <p><strong>Loại tài liệu:</strong> <?php echo htmlspecialchars($tai_lieu['ten_loai_tai_lieu']); ?></p>
                    <p><strong>Người đăng:</strong> <?php echo htmlspecialchars($tai_lieu['ho_ten']); ?></p>
                    <p><strong>Ngày đăng:</strong> <?php echo date("d/m/Y", strtotime($tai_lieu['ngay_tai_len'])); ?></p>
                    <p><strong>Dung lượng:</strong> <?php echo formatFileSize($tai_lieu['kich_thuoc_file']); ?></p>
                    <?php if ($da_duyet): ?>
                        <p><strong>Lượt xem:</strong> <?php echo $tai_lieu['luot_xem']; ?> | <strong>Lượt tải:</strong> <?php echo $tai_lieu['luot_tai']; ?></p>
                        <p>
                            <strong>Đánh giá:</strong>

                            <span id="ratingSummaryValue">

                                <?php if ($tai_lieu["diem_trung_binh"]): ?>

                                    <span class="tailieu-rating-summary">
                                        <i class="bi bi-star-fill"></i>

                                        <?php
                                        echo htmlspecialchars(
                                            $tai_lieu["diem_trung_binh"]
                                        );
                                        ?>/5

                                        <span>
                                            (<?php
                                                echo intval(
                                                    $tai_lieu["so_luot_danh_gia"]
                                                );
                                                ?> lượt)
                                        </span>

                                    </span>

                                <?php else: ?>

                                    Chưa có đánh giá

                                <?php endif; ?>

                            </span>
                        </p>

                    <?php endif; ?>
                </div>

                <?php if ($cho_duyet || $bi_tu_choi): ?>

                    <div class="document-rejection-slot">

                        <?php if (
                            $bi_tu_choi
                            && !empty($tai_lieu["ly_do_tu_choi"])
                        ): ?>

                            <div class="document-rejection-note">
                                <i class="bi bi-exclamation-circle-fill"></i>

                                <div>
                                    <strong>Lý do từ chối:</strong>

                                    <span>
                                        <?php echo nl2br(
                                            htmlspecialchars(
                                                $tai_lieu["ly_do_tu_choi"]
                                            )
                                        ); ?>
                                    </span>
                                </div>
                            </div>

                        <?php endif; ?>

                    </div>

                <?php endif; ?>

                <div class="tailieu-actions">

                    <?php if ($da_duyet): ?>

                        <a
                            href="download.php?id=<?php
                                                    echo intval($tai_lieu["ma_tai_lieu"]);
                                                    ?>"
                            class="btn-download-file">
                            <i class="bi bi-download"></i>
                            Tải xuống
                        </a>

                        <a
                            href="thaoluan.php?id=<?php
                                                    echo intval($ma_tai_lieu);
                                                    ?>&from=<?php
                                                            echo urlencode($from);
                                                            ?>"
                            class="btn-discussion">
                            <i class="bi bi-chat-left-text"></i>
                            Thảo luận
                        </a>

                        <?php if ($la_chu_tai_lieu): ?>

                            <form
                                method="POST"
                                action="tailieucuatoi.php"
                                class="owner-delete-form"
                                onsubmit="return confirm(
                    'Bạn chắc chắn muốn xóa tài liệu này?'
                );">
                                <input
                                    type="hidden"
                                    name="ma_tai_lieu"
                                    value="<?php
                                            echo intval(
                                                $tai_lieu["ma_tai_lieu"]
                                            );
                                            ?>">

                                <input
                                    type="hidden"
                                    name="hanh_dong"
                                    value="xoa">

                                <button
                                    type="submit"
                                    class="btn-owner-delete">
                                    <i class="bi bi-trash3"></i>
                                    Xóa tài liệu
                                </button>
                            </form>

                        <?php else: ?>

                            <div class="favorite-form">

                                <button
                                    type="button"
                                    class="favorite-icon-btn"
                                    id="favoriteButton"
                                    data-ma-tai-lieu="<?php
                                                        echo intval($ma_tai_lieu);
                                                        ?>"
                                    data-favorite="<?php
                                                    echo $da_yeu_thich ? "1" : "0";
                                                    ?>"
                                    title="<?php
                                            echo $da_yeu_thich
                                                ? "Bỏ yêu thích"
                                                : "Thêm vào yêu thích";
                                            ?>"
                                    aria-label="<?php
                                                echo $da_yeu_thich
                                                    ? "Bỏ yêu thích"
                                                    : "Thêm vào yêu thích";
                                                ?>">

                                    <i class="bi <?php
                                                    echo $da_yeu_thich
                                                        ? "bi-heart-fill"
                                                        : "bi-heart";
                                                    ?>"></i>

                                </button>

                            </div>

                        <?php endif; ?>

                    <?php elseif ($la_chu_tai_lieu): ?>

                        <a
                            href="upload.php?id=<?php
                                                echo intval($ma_tai_lieu);
                                                ?>"
                            class="btn-edit-document">
                            <i class="bi bi-pencil-square"></i>
                            Sửa tài liệu
                        </a>

                        <form
                            method="POST"
                            action="tailieucuatoi.php"
                            class="owner-delete-form"
                            onsubmit="return confirm(
                'Bạn chắc chắn muốn xóa tài liệu này?'
            );">
                            <input
                                type="hidden"
                                name="ma_tai_lieu"
                                value="<?php
                                        echo intval(
                                            $tai_lieu["ma_tai_lieu"]
                                        );
                                        ?>">

                            <input
                                type="hidden"
                                name="hanh_dong"
                                value="xoa">

                            <button
                                type="submit"
                                class="btn-owner-delete">
                                <i class="bi bi-trash3"></i>
                                Xóa tài liệu
                            </button>
                        </form>

                    <?php endif; ?>

                </div>
            </div>
        </div>

        <?php if ($da_duyet): ?>

            <section class="document-rating-section">
                <div class="document-rating-heading">
                    <div>
                        <h3>
                            <i class="bi bi-star"></i>
                            Đánh giá tài liệu
                        </h3>

                    </div>

                    <div
                        id="myRatingBadge"
                        class="my-rating-badge"
                        <?php
                        echo $so_sao_cua_toi > 0
                            ? ""
                            : "hidden";
                        ?>>
                        <i class="bi bi-check-circle"></i>
                        Bạn đã đánh giá
                    </div>
                </div>

                <form
                    id="documentRatingForm"
                    class="document-rating-form"
                    data-ma-tai-lieu="<?php
                                        echo intval(
                                            $ma_tai_lieu
                                        );
                                        ?>">

                    <div class="document-rating-field">
                        <label>Đánh giá của bạn</label>

                        <div class="rating-stars">
                            <?php for ($i = 5; $i >= 1; $i--): ?>
                                <input
                                    type="radio"
                                    id="rating-<?php echo $i; ?>"
                                    name="so_sao"
                                    value="<?php echo $i; ?>"
                                    <?php echo $so_sao_cua_toi === $i ? "checked" : ""; ?>
                                    required>

                                <label
                                    for="rating-<?php echo $i; ?>"
                                    title="<?php echo $i; ?> sao">
                                    <i class="bi bi-star-fill"></i>
                                </label>
                            <?php endfor; ?>
                        </div>

                        <span class="rating-hint">
                            Chọn từ 1 đến 5 sao
                        </span>
                    </div>

                    <div class="document-rating-field">

                        <textarea
                            id="noi_dung_nhan_xet"
                            name="noi_dung_nhan_xet"
                            rows="4"
                            maxlength="1000"
                            placeholder="Chia sẻ cảm nhận của bạn về nội dung tài liệu..."><?php echo htmlspecialchars($nhan_xet_cua_toi); ?></textarea>
                    </div>

                    <div class="document-rating-actions">
                        <button type="submit" class="document-rating-submit" id="documentRatingSubmit">
                            <i class="bi bi-send"></i>

                            <?php echo $so_sao_cua_toi > 0
                                ? "Cập nhật đánh giá"
                                : "Gửi đánh giá"; ?>
                        </button>
                    </div>
                </form>

                <div class="rating-list">
                    <div class="rating-list-heading">
                        <h4>
                            Các đánh giá
                            <span id="ratingCount">
                                <?php
                                echo intval(
                                    $tai_lieu["so_luot_danh_gia"]
                                );
                                ?>
                            </span>
                        </h4>

                        <a
                            id="viewAllRatingsLink"
                            href="danhgia.php?id=<?php echo $ma_tai_lieu; ?>&from=<?php echo urlencode($from); ?>"
                            class="view-all-ratings"
                            <?php echo intval($tai_lieu["so_luot_danh_gia"]) > 3 ? "" : "hidden"; ?>>
                            Xem tất cả
                            <i class="bi bi-chevron-right"></i>
                        </a>
                    </div>

                    <div id="ratingListItems">
                        <?php if (mysqli_num_rows($result_danh_sach_danh_gia) > 0): ?>
                            <?php while ($danh_gia = mysqli_fetch_assoc($result_danh_sach_danh_gia)): ?>
                                <article class="rating-list-item">
                                    <div class="rating-list-header">

                                        <div>
                                            <strong>
                                                <?php echo htmlspecialchars($danh_gia["ho_ten"]); ?>
                                            </strong>

                                            <?php if ($danh_gia["ma_nguoi_dung"] == $ma_nguoi_dung): ?>
                                                <span class="rating-owner-badge">
                                                    Đánh giá của bạn
                                                </span>
                                            <?php endif; ?>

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

                                            <?php if ($danh_gia["ma_nguoi_dung"] == $ma_nguoi_dung): ?>

                                                <button
                                                    type="button"
                                                    class="rating-delete-btn js-rating-delete"
                                                    title="Xóa đánh giá"
                                                    aria-label="Xóa đánh giá">
                                                    <i class="bi bi-x-lg"></i>
                                                </button>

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
                                    <?php endif; ?>
                                </article>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <div class="rating-empty">
                                <i class="bi bi-star"></i>

                                <p>Chưa có đánh giá cho tài liệu này.</p>
                                <span>Hãy là người đầu tiên chia sẻ nhận xét.</span>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </section>

        <?php endif; ?>
    </div>
</div>

<?php if ($thong_bao !== "" || $loi !== ""): ?>
    <div
        id="serverToastMessage"
        data-message="<?php echo htmlspecialchars(
                            $thong_bao !== "" ? $thong_bao : $loi,
                            ENT_QUOTES,
                            "UTF-8"
                        ); ?>"
        data-type="<?php echo $thong_bao !== "" ? "success" : "error"; ?>"
        hidden>
    </div>
<?php endif; ?>

<script src="assets/js/toast.js?v=2"></script>
<script src="assets/js/tailieu.js?v=3"></script>

<?php include "includes/footer.php"; ?>