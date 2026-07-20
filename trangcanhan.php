<?php
include "includes/auth.php";
include "config/database.php";

$ma_nguoi_dung = $_SESSION["ma_nguoi_dung"];
// Khởi tạo biến thông báo lỗi đổi mật khẩu và trạng thái modal
$loi_doi_mat_khau =
    $_SESSION["flash_password_error"] ?? "";

$mo_modal_doi_mat_khau =
    isset($_SESSION["open_password_modal"]);

unset($_SESSION["flash_password_error"]);
unset($_SESSION["open_password_modal"]);

if (
    $_SERVER["REQUEST_METHOD"] === "POST" &&
    ($_POST["hanh_dong"] ?? "") === "doi_mat_khau"
) {
    $mat_khau_hien_tai = $_POST["mat_khau_hien_tai"] ?? "";
    $mat_khau_moi = $_POST["mat_khau_moi"] ?? "";
    $xac_nhan_mat_khau = $_POST["xac_nhan_mat_khau"] ?? "";


    if (
        $mat_khau_hien_tai === "" ||
        $mat_khau_moi === "" ||
        $xac_nhan_mat_khau === ""
    ) {
        $loi_doi_mat_khau = "Vui lòng nhập đầy đủ thông tin.";
    } elseif (strlen($mat_khau_hien_tai) < 6) {
        $loi_doi_mat_khau =
            "Mật khẩu hiện tại phải có ít nhất 6 ký tự.";
    } elseif (strlen($mat_khau_moi) < 6) {
        $loi_doi_mat_khau =
            "Mật khẩu mới phải có ít nhất 6 ký tự.";
    } elseif (strlen($xac_nhan_mat_khau) < 6) {
        $loi_doi_mat_khau =
            "Xác nhận mật khẩu mới phải có ít nhất 6 ký tự.";
    } elseif ($mat_khau_moi !== $xac_nhan_mat_khau) {
        $loi_doi_mat_khau =
            "Xác nhận mật khẩu mới không khớp.";
    } else {
        $sql_mat_khau = "
            SELECT mat_khau
            FROM nguoi_dung
            WHERE ma_nguoi_dung = ?
            LIMIT 1
        ";

        $stmt_mat_khau = mysqli_prepare($conn, $sql_mat_khau);
        mysqli_stmt_bind_param(
            $stmt_mat_khau,
            "i",
            $ma_nguoi_dung
        );
        mysqli_stmt_execute($stmt_mat_khau);

        $result_mat_khau = mysqli_stmt_get_result($stmt_mat_khau);
        $tai_khoan = mysqli_fetch_assoc($result_mat_khau);

        mysqli_stmt_close($stmt_mat_khau);

        if (
            !$tai_khoan ||
            !password_verify(
                $mat_khau_hien_tai,
                $tai_khoan["mat_khau"]
            )
        ) {
            $loi_doi_mat_khau = "Mật khẩu hiện tại không đúng.";
        } elseif (
            password_verify(
                $mat_khau_moi,
                $tai_khoan["mat_khau"]
            )
        ) {
            $loi_doi_mat_khau =
                "Mật khẩu mới không được trùng với mật khẩu hiện tại.";
        } else {
            $mat_khau_hash = password_hash(
                $mat_khau_moi,
                PASSWORD_DEFAULT
            );

            $sql_cap_nhat = "
                UPDATE nguoi_dung
                SET mat_khau = ?
                WHERE ma_nguoi_dung = ?
            ";

            $stmt_cap_nhat = mysqli_prepare($conn, $sql_cap_nhat);

            mysqli_stmt_bind_param(
                $stmt_cap_nhat,
                "si",
                $mat_khau_hash,
                $ma_nguoi_dung
            );

            if (mysqli_stmt_execute($stmt_cap_nhat)) {
                mysqli_stmt_close($stmt_cap_nhat);

                $_SESSION["flash_success"] =
                    "Đổi mật khẩu thành công.";

                header("Location: trangcanhan.php");
                exit();
            }

            mysqli_stmt_close($stmt_cap_nhat);

            $loi_doi_mat_khau =
                "Không thể đổi mật khẩu. Vui lòng thử lại.";
        }
    }

    if ($loi_doi_mat_khau !== "") {
        $_SESSION["flash_password_error"] =
            $loi_doi_mat_khau;

        $_SESSION["open_password_modal"] = true;

        header("Location: trangcanhan.php");
        exit();
    }
}
//xong doi mat khau

