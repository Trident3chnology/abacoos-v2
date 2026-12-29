"use strict";

document.addEventListener("DOMContentLoaded", function () {
    const root = (typeof window.WEB_ROOT !== 'undefined' && window.WEB_ROOT) ? window.WEB_ROOT : '/';
    const cleanRoot = root.endsWith('/') ? root : (root + '/');
    const accountProcessUrl = cleanRoot + 'account/process.php';

    // ADD ACCOUNT VALIDATION
    if (document.getElementById("addAccountName") && typeof setupValidation === 'function') {
        setupValidation(
            "addAccountName",
            "addAccountNameFeedback",
            (value) => `${accountProcessUrl}?action=check_add_account_name&addAccountName=${encodeURIComponent(value)}`
        );
    }

    // EDIT ACCOUNT VALIDATION
    if (document.getElementById("editAccountName") && typeof setupValidation === 'function') {
        setupValidation(
            "editAccountName",
            "editAccountNameFeedback",
            (value) => {
                const aIdEl = document.getElementById("a_id");
                const aId = aIdEl ? aIdEl.value : '';
                return `${accountProcessUrl}?action=check_edit_account_name&editAccountName=${encodeURIComponent(value)}&aId=${encodeURIComponent(aId)}`;
            }
        );
    }
});

// Update Live Modal Card Preview (/ui-ux-pro-max)
function applyCardPreview(modalPrefix, logoKey, templateKey, nameText) {
    let resolvedLogoKey = logoKey || $(`#${modalPrefix}-bank-logo`).val() || 'default';
    let resolvedTemplateKey = templateKey || $(`#${modalPrefix}-card-theme`).val() || 'default';

    // If custom logo, extract thumbnail/dataUrl or existing filename
    if (resolvedLogoKey === 'custom') {
        const customLogoImg = $(`#custom-logo-display-${modalPrefix} img`).attr('src');
        if (customLogoImg) {
            resolvedLogoKey = 'custom:' + customLogoImg;
        } else {
            const existingLogo = $(`#${modalPrefix}-existing-custom-logo`).val();
            if (existingLogo) resolvedLogoKey = 'custom:' + existingLogo;
        }
    }

    // If custom cover/template, extract background image url or existing filename
    if (resolvedTemplateKey === 'custom') {
        const bgDiv = $(`#custom-bg-display-${modalPrefix} div`);
        const bgStyle = bgDiv.css('background-image') || bgDiv.attr('style') || '';
        const match = bgStyle.match(/url\(["']?([^"']+)["']?\)/);
        if (match && match[1]) {
            resolvedTemplateKey = 'custom:' + match[1];
        } else {
            const existingBg = $(`#${modalPrefix}-existing-custom-bg`).val();
            if (existingBg) resolvedTemplateKey = 'custom:' + existingBg;
        }
    }

    const combinedKey = `${resolvedLogoKey}_${resolvedTemplateKey}`;
    const theme = typeof getBankCardTheme === 'function' ? getBankCardTheme(combinedKey) : null;

    const card = $(`#preview-${modalPrefix}-card`);
    const nameEl = $(`#preview-${modalPrefix}-account-name`);
    const balEl = $(`#preview-${modalPrefix}-balance`);
    const labelEl = $(`#preview-${modalPrefix}-balance-label`);
    const logoContainer = $(`#preview-${modalPrefix}-logo-container`);
    const statusBadge = $(`#preview-${modalPrefix}-status-badge`);

    const isDarkMode = document.body.classList.contains('dark-mode');

    if (theme && theme.svgUrl) {
        card.removeClass('card-preview-default');
        card.css({
            'background-color': 'transparent',
            'background-image': `url('${theme.svgUrl}')`,
            'background-size': 'cover',
            'background-position': 'center',
            'background-repeat': 'no-repeat',
            'box-shadow': theme.shadow
        });
    } else {
        card.addClass('card-preview-default');
        let bg = theme ? theme.bg : '#e6e7ee';
        let shadow = theme ? theme.shadow : '6px 6px 14px #b8b9be, -6px -6px 14px #ffffff';

        // Adapt neumorphic/default template for dark mode — light grey looks out of place in dark UI
        if (isDarkMode && theme && theme.isNeumorphic) {
            bg = 'linear-gradient(135deg, #1e293b 0%, #0f172a 100%)';
            shadow = '4px 4px 12px rgba(0,0,0,0.55), -2px -2px 8px rgba(255,255,255,0.04)';
        } else if (isDarkMode && !theme) {
            bg = 'linear-gradient(135deg, #1e293b 0%, #0f172a 100%)';
            shadow = '4px 4px 12px rgba(0,0,0,0.55), -2px -2px 8px rgba(255,255,255,0.04)';
        }

        card.css({
            'background': bg,
            'background-image': 'none',
            'box-shadow': shadow
        });
    }

    let textColor = theme ? theme.textColor : '#0f172a';
    let subTextColor = theme ? theme.subTextColor : '#64748b';

    // For neumorphic/default in dark mode, use light text on dark background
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

    // Render Official SVG Bank Logo or "No Logo"
    if (resolvedLogoKey === 'none') {
        logoContainer.empty().css('display', 'none');
    } else {
        logoContainer.css('display', 'flex');
        if (theme && theme.logoUrl) {
            logoContainer.html(`
                <img src="${theme.logoUrl}" alt="" onerror="this.onerror=null; this.style.display='none'; if(this.nextElementSibling) this.nextElementSibling.style.display='inline-flex';" style="max-height: 28px; max-width: 120px; object-fit: contain; filter: ${theme.logoFilter || 'none'}; transition: all 200ms ease;"><span class="font-weight-black uppercase text-xs px-2.5 py-1 rounded-pill" style="display: none; color: ${theme ? theme.badgeText : '#21AC4D'}; background: ${theme ? theme.badgeBg : 'rgba(33, 172, 77, 0.12)'}; font-size: 0.72rem; letter-spacing: 0.04em;">${theme.logoText || 'WALLET'}</span>
            `);
        } else {
            logoContainer.html(`
                <span class="font-weight-black uppercase text-xs px-2.5 py-1 rounded-pill" style="color: ${theme ? theme.badgeText : '#21AC4D'}; background: ${theme ? theme.badgeBg : 'rgba(33, 172, 77, 0.12)'}; font-size: 0.72rem; letter-spacing: 0.04em;">${theme ? theme.logoText : 'WALLET'}</span>
            `);
        }
    }

    // High contrast ACTIVE status badge
    if (theme && theme.isNeumorphic && isDarkMode) {
        statusBadge.css({
            'background': 'rgba(15, 23, 42, 0.85)',
            'color': '#ffffff',
            'box-shadow': 'inset 0 1px 2px rgba(255,255,255,0.12)'
        });
    } else if (theme && theme.isNeumorphic) {
        statusBadge.css({
            'background': '#e6e7ee',
            'color': '#0f172a',
            'box-shadow': 'inset 2px 2px 4px #b8b9be, inset -2px -2px 4px #ffffff'
        });
    } else {
        statusBadge.css({
            'background': 'rgba(15, 23, 42, 0.75)',
            'color': '#ffffff',
            'box-shadow': 'inset 0 1px 2px rgba(255,255,255,0.2)'
        });
    }

    // Real-time smart auto-invert luminance detection
    if (typeof applySmartCardContrast === 'function') {
        const isDefaultTemplate = !theme || theme.isNeumorphic || (theme.id === 'default');
        let previewBg;
        if (isDefaultTemplate) {
            previewBg = isDarkMode ? '#18191c' : '#e6e7ee';
        } else {
            previewBg = (theme && theme.svgUrl) ? theme.svgUrl : (theme ? theme.bg : null);
        }
        applySmartCardContrast(card, previewBg);
    }
}

