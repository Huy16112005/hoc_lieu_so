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

document.addEventListener("DOMContentLoaded", function () {
    const modal = document.getElementById("rejectModal");
    const openButton = document.getElementById("openRejectModal");
    const closeButton = document.getElementById("closeRejectModal");
    const cancelButton = document.getElementById("cancelRejectModal");

    if (!modal || !openButton) {
        return;
    }

    function openModal() {
        modal.classList.add("show");
        document.body.classList.add("admin-modal-open");

        const textarea = modal.querySelector("textarea");

        if (textarea) {
            textarea.focus();
        }
    }

    function closeModal() {
        modal.classList.remove("show");
        document.body.classList.remove("admin-modal-open");
    }

    openButton.addEventListener("click", openModal);

    closeButton?.addEventListener("click", closeModal);
    cancelButton?.addEventListener("click", closeModal);

    modal.addEventListener("click", function (event) {
        if (event.target === modal) {
            closeModal();
        }
    });

    document.addEventListener("keydown", function (event) {
        if (event.key === "Escape") {
            closeModal();
        }
    });
});

// trang chi tiết tài liệu
document.addEventListener("DOMContentLoaded", function () {
    const rejectModal = document.getElementById("rejectModal");
    const openRejectButton =
        document.getElementById("openRejectModal");
    const closeRejectButton =
        document.getElementById("closeRejectModal");
    const cancelRejectButton =
        document.getElementById("cancelRejectModal");
    const rejectTextarea =
        document.getElementById("ly_do_tu_choi");
    const rejectReasonCount =
        document.getElementById("rejectReasonCount");

    if (!rejectModal) {
        return;
    }

    function updateCharacterCount() {
        if (!rejectTextarea || !rejectReasonCount) {
            return;
        }

        rejectReasonCount.textContent =
            `${rejectTextarea.value.length}/1000`;
    }

    function openRejectModal() {
        rejectModal.classList.add("show");
        rejectModal.setAttribute("aria-hidden", "false");
        document.body.classList.add("admin-modal-open");

        window.setTimeout(function () {
            rejectTextarea?.focus();
        }, 50);

        updateCharacterCount();
    }

    function closeRejectModal() {
        rejectModal.classList.remove("show");
        rejectModal.setAttribute("aria-hidden", "true");
        document.body.classList.remove("admin-modal-open");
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

    rejectModal.addEventListener("click", function (event) {
        if (event.target === rejectModal) {
            closeRejectModal();
        }
    });

    document.addEventListener("keydown", function (event) {
        if (
            event.key === "Escape"
            && rejectModal.classList.contains("show")
        ) {
            closeRejectModal();
        }
    });

    if (rejectModal.classList.contains("show")) {
        document.body.classList.add("admin-modal-open");
        updateCharacterCount();
    }
});
// xong 