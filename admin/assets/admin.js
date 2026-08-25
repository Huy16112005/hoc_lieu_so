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

/*
|--------------------------------------------------------------------------
| Khóa / Mở khóa tài khoản người dùng (trang nguoidung.php)
|--------------------------------------------------------------------------
*/
document.addEventListener("DOMContentLoaded", function () {
    function showToastFallback(message, type) {
        if (typeof showAdminToast === "function") {
            showAdminToast(message, type);
        } else {
            alert(message);
        }
    }

    function attachToggleUserStatusHandler(button) {
        button.addEventListener("click", async function () {
                const maNguoiDung = button.getAttribute(
                    "data-ma-nguoi-dung"
                );

                const trangThaiMoi = button.getAttribute(
                    "data-trang-thai-moi"
                );

                const tenNguoiDung = button.getAttribute(
                    "data-ten-nguoi-dung"
                );

                const hanhDong =
                    trangThaiMoi === "bi_khoa" ? "khóa" : "mở khóa";

                const xacNhan = window.confirm(
                    `Bạn có chắc chắn muốn ${hanhDong} tài khoản "${tenNguoiDung}"?`
                );

                if (!xacNhan) {
                    return;
                }

                button.disabled = true;

                try {
                    const response = await fetch(
                        "../api/admin/doi-trang-thai-nguoi-dung.php",
                        {
                            method: "POST",
                            headers: {
                                "Content-Type": "application/json",
                                "X-Requested-With": "XMLHttpRequest"
                            },
                            body: JSON.stringify({
                                ma_nguoi_dung: maNguoiDung,
                                trang_thai_moi: trangThaiMoi
                            })
                        }
                    );

                    const data = await response.json();

                    if (!response.ok || !data.thanh_cong) {
                        throw new Error(
                            data.thong_bao ||
                            "Không thể thực hiện thao tác."
                        );
                    }

                    const row = button.closest("[data-user-row]");

                    const statusCell = row?.querySelector(
                        "[data-user-status-cell]"
                    );

                    const actionCell = button.closest(
                        "[data-user-action-cell]"
                    );

                    if (statusCell) {
                        if (trangThaiMoi === "hoat_dong") {
                            statusCell.innerHTML = `
                                <span class="admin-status admin-status-approved">
                                    <i class="bi bi-check-circle"></i>
                                    Hoạt động
                                </span>
                            `;
                        } else {
                            statusCell.innerHTML = `
                                <span class="admin-status admin-status-rejected">
                                    <i class="bi bi-lock-fill"></i>
                                    Bị khóa
                                </span>
                            `;
                        }
                    }

                    if (actionCell) {
                        if (trangThaiMoi === "hoat_dong") {
                            actionCell.innerHTML = `
                                <button
                                    type="button"
                                    class="admin-action-button admin-action-danger"
                                    data-toggle-user-status
                                    data-ma-nguoi-dung="${maNguoiDung}"
                                    data-trang-thai-moi="bi_khoa"
                                    data-ten-nguoi-dung="${tenNguoiDung}"
                                >
                                    <i class="bi bi-lock-fill"></i>
                                    Khóa
                                </button>
                            `;
                        } else {
                            actionCell.innerHTML = `
                                <button
                                    type="button"
                                    class="admin-action-button"
                                    data-toggle-user-status
                                    data-ma-nguoi-dung="${maNguoiDung}"
                                    data-trang-thai-moi="hoat_dong"
                                    data-ten-nguoi-dung="${tenNguoiDung}"
                                >
                                    <i class="bi bi-unlock-fill"></i>
                                    Mở khóa
                                </button>
                            `;
                        }

                        const newButton = actionCell.querySelector(
                            "[data-toggle-user-status]"
                        );

                        if (newButton) {
                            attachToggleUserStatusHandler(newButton);
                        }
                    }

                    showToastFallback(data.thong_bao, "success");
                } catch (error) {
                    showToastFallback(error.message, "error");
                    button.disabled = false;
                }
        });
    }

    document
        .querySelectorAll("[data-toggle-user-status]")
        .forEach(attachToggleUserStatusHandler);
});

