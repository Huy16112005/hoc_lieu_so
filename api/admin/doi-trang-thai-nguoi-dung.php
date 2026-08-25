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

$ma_nguoi_dung = intval($du_lieu["ma_nguoi_dung"] ?? 0);
$trang_thai_moi = $du_lieu["trang_thai_moi"] ?? "";

$cac_trang_thai_hop_le = ["hoat_dong", "bi_khoa"];

if ($ma_nguoi_dung <= 0) {
    traVeJson(false, "Người dùng không hợp lệ.", [], 400);
}

if (!in_array($trang_thai_moi, $cac_trang_thai_hop_le, true)) {
    traVeJson(false, "Trạng thái không hợp lệ.", [], 400);
}

// Không cho phép admin tự khóa chính mình
if ($ma_nguoi_dung === intval($_SESSION["ma_nguoi_dung"])) {
    traVeJson(
        false,
        "Bạn không thể tự khóa tài khoản của chính mình.",
        [],
        400
    );
}

mysqli_begin_transaction($conn);

try {
    $sql_nguoi_dung = "
        SELECT ma_nguoi_dung, ho_ten, trang_thai
        FROM nguoi_dung
        WHERE ma_nguoi_dung = ?
        LIMIT 1
        FOR UPDATE
    ";

    $stmt_nguoi_dung = mysqli_prepare($conn, $sql_nguoi_dung);

    mysqli_stmt_bind_param(
        $stmt_nguoi_dung,
        "i",
        $ma_nguoi_dung
    );

    mysqli_stmt_execute($stmt_nguoi_dung);

    $result_nguoi_dung = mysqli_stmt_get_result($stmt_nguoi_dung);

    $nguoi_dung = mysqli_fetch_assoc($result_nguoi_dung);

    if (!$nguoi_dung) {
        throw new Exception("Không tìm thấy người dùng.");
    }

    if ($nguoi_dung["trang_thai"] === $trang_thai_moi) {
        throw new Exception(
            "Tài khoản đã ở trạng thái này rồi."
        );
    }

    $sql_cap_nhat = "
        UPDATE nguoi_dung
        SET trang_thai = ?
        WHERE ma_nguoi_dung = ?
    ";

    $stmt_cap_nhat = mysqli_prepare($conn, $sql_cap_nhat);

    mysqli_stmt_bind_param(
        $stmt_cap_nhat,
        "si",
        $trang_thai_moi,
        $ma_nguoi_dung
    );

    mysqli_stmt_execute($stmt_cap_nhat);

    if (mysqli_stmt_affected_rows($stmt_cap_nhat) !== 1) {
        throw new Exception("Không thể cập nhật trạng thái tài khoản.");
    }

    mysqli_commit($conn);

    $nhan_trang_thai = $trang_thai_moi === "hoat_dong"
        ? "Hoạt động"
        : "Bị khóa";

    $thong_bao = $trang_thai_moi === "bi_khoa"
        ? "Đã khóa tài khoản “" . $nguoi_dung["ho_ten"] . "”."
        : "Đã mở khóa tài khoản “" . $nguoi_dung["ho_ten"] . "”.";

    traVeJson(
        true,
        $thong_bao,
        [
            "ma_nguoi_dung" => $ma_nguoi_dung,
            "trang_thai" => $trang_thai_moi,
            "nhan_trang_thai" => $nhan_trang_thai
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