// Re-render card preview when theme toggles (light ↔ dark)
window.addEventListener('abacoos:themeChange', function () {
    ['add', 'edit'].forEach(function (prefix) {
        const modal = document.getElementById('modal-' + prefix + '-account');
        if (modal && modal.classList.contains('show')) {
            const logoKey = document.getElementById(prefix + '-bank-logo') ? document.getElementById(prefix + '-bank-logo').value : 'default';
            const templateKey = document.getElementById(prefix + '-card-theme') ? document.getElementById(prefix + '-card-theme').value : 'default';
            const nameText = document.getElementById(prefix === 'add' ? 'addAccountName' : 'editAccountName');
            applyCardPreview(prefix, logoKey, templateKey, nameText ? nameText.value : '');
        }
    });
});

// Bank Logo Selection Handler
$(document).on('click', '.btn-logo-select', function (e) {
    const btn = $(this);
    const targetModal = btn.data('target-modal');
    const logoKey = btn.data('logo');

    // If clicking upload label/trigger, let native label behavior open the file picker directly
    if (btn.is('label') || btn.hasClass('btn-custom-logo-trigger')) {
        return;
    }
    e.preventDefault();

    $(`.btn-logo-select[data-target-modal="${targetModal}"]`).removeClass('active').css({
        'box-shadow': '2px 2px 6px rgba(0,0,0,0.06)',
        'transform': 'none'
    });

    btn.addClass('active').css({
        'box-shadow': 'inset 2px 2px 4px #b8b9be, inset -2px -2px 4px #ffffff',
        'transform': 'scale(0.97)'
    });

    $(`#${targetModal}-bank-logo`).val(logoKey);
    
    // Clear existing custom logo reference when selecting a preset
    if (logoKey !== 'custom') {
        $(`#${targetModal}-existing-custom-logo`).val('');
        $(`#${targetModal}-custom-logo-base64`).val('');
        // Also clear the file input
        $(`#custom-logo-file-${targetModal}`).val('');
        // Reset the custom logo display to upload icon
        $(`#custom-logo-display-${targetModal}`).html(`
            <i class="fa-solid fa-cloud-arrow-up mr-1.5" style="font-size: 0.85rem; color: #21AC4D !important;"></i>
            <span class="font-weight-bold text-xs" style="font-size: 0.72rem; color: #1e293b !important;">Upload</span>
        `);
    }

    // Auto switch to default template for this bank if valid
    const logoData = typeof BANK_LOGOS !== 'undefined' ? BANK_LOGOS[logoKey] : null;
    let templateKey = $('#' + targetModal + '-card-theme').val();
    if (logoData && logoData.defaultTemplate && logoKey !== 'none' && logoKey !== 'custom') {
        templateKey = logoData.defaultTemplate;
        $(`#${targetModal}-card-theme`).val(templateKey);

        $(`.btn-template-card-tile[data-target-modal="${targetModal}"], .btn-template-select[data-target-modal="${targetModal}"]`).removeClass('active').css({
            'border': '1px solid rgba(255,255,255,0.4) !important',
            'box-shadow': '0 2px 6px rgba(0,0,0,0.25)',
            'transform': 'none'
        });
        $(`.btn-template-card-tile[data-target-modal="${targetModal}"][data-template="${templateKey}"], .btn-template-select[data-target-modal="${targetModal}"][data-template="${templateKey}"]`).addClass('active').css({
            'border': '2px solid #21AC4D !important',
            'box-shadow': '0 4px 14px rgba(33, 172, 77,0.45)',
            'transform': 'scale(0.96)'
        });
        
        // Remove active from custom upload tile
        $(`#btn-custom-bg-tile-${targetModal}`).removeClass('active');

        // Scroll selected template into view smoothly
        const activeTile = $(`.btn-template-card-tile[data-target-modal="${targetModal}"][data-template="${templateKey}"]`)[0];
        if (activeTile && typeof activeTile.scrollIntoView === 'function') {
            activeTile.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'center' });
        }
        
        // Also clear existing custom background when auto-selecting preset template
        $(`#${targetModal}-existing-custom-bg`).val('');
    }

    const nameInputVal = targetModal === 'add' ? $('#addAccountName').val() : $('#editAccountName').val();
    applyCardPreview(targetModal, logoKey, templateKey, nameInputVal);
});

