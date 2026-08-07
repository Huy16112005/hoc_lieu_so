<?php

/**
 * Tạo bản PDF xem trước.
 *
 * PDF:
 * - Sao chép thành một PDF preview riêng.
 *
 * DOC, DOCX, PPT, PPTX, XLS, XLSX:
 * - Dùng LibreOffice chuyển sang PDF.
 *
 * ZIP, RAR:
 * - Không có preview, trả về null.
 */
function taoPdfPreview(
    string $duong_dan_file_goc,
    string $dinh_dang_file
): ?string {
    $dinh_dang_file = strtolower($dinh_dang_file);

    if (
        in_array(
            $dinh_dang_file,
            ["zip", "rar"],
            true
        )
    ) {
        return null;
    }

    $duong_dan_tuyet_doi_file_goc =
        realpath(
            __DIR__
            . "/../"
            . $duong_dan_file_goc
        );

    if (
        $duong_dan_tuyet_doi_file_goc === false
        || !is_file($duong_dan_tuyet_doi_file_goc)
    ) {
        throw new RuntimeException(
            "Không tìm thấy tệp gốc để tạo bản xem trước."
        );
    }

    $thu_muc_preview =
        __DIR__ . "/../uploads/previews";

    $thu_muc_temp_goc =
        __DIR__ . "/../uploads/temp";

    if (
        !taoThuMucNeuChuaCo(
            $thu_muc_preview
        )
    ) {
        throw new RuntimeException(
            "Không thể tạo thư mục PDF xem trước."
        );
    }

    if (
        !taoThuMucNeuChuaCo(
            $thu_muc_temp_goc
        )
    ) {
        throw new RuntimeException(
            "Không thể tạo thư mục tạm."
        );
    }

    try {
        $ma_ngau_nhien =
            bin2hex(random_bytes(6));
    } catch (Throwable $error) {
        $ma_ngau_nhien =
            str_replace(".", "", uniqid("", true));
    }

    $ten_preview =
        time()
        . "_"
        . $ma_ngau_nhien
        . "_preview.pdf";

    $duong_dan_preview_tuyet_doi =
        $thu_muc_preview
        . "/"
        . $ten_preview;

    /*
     * File gốc đã là PDF.
     */
    if ($dinh_dang_file === "pdf") {
        if (
            !copy(
                $duong_dan_tuyet_doi_file_goc,
                $duong_dan_preview_tuyet_doi
            )
        ) {
            throw new RuntimeException(
                "Không thể tạo bản PDF xem trước."
            );
        }

        return
            "uploads/previews/"
            . $ten_preview;
    }

    $cac_dinh_dang_chuyen_duoc = [
        "doc",
        "docx",
        "ppt",
        "pptx",
        "xls",
        "xlsx"
    ];

    if (
        !in_array(
            $dinh_dang_file,
            $cac_dinh_dang_chuyen_duoc,
            true
        )
    ) {
        return null;
    }

    $soffice =
        "/Applications/LibreOffice.app/"
        . "Contents/MacOS/soffice";

    if (!is_file($soffice)) {
        throw new RuntimeException(
            "Không tìm thấy LibreOffice trên máy."
        );
    }

    /*
     * Tạo thư mục tạm nằm trong project,
     * không dùng sys_get_temp_dir().
     */
    $thu_muc_tam =
        $thu_muc_temp_goc
        . "/convert_"
        . $ma_ngau_nhien;

    $thu_muc_profile =
        $thu_muc_temp_goc
        . "/profile_"
        . $ma_ngau_nhien;

    if (!taoThuMucNeuChuaCo($thu_muc_tam)) {
        throw new RuntimeException(
            "Không thể tạo thư mục tạm để chuyển PDF."
        );
    }

    if (!taoThuMucNeuChuaCo($thu_muc_profile)) {
        xoaThuMucTam($thu_muc_tam);

        throw new RuntimeException(
            "Không thể tạo hồ sơ tạm cho LibreOffice."
        );
    }

    $profile_uri =
        "file://"
        . str_replace(
            " ",
            "%20",
            $thu_muc_profile
        );

    $lenh =
        escapeshellarg($soffice)
        . " -env:UserInstallation="
        . escapeshellarg($profile_uri)
        . " --headless"
        . " --convert-to pdf"
        . " --outdir "
        . escapeshellarg($thu_muc_tam)
        . " "
        . escapeshellarg(
            $duong_dan_tuyet_doi_file_goc
        )
        . " 2>&1";

    $ket_qua_lenh = [];
    $ma_ket_qua = 0;

    exec(
        $lenh,
        $ket_qua_lenh,
        $ma_ket_qua
    );

    $ten_pdf_tam =
        pathinfo(
            basename(
                $duong_dan_tuyet_doi_file_goc
            ),
            PATHINFO_FILENAME
        )
        . ".pdf";

    $duong_dan_pdf_tam =
        $thu_muc_tam
        . "/"
        . $ten_pdf_tam;

    if (
        $ma_ket_qua !== 0
        || !is_file($duong_dan_pdf_tam)
    ) {
        xoaThuMucTam($thu_muc_tam);
        xoaThuMucTam($thu_muc_profile);

        $chi_tiet =
            trim(implode(" ", $ket_qua_lenh));

        throw new RuntimeException(
            "Không thể chuyển tài liệu sang PDF xem trước."
            . ($chi_tiet !== ""
                ? " Chi tiết: " . $chi_tiet
                : "")
        );
    }

    if (
        !rename(
            $duong_dan_pdf_tam,
            $duong_dan_preview_tuyet_doi
        )
    ) {
        xoaThuMucTam($thu_muc_tam);
        xoaThuMucTam($thu_muc_profile);

        throw new RuntimeException(
            "Không thể lưu bản PDF xem trước."
        );
    }

    xoaThuMucTam($thu_muc_tam);
    xoaThuMucTam($thu_muc_profile);

    return
        "uploads/previews/"
        . $ten_preview;
}

/**
 * Tạo thư mục nếu chưa tồn tại.
 */
function taoThuMucNeuChuaCo(
    string $duong_dan
): bool {
    if (is_dir($duong_dan)) {
        return is_writable($duong_dan);
    }

    return mkdir(
        $duong_dan,
        0775,
        true
    );
}

/**
 * Xóa toàn bộ thư mục tạm.
 */
function xoaThuMucTam(
    string $duong_dan
): void {
    if (!is_dir($duong_dan)) {
        return;
    }

    $danh_sach =
        scandir($duong_dan);

    if ($danh_sach === false) {
        return;
    }

    foreach ($danh_sach as $ten) {
        if (
            $ten === "."
            || $ten === ".."
        ) {
            continue;
        }

        $duong_dan_con =
            $duong_dan
            . DIRECTORY_SEPARATOR
            . $ten;

        if (is_dir($duong_dan_con)) {
            xoaThuMucTam($duong_dan_con);
        } else {
            @unlink($duong_dan_con);
        }
    }

    @rmdir($duong_dan);
}