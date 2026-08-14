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

function layDuLieuDanhGia(
    mysqli $conn,
    int $ma_tai_lieu,
    int $ma_nguoi_dung
): array {
    /*
    |--------------------------------------------------------------------------
    | Tổng quan đánh giá
    |--------------------------------------------------------------------------
    */

    $sql_tong_quan = "
        SELECT
            ROUND(AVG(so_sao), 1) AS diem_trung_binh,
            COUNT(*) AS so_luot_danh_gia
        FROM danh_gia
        WHERE ma_tai_lieu = ?
    ";

    $stmt_tong_quan =
        mysqli_prepare(
            $conn,
            $sql_tong_quan
        );

    mysqli_stmt_bind_param(
        $stmt_tong_quan,
        "i",
        $ma_tai_lieu
    );

    mysqli_stmt_execute(
        $stmt_tong_quan
    );

    $result_tong_quan =
        mysqli_stmt_get_result(
            $stmt_tong_quan
        );

    $tong_quan =
        mysqli_fetch_assoc(
            $result_tong_quan
        );

    $so_luot_danh_gia =
        intval(
            $tong_quan["so_luot_danh_gia"] ?? 0
        );

    $diem_trung_binh =
        $tong_quan["diem_trung_binh"] !== null
            ? floatval(
                $tong_quan["diem_trung_binh"]
            )
            : null;

    /*
    |--------------------------------------------------------------------------
    | Đánh giá của chính người dùng
    |--------------------------------------------------------------------------
    */

    $sql_cua_toi = "
        SELECT
            so_sao,
            noi_dung_nhan_xet,
            ngay_danh_gia
        FROM danh_gia
        WHERE ma_tai_lieu = ?
          AND ma_nguoi_dung = ?
        LIMIT 1
    ";

    $stmt_cua_toi =
        mysqli_prepare(
            $conn,
            $sql_cua_toi
        );

    mysqli_stmt_bind_param(
        $stmt_cua_toi,
        "ii",
        $ma_tai_lieu,
        $ma_nguoi_dung
    );

    mysqli_stmt_execute(
        $stmt_cua_toi
    );

    $result_cua_toi =
        mysqli_stmt_get_result(
            $stmt_cua_toi
        );

    $danh_gia_cua_toi =
        mysqli_fetch_assoc(
            $result_cua_toi
        );

    /*
    |--------------------------------------------------------------------------
    | 3 đánh giá hiển thị ở trang chi tiết
    |
    | Đánh giá của user hiện tại luôn được ưu tiên lên đầu.
    |--------------------------------------------------------------------------
    */

    $sql_danh_sach = "
        SELECT
            dg.ma_danh_gia,
            dg.ma_nguoi_dung,
            dg.so_sao,
            dg.noi_dung_nhan_xet,
            dg.ngay_danh_gia,
            nd.ho_ten
        FROM danh_gia dg
        LEFT JOIN nguoi_dung nd
            ON dg.ma_nguoi_dung =
               nd.ma_nguoi_dung
        WHERE dg.ma_tai_lieu = ?
        ORDER BY
            CASE
                WHEN dg.ma_nguoi_dung = ?
                THEN 0
                ELSE 1
            END,
            dg.ngay_danh_gia DESC
        LIMIT 3
    ";

    $stmt_danh_sach =
        mysqli_prepare(
            $conn,
            $sql_danh_sach
        );

    mysqli_stmt_bind_param(
        $stmt_danh_sach,
        "ii",
        $ma_tai_lieu,
        $ma_nguoi_dung
    );

    mysqli_stmt_execute(
        $stmt_danh_sach
    );

    $result_danh_sach =
        mysqli_stmt_get_result(
            $stmt_danh_sach
        );

    $danh_sach = [];

    while (
        $row =
            mysqli_fetch_assoc(
                $result_danh_sach
            )
    ) {
        $danh_sach[] = [
            "ma_danh_gia" =>
                intval(
                    $row["ma_danh_gia"]
                ),

            "ma_nguoi_dung" =>
                intval(
                    $row["ma_nguoi_dung"]
                ),

            "ho_ten" =>
                $row["ho_ten"]
                ?? "Người dùng",

            "so_sao" =>
                intval(
                    $row["so_sao"]
                ),

            "noi_dung_nhan_xet" =>
                $row[
                    "noi_dung_nhan_xet"
                ] ?? "",

            "ngay_danh_gia" =>
                date(
                    "d/m/Y H:i",
                    strtotime(
                        $row[
                            "ngay_danh_gia"
                        ]
                    )
                ),

            "la_cua_toi" =>
                intval(
                    $row["ma_nguoi_dung"]
                ) === $ma_nguoi_dung
        ];
    }

    return [
        "diem_trung_binh" =>
            $diem_trung_binh,

        "so_luot_danh_gia" =>
            $so_luot_danh_gia,

        "danh_gia_cua_toi" =>
            $danh_gia_cua_toi
                ? [
                    "so_sao" =>
                        intval(
                            $danh_gia_cua_toi[
                                "so_sao"
                            ]
                        ),

                    "noi_dung_nhan_xet" =>
                        $danh_gia_cua_toi[
                            "noi_dung_nhan_xet"
                        ] ?? ""
                ]
                : null,

        "danh_sach_danh_gia" =>
            $danh_sach
    ];
}


