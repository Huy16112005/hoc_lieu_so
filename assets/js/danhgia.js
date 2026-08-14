document.addEventListener("DOMContentLoaded", function () {

    const ratingList = document.querySelector(".rating-page-list");

    if (!ratingList) {
        return;
    }

    ratingList.addEventListener("click", async function (event) {

        const deleteButton = event.target.closest(".js-rating-page-delete");

        if (!deleteButton) {
            return;
        }

        if (!confirm("Bạn có chắc muốn xóa đánh giá này?")) {
            return;
        }

        const maTaiLieu = deleteButton.dataset.maTaiLieu;

        if (!maTaiLieu) {
            showToast(
                "Không xác định được tài liệu.",
                "error"
            );
            return;
        }

        deleteButton.disabled = true;

        try {

            const response = await fetch("api/danh-gia.php", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-Requested-With": "XMLHttpRequest"
                },
                body: JSON.stringify({
                    hanh_dong: "xoa",
                    ma_tai_lieu: maTaiLieu
                })
            });

            const data = await response.json();

            if (!response.ok || !data.thanh_cong) {
                throw new Error(
                    data.thong_bao || "Không thể xóa đánh giá."
                );
            }

            const item = deleteButton.closest(".rating-page-item");

            if (item) {
                item.remove();
            }

            capNhatTongQuanDanhGia(data.du_lieu);
            showToast(
                data.thong_bao || "Đã xóa đánh giá.",
                "success"
            );

        } catch (error) {

            console.error(error);

            showToast(
                error.message || "Có lỗi xảy ra, vui lòng thử lại.",
                "error"
            );

            deleteButton.disabled = false;
        }

    });


    function capNhatTongQuanDanhGia(data) {

        const tongSoDanhGia = Number(data.so_luot_danh_gia) || 0;
        const diemTrungBinh = data.diem_trung_binh;

        const summary = document.querySelector(".rating-page-summary");

        if (summary) {

            if (tongSoDanhGia > 0 && diemTrungBinh !== null) {

                summary.innerHTML = `
                    <div class="rating-page-average">
                        <i class="bi bi-star-fill"></i>

                        <strong>
                            ${escapeHtml(diemTrungBinh)}
                        </strong>

                        <span>/5</span>
                    </div>

                    <p>
                        ${tongSoDanhGia} lượt đánh giá
                    </p>
                `;

            } else {

                summary.innerHTML = `
                    <div class="rating-page-average empty-rating-average">
                        <i class="bi bi-star"></i>
                    </div>

                    <p>
                        Chưa có đánh giá
                    </p>
                `;
            }
        }

        if (tongSoDanhGia === 0) {

            const list = document.querySelector(".rating-page-list");

            if (list) {
                list.innerHTML = `
                    <div class="rating-empty">
                        <i class="bi bi-star"></i>

                        <p>
                            Chưa có đánh giá cho tài liệu này.
                        </p>

                        <span>
                            Hãy quay lại trang tài liệu để gửi đánh giá đầu tiên.
                        </span>
                    </div>
                `;
            }

        }

        capNhatPhanTrangSauKhiXoa(tongSoDanhGia);
    }


    function capNhatPhanTrangSauKhiXoa(tongSoDanhGia) {

        const pagination = document.querySelector(".rating-pagination");

        if (!pagination) {
            return;
        }

        if (tongSoDanhGia <= 10) {
            pagination.remove();
        }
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