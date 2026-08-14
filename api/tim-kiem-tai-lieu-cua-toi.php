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

$ma_nguoi_dung =
    intval($_SESSION["ma_nguoi_dung"]);

$tu_khoa =
    trim($_GET["q"] ?? "");

$loc =
    $_GET["loc"] ?? "tat_ca";

$cac_bo_loc_hop_le = [
    "tat_ca",
    "cong_khai",
    "rieng_tu",
    "cho_duyet",
    "da_duyet",
    "tu_choi"
];

if (
    !in_array(
        $loc,
        $cac_bo_loc_hop_le,
        true
    )
) {
    $loc = "tat_ca";
}

$sql = "
    SELECT
        tl.*,

        hp.ten_hoc_phan,
        hp.ma_hoc_phan_truong,

        ltl.ten_loai_tai_lieu,

        ROUND(
            AVG(dg.so_sao),
            1
        ) AS diem_trung_binh,

        COUNT(
            DISTINCT dg.ma_danh_gia
        ) AS so_luot_danh_gia

    FROM tai_lieu tl

    LEFT JOIN hoc_phan hp
        ON tl.ma_hoc_phan =
           hp.ma_hoc_phan

    LEFT JOIN loai_tai_lieu ltl
        ON tl.ma_loai_tai_lieu =
           ltl.ma_loai_tai_lieu

    LEFT JOIN danh_gia dg
        ON tl.ma_tai_lieu =
           dg.ma_tai_lieu

    WHERE tl.ma_nguoi_dung = ?
";

$params_type = "i";

$params = [
    $ma_nguoi_dung
];

/*
|--------------------------------------------------------------------------
| Tìm kiếm
|--------------------------------------------------------------------------
*/

if ($tu_khoa !== "") {
    $search =
        "%" . $tu_khoa . "%";

    $sql .= "
        AND (
            tl.ten_tai_lieu LIKE ?
            OR tl.mo_ta LIKE ?
            OR hp.ten_hoc_phan LIKE ?
            OR hp.ma_hoc_phan_truong LIKE ?
            OR ltl.ten_loai_tai_lieu LIKE ?
            OR tl.dinh_dang_file LIKE ?
        )
    ";

    $params_type .= "ssssss";

    $params[] = $search;
    $params[] = $search;
    $params[] = $search;
    $params[] = $search;
    $params[] = $search;
    $params[] = $search;
}

/*
|--------------------------------------------------------------------------
| Bộ lọc
|--------------------------------------------------------------------------
*/

if ($loc === "cong_khai") {
    $sql .= "
        AND tl.che_do_chia_se = 'cong_khai'
        AND tl.trang_thai_duyet = 'da_duyet'
    ";
}

if ($loc === "rieng_tu") {
    $sql .= "
        AND tl.che_do_chia_se = 'rieng_tu'
        AND tl.trang_thai_duyet = 'da_duyet'
    ";
}

if ($loc === "cho_duyet") {
    $sql .= "
        AND tl.trang_thai_duyet = 'cho_duyet'
    ";
}

if ($loc === "da_duyet") {
    $sql .= "
        AND tl.trang_thai_duyet = 'da_duyet'
    ";
}

if ($loc === "tu_choi") {
    $sql .= "
        AND tl.trang_thai_duyet = 'tu_choi'
    ";
}

$sql .= "
    GROUP BY tl.ma_tai_lieu
    ORDER BY tl.ngay_tai_len DESC
";

$stmt =
    mysqli_prepare(
        $conn,
        $sql
    );

if (!$stmt) {
    traVeJson(
        false,
        "Không thể chuẩn bị truy vấn.",
        [],
        500
    );
}

mysqli_stmt_bind_param(
    $stmt,
    $params_type,
    ...$params
);

mysqli_stmt_execute($stmt);

$result =
    mysqli_stmt_get_result($stmt);

$danh_sach = [];

while (
    $row =
    mysqli_fetch_assoc($result)
) {
    $danh_sach[] = [
        "ma_tai_lieu" =>
            intval($row["ma_tai_lieu"]),

        "ten_tai_lieu" =>
            $row["ten_tai_lieu"],

        "ma_hoc_phan_truong" =>
            $row["ma_hoc_phan_truong"],

        "ten_hoc_phan" =>
            $row["ten_hoc_phan"],

        "ten_loai_tai_lieu" =>
            $row["ten_loai_tai_lieu"],

        "dinh_dang_file" =>
            strtoupper(
                $row["dinh_dang_file"]
            ),

        "kich_thuoc_file" =>
            intval(
                $row["kich_thuoc_file"]
            ),

        "ngay_tai_len" =>
            date(
                "d/m/Y",
                strtotime(
                    $row["ngay_tai_len"]
                )
            ),

        "luot_xem" =>
            intval($row["luot_xem"]),

        "luot_tai" =>
            intval($row["luot_tai"]),

        "diem_trung_binh" =>
            $row["diem_trung_binh"] !== null
                ? floatval(
                    $row["diem_trung_binh"]
                )
                : null,

        "so_luot_danh_gia" =>
            intval(
                $row["so_luot_danh_gia"]
            ),

        "che_do_chia_se" =>
            $row["che_do_chia_se"],

        "trang_thai_duyet" =>
            $row["trang_thai_duyet"]
    ];
}

traVeJson(
    true,
    "Lấy danh sách tài liệu thành công.",
    [
        "tai_lieu" => $danh_sach,
        "tu_khoa" => $tu_khoa,
        "loc" => $loc
    ]
);