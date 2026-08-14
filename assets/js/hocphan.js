document.addEventListener(
  "DOMContentLoaded",
  function () {
    const searchBox =
      document.querySelector(
        ".hocphan-search"
      );

    const searchInput =
      document.getElementById(
        "hocphanSearch"
      );

    const clearButton =
      document.getElementById(
        "hocphanSearchClear"
      );

    const documentArea =
      document.getElementById(
        "hocphanDocumentArea"
      );

    if (
      !searchBox ||
      !searchInput ||
      !documentArea
    ) {
      return;
    }

    const maHocPhan =
      searchBox.dataset.maHocPhan;

    let debounceTimer = null;

    let currentPage = 1;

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
    | Format kích thước file
    |--------------------------------------------------------------------------
    */

    function formatFileSize(bytes) {
      const size =
        Number(bytes) || 0;

      if (size >= 1048576) {
        return (
          Math.round(
            (size / 1048576) * 10
          ) /
            10 +
          " MB"
        );
      }

      return (
        Math.round(
          (size / 1024) * 10
        ) /
          10 +
        " KB"
      );
    }

    /*
    |--------------------------------------------------------------------------
    | Render một card
    |--------------------------------------------------------------------------
    */

    function renderDocumentCard(item) {
      let ratingText =
        "Chưa có đánh giá";

      if (
        item.diem_trung_binh !== null
      ) {
        ratingText =
          item.diem_trung_binh +
          "/5 (" +
          item.so_luot_danh_gia +
          ")";
      }

      const detailUrl =
        "tailieu.php?id=" +
        encodeURIComponent(
          item.ma_tai_lieu
        );

      return `
        <div class="document-card">

            <a
                href="${detailUrl}"
                class="document-preview"
            >
                <div class="preview-paper">
                    <div class="preview-icon">
                        ${escapeHtml(
                          item.dinh_dang_file
                        )}
                    </div>
                </div>
            </a>

            <div class="document-card-body">

                <a
                    href="${detailUrl}"
                    class="document-card-title"
                >
                    ${escapeHtml(
                      item.ten_tai_lieu
                    )}
                </a>

                <div class="document-card-subtitle">
                    ${escapeHtml(
                      item.ten_loai_tai_lieu
                    )}
                </div>

                <div class="document-card-meta">
                    ${escapeHtml(
                      item.dinh_dang_file
                    )}
                    •
                    ${formatFileSize(
                      item.kich_thuoc_file
                    )}
                </div>

                <div class="document-card-meta">
                    Người đăng:
                    ${escapeHtml(
                      item.ho_ten
                    )}
                </div>

                <div class="document-date">
                    <i class="bi bi-calendar3"></i>

                    <span>
                        ${escapeHtml(
                          item.ngay_tai_len
                        )}
                    </span>
                </div>

                <div class="document-rating">
                    <i class="bi bi-star-fill"></i>

                    ${escapeHtml(
                      ratingText
                    )}
                </div>

            </div>
        </div>
      `;
    }

    /*
    |--------------------------------------------------------------------------
    | Render pagination
    |--------------------------------------------------------------------------
    */

    function renderPagination(
      current,
      total
    ) {
      if (total <= 1) {
        return "";
      }

      let html =
        '<div class="pagination">';

      for (
        let page = 1;
        page <= total;
        page++
      ) {
        html += `
          <a
              href="#"
              class="hocphan-page-link ${
                page === current
                  ? "active"
                  : ""
              }"
              data-page="${page}"
          >
              ${page}
          </a>
        `;
      }

      html += "</div>";

      return html;
    }

    /*
    |--------------------------------------------------------------------------
    | Loading
    |--------------------------------------------------------------------------
    */

    function showLoading() {
      documentArea.innerHTML = `
        <div class="hocphan-search-loading">
            <i class="bi bi-arrow-repeat"></i>
            <span>Đang tìm tài liệu...</span>
        </div>
      `;
    }

    /*
    |--------------------------------------------------------------------------
    | Gọi API
    |--------------------------------------------------------------------------
    */

    async function loadDocuments(
      page = 1
    ) {
      currentPage = page;

      const keyword =
        searchInput.value.trim();

      /*
       * Hủy request cũ nếu người dùng
       * tiếp tục gõ.
       */
      if (currentRequest) {
        currentRequest.abort();
      }

      currentRequest =
        new AbortController();

      showLoading();

      const params =
        new URLSearchParams({
          id: maHocPhan,
          q: keyword,
          page: String(page),
        });

      try {
        const response =
          await fetch(
            "api/tim-kiem-hocphan.php?" +
              params.toString(),
            {
              method: "GET",

              headers: {
                Accept:
                  "application/json",
                "X-Requested-With":
                  "XMLHttpRequest",
              },

              signal:
                currentRequest.signal,
            }
          );

        const data =
          await response.json();

        if (
          !response.ok ||
          !data.thanh_cong
        ) {
          throw new Error(
            data.thong_bao ||
              "Không thể tải danh sách tài liệu."
          );
        }

        const documents =
          data.du_lieu
            .tai_lieu || [];

        const pagination =
          data.du_lieu
            .phan_trang;

        currentPage =
          pagination
            .trang_hien_tai;

        if (
          documents.length === 0
        ) {
          documentArea.innerHTML = `
            <div class="empty">
                Không tìm thấy học liệu phù hợp.
            </div>
          `;

          return;
        }

        const cards =
          documents
            .map(
              renderDocumentCard
            )
            .join("");

        documentArea.innerHTML = `
          <div class="document-grid">
              ${cards}
          </div>

          ${renderPagination(
            pagination
              .trang_hien_tai,
            pagination
              .tong_so_trang
          )}
        `;
      } catch (error) {
        if (
          error.name ===
          "AbortError"
        ) {
          return;
        }

        console.error(error);

        documentArea.innerHTML = `
          <div class="empty">
              ${
                escapeHtml(
                  error.message
                ) ||
                "Có lỗi xảy ra."
              }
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

    searchInput.addEventListener(
      "input",
      function () {
        clearTimeout(
          debounceTimer
        );

        clearButton.hidden =
          this.value.length === 0;

        debounceTimer =
          setTimeout(
            function () {
              loadDocuments(1);
            },
            300
          );
      }
    );

    /*
    |--------------------------------------------------------------------------
    | Nút X
    |--------------------------------------------------------------------------
    */

    clearButton.addEventListener(
      "click",
      function () {
        searchInput.value = "";

        clearButton.hidden = true;

        searchInput.focus();

        loadDocuments(1);
      }
    );

    /*
    |--------------------------------------------------------------------------
    | Pagination AJAX
    |--------------------------------------------------------------------------
    */

    documentArea.addEventListener(
      "click",
      function (event) {
        const pageLink =
          event.target.closest(
            ".hocphan-page-link"
          );

        if (!pageLink) {
          return;
        }

        event.preventDefault();

        const page =
          parseInt(
            pageLink.dataset.page,
            10
          );

        if (
          Number.isNaN(page)
        ) {
          return;
        }

        loadDocuments(page);
      }
    );
  }
);