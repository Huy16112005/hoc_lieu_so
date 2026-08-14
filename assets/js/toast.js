document.addEventListener("DOMContentLoaded", function () {

    const toastElement =
        document.getElementById("toast-app");

    if (
        toastElement
        && typeof Vue !== "undefined"
    ) {
        new Vue({
            el: "#toast-app",

            data: {
                message:
                    toastElement.dataset.message || "",

                type:
                    toastElement.dataset.type || "success",

                visible: true
            },

            mounted: function () {

                const vm = this;

                window.setTimeout(
                    function () {
                        vm.visible = false;
                    },
                    4000
                );
            }
        });
    }

});


window.showToast = function (message, type = "success") {

    const oldToast = document.querySelector(
        ".toast-container.js-global-toast"
    );

    if (oldToast) {
        oldToast.remove();
    }

    const container = document.createElement("div");

    container.className =
        "toast-container js-global-toast";

    const toast = document.createElement("div");

    toast.className =
        `google-toast ${type}`;

    const dot = document.createElement("span");
    dot.className = "toast-dot";

    const messageElement =
        document.createElement("span");

    messageElement.className =
        "toast-message";

    messageElement.textContent =
        message;

    const closeButton =
        document.createElement("button");

    closeButton.type = "button";
    closeButton.className =
        "toast-close";

    closeButton.textContent =
        "Đóng";

    closeButton.addEventListener(
        "click",
        function () {
            container.remove();
        }
    );

    toast.append(
        dot,
        messageElement,
        closeButton
    );

    container.appendChild(toast);

    document.body.appendChild(
        container
    );

    window.setTimeout(function () {

        if (container.isConnected) {
            container.remove();
        }

    }, 4000);
};