"use strict";

function getSuccessLottieUrl() {
    var root = (typeof window.WEB_ROOT !== 'undefined' && window.WEB_ROOT) 
        ? window.WEB_ROOT 
        : (typeof WEB_ROOT !== 'undefined' && WEB_ROOT ? WEB_ROOT : '/');
    if (!root.endsWith('/')) root += '/';
    try {
        return new URL(root + 'assets/animation/Success.json', window.location.origin).href;
    } catch (e) {
        return root + 'assets/animation/Success.json';
    }
}

var WEB_ROOT_PATH = (typeof window.WEB_ROOT !== 'undefined') ? window.WEB_ROOT : '/';
var SUCCESS_LOTTIE_URL = getSuccessLottieUrl();

/**
 * Global Lottie Success Alert Renderer (/animate & /ui-ux-pro-max)
 * Replaces static green checkmarks with smooth Success.json animation.
 * Features bulletproof SVG fallback to guarantee no warning icons appear.
 */
function showLottieSuccessAlert(title, text, confirmText = 'OK', onConfirm = null) {
    if (typeof Swal === 'undefined') {
        if (typeof onConfirm === 'function') onConfirm();
        return Promise.resolve({ isConfirmed: true });
    }

    try {
        const isDarkMode = document.body.classList.contains('dark-mode');
        const lottieUrl = getSuccessLottieUrl();

        return Swal.fire({
            html: `
                <style>
                    lottie-player .error, lottie-player svg.error { display: none !important; }
                    @keyframes swalCheckScale {
                        0% { transform: scale(0.65); opacity: 0; }
                        50% { transform: scale(1.08); }
                        100% { transform: scale(1); opacity: 1; }
                    }
                </style>
                <div id="swal-lottie-container" class="d-flex justify-content-center align-items-center mb-2" style="min-height: 125px;">
                    <lottie-player 
                        id="swal-lottie-player"
                        src="${lottieUrl}" 
                        background="transparent" 
                        speed="1.4" 
                        style="width: 130px; height: 130px;" 
                        renderer="svg"
                        autoplay
                        count="1"></lottie-player>
                </div>
                <h3 class="neu-title mb-2 text-contrast-title" style="font-family: 'Outfit', sans-serif; font-weight: 700; font-size: 1.35rem; letter-spacing: -0.02em;">${title || 'Success'}</h3>
                <p class="text-secondary text-contrast-muted mb-0 font-weight-bold" style="font-size: 0.9rem;">${text || 'Action completed successfully.'}</p>
            `,
            showConfirmButton: true,
            confirmButtonText: confirmText,
            background: isDarkMode ? '#1e293b' : '#e6e7ee',
            customClass: {
                popup: 'neu-popup border-0 rounded-2xl',
                confirmButton: 'neu-btn font-weight-bold uppercase px-4 py-2'
            },
            buttonsStyling: false,
            didOpen: () => {
                try {
                    const container = document.getElementById('swal-lottie-container');
                    const player = document.getElementById('swal-lottie-player');
                    
                    const renderSvgFallback = () => {
                        if (!container || container.getAttribute('data-loaded')) return;
                        container.setAttribute('data-loaded', 'fallback');
                        container.innerHTML = `
                            <div style="width: 90px; height: 90px; border-radius: 50%; background: rgba(33, 172, 77, 0.14); display: flex; align-items: center; justify-content: center; box-shadow: 0 0 0 8px rgba(33, 172, 77, 0.08); animation: swalCheckScale 0.35s cubic-bezier(0.175, 0.885, 0.32, 1.275);">
                                <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#21AC4D" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="20 6 9 17 4 12"></polyline>
                                </svg>
                            </div>
                        `;
                    };

                    if (player) {
                        player.addEventListener('error', renderSvgFallback);
                        player.addEventListener('ready', () => {
                            if (container) container.setAttribute('data-loaded', 'lottie');
                        });
                        // Safeguard: If player fails to load or shows shadow error, swap to clean SVG
                        setTimeout(() => {
                            if (!container.getAttribute('data-loaded')) {
                                if (player.shadowRoot && (player.shadowRoot.querySelector('.error') || player.shadowRoot.querySelector('svg.error'))) {
                                    renderSvgFallback();
                                }
                            }
                        }, 800);
                    }
                } catch (err) {
                    console.warn('Lottie player initialization warning:', err);
                }
            }
        }).then((result) => {
            if (result.isConfirmed && typeof onConfirm === 'function') {
                onConfirm();
            }
            return result;
        }).catch((err) => {
            console.error('SweetAlert error:', err);
            if (typeof onConfirm === 'function') onConfirm();
            return { isConfirmed: true };
        });
    } catch (err) {
        console.error('showLottieSuccessAlert error:', err);
        if (typeof onConfirm === 'function') onConfirm();
        return Promise.resolve({ isConfirmed: true });
    }
}

