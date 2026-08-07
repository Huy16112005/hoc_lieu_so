document.addEventListener("DOMContentLoaded", function () {
  const adminLayout = document.getElementById("adminLayout");
  const sidebarCollapse = document.getElementById(
    "adminSidebarCollapse"
  );
  const sidebarToggle = document.getElementById(
    "adminSidebarToggle"
  );

  if (!adminLayout) {
    return;
  }

  /*
  |--------------------------------------------------------------------------
  | Tạo overlay cho màn hình nhỏ
  |--------------------------------------------------------------------------
  */
  const sidebarOverlay = document.createElement("div");

  sidebarOverlay.className = "admin-sidebar-overlay";
  sidebarOverlay.id = "adminSidebarOverlay";

  document.body.appendChild(sidebarOverlay);

  /*
  |--------------------------------------------------------------------------
  | Khôi phục trạng thái sidebar trên máy tính
  |--------------------------------------------------------------------------
  */
  const savedSidebarState = localStorage.getItem(
    "adminSidebarCollapsed"
  );

  if (
    savedSidebarState === "true"
    && window.innerWidth > 900
  ) {
    adminLayout.classList.add("sidebar-collapsed");
  }

  /*
  |--------------------------------------------------------------------------
  | Thu gọn hoặc mở rộng sidebar trên máy tính
  |--------------------------------------------------------------------------
  */
  if (sidebarCollapse) {
    sidebarCollapse.addEventListener("click", function () {
      if (window.innerWidth <= 900) {
        return;
      }

      adminLayout.classList.toggle("sidebar-collapsed");

      const isCollapsed = adminLayout.classList.contains(
        "sidebar-collapsed"
      );

      localStorage.setItem(
        "adminSidebarCollapsed",
        isCollapsed ? "true" : "false"
      );

      const icon = sidebarCollapse.querySelector("i");

      if (icon) {
        icon.className = isCollapsed
          ? "bi bi-chevron-right"
          : "bi bi-chevron-left";
      }

      sidebarCollapse.setAttribute(
        "title",
        isCollapsed
          ? "Mở rộng thanh điều hướng"
          : "Thu gọn thanh điều hướng"
      );

      sidebarCollapse.setAttribute(
        "aria-label",
        isCollapsed
          ? "Mở rộng thanh điều hướng"
          : "Thu gọn thanh điều hướng"
      );
    });
  }

  /*
  |--------------------------------------------------------------------------
  | Mở sidebar trên điện thoại hoặc máy tính bảng
  |--------------------------------------------------------------------------
  */
  if (sidebarToggle) {
    sidebarToggle.addEventListener("click", function () {
      adminLayout.classList.add("sidebar-mobile-open");

      requestAnimationFrame(function () {
        sidebarOverlay.classList.add("show");
      });
    });
  }

  /*
  |--------------------------------------------------------------------------
  | Đóng sidebar mobile khi bấm overlay
  |--------------------------------------------------------------------------
  */
  sidebarOverlay.addEventListener("click", function () {
    closeMobileSidebar();
  });

  function closeMobileSidebar() {
    sidebarOverlay.classList.remove("show");

    setTimeout(function () {
      adminLayout.classList.remove(
        "sidebar-mobile-open"
      );
    }, 250);
  }

  /*
  |--------------------------------------------------------------------------
  | Đóng sidebar mobile khi bấm vào liên kết menu
  |--------------------------------------------------------------------------
  */
  document
    .querySelectorAll(
      ".admin-sidebar a:not(.admin-menu-dropdown-toggle)"
    )
    .forEach(function (link) {
      link.addEventListener("click", function () {
        if (window.innerWidth <= 900) {
          closeMobileSidebar();
        }
      });
    });

  /*
  |--------------------------------------------------------------------------
  | Xử lý menu con
  |--------------------------------------------------------------------------
  */
  document
    .querySelectorAll("[data-admin-submenu]")
    .forEach(function (button) {
      button.addEventListener("click", function () {
        const submenuId = button.getAttribute(
          "data-admin-submenu"
        );

        const submenu = document.getElementById(submenuId);

        if (!submenu) {
          return;
        }

        /*
         * Khi sidebar đang thu gọn, bấm mục có submenu
         * sẽ mở rộng sidebar trước.
         */
        if (
          adminLayout.classList.contains(
            "sidebar-collapsed"
          )
          && window.innerWidth > 900
        ) {
          adminLayout.classList.remove(
            "sidebar-collapsed"
          );

          localStorage.setItem(
            "adminSidebarCollapsed",
            "false"
          );

          const collapseIcon = sidebarCollapse
            ? sidebarCollapse.querySelector("i")
            : null;

          if (collapseIcon) {
            collapseIcon.className =
              "bi bi-chevron-left";
          }
        }

        const isOpen = submenu.classList.contains("open");

        submenu.classList.toggle("open", !isOpen);

        button.setAttribute(
          "aria-expanded",
          isOpen ? "false" : "true"
        );
      });
    });

  /*
  |--------------------------------------------------------------------------
  | Cập nhật khi thay đổi kích thước màn hình
  |--------------------------------------------------------------------------
  */
  window.addEventListener("resize", function () {
    if (window.innerWidth > 900) {
      sidebarOverlay.classList.remove("show");

      adminLayout.classList.remove(
        "sidebar-mobile-open"
      );

      const savedState = localStorage.getItem(
        "adminSidebarCollapsed"
      );

      if (savedState === "true") {
        adminLayout.classList.add(
          "sidebar-collapsed"
        );
      }
    } else {
      adminLayout.classList.remove(
        "sidebar-collapsed"
      );
    }
  });

  /*
  |--------------------------------------------------------------------------
  | Cập nhật icon ban đầu của nút thu gọn
  |--------------------------------------------------------------------------
  */
  if (sidebarCollapse) {
    const icon = sidebarCollapse.querySelector("i");

    const isCollapsed = adminLayout.classList.contains(
      "sidebar-collapsed"
    );

    if (icon) {
      icon.className = isCollapsed
        ? "bi bi-chevron-right"
        : "bi bi-chevron-left";
    }

    sidebarCollapse.setAttribute(
      "title",
      isCollapsed
        ? "Mở rộng thanh điều hướng"
        : "Thu gọn thanh điều hướng"
    );
  }

  /*
  |--------------------------------------------------------------------------
  | Đóng sidebar mobile bằng phím Escape
  |--------------------------------------------------------------------------
  */
  document.addEventListener("keydown", function (event) {
    if (
      event.key === "Escape"
      && adminLayout.classList.contains(
        "sidebar-mobile-open"
      )
    ) {
      closeMobileSidebar();
    }
  });
});

