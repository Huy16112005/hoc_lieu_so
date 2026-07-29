document.addEventListener("DOMContentLoaded", function () {

    // Click vào card để mở chi tiết tài liệu
    const cards = document.querySelectorAll(".mydoc-item");

    cards.forEach(function (card) {

        card.addEventListener("click", function (e) {

            // Không chuyển trang khi bấm vào nút, form hoặc link
            if (
                e.target.closest("button") ||
                e.target.closest("form") ||
                e.target.closest("a")
            ) {
                return;
            }

            window.location.href = card.dataset.href;

        });

    });

    // Đổi chế độ chia sẻ bằng AJAX
    const shareButtons = document.querySelectorAll(".share-toggle");

    shareButtons.forEach(function (button) {

        button.addEventListener("click", async function (e) {

            e.preventDefault();
            e.stopPropagation();

            const switchElement = this.querySelector(".switch");
            const maTaiLieu = this.dataset.maTaiLieu;

            this.disabled = true;

            try {

                const response = await fetch("api/doi-che-do-chia-se.php", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json"
                    },
                    body: JSON.stringify({
                        ma_tai_lieu: maTaiLieu
                    })
                });

                const responseText = await response.text();

console.log("API trả về:", responseText);

let data;

try {
    data = JSON.parse(responseText);
} catch (error) {
    throw new Error("API không trả về JSON hợp lệ.");
}

                if (!response.ok || !data.thanh_cong) {
                    alert(data.thong_bao);
                    return;
                }

                if (data.che_do_chia_se === "cong_khai") {
                    switchElement.classList.add("on");
                } else {
                    switchElement.classList.remove("on");
                }

            } catch (error) {

                alert("Có lỗi xảy ra, vui lòng thử lại.");

            } finally {

                this.disabled = false;

            }

        });

    });

});