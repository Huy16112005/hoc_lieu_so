<?php

require_once __DIR__ . "/includes/admin-auth.php";
require_once __DIR__ . "/../config/database.php";

$page_title = "Chi tiết tài liệu";
$admin_page = "documents";

$ma_tai_lieu = isset($_GET["id"])
    ? intval($_GET["id"])
    : 0;

if ($ma_tai_lieu <= 0) {
    header("Location: tailieu.php?trang_thai=cho_duyet");
    exit();
}

/*
|--------------------------------------------------------------------------
| Lấy đầy đủ thông tin tài liệu
|--------------------------------------------------------------------------
*/
$sql = "
    SELECT
        tl.*,

        nd.ho_ten AS ten_nguoi_dang,
        nd.ma_so_sinh_vien,
        nd.email,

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

    WHERE tl.ma_tai_lieu = ?

    LIMIT 1
";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param(
    $stmt,
    "i",
    $ma_tai_lieu
);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$tai_lieu = mysqli_fetch_assoc($result);

if (!$tai_lieu) {
    header("Location: tailieu.php?trang_thai=cho_duyet");
    exit();
}

/*
|--------------------------------------------------------------------------
| Hàm hỗ trợ
|--------------------------------------------------------------------------
*/
function formatFileSizeAdminDetail($bytes): string
{
    $bytes = (int) $bytes;

    if ($bytes >= 1073741824) {
        return round($bytes / 1073741824, 1) . " GB";
    }

    if ($bytes >= 1048576) {
        return round($bytes / 1048576, 1) . " MB";
    }

    if ($bytes >= 1024) {
        return round($bytes / 1024, 1) . " KB";
    }

    return $bytes . " B";
}

function layNhanTrangThai(string $trang_thai): string
{
    if ($trang_thai === "da_duyet") {
        return "Đã duyệt";
    }

    if ($trang_thai === "tu_choi") {
        return "Đã từ chối";
    }

    return "Chờ duyệt";
}

function layClassTrangThai(string $trang_thai): string
{
    if ($trang_thai === "da_duyet") {
        return "admin-status-approved";
    }

    if ($trang_thai === "tu_choi") {
        return "admin-status-rejected";
    }

    return "admin-status-pending";
}

