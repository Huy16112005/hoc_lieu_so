<?php

header("Content-Type: application/json; charset=UTF-8");

require_once __DIR__ . "/../includes/auth.php";
require_once __DIR__ . "/../config/database.php";

function traVeJson($thanh_cong, $thong_bao, $du_lieu = [], $http_code = 200)
{
    http_response_code($http_code);

    echo json_encode([
        "thanh_cong" => $thanh_cong,
        "thong_bao" => $thong_bao,
        "du_lieu" => $du_lieu
    ], JSON_UNESCAPED_UNICODE);

    exit();
}

function layThongKeThaoLuan($conn, $ma_tai_lieu)
{
    $sql = "
        SELECT
            COUNT(*) AS tong_so_noi_dung,
            SUM(
                CASE
                    WHEN ma_binh_luan_cha IS NULL THEN 1
                    ELSE 0
                END
            ) AS tong_so_binh_luan_goc
        FROM binh_luan
        WHERE ma_tai_lieu = ?
    ";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $ma_tai_lieu);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($result);

    return [
        "tong_so_noi_dung" => intval($row["tong_so_noi_dung"] ?? 0),
        "tong_so_binh_luan_goc" => intval($row["tong_so_binh_luan_goc"] ?? 0)
    ];
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    traVeJson(false, "Phương thức không hợp lệ.", [], 405);
}

$du_lieu = json_decode(file_get_contents("php://input"), true);

if (!is_array($du_lieu)) {
    traVeJson(false, "Dữ liệu gửi lên không hợp lệ.", [], 400);
}

$ma_tai_lieu = intval($du_lieu["ma_tai_lieu"] ?? 0);
$ma_nguoi_dung = intval($_SESSION["ma_nguoi_dung"]);
$hanh_dong = trim($du_lieu["hanh_dong"] ?? "");

if ($ma_tai_lieu <= 0) {
    traVeJson(false, "Mã tài liệu không hợp lệ.", [], 400);
}

/*
|--------------------------------------------------------------------------
| Kiểm tra quyền truy cập tài liệu
|--------------------------------------------------------------------------
*/

$sql_tai_lieu = "
    SELECT ma_tai_lieu
    FROM tai_lieu
    WHERE ma_tai_lieu = ?
      AND trang_thai_duyet = 'da_duyet'
      AND (
            che_do_chia_se = 'cong_khai'
            OR ma_nguoi_dung = ?
          )
    LIMIT 1
";

$stmt_tai_lieu = mysqli_prepare($conn, $sql_tai_lieu);
mysqli_stmt_bind_param(
    $stmt_tai_lieu,
    "ii",
    $ma_tai_lieu,
    $ma_nguoi_dung
);

mysqli_stmt_execute($stmt_tai_lieu);

$result_tai_lieu = mysqli_stmt_get_result($stmt_tai_lieu);
$tai_lieu = mysqli_fetch_assoc($result_tai_lieu);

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
| Đăng bình luận / phản hồi
|--------------------------------------------------------------------------
*/

