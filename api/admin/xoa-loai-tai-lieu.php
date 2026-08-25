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

$ma_loai_tai_lieu = intval($du_lieu["ma_loai_tai_lieu"] ?? 0);

if ($ma_loai_tai_lieu <= 0) {
    traVeJson(false, "Loại tài liệu không hợp lệ.", [], 400);
}

mysqli_begin_transaction($conn);

try {
    $sql = "
        SELECT ma_loai_tai_lieu, ten_loai_tai_lieu
        FROM loai_tai_lieu
        WHERE ma_loai_tai_lieu = ?
        LIMIT 1
        FOR UPDATE
    ";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $ma_loai_tai_lieu);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $loai = mysqli_fetch_assoc($result);

    if (!$loai) {
        throw new Exception("Không tìm thấy loại tài liệu.");
    }

    /*
     * Lưu ý: khóa ngoại tai_lieu.ma_loai_tai_lieu có ON DELETE SET NULL,
     * nên các tài liệu thuộc loại này sẽ không bị xóa,
     * chỉ bị gỡ liên kết (ma_loai_tai_lieu sẽ chuyển thành NULL).
     */
    $sql_xoa = "DELETE FROM loai_tai_lieu WHERE ma_loai_tai_lieu = ?";

    $stmt_xoa = mysqli_prepare($conn, $sql_xoa);
    mysqli_stmt_bind_param($stmt_xoa, "i", $ma_loai_tai_lieu);
    mysqli_stmt_execute($stmt_xoa);

    if (mysqli_stmt_affected_rows($stmt_xoa) !== 1) {
        throw new Exception("Không thể xóa loại tài liệu.");
    }

    mysqli_commit($conn);

    traVeJson(
        true,
        "Đã xóa loại tài liệu “" . $loai["ten_loai_tai_lieu"] . "”.",
        ["ma_loai_tai_lieu" => $ma_loai_tai_lieu]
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