function layIconTrangThai(string $trang_thai): string
{
    if ($trang_thai === "da_duyet") {
        return "bi-check-circle-fill";
    }

    if ($trang_thai === "tu_choi") {
        return "bi-x-circle-fill";
    }

    return "bi-clock-fill";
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
                <h1>Chi tiết tài liệu</h1>
                
            </div>
        </div>

        <div class="admin-account">
            <div class="admin-account-icon">
                <i class="bi bi-person-circle"></i>
            </div>

            <div class="admin-account-info">
                <strong>
                    <?php echo htmlspecialchars(
                        $_SESSION["ho_ten"]
                        ?? "Quản trị viên"
                    ); ?>
                </strong>

                <span>Quản trị viên</span>
            </div>
        </div>
    </header>

    <div class="admin-content">
        <div class="admin-detail-navigation">
            <a
                href="tailieu.php?trang_thai=<?php
                    echo urlencode(
                        $tai_lieu["trang_thai_duyet"]
                    );
                ?>"
                class="admin-back-link"
            >
                <i class="bi bi-arrow-left"></i>
                Quay lại danh sách
            </a>

            <span>
                Mã tài liệu:
                <strong>
                    #<?php echo intval(
                        $tai_lieu["ma_tai_lieu"]
                    ); ?>
                </strong>
            </span>
        </div>

        <section class="admin-detail-banner">
            <div>
                <span class="admin-detail-banner-label">
                    CTU Learning Resources
                </span>

                <h2>
                    <?php echo htmlspecialchars(
                        $tai_lieu["ten_tai_lieu"]
                    ); ?>
                </h2>

                <p>
                    Tài liệu được tải lên bởi
                    <strong>
                        <?php echo htmlspecialchars(
                            $tai_lieu["ten_nguoi_dang"]
                            ?? "Không xác định"
                        ); ?>
                    </strong>
                </p>
            </div>

            <span class="admin-status <?php
                echo layClassTrangThai(
                    $tai_lieu["trang_thai_duyet"]
                );
            ?>">
                <i class="bi <?php
                    echo layIconTrangThai(
                        $tai_lieu["trang_thai_duyet"]
                    );
                ?>"></i>

                <?php echo layNhanTrangThai(
                    $tai_lieu["trang_thai_duyet"]
                ); ?>
            </span>
        </section>

        <section class="admin-detail-layout">
            <aside class="admin-detail-file-panel">
                <div class="admin-detail-file-preview">
                    <div class="admin-detail-file-paper">
                        <i class="bi bi-file-earmark-text"></i>

                        <strong>
                            <?php echo strtoupper(
                                htmlspecialchars(
                                    $tai_lieu["dinh_dang_file"]
                                    ?? "FILE"
                                )
                            ); ?>
                        </strong>
                    </div>
                </div>

                <div class="admin-detail-file-name">
                    <span>Tệp gốc</span>

                    <strong>
                        <?php echo htmlspecialchars(
                            $tai_lieu["ten_file_goc"]
                        ); ?>
                    </strong>
                </div>

                <div class="admin-detail-file-meta">
                    <div>
                        <i class="bi bi-hdd"></i>

                        <span>
                            <?php echo formatFileSizeAdminDetail(
                                $tai_lieu["kich_thuoc_file"]
                            ); ?>
                        </span>
                    </div>

                    <div>
                        <i class="bi bi-filetype-pdf"></i>

                        <span>
                            <?php echo strtoupper(
                                htmlspecialchars(
                                    $tai_lieu["dinh_dang_file"]
                                    ?? "Không rõ"
                                )
                            ); ?>
                        </span>
                    </div>
                </div>

                <?php
                $preview_san_sang =
                    !empty($tai_lieu["ten_file_preview"])
                    && ($tai_lieu["trang_thai_preview"] ?? "")
                        === "san_sang"
                    && is_file(
                        __DIR__
                        . "/../"
                        . $tai_lieu["ten_file_preview"]
                    );
                ?>

                <?php if ($preview_san_sang): ?>
                    <a
                        href="xem-tailieu.php?id=<?php echo intval(
                            $tai_lieu["ma_tai_lieu"]
                        ); ?>"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="admin-detail-view-file"
                    >
                        <i class="bi bi-eye"></i>
                        Mở và kiểm tra tệp
                    </a>
                <?php elseif (
                    in_array(
                        $tai_lieu["trang_thai_preview"] ?? "",
                        ["cho_xu_ly", "dang_xu_ly"],
                        true
                    )
                ): ?>
                    <div
                        class="admin-detail-view-file"
                        style="
                            pointer-events: none;
                            opacity: 0.7;
                            cursor: default;
                        "
                    >
                        <i class="bi bi-hourglass-split"></i>
                        Đang xử lý bản xem trước...
                    </div>
                <?php else: ?>
                    <a
                        href="../<?php echo htmlspecialchars(
                            $tai_lieu["ten_file_luu"]
                        ); ?>"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="admin-detail-view-file"
                        title="Không có bản xem trước PDF, mở tệp gốc"
                    >
                        <i class="bi bi-file-earmark-arrow-down"></i>
                        Mở tệp gốc (chưa có bản xem trước)
                    </a>
                <?php endif; ?>
            </aside>

            <div class="admin-detail-information">
                <section class="admin-detail-section">
                    <div class="admin-detail-section-heading">
                        <i class="bi bi-info-circle"></i>

                        <div>
                            <h3>Thông tin tài liệu</h3>
                            <p>
                                Thông tin cơ bản do người dùng cung cấp.
                            </p>
                        </div>
                    </div>

                    <div class="admin-detail-info-grid">
                        <div class="admin-detail-info-item">
                            <span>
                                <i class="bi bi-person"></i>
                                Người đăng
                            </span>

                            <strong>
                                <?php echo htmlspecialchars(
                                    $tai_lieu["ten_nguoi_dang"]
                                    ?? "Không xác định"
                                ); ?>
                            </strong>
                        </div>

                        <div class="admin-detail-info-item">
                            <span>
                                <i class="bi bi-person-vcard"></i>
                                Mã số sinh viên
                            </span>

                            <strong>
                                <?php echo htmlspecialchars(
                                    $tai_lieu["ma_so_sinh_vien"]
                                    ?? "Không có"
                                ); ?>
                            </strong>
                        </div>

                        <div class="admin-detail-info-item">
                            <span>
                                <i class="bi bi-envelope"></i>
                                Email
                            </span>

                            <strong>
                                <?php echo htmlspecialchars(
                                    $tai_lieu["email"]
                                    ?? "Không có"
                                ); ?>
                            </strong>
                        </div>

                        <div class="admin-detail-info-item">
                            <span>
                                <i class="bi bi-journal-bookmark"></i>
                                Học phần
                            </span>

                            <strong>
                                <?php echo htmlspecialchars(
                                    ($tai_lieu[
                                        "ma_hoc_phan_truong"
                                    ] ?? "")
                                    . " - "
                                    . ($tai_lieu[
                                        "ten_hoc_phan"
                                    ] ?? "Không xác định")
                                ); ?>
                            </strong>
                        </div>

                        <div class="admin-detail-info-item">
                            <span>
                                <i class="bi bi-tags"></i>
                                Loại tài liệu
                            </span>

                            <strong>
                                <?php echo htmlspecialchars(
                                    $tai_lieu[
                                        "ten_loai_tai_lieu"
                                    ]
                                    ?? "Không xác định"
                                ); ?>
                            </strong>
                        </div>

                        <div class="admin-detail-info-item">
                            <span>
                                <i class="bi bi-calendar3"></i>
                                Ngày tải lên
                            </span>

                            <strong>
                                <?php echo date(
                                    "d/m/Y H:i",
                                    strtotime(
                                        $tai_lieu["ngay_tai_len"]
                                    )
                                ); ?>
                            </strong>
                        </div>

                        <div class="admin-detail-info-item">
                            <span>
                                <i class="bi bi-share"></i>
                                Chế độ chia sẻ
                            </span>

                            <strong>
                                <?php if (
                                    $tai_lieu["che_do_chia_se"]
                                    === "cong_khai"
                                ): ?>
                                    <span class="admin-detail-share public">
                                        <i class="bi bi-globe2"></i>
                                        Công khai
                                    </span>
                                <?php else: ?>
                                    <span class="admin-detail-share private">
                                        <i class="bi bi-lock-fill"></i>
                                        Riêng tư
                                    </span>
                                <?php endif; ?>
                            </strong>
                        </div>

                        <div class="admin-detail-info-item">
                            <span>
                                <i class="bi bi-bar-chart"></i>
                                Lượt xem và tải
                            </span>

                            <strong>
                                <i class="bi bi-eye"></i>
                                <?php echo intval(
                                    $tai_lieu["luot_xem"] ?? 0
                                ); ?>

                                &nbsp;&nbsp;

                                <i class="bi bi-download"></i>
                                <?php echo intval(
                                    $tai_lieu["luot_tai"] ?? 0
                                ); ?>
                            </strong>
                        </div>
                    </div>
                </section>

                <section class="admin-detail-section">
                    <div class="admin-detail-section-heading">
                        <i class="bi bi-card-text"></i>

                        <div>
                            <h3>Mô tả tài liệu</h3>
                            <p>
                                Nội dung mô tả được cung cấp khi tải lên.
                            </p>
                        </div>
                    </div>

                    <div class="admin-detail-description">
                        <?php if (
                            !empty(trim($tai_lieu["mo_ta"] ?? ""))
                        ): ?>
                            <p>
                                <?php echo nl2br(
                                    htmlspecialchars(
                                        $tai_lieu["mo_ta"]
                                    )
                                ); ?>
                            </p>
                        <?php else: ?>
                            <div class="admin-detail-empty-description">
                                <i class="bi bi-card-text"></i>
                                Tài liệu chưa có mô tả.
                            </div>
                        <?php endif; ?>
                    </div>
                </section>

                <?php if (
                    $tai_lieu["trang_thai_duyet"]
                    === "tu_choi"
                    && !empty($tai_lieu["ly_do_tu_choi"])
                ): ?>
                    <section class="admin-detail-rejection">
                        <div class="admin-detail-rejection-icon">
                            <i class="bi bi-x-circle-fill"></i>
                        </div>

                        <div>
                            <h3>Lý do từ chối</h3>

                            <p>
                                <?php echo nl2br(
                                    htmlspecialchars(
                                        $tai_lieu["ly_do_tu_choi"]
                                    )
                                ); ?>
                            </p>
                        </div>
                    </section>
                <?php endif; ?>

                <?php if (
                    $tai_lieu["trang_thai_duyet"]
                    === "cho_duyet"
                ): ?>
                    <section class="admin-review-panel">
                        <div class="admin-review-panel-heading">
                            <div>
                                <h3>
                                    <i class="bi bi-shield-check"></i>
                                    Thực hiện kiểm duyệt
                                </h3>

                                <p>
                                    Hãy kiểm tra nội dung tệp trước khi
                                    đưa ra quyết định.
                                </p>
                            </div>
                        </div>

                        <div class="admin-review-actions">
                            <button
                                type="button"
                                class="admin-approve-button"
                                id="approveDocumentButton"
                                data-ma-tai-lieu="<?php echo intval(
                                    $tai_lieu["ma_tai_lieu"]
                                ); ?>"
                            >
                                <i class="bi bi-check-circle-fill"></i>
                                Duyệt tài liệu
                            </button>

                            <button
                                type="button"
                                class="admin-reject-button"
                                id="openRejectModal"
                                data-ma-tai-lieu="<?php echo intval(
                                    $tai_lieu["ma_tai_lieu"]
                                ); ?>"
                            >
                                <i class="bi bi-x-circle-fill"></i>
                                Từ chối tài liệu
                            </button>
                        </div>
                    </section>
                <?php endif; ?>
            </div>
        </section>
    </div>
