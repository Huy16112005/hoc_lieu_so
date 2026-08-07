<?php

include "includes/auth.php";
include "config/database.php";

$ma_tai_lieu = intval($_GET["id"] ?? 0);
$ma_nguoi_dung = intval(
    $_SESSION["ma_nguoi_dung"]
);

if ($ma_tai_lieu <= 0) {
    http_response_code(400);
    exit("Mã tài liệu không hợp lệ.");
}

$sql = "
    SELECT
        ma_tai_lieu,
        ma_nguoi_dung,
        ten_tai_lieu,
        ten_file_preview,
        trang_thai_duyet,
        che_do_chia_se
    FROM tai_lieu
    WHERE ma_tai_lieu = ?
      AND (
          ma_nguoi_dung = ?
          OR (
              trang_thai_duyet = 'da_duyet'
              AND che_do_chia_se = 'cong_khai'
          )
      )
    LIMIT 1
";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param(
    $stmt,
    "ii",
    $ma_tai_lieu,
    $ma_nguoi_dung
);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$tai_lieu = mysqli_fetch_assoc($result);

if (!$tai_lieu) {
    http_response_code(403);

    exit(
        "Bạn không có quyền xem tài liệu này."
    );
}

$duong_dan_preview =
    $tai_lieu["ten_file_preview"];

if (
    empty($duong_dan_preview)
    || !is_file($duong_dan_preview)
) {
    http_response_code(404);

    exit(
        "Tài liệu này chưa có bản PDF xem trước."
    );
}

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

header(
    "Content-Length: "
    . filesize($duong_dan_preview)
);

header("Accept-Ranges: bytes");
header("X-Content-Type-Options: nosniff");
header("Cache-Control: private, max-age=0");

readfile($duong_dan_preview);
exit();