<?php
$tenantId = $_SESSION['t_id'] ?? 1;
?>
<div class="container py-4 notif-page-wrap">
    <!-- Page Header -->
    <div class="notif-page-header d-flex flex-column flex-md-row align-items-md-end justify-content-between mb-4">
        <div class="mb-3 mb-md-0">
            <div class="d-flex align-items-center flex-wrap" style="gap: 10px;">
                <h1 class="notif-page-title mb-0">Notifications</h1>
                <div class="notif-live-counts" aria-live="polite">
                    <span class="notif-count-pill">
                        <span id="stat-total-notifs" class="notif-count-num">0</span> total
                    </span>
                    <span class="notif-count-pill notif-count-pill-unread">
                        <span class="notif-count-dot"></span>
                        <span id="stat-unread-notifs" class="notif-count-num">0</span> unread
                    </span>
                </div>
            </div>
            <p class="notif-page-subtitle mb-0 mt-1">
                Activity across transactions, account permissions, and workspace security.
            </p>
        </div>

        <div class="d-flex align-items-center flex-wrap" style="gap: 8px;">
            <button type="button" id="page-btn-mark-all-read" class="notif-action-btn notif-action-btn-read">
                <i class="fa-solid fa-check-double"></i>
                <span>Mark All as Read</span>
            </button>
            <button type="button" id="page-btn-clear-all" class="notif-action-btn notif-action-btn-clear">
                <i class="fa-regular fa-trash-can"></i>
                <span>Clear All</span>
            </button>
        </div>
    </div>

    <!-- Unified Notification Workspace -->
    <div class="notif-workspace-panel">
        <!-- Integrated Filter & Search Bar -->
        <div class="notif-toolbar">
            <div class="notif-filter-strip" role="tablist" aria-label="Filter notifications">
                <button type="button" class="page-notif-filter active" data-filter="all">All</button>
                <button type="button" class="page-notif-filter" data-filter="unread">Unread</button>
                <button type="button" class="page-notif-filter" data-filter="transfer">Transfers</button>
                <button type="button" class="page-notif-filter" data-filter="account">Accounts</button>
                <button type="button" class="page-notif-filter" data-filter="user">Team &amp; Users</button>
                <button type="button" class="page-notif-filter" data-filter="security">Security</button>
            </div>

            <div class="notif-search-box">
                <i class="fas fa-search notif-search-icon" aria-hidden="true"></i>
                <input type="text" id="notif-search-input" class="notif-search-input" placeholder="Search notifications..." aria-label="Search notifications">
            </div>
        </div>

        <!-- Feed Body -->
        <div id="page-notif-list" class="notif-feed-body">
            <div class="text-center py-5 text-muted">
                <i class="fas fa-spinner fa-spin fa-lg mb-2" style="color: #21AC4D;"></i>
                <p class="text-sm mb-0">Loading notifications...</p>
            </div>
        </div>
    </div>
</div>

<style>
.notif-page-wrap {
    max-width: 1040px;
}

.notif-page-title {
    font-family: 'Outfit', sans-serif;
    font-size: 1.75rem;
    font-weight: 800;
    letter-spacing: -0.025em;
    color: #0f172a;
    line-height: 1.15;
}

.notif-page-subtitle {
    font-size: 0.875rem;
    color: #475569;
    line-height: 1.45;
}

.notif-live-counts {
    display: inline-flex;
    align-items: center;
    gap: 6px;
}

.notif-count-pill {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 4px 12px;
    border-radius: 999px;
    font-size: 0.75rem;
    font-weight: 600;
    color: #475569;
    background: #e6e7ee;
    border: 1px solid rgba(255, 255, 255, 0.55);
    box-shadow: inset 2px 2px 5px #b8b9be, inset -2px -2px 5px #ffffff;
    font-variant-numeric: tabular-nums;
}

.notif-count-num {
    font-weight: 700;
    color: #0f172a;
}

.notif-count-pill-unread {
    color: #15803d;
    background: #e6e7ee;
    box-shadow: inset 2px 2px 5px #b8b9be, inset -2px -2px 5px #ffffff;
}

.notif-count-pill-unread .notif-count-num {
    color: #15803d;
}

.notif-count-dot {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: #21AC4D;
    flex-shrink: 0;
}

