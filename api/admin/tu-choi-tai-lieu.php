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

$ma_tai_lieu = intval($du_lieu["ma_tai_lieu"] ?? 0);
$ly_do_tu_choi = trim($du_lieu["ly_do_tu_choi"] ?? "");

if ($ma_tai_lieu <= 0) {
    traVeJson(false, "Mã tài liệu không hợp lệ.", [], 400);
}

if (mb_strlen($ly_do_tu_choi) < 10) {
    traVeJson(
        false,
        "Lý do từ chối phải có ít nhất 10 ký tự.",
        [],
        400
    );
}

if (mb_strlen($ly_do_tu_choi) > 1000) {
    traVeJson(
        false,
        "Lý do từ chối không được vượt quá 1.000 ký tự.",
        [],
        400
    );
}

mysqli_begin_transaction($conn);

try {
    $sql_tai_lieu = "
        SELECT
            ma_tai_lieu,
            ma_nguoi_dung,
            ten_tai_lieu,
            trang_thai_duyet
        FROM tai_lieu
        WHERE ma_tai_lieu = ?
        LIMIT 1
        FOR UPDATE
    ";

    $stmt_tai_lieu = mysqli_prepare($conn, $sql_tai_lieu);

    mysqli_stmt_bind_param(
        $stmt_tai_lieu,
        "i",
        $ma_tai_lieu
    );

    mysqli_stmt_execute($stmt_tai_lieu);

    $result_tai_lieu =
        mysqli_stmt_get_result($stmt_tai_lieu);

    $tai_lieu =
        mysqli_fetch_assoc($result_tai_lieu);

    if (!$tai_lieu) {
        throw new Exception("Không tìm thấy tài liệu.");
    }

    if ($tai_lieu["trang_thai_duyet"] !== "cho_duyet") {
        throw new Exception(
            "Tài liệu này không còn ở trạng thái chờ duyệt."
        );
    }

    $sql_tu_choi = "
        UPDATE tai_lieu
        SET
            trang_thai_duyet = 'tu_choi',
            ly_do_tu_choi = ?
        WHERE ma_tai_lieu = ?
          AND trang_thai_duyet = 'cho_duyet'
    ";

    $stmt_tu_choi =
        mysqli_prepare($conn, $sql_tu_choi);

    mysqli_stmt_bind_param(
        $stmt_tu_choi,
        "si",
        $ly_do_tu_choi,
        $ma_tai_lieu
    );

    mysqli_stmt_execute($stmt_tu_choi);

    if (mysqli_stmt_affected_rows($stmt_tu_choi) !== 1) {
        throw new Exception("Không thể từ chối tài liệu.");
    }

    $tieu_de = "Tài liệu bị từ chối";

    $noi_dung =
        'Tài liệu “'
        . $tai_lieu["ten_tai_lieu"]
        . '” chưa được phê duyệt. Lý do: '
        . $ly_do_tu_choi;

    $loai_thong_bao = "tai_lieu_bi_tu_choi";

    $sql_thong_bao = "
        INSERT INTO thong_bao (
            ma_nguoi_dung,
            ma_tai_lieu,
            loai_thong_bao,
            tieu_de,
            noi_dung
        )
        VALUES (?, ?, ?, ?, ?)
    ";

    $stmt_thong_bao =
        mysqli_prepare($conn, $sql_thong_bao);

    mysqli_stmt_bind_param(
        $stmt_thong_bao,
        "iisss",
        $tai_lieu["ma_nguoi_dung"],
        $ma_tai_lieu,
        $loai_thong_bao,
        $tieu_de,
        $noi_dung
    );

    mysqli_stmt_execute($stmt_thong_bao);

    mysqli_commit($conn);

    traVeJson(
        true,
        "Đã từ chối tài liệu và gửi thông báo.",
        [
            "ma_tai_lieu" => $ma_tai_lieu,
            "trang_thai_duyet" => "tu_choi",
            "nhan_trang_thai" => "Đã từ chối",
            "ly_do_tu_choi" => $ly_do_tu_choi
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