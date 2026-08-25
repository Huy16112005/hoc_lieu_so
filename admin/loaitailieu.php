<?php

require_once __DIR__ . "/includes/admin-auth.php";
require_once __DIR__ . "/../config/database.php";

$page_title = "Quản lý loại tài liệu";
$admin_page = "loai-tai-lieu";

$tu_khoa = trim($_GET["q"] ?? "");

/*
|--------------------------------------------------------------------------
| Truy vấn danh sách loại tài liệu kèm số lượng tài liệu
|--------------------------------------------------------------------------
*/
$sql = "
    SELECT
        ltl.ma_loai_tai_lieu,
        ltl.ten_loai_tai_lieu,
        ltl.mo_ta,
        COUNT(tl.ma_tai_lieu) AS tong_tai_lieu

    FROM loai_tai_lieu ltl

    LEFT JOIN tai_lieu tl
        ON tl.ma_loai_tai_lieu = ltl.ma_loai_tai_lieu

    WHERE 1 = 1
";

$params = [];
$params_type = "";

if ($tu_khoa !== "") {
    $sql .= " AND ltl.ten_loai_tai_lieu LIKE ?";

    $search = "%" . $tu_khoa . "%";

    $params_type .= "s";
    $params[] = $search;
}

$sql .= "
    GROUP BY ltl.ma_loai_tai_lieu
    ORDER BY ltl.ten_loai_tai_lieu ASC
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

// Đếm tổng số loại tài liệu (không lọc) để hiển thị ở phần tóm tắt
$sql_tong = "SELECT COUNT(*) AS tong FROM loai_tai_lieu";
$result_tong = mysqli_query($conn, $sql_tong);
$tong_loai_tai_lieu = intval(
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
                <h1>Quản lý loại tài liệu</h1>
                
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

                <h2>Danh sách loại tài liệu</h2>

                <p>
                    Hiện có
                    <strong><?php echo $tong_loai_tai_lieu; ?></strong>
                    loại tài liệu trong hệ thống.
                </p>
            </div>

            <div class="admin-document-summary-icon">
                <i class="bi bi-tags-fill"></i>
            </div>
        </section>

        <section class="admin-panel">
            <div class="admin-document-toolbar">
                <form
                    method="GET"
                    action="loaitailieu.php"
                    class="admin-document-search"
                >
                    <div class="admin-document-search-box">
                        <i class="bi bi-search"></i>

                        <input
                            type="text"
                            name="q"
                            placeholder="Tìm theo tên loại tài liệu..."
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
                            href="loaitailieu.php"
                            class="admin-document-clear"
                        >
                            Xóa lọc
                        </a>
                    <?php endif; ?>
                </form>

                <button
                    type="button"
                    class="admin-primary-button"
                    id="openAddTypeModal"
                >
                    <i class="bi bi-plus-lg"></i>
                    Thêm loại tài liệu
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
                                <th>Tên loại tài liệu</th>
                                <th>Mô tả</th>
                                <th>Số tài liệu</th>
                                <th class="admin-table-action">
                                    Thao tác
                                </th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php while (
                                $loai = mysqli_fetch_assoc($result)
                            ): ?>
                                <tr
                                    data-type-row
                                    data-ma-loai-tai-lieu="<?php echo intval(
                                        $loai["ma_loai_tai_lieu"]
                                    ); ?>"
                                >
                                    <td>
                                        <div class="admin-document-cell">
                                            <div class="admin-document-icon">
                                                <i class="bi bi-tag-fill"></i>
                                            </div>

                                            <div>
                                                <strong>
                                                    <?php echo htmlspecialchars(
                                                        $loai["ten_loai_tai_lieu"]
                                                    ); ?>
                                                </strong>
                                            </div>
                                        </div>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars(
                                            mb_strimwidth(
                                                $loai["mo_ta"] ?? "",
                                                0,
                                                100,
                                                "..."
                                            )
                                        ) ?: "—"; ?>
                                    </td>

                                    <td>
                                        <?php echo intval(
                                            $loai["tong_tai_lieu"]
                                        ); ?>
                                    </td>

                                    <td class="admin-table-action">
                                        <button
                                            type="button"
                                            class="admin-action-button"
                                            data-edit-type
                                            data-ma-loai-tai-lieu="<?php echo intval(
                                                $loai["ma_loai_tai_lieu"]
                                            ); ?>"
                                            data-ten-loai-tai-lieu="<?php echo htmlspecialchars(
                                                $loai["ten_loai_tai_lieu"]
                                            ); ?>"
                                            data-mo-ta="<?php echo htmlspecialchars(
                                                $loai["mo_ta"] ?? ""
                                            ); ?>"
                                        >
                                            <i class="bi bi-pencil-square"></i>
                                            Sửa
                                        </button>

                                        <button
                                            type="button"
                                            class="admin-action-button admin-action-danger"
                                            data-delete-type
                                            data-ma-loai-tai-lieu="<?php echo intval(
                                                $loai["ma_loai_tai_lieu"]
                                            ); ?>"
                                            data-ten-loai-tai-lieu="<?php echo htmlspecialchars(
                                                $loai["ten_loai_tai_lieu"]
                                            ); ?>"
                                            data-tong-tai-lieu="<?php echo intval(
                                                $loai["tong_tai_lieu"]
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

                    <h3>Không tìm thấy loại tài liệu</h3>

                    <p>
                        Không có loại tài liệu phù hợp với tìm kiếm hiện tại.
                    </p>
                </div>
            <?php endif; ?>
        </section>
    </div>
</main>

<div
    class="admin-reject-modal"
    id="typeModal"
    aria-hidden="true"
>
    <div class="admin-reject-modal-dialog">
        <div class="admin-reject-modal-header">
            <div class="admin-reject-modal-title">
                <div class="admin-reject-modal-icon">
                    <i class="bi bi-tags-fill"></i>
                </div>

                <div>
                    <h3 id="typeModalTitle">Thêm loại tài liệu</h3>

                    <p>
                        Nhập thông tin loại tài liệu bên dưới.
                    </p>
                </div>
            </div>

            <button
                type="button"
                class="admin-reject-modal-close"
                id="closeTypeModal"
                aria-label="Đóng"
            >
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <form id="typeForm">
            <input
                type="hidden"
                id="ma_loai_tai_lieu"
                name="ma_loai_tai_lieu"
                value=""
            >

            <div class="admin-reject-modal-body">
                <label for="ten_loai_tai_lieu">
                    Tên loại tài liệu
                    <span>*</span>
                </label>

                <input
                    type="text"
                    id="ten_loai_tai_lieu"
                    name="ten_loai_tai_lieu"
                    maxlength="150"
                    required
                    placeholder="Ví dụ: Giáo trình"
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

                <label for="mo_ta_loai">
                    Mô tả
                </label>

                <textarea
                    id="mo_ta_loai"
                    name="mo_ta"
                    rows="4"
                    maxlength="255"
                    placeholder="Mô tả ngắn về loại tài liệu (không bắt buộc)"
                ></textarea>

                <div
                    class="admin-reject-modal-error"
                    id="typeFormError"
                    style="display: none;"
                ></div>
            </div>

            <div class="admin-reject-modal-footer">
                <button
                    type="button"
                    class="admin-reject-cancel"
                    id="cancelTypeModal"
                >
                    Hủy
                </button>

                <button
                    type="submit"
                    class="admin-reject-confirm"
                    id="submitTypeButton"
                >
                    <i class="bi bi-check-lg"></i>
                    Lưu loại tài liệu
                </button>
            </div>
        </form>
    </div>
</div>

<?php include "includes/admin-footer.php"; ?>