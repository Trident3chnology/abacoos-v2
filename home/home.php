<?php if (canUser('account_add')) { include SRV_ROOT . 'account/modal-add-account.php'; } ?>
<!-- Account Access Modal (/impeccable) -->
<div class="modal fade" id="modal-access" tabindex="-1" role="dialog" aria-labelledby="modal-access-title" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document" style="max-width: 480px;">
        <div class="modal-content border-0 rounded-2xl position-relative overflow-hidden">
            <div class="modal-body p-4 p-md-5">
                <!-- Modal Header (Clean, No generic badge logo) -->
                <div class="d-flex align-items-start justify-content-between mb-4">
                    <div>
                        <h3 class="mb-1 font-weight-black text-dark" style="font-family: 'Outfit', sans-serif; font-size: 1.45rem; letter-spacing: -0.02em;">Account Access</h3>
                        <p class="text-xs text-muted mb-0 font-weight-semibold" id="modal-access-subtitle">
                            Permissions for <span class="text-dark font-weight-black" id="modal-access-account-name">Account</span>
                        </p>
                    </div>
                    <button type="button" class="close btn-modal-close d-flex align-items-center justify-content-center rounded-circle shadow-soft border border-white p-0" data-dismiss="modal" aria-label="Close" style="width: 34px; height: 34px; opacity: 0.85; transition: all 200ms ease; cursor: pointer;">
                        <span aria-hidden="true" style="font-size: 1.2rem; line-height: 1;">×</span>
                    </button>
                </div>

                <input type="hidden" id="modal-access-account-id" value="">

                <!-- Section Header & Count -->
                <div class="d-flex align-items-center justify-content-between mb-2 px-1">
                    <span class="text-xs font-weight-black uppercase tracking-wider" style="color: #64748b !important; font-size: 0.72rem; letter-spacing: 0.05em;">TEAM MEMBERS</span>
                    <span class="text-xs font-weight-bold text-gray-500" id="modal-access-count-label">Loading...</span>
                </div>

                <!-- Neumorphic Inset Tray Container -->
                <div class="neu-access-tray mb-4">
                    <div id="modal-access-users-list" class="neu-access-list-stack" style="max-height: 310px; overflow-y: auto;">
                        <div class="text-center py-4 text-muted">
                            <i class="fas fa-spinner fa-spin mr-2"></i> Loading permissions...
                        </div>
                    </div>
                </div>

                <!-- Action Button matching other modals (Save / Done) -->
                <button type="button" id="btn-done-account-access" class="btn btn-block btn-primary submitBtn shadow-soft border-0 text-white font-weight-black py-3 rounded-pill uppercase tracking-wider neu-btn-press" style="background: linear-gradient(135deg, #21AC4D 0%, #178338 100%); font-size: 0.95rem; font-family: 'Outfit', sans-serif;">
                    <i class="fa-solid fa-check mr-2"></i> Done
                </button>
            </div>
        </div>
    </div>
</div>

<style>
/* Completely disable pull-to-refresh on mobile browsers */
html, body {
    overscroll-behavior-y: none;
    overscroll-behavior-x: none;
    overscroll-behavior: none;
}

.section.bg-primary {
    overscroll-behavior: none;
    touch-action: pan-y pan-x;
}

/* Authentic Neumorphic Access Tray & Row Styles (/impeccable) */
.neu-access-tray {
    background: #e6e7ee !important;
    border-radius: 18px !important;
    box-shadow: inset 3px 3px 6px #b8b9be, inset -3px -3px 6px #ffffff !important;
    border: 1px solid rgba(255, 255, 255, 0.7) !important;
    padding: 0.35rem 0.5rem !important;
}

.neu-access-list-stack {
    scrollbar-width: thin;
    scrollbar-color: rgba(184, 185, 190, 0.5) transparent;
}

.neu-access-list-stack::-webkit-scrollbar {
    width: 4px;
}

.neu-access-list-stack::-webkit-scrollbar-thumb {
    background: rgba(184, 185, 190, 0.5);
    border-radius: 10px;
}

.neu-access-row {
    padding: 0.75rem 0.75rem !important;
    border-bottom: 1px solid rgba(184, 185, 190, 0.35) !important;
    transition: background 0.15s ease !important;
    border-radius: 12px !important;
}

.neu-access-row:last-child {
    border-bottom: none !important;
}

.neu-access-row:hover {
    background: rgba(255, 255, 255, 0.25) !important;
}

.neu-avatar-soft {
    width: 36px !important;
    height: 36px !important;
    min-width: 36px !important;
    border-radius: 50% !important;
    background: #e6e7ee !important;
    box-shadow: 2px 2px 5px #b8b9be, -2px -2px 5px #ffffff !important;
    border: 1px solid rgba(255, 255, 255, 0.8) !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    font-weight: 800 !important;
    font-size: 0.82rem !important;
    color: #21AC4D !important;
    flex-shrink: 0;
    overflow: hidden !important;
}

/* Custom Neumorphic Switch */
.neu-custom-switch {
    padding-left: 2.8rem !important;
    min-height: 1.5rem !important;
}

.neu-custom-switch .custom-control-label {
    cursor: pointer !important;
    user-select: none !important;
}

.neu-custom-switch .custom-control-label::before {
    top: 0.125rem !important;
    left: -2.8rem !important;
    width: 2.4rem !important;
    height: 1.35rem !important;
    background-color: #e6e7ee !important;
    border-radius: 50px !important;
    border: 1px solid rgba(255, 255, 255, 0.8) !important;
    box-shadow: inset 2px 2px 4px #b8b9be, inset -2px -2px 4px #ffffff !important;
    transition: all 0.22s cubic-bezier(0.23, 1, 0.32, 1) !important;
}

.neu-custom-switch .custom-control-input:checked ~ .custom-control-label::before {
    background-color: #21AC4D !important;
    border-color: #178338 !important;
    box-shadow: inset 1px 1px 3px rgba(0, 0, 0, 0.25), 0 2px 6px rgba(33, 172, 77, 0.35) !important;
}

.neu-custom-switch .custom-control-label::after {
    top: calc(0.125rem + 2px) !important;
    left: calc(-2.8rem + 2px) !important;
    width: calc(1.35rem - 4px) !important;
    height: calc(1.35rem - 4px) !important;
    border-radius: 50% !important;
    background-color: #e6e7ee !important;
    box-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2), -1px -1px 2px #ffffff !important;
    transition: transform 0.22s cubic-bezier(0.23, 1, 0.32, 1) !important;
}

.neu-custom-switch .custom-control-input:checked ~ .custom-control-label::after {
    background-color: #ffffff !important;
    box-shadow: -2px 2px 4px rgba(0, 0, 0, 0.2) !important;
    transform: translateX(1.05rem) !important;
}

body.dark-mode .neu-access-tray {
    background: #141416 !important;
    border: 1px solid rgba(255, 255, 255, 0.08) !important;
    box-shadow: none !important;
}

body.dark-mode .neu-access-row {
    border-bottom: 1px solid rgba(255, 255, 255, 0.06) !important;
}

body.dark-mode .neu-access-row:hover {
    background: rgba(255, 255, 255, 0.04) !important;
}

body.dark-mode .neu-avatar-soft {
    background: #1c1c1f !important;
    border: 1px solid rgba(255, 255, 255, 0.08) !important;
    box-shadow: none !important;
    color: #21AC4D !important;
}

body.dark-mode .neu-custom-switch .custom-control-label::before {
    background-color: #1c1c1f !important;
    border-color: rgba(255, 255, 255, 0.1) !important;
    box-shadow: none !important;
}

body.dark-mode .neu-custom-switch .custom-control-input:checked ~ .custom-control-label::before {
    background-color: #21AC4D !important;
    border-color: #178338 !important;
    box-shadow: none !important;
}

body.dark-mode .neu-custom-switch .custom-control-label::after {
    background-color: #94a3b8 !important;
    box-shadow: none !important;
}

body.dark-mode .neu-custom-switch .custom-control-input:checked ~ .custom-control-label::after {
    background-color: #ffffff !important;
    box-shadow: none !important;
}

.neu-empty-access-well {
    background: transparent !important;
    padding: 2rem 1.5rem !important;
    text-align: center !important;
}
/* Sun Icon Only Continuous Rotation Animation (/animate) */
.sun-icon,
.wave-icon {
    display: inline-block !important;
    vertical-align: middle !important;
    animation: sunEntrance 0.75s cubic-bezier(0.16, 1, 0.3, 1), sunGentleSpin 24s linear infinite 0.75s !important;
    transform-origin: center center;
    filter: drop-shadow(0 0 12px rgba(245, 158, 11, 0.6)) !important;
}

@keyframes sunEntrance {
    0% {
        opacity: 0;
        transform: scale(0.2) rotate(-120deg);
        filter: drop-shadow(0 0 0px rgba(245, 158, 11, 0));
    }
    65% {
        transform: scale(1.22) rotate(15deg);
        filter: drop-shadow(0 0 20px rgba(245, 158, 11, 0.85));
    }
    100% {
        opacity: 1;
        transform: scale(1) rotate(0deg);
        filter: drop-shadow(0 0 12px rgba(245, 158, 11, 0.6));
    }
}

@keyframes sunGentleSpin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

/* Sunset Icon Stationary Warm Golden Glow (Zero bouncing / no translateY) */
@keyframes sunsetEntrance {
    0% {
        opacity: 0;
        transform: scale(0.8);
        filter: drop-shadow(0 0 0px rgba(245, 158, 11, 0));
    }
    100% {
        opacity: 1;
        transform: scale(1);
        filter: drop-shadow(0 0 10px rgba(251, 146, 60, 0.7));
    }
}

@keyframes sunsetWarmGlow {
    0%, 100% {
        transform: scale(1);
        filter: drop-shadow(0 0 8px rgba(245, 158, 11, 0.55)) drop-shadow(0 0 14px rgba(249, 115, 22, 0.35));
    }
    50% {
        transform: scale(1.06);
        filter: drop-shadow(0 0 18px rgba(245, 158, 11, 0.95)) drop-shadow(0 0 24px rgba(249, 115, 22, 0.7));
    }
}

@keyframes pulseGlow {
    0%, 100% {
        transform: scale(1);
        opacity: 0.9;
    }
    50% {
        transform: scale(1.08);
        opacity: 1;
        filter: drop-shadow(0 0 12px rgba(245, 158, 11, 0.85));
    }
}

.sunset-icon {
    display: inline-block !important;
    vertical-align: middle !important;
    transform: none !important;
    filter: none !important;
    box-shadow: none !important;
    animation: none !important;
}

#dynamic-greeting-icon.greeting-hidden,
#dynamic-greeting-sunset.greeting-hidden { display: none !important; }
/* Sunset: only the sun rotates (inline SVG); horizon bars stay still */
@keyframes spinSunsetSun {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
}
.sunset-icon .sunset-sun-rotor {
    transform-origin: 32px 36px;
    animation: spinSunsetSun 10s linear infinite;
}

/* Moon Icon (No Rotation) */
.moon-icon {
    display: inline-block !important;
    vertical-align: middle !important;
    animation: pulseGlow 3s infinite ease-in-out !important;
    filter: drop-shadow(0 0 10px rgba(129, 140, 248, 0.6)) !important;
}

/* Smart Auto-Invert Contrast Rules for Cards */
.sub-account.card-theme-light,
#preview-add-card.card-theme-light,
#preview-edit-card.card-theme-light {
    color: #0f172a !important;
}
.sub-account.card-theme-light .card-holder-name,
#preview-add-card.card-theme-light [id$="-account-name"],
#preview-edit-card.card-theme-light [id$="-account-name"] {
    color: #0f172a !important;
    text-shadow: none !important;
}
.sub-account.card-theme-light .card-balance-amount,
#preview-add-card.card-theme-light [id$="-balance"],
#preview-edit-card.card-theme-light [id$="-balance"] {
    color: #0f172a !important;
    text-shadow: none !important;
}
.sub-account.card-theme-light .cents-clean {
    color: #0f172a !important;
    text-shadow: none !important;
}
.sub-account.card-theme-light .card-balance-sub,
#preview-add-card.card-theme-light [id$="-balance-label"],
#preview-edit-card.card-theme-light [id$="-balance-label"] {
    color: #475569 !important;
    font-weight: 700 !important;
    text-shadow: none !important;
}
.sub-account.card-theme-light .card-wifi-icon,
.sub-account.card-theme-light .btn-trigger-access-modal {
    color: #0f172a !important;
    opacity: 0.85 !important;
}
.sub-account.card-theme-light .card-tap-hint-footer {
    color: #475569 !important;
    border-top: 1px solid rgba(15, 23, 42, 0.15) !important;
}
.sub-account.card-theme-light .card-logo-container img[style*="invert(1)"],
#preview-add-card.card-theme-light [id$="-logo-container"] img[style*="invert(1)"],
#preview-edit-card.card-theme-light [id$="-logo-container"] img[style*="invert(1)"] {
    filter: none !important;
}

/* Dark Card Theme */
.sub-account.card-theme-dark,
#preview-add-card.card-theme-dark,
#preview-edit-card.card-theme-dark {
    color: #ffffff !important;
}
.sub-account.card-theme-dark .card-holder-name,
#preview-add-card.card-theme-dark [id$="-account-name"],
#preview-edit-card.card-theme-dark [id$="-account-name"] {
    color: #ffffff !important;
    text-shadow: none !important;
}
.sub-account.card-theme-dark .card-balance-amount,
#preview-add-card.card-theme-dark [id$="-balance"],
#preview-edit-card.card-theme-dark [id$="-balance"] {
    color: #ffffff !important;
    text-shadow: none !important;
}
.sub-account.card-theme-dark .cents-clean {
    color: #ffffff !important;
    text-shadow: none !important;
}
.sub-account.card-theme-dark .card-balance-sub,
#preview-add-card.card-theme-dark [id$="-balance-label"],
#preview-edit-card.card-theme-dark [id$="-balance-label"] {
    color: rgba(255, 255, 255, 0.78) !important;
    font-weight: 600 !important;
    text-shadow: none !important;
}
.sub-account.card-theme-dark .card-wifi-icon,
.sub-account.card-theme-dark .btn-trigger-access-modal {
    color: #ffffff !important;
    opacity: 0.75 !important;
}
.sub-account.card-theme-dark .card-tap-hint-footer {
    color: rgba(255, 255, 255, 0.78) !important;
    border-top: 1px solid rgba(255, 255, 255, 0.2) !important;
}

