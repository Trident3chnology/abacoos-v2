/**
 * Enhanced Swipe Animation for Sub-Account Cards
 * Smooth spring physics, visual feedback, and haptic responses
 * Keeps card stack layout intact - only enhances swipe interactions
 */

// Inject enhanced CSS for smooth animations
const enhancedSwipeStyles = document.createElement('style');
enhancedSwipeStyles.textContent = `
    /* Enhanced swipe animations - does not affect card stack */
    @media (max-width: 768px) {
        .card-sub-account-table #dataTable tbody tr {
            transition: box-shadow 300ms cubic-bezier(0.16, 1, 0.3, 1) !important;
        }
        
        .card-sub-account-table #dataTable tbody tr.is-swiping {
            box-shadow: 0 8px 24px rgba(33, 172, 77, 0.15) !important;
        }
        
        .card-sub-account-table #dataTable tbody tr td.cell-name .swipe-accent-line {
            will-change: opacity, transform, box-shadow;
            transition-timing-function: cubic-bezier(0.16, 1, 0.3, 1) !important;
        }
        
        .card-sub-account-table .btn-action-item {
            transition: all 200ms cubic-bezier(0.16, 1, 0.3, 1) !important;
        }
        
        .card-sub-account-table .btn-action-item:active {
            transform: scale(0.88) !important;
        }
    }
`;
document.head.appendChild(enhancedSwipeStyles);