$sql_nguoi_dung = "
    SELECT ma_nguoi_dung, ma_so_sinh_vien, ho_ten, email, vai_tro, trang_thai
    FROM nguoi_dung
    WHERE ma_nguoi_dung = ?
    LIMIT 1
";

$stmt_nguoi_dung = mysqli_prepare($conn, $sql_nguoi_dung);
mysqli_stmt_bind_param($stmt_nguoi_dung, "i", $ma_nguoi_dung);
mysqli_stmt_execute($stmt_nguoi_dung);
$result_nguoi_dung = mysqli_stmt_get_result($stmt_nguoi_dung);
$nguoi_dung = mysqli_fetch_assoc($result_nguoi_dung);

if (!$nguoi_dung) {
    header("Location: logout.php");
    exit();
}

$sql_yeu_thich = "
    SELECT
        tl.ma_tai_lieu,
        tl.ten_tai_lieu,
        tl.dinh_dang_file,
        tl.kich_thuoc_file,
        tl.luot_xem,
        tl.luot_tai,
        hp.ten_hoc_phan,
        hp.ma_hoc_phan_truong,
        ltl.ten_loai_tai_lieu,
        yt.ngay_yeu_thich
    FROM tai_lieu_yeu_thich yt
    INNER JOIN tai_lieu tl
        ON yt.ma_tai_lieu = tl.ma_tai_lieu
    LEFT JOIN hoc_phan hp
        ON tl.ma_hoc_phan = hp.ma_hoc_phan
    LEFT JOIN loai_tai_lieu ltl
        ON tl.ma_loai_tai_lieu = ltl.ma_loai_tai_lieu
    WHERE yt.ma_nguoi_dung = ?
      AND tl.trang_thai_duyet = 'da_duyet'
      AND (
          tl.che_do_chia_se = 'cong_khai'
          OR tl.ma_nguoi_dung = ?
      )
    ORDER BY yt.ngay_yeu_thich DESC
    LIMIT 6
";

$stmt_yeu_thich = mysqli_prepare($conn, $sql_yeu_thich);
mysqli_stmt_bind_param($stmt_yeu_thich, "ii", $ma_nguoi_dung, $ma_nguoi_dung);
mysqli_stmt_execute($stmt_yeu_thich);
$result_yeu_thich = mysqli_stmt_get_result($stmt_yeu_thich);

$sql_lich_su = "
    SELECT
        tl.ma_tai_lieu,
        tl.ten_tai_lieu,
        tl.dinh_dang_file,
        tl.kich_thuoc_file,
        hp.ten_hoc_phan,
        hp.ma_hoc_phan_truong,
        ltl.ten_loai_tai_lieu,
        MAX(lsx.thoi_gian_xem) AS lan_xem_gan_nhat
    FROM lich_su_xem lsx
    INNER JOIN tai_lieu tl
        ON lsx.ma_tai_lieu = tl.ma_tai_lieu
    LEFT JOIN hoc_phan hp
        ON tl.ma_hoc_phan = hp.ma_hoc_phan
    LEFT JOIN loai_tai_lieu ltl
        ON tl.ma_loai_tai_lieu = ltl.ma_loai_tai_lieu
    WHERE lsx.ma_nguoi_dung = ?
      AND tl.trang_thai_duyet = 'da_duyet'
      AND (
          tl.che_do_chia_se = 'cong_khai'
          OR tl.ma_nguoi_dung = ?
      )
    GROUP BY
        tl.ma_tai_lieu,
        tl.ten_tai_lieu,
        tl.dinh_dang_file,
        tl.kich_thuoc_file,
        hp.ten_hoc_phan,
        hp.ma_hoc_phan_truong,
        ltl.ten_loai_tai_lieu
    ORDER BY lan_xem_gan_nhat DESC
    LIMIT 6
";

$stmt_lich_su = mysqli_prepare($conn, $sql_lich_su);
mysqli_stmt_bind_param($stmt_lich_su, "ii", $ma_nguoi_dung, $ma_nguoi_dung);
mysqli_stmt_execute($stmt_lich_su);
$result_lich_su = mysqli_stmt_get_result($stmt_lich_su);

