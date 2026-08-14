<?php

header("Content-Type: application/json; charset=UTF-8");

require_once __DIR__ . "/../includes/auth.php";
require_once __DIR__ . "/../config/database.php";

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

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    traVeJson(
        false,
        "Phương thức không hợp lệ.",
        [],
        405
    );
}

$du_lieu =
    json_decode(
        file_get_contents("php://input"),
        true
    );

$ma_tai_lieu =
    intval($du_lieu["ma_tai_lieu"] ?? 0);

$ma_nguoi_dung =
    intval($_SESSION["ma_nguoi_dung"]);

if ($ma_tai_lieu <= 0) {
    traVeJson(
        false,
        "Mã tài liệu không hợp lệ.",
        [],
        400
    );
}

/*
|--------------------------------------------------------------------------
| Kiểm tra tài liệu
|--------------------------------------------------------------------------
| Chỉ cho yêu thích:
| - tài liệu đã duyệt
| - tài liệu công khai
| - tài liệu của người khác
|--------------------------------------------------------------------------
*/

$sql_tai_lieu = "
    SELECT
        ma_tai_lieu,
        ma_nguoi_dung
    FROM tai_lieu
    WHERE ma_tai_lieu = ?
      AND trang_thai_duyet = 'da_duyet'
      AND che_do_chia_se = 'cong_khai'
    LIMIT 1
";

$stmt_tai_lieu =
    mysqli_prepare($conn, $sql_tai_lieu);

mysqli_stmt_bind_param(
    $stmt_tai_lieu,
    "i",
    $ma_tai_lieu
);

mysqli_stmt_execute($stmt_tai_lieu);

$result_tai_lieu =
    mysqli_stmt_get_result($stmt_tai_lieu);

$tai_lieu =
    mysqli_fetch_assoc($result_tai_lieu);

if (!$tai_lieu) {
    traVeJson(
        false,
        "Tài liệu không tồn tại hoặc chưa được công khai.",
        [],
        404
    );
}

if (
    intval($tai_lieu["ma_nguoi_dung"])
    === $ma_nguoi_dung
) {
    traVeJson(
        false,
        "Bạn không thể thêm tài liệu của mình vào yêu thích.",
        [],
        403
    );
}

/*
|--------------------------------------------------------------------------
| Kiểm tra đã yêu thích chưa
|--------------------------------------------------------------------------
*/

$sql_check = "
    SELECT ma_yeu_thich
    FROM tai_lieu_yeu_thich
    WHERE ma_nguoi_dung = ?
      AND ma_tai_lieu = ?
    LIMIT 1
";

$stmt_check =
    mysqli_prepare($conn, $sql_check);

mysqli_stmt_bind_param(
    $stmt_check,
    "ii",
    $ma_nguoi_dung,
    $ma_tai_lieu
);

mysqli_stmt_execute($stmt_check);

$result_check =
    mysqli_stmt_get_result($stmt_check);

$yeu_thich =
    mysqli_fetch_assoc($result_check);

/*
|--------------------------------------------------------------------------
| Toggle yêu thích
|--------------------------------------------------------------------------
*/

if ($yeu_thich) {
    $sql_delete = "
        DELETE FROM tai_lieu_yeu_thich
        WHERE ma_nguoi_dung = ?
          AND ma_tai_lieu = ?
    ";

    $stmt_delete =
        mysqli_prepare($conn, $sql_delete);

    mysqli_stmt_bind_param(
        $stmt_delete,
        "ii",
        $ma_nguoi_dung,
        $ma_tai_lieu
    );

    if (!mysqli_stmt_execute($stmt_delete)) {
        traVeJson(
            false,
            "Không thể bỏ yêu thích.",
            [],
            500
        );
    }

    traVeJson(
        true,
        "Đã bỏ khỏi danh sách yêu thích.",
        [
            "da_yeu_thich" => false
        ]
    );
}

/*
|--------------------------------------------------------------------------
| Chưa yêu thích → thêm
|--------------------------------------------------------------------------
*/

$sql_insert = "
    INSERT INTO tai_lieu_yeu_thich (
        ma_nguoi_dung,
        ma_tai_lieu
    )
    VALUES (?, ?)
";

$stmt_insert =
    mysqli_prepare($conn, $sql_insert);

mysqli_stmt_bind_param(
    $stmt_insert,
    "ii",
    $ma_nguoi_dung,
    $ma_tai_lieu
);

if (!mysqli_stmt_execute($stmt_insert)) {
    traVeJson(
        false,
        "Không thể thêm tài liệu vào yêu thích.",
        [],
        500
    );
}

traVeJson(
    true,
    "Đã thêm vào danh sách yêu thích.",
    [
        "da_yeu_thich" => true
    ]
);