// Enhanced swipe state management
window.enhanceSubAccountSwipe = function() {
    const SWIPE_REVEAL_WIDTH = 116;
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
        pointerId: null,
        didVibrateHaptic: false
    };

    // Remove existing swipe listeners if any
    $(document).off('pointerdown pointerup pointermove pointercancel', '.card-sub-account-table #dataTable tbody tr td.cell-name');
    
    function closeAllSwipedRows(exceptRow) {
        $('.card-sub-account-table #dataTable tbody tr.is-swiped').each(function () {
            if (exceptRow && this === exceptRow) return;
            $(this).removeClass('is-swiped is-swiping');
            this.style.borderColor = '';
            this.style.boxShadow = '';
            const front = $(this).find('td.cell-name')[0];
            const actions = $(this).find('td.cell-actions')[0];
            const accent = $(this).find('.swipe-accent-line')[0];
            if (accent) {
                accent.style.transition = 'opacity 280ms cubic-bezier(0.16, 1, 0.3, 1), transform 280ms cubic-bezier(0.16, 1, 0.3, 1), box-shadow 250ms ease';
                accent.style.opacity = '0';
                accent.style.transform = 'scaleY(0.2)';
                accent.style.boxShadow = 'none';
            }
            if (front) {
                front.style.transition = 'transform 350ms cubic-bezier(0.16, 1, 0.3, 1)';
                front.style.transform = 'translateX(0px)';
            }
            if (actions) {
                actions.style.transition = 'opacity 300ms cubic-bezier(0.16, 1, 0.3, 1), transform 300ms cubic-bezier(0.16, 1, 0.3, 1)';
                actions.style.opacity = '0';
                actions.style.transform = 'translateX(20px) scale(0.92)';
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

        closeAllSwipedRows(row);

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
            pointerId: e.pointerId,
            didVibrateHaptic: false
        };

        cell.style.transition = 'none';
        
        try {
            cell.setPointerCapture(e.pointerId);
        } catch (err) {}
    });

    $(document).on('pointermove', '.card-sub-account-table #dataTable tbody tr td.cell-name', function (e) {
        if (!swipeState.frontEl || swipeState.frontEl !== this) return;

        const deltaX = e.clientX - swipeState.startX;
        const deltaY = e.clientY - swipeState.startY;

        if (swipeState.isHorizontal === null) {
            if (Math.abs(deltaX) > 5 || Math.abs(deltaY) > 5) {
                swipeState.isHorizontal = Math.abs(deltaX) > Math.abs(deltaY) * 1.5;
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
        $(swipeState.rowEl).addClass('is-swiping');
        swipeState.frontEl.style.transition = 'none';

        let newX = swipeState.initialTranslateX + deltaX;

        if (newX < -SWIPE_REVEAL_WIDTH) {
            const excess = newX + SWIPE_REVEAL_WIDTH;
            newX = -SWIPE_REVEAL_WIDTH + excess * 0.18;
        } else if (newX > 0) {
            newX = newX * 0.18;
        }

        swipeState.frontEl.style.transform = `translateX(${newX}px)`;

        const progress = Math.min(Math.max(-newX / SWIPE_REVEAL_WIDTH, 0), 1);
        const accentLine = swipeState.frontEl.querySelector('.swipe-accent-line');
        const themeColor = $(swipeState.rowEl).data('theme-color') || '#21AC4D';

        if (accentLine) {
            accentLine.style.transition = 'none';
            accentLine.style.opacity = (progress * 0.95).toFixed(2);
            accentLine.style.transform = `scaleY(${(0.2 + progress * 0.8).toFixed(2)})`;
            if (progress > 0.85) {
                accentLine.style.boxShadow = `0 0 8px ${themeColor}40`;
            } else {
                accentLine.style.boxShadow = 'none';
            }
        }

        if (progress > 0.05) {
            const borderOpacity = Math.min(progress * 1.2, 0.6).toFixed(2);
            swipeState.rowEl.style.borderColor = `${themeColor}${Math.round(borderOpacity * 255).toString(16).padStart(2, '0')}`;
        } else {
            swipeState.rowEl.style.borderColor = '';
        }

        if (swipeState.actionsEl) {
            swipeState.actionsEl.style.transition = 'none';
            const actionProgress = Math.pow(progress, 0.8);
            swipeState.actionsEl.style.opacity = actionProgress.toFixed(2);
            const slideX = (1 - actionProgress) * 20;
            const scale = 0.92 + actionProgress * 0.08;
            swipeState.actionsEl.style.transform = `translateX(${slideX}px) scale(${scale.toFixed(2)})`;
            swipeState.actionsEl.style.pointerEvents = progress > 0.7 ? 'auto' : 'none';
        }

        if (progress > 0.75 && !swipeState.didVibrateHaptic) {
            swipeState.didVibrateHaptic = true;
            if (navigator.vibrate) {
                navigator.vibrate(5);
            }
        } else if (progress < 0.7) {
            swipeState.didVibrateHaptic = false;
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

        $(row).removeClass('is-swiping');
        cell.style.transition = 'transform 350ms cubic-bezier(0.16, 1, 0.3, 1)';
        if (actions) {
            actions.style.transition = 'opacity 300ms cubic-bezier(0.16, 1, 0.3, 1), transform 300ms cubic-bezier(0.16, 1, 0.3, 1)';
        }

        let openIt = false;
        if (swipeState.isDragging) {
            if (deltaX < -40 || (deltaX < -15 && velocity > 0.2)) {
                openIt = true;
            } else if (deltaX > 40 || (deltaX > 15 && velocity > 0.2)) {
                openIt = false;
            } else {
                openIt = (swipeState.initialTranslateX < -SWIPE_REVEAL_WIDTH / 2);
            }
        }

        if (openIt) {
            cell.style.transform = `translateX(-${SWIPE_REVEAL_WIDTH}px)`;
            const themeColor = $(row).data('theme-color') || '#21AC4D';
            row.style.transition = 'border-color 250ms ease';
            row.style.borderColor = `${themeColor}99`;
            
            const accent = cell.querySelector('.swipe-accent-line');
            if (accent) {
                accent.style.transition = 'opacity 300ms cubic-bezier(0.16, 1, 0.3, 1), transform 300ms cubic-bezier(0.16, 1, 0.3, 1), box-shadow 300ms ease';
                accent.style.opacity = '0.95';
                accent.style.transform = 'scaleY(1)';
                accent.style.boxShadow = `0 0 12px ${themeColor}50`;
            }
            if (actions) {
                actions.style.opacity = '1';
                actions.style.transform = 'translateX(0px) scale(1)';
                actions.style.pointerEvents = 'auto';
            }
            $(row).addClass('is-swiped');
            
            if (navigator.vibrate) {
                navigator.vibrate(10);
            }
        } else {
            cell.style.transform = 'translateX(0px)';
            row.style.transition = 'border-color 250ms ease';
            row.style.borderColor = '';
            
            const accent = cell.querySelector('.swipe-accent-line');
            if (accent) {
                accent.style.transition = 'opacity 280ms cubic-bezier(0.16, 1, 0.3, 1), transform 280ms cubic-bezier(0.16, 1, 0.3, 1), box-shadow 250ms ease';
                accent.style.opacity = '0';
                accent.style.transform = 'scaleY(0.2)';
                accent.style.boxShadow = 'none';
            }
            if (actions) {
                actions.style.opacity = '0';
                actions.style.transform = 'translateX(20px) scale(0.92)';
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
            pointerId: null,
            didVibrateHaptic: false
        };
        
        if (wasDragging) {
            e.stopPropagation();
        }
    });

    // Close swipes when clicking outside
    $(document).on('click pointerdown', function (e) {
        if (window.innerWidth > 768) return;
        if (!$(e.target).closest('.card-sub-account-table #dataTable tbody tr').length) {
            closeAllSwipedRows();
        }
    });

    // Close swipe on action button click
    $(document).on('click', '.card-sub-account-table .btn-action-item', function () {
        const row = $(this).closest('tr');
        const cell = row.find('td.cell-name')[0];
        const actions = row.find('td.cell-actions')[0];
        const accent = cell ? cell.querySelector('.swipe-accent-line') : null;
        if (cell && row.hasClass('is-swiped')) {
            row.removeClass('is-swiped');
            row[0].style.transition = 'border-color 250ms ease';
            row[0].style.borderColor = '';
            if (cell) {
                cell.style.transition = 'transform 320ms cubic-bezier(0.16, 1, 0.3, 1)';
                cell.style.transform = 'translateX(0px)';
            }
            if (accent) {
                accent.style.transition = 'opacity 250ms cubic-bezier(0.16, 1, 0.3, 1), transform 250ms cubic-bezier(0.16, 1, 0.3, 1), box-shadow 200ms ease';
                accent.style.opacity = '0';
                accent.style.transform = 'scaleY(0.2)';
                accent.style.boxShadow = 'none';
            }
            if (actions) {
                actions.style.transition = 'opacity 250ms cubic-bezier(0.16, 1, 0.3, 1), transform 250ms cubic-bezier(0.16, 1, 0.3, 1)';
                actions.style.opacity = '0';
                actions.style.transform = 'translateX(20px) scale(0.92)';
                actions.style.pointerEvents = 'none';
            }
        }
    });
};

// Initialize enhanced swipe on DOM ready
$(document).ready(function() {
    window.enhanceSubAccountSwipe();
});
