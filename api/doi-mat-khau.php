<?php

header("Content-Type: application/json; charset=UTF-8");

require_once __DIR__ . "/../includes/auth.php";
require_once __DIR__ . "/../config/database.php";

function traVeJson($thanh_cong, $thong_bao, $http_code = 200)
{
    http_response_code($http_code);

    echo json_encode([
        "thanh_cong" => $thanh_cong,
        "thong_bao" => $thong_bao
    ], JSON_UNESCAPED_UNICODE);

    exit();
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    traVeJson(false, "Phương thức không hợp lệ.", 405);
}

$du_lieu = json_decode(file_get_contents("php://input"), true);

if (!is_array($du_lieu)) {
    traVeJson(false, "Dữ liệu gửi lên không hợp lệ.", 400);
}

$ma_nguoi_dung = intval($_SESSION["ma_nguoi_dung"]);

$mat_khau_hien_tai = $du_lieu["mat_khau_hien_tai"] ?? "";
$mat_khau_moi = $du_lieu["mat_khau_moi"] ?? "";
$xac_nhan_mat_khau = $du_lieu["xac_nhan_mat_khau"] ?? "";

if (
    $mat_khau_hien_tai === "" ||
    $mat_khau_moi === "" ||
    $xac_nhan_mat_khau === ""
) {
    traVeJson(false, "Vui lòng nhập đầy đủ thông tin.", 400);
}

if (strlen($mat_khau_hien_tai) < 6) {
    traVeJson(false, "Mật khẩu hiện tại phải có ít nhất 6 ký tự.", 400);
}

if (strlen($mat_khau_moi) < 6) {
    traVeJson(false, "Mật khẩu mới phải có ít nhất 6 ký tự.", 400);
}

if (strlen($xac_nhan_mat_khau) < 6) {
    traVeJson(false, "Xác nhận mật khẩu mới phải có ít nhất 6 ký tự.", 400);
}

if ($mat_khau_moi !== $xac_nhan_mat_khau) {
    traVeJson(false, "Xác nhận mật khẩu mới không khớp.", 400);
}

$sql = "
    SELECT mat_khau
    FROM nguoi_dung
    WHERE ma_nguoi_dung = ?
    LIMIT 1
";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $ma_nguoi_dung);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$tai_khoan = mysqli_fetch_assoc($result);

if (
    !$tai_khoan ||
    !password_verify(
        $mat_khau_hien_tai,
        $tai_khoan["mat_khau"]
    )
) {
    traVeJson(false, "Mật khẩu hiện tại không đúng.", 400);
}

if (
    password_verify(
        $mat_khau_moi,
        $tai_khoan["mat_khau"]
    )
) {
    traVeJson(
        false,
        "Mật khẩu mới không được trùng với mật khẩu hiện tại.",
        400
    );
}

$mat_khau_hash = password_hash(
    $mat_khau_moi,
    PASSWORD_DEFAULT
);

$sql_update = "
    UPDATE nguoi_dung
    SET mat_khau = ?
    WHERE ma_nguoi_dung = ?
";

$stmt_update = mysqli_prepare($conn, $sql_update);

mysqli_stmt_bind_param(
    $stmt_update,
    "si",
    $mat_khau_hash,
    $ma_nguoi_dung
);

if (!mysqli_stmt_execute($stmt_update)) {
    traVeJson(
        false,
        "Không thể đổi mật khẩu. Vui lòng thử lại.",
        500
    );
}

traVeJson(
    true,
    "Đổi mật khẩu thành công."
);