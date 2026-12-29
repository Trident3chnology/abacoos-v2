<!-- Notifications Modal (Abacoos /impeccable Redesign) -->
<div class="modal fade" id="modal-notifications" tabindex="-1" role="dialog" aria-labelledby="modal-notifications-title" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document" style="max-width: 480px;">
        <div class="modal-content border-0 position-relative overflow-hidden notif-modal-card">
            <div class="modal-body p-3.5 p-md-4">
                
                <!-- Modal Header -->
                <div class="d-flex align-items-start justify-content-between mb-3 px-1">
                    <div>
                        <div class="d-flex align-items-center">
                            <h3 id="modal-notifications-title" class="mb-0 font-weight-black notif-title" style="font-family: 'Outfit', sans-serif; font-size: 1.25rem; letter-spacing: -0.02em;">Notifications</h3>
                            <span id="notif-unread-pill" class="notif-unread-tag ml-2 d-none">0 new</span>
                        </div>
                        <span id="notif-header-sub" class="notif-subtitle">Workspace activity & alerts</span>
                    </div>

                    <div class="d-flex align-items-center" style="gap: 8px;">
                        <button type="button" id="btn-mark-all-read" class="notif-header-link" title="Mark all as read">
                            <i class="fa-solid fa-check mr-1 text-success"></i>
                            <span>Read all</span>
                        </button>
                        <button type="button" class="notif-modal-close" data-dismiss="modal" aria-label="Close">
                            <i class="fa-solid fa-xmark"></i>
                        </button>
                    </div>
                </div>

                <!-- Category Filter Pills -->
                <div class="notif-filter-tray mb-3 px-1" style="gap: 6px; overflow-x: auto; -webkit-overflow-scrolling: touch;">
                    <button type="button" class="notif-filter-pill notif-filter-chip active" data-filter="all">All</button>
                    <button type="button" class="notif-filter-pill notif-filter-chip" data-filter="unread">Unread</button>
                    <button type="button" class="notif-filter-pill notif-filter-chip" data-filter="transfer">Transfers</button>
                    <button type="button" class="notif-filter-pill notif-filter-chip" data-filter="account">Accounts</button>
                    <button type="button" class="notif-filter-pill notif-filter-chip" data-filter="security">Security</button>
                </div>

                <!-- Notifications Stream List (Airy, No Nested Boxes) -->
                <div class="notif-stream-container neu-notif-tray mb-3 px-1" style="max-height: 380px; overflow-y: auto;">
                    <div id="modal-notif-list" class="d-flex flex-column" style="gap: 8px;">
                        <!-- Loading State -->
                        <div class="text-center py-5 text-muted notif-empty-state">
                            <i class="fas fa-spinner fa-spin fa-2x mb-2" style="color: #21AC4D;"></i>
                            <p class="text-xs mb-0">Loading activity feed...</p>
                        </div>
                    </div>
                </div>

                <!-- Modal Footer Navigation & Actions -->
                <div class="d-flex align-items-center justify-content-between px-1 pt-2 border-top-subtle">
                    <button type="button" id="btn-clear-all-notifs" class="notif-ghost-action">
                        <i class="fa-regular fa-trash-can mr-1.5"></i>
                        <span>Clear all</span>
                    </button>
                    
                    <a href="<?= WEB_ROOT; ?>notifications" class="notif-history-action">
                        <span>All activity</span>
                        <i class="fa-solid fa-arrow-right ml-1.5"></i>
                    </a>
                </div>

            </div>
        </div>
    </div>
</div>

<style>
/* ========================================================
   Notifications Modal (/impeccable + /animate Engine)
   ======================================================== */
#modal-notifications .modal-dialog {
    transition: transform 0.22s cubic-bezier(0.23, 1, 0.32, 1) !important;
}
#modal-notifications.fade .modal-dialog {
    transform: scale(0.96) translateY(8px);
}
#modal-notifications.show .modal-dialog {
    transform: scale(1) translateY(0);
}

.notif-modal-card {
    background: #e6e7ee;
    border-radius: 22px !important;
    border: 1px solid rgba(255, 255, 255, 0.6) !important;
    box-shadow: 8px 8px 18px rgba(0, 0, 0, 0.22), -4px -4px 12px rgba(255, 255, 255, 0.35) !important;
}
.notif-title {
    color: #0f172a;
    line-height: 1.2;
}
.notif-subtitle {
    font-size: 0.74rem;
    color: #64748b;
    display: block;
    margin-top: 3px;
}
.notif-unread-tag {
    background: rgba(33, 172, 77, 0.12);
    color: #21AC4D;
    font-size: 0.68rem;
    font-weight: 700;
    padding: 2px 8px;
    border-radius: 999px;
    line-height: 1.3;
    white-space: nowrap;
}