function formatProfileFileSize(int $bytes): string
{
    if ($bytes >= 1048576) {
        return round($bytes / 1048576, 1) . " MB";
    }

    return round($bytes / 1024, 1) . " KB";
}

function formatVaiTro(string $vai_tro): string
{
    if ($vai_tro === "admin") {
        return "Quản trị viên";
    }

    return "Sinh viên";
}

function formatTrangThai(string $trang_thai): string
{
    if ($trang_thai === "hoat_dong") {
        return "Đang hoạt động";
    }

    return "Đã khóa";
}

include "includes/header.php";
include "includes/navbar.php";
?>

<?php
$thong_bao = $_SESSION["flash_success"] ?? "";
unset($_SESSION["flash_success"]);
?>

<div class="container">
    <div class="card profile-page">
        <div class="profile-heading">
            <div>
                <h2>Trang cá nhân</h2>
            </div>

            <div class="profile-account-actions">
                <button
                    type="button"
                    class="profile-password-btn"
                    data-bs-toggle="modal"
                    data-bs-target="#changePasswordModal">
                    <i class="bi bi-shield-lock"></i>
                    Đổi mật khẩu
                </button>
                <button type="button" class="profile-logout-btn" data-bs-toggle="modal" data-bs-target="#logoutModal">
                    <i class="bi bi-box-arrow-right"></i>
                    Đăng xuất
                </button>
            </div>
        </div>

        <section class="profile-info-section">
            <div class="profile-person-box">
                <div class="profile-avatar">
                    <i class="bi bi-person-circle"></i>
                </div>
                <h3><?php echo htmlspecialchars($nguoi_dung["ho_ten"]); ?></h3>
            </div>
            <div class="profile-info-grid">
                <div class="profile-info-item">
                    <span class="profile-info-label">Mã số sinh viên</span>
                    <strong><?php echo htmlspecialchars($nguoi_dung["ma_so_sinh_vien"]); ?></strong>
                </div>
                <div class="profile-info-item">
                    <span class="profile-info-label">Email</span>
                    <strong><?php echo htmlspecialchars($nguoi_dung["email"]); ?></strong>
                </div>
                <div class="profile-info-item">
                    <span class="profile-info-label">Vai trò</span>
                    <strong><?php echo htmlspecialchars(formatVaiTro($nguoi_dung["vai_tro"])); ?></strong>
                </div>
                <div class="profile-info-item">
                    <span class="profile-info-label">Trạng thái</span>
                    <strong class="profile-status">
                        <span class="profile-status-dot"></span>
                        <?php echo htmlspecialchars(formatTrangThai($nguoi_dung["trang_thai"])); ?>
                    </strong>
                </div>
            </div>
        </section>

        <section class="profile-section">
            <div class="profile-section-heading">
                <div>
                    <h3>Tài liệu yêu thích</h3>
                </div>

                <i class="bi bi-heart"></i>
            </div>

            <?php if (mysqli_num_rows($result_yeu_thich) > 0): ?>
                <div class="profile-document-grid">
                    <?php while ($row = mysqli_fetch_assoc($result_yeu_thich)): ?>
                        <a href="tailieu.php?id=<?php echo $row["ma_tai_lieu"]; ?>&from=profile" class="profile-document-card">
                            <div class="profile-document-preview">
                                <span><?php echo strtoupper(htmlspecialchars($row["dinh_dang_file"])); ?></span>
                            </div>

                            <div class="profile-document-content">
                                <h4><?php echo htmlspecialchars($row["ten_tai_lieu"]); ?></h4>

                                <p>
                                    <?php echo htmlspecialchars($row["ma_hoc_phan_truong"]); ?>
                                    -
                                    <?php echo htmlspecialchars($row["ten_hoc_phan"]); ?>
                                </p>

                                <p>
                                    <?php echo htmlspecialchars($row["ten_loai_tai_lieu"]); ?>
                                    •
                                    <?php echo formatProfileFileSize((int)$row["kich_thuoc_file"]); ?>
                                </p>

                                <div class="profile-document-footer">
                                    <span>
                                        <i class="bi bi-eye"></i>
                                        <?php echo $row["luot_xem"]; ?>
                                    </span>

                                    <span>
                                        <i class="bi bi-download"></i>
                                        <?php echo $row["luot_tai"]; ?>
                                    </span>
                                </div>
                            </div>
                        </a>
                    <?php endwhile; ?>
                </div>
            <?php else: ?>
                <div class="profile-empty">
                    <i class="bi bi-heart"></i>
                    <p>Bạn chưa có tài liệu yêu thích.</p>
                    <span>Mở một tài liệu và bấm biểu tượng trái tim để lưu lại.</span>
                </div>
            <?php endif; ?>
        </section>

        <section class="profile-section">
            <div class="profile-section-heading">
                <div>
                    <h3>Lịch sử xem gần đây</h3>
                </div>

                <i class="bi bi-clock-history"></i>
            </div>

            <?php if (mysqli_num_rows($result_lich_su) > 0): ?>
                <div class="profile-history-list">
                    <?php while ($row = mysqli_fetch_assoc($result_lich_su)): ?>
                        <a href="tailieu.php?id=<?php echo $row["ma_tai_lieu"]; ?>&from=profile" class="profile-history-item">
                            <div class="profile-history-file">
                                <?php echo strtoupper(htmlspecialchars($row["dinh_dang_file"])); ?>
                            </div>

                            <div class="profile-history-content">
                                <h4><?php echo htmlspecialchars($row["ten_tai_lieu"]); ?></h4>

                                <p>
                                    <?php echo htmlspecialchars($row["ma_hoc_phan_truong"]); ?>
                                    -
                                    <?php echo htmlspecialchars($row["ten_hoc_phan"]); ?>
                                </p>

                                <span>
                                    Xem gần nhất:
                                    <?php echo date("d/m/Y H:i", strtotime($row["lan_xem_gan_nhat"])); ?>
                                </span>
                            </div>

                            <i class="bi bi-chevron-right profile-history-arrow"></i>
                        </a>
                    <?php endwhile; ?>
                </div>
            <?php else: ?>
                <div class="profile-empty">
                    <i class="bi bi-clock-history"></i>
                    <p>Chưa có lịch sử xem tài liệu.</p>
                    <span>Các tài liệu bạn mở sẽ xuất hiện tại đây.</span>
                </div>
            <?php endif; ?>
        </section>
    </div>
