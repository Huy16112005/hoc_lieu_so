document.addEventListener("DOMContentLoaded", function () {
    const form =
        document.getElementById("uploadForm");

    if (!form) {
        return;
    }

    const submitButton =
        document.getElementById(
            "uploadSubmitButton"
        );

    const titleInput =
        document.getElementById(
            "ten_tai_lieu"
        );

    const descriptionInput =
        document.getElementById("mo_ta");

    const courseSelect =
        document.getElementById(
            "ma_hoc_phan"
        );

    const courseSearchInput =
        document.getElementById(
            "ma_hoc_phan_search"
        );

    const courseDropdown =
        document.getElementById(
            "ma_hoc_phan_dropdown"
        );

    const documentTypeSelect =
        document.getElementById(
            "ma_loai_tai_lieu"
        );

    const fileInput =
        document.getElementById(
            "file_tai_lieu"
        );

    const isEditing =
        form.dataset.editing === "1";

    const allowedExtensions = [
        "pdf",
        "doc",
        "docx",
        "ppt",
        "pptx",
        "xls",
        "xlsx",
        "zip",
        "rar"
    ];

    const maximumFileSize =
        50 * 1024 * 1024;


    /*
    |--------------------------------------------------------------------------
    | Tập trung vào trường bị lỗi
    |--------------------------------------------------------------------------
    */
    function focusInvalidField(element) {
        element?.focus();

        element?.scrollIntoView({
            behavior: "smooth",
            block: "center"
        });
    }

    /*
    |--------------------------------------------------------------------------
    | Lấy phần mở rộng tệp
    |--------------------------------------------------------------------------
    */
    function getFileExtension(fileName) {
        const parts =
            fileName.toLowerCase().split(".");

        if (parts.length < 2) {
            return "";
        }

        return parts.pop();
    }

    /*
    |--------------------------------------------------------------------------
    | Kiểm tra dữ liệu trên trình duyệt
    |--------------------------------------------------------------------------
    */
    function validateForm() {
        const title =
            titleInput.value.trim();

        const description =
            descriptionInput.value.trim();

        if (title === "") {
            showToast(
                "Vui lòng nhập tên tài liệu.",
                "error"
            );

            focusInvalidField(titleInput);

            return false;
        }

        if (title.length > 80) {
            showToast(
                "Tên tài liệu không được vượt quá 80 ký tự.",
                "error"
            );

            focusInvalidField(titleInput);

            return false;
        }

        if (courseSelect.value === "") {
            showToast(
                "Vui lòng chọn học phần.",
                "error"
            );

            focusInvalidField(courseSearchInput);

            return false;
        }

        if (
            documentTypeSelect.value === ""
        ) {
            showToast(
                "Vui lòng chọn loại tài liệu.",
                "error"
            );

            focusInvalidField(
                documentTypeSelect
            );

            return false;
        }

        if (description.length > 180) {
            showToast(
                "Mô tả không được vượt quá 180 ký tự.",
                "error"
            );

            focusInvalidField(
                descriptionInput
            );

            return false;
        }

        const selectedFile =
            fileInput.files[0];

        /*
         * Tải mới bắt buộc chọn tệp.
         * Chỉnh sửa có thể giữ tệp cũ.
         */
        if (!isEditing && !selectedFile) {
            showToast(
                "Vui lòng chọn tệp cần tải lên.",
                "error"
            );

            focusInvalidField(fileInput);

            return false;
        }

        if (selectedFile) {
            const extension =
                getFileExtension(
                    selectedFile.name
                );

            if (
                !allowedExtensions.includes(
                    extension
                )
            ) {
                showToast(
                    "Định dạng tệp không được hỗ trợ.",
                    "error"
                );

                focusInvalidField(fileInput);

                return false;
            }

            if (
                selectedFile.size >
                maximumFileSize
            ) {
                showToast(
                    "Kích thước tệp không được vượt quá 50MB.",
                    "error"
                );

                focusInvalidField(fileInput);

                return false;
            }

            if (selectedFile.size <= 0) {
                showToast(
                    "Tệp được chọn không hợp lệ.",
                    "error"
                );

                focusInvalidField(fileInput);

                return false;
            }
        }

        const selectedShareMode =
            form.querySelector(
                'input[name="che_do_chia_se"]:checked'
            );

        if (!selectedShareMode) {
            showToast(
                "Vui lòng chọn chế độ chia sẻ.",
                "error"
            );

            return false;
        }

        return true;
    }

    /*
    |--------------------------------------------------------------------------
    | Khóa hoặc mở nút submit
    |--------------------------------------------------------------------------
    */
    function setSubmitting(isSubmitting) {
        if (!submitButton) {
            return;
        }

        submitButton.disabled =
            isSubmitting;

        const icon =
            submitButton.querySelector("i");

        const text =
            submitButton.querySelector(
                "span"
            );

        if (isSubmitting) {
            submitButton.dataset.oldIcon =
                icon?.className ?? "";

            submitButton.dataset.oldText =
                text?.textContent ?? "";

            if (icon) {
                icon.className =
                    "bi bi-arrow-repeat";
            }

            if (text) {
                text.textContent =
                    "Đang xử lý...";
            }
        } else {
            if (
                icon
                && submitButton.dataset.oldIcon
            ) {
                icon.className =
                    submitButton.dataset.oldIcon;
            }

            if (
                text
                && submitButton.dataset.oldText
            ) {
                text.textContent =
                    submitButton.dataset.oldText;
            }
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Gửi biểu mẫu bằng Fetch API
    |--------------------------------------------------------------------------
    */
    form.addEventListener(
        "submit",
        async function (event) {
            event.preventDefault();

            if (!validateForm()) {
                return;
            }

            setSubmitting(true);

            const formData =
                new FormData(form);

            try {
                const response = await fetch(
                    "api/upload-tai-lieu.php",
                    {
                        method: "POST",

                        headers: {
                            "X-Requested-With":
                                "XMLHttpRequest"
                        },

                        body: formData,

                        credentials:
                            "same-origin"
                    }
                );

                const responseText =
                    await response.text();

                let data;

                try {
                    data = JSON.parse(
                        responseText
                    );
                } catch (error) {
                    console.error(
                        "Phản hồi từ upload.php:",
                        responseText
                    );

                    throw new Error(
                        "Máy chủ không trả về dữ liệu JSON hợp lệ."
                    );
                }

                if (
                    !response.ok
                    || !data.thanh_cong
                ) {
                    throw new Error(
                        data.thong_bao
                        || "Không thể lưu tài liệu."
                    );
                }

                const redirectUrl =
                    data.du_lieu
                        ?.chuyen_huong;

                if (redirectUrl) {
                    window.location.href = redirectUrl;
                }
            } catch (error) {
                console.error(error);

                showToast(
                    error.message
                    || "Có lỗi xảy ra, vui lòng thử lại.",
                    "error"
                );

                /*
                 * Không reload nên toàn bộ:
                 * tên, mô tả, select, radio
                 * và tệp vừa chọn vẫn còn.
                 */
                setSubmitting(false);
            }
        }
    );

    /*
    |--------------------------------------------------------------------------
    | Hiện thông báo PHP khi trang được tải theo cách thông thường
    |--------------------------------------------------------------------------
    */
    const serverMessage =
        document.getElementById(
            "uploadServerMessage"
        );

    if (serverMessage) {
        showToast(
            serverMessage.dataset.message,
            serverMessage.dataset.type
                || "error"
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Ô tìm kiếm gợi ý học phần (combobox)
    |--------------------------------------------------------------------------
    */
    if (
        courseSearchInput
        && courseDropdown
        && courseSelect
    ) {
        let debounceTimer = null;
        let yeuCauHienTai = 0;

        function anDropdown() {
            courseDropdown.classList.remove("show");
            courseDropdown.innerHTML = "";
        }

        function hienDanhSach(danhSach) {
            courseDropdown.innerHTML = "";

            if (danhSach.length === 0) {
                const trong = document.createElement("div");
                trong.className = "course-combobox-empty";
                trong.textContent =
                    "Không tìm thấy học phần phù hợp.";
                courseDropdown.appendChild(trong);
                courseDropdown.classList.add("show");
                return;
            }

            danhSach.forEach(function (hp) {
                const item = document.createElement("div");
                item.className = "course-combobox-item";
                item.tabIndex = 0;

                const dong1 = document.createElement("strong");
                dong1.textContent = hp.ma_hoc_phan_truong || "";

                const dong2 = document.createElement("span");
                dong2.textContent = hp.ten_hoc_phan || "";

                item.appendChild(dong1);
                item.appendChild(dong2);

                function chonHocPhan() {
                    courseSelect.value = hp.ma_hoc_phan;

                    courseSearchInput.value =
                        (hp.ma_hoc_phan_truong
                            ? hp.ma_hoc_phan_truong + " - "
                            : "")
                        + hp.ten_hoc_phan;

                    anDropdown();
                }

                item.addEventListener("click", chonHocPhan);

                item.addEventListener("keydown", function (e) {
                    if (e.key === "Enter") {
                        e.preventDefault();
                        chonHocPhan();
                    }
                });

                courseDropdown.appendChild(item);
            });

            courseDropdown.classList.add("show");
        }

        async function timHocPhan(tuKhoa) {
            const requestId = ++yeuCauHienTai;

            try {
                const response = await fetch(
                    "api/tim-hoc-phan.php?q="
                    + encodeURIComponent(tuKhoa)
                );

                const data = await response.json();

                // Bỏ qua nếu người dùng đã gõ thêm sau khi gọi request này
                if (requestId !== yeuCauHienTai) {
                    return;
                }

                if (data.thanh_cong) {
                    hienDanhSach(data.du_lieu || []);
                } else {
                    anDropdown();
                }
            } catch (error) {
                anDropdown();
            }
        }

        courseSearchInput.addEventListener("input", function () {
            // Người dùng đang gõ lại => giá trị đã chọn trước đó không còn hợp lệ
            courseSelect.value = "";

            const tuKhoa = courseSearchInput.value.trim();

            window.clearTimeout(debounceTimer);

            if (tuKhoa === "") {
                anDropdown();
                return;
            }

            debounceTimer = window.setTimeout(function () {
                timHocPhan(tuKhoa);
            }, 250);
        });

        courseSearchInput.addEventListener("focus", function () {
            const tuKhoa = courseSearchInput.value.trim();

            if (tuKhoa !== "" && courseSelect.value === "") {
                timHocPhan(tuKhoa);
            }
        });

        document.addEventListener("click", function (event) {
            if (
                !courseSearchInput.contains(event.target)
                && !courseDropdown.contains(event.target)
            ) {
                anDropdown();
            }
        });

        courseSearchInput.addEventListener("keydown", function (event) {
            if (event.key === "Escape") {
                anDropdown();
            }
        });
    }
});