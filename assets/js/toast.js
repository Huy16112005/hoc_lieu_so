document.addEventListener("DOMContentLoaded", function () {
  const toastElement = document.getElementById("toast-app");

  if (!toastElement || typeof Vue === "undefined") {
    return;
  }

  const { createApp } = Vue;

  createApp({
    data() {
      return {
        message: toastElement.dataset.message || "",
        type: toastElement.dataset.type || "success",
        visible: true,
      };
    },

    mounted() {
      window.setTimeout(() => {
        this.visible = false;
      }, 3500);
    },
  }).mount("#toast-app");
});