/* Header Action Buttons (Matches profile/list.php .btn-session-signout) */
.notif-action-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    height: 38px;
    padding: 0 16px;
    border-radius: 10px;
    font-size: 0.8125rem;
    font-weight: 600;
    font-family: 'Outfit', sans-serif;
    cursor: pointer;
    background: #e6e7ee;
    border: 1px solid rgba(255, 255, 255, 0.55);
    box-shadow: 4px 4px 8px #b8b9be, -4px -4px 8px #ffffff;
    transition: all 0.15s ease;
    outline: none !important;
}

.notif-action-btn:hover {
    box-shadow: 5px 5px 10px #b8b9be, -5px -5px 10px #ffffff;
    transform: translateY(-1px);
}

.notif-action-btn:active {
    box-shadow: inset 2px 2px 5px #b8b9be, inset -2px -2px 5px #ffffff;
    transform: scale(0.99);
}

.notif-action-btn-read {
    color: #15803d;
}

.notif-action-btn-read:hover {
    color: #166534;
}

.notif-action-btn-clear {
    color: #dc2626;
}

.notif-action-btn-clear:hover {
    color: #b91c1c;
}

/* Main Workspace Surface (Matches profile/list.php .settings-box) */
.notif-workspace-panel {
    background: #e6e7ee;
    border: 1px solid rgba(255, 255, 255, 0.55);
    box-shadow: 6px 6px 14px #b8b9be, -6px -6px 14px #ffffff;
    border-radius: 18px;
    overflow: hidden;
    transition: all 0.2s ease;
}

.notif-toolbar {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 18px 22px;
    background: #e6e7ee;
    border-bottom: 1px solid rgba(163, 177, 198, 0.35);
}

.notif-filter-strip {
    display: flex;
    align-items: center;
    gap: 8px;
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
    scrollbar-width: none;
    padding: 4px 2px;
}

.notif-filter-strip::-webkit-scrollbar {
    display: none;
}

.page-notif-filter {
    background: #e6e7ee;
    border: 1px solid rgba(255, 255, 255, 0.55);
    box-shadow: 3px 3px 6px #b8b9be, -3px -3px 6px #ffffff;
    border-radius: 10px;
    padding: 6px 14px;
    font-size: 0.78rem;
    font-weight: 600;
    color: #475569;
    white-space: nowrap;
    transition: all 0.15s ease;
    cursor: pointer;
    outline: none !important;
}

.page-notif-filter:hover {
    color: #15803d;
    transform: translateY(-1px);
}

.page-notif-filter.active {
    background: #21AC4D;
    color: #ffffff !important;
    border-color: #1ba044;
    box-shadow: 0 2px 6px rgba(33, 172, 77, 0.25);
}

/* Integrated Search Input (Matches profile/list.php .neu-input-wrap) */
.notif-search-box {
    position: relative;
    width: 100%;
    max-width: 260px;
}

.notif-search-icon {
    position: absolute;
    left: 14px;
    top: 50%;
    transform: translateY(-50%);
    font-size: 0.78rem;
    color: #64748b;
    pointer-events: none;
}

.notif-search-input {
    width: 100%;
    height: 40px;
    padding: 0 14px 0 38px;
    border-radius: 12px;
    border: 1px solid rgba(163, 177, 198, 0.25);
    background: #e6e7ee;
    box-shadow: inset 3px 3px 6px #b8b9be, inset -3px -3px 6px #ffffff;
    color: #0f172a;
    font-size: 0.84rem;
    font-weight: 500;
    outline: none;
    transition: border-color 0.15s ease, box-shadow 0.15s ease;
}

.notif-search-input::placeholder {
    color: #64748b;
}

.notif-search-input:focus {
    border-color: #21AC4D;
    box-shadow: inset 3px 3px 6px #b8b9be, inset -3px -3px 6px #ffffff, 0 0 0 3px rgba(33, 172, 77, 0.15);
}

/* Feed Body & Notification Items */
.notif-feed-body {
    padding: 20px 22px;
    display: flex;
    flex-direction: column;
    gap: 10px;
    min-height: 220px;
    background: #e6e7ee;
}

.page-notif-card {
    background: #e6e7ee;
    border: 1px solid rgba(255, 255, 255, 0.55);
    box-shadow: 4px 4px 8px #b8b9be, -4px -4px 8px #ffffff;
    border-radius: 14px !important;
    margin-bottom: 0 !important;
    transition: all 0.15s ease;
}

