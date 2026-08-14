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

$ma_hoc_phan =
    intval($_GET["id"] ?? 0);

$tu_khoa =
    trim($_GET["q"] ?? "");

$trang_hien_tai =
    intval($_GET["page"] ?? 1);

if ($ma_hoc_phan <= 0) {
    traVeJson(
        false,
        "Mã học phần không hợp lệ.",
        [],
        400
    );
}

if ($trang_hien_tai < 1) {
    $trang_hien_tai = 1;
}

$so_tai_lieu_moi_trang = 24;

$vi_tri_bat_dau =
    ($trang_hien_tai - 1)
    * $so_tai_lieu_moi_trang;

/*
|--------------------------------------------------------------------------
| Kiểm tra học phần
|--------------------------------------------------------------------------
*/

$sql_hoc_phan = "
    SELECT ma_hoc_phan
    FROM hoc_phan
    WHERE ma_hoc_phan = ?
    LIMIT 1
";

$stmt_hoc_phan =
    mysqli_prepare(
        $conn,
        $sql_hoc_phan
    );

mysqli_stmt_bind_param(
    $stmt_hoc_phan,
    "i",
    $ma_hoc_phan
);

mysqli_stmt_execute(
    $stmt_hoc_phan
);

$result_hoc_phan =
    mysqli_stmt_get_result(
        $stmt_hoc_phan
    );

if (
    !mysqli_fetch_assoc(
        $result_hoc_phan
    )
) {
    traVeJson(
        false,
        "Học phần không tồn tại.",
        [],
        404
    );
}

/*
|--------------------------------------------------------------------------
| Điều kiện tìm kiếm
|--------------------------------------------------------------------------
*/

$co_tu_khoa =
    $tu_khoa !== "";

$search =
    "%" . $tu_khoa . "%";

/*
|--------------------------------------------------------------------------
| Đếm tài liệu
|--------------------------------------------------------------------------
*/

$sql_dem = "
    SELECT COUNT(DISTINCT tl.ma_tai_lieu)
        AS tong_tai_lieu

    FROM tai_lieu tl

    LEFT JOIN nguoi_dung nd
        ON tl.ma_nguoi_dung =
           nd.ma_nguoi_dung

    LEFT JOIN loai_tai_lieu ltl
        ON tl.ma_loai_tai_lieu =
           ltl.ma_loai_tai_lieu

    WHERE tl.ma_hoc_phan = ?
      AND tl.che_do_chia_se =
          'cong_khai'
      AND tl.trang_thai_duyet =
          'da_duyet'
";

if ($co_tu_khoa) {
    $sql_dem .= "
        AND (
            tl.ten_tai_lieu LIKE ?
            OR tl.mo_ta LIKE ?
            OR ltl.ten_loai_tai_lieu LIKE ?
            OR nd.ho_ten LIKE ?
            OR tl.dinh_dang_file LIKE ?
        )
    ";
}

$stmt_dem =
    mysqli_prepare(
        $conn,
        $sql_dem
    );

if ($co_tu_khoa) {
    mysqli_stmt_bind_param(
        $stmt_dem,
        "isssss",
        $ma_hoc_phan,
        $search,
        $search,
        $search,
        $search,
        $search
    );
} else {
    mysqli_stmt_bind_param(
        $stmt_dem,
        "i",
        $ma_hoc_phan
    );
}

mysqli_stmt_execute($stmt_dem);

$result_dem =
    mysqli_stmt_get_result(
        $stmt_dem
    );

$row_dem =
    mysqli_fetch_assoc(
        $result_dem
    );

$tong_tai_lieu =
    intval(
        $row_dem["tong_tai_lieu"]
        ?? 0
    );

$tong_so_trang =
    max(
        1,
        (int) ceil(
            $tong_tai_lieu
            / $so_tai_lieu_moi_trang
        )
    );

/*
 * Nếu người dùng đang ở trang lớn hơn
 * số trang sau khi tìm kiếm,
 * đưa về trang cuối hợp lệ.
 */
if (
    $trang_hien_tai >
    $tong_so_trang
) {
    $trang_hien_tai =
        $tong_so_trang;

    $vi_tri_bat_dau =
        ($trang_hien_tai - 1)
        * $so_tai_lieu_moi_trang;
}

