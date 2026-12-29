/**
 * Abacoos v2 - Notifications & User Profile Client Controller (/impeccable + /animate Engine)
 * Provides seamless AJAX updates, unread counters, polished feedback, and tab navigation.
 */
(function ($) {
    'use strict';

    /**
     * Resilient web root resolver for localhost, subfolders, or root domains
     */
    const getRoot = () => {
        if (typeof window.WEB_ROOT !== 'undefined' && window.WEB_ROOT && window.WEB_ROOT !== '/') {
            return window.WEB_ROOT.endsWith('/') ? window.WEB_ROOT : window.WEB_ROOT + '/';
        }
        // Auto-detect subfolder from current window pathname if applicable
        const match = window.location.pathname.match(/^\/([^\/]+)\//);
        if (match && !['include', 'assets', 'api', 'home', 'transaction', 'category', 'reports', 'profile', 'notifications'].includes(match[1])) {
            return `/${match[1]}/`;
        }
        return (typeof window.WEB_ROOT !== 'undefined' && window.WEB_ROOT) ? window.WEB_ROOT : '/';
    };

    let cachedNotifications = [];
    let currentFilter = 'all';

    // Persistent storage keys for persistent read/clear state across sessions & tabs
    const STORAGE_KEY_READ_ID = 'abacoos_notif_last_read';
    const STORAGE_KEY_CLEARED_ID = 'abacoos_notif_cleared_until';
    const STORAGE_KEY_CLICKED_IDS = 'abacoos_notif_clicked_ids';

    const getLastReadId = () => parseInt(localStorage.getItem(STORAGE_KEY_READ_ID) || '0', 10);
    const getClearedUntilId = () => parseInt(localStorage.getItem(STORAGE_KEY_CLEARED_ID) || '0', 10);
    const getClickedIds = () => {
        try {
            return JSON.parse(localStorage.getItem(STORAGE_KEY_CLICKED_IDS) || '[]');
        } catch (e) {
            return [];
        }
    };
    const setLastReadId = (id) => {
        const val = Math.max(getLastReadId(), parseInt(id || 0, 10));
        localStorage.setItem(STORAGE_KEY_READ_ID, val);
        return val;
    };
    const setClearedUntilId = (id) => {
        const val = Math.max(getClearedUntilId(), parseInt(id || 0, 10));
        localStorage.setItem(STORAGE_KEY_CLEARED_ID, val);
        return val;
    };
    const addClickedId = (id) => {
        const list = getClickedIds();
        const numId = parseInt(id, 10);
        if (numId > 0 && !list.includes(numId)) {
            list.push(numId);
            localStorage.setItem(STORAGE_KEY_CLICKED_IDS, JSON.stringify(list));
        }
    };

    // -------------------------------------------------------------
    // 1. NOTIFICATIONS ENGINE
    // -------------------------------------------------------------
    function updateNotifBadges(unreadCount) {
        const count = parseInt(unreadCount, 10) || 0;
        const $badges = $('.header-notif-badge');
        const $pill = $('#notif-unread-pill');
        const $subtitle = $('#notif-header-sub');
        const $statUnread = $('#stat-unread-notifs');

        if (count > 0) {
            $badges.removeClass('d-none').text(count > 99 ? '99+' : count);
            if ($pill.length) $pill.removeClass('d-none').text(`${count} new`);
            if ($subtitle.length) $subtitle.text(`You have ${count} unread activity update${count > 1 ? 's' : ''}`);
            if ($statUnread.length) $statUnread.text(count);
        } else {
            $badges.addClass('d-none').text('0');
            if ($pill.length) $pill.addClass('d-none').text('');
            if ($subtitle.length) $subtitle.text("You're all caught up!");
            if ($statUnread.length) $statUnread.text(0);
        }
    }

    function renderNotifItems(items, containerSelector, isFullPage = false) {
        const $container = $(containerSelector);
        if (!$container.length) return;

        $container.empty();

        if (!items || items.length === 0) {
            $container.html(`
                <div class="text-center py-5 text-muted notif-empty-state">
                    <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-2.5" style="width: 44px; height: 44px; background: rgba(33, 172, 77, 0.1); color: #21AC4D;">
                        <i class="fa-solid fa-check text-base"></i>
                    </div>
                    <p class="font-weight-bold text-xs mb-1 text-dark" style="color: inherit;">All caught up!</p>
                    <p class="text-xs text-muted mb-0" style="font-size: 0.72rem;">No notifications in this filter view.</p>
                </div>
            `);
            return;
        }

        const cardClass = isFullPage ? 'page-notif-card' : 'notif-feed-item notif-card-item';
        
        // Modal popup shows the latest 8 recent alerts to keep UX clean, fast, and not overcrowded.
        // Full notifications page displays the entire historical record.
        const MODAL_MAX_ITEMS = 8;
        const displayItems = (!isFullPage && items.length > MODAL_MAX_ITEMS)
            ? items.slice(0, MODAL_MAX_ITEMS)
            : items;

        displayItems.forEach((item, index) => {
            const unreadClass = !item.is_read ? 'is-unread' : '';
            const unreadDot = !item.is_read ? '<span class="notif-pulse-dot notif-unread-dot" title="Unread"></span>' : '';
            
            // Refined pastel category coloring
            let bubbleStyle = 'background: rgba(100, 116, 139, 0.12) !important; color: #64748b !important;';
            const theme = (item.theme || '').toLowerCase();
            const action = (item.action || '').toLowerCase();

            if (theme === 'account') {
                if (action.includes('delete') || action.includes('remove')) {
                    bubbleStyle = 'background: rgba(239, 68, 68, 0.12) !important; color: #f87171 !important;';
                } else {
                    bubbleStyle = 'background: rgba(59, 130, 246, 0.12) !important; color: #3b82f6 !important;';
                }
            } else if (theme === 'transfer') {
                bubbleStyle = 'background: rgba(33, 172, 77, 0.12) !important; color: #21AC4D !important;';
            } else if (theme === 'security' || theme === 'user') {
                bubbleStyle = 'background: rgba(168, 85, 247, 0.12) !important; color: #c084fc !important;';
            } else if (theme === 'category') {
                bubbleStyle = 'background: rgba(245, 158, 11, 0.12) !important; color: #f59e0b !important;';
            }

            $container.append(`
                <div class="${cardClass} ${unreadClass}" data-id="${item.id}" data-module="${(item.module || '').toLowerCase()}" data-theme="${theme}" style="display: flex !important; flex-direction: row !important; align-items: flex-start !important; gap: 12px !important; padding: 12px 14px !important; border-radius: 14px !important; margin-bottom: 8px !important; cursor: pointer; position: relative; width: 100% !important; box-sizing: border-box !important;">
                    <div class="notif-icon-box notif-icon-bubble flex-shrink-0" style="width: 36px !important; height: 36px !important; min-width: 36px !important; max-width: 36px !important; border-radius: 10px !important; display: flex !important; align-items: center !important; justify-content: center !important; font-size: 0.95rem !important; margin-top: 1px !important; flex-shrink: 0 !important; ${bubbleStyle}">
                        <i class="${item.icon || 'fa-solid fa-bell'}"></i>
                    </div>
                    <div class="flex-grow-1" style="min-width: 0 !important; flex: 1 1 0% !important; display: block !important;">
                        <div class="notif-row-header notif-title-row" style="display: flex !important; align-items: center !important; justify-content: space-between !important; width: 100% !important; margin-bottom: 2px !important;">
                            <div class="d-flex align-items-center" style="min-width: 0; display: flex !important; align-items: center !important;">
                                <h4 class="notif-item-title notif-title text-truncate" style="font-size: 0.84rem !important; font-weight: 700 !important; font-family: 'Outfit', sans-serif !important; line-height: 1.25 !important; margin: 0 !important;">${item.title}</h4>
                                ${unreadDot}
                            </div>
                            <span class="notif-item-time notif-time" style="font-size: 0.68rem !important; color: #94a3b8 !important; white-space: nowrap !important; margin-left: 8px !important; font-weight: 500 !important;">${item.time_ago}</span>
                        </div>
                        <p class="notif-item-desc notif-desc" style="font-size: 0.75rem !important; color: #94a3b8 !important; line-height: 1.4 !important; margin: 0 !important; word-break: break-word !important;">${item.description}</p>
                    </div>
                </div>
            `);
        });

        // In modal, append clean notice when there are more notifications in history
        if (!isFullPage && items.length > MODAL_MAX_ITEMS) {
            const root = getRoot();
            $container.append(`
                <div class="text-center py-2 px-1 notif-more-banner" style="font-size: 0.72rem; color: #64748b; border-top: 1px dashed rgba(0,0,0,0.08); margin-top: 4px;">
                    <span>Showing recent ${MODAL_MAX_ITEMS} of ${items.length} activities</span> &middot;
                    <a href="${root}notifications" class="font-weight-bold ml-1" style="color: #21AC4D;">View all in history &rarr;</a>
                </div>
            `);
        }
    }

    function filterAndDisplayNotifications() {
        let filtered = cachedNotifications;

        if (currentFilter === 'unread') {
            filtered = cachedNotifications.filter(n => !n.is_read);
        } else if (currentFilter === 'transfer') {
            filtered = cachedNotifications.filter(n => ['transfer', 'transaction'].includes(n.theme));
        } else if (currentFilter === 'account') {
            filtered = cachedNotifications.filter(n => ['account', 'sub-account'].includes(n.theme));
        } else if (currentFilter === 'user') {
            filtered = cachedNotifications.filter(n => n.theme === 'user');
        } else if (currentFilter === 'security') {
            filtered = cachedNotifications.filter(n => ['system', 'user', 'security'].includes(n.theme));
        }

        const searchQuery = ($('#notif-search-input').val() || '').trim().toLowerCase();
        if (searchQuery) {
            filtered = filtered.filter(n =>
                (n.title && n.title.toLowerCase().includes(searchQuery)) ||
                (n.description && n.description.toLowerCase().includes(searchQuery)) ||
                (n.module && n.module.toLowerCase().includes(searchQuery))
            );
        }

        renderNotifItems(filtered, '#modal-notif-list', false);
        renderNotifItems(filtered, '#page-notif-list', true);
    }

    function loadNotifications(silent = false) {
        const root = getRoot();
        const lastReadId = getLastReadId();
        const clearedUntilId = getClearedUntilId();
        const clickedIds = getClickedIds().join(',');

        // Only show spinner on initial load when we don't already have cached items
        if (!silent && cachedNotifications.length === 0) {
            $('#modal-notif-list').html(`
                <div class="text-center py-5 text-muted notif-empty-state">
                    <i class="fas fa-spinner fa-spin fa-2x mb-2" style="color: #21AC4D;"></i>
                    <p class="text-xs mb-0">Loading activity feed...</p>
                </div>
            `);
        }

        fetch(`${root}include/notification-process.php?action=fetch_notifications&last_read_id=${lastReadId}&cleared_until_id=${clearedUntilId}&read_ids=${clickedIds}`)
            .then(res => res.json())
            .then(data => {
                if (data && data.status) {
                    cachedNotifications = data.notifications || [];
                    
                    // Apply any local clicked IDs
                    const clicked = getClickedIds();
                    if (clicked.length > 0) {
                        cachedNotifications.forEach(n => {
                            if (clicked.includes(n.id)) n.is_read = true;
                        });
                    }

                    const effectiveUnread = cachedNotifications.filter(n => !n.is_read).length;
                    updateNotifBadges(effectiveUnread);
                    $('#stat-total-notifs').text(data.total_count || cachedNotifications.length);
                    filterAndDisplayNotifications();
                }
            })
            .catch(err => {
                console.warn('Notifications fetch notice:', err);
            });
    }

    // Filter Chips (Modal & Full Page)
    $(document).on('click', '.notif-filter-pill, .notif-filter-chip, .page-notif-filter', function () {
        const $btn = $(this);
        const filter = $btn.data('filter') || 'all';
        currentFilter = filter;

        // Sync active states across modal & full page
        $('.notif-filter-pill, .notif-filter-chip').removeClass('active');
        $(`.notif-filter-pill[data-filter="${filter}"], .notif-filter-chip[data-filter="${filter}"]`).addClass('active');

        $('.page-notif-filter').removeClass('active');
        $(`.page-notif-filter[data-filter="${filter}"]`).addClass('active');

        filterAndDisplayNotifications();
    });

    // Search Filter on Full Page
    $(document).on('input', '#notif-search-input', function () {
        filterAndDisplayNotifications();
    });

    // Mark Single Notification as Read
    $(document).on('click', '.notif-feed-item, .notif-card-item, .page-notif-card', function (e) {
        const $card = $(this);
        const id = parseInt($card.data('id'), 10);
        if (!id || !$card.hasClass('is-unread')) return;

        // Optimistic UI update
        $card.removeClass('is-unread');
        $card.find('.notif-pulse-dot, .notif-unread-dot').remove();
        
        addClickedId(id);
        const notif = cachedNotifications.find(n => n.id === id);
        if (notif) notif.is_read = true;
        const unread = cachedNotifications.filter(n => !n.is_read).length;
        updateNotifBadges(unread);

        const root = getRoot();
        fetch(`${root}include/notification-process.php?action=mark_read&id=${id}`, { method: 'POST' })
            .catch(() => {});
    });

    // Mark All as Read (Modal & Full Page)
    $(document).on('click', '#btn-mark-all-read, #page-btn-mark-all-read', function (e) {
        e.preventDefault();
        const root = getRoot();

        // Optimistic update
        const highestId = cachedNotifications.length > 0 ? Math.max(...cachedNotifications.map(n => n.id || 0)) : 0;
        if (highestId > 0) {
            setLastReadId(highestId);
        }
        cachedNotifications.forEach(n => n.is_read = true);
        updateNotifBadges(0);
        filterAndDisplayNotifications();

        fetch(`${root}include/notification-process.php?action=mark_all_read`, { method: 'POST' })
            .then(res => res.json())
            .then(data => {
                if (data && data.status) {
                    if (data.last_read_id) {
                        setLastReadId(data.last_read_id);
                    }
                    if (typeof showLottieSuccessAlert === 'function') {
                        showLottieSuccessAlert('All Caught Up', 'All notifications marked as read.');
                    }
                }
            })
            .catch(err => console.error(err));
    });

    // Clear All Notifications
    $(document).on('click', '#btn-clear-all-notifs, #page-btn-clear-all', function (e) {
        e.preventDefault();
        const root = getRoot();

        const doClear = () => {
            const highestId = cachedNotifications.length > 0 ? Math.max(...cachedNotifications.map(n => n.id || 0)) : 0;
            if (highestId > 0) {
                setClearedUntilId(highestId);
                setLastReadId(highestId);
            }
            cachedNotifications = [];
            updateNotifBadges(0);
            filterAndDisplayNotifications();
            $('#stat-total-notifs').text(0);

            fetch(`${root}include/notification-process.php?action=clear_all`, { method: 'POST' })
                .then(res => res.json())
                .then(data => {
                    if (data && data.status) {
                        if (data.cleared_until_id) {
                            setClearedUntilId(data.cleared_until_id);
                            setLastReadId(data.cleared_until_id);
                        }
                        if (typeof showLottieSuccessAlert === 'function') {
                            showLottieSuccessAlert('Cleared!', 'All notifications dismissed.');
                        }
                    }
                })
                .catch(err => console.error(err));
        };

        if (typeof showNeuConfirmDialog === 'function') {
            showNeuConfirmDialog({
                title: 'Clear Notifications',
                subtitle: 'Remove activity alerts',
                text: 'Dismiss all current alerts from this workspace list?',
                confirmButtonText: '<i class="fa-regular fa-trash-can mr-2"></i> Clear All'
            }).then(result => {
                if (result.isConfirmed) doClear();
            });
        } else if (typeof Swal !== 'undefined') {
            Swal.fire({
                title: 'Clear Notifications?',
                text: 'This will dismiss all current alerts.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#21AC4D',
                confirmButtonText: 'Yes, clear all'
            }).then(result => {
                if (result.isConfirmed) doClear();
            });
        } else {
            if (confirm('Clear all notifications?')) doClear();
        }
    });

    // -------------------------------------------------------------
    // REAL-TIME HEARTBEAT (Zero-overhead, intelligent background poller)
    // -------------------------------------------------------------
    let heartbeatTimer = null;
    const HEARTBEAT_INTERVAL_MS = 30000; // 30 seconds

    function checkHeartbeat() {
        if (document.hidden) return; // Pause while user is on another tab/window

        const root = getRoot();
        const highestKnownId = cachedNotifications.length > 0 ? Math.max(...cachedNotifications.map(n => n.id || 0)) : 0;
        const lastReadId = getLastReadId();
        const clearedUntilId = getClearedUntilId();
        const clickedIds = getClickedIds().join(',');

        fetch(`${root}include/notification-process.php?action=check_unread&last_known_id=${highestKnownId}&last_read_id=${lastReadId}&cleared_until_id=${clearedUntilId}&read_ids=${clickedIds}`)
            .then(res => res.json())
            .then(data => {
                if (data && data.status) {
                    if (data.last_read_id && data.last_read_id > lastReadId) {
                        setLastReadId(data.last_read_id);
                    }
                    if (data.cleared_until_id && data.cleared_until_id > clearedUntilId) {
                        setClearedUntilId(data.cleared_until_id);
                        setLastReadId(data.cleared_until_id);
                    }
                    updateNotifBadges(data.unread_count);
                    if (data.has_new) {
                        // Brand-new workspace activity arrived: silently update the stream
                        loadNotifications(true);
                    }
                }
            })
            .catch(() => {});
    }

    function initHeartbeat() {
        if (heartbeatTimer) clearInterval(heartbeatTimer);
        heartbeatTimer = setInterval(checkHeartbeat, HEARTBEAT_INTERVAL_MS);

        // Resume and check immediately when tab becomes visible
        document.addEventListener('visibilitychange', function () {
            if (!document.hidden) {
                checkHeartbeat();
            }
        });
    }

    // -------------------------------------------------------------
    // 2. USER PROFILE ENGINE
    // -------------------------------------------------------------
    // Tab Switching in Profile Modal
    $(document).on('click', '.profile-tab-item, .profile-tab-btn', function (e) {
        e.preventDefault();
        const targetTab = $(this).data('tab');
        if (typeof window.switchProfileModalTab === 'function') {
            window.switchProfileModalTab(targetTab, this);
        } else {
            const $btn = $(this);
            $btn.closest('.profile-tab-tray, .profile-segmented-nav').find('.profile-tab-item, .profile-tab-btn').removeClass('active');
            $btn.addClass('active');

            $('#modal-user-profile .profile-tab-pane').hide().removeClass('active');
            $(`#${targetTab}`).show().addClass('active');
        }
    });

    // Show/Hide Password Toggle
    $(document).on('click', '.toggle-password-visibility', function (e) {
        e.preventDefault();
        const targetSelector = $(this).data('target');
        const $input = $(targetSelector);
        const $icon = $(this).find('i');

        if ($input.attr('type') === 'password') {
            $input.attr('type', 'text');
            $icon.removeClass('fa-eye').addClass('fa-eye-slash');
        } else {
            $input.attr('type', 'password');
            $icon.removeClass('fa-eye-slash').addClass('fa-eye');
        }
    });

    // Generic Profile Update Function (shared between modal form & page form)
    function handleProfileSubmit(formSelector, buttonSelector, feedbackSelector) {
        $(document).on('submit', formSelector, function (e) {
            e.preventDefault();
            const root = getRoot();
            const $form = $(this);
            const $btn = $(buttonSelector);
            const $feedback = $(feedbackSelector);

            $btn.find('.btn-text').addClass('d-none');
            $btn.find('.btn-spinner').removeClass('d-none');
            $btn.prop('disabled', true);
            $feedback.hide().empty();

            const formData = new FormData($form[0]);

            fetch(`${root}include/profile-process.php?action=update_profile`, {
                method: 'POST',
                body: formData
            })
                .then(res => res.json())
                .then(data => {
                    $btn.find('.btn-text').removeClass('d-none');
                    $btn.find('.btn-spinner').addClass('d-none');
                    $btn.prop('disabled', false);

                    if (data.status) {
                        // Update UI spans in modal, navbar, and dashboard
                        $('#modal-profile-header-name, #page-profile-name-text, #display-profile-fullname').text(data.full_name);
                        $('#modal-profile-header-email, #page-profile-email-text, #display-profile-email').text(data.email);
                        $('#modal-profile-avatar-text, #page-profile-avatar-text').text(data.initials);
                        if ($('#dashboard-user-name').length) {
                            $('#dashboard-user-name').text(', ' + data.first_name);
                        }

                        // Sync inputs across modal & page
                        $('#profile-first-name, #page-profile-first-name').val(data.first_name);
                        $('#profile-last-name, #page-profile-last-name').val(data.last_name);
                        $('#profile-email, #page-profile-email').val(data.email);

                        // Smoothly switch back to Overview display
                        if (typeof window.switchProfileModalTab === 'function') {
                            window.switchProfileModalTab('tab-profile-overview', null);
                        }

                        if (typeof showLottieSuccessAlert === 'function') {
                            showLottieSuccessAlert('Profile Updated!', data.message);
                        } else if (typeof Swal !== 'undefined') {
                            Swal.fire({
                                title: 'Updated!',
                                text: data.message,
                                icon: 'success',
                                confirmButtonColor: '#21AC4D'
                            });
                        } else {
                            alert(data.message);
                        }
                    } else {
                        $feedback.html(`<span class="text-danger"><i class="fa-solid fa-circle-exclamation mr-1"></i> ${data.message}</span>`).fadeIn(160);
                    }
                })
                .catch(err => {
                    $btn.find('.btn-text').removeClass('d-none');
                    $btn.find('.btn-spinner').addClass('d-none');
                    $btn.prop('disabled', false);
                    $feedback.html('<span class="text-danger"><i class="fa-solid fa-triangle-exclamation mr-1"></i> Failed to update profile. Please try again.</span>').fadeIn(160);
                });
        });
    }

    // Generic Password Update Function (shared between modal form & page form)
    function handlePasswordSubmit(formSelector, buttonSelector, feedbackSelector) {
        $(document).on('submit', formSelector, function (e) {
            e.preventDefault();
            const root = getRoot();
            const $form = $(this);
            const $btn = $(buttonSelector);
            const $feedback = $(feedbackSelector);

            $btn.find('.btn-text').addClass('d-none');
            $btn.find('.btn-spinner').removeClass('d-none');
            $btn.prop('disabled', true);
            $feedback.hide().empty();

            const formData = new FormData($form[0]);

            fetch(`${root}include/profile-process.php?action=update_password`, {
                method: 'POST',
                body: formData
            })
                .then(res => res.json())
                .then(data => {
                    $btn.find('.btn-text').removeClass('d-none');
                    $btn.find('.btn-spinner').addClass('d-none');
                    $btn.prop('disabled', false);

                    if (data.status) {
                        $form[0].reset();
                        if (typeof showLottieSuccessAlert === 'function') {
                            showLottieSuccessAlert('Password Changed!', data.message);
                        } else if (typeof Swal !== 'undefined') {
                            Swal.fire({
                                title: 'Success!',
                                text: data.message,
                                icon: 'success',
                                confirmButtonColor: '#21AC4D'
                            });
                        } else {
                            alert(data.message);
                        }
                    } else {
                        $feedback.html(`<span class="text-danger"><i class="fa-solid fa-circle-exclamation mr-1"></i> ${data.message}</span>`).fadeIn(160);
                    }
                })
                .catch(err => {
                    $btn.find('.btn-text').removeClass('d-none');
                    $btn.find('.btn-spinner').addClass('d-none');
                    $btn.prop('disabled', false);
                    $feedback.html('<span class="text-danger"><i class="fa-solid fa-triangle-exclamation mr-1"></i> An error occurred while updating password.</span>').fadeIn(160);
                });
        });
    }

    // Attach form handlers
    handleProfileSubmit('#form-update-profile', '#btn-save-profile', '#profile-update-feedback');
    handleProfileSubmit('#page-form-update-profile', '#page-btn-save-profile', '#page-profile-feedback');

    handlePasswordSubmit('#form-update-password', '#btn-save-password', '#password-update-feedback');
    handlePasswordSubmit('#page-form-update-password', '#page-btn-save-password', '#page-password-feedback');

    // -------------------------------------------------------------
    // 3. INITIALIZATION & HEARTBEAT STARTUP
    // -------------------------------------------------------------
    $(document).ready(function () {
        loadNotifications(false);
        initHeartbeat();

        // Modal Instant Open UX:
        // If data is already in cache, display immediately (0ms delay, no spinner flash)
        // and do a silent background re-validation.
        $('#modal-notifications').on('show.bs.modal', function () {
            if (cachedNotifications && cachedNotifications.length > 0) {
                filterAndDisplayNotifications();
                loadNotifications(true); // Silent background sync
            } else {
                loadNotifications(false);
            }
        });
    });

    // Expose helpers globally
    window.loadNotifications = loadNotifications;

})(jQuery);