/* Explicit rule for default preview card in dark mode: pure white text, zero shadow */
body.dark-mode #preview-add-card.card-preview-default,
body.dark-mode #preview-edit-card.card-preview-default {
    color: #ffffff !important;
}
body.dark-mode #preview-add-card.card-preview-default [id$="-account-name"],
body.dark-mode #preview-edit-card.card-preview-default [id$="-account-name"],
body.dark-mode #preview-add-card.card-preview-default [id$="-balance"],
body.dark-mode #preview-edit-card.card-preview-default [id$="-balance"] {
    color: #ffffff !important;
    text-shadow: none !important;
}
body.dark-mode #preview-add-card.card-preview-default [id$="-balance-label"],
body.dark-mode #preview-edit-card.card-preview-default [id$="-balance-label"] {
    color: #94a3b8 !important;
    text-shadow: none !important;
}

/* Card Entrance Animation & Smooth Skeleton Fade (/animate) */
.card-fade-in {
    opacity: 0;
    transform: translateY(12px) scale(0.98);
    animation: cardEntrance 0.38s cubic-bezier(0.16, 1, 0.3, 1) forwards;
}

@keyframes cardEntrance {
    0% {
        opacity: 0;
        transform: translateY(12px) scale(0.98);
    }
    100% {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}

/* Card Hover Lift & Tap-to-View Reveal Motion (/animate) */
.sub-account {
    transition: transform 220ms cubic-bezier(0.23, 1, 0.32, 1), box-shadow 220ms cubic-bezier(0.23, 1, 0.32, 1) !important;
    will-change: transform;
}

.sub-account .card-tap-hint-footer,
.sub-account .card-tap-hint-divider {
    transition: opacity 220ms cubic-bezier(0.23, 1, 0.32, 1), transform 220ms cubic-bezier(0.23, 1, 0.32, 1) !important;
    will-change: opacity, transform;
}

.sub-account .card-tap-hint-footer i,
.sub-account .card-tap-hint-divider i {
    transition: transform 220ms cubic-bezier(0.23, 1, 0.32, 1) !important;
    will-change: transform;
}

@media (hover: hover) and (pointer: fine) {
    .sub-account:hover {
        transform: translateY(-6px) scale(1.015);
    }
    
    .sub-account .card-tap-hint-footer,
    .sub-account .card-tap-hint-divider {
        opacity: 0;
        transform: translateY(6px);
    }
    
    .sub-account:hover .card-tap-hint-footer,
    .sub-account:hover .card-tap-hint-divider {
        opacity: 1;
        transform: translateY(0);
    }
    
    .sub-account:hover .card-tap-hint-footer i,
    .sub-account:hover .card-tap-hint-divider i {
        transform: translateX(4px);
    }
}

@media (prefers-reduced-motion: reduce) {
    .sub-account {
        transition: opacity 200ms ease !important;
    }
    .sub-account:hover {
        transform: none !important;
    }
    .sub-account .card-tap-hint-footer,
    .sub-account .card-tap-hint-divider {
        opacity: 1 !important;
        transform: none !important;
    }
}

/* CardSwap 3D Mobile Showcase Stage (Only < 768px, Desktop is 100% unchanged) */
@media (max-width: 767.98px) {
    .dashboard-greeting {
        position: relative !important;
        z-index: 10 !important;
        margin-bottom: 12px !important;
    }

    #account-container {
        position: relative !important;
        perspective: 1200px !important;
        transform-style: preserve-3d !important;
        height: 290px !important;
        margin: 60px auto 35px auto !important;
        padding: 0 !important;
        width: 100% !important;
        max-width: 100% !important;
        left: 0 !important;
        right: 0 !important;
        z-index: 1 !important;
    }
    #account-container .card-fade-in {
        position: absolute !important;
        top: 30px !important;
        left: 50% !important;
        transform: translateX(-50%); /* Base fallback centering */
        width: 350px !important;
        max-width: 92vw !important;
        margin: 0 !important;
        padding: 0 !important;
        opacity: 1 !important;
        animation: none !important;
        transform-style: preserve-3d !important;
        will-change: transform !important;
    }
    
    /* Ensure cards inside are full width */
    #account-container .card-fade-in .sub-account,
    #account-container .card-fade-in .btn-card {
        width: 100% !important;
        min-height: 200px !important;
    }

    /* Single Card on Mobile - Perfectly Centered, Natural Height & Flow */
    #account-container.has-single-card,
    #account-container:has(> .card-fade-in:only-child) {
        height: auto !important;
        min-height: 190px !important;
        margin: 15px auto 30px auto !important;
        perspective: none !important;
        transform-style: flat !important;
    }

    #account-container.has-single-card .card-fade-in,
    #account-container:has(> .card-fade-in:only-child) .card-fade-in {
        position: relative !important;
        top: 0 !important;
        left: 0 !important;
        transform: none !important;
        margin: 0 auto !important;
        width: 100% !important;
        max-width: 350px !important;
    }
}

/* Floating Bottom Navigation Bar Dock on Mobile (< 768px) */
@media (max-width: 767.98px) {
    /* Add bottom breathing room so page content never gets blocked behind floater */
    .section.bg-primary {
        padding-bottom: calc(115px + env(safe-area-inset-bottom, 0px)) !important;
    }

    .dashboard-floater-nav-wrapper {
        position: fixed !important;
        bottom: 0 !important;
        left: 0 !important;
        right: 0 !important;
        z-index: 1040 !important;
        pointer-events: none !important;
        padding: 0 14px calc(14px + env(safe-area-inset-bottom, 0px)) 14px !important;
        margin: 0 !important;
    }

    .dashboard-floater-nav {
        pointer-events: auto !important;
        max-width: 390px !important;
        margin: 0 auto !important;
        background: #e6e7ee;
        border-radius: 999px !important;
        padding: 6px 10px !important;
        display: flex !important;
        align-items: center !important;
        justify-content: space-around !important;
        box-shadow: 0 10px 25px -4px rgba(0, 0, 0, 0.12), 0 4px 10px -2px rgba(0, 0, 0, 0.05), inset 1px 1px 2px rgba(255, 255, 255, 0.8) !important;
        border: 1px solid rgba(255, 255, 255, 0.75) !important;
        backdrop-filter: blur(16px);
        -webkit-backdrop-filter: blur(16px);
        transition: background-color 0.25s ease, border-color 0.25s ease, box-shadow 0.25s ease;
    }

    .dashboard-floater-nav .floater-nav-item {
        flex: 1 !important;
        display: flex !important;
        flex-direction: column !important;
        align-items: center !important;
        justify-content: center !important;
        padding: 5px 2px !important;
        border-radius: 999px !important;
        color: #44476a !important;
        text-decoration: none !important;
        transition: transform 0.18s cubic-bezier(0.16, 1, 0.3, 1), color 0.18s ease !important;
        cursor: pointer;
        -webkit-tap-highlight-color: transparent;
        touch-action: manipulation;
    }

    .dashboard-floater-nav .floater-nav-item .floater-icon-wrap {
        height: 24px !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        transition: transform 0.18s cubic-bezier(0.34, 1.56, 0.64, 1);
    }

    .dashboard-floater-nav .floater-nav-item .floater-nav-label {
        font-size: 0.68rem !important;
        font-weight: 700 !important;
        margin-top: 3px !important;
        letter-spacing: -0.01em !important;
        white-space: nowrap !important;
        line-height: 1.1 !important;
        transition: color 0.18s ease;
    }

    .dashboard-floater-nav .floater-nav-item:hover,
    .dashboard-floater-nav .floater-nav-item:focus {
        color: #21AC4D !important;
        text-decoration: none !important;
    }

    .dashboard-floater-nav .floater-nav-item:hover .floater-icon-wrap,
    .dashboard-floater-nav .floater-nav-item:focus .floater-icon-wrap {
        transform: translateY(-2px);
    }

    .dashboard-floater-nav .floater-nav-item:active,
    .dashboard-floater-nav .floater-nav-item.is-touch-pressed {
        transform: scale(0.92) !important;
    }

    /* Active State (My Accounts / current section) */
    .dashboard-floater-nav .floater-nav-item.active {
        color: #21AC4D !important;
    }

    .dashboard-floater-nav .floater-nav-item.active .floater-nav-label {
        color: #21AC4D !important;
        font-weight: 800 !important;
    }

    .dashboard-floater-nav .floater-nav-item .floater-favicon-icon {
        box-shadow: 0 2px 6px rgba(33, 172, 77, 0.35);
        transition: transform 0.18s cubic-bezier(0.34, 1.56, 0.64, 1);
    }

    .dashboard-floater-nav .floater-nav-item:hover .floater-favicon-icon {
        transform: scale(1.08);
    }

    /* Dark Mode Styling */
    body.dark-mode .dashboard-floater-nav {
        background: #18191c !important;
        border: 1px solid rgba(255, 255, 255, 0.1) !important;
        box-shadow: 0 12px 32px -4px rgba(0, 0, 0, 0.65), 0 4px 12px rgba(0, 0, 0, 0.4), inset 0 1px 1px rgba(255, 255, 255, 0.08) !important;
    }

    body.dark-mode .dashboard-floater-nav .floater-nav-item {
        color: #94a3b8 !important;
    }

    body.dark-mode .dashboard-floater-nav .floater-nav-item:hover,
    body.dark-mode .dashboard-floater-nav .floater-nav-item:focus,
    body.dark-mode .dashboard-floater-nav .floater-nav-item.active {
        color: #21AC4D !important;
    }

    body.dark-mode .dashboard-floater-nav .floater-nav-item.active .floater-nav-label {
        color: #21AC4D !important;
    }
}

/* Mobile View Toggle Button for Dashboard Cards */
.neu-view-toggle {
    display: inline-flex !important;
    align-items: center;
    background: #e6e7ee;
    border-radius: 999px;
    padding: 3px;
    box-shadow: inset 2px 2px 5px rgba(163,177,198,0.5), inset -2px -2px 5px rgba(255,255,255,0.8);
    border: 1px solid rgba(0, 0, 0, 0.06);
    flex-shrink: 0;
}

.neu-view-toggle .view-toggle-btn {
    background: transparent;
    border: none;
    color: #64748b;
    width: 32px;
    height: 30px;
    padding: 0;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 999px;
    transition: all 0.22s cubic-bezier(0.16, 1, 0.3, 1);
    box-shadow: none !important;
    outline: none !important;
}

.neu-view-toggle .view-toggle-btn svg {
    display: inline-block;
    transition: transform 0.2s ease;
}

.neu-view-toggle .view-toggle-btn:hover {
    color: #21AC4D;
}

.neu-view-toggle .view-toggle-btn.active {
    background: #21AC4D;
    color: #ffffff;
    box-shadow: 0 2px 6px rgba(33, 172, 77, 0.4) !important;
}

.neu-view-toggle .view-toggle-btn:active {
    transform: scale(0.92);
}

.neu-view-toggle .view-toggle-btn:focus {
    box-shadow: none !important;
    outline: none !important;
}

/* Dark mode toggle */
body.dark-mode .neu-view-toggle {
    background: #18191c;
    box-shadow: inset 1px 1px 3px rgba(0,0,0,0.5);
    border-color: rgba(255, 255, 255, 0.08);
}

body.dark-mode .neu-view-toggle .view-toggle-btn {
    color: #8b8b94;
}

body.dark-mode .neu-view-toggle .view-toggle-btn:hover {
    color: #21AC4D;
}

body.dark-mode .neu-view-toggle .view-toggle-btn.active {
    background: #21AC4D;
    color: #ffffff;
    box-shadow: 0 2px 8px rgba(33, 172, 77, 0.45) !important;
}

