document.addEventListener("DOMContentLoaded", function () {

    const form = document.getElementById("changePasswordForm");
    const submitButton = document.getElementById("changePasswordSubmit");
    const errorBox = document.getElementById("changePasswordError");
    const errorText = document.getElementById("changePasswordErrorText");
    const modalElement = document.getElementById("changePasswordModal");

    if (!form) {
        return;
    }
    form.addEventListener("submit", async function (event) {
        event.preventDefault();
        const matKhauHienTai =
            document.getElementById("mat_khau_hien_tai").value;
        const matKhauMoi =
            document.getElementById("mat_khau_moi").value;
        const xacNhanMatKhau =
            document.getElementById("xac_nhan_mat_khau").value;
        errorBox.hidden = true;
        errorText.textContent = "";
        if (submitButton.disabled) {
            return;
        }
        submitButton.disabled = true;
        try {
            const response = await fetch("api/doi-mat-khau.php", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-Requested-With": "XMLHttpRequest"
                },
                body: JSON.stringify({
                    mat_khau_hien_tai: matKhauHienTai,
                    mat_khau_moi: matKhauMoi,
                    xac_nhan_mat_khau: xacNhanMatKhau
                })
            });
            const data = await response.json();
            if (!response.ok || !data.thanh_cong) {
                throw new Error(
                    data.thong_bao || "Không thể đổi mật khẩu."
                );
            }
            form.reset();
            if (
                modalElement &&
                typeof bootstrap !== "undefined"
            ) {
                const modal =
                    bootstrap.Modal.getInstance(modalElement)
                    || new bootstrap.Modal(modalElement);
                modal.hide();
            }
            showToast(
                data.thong_bao || "Đổi mật khẩu thành công."
            );
        } catch (error) {

            console.error(error);
            errorText.textContent =
                error.message || "Có lỗi xảy ra.";
            errorBox.hidden = false;
        } finally {
            submitButton.disabled = false;
        }
    });


    function hienThiToastThanhCong(message) {

        const toastCu = document.getElementById("passwordSuccessToast");

        if (toastCu) {
            toastCu.remove();
        }

        const toastContainer = document.createElement("div");

        toastContainer.id = "passwordSuccessToast";
        toastContainer.className = "toast-container";

        toastContainer.innerHTML = `
            <div class="google-toast success">
                <span class="toast-dot"></span>

                <span class="toast-message">
                    ${escapeHtml(message)}
                </span>

                <button
                    type="button"
                    class="toast-close">
                    Đóng
                </button>
            </div>
        `;

        document.body.appendChild(toastContainer);

        const closeButton =
            toastContainer.querySelector(".toast-close");

        closeButton.addEventListener("click", function () {
            toastContainer.remove();
        });

        setTimeout(function () {
            if (toastContainer.isConnected) {
                toastContainer.remove();
            }
        }, 4000);
    }


    function escapeHtml(value) {
        return String(value ?? "")
            .replaceAll("&", "&amp;")
            .replaceAll("<", "&lt;")
            .replaceAll(">", "&gt;")
            .replaceAll('"', "&quot;")
            .replaceAll("'", "&#039;");
    }

});