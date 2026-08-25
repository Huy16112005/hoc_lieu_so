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

$ma_danh_gia = intval($du_lieu["ma_danh_gia"] ?? 0);

if ($ma_danh_gia <= 0) {
    traVeJson(false, "Đánh giá không hợp lệ.", [], 400);
}

mysqli_begin_transaction($conn);

try {
    $sql = "
        SELECT ma_danh_gia
        FROM danh_gia
        WHERE ma_danh_gia = ?
        LIMIT 1
        FOR UPDATE
    ";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $ma_danh_gia);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    if (!mysqli_fetch_assoc($result)) {
        throw new Exception("Không tìm thấy đánh giá.");
    }

    $sql_xoa = "DELETE FROM danh_gia WHERE ma_danh_gia = ?";

    $stmt_xoa = mysqli_prepare($conn, $sql_xoa);
    mysqli_stmt_bind_param($stmt_xoa, "i", $ma_danh_gia);
    mysqli_stmt_execute($stmt_xoa);

    if (mysqli_stmt_affected_rows($stmt_xoa) !== 1) {
        throw new Exception("Không thể xóa đánh giá.");
    }

    mysqli_commit($conn);

    traVeJson(
        true,
        "Đã xóa đánh giá thành công.",
        ["ma_danh_gia" => $ma_danh_gia]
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