/*
|--------------------------------------------------------------------------
| Quản lý học phần (trang hocphan.php): modal thêm/sửa + xóa
|--------------------------------------------------------------------------
*/
document.addEventListener("DOMContentLoaded", function () {
    const courseModal = document.getElementById("courseModal");
    const courseForm = document.getElementById("courseForm");

    if (!courseModal || !courseForm) {
        return;
    }

    const openAddButton = document.getElementById("openAddCourseModal");
    const closeButton = document.getElementById("closeCourseModal");
    const cancelButton = document.getElementById("cancelCourseModal");
    const submitButton = document.getElementById("submitCourseButton");
    const modalTitle = document.getElementById("courseModalTitle");
    const formError = document.getElementById("courseFormError");

    const fieldMaHocPhan = document.getElementById("ma_hoc_phan");
    const fieldMaHocPhanTruong = document.getElementById(
        "ma_hoc_phan_truong"
    );
    const fieldTenHocPhan = document.getElementById("ten_hoc_phan");
    const fieldMoTa = document.getElementById("mo_ta");

    function showToastFallback(message, type) {
        if (typeof showAdminToast === "function") {
            showAdminToast(message, type);
        } else {
            alert(message);
        }
    }

    function showFormError(message) {
        if (!formError) {
            return;
        }

        formError.textContent = message;
        formError.style.display = message ? "block" : "none";
    }

    function openModal(mode, data) {
        showFormError("");

        if (mode === "edit") {
            modalTitle.textContent = "Chỉnh sửa học phần";
            fieldMaHocPhan.value = data.maHocPhan;
            fieldMaHocPhanTruong.value = data.maHocPhanTruong || "";
            fieldTenHocPhan.value = data.tenHocPhan || "";
            fieldMoTa.value = data.moTa || "";
        } else {
            modalTitle.textContent = "Thêm học phần";
            fieldMaHocPhan.value = "";
            fieldMaHocPhanTruong.value = "";
            fieldTenHocPhan.value = "";
            fieldMoTa.value = "";
        }

        courseModal.classList.add("show");
        courseModal.setAttribute("aria-hidden", "false");

        window.setTimeout(function () {
            fieldTenHocPhan.focus();
        }, 100);
    }

    function closeModal() {
        courseModal.classList.remove("show");
        courseModal.setAttribute("aria-hidden", "true");
    }

    openAddButton?.addEventListener("click", function () {
        openModal("add", {});
    });

    document
        .querySelectorAll("[data-edit-course]")
        .forEach(function (button) {
            button.addEventListener("click", function () {
                openModal("edit", {
                    maHocPhan: button.getAttribute("data-ma-hoc-phan"),
                    maHocPhanTruong: button.getAttribute(
                        "data-ma-hoc-phan-truong"
                    ),
                    tenHocPhan: button.getAttribute("data-ten-hoc-phan"),
                    moTa: button.getAttribute("data-mo-ta")
                });
            });
        });

    closeButton?.addEventListener("click", closeModal);
    cancelButton?.addEventListener("click", closeModal);

    courseModal.addEventListener("click", function (event) {
        if (event.target === courseModal) {
            closeModal();
        }
    });

    document.addEventListener("keydown", function (event) {
        if (
            event.key === "Escape" &&
            courseModal.classList.contains("show")
        ) {
            closeModal();
        }
    });

    courseForm.addEventListener("submit", async function (event) {
        event.preventDefault();

        showFormError("");

        const payload = {
            ma_hoc_phan: fieldMaHocPhan.value || null,
            ma_hoc_phan_truong: fieldMaHocPhanTruong.value.trim(),
            ten_hoc_phan: fieldTenHocPhan.value.trim(),
            mo_ta: fieldMoTa.value.trim()
        };

        if (payload.ten_hoc_phan === "") {
            showFormError("Vui lòng nhập tên học phần.");
            return;
        }

        submitButton.disabled = true;

        try {
            const response = await fetch(
                "../api/admin/luu-hoc-phan.php",
                {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-Requested-With": "XMLHttpRequest"
                    },
                    body: JSON.stringify(payload)
                }
            );

            const data = await response.json();

            if (!response.ok || !data.thanh_cong) {
                throw new Error(
                    data.thong_bao || "Không thể lưu học phần."
                );
            }

            showToastFallback(data.thong_bao, "success");
            closeModal();

            // Tải lại trang để cập nhật danh sách mới nhất
            window.setTimeout(function () {
                window.location.reload();
            }, 400);
        } catch (error) {
            showFormError(error.message);
        } finally {
            submitButton.disabled = false;
        }
    });

    /*
    |--------------------------------------------------------------------------
    | Xóa học phần
    |--------------------------------------------------------------------------
    */
    document
        .querySelectorAll("[data-delete-course]")
        .forEach(function (button) {
            button.addEventListener("click", async function () {
                const maHocPhan = button.getAttribute(
                    "data-ma-hoc-phan"
                );

                const tenHocPhan = button.getAttribute(
                    "data-ten-hoc-phan"
                );

                const tongTaiLieu = parseInt(
                    button.getAttribute("data-tong-tai-lieu") || "0",
                    10
                );

                let loiCanhBao =
                    `Bạn có chắc chắn muốn xóa học phần "${tenHocPhan}"?`;

                if (tongTaiLieu > 0) {
                    loiCanhBao +=
                        `\n\nHọc phần này đang có ${tongTaiLieu} tài liệu ` +
                        `đính kèm. Các tài liệu đó sẽ KHÔNG bị xóa, nhưng ` +
                        `sẽ mất liên kết với học phần này.`;
                }

                const xacNhan = window.confirm(loiCanhBao);

                if (!xacNhan) {
                    return;
                }

                button.disabled = true;

                try {
                    const response = await fetch(
                        "../api/admin/xoa-hoc-phan.php",
                        {
                            method: "POST",
                            headers: {
                                "Content-Type": "application/json",
                                "X-Requested-With": "XMLHttpRequest"
                            },
                            body: JSON.stringify({
                                ma_hoc_phan: maHocPhan
                            })
                        }
                    );

                    const data = await response.json();

                    if (!response.ok || !data.thanh_cong) {
                        throw new Error(
                            data.thong_bao ||
                            "Không thể xóa học phần."
                        );
                    }

                    showToastFallback(data.thong_bao, "success");

                    document
                        .querySelector(
                            `[data-course-row][data-ma-hoc-phan="${maHocPhan}"]`
                        )
                        ?.remove();
                } catch (error) {
                    showToastFallback(error.message, "error");
                    button.disabled = false;
                }
            });
        });
});

