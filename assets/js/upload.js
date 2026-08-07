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
    | Hiển thị toast không cần Vue
    |--------------------------------------------------------------------------
    */
    function showUploadToast(
        message,
        type = "error"
    ) {
        document.querySelector(
            ".upload-ajax-toast"
        )?.remove();

        const toast =
            document.createElement("div");

        toast.className =
            `google-toast ${type} upload-ajax-toast`;

        const dot =
            document.createElement("span");

        dot.className = "toast-dot";

        const messageElement =
            document.createElement("span");

        messageElement.className =
            "toast-message";

        messageElement.textContent =
            message;

        const closeButton =
            document.createElement("button");

        closeButton.type = "button";
        closeButton.className =
            "toast-close";

        closeButton.textContent = "Đóng";

        closeButton.addEventListener(
            "click",
            function () {
                toast.remove();
            }
        );

        toast.append(
            dot,
            messageElement,
            closeButton
        );

        document.body.appendChild(toast);

        window.setTimeout(function () {
            toast.remove();
        }, 4500);
    }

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
            showUploadToast(
                "Vui lòng nhập tên tài liệu."
            );

            focusInvalidField(titleInput);

            return false;
        }

        if (title.length > 255) {
            showUploadToast(
                "Tên tài liệu không được vượt quá 255 ký tự."
            );

            focusInvalidField(titleInput);

            return false;
        }

        if (courseSelect.value === "") {
            showUploadToast(
                "Vui lòng chọn học phần."
            );

            focusInvalidField(courseSelect);

            return false;
        }

        if (
            documentTypeSelect.value === ""
        ) {
            showUploadToast(
                "Vui lòng chọn loại tài liệu."
            );

            focusInvalidField(
                documentTypeSelect
            );

            return false;
        }

        if (description.length > 2000) {
            showUploadToast(
                "Mô tả không được vượt quá 2.000 ký tự."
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
            showUploadToast(
                "Vui lòng chọn tệp cần tải lên."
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
                showUploadToast(
                    "Định dạng tệp không được hỗ trợ."
                );

                focusInvalidField(fileInput);

                return false;
            }

            if (
                selectedFile.size >
                maximumFileSize
            ) {
                showUploadToast(
                    "Kích thước tệp không được vượt quá 50MB."
                );

                focusInvalidField(fileInput);

                return false;
            }

            if (selectedFile.size <= 0) {
                showUploadToast(
                    "Tệp được chọn không hợp lệ."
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
            showUploadToast(
                "Vui lòng chọn chế độ chia sẻ."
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

                showUploadToast(
                    data.thong_bao,
                    "success"
                );

                const redirectUrl =
                    data.du_lieu
                        ?.chuyen_huong;

                if (redirectUrl) {
                    window.setTimeout(
                        function () {
                            window.location.href =
                                redirectUrl;
                        },
                        900
                    );
                }
            } catch (error) {
                console.error(error);

                showUploadToast(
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
        showUploadToast(
            serverMessage.dataset.message,
            serverMessage.dataset.type
                || "error"
        );
    }
});