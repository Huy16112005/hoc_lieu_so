document.addEventListener("DOMContentLoaded", function () {
    const searchForm = document.getElementById("courseSearchForm");
    const searchInput = document.getElementById("courseSearchInput");
    const clearButton = document.getElementById("courseSearchClear");
    const listArea = document.getElementById("courseListArea");

    if (!searchForm || !searchInput || !listArea) {
        return;
    }

    let debounceTimer = null;
    let currentRequest = null;

    /*
    |--------------------------------------------------------------------------
    | Escape HTML
    |--------------------------------------------------------------------------
    */

    function escapeHtml(value) {
        return String(value ?? "")
            .replaceAll("&", "&amp;")
            .replaceAll("<", "&lt;")
            .replaceAll(">", "&gt;")
            .replaceAll('"', "&quot;")
            .replaceAll("'", "&#039;");
    }

    /*
    |--------------------------------------------------------------------------
    | Render một dòng học phần
    |--------------------------------------------------------------------------
    */

    function renderCourseRow(item) {
        const detailUrl =
            "hocphan.php?id=" + encodeURIComponent(item.ma_hoc_phan);

        return `
            <div
                class="course-row"
                data-href="${detailUrl}"
                tabindex="0"
                role="link"
            >
                <div class="course-left">
                    <div class="folder">
                        <i class="bi bi-folder2-open"></i>
                    </div>
                    <div>
                        <div class="course-name">
                            ${escapeHtml(item.ten_hoc_phan)}
                            <span class="badge">
                                ${item.so_tai_lieu} tài liệu
                            </span>
                        </div>
                        <div class="course-code">
                            Mã học phần:
                            ${escapeHtml(item.ma_hoc_phan_truong)}
                        </div>
                    </div>
                </div>

                <a href="${detailUrl}" class="view-link">
                    Xem học liệu
                </a>
            </div>
        `;
    }

    /*
    |--------------------------------------------------------------------------
    | Loading
    |--------------------------------------------------------------------------
    */

    function showLoading() {
        listArea.innerHTML = `
            <div class="hocphan-search-loading">
                <i class="bi bi-arrow-repeat"></i>
                <span>Đang tìm học phần...</span>
            </div>
        `;
    }

    /*
    |--------------------------------------------------------------------------
    | Gọi API tìm kiếm
    |--------------------------------------------------------------------------
    */

    async function loadCourses() {
        const keyword = searchInput.value.trim();

        // Hủy request cũ nếu người dùng tiếp tục gõ
        if (currentRequest) {
            currentRequest.abort();
        }

        currentRequest = new AbortController();

        showLoading();

        const params = new URLSearchParams({ q: keyword });

        // Cập nhật URL trên thanh địa chỉ mà không tải lại trang
        const newUrl =
            window.location.pathname +
            (keyword ? "?q=" + encodeURIComponent(keyword) : "");
        window.history.replaceState(null, "", newUrl);

        try {
            const response = await fetch(
                "api/tim-kiem-danh-sach-hocphan.php?" + params.toString(),
                {
                    method: "GET",
                    headers: {
                        Accept: "application/json",
                        "X-Requested-With": "XMLHttpRequest"
                    },
                    signal: currentRequest.signal
                }
            );

            const data = await response.json();

            if (!response.ok || !data.thanh_cong) {
                throw new Error(
                    data.thong_bao || "Không thể tải danh sách học phần."
                );
            }

            const courses = data.du_lieu.hoc_phan || [];

            if (courses.length === 0) {
                listArea.innerHTML = `
                    <div class="empty">
                        Không tìm thấy học phần phù hợp.
                    </div>
                `;
                return;
            }

            listArea.innerHTML = courses.map(renderCourseRow).join("");
        } catch (error) {
            if (error.name === "AbortError") {
                return;
            }

            console.error(error);

            listArea.innerHTML = `
                <div class="empty">
                    ${escapeHtml(error.message) || "Có lỗi xảy ra."}
                </div>
            `;
        } finally {
            currentRequest = null;
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Gõ đến đâu tìm đến đó
    |--------------------------------------------------------------------------
    */

    searchInput.addEventListener("input", function () {
        if (clearButton) {
            clearButton.hidden = this.value.length === 0;
        }

        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(loadCourses, 300);
    });

    /*
    |--------------------------------------------------------------------------
    | Nhấn Enter trong ô tìm kiếm -> không load lại trang
    |--------------------------------------------------------------------------
    */

    searchForm.addEventListener("submit", function (event) {
        event.preventDefault();
        clearTimeout(debounceTimer);
        loadCourses();
    });

    /*
    |--------------------------------------------------------------------------
    | Nút X xóa từ khóa
    |--------------------------------------------------------------------------
    */

    if (clearButton) {
        clearButton.addEventListener("click", function () {
            searchInput.value = "";
            clearButton.hidden = true;
            searchInput.focus();
            loadCourses();
        });
    }

    /*
    |--------------------------------------------------------------------------
    | Click / bàn phím để mở học phần (event delegation, áp dụng cho cả
    | các dòng vừa được render lại bằng AJAX)
    |--------------------------------------------------------------------------
    */

    listArea.addEventListener("click", function (event) {
        const row = event.target.closest(".course-row[data-href]");

        if (!row) {
            return;
        }

        // Nếu người dùng bấm trực tiếp vào liên kết thì để liên kết tự xử lý
        if (event.target.closest("a")) {
            return;
        }

        window.location.href = row.dataset.href;
    });

    listArea.addEventListener("keydown", function (event) {
        const row = event.target.closest(".course-row[data-href]");

        if (!row) {
            return;
        }

        if (event.key === "Enter" || event.key === " ") {
            event.preventDefault();
            window.location.href = row.dataset.href;
        }
    });
});