/*
|--------------------------------------------------------------------------
| Quản lý loại tài liệu (trang loaitailieu.php): modal thêm/sửa + xóa
|--------------------------------------------------------------------------
*/
document.addEventListener("DOMContentLoaded", function () {
    const typeModal = document.getElementById("typeModal");
    const typeForm = document.getElementById("typeForm");

    if (!typeModal || !typeForm) {
        return;
    }

    const openAddButton = document.getElementById("openAddTypeModal");
    const closeButton = document.getElementById("closeTypeModal");
    const cancelButton = document.getElementById("cancelTypeModal");
    const submitButton = document.getElementById("submitTypeButton");
    const modalTitle = document.getElementById("typeModalTitle");
    const formError = document.getElementById("typeFormError");

    const fieldMaLoai = document.getElementById("ma_loai_tai_lieu");
    const fieldTenLoai = document.getElementById("ten_loai_tai_lieu");
    const fieldMoTa = document.getElementById("mo_ta_loai");

    function showToastFallback(message, type) {
        if (typeof showAdminToast === "function") {
            showAdminToast(message, type);
        } else {
            alert(message);
        }
    }

    function showFormError(message) {
        if (!formError) {
            return;
        }

        formError.textContent = message;
        formError.style.display = message ? "block" : "none";
    }

    function openModal(mode, data) {
        showFormError("");

        if (mode === "edit") {
            modalTitle.textContent = "Chỉnh sửa loại tài liệu";
            fieldMaLoai.value = data.maLoaiTaiLieu;
            fieldTenLoai.value = data.tenLoaiTaiLieu || "";
            fieldMoTa.value = data.moTa || "";
        } else {
            modalTitle.textContent = "Thêm loại tài liệu";
            fieldMaLoai.value = "";
            fieldTenLoai.value = "";
            fieldMoTa.value = "";
        }

        typeModal.classList.add("show");
        typeModal.setAttribute("aria-hidden", "false");

        window.setTimeout(function () {
            fieldTenLoai.focus();
        }, 100);
    }

    function closeModal() {
        typeModal.classList.remove("show");
        typeModal.setAttribute("aria-hidden", "true");
    }

    openAddButton?.addEventListener("click", function () {
        openModal("add", {});
    });

    document
        .querySelectorAll("[data-edit-type]")
        .forEach(function (button) {
            button.addEventListener("click", function () {
                openModal("edit", {
                    maLoaiTaiLieu: button.getAttribute(
                        "data-ma-loai-tai-lieu"
                    ),
                    tenLoaiTaiLieu: button.getAttribute(
                        "data-ten-loai-tai-lieu"
                    ),
                    moTa: button.getAttribute("data-mo-ta")
                });
            });
        });

    closeButton?.addEventListener("click", closeModal);
    cancelButton?.addEventListener("click", closeModal);

    typeModal.addEventListener("click", function (event) {
        if (event.target === typeModal) {
            closeModal();
        }
    });

    document.addEventListener("keydown", function (event) {
        if (
            event.key === "Escape" &&
            typeModal.classList.contains("show")
        ) {
            closeModal();
        }
    });

    typeForm.addEventListener("submit", async function (event) {
        event.preventDefault();

        showFormError("");

        const payload = {
            ma_loai_tai_lieu: fieldMaLoai.value || null,
            ten_loai_tai_lieu: fieldTenLoai.value.trim(),
            mo_ta: fieldMoTa.value.trim()
        };

        if (payload.ten_loai_tai_lieu === "") {
            showFormError("Vui lòng nhập tên loại tài liệu.");
            return;
        }

        submitButton.disabled = true;

        try {
            const response = await fetch(
                "../api/admin/luu-loai-tai-lieu.php",
                {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-Requested-With": "XMLHttpRequest"
                    },
                    body: JSON.stringify(payload)
                }
            );

            const data = await response.json();

            if (!response.ok || !data.thanh_cong) {
                throw new Error(
                    data.thong_bao ||
                    "Không thể lưu loại tài liệu."
                );
            }

            showToastFallback(data.thong_bao, "success");
            closeModal();

            window.setTimeout(function () {
                window.location.reload();
            }, 400);
        } catch (error) {
            showFormError(error.message);
        } finally {
            submitButton.disabled = false;
        }
    });

    /*
    |--------------------------------------------------------------------------
    | Xóa loại tài liệu
    |--------------------------------------------------------------------------
    */
    document
        .querySelectorAll("[data-delete-type]")
        .forEach(function (button) {
            button.addEventListener("click", async function () {
                const maLoai = button.getAttribute(
                    "data-ma-loai-tai-lieu"
                );

                const tenLoai = button.getAttribute(
                    "data-ten-loai-tai-lieu"
                );

                const tongTaiLieu = parseInt(
                    button.getAttribute("data-tong-tai-lieu") || "0",
                    10
                );

                let loiCanhBao =
                    `Bạn có chắc chắn muốn xóa loại tài liệu "${tenLoai}"?`;

                if (tongTaiLieu > 0) {
                    loiCanhBao +=
                        `\n\nLoại tài liệu này đang có ${tongTaiLieu} tài liệu ` +
                        `đính kèm. Các tài liệu đó sẽ KHÔNG bị xóa, nhưng ` +
                        `sẽ mất liên kết với loại tài liệu này.`;
                }

                const xacNhan = window.confirm(loiCanhBao);

                if (!xacNhan) {
                    return;
                }

                button.disabled = true;

                try {
                    const response = await fetch(
                        "../api/admin/xoa-loai-tai-lieu.php",
                        {
                            method: "POST",
                            headers: {
                                "Content-Type": "application/json",
                                "X-Requested-With": "XMLHttpRequest"
                            },
                            body: JSON.stringify({
                                ma_loai_tai_lieu: maLoai
                            })
                        }
                    );

                    const data = await response.json();

                    if (!response.ok || !data.thanh_cong) {
                        throw new Error(
                            data.thong_bao ||
                            "Không thể xóa loại tài liệu."
                        );
                    }

                    showToastFallback(data.thong_bao, "success");

                    document
                        .querySelector(
                            `[data-type-row][data-ma-loai-tai-lieu="${maLoai}"]`
                        )
                        ?.remove();
                } catch (error) {
                    showToastFallback(error.message, "error");
                    button.disabled = false;
                }
            });
        });
});

