"use strict";

/* ============================================================
   Form Submit Loader — animated state guard
   Prevents double-submit; transitions submit → loading button
   with opacity + translateY (GPU-composited, no layout thrash).
   Curve: cubic-bezier(0.23, 1, 0.32, 1) — strong ease-out, 160ms
   ============================================================ */

(function () {
    var EASE_OUT = "cubic-bezier(0.23, 1, 0.32, 1)";
    var DURATION = 160; // ms

    function prefersReducedMotion() {
        return window.matchMedia &&
               window.matchMedia("(prefers-reduced-motion: reduce)").matches;
    }

    function showLoading(submitBtn, loadingBtn) {
        var reduced = prefersReducedMotion();

        if (reduced) {
            // Instant swap — no motion
            submitBtn.style.display = "none";
            loadingBtn.style.display = "";
            loadingBtn.classList.remove("d-none");
            submitBtn.classList.add("d-none");
            return;
        }

        // ── Exit: submit button slides up + fades out ──
        submitBtn.style.transition =
            "opacity " + DURATION + "ms " + EASE_OUT + ", " +
            "transform " + DURATION + "ms " + EASE_OUT;
        submitBtn.style.opacity = "0";
        submitBtn.style.transform = "translateY(-6px)";
        submitBtn.disabled = true;

        setTimeout(function () {
            submitBtn.classList.add("d-none");
            submitBtn.style.transition = "";
            submitBtn.style.opacity = "";
            submitBtn.style.transform = "";

            // ── Enter: loading button slides up from below + fades in ──
            loadingBtn.style.opacity = "0";
            loadingBtn.style.transform = "translateY(8px)";
            loadingBtn.style.transition = "none";
            loadingBtn.classList.remove("d-none");
            loadingBtn.disabled = true;

            // Force reflow so the initial state is painted before transition
            void loadingBtn.offsetHeight;

            loadingBtn.style.transition =
                "opacity " + DURATION + "ms " + EASE_OUT + ", " +
                "transform " + DURATION + "ms " + EASE_OUT;
            loadingBtn.style.opacity = "1";
            loadingBtn.style.transform = "translateY(0)";

        }, DURATION);
    }

    function resetForm(form) {
        var submitBtn = form.querySelector(".submitBtn");
        var loadingBtn = form.querySelector(".loadingBtn");
        if (!submitBtn || !loadingBtn) return;

        form.classList.remove("is-submitting");

        // Reset loading button
        loadingBtn.style.transition = "";
        loadingBtn.style.opacity = "";
        loadingBtn.style.transform = "";
        loadingBtn.classList.add("d-none");
        loadingBtn.disabled = true;

        // Reset submit button
        submitBtn.classList.remove("d-none");
        submitBtn.style.opacity = "";
        submitBtn.style.transform = "";
        submitBtn.disabled = false;
    }

    // Global function to reset all forms (callable from anywhere)
    window.resetAllFormLoaders = function() {
        document.querySelectorAll(".form-submit-loader").forEach(function (form) {
            resetForm(form);
        });
    };

    // Global error handler to reset forms if JavaScript errors occur
    window.addEventListener('error', function(event) {
        // If any error occurs during form submission, reset all forms after 500ms
        setTimeout(function() {
            if (document.querySelector(".form-submit-loader.is-submitting")) {
                console.warn("JavaScript error detected - resetting form loaders");
                window.resetAllFormLoaders();
            }
        }, 500);
    });

    // Auto-reset after 3 seconds if form is still in loading state
    function setupAutoReset(form) {
        var resetTimeout;
        form.addEventListener("submit", function () {
            clearTimeout(resetTimeout);
            resetTimeout = setTimeout(function () {
                if (form.classList.contains("is-submitting")) {
                    console.warn("Form stuck in loading state - auto-resetting");
                    resetForm(form);
                }
            }, 3000);
        });
    }

    document.addEventListener("DOMContentLoaded", function () {

        document.querySelectorAll(".form-submit-loader").forEach(function (form) {
            var submitBtn = form.querySelector(".submitBtn");
            var loadingBtn = form.querySelector(".loadingBtn");

            if (!submitBtn || !loadingBtn) return;

            // ── Guard against double-submit ──
            form.addEventListener("submit", function (e) {
                if (!form.checkValidity()) return;

                if (form.classList.contains("is-submitting")) {
                    e.preventDefault();
                    return;
                }

                form.classList.add("is-submitting");
                showLoading(submitBtn, loadingBtn);
            });

            // ── Reset when a Bootstrap modal closes (re-open = clean state) ──
            var modal = form.closest(".modal");
            if (modal) {
                modal.addEventListener("hidden.bs.modal", function () {
                    resetForm(form);
                });
            }

            // ── Auto-reset safety net (prevents stuck loading state) ──
            setupAutoReset(form);
        });

        // ── Reset all forms when SweetAlert/Lottie success shows ──
        if (window.showLottieSuccessAlert) {
            var originalSuccess = window.showLottieSuccessAlert;
            window.showLottieSuccessAlert = function() {
                window.resetAllFormLoaders();
                return originalSuccess.apply(this, arguments);
            };
        }

    });

}());