/*
|--------------------------------------------------------------------------
| Chỉ nhận POST
|--------------------------------------------------------------------------
*/

if (
    $_SERVER["REQUEST_METHOD"]
    !== "POST"
) {
    traVeJson(
        false,
        "Phương thức không hợp lệ.",
        [],
        405
    );
}

$du_lieu =
    json_decode(
        file_get_contents(
            "php://input"
        ),
        true
    );

if (!is_array($du_lieu)) {
    traVeJson(
        false,
        "Dữ liệu gửi lên không hợp lệ.",
        [],
        400
    );
}

$ma_tai_lieu =
    intval(
        $du_lieu["ma_tai_lieu"]
        ?? 0
    );

$hanh_dong =
    trim(
        $du_lieu["hanh_dong"]
        ?? ""
    );

$ma_nguoi_dung =
    intval(
        $_SESSION["ma_nguoi_dung"]
    );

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
| Kiểm tra quyền xem tài liệu
|--------------------------------------------------------------------------
*/

$sql_tai_lieu = "
    SELECT
        ma_tai_lieu,
        ma_nguoi_dung,
        trang_thai_duyet,
        che_do_chia_se
    FROM tai_lieu
    WHERE ma_tai_lieu = ?
      AND trang_thai_duyet = 'da_duyet'
      AND (
            ma_nguoi_dung = ?
            OR che_do_chia_se = 'cong_khai'
          )
    LIMIT 1
";

$stmt_tai_lieu =
    mysqli_prepare(
        $conn,
        $sql_tai_lieu
    );

mysqli_stmt_bind_param(
    $stmt_tai_lieu,
    "ii",
    $ma_tai_lieu,
    $ma_nguoi_dung
);

mysqli_stmt_execute(
    $stmt_tai_lieu
);

$result_tai_lieu =
    mysqli_stmt_get_result(
        $stmt_tai_lieu
    );

$tai_lieu =
    mysqli_fetch_assoc(
        $result_tai_lieu
    );

if (!$tai_lieu) {
    traVeJson(
        false,
        "Tài liệu không tồn tại hoặc bạn không có quyền thao tác.",
        [],
        403
    );
}


/*
|--------------------------------------------------------------------------
| LƯU / CẬP NHẬT ĐÁNH GIÁ
|--------------------------------------------------------------------------
*/

