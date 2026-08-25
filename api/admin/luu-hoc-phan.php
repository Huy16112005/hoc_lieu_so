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
$ma_hoc_phan_truong = trim($du_lieu["ma_hoc_phan_truong"] ?? "");
$ten_hoc_phan = trim($du_lieu["ten_hoc_phan"] ?? "");
$mo_ta = trim($du_lieu["mo_ta"] ?? "");

if ($ten_hoc_phan === "") {
    traVeJson(false, "Tên học phần không được để trống.", [], 400);
}

if (mb_strlen($ten_hoc_phan) > 200) {
    traVeJson(
        false,
        "Tên học phần không được vượt quá 200 ký tự.",
        [],
        400
    );
}

if (mb_strlen($ma_hoc_phan_truong) > 30) {
    traVeJson(
        false,
        "Mã học phần không được vượt quá 30 ký tự.",
        [],
        400
    );
}

if (mb_strlen($mo_ta) > 255) {
    traVeJson(
        false,
        "Mô tả không được vượt quá 255 ký tự.",
        [],
        400
    );
}

$ma_hoc_phan_truong_gia_tri = $ma_hoc_phan_truong === ""
    ? null
    : $ma_hoc_phan_truong;

$mo_ta_gia_tri = $mo_ta === "" ? null : $mo_ta;

try {
    if ($ma_hoc_phan > 0) {
        // ---- Chế độ CHỈNH SỬA ----
        $sql = "
            SELECT ma_hoc_phan
            FROM hoc_phan
            WHERE ma_hoc_phan = ?
            LIMIT 1
        ";

        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "i", $ma_hoc_phan);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);

        if (!mysqli_fetch_assoc($result)) {
            throw new Exception("Không tìm thấy học phần.");
        }

        $sql_cap_nhat = "
            UPDATE hoc_phan
            SET
                ma_hoc_phan_truong = ?,
                ten_hoc_phan = ?,
                mo_ta = ?
            WHERE ma_hoc_phan = ?
        ";

        $stmt_cap_nhat = mysqli_prepare($conn, $sql_cap_nhat);

        mysqli_stmt_bind_param(
            $stmt_cap_nhat,
            "sssi",
            $ma_hoc_phan_truong_gia_tri,
            $ten_hoc_phan,
            $mo_ta_gia_tri,
            $ma_hoc_phan
        );

        mysqli_stmt_execute($stmt_cap_nhat);

        traVeJson(
            true,
            "Đã cập nhật học phần thành công.",
            [
                "ma_hoc_phan" => $ma_hoc_phan,
                "ma_hoc_phan_truong" => $ma_hoc_phan_truong,
                "ten_hoc_phan" => $ten_hoc_phan,
                "mo_ta" => $mo_ta
            ]
        );
    } else {
        // ---- Chế độ THÊM MỚI ----
        $sql_them = "
            INSERT INTO hoc_phan (
                ma_hoc_phan_truong,
                ten_hoc_phan,
                mo_ta
            )
            VALUES (?, ?, ?)
        ";

        $stmt_them = mysqli_prepare($conn, $sql_them);

        mysqli_stmt_bind_param(
            $stmt_them,
            "sss",
            $ma_hoc_phan_truong_gia_tri,
            $ten_hoc_phan,
            $mo_ta_gia_tri
        );

        mysqli_stmt_execute($stmt_them);

        $ma_hoc_phan_moi = mysqli_insert_id($conn);

        traVeJson(
            true,
            "Đã thêm học phần mới thành công.",
            [
                "ma_hoc_phan" => $ma_hoc_phan_moi,
                "ma_hoc_phan_truong" => $ma_hoc_phan_truong,
                "ten_hoc_phan" => $ten_hoc_phan,
                "mo_ta" => $mo_ta
            ]
        );
    }
} catch (Throwable $error) {
    traVeJson(
        false,
        $error->getMessage(),
        [],
        400
    );
}