/**
 * Global Error Alert Helper
 */
function showLottieErrorAlert(title, text) {
    if (typeof Swal === 'undefined') {
        alert(text || 'An error occurred.');
        return Promise.resolve({ isConfirmed: true });
    }
    const isDarkMode = document.body.classList.contains('dark-mode');
    return Swal.fire({
        icon: 'warning',
        title: title || 'Error',
        text: text || 'An error occurred. Please try again.',
        background: isDarkMode ? '#1e293b' : '#e0e5ec',
        customClass: {
            popup: 'neu-popup border-0 rounded-2xl',
            title: 'neu-title',
            confirmButton: 'neu-btn'
        },
        timer: 2000,
        showConfirmButton: false,
        buttonsStyling: false
    });
}

/**
 * Global Neumorphic Confirmation Dialog (/impeccable & /ui-ux-pro-max)
 * Replaces generic browser/sweetalert question modals with unified branding.
 */
function showNeuConfirmDialog(options = {}) {
    const title = options.title || 'Delete User';
    const subtitle = options.subtitle || 'Permanently remove from workspace';
    const text = options.text || 'Are you sure you want to delete this user? This action cannot be undone.';
    const confirmBtnText = options.confirmButtonText || '<i class="fa-solid fa-trash mr-2"></i> Delete User';

    return new Promise((resolve) => {
        const $modal = $('#modal-delete-confirm');
        if ($modal.length === 0) {
            // Fallback
            resolve({ isConfirmed: confirm(text) });
            return;
        }

        $('#modal-delete-title').text(title);
        $('#modal-delete-subtitle').text(subtitle);
        $('#modal-delete-desc').text(text);
        $('#btn-modal-confirm-delete').html(confirmBtnText);

        $modal.modal('show');

        // Unbind previous clicks
        $('#btn-modal-confirm-delete').off('click').on('click', function () {
            $modal.modal('hide');
            resolve({ isConfirmed: true });
        });

        $modal.off('hidden.bs.modal').on('hidden.bs.modal', function () {
            resolve({ isConfirmed: false });
        });
    });
}

// Auto-display prompt messages from URL parameters (Edit, Add, Delete success/error)
(function() {
    const urlParams = new URLSearchParams(window.location.search);
    const status = urlParams.get('promptStatus') ?? null;
    const message = urlParams.get('promptMessage') ?? null;

if (status && status.trim() == "success") {
    showLottieSuccessAlert('Success', message);
} else if (status && status.trim() == "error") {
    const isDarkMode = document.body.classList.contains('dark-mode');
    Swal.fire({
        icon: 'error',
        title: 'Error',
        text: message,
        confirmButtonText: 'OK',
        background: isDarkMode ? '#1e293b' : '#e0e5ec',
        customClass: {
            popup: 'neu-popup',
            title: 'neu-title',
            confirmButton: 'neu-btn'
        },
        buttonsStyling: false
    });
}

// Clean query parameters after displaying alert
window.history.replaceState({}, document.title, window.location.pathname);
})(); // End of IIFE