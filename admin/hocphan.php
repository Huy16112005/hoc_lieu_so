<?php

require_once __DIR__ . "/includes/admin-auth.php";
require_once __DIR__ . "/../config/database.php";

$page_title = "Quản lý học phần";
$admin_page = "hoc-phan";

$tu_khoa = trim($_GET["q"] ?? "");

/*
|--------------------------------------------------------------------------
| Truy vấn danh sách học phần kèm số lượng tài liệu
|--------------------------------------------------------------------------
*/
$sql = "
    SELECT
        hp.ma_hoc_phan,
        hp.ma_hoc_phan_truong,
        hp.ten_hoc_phan,
        hp.mo_ta,
        COUNT(tl.ma_tai_lieu) AS tong_tai_lieu

    FROM hoc_phan hp

    LEFT JOIN tai_lieu tl
        ON tl.ma_hoc_phan = hp.ma_hoc_phan

    WHERE 1 = 1
";

$params = [];
$params_type = "";

if ($tu_khoa !== "") {
    $sql .= "
        AND (
            hp.ten_hoc_phan LIKE ?
            OR hp.ma_hoc_phan_truong LIKE ?
        )
    ";

    $search = "%" . $tu_khoa . "%";

    $params_type .= "ss";
    $params[] = $search;
    $params[] = $search;
}

$sql .= "
    GROUP BY hp.ma_hoc_phan
    ORDER BY hp.ten_hoc_phan ASC
";

$stmt = mysqli_prepare($conn, $sql);

if ($params_type !== "") {
    mysqli_stmt_bind_param(
        $stmt,
        $params_type,
        ...$params
    );
}

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

// Đếm tổng số học phần (không lọc) để hiển thị ở phần tóm tắt
$sql_tong = "SELECT COUNT(*) AS tong FROM hoc_phan";
$result_tong = mysqli_query($conn, $sql_tong);
$tong_hoc_phan = intval(
    mysqli_fetch_assoc($result_tong)["tong"] ?? 0
);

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
                <h1>Quản lý học phần</h1>
                
            </div>
        </div>

        <div class="admin-account">
            <div class="admin-account-icon">
                <i class="bi bi-person-circle"></i>
            </div>

            <div class="admin-account-info">
                <strong>
                    <?php echo htmlspecialchars(
                        $_SESSION["ho_ten"] ?? "Quản trị viên"
                    ); ?>
                </strong>

                <span>Quản trị viên</span>
            </div>
        </div>
    </header>

    <div class="admin-content">
        <section class="admin-document-summary">
            <div>
                <span class="admin-document-summary-label">
                    CTU Learning Resources
                </span>

                <h2>Danh sách học phần</h2>

                <p>
                    Hiện có
                    <strong><?php echo $tong_hoc_phan; ?></strong>
                    học phần trong hệ thống.
                </p>
            </div>

            <div class="admin-document-summary-icon">
                <i class="bi bi-journal-bookmark-fill"></i>
            </div>
        </section>

        <section class="admin-panel">
            <div class="admin-document-toolbar">
                <form
                    method="GET"
                    action="hocphan.php"
                    class="admin-document-search"
                >
                    <div class="admin-document-search-box">
                        <i class="bi bi-search"></i>

                        <input
                            type="text"
                            name="q"
                            placeholder="Tìm theo tên học phần, mã học phần..."
                            value="<?php echo htmlspecialchars(
                                $tu_khoa
                            ); ?>"
                        >
                    </div>

                    <button type="submit">
                        Tìm kiếm
                    </button>

                    <?php if ($tu_khoa !== ""): ?>
                        <a
                            href="hocphan.php"
                            class="admin-document-clear"
                        >
                            Xóa lọc
                        </a>
                    <?php endif; ?>
                </form>

                <button
                    type="button"
                    class="admin-primary-button"
                    id="openAddCourseModal"
                >
                    <i class="bi bi-plus-lg"></i>
                    Thêm học phần
                </button>
            </div>

            <?php if (
                $result
                && mysqli_num_rows($result) > 0
            ): ?>
                <div class="admin-table-wrapper">
                    <table class="admin-table admin-document-table">
                        <thead>
                            <tr>
                                <th>Mã học phần (trường)</th>
                                <th>Tên học phần</th>
                                <th>Mô tả</th>
                                <th>Số tài liệu</th>
                                <th class="admin-table-action">
                                    Thao tác
                                </th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php while (
                                $hoc_phan = mysqli_fetch_assoc($result)
                            ): ?>
                                <tr
                                    data-course-row
                                    data-ma-hoc-phan="<?php echo intval(
                                        $hoc_phan["ma_hoc_phan"]
                                    ); ?>"
                                >
                                    <td>
                                        <strong>
                                            <?php echo htmlspecialchars(
                                                $hoc_phan["ma_hoc_phan_truong"]
                                                ?? "—"
                                            ); ?>
                                        </strong>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars(
                                            $hoc_phan["ten_hoc_phan"]
                                        ); ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars(
                                            mb_strimwidth(
                                                $hoc_phan["mo_ta"] ?? "",
                                                0,
                                                80,
                                                "..."
                                            )
                                        ) ?: "—"; ?>
                                    </td>

                                    <td>
                                        <?php echo intval(
                                            $hoc_phan["tong_tai_lieu"]
                                        ); ?>
                                    </td>

                                    <td class="admin-table-action">
                                        <button
                                            type="button"
                                            class="admin-action-button"
                                            data-edit-course
                                            data-ma-hoc-phan="<?php echo intval(
                                                $hoc_phan["ma_hoc_phan"]
                                            ); ?>"
                                            data-ma-hoc-phan-truong="<?php echo htmlspecialchars(
                                                $hoc_phan["ma_hoc_phan_truong"]
                                                ?? ""
                                            ); ?>"
                                            data-ten-hoc-phan="<?php echo htmlspecialchars(
                                                $hoc_phan["ten_hoc_phan"]
                                            ); ?>"
                                            data-mo-ta="<?php echo htmlspecialchars(
                                                $hoc_phan["mo_ta"] ?? ""
                                            ); ?>"
                                        >
                                            <i class="bi bi-pencil-square"></i>
                                            Sửa
                                        </button>

                                        <button
                                            type="button"
                                            class="admin-action-button admin-action-danger"
                                            data-delete-course
                                            data-ma-hoc-phan="<?php echo intval(
                                                $hoc_phan["ma_hoc_phan"]
                                            ); ?>"
                                            data-ten-hoc-phan="<?php echo htmlspecialchars(
                                                $hoc_phan["ten_hoc_phan"]
                                            ); ?>"
                                            data-tong-tai-lieu="<?php echo intval(
                                                $hoc_phan["tong_tai_lieu"]
                                            ); ?>"
                                        >
                                            <i class="bi bi-trash3"></i>
                                            Xóa
                                        </button>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="admin-empty-state">
                    <i class="bi bi-inbox"></i>

                    <h3>Không tìm thấy học phần</h3>

                    <p>
                        Không có học phần phù hợp với tìm kiếm hiện tại.
                    </p>
                </div>
            <?php endif; ?>
        </section>
    </div>