if ($hanh_dong === "luu") {
    $so_sao =
        intval(
            $du_lieu["so_sao"]
            ?? 0
        );

    $noi_dung_nhan_xet =
        trim(
            $du_lieu[
                "noi_dung_nhan_xet"
            ] ?? ""
        );

    if (
        $so_sao < 1
        || $so_sao > 5
    ) {
        traVeJson(
            false,
            "Vui lòng chọn số sao từ 1 đến 5.",
            [],
            400
        );
    }

    if (
        mb_strlen(
            $noi_dung_nhan_xet
        ) > 1000
    ) {
        traVeJson(
            false,
            "Nhận xét không được vượt quá 1000 ký tự.",
            [],
            400
        );
    }

    $sql_check = "
        SELECT ma_danh_gia
        FROM danh_gia
        WHERE ma_tai_lieu = ?
          AND ma_nguoi_dung = ?
        LIMIT 1
    ";

    $stmt_check =
        mysqli_prepare(
            $conn,
            $sql_check
        );

    mysqli_stmt_bind_param(
        $stmt_check,
        "ii",
        $ma_tai_lieu,
        $ma_nguoi_dung
    );

    mysqli_stmt_execute(
        $stmt_check
    );

    $result_check =
        mysqli_stmt_get_result(
            $stmt_check
        );

    $danh_gia_cu =
        mysqli_fetch_assoc(
            $result_check
        );

    if ($danh_gia_cu) {
        $sql_update = "
            UPDATE danh_gia
            SET
                so_sao = ?,
                noi_dung_nhan_xet = ?,
                ngay_danh_gia =
                    CURRENT_TIMESTAMP
            WHERE ma_tai_lieu = ?
              AND ma_nguoi_dung = ?
        ";

        $stmt_update =
            mysqli_prepare(
                $conn,
                $sql_update
            );

        mysqli_stmt_bind_param(
            $stmt_update,
            "isii",
            $so_sao,
            $noi_dung_nhan_xet,
            $ma_tai_lieu,
            $ma_nguoi_dung
        );

        if (
            !mysqli_stmt_execute(
                $stmt_update
            )
        ) {
            traVeJson(
                false,
                "Không thể cập nhật đánh giá.",
                [],
                500
            );
        }

        $thong_bao =
            "Đã cập nhật đánh giá của bạn.";
    } else {
        $sql_insert = "
            INSERT INTO danh_gia (
                ma_tai_lieu,
                ma_nguoi_dung,
                so_sao,
                noi_dung_nhan_xet
            )
            VALUES (?, ?, ?, ?)
        ";

        $stmt_insert =
            mysqli_prepare(
                $conn,
                $sql_insert
            );

        mysqli_stmt_bind_param(
            $stmt_insert,
            "iiis",
            $ma_tai_lieu,
            $ma_nguoi_dung,
            $so_sao,
            $noi_dung_nhan_xet
        );

        if (
            !mysqli_stmt_execute(
                $stmt_insert
            )
        ) {
            traVeJson(
                false,
                "Không thể lưu đánh giá.",
                [],
                500
            );
        }

        $thong_bao =
            "Đánh giá tài liệu thành công.";
    }

    traVeJson(
        true,
        $thong_bao,
        layDuLieuDanhGia(
            $conn,
            $ma_tai_lieu,
            $ma_nguoi_dung
        )
    );
}


/*
|--------------------------------------------------------------------------
| XÓA ĐÁNH GIÁ
|--------------------------------------------------------------------------
*/

if ($hanh_dong === "xoa") {
    $sql_delete = "
        DELETE FROM danh_gia
        WHERE ma_tai_lieu = ?
          AND ma_nguoi_dung = ?
    ";

    $stmt_delete =
        mysqli_prepare(
            $conn,
            $sql_delete
        );

    mysqli_stmt_bind_param(
        $stmt_delete,
        "ii",
        $ma_tai_lieu,
        $ma_nguoi_dung
    );

    if (
        !mysqli_stmt_execute(
            $stmt_delete
        )
    ) {
        traVeJson(
            false,
            "Không thể xóa đánh giá.",
            [],
            500
        );
    }

    traVeJson(
        true,
        "Đã xóa đánh giá của bạn.",
        layDuLieuDanhGia(
            $conn,
            $ma_tai_lieu,
            $ma_nguoi_dung
        )
    );
}

traVeJson(
    false,
    "Thao tác không hợp lệ.",
    [],
    400
);