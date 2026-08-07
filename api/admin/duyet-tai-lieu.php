<?php

header("Content-Type: application/json; charset=UTF-8");

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/../../config/database.php";

function traVeJson(
    bool $thanh_cong,
    string $thong_bao,
    array $du_lieu = [],
    int $http_code = 200
): void {
    http_response_code($http_code);

    echo json_encode([
        "thanh_cong" => $thanh_cong,
        "thong_bao" => $thong_bao,
        "du_lieu" => $du_lieu
    ], JSON_UNESCAPED_UNICODE);

    exit();
}

if (!isset($_SESSION["ma_nguoi_dung"])) {
    traVeJson(
        false,
        "Phiên đăng nhập đã hết hạn.",
        [],
        401
    );
}

if (($_SESSION["vai_tro"] ?? "") !== "quan_tri_vien") {
    traVeJson(
        false,
        "Bạn không có quyền thực hiện thao tác này.",
        [],
        403
    );
}

$du_lieu = json_decode(
    file_get_contents("php://input"),
    true
);

if (!is_array($du_lieu)) {
    traVeJson(false, "Dữ liệu gửi lên không hợp lệ.", [], 400);
}

$ma_tai_lieu = intval($du_lieu["ma_tai_lieu"] ?? 0);

if ($ma_tai_lieu <= 0) {
    traVeJson(false, "Mã tài liệu không hợp lệ.", [], 400);
}

mysqli_begin_transaction($conn);

try {
    $sql_tai_lieu = "
        SELECT
            ma_tai_lieu,
            ma_nguoi_dung,
            ten_tai_lieu,
            trang_thai_duyet
        FROM tai_lieu
        WHERE ma_tai_lieu = ?
        LIMIT 1
        FOR UPDATE
    ";

    $stmt_tai_lieu = mysqli_prepare($conn, $sql_tai_lieu);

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
        throw new Exception("Không tìm thấy tài liệu.");
    }

    if ($tai_lieu["trang_thai_duyet"] !== "cho_duyet") {
        throw new Exception(
            "Tài liệu này không còn ở trạng thái chờ duyệt."
        );
    }

    $sql_duyet = "
        UPDATE tai_lieu
        SET
            trang_thai_duyet = 'da_duyet',
            ly_do_tu_choi = NULL
        WHERE ma_tai_lieu = ?
          AND trang_thai_duyet = 'cho_duyet'
    ";

    $stmt_duyet = mysqli_prepare($conn, $sql_duyet);

    mysqli_stmt_bind_param(
        $stmt_duyet,
        "i",
        $ma_tai_lieu
    );

    mysqli_stmt_execute($stmt_duyet);

    if (mysqli_stmt_affected_rows($stmt_duyet) !== 1) {
        throw new Exception("Không thể duyệt tài liệu.");
    }

    $tieu_de = "Tài liệu đã được duyệt";

    $noi_dung =
        'Tài liệu “'
        . $tai_lieu["ten_tai_lieu"]
        . '” đã được quản trị viên phê duyệt.';

    $loai_thong_bao = "tai_lieu_duoc_duyet";

    $sql_thong_bao = "
        INSERT INTO thong_bao (
            ma_nguoi_dung,
            ma_tai_lieu,
            loai_thong_bao,
            tieu_de,
            noi_dung
        )
        VALUES (?, ?, ?, ?, ?)
    ";

    $stmt_thong_bao =
        mysqli_prepare($conn, $sql_thong_bao);

    mysqli_stmt_bind_param(
        $stmt_thong_bao,
        "iisss",
        $tai_lieu["ma_nguoi_dung"],
        $ma_tai_lieu,
        $loai_thong_bao,
        $tieu_de,
        $noi_dung
    );

    mysqli_stmt_execute($stmt_thong_bao);

    mysqli_commit($conn);

    traVeJson(
        true,
        "Đã duyệt tài liệu thành công.",
        [
            "ma_tai_lieu" => $ma_tai_lieu,
            "trang_thai_duyet" => "da_duyet",
            "nhan_trang_thai" => "Đã duyệt"
        ]
    );
} catch (Throwable $error) {
    mysqli_rollback($conn);

    traVeJson(
        false,
        $error->getMessage(),
        [],
        400
    );
}