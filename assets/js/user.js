"use strict";

document.addEventListener("DOMContentLoaded", function () {
    const root = (typeof window.WEB_ROOT !== 'undefined' && window.WEB_ROOT) ? window.WEB_ROOT : '/';
    const cleanRoot = root.endsWith('/') ? root : (root + '/');
    const userProcessUrl = cleanRoot + 'user/process.php';

    // ADD USER
    if (document.getElementById("email") && typeof setupValidation === 'function') {
        setupValidation(
            "email",
            "emailFeedback",
            (value) => `${userProcessUrl}?action=check_email&email=${encodeURIComponent(value)}`
        );
    }
});

$(function () {
    function loadUserTable() {
        if ($.fn.DataTable.isDataTable('#dataTable')) {
            $('#dataTable').DataTable().clear().destroy();
        }
        const root = (typeof window.WEB_ROOT !== 'undefined' && window.WEB_ROOT) ? window.WEB_ROOT : '/';
        const cleanRoot = root.endsWith('/') ? root : (root + '/');
        fetch(`${cleanRoot}user/process.php?action=fetch_user`)
            .then(response => response.json())
            .then(users => {
                const tbody = $('#dataTable tbody');
                tbody.empty();

                if (users.length > 0) {
                    users.forEach((user, index) => {
                        const name = $('<span>').text((user.first_name || '') + ' ' + (user.last_name || '')).html().trim() || 'User';
                        const email = $('<span>').text(user.email || '').html();
                        const fn = (user.first_name || '').trim();
                        const ln = (user.last_name || '').trim();
                        const initials = ((fn.charAt(0) || '') + (ln.charAt(0) || '')).toUpperCase() || name.charAt(0).toUpperCase() || 'U';
                        const avatarPath = (user.profile_avatar || '').trim();
                        const safeAvatarUrl = avatarPath ? cleanRoot + encodeURI(avatarPath.replace(/^\/+/, '')) : '';
                        const avatarHtml = safeAvatarUrl
                            ? `<div class="d-flex align-items-center justify-content-center rounded-circle flex-shrink-0 overflow-hidden" style="width: 36px; height: 36px; background: linear-gradient(135deg, #21AC4D 0%, #15803d 100%); color: #ffffff; font-weight: 800; font-size: 0.78rem; margin-right: 12px;">
                                    <img src="${safeAvatarUrl}" alt="${name}" style="width: 100%; height: 100%; object-fit: cover; display: block;" onerror="this.style.display='none'; if(this.nextElementSibling) this.nextElementSibling.style.display='inline';">
                                    <span style="display: none;">${initials}</span>
                               </div>`
                            : `<div class="d-flex align-items-center justify-content-center rounded-circle flex-shrink-0" style="width: 36px; height: 36px; background: linear-gradient(135deg, #21AC4D 0%, #15803d 100%); color: #ffffff; font-weight: 800; font-size: 0.78rem; margin-right: 12px;">${initials}</div>`;

                        tbody.append(`
							<tr data-theme-color="#e11d48">
								<td class="align-middle cell-index">${index + 1}</td>
								<td class="align-middle cell-name">
                                    <div class="d-flex align-items-center user-item-wrapper" style="min-width: 0; width: 100%;">
                                        ${avatarHtml}
                                        <div class="d-flex flex-column justify-content-center" style="min-width: 0; flex: 1 1 auto;">
                                            <span class="font-weight-bold text-dark text-truncate user-name-text" style="font-size: 0.95rem; line-height: 1.25;">${name}</span>
                                            <span class="user-email-text">${email}</span>
                                            <span class="text-xs d-md-none text-contrast-muted user-swipe-hint" style="font-size: 0.65rem; letter-spacing: 0.02em; margin-top: 3px;">Tap or swipe for actions</span>
                                        </div>
                                    </div>
                                    <div class="swipe-accent-line" style="background-color: #21AC4D;"></div>
                                </td>
								<td class="align-middle cell-email">${email}</td>
								<td class="align-middle cell-actions text-right">
									<div class="d-inline-flex align-items-center justify-content-end user-btn-group" style="gap: 8px;">
										${(() => {
											let userActions = '';
											if (typeof window.canUserEditUser === 'undefined' || window.canUserEditUser) {
												userActions += `
													<a href="?view=edit&id=${user.tu_id}" class="btn btn-icon-only btn-sm btn-pill btn-primary shadow-soft neu-btn-press btn-action-item btn-action-edit" title="Edit User & Permissions" style="width: 34px; height: 34px; display: inline-flex; align-items: center; justify-content: center;">
														<i class="fas fa-user-gear" style="color: #21AC4D; font-size: 0.85rem;"></i>
													</a>
												`;
											}
											if (typeof window.canUserDeleteUser === 'undefined' || window.canUserDeleteUser) {
												userActions += `
													<button class="btn btn-icon-only btn-sm btn-pill btn-primary delete-user shadow-soft neu-btn-press btn-action-item btn-action-delete text-danger"
														data-id="${user.tu_id}"
														type="button" aria-label="Delete user" title="Delete user" style="width: 34px; height: 34px;">
														<span aria-hidden="true" class="fas fa-trash" style="font-size: 0.82rem;"></span>
													</button>
												`;
											}
											if (!userActions) {
												return '<span class="text-muted" style="font-size: 0.8rem;">-</span>';
											}
											return userActions;
										})()}
									</div>
								</td>
							</tr>
						`);
                    });
                }

                // Initialize DataTable
                $('#dataTable').DataTable({
                    pageLength: 10,
                    responsive: true,
                    destroy: true, // extra safety
                    language: {
                        search: "Search:",
                        lengthMenu: "Show _MENU_ entries",
                        info: "Showing _START_ to _END_ of _TOTAL_ entries",
                        paginate: {
                            first: "First",
                            last: "Last",
                            next: "Next",
                            previous: "Previous"
                        }
                    }
                });
            })
            .catch(error => {
                console.error('Error fetching users:', error);
            });
    }

    // DELETE USER (Event Delegation)
    $(document).on('click', '.delete-user', function () {
        const tu_id = $(this).data('id');

        const confirmPromise = (typeof showNeuConfirmDialog === 'function') 
            ? showNeuConfirmDialog({
                title: 'Delete User',
                subtitle: 'Permanently remove from workspace',
                text: 'Are you sure you want to delete this user? This action cannot be undone.',
                confirmButtonText: '<i class="fa-solid fa-trash mr-2"></i> Delete User'
            })
            : Swal.fire({
                icon: 'warning',
                title: 'Are you sure?',
                text: "This action cannot be undone!",
                showCancelButton: true,
                confirmButtonText: 'Yes, delete it!'
            });

        confirmPromise.then((result) => {
            if (result.isConfirmed) {

                fetch('process.php?action=delete', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ tu_id: tu_id })
                })
                    .then(response => response.json())
                    .then(data => {
                        if (data.status) {
                            if (typeof showLottieSuccessAlert === 'function') {
                                showLottieSuccessAlert('Deleted!', 'User has been deleted.');
                            } else {
                                Swal.fire('Deleted!', 'User has been deleted.', 'success');
                            }

                            loadUserTable(); // reload table
                        } else {
                            Swal.fire('Error', data.message || 'Delete failed', 'error');
                        }
                    })
                    .catch(error => {
                        console.error('Delete error:', error);
                        Swal.fire('Error', 'Something went wrong', 'error');
                    });
            }
        });
    });

    // =========================================================
    // MOBILE SWIPE-TO-REVEAL ACTIONS (DELETE USER)
    // Hardware-accelerated touch & pointer gesture handling
    // Adheres to /animate skill: cubic-bezier(0.32, 0.72, 0, 1)
    // =========================================================
    const SWIPE_REVEAL_WIDTH = 108; // px width to comfortably reveal both Edit & Delete buttons
    let swipeState = {
        frontEl: null,
        actionsEl: null,
        rowEl: null,
        startX: 0,
        startY: 0,
        startTime: 0,
        initialTranslateX: 0,
        isDragging: false,
        isHorizontal: null,
        pointerId: null
    };

    function closeAllSwipedRows(exceptRow) {
        $('.card-user-table #dataTable tbody tr.is-swiped').each(function () {
            if (exceptRow && this === exceptRow) return;
            $(this).removeClass('is-swiped');
            this.style.borderColor = '';
            const front = $(this).find('td.cell-name')[0];
            const content = $(this).find('.user-item-wrapper')[0];
            const actions = $(this).find('td.cell-actions')[0];
            const accent = $(this).find('.swipe-accent-line')[0];
            if (accent) {
                accent.style.transition = 'opacity 220ms cubic-bezier(0.23, 1, 0.32, 1), transform 220ms cubic-bezier(0.32, 0.72, 0, 1)';
                accent.style.opacity = '0';
                accent.style.transform = 'scaleY(0.4)';
            }
            if (front) {
                front.style.transition = 'transform 260ms cubic-bezier(0.32, 0.72, 0, 1)';
                front.style.transform = 'translateX(0px)';
            }
            if (content) {
                content.style.transition = 'transform 260ms cubic-bezier(0.32, 0.72, 0, 1)';
                content.style.transform = 'translateX(0px)';
            }
            if (actions) {
                actions.style.transition = 'opacity 220ms cubic-bezier(0.23, 1, 0.32, 1), transform 220ms cubic-bezier(0.32, 0.72, 0, 1)';
                actions.style.opacity = '0';
                actions.style.transform = 'translateX(20px)';
                actions.style.pointerEvents = 'none';
            }
        });
    }

    $(document).on('pointerdown', '.card-user-table #dataTable tbody tr td.cell-name', function (e) {
        if (window.innerWidth > 768) return;
        if (e.pointerType === 'mouse' && e.button !== 0) return;

        const cell = this;
        const row = cell.closest('tr');
        const actions = $(row).find('td.cell-actions')[0];

        // Close any other open swiped row
        closeAllSwipedRows(row);

        // Get current transform
        let currentTx = 0;
        const style = window.getComputedStyle(cell);
        const transform = style.transform || style.webkitTransform;
        if (transform && transform !== 'none') {
            try {
                const matrix = new DOMMatrixReadOnly(transform);
                currentTx = matrix.m41;
            } catch (err) {
                const match = transform.match(/matrix.*\((.+)\)/);
                if (match) {
                    const values = match[1].split(', ');
                    currentTx = parseFloat(values[4]) || 0;
                }
            }
        }

        swipeState = {
            frontEl: cell,
            actionsEl: actions,
            rowEl: row,
            startX: e.clientX,
            startY: e.clientY,
            startTime: Date.now(),
            initialTranslateX: currentTx,
            isDragging: false,
            isHorizontal: null,
            pointerId: e.pointerId
        };

        try {
            cell.setPointerCapture(e.pointerId);
        } catch (err) {}
    });

    $(document).on('pointermove', '.card-user-table #dataTable tbody tr td.cell-name', function (e) {
        if (!swipeState.frontEl || swipeState.frontEl !== this) return;

        const deltaX = e.clientX - swipeState.startX;
        const deltaY = e.clientY - swipeState.startY;

        // Determine axis intention
        if (swipeState.isHorizontal === null) {
            if (Math.abs(deltaX) > 6 || Math.abs(deltaY) > 6) {
                swipeState.isHorizontal = Math.abs(deltaX) >= Math.abs(deltaY);
                if (!swipeState.isHorizontal) {
                    swipeState.frontEl = null;
                    return;
                }
            } else {
                return;
            }
        }

        if (!swipeState.isHorizontal) return;

        swipeState.isDragging = true;
        swipeState.frontEl.style.transition = 'none';

        let newX = swipeState.initialTranslateX + deltaX;

        // Resistance damping past natural boundaries
        if (newX < -SWIPE_REVEAL_WIDTH) {
            newX = -SWIPE_REVEAL_WIDTH + (newX + SWIPE_REVEAL_WIDTH) * 0.22;
        } else if (newX > 0) {
            newX = newX * 0.22;
        }

        swipeState.frontEl.style.transform = `translateX(${newX}px)`;

        // Counter-translate text container so username and email are NEVER cut off on the left!
        const content = swipeState.frontEl.querySelector('.user-item-wrapper');
        if (content) {
            content.style.transition = 'none';
            content.style.transform = `translateX(${-newX}px)`;
        }

        const progress = Math.min(Math.max(-newX / SWIPE_REVEAL_WIDTH, 0), 1);
        const accentLine = swipeState.frontEl.querySelector('.swipe-accent-line');
        const themeColor = $(swipeState.rowEl).data('theme-color') || '#21AC4D';

        // Animate accent line and container border proportional to swipe progress
        if (accentLine) {
            accentLine.style.transition = 'none';
            accentLine.style.opacity = (progress * 0.95).toFixed(2);
            accentLine.style.transform = `scaleY(${(0.4 + progress * 0.6).toFixed(2)})`;
        }

        if (progress > 0.08) {
            swipeState.rowEl.style.borderColor = themeColor;
        } else {
            swipeState.rowEl.style.borderColor = '';
        }

        // Seamlessly interpolate actions opacity and position during drag
        if (swipeState.actionsEl) {
            swipeState.actionsEl.style.transition = 'none';
            swipeState.actionsEl.style.opacity = progress;
            swipeState.actionsEl.style.transform = `translateX(${(1 - progress) * 20}px)`;
            swipeState.actionsEl.style.pointerEvents = progress > 0.6 ? 'auto' : 'none';
        }
    });

    $(document).on('pointerup pointercancel', '.card-user-table #dataTable tbody tr td.cell-name', function (e) {
        if (!swipeState.frontEl || swipeState.frontEl !== this) return;

        const cell = swipeState.frontEl;
        const actions = swipeState.actionsEl;
        const row = swipeState.rowEl;
        const content = cell.querySelector('.user-item-wrapper');
        const deltaX = e.clientX - swipeState.startX;
        const timeTaken = Math.max(Date.now() - swipeState.startTime, 1);
        const velocity = Math.abs(deltaX) / timeTaken;

        cell.style.transition = 'transform 260ms cubic-bezier(0.32, 0.72, 0, 1)';
        if (content) {
            content.style.transition = 'transform 260ms cubic-bezier(0.32, 0.72, 0, 1)';
        }
        if (actions) {
            actions.style.transition = 'opacity 220ms cubic-bezier(0.23, 1, 0.32, 1), transform 220ms cubic-bezier(0.32, 0.72, 0, 1)';
        }

        let openIt = false;
        if (swipeState.isDragging) {
            if (deltaX < -28 || (deltaX < -10 && velocity > 0.18)) {
                openIt = true;
            } else if (deltaX > 28 || (deltaX > 10 && velocity > 0.18)) {
                openIt = false;
            } else {
                openIt = (swipeState.initialTranslateX < -SWIPE_REVEAL_WIDTH / 2);
            }
        } else {
            // Friendly tap toggle on mobile: clicking the card reveals or hides actions
            openIt = !$(row).hasClass('is-swiped');
        }

        if (openIt) {
            cell.style.transform = `translateX(-${SWIPE_REVEAL_WIDTH}px)`;
            if (content) {
                content.style.transform = `translateX(${SWIPE_REVEAL_WIDTH}px)`;
            }
            const themeColor = $(row).data('theme-color') || '#21AC4D';
            row.style.borderColor = themeColor;
            const accent = cell.querySelector('.swipe-accent-line');
            if (accent) {
                accent.style.transition = 'opacity 220ms cubic-bezier(0.23, 1, 0.32, 1), transform 220ms cubic-bezier(0.32, 0.72, 0, 1)';
                accent.style.opacity = '0.9';
                accent.style.transform = 'scaleY(1)';
            }
            if (actions) {
                actions.style.opacity = '1';
                actions.style.transform = 'translateX(0px)';
                actions.style.pointerEvents = 'auto';
            }
            $(row).addClass('is-swiped');
        } else {
            cell.style.transform = 'translateX(0px)';
            if (content) {
                content.style.transform = 'translateX(0px)';
            }
            row.style.borderColor = '';
            const accent = cell.querySelector('.swipe-accent-line');
            if (accent) {
                accent.style.transition = 'opacity 220ms cubic-bezier(0.23, 1, 0.32, 1), transform 220ms cubic-bezier(0.32, 0.72, 0, 1)';
                accent.style.opacity = '0';
                accent.style.transform = 'scaleY(0.4)';
            }
            if (actions) {
                actions.style.opacity = '0';
                actions.style.transform = 'translateX(20px)';
                actions.style.pointerEvents = 'none';
            }
            $(row).removeClass('is-swiped');
        }

        try {
            cell.releasePointerCapture(swipeState.pointerId);
        } catch (err) {}

        swipeState = {
            frontEl: null,
            actionsEl: null,
            rowEl: null,
            startX: 0,
            startY: 0,
            startTime: 0,
            initialTranslateX: 0,
            isDragging: false,
            isHorizontal: null,
            pointerId: null
        };
    });

    // Tap on card front to toggle swipe open/close
    $(document).on('click', '.card-user-table #dataTable tbody tr td.cell-name', function (e) {
        if (window.innerWidth > 768) return;
        if (swipeState.isDragging) return;

        const cell = this;
        const row = $(cell).closest('tr')[0];
        const actions = $(row).find('td.cell-actions')[0];
        const accent = cell.querySelector('.swipe-accent-line');
        const themeColor = $(row).data('theme-color') || '#e11d48';
        if (!cell) return;

        const isOpen = $(row).hasClass('is-swiped');
        cell.style.transition = 'transform 260ms cubic-bezier(0.32, 0.72, 0, 1)';
        if (actions) {
            actions.style.transition = 'opacity 220ms cubic-bezier(0.23, 1, 0.32, 1), transform 220ms cubic-bezier(0.32, 0.72, 0, 1)';
        }

        if (isOpen) {
            cell.style.transform = 'translateX(0px)';
            row.style.borderColor = '';
            if (accent) {
                accent.style.transition = 'opacity 220ms cubic-bezier(0.23, 1, 0.32, 1), transform 220ms cubic-bezier(0.32, 0.72, 0, 1)';
                accent.style.opacity = '0';
                accent.style.transform = 'scaleY(0.4)';
            }
            if (actions) {
                actions.style.opacity = '0';
                actions.style.transform = 'translateX(20px)';
                actions.style.pointerEvents = 'none';
            }
            $(row).removeClass('is-swiped');
        } else {
            closeAllSwipedRows(row);
            cell.style.transform = `translateX(-${SWIPE_REVEAL_WIDTH}px)`;
            row.style.borderColor = themeColor;
            if (accent) {
                accent.style.transition = 'opacity 220ms cubic-bezier(0.23, 1, 0.32, 1), transform 220ms cubic-bezier(0.32, 0.72, 0, 1)';
                accent.style.opacity = '0.9';
                accent.style.transform = 'scaleY(1)';
            }
            if (actions) {
                actions.style.opacity = '1';
                actions.style.transform = 'translateX(0px)';
                actions.style.pointerEvents = 'auto';
            }
            $(row).addClass('is-swiped');
        }
    });

    // Tap anywhere outside to close swiped rows
    $(document).on('click pointerdown', function (e) {
        if (window.innerWidth > 768) return;
        if (!$(e.target).closest('.card-user-table #dataTable tbody tr').length) {
            closeAllSwipedRows();
        }
    });

    // Close swipe on action button click
    $(document).on('click', '.card-user-table .btn-action-item', function () {
        const row = $(this).closest('tr');
        const cell = row.find('td.cell-name')[0];
        const actions = row.find('td.cell-actions')[0];
        const accent = cell ? cell.querySelector('.swipe-accent-line') : null;
        if (cell && row.hasClass('is-swiped')) {
            row.removeClass('is-swiped');
            row[0].style.borderColor = '';
            if (accent) {
                accent.style.transition = 'opacity 200ms cubic-bezier(0.23, 1, 0.32, 1), transform 200ms cubic-bezier(0.32, 0.72, 0, 1)';
                accent.style.opacity = '0';
                accent.style.transform = 'scaleY(0.4)';
            }
            if (actions) {
                actions.style.transition = 'opacity 200ms cubic-bezier(0.23, 1, 0.32, 1), transform 200ms cubic-bezier(0.32, 0.72, 0, 1)';
                actions.style.opacity = '0';
                actions.style.transform = 'translateX(20px)';
                actions.style.pointerEvents = 'none';
            }
        }
    });

    // Load on page ready
    loadUserTable();

    // Expose globally so it can be called after invite
    window.loadUserTable = loadUserTable;
});