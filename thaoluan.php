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
$trang_yeu_cau = max(1, intval($_GET["page"] ?? $_POST["page"] ?? 1));

// Lấy thông tin tài liệu và kiểm tra quyền truy cập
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
        nd.ho_ten AS nguoi_dang
    FROM tai_lieu tl
    LEFT JOIN hoc_phan hp
        ON tl.ma_hoc_phan = hp.ma_hoc_phan
    LEFT JOIN nguoi_dung nd
        ON tl.ma_nguoi_dung = nd.ma_nguoi_dung
    WHERE tl.ma_tai_lieu = ?
      AND tl.trang_thai_duyet = 'da_duyet'
      AND (
          tl.che_do_chia_se = 'cong_khai'
          OR tl.ma_nguoi_dung = ?
      )
    LIMIT 1
";

$stmt_tai_lieu = mysqli_prepare($conn, $sql_tai_lieu);
mysqli_stmt_bind_param($stmt_tai_lieu, "ii", $ma_tai_lieu, $ma_nguoi_dung);
mysqli_stmt_execute($stmt_tai_lieu);
$result_tai_lieu = mysqli_stmt_get_result($stmt_tai_lieu);
$tai_lieu = mysqli_fetch_assoc($result_tai_lieu);

if (!$tai_lieu) {
    header("Location: index.php");
    exit();
}

// Đăng bình luận gốc hoặc phản hồi
if (
    $_SERVER["REQUEST_METHOD"] === "POST"
    && ($_POST["hanh_dong"] ?? "") === "dang_thao_luan"
) {
    $noi_dung = trim($_POST["noi_dung"] ?? "");
    $ma_binh_luan_cha = intval($_POST["ma_binh_luan_cha"] ?? 0);
    $ma_binh_luan_cha = $ma_binh_luan_cha > 0 ? $ma_binh_luan_cha : null;

    if ($noi_dung === "") {
        $_SESSION["flash_error"] = "Vui lòng nhập nội dung thảo luận.";
    } elseif (mb_strlen($noi_dung) > 2000) {
        $_SESSION["flash_error"] = "Nội dung thảo luận không được vượt quá 2000 ký tự.";
    } else {
        $binh_luan_cha = null;

        if ($ma_binh_luan_cha !== null) {
            $sql_kiem_tra_cha = "
                SELECT bl.ma_binh_luan
                FROM binh_luan bl
                WHERE bl.ma_binh_luan = ?
                  AND bl.ma_tai_lieu = ?
                LIMIT 1
            ";

            $stmt_kiem_tra_cha = mysqli_prepare($conn, $sql_kiem_tra_cha);
            mysqli_stmt_bind_param($stmt_kiem_tra_cha, "ii", $ma_binh_luan_cha, $ma_tai_lieu);
            mysqli_stmt_execute($stmt_kiem_tra_cha);
            $result_kiem_tra_cha = mysqli_stmt_get_result($stmt_kiem_tra_cha);
            $binh_luan_cha = mysqli_fetch_assoc($result_kiem_tra_cha);

            if (!$binh_luan_cha) {
                $_SESSION["flash_error"] = "Bình luận cần trả lời không tồn tại.";
            }
        }

        if ($ma_binh_luan_cha === null || $binh_luan_cha) {
            $sql_them_binh_luan = "
                INSERT INTO binh_luan (
                    ma_tai_lieu,
                    ma_binh_luan_cha,
                    ma_nguoi_dung,
                    noi_dung
                )
                VALUES (?, ?, ?, ?)
            ";

            $stmt_them_binh_luan = mysqli_prepare($conn, $sql_them_binh_luan);
            mysqli_stmt_bind_param(
                $stmt_them_binh_luan,
                "iiis",
                $ma_tai_lieu,
                $ma_binh_luan_cha,
                $ma_nguoi_dung,
                $noi_dung
            );
            mysqli_stmt_execute($stmt_them_binh_luan);

            $_SESSION["flash_success"] = $ma_binh_luan_cha === null
                ? "Đã đăng nội dung thảo luận."
                : "Đã gửi phản hồi.";
        }
    }

    $redirect = "thaoluan.php?id=" . $ma_tai_lieu
        . "&page=" . ($ma_binh_luan_cha === null ? 1 : $trang_yeu_cau)
        . "&from=" . urlencode($from);

    if ($ma_binh_luan_cha !== null) {
        $redirect .= "#binh-luan-" . $ma_binh_luan_cha;
    }

    header("Location: " . $redirect);
    exit();
}

