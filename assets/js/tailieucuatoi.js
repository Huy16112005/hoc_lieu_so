document.addEventListener("DOMContentLoaded", function () {

    const cards = document.querySelectorAll(".mydoc-item");

    cards.forEach(function (card) {

        card.addEventListener("click", function (e) {

            // Không chuyển trang khi bấm vào các nút hoặc form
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

});