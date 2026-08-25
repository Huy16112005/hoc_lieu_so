<?php

require_once __DIR__ . "/includes/admin-auth.php";
require_once __DIR__ . "/../config/database.php";

$ma_tai_lieu = intval($_GET["id"] ?? 0);

if ($ma_tai_lieu <= 0) {
    http_response_code(400);
    exit("Mã tài liệu không hợp lệ.");
}

/*
 * Admin được xem bản xem trước của BẤT KỲ tài liệu nào,
 * không phân biệt trạng thái duyệt hay chế độ chia sẻ,
 * để phục vụ việc kiểm duyệt.
 */
$sql = "
    SELECT
        ma_tai_lieu,
        ten_file_preview,
        trang_thai_preview
    FROM tai_lieu
    WHERE ma_tai_lieu = ?
    LIMIT 1
";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $ma_tai_lieu);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$tai_lieu = mysqli_fetch_assoc($result);

if (!$tai_lieu) {
    http_response_code(404);
    exit("Không tìm thấy tài liệu.");
}

$duong_dan_preview = $tai_lieu["ten_file_preview"];

if (
    empty($duong_dan_preview)
    || !is_file(__DIR__ . "/../" . $duong_dan_preview)
) {
    http_response_code(404);

    exit(
        "Tài liệu này chưa có bản PDF xem trước "
        . "(trạng thái: "
        . htmlspecialchars(
            $tai_lieu["trang_thai_preview"] ?? "không rõ"
        )
        . ")."
    );
}

$duong_dan_tuyet_doi = __DIR__ . "/../" . $duong_dan_preview;

$ten_file_hien_thi =
    "preview_"
    . intval($tai_lieu["ma_tai_lieu"])
    . ".pdf";

header("Content-Type: application/pdf");

header(
    'Content-Disposition: inline; filename="'
    . $ten_file_hien_thi
    . '"'
);

header("Content-Length: " . filesize($duong_dan_tuyet_doi));

header("Accept-Ranges: bytes");
header("X-Content-Type-Options: nosniff");
header("Cache-Control: private, max-age=0");

readfile($duong_dan_tuyet_doi);
exit();