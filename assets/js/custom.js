/* ==================================================
   Smart Food Ordering System - Custom JavaScript
================================================== */

document.addEventListener("DOMContentLoaded", function () {

    console.log("🚀 Smart Food Ordering System Loaded");

    /* ==========================================
       Auto Hide Alerts
    ========================================== */
    const alerts = document.querySelectorAll(".alert");

    alerts.forEach(function (alert) {
        setTimeout(() => {
            alert.classList.add("fade");

            setTimeout(() => {
                alert.remove();
            }, 500);
        }, 5000);
    });

    /* ==========================================
       Confirm Delete Buttons
    ========================================== */
    const deleteButtons = document.querySelectorAll(".btn-danger");

    deleteButtons.forEach(button => {
        button.addEventListener("click", function (e) {

            const isDeleteAction =
                button.innerText.toLowerCase().includes("delete") ||
                button.innerHTML.toLowerCase().includes("trash");

            if (isDeleteAction) {
                const confirmDelete = confirm(
                    "Are you sure you want to delete this item?"
                );

                if (!confirmDelete) {
                    e.preventDefault();
                }
            }
        });
    });

    /* ==========================================
       Image Preview Before Upload
    ========================================== */
    const imageInput = document.querySelector(
        'input[type="file"]'
    );

    if (imageInput) {

        imageInput.addEventListener("change", function () {

            const file = this.files[0];

            if (!file) return;

            const reader = new FileReader();

            reader.onload = function (e) {

                let preview =
                    document.getElementById("imagePreview");

                if (!preview) {

                    preview = document.createElement("img");
                    preview.id = "imagePreview";
                    preview.className =
                        "img-thumbnail mt-3";
                    preview.style.maxWidth = "200px";

                    imageInput.parentNode.appendChild(preview);
                }

                preview.src = e.target.result;
            };

            reader.readAsDataURL(file);
        });
    }

    /* ==========================================
       Back To Top Button
    ========================================== */
    const backToTop = document.createElement("button");

    backToTop.innerHTML = "↑";
    backToTop.className =
        "btn btn-primary position-fixed";

    backToTop.style.bottom = "20px";
    backToTop.style.right = "20px";
    backToTop.style.display = "none";
    backToTop.style.zIndex = "9999";

    document.body.appendChild(backToTop);

    window.addEventListener("scroll", function () {

        if (window.scrollY > 300) {
            backToTop.style.display = "block";
        } else {
            backToTop.style.display = "none";
        }
    });

    backToTop.addEventListener("click", function () {

        window.scrollTo({
            top: 0,
            behavior: "smooth"
        });
    });

    /* ==========================================
       Bootstrap Tooltips
    ========================================== */
    const tooltipTriggerList =
        [].slice.call(
            document.querySelectorAll(
                '[data-bs-toggle="tooltip"]'
            )
        );

    tooltipTriggerList.map(function (
        tooltipTriggerEl
    ) {
        return new bootstrap.Tooltip(
            tooltipTriggerEl
        );
    });

});

/* ==========================================
   Utility Functions
========================================== */

function showSuccess(message) {

    alert(message);
}

function showError(message) {

    alert(message);
}