// Xóa bình luận hoặc phản hồi của chính người dùng
if (
    $_SERVER["REQUEST_METHOD"] === "POST"
    && ($_POST["hanh_dong"] ?? "") === "xoa_thao_luan"
) {
    $ma_binh_luan = intval($_POST["ma_binh_luan"] ?? 0);

    if ($ma_binh_luan > 0) {
        $sql_xoa_binh_luan = "
            DELETE FROM binh_luan
            WHERE ma_binh_luan = ?
              AND ma_tai_lieu = ?
              AND ma_nguoi_dung = ?
        ";

        $stmt_xoa_binh_luan = mysqli_prepare($conn, $sql_xoa_binh_luan);
        mysqli_stmt_bind_param(
            $stmt_xoa_binh_luan,
            "iii",
            $ma_binh_luan,
            $ma_tai_lieu,
            $ma_nguoi_dung
        );
        mysqli_stmt_execute($stmt_xoa_binh_luan);

        if (mysqli_stmt_affected_rows($stmt_xoa_binh_luan) > 0) {
            $_SESSION["flash_success"] = "Đã xóa nội dung thảo luận.";
        } else {
            $_SESSION["flash_error"] = "Không thể xóa nội dung thảo luận này.";
        }
    }

    header(
        "Location: thaoluan.php?id=" . $ma_tai_lieu
            . "&page=" . $trang_yeu_cau
            . "&from=" . urlencode($from)
    );
    exit();
}

// Đếm bình luận gốc để phân trang
$sql_dem_binh_luan_goc = "
    SELECT COUNT(*) AS tong_so
    FROM binh_luan
    WHERE ma_tai_lieu = ?
      AND ma_binh_luan_cha IS NULL
";
$stmt_dem_binh_luan_goc = mysqli_prepare($conn, $sql_dem_binh_luan_goc);
mysqli_stmt_bind_param($stmt_dem_binh_luan_goc, "i", $ma_tai_lieu);
mysqli_stmt_execute($stmt_dem_binh_luan_goc);
$result_dem_binh_luan_goc = mysqli_stmt_get_result($stmt_dem_binh_luan_goc);
$du_lieu_dem_goc = mysqli_fetch_assoc($result_dem_binh_luan_goc);
$tong_so_binh_luan_goc = intval($du_lieu_dem_goc["tong_so"] ?? 0);

// Đếm toàn bộ nội dung, gồm bình luận gốc và phản hồi
$sql_dem_tat_ca = "
    SELECT COUNT(*) AS tong_so
    FROM binh_luan
    WHERE ma_tai_lieu = ?
";
$stmt_dem_tat_ca = mysqli_prepare($conn, $sql_dem_tat_ca);
mysqli_stmt_bind_param($stmt_dem_tat_ca, "i", $ma_tai_lieu);
mysqli_stmt_execute($stmt_dem_tat_ca);
$result_dem_tat_ca = mysqli_stmt_get_result($stmt_dem_tat_ca);
$du_lieu_dem_tat_ca = mysqli_fetch_assoc($result_dem_tat_ca);
$tong_so_noi_dung = intval($du_lieu_dem_tat_ca["tong_so"] ?? 0);