/* Carousel View for Dashboard Cards */
@media (max-width: 768px) {
    /* Disable 3D stack when in carousel mode */
    #account-container.carousel-view {
        display: flex !important;
        flex-wrap: nowrap !important;
        overflow-x: auto !important;
        overflow-y: hidden !important;
        scroll-snap-type: x mandatory !important;
        -webkit-overflow-scrolling: touch !important;
        gap: 20px !important;
        padding: 8px 16px 16px 16px !important;
        scrollbar-width: none !important;
        margin-left: 0 !important;
        margin-right: 0 !important;
        /* Override stack positioning */
        perspective: none !important;
        transform-style: flat !important;
        height: auto !important;
        margin-top: 0 !important;
        margin-bottom: 24px !important;
    }

    #account-container.carousel-view::-webkit-scrollbar {
        display: none !important;
    }

    #account-container.carousel-view > div {
        /* Override absolute positioning from stack */
        position: relative !important;
        top: auto !important;
        left: auto !important;
        transform: none !important;
        /* One card centered with small peek (~30px) of next card */
        min-width: calc(100vw - 70px) !important;
        max-width: calc(100vw - 70px) !important;
        width: calc(100vw - 70px) !important;
        flex-shrink: 0 !important;
        scroll-snap-align: center !important;
        margin-bottom: 0 !important;
        opacity: 1 !important;
    }
    
    #account-container.carousel-view > div:first-child {
        margin-left: 0 !important;
    }
    
    /* Carousel view single card centering */
    #account-container.carousel-view.has-single-card,
    #account-container.carousel-view:has(> div:only-child) {
        justify-content: center !important;
        overflow-x: hidden !important;
        padding: 8px 16px 16px 16px !important;
    }

    #account-container.carousel-view.has-single-card > div,
    #account-container.carousel-view:has(> div:only-child) > div {
        margin: 0 auto !important;
    }

    /* Ensure cards are visible and not transformed in carousel */
    #account-container.carousel-view .card-fade-in {
        animation: none !important;
        transform: none !important;
    }
    
    /* Make sure cards inside maintain full size */
    #account-container.carousel-view .sub-account,
    #account-container.carousel-view .card {
        width: 100% !important;
        min-height: 200px !important;
        box-shadow: none !important;
    }
    
    /* Remove neumorphic shadows in light mode carousel */
    #account-container.carousel-view .shadow-soft {
        box-shadow: none !important;
    }
    
    /* Also remove any card shadows */
    #account-container.carousel-view .btn-card,
    #account-container.carousel-view .card-body {
        box-shadow: none !important;
    }

    /* Grid View for Dashboard Cards on Mobile (2-Column Grid Layout) */
    #account-container.grid-view {
        display: grid !important;
        grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
        gap: 12px 10px !important;
        height: auto !important;
        min-height: 0 !important;
        perspective: none !important;
        transform-style: flat !important;
        margin: 15px auto 35px auto !important;
        overflow: visible !important;
        padding: 0 2px !important;
        width: 100% !important;
        max-width: 100% !important;
    }
    #account-container.grid-view > div.card-fade-in {
        position: relative !important;
        top: auto !important;
        left: auto !important;
        transform: none !important;
        width: 100% !important;
        max-width: 100% !important;
        min-width: 0 !important;
        margin-bottom: 0 !important;
        padding: 0 !important;
        opacity: 1 !important;
        display: block !important;
        box-sizing: border-box !important;
    }
    #account-container.grid-view > div.card-beyond-6 {
        display: block !important;
    }
    #account-container.grid-view .card-fade-in {
        animation: none !important;
        transform: none !important;
    }
    #account-container.grid-view .sub-account,
    #account-container.grid-view .card {
        width: 100% !important;
        min-height: 124px !important;
        height: 100% !important;
        padding: 10px 10px !important;
        border-radius: 14px !important;
        box-sizing: border-box !important;
    }
    #account-container.grid-view .btn-trigger-access-modal {
        width: 18px !important;
        height: 18px !important;
        font-size: 0.7rem !important;
    }
    #account-container.grid-view .sub-account .position-absolute {
        top: 6px !important;
        right: 6px !important;
    }
    #account-container.grid-view .card-header-row {
        margin-bottom: 6px !important;
    }
    #account-container.grid-view .card-emv-chip {
        width: 22px !important;
        height: 15px !important;
        margin-right: 4px !important;
        border-radius: 3px !important;
    }
    #account-container.grid-view .card-wifi-icon {
        font-size: 0.6rem !important;
    }
    #account-container.grid-view .card-logo-container {
        max-width: 60px !important;
        height: 18px !important;
        margin-right: 14px !important;
    }
    #account-container.grid-view .card-logo-container img {
        max-height: 15px !important;
        max-width: 55px !important;
    }
    #account-container.grid-view .card-logo-container .rounded-pill {
        font-size: 0.52rem !important;
        padding: 1px 4px !important;
    }
    #account-container.grid-view .card-name-row {
        margin-bottom: 2px !important;
    }
    #account-container.grid-view .card-holder-name {
        font-size: 0.78rem !important;
        margin-bottom: 2px !important;
        line-height: 1.15 !important;
        letter-spacing: 0.01em !important;
    }
    #account-container.grid-view .card-balance-row {
        margin-top: auto !important;
        margin-bottom: 0 !important;
    }
    #account-container.grid-view .card-balance-amount {
        font-size: 0.92rem !important;
        line-height: 1.15 !important;
    }
    #account-container.grid-view .card-balance-amount svg {
        width: 11px !important;
        height: 11px !important;
        margin-right: 2px !important;
        vertical-align: -2px !important;
    }
    #account-container.grid-view .card-balance-sub {
        font-size: 0.48rem !important;
        letter-spacing: 0.03em !important;
        margin-top: 1px !important;
    }
    #account-container.grid-view .card-tap-hint-footer {
        padding-top: 3px !important;
        margin-top: 3px !important;
        font-size: 0.52rem !important;
        letter-spacing: 0.02em !important;
    }
    #account-container.grid-view .account-card-body {
        padding: 10px 10px !important;
    }
    #account-container.grid-view .card-icon-circle-inset {
        width: 22px !important;
        height: 22px !important;
    }
    #account-container.grid-view .card-icon-circle-inset img {
        width: 12px !important;
        height: 12px !important;
    }
    #account-container.grid-view .card-status-pill-inset {
        font-size: 0.52rem !important;
        padding: 1px 4px !important;
        margin-right: 14px !important;
    }
    #account-container.grid-view .card-account-label-clean {
        font-size: 0.78rem !important;
        margin-bottom: 2px !important;
    }
    #account-container.grid-view .card-balance-clean {
        font-size: 0.92rem !important;
    }
    #account-container.grid-view .card-balance-clean svg {
        width: 11px !important;
        height: 11px !important;
    }
    #account-container.grid-view .card-balance-sublabel {
        font-size: 0.48rem !important;
        margin-bottom: 2px !important;
    }
    #account-container.grid-view .card-tap-hint-divider {
        font-size: 0.52rem !important;
        padding-top: 3px !important;
    }
    #account-container.grid-view #grid-view-more-wrap {
        display: none !important;
    }
    #account-container.grid-view .skeleton-card-item {
        position: relative !important;
        top: auto !important;
        left: auto !important;
        transform: none !important;
        width: 100% !important;
        max-width: 100% !important;
        min-width: 0 !important;
        padding: 0 !important;
        margin: 0 !important;
    }
    #account-container.grid-view .skeleton-card-item .card {
        min-height: 124px !important;
        padding: 10px 10px !important;
    }
}