// Custom Bank Logo File Change Handler (Live Instant Preview)
$(document).on('change', 'input[name="customLogoFile"]', function () {
    const file = this.files[0];
    if (!file) return;

    const isEdit = $(this).attr('id').includes('edit');
    const targetModal = isEdit ? 'edit' : 'add';

    const reader = new FileReader();
    reader.onload = function (e) {
        const dataUrl = e.target.result;

        // Set hidden bankLogo to 'custom' and store base64 fallback
        $(`#${targetModal}-bank-logo`).val('custom');
        $(`#${targetModal}-custom-logo-base64`).val(dataUrl);

        // Update custom logo button UI with uploaded image preview
        $(`#custom-logo-display-${targetModal}`).html(`
            <img src="${dataUrl}" alt="Custom Logo" style="max-height: 28px; max-width: 90%; object-fit: contain;">
        `);

        // Mark custom logo button active
        $(`.btn-logo-select[data-target-modal="${targetModal}"]`).removeClass('active').css({
            'box-shadow': '2px 2px 6px rgba(0,0,0,0.06)',
            'transform': 'none'
        });
        $(`#btn-custom-logo-tile-${targetModal}`).addClass('active').css({
            'box-shadow': 'inset 2px 2px 4px #b8b9be, inset -2px -2px 4px #ffffff',
            'transform': 'scale(0.97)'
        });

        // Trigger preview immediately
        const templateKey = $(`#${targetModal}-card-theme`).val() || 'default';
        const nameInputVal = targetModal === 'add' ? $('#addAccountName').val() : $('#editAccountName').val();
        applyCardPreview(targetModal, 'custom:' + dataUrl, templateKey, nameInputVal);
    };
    reader.readAsDataURL(file);
});

