(function () {
    "use strict";

    var root = document.documentElement;
    root.classList.add("js");


    // Move focus to the server-rendered error summary so keyboard and
    // screen-reader users hear the validation result immediately.
    var summary = document.querySelector(".form-error-summary");
    if (summary) {
        window.requestAnimationFrame(function () {
            summary.focus({ preventScroll: false });
        });
    }

    // Let users dismiss non-critical notices, while keeping the message in
    // the DOM long enough for assistive technology to announce it.
    document.querySelectorAll(".flash-stack .app-alert").forEach(function (alert) {
        var close = document.createElement("button");
        close.type = "button";
        close.className = "flash-close";
        close.setAttribute("aria-label", "إغلاق / Dismiss");
        close.innerHTML = "&times;";
        close.addEventListener("click", function () {
            alert.remove();
        });
        alert.appendChild(close);
    });

    // Prevent accidental double submissions. The server remains the source
    // of truth; this only removes a repeated click while the browser navigates.
    document.querySelectorAll("form").forEach(function (form) {
        form.addEventListener("submit", function () {
            if (form.getAttribute("data-no-lock") === "true") {
                return;
            }
            window.setTimeout(function () {
                form.querySelectorAll('button[type="submit"]').forEach(function (button) {
                    button.disabled = true;
                    button.classList.add("is-submitting");
                });
            }, 0);
        });
    });

    // Close the collapsed navigation with Escape and restore focus to the
    // toggle, matching common disclosure behaviour.
    document.addEventListener("keydown", function (event) {
        if (event.key !== "Escape") {
            return;
        }

        var openMenu = document.querySelector(".site-navbar .navbar-collapse.show");
        if (!openMenu) {
            return;
        }

        var toggle = document.querySelector(".site-navbar .nav-toggle");
        if (toggle) {
            toggle.click();
            toggle.focus();
        }
    });
})();