/*
|--------------------------------------------------------------------------
| CHI TIẾT TÀI LIỆU - DUYỆT VÀ TỪ CHỐI BẰNG AJAX
|--------------------------------------------------------------------------
*/
document.addEventListener("DOMContentLoaded", function () {
    const approveButton =
        document.getElementById("approveDocumentButton");

    const rejectModal =
        document.getElementById("rejectModal");

    const openRejectButton =
        document.getElementById("openRejectModal");

    const closeRejectButton =
        document.getElementById("closeRejectModal");

    const cancelRejectButton =
        document.getElementById("cancelRejectModal");

    const rejectForm =
        document.getElementById("rejectDocumentForm");

    const rejectTextarea =
        document.getElementById("ly_do_tu_choi");

    const rejectReasonCount =
        document.getElementById("rejectReasonCount");

    /*
    |--------------------------------------------------------------------------
    | Toast thông báo
    |--------------------------------------------------------------------------
    */
    function showAdminToast(message, type = "success") {
        document.querySelector(".admin-ajax-toast")?.remove();

        const toast = document.createElement("div");

        toast.className =
            `admin-ajax-toast admin-ajax-toast-${type}`;

        const icon = document.createElement("i");

        icon.className =
            type === "success"
                ? "bi bi-check-circle-fill"
                : "bi bi-exclamation-circle-fill";

        const text = document.createElement("span");
        text.textContent = message;

        toast.append(icon, text);
        document.body.appendChild(toast);

        requestAnimationFrame(function () {
            toast.classList.add("show");
        });

        window.setTimeout(function () {
            toast.classList.remove("show");

            window.setTimeout(function () {
                toast.remove();
            }, 250);
        }, 3000);
    }

    /*
    |--------------------------------------------------------------------------
    | Gửi JSON đến API
    |--------------------------------------------------------------------------
    */
    async function sendJson(url, payload) {
        const response = await fetch(url, {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-Requested-With": "XMLHttpRequest"
            },
            body: JSON.stringify(payload)
        });

        const responseText = await response.text();

        let data;

        try {
            data = JSON.parse(responseText);
        } catch (error) {
            console.error("API trả về:", responseText);

            throw new Error(
                "API không trả về dữ liệu JSON hợp lệ."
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
    | Cập nhật badge sau khi xử lý
    |--------------------------------------------------------------------------
    */
    function updateDocumentStatus(type) {
        const statusBadge = document.querySelector(
            ".admin-detail-banner .admin-status"
        );

        if (!statusBadge) {
            return;
        }

        if (type === "approved") {
            statusBadge.className =
                "admin-status admin-status-approved";

            statusBadge.innerHTML = `
                <i class="bi bi-check-circle-fill"></i>
                Đã duyệt
            `;
        } else {
            statusBadge.className =
                "admin-status admin-status-rejected";

            statusBadge.innerHTML = `
                <i class="bi bi-x-circle-fill"></i>
                Đã từ chối
            `;
        }

        document.querySelector(
            ".admin-review-panel"
        )?.remove();
    }

    /*
    |--------------------------------------------------------------------------
    | Duyệt tài liệu
    |--------------------------------------------------------------------------
    */
    approveButton?.addEventListener(
        "click",
        async function () {
            const maTaiLieu = Number(
                approveButton.dataset.maTaiLieu
            );

            if (!maTaiLieu) {
                showAdminToast(
                    "Không tìm thấy mã tài liệu.",
                    "error"
                );

                return;
            }

            if (
                !window.confirm(
                    "Bạn có chắc muốn duyệt tài liệu này?"
                )
            ) {
                return;
            }

            approveButton.disabled = true;

            try {
                const data = await sendJson(
                    "../api/admin/duyet-tai-lieu.php",
                    {
                        ma_tai_lieu: maTaiLieu
                    }
                );

                showAdminToast(
                    data.thong_bao,
                    "success"
                );

                updateDocumentStatus("approved");
            } catch (error) {
                showAdminToast(
                    error.message,
                    "error"
                );

                approveButton.disabled = false;
            }
        }
    );

    /*
    |--------------------------------------------------------------------------
    | Modal từ chối
    |--------------------------------------------------------------------------
    */
    function updateCharacterCount() {
        if (!rejectTextarea || !rejectReasonCount) {
            return;
        }

        rejectReasonCount.textContent =
            `${rejectTextarea.value.length}/1000`;
    }

    function openRejectModal() {
        if (!rejectModal) {
            return;
        }

        rejectModal.classList.add("show");
        rejectModal.setAttribute("aria-hidden", "false");

        document.body.classList.add(
            "admin-modal-open"
        );

        updateCharacterCount();

        window.setTimeout(function () {
            rejectTextarea?.focus();
        }, 50);
    }

    function closeRejectModal() {
        if (!rejectModal) {
            return;
        }

        rejectModal.classList.remove("show");
        rejectModal.setAttribute("aria-hidden", "true");

        document.body.classList.remove(
            "admin-modal-open"
        );
    }

    openRejectButton?.addEventListener(
        "click",
        openRejectModal
    );

    closeRejectButton?.addEventListener(
        "click",
        closeRejectModal
    );

    cancelRejectButton?.addEventListener(
        "click",
        closeRejectModal
    );

    rejectTextarea?.addEventListener(
        "input",
        updateCharacterCount
    );

    /*
    |--------------------------------------------------------------------------
    | Gửi từ chối bằng JSON
    |--------------------------------------------------------------------------
    */
    rejectForm?.addEventListener(
        "submit",
        async function (event) {
            event.preventDefault();

            const maTaiLieu = Number(
                openRejectButton?.dataset.maTaiLieu
            );

            const lyDo =
                rejectTextarea?.value.trim() ?? "";

            if (!maTaiLieu) {
                showAdminToast(
                    "Không tìm thấy mã tài liệu.",
                    "error"
                );

                return;
            }

            if (lyDo.length < 10) {
                showAdminToast(
                    "Lý do từ chối phải có ít nhất 10 ký tự.",
                    "error"
                );

                rejectTextarea?.focus();
                return;
            }

            const submitButton =
                rejectForm.querySelector(
                    ".admin-reject-confirm"
                );

            if (submitButton) {
                submitButton.disabled = true;
            }

            try {
                const data = await sendJson(
                    "../api/admin/tu-choi-tai-lieu.php",
                    {
                        ma_tai_lieu: maTaiLieu,
                        ly_do_tu_choi: lyDo
                    }
                );

                closeRejectModal();

                showAdminToast(
                    data.thong_bao,
                    "success"
                );

                updateDocumentStatus("rejected");
            } catch (error) {
                showAdminToast(
                    error.message,
                    "error"
                );

                if (submitButton) {
                    submitButton.disabled = false;
                }
            }
        }
    );

    rejectModal?.addEventListener(
        "click",
        function (event) {
            if (event.target === rejectModal) {
                closeRejectModal();
            }
        }
    );

    document.addEventListener(
        "keydown",
        function (event) {
            if (
                event.key === "Escape" &&
                rejectModal?.classList.contains("show")
            ) {
                closeRejectModal();
            }
        }
    );

    updateCharacterCount();
});