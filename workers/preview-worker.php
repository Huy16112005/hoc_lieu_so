<?php

if (PHP_SAPI !== "cli") {
    http_response_code(403);
    exit("Worker chỉ được chạy bằng Terminal.");
}

require_once __DIR__
    . "/../config/database.php";

require_once __DIR__
    . "/../services/PreviewService.php";

$project_root =
    realpath(__DIR__ . "/..");

if ($project_root === false) {
    exit("Không xác định được thư mục dự án.\n");
}

$thu_muc_temp =
    $project_root . "/uploads/temp";

if (!is_dir($thu_muc_temp)) {
    mkdir(
        $thu_muc_temp,
        0777,
        true
    );
}

/*
|--------------------------------------------------------------------------
| Khóa để không chạy hai worker cùng lúc
|--------------------------------------------------------------------------
*/
$lock_file =
    $thu_muc_temp
    . "/preview-worker.lock";

$lock_handle =
    fopen($lock_file, "c");

if (!$lock_handle) {
    exit("Không thể tạo file khóa worker.\n");
}

if (
    !flock(
        $lock_handle,
        LOCK_EX | LOCK_NB
    )
) {
    exit("Preview worker đã chạy.\n");
}

echo "Preview worker đã khởi động.\n";

/*
|--------------------------------------------------------------------------
| Vòng lặp kiểm tra tài liệu chờ xử lý
|--------------------------------------------------------------------------
*/
while (true) {
    $co_cong_viec =
        xuLyMotTaiLieuPreview($conn);

    if (!$co_cong_viec) {
        sleep(5);
    }
}

/*
|--------------------------------------------------------------------------
| Xử lý một tài liệu
|--------------------------------------------------------------------------
*/
function xuLyMotTaiLieuPreview(
    mysqli $conn
): bool {
    /*
     * Nếu worker trước bị tắt đột ngột,
     * đưa tài liệu bị kẹt về chờ xử lý.
     */
    mysqli_query(
        $conn,
        "
        UPDATE tai_lieu
        SET trang_thai_preview = 'cho_xu_ly'
        WHERE trang_thai_preview = 'dang_xu_ly'
          AND ten_file_preview IS NULL
        "
    );

    mysqli_begin_transaction($conn);

    try {
        $sql = "
            SELECT
                ma_tai_lieu,
                ten_file_luu,
                dinh_dang_file
            FROM tai_lieu
            WHERE trang_thai_preview =
                  'cho_xu_ly'
              AND ten_file_preview IS NULL
            ORDER BY ma_tai_lieu ASC
            LIMIT 1
            FOR UPDATE
        ";

        $result =
            mysqli_query($conn, $sql);

        if (!$result) {
            throw new RuntimeException(
                mysqli_error($conn)
            );
        }

        $tai_lieu =
            mysqli_fetch_assoc($result);

        if (!$tai_lieu) {
            mysqli_commit($conn);
            return false;
        }

        $ma_tai_lieu =
            intval(
                $tai_lieu["ma_tai_lieu"]
            );

        $stmt =
            mysqli_prepare(
                $conn,
                "
                UPDATE tai_lieu
                SET
                    trang_thai_preview =
                        'dang_xu_ly',
                    loi_preview = NULL
                WHERE ma_tai_lieu = ?
                "
            );

        if (!$stmt) {
            throw new RuntimeException(
                mysqli_error($conn)
            );
        }

        mysqli_stmt_bind_param(
            $stmt,
            "i",
            $ma_tai_lieu
        );

        if (!mysqli_stmt_execute($stmt)) {
            throw new RuntimeException(
                mysqli_stmt_error($stmt)
            );
        }

        mysqli_stmt_close($stmt);

        mysqli_commit($conn);
    } catch (Throwable $error) {
        mysqli_rollback($conn);

        echo "Lỗi lấy tài liệu: "
            . $error->getMessage()
            . "\n";

        sleep(5);

        return false;
    }

    echo "Đang tạo preview tài liệu #"
        . $ma_tai_lieu
        . "...\n";

    try {
        $ten_file_preview =
            taoPdfPreview(
                $tai_lieu["ten_file_luu"],
                $tai_lieu["dinh_dang_file"]
            );

        if ($ten_file_preview === null) {
            throw new RuntimeException(
                "Định dạng này không hỗ trợ preview."
            );
        }

        $stmt =
            mysqli_prepare(
                $conn,
                "
                UPDATE tai_lieu
                SET
                    ten_file_preview = ?,
                    trang_thai_preview =
                        'san_sang',
                    loi_preview = NULL
                WHERE ma_tai_lieu = ?
                "
            );

        if (!$stmt) {
            throw new RuntimeException(
                mysqli_error($conn)
            );
        }

        mysqli_stmt_bind_param(
            $stmt,
            "si",
            $ten_file_preview,
            $ma_tai_lieu
        );

        if (!mysqli_stmt_execute($stmt)) {
            throw new RuntimeException(
                mysqli_stmt_error($stmt)
            );
        }

        mysqli_stmt_close($stmt);

        echo "Tạo preview thành công: "
            . $ten_file_preview
            . "\n";

        return true;
    } catch (Throwable $error) {
        $noi_dung_loi =
            $error->getMessage();

        $stmt =
            mysqli_prepare(
                $conn,
                "
                UPDATE tai_lieu
                SET
                    trang_thai_preview =
                        'that_bai',
                    loi_preview = ?
                WHERE ma_tai_lieu = ?
                "
            );

        if ($stmt) {
            mysqli_stmt_bind_param(
                $stmt,
                "si",
                $noi_dung_loi,
                $ma_tai_lieu
            );

            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
        }

        echo "Tạo preview thất bại: "
            . $noi_dung_loi
            . "\n";

        return true;
    }
}