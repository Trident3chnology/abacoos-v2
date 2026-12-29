"use strict";

document.addEventListener("DOMContentLoaded", function () {
    const root = (typeof window.WEB_ROOT !== 'undefined' && window.WEB_ROOT) ? window.WEB_ROOT : '/';
    const cleanRoot = root.endsWith('/') ? root : (root + '/');
    const subAccountProcessUrl = cleanRoot + 'sub-account/process.php';

    // ADD SUB-ACCOUNT
    if (document.getElementById("addSubAccountName") && typeof setupValidation === 'function') {
        setupValidation(
            "addSubAccountName",
            "addSubAccountNameFeedback",
            (value) => {
                const aId = sessionStorage.getItem('a_id') || '';
                return `${subAccountProcessUrl}?action=check_add_sub_account_name&addSubAccountName=${encodeURIComponent(value)}&aId=${encodeURIComponent(aId)}`;
            }
        );
    }

    // EDIT SUB-ACCOUNT
    if (document.getElementById("editSubAccountName") && typeof setupValidation === 'function') {
        setupValidation(
            "editSubAccountName",
            "editSubAccountNameFeedback",
            (value) => {
                const saIdEl = document.getElementById("sa_id");
                const saId = saIdEl ? saIdEl.value : '';
                const aIdEl = document.getElementById("edit-a-id");
                const aId = aIdEl ? aIdEl.value : '';
                return `${subAccountProcessUrl}?action=check_edit_sub_account_name&editSubAccountName=${encodeURIComponent(value)}&saId=${encodeURIComponent(saId)}&aId=${encodeURIComponent(aId)}`;
            }
        );
    }

});

$('#modal-edit-sub-account').on('show.bs.modal', function (event) {
    const button = $(event.relatedTarget);

    const modal = $(this);
    modal.find('#sa_id').val(button.data('sa-id'));
    modal.find('#editSubAccountName').val(button.data('sub-account-name')).trigger('input');
    modal.find('#editSubAccountNumber').val(button.data('sub-account-number')).trigger('input');
});

function getQueryParam(param) {
    const urlParams = new URLSearchParams(window.location.search);
    return urlParams.get(param);
}

