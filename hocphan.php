<?php
include "includes/auth.php";
include "config/database.php";

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$ma_hoc_phan = intval($_GET['id']);
$tu_khoa = isset($_GET['q']) ? trim($_GET['q']) : "";

$so_tai_lieu_moi_trang = 24;
$trang_hien_tai = isset($_GET['page']) ? intval($_GET['page']) : 1;

if ($trang_hien_tai < 1) {
    $trang_hien_tai = 1;
}

$vi_tri_bat_dau = ($trang_hien_tai - 1) * $so_tai_lieu_moi_trang;

$sql_hocphan = "SELECT * FROM hoc_phan WHERE ma_hoc_phan = ?";
$stmt_hp = mysqli_prepare($conn, $sql_hocphan);
mysqli_stmt_bind_param($stmt_hp, "i", $ma_hoc_phan);
mysqli_stmt_execute($stmt_hp);
$result_hp = mysqli_stmt_get_result($stmt_hp);
$hocphan = mysqli_fetch_assoc($result_hp);

if (!$hocphan) {
    header("Location: index.php");
    exit();
}

$sql_dem = "
    SELECT COUNT(*) AS tong_tai_lieu
    FROM tai_lieu
    WHERE ma_hoc_phan = ?
      AND che_do_chia_se = 'cong_khai'
      AND trang_thai_duyet = 'da_duyet'
";

if ($tu_khoa != "") {
    $sql_dem .= " AND (ten_tai_lieu LIKE ? OR mo_ta LIKE ?)";
    $stmt_dem = mysqli_prepare($conn, $sql_dem);
    $search = "%" . $tu_khoa . "%";
    mysqli_stmt_bind_param($stmt_dem, "iss", $ma_hoc_phan, $search, $search);
} else {
    $stmt_dem = mysqli_prepare($conn, $sql_dem);
    mysqli_stmt_bind_param($stmt_dem, "i", $ma_hoc_phan);
}

mysqli_stmt_execute($stmt_dem);
$result_dem = mysqli_stmt_get_result($stmt_dem);
$row_dem = mysqli_fetch_assoc($result_dem);

$tong_tai_lieu = $row_dem['tong_tai_lieu'];
$tong_so_trang = ceil($tong_tai_lieu / $so_tai_lieu_moi_trang);

$sql_tailieu = "
    SELECT 
        tl.ma_tai_lieu,
        tl.ten_tai_lieu,
        tl.mo_ta,
        tl.ten_file_luu,
        tl.dinh_dang_file,
        tl.kich_thuoc_file,
        tl.luot_xem,
        tl.luot_tai,
        tl.ngay_tai_len,
        nd.ho_ten,
        ltl.ten_loai_tai_lieu,
        ROUND(AVG(dg.so_sao), 1) AS diem_trung_binh,
        COUNT(DISTINCT dg.ma_danh_gia) AS so_luot_danh_gia
    FROM tai_lieu tl
    LEFT JOIN nguoi_dung nd 
        ON tl.ma_nguoi_dung = nd.ma_nguoi_dung
    LEFT JOIN loai_tai_lieu ltl 
        ON tl.ma_loai_tai_lieu = ltl.ma_loai_tai_lieu
    LEFT JOIN danh_gia dg 
        ON tl.ma_tai_lieu = dg.ma_tai_lieu
    WHERE tl.ma_hoc_phan = ?
      AND tl.che_do_chia_se = 'cong_khai'
      AND tl.trang_thai_duyet = 'da_duyet'
";

if ($tu_khoa != "") {
    $sql_tailieu .= " AND (tl.ten_tai_lieu LIKE ? OR tl.mo_ta LIKE ?)";
}

$sql_tailieu .= "
    GROUP BY tl.ma_tai_lieu
    ORDER BY tl.ngay_tai_len DESC
    LIMIT ? OFFSET ?
";

$stmt_tl = mysqli_prepare($conn, $sql_tailieu);

if ($tu_khoa != "") {
    $search = "%" . $tu_khoa . "%";
    mysqli_stmt_bind_param(
        $stmt_tl,
        "issii",
        $ma_hoc_phan,
        $search,
        $search,
        $so_tai_lieu_moi_trang,
        $vi_tri_bat_dau
    );
} else {
    mysqli_stmt_bind_param(
        $stmt_tl,
        "iii",
        $ma_hoc_phan,
        $so_tai_lieu_moi_trang,
        $vi_tri_bat_dau
    );
}

mysqli_stmt_execute($stmt_tl);
$result_tailieu = mysqli_stmt_get_result($stmt_tl);