/*
|--------------------------------------------------------------------------
| Xóa bình luận (trang thaoluan.php)
|--------------------------------------------------------------------------
*/
document.addEventListener("DOMContentLoaded", function () {
    function showToastFallback(message, type) {
        if (typeof showAdminToast === "function") {
            showAdminToast(message, type);
        } else {
            alert(message);
        }
    }

    document
        .querySelectorAll("[data-delete-comment]")
        .forEach(function (button) {
            button.addEventListener("click", async function () {
                const xacNhan = window.confirm(
                    "Bạn có chắc chắn muốn xóa bình luận này?\n\n" +
                    "Nếu bình luận có phản hồi bên dưới, các phản hồi " +
                    "đó cũng sẽ bị xóa theo."
                );

                if (!xacNhan) {
                    return;
                }

                const maBinhLuan = button.getAttribute(
                    "data-ma-binh-luan"
                );

                button.disabled = true;

                try {
                    const response = await fetch(
                        "../api/admin/xoa-binh-luan.php",
                        {
                            method: "POST",
                            headers: {
                                "Content-Type": "application/json",
                                "X-Requested-With": "XMLHttpRequest"
                            },
                            body: JSON.stringify({
                                ma_binh_luan: maBinhLuan
                            })
                        }
                    );

                    const data = await response.json();

                    if (!response.ok || !data.thanh_cong) {
                        throw new Error(
                            data.thong_bao ||
                            "Không thể xóa bình luận."
                        );
                    }

                    showToastFallback(data.thong_bao, "success");

                    document
                        .querySelector(
                            `[data-comment-row][data-ma-binh-luan="${maBinhLuan}"]`
                        )
                        ?.remove();
                } catch (error) {
                    showToastFallback(error.message, "error");
                    button.disabled = false;
                }
            });
        });
});

