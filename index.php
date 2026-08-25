<?php
include "includes/auth.php";
include "config/database.php";

$tu_khoa = isset($_GET['q']) ? trim($_GET['q']) : "";
if ($tu_khoa != "") {
    $sql = "
        SELECT 
            hp.ma_hoc_phan,
            hp.ma_hoc_phan_truong,
            hp.ten_hoc_phan,
            hp.mo_ta,
            COUNT(tl.ma_tai_lieu) AS so_tai_lieu
        FROM hoc_phan hp
        LEFT JOIN tai_lieu tl
            ON hp.ma_hoc_phan = tl.ma_hoc_phan
            AND tl.che_do_chia_se = 'cong_khai'
            AND tl.trang_thai_duyet = 'da_duyet'
        WHERE hp.ten_hoc_phan LIKE ?
           OR hp.ma_hoc_phan_truong LIKE ?
        GROUP BY hp.ma_hoc_phan
        ORDER BY hp.ten_hoc_phan ASC
    ";

    $stmt = mysqli_prepare($conn, $sql);
    $search = "%" . $tu_khoa . "%";
    mysqli_stmt_bind_param($stmt, "ss", $search, $search);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
} else {
    $sql = "
        SELECT
            hp.ma_hoc_phan,
            hp.ma_hoc_phan_truong,
            hp.ten_hoc_phan,
            hp.mo_ta,
            COUNT(tl.ma_tai_lieu) AS so_tai_lieu
        FROM hoc_phan hp
        LEFT JOIN tai_lieu tl
            ON hp.ma_hoc_phan = tl.ma_hoc_phan
            AND tl.che_do_chia_se='cong_khai'
            AND tl.trang_thai_duyet='da_duyet'
        GROUP BY hp.ma_hoc_phan
        ORDER BY hp.ten_hoc_phan ASC
    ";
    $result = mysqli_query($conn, $sql);
}

include "includes/header.php";
include "includes/navbar.php";
?>

<div class="container">
    <div class="card">
        <div class="card-header">
            <h2>Danh sách học phần</h2>
            <form id="courseSearchForm" method="GET" action="index.php" class="search-form">
                <i class="bi bi-search"></i>

                <input
                    type="text"
                    id="courseSearchInput"
                    name="q"
                    placeholder="Tìm kiếm học phần..."
                    autocomplete="off"
                    value="<?php echo htmlspecialchars($tu_khoa); ?>">

                <button
                    type="button"
                    id="courseSearchClear"
                    class="search-form-clear"
                    aria-label="Xóa từ khóa"
                    title="Xóa từ khóa"
                    <?php echo $tu_khoa === "" ? "hidden" : ""; ?>>
                    <i class="bi bi-x-lg"></i>
                </button>
            </form>
        </div>

        <div id="courseListArea">

            <?php if (mysqli_num_rows($result) > 0): ?>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <div
                        class="course-row"
                        data-href="hocphan.php?id=<?php echo $row["ma_hoc_phan"]; ?>"
                        tabindex="0"
                        role="link">
                        <div class="course-left">
                            <div class="folder">
                                <i class="bi bi-folder2-open"></i>
                            </div>
                            <div>
                                <div class="course-name">
                                    <?php echo htmlspecialchars($row['ten_hoc_phan']); ?>
                                    <span class="badge">
                                        <?php echo $row['so_tai_lieu']; ?>
                                        tài liệu
                                    </span>
                                </div>
                                <div class="course-code">
                                    Mã học phần:
                                    <?php echo htmlspecialchars($row['ma_hoc_phan_truong']); ?>
                                </div>
                            </div>
                        </div>

                        <a
                            href="hocphan.php?id=<?php echo $row['ma_hoc_phan']; ?>"
                            class="view-link">

                            Xem học liệu
                        </a>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="empty">
                    Không tìm thấy học phần phù hợp.
                </div>
            <?php endif; ?>

        </div>
    </div>
</div>

<script src="assets/js/index.js?v=1"></script>

<?php
include "includes/footer.php";
?>