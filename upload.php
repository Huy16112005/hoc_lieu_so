<?php

require_once __DIR__ . "/includes/auth.php";
require_once __DIR__ . "/config/database.php";

/*
|--------------------------------------------------------------------------
| Hàm trả JSON cho yêu cầu AJAX
|--------------------------------------------------------------------------
*/
function traVeJson(
    bool $thanh_cong,
    string $thong_bao,
    array $du_lieu = [],
    int $http_code = 200
): void {
    http_response_code($http_code);

    echo json_encode(
        [
            "thanh_cong" => $thanh_cong,
            "thong_bao" => $thong_bao,
            "du_lieu" => $du_lieu
        ],
        JSON_UNESCAPED_UNICODE
    );

    exit();
}

/*
|--------------------------------------------------------------------------
| Kiểm tra request có phải AJAX hay không
|--------------------------------------------------------------------------
*/
$la_ajax =
    isset($_SERVER["HTTP_X_REQUESTED_WITH"])
    && strtolower($_SERVER["HTTP_X_REQUESTED_WITH"])
    === "xmlhttprequest";

/*
|--------------------------------------------------------------------------
| Hàm xử lý lỗi
|--------------------------------------------------------------------------
*/
function xuLyLoi(
    string $thong_bao,
    bool $la_ajax,
    int $http_code = 400
): void {
    global $loi;

    if ($la_ajax) {
        traVeJson(
            false,
            $thong_bao,
            [],
            $http_code
        );
    }

    $loi = $thong_bao;
}

/*
|--------------------------------------------------------------------------
| Dữ liệu chung
|--------------------------------------------------------------------------
*/
$ma_nguoi_dung = intval(
    $_SESSION["ma_nguoi_dung"]
);

$thong_bao =
    $_SESSION["flash_success"] ?? "";

unset($_SESSION["flash_success"]);

$loi = "";

/*
|--------------------------------------------------------------------------
| Xác định chế độ tải mới hoặc chỉnh sửa
|--------------------------------------------------------------------------
*/
$ma_tai_lieu_sua = intval(
    $_GET["id"]
        ?? $_POST["ma_tai_lieu"]
        ?? 0
);

$la_chinh_sua = $ma_tai_lieu_sua > 0;

$tai_lieu_cu = null;

/*
|--------------------------------------------------------------------------
| Giá trị mặc định của form
|--------------------------------------------------------------------------
*/
$ten_tai_lieu = "";
$mo_ta = "";
$ma_hoc_phan = 0;
$ma_loai_tai_lieu = 0;
$che_do_chia_se = "cong_khai";

/*
|--------------------------------------------------------------------------
| Nếu chỉnh sửa: lấy dữ liệu tài liệu hiện tại
|--------------------------------------------------------------------------
*/
if ($la_chinh_sua) {
    $sql_tai_lieu_cu = "
        SELECT *
        FROM tai_lieu
        WHERE ma_tai_lieu = ?
          AND ma_nguoi_dung = ?
          AND trang_thai_duyet IN (
              'cho_duyet',
              'tu_choi'
          )
        LIMIT 1
    ";

    $stmt_tai_lieu_cu = mysqli_prepare(
        $conn,
        $sql_tai_lieu_cu
    );

    if (!$stmt_tai_lieu_cu) {
        if ($la_ajax) {
            traVeJson(
                false,
                "Không thể chuẩn bị dữ liệu tài liệu.",
                [],
                500
            );
        }

        $_SESSION["flash_error"] =
            "Không thể tải thông tin tài liệu.";

        header("Location: tailieucuatoi.php");
        exit();
    }

    mysqli_stmt_bind_param(
        $stmt_tai_lieu_cu,
        "ii",
        $ma_tai_lieu_sua,
        $ma_nguoi_dung
    );

    mysqli_stmt_execute($stmt_tai_lieu_cu);

    $result_tai_lieu_cu =
        mysqli_stmt_get_result(
            $stmt_tai_lieu_cu
        );

    $tai_lieu_cu =
        mysqli_fetch_assoc(
            $result_tai_lieu_cu
        );

    if (!$tai_lieu_cu) {
        if ($la_ajax) {
            traVeJson(
                false,
                "Không tìm thấy tài liệu hoặc tài liệu không được phép chỉnh sửa.",
                [],
                403
            );
        }

        $_SESSION["flash_error"] =
            "Không tìm thấy tài liệu hoặc tài liệu không được phép chỉnh sửa.";

        header("Location: tailieucuatoi.php");
        exit();
    }

    $ten_tai_lieu =
        $tai_lieu_cu["ten_tai_lieu"];

    $mo_ta =
        $tai_lieu_cu["mo_ta"];

    $ma_hoc_phan =
        intval($tai_lieu_cu["ma_hoc_phan"]);

    $ma_loai_tai_lieu =
        intval(
            $tai_lieu_cu["ma_loai_tai_lieu"]
        );

    $che_do_chia_se =
        $tai_lieu_cu["che_do_chia_se"];
}