/* Header Links & Buttons (Neumorphic Light Mode) */
.notif-header-link {
    background: #e6e7ee;
    border: 1px solid rgba(255, 255, 255, 0.55);
    border-radius: 999px;
    padding: 5px 12px;
    font-size: 0.74rem;
    font-weight: 600;
    color: #475569;
    box-shadow: 3px 3px 6px #b8b9be, -3px -3px 6px #ffffff;
    transition: all 0.18s cubic-bezier(0.23, 1, 0.32, 1);
    cursor: pointer;
    display: inline-flex;
    align-items: center;
}
.notif-header-link:hover {
    color: #21AC4D;
}
.notif-header-link:active {
    box-shadow: inset 2px 2px 5px #b8b9be, inset -2px -2px 5px #ffffff;
}
.notif-modal-close {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    border: 1px solid rgba(255, 255, 255, 0.55);
    background: #e6e7ee;
    color: #64748b;
    box-shadow: 3px 3px 6px #b8b9be, -3px -3px 6px #ffffff;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 0.9rem;
    cursor: pointer;
    transition: all 0.18s ease;
}
.notif-modal-close:hover {
    color: #0f172a;
}
.notif-modal-close:active {
    box-shadow: inset 2px 2px 5px #b8b9be, inset -2px -2px 5px #ffffff;
}

/* Category Filter Bar */
.notif-filter-tray {
    display: flex;
    align-items: center;
    scrollbar-width: none;
}
.notif-filter-tray::-webkit-scrollbar {
    display: none;
}
.notif-filter-pill,
.notif-filter-chip {
    background: #f1f3f7;
    border: 1px solid rgba(0, 0, 0, 0.05);
    border-radius: 999px;
    padding: 4px 13px;
    font-size: 0.74rem;
    font-weight: 600;
    color: #64748b;
    white-space: nowrap;
    transition: all 0.18s cubic-bezier(0.23, 1, 0.32, 1);
    cursor: pointer;
    outline: none !important;
}
.notif-filter-pill:hover,
.notif-filter-chip:hover {
    color: #21AC4D;
    background: #eaedf3;
}
.notif-filter-pill.active,
.notif-filter-chip.active {
    background: #21AC4D !important;
    color: #ffffff !important;
    border-color: #21AC4D !important;
    box-shadow: 0 2px 8px rgba(33, 172, 77, 0.32);
}

/* Notifications Stream List */
.notif-stream-container {
    max-height: 380px;
    overflow-y: auto;
    scrollbar-width: thin;
    scrollbar-color: rgba(148, 163, 184, 0.3) transparent;
}
.notif-stream-container::-webkit-scrollbar {
    width: 4px;
}
.notif-stream-container::-webkit-scrollbar-thumb {
    background: rgba(148, 163, 184, 0.3);
    border-radius: 999px;
}

/* Notification Item Row */
.notif-feed-item,
.notif-card-item {
    background: #ffffff;
    border-radius: 14px !important;
    padding: 12px 14px !important;
    display: flex !important;
    flex-direction: row !important;
    align-items: flex-start !important;
    gap: 12px !important;
    border: 1px solid rgba(0, 0, 0, 0.06) !important;
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.03) !important;
    transition: all 0.18s cubic-bezier(0.23, 1, 0.32, 1);
    cursor: pointer;
    position: relative;
    user-select: none;
}
.notif-feed-item:hover,
.notif-card-item:hover {
    background: #f8fafc;
    border-color: rgba(0, 0, 0, 0.1) !important;
    transform: translateY(-1px);
}
.notif-feed-item.is-unread,
.notif-card-item.is-unread {
    background: rgba(33, 172, 77, 0.04);
    border-color: rgba(33, 172, 77, 0.28) !important;
}
.notif-feed-item .notif-icon-box,
.notif-feed-item .notif-icon-bubble,
.notif-card-item .notif-icon-box,
.notif-card-item .notif-icon-bubble {
    width: 36px !important;
    height: 36px !important;
    min-width: 36px !important;
    max-width: 36px !important;
    border-radius: 11px !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    font-size: 0.95rem !important;
    margin-top: 1px !important;
    flex-shrink: 0 !important;
}
.notif-feed-item .notif-row-header,
.notif-card-item .notif-title-row {
    display: flex !important;
    align-items: center !important;
    justify-content: space-between !important;
    width: 100% !important;
    margin-bottom: 2px !important;
}
.notif-feed-item .notif-item-title,
.notif-card-item .notif-title {
    font-size: 0.84rem !important;
    font-weight: 700 !important;
    color: #0f172a !important;
    margin-bottom: 0 !important;
    line-height: 1.25 !important;
    font-family: 'Outfit', sans-serif !important;
}
.notif-feed-item .notif-item-time,
.notif-card-item .notif-time {
    font-size: 0.68rem !important;
    color: #94a3b8 !important;
    white-space: nowrap !important;
    margin-left: 8px !important;
    font-weight: 500 !important;
}
.notif-feed-item .notif-item-desc,
.notif-card-item .notif-desc {
    font-size: 0.75rem !important;
    color: #64748b !important;
    line-height: 1.38 !important;
    margin-bottom: 0 !important;
    word-break: break-word !important;
}
.notif-pulse-dot,
.notif-unread-dot {
    width: 6px !important;
    height: 6px !important;
    border-radius: 50% !important;
    background-color: #21AC4D !important;
    box-shadow: 0 0 0 2px rgba(33, 172, 77, 0.25) !important;
    display: inline-block !important;
    flex-shrink: 0 !important;
    margin-left: 6px !important;
}