$(function () {
    // ✅ STEP 1: Get data from URL FIRST, fallback to sessionStorage
    const accountId = getQueryParam('a_id') || sessionStorage.getItem('a_id');
    const accountName = sessionStorage.getItem('account_name');

    if (accountId) {
        sessionStorage.setItem('a_id', accountId);
        // display or use it
        const accountNameEl = document.getElementById('account-name');
        if (accountNameEl && accountName) accountNameEl.textContent = accountName;
        
        const addAIdEl = document.getElementById('add-a-id');
        if (addAIdEl) addAIdEl.value = accountId; // Modal Add

        const editAIdEl = document.getElementById('edit-a-id');
        if (editAIdEl) editAIdEl.value = accountId; // Modal Edit
    }

    function loadSubAccountTable() {
        if ($.fn.DataTable.isDataTable('#dataTable')) {
            $('#dataTable').DataTable().clear().destroy();
        }
        fetch('process.php?action=fetch_sub_account' + '&a_id=' + encodeURIComponent(accountId || ''))
            .then(response => {
                const isShared = response.headers.get('X-Account-Is-Shared');
                if (isShared === '1') {
                    $('[data-target="#modal-add-sub-account"]').hide();
                }
                return response.json();
            })
            .then(subAccounts => {
                const tbody = $('#dataTable tbody');
                tbody.empty();

                if (Array.isArray(subAccounts) && subAccounts.length > 0) {
                    if (subAccounts[0].is_shared) {
                        $('[data-target="#modal-add-sub-account"]').hide();
                    } else {
                        $('[data-target="#modal-add-sub-account"]').show();
                    }
                    subAccounts.forEach((subAccount, index) => {
                        const name = $('<span>').text(subAccount.sub_account_name || '').html();
                        const balance = parseFloat(subAccount.balance || 0);
                        const formattedBalance = balance.toLocaleString('en-US', {
                            minimumFractionDigits: 2,
                            maximumFractionDigits: 2
                        });
                        const balanceClass = balance < 0 ? 'text-danger' : (balance > 0 ? 'text-success' : 'text-muted');

                        tbody.append(`
							<tr class="transaction" data-theme-color="#21AC4D" data-sa-id="${subAccount.sa_id}" data-sub-account-name="${name}">
								<td class="align-middle cell-index">${index + 1}</td>
								<td class="align-middle cell-name">
                                    <div class="d-flex align-items-center sub-account-item-wrapper" style="min-width: 0; width: 100%;">
                                        <div class="d-flex flex-column justify-content-center" style="min-width: 0; flex: 1 1 auto;">
                                            <span class="font-weight-bold text-dark text-truncate sub-account-name-text" style="font-size: 0.95rem; line-height: 1.25;">${name}</span>
                                            <span class="text-xs d-md-none ${balanceClass} font-weight-bold font-fira-code" style="font-size: 0.78rem; letter-spacing: -0.01em; margin-top: 3px;">₱${formattedBalance}</span>
                                        </div>
                                    </div>
                                    <div class="swipe-accent-line" style="background-color: #21AC4D;"></div>
                                </td>
                                <td class="align-middle cell-balance">
                                    <span class="font-weight-bold ${balanceClass} font-fira-code" style="font-size: 0.95rem;">₱${formattedBalance}</span>
                                </td>
								<td class="align-middle cell-actions text-right">
									<div class="d-inline-flex align-items-center justify-content-end sub-account-btn-group" style="gap: 8px;">
										${(() => {
											let saActions = '';
											const canEditThis = (subAccount.can_edit !== undefined) ? subAccount.can_edit : (typeof window.canUserEditSubAccount === 'undefined' || window.canUserEditSubAccount);
											const canDeleteThis = (subAccount.can_delete !== undefined) ? subAccount.can_delete : (typeof window.canUserDeleteSubAccount === 'undefined' || window.canUserDeleteSubAccount);

											if (canEditThis) {
												saActions += `
													<button class="btn btn-icon-only btn-sm btn-pill btn-primary shadow-soft neu-btn-press btn-action-item btn-action-edit" type="button" aria-label="Edit sub-account"
														title="Edit sub-account" data-toggle="modal" data-target="#modal-edit-sub-account"
														data-sa-id="${subAccount.sa_id}"
														data-sub-account-name="${name}"
														data-sub-account-number="${subAccount.sub_account_number || ''}">
														<span aria-hidden="true" class="fas fa-edit"></span>
													</button>
												`;
											}
											if (canDeleteThis) {
												saActions += `
													<button class="btn btn-icon-only btn-sm btn-pill btn-primary delete-sub-account shadow-soft neu-btn-press btn-action-item btn-action-delete text-danger"
														data-id="${subAccount.sa_id}"
														type="button" aria-label="Delete Sub-account" title="Delete Sub-account">
														<span aria-hidden="true" class="fas fa-trash"></span>
													</button>
												`;
											}
											if (!saActions) {
												return '<span class="text-muted" style="font-size: 0.8rem;">-</span>';
											}
											return saActions;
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
                console.error('Error fetching accounts:', error);
            });
    }

    // DELETE SUB-ACCOUNT (Event Delegation)
    $(document).on('click', '.delete-sub-account', function (e) {
        e.stopPropagation();
        const sa_id = $(this).data('id');

        const confirmPromise = (typeof showNeuConfirmDialog === 'function') 
            ? showNeuConfirmDialog({
                title: 'Delete Sub-Account',
                subtitle: 'Permanently remove sub-account entity',
                text: 'Are you sure you want to delete this sub-account? This action cannot be undone.',
                confirmButtonText: '<i class="fa-solid fa-trash mr-2"></i> Delete Sub-Account'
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
                    body: JSON.stringify({ sa_id: sa_id })
                })
                    .then(response => response.json())
                    .then(data => {
                        if (data.status) {
                            if (typeof showLottieSuccessAlert === 'function') {
                                showLottieSuccessAlert('Deleted!', 'Sub-account has been deleted.');
                            } else {
                                Swal.fire('Deleted!', 'Sub-account has been deleted.', 'success');
                            }

                            loadSubAccountTable(); // reload table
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
    // MOBILE SWIPE-TO-REVEAL ACTIONS (EDIT / DELETE)
    // Hardware-accelerated touch & pointer gesture handling
    // Enhanced with smooth animations and cool visual effects
    // =========================================================
    const SWIPE_REVEAL_WIDTH = 116; // px width to reveal Edit & Delete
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
        $('.card-sub-account-table #dataTable tbody tr.is-swiped').each(function () {
            if (exceptRow && this === exceptRow) return;
            $(this).removeClass('is-swiped');
            
            // Smooth border color fade out
            this.style.transition = 'border-color 300ms cubic-bezier(0.32, 0.72, 0, 1)';
            this.style.borderColor = '';
            
            const front = $(this).find('td.cell-name')[0];
            const actions = $(this).find('td.cell-actions')[0];
            const accent = $(this).find('.swipe-accent-line')[0];
            
            if (accent) {
                accent.style.transition = 'opacity 280ms cubic-bezier(0.23, 1, 0.32, 1), transform 280ms cubic-bezier(0.32, 0.72, 0, 1)';
                accent.style.opacity = '0';
                accent.style.transform = 'scaleY(0.4)';
            }
            if (front) {
                front.style.transition = 'transform 350ms cubic-bezier(0.32, 0.72, 0, 1)';
                front.style.transform = 'translateX(0px)';
            }
            if (actions) {
                actions.style.transition = 'opacity 280ms cubic-bezier(0.23, 1, 0.32, 1), transform 300ms cubic-bezier(0.32, 0.72, 0, 1)';
                actions.style.opacity = '0';
                actions.style.transform = 'translateX(20px) scale(0.95)';
                actions.style.pointerEvents = 'none';
            }
        });
    }

    $(document).on('pointerdown', '.card-sub-account-table #dataTable tbody tr td.cell-name', function (e) {
        if (window.innerWidth > 768) return;
        if (e.pointerType === 'mouse' && e.button !== 0) return;

        const cell = this;
        const row = cell.closest('tr');
        const actions = $(row).find('td.cell-actions')[0];

        // Close any other open swiped row with smooth animation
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

    $(document).on('pointermove', '.card-sub-account-table #dataTable tbody tr td.cell-name', function (e) {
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

        // Smooth resistance damping with elastic feel past boundaries
        if (newX < -SWIPE_REVEAL_WIDTH) {
            newX = -SWIPE_REVEAL_WIDTH + (newX + SWIPE_REVEAL_WIDTH) * 0.25;
        } else if (newX > 0) {
            newX = newX * 0.25;
        }

        swipeState.frontEl.style.transform = `translateX(${newX}px)`;

        // Smooth progress calculation with easing
        const progress = Math.min(Math.max(-newX / SWIPE_REVEAL_WIDTH, 0), 1);
        const easedProgress = progress < 0.5 
            ? 2 * progress * progress 
            : 1 - Math.pow(-2 * progress + 2, 2) / 2;
        
        const accentLine = swipeState.frontEl.querySelector('.swipe-accent-line');
        const themeColor = $(swipeState.rowEl).data('theme-color') || '#21AC4D';

        // Smooth accent line animation with elastic scale
        if (accentLine) {
            accentLine.style.transition = 'none';
            accentLine.style.opacity = (easedProgress * 0.95).toFixed(2);
            accentLine.style.transform = `scaleY(${(0.4 + easedProgress * 0.6).toFixed(2)})`;
        }

        // Smooth border color transition
        if (progress > 0.08) {
            swipeState.rowEl.style.transition = 'border-color 150ms ease-out';
            swipeState.rowEl.style.borderColor = themeColor;
        } else {
            swipeState.rowEl.style.transition = 'border-color 200ms ease-out';
            swipeState.rowEl.style.borderColor = '';
        }

        // Smooth actions reveal with scale and fade
        if (swipeState.actionsEl) {
            swipeState.actionsEl.style.transition = 'none';
            swipeState.actionsEl.style.opacity = easedProgress;
            const slideAmount = (1 - easedProgress) * 20;
            const scaleAmount = 0.95 + (easedProgress * 0.05);
            swipeState.actionsEl.style.transform = `translateX(${slideAmount}px) scale(${scaleAmount})`;
            swipeState.actionsEl.style.pointerEvents = progress > 0.6 ? 'auto' : 'none';
        }
    });

    $(document).on('pointerup pointercancel', '.card-sub-account-table #dataTable tbody tr td.cell-name', function (e) {
        if (!swipeState.frontEl || swipeState.frontEl !== this) return;

        const cell = swipeState.frontEl;
        const actions = swipeState.actionsEl;
        const row = swipeState.rowEl;
        const deltaX = e.clientX - swipeState.startX;
        const timeTaken = Math.max(Date.now() - swipeState.startTime, 1);
        const velocity = Math.abs(deltaX) / timeTaken;

        // Enhanced spring-like easing for smooth snap back/open
        cell.style.transition = 'transform 380ms cubic-bezier(0.32, 0.72, 0, 1)';
        if (actions) {
            actions.style.transition = 'opacity 320ms cubic-bezier(0.23, 1, 0.32, 1), transform 360ms cubic-bezier(0.32, 0.72, 0, 1)';
        }

        let openIt = false;
        if (swipeState.isDragging) {
            if (deltaX < -32 || (deltaX < -10 && velocity > 0.18)) {
                openIt = true;
            } else if (deltaX > 32 || (deltaX > 10 && velocity > 0.18)) {
                openIt = false;
            } else {
                openIt = (swipeState.initialTranslateX < -SWIPE_REVEAL_WIDTH / 2);
            }
        }

        if (openIt) {
            // Smooth open animation
            cell.style.transform = `translateX(-${SWIPE_REVEAL_WIDTH}px)`;
            const themeColor = $(row).data('theme-color') || '#21AC4D';
            row.style.transition = 'border-color 300ms cubic-bezier(0.32, 0.72, 0, 1)';
            row.style.borderColor = themeColor;
            
            const accent = cell.querySelector('.swipe-accent-line');
            if (accent) {
                accent.style.transition = 'opacity 300ms cubic-bezier(0.23, 1, 0.32, 1), transform 320ms cubic-bezier(0.32, 0.72, 0, 1)';
                accent.style.opacity = '0.9';
                accent.style.transform = 'scaleY(1)';
            }
            if (actions) {
                actions.style.opacity = '1';
                actions.style.transform = 'translateX(0px) scale(1)';
                actions.style.pointerEvents = 'auto';
            }
            $(row).addClass('is-swiped');
        } else {
            // Smooth close animation with bounce-back effect
            cell.style.transform = 'translateX(0px)';
            row.style.transition = 'border-color 300ms cubic-bezier(0.32, 0.72, 0, 1)';
            row.style.borderColor = '';
            
            const accent = cell.querySelector('.swipe-accent-line');
            if (accent) {
                accent.style.transition = 'opacity 280ms cubic-bezier(0.23, 1, 0.32, 1), transform 300ms cubic-bezier(0.32, 0.72, 0, 1)';
                accent.style.opacity = '0';
                accent.style.transform = 'scaleY(0.4)';
            }
            if (actions) {
                actions.style.opacity = '0';
                actions.style.transform = 'translateX(20px) scale(0.95)';
                actions.style.pointerEvents = 'none';
            }
            $(row).removeClass('is-swiped');
        }

        try {
            cell.releasePointerCapture(swipeState.pointerId);
        } catch (err) {}

        const wasDragging = swipeState.isDragging;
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
        
        // Prevent click navigation if was swiping/dragging
        if (wasDragging) {
            e.stopPropagation();
        }
    });

    // Tap anywhere outside to close swiped rows with smooth animation
    $(document).on('click pointerdown', function (e) {
        if (window.innerWidth > 768) return;
        if (!$(e.target).closest('.card-sub-account-table #dataTable tbody tr').length) {
            closeAllSwipedRows();
        }
    });

    // Close swipe on action button click with smooth animation
    $(document).on('click', '.card-sub-account-table .btn-action-item', function () {
        const row = $(this).closest('tr');
        const cell = row.find('td.cell-name')[0];
        const actions = row.find('td.cell-actions')[0];
        const accent = cell ? cell.querySelector('.swipe-accent-line') : null;
        if (cell && row.hasClass('is-swiped')) {
            row.removeClass('is-swiped');
            row[0].style.transition = 'border-color 300ms cubic-bezier(0.32, 0.72, 0, 1)';
            row[0].style.borderColor = '';
            
            if (cell) {
                cell.style.transition = 'transform 350ms cubic-bezier(0.32, 0.72, 0, 1)';
                cell.style.transform = 'translateX(0px)';
            }
            if (accent) {
                accent.style.transition = 'opacity 280ms cubic-bezier(0.23, 1, 0.32, 1), transform 300ms cubic-bezier(0.32, 0.72, 0, 1)';
                accent.style.opacity = '0';
                accent.style.transform = 'scaleY(0.4)';
            }
            if (actions) {
                actions.style.transition = 'opacity 280ms cubic-bezier(0.23, 1, 0.32, 1), transform 300ms cubic-bezier(0.32, 0.72, 0, 1)';
                actions.style.opacity = '0';
                actions.style.transform = 'translateX(20px) scale(0.95)';
                actions.style.pointerEvents = 'none';
            }
        }
    });

    let isRedirecting = false;

    // Tap on card front navigates to transactions unless swiped open or dragging
    $(document).on('click', '.card-sub-account-table #dataTable tbody tr td.cell-name, tr.transaction', function (e) {
        // Prevent modal trigger click (3 dots or inside button)
        if ($(e.target).closest('[data-toggle="modal"]').length) return;
        if ($(e.target).closest('.btn-action-item').length) return;

        const row = $(this).closest('tr');
        if (row.hasClass('is-swiped')) {
            closeAllSwipedRows();
            return;
        }

        // Clear any previous account ID on load
        sessionStorage.removeItem('sa_id');
        sessionStorage.removeItem('sub_account_name');

        if (typeof window.canUserViewSubAccountDetail !== 'undefined' && !window.canUserViewSubAccountDetail) {
            return;
        }

        if (isRedirecting) return; // prevent double click spam
        isRedirecting = true;

        const subAccountId = row.data('sa-id');
        const subAccountName = row.data('sub-account-name');

        if (!subAccountId) {
            isRedirecting = false;
            return;
        }

        row.addClass('active');

        sessionStorage.setItem('sa_id', subAccountId);
        sessionStorage.setItem('sub_account_name', subAccountName);

        // slight delay for UX feel
        setTimeout(() => {
            window.location.href = `../transaction/`;
        }, 100);
    });

    // Load on page ready
    loadSubAccountTable();

    // Expose globally so it can be called after invite
    window.loadSubAccountTable = loadSubAccountTable;
});