document.addEventListener("DOMContentLoaded", function () {
    const notificationButton =
        document.getElementById("notificationButton");

    const notificationDropdown =
        document.getElementById(
            "notificationDropdown"
        );

    const notificationCount =
        document.getElementById("notificationCount");

    const notificationList =
        document.getElementById("notificationList");

    const markAllButton =
        document.getElementById(
            "markAllNotificationsRead"
        );

    /*
    |--------------------------------------------------------------------------
    | Nếu chưa đăng nhập hoặc trang không có chuông thì dừng
    |--------------------------------------------------------------------------
    */
    if (
        !notificationButton ||
        !notificationDropdown ||
        !notificationCount ||
        !notificationList
    ) {
        return;
    }

    let danhSachThongBao = [];
    let soThongBaoChuaDoc = 0;
    let daTaiThongBao = false;

    /*
    |--------------------------------------------------------------------------
    | Chống chèn HTML từ dữ liệu server
    |--------------------------------------------------------------------------
    */
    function escapeHtml(value) {
        const element = document.createElement("div");

        element.textContent = value ?? "";

        return element.innerHTML;
    }

    /*
    |--------------------------------------------------------------------------
    | Định dạng thời gian tương đối
    |--------------------------------------------------------------------------
    */
    function formatNotificationTime(dateString) {
        const date = new Date(
            dateString.replace(" ", "T")
        );

        if (Number.isNaN(date.getTime())) {
            return dateString;
        }

        const seconds = Math.floor(
            (Date.now() - date.getTime()) / 1000
        );

        if (seconds < 60) {
            return "Vừa xong";
        }

        const minutes = Math.floor(seconds / 60);

        if (minutes < 60) {
            return `${minutes} phút trước`;
        }

        const hours = Math.floor(minutes / 60);

        if (hours < 24) {
            return `${hours} giờ trước`;
        }

        const days = Math.floor(hours / 24);

        if (days < 7) {
            return `${days} ngày trước`;
        }

        return date.toLocaleDateString("vi-VN");
    }

    /*
    |--------------------------------------------------------------------------
    | Cập nhật số đỏ trên chuông
    |--------------------------------------------------------------------------
    */
    function updateNotificationCount() {
        if (soThongBaoChuaDoc > 0) {
            notificationCount.hidden = false;

            notificationCount.textContent =
                soThongBaoChuaDoc > 99
                    ? "99+"
                    : String(soThongBaoChuaDoc);
        } else {
            notificationCount.hidden = true;
            notificationCount.textContent = "0";
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Render danh sách thông báo
    |--------------------------------------------------------------------------
    */
    function renderNotifications() {
        if (danhSachThongBao.length === 0) {
            notificationList.innerHTML = `
                <div class="notification-empty">
                    <i class="bi bi-bell"></i>
                    <p>Bạn chưa có thông báo nào.</p>
                </div>
            `;

            return;
        }

        notificationList.innerHTML =
            danhSachThongBao
                .map(function (thongBao) {
                    const laDuocDuyet =
                        thongBao.loai_thong_bao ===
                        "tai_lieu_duoc_duyet";

                    const lopChuaDoc =
                        thongBao.da_doc
                            ? ""
                            : "unread";

                    return `
                        <button
                            type="button"
                            class="notification-item ${lopChuaDoc}"
                            data-ma-thong-bao="${thongBao.ma_thong_bao}"
                            data-ma-tai-lieu="${thongBao.ma_tai_lieu ?? ""}"
                        >
                            <span
                                class="notification-item-icon ${
                                    laDuocDuyet
                                        ? "approved"
                                        : "rejected"
                                }"
                            >
                                <i
                                    class="bi ${
                                        laDuocDuyet
                                            ? "bi-check-circle-fill"
                                            : "bi-x-circle-fill"
                                    }"
                                ></i>
                            </span>

                            <span class="notification-item-content">
                                <strong>
                                    ${escapeHtml(
                                        thongBao.tieu_de
                                    )}
                                </strong>

                                <span>
                                    ${escapeHtml(
                                        thongBao.noi_dung
                                    )}
                                </span>

                                <time>
                                    ${formatNotificationTime(
                                        thongBao.ngay_tao
                                    )}
                                </time>
                            </span>

                            ${
                                thongBao.da_doc
                                    ? ""
                                    : `
                                        <span
                                            class="notification-unread-dot"
                                        ></span>
                                    `
                            }
                        </button>
                    `;
                })
                .join("");
    }

    /*
    |--------------------------------------------------------------------------
    | Gửi POST JSON tới API thông báo
    |--------------------------------------------------------------------------
    */
    async function sendNotificationAction(payload) {
        const response = await fetch(
            "api/thong-bao.php",
            {
                method: "POST",
                headers: {
                    "Content-Type":
                        "application/json",

                    "X-Requested-With":
                        "XMLHttpRequest"
                },
                body: JSON.stringify(payload)
            }
        );

        const responseText = await response.text();

        let data;

        try {
            data = JSON.parse(responseText);
        } catch (error) {
            console.error(
                "API thông báo trả về:",
                responseText
            );

            throw new Error(
                "API thông báo không trả về JSON hợp lệ."
            );
        }

        if (!response.ok || !data.thanh_cong) {
            throw new Error(
                data.thong_bao ||
                "Không thể thực hiện thao tác."
            );
        }

        return data;
    }

    /*
    |--------------------------------------------------------------------------
    | Lấy thông báo từ API
    |--------------------------------------------------------------------------
    */
    async function loadNotifications() {
        notificationList.innerHTML = `
            <div class="notification-loading">
                Đang tải thông báo...
            </div>
        `;

        try {
            const response = await fetch(
                "api/thong-bao.php",
                {
                    method: "GET",
                    headers: {
                        "X-Requested-With":
                            "XMLHttpRequest"
                    }
                }
            );

            const responseText =
                await response.text();

            let data;

            try {
                data = JSON.parse(responseText);
            } catch (error) {
                console.error(
                    "API thông báo trả về:",
                    responseText
                );

                throw new Error(
                    "API thông báo không trả về JSON hợp lệ."
                );
            }

            if (
                !response.ok ||
                !data.thanh_cong
            ) {
                throw new Error(
                    data.thong_bao ||
                    "Không thể tải thông báo."
                );
            }

            danhSachThongBao =
                data.du_lieu.danh_sach ?? [];

            soThongBaoChuaDoc = Number(
                data.du_lieu.so_chua_doc ?? 0
            );

            daTaiThongBao = true;

            updateNotificationCount();
            renderNotifications();
        } catch (error) {
            console.error(error);

            notificationList.innerHTML = `
                <div class="notification-empty">
                    <i class="bi bi-exclamation-circle"></i>
                    <p>Không thể tải thông báo.</p>
                </div>
            `;
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Mở hoặc đóng dropdown
    |--------------------------------------------------------------------------
    */
    notificationButton.addEventListener(
        "click",
        async function (event) {
            event.stopPropagation();

            const dangDong =
                notificationDropdown.hidden;

            notificationDropdown.hidden =
                !dangDong;

            notificationButton.setAttribute(
                "aria-expanded",
                dangDong ? "true" : "false"
            );

            if (dangDong && !daTaiThongBao) {
                await loadNotifications();
            }
        }
    );

    /*
    |--------------------------------------------------------------------------
    | Bấm vào một thông báo
    |--------------------------------------------------------------------------
    */
    notificationList.addEventListener(
        "click",
        async function (event) {
            const notificationItem =
                event.target.closest(
                    ".notification-item"
                );

            if (!notificationItem) {
                return;
            }

            const maThongBao = Number(
                notificationItem.dataset.maThongBao
            );

            const maTaiLieu = Number(
                notificationItem.dataset.maTaiLieu
            );

            const thongBaoTrongDanhSach =
                danhSachThongBao.find(
                    function (thongBao) {
                        return (
                            Number(
                                thongBao.ma_thong_bao
                            ) === maThongBao
                        );
                    }
                );

            try {
                await sendNotificationAction({
                    hanh_dong: "doc_mot",
                    ma_thong_bao: maThongBao
                });

                if (
                    thongBaoTrongDanhSach &&
                    !thongBaoTrongDanhSach.da_doc
                ) {
                    thongBaoTrongDanhSach.da_doc = true;

                    soThongBaoChuaDoc = Math.max(
                        0,
                        soThongBaoChuaDoc - 1
                    );

                    updateNotificationCount();
                    renderNotifications();
                }

                if (maTaiLieu > 0) {
                    window.location.href =
                        `tailieu.php?id=${maTaiLieu}` +
                        "&from=notification";
                }
            } catch (error) {
                console.error(error);
            }
        }
    );

    /*
    |--------------------------------------------------------------------------
    | Đánh dấu tất cả là đã đọc
    |--------------------------------------------------------------------------
    */
    markAllButton?.addEventListener(
        "click",
        async function (event) {
            event.stopPropagation();

            if (soThongBaoChuaDoc <= 0) {
                return;
            }

            markAllButton.disabled = true;

            try {
                await sendNotificationAction({
                    hanh_dong: "doc_tat_ca"
                });

                soThongBaoChuaDoc = 0;

                danhSachThongBao =
                    danhSachThongBao.map(
                        function (thongBao) {
                            return {
                                ...thongBao,
                                da_doc: true
                            };
                        }
                    );

                updateNotificationCount();
                renderNotifications();
            } catch (error) {
                console.error(error);
            } finally {
                markAllButton.disabled = false;
            }
        }
    );

    /*
    |--------------------------------------------------------------------------
    | Đóng khi bấm ra ngoài
    |--------------------------------------------------------------------------
    */
    document.addEventListener(
        "click",
        function (event) {
            if (
                !event.target.closest(
                    ".notification-wrapper"
                )
            ) {
                notificationDropdown.hidden = true;

                notificationButton.setAttribute(
                    "aria-expanded",
                    "false"
                );
            }
        }
    );

    /*
    |--------------------------------------------------------------------------
    | Đóng bằng Escape
    |--------------------------------------------------------------------------
    */
    document.addEventListener(
        "keydown",
        function (event) {
            if (event.key === "Escape") {
                notificationDropdown.hidden = true;

                notificationButton.setAttribute(
                    "aria-expanded",
                    "false"
                );
            }
        }
    );

    /*
    |--------------------------------------------------------------------------
    | Tải số chưa đọc ngay khi trang mở
    |--------------------------------------------------------------------------
    */
    loadNotifications();
});