/*
|--------------------------------------------------------------------------
| Lấy danh sách học phần
|--------------------------------------------------------------------------
*/
$sql_hp = "
    SELECT
        ma_hoc_phan,
        ma_hoc_phan_truong,
        ten_hoc_phan
    FROM hoc_phan
    ORDER BY ten_hoc_phan ASC
";

$result_hp = mysqli_query(
    $conn,
    $sql_hp
);

/*
|--------------------------------------------------------------------------
| Lấy danh sách loại tài liệu
|--------------------------------------------------------------------------
*/
$sql_loai = "
    SELECT
        ma_loai_tai_lieu,
        ten_loai_tai_lieu
    FROM loai_tai_lieu
    ORDER BY ten_loai_tai_lieu ASC
";

$result_loai = mysqli_query(
    $conn,
    $sql_loai
);

/*
|--------------------------------------------------------------------------
| Xử lý submit
|--------------------------------------------------------------------------
*/
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    /*
    |--------------------------------------------------------------------------
    | Lấy lại dữ liệu người dùng nhập
    |--------------------------------------------------------------------------
    */
    $ten_tai_lieu = trim(
        $_POST["ten_tai_lieu"] ?? ""
    );

    $mo_ta = trim(
        $_POST["mo_ta"] ?? ""
    );

    $ma_hoc_phan = intval(
        $_POST["ma_hoc_phan"] ?? 0
    );

    $ma_loai_tai_lieu = intval(
        $_POST["ma_loai_tai_lieu"] ?? 0
    );

    $che_do_chia_se =
        $_POST["che_do_chia_se"]
        ?? "";

    /*
    |--------------------------------------------------------------------------
    | Kiểm tra dữ liệu
    |--------------------------------------------------------------------------
    */
    if ($ten_tai_lieu === "") {
        xuLyLoi(
            "Vui lòng nhập tên tài liệu.",
            $la_ajax
        );
    } elseif (mb_strlen($ten_tai_lieu) > 255) {
        xuLyLoi(
            "Tên tài liệu không được vượt quá 255 ký tự.",
            $la_ajax
        );
    } elseif ($ma_hoc_phan <= 0) {
        xuLyLoi(
            "Vui lòng chọn học phần.",
            $la_ajax
        );
    } elseif ($ma_loai_tai_lieu <= 0) {
        xuLyLoi(
            "Vui lòng chọn loại tài liệu.",
            $la_ajax
        );
    } elseif (
        !in_array(
            $che_do_chia_se,
            ["cong_khai", "rieng_tu"],
            true
        )
    ) {
        xuLyLoi(
            "Chế độ chia sẻ không hợp lệ.",
            $la_ajax
        );
    } elseif (mb_strlen($mo_ta) > 2000) {
        xuLyLoi(
            "Mô tả không được vượt quá 2.000 ký tự.",
            $la_ajax
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Cấu hình tệp
    |--------------------------------------------------------------------------
    */
    $allowed_ext = [
        "pdf",
        "doc",
        "docx",
        "ppt",
        "pptx",
        "xls",
        "xlsx",
        "zip",
        "rar"
    ];

    $max_size = 50 * 1024 * 1024;

    /*
    |--------------------------------------------------------------------------
    | Kiểm tra có chọn tệp mới không
    |--------------------------------------------------------------------------
    */
    $co_file_moi =
        isset($_FILES["file_tai_lieu"])
        && intval(
            $_FILES["file_tai_lieu"]["error"]
        ) !== UPLOAD_ERR_NO_FILE;

    if (
        $loi === ""
        && !$la_chinh_sua
        && !$co_file_moi
    ) {
        xuLyLoi(
            "Vui lòng chọn tệp cần tải lên.",
            $la_ajax
        );
    }

    $file = null;
    $ten_file_goc = "";
    $ten_file_luu = "";
    $ten_file_preview = null;
    $trang_thai_preview = "cho_xu_ly";
    $kich_thuoc_file = 0;
    $dinh_dang_file = "";

    /*
    |--------------------------------------------------------------------------
    | Kiểm tra tệp mới
    |--------------------------------------------------------------------------
    */
    if ($loi === "" && $co_file_moi) {
        $file = $_FILES["file_tai_lieu"];

        if (
            intval($file["error"])
            !== UPLOAD_ERR_OK
        ) {
            xuLyLoi(
                "Có lỗi xảy ra khi tải tệp lên.",
                $la_ajax
            );
        } else {
            $ten_file_goc = basename(
                $file["name"]
            );

            $kich_thuoc_file = intval(
                $file["size"]
            );

            $dinh_dang_file = strtolower(
                pathinfo(
                    $ten_file_goc,
                    PATHINFO_EXTENSION
                )
            );

            if (
                !in_array(
                    $dinh_dang_file,
                    $allowed_ext,
                    true
                )
            ) {
                xuLyLoi(
                    "Định dạng tệp không được hỗ trợ.",
                    $la_ajax
                );
            } elseif (
                $kich_thuoc_file <= 0
            ) {
                xuLyLoi(
                    "Tệp tải lên không hợp lệ.",
                    $la_ajax
                );
            } elseif (
                $kich_thuoc_file > $max_size
            ) {
                xuLyLoi(
                    "Kích thước tệp không được vượt quá 50MB.",
                    $la_ajax
                );
            }

            if ($loi === "") {
                if (
                    in_array(
                        $dinh_dang_file,
                        ["zip", "rar"],
                        true
                    )
                ) {
                    $trang_thai_preview =
                        "khong_can";
                } else {
                    $trang_thai_preview =
                        "cho_xu_ly";
                }
            }
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Lưu tệp mới vào thư mục uploads
    |--------------------------------------------------------------------------
    */
    if ($loi === "" && $co_file_moi) {
        $ten_file_an_toan = preg_replace(
            "/[^a-zA-Z0-9._-]/",
            "_",
            $ten_file_goc
        );

        try {
            $chuoi_ngau_nhien =
                bin2hex(random_bytes(4));
        } catch (Throwable $error) {
            $chuoi_ngau_nhien =
                uniqid();
        }

        $ten_file_moi =
            time()
            . "_"
            . $chuoi_ngau_nhien
            . "_"
            . $ten_file_an_toan;

        $ten_file_luu =
            "uploads/" . $ten_file_moi;

        $duong_dan_luu_tuyet_doi =
            __DIR__
            . DIRECTORY_SEPARATOR
            . $ten_file_luu;

        if (
            !move_uploaded_file(
                $file["tmp_name"],
                $duong_dan_luu_tuyet_doi
            )
        ) {
            xuLyLoi(
                "Không thể lưu tệp vào thư mục uploads.",
                $la_ajax,
                500
            );
        }

        /*
        * Không tạo preview tại đây.
        * Worker sẽ tự tạo sau khi tài liệu được lưu.
        */
        $ten_file_preview = null;
    }

    /*
    |--------------------------------------------------------------------------
    | Chỉnh sửa tài liệu
    |--------------------------------------------------------------------------
    */
    if (
        $loi === ""
        && $la_chinh_sua
    ) {
        mysqli_begin_transaction($conn);

        try {
            if ($co_file_moi) {
                /*
                 * Có thay tệp mới
                 */
                $sql_update = "
                    UPDATE tai_lieu
                    SET
                        ten_tai_lieu = ?,
                        mo_ta = ?,
                        ten_file_goc = ?,
                        ten_file_luu = ?,
                        ten_file_preview = NULL,
                        trang_thai_preview = ?,
                        loi_preview = NULL,
                        kich_thuoc_file = ?,
                        dinh_dang_file = ?,
                        che_do_chia_se = ?,
                        ma_hoc_phan = ?,
                        ma_loai_tai_lieu = ?,
                        trang_thai_duyet = 'cho_duyet',
                        ly_do_tu_choi = NULL
                    WHERE ma_tai_lieu = ?
                    AND ma_nguoi_dung = ?
                    AND trang_thai_duyet IN (
                        'cho_duyet',
                        'tu_choi'
                    )
                ";

                $stmt_update = mysqli_prepare(
                    $conn,
                    $sql_update
                );

                if (!$stmt_update) {
                    throw new Exception(
                        "Không thể chuẩn bị cập nhật tài liệu."
                    );
                }

                mysqli_stmt_bind_param(
                    $stmt_update,
                    "sssssissiiii",
                    $ten_tai_lieu,
                    $mo_ta,
                    $ten_file_goc,
                    $ten_file_luu,
                    $trang_thai_preview,
                    $kich_thuoc_file,
                    $dinh_dang_file,
                    $che_do_chia_se,
                    $ma_hoc_phan,
                    $ma_loai_tai_lieu,
                    $ma_tai_lieu_sua,
                    $ma_nguoi_dung
                );
            } else {
                /*
                 * Không thay tệp: giữ nguyên tệp cũ
                 */
                $sql_update = "
                    UPDATE tai_lieu
                    SET
                        ten_tai_lieu = ?,
                        mo_ta = ?,
                        che_do_chia_se = ?,
                        ma_hoc_phan = ?,
                        ma_loai_tai_lieu = ?,
                        trang_thai_duyet = 'cho_duyet',
                        ly_do_tu_choi = NULL
                    WHERE ma_tai_lieu = ?
                      AND ma_nguoi_dung = ?
                      AND trang_thai_duyet IN (
                          'cho_duyet',
                          'tu_choi'
                      )
                ";

                $stmt_update = mysqli_prepare(
                    $conn,
                    $sql_update
                );

                if (!$stmt_update) {
                    throw new Exception(
                        "Không thể chuẩn bị cập nhật tài liệu."
                    );
                }

                mysqli_stmt_bind_param(
                    $stmt_update,
                    "sssiiii",
                    $ten_tai_lieu,
                    $mo_ta,
                    $che_do_chia_se,
                    $ma_hoc_phan,
                    $ma_loai_tai_lieu,
                    $ma_tai_lieu_sua,
                    $ma_nguoi_dung
                );
            }

            if (
                !mysqli_stmt_execute(
                    $stmt_update
                )
            ) {
                throw new Exception(
                    "Không thể cập nhật tài liệu."
                );
            }

            mysqli_commit($conn);

            /*
             * Chỉ xóa tệp cũ sau khi database
             * cập nhật thành công
             */
            if (
                $co_file_moi
                && !empty($tai_lieu_cu["ten_file_luu"])
                && is_file(__DIR__ . "/" . $tai_lieu_cu["ten_file_luu"])
            ) {
                unlink(__DIR__ . "/" . $tai_lieu_cu["ten_file_luu"]);
            }

            if (
                $co_file_moi
                && !empty($tai_lieu_cu["ten_file_preview"])
                && is_file(__DIR__ . "/" . $tai_lieu_cu["ten_file_preview"])
            ) {
                unlink(__DIR__ . "/" . $tai_lieu_cu["ten_file_preview"]);
            }

            $chuyen_huong =
                "tailieu.php?id="
                . $ma_tai_lieu_sua
                . "&from=mydoc";

            $_SESSION["flash_success"] =
                "Đã cập nhật tài liệu. Tài liệu đang chờ quản trị viên duyệt lại.";

            if ($la_ajax) {
                traVeJson(
                    true,
                    "Đã cập nhật tài liệu. Tài liệu đang chờ quản trị viên duyệt lại.",
                    [
                        "chuyen_huong" =>
                            $chuyen_huong
                    ]
                );
            }

            header(
                "Location: "
                . $chuyen_huong
            );

            exit();

            header(
                "Location: "
                    . $chuyen_huong
            );

            exit();
        } catch (Throwable $error) {
            mysqli_rollback($conn);

            /*
             * Nếu database lỗi thì xóa tệp mới,
             * giữ nguyên tệp cũ
             */
            if (
                $co_file_moi
                && isset($duong_dan_luu_tuyet_doi)
                && is_file($duong_dan_luu_tuyet_doi)
            ) {
                unlink($duong_dan_luu_tuyet_doi);
            }

            /*
            * File preview chưa được worker tạo tại thời điểm này,
            * nên không cần xóa $ten_file_preview.
            */

            xuLyLoi(
                $error->getMessage(),
                $la_ajax,
                500
            );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Tải tài liệu mới
    |--------------------------------------------------------------------------
    */
    if (
        $loi === ""
        && !$la_chinh_sua
    ) {
        $sql_insert = "
            INSERT INTO tai_lieu (
                ten_tai_lieu,
                mo_ta,
                ten_file_goc,
                ten_file_luu,
                ten_file_preview,
                trang_thai_preview,
                loi_preview,
                kich_thuoc_file,
                dinh_dang_file,
                che_do_chia_se,
                trang_thai_duyet,
                luot_xem,
                luot_tai,
                ma_hoc_phan,
                ma_loai_tai_lieu,
                ma_nguoi_dung
            )
            VALUES (
                ?,
                ?,
                ?,
                ?,
                ?,
                ?,
                NULL,
                ?,
                ?,
                ?,
                'cho_duyet',
                0,
                0,
                ?,
                ?,
                ?
            )
        ";

        $stmt_insert = mysqli_prepare(
            $conn,
            $sql_insert
        );

        if (!$stmt_insert) {
            if (
                isset($duong_dan_luu_tuyet_doi)
                && is_file($duong_dan_luu_tuyet_doi)
            ) {
                unlink($duong_dan_luu_tuyet_doi);
            }

            xuLyLoi(
                "Không thể chuẩn bị lưu tài liệu: "
                    . mysqli_error($conn),
                $la_ajax,
                500
            );
        }

        mysqli_stmt_bind_param(
            $stmt_insert,
            "ssssssissiii",
            $ten_tai_lieu,
            $mo_ta,
            $ten_file_goc,
            $ten_file_luu,
            $ten_file_preview,
            $trang_thai_preview,
            $kich_thuoc_file,
            $dinh_dang_file,
            $che_do_chia_se,
            $ma_hoc_phan,
            $ma_loai_tai_lieu,
            $ma_nguoi_dung
        );

        if (
            mysqli_stmt_execute(
                $stmt_insert
            )
        ) {
            $ma_tai_lieu_moi =
                mysqli_insert_id($conn);

            $chuyen_huong =
                "tailieu.php?id="
                . $ma_tai_lieu_moi
                . "&from=mydoc";

            $_SESSION["flash_success"] =
                "Tải tài liệu lên thành công. Tài liệu đang chờ quản trị viên duyệt.";

            if ($la_ajax) {
                traVeJson(
                    true,
                    "Tải tài liệu lên thành công. Tài liệu đang chờ quản trị viên duyệt.",
                    [
                        "chuyen_huong" =>
                            $chuyen_huong
                    ]
                );
            }

            header(
                "Location: "
                . $chuyen_huong
            );

            exit();

            header(
                "Location: "
                    . $chuyen_huong
            );

            exit();
        }

        /*
         * Database lỗi thì xóa file vừa lưu
         */
        if (
            isset($duong_dan_luu_tuyet_doi)
            && is_file($duong_dan_luu_tuyet_doi)
        ) {
            unlink($duong_dan_luu_tuyet_doi);
        }

        xuLyLoi(
            "Không thể lưu thông tin tài liệu: "
                . mysqli_stmt_error($stmt_insert),
            $la_ajax,
            500
        );
    }
}

include "includes/header.php";
include "includes/navbar.php";

?>

<div class="container">
    <div class="card">

        <h2>
            <?php echo $la_chinh_sua
                ? "Chỉnh sửa tài liệu"
                : "Tải lên tài liệu"; ?>
        </h2>

        <p class="upload-intro">
            <?php if ($la_chinh_sua): ?>
                Chỉnh sửa thông tin tài liệu và gửi lại để quản trị viên duyệt.
            <?php else: ?>
                Chia sẻ học liệu với cộng đồng sinh viên hoặc lưu trữ riêng tư cho cá nhân.
            <?php endif; ?>
        </p>

        <form
            method="POST"
            action="upload.php<?php
                                echo $la_chinh_sua
                                    ? "?id="
                                    . intval(
                                        $ma_tai_lieu_sua
                                    )
                                    : "";
                                ?>"
            enctype="multipart/form-data"
            class="upload-form"
            id="uploadForm"
            data-editing="<?php
                            echo $la_chinh_sua
                                ? "1"
                                : "0";
                            ?>"
            novalidate>

            <?php if ($la_chinh_sua): ?>
                <input
                    type="hidden"
                    name="ma_tai_lieu"
                    value="<?php
                            echo intval(
                                $ma_tai_lieu_sua
                            );
                            ?>">
            <?php endif; ?>

            <div class="form-row">
                <label for="ten_tai_lieu">
                    Tên tài liệu <span>*</span>
                </label>

                <input
                    type="text"
                    id="ten_tai_lieu"
                    name="ten_tai_lieu"
                    placeholder="Ví dụ: Tài liệu UML, Slide CSDL chương 1..."
                    value="<?php
                            echo htmlspecialchars(
                                $ten_tai_lieu,
                                ENT_QUOTES,
                                "UTF-8"
                            );
                            ?>"
                    maxlength="255"
                    required>
            </div>

            <div class="form-row">
                <label for="mo_ta">
                    Mô tả
                </label>

                <textarea
                    id="mo_ta"
                    name="mo_ta"
                    rows="4"
                    maxlength="2000"
                    placeholder="Nhập mô tả ngắn về tài liệu..."><?php
                                                                    echo htmlspecialchars(
                                                                        $mo_ta,
                                                                        ENT_QUOTES,
                                                                        "UTF-8"
                                                                    );
                                                                    ?></textarea>
            </div>

            <div class="form-grid">

                <div class="form-row">
                    <label for="ma_hoc_phan">
                        Học phần <span>*</span>
                    </label>

                    <select
                        id="ma_hoc_phan"
                        name="ma_hoc_phan"
                        required>
                        <option value="">
                            -- Chọn học phần --
                        </option>

                        <?php while (
                            $hp = mysqli_fetch_assoc(
                                $result_hp
                            )
                        ): ?>
                            <option
                                value="<?php
                                        echo intval(
                                            $hp["ma_hoc_phan"]
                                        );
                                        ?>"
                                <?php echo
                                intval(
                                    $hp["ma_hoc_phan"]
                                )
                                    === $ma_hoc_phan
                                    ? "selected"
                                    : "";
                                ?>>
                                <?php echo htmlspecialchars(
                                    $hp["ma_hoc_phan_truong"]
                                        . " - "
                                        . $hp["ten_hoc_phan"]
                                ); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="form-row">
                    <label for="ma_loai_tai_lieu">
                        Loại tài liệu <span>*</span>
                    </label>

                    <select
                        id="ma_loai_tai_lieu"
                        name="ma_loai_tai_lieu"
                        required>
                        <option value="">
                            -- Chọn loại tài liệu --
                        </option>

                        <?php while (
                            $loai = mysqli_fetch_assoc(
                                $result_loai
                            )
                        ): ?>
                            <option
                                value="<?php
                                        echo intval(
                                            $loai["ma_loai_tai_lieu"]
                                        );
                                        ?>"
                                <?php echo
                                intval(
                                    $loai["ma_loai_tai_lieu"]
                                )
                                    === $ma_loai_tai_lieu
                                    ? "selected"
                                    : "";
                                ?>>
                                <?php echo htmlspecialchars(
                                    $loai["ten_loai_tai_lieu"]
                                ); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

            </div>

            <div class="form-row">
                <label>Chế độ chia sẻ</label>

                <div class="share-options">
                    <label>
                        <input
                            type="radio"
                            name="che_do_chia_se"
                            value="cong_khai"
                            <?php echo
                            $che_do_chia_se
                                === "cong_khai"
                                ? "checked"
                                : "";
                            ?>>
                        Công khai với sinh viên
                    </label>

                    <label>
                        <input
                            type="radio"
                            name="che_do_chia_se"
                            value="rieng_tu"
                            <?php echo
                            $che_do_chia_se
                                === "rieng_tu"
                                ? "checked"
                                : "";
                            ?>>
                        Riêng tư
                    </label>
                </div>
            </div>

            <div class="form-row">
                <label for="file_tai_lieu">
                    <?php if ($la_chinh_sua): ?>
                        Thay tệp mới
                    <?php else: ?>
                        Chọn tệp <span>*</span>
                    <?php endif; ?>
                </label>

                <?php if ($la_chinh_sua): ?>
                    <div class="current-document-file">
                        <i class="bi bi-file-earmark-text"></i>

                        <div>
                            <strong>Tệp hiện tại</strong>

                            <span>
                                <?php echo htmlspecialchars(
                                    $tai_lieu_cu["ten_file_goc"]
                                ); ?>
                            </span>
                        </div>
                    </div>
                <?php endif; ?>

                <div class="upload-dropbox">
                    <div class="upload-icon">
                        <i class="bi bi-cloud-arrow-up-fill"></i>
                    </div>

                    <p>
                        <?php echo $la_chinh_sua
                            ? "Chọn tệp mới nếu muốn thay tệp hiện tại"
                            : "Kéo thả tệp vào đây hoặc chọn tệp từ máy"; ?>
                    </p>

                    <input
                        type="file"
                        id="file_tai_lieu"
                        name="file_tai_lieu"
                        accept=".pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.zip,.rar">
                </div>

                <div class="upload-note">
                    Hỗ trợ: PDF, DOC, DOCX, PPT, PPTX,
                    XLS, XLSX, ZIP, RAR. Tối đa 50MB.

                    <?php if ($la_chinh_sua): ?>
                        Nếu không chọn tệp mới, hệ thống sẽ giữ nguyên tệp hiện tại.
                    <?php endif; ?>
                </div>
            </div>

            <div class="upload-actions">
                <button
                    type="submit"
                    class="upload-submit"
                    id="uploadSubmitButton">
                    <i class="bi <?php echo
                                    $la_chinh_sua
                                        ? "bi-check-circle-fill"
                                        : "bi-cloud-arrow-up-fill";
                                    ?>"></i>

                    <span>
                        <?php echo $la_chinh_sua
                            ? "Lưu và gửi duyệt lại"
                            : "Tải lên"; ?>
                    </span>
                </button>

                <a
                    href="<?php echo
                            $la_chinh_sua
                                ? "tailieu.php?id="
                                . intval(
                                    $ma_tai_lieu_sua
                                )
                                . "&from=mydoc"
                                : "index.php";
                            ?>"
                    class="upload-cancel">
                    Hủy
                </a>
            </div>

        </form>
    </div>
</div>

<?php if (
    $thong_bao !== ""
    || $loi !== ""
): ?>
    <div
        id="uploadServerMessage"
        data-message="<?php echo htmlspecialchars(
                            $thong_bao !== ""
                                ? $thong_bao
                                : $loi,
                            ENT_QUOTES,
                            "UTF-8"
                        ); ?>"
        data-type="<?php echo
                    $thong_bao !== ""
                        ? "success"
                        : "error";
                    ?>"
        hidden></div>
<?php endif; ?>

<script src="assets/js/toast.js?v=2"></script>
<script src="assets/js/upload.js?v=4"></script>

<?php include "includes/footer.php"; ?>