</main>

<?php if (
    $tai_lieu["trang_thai_duyet"] === "cho_duyet"
): ?>
    <div
        class="admin-reject-modal"
        id="rejectModal"
        aria-hidden="true"
    >
        <div class="admin-reject-modal-dialog">
            <div class="admin-reject-modal-header">
                <div class="admin-reject-modal-title">
                    <div class="admin-reject-modal-icon">
                        <i class="bi bi-x-circle-fill"></i>
                    </div>

                    <div>
                        <h3>Từ chối tài liệu</h3>

                        <p>
                            Nhập lý do rõ ràng để người đăng có thể
                            chỉnh sửa tài liệu.
                        </p>
                    </div>
                </div>

                <button
                    type="button"
                    class="admin-reject-modal-close"
                    id="closeRejectModal"
                    aria-label="Đóng"
                >
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>

            <form id="rejectDocumentForm">

                <div class="admin-reject-modal-body">

                    <label for="ly_do_tu_choi">
                        Lý do từ chối
                        <span>*</span>
                    </label>

                    <textarea
                        id="ly_do_tu_choi"
                        name="ly_do_tu_choi"
                        rows="7"
                        maxlength="1000"
                        minlength="10"
                    
                        required
                    ></textarea>

                    <div class="admin-reject-modal-hint">
                        <span>
                            Vui lòng nhập ít nhất 10 ký tự.
                        </span>

                        <span id="rejectReasonCount">
                            0/1000
                        </span>
                    </div>
                </div>

                <div class="admin-reject-modal-footer">
                    <button
                        type="button"
                        class="admin-reject-cancel"
                        id="cancelRejectModal"
                    >
                        Hủy
                    </button>

                    <button
                        type="submit"
                        class="admin-reject-confirm"
                    >
                        <i class="bi bi-x-circle-fill"></i>
                        Xác nhận từ chối
                    </button>
                </div>
            </form>
        </div>
    </div>
<?php endif; ?>

<?php include "includes/admin-footer.php"; ?>