/*
|--------------------------------------------------------------------------
| Lấy danh sách tài liệu
|--------------------------------------------------------------------------
*/

$sql_tai_lieu = "
    SELECT
        tl.ma_tai_lieu,
        tl.ten_tai_lieu,
        tl.mo_ta,
        tl.dinh_dang_file,
        tl.kich_thuoc_file,
        tl.ngay_tai_len,

        nd.ho_ten,

        ltl.ten_loai_tai_lieu,

        ROUND(
            AVG(dg.so_sao),
            1
        ) AS diem_trung_binh,

        COUNT(
            DISTINCT dg.ma_danh_gia
        ) AS so_luot_danh_gia

    FROM tai_lieu tl

    LEFT JOIN nguoi_dung nd
        ON tl.ma_nguoi_dung =
           nd.ma_nguoi_dung

    LEFT JOIN loai_tai_lieu ltl
        ON tl.ma_loai_tai_lieu =
           ltl.ma_loai_tai_lieu

    LEFT JOIN danh_gia dg
        ON tl.ma_tai_lieu =
           dg.ma_tai_lieu

    WHERE tl.ma_hoc_phan = ?
      AND tl.che_do_chia_se =
          'cong_khai'
      AND tl.trang_thai_duyet =
          'da_duyet'
";

if ($co_tu_khoa) {
    $sql_tai_lieu .= "
        AND (
            tl.ten_tai_lieu LIKE ?
            OR tl.mo_ta LIKE ?
            OR ltl.ten_loai_tai_lieu LIKE ?
            OR nd.ho_ten LIKE ?
            OR tl.dinh_dang_file LIKE ?
        )
    ";
}

$sql_tai_lieu .= "
    GROUP BY tl.ma_tai_lieu

    ORDER BY
        tl.ngay_tai_len DESC

    LIMIT ?
    OFFSET ?
";

$stmt_tai_lieu =
    mysqli_prepare(
        $conn,
        $sql_tai_lieu
    );

if ($co_tu_khoa) {
    mysqli_stmt_bind_param(
        $stmt_tai_lieu,
        "isssssii",
        $ma_hoc_phan,
        $search,
        $search,
        $search,
        $search,
        $search,
        $so_tai_lieu_moi_trang,
        $vi_tri_bat_dau
    );
} else {
    mysqli_stmt_bind_param(
        $stmt_tai_lieu,
        "iii",
        $ma_hoc_phan,
        $so_tai_lieu_moi_trang,
        $vi_tri_bat_dau
    );
}

mysqli_stmt_execute(
    $stmt_tai_lieu
);

$result_tai_lieu =
    mysqli_stmt_get_result(
        $stmt_tai_lieu
    );

$danh_sach = [];

while (
    $row =
    mysqli_fetch_assoc(
        $result_tai_lieu
    )
) {
    $danh_sach[] = [
        "ma_tai_lieu" =>
            intval(
                $row["ma_tai_lieu"]
            ),

        "ten_tai_lieu" =>
            $row["ten_tai_lieu"],

        "ten_loai_tai_lieu" =>
            $row["ten_loai_tai_lieu"],

        "dinh_dang_file" =>
            strtoupper(
                $row[
                    "dinh_dang_file"
                ]
            ),

        "kich_thuoc_file" =>
            intval(
                $row[
                    "kich_thuoc_file"
                ]
            ),

        "ho_ten" =>
            $row["ho_ten"],

        "ngay_tai_len" =>
            date(
                "d/m/Y",
                strtotime(
                    $row[
                        "ngay_tai_len"
                    ]
                )
            ),

        "diem_trung_binh" =>
            $row[
                "diem_trung_binh"
            ] !== null
                ? floatval(
                    $row[
                        "diem_trung_binh"
                    ]
                )
                : null,

        "so_luot_danh_gia" =>
            intval(
                $row[
                    "so_luot_danh_gia"
                ]
            )
    ];
}

traVeJson(
    true,
    "Lấy danh sách học liệu thành công.",
    [
        "tai_lieu" =>
            $danh_sach,

        "phan_trang" => [
            "trang_hien_tai" =>
                $trang_hien_tai,

            "tong_so_trang" =>
                $tong_so_trang,

            "tong_tai_lieu" =>
                $tong_tai_lieu
        ],

        "tu_khoa" =>
            $tu_khoa
    ]
);