// Phân trang chỉ áp dụng cho bình luận gốc
$so_binh_luan_moi_trang = 10;
$trang_hien_tai = $trang_yeu_cau;
$tong_so_trang = max(1, (int) ceil($tong_so_binh_luan_goc / $so_binh_luan_moi_trang));

if ($trang_hien_tai > $tong_so_trang) {
    $trang_hien_tai = $tong_so_trang;
}

$vi_tri_bat_dau = ($trang_hien_tai - 1) * $so_binh_luan_moi_trang;

// Lấy bình luận gốc của trang hiện tại
$sql_binh_luan_goc = "
    SELECT
        bl.ma_binh_luan,
        bl.ma_binh_luan_cha,
        bl.ma_nguoi_dung,
        bl.noi_dung,
        bl.ngay_binh_luan,
        nd.ho_ten
    FROM binh_luan bl
    LEFT JOIN nguoi_dung nd
        ON bl.ma_nguoi_dung = nd.ma_nguoi_dung
    WHERE bl.ma_tai_lieu = ?
      AND bl.ma_binh_luan_cha IS NULL
    ORDER BY bl.ngay_binh_luan DESC
    LIMIT ? OFFSET ?
";
$stmt_binh_luan_goc = mysqli_prepare($conn, $sql_binh_luan_goc);
mysqli_stmt_bind_param(
    $stmt_binh_luan_goc,
    "iii",
    $ma_tai_lieu,
    $so_binh_luan_moi_trang,
    $vi_tri_bat_dau
);
mysqli_stmt_execute($stmt_binh_luan_goc);
$result_binh_luan_goc = mysqli_stmt_get_result($stmt_binh_luan_goc);

$binh_luan_goc = [];
while ($dong = mysqli_fetch_assoc($result_binh_luan_goc)) {
    $binh_luan_goc[] = $dong;
}

// Lấy toàn bộ phản hồi của tài liệu và dựng cây trong PHP
$sql_phan_hoi = "
    SELECT
        bl.ma_binh_luan,
        bl.ma_binh_luan_cha,
        bl.ma_nguoi_dung,
        bl.noi_dung,
        bl.ngay_binh_luan,
        nd.ho_ten
    FROM binh_luan bl
    LEFT JOIN nguoi_dung nd
        ON bl.ma_nguoi_dung = nd.ma_nguoi_dung
    WHERE bl.ma_tai_lieu = ?
      AND bl.ma_binh_luan_cha IS NOT NULL
    ORDER BY bl.ngay_binh_luan ASC
";
$stmt_phan_hoi = mysqli_prepare($conn, $sql_phan_hoi);
mysqli_stmt_bind_param($stmt_phan_hoi, "i", $ma_tai_lieu);
mysqli_stmt_execute($stmt_phan_hoi);
$result_phan_hoi = mysqli_stmt_get_result($stmt_phan_hoi);

$phan_hoi_theo_cha = [];
$ten_nguoi_dung_theo_binh_luan = [];

foreach ($binh_luan_goc as $goc) {
    $ten_nguoi_dung_theo_binh_luan[intval($goc["ma_binh_luan"])] = $goc["ho_ten"] ?? "Người dùng";
}

while ($phan_hoi = mysqli_fetch_assoc($result_phan_hoi)) {
    $ma_cha = intval($phan_hoi["ma_binh_luan_cha"]);
    $phan_hoi_theo_cha[$ma_cha][] = $phan_hoi;
    $ten_nguoi_dung_theo_binh_luan[intval($phan_hoi["ma_binh_luan"])] = $phan_hoi["ho_ten"] ?? "Người dùng";
}