/*
|--------------------------------------------------------------------------
| Xóa đánh giá (trang danhgia.php)
|--------------------------------------------------------------------------
*/
document.addEventListener("DOMContentLoaded", function () {
    function showToastFallback(message, type) {
        if (typeof showAdminToast === "function") {
            showAdminToast(message, type);
        } else {
            alert(message);
        }
    }

    document
        .querySelectorAll("[data-delete-rating]")
        .forEach(function (button) {
            button.addEventListener("click", async function () {
                const xacNhan = window.confirm(
                    "Bạn có chắc chắn muốn xóa đánh giá này?"
                );

                if (!xacNhan) {
                    return;
                }

                const maDanhGia = button.getAttribute(
                    "data-ma-danh-gia"
                );

                button.disabled = true;

                try {
                    const response = await fetch(
                        "../api/admin/xoa-danh-gia.php",
                        {
                            method: "POST",
                            headers: {
                                "Content-Type": "application/json",
                                "X-Requested-With": "XMLHttpRequest"
                            },
                            body: JSON.stringify({
                                ma_danh_gia: maDanhGia
                            })
                        }
                    );

                    const data = await response.json();

                    if (!response.ok || !data.thanh_cong) {
                        throw new Error(
                            data.thong_bao ||
                            "Không thể xóa đánh giá."
                        );
                    }

                    showToastFallback(data.thong_bao, "success");

                    document
                        .querySelector(
                            `[data-rating-row][data-ma-danh-gia="${maDanhGia}"]`
                        )
                        ?.remove();
                } catch (error) {
                    showToastFallback(error.message, "error");
                    button.disabled = false;
                }
            });
        });
});

/*
|--------------------------------------------------------------------------
| Xác nhận trước khi đăng xuất (sidebar)
|--------------------------------------------------------------------------
*/
document.addEventListener("DOMContentLoaded", function () {
    const logoutLink = document.querySelector(".admin-logout");

    if (!logoutLink) {
        return;
    }

    logoutLink.addEventListener("click", function (event) {
        const xacNhan = window.confirm(
            "Bạn có chắc chắn muốn đăng xuất khỏi trang quản trị?"
        );

        if (!xacNhan) {
            event.preventDefault();
        }
    });
});