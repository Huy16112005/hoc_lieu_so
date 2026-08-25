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

$ma_hoc_phan = intval($du_lieu["ma_hoc_phan"] ?? 0);

if ($ma_hoc_phan <= 0) {
    traVeJson(false, "Học phần không hợp lệ.", [], 400);
}

mysqli_begin_transaction($conn);

try {
    $sql = "
        SELECT ma_hoc_phan, ten_hoc_phan
        FROM hoc_phan
        WHERE ma_hoc_phan = ?
        LIMIT 1
        FOR UPDATE
    ";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $ma_hoc_phan);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $hoc_phan = mysqli_fetch_assoc($result);

    if (!$hoc_phan) {
        throw new Exception("Không tìm thấy học phần.");
    }

    /*
     * Lưu ý: khóa ngoại tai_lieu.ma_hoc_phan có ON DELETE SET NULL,
     * nên các tài liệu thuộc học phần này sẽ không bị xóa,
     * chỉ bị gỡ liên kết (ma_hoc_phan sẽ chuyển thành NULL).
     */
    $sql_xoa = "DELETE FROM hoc_phan WHERE ma_hoc_phan = ?";

    $stmt_xoa = mysqli_prepare($conn, $sql_xoa);
    mysqli_stmt_bind_param($stmt_xoa, "i", $ma_hoc_phan);
    mysqli_stmt_execute($stmt_xoa);

    if (mysqli_stmt_affected_rows($stmt_xoa) !== 1) {
        throw new Exception("Không thể xóa học phần.");
    }

    mysqli_commit($conn);

    traVeJson(
        true,
        "Đã xóa học phần “" . $hoc_phan["ten_hoc_phan"] . "”.",
        ["ma_hoc_phan" => $ma_hoc_phan]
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