.page-notif-card:hover {
    box-shadow: 5px 5px 10px #b8b9be, -5px -5px 10px #ffffff;
    transform: translateY(-1px);
}

.page-notif-card.is-unread {
    background: #edf2f0;
    border-color: rgba(33, 172, 77, 0.35);
}

.page-notif-card .notif-item-title {
    color: #0f172a !important;
}

.page-notif-card .notif-item-desc {
    color: #475569 !important;
}

.page-notif-card .notif-item-time {
    color: #64748b !important;
}

/* Dark Mode Overrides */
body.dark-mode .notif-page-title {
    color: #f8fafc;
}

body.dark-mode .notif-page-subtitle {
    color: #94a3b8;
}

body.dark-mode .notif-count-pill {
    background: rgba(255, 255, 255, 0.06);
    color: #94a3b8;
    box-shadow: none;
}

body.dark-mode .notif-count-num {
    color: #f8fafc;
}

body.dark-mode .notif-count-pill-unread {
    background: rgba(33, 172, 77, 0.16);
    color: #4ade80;
    box-shadow: none;
}

body.dark-mode .notif-count-pill-unread .notif-count-num {
    color: #4ade80;
}

body.dark-mode .notif-action-btn {
    box-shadow: none;
}

body.dark-mode .notif-action-btn:hover,
body.dark-mode .notif-action-btn:active {
    box-shadow: none;
}

body.dark-mode .notif-action-btn-read {
    background: #18191c;
    color: #4ade80;
    border-color: rgba(74, 222, 128, 0.28);
}

body.dark-mode .notif-action-btn-read:hover {
    background: rgba(33, 172, 77, 0.16);
    border-color: #21AC4D;
    color: #86efac;
}

body.dark-mode .notif-action-btn-clear {
    background: #18191c;
    color: #f87171;
    border-color: rgba(248, 113, 113, 0.28);
}

body.dark-mode .notif-action-btn-clear:hover {
    background: rgba(239, 68, 68, 0.14);
    border-color: #ef4444;
    color: #fca5a5;
}

body.dark-mode .notif-workspace-panel {
    background: #18191c;
    border-color: rgba(255, 255, 255, 0.08);
    box-shadow: none;
}

body.dark-mode .notif-toolbar {
    background: #141416;
    border-bottom-color: rgba(255, 255, 255, 0.08);
}

body.dark-mode .notif-feed-body {
    background: #18191c;
}

body.dark-mode .page-notif-filter {
    background: transparent;
    border-color: transparent;
    box-shadow: none;
    color: #94a3b8;
}

body.dark-mode .page-notif-filter:hover {
    background: rgba(255, 255, 255, 0.06);
    color: #f8fafc;
}

body.dark-mode .page-notif-filter.active {
    background: #21AC4D;
    color: #ffffff !important;
    border-color: #21AC4D;
    box-shadow: none;
}

body.dark-mode .notif-search-input {
    background: #18191c;
    border-color: rgba(255, 255, 255, 0.1);
    box-shadow: none;
    color: #f8fafc;
}

body.dark-mode .notif-search-input::placeholder {
    color: #64748b;
}

body.dark-mode .page-notif-card {
    background: #141416;
    border-color: rgba(255, 255, 255, 0.07);
    box-shadow: none;
}

body.dark-mode .page-notif-card:hover {
    background: #1c1d21;
    border-color: rgba(255, 255, 255, 0.14);
    box-shadow: none;
}

body.dark-mode .page-notif-card.is-unread {
    background: rgba(33, 172, 77, 0.09);
    border-color: rgba(33, 172, 77, 0.32);
}

body.dark-mode .page-notif-card .notif-item-title {
    color: #f8fafc !important;
}

body.dark-mode .page-notif-card .notif-item-desc {
    color: #94a3b8 !important;
}

body.dark-mode .page-notif-card .notif-item-time {
    color: #64748b !important;
}

@media (max-width: 767.98px) {
    .notif-search-box {
        max-width: 100%;
    }
    .notif-toolbar {
        padding: 12px 14px;
    }
    .notif-feed-body {
        padding: 12px 14px;
    }
}
</style>