// Card Background Template Selection Handler (Visual Mini-Card Thumbnails)
$(document).on('click', '.btn-template-card-tile, .btn-template-select', function (e) {
    const btn = $(this);
    const targetModal = btn.data('target-modal');
    const templateKey = btn.data('template');

    // If clicking upload label/trigger, let native label behavior open the file picker directly
    if (btn.is('label') || btn.hasClass('btn-custom-bg-trigger')) {
        return;
    }
    e.preventDefault();

    $(`.btn-template-card-tile[data-target-modal="${targetModal}"], .btn-template-select[data-target-modal="${targetModal}"]`).removeClass('active').css({
        'border': '1px solid rgba(255,255,255,0.4) !important',
        'box-shadow': '0 2px 6px rgba(0,0,0,0.25)',
        'transform': 'none'
    });

    btn.addClass('active').css({
        'border': '2px solid #21AC4D !important',
        'box-shadow': '0 4px 14px rgba(33, 172, 77,0.45)',
        'transform': 'scale(0.96)'
    });

    $(`#${targetModal}-card-theme`).val(templateKey);
    
    // Clear existing custom background reference when selecting a preset
    if (templateKey !== 'custom') {
        $(`#${targetModal}-existing-custom-bg`).val('');
        $(`#${targetModal}-custom-bg-base64`).val('');
        // Also clear the file input
        $(`#custom-bg-file-${targetModal}`).val('');
        // Reset the custom bg display to upload icon
        $(`#custom-bg-display-${targetModal}`).html(`
            <i class="fa-solid fa-file-image mb-0.5" style="font-size: 0.85rem; color: #21AC4D !important;"></i>
            <span class="font-weight-black" style="font-size: 0.6rem; color: #1e293b;">CUSTOM</span>
        `);
    }

    const logoKey = $(`#${targetModal}-bank-logo`).val() || 'default';
    const nameInputVal = targetModal === 'add' ? $('#addAccountName').val() : $('#editAccountName').val();
    applyCardPreview(targetModal, logoKey, templateKey, nameInputVal);
});

// Custom Card Background File Change Handler (Live Instant Preview)
$(document).on('change', 'input[name="customBgFile"]', function () {
    const file = this.files[0];
    if (!file) return;

    const isEdit = $(this).attr('id').includes('edit');
    const targetModal = isEdit ? 'edit' : 'add';

    const reader = new FileReader();
    reader.onload = function (e) {
        const dataUrl = e.target.result;

        // Set hidden cardTheme to 'custom' and store base64 fallback
        window._lastCustomBg = dataUrl;
        $(`#${targetModal}-card-theme`).val('custom');
        $(`#${targetModal}-custom-bg-base64`).val(dataUrl);

        // Update custom bg tile UI
        $(`#custom-bg-display-${targetModal}`).html(`
            <div style="width: 100%; height: 100%; background: url('${dataUrl}') center/cover no-repeat; border-radius: 6px;"></div>
        `);

        // Mark custom bg tile active
        $(`.btn-template-card-tile[data-target-modal="${targetModal}"], .btn-template-select[data-target-modal="${targetModal}"]`).removeClass('active').css({
            'border': '1px solid rgba(255,255,255,0.4) !important',
            'box-shadow': '0 2px 6px rgba(0,0,0,0.25)',
            'transform': 'none'
        });
        $(`#btn-custom-bg-tile-${targetModal}`).addClass('active').css({
            'border': '2px solid #21AC4D !important',
            'box-shadow': '0 4px 14px rgba(33, 172, 77,0.45)',
            'transform': 'scale(0.96)'
        });

        // Trigger preview immediately
        let logoKey = $(`#${targetModal}-bank-logo`).val() || 'default';
        const nameInputVal = targetModal === 'add' ? $('#addAccountName').val() : $('#editAccountName').val();
        applyCardPreview(targetModal, logoKey, 'custom:' + dataUrl, nameInputVal);
    };
    reader.readAsDataURL(file);
});

// Realtime Input Typing Preview (High Performance requestAnimationFrame /animate)
let rafAddTimer, rafEditTimer;

$(document).on('input', '#addAccountName', function () {
    const val = $(this).val();
    if (rafAddTimer) cancelAnimationFrame(rafAddTimer);
    rafAddTimer = requestAnimationFrame(() => {
        const logoKey = $('#add-bank-logo').val() || 'default';
        const templateKey = $('#add-card-theme').val() || 'default';
        applyCardPreview('add', logoKey, templateKey, val);
    });
});

