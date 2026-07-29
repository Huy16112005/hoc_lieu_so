<?php
include "includes/auth.php";
include "config/database.php";

$thong_bao = $_SESSION["flash_success"] ?? "";
unset($_SESSION["flash_success"]);

$loi = "";

$sql_hp = "
    SELECT
        ma_hoc_phan,
        ma_hoc_phan_truong,
        ten_hoc_phan
    FROM hoc_phan
    ORDER BY ten_hoc_phan ASC
";

$result_hp = mysqli_query($conn, $sql_hp);

$sql_loai = "SELECT ma_loai_tai_lieu, ten_loai_tai_lieu FROM loai_tai_lieu ORDER BY ten_loai_tai_lieu ASC";
$result_loai = mysqli_query($conn, $sql_loai);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $ten_tai_lieu = trim($_POST["ten_tai_lieu"]);
    $mo_ta = trim($_POST["mo_ta"]);
    $ma_hoc_phan = intval($_POST["ma_hoc_phan"]);
    $ma_loai_tai_lieu = intval($_POST["ma_loai_tai_lieu"]);
    $che_do_chia_se = $_POST["che_do_chia_se"];
    $ma_nguoi_dung = $_SESSION["ma_nguoi_dung"];

    $allowed_ext = ["pdf", "doc", "docx", "ppt", "pptx", "xls", "xlsx", "zip", "rar"];
    $max_size = 50 * 1024 * 1024;

    if (empty($ten_tai_lieu) || empty($ma_hoc_phan) || empty($ma_loai_tai_lieu)) {
        $loi = "Vui lòng nhập đầy đủ thông tin bắt buộc.";
    } elseif (!isset($_FILES["file_tai_lieu"]) || $_FILES["file_tai_lieu"]["error"] != 0) {
        $loi = "Vui lòng chọn tệp cần tải lên.";
    } else {
        $file = $_FILES["file_tai_lieu"];
        $ten_file_goc = basename($file["name"]);
        $kich_thuoc_file = $file["size"];
        $dinh_dang_file = strtolower(pathinfo($ten_file_goc, PATHINFO_EXTENSION));

        if (!in_array($dinh_dang_file, $allowed_ext)) {
            $loi = "Định dạng tệp không được hỗ trợ.";
        } elseif ($kich_thuoc_file > $max_size) {
            $loi = "Kích thước tệp không được vượt quá 50MB.";
        } else {
            $ten_file_moi = time() . "_" . preg_replace("/[^a-zA-Z0-9._-]/", "_", $ten_file_goc);
            $duong_dan_luu = "uploads/" . $ten_file_moi;

            if (move_uploaded_file($file["tmp_name"], $duong_dan_luu)) {
                $sql_insert = "
                    INSERT INTO tai_lieu
                    (
                        ten_tai_lieu, mo_ta, ten_file_goc, ten_file_luu,
                        kich_thuoc_file, dinh_dang_file, che_do_chia_se,
                        trang_thai_duyet, luot_xem, luot_tai,
                        ma_hoc_phan, ma_loai_tai_lieu, ma_nguoi_dung
                    )
                    VALUES (?, ?, ?, ?, ?, ?, ?, 'cho_duyet', 0, 0, ?, ?, ?)
                ";

                $stmt = mysqli_prepare($conn, $sql_insert);
                mysqli_stmt_bind_param(
                    $stmt,
                    "ssssissiii",
                    $ten_tai_lieu,
                    $mo_ta,
                    $ten_file_goc,
                    $duong_dan_luu,
                    $kich_thuoc_file,
                    $dinh_dang_file,
                    $che_do_chia_se,
                    $ma_hoc_phan,
                    $ma_loai_tai_lieu,
                    $ma_nguoi_dung
                );

                if (mysqli_stmt_execute($stmt)) {
                    mysqli_stmt_close($stmt);

                    $_SESSION["flash_success"] =
    "Tải tài liệu lên thành công. Tài liệu đang chờ quản trị viên duyệt.";

                    header("Location: upload.php");
                    exit();
                } else {
                    $loi =
                        "Không thể lưu thông tin tài liệu vào cơ sở dữ liệu.";
                }
            } else {
                $loi = "Không thể lưu tệp vào thư mục uploads.";
            }
        }
    }
}

include "includes/header.php";
include "includes/navbar.php";
?>

<div class="container">
    <div class="card">
        <h2>Tải lên tài liệu</h2>
        <p class="upload-intro">Chia sẻ học liệu với cộng đồng sinh viên hoặc lưu trữ riêng tư cho cá nhân.</p>

        <form method="POST" action="upload.php" enctype="multipart/form-data" class="upload-form">
            <div class="form-row">
                <label>Tên tài liệu <span>*</span></label>
                <input type="text" name="ten_tai_lieu" placeholder="Ví dụ: Tài liệu UML, Slide CSDL chương 1..." required>
            </div>

            <div class="form-row">
                <label>Mô tả</label>
                <textarea name="mo_ta" rows="4" placeholder="Nhập mô tả ngắn về tài liệu..."></textarea>
            </div>

            <div class="form-grid">
                <div class="form-row">
                    <label>Học phần <span>*</span></label>
                    <select name="ma_hoc_phan" required>
                        <option value="">-- Chọn học phần --</option>
                        <?php while ($hp = mysqli_fetch_assoc($result_hp)): ?>
                            <option value="<?php echo $hp['ma_hoc_phan']; ?>">
                                <?php echo htmlspecialchars($hp['ma_hoc_phan_truong'] . " - " . $hp['ten_hoc_phan']); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="form-row">
                    <label>Loại tài liệu <span>*</span></label>
                    <select name="ma_loai_tai_lieu" required>
                        <option value="">-- Chọn loại tài liệu --</option>
                        <?php while ($loai = mysqli_fetch_assoc($result_loai)): ?>
                            <option value="<?php echo $loai['ma_loai_tai_lieu']; ?>">
                                <?php echo htmlspecialchars($loai['ten_loai_tai_lieu']); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
            </div>

            <div class="form-row">
                <label>Chế độ chia sẻ</label>
                <div class="share-options">
                    <label>
                        <input type="radio" name="che_do_chia_se" value="cong_khai" checked>
                        Công khai với sinh viên
                    </label>

                    <label>
                        <input type="radio" name="che_do_chia_se" value="rieng_tu">
                        Riêng tư
                    </label>
                </div>
            </div>

            <div class="form-row">
                <label>Chọn tệp <span>*</span></label>
                <div class="upload-dropbox">
                    <div class="upload-icon">⬆</div>
                    <p>Kéo thả tệp vào đây hoặc chọn tệp từ máy</p>
                    <input type="file" name="file_tai_lieu" required>
                </div>

                <div class="upload-note">
                    Hỗ trợ: PDF, DOC, DOCX, PPT, PPTX, XLS, XLSX, ZIP, RAR. Tối đa 50MB.
                </div>
            </div>

            <div class="upload-actions">
                <button type="submit" class="upload-submit">Tải lên</button>
                <a href="index.php" class="upload-cancel">Hủy</a>
            </div>
        </form>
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

<?php include "includes/footer.php"; ?>