// Hiển thị reply nhiều cấp nhưng chỉ thụt tối đa 2 cấp
function hienThiPhanHoi(
    array $phan_hoi,
    array $phan_hoi_theo_cha,
    array $ten_nguoi_dung_theo_binh_luan,
    int $ma_nguoi_dung,
    int $ma_tai_lieu,
    int $trang_hien_tai,
    string $from,
    int $do_sau = 1,
    array $duong_di = []
): void {
    $ma_binh_luan = intval($phan_hoi["ma_binh_luan"]);

    if (isset($duong_di[$ma_binh_luan])) {
        return;
    }

    $duong_di[$ma_binh_luan] = true;
    $ma_cha = intval($phan_hoi["ma_binh_luan_cha"]);
    $ten_nguoi_duoc_tra_loi = $ten_nguoi_dung_theo_binh_luan[$ma_cha] ?? "người dùng";
    $cap_hien_thi = min($do_sau, 2);
?>
    <article
        class="discussion-reply discussion-reply-level-<?php echo $cap_hien_thi; ?>"
        id="binh-luan-<?php echo $ma_binh_luan; ?>">
        <div class="discussion-item-avatar">
            <i class="bi bi-person-circle"></i>
        </div>

        <div class="discussion-item-content">
            <div class="discussion-item-header">
                <div>
                    <div class="discussion-reply-name-line">

                        <strong class="reply-author">
                            <?php echo htmlspecialchars($phan_hoi["ho_ten"] ?? "Người dùng"); ?>
                        </strong>

                        <i class="bi bi-caret-right-fill"></i>

                        <span class="reply-target">
                            <?php echo htmlspecialchars($ten_nguoi_duoc_tra_loi); ?>
                        </span>

                    </div>

                    <time>
                        <?php echo date("d/m/Y H:i", strtotime($phan_hoi["ngay_binh_luan"])); ?>
                    </time>
                </div>

                <?php if (intval($phan_hoi["ma_nguoi_dung"]) === $ma_nguoi_dung): ?>
                    <form
                        method="POST"
                        action="thaoluan.php?id=<?php echo $ma_tai_lieu; ?>&page=<?php echo $trang_hien_tai; ?>&from=<?php echo urlencode($from); ?>"
                        class="discussion-delete-form"
                        onsubmit="return confirm('Bạn có chắc muốn xóa phản hồi này? Các phản hồi bên dưới cũng sẽ bị xóa.');">
                        <input type="hidden" name="hanh_dong" value="xoa_thao_luan">
                        <input type="hidden" name="ma_binh_luan" value="<?php echo $ma_binh_luan; ?>">
                        <input type="hidden" name="page" value="<?php echo $trang_hien_tai; ?>">
                        <input type="hidden" name="from" value="<?php echo htmlspecialchars($from); ?>">

                        <button type="submit" class="discussion-delete-btn" title="Xóa phản hồi" aria-label="Xóa phản hồi">
                            <i class="bi bi-x-lg"></i>
                        </button>
                    </form>
                <?php endif; ?>
            </div>

            <p><?php echo nl2br(htmlspecialchars($phan_hoi["noi_dung"])); ?></p>

            <button
                type="button"
                class="discussion-reply-toggle"
                data-reply-target="reply-form-<?php echo $ma_binh_luan; ?>">
                <i class="bi bi-reply"></i>
                Trả lời
            </button>

            <form
                method="POST"
                action="thaoluan.php?id=<?php echo $ma_tai_lieu; ?>&page=<?php echo $trang_hien_tai; ?>&from=<?php echo urlencode($from); ?>"
                class="discussion-reply-form"
                id="reply-form-<?php echo $ma_binh_luan; ?>"
                hidden>
                <input type="hidden" name="hanh_dong" value="dang_thao_luan">
                <input type="hidden" name="ma_binh_luan_cha" value="<?php echo $ma_binh_luan; ?>">
                <input type="hidden" name="page" value="<?php echo $trang_hien_tai; ?>">
                <input type="hidden" name="from" value="<?php echo htmlspecialchars($from); ?>">

                <textarea
                    name="noi_dung"
                    rows="3"
                    maxlength="2000"
                    placeholder="Trả lời <?php echo htmlspecialchars($phan_hoi["ho_ten"] ?? "người dùng"); ?>..."
                    required></textarea>

                <div class="discussion-reply-form-actions">
                    <button type="button" class="discussion-reply-cancel" data-reply-cancel="reply-form-<?php echo $ma_binh_luan; ?>">
                        Hủy
                    </button>
                    <button type="submit" class="discussion-reply-submit">
                        <i class="bi bi-send"></i>
                        Gửi phản hồi
                    </button>
                </div>
            </form>
        </div>
    </article>
<?php

    foreach ($phan_hoi_theo_cha[$ma_binh_luan] ?? [] as $con) {
        hienThiPhanHoi(
            $con,
            $phan_hoi_theo_cha,
            $ten_nguoi_dung_theo_binh_luan,
            $ma_nguoi_dung,
            $ma_tai_lieu,
            $trang_hien_tai,
            $from,
            $do_sau + 1,
            $duong_di
        );
    }
}