$(document).on('input', '#editAccountName', function () {
    const val = $(this).val();
    if (rafEditTimer) cancelAnimationFrame(rafEditTimer);
    rafEditTimer = requestAnimationFrame(() => {
        const logoKey = $('#edit-bank-logo').val() || 'default';
        const templateKey = $('#edit-card-theme').val() || 'default';
        applyCardPreview('edit', logoKey, templateKey, val);
    });
});

// Modal Show Bindings
$('#modal-add-account').on('show.bs.modal', function () {
    $('#add-bank-logo').val('default');
    $('#add-card-theme').val('default');
    $('#add-existing-custom-logo').val('');
    $('#add-existing-custom-bg').val('');
    $('#custom-logo-file-add').val('');
    $('#custom-bg-file-add').val('');

    // Reset custom tiles UI
    $('#custom-logo-display-add').html(`
        <i class="fa-solid fa-cloud-arrow-up mr-1.5" style="font-size: 0.85rem; color: #21AC4D !important;"></i>
        <span class="font-weight-bold text-xs" style="font-size: 0.72rem; color: #1e293b !important;">Upload</span>
    `);
    $('#custom-bg-display-add').html(`
        <i class="fa-solid fa-file-image mb-0.5" style="font-size: 0.85rem; color: #21AC4D !important;"></i>
        <span class="font-weight-black" style="font-size: 0.6rem; color: #1e293b;">CUSTOM</span>
    `);

    $('.btn-logo-select[data-target-modal="add"]').removeClass('active').css({
        'box-shadow': '2px 2px 6px rgba(0,0,0,0.06)'
    });
    $('.btn-logo-select[data-target-modal="add"][data-logo="default"]').addClass('active').css({
        'box-shadow': 'inset 2px 2px 4px #b8b9be, inset -2px -2px 4px #ffffff'
    });

    $('.btn-template-card-tile[data-target-modal="add"]').removeClass('active').css({
        'border': '1px solid rgba(255,255,255,0.4) !important',
        'box-shadow': '0 2px 6px rgba(0,0,0,0.25)'
    });
    $('.btn-template-card-tile[data-target-modal="add"][data-template="default"]').addClass('active').css({
        'border': '2px solid #21AC4D !important',
        'box-shadow': '0 4px 14px rgba(33, 172, 77,0.45)'
    });

    applyCardPreview('add', 'default', 'default', $('#addAccountName').val());
});

