document.addEventListener("DOMContentLoaded", function () {

    const params = new URLSearchParams(window.location.search);
    const maTaiLieu = params.get("id");

    if (!maTaiLieu) {
        return;
    }


    // =========================
    // MỞ FORM TRẢ LỜI
    // =========================

    document.addEventListener("click", function (event) {

        const replyButton = event.target.closest("[data-reply-target]");

        if (replyButton) {

            const targetId = replyButton.getAttribute("data-reply-target");
            const form = document.getElementById(targetId);

            if (!form) {
                return;
            }

            document.querySelectorAll(".discussion-reply-form").forEach(function (otherForm) {
                if (otherForm !== form) {
                    otherForm.hidden = true;
                }
            });

            form.hidden = !form.hidden;

            if (!form.hidden) {
                const textarea = form.querySelector("textarea");

                if (textarea) {
                    textarea.focus();
                }
            }

            return;
        }


        // =========================
        // HỦY TRẢ LỜI
        // =========================

        const cancelButton = event.target.closest("[data-reply-cancel]");

        if (cancelButton) {

            const targetId = cancelButton.getAttribute("data-reply-cancel");
            const form = document.getElementById(targetId);

            if (form) {
                form.hidden = true;
            }
        }

    });


    // =========================
    // SUBMIT FORM
    // =========================

    document.addEventListener("submit", async function (event) {

        const form = event.target;

        /*
        |--------------------------------------------------------------------------
        | Đăng thảo luận mới / phản hồi
        |--------------------------------------------------------------------------
        */

        if (
            form.classList.contains("discussion-form") ||
            form.classList.contains("discussion-reply-form")
        ) {

            event.preventDefault();

            const textarea = form.querySelector('textarea[name="noi_dung"]');

            if (!textarea) {
                return;
            }

            const noiDung = textarea.value.trim();

            if (noiDung === "") {
                showToast(
                    "Vui lòng nhập nội dung thảo luận.",
                    "error"
                );
                textarea.focus();
                return;
            }

            const parentInput = form.querySelector(
                'input[name="ma_binh_luan_cha"]'
            );

            const maBinhLuanCha = parentInput
                ? Number(parentInput.value)
                : 0;

            const submitButton = form.querySelector(
                'button[type="submit"]'
            );

            if (submitButton && submitButton.disabled) {
                return;
            }

            if (submitButton) {
                submitButton.disabled = true;
            }

            try {

                const response = await fetch("api/thao-luan.php", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-Requested-With": "XMLHttpRequest"
                    },
                    body: JSON.stringify({
                        hanh_dong: "dang",
                        ma_tai_lieu: maTaiLieu,
                        ma_binh_luan_cha: maBinhLuanCha,
                        noi_dung: noiDung
                    })
                });

                const data = await response.json();

                if (!response.ok || !data.thanh_cong) {
                    throw new Error(
                        data.thong_bao ||
                        "Không thể đăng nội dung thảo luận."
                    );
                }

                textarea.value = "";

                /*
                 * Nếu là form reply thì đóng lại.
                 */
                if (form.classList.contains("discussion-reply-form")) {
                    form.hidden = true;
                }

                /*
                 * Bình luận gốc mới luôn nằm đầu trang 1.
                 */
                if (!maBinhLuanCha) {
                    const url = new URL(window.location.href);

                    url.searchParams.set("page", "1");

                    history.replaceState(
                        null,
                        "",
                        url.toString()
                    );
                }

                await refreshDiscussion();
                showToast(
                    data.thong_bao || "Đã đăng nội dung thảo luận.",
                    "success"
                );

            } catch (error) {

                console.error(error);

                showToast(
                    error.message || "Có lỗi xảy ra, vui lòng thử lại.",
                    "error"
                );

            } finally {

                if (submitButton) {
                    submitButton.disabled = false;
                }

            }

            return;
        }


        /*
        |--------------------------------------------------------------------------
        | Xóa bình luận / phản hồi
        |--------------------------------------------------------------------------
        */

        if (form.classList.contains("discussion-delete-form")) {

            event.preventDefault();

            const articleReply = form.closest(".discussion-reply");

            const message = articleReply
                ? "Bạn có chắc muốn xóa phản hồi này? Các phản hồi bên dưới cũng sẽ bị xóa."
                : "Bạn có chắc muốn xóa bình luận này? Toàn bộ phản hồi bên dưới cũng sẽ bị xóa.";

            if (!confirm(message)) {
                return;
            }

            const commentInput = form.querySelector(
                'input[name="ma_binh_luan"]'
            );

            if (!commentInput) {
                return;
            }

            const maBinhLuan = Number(commentInput.value);

            const deleteButton = form.querySelector(
                'button[type="submit"]'
            );

            if (deleteButton) {
                deleteButton.disabled = true;
            }

            try {

                const response = await fetch("api/thao-luan.php", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-Requested-With": "XMLHttpRequest"
                    },
                    body: JSON.stringify({
                        hanh_dong: "xoa",
                        ma_tai_lieu: maTaiLieu,
                        ma_binh_luan: maBinhLuan
                    })
                });

                const data = await response.json();

                if (!response.ok || !data.thanh_cong) {
                    throw new Error(
                        data.thong_bao ||
                        "Không thể xóa nội dung thảo luận."
                    );
                }

                await refreshDiscussion();
                showToast(
                    data.thong_bao || "Đã xóa nội dung thảo luận.",
                    "success"
                );

            } catch (error) {

                console.error(error);

                showToast(
                    error.message || "Có lỗi xảy ra, vui lòng thử lại.",
                    "error"
                );

                if (deleteButton) {
                    deleteButton.disabled = false;
                }

            }

        }

    });


    // =========================
    // REFRESH RIÊNG PHẦN THẢO LUẬN
    // =========================

    async function refreshDiscussion() {

        const response = await fetch(window.location.href, {
            method: "GET",
            headers: {
                "X-Requested-With": "XMLHttpRequest"
            },
            cache: "no-store"
        });

        if (!response.ok) {
            throw new Error(
                "Không thể tải lại danh sách thảo luận."
            );
        }

        const html = await response.text();

        const parser = new DOMParser();
        const doc = parser.parseFromString(html, "text/html");

        /*
         * Danh sách + phân trang
         */
        const newSection = doc.querySelector(
            ".discussion-list-section"
        );

        const currentSection = document.querySelector(
            ".discussion-list-section"
        );

        if (newSection && currentSection) {
            currentSection.replaceWith(newSection);
        }

        /*
         * Tổng số nội dung ở header
         */
        const newCount = doc.querySelector(
            ".discussion-count"
        );

        const currentCount = document.querySelector(
            ".discussion-count"
        );

        if (newCount && currentCount) {
            currentCount.replaceWith(newCount);
        }
    }

});