/* Dashboard - Total Balance Card (same row as greeting, right edge) */
@media (max-width: 768px) {
    #account-container.search-active {
        display: flex !important;
        flex-direction: column !important;
        height: auto !important;
        margin-top: 15px !important;
    }
    #account-container.search-active > div {
        position: relative !important;
        top: auto !important;
        left: auto !important;
        transform: none !important;
        width: 100% !important;
        margin-bottom: 15px !important;
        opacity: 1 !important;
    }
    #account-container.search-active > div.card-beyond-6 {
        display: block !important;
    }
}
.dashboard-greeting-row { display: flex !important; flex-direction: row; align-items: center; justify-content: space-between; gap: 16px; width: 100%; }
.dashboard-greeting-row .greeting-main { flex: 1 1 auto; min-width: 0; }
.total-balance-card { position: relative; margin-left: auto; flex: 0 0 auto; min-width: 380px; padding: 18px 22px; border-radius: 22px; background: #e6e7ee; border: 1px solid rgba(255,255,255,0.5); box-shadow: 9px 9px 18px rgba(163,177,198,0.6), -9px -9px 18px rgba(255,255,255,0.9); display: flex; flex-direction: column; gap: 6px; }
.total-balance-label { font-size: 0.72rem; font-weight: 700; letter-spacing: 0.1em; color: #64748b; }
.total-balance-amount { display: flex; align-items: baseline; font-size: 2rem; font-weight: 800; color: #1e293b; line-height: 1.15; }
.total-balance-peso { color: #22c55e; margin-right: 8px; flex-shrink: 0; align-self: center; }
.total-balance-cents { font-size: 1.15rem; font-weight: 500; color: #94a3b8; margin-left: 2px; }
.total-balance-sub { font-size: 0.8rem; color: #94a3b8; }
.mobile-toolbar { display: flex; align-items: center; gap: 8px; padding: 6px 8px; border-radius: 999px; background: #e6e7ee; box-shadow: 6px 6px 12px rgba(163,177,198,0.55), -6px -6px 12px rgba(255,255,255,0.9); }
.mobile-search { position: relative; flex: 1 1 auto; min-width: 0; }
.mobile-search input { width: 100%; height: 36px; border: 0; outline: 0; border-radius: 999px; padding: 0 12px 0 34px; font-size: 0.88rem; color: #1e293b; background: #e6e7ee; box-shadow: inset 3px 3px 6px rgba(163,177,198,0.6), inset -3px -3px 6px rgba(255,255,255,0.9); }
.mobile-search-icon { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); font-size: 0.78rem; color: #64748b; pointer-events: none; }
.mobile-tool-btn { flex: 0 0 auto; width: 36px; height: 36px; border-radius: 50%; border: 0; display: flex; align-items: center; justify-content: center; color: #1e293b; background: #e6e7ee; box-shadow: 3px 3px 7px rgba(163,177,198,0.6), -3px -3px 7px rgba(255,255,255,0.9); font-size: 0.85rem; }
.mobile-toolbar #dashboard-view-toggle { flex: 0 0 auto; margin: 0 !important; }
body.dark-mode,
body.dark-mode .section.bg-primary,
body.dark-mode .page-view-wrapper,
body.dark-mode main {
    background-color: #121214 !important;
}
body.dark-mode .mobile-toolbar { background: #121214; box-shadow: none; border: 1px solid rgba(255,255,255,0.08); }
body.dark-mode .mobile-search input { background: #1c1c1f; color: #e2e8f0; box-shadow: none; }
body.dark-mode .mobile-search-icon { color: #8b8b94; }
body.dark-mode .mobile-tool-btn { color: #e2e8f0; background: #1c1c1f; box-shadow: none; border: 1px solid rgba(255,255,255,0.1); }
body.dark-mode .total-balance-card { background: #121214; border: 1px solid rgba(255,255,255,0.08); box-shadow: 0 6px 18px rgba(0,0,0,0.35); }
body.dark-mode .total-balance-label { color: #8b8b94; }
body.dark-mode .total-balance-amount { color: #ffffff; }
body.dark-mode .total-balance-cents { color: #6b6b74; }
body.dark-mode .total-balance-sub { color: #5f5f68; }
body.dark-mode .total-balance-add { color: #e2e8f0; background: #1c1c1f; box-shadow: none; border: 1px solid rgba(255,255,255,0.12); }
@media (max-width: 767.98px) {
    .dashboard-greeting-row { flex-direction: column !important; align-items: stretch; gap: 14px; }
    .total-balance-card { width: 100%; min-width: 0; margin-left: 0; padding: 14px 16px; }
    .total-balance-amount { font-size: 1.6rem; }
}
</style>

<!-- Dashboard Main Section -->
<div class="section bg-primary text-dark py-4 py-md-5">
    <div class="container">

        <!-- Greeting Header -->
        <div class="dashboard-greeting dashboard-greeting-row mb-4 mb-md-5">
          <div class="greeting-main">
            <h1 class="greeting-text mb-2">
                <span id="dynamic-greeting-text">Good morning</span>
                <img id="dynamic-greeting-icon" src="<?= WEB_ROOT; ?>assets/img/icons/sun-icon.svg" class="sun-icon" alt="Sun" width="48" height="48"><svg id="dynamic-greeting-sunset" class="sunset-icon greeting-hidden" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64" width="48" height="48" role="img" aria-label="Sunset"><defs><clipPath id="sunset-horizon-clip"><rect x="0" y="0" width="64" height="37"/></clipPath></defs><g clip-path="url(#sunset-horizon-clip)"><g class="sunset-sun-rotor" fill="none" stroke="#f59e0b" stroke-width="3.5" stroke-linecap="round"><circle cx="32" cy="36" r="13"/><line x1="32" y1="19" x2="32" y2="13"/><line x1="44.02" y1="23.98" x2="48.26" y2="19.74"/><line x1="49" y1="36" x2="55" y2="36"/><line x1="44.02" y1="48.02" x2="48.26" y2="52.26"/><line x1="32" y1="53" x2="32" y2="59"/><line x1="19.98" y1="48.02" x2="15.74" y2="52.26"/><line x1="15" y1="36" x2="9" y2="36"/><line x1="19.98" y1="23.98" x2="15.74" y2="19.74"/></g></g><g fill="none" stroke="#f59e0b" stroke-width="3.5" stroke-linecap="round"><line x1="8" y1="40" x2="56" y2="40"/><line x1="16" y1="47" x2="48" y2="47"/><line x1="24" y1="54" x2="40" y2="54" stroke-width="3"/></g></svg><span id="dashboard-user-name"><?= !empty($userName) ? ', ' . htmlspecialchars($userName) : ''; ?></span>
            </h1>
            <p class="greeting-tagline">Here's a quick overview of your accounts today.</p>
          </div>

            <!-- Total Balance (right edge on desktop, below greeting on mobile) -->
            <div class="total-balance-card" id="total-balance-card">
                <span class="total-balance-label">TOTAL BALANCE</span>
                <div class="total-balance-amount">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640" width="22" height="22" class="total-balance-peso"><path fill="currentColor" d="M208 96C190.3 96 176 110.3 176 128L176 192L152 192C138.7 192 128 202.7 128 216C128 229.3 138.7 240 152 240L176 240L176 272L152 272C138.7 272 128 282.7 128 296C128 309.3 138.7 320 152 320L176 320L176 512C176 529.7 190.3 544 208 544C225.7 544 240 529.7 240 512L240 416L336 416C401.6 416 458 376.5 482.7 320L520 320C533.3 320 544 309.3 544 296C544 282.7 533.3 272 520 272L495.2 272C495.7 266.7 496 261.4 496 256C496 250.6 495.7 245.3 495.2 240L520 240C533.3 240 544 229.3 544 216C544 202.7 533.3 192 520 192L482.7 192C458 135.5 401.6 96 336 96L208 96zM407.6 192L240 192L240 160L336 160C364.4 160 390 172.4 407.6 192zM240 240L430.7 240C431.6 245.2 432 250.5 432 256C432 261.5 431.5 266.8 430.7 272L240 272L240 240zM407.6 320C390 339.6 364.5 352 336 352L240 352L240 320L407.6 320z"/></svg>
                    <span id="total-balance-int">0</span><span class="total-balance-cents" id="total-balance-cents">.00</span>
                </div>
                <span class="total-balance-sub"><span id="total-balance-count">0</span> accounts active</span>
            </div>

            <!-- Mobile toolbar: search + add + card switch (below Total Balance) -->
            <div class="mobile-toolbar d-md-none">
                <div class="mobile-search">
                    <span class="fas fa-search mobile-search-icon" aria-hidden="true"></span>
                    <input type="text" id="dashboard-search" placeholder="Search" autocomplete="off" aria-label="Search accounts">
                </div>
                <?php if (canUser('account_add')): ?>
                <button type="button" class="mobile-tool-btn" data-toggle="modal" data-target="#modal-add-account" aria-label="Add account" title="Add account"><span aria-hidden="true" class="fas fa-plus"></span></button>
                <?php endif; ?>
                <div id="dashboard-view-toggle">
                    <div class="btn-group btn-group-sm neu-view-toggle" role="group" aria-label="View mode">
                        <button type="button" class="btn view-toggle-btn active" data-view="stack" title="Stack View" aria-label="Stack View">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 15 15" style="display: inline-block;"><path fill="currentColor" d="M12.5 2A1.5 1.5 0 0 1 14 3.5v6c0 .653-.418 1.206-1 1.412v.588a1.5 1.5 0 0 1-1.5 1.5h-8A1.5 1.5 0 0 1 2 11.5v-.588A1.5 1.5 0 0 1 1 9.5v-6A1.5 1.5 0 0 1 2.5 2zM3 11v.5a.5.5 0 0 0 .5.5h8a.5.5 0 0 0 .5-.5V11zm-.5-8a.5.5 0 0 0-.5.5v6a.5.5 0 0 0 .5.5h10a.5.5 0 0 0 .5-.5v-6a.5.5 0 0 0-.5-.5z"/></svg>
                        </button>
                        <button type="button" class="btn view-toggle-btn" data-view="carousel" title="Carousel View" aria-label="Carousel View">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" style="display: inline-block;"><g fill="none"><path d="M7 4h10v16H7zM3 6v12h4V6zm18 0v12h-4V6z"/><path stroke="currentColor" stroke-width="2" d="M3 6v12h4V6zm18 0v12h-4V6zM7 4h10v16H7z"/></g></svg>
                        </button>
                        <button type="button" class="btn view-toggle-btn" data-view="grid" title="Grid View" aria-label="Grid View">
                            <svg fill="currentColor" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 606.877 606.877" style="display: inline-block;"><g><g><g><path d="M58.64,280.154h162.654c32.058,0,58.14-26.082,58.14-58.14V59.36c0-32.059-26.082-58.14-58.14-58.14H58.64C26.582,1.22,0.5,27.301,0.5,59.36v162.654C0.5,254.072,26.582,280.154,58.64,280.154z M43.34,59.36c0-8.45,6.85-15.3,15.3-15.3h162.654c8.45,0,15.3,6.85,15.3,15.3v162.654c0,8.45-6.85,15.3-15.3,15.3H58.64c-8.45,0-15.3-6.85-15.3-15.3V59.36z"/><path d="M221.294,280.654H58.64c-32.334,0-58.64-26.306-58.64-58.64V59.36C0,27.025,26.306,0.72,58.64,0.72h162.654c32.334,0,58.64,26.306,58.64,58.64v162.654C279.934,254.348,253.628,280.654,221.294,280.654z M58.64,1.72C26.857,1.72,1,27.577,1,59.36v162.654c0,31.783,25.857,57.64,57.64,57.64h162.654c31.783,0,57.64-25.857,57.64-57.64V59.36c0-31.783-25.857-57.64-57.64-57.64H58.64z M221.294,237.813H58.64c-8.712,0-15.8-7.088-15.8-15.8V59.36c0-8.712,7.088-15.8,15.8-15.8h162.654c8.712,0,15.8,7.088,15.8,15.8v162.654C237.094,230.726,230.006,237.813,221.294,237.813z M58.64,44.56c-8.161,0-14.8,6.639-14.8,14.8v162.654c0,8.161,6.639,14.8,14.8,14.8h162.654c8.161,0,14.8-6.639,14.8-14.8V59.36c0-8.161-6.639-14.8-14.8-14.8H58.64z"/></g><g><path d="M548.238,1.22H385.584c-32.059,0-58.141,26.082-58.141,58.14v162.654c0,32.058,26.082,58.14,58.141,58.14h162.654c32.059,0,58.139-26.082,58.139-58.14V59.36C606.377,27.301,580.297,1.22,548.238,1.22z M563.537,222.014c0,8.45-6.85,15.3-15.299,15.3H385.584c-8.449,0-15.301-6.85-15.301-15.3V59.36c0-8.45,6.852-15.3,15.301-15.3h162.654c8.449,0,15.299,6.85,15.299,15.3V222.014z"/><path d="M548.238,280.654H385.584c-32.335,0-58.641-26.306-58.641-58.64V59.36c0-32.334,26.306-58.64,58.641-58.64h162.654c32.333,0,58.639,26.306,58.639,58.64v162.654C606.877,254.348,580.571,280.654,548.238,280.654z M385.584,1.72c-31.783,0-57.641,25.857-57.641,57.64v162.654c0,31.783,25.857,57.64,57.641,57.64h162.654c31.782,0,57.639-25.857,57.639-57.64V59.36c0-31.783-25.856-57.64-57.639-57.64H385.584z M548.238,237.813H385.584c-8.713,0-15.801-7.088-15.801-15.8V59.36c0-8.712,7.088-15.8,15.801-15.8h162.654c8.712,0,15.799,7.088,15.799,15.8v162.654C564.037,230.726,556.95,237.813,548.238,237.813z M385.584,44.56c-8.161,0-14.801,6.639-14.801,14.8v162.654c0,8.161,6.64,14.8,14.801,14.8h162.654c8.16,0,14.799-6.639,14.799-14.8V59.36c0-8.161-6.639-14.8-14.799-14.8H385.584z"/></g><g><path d="M58.64,605.657h162.654c32.058,0,58.14-26.08,58.14-58.139V384.864c0-32.059-26.082-58.141-58.14-58.141H58.64c-32.058,0-58.14,26.082-58.14,58.141v162.654C0.5,579.577,26.582,605.657,58.64,605.657z M43.34,384.864c0-8.449,6.85-15.301,15.3-15.301h162.654c8.45,0,15.3,6.852,15.3,15.301v162.654c0,8.449-6.85,15.299-15.3,15.299H58.64c-8.45,0-15.3-6.85-15.3-15.299V384.864z"/><path d="M221.294,606.157H58.64C26.306,606.157,0,579.852,0,547.519V384.864c0-32.335,26.306-58.641,58.64-58.641h162.654c32.334,0,58.64,26.306,58.64,58.641v162.654C279.934,579.852,253.628,606.157,221.294,606.157z M58.64,327.224C26.857,327.224,1,353.081,1,384.864v162.654c0,31.782,25.857,57.639,57.64,57.639h162.654c31.783,0,57.64-25.856,57.64-57.639V384.864c0-31.783-25.857-57.641-57.64-57.641H58.64z M221.294,563.317H58.64c-8.712,0-15.8-7.087-15.8-15.799V384.864c0-8.713,7.088-15.801,15.8-15.801h162.654c8.712,0,15.8,7.088,15.8,15.801v162.654C237.094,556.23,230.006,563.317,221.294,563.317z M58.64,370.063c-8.161,0-14.8,6.64-14.8,14.801v162.654c0,8.16,6.639,14.799,14.8,14.799h162.654c8.161,0,14.8-6.639,14.8-14.799V384.864c0-8.161-6.639-14.801-14.8-14.801H58.64z"/></g><g><path d="M548.238,326.724H385.584c-32.059,0-58.141,26.082-58.141,58.141v162.654c0,32.059,26.082,58.139,58.141,58.139h162.654c32.059,0,58.139-26.08,58.139-58.139V384.864C606.377,352.806,580.297,326.724,548.238,326.724z M563.537,547.519c0,8.449-6.85,15.299-15.299,15.299H385.584c-8.449,0-15.301-6.85-15.301-15.299V384.864c0-8.449,6.852-15.301,15.301-15.301h162.654c8.449,0,15.299,6.852,15.299,15.301V547.519z"/><path d="M548.238,606.157H385.584c-32.335,0-58.641-26.306-58.641-58.639V384.864c0-32.335,26.306-58.641,58.641-58.641h162.654c32.333,0,58.639,26.306,58.639,58.641v162.654C606.877,579.852,580.571,606.157,548.238,606.157z M385.584,327.224c-31.783,0-57.641,25.857-57.641,57.641v162.654c0,31.782,25.857,57.639,57.641,57.639h162.654c31.782,0,57.639-25.856,57.639-57.639V384.864c0-31.783-25.856-57.641-57.639-57.641H385.584z M548.238,563.317H385.584c-8.713,0-15.801-7.087-15.801-15.799V384.864c0-8.713,7.088-15.801,15.801-15.801h162.654c8.712,0,15.799,7.088,15.799,15.801v162.654C564.037,556.23,556.95,563.317,548.238,563.317z M385.584,370.063c-8.161,0-14.801,6.64-14.801,14.801v162.654c0,8.16,6.64,14.799,14.801,14.799h162.654c8.16,0,14.799-6.639,14.799-14.799V384.864c0-8.161-6.639-14.801-14.799-14.801H385.584z"/></g></g></g></svg>
                        </button>
                    </div>
                </div>
            </div>
        </div>
<!-- Account Cards Grid with Server-Side Skeleton Loading State -->
        <?php
            $initialSkeletonCount = (isset($_SESSION['account_count']) && $_SESSION['account_count'] > 0) ? (int)$_SESSION['account_count'] : 3;
        ?>
        <div class="row" id="account-container">
            <?php for ($i = 0; $i < $initialSkeletonCount; $i++): ?>
                <div class="col-12 col-sm-6 col-lg-4 mb-4 skeleton-card-item">
                    <div class="card bg-primary border-light shadow-soft p-4 rounded-2xl position-relative overflow-hidden" style="min-height: 180px;">
                        <div class="d-flex align-items-center justify-content-between mb-4">
                            <div class="skeleton-circle" style="width: 44px; height: 44px; border-radius: 50%;"></div>
                            <div class="skeleton-line" style="width: 50px; height: 18px; border-radius: 12px;"></div>
                        </div>
                        <div class="skeleton-line mb-3" style="width: 60%; height: 18px; border-radius: 6px;"></div>
                        <div class="skeleton-line mb-2" style="width: 80%; height: 32px; border-radius: 8px;"></div>
                        <div class="d-flex align-items-center justify-content-between pt-2 mt-2" style="border-top: 1px solid rgba(0,0,0,0.06);">
                            <div class="skeleton-line" style="width: 100px; height: 12px; border-radius: 4px;"></div>
                            <div class="skeleton-line" style="width: 14px; height: 14px; border-radius: 50%;"></div>
                        </div>
                    </div>
                </div>
            <?php endfor; ?>
        </div>

        <!-- Floating Bottom Navigation Dock (Mobile Only - < 768px) -->
        <div class="dashboard-floater-nav-wrapper d-block d-md-none">
            <nav class="dashboard-floater-nav" aria-label="Mobile Navigation">
                <!-- 1. My Accounts (Active on Dashboard) -->
                <a href="<?= WEB_ROOT; ?>account" class="floater-nav-item active text-decoration-none" title="My Accounts">
                    <div class="floater-icon-wrap">
                        <img src="<?= WEB_ROOT; ?>assets/img/favicon/favicon.ico" alt="My Accounts" width="22" height="22" class="floater-favicon-icon" style="border-radius: 6px; display: block; object-fit: contain;">
                    </div>
                    <span class="floater-nav-label">My Accounts</span>
                </a>

                <!-- 2. Transfer -->
                <a href="<?= WEB_ROOT; ?>transfer" class="floater-nav-item text-decoration-none" title="Transfer">
                    <div class="floater-icon-wrap">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2">
                            <path d="M20 10H4l5.5-6M4 14h16l-5.5 6"/>
                        </svg>
                    </div>
                    <span class="floater-nav-label">Transfer</span>
                </a>

                <!-- 3. Reports (Replaces History per request) -->
                <a href="<?= WEB_ROOT; ?>report" class="floater-nav-item text-decoration-none" title="Reports">
                    <div class="floater-icon-wrap">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 32 32" fill="currentColor">
                            <path d="M10 18h8v2h-8zm0-5h12v2H10zm0 10h5v2h-5z"/>
                            <path d="M25 5h-3V4a2 2 0 0 0-2-2h-8a2 2 0 0 0-2 2v1H7a2 2 0 0 0-2 2v21a2 2 0 0 0 2 2h18a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2ZM12 4h8v4h-8Zm13 24H7V7h3v3h12V7h3Z"/>
                        </svg>
                    </div>
                    <span class="floater-nav-label">Reports</span>
                </a>

                <!-- 4. Settings -->
                <button type="button" class="floater-nav-item btn-floater-settings text-decoration-none border-0 bg-transparent p-0" id="floater-btn-settings" aria-label="Settings" title="Settings">
                    <div class="floater-icon-wrap">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="3"></circle>
                            <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"></path>
                        </svg>
                    </div>
                    <span class="floater-nav-label">Settings</span>
                </button>
            </nav>
        </div>

    </div>
</div>

<script>
    const WEB_ROOT = '<?= WEB_ROOT; ?>';

    $(function () {

        // Dynamic Time-of-Day Greeting & Icon Logic
        function updateTimeBasedGreeting() {
            const hour = new Date().getHours();
            const greetingTextEl = document.getElementById('dynamic-greeting-text');
            const greetingIconEl = document.getElementById('dynamic-greeting-icon');

            if (!greetingTextEl || !greetingIconEl) return;

            const sunsetSvgEl = document.getElementById('dynamic-greeting-sunset');
            const showImg = (show) => {
                greetingIconEl.classList.toggle('greeting-hidden', !show);
                if (sunsetSvgEl) sunsetSvgEl.classList.toggle('greeting-hidden', show);
            };

            if (hour >= 5 && hour < 12) {
                // Morning (5:00 AM - 11:59 AM)
                greetingTextEl.textContent = 'Good morning';
                showImg(true);
                greetingIconEl.src = WEB_ROOT + 'assets/img/icons/sun-icon.svg?v=' + (window.APP_VERSION || '2.3.5');
                greetingIconEl.className = 'sun-icon';
                greetingIconEl.alt = 'Sun';
            } else if (hour >= 12 && hour < 18 && sunsetSvgEl) {
                // Afternoon (12:00 PM - 5:59 PM) - inline SVG so only the sun rotates via page CSS
                greetingTextEl.textContent = 'Good afternoon';
                showImg(false);
            } else {
                // Evening / Night (6:00 PM - 4:59 AM)
                greetingTextEl.textContent = 'Good evening';
                showImg(true);
                greetingIconEl.src = WEB_ROOT + 'assets/img/icons/moon-icon.svg?v=' + (window.APP_VERSION || '2.3.5');
                greetingIconEl.className = 'moon-icon';
                greetingIconEl.alt = 'Moon';
            }
        }

        updateTimeBasedGreeting();

        // Icon map — picks a crisp Font Awesome icon per account type
        const iconMap = [
            { keywords: ['cash', 'petty', 'pocket'], icon: 'fa-solid fa-wallet' },
            { keywords: ['bank', 'checking', 'bdo', 'bpi', 'metro', 'unionbank'], icon: 'fa-solid fa-building-columns' },
            { keywords: ['savings', 'saving', 'time deposit'], icon: 'fa-solid fa-piggy-bank' },
            { keywords: ['credit', 'card'], icon: 'fa-solid fa-credit-card' },
            { keywords: ['invest', 'stock', 'fund'], icon: 'fa-solid fa-chart-line' },
            { keywords: ['loan', 'mortgage', 'home'], icon: 'fa-solid fa-house' },
            { keywords: ['business', 'company'], icon: 'fa-solid fa-briefcase' },
        ];

        function getIcon(accountName) {
            const name = accountName.toLowerCase();
            for (const entry of iconMap) {
                if (entry.keywords.some(kw => name.includes(kw))) {
                    return entry.icon;
                }
            }
            return 'fa-solid fa-vault'; // default fallback
        }

        let isLoading = false;

        function escapeHtml(text) {
            const div = document.createElement('div');
            div.innerText = text;
            return div.innerHTML;
        }

        function renderSkeletonCards(count) {
            let html = '';
            for (let i = 0; i < count; i++) {
                html += `
                    <div class="col-12 col-sm-6 col-lg-4 mb-4 skeleton-card-item">
                        <div class="card bg-primary border-light shadow-soft p-4 rounded-2xl position-relative overflow-hidden" style="min-height: 180px;">
                            <div class="d-flex align-items-center justify-content-between mb-4">
                                <div class="skeleton-circle" style="width: 44px; height: 44px; border-radius: 50%;"></div>
                                <div class="skeleton-line" style="width: 50px; height: 18px; border-radius: 12px;"></div>
                            </div>
                            <div class="skeleton-line mb-3" style="width: 60%; height: 18px; border-radius: 6px;"></div>
                            <div class="skeleton-line mb-2" style="width: 80%; height: 32px; border-radius: 8px;"></div>
                            <div class="d-flex align-items-center justify-content-between pt-2 mt-2" style="border-top: 1px solid rgba(0,0,0,0.06);">
                                <div class="skeleton-line" style="width: 100px; height: 12px; border-radius: 4px;"></div>
                                <div class="skeleton-line" style="width: 14px; height: 14px; border-radius: 50%;"></div>
                            </div>
                        </div>
                    </div>`;
            }
            return html;
        }

        function getExpectedAccountCount() {
            const cached = localStorage.getItem('abacoos_account_count');
            if (cached && !isNaN(cached) && parseInt(cached) > 0) {
                return parseInt(cached);
            }
            return <?= (int)$initialSkeletonCount; ?>;
        }

        async function loadAccount(forceRefresh = false) {
            if (isLoading && !forceRefresh) return;
            isLoading = true;

            const container = document.getElementById('account-container');
            const expectedCount = getExpectedAccountCount();

            // If empty or showing initial skeletons, render exact matching skeleton placeholders
            if (!container.children.length || container.querySelector('.skeleton-card-item')) {
                container.innerHTML = renderSkeletonCards(expectedCount);
            }

            try {
                // Add cache-busting timestamp to force fresh data
                const timestamp = new Date().getTime();
                const root = (typeof window.WEB_ROOT !== 'undefined' && window.WEB_ROOT) ? window.WEB_ROOT : '/';
                const cleanRoot = root.endsWith('/') ? root : (root + '/');
                const response = await fetch(`${cleanRoot}home/process.php?action=fetch_account&_=${timestamp}`);
                const res = await response.json();

                if (!res || !res.status) {
                    container.innerHTML = `<div class="col-12 text-center text-dark font-italic">Failed to load accounts</div>`;
                    return;
                }

                if (!res.data || res.data.length === 0) {
                    localStorage.setItem('abacoos_account_count', 0);
                    container.innerHTML = `<div class="col-12 text-center text-dark font-italic">No accounts found</div>`;
                    return;
                }

                // Remember actual account count for instant zero-shift skeleton rendering on next load
                localStorage.setItem('abacoos_account_count', res.data.length);

                // Update Total Balance card dynamically
                const totalBal = res.data.reduce((sum, a) => sum + (parseFloat(a.balance) || 0), 0);
                const totalParts = totalBal.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }).split('.');
                const totalBalIntEl = document.getElementById('total-balance-int');
                const totalBalCentsEl = document.getElementById('total-balance-cents');
                const totalBalCountEl = document.getElementById('total-balance-count');
                if (totalBalIntEl) totalBalIntEl.textContent = totalParts[0];
                if (totalBalCentsEl) totalBalCentsEl.textContent = '.' + totalParts[1];
                if (totalBalCountEl) totalBalCountEl.textContent = res.data.length;

                // Show/hide view toggle depending on card count
                const viewToggle = document.getElementById('dashboard-view-toggle');
                if (viewToggle) {
                    if (res.data.length <= 1) {
                        viewToggle.classList.add('d-none');
                        container.classList.add('has-single-card');
                    } else {
                        viewToggle.classList.remove('d-none');
                        container.classList.remove('has-single-card');
                    }
                }

                const fragment = document.createDocumentFragment();

                res.data.forEach((account, idx) => {
                    const accountName = escapeHtml(account.account_name);
                    const isOwner = (account.is_owner == 1 || account.is_owner === true || account.is_owner === '1') && (account.is_shared != 1 && account.is_shared !== true && account.is_shared !== '1');
                    
                    // Format balance dynamically from database into integer part and superscript cents
                    let rawBalance = account.balance ? parseFloat(account.balance) : 0;
                    let formattedBalance = rawBalance.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                    let balanceParts = formattedBalance.split('.');
                    let pesoSvg = `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640" width="18" height="18" style="display:inline-block; vertical-align:-3px; margin-right:3px; fill:currentColor;"><path d="M208 96C190.3 96 176 110.3 176 128L176 192L152 192C138.7 192 128 202.7 128 216C128 229.3 138.7 240 152 240L176 240L176 272L152 272C138.7 272 128 282.7 128 296C128 309.3 138.7 320 152 320L176 320L176 512C176 529.7 190.3 544 208 544C225.7 544 240 529.7 240 512L240 416L336 416C401.6 416 458 376.5 482.7 320L520 320C533.3 320 544 309.3 544 296C544 282.7 533.3 272 520 272L495.2 272C495.7 266.7 496 261.4 496 256C496 250.6 495.7 245.3 495.2 240L520 240C533.3 240 544 229.3 544 216C544 202.7 533.3 192 520 192L482.7 192C458 135.5 401.6 96 336 96L208 96zM407.6 192L240 192L240 160L336 160C364.4 160 390 172.4 407.6 192zM240 240L430.7 240C431.6 245.2 432 250.5 432 256C432 261.5 431.5 266.8 430.7 272L240 272L240 240zM407.6 320C390 339.6 364.5 352 336 352L240 352L240 320L407.6 320z"/></svg>`;
                    let intPart = pesoSvg + balanceParts[0];
                    let centsPart = '.' + (balanceParts[1] || '00');

                    // Alternating themes fallback (ACTIVE, MARKET, SAVING)
                    const themes = [
                        { tag: 'ACTIVE', colorClass: 'icon-color-blue' },
                        { tag: 'MARKET', colorClass: 'icon-color-orange' },
                        { tag: 'SAVING', colorClass: 'icon-color-green' }
                    ];
                    const theme = themes[idx % themes.length];

                    // Theme lookup from global cardThemes.js
                    const themeKey = account.card_theme || 'default';
                    
                    const bankTheme = (themeKey && typeof getBankCardTheme === 'function')
                        ? getBankCardTheme(themeKey)
                        : null;

                    const isCustomCard = bankTheme && ((bankTheme.template && bankTheme.template.id !== 'default') || (bankTheme.logo && bankTheme.logo.id !== 'default'));

                    const wrapper = document.createElement('div');
                    wrapper.className = 'col-12 col-sm-6 col-lg-4 mb-4 card-fade-in' + (idx >= 6 ? ' card-beyond-6' : '');
                    wrapper.style.animationDelay = `${idx * 0.05}s`;

                    if (isCustomCard) {
                        let logoHtml = '';
                        if (bankTheme.logo && bankTheme.logo.id === 'none') {
                            logoHtml = '';
                        } else if (bankTheme.logoUrl) {
                            logoHtml = `<img src="${bankTheme.logoUrl}" alt="" loading="lazy" onerror="this.onerror=null; this.style.display='none'; if(this.nextElementSibling) this.nextElementSibling.style.display='inline-flex';" style="max-height: 26px; max-width: 110px; object-fit: contain; filter: ${bankTheme.logoFilter || 'none'}; transition: all 200ms ease;"><span class="font-weight-black uppercase text-xs px-2.5 py-1 rounded-pill" style="display: none; color: ${bankTheme.badgeText || '#21AC4D'}; background: ${bankTheme.badgeBg || 'rgba(33, 172, 77, 0.12)'}; font-size: 0.72rem; letter-spacing: 0.04em;">${bankTheme.logoText || 'BANK'}</span>`;
                        } else {
                            logoHtml = `<span class="font-weight-black uppercase text-xs px-2.5 py-1 rounded-pill" style="color: ${bankTheme.badgeText || '#21AC4D'}; background: ${bankTheme.badgeBg || 'rgba(33, 172, 77, 0.12)'}; font-size: 0.72rem; letter-spacing: 0.04em;">${bankTheme.logoText || 'WALLET'}</span>`;
                        }

                        let textColor = bankTheme.textColor || '#ffffff';
                        let subTextColor = bankTheme.subTextColor || 'rgba(255,255,255,0.78)';
                        let shadow = bankTheme.shadow || '0 12px 28px -6px rgba(0,0,0,0.45)';
                        const bgUrl = bankTheme.svgUrl || '';
                        let bgStyle = '';
                        
                        // Check if bg already contains url() - for custom uploads
                        if (bankTheme.bg && bankTheme.bg.includes('url(')) {
                            bgStyle = `background: ${bankTheme.bg} !important;`;
                        } else if (bgUrl) {
                            bgStyle = `background: ${bankTheme.bg || '#00026C'} url('${bgUrl}') center/cover no-repeat !important;`;
                        } else {
                            bgStyle = `background: ${bankTheme.bg || '#e6e7ee'} !important;`;
                        }

                        wrapper.innerHTML = `
                            <div class="card border-0 rounded-2xl p-4 position-relative overflow-hidden transition-all duration-300 mx-auto w-100 sub-account d-flex flex-column h-100"
                                data-a-id="${account.a_id}"
                                data-account-name="${accountName}"
                                style="${bgStyle} min-height: 180px; box-shadow: ${shadow} !important; border: none !important; border-style: none !important; border-color: transparent !important; border-radius: 1.25rem !important; overflow: hidden !important; cursor: pointer; color: ${textColor} !important;">

                                <!-- Clean 3-dot options menu trigger (No white rounded background) -->
                                <!-- Clean 3-dot options menu trigger (Only visible for owner of non-shared cards) -->
                                ${isOwner ? `
                                <div class="position-absolute" style="top: 14px; right: 14px; z-index: 10;">
                                    <button class="btn btn-link p-1 border-0 shadow-none outline-none btn-trigger-access-modal" type="button" data-a-id="${account.a_id}" data-account-name="${$('<span>').text(accountName).html()}" style="width: 24px; height: 24px; font-size: 0.85rem; color: ${textColor} !important; opacity: 0.75; background: transparent !important; box-shadow: none !important;" title="Account Options">
                                        <i class="fas fa-ellipsis-v"></i>
                                    </button>
                                </div>
                                ` : ''}

                                <!-- Top Row: EMV Chip & Official Bank Logo SVG -->
                                <div class="d-flex align-items-center justify-content-between mb-3 position-relative card-header-row" style="z-index: 2;">
                                    <!-- Metallic EMV Chip -->
                                    <div class="d-flex align-items-center">
                                        <div class="rounded-lg mr-2 position-relative overflow-hidden card-emv-chip" style="width: 38px; height: 26px; background: linear-gradient(135deg, #fbbf24 0%, #d97706 100%); border: 1px solid rgba(0,0,0,0.15); box-shadow: inset 0 1px 2px rgba(255,255,255,0.6);">
                                            <div class="position-absolute w-100" style="height: 1px; background: rgba(0,0,0,0.25); top: 50%;"></div>
                                            <div class="position-absolute h-100" style="width: 1px; background: rgba(0,0,0,0.25); left: 35%;"></div>
                                            <div class="position-absolute h-100" style="width: 1px; background: rgba(0,0,0,0.25); left: 65%;"></div>
                                        </div>
                                        <i class="fa-solid fa-wifi rotate-90 card-wifi-icon" style="font-size: 0.85rem; opacity: 0.65; color: ${textColor} !important;"></i>
                                    </div>

                                    <!-- Official Bank Logo SVG -->
                                    <div class="d-flex align-items-center justify-content-end mr-4 card-logo-container" style="max-width: 130px; height: 30px;">
                                        ${logoHtml}
                                    </div>
                                </div>

                                <!-- Cardholder Name -->
                                <div class="position-relative mb-2 card-name-row" style="z-index: 2;">
                                    <p class="font-weight-black uppercase mb-1 text-truncate card-holder-name" style="font-size: 1.05rem; color: ${textColor}; letter-spacing: 0.03em; font-family: 'Outfit', sans-serif;">
                                        ${accountName}
                                    </p>
                                </div>

                                <!-- Balance -->
                                <div class="d-flex align-items-end justify-content-between mt-auto mb-2 position-relative card-balance-row" style="z-index: 2;">
                                    <div>
                                        <div class="h3 font-weight-black mb-0 font-fira-code card-balance-amount" style="color: ${textColor}; font-size: 1.4rem;">
                                            ${intPart}<span class="cents-clean" style="font-size: 0.75em; vertical-align: super; color: ${textColor};">${centsPart}</span>
                                        </div>
                                        <span class="text-xs uppercase tracking-wider display-block font-weight-bold card-balance-sub" style="color: ${subTextColor}; font-size: 0.65rem; letter-spacing: 0.05em;">AVAILABLE BALANCE</span>
                                    </div>
                                </div>

                                <!-- Bottom Tap Hint Footer -->
                                <div class="d-flex align-items-center justify-content-between pt-2 mt-2 position-relative card-tap-hint-footer" style="border-top: 1px solid rgba(255,255,255,0.2); font-size: 0.68rem; font-weight: 800; letter-spacing: 0.04em; color: ${subTextColor} !important; z-index: 2;">
                                    <span>TAP TO VIEW DETAILS</span>
                                    <i class="fa-solid fa-arrow-right"></i>
                                </div>
                            </div>
                        `;

                        const cardEl = wrapper.querySelector('.sub-account');
                        if (cardEl && typeof applySmartCardContrast === 'function') {
                            applySmartCardContrast(cardEl, bgUrl || (bankTheme ? bankTheme.bg : null));
                        }
                    } else {
                        // Standard Neumorphic Card Design
                        wrapper.innerHTML = `
                            <div class="btn-card card bg-primary border-light shadow-soft position-relative sub-account card-concept-target"
                                data-a-id="${account.a_id}"
                                data-account-name="${accountName}">

                                <!-- 3-dot options menu trigger -->
                                <!-- 3-dot options menu trigger (Only visible for owner of non-shared cards) -->
                                ${isOwner ? `
                                <div class="position-absolute" style="top: 14px; right: 14px; z-index: 10;">
                                    <button class="btn btn-link p-1 text-gray-500 opt3-btn-icon border-0 btn-trigger-access-modal" type="button" data-a-id="${account.a_id}" data-account-name="${$('<span>').text(accountName).html()}" style="width: 26px; height: 26px; font-size: 0.7rem;" title="Account Options">
                                        <i class="fas fa-ellipsis-v"></i>
                                    </button>
                                </div>
                                ` : ''}

                                <!-- Card Body -->
                                <div class="card-body account-card-body p-4">

                                    <!-- Top Header Row: Inset Icon Circle + Inset Category Tag -->
                                    <div class="d-flex align-items-center justify-content-between mb-3.5">
                                        <div class="card-icon-circle-inset ${theme.colorClass}">
                                            <img src="${WEB_ROOT}assets/img/icons/account-card.svg" alt="Icon" width="20" height="20" class="svg-theme-icon">
                                        </div>

                                        <span class="card-status-pill-inset mr-4">
                                            ${theme.tag}
                                        </span>
                                    </div>

                                    <!-- Dynamic Account Name Label -->
                                    <p class="card-account-label-clean mb-1">${accountName}</p>

                                    <!-- Dynamic Balance Amount with Superscript Cents -->
                                    <div class="card-balance-clean mb-0">
                                        ${intPart}<span class="cents-clean">${centsPart}</span>
                                    </div>
                                    <span class="card-balance-sublabel mb-3">Available Balance</span>

                                    <!-- Bottom Tap Hint Footer -->
                                    <div class="card-tap-hint-divider mt-auto pt-3">
                                        <span>TAP TO VIEW DETAILS</span>
                                        <i class="fa-solid fa-arrow-right ml-1"></i>
                                    </div>

                                </div>
                            </div>
                        `;
                    }

                    fragment.appendChild(wrapper);
                });

                if (res.data.length > 6) {
                    const moreWrap = document.createElement('div');
                    moreWrap.id = 'grid-view-more-wrap';
                    moreWrap.className = 'col-12 text-center my-2 d-none';
                    moreWrap.innerHTML = `
                        <button type="button" class="btn btn-sm neu-btn font-weight-bold px-4 py-2 text-primary" id="btn-grid-toggle-more" style="border-radius: 999px; font-size: 0.82rem; letter-spacing: 0.02em;">
                            <span class="btn-text">View all accounts (${res.data.length})</span>
                            <i class="fas fa-chevron-down ml-2" style="font-size: 0.75rem;"></i>
                        </button>
                    `;
                    fragment.appendChild(moreWrap);
                }

                // Smooth cross-fade transition from skeletons to real cards
                const skeletons = container.querySelectorAll('.skeleton-card-item');
                const triggerView = () => {
                    const savedView = localStorage.getItem('dashboard-view-mode') || 'stack';
                    if (typeof window.applyDashboardView === 'function') {
                        window.applyDashboardView(savedView);
                    } else if (typeof initMobileCardSwap === 'function') {
                        initMobileCardSwap();
                    }
                };

                if (skeletons.length > 0) {
                    skeletons.forEach(s => {
                        s.style.transition = 'opacity 0.14s ease-out, transform 0.14s ease-out';
                        s.style.opacity = '0';
                        s.style.transform = 'translateY(-4px)';
                    });
                    setTimeout(() => {
                        container.innerHTML = '';
                        container.appendChild(fragment);
                        triggerView();
                    }, 130);
                } else {
                    container.innerHTML = '';
                    container.appendChild(fragment);
                    triggerView();
                }

            } catch (err) {
                console.error(err);
                container.innerHTML = `<div class="col-12 text-center text-dark font-italic">Error loading accounts</div>`;
            } finally {
                isLoading = false;
            }
        }

        let cardSwapTl = null;
        let cardOrder = [];

        window.stopCardSwap = function() {
            if (cardSwapTl) {
                cardSwapTl.kill();
                cardSwapTl = null;
            }
            const container = document.getElementById('account-container');
            const cards = container ? Array.from(container.querySelectorAll('.card-fade-in')) : [];
            cards.forEach(card => {
                if (typeof gsap !== 'undefined') gsap.set(card, { clearProps: 'all' });
                $(card).off('.cardswap');
                card.style.opacity = '1';
                card.style.pointerEvents = 'auto';
            });
        };

        function initMobileCardSwap() {
            if (cardSwapTl) cardSwapTl.kill();

            const isMobile = window.innerWidth < 768;
            const container = document.getElementById('account-container');
            const cards = container ? Array.from(container.querySelectorAll('.card-fade-in')) : [];

            if (!container || cards.length === 0) return;

            if (!isMobile || container.classList.contains('carousel-view') || container.classList.contains('grid-view')) {
                window.stopCardSwap();
                return;
            }

            // Single Card on Mobile: Center cleanly and remove stack transforms
            if (cards.length === 1) {
                container.classList.add('has-single-card');
                const singleCard = cards[0];
                if (typeof gsap !== 'undefined') gsap.set(singleCard, { clearProps: 'all' });
                singleCard.style.position = 'relative';
                singleCard.style.top = '0';
                singleCard.style.left = '0';
                singleCard.style.transform = 'none';
                singleCard.style.margin = '0 auto';
                singleCard.style.animation = 'none';
                singleCard.style.opacity = '1';
                $(singleCard).off('.cardswap');
                return;
            }

            container.classList.remove('has-single-card');

            if (cards.length < 2 || typeof gsap === 'undefined') return;

            // Mobile View (< 768px): 3D Stacked Deck (Max 6 Cards visible at once)
            cardOrder = cards.map((_, idx) => idx);
            const total = cards.length;
            const MAX_VISIBLE_STACK = 6;
            const verticalDistance = 14;
            const depthDistance = 25;
            const prefersReducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

            const makeSlot = (i) => {
                const isVisible = i < MAX_VISIBLE_STACK;
                const slotIndex = Math.min(i, MAX_VISIBLE_STACK - 1);
                return {
                    x: 0,
                    y: -slotIndex * verticalDistance,
                    z: prefersReducedMotion ? 0 : -slotIndex * depthDistance,
                    scale: Math.max(0.88, 1 - (slotIndex * 0.022)),
                    zIndex: total - i,
                    opacity: isVisible ? 1 : 0,
                    pointerEvents: isVisible ? 'auto' : 'none'
                };
            };

            const placeNow = (el, slot) => {
                el.style.animation = 'none';
                gsap.set(el, {
                    x: 0,
                    y: slot.y,
                    z: slot.z,
                    scale: slot.scale,
                    xPercent: -50,
                    yPercent: 0,
                    opacity: slot.opacity,
                    skewY: 0,
                    transformOrigin: 'center top',
                    zIndex: slot.zIndex,
                    pointerEvents: slot.pointerEvents,
                    force3D: true
                });
            };

            cards.forEach((card, i) => {
                placeNow(card, makeSlot(i));
            });

            let isAnimating = false;
            let queuedSwaps = 0;

            const manualSwapFrontToBack = () => {
                if (cardOrder.length < 2) return;

                // When user fast-swipes while a card is still animating,
                // smoothly accelerate the in-flight card (2.8x) so it finishes gracefully in ~60ms,
                // and queue the next swap so it fires immediately with zero dropped gestures!
                if (isAnimating) {
                    queuedSwaps = Math.min(queuedSwaps + 1, 3);
                    if (cardSwapTl) cardSwapTl.timeScale(2.8);
                    return;
                }

                isAnimating = true;

                const [front, ...rest] = cardOrder;
                const elFront = cards[front];
                if (!elFront) { isAnimating = false; return; }

                const backSlot = makeSlot(total - 1);
                const tl = gsap.timeline({
                    onComplete: () => {
                        cardOrder = [...rest, front];
                        isAnimating = false;
                        if (queuedSwaps > 0) {
                            queuedSwaps--;
                            manualSwapFrontToBack();
                        }
                    }
                });
                if (queuedSwaps > 0) {
                    tl.timeScale(1.8);
                }
                cardSwapTl = tl;

                // 1. Front card arcs downward and outward with rich 3D physical tilt (rotateX, rotateZ, translateZ)
                // Stays 100% solid and crisp during flight (no ghostly mid-air opacity drop)
                tl.to(elFront, {
                    y: '+=240',
                    z: 90,
                    rotateX: -12,
                    rotateZ: -2,
                    scale: 1.02,
                    duration: 0.32,
                    ease: 'power3.out'
                });

                // 2. Promote the remaining cards forward in depth smoothly with cascade
                tl.addLabel('promote', '-=0.22');
                rest.forEach((idx, i) => {
                    const el = cards[idx];
                    if (!el) return;
                    const slot = makeSlot(i);
                    tl.set(el, { zIndex: slot.zIndex, pointerEvents: slot.pointerEvents }, 'promote');
                    tl.to(
                        el,
                        {
                            x: 0,
                            y: slot.y,
                            z: slot.z,
                            scale: slot.scale,
                            opacity: slot.opacity,
                            rotateX: 0,
                            rotateZ: 0,
                            duration: 0.40,
                            ease: 'cubic-bezier(0.23, 1, 0.32, 1)'
                        },
                        `promote+=${Math.min(i, 5) * 0.025}`
                    );
                });

                // 3. Send top card to the back slot with signature elastic spring snap
                tl.addLabel('return', '-=0.18');
                tl.call(() => {
                    gsap.set(elFront, { zIndex: backSlot.zIndex, pointerEvents: backSlot.pointerEvents });
                }, undefined, 'return');

                tl.to(
                    elFront,
                    {
                        x: 0,
                        y: backSlot.y,
                        z: backSlot.z,
                        scale: backSlot.scale,
                        opacity: backSlot.opacity,
                        rotateX: 0,
                        rotateZ: 0,
                        duration: 0.46,
                        ease: 'back.out(1.4)'
                    },
                    'return'
                );
            };

            // Real-time 1:1 Touch Physics & Responsive Swipe Handlers
            let startY = 0;
            let currentDragY = 0;
            let touchStartTime = 0;

            cards.forEach((card, cardIndex) => {
                const $card = $(card);
                $card.off('.cardswap');

                $card.on('touchstart.cardswap', function (e) {
                    if (e.originalEvent && e.originalEvent.touches) {
                        startY = e.originalEvent.touches[0].clientY;
                        currentDragY = 0;
                        touchStartTime = Date.now();
                    }
                });

                $card.on('touchmove.cardswap', function (e) {
                    const posInOrder = cardOrder.indexOf(cardIndex);
                    if (posInOrder === 0 && e.originalEvent && e.originalEvent.touches) {
                        const touchY = e.originalEvent.touches[0].clientY;
                        const diffY = touchY - startY;
                        if (diffY > 0) {
                            currentDragY = diffY;
                            // Real-time physical 3D drag feedback (only if not mid-animation)
                            if (!isAnimating) {
                                gsap.set(card, {
                                    y: currentDragY * 0.85,
                                    z: currentDragY * 0.4,
                                    rotateX: Math.min(15, currentDragY * 0.08 * -1),
                                    rotateZ: Math.min(4, currentDragY * 0.02 * -1)
                                });
                            }
                        }
                    }
                });

                $card.on('touchend.cardswap touchcancel.cardswap', function (e) {
                    const posInOrder = cardOrder.indexOf(cardIndex);
                    if (posInOrder === 0 || isAnimating) {
                        const elapsed = Math.max(1, Date.now() - touchStartTime);
                        const velocity = currentDragY / elapsed;
                        const isSwipe = currentDragY > 25 || (currentDragY > 10 && velocity > 0.22);

                        if (isSwipe) {
                            currentDragY = 0;
                            manualSwapFrontToBack();
                        } else if (posInOrder === 0 && currentDragY > 0 && !isAnimating) {
                            currentDragY = 0;
                            // Snap back elastic
                            gsap.to(card, {
                                y: 0,
                                z: 0,
                                rotateX: 0,
                                rotateZ: 0,
                                duration: 0.32,
                                ease: 'elastic.out(0.8, 0.5)'
                            });
                        }
                    }
                });

                // Tapping a background peeking card brings it to front
                $card.on('click.cardswap', function (e) {
                    if ($(e.target).closest('[data-toggle="modal"], .btn-trigger-access-modal').length) return;
                    const posInOrder = cardOrder.indexOf(cardIndex);
                    if (posInOrder > 0) {
                        manualSwapFrontToBack();
                        e.preventDefault();
                        e.stopPropagation();
                    }
                });
            });
        }

        let prevWinWidth = window.innerWidth;
        $(window).on('resize', function () {
            if (window.innerWidth !== prevWinWidth) {
                prevWinWidth = window.innerWidth;
                initMobileCardSwap();
            }
        });

        let isRedirecting = false;

        $(document).on('click', '.sub-account', function (e) {
            sessionStorage.removeItem('a_id');
            sessionStorage.removeItem('account_id');

            // Prevent modal trigger click (3 dots)
            if ($(e.target).closest('[data-toggle="modal"], .btn-trigger-access-modal').length) return;

            if (isRedirecting) return;
            isRedirecting = true;

            const accountId = $(this).data('a-id');
            const accountName = $(this).data('account-name');

            if (!accountId) {
                isRedirecting = false;
                return;
            }

            $(this).addClass('active');

            sessionStorage.setItem('a_id', accountId);
            sessionStorage.setItem('account_name', accountName);

            setTimeout(() => {
                window.location.href = `sub-account/`;
            }, 100);
        });

        // Account Access Modal Trigger Handler
        $(document).on('click', '.btn-trigger-access-modal', function (e) {
            e.preventDefault();
            e.stopPropagation();

            const accountId = $(this).attr('data-a-id');
            const accountName = $(this).attr('data-account-name') || 'Account';

            $('#modal-access-account-id').val(accountId);
            $('#modal-access-account-name').text(accountName);
            $('#modal-access-count-label').text('Loading...');
            $('#modal-access-users-list').html(`
                <div class="text-center py-4 text-muted">
                    <i class="fas fa-spinner fa-spin mr-2"></i> Loading permissions...
                </div>
            `);

            $('#modal-access').modal('show');

            const root = (typeof window.WEB_ROOT !== 'undefined' && window.WEB_ROOT) ? window.WEB_ROOT : '/';
            const cleanRoot = root.endsWith('/') ? root : (root + '/');
            fetch(`${cleanRoot}home/process.php?action=fetch_account_access&a_id=${accountId}`)
                .then(res => res.json())
                .then(res => {
                    if (!res.status) {
                        $('#modal-access-users-list').html(`
                            <div class="neu-empty-access-well">
                                <i class="fas fa-triangle-exclamation text-danger mb-2" style="font-size: 1.5rem;"></i>
                                <p class="text-danger small font-weight-bold mb-0">${res.message || 'Error loading permissions.'}</p>
                            </div>
                        `);
                        $('#modal-access-count-label').text('0 members');
                        return;
                    }

                    const users = res.users || [];
                    $('#modal-access-count-label').text(`${users.length} ${users.length === 1 ? 'member' : 'members'}`);

                    if (users.length === 0) {
                        $('#modal-access-users-list').html(`
                            <div class="neu-empty-access-well">
                                <div class="neu-avatar-soft mx-auto mb-3" style="width: 44px; height: 44px;">
                                    <i class="fas fa-user-group" style="font-size: 1.1rem;"></i>
                                </div>
                                <h6 class="font-weight-black text-dark mb-1" style="font-size: 0.95rem;">No Team Members Found</h6>
                                <p class="text-xs text-gray-500 mb-3" style="font-size: 0.78rem;">Invite members to manage their access permissions for this account.</p>
                                <a href="${WEB_ROOT}user/" class="btn btn-pill shadow-soft font-weight-bold px-3 py-1.5 neu-btn-press btn-invite-access" style="border: 1px solid rgba(255, 255, 255, 0.9); font-size: 0.78rem;">
                                    <i class="fas fa-user-plus mr-1" style="color: #21AC4D;"></i> Invite Users
                                </a>
                            </div>
                        `);
                        return;
                    }

                    let rowsHtml = '';
                    users.forEach(user => {
                        // Smart name handling: avoid duplicate names like "sample sample"
                        const firstName = (user.first_name || '').trim();
                        const lastName = (user.last_name || '').trim();
                        let fullName = '';
                        
                        if (firstName && lastName) {
                            // If both names are identical, only show once
                            fullName = (firstName.toLowerCase() === lastName.toLowerCase()) 
                                ? firstName 
                                : `${firstName} ${lastName}`;
                        } else {
                            fullName = firstName || lastName;
                        }
                        
                        const primaryName = fullName || user.email || 'Team Member';
                        const secondaryInfo = fullName ? (user.email || '') : '';
                        const initial = primaryName.charAt(0).toUpperCase();
                        const avatarPath = (user.profile_avatar || '').trim();
                        const safeAvatarUrl = avatarPath ? cleanRoot + encodeURI(avatarPath.replace(/^\/+/, '')) : '';
                        const avatarInnerHtml = safeAvatarUrl
                            ? `<img src="${safeAvatarUrl}" alt="${$('<span>').text(primaryName).html()}" style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%; display: block;" onerror="this.style.display='none'; if(this.nextElementSibling) this.nextElementSibling.style.display='inline';"><span style="display: none;">${initial}</span>`
                            : `<span>${initial}</span>`;
                        const hasAccess = parseInt(user.has_access) === 1;
                        const isChecked = hasAccess ? 'checked' : '';
                        const switchId = `access_switch_${user.user_id}`;

                        rowsHtml += `
                            <div class="neu-access-row d-flex align-items-center justify-content-between">
                                <div class="d-flex align-items-center min-w-0 mr-3">
                                    <div class="neu-avatar-soft mr-3">
                                        ${avatarInnerHtml}
                                    </div>
                                    <div class="min-w-0" style="max-width: 260px;">
                                        <h6 class="mb-0 font-weight-bold text-dark text-truncate" style="font-size: 0.88rem; line-height: 1.25;">${$('<span>').text(primaryName).html()}</h6>
                                        ${secondaryInfo ? `<p class="text-xs text-gray-500 mb-0 text-truncate font-weight-medium" style="font-size: 0.74rem; line-height: 1.2;">${$('<span>').text(secondaryInfo).html()}</p>` : ''}
                                    </div>
                                </div>
                                <div class="custom-control custom-switch neu-custom-switch">
                                    <input type="checkbox" class="custom-control-input user-access-toggle" id="${switchId}" data-user-id="${user.user_id}" data-a-id="${accountId}" ${isChecked}>
                                    <label class="custom-control-label" for="${switchId}"></label>
                                </div>
                            </div>
                        `;
                    });

                    $('#modal-access-users-list').html(rowsHtml);
                })
                .catch(err => {
                    console.error('Fetch access error:', err);
                    $('#modal-access-users-list').html(`
                        <div class="neu-empty-access-well">
                            <i class="fas fa-triangle-exclamation text-danger mb-2" style="font-size: 1.5rem;"></i>
                            <p class="text-danger small font-weight-bold mb-0">Failed to load permissions. Please try again.</p>
                        </div>
                    `);
                    $('#modal-access-count-label').text('Error');
                });
        });

        // Switch change listener
        $(document).on('change', '.user-access-toggle', function () {
            const $switch = $(this);
            const userId = $switch.attr('data-user-id');
            const accountId = $switch.attr('data-a-id');
            const hasAccess = $switch.is(':checked') ? 1 : 0;

            $switch.prop('disabled', true);

            const formData = new FormData();
            formData.append('a_id', accountId);
            formData.append('user_id', userId);
            formData.append('has_access', hasAccess);

            const root = (typeof window.WEB_ROOT !== 'undefined' && window.WEB_ROOT) ? window.WEB_ROOT : '/';
            const cleanRoot = root.endsWith('/') ? root : (root + '/');
            fetch(`${cleanRoot}home/process.php?action=toggle_account_access`, {
                method: 'POST',
                body: formData
            })
                .then(res => res.json())
                .then(res => {
                    $switch.prop('disabled', false);
                    if (!res.status) {
                        // Revert on failure
                        $switch.prop('checked', !hasAccess);
                        if (typeof Swal !== 'undefined') {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: res.message || 'Failed to update access.'
                            });
                        }
                    }
                })
                .catch(err => {
                    console.error('Toggle error:', err);
                    $switch.prop('disabled', false);
                    $switch.prop('checked', !hasAccess);
                });
        });

        // Account Access Done Button with Lottie Success Animation (/animate)
        $(document).on('click', '#btn-done-account-access', function () {
            const $btn = $(this);
            const accountName = $('#modal-access-account-name').text().trim() || 'Account';
            const originalHtml = $btn.html();

            // Subtle button state feedback
            $btn.prop('disabled', true).html('<i class="fa-solid fa-circle-check mr-2"></i> Saved!');

            setTimeout(() => {
                $('#modal-access').modal('hide');
                $btn.prop('disabled', false).html(originalHtml);

                // Show standard Lottie Success Alert
                const lottieUrl = (typeof window.WEB_ROOT !== 'undefined' ? window.WEB_ROOT : '') + 'assets/animation/Success.json';

                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        html: `
                            <div class="d-flex justify-content-center align-items-center mb-2" style="min-height: 125px;">
                                <lottie-player src="${lottieUrl}" background="transparent" speed="1" style="width: 130px; height: 130px;" autoplay></lottie-player>
                            </div>
                            <h3 class="neu-title mb-2 text-contrast-title" style="font-family: 'Outfit', sans-serif; font-weight: 700; font-size: 1.35rem; letter-spacing: -0.02em;">Permissions Updated</h3>
                            <p class="text-secondary mb-0 font-weight-bold text-contrast-muted" style="font-size: 0.9rem;">Access permissions for <b>${$('<span>').text(accountName).html()}</b> have been saved.</p>
                        `,
                        showConfirmButton: false,
                        timer: 1600,
                        timerProgressBar: false,
                        background: document.body.classList.contains('dark-mode') ? '#18191c' : '#e6e7ee',
                        customClass: {
                            popup: 'neu-popup border-0 rounded-2xl'
                        },
                        buttonsStyling: false
                    });
                }
            }, 350);
        });

        // Touch & Press Micro-Animations for Floater Nav Items
        $(document).on('touchstart', '.floater-nav-item, .quick-action-pill', function () {
            $(this).addClass('is-touch-pressed');
        });

        $(document).on('touchend touchcancel', '.floater-nav-item, .quick-action-pill', function () {
            const $el = $(this);
            $el.removeClass('is-touch-pressed').addClass('is-touch-hover');
            setTimeout(() => {
                $el.removeClass('is-touch-hover');
            }, 300);
        });

        // Floater Settings Button triggers the mobile off-canvas drawer
        $(document).on('click', '#floater-btn-settings', function (e) {
            e.preventDefault();
            if (typeof window.openMobileDrawer === 'function') {
                window.openMobileDrawer();
            } else {
                $('#mobile-menu-btn').trigger('click');
            }
        });

        // Initial load
        loadAccount();

        // Expose globally
        window.loadAccount = loadAccount;

        // Listen for page visibility changes and refresh if coming back from another page
        document.addEventListener('visibilitychange', function() {
            if (!document.hidden) {
                // Page is visible again, check if we need to refresh
                const needsRefresh = sessionStorage.getItem('dashboard_needs_refresh');
                if (needsRefresh === 'true') {
                    sessionStorage.removeItem('dashboard_needs_refresh');
                    loadAccount(true); // Force refresh
                }
            }
        });

        // Also refresh when window gains focus (for better UX)
        // Search Filter for Account Cards
        $(document).on('input', '#dashboard-search', function () {
            const q = this.value.trim().toLowerCase();
            $('#account-container > div').each(function () {
                const text = $(this).text().toLowerCase();
                const match = q === '' || text.indexOf(q) !== -1;
                $(this).toggleClass('d-none', !match);
            });
            if (q !== '') {
                $('#account-container').addClass('search-active');
            } else {
                $('#account-container').removeClass('search-active');
                if (typeof window.applyDashboardView === 'function') {
                    window.applyDashboardView(localStorage.getItem('dashboard-view-mode') || 'stack');
                } else if (typeof initMobileCardSwap === 'function') {
                    initMobileCardSwap();
                }
            }
        });

        // View toggle (Stack vs Carousel vs Grid)
        (function() {
            const VIEW_STORAGE_KEY = 'dashboard-view-mode';
            let currentView = localStorage.getItem(VIEW_STORAGE_KEY) || 'stack';

            window.applyDashboardView = function(view) {
                if (window.innerWidth > 768) return;
                const container = document.getElementById('account-container');
                const toggleButtons = document.querySelectorAll('#dashboard-view-toggle .view-toggle-btn');
                if (!container) return;

                // Reset all view mode classes
                container.classList.remove('carousel-view', 'grid-view', 'grid-collapsed');

                if (view === 'carousel') {
                    if (typeof window.stopCardSwap === 'function') window.stopCardSwap();
                    container.classList.add('carousel-view');
                    $('#grid-view-more-wrap').addClass('d-none');
                } else if (view === 'grid') {
                    if (typeof window.stopCardSwap === 'function') window.stopCardSwap();
                    container.classList.add('grid-view');
                    $('#grid-view-more-wrap').addClass('d-none');
                } else {
                    // stack view
                    view = 'stack';
                    $('#grid-view-more-wrap').addClass('d-none');
                    if (typeof initMobileCardSwap === 'function') initMobileCardSwap();
                }

                toggleButtons.forEach(btn => {
                    btn.classList.toggle('active', btn.getAttribute('data-view') === view);
                });

                localStorage.setItem(VIEW_STORAGE_KEY, view);
                currentView = view;
            };

            $(document).on('click', '#dashboard-view-toggle .view-toggle-btn', function(e) {
                e.preventDefault();
                const view = this.getAttribute('data-view');
                if (view) window.applyDashboardView(view);
            });

            // Grid View: Toggle "View all accounts" / "Show less"
            $(document).on('click', '#btn-grid-toggle-more', function(e) {
                e.preventDefault();
                const $container = $('#account-container');
                const isCollapsed = $container.hasClass('grid-collapsed');
                if (isCollapsed) {
                    $container.removeClass('grid-collapsed');
                    $(this).find('.btn-text').text('Show less');
                    $(this).find('i').removeClass('fa-chevron-down').addClass('fa-chevron-up');
                } else {
                    $container.addClass('grid-collapsed');
                    const totalAccounts = $container.find('.card-fade-in').length;
                    $(this).find('.btn-text').text(`View all accounts (${totalAccounts})`);
                    $(this).find('i').removeClass('fa-chevron-up').addClass('fa-chevron-down');
                }
            });

            if (window.innerWidth <= 768) {
                setTimeout(() => window.applyDashboardView(currentView), 200);
            }
        })();

        window.addEventListener('focus', function() {
            const needsRefresh = sessionStorage.getItem('dashboard_needs_refresh');
            if (needsRefresh === 'true') {
                sessionStorage.removeItem('dashboard_needs_refresh');
                setTimeout(() => loadAccount(true), 100); // Small delay for better UX
            }
        });
    });
</script>
<?php if (canUser('account_add')): ?>
<script src="<?= WEB_ROOT; ?>assets/js/setupValidation.js"></script>
<script>
(function() {
    function applyCardPreview(modalPrefix, logoKey, templateKey, nameText) {
        var resolvedLogoKey = logoKey || $('#' + modalPrefix + '-bank-logo').val() || 'default';
        var resolvedTemplateKey = templateKey || $('#' + modalPrefix + '-card-theme').val() || 'default';

        if (resolvedLogoKey === 'custom') {
            var customLogoImg = $('#custom-logo-display-' + modalPrefix + ' img').attr('src');
            if (customLogoImg) {
                resolvedLogoKey = 'custom:' + customLogoImg;
            } else {
                var existingLogo = $('#' + modalPrefix + '-existing-custom-logo').val();
                if (existingLogo) resolvedLogoKey = 'custom:' + existingLogo;
            }
        }

        if (resolvedTemplateKey === 'custom') {
            var bgDiv = $('#custom-bg-display-' + modalPrefix + ' div');
            var bgStyle = bgDiv.css('background-image') || bgDiv.attr('style') || '';
            var match = bgStyle.match(/url\(["']?([^"']+)["']?\)/);
            if (match && match[1]) {
                resolvedTemplateKey = 'custom:' + match[1];
            } else {
                var existingBg = $('#' + modalPrefix + '-existing-custom-bg').val();
                if (existingBg) resolvedTemplateKey = 'custom:' + existingBg;
            }
        }

        var combinedKey = resolvedLogoKey + '_' + resolvedTemplateKey;
        var theme = typeof getBankCardTheme === 'function' ? getBankCardTheme(combinedKey) : null;

        var card = $('#preview-' + modalPrefix + '-card');
        var nameEl = $('#preview-' + modalPrefix + '-account-name');
        var balEl = $('#preview-' + modalPrefix + '-balance');
        var labelEl = $('#preview-' + modalPrefix + '-balance-label');
        var logoContainer = $('#preview-' + modalPrefix + '-logo-container');
        var statusBadge = $('#preview-' + modalPrefix + '-status-badge');

        var isDarkMode = document.body.classList.contains('dark-mode');

        if (theme && theme.svgUrl) {
            card.removeClass('card-preview-default');
            card.css({
                'background-color': 'transparent',
                'background-image': "url('" + theme.svgUrl + "')",
                'background-size': 'cover',
                'background-position': 'center',
                'background-repeat': 'no-repeat',
                'box-shadow': theme.shadow
            });
        } else {
            card.addClass('card-preview-default');
            var bg = theme ? theme.bg : '#e6e7ee';
            var shadow = theme ? theme.shadow : '6px 6px 14px #b8b9be, -6px -6px 14px #ffffff';

            if (isDarkMode && theme && theme.isNeumorphic) {
                bg = 'linear-gradient(135deg, #18191c 0%, #121214 100%)';
                shadow = '4px 4px 12px rgba(0,0,0,0.55), -2px -2px 8px rgba(255,255,255,0.04)';
            } else if (isDarkMode && !theme) {
                bg = 'linear-gradient(135deg, #18191c 0%, #121214 100%)';
                shadow = '4px 4px 12px rgba(0,0,0,0.55), -2px -2px 8px rgba(255,255,255,0.04)';
            }

            card.css({
                'background': bg,
                'background-image': 'none',
                'box-shadow': shadow
            });
        }

        var textColor = theme ? theme.textColor : '#0f172a';
        var subTextColor = theme ? theme.subTextColor : '#64748b';

        if (isDarkMode && theme && theme.isNeumorphic) {
            textColor = '#f1f5f9';
            subTextColor = '#94a3b8';
        } else if (isDarkMode && !theme) {
            textColor = '#f1f5f9';
            subTextColor = '#94a3b8';
        }

        nameEl.css('color', textColor);
        if (nameText && nameText.trim().length > 0) {
            nameEl.text(nameText.toUpperCase());
        } else {
            nameEl.text(modalPrefix === 'add' ? 'NEW ACCOUNT' : 'ACCOUNT NAME');
        }

        balEl.css('color', textColor);
        labelEl.css('color', subTextColor);

        if (resolvedLogoKey === 'none') {
            logoContainer.empty().css('display', 'none');
        } else {
            logoContainer.css('display', 'flex');
            if (theme && theme.logoUrl) {
                logoContainer.html(
                    '<img src="' + theme.logoUrl + '" alt="" onerror="this.onerror=null; this.style.display=\'none\'; if(this.nextElementSibling) this.nextElementSibling.style.display=\'inline-flex\';" style="max-height: 28px; max-width: 120px; object-fit: contain; filter: ' + (theme.logoFilter || 'none') + '; transition: all 200ms ease;"><span class="font-weight-black uppercase text-xs px-2.5 py-1 rounded-pill" style="display: none; color: ' + (theme ? theme.badgeText : '#21AC4D') + '; background: ' + (theme ? theme.badgeBg : 'rgba(33, 172, 77, 0.12)') + '; font-size: 0.72rem; letter-spacing: 0.04em;">' + (theme.logoText || 'WALLET') + '</span>'
                );
            } else {
                logoContainer.html(
                    '<span class="font-weight-black uppercase text-xs px-2.5 py-1 rounded-pill" style="color: ' + (theme ? theme.badgeText : '#21AC4D') + '; background: ' + (theme ? theme.badgeBg : 'rgba(33, 172, 77, 0.12)') + '; font-size: 0.72rem; letter-spacing: 0.04em;">' + (theme ? theme.logoText : 'WALLET') + '</span>'
                );
            }
        }

        // Real-time smart auto-invert luminance detection
        if (typeof applySmartCardContrast === 'function') {
            var isDefaultTemplate = !theme || theme.isNeumorphic || (theme.id === 'default');
            var previewBg;
            if (isDefaultTemplate) {
                previewBg = isDarkMode ? '#18191c' : '#e6e7ee';
            } else {
                previewBg = (theme && theme.svgUrl) ? theme.svgUrl : (theme ? theme.bg : null);
            }
            applySmartCardContrast(card, previewBg);
        }
    }

    window.applyCardPreview = applyCardPreview;

    function configureHomeReturn() {
        var form = document.getElementById('form-add-account');
        if (form) {
            if (!form.action.includes('returnTo=')) {
                form.action += (form.action.includes('?') ? '&' : '?') + 'returnTo=home';
            }
            var retInput = form.querySelector('input[name="returnTo"]');
            if (retInput) retInput.value = 'home';
        }
    }

    $(function() {
        configureHomeReturn();
    });

    $('#modal-add-account').on('show.bs.modal', function () {
        configureHomeReturn();
        var logoKey = $('#add-bank-logo').val() || 'default';
        var templateKey = $('#add-card-theme').val() || 'default';
        var nameVal = $('#addAccountName').val() || '';
        applyCardPreview('add', logoKey, templateKey, nameVal);
    });

    $(document).on('click', '#modal-add-account .btn-logo-select', function (e) {
        var btn = $(this);
        var logoKey = btn.data('logo');
        if (btn.is('label') || btn.hasClass('btn-custom-logo-trigger')) return;
        e.preventDefault();

        $('#modal-add-account .btn-logo-select').removeClass('active').css({
            'box-shadow': '2px 2px 6px rgba(0,0,0,0.06)',
            'transform': 'none'
        });
        btn.addClass('active').css({
            'box-shadow': 'inset 2px 2px 4px #b8b9be, inset -2px -2px 4px #ffffff',
            'transform': 'scale(0.97)'
        });
        $('#add-bank-logo').val(logoKey);

        if (logoKey !== 'custom') {
            $('#add-existing-custom-logo').val('');
            $('#custom-logo-file-add').val('');
            $('#custom-logo-display-add').html(
                '<i class="fa-solid fa-cloud-arrow-up mr-1.5" style="font-size: 0.85rem; color: #21AC4D !important;"></i><span class="font-weight-bold text-xs" style="font-size: 0.72rem; color: #1e293b !important;">Upload</span>'
            );
            $('#add-custom-logo-base64').val('');
        }

        var logoData = typeof BANK_LOGOS !== 'undefined' ? BANK_LOGOS[logoKey] : null;
        var templateKey = $('#add-card-theme').val();
        if (logoData && logoData.defaultTemplate && logoKey !== 'none' && logoKey !== 'custom') {
            templateKey = logoData.defaultTemplate;
            $('#add-card-theme').val(templateKey);

            $('#modal-add-account .btn-template-card-tile, #modal-add-account .btn-template-select').removeClass('active').css({
                'border': '1px solid rgba(255,255,255,0.4) !important',
                'box-shadow': '0 2px 6px rgba(0,0,0,0.25)',
                'transform': 'none'
            });
            $('#modal-add-account .btn-template-card-tile[data-template="' + templateKey + '"], #modal-add-account .btn-template-select[data-template="' + templateKey + '"]').addClass('active').css({
                'border': '2px solid #21AC4D !important',
                'box-shadow': '0 4px 14px rgba(33, 172, 77,0.45)',
                'transform': 'scale(0.96)'
            });

            $('#btn-custom-bg-tile-add').removeClass('active');
            var activeTile = $('#modal-add-account .btn-template-card-tile[data-template="' + templateKey + '"]')[0];
            if (activeTile && typeof activeTile.scrollIntoView === 'function') {
                activeTile.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'center' });
            }
            $('#add-existing-custom-bg').val('');
        }

        var nameVal = $('#addAccountName').val();
        applyCardPreview('add', logoKey, templateKey, nameVal);
    });

    $(document).on('change', '#custom-logo-file-add', function () {
        var file = this.files[0];
        if (!file) return;

        var reader = new FileReader();
        reader.onload = function (e) {
            var dataUrl = e.target.result;
            $('#add-bank-logo').val('custom');
            $('#add-custom-logo-base64').val(dataUrl);
            $('#custom-logo-display-add').html(
                '<img src="' + dataUrl + '" alt="Custom Logo" style="max-height: 28px; max-width: 90%; object-fit: contain;">'
            );
            $('#modal-add-account .btn-logo-select').removeClass('active').css({
                'box-shadow': '2px 2px 6px rgba(0,0,0,0.06)',
                'transform': 'none'
            });
            $('#btn-custom-logo-tile-add').addClass('active').css({
                'box-shadow': 'inset 2px 2px 4px #b8b9be, inset -2px -2px 4px #ffffff',
                'transform': 'scale(0.97)'
            });
            var templateKey = $('#add-card-theme').val() || 'default';
            var nameVal = $('#addAccountName').val();
            applyCardPreview('add', 'custom:' + dataUrl, templateKey, nameVal);
        };
        reader.readAsDataURL(file);
    });

    $(document).on('click', '#modal-add-account .btn-template-card-tile, #modal-add-account .btn-template-select', function (e) {
        var btn = $(this);
        var templateKey = btn.data('template');
        if (btn.is('label') || btn.hasClass('btn-custom-bg-trigger')) return;
        e.preventDefault();

        $('#modal-add-account .btn-template-card-tile, #modal-add-account .btn-template-select').removeClass('active').css({
            'border': '1px solid rgba(255,255,255,0.4) !important',
            'box-shadow': '0 2px 6px rgba(0,0,0,0.25)',
            'transform': 'none'
        });
        btn.addClass('active').css({
            'border': '2px solid #21AC4D !important',
            'box-shadow': '0 4px 14px rgba(33, 172, 77,0.45)',
            'transform': 'scale(0.96)'
        });
        $('#add-card-theme').val(templateKey);

        if (templateKey !== 'custom') {
            $('#add-existing-custom-bg').val('');
            $('#add-custom-bg-base64').val('');
            $('#custom-bg-file-add').val('');
            $('#custom-bg-display-add').html(
                '<i class="fa-solid fa-file-image mb-0.5" style="font-size: 0.85rem; color: #21AC4D !important;"></i><span class="font-weight-black" style="font-size: 0.6rem; color: #1e293b;">CUSTOM</span>'
            );
        }

        var logoKey = $('#add-bank-logo').val() || 'default';
        var nameVal = $('#addAccountName').val();
        applyCardPreview('add', logoKey, templateKey, nameVal);
    });

    $(document).on('change', '#custom-bg-file-add', function () {
        var file = this.files[0];
        if (!file) return;

        var reader = new FileReader();
        reader.onload = function (e) {
            var dataUrl = e.target.result;
            window._lastCustomBg = dataUrl;
            $('#add-card-theme').val('custom');
            $('#add-custom-bg-base64').val(dataUrl);
            $('#custom-bg-display-add').html(
                '<div style="width: 100%; height: 100%; background: url(\'' + dataUrl + '\') center/cover no-repeat; border-radius: 6px;"></div>'
            );
            $('#modal-add-account .btn-template-card-tile, #modal-add-account .btn-template-select').removeClass('active').css({
                'border': '1px solid rgba(255,255,255,0.4) !important',
                'box-shadow': '0 2px 6px rgba(0,0,0,0.25)',
                'transform': 'none'
            });
            $('#btn-custom-bg-tile-add').addClass('active').css({
                'border': '2px solid #21AC4D !important',
                'box-shadow': '0 4px 14px rgba(33, 172, 77,0.45)',
                'transform': 'scale(0.96)'
            });
            var logoKey = $('#add-bank-logo').val() || 'default';
            var nameVal = $('#addAccountName').val();
            applyCardPreview('add', logoKey, 'custom:' + dataUrl, nameVal);
        };
        reader.readAsDataURL(file);
    });

    var rafAddTimer;
    $(document).on('input', '#addAccountName', function () {
        var val = $(this).val();
        if (rafAddTimer) cancelAnimationFrame(rafAddTimer);
        rafAddTimer = requestAnimationFrame(function () {
            var logoKey = $('#add-bank-logo').val() || 'default';
            var templateKey = $('#add-card-theme').val() || 'default';
            applyCardPreview('add', logoKey, templateKey, val);
        });
    });

    document.addEventListener('DOMContentLoaded', function () {
        if (typeof setupValidation !== 'function') return;
        var root = (typeof window.WEB_ROOT !== 'undefined' && window.WEB_ROOT) ? window.WEB_ROOT : '<?= WEB_ROOT; ?>';
        var cleanRoot = root.endsWith('/') ? root : (root + '/');
        var base = cleanRoot + 'account/process.php';
        setupValidation('addAccountName', 'addAccountNameFeedback', function (v) {
            return base + '?action=check_add_account_name&addAccountName=' + encodeURIComponent(v);
        });
    });
})();
</script>
<?php endif; ?>