$('#modal-edit-account').on('show.bs.modal', function (event) {
    const button = $(event.relatedTarget);
    const modal = $(this);
    const aId = button.data('a-id');
    const accountName = button.data('account-name');
    const rawTheme = button.data('card-theme') || 'default';

    // CRITICAL: Clear ALL file inputs first
    modal.find('#custom-logo-file-edit').val('');
    modal.find('#custom-bg-file-edit').val('');
    
    // Clear the actual file input elements (force clear)
    document.getElementById('custom-logo-file-edit').value = '';
    document.getElementById('custom-bg-file-edit').value = '';

    let logoKey = 'default';
    let templateKey = 'default';
    const firstUnderscore = rawTheme.indexOf('_');
    if (firstUnderscore !== -1) {
        logoKey = rawTheme.substring(0, firstUnderscore);
        templateKey = rawTheme.substring(firstUnderscore + 1);
    } else {
        logoKey = rawTheme;
        if (typeof BANK_LOGOS !== 'undefined' && BANK_LOGOS[logoKey] && BANK_LOGOS[logoKey].defaultTemplate) {
            templateKey = BANK_LOGOS[logoKey].defaultTemplate;
        }
    }

    modal.find('#a_id').val(aId);
    modal.find('#editAccountName').val(accountName);

    $('.btn-logo-select[data-target-modal="edit"]').removeClass('active').css({
        'box-shadow': '2px 2px 6px rgba(0,0,0,0.06)',
        'transform': 'none'
    });

    if (logoKey.startsWith('custom:')) {
        const customFileName = logoKey.slice(7);
        modal.find('#edit-bank-logo').val('custom');
        modal.find('#edit-existing-custom-logo').val(customFileName);
        const logoUrl = customFileName.startsWith('data:') ? customFileName : resolveAssetUrl('assets/img/upload/' + customFileName);
        $('#custom-logo-display-edit').html(`
            <img src="${logoUrl}" alt="Custom Logo" onerror="this.onerror=null; this.style.display='none';" style="max-height: 28px; max-width: 90%; object-fit: contain;">
        `);
        $('#btn-custom-logo-tile-edit').addClass('active').css({
            'box-shadow': 'inset 2px 2px 4px #b8b9be, inset -2px -2px 4px #ffffff',
            'transform': 'scale(0.97)'
        });
    } else {
        modal.find('#edit-bank-logo').val(logoKey);
        modal.find('#edit-existing-custom-logo').val('');
        $('#custom-logo-display-edit').html(`
            <i class="fa-solid fa-cloud-arrow-up mr-1.5" style="font-size: 0.85rem; color: #21AC4D !important;"></i>
            <span class="font-weight-bold text-xs" style="font-size: 0.72rem; color: #1e293b !important;">Upload</span>
        `);
        $(`.btn-logo-select[data-target-modal="edit"][data-logo="${logoKey}"]`).addClass('active').css({
            'box-shadow': 'inset 2px 2px 4px #b8b9be, inset -2px -2px 4px #ffffff',
            'transform': 'scale(0.97)'
        });
    }

    $('.btn-template-card-tile[data-target-modal="edit"]').removeClass('active').css({
        'border': '1px solid rgba(255,255,255,0.4) !important',
        'box-shadow': '0 2px 6px rgba(0,0,0,0.25)',
        'transform': 'none'
    });

    if (templateKey.startsWith('custom:')) {
        const customBgName = templateKey.slice(7);
        modal.find('#edit-card-theme').val('custom');
        modal.find('#edit-existing-custom-bg').val(customBgName);
        const bgUrl = customBgName.startsWith('data:') ? customBgName : resolveAssetUrl('assets/img/upload/' + customBgName);
        $('#custom-bg-display-edit').html(`
            <div style="width: 100%; height: 100%; background: url('${bgUrl}') center/cover no-repeat; border-radius: 6px;"></div>
        `);
        $('#btn-custom-bg-tile-edit').addClass('active').css({
            'border': '2px solid #21AC4D !important',
            'box-shadow': '0 4px 14px rgba(33, 172, 77,0.45)',
            'transform': 'scale(0.96)'
        });
    } else {
        modal.find('#edit-card-theme').val(templateKey);
        modal.find('#edit-existing-custom-bg').val('');
        $('#custom-bg-display-edit').html(`
            <i class="fa-solid fa-file-image mb-0.5" style="font-size: 0.85rem; color: #21AC4D !important;"></i>
            <span class="font-weight-black" style="font-size: 0.6rem; color: #1e293b;">CUSTOM</span>
        `);
        $(`.btn-template-card-tile[data-target-modal="edit"][data-template="${templateKey}"]`).addClass('active').css({
            'border': '2px solid #21AC4D !important',
            'box-shadow': '0 4px 14px rgba(33, 172, 77,0.45)',
            'transform': 'scale(0.96)'
        });
        $('#btn-custom-bg-tile-edit').removeClass('active');

        setTimeout(function() {
            const activeTile = $(`.btn-template-card-tile[data-target-modal="edit"][data-template="${templateKey}"]`)[0];
            if (activeTile && typeof activeTile.scrollIntoView === 'function') {
                activeTile.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'center' });
            }
        }, 150);
    }

    applyCardPreview('edit', logoKey, templateKey, accountName);
});