function formatFileSize($bytes)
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
        <div class="hocphan-heading">
            <a href="index.php" class="back-link">
                <i class="bi bi-chevron-left"></i>
                <span>Danh sách học phần</span>
            </a>

            <h2><?php echo htmlspecialchars($hocphan['ten_hoc_phan']); ?></h2>

            <p class="hocphan-code">
                Mã học phần:
                <strong><?php echo htmlspecialchars($hocphan['ma_hoc_phan_truong']); ?></strong>
            </p>

            <?php if (!empty($hocphan['mo_ta'])): ?>
                <p class="hocphan-desc">
                    <?php echo htmlspecialchars($hocphan['mo_ta']); ?>
                </p>
            <?php endif; ?>
        </div>

        <div class="hocphan-toolbar">
            <h3>Danh sách học liệu</h3>

            <div
                class="hocphan-search"
                data-ma-hoc-phan="<?php
                                    echo intval(
                                        $ma_hoc_phan
                                    );
                                    ?>">
                <i class="bi bi-search"></i>

                <input
                    type="search"
                    id="hocphanSearch"
                    placeholder="Tìm tài liệu..."
                    autocomplete="off">

                <button
                    type="button"
                    id="hocphanSearchClear"
                    class="hocphan-search-clear"
                    aria-label="Xóa từ khóa"
                    title="Xóa từ khóa"
                    hidden>
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>
        </div>

        <div id="hocphanDocumentArea">

            <?php if (mysqli_num_rows($result_tailieu) > 0): ?>

                <div class="document-grid">

                    <?php while ($row = mysqli_fetch_assoc($result_tailieu)): ?>

                        <div class="document-card">

                            <a
                                href="tailieu.php?id=<?php echo $row['ma_tai_lieu']; ?>"
                                class="document-preview">
                                <div class="preview-paper">
                                    <div class="preview-icon">
                                        <?php
                                        echo strtoupper(
                                            htmlspecialchars(
                                                $row['dinh_dang_file']
                                            )
                                        );
                                        ?>
                                    </div>
                                </div>
                            </a>

                            <div class="document-card-body">

                                <a
                                    href="tailieu.php?id=<?php echo $row['ma_tai_lieu']; ?>"
                                    class="document-card-title">
                                    <?php
                                    echo htmlspecialchars(
                                        $row['ten_tai_lieu']
                                    );
                                    ?>
                                </a>

                                <div class="document-card-subtitle">
                                    <?php
                                    echo htmlspecialchars(
                                        $row['ten_loai_tai_lieu']
                                    );
                                    ?>
                                </div>

                                <div class="document-card-meta">
                                    <?php
                                    echo strtoupper(
                                        htmlspecialchars(
                                            $row['dinh_dang_file']
                                        )
                                    );
                                    ?>
                                    •
                                    <?php
                                    echo formatFileSize(
                                        $row['kich_thuoc_file']
                                    );
                                    ?>
                                </div>

                                <div class="document-card-meta">
                                    Người đăng:
                                    <?php
                                    echo htmlspecialchars(
                                        $row['ho_ten']
                                    );
                                    ?>
                                </div>

                                <div class="document-date">
                                    <i class="bi bi-calendar3"></i>

                                    <span>
                                        <?php
                                        echo date(
                                            "d/m/Y",
                                            strtotime(
                                                $row["ngay_tai_len"]
                                            )
                                        );
                                        ?>
                                    </span>
                                </div>

                                <div class="document-rating">
                                    <?php if ($row['diem_trung_binh']): ?>
                                        <i class="bi bi-star-fill"></i>
                                        <span>
                                            <?php echo $row['diem_trung_binh']; ?>/5
                                            (<?php echo $row['so_luot_danh_gia']; ?>)
                                        </span>
                                    <?php else: ?>
                                        <i class="bi bi-star"></i>
                                        
                                    <?php endif; ?>
                                </div>

                            </div>
                        </div>

                    <?php endwhile; ?>

                </div>

                <?php if ($tong_so_trang > 1): ?>

                    <div class="pagination">

                        <?php for ($i = 1; $i <= $tong_so_trang; $i++): ?>

                            <a
                                href="#"
                                class="hocphan-page-link <?php
                                                            echo $i == $trang_hien_tai
                                                                ? "active"
                                                                : "";
                                                            ?>"
                                data-page="<?php
                                            echo intval($i);
                                            ?>">
                                <?php echo $i; ?>
                            </a>

                        <?php endfor; ?>

                    </div>

                <?php endif; ?>

            <?php else: ?>

                <div class="empty">
                    Chưa có học liệu phù hợp trong học phần này.
                </div>

            <?php endif; ?>

        </div>
    </div>
</div>

<script src="assets/js/hocphan.js?v=1"></script>

<?php include "includes/footer.php"; ?>