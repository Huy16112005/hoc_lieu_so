document.addEventListener("DOMContentLoaded", function () {
    const serverToastMessage =
        document.getElementById("serverToastMessage");

    if (serverToastMessage) {
        showToast(
            serverToastMessage.dataset.message,
            serverToastMessage.dataset.type || "success"
        );
    }

    // =========================
    // YÊU THÍCH
    // =========================
    const favoriteButton = document.getElementById("favoriteButton");

    if (favoriteButton) {
        favoriteButton.addEventListener("click", async function () {

            if (this.disabled) {
                return;
            }

            const maTaiLieu = this.dataset.maTaiLieu;
            const icon = this.querySelector("i");

            this.disabled = true;

            try {
                const response = await fetch("api/yeu-thich.php", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-Requested-With": "XMLHttpRequest"
                    },
                    body: JSON.stringify({
                        ma_tai_lieu: maTaiLieu
                    })
                });

                const data = await response.json();

                if (!response.ok || !data.thanh_cong) {
                    throw new Error(
                        data.thong_bao || "Không thể cập nhật yêu thích."
                    );
                }

                const daYeuThich = data.du_lieu?.da_yeu_thich === true;

                this.dataset.favorite = daYeuThich ? "1" : "0";

                if (daYeuThich) {
                    icon.className = "bi bi-heart-fill";
                    this.title = "Bỏ yêu thích";
                    this.setAttribute("aria-label", "Bỏ yêu thích");
                } else {
                    icon.className = "bi bi-heart";
                    this.title = "Thêm vào yêu thích";
                    this.setAttribute("aria-label", "Thêm vào yêu thích");
                }

            } catch (error) {
                console.error(error);

                showToast(
                    error.message || "Có lỗi xảy ra, vui lòng thử lại.",
                    "error"
                );
            } finally {
                this.disabled = false;
            }
        });
    }


    // =========================
    // ĐÁNH GIÁ
    // =========================
    const ratingForm = document.getElementById("documentRatingForm");

    if (!ratingForm) {
        return;
    }

    const maTaiLieu = ratingForm.dataset.maTaiLieu;
    const submitButton = document.getElementById("documentRatingSubmit");
    const ratingSummary = document.getElementById("ratingSummaryValue");
    const ratingCount = document.getElementById("ratingCount");
    const ratingList = document.getElementById("ratingListItems");
    const myRatingBadge = document.getElementById("myRatingBadge");
    const viewAllLink = document.getElementById("viewAllRatingsLink");
    const commentInput = document.getElementById("noi_dung_nhan_xet");


    function escapeHtml(value) {
        return String(value ?? "")
            .replaceAll("&", "&amp;")
            .replaceAll("<", "&lt;")
            .replaceAll(">", "&gt;")
            .replaceAll('"', "&quot;")
            .replaceAll("'", "&#039;");
    }


    function renderStars(number) {
        let html = "";

        for (let i = 1; i <= 5; i++) {
            if (i <= number) {
                html += '<i class="bi bi-star-fill"></i>';
            } else {
                html += '<i class="bi bi-star"></i>';
            }
        }

        return html;
    }


    function renderRatingList(ratings) {

        if (!ratingList) {
            return;
        }

        if (!ratings || ratings.length === 0) {
            ratingList.innerHTML = `
                <div class="rating-empty">
                    <i class="bi bi-star"></i>
                    <p>Chưa có đánh giá cho tài liệu này.</p>
                    <span>Hãy là người đầu tiên chia sẻ nhận xét.</span>
                </div>
            `;

            return;
        }

        ratingList.innerHTML = ratings.map(function (item) {

            const ownerBadge = item.la_cua_toi
                ? `
                    <span class="rating-owner-badge">
                        Đánh giá của bạn
                    </span>
                `
                : "";

            const deleteButton = item.la_cua_toi
                ? `
                    <button
                        type="button"
                        class="rating-delete-btn js-rating-delete"
                        title="Xóa đánh giá">
                        <i class="bi bi-x-lg"></i>
                    </button>
                `
                : "";

            const comment = item.noi_dung_nhan_xet
                ? `
                    <p>
                        ${escapeHtml(item.noi_dung_nhan_xet).replaceAll("\n", "<br>")}
                    </p>
                `
                : "";

            return `
                <article class="rating-list-item">

                    <div class="rating-list-header">

                        <div>
                            <strong>
                                ${escapeHtml(item.ho_ten)}
                            </strong>

                            ${ownerBadge}

                            <div class="rating-list-stars">
                                ${renderStars(Number(item.so_sao))}
                            </div>
                        </div>

                        <div class="rating-item-actions">

                            <time>
                                ${escapeHtml(item.ngay_danh_gia)}
                            </time>

                            ${deleteButton}

                        </div>

                    </div>

                    ${comment}

                </article>
            `;

        }).join("");
    }


    function updateRatingUI(data) {

        const average = data.diem_trung_binh;
        const count = Number(data.so_luot_danh_gia) || 0;

        // Cập nhật điểm trung bình
        if (ratingSummary) {

            if (average !== null) {
                ratingSummary.innerHTML = `
                    <span class="tailieu-rating-summary">
                        <i class="bi bi-star-fill"></i>
                        ${escapeHtml(average)}/5
                        <span>
                            (${count} lượt)
                        </span>
                    </span>
                `;
            } else {
                ratingSummary.textContent = "Chưa có đánh giá";
            }
        }

        // Cập nhật số lượt đánh giá
        if (ratingCount) {
            ratingCount.textContent = String(count);
        }

        // Hiện / ẩn Xem tất cả
        if (viewAllLink) {
            viewAllLink.hidden = count <= 3;
        }

        const myRating = data.danh_gia_cua_toi;

        // User đang có đánh giá
        if (myRating) {

            myRatingBadge.hidden = false;

            submitButton.innerHTML = `
                <i class="bi bi-send"></i>
                Cập nhật đánh giá
            `;

            commentInput.value = myRating.noi_dung_nhan_xet || "";

            const radio = ratingForm.querySelector(
                `input[name="so_sao"][value="${myRating.so_sao}"]`
            );

            if (radio) {
                radio.checked = true;
            }

        } else {

            // User đã xóa đánh giá
            myRatingBadge.hidden = true;

            submitButton.innerHTML = `
                <i class="bi bi-send"></i>
                Gửi đánh giá
            `;

            commentInput.value = "";

            ratingForm.querySelectorAll(
                'input[name="so_sao"]'
            ).forEach(function (radio) {
                radio.checked = false;
            });
        }

        renderRatingList(data.danh_sach_danh_gia);
    }


    // =========================
    // GỬI / CẬP NHẬT ĐÁNH GIÁ
    // =========================
    ratingForm.addEventListener("submit", async function (event) {

        event.preventDefault();

        const selectedRating = ratingForm.querySelector(
            'input[name="so_sao"]:checked'
        );

        if (!selectedRating) {
            showToast(
                "Vui lòng chọn số sao từ 1 đến 5.",
                "error"
            );
            return;
        }

        if (submitButton.disabled) {
            return;
        }

        submitButton.disabled = true;

        try {
            const response = await fetch("api/danh-gia.php", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-Requested-With": "XMLHttpRequest"
                },
                body: JSON.stringify({
                    hanh_dong: "luu",
                    ma_tai_lieu: maTaiLieu,
                    so_sao: Number(selectedRating.value),
                    noi_dung_nhan_xet: commentInput.value.trim()
                })
            });

            const data = await response.json();

            if (!response.ok || !data.thanh_cong) {
                throw new Error(
                    data.thong_bao || "Không thể lưu đánh giá."
                );
            }

            updateRatingUI(data.du_lieu);
            showToast(
                data.thong_bao || "Đã cập nhật đánh giá.",
                "success"
            );

        } catch (error) {
            console.error(error);

            showToast(
                error.message || "Có lỗi xảy ra, vui lòng thử lại.",
                "error"
            );
        } finally {
            submitButton.disabled = false;
        }
    });


    // =========================
    // XÓA ĐÁNH GIÁ
    // =========================
    if (ratingList) {

        ratingList.addEventListener("click", async function (event) {

            const deleteButton = event.target.closest(".js-rating-delete");

            if (!deleteButton) {
                return;
            }

            if (!confirm("Bạn có chắc muốn xóa đánh giá này?")) {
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

                updateRatingUI(data.du_lieu);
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
    }

});