include "includes/header.php";
include "includes/navbar.php";
?>

<div class="container">
    <div class="card discussion-page">
        <a href="tailieu.php?id=<?php echo $ma_tai_lieu; ?>&from=<?php echo urlencode($from); ?>" class="back-link">
            <i class="bi bi-chevron-left"></i>
            <span>Quay lại</span>
        </a>

        <div class="discussion-header">
            <div>
                <h2>
                    <i class="bi bi-chat-left-text"></i>
                    Thảo luận
                </h2>

                <p class="discussion-document-title">
                    <?php echo htmlspecialchars($tai_lieu["ten_tai_lieu"]); ?>
                </p>

                <p class="discussion-document-meta">
                    <?php echo htmlspecialchars($tai_lieu["ten_hoc_phan"] ?? ""); ?>

                    <?php if (!empty($tai_lieu["ma_hoc_phan_truong"])): ?>
                        (<?php echo htmlspecialchars($tai_lieu["ma_hoc_phan_truong"]); ?>)
                    <?php endif; ?>

                    <?php if (!empty($tai_lieu["nguoi_dang"])): ?>
                        · Đăng bởi <?php echo htmlspecialchars($tai_lieu["nguoi_dang"]); ?>
                    <?php endif; ?>
                </p>
            </div>

            <div class="discussion-count">
                <i class="bi bi-chat-dots"></i>
                <strong><?php echo $tong_so_noi_dung; ?></strong>
                <span>Nội dung</span>
            </div>
        </div>

        <section class="discussion-form-section">
            <div class="discussion-form-heading">
                <h3>Tham gia thảo luận</h3>
            </div>

            <form
                method="POST"
                action="thaoluan.php?id=<?php echo $ma_tai_lieu; ?>&from=<?php echo urlencode($from); ?>"
                class="discussion-form">
                <input type="hidden" name="hanh_dong" value="dang_thao_luan">
                <input type="hidden" name="page" value="1">
                <input type="hidden" name="from" value="<?php echo htmlspecialchars($from); ?>">

                <textarea
                    id="noi_dung_thao_luan"
                    name="noi_dung"
                    rows="5"
                    maxlength="2000"
                    placeholder="Nhập câu hỏi hoặc nội dung bạn muốn trao đổi..."
                    required></textarea>

                <div class="discussion-form-footer">
                    <span>Tối đa 2000 ký tự</span>
                    <button type="submit" class="discussion-submit">
                        <i class="bi bi-send"></i>
                        Đăng thảo luận
                    </button>
                </div>
            </form>
        </section>

        <section class="discussion-list-section">
            <div class="discussion-list-heading">
                <h3>
                    Chủ đề thảo luận
                    <span><?php echo $tong_so_binh_luan_goc; ?></span>
                </h3>
            </div>

            <?php if (!empty($binh_luan_goc)): ?>
                <div class="discussion-list">
                    <?php foreach ($binh_luan_goc as $binh_luan): ?>
                        <?php $ma_binh_luan_goc = intval($binh_luan["ma_binh_luan"]); ?>

                        <article class="discussion-thread" id="binh-luan-<?php echo $ma_binh_luan_goc; ?>">
                            <div class="discussion-item">
                                <div class="discussion-item-avatar">
                                    <i class="bi bi-person-circle"></i>
                                </div>

                                <div class="discussion-item-content">
                                    <div class="discussion-item-header">
                                        <div>
                                            <strong><?php echo htmlspecialchars($binh_luan["ho_ten"] ?? "Người dùng"); ?></strong>
                                            <time><?php echo date("d/m/Y H:i", strtotime($binh_luan["ngay_binh_luan"])); ?></time>
                                        </div>

                                        <?php if (intval($binh_luan["ma_nguoi_dung"]) === $ma_nguoi_dung): ?>
                                            <form
                                                method="POST"
                                                action="thaoluan.php?id=<?php echo $ma_tai_lieu; ?>&page=<?php echo $trang_hien_tai; ?>&from=<?php echo urlencode($from); ?>"
                                                class="discussion-delete-form"
                                                onsubmit="return confirm('Bạn có chắc muốn xóa bình luận này? Toàn bộ phản hồi bên dưới cũng sẽ bị xóa.');">
                                                <input type="hidden" name="hanh_dong" value="xoa_thao_luan">
                                                <input type="hidden" name="ma_binh_luan" value="<?php echo $ma_binh_luan_goc; ?>">
                                                <input type="hidden" name="page" value="<?php echo $trang_hien_tai; ?>">
                                                <input type="hidden" name="from" value="<?php echo htmlspecialchars($from); ?>">

                                                <button type="submit" class="discussion-delete-btn" title="Xóa bình luận" aria-label="Xóa bình luận">
                                                    <i class="bi bi-x-lg"></i>
                                                </button>
                                            </form>
                                        <?php endif; ?>
                                    </div>

                                    <p><?php echo nl2br(htmlspecialchars($binh_luan["noi_dung"])); ?></p>

                                    <button
                                        type="button"
                                        class="discussion-reply-toggle"
                                        data-reply-target="reply-form-<?php echo $ma_binh_luan_goc; ?>">
                                        <i class="bi bi-reply"></i>
                                        Trả lời
                                    </button>

                                    <form
                                        method="POST"
                                        action="thaoluan.php?id=<?php echo $ma_tai_lieu; ?>&page=<?php echo $trang_hien_tai; ?>&from=<?php echo urlencode($from); ?>"
                                        class="discussion-reply-form"
                                        id="reply-form-<?php echo $ma_binh_luan_goc; ?>"
                                        hidden>
                                        <input type="hidden" name="hanh_dong" value="dang_thao_luan">
                                        <input type="hidden" name="ma_binh_luan_cha" value="<?php echo $ma_binh_luan_goc; ?>">
                                        <input type="hidden" name="page" value="<?php echo $trang_hien_tai; ?>">
                                        <input type="hidden" name="from" value="<?php echo htmlspecialchars($from); ?>">

                                        <textarea
                                            name="noi_dung"
                                            rows="3"
                                            maxlength="2000"
                                            placeholder="Trả lời <?php echo htmlspecialchars($binh_luan["ho_ten"] ?? "người dùng"); ?>..."
                                            required></textarea>

                                        <div class="discussion-reply-form-actions">
                                            <button type="button" class="discussion-reply-cancel" data-reply-cancel="reply-form-<?php echo $ma_binh_luan_goc; ?>">
                                                Hủy
                                            </button>
                                            <button type="submit" class="discussion-reply-submit">
                                                <i class="bi bi-send"></i>
                                                Gửi phản hồi
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>

                            <?php
                            foreach ($phan_hoi_theo_cha[$ma_binh_luan_goc] ?? [] as $phan_hoi) {
                                hienThiPhanHoi(
                                    $phan_hoi,
                                    $phan_hoi_theo_cha,
                                    $ten_nguoi_dung_theo_binh_luan,
                                    $ma_nguoi_dung,
                                    $ma_tai_lieu,
                                    $trang_hien_tai,
                                    $from
                                );
                            }
                            ?>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="discussion-empty">
                    <i class="bi bi-chat-left-dots"></i>
                    <p>Chưa có nội dung thảo luận.</p>
                    <span>Hãy là người đầu tiên đặt câu hỏi hoặc chia sẻ ý kiến.</span>
                </div>
            <?php endif; ?>

            <?php if ($tong_so_trang > 1): ?>
                <nav class="pagination discussion-pagination">
                    <?php if ($trang_hien_tai > 1): ?>
                        <a href="thaoluan.php?id=<?php echo $ma_tai_lieu; ?>&page=<?php echo $trang_hien_tai - 1; ?>&from=<?php echo urlencode($from); ?>" title="Trang trước">
                            <i class="bi bi-chevron-left"></i>
                        </a>
                    <?php endif; ?>

                    <?php
                    $trang_bat_dau = max(1, $trang_hien_tai - 2);
                    $trang_ket_thuc = min($tong_so_trang, $trang_hien_tai + 2);
                    ?>

                    <?php if ($trang_bat_dau > 1): ?>
                        <a href="thaoluan.php?id=<?php echo $ma_tai_lieu; ?>&page=1&from=<?php echo urlencode($from); ?>">1</a>
                        <?php if ($trang_bat_dau > 2): ?>
                            <span class="pagination-dots">...</span>
                        <?php endif; ?>
                    <?php endif; ?>

                    <?php for ($trang = $trang_bat_dau; $trang <= $trang_ket_thuc; $trang++): ?>
                        <a
                            href="thaoluan.php?id=<?php echo $ma_tai_lieu; ?>&page=<?php echo $trang; ?>&from=<?php echo urlencode($from); ?>"
                            class="<?php echo $trang === $trang_hien_tai ? "active" : ""; ?>">
                            <?php echo $trang; ?>
                        </a>
                    <?php endfor; ?>

                    <?php if ($trang_ket_thuc < $tong_so_trang): ?>
                        <?php if ($trang_ket_thuc < $tong_so_trang - 1): ?>
                            <span class="pagination-dots">...</span>
                        <?php endif; ?>
                        <a href="thaoluan.php?id=<?php echo $ma_tai_lieu; ?>&page=<?php echo $tong_so_trang; ?>&from=<?php echo urlencode($from); ?>">
                            <?php echo $tong_so_trang; ?>
                        </a>
                    <?php endif; ?>

                    <?php if ($trang_hien_tai < $tong_so_trang): ?>
                        <a href="thaoluan.php?id=<?php echo $ma_tai_lieu; ?>&page=<?php echo $trang_hien_tai + 1; ?>&from=<?php echo urlencode($from); ?>" title="Trang sau">
                            <i class="bi bi-chevron-right"></i>
                        </a>
                    <?php endif; ?>
                </nav>
            <?php endif; ?>
        </section>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        document.querySelectorAll("[data-reply-target]").forEach(function(button) {
            button.addEventListener("click", function() {
                var targetId = button.getAttribute("data-reply-target");
                var form = document.getElementById(targetId);

                if (!form) {
                    return;
                }

                document.querySelectorAll(".discussion-reply-form").forEach(function(otherForm) {
                    if (otherForm !== form) {
                        otherForm.hidden = true;
                    }
                });

                form.hidden = !form.hidden;

                if (!form.hidden) {
                    var textarea = form.querySelector("textarea");
                    if (textarea) {
                        textarea.focus();
                    }
                }
            });
        });

        document.querySelectorAll("[data-reply-cancel]").forEach(function(button) {
            button.addEventListener("click", function() {
                var targetId = button.getAttribute("data-reply-cancel");
                var form = document.getElementById(targetId);

                if (form) {
                    form.hidden = true;
                }
            });
        });
    });
</script>

<?php include "includes/footer.php"; ?>