<?php

header("Content-Type: application/json; charset=UTF-8");

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/../config/database.php";

if (!isset($_SESSION["ma_nguoi_dung"])) {
    http_response_code(401);

    echo json_encode([
        "thanh_cong" => false,
        "thong_bao" => "Phiên đăng nhập đã hết hạn."
    ]);

    exit();
}

$ma_nguoi_dung = (int) $_SESSION["ma_nguoi_dung"];

$du_lieu = json_decode(file_get_contents("php://input"), true);

$ma_tai_lieu = intval($du_lieu["ma_tai_lieu"] ?? 0);

if ($ma_tai_lieu <= 0) {
    http_response_code(400);

    echo json_encode([
        "thanh_cong" => false,
        "thong_bao" => "Mã tài liệu không hợp lệ."
    ]);

    exit();
}

$sql_check = "
    SELECT che_do_chia_se
    FROM tai_lieu
    WHERE ma_tai_lieu = ?
      AND ma_nguoi_dung = ?
    LIMIT 1
";

$stmt_check = mysqli_prepare($conn, $sql_check);

mysqli_stmt_bind_param(
    $stmt_check,
    "ii",
    $ma_tai_lieu,
    $ma_nguoi_dung
);

mysqli_stmt_execute($stmt_check);

$result_check = mysqli_stmt_get_result($stmt_check);
$tai_lieu = mysqli_fetch_assoc($result_check);

if (!$tai_lieu) {
    http_response_code(403);

    echo json_encode([
        "thanh_cong" => false,
        "thong_bao" => "Bạn không có quyền thay đổi tài liệu này."
    ]);

    exit();
}

$che_do_moi =
    $tai_lieu["che_do_chia_se"] === "cong_khai"
    ? "rieng_tu"
    : "cong_khai";

$sql_update = "
    UPDATE tai_lieu
    SET che_do_chia_se = ?
    WHERE ma_tai_lieu = ?
      AND ma_nguoi_dung = ?
";

$stmt_update = mysqli_prepare($conn, $sql_update);

mysqli_stmt_bind_param(
    $stmt_update,
    "sii",
    $che_do_moi,
    $ma_tai_lieu,
    $ma_nguoi_dung
);

if (!mysqli_stmt_execute($stmt_update)) {
    http_response_code(500);

    echo json_encode([
        "thanh_cong" => false,
        "thong_bao" => "Không thể cập nhật chế độ chia sẻ."
    ]);

    exit();
}

echo json_encode([
    "thanh_cong" => true,
    "che_do_chia_se" => $che_do_moi,
    "thong_bao" =>
        $che_do_moi === "cong_khai"
        ? "Đã chuyển sang công khai."
        : "Đã chuyển sang riêng tư."
]);