if ($hanh_dong === "dang") {

    $noi_dung = trim($du_lieu["noi_dung"] ?? "");
    $ma_binh_luan_cha = intval($du_lieu["ma_binh_luan_cha"] ?? 0);

    if ($noi_dung === "") {
        traVeJson(
            false,
            "Vui lòng nhập nội dung thảo luận.",
            [],
            400
        );
    }

    if (mb_strlen($noi_dung) > 2000) {
        traVeJson(
            false,
            "Nội dung thảo luận không được vượt quá 2000 ký tự.",
            [],
            400
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Nếu là phản hồi → kiểm tra bình luận cha
    |--------------------------------------------------------------------------
    */

    if ($ma_binh_luan_cha > 0) {

        $sql_kiem_tra_cha = "
            SELECT ma_binh_luan
            FROM binh_luan
            WHERE ma_binh_luan = ?
              AND ma_tai_lieu = ?
            LIMIT 1
        ";

        $stmt_kiem_tra_cha = mysqli_prepare($conn, $sql_kiem_tra_cha);

        mysqli_stmt_bind_param(
            $stmt_kiem_tra_cha,
            "ii",
            $ma_binh_luan_cha,
            $ma_tai_lieu
        );

        mysqli_stmt_execute($stmt_kiem_tra_cha);

        $result_kiem_tra_cha = mysqli_stmt_get_result($stmt_kiem_tra_cha);

        if (!mysqli_fetch_assoc($result_kiem_tra_cha)) {
            traVeJson(
                false,
                "Bình luận cần trả lời không tồn tại.",
                [],
                404
            );
        }

        $sql_them = "
            INSERT INTO binh_luan (
                ma_tai_lieu,
                ma_binh_luan_cha,
                ma_nguoi_dung,
                noi_dung
            )
            VALUES (?, ?, ?, ?)
        ";

        $stmt_them = mysqli_prepare($conn, $sql_them);

        mysqli_stmt_bind_param(
            $stmt_them,
            "iiis",
            $ma_tai_lieu,
            $ma_binh_luan_cha,
            $ma_nguoi_dung,
            $noi_dung
        );

    } else {

        $sql_them = "
            INSERT INTO binh_luan (
                ma_tai_lieu,
                ma_binh_luan_cha,
                ma_nguoi_dung,
                noi_dung
            )
            VALUES (?, NULL, ?, ?)
        ";

        $stmt_them = mysqli_prepare($conn, $sql_them);

        mysqli_stmt_bind_param(
            $stmt_them,
            "iis",
            $ma_tai_lieu,
            $ma_nguoi_dung,
            $noi_dung
        );
    }

    if (!mysqli_stmt_execute($stmt_them)) {
        traVeJson(
            false,
            "Không thể đăng nội dung thảo luận.",
            [],
            500
        );
    }

    $ma_binh_luan_moi = mysqli_insert_id($conn);

    $thong_ke = layThongKeThaoLuan($conn, $ma_tai_lieu);

    traVeJson(
        true,
        $ma_binh_luan_cha > 0
            ? "Đã gửi phản hồi."
            : "Đã đăng nội dung thảo luận.",
        array_merge(
            $thong_ke,
            [
                "ma_binh_luan_moi" => $ma_binh_luan_moi,
                "ma_binh_luan_cha" => $ma_binh_luan_cha,
                "la_phan_hoi" => $ma_binh_luan_cha > 0
            ]
        )
    );
}

/*
|--------------------------------------------------------------------------
| Xóa bình luận / phản hồi
|--------------------------------------------------------------------------
*/

if ($hanh_dong === "xoa") {

    $ma_binh_luan = intval($du_lieu["ma_binh_luan"] ?? 0);

    if ($ma_binh_luan <= 0) {
        traVeJson(
            false,
            "Mã bình luận không hợp lệ.",
            [],
            400
        );
    }

    $sql_xoa = "
        DELETE FROM binh_luan
        WHERE ma_binh_luan = ?
          AND ma_tai_lieu = ?
          AND ma_nguoi_dung = ?
    ";

    $stmt_xoa = mysqli_prepare($conn, $sql_xoa);

    mysqli_stmt_bind_param(
        $stmt_xoa,
        "iii",
        $ma_binh_luan,
        $ma_tai_lieu,
        $ma_nguoi_dung
    );

    if (!mysqli_stmt_execute($stmt_xoa)) {
        traVeJson(
            false,
            "Không thể xóa nội dung thảo luận.",
            [],
            500
        );
    }

    if (mysqli_stmt_affected_rows($stmt_xoa) <= 0) {
        traVeJson(
            false,
            "Bạn không có quyền xóa nội dung thảo luận này.",
            [],
            403
        );
    }

    $thong_ke = layThongKeThaoLuan($conn, $ma_tai_lieu);

    traVeJson(
        true,
        "Đã xóa nội dung thảo luận.",
        $thong_ke
    );
}

traVeJson(
    false,
    "Thao tác không hợp lệ.",
    [],
    400
);