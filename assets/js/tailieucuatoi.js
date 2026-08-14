document.addEventListener(
  "DOMContentLoaded",
  function () {
    const searchInput =
      document.getElementById(
        "mydocSearch"
      );

    const clearButton =
      document.getElementById(
        "mydocSearchClear"
      );

    const filterSelect =
      document.getElementById(
        "mydocFilter"
      );

    const documentArea =
      document.getElementById(
        "mydocDocumentArea"
      );

    if (
      !searchInput ||
      !clearButton ||
      !filterSelect ||
      !documentArea
    ) {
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
    | Tạo badge trạng thái
    |--------------------------------------------------------------------------
    */

    function renderStatus(status) {
      if (
        status === "cho_duyet"
      ) {
        return `
          <span class="status-badge pending">
              <i class="bi bi-clock-fill"></i>
              Chờ duyệt
          </span>
        `;
      }

      if (
        status === "da_duyet"
      ) {
        return `
          <span class="status-badge approved">
              <i class="bi bi-check-circle-fill"></i>
              Đã duyệt
          </span>
        `;
      }

      if (
        status === "tu_choi"
      ) {
        return `
          <span class="status-badge rejected">
              <i class="bi bi-x-circle-fill"></i>
              Bị từ chối
          </span>
        `;
      }

      return "";
    }

    /*
    |--------------------------------------------------------------------------
    | Tạo công tắc chia sẻ
    |--------------------------------------------------------------------------
    */

    function renderShareToggle(item) {
      if (
        item.trang_thai_duyet
        === "tu_choi"
      ) {
        return `
          <div class="share-toggle-placeholder"></div>
        `;
      }

      const isPublic =
        item.che_do_chia_se
        === "cong_khai";

      return `
        <div class="share-toggle-form">

            <button
                type="button"
                class="share-toggle"
                data-ma-tai-lieu="${item.ma_tai_lieu}"
            >

                <span class="share-toggle-label">
                    <i class="bi bi-globe2"></i>
                    Chia sẻ công khai
                </span>

                <span
                    class="switch ${
                      isPublic
                        ? "on"
                        : ""
                    }"
                >
                    <span class="dot"></span>
                </span>

            </button>

        </div>
      `;
    }

    /*
    |--------------------------------------------------------------------------
    | Render card
    |--------------------------------------------------------------------------
    */

    function renderDocumentCard(item) {
      let ratingText =
        "Chưa có đánh giá";

      if (
        item.diem_trung_binh
        !== null
      ) {
        ratingText =
          item.diem_trung_binh
          + "/5 ("
          + item.so_luot_danh_gia
          + ")";
      }

      const href =
        "tailieu.php?id="
        + encodeURIComponent(
          item.ma_tai_lieu
        )
        + "&from=mydoc";

      return `
        <div
            class="mydoc-item"
            data-href="${href}"
        >

            <div class="mydoc-file-box">

                <div class="mydoc-file-icon">
                    ${escapeHtml(
                      item.dinh_dang_file
                    )}
                </div>

            </div>

            <div class="mydoc-content">

                <div class="mydoc-title">
                    ${escapeHtml(
                      item.ten_tai_lieu
                    )}
                </div>

                <div class="mydoc-meta">
                    ${escapeHtml(
                      item.ma_hoc_phan_truong
                    )}
                    -
                    ${escapeHtml(
                      item.ten_hoc_phan
                    )}
                </div>

                <div class="mydoc-meta">
                    ${escapeHtml(
                      item.ten_loai_tai_lieu
                    )}
                    •
                    ${escapeHtml(
                      item.dinh_dang_file
                    )}
                    •
                    ${formatFileSize(
                      item.kich_thuoc_file
                    )}
                </div>

                <div class="mydoc-meta">
                    Ngày đăng:
                    ${escapeHtml(
                      item.ngay_tai_len
                    )}
                </div>

                <div class="mydoc-stats-line">

                    <span>
                        <i class="bi bi-eye"></i>
                        ${Number(
                          item.luot_xem
                        ) || 0}
                    </span>

                    <span>
                        <i class="bi bi-download"></i>
                        ${Number(
                          item.luot_tai
                        ) || 0}
                    </span>

                    <span>
                        <i class="bi bi-star-fill"></i>
                        ${escapeHtml(
                          ratingText
                        )}
                    </span>

                </div>

            </div>

            <div class="mydoc-side">

                <div class="mydoc-status-group">

                    ${renderShareToggle(
                      item
                    )}

                    ${renderStatus(
                      item.trang_thai_duyet
                    )}

                </div>

            </div>

        </div>
      `;
    }

    /*
    |--------------------------------------------------------------------------
    | Loading
    |--------------------------------------------------------------------------
    */

    function showLoading() {
      documentArea.innerHTML = `
        <div class="mydoc-search-loading">
            <i class="bi bi-arrow-repeat"></i>
            <span>Đang tìm tài liệu...</span>
        </div>
      `;
    }

    /*
    |--------------------------------------------------------------------------
    | Gọi API tìm kiếm + lọc
    |--------------------------------------------------------------------------
    */

    async function loadDocuments() {
      const keyword =
        searchInput.value.trim();

      const filter =
        filterSelect.value;

      /*
       * Hủy request cũ nếu
       * người dùng tiếp tục gõ.
       */
      if (currentRequest) {
        currentRequest.abort();
      }

      currentRequest =
        new AbortController();

      showLoading();

      const params =
        new URLSearchParams({
          q: keyword,
          loc: filter,
        });

      try {
        const response =
          await fetch(
            "api/tim-kiem-tai-lieu-cua-toi.php?"
              + params.toString(),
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
            data.thong_bao
            || "Không thể tải danh sách tài liệu."
          );
        }

        const documents =
          data.du_lieu
            ?.tai_lieu || [];

        if (
          documents.length === 0
        ) {
          documentArea.innerHTML = `
            <div class="empty">
                Bạn chưa có tài liệu phù hợp.
            </div>
          `;

          return;
        }

        documentArea.innerHTML = `
          <div class="mydoc-list">
              ${documents
                .map(
                  renderDocumentCard
                )
                .join("")}
          </div>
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
              ${escapeHtml(
                error.message
                || "Có lỗi xảy ra."
              )}
          </div>
        `;
      } finally {
        currentRequest = null;
      }
    }

    /*
    |--------------------------------------------------------------------------
    | Tìm kiếm realtime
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
              loadDocuments();
            },
            300
          );
      }
    );

    /*
    |--------------------------------------------------------------------------
    | Xóa từ khóa
    |--------------------------------------------------------------------------
    */

    clearButton.addEventListener(
      "click",
      function () {
        searchInput.value = "";

        clearButton.hidden = true;

        searchInput.focus();

        loadDocuments();
      }
    );

    /*
    |--------------------------------------------------------------------------
    | Đổi bộ lọc không reload
    |--------------------------------------------------------------------------
    */

    filterSelect.addEventListener(
      "change",
      function () {
        loadDocuments();
      }
    );

    /*
    |--------------------------------------------------------------------------
    | CLICK CARD + TOGGLE
    | Dùng event delegation để card AJAX mới vẫn hoạt động
    |--------------------------------------------------------------------------
    */

    documentArea.addEventListener(
      "click",
      async function (event) {
        /*
        |--------------------------------------------------------------------------
        | Toggle chia sẻ
        |--------------------------------------------------------------------------
        */

        const shareButton =
          event.target.closest(
            ".share-toggle"
          );

        if (shareButton) {
          event.preventDefault();
          event.stopPropagation();

          if (
            shareButton.disabled
          ) {
            return;
          }

          const switchElement =
            shareButton.querySelector(
              ".switch"
            );

          const maTaiLieu =
            shareButton.dataset
              .maTaiLieu;

          shareButton.disabled = true;

          try {
            const response =
              await fetch(
                "api/doi-che-do-chia-se.php",
                {
                  method: "POST",

                  headers: {
                    "Content-Type":
                      "application/json",
                    Accept:
                      "application/json",
                  },

                  body:
                    JSON.stringify({
                      ma_tai_lieu:
                        maTaiLieu,
                    }),
                }
              );

            const responseText =
              await response.text();

            console.log(
              "API trả về:",
              responseText
            );

            let data;

            try {
              data =
                JSON.parse(
                  responseText
                );
            } catch (error) {
              throw new Error(
                "API không trả về JSON hợp lệ."
              );
            }

            if (
              !response.ok ||
              !data.thanh_cong
            ) {
              throw new Error(
                data.thong_bao
                || "Không thể đổi chế độ chia sẻ."
              );
            }

            if (
              data.che_do_chia_se
              === "cong_khai"
            ) {
              switchElement
                .classList
                .add("on");
            } else {
              switchElement
                .classList
                .remove("on");
            }
          } catch (error) {
            showToast(
                error.message || "Có lỗi xảy ra, vui lòng thử lại.",
                "error"
            );
          } finally {
            shareButton.disabled =
              false;
          }

          return;
        }

        /*
        |--------------------------------------------------------------------------
        | Click card
        |--------------------------------------------------------------------------
        */

        const card =
          event.target.closest(
            ".mydoc-item"
          );

        if (!card) {
          return;
        }

        if (
          event.target.closest(
            "button"
          ) ||
          event.target.closest(
            "form"
          ) ||
          event.target.closest("a")
        ) {
          return;
        }

        if (card.dataset.href) {
          window.location.href =
            card.dataset.href;
        }
      }
    );
  }
);