/* Footer Actions */
.border-top-subtle {
    border-top: 1px solid rgba(0, 0, 0, 0.06);
}
.notif-ghost-action,
.notif-ghost-btn {
    background: transparent;
    border: none;
    color: #94a3b8;
    font-size: 0.76rem;
    font-weight: 600;
    padding: 4px 6px;
    cursor: pointer;
    transition: color 0.18s ease;
    display: inline-flex;
    align-items: center;
}
.notif-ghost-action:hover,
.notif-ghost-btn:hover {
    color: #ef4444;
}
.notif-history-action,
.notif-pill-cta {
    color: #21AC4D !important;
    font-size: 0.78rem;
    font-weight: 700;
    display: inline-flex;
    align-items: center;
    text-decoration: none !important;
    transition: all 0.18s ease;
    padding: 4px 8px;
    border-radius: 8px;
}
.notif-history-action:hover,
.notif-pill-cta:hover {
    background: rgba(33, 172, 77, 0.08);
    transform: translateX(2px);
}

.notif-more-banner {
    color: #64748b;
    border-top: 1px dashed rgba(0, 0, 0, 0.08);
}
.notif-more-banner a:hover {
    text-decoration: underline !important;
}

/* ========================================================
   Dark Mode Surface Adaptations (/impeccable High Craft)
   ======================================================== */
body.dark-mode .notif-modal-card {
    background: #131417 !important;
    border: 1px solid rgba(255, 255, 255, 0.08) !important;
    box-shadow: 0 24px 64px -12px rgba(0, 0, 0, 0.8), 0 0 1px rgba(255, 255, 255, 0.1) !important;
}
body.dark-mode .notif-title {
    color: #f8fafc !important;
}
body.dark-mode .notif-subtitle {
    color: #94a3b8 !important;
}
body.dark-mode .notif-header-link {
    background: transparent !important;
    border-color: rgba(255, 255, 255, 0.1) !important;
    color: #cbd5e1 !important;
    box-shadow: none !important;
}
body.dark-mode .notif-header-link:hover {
    background: rgba(33, 172, 77, 0.15) !important;
    color: #21AC4D !important;
    border-color: rgba(33, 172, 77, 0.35) !important;
}
body.dark-mode .notif-modal-close {
    background: transparent !important;
    border-color: rgba(255, 255, 255, 0.08) !important;
    color: #94a3b8 !important;
    box-shadow: none !important;
}
body.dark-mode .notif-modal-close:hover {
    background: rgba(255, 255, 255, 0.08) !important;
    color: #f8fafc !important;
}

body.dark-mode .notif-filter-pill,
body.dark-mode .notif-filter-chip {
    background: #1b1c20 !important;
    border-color: rgba(255, 255, 255, 0.07) !important;
    color: #94a3b8 !important;
}
body.dark-mode .notif-filter-pill:hover,
body.dark-mode .notif-filter-chip:hover {
    color: #21AC4D !important;
    background: #222429 !important;
}
body.dark-mode .notif-filter-pill.active,
body.dark-mode .notif-filter-chip.active {
    background: #21AC4D !important;
    color: #ffffff !important;
    border-color: #21AC4D !important;
    box-shadow: 0 2px 10px rgba(33, 172, 77, 0.4) !important;
}

body.dark-mode .notif-feed-item,
body.dark-mode .notif-card-item {
    background: #18191d !important;
    border: 1px solid rgba(255, 255, 255, 0.06) !important;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.3) !important;
}
body.dark-mode .notif-feed-item:hover,
body.dark-mode .notif-card-item:hover {
    background: #1e2025 !important;
    border-color: rgba(255, 255, 255, 0.1) !important;
    box-shadow: 0 4px 14px rgba(0, 0, 0, 0.45) !important;
}
body.dark-mode .notif-feed-item.is-unread,
body.dark-mode .notif-card-item.is-unread {
    background: #1c2227 !important;
    border-color: rgba(33, 172, 77, 0.35) !important;
}
body.dark-mode .notif-item-title,
body.dark-mode .notif-title {
    color: #f1f5f9 !important;
}
body.dark-mode .notif-item-desc,
body.dark-mode .notif-desc {
    color: #94a3b8 !important;
}
body.dark-mode .notif-item-time,
body.dark-mode .notif-time {
    color: #64748b !important;
}
body.dark-mode .border-top-subtle {
    border-top-color: rgba(255, 255, 255, 0.06) !important;
}
body.dark-mode .notif-ghost-action {
    color: #64748b !important;
}
body.dark-mode .notif-ghost-action:hover {
    color: #f87171 !important;
}
body.dark-mode .notif-more-banner {
    border-top-color: rgba(255, 255, 255, 0.08) !important;
    color: #94a3b8 !important;
}

/* Reduced Motion Support */
@media (prefers-reduced-motion: reduce) {
    #modal-notifications .modal-dialog {
        transition: none !important;
        transform: none !important;
    }
}
</style>