$(function () {
    function loadAccountTable() {
        if (!document.getElementById('dataTable')) return;
        if ($.fn.DataTable.isDataTable('#dataTable')) {
            $('#dataTable').DataTable().clear().destroy();
        }
        const root = (typeof window.WEB_ROOT !== 'undefined' && window.WEB_ROOT) ? window.WEB_ROOT : '/';
        const cleanRoot = root.endsWith('/') ? root : (root + '/');
        fetch(`${cleanRoot}account/process.php?action=fetch_account`)
            .then(response => response.json())
            .then(accounts => {
                const tbody = $('#dataTable tbody');
                tbody.empty();

                if (accounts.length > 0) {
                    accounts.forEach((account, index) => {
                        const name = $('<span>').text(account.account_name || '').html();
                        const themeKey = account.card_theme || 'default';
                        const theme = typeof getBankCardTheme === 'function' ? getBankCardTheme(themeKey) : null;
                        let bankBadgeHtml = '';

                        if (theme && theme.logoUrl) {
                            bankBadgeHtml = `
                                <div class="mr-3 rounded-lg d-flex align-items-center justify-content-center bank-badge-container" style="width: 44px; height: 32px; background: #ffffff; border: 1px solid rgba(0,0,0,0.08); border-radius: 8px; flex-shrink: 0; padding: 3px;">
                                    <img src="${theme.logoUrl}" alt="" onerror="this.onerror=null; this.parentElement.innerHTML='<i class=\\\'fa-solid fa-wallet\\\' style=\\\'font-size: 0.95rem; color: #21AC4D !important;\\\'></i>';" style="max-height: 22px; max-width: 38px; object-fit: contain;">
                                </div>
                            `;
                        } else if (theme && theme.logo && theme.logo.id === 'none') {
                            bankBadgeHtml = `
                                <div class="mr-3 rounded-lg d-flex align-items-center justify-content-center bank-badge-container" style="width: 44px; height: 32px; background: #d8dde6; border: 1px solid rgba(209,217,230,0.9); border-radius: 8px; flex-shrink: 0;">
                                    <i class="fa-solid fa-ban text-gray-400" style="font-size: 0.85rem;"></i>
                                </div>
                            `;
                        } else {
                            bankBadgeHtml = `
                                <div class="mr-3 rounded-lg d-flex align-items-center justify-content-center bank-badge-container" style="width: 44px; height: 32px; background: #e6e7ee; border: 1px solid rgba(209,217,230,0.9); border-radius: 8px; flex-shrink: 0;">
                                    <i class="fa-solid fa-wallet" style="font-size: 0.95rem; color: #21AC4D !important;"></i>
                                </div>
                            `;
                        }

                        // Determine theme color from bank logo/card template
                        let themeColor = '#21AC4D'; // default green
                        if (theme && theme.template && theme.template.bg && theme.template.bg.startsWith('#')) {
                            themeColor = theme.template.bg;
                        } else if (theme && theme.logo) {
                            if (theme.logo.id === 'bdo') themeColor = '#00026C';
                            else if (theme.logo.id === 'bpi') themeColor = '#991111';
                            else if (theme.logo.id === 'chinabank') themeColor = '#6D0000';
                            else if (theme.logo.id === 'metrobank') themeColor = '#0E20CA';
                            else if (theme.logo.id === 'pnb') themeColor = '#050D58';
                            else if (theme.logo.id === 'secbank') themeColor = '#11996C';
                            else if (theme.logo.id === 'unionbank') themeColor = '#9E5200';
                        }

                        tbody.append(`
							<tr data-theme-color="${themeColor}">
								<td class="align-middle cell-index">${index + 1}</td>
								<td class="align-middle cell-name">
                                    <div class="d-flex align-items-center account-item-wrapper" style="min-width: 0; width: 100%;">
                                        ${bankBadgeHtml}
                                        <div class="d-flex flex-column justify-content-center" style="min-width: 0; flex: 1 1 auto;">
                                            <span class="font-weight-bold text-dark text-truncate account-name-text" style="font-size: 0.95rem; line-height: 1.25;">${name}</span>
                                            <span class="text-xs d-md-none text-contrast-muted" style="font-size: 0.65rem; letter-spacing: 0.02em; margin-top: 2px;">Swipe left to reveal actions</span>
                                        </div>
                                    </div>
                                    <div class="swipe-accent-line" style="background-color: ${themeColor};"></div>
                                </td>
								<td class="align-middle cell-actions text-right">
									<div class="d-inline-flex align-items-center justify-content-end account-btn-group" style="gap: 8px;">
										<button class="btn btn-icon-only btn-sm btn-pill btn-primary shadow-soft neu-btn-press btn-action-item btn-action-edit" type="button" aria-label="Edit account"
											title="Edit account" data-toggle="modal" data-target="#modal-edit-account"
											data-a-id="${account.a_id}"
											data-account-name="${name}"
											data-card-theme="${themeKey}">
											<span aria-hidden="true" class="fas fa-edit"></span>
										</button>
										<button class="btn btn-icon-only btn-sm btn-pill btn-primary delete-account shadow-soft neu-btn-press btn-action-item btn-action-delete text-danger"
											data-id="${account.a_id}"
											type="button" aria-label="Delete account" title="Delete account">
											<span aria-hidden="true" class="fas fa-trash"></span>
										</button>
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
                    destroy: true,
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

    // DELETE ACCOUNT (Event Delegation)
    $(document).on('click', '.delete-account', function () {
        const a_id = $(this).data('id');

        const confirmPromise = (typeof showNeuConfirmDialog === 'function') 
            ? showNeuConfirmDialog({
                title: 'Delete Account',
                subtitle: 'Permanently remove account entity',
                text: 'Are you sure you want to delete this account? This action cannot be undone.',
                confirmButtonText: '<i class="fa-solid fa-trash mr-2"></i> Delete Account'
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
                const formData = new URLSearchParams();
                formData.append('a_id', a_id);
                
                const root = (typeof window.WEB_ROOT !== 'undefined' && window.WEB_ROOT) ? window.WEB_ROOT : '/';
                const cleanRoot = root.endsWith('/') ? root : (root + '/');
                fetch(`${cleanRoot}account/process.php?action=delete`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: formData
                })
                .then(res => res.json())
                .then(data => {
                    if (data.status) {
                        if (typeof showLottieSuccessAlert === 'function') {
                            showLottieSuccessAlert('Account Deleted', 'Account has been permanently removed.');
                        } else {
                            Swal.fire('Success', 'Account deleted successfully', 'success');
                        }
                        loadAccountTable();
                    } else {
                        if (typeof showLottieErrorAlert === 'function') {
                            showLottieErrorAlert('Delete Failed', data.message || 'Unable to delete account.');
                        } else {
                            Swal.fire('Error', data.message || 'Unable to delete account.', 'error');
                        }
                    }
                })
                .catch(err => {
                    console.error('Delete error:', err);
                    Swal.fire('Error', 'An error occurred while deleting the account.', 'error');
                });
            }
        });
    });

    // =========================================================
    // MOBILE SWIPE-TO-REVEAL ACTIONS (EDIT / DELETE)
    // Hardware-accelerated touch & pointer gesture handling
    // Adheres to /animate skill: cubic-bezier(0.32, 0.72, 0, 1)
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
        $('.card-account-table #dataTable tbody tr.is-swiped').each(function () {
            if (exceptRow && this === exceptRow) return;
            $(this).removeClass('is-swiped');
            this.style.borderColor = '';
            const front = $(this).find('td.cell-name')[0];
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
            if (actions) {
                actions.style.transition = 'opacity 220ms cubic-bezier(0.23, 1, 0.32, 1), transform 220ms cubic-bezier(0.32, 0.72, 0, 1)';
                actions.style.opacity = '0';
                actions.style.transform = 'translateX(20px)';
                actions.style.pointerEvents = 'none';
            }
        });
    }

    $(document).on('pointerdown', '.card-account-table #dataTable tbody tr td.cell-name', function (e) {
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

    $(document).on('pointermove', '.card-account-table #dataTable tbody tr td.cell-name', function (e) {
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

        const progress = Math.min(Math.max(-newX / SWIPE_REVEAL_WIDTH, 0), 1);
        const accentLine = swipeState.frontEl.querySelector('.swipe-accent-line');
        const themeColor = $(swipeState.rowEl).data('theme-color') || '#21AC4D';

        // Animate theme color accent line and container border proportional to swipe progress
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

    $(document).on('pointerup pointercancel', '.card-account-table #dataTable tbody tr td.cell-name', function (e) {
        if (!swipeState.frontEl || swipeState.frontEl !== this) return;

        const cell = swipeState.frontEl;
        const actions = swipeState.actionsEl;
        const row = swipeState.rowEl;
        const deltaX = e.clientX - swipeState.startX;
        const timeTaken = Math.max(Date.now() - swipeState.startTime, 1);
        const velocity = Math.abs(deltaX) / timeTaken;

        cell.style.transition = 'transform 260ms cubic-bezier(0.32, 0.72, 0, 1)';
        if (actions) {
            actions.style.transition = 'opacity 220ms cubic-bezier(0.23, 1, 0.32, 1), transform 220ms cubic-bezier(0.32, 0.72, 0, 1)';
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
        } else {
            // Simple tap without dragging
            if ($(row).hasClass('is-swiped')) {
                openIt = false;
            }
        }

        if (openIt) {
            cell.style.transform = `translateX(-${SWIPE_REVEAL_WIDTH}px)`;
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
    $(document).on('click', '.card-account-table #dataTable tbody tr td.cell-name', function (e) {
        if (window.innerWidth > 768) return;
        if (swipeState.isDragging) return;

        const cell = this;
        const row = $(cell).closest('tr')[0];
        const actions = $(row).find('td.cell-actions')[0];
        const accent = cell.querySelector('.swipe-accent-line');
        const themeColor = $(row).data('theme-color') || '#21AC4D';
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
        if (!$(e.target).closest('.card-account-table #dataTable tbody tr').length) {
            closeAllSwipedRows();
        }
    });

    // Close swipe on action button click
    $(document).on('click', '.card-account-table .btn-action-item', function () {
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
            cell.style.transition = 'transform 200ms cubic-bezier(0.32, 0.72, 0, 1)';
            cell.style.transform = 'translateX(0px)';
            if (actions) {
                actions.style.transition = 'opacity 200ms cubic-bezier(0.23, 1, 0.32, 1), transform 200ms cubic-bezier(0.32, 0.72, 0, 1)';
                actions.style.opacity = '0';
                actions.style.transform = 'translateX(20px)';
                actions.style.pointerEvents = 'none';
            }
        }
    });

    loadAccountTable();
});