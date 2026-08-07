<?php

header("Content-Type: application/json; charset=UTF-8");

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/../config/database.php";

/*
|--------------------------------------------------------------------------
| Hàm trả JSON thống nhất
|--------------------------------------------------------------------------
*/
function traVeThongBaoJson(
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
| Kiểm tra đăng nhập
|--------------------------------------------------------------------------
*/
if (!isset($_SESSION["ma_nguoi_dung"])) {
    traVeThongBaoJson(
        false,
        "Phiên đăng nhập đã hết hạn.",
        [],
        401
    );
}

$ma_nguoi_dung = intval(
    $_SESSION["ma_nguoi_dung"]
);

/*
|--------------------------------------------------------------------------
| GET: Lấy 5 thông báo gần nhất
|--------------------------------------------------------------------------
*/
if ($_SERVER["REQUEST_METHOD"] === "GET") {
    $sql_dem = "
        SELECT COUNT(*) AS tong
        FROM thong_bao
        WHERE ma_nguoi_dung = ?
          AND da_doc = 0
    ";

    $stmt_dem = mysqli_prepare($conn, $sql_dem);

    mysqli_stmt_bind_param(
        $stmt_dem,
        "i",
        $ma_nguoi_dung
    );

    mysqli_stmt_execute($stmt_dem);

    $result_dem = mysqli_stmt_get_result($stmt_dem);
    $row_dem = mysqli_fetch_assoc($result_dem);

    $so_chua_doc = intval(
        $row_dem["tong"] ?? 0
    );

    $sql_danh_sach = "
        SELECT
            ma_thong_bao,
            ma_tai_lieu,
            loai_thong_bao,
            tieu_de,
            noi_dung,
            da_doc,
            ngay_tao
        FROM thong_bao
        WHERE ma_nguoi_dung = ?
        ORDER BY ngay_tao DESC
        LIMIT 5
    ";

    $stmt_danh_sach = mysqli_prepare(
        $conn,
        $sql_danh_sach
    );

    mysqli_stmt_bind_param(
        $stmt_danh_sach,
        "i",
        $ma_nguoi_dung
    );

    mysqli_stmt_execute($stmt_danh_sach);

    $result_danh_sach =
        mysqli_stmt_get_result($stmt_danh_sach);

    $danh_sach = [];

    while (
        $thong_bao = mysqli_fetch_assoc(
            $result_danh_sach
        )
    ) {
        $danh_sach[] = [
            "ma_thong_bao" => intval(
                $thong_bao["ma_thong_bao"]
            ),

            "ma_tai_lieu" =>
                $thong_bao["ma_tai_lieu"] !== null
                    ? intval(
                        $thong_bao["ma_tai_lieu"]
                    )
                    : null,

            "loai_thong_bao" =>
                $thong_bao["loai_thong_bao"],

            "tieu_de" =>
                $thong_bao["tieu_de"],

            "noi_dung" =>
                $thong_bao["noi_dung"],

            "da_doc" =>
                intval($thong_bao["da_doc"]) === 1,

            "ngay_tao" =>
                $thong_bao["ngay_tao"]
        ];
    }

    traVeThongBaoJson(
        true,
        "Lấy thông báo thành công.",
        [
            "so_chua_doc" => $so_chua_doc,
            "danh_sach" => $danh_sach
        ]
    );
}

/*
|--------------------------------------------------------------------------
| Chỉ chấp nhận POST cho thao tác cập nhật
|--------------------------------------------------------------------------
*/
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    traVeThongBaoJson(
        false,
        "Phương thức không được hỗ trợ.",
        [],
        405
    );
}

/*
|--------------------------------------------------------------------------
| Đọc JSON gửi lên
|--------------------------------------------------------------------------
*/
$du_lieu = json_decode(
    file_get_contents("php://input"),
    true
);

if (!is_array($du_lieu)) {
    traVeThongBaoJson(
        false,
        "Dữ liệu gửi lên không hợp lệ.",
        [],
        400
    );
}

$hanh_dong = $du_lieu["hanh_dong"] ?? "";

/*
|--------------------------------------------------------------------------
| POST: Đánh dấu một thông báo đã đọc
|--------------------------------------------------------------------------
*/
if ($hanh_dong === "doc_mot") {
    $ma_thong_bao = intval(
        $du_lieu["ma_thong_bao"] ?? 0
    );

    if ($ma_thong_bao <= 0) {
        traVeThongBaoJson(
            false,
            "Mã thông báo không hợp lệ.",
            [],
            400
        );
    }

    $sql_doc_mot = "
        UPDATE thong_bao
        SET da_doc = 1
        WHERE ma_thong_bao = ?
          AND ma_nguoi_dung = ?
    ";

    $stmt_doc_mot = mysqli_prepare(
        $conn,
        $sql_doc_mot
    );

    mysqli_stmt_bind_param(
        $stmt_doc_mot,
        "ii",
        $ma_thong_bao,
        $ma_nguoi_dung
    );

    mysqli_stmt_execute($stmt_doc_mot);

    /*
     * Kiểm tra thông báo có thuộc người dùng hiện tại không.
     * Nếu không có dòng nào thay đổi, vẫn cần xác minh thông báo.
     */
    $sql_kiem_tra = "
        SELECT ma_thong_bao
        FROM thong_bao
        WHERE ma_thong_bao = ?
          AND ma_nguoi_dung = ?
        LIMIT 1
    ";

    $stmt_kiem_tra = mysqli_prepare(
        $conn,
        $sql_kiem_tra
    );

    mysqli_stmt_bind_param(
        $stmt_kiem_tra,
        "ii",
        $ma_thong_bao,
        $ma_nguoi_dung
    );

    mysqli_stmt_execute($stmt_kiem_tra);

    $result_kiem_tra =
        mysqli_stmt_get_result($stmt_kiem_tra);

    if (
        mysqli_num_rows($result_kiem_tra) === 0
    ) {
        traVeThongBaoJson(
            false,
            "Không tìm thấy thông báo.",
            [],
            404
        );
    }

    traVeThongBaoJson(
        true,
        "Đã đánh dấu thông báo là đã đọc."
    );
}

/*
|--------------------------------------------------------------------------
| POST: Đánh dấu tất cả đã đọc
|--------------------------------------------------------------------------
*/
if ($hanh_dong === "doc_tat_ca") {
    $sql_doc_tat_ca = "
        UPDATE thong_bao
        SET da_doc = 1
        WHERE ma_nguoi_dung = ?
          AND da_doc = 0
    ";

    $stmt_doc_tat_ca = mysqli_prepare(
        $conn,
        $sql_doc_tat_ca
    );

    mysqli_stmt_bind_param(
        $stmt_doc_tat_ca,
        "i",
        $ma_nguoi_dung
    );

    mysqli_stmt_execute($stmt_doc_tat_ca);

    traVeThongBaoJson(
        true,
        "Đã đánh dấu tất cả thông báo là đã đọc."
    );
}

traVeThongBaoJson(
    false,
    "Hành động không hợp lệ.",
    [],
    400
);