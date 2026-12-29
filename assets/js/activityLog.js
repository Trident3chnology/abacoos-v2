"use strict";

$(function () {
    function loadActivityLogsTable() {
        if ($.fn.DataTable.isDataTable('#dataTable')) {
            $('#dataTable').DataTable().clear().destroy();
        }
        fetch('process.php?action=fetch_activity_logs')
            .then(response => response.json())
            .then(logs => {
                const tbody = $('#dataTable tbody');
                tbody.empty();

                if (logs.length > 0) {
                    logs.forEach((log, index) => {
                        const module = $('<span>').text(log.module || '').html();
                        const action = $('<span>').text(log.action || '').html();
                        const actionBy = $('<span>').text(((log.first_name || '') + ' ' + (log.last_name || '')).trim() || 'System').html();
                        const loggedDate = formatDate(log.log_action_date);
                        const dateTime = $('<span>').text(loggedDate || '').html();
                        const desc = log.description || '';

                        // Determine module badge styling and icon
                        let badgeBg = '#21AC4D';
                        let badgeIcon = 'fa-clock-rotate-left';
                        const modLower = (log.module || '').toLowerCase();
                        if (modLower.includes('account')) {
                            badgeBg = '#0284c7';
                            badgeIcon = 'fa-wallet';
                        } else if (modLower.includes('category')) {
                            badgeBg = '#7c3aed';
                            badgeIcon = 'fa-layer-group';
                        } else if (modLower.includes('user')) {
                            badgeBg = '#ea580c';
                            badgeIcon = 'fa-user';
                        } else if (modLower.includes('transfer')) {
                            badgeBg = '#059669';
                            badgeIcon = 'fa-arrow-right-arrow-left';
                        }

                        // Determine action badge styling
                        let actionClass = 'neu-log-action-info';
                        const actLower = (log.action || '').toLowerCase();
                        if (actLower.includes('add') || actLower.includes('create')) {
                            actionClass = 'neu-log-action-add';
                        } else if (actLower.includes('edit') || actLower.includes('update')) {
                            actionClass = 'neu-log-action-edit';
                        } else if (actLower.includes('del') || actLower.includes('remove')) {
                            actionClass = 'neu-log-action-delete';
                        }

                        // Format descriptions: Compact 1-line summary for table, full structured breakdown for modal
                        let tableSummaryHtml = '';
                        let modalBreakdownHtml = '';
                        let hasDetailsModal = false;

                        const hasMultipleLines = desc.includes('\n') || desc.includes('<br>') || desc.includes('<br/>') || (desc.includes(':') && (desc.match(/:/g) || []).length >= 2);

                        if (hasMultipleLines) {
                            hasDetailsModal = true;
                            // Normalize newlines from <br>, \r\n, or \n
                            const normalized = desc.replace(/<br\s*[\/]?>/gi, '\n').replace(/\r\n/g, '\n').replace(/\r/g, '\n');
                            const lines = normalized.split('\n').filter(l => l.trim().length > 0);
                            const parsedItems = [];

                            lines.forEach(line => {
                                const colonIdx = line.indexOf(':');
                                if (colonIdx > -1) {
                                    parsedItems.push({
                                        key: line.substring(0, colonIdx).trim(),
                                        val: line.substring(colonIdx + 1).trim()
                                    });
                                } else {
                                    parsedItems.push({ key: '', val: line.trim() });
                                }
                            });

                            // Build Modal Breakdown Rows
                            modalBreakdownHtml = parsedItems.map(item => {
                                if (!item.key) {
                                    return `<div class="neu-log-modal-row"><span class="m-val w-100 text-left">${item.val}</span></div>`;
                                }
                                let valClass = 'm-val';
                                if (item.key.toLowerCase() === 'amount') valClass += ' m-val-amount font-weight-bold';
                                if (item.key.toLowerCase().includes('type')) {
                                    if (item.val.toLowerCase().includes('out')) valClass += ' m-val-out font-weight-bold';
                                    if (item.val.toLowerCase().includes('in')) valClass += ' m-val-in font-weight-bold';
                                }
                                return `
                                    <div class="neu-log-modal-row">
                                        <span class="m-key">${item.key}</span>
                                        <span class="${valClass}">${item.val}</span>
                                    </div>
                                `;
                            }).join('');

                            // Build Compact 1-Line Summary for Table Row
                            const accountItem = parsedItems.find(i => i.key.toLowerCase().includes('account name') && !i.key.toLowerCase().includes('sub'));
                            const subAccountItem = parsedItems.find(i => i.key.toLowerCase().includes('sub-account'));
                            const amountItem = parsedItems.find(i => i.key.toLowerCase() === 'amount');
                            const typeItem = parsedItems.find(i => i.key.toLowerCase().includes('type'));
                            const categoryItem = parsedItems.find(i => i.key.toLowerCase().includes('category'));

                            let summaryBits = [];
                            if (accountItem) {
                                summaryBits.push(`<span class="neu-log-summary-item"><span class="sum-label">Account:</span> <span class="sum-val">${accountItem.val}${subAccountItem ? ` <span class="text-muted font-weight-normal">(${subAccountItem.val})</span>` : ''}</span></span>`);
                            }
                            if (categoryItem) {
                                summaryBits.push(`<span class="neu-log-summary-item"><span class="sum-label">Category:</span> <span class="sum-val">${categoryItem.val}</span></span>`);
                            }
                            if (amountItem) {
                                const isDark = document.body.classList.contains('dark-mode');
                                let amtColor = isDark ? '#f8fafc' : '#0f172a';
                                if (typeItem && typeItem.val.toLowerCase().includes('out')) amtColor = isDark ? '#f87171' : '#e11d48';
                                if (typeItem && typeItem.val.toLowerCase().includes('in')) amtColor = isDark ? '#34d399' : '#15803d';
                                summaryBits.push(`<span class="neu-log-summary-item"><span class="sum-label">Amount:</span> <strong style="color: ${amtColor}; font-weight: 700;">₱${amountItem.val}</strong></span>`);
                            }

                            if (summaryBits.length === 0) {
                                summaryBits.push(`<span class="neu-log-summary-item"><span class="sum-val">${parsedItems[0].key ? parsedItems[0].key + ': ' : ''}${parsedItems[0].val}</span></span>`);
                            }

                            const payloadJson = encodeURIComponent(JSON.stringify({
                                module: module,
                                action: action,
                                actionClass: actionClass,
                                badgeBg: badgeBg,
                                badgeIcon: badgeIcon,
                                actionBy: actionBy,
                                time: dateTime,
                                breakdownHtml: modalBreakdownHtml
                            }));

                            tableSummaryHtml = `
                                <div class="neu-log-compact-desc">
                                    <div class="neu-log-summary-content">
                                        ${summaryBits.join('<span class="neu-log-sep text-muted mx-1">&bull;</span>')}
                                    </div>
                                    <button type="button" class="neu-btn-view-details btn-log-view-details" data-log="${payloadJson}">
                                        <i class="fas fa-eye mr-1"></i> <span>View Details</span>
                                    </button>
                                </div>
                            `;
                        } else {
                            // Single line transfer or action text (clean highlights for amounts and names)
                            const isDark = document.body.classList.contains('dark-mode');
                            // Clean parsed transfer pattern: "Transferred ₱X from A to B"
                            const transferMatch = desc.match(/Transferred\s+([₱?]?[\d,]+\.?\d*)\s+from\s+(.+?)\s+to\s+(.+)$/i);
                            if (transferMatch) {
                                const rawAmt = transferMatch[1].replace(/[₱?]/g, '');
                                const fromAcc = transferMatch[2].trim();
                                const toAcc = transferMatch[3].trim();
                                tableSummaryHtml = `
                                    <div class="neu-log-transfer-card">
                                        <div class="neu-log-transfer-amount">
                                            <span class="curr-sign">₱</span><span class="curr-val">${rawAmt}</span>
                                        </div>
                                        <div class="neu-log-transfer-route">
                                            <div class="route-point">
                                                <span class="route-label">From</span>
                                                <span class="route-name">${fromAcc}</span>
                                            </div>
                                            <div class="route-arrow">
                                                <i class="fas fa-arrow-right"></i>
                                            </div>
                                            <div class="route-point">
                                                <span class="route-label">To</span>
                                                <span class="route-name">${toAcc}</span>
                                            </div>
                                        </div>
                                    </div>
                                `;
                            } else {
                                const highlighted = desc
                                    .replace(/[₱?]([\d,]+\.?\d*)/g, '<strong class="font-weight-bold" style="color: ' + (isDark ? '#38bdf8' : '#0f172a') + ';">₱$1</strong>')
                                    .replace(/from\s+([A-Za-z0-9_().\s-]+?)\s+to/gi, 'from <strong class="font-weight-bold" style="color: ' + (isDark ? '#21AC4D' : '#1d4ed8') + ';">$1</strong> to')
                                    .replace(/to\s+([A-Za-z0-9_().\s-]+)$/gi, 'to <strong class="font-weight-bold" style="color: ' + (isDark ? '#21AC4D' : '#1d4ed8') + ';">$1</strong>');
                                tableSummaryHtml = `<div class="neu-log-single-desc">${highlighted}</div>`;
                            }
                        }

                        tbody.append(`
							<tr class="log-row">
								<td class="align-middle cell-index font-weight-bold">${index + 1}</td>
								<td class="align-middle cell-module">
                                    <span class="neu-log-module-badge" style="background: ${badgeBg};">
                                        <i class="fas ${badgeIcon}"></i>
                                        <span>${module || 'System'}</span>
                                    </span>
                                </td>
								<td class="align-middle cell-action">
                                    <span class="neu-log-action-badge ${actionClass}">
                                        ${action || '-'}
                                    </span>
                                </td>
								<td class="align-middle cell-desc">
                                    <!-- Mobile Card Content Layout -->
                                    <div class="d-md-none neu-mobile-card">
                                        <!-- Header: Badges & Clean Timestamp -->
                                        <div class="neu-mobile-card-header">
                                            <div class="d-flex align-items-center justify-content-between flex-wrap" style="gap: 8px; margin-bottom: 0.75rem;">
                                                <div class="d-flex align-items-center" style="gap: 7px;">
                                                    <span class="neu-log-module-badge" style="background: ${badgeBg};">
                                                        <i class="fas ${badgeIcon}"></i>
                                                        <span>${module || 'Event'}</span>
                                                    </span>
                                                    <span class="neu-log-action-badge ${actionClass}">
                                                        ${action || '-'}
                                                    </span>
                                                </div>
                                                <div class="neu-mobile-card-time-row d-inline-flex align-items-center">
                                                    <i class="far fa-clock mr-1.5" style="font-size: 0.72rem; opacity: 0.75;"></i>
                                                    <span class="neu-log-time">${dateTime}</span>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <!-- Body: Main Content -->
                                        <div class="neu-mobile-card-body">
                                            ${tableSummaryHtml}
                                        </div>
                                        
                                        <!-- Footer: Performed By -->
                                        <div class="neu-mobile-card-footer d-flex align-items-center justify-content-between">
                                            <span class="neu-mobile-footer-label">PERFORMED BY</span>
                                            <div class="neu-mobile-footer-user d-flex align-items-center" style="gap: 6px;">
                                                <i class="far fa-user text-muted" style="font-size: 0.75rem;"></i>
                                                <span class="neu-log-user font-weight-bold">${actionBy}</span>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Desktop View -->
                                    <div class="d-none d-md-block">
                                        ${tableSummaryHtml}
                                    </div>
                                </td>
								<td class="align-middle cell-action-by">
                                    <div class="neu-log-user-badge">
                                        <div class="neu-avatar-circle">${actionBy.charAt(0).toUpperCase()}</div>
                                        <span class="font-weight-bold text-dark">${actionBy}</span>
                                    </div>
                                </td>
								<td class="align-middle cell-date">
                                    <div class="neu-log-timestamp">
                                        <i class="far fa-clock"></i>
                                        <span>${dateTime}</span>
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
                console.error('Error fetching activity logs:', error);
            });
    }

    function formatDate(dateStr) {
        const date = new Date(dateStr);
        if (isNaN(date)) return dateStr;
        return date.toLocaleDateString('en-US', {
            month: 'short',   // M
            day: '2-digit',   // d
            year: 'numeric',  // Y
            hour: '2-digit',  // h
            minute: '2-digit',
            hour12: true      // a (AM/PM)
        });
    }

    // Load on page ready
    loadActivityLogsTable();

    // Event handler for "View Details" Modal trigger
    $(document).on('click', '.btn-log-view-details', function (e) {
        e.preventDefault();
        e.stopPropagation();

        const rawData = $(this).attr('data-log');
        if (!rawData) return;

        try {
            const data = JSON.parse(decodeURIComponent(rawData));
            
            // Populate modal title and header
            $('#modal-log-details-title').text((data.module || 'Activity') + ' Log');
            $('#modal-log-subtitle').text('Recorded ' + (data.time || ''));
            
            // Badges
            $('#modal-log-module-badge').html(`
                <span class="neu-log-module-badge" style="background: ${data.badgeBg};">
                    <i class="fas ${data.badgeIcon}"></i>
                    <span>${data.module}</span>
                </span>
            `);
            $('#modal-log-action-badge').html(`
                <span class="neu-log-action-badge ${data.actionClass}">
                    ${data.action}
                </span>
            `);

            $('#modal-log-time').text(data.time || '');

            // Breakdown
            $('#modal-log-breakdown').html(data.breakdownHtml || '<div class="text-muted text-center py-2">No additional breakdown available.</div>');

            // User
            const initial = (data.actionBy || 'U').charAt(0).toUpperCase();
            $('#modal-log-user-avatar').text(initial);
            $('#modal-log-user-name').text(data.actionBy || 'System');

            // Show Modal
            $('#modal-log-details').modal('show');
        } catch (err) {
            console.error('Failed to parse activity log details:', err);
        }
    });

    // Expose globally so it can be called after invite
    window.loadActivityLogsTable = loadActivityLogsTable;
});