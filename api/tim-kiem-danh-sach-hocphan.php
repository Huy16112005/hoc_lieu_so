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
$co_tu_khoa = $tu_khoa !== "";

/*
|--------------------------------------------------------------------------
| Lấy danh sách học phần (kèm số tài liệu công khai đã duyệt)
|--------------------------------------------------------------------------
*/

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
";

if ($co_tu_khoa) {
    $sql .= "
        WHERE hp.ten_hoc_phan LIKE ?
           OR hp.ma_hoc_phan_truong LIKE ?
    ";
}

$sql .= "
    GROUP BY hp.ma_hoc_phan
    ORDER BY hp.ten_hoc_phan ASC
";

$stmt = mysqli_prepare($conn, $sql);

if ($co_tu_khoa) {
    $search = "%" . $tu_khoa . "%";
    mysqli_stmt_bind_param($stmt, "ss", $search, $search);
} else {
    // Không có tham số nào để bind
}

mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$danh_sach = [];

while ($row = mysqli_fetch_assoc($result)) {
    $danh_sach[] = [
        "ma_hoc_phan" => intval($row["ma_hoc_phan"]),
        "ma_hoc_phan_truong" => $row["ma_hoc_phan_truong"],
        "ten_hoc_phan" => $row["ten_hoc_phan"],
        "mo_ta" => $row["mo_ta"],
        "so_tai_lieu" => intval($row["so_tai_lieu"])
    ];
}

traVeJson(
    true,
    "Lấy danh sách học phần thành công.",
    [
        "hoc_phan" => $danh_sach,
        "tu_khoa" => $tu_khoa
    ]
);