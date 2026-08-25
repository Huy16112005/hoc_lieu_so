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
$ten_loai_tai_lieu = trim($du_lieu["ten_loai_tai_lieu"] ?? "");
$mo_ta = trim($du_lieu["mo_ta"] ?? "");

if ($ten_loai_tai_lieu === "") {
    traVeJson(
        false,
        "Tên loại tài liệu không được để trống.",
        [],
        400
    );
}

if (mb_strlen($ten_loai_tai_lieu) > 150) {
    traVeJson(
        false,
        "Tên loại tài liệu không được vượt quá 150 ký tự.",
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

$mo_ta_gia_tri = $mo_ta === "" ? null : $mo_ta;

try {
    // Kiểm tra trùng tên (không phân biệt hoa/thường), loại trừ chính nó khi sửa
    $sql_trung = "
        SELECT ma_loai_tai_lieu
        FROM loai_tai_lieu
        WHERE LOWER(ten_loai_tai_lieu) = LOWER(?)
          AND ma_loai_tai_lieu != ?
        LIMIT 1
    ";

    $stmt_trung = mysqli_prepare($conn, $sql_trung);

    mysqli_stmt_bind_param(
        $stmt_trung,
        "si",
        $ten_loai_tai_lieu,
        $ma_loai_tai_lieu
    );

    mysqli_stmt_execute($stmt_trung);

    $result_trung = mysqli_stmt_get_result($stmt_trung);

    if (mysqli_fetch_assoc($result_trung)) {
        throw new Exception(
            "Đã tồn tại loại tài liệu với tên này."
        );
    }

    if ($ma_loai_tai_lieu > 0) {
        // ---- Chế độ CHỈNH SỬA ----
        $sql = "
            SELECT ma_loai_tai_lieu
            FROM loai_tai_lieu
            WHERE ma_loai_tai_lieu = ?
            LIMIT 1
        ";

        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "i", $ma_loai_tai_lieu);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);

        if (!mysqli_fetch_assoc($result)) {
            throw new Exception("Không tìm thấy loại tài liệu.");
        }

        $sql_cap_nhat = "
            UPDATE loai_tai_lieu
            SET
                ten_loai_tai_lieu = ?,
                mo_ta = ?
            WHERE ma_loai_tai_lieu = ?
        ";

        $stmt_cap_nhat = mysqli_prepare($conn, $sql_cap_nhat);

        mysqli_stmt_bind_param(
            $stmt_cap_nhat,
            "ssi",
            $ten_loai_tai_lieu,
            $mo_ta_gia_tri,
            $ma_loai_tai_lieu
        );

        mysqli_stmt_execute($stmt_cap_nhat);

        traVeJson(
            true,
            "Đã cập nhật loại tài liệu thành công.",
            [
                "ma_loai_tai_lieu" => $ma_loai_tai_lieu,
                "ten_loai_tai_lieu" => $ten_loai_tai_lieu,
                "mo_ta" => $mo_ta
            ]
        );
    } else {
        // ---- Chế độ THÊM MỚI ----
        $sql_them = "
            INSERT INTO loai_tai_lieu (
                ten_loai_tai_lieu,
                mo_ta
            )
            VALUES (?, ?)
        ";

        $stmt_them = mysqli_prepare($conn, $sql_them);

        mysqli_stmt_bind_param(
            $stmt_them,
            "ss",
            $ten_loai_tai_lieu,
            $mo_ta_gia_tri
        );

        mysqli_stmt_execute($stmt_them);

        $ma_loai_moi = mysqli_insert_id($conn);

        traVeJson(
            true,
            "Đã thêm loại tài liệu mới thành công.",
            [
                "ma_loai_tai_lieu" => $ma_loai_moi,
                "ten_loai_tai_lieu" => $ten_loai_tai_lieu,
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