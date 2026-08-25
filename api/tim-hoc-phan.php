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

$tu_khoa = trim($_GET["q"] ?? "");

// Chưa gõ gì hoặc gõ quá ngắn thì không truy vấn, tránh trả về cả bảng
if (mb_strlen($tu_khoa) < 1) {
    traVeJson(true, "OK", []);
}

$sql = "
    SELECT
        ma_hoc_phan,
        ma_hoc_phan_truong,
        ten_hoc_phan
    FROM hoc_phan
    WHERE
        ma_hoc_phan_truong LIKE ?
        OR ten_hoc_phan LIKE ?
    ORDER BY
        ten_hoc_phan ASC
    LIMIT 15
";

$search = "%" . $tu_khoa . "%";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "ss", $search, $search);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

$danh_sach = [];

while ($hang = mysqli_fetch_assoc($result)) {
    $danh_sach[] = [
        "ma_hoc_phan" => intval($hang["ma_hoc_phan"]),
        "ma_hoc_phan_truong" => $hang["ma_hoc_phan_truong"],
        "ten_hoc_phan" => $hang["ten_hoc_phan"]
    ];
}

traVeJson(true, "OK", $danh_sach);