</main>

<div
    class="admin-reject-modal"
    id="courseModal"
    aria-hidden="true"
>
    <div class="admin-reject-modal-dialog">
        <div class="admin-reject-modal-header">
            <div class="admin-reject-modal-title">
                <div class="admin-reject-modal-icon">
                    <i class="bi bi-journal-bookmark-fill"></i>
                </div>

                <div>
                    <h3 id="courseModalTitle">Thêm học phần</h3>

                    <p>
                        Nhập thông tin học phần bên dưới.
                    </p>
                </div>
            </div>

            <button
                type="button"
                class="admin-reject-modal-close"
                id="closeCourseModal"
                aria-label="Đóng"
            >
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <form id="courseForm">
            <input type="hidden" id="ma_hoc_phan" name="ma_hoc_phan" value="">

            <div class="admin-reject-modal-body">
                <label for="ma_hoc_phan_truong">
                    Mã học phần (theo trường)
                </label>

                <input
                    type="text"
                    id="ma_hoc_phan_truong"
                    name="ma_hoc_phan_truong"
                    maxlength="30"
                    placeholder="Ví dụ: CT247"
                    style="
                        width: 100%;
                        padding: 12px 14px;
                        border: 1px solid var(--admin-border, #dbe2ea);
                        border-radius: 10px;
                        font-size: 14px;
                        margin-bottom: 16px;
                        font-family: inherit;
                    "
                >

                <label for="ten_hoc_phan">
                    Tên học phần
                    <span>*</span>
                </label>

                <input
                    type="text"
                    id="ten_hoc_phan"
                    name="ten_hoc_phan"
                    maxlength="200"
                    required
                    placeholder="Ví dụ: Lập trình Web"
                    style="
                        width: 100%;
                        padding: 12px 14px;
                        border: 1px solid var(--admin-border, #dbe2ea);
                        border-radius: 10px;
                        font-size: 14px;
                        margin-bottom: 16px;
                        font-family: inherit;
                    "
                >

                <label for="mo_ta">
                    Mô tả
                </label>

                <textarea
                    id="mo_ta"
                    name="mo_ta"
                    rows="4"
                    maxlength="255"
                    placeholder="Mô tả ngắn về học phần (không bắt buộc)"
                ></textarea>

                <div
                    class="admin-reject-modal-error"
                    id="courseFormError"
                    style="display: none;"
                ></div>
            </div>

            <div class="admin-reject-modal-footer">
                <button
                    type="button"
                    class="admin-reject-cancel"
                    id="cancelCourseModal"
                >
                    Hủy
                </button>

                <button
                    type="submit"
                    class="admin-reject-confirm"
                    id="submitCourseButton"
                >
                    <i class="bi bi-check-lg"></i>
                    Lưu học phần
                </button>
            </div>
        </form>
    </div>
</div>

<?php include "includes/admin-footer.php"; ?>