</div>

<!-- Modal đổi mật khẩu -->
<div
    class="modal"
    id="changePasswordModal"
    tabindex="-1"
    aria-labelledby="changePasswordModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content change-password-modal">
            <div class="modal-header">
                <h5
                    class="modal-title"
                    id="changePasswordModalLabel">
                    Đổi mật khẩu
                </h5>

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal"
                    aria-label="Đóng"></button>
            </div>

            <form
                method="POST"
                action="trangcanhan.php"
                class="change-password-form">
                <input
                    type="hidden"
                    name="hanh_dong"
                    value="doi_mat_khau">

                <div class="modal-body">
                    <?php if ($loi_doi_mat_khau !== ""): ?>
                        <div class="change-password-error">
                            <i class="bi bi-exclamation-circle"></i>

                            <span>
                                <?php
                                echo htmlspecialchars(
                                    $loi_doi_mat_khau
                                );
                                ?>
                            </span>
                        </div>
                    <?php endif; ?>

                    <div class="change-password-form-group">
                        <label for="mat_khau_hien_tai">
                            Mật khẩu hiện tại
                            <span>*</span>
                        </label>

                        <div class="password-input-wrapper">
                            <input
                                type="password"
                                id="mat_khau_hien_tai"
                                name="mat_khau_hien_tai"
                                minlength="6"
                                autocomplete="current-password"
                                required>

                            <button
                                type="button"
                                class="password-toggle"
                                data-target="mat_khau_hien_tai"
                                aria-label="Hiện hoặc ẩn mật khẩu">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>

                    <div class="change-password-form-group">
                        <label for="mat_khau_moi">
                            Mật khẩu mới
                            <span>*</span>
                        </label>

                        <div class="password-input-wrapper">
                            <input
                                type="password"
                                id="mat_khau_moi"
                                name="mat_khau_moi"
                                minlength="6"
                                autocomplete="new-password"
                                required>

                            <button
                                type="button"
                                class="password-toggle"
                                data-target="mat_khau_moi"
                                aria-label="Hiện hoặc ẩn mật khẩu">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>

                        <small>
                            Mật khẩu phải có ít nhất 6 ký tự.
                        </small>
                    </div>

                    <div class="change-password-form-group">
                        <label for="xac_nhan_mat_khau">
                            Xác nhận mật khẩu mới
                            <span>*</span>
                        </label>

                        <div class="password-input-wrapper">
                            <input
                                type="password"
                                id="xac_nhan_mat_khau"
                                name="xac_nhan_mat_khau"
                                minlength="6"
                                autocomplete="new-password"
                                required>

                            <button
                                type="button"
                                class="password-toggle"
                                data-target="xac_nhan_mat_khau"
                                aria-label="Hiện hoặc ẩn mật khẩu">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="modal-footer change-password-actions">
                    <button
                        type="button"
                        class="change-password-cancel"
                        data-bs-dismiss="modal">
                        Hủy
                    </button>

                    <button
                        type="submit"
                        class="change-password-submit">
                        <i class="bi bi-shield-lock"></i>
                        Đổi mật khẩu
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal đăng xuất -->
<div class="modal" id="logoutModal" tabindex="-1" aria-labelledby="logoutModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content logout-modal">
            <div class="modal-header">
                <h5 class="modal-title" id="logoutModalLabel">Xác nhận đăng xuất</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
            </div>
            <div class="modal-body">
                Bạn có chắc chắn muốn đăng xuất khỏi hệ thống không?
            </div>
            <div class="modal-footer">
                <button type="button" class="logout-cancel-btn" data-bs-dismiss="modal">Hủy</button>
                <a href="logout.php" class="logout-confirm-btn">Đăng xuất</a>
            </div>
        </div>
    </div>
</div>

<script>
document.querySelectorAll(".password-toggle").forEach(function (button) {
    button.addEventListener("click", function () {
        const targetId = this.getAttribute("data-target");
        const input = document.getElementById(targetId);
        const icon = this.querySelector("i");

        if (!input) {
            return;
        }

        if (input.type === "password") {
            input.type = "text";
            icon.classList.remove("bi-eye");
            icon.classList.add("bi-eye-slash");
        } else {
            input.type = "password";
            icon.classList.remove("bi-eye-slash");
            icon.classList.add("bi-eye");
        }
    });
});

/* Khóa cuộn nền khi mở modal, tương thích Safari */
let viTriCuonTrang = 0;

document.addEventListener("show.bs.modal", function () {
    viTriCuonTrang =
        window.pageYOffset ||
        document.documentElement.scrollTop;

    document.body.style.position = "fixed";
    document.body.style.top = `-${viTriCuonTrang}px`;
    document.body.style.left = "0";
    document.body.style.right = "0";
    document.body.style.width = "100%";
});

document.addEventListener("hidden.bs.modal", function () {
    document.body.style.position = "";
    document.body.style.top = "";
    document.body.style.left = "";
    document.body.style.right = "";
    document.body.style.width = "";

    window.scrollTo(0, viTriCuonTrang);
});

<?php if ($mo_modal_doi_mat_khau): ?>
document.addEventListener("DOMContentLoaded", function () {
    const modalElement =
        document.getElementById("changePasswordModal");

    if (
        modalElement &&
        typeof bootstrap !== "undefined"
    ) {
        const passwordModal =
            new bootstrap.Modal(modalElement);

        passwordModal.show();
    }
});
<?php endif; ?>
</script>

<?php if ($thong_bao !== ""): ?>
    <div
        id="toast-app"
        data-message="<?php echo htmlspecialchars(
            $thong_bao,
            ENT_QUOTES,
            "UTF-8"
        ); ?>"
        data-type="success"
    >
        <transition name="toast">
            <div
                v-if="visible"
                :class="['google-toast', type]"
            >
                <span class="toast-dot"></span>

                <span class="toast-message">
                    {{ message }}
                </span>

                <button
                    type="button"
                    class="toast-close"
                    @click="visible = false"
                >
                    Đóng
                </button>
            </div>
        </transition>
    </div>
<?php endif; ?>

<script src="https://unpkg.com/vue@3/dist/vue.global.prod.js"></script>
<script src="assets/js/toast.js"></script>

<?php include "includes/footer.php"; ?>