<!-- User Profile Modal (Abacoos Unified Compact Design) -->
<?php
$modalUser = $user_data ?? [];
$modalFirstName = $modalUser['first_name'] ?? ($_SESSION['first_name'] ?? '');
$modalLastName = $modalUser['last_name'] ?? ($_SESSION['last_name'] ?? '');
$modalEmail = $modalUser['email'] ?? ($_SESSION['email'] ?? '');
$modalAvatar = $modalUser['profile_avatar'] ?? ($_SESSION['profile_avatar'] ?? '');
$modalFullName = trim($modalFirstName . ' ' . $modalLastName) ?: 'User';
$modalInitials = strtoupper(substr($modalFirstName ?: 'U', 0, 1) . substr($modalLastName ?: '', 0, 1));
?>
<div class="modal fade" id="modal-user-profile" tabindex="-1" role="dialog" aria-labelledby="modal-user-profile-title" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document" style="max-width: 340px; margin: 1.25rem auto;">
        <div class="modal-content border-0 position-relative overflow-hidden profile-modal-card">
            <div class="modal-body p-3.5 position-relative">

                <!-- VIEW 1: Main Profile Card -->
                <div id="profile-main-view">
                    <!-- Header: Identity & Close -->
                    <div class="d-flex align-items-center justify-content-between mb-3 position-relative" style="gap: 10px;">
                        <div class="d-flex align-items-center" style="min-width: 0; gap: 12px;">
                            <div class="position-relative flex-shrink-0">
                                <button type="button" id="btn-edit-profile-avatar" class="profile-avatar-circle position-relative d-flex align-items-center justify-content-center text-white font-weight-black border-0 p-0" title="Profile photo options" aria-label="Profile photo options" aria-haspopup="true" aria-expanded="false">
                                    <?php if (!empty($modalAvatar)): ?>
                                        <img id="modal-profile-avatar-img" src="<?= WEB_ROOT . htmlspecialchars($modalAvatar); ?>" alt="<?= htmlspecialchars($modalFullName); ?>" class="profile-avatar-img">
                                        <span id="modal-profile-avatar-text" class="d-none"><?= $modalInitials; ?></span>
                                    <?php else: ?>
                                        <span id="modal-profile-avatar-text"><?= $modalInitials; ?></span>
                                    <?php endif; ?>
                                    <span class="profile-avatar-edit-overlay" aria-hidden="true">
                                        <i class="fa-solid fa-camera"></i>
                                    </span>
                                    <span class="profile-online-badge" title="Online"></span>
                                </button>

                                <!-- Avatar Options Popover (View / Edit / Remove) -->
                                <div id="profile-avatar-menu" class="profile-avatar-menu" style="display: none;" role="menu">
                                    <button type="button" id="btn-menu-view-avatar" class="profile-avatar-menu-item <?= empty($modalAvatar) ? 'd-none' : ''; ?>" role="menuitem">
                                        <i class="fa-regular fa-eye"></i>
                                        <span>View Profile Picture</span>
                                    </button>
                                    <button type="button" id="btn-menu-edit-avatar" class="profile-avatar-menu-item" role="menuitem">
                                        <i class="fa-regular fa-pen-to-square"></i>
                                        <span>Edit Profile Picture</span>
                                    </button>
                                    <button type="button" id="btn-menu-remove-avatar" class="profile-avatar-menu-item is-danger <?= empty($modalAvatar) ? 'd-none' : ''; ?>" role="menuitem">
                                        <i class="fa-regular fa-trash-can"></i>
                                        <span>Remove Picture</span>
                                    </button>
                                </div>
                            </div>

                            <input type="file" id="profile-avatar-file-input" class="d-none" accept="image/png,image/jpeg,image/webp,image/gif">

                            <div style="min-width: 0;">
                                <h3 id="modal-user-profile-title" class="mb-0 font-weight-black profile-user-name text-truncate">
                                    <span id="modal-profile-header-name"><?= htmlspecialchars($modalFullName); ?></span>
                                </h3>
                                <span id="modal-profile-header-email" class="profile-user-email text-truncate d-block"><?= htmlspecialchars($modalEmail); ?></span>
                            </div>
                        </div>

                        <button type="button" class="profile-modal-close flex-shrink-0" data-dismiss="modal" aria-label="Close">
                            <i class="fa-solid fa-xmark"></i>
                        </button>
                    </div>

                    <div id="profile-avatar-feedback" class="text-xs mb-2 font-weight-bold" style="display: none;"></div>

                    <!-- Compact Account Status Strip -->
                    <div class="profile-status-strip mb-3">
                        <span class="profile-status-label">Account Status</span>
                        <span class="profile-status-value">
                            <span class="profile-status-dot"></span>
                            Verified &amp; Active
                        </span>
                    </div>

                    <!-- Footer Pill Actions -->
                    <div class="profile-modal-actions d-flex align-items-center" style="gap: 10px;">
                        <a href="<?= WEB_ROOT; ?>profile" class="btn-profile-fullsettings flex-fill">
                            <i class="fa-solid fa-sliders mr-1.5"></i>
                            <span>Full Settings</span>
                        </a>

                        <button type="button" class="btn-profile-signout flex-fill" data-dismiss="modal" data-toggle="modal" data-target="#modal-logout-confirm">
                            <i class="fa-solid fa-arrow-right-from-bracket mr-1.5"></i>
                            <span>Sign Out</span>
                        </button>
                    </div>
                </div>

                <!-- VIEW 2: View Profile Picture -->
                <div id="profile-view-photo" style="display: none;">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="profile-subview-title">Profile Picture</span>
                        <button type="button" id="btn-close-view-photo" class="profile-modal-close" aria-label="Back">
                            <i class="fa-solid fa-xmark"></i>
                        </button>
                    </div>
                    <div class="d-flex justify-content-center mb-3">
                        <div class="profile-photo-preview-frame">
                            <?php if (!empty($modalAvatar)): ?>
                                <img id="profile-photo-large-img" src="<?= WEB_ROOT . htmlspecialchars($modalAvatar); ?>" alt="<?= htmlspecialchars($modalFullName); ?>" class="w-100 h-100" style="object-fit: cover;">
                            <?php else: ?>
                                <img id="profile-photo-large-img" src="data:image/gif;base64,R0lGODlhAQABAAAAACwAAAAAAQABAAA=" alt="<?= htmlspecialchars($modalFullName); ?>" class="w-100 h-100 d-none" style="object-fit: cover;">
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="d-flex align-items-center" style="gap: 10px;">
                        <button type="button" id="btn-back-from-view" class="btn-profile-fullsettings flex-fill">
                            Back
                        </button>
                        <button type="button" id="btn-edit-from-view" class="btn-profile-primary flex-fill">
                            <i class="fa-regular fa-pen-to-square mr-1.5"></i> Edit Picture
                        </button>
                    </div>
                </div>

                <!-- VIEW 3: Adjust / Zoom / Crop Profile Picture -->
                <div id="profile-crop-view" style="display: none;">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="profile-subview-title">Adjust Profile Picture</span>
                        <button type="button" id="btn-cancel-crop-top" class="profile-modal-close" aria-label="Cancel">
                            <i class="fa-solid fa-xmark"></i>
                        </button>
                    </div>
                    <p class="profile-crop-hint mb-2.5">Drag to reposition and use the slider to zoom.</p>

                    <div class="d-flex justify-content-center mb-3">
                        <div id="profile-crop-viewport" class="profile-crop-viewport">
                            <canvas id="profile-crop-canvas" width="200" height="200"></canvas>
                            <div class="profile-crop-ring" aria-hidden="true"></div>
                        </div>
                    </div>

                    <div class="profile-zoom-bar d-flex align-items-center mb-3" style="gap: 10px;">
                        <button type="button" id="btn-zoom-out" class="profile-zoom-step" aria-label="Zoom out">
                            <i class="fa-solid fa-minus"></i>
                        </button>
                        <input type="range" id="profile-crop-zoom" class="profile-zoom-slider flex-fill" min="1" max="3" step="0.02" value="1" aria-label="Zoom">
                        <button type="button" id="btn-zoom-in" class="profile-zoom-step" aria-label="Zoom in">
                            <i class="fa-solid fa-plus"></i>
                        </button>
                    </div>

                    <div id="profile-crop-feedback" class="text-xs mb-2 font-weight-bold" style="display: none;"></div>

                    <div class="d-flex align-items-center" style="gap: 10px;">
                        <button type="button" id="btn-cancel-crop" class="btn-profile-fullsettings flex-fill">
                            Cancel
                        </button>
                        <button type="button" id="btn-save-crop" class="btn-profile-primary flex-fill">
                            <span class="btn-text"><i class="fa-solid fa-check mr-1.5"></i> Save Photo</span>
                            <span class="btn-spinner d-none"><i class="fas fa-spinner fa-spin mr-1"></i> Saving...</span>
                        </button>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<script>
(function () {
    var mainView = document.getElementById('profile-main-view');
    var viewPhoto = document.getElementById('profile-view-photo');
    var cropView = document.getElementById('profile-crop-view');

    var avatarBtn = document.getElementById('btn-edit-profile-avatar');
    var avatarMenu = document.getElementById('profile-avatar-menu');
    var menuViewBtn = document.getElementById('btn-menu-view-avatar');
    var menuEditBtn = document.getElementById('btn-menu-edit-avatar');
    var menuRemoveBtn = document.getElementById('btn-menu-remove-avatar');
    var fileInput = document.getElementById('profile-avatar-file-input');
    var feedback = document.getElementById('profile-avatar-feedback');

    var avatarText = document.getElementById('modal-profile-avatar-text');
    var headerImg = document.getElementById('header-profile-avatar-img');
    var largeImg = document.getElementById('profile-photo-large-img');

    var backViewBtn = document.getElementById('btn-back-from-view');
    var closeViewBtn = document.getElementById('btn-close-view-photo');
    var editFromViewBtn = document.getElementById('btn-edit-from-view');

    var cropViewport = document.getElementById('profile-crop-viewport');
    var cropCanvas = document.getElementById('profile-crop-canvas');
    var zoomSlider = document.getElementById('profile-crop-zoom');
    var zoomOutBtn = document.getElementById('btn-zoom-out');
    var zoomInBtn = document.getElementById('btn-zoom-in');
    var cancelCropBtn = document.getElementById('btn-cancel-crop');
    var cancelCropTopBtn = document.getElementById('btn-cancel-crop-top');
    var saveCropBtn = document.getElementById('btn-save-crop');
    var cropFeedback = document.getElementById('profile-crop-feedback');

    if (!avatarBtn || !fileInput || !cropCanvas) return;

    var ctx = cropCanvas.getContext('2d');
    var cropState = {
        img: null,
        baseScale: 1,
        zoom: 1,
        offsetX: 0,
        offsetY: 0,
        dragging: false,
        startX: 0,
        startY: 0
    };

    var AVATAR_SYNC_KEY = 'abacoos_avatar_sync_<?= (int)($_SESSION['user_id'] ?? 0); ?>';
    var SERVER_AVATAR = <?= json_encode($modalAvatar); ?>;

    function getRoot() {
        return typeof window.WEB_ROOT !== 'undefined' ? window.WEB_ROOT : '';
    }

    function saveAvatarSync(avatarRelPath) {
        try {
            sessionStorage.setItem(AVATAR_SYNC_KEY, JSON.stringify({
                path: avatarRelPath || '',
                ts: Date.now()
            }));
        } catch (e) {}
    }

    function syncFromSessionOnLoad() {
        try {
            var raw = sessionStorage.getItem(AVATAR_SYNC_KEY);
            if (!raw) return;
            var parsed = JSON.parse(raw);
            if (!parsed || typeof parsed.path !== 'string') return;
            // Expire after 5 minutes or clear once server HTML already matches
            if (Date.now() - (parsed.ts || 0) > 300000 || parsed.path === SERVER_AVATAR) {
                sessionStorage.removeItem(AVATAR_SYNC_KEY);
                return;
            }
            applyAvatarUI(parsed.path, true);
        } catch (e) {}
    }

    function showMainView() {
        if (mainView) mainView.style.display = 'block';
        if (viewPhoto) viewPhoto.style.display = 'none';
        if (cropView) cropView.style.display = 'none';
        hideMenu();
    }

    function showViewPhoto() {
        hideMenu();
        if (mainView) mainView.style.display = 'none';
        if (cropView) cropView.style.display = 'none';
        if (viewPhoto) viewPhoto.style.display = 'block';
    }

    function showCropView() {
        hideMenu();
        if (mainView) mainView.style.display = 'none';
        if (viewPhoto) viewPhoto.style.display = 'none';
        if (cropView) cropView.style.display = 'block';
    }

    function hideMenu() {
        if (avatarMenu) avatarMenu.style.display = 'none';
        avatarBtn.setAttribute('aria-expanded', 'false');
    }

    function toggleMenu() {
        if (!avatarMenu) return;
        var open = avatarMenu.style.display === 'block';
        avatarMenu.style.display = open ? 'none' : 'block';
        avatarBtn.setAttribute('aria-expanded', open ? 'false' : 'true');
    }

    function showFeedback(el, msg, isError) {
        if (!el) return;
        el.textContent = msg;
        el.className = 'text-xs mb-2 font-weight-bold ' + (isError ? 'text-danger' : 'text-success');
        el.style.display = 'block';
        setTimeout(function () {
            el.style.display = 'none';
        }, 2800);
    }

    function clampOffsets() {
        if (!cropState.img) return;
        var size = cropCanvas.width;
        var scale = cropState.baseScale * cropState.zoom;
        var drawW = cropState.img.width * scale;
        var drawH = cropState.img.height * scale;
        var maxX = Math.max(0, (drawW - size) / 2);
        var maxY = Math.max(0, (drawH - size) / 2);
        cropState.offsetX = Math.min(maxX, Math.max(-maxX, cropState.offsetX));
        cropState.offsetY = Math.min(maxY, Math.max(-maxY, cropState.offsetY));
    }

    function renderCropCanvas() {
        if (!cropState.img || !ctx) return;
        var size = cropCanvas.width;
        ctx.clearRect(0, 0, size, size);
        clampOffsets();
        var scale = cropState.baseScale * cropState.zoom;
        var drawW = cropState.img.width * scale;
        var drawH = cropState.img.height * scale;
        var dx = (size - drawW) / 2 + cropState.offsetX;
        var dy = (size - drawH) / 2 + cropState.offsetY;
        ctx.imageSmoothingEnabled = true;
        ctx.imageSmoothingQuality = 'high';
        ctx.drawImage(cropState.img, dx, dy, drawW, drawH);
    }

    var rafPending = false;
    function scheduleRender() {
        if (rafPending) return;
        rafPending = true;
        requestAnimationFrame(function () {
            rafPending = false;
            renderCropCanvas();
        });
    }

    function exportCroppedBlob(callback) {
        if (!cropState.img) return;
        var outSize = 320;
        var ratio = outSize / cropCanvas.width;
        var outCanvas = document.createElement('canvas');
        outCanvas.width = outSize;
        outCanvas.height = outSize;
        var outCtx = outCanvas.getContext('2d');
        var scale = cropState.baseScale * cropState.zoom * ratio;
        var drawW = cropState.img.width * scale;
        var drawH = cropState.img.height * scale;
        var dx = (outSize - drawW) / 2 + cropState.offsetX * ratio;
        var dy = (outSize - drawH) / 2 + cropState.offsetY * ratio;
        outCtx.imageSmoothingEnabled = true;
        outCtx.imageSmoothingQuality = 'high';
        outCtx.drawImage(cropState.img, dx, dy, drawW, drawH);
        outCanvas.toBlob(function (blob) {
            if (blob) {
                callback(blob, 'avatar.webp');
            } else {
                outCanvas.toBlob(function (jpgBlob) {
                    callback(jpgBlob, 'avatar.jpg');
                }, 'image/jpeg', 0.9);
            }
        }, 'image/webp', 0.9);
    }

    function applyAvatarUI(avatarRelPath, skipSyncSave) {
        if (!skipSyncSave) {
            saveAvatarSync(avatarRelPath);
        }
        var root = getRoot();
        var currentImg = document.getElementById('modal-profile-avatar-img');
        if (avatarRelPath) {
            var fullSrc = root + avatarRelPath + '?t=' + Date.now();
            if (!currentImg) {
                currentImg = document.createElement('img');
                currentImg.id = 'modal-profile-avatar-img';
                currentImg.className = 'profile-avatar-img';
                currentImg.alt = 'Profile Logo';
                avatarBtn.insertBefore(currentImg, avatarBtn.firstChild);
            }
            currentImg.src = fullSrc;
            currentImg.classList.remove('d-none');
            if (largeImg) {
                largeImg.src = fullSrc;
                largeImg.classList.remove('d-none');
            }
            if (avatarText) avatarText.classList.add('d-none');
            if (menuViewBtn) menuViewBtn.classList.remove('d-none');
            if (menuRemoveBtn) menuRemoveBtn.classList.remove('d-none');
            if (headerImg) {
                headerImg.src = fullSrc;
                headerImg.classList.remove('opt3-header-svg');
                headerImg.classList.add('header-user-photo', 'w-100', 'h-100');
                headerImg.removeAttribute('width');
                headerImg.removeAttribute('height');
            }
            var pageAvatarBox = document.getElementById('page-profile-avatar-box');
            var pageAvatarText = document.getElementById('page-profile-avatar-text');
            if (pageAvatarBox) {
                var pageImg = document.getElementById('page-profile-avatar-img');
                if (!pageImg) {
                    pageImg = document.createElement('img');
                    pageImg.id = 'page-profile-avatar-img';
                    pageImg.className = 'w-100 h-100';
                    pageImg.style.objectFit = 'cover';
                    pageImg.style.borderRadius = '50%';
                    pageImg.alt = 'Profile Logo';
                    pageAvatarBox.insertBefore(pageImg, pageAvatarBox.firstChild);
                }
                pageImg.src = fullSrc;
                if (pageAvatarText) pageAvatarText.classList.add('d-none');
            }
            var mobileAvatarBox = document.getElementById('mobile-drawer-avatar-box');
            var mobileAvatarText = document.getElementById('mobile-drawer-avatar-text');
            if (mobileAvatarBox) {
                var mobileImg = document.getElementById('mobile-drawer-avatar-img');
                if (!mobileImg) {
                    mobileImg = document.createElement('img');
                    mobileImg.id = 'mobile-drawer-avatar-img';
                    mobileImg.className = 'w-100 h-100';
                    mobileImg.style.objectFit = 'cover';
                    mobileImg.alt = 'Profile';
                    mobileAvatarBox.insertBefore(mobileImg, mobileAvatarBox.firstChild);
                }
                mobileImg.src = fullSrc;
                if (mobileAvatarText) mobileAvatarText.classList.add('d-none');
            }
        } else {
            if (currentImg) currentImg.remove();
            if (largeImg) largeImg.classList.add('d-none');
            if (avatarText) avatarText.classList.remove('d-none');
            if (menuViewBtn) menuViewBtn.classList.add('d-none');
            if (menuRemoveBtn) menuRemoveBtn.classList.add('d-none');
            if (headerImg) {
                headerImg.src = root + 'assets/svg/user-circle-svgrepo-com.svg';
                headerImg.classList.remove('header-user-photo', 'w-100', 'h-100');
                headerImg.classList.add('opt3-header-svg');
                headerImg.setAttribute('width', '20');
                headerImg.setAttribute('height', '20');
            }
            var pageImgEl = document.getElementById('page-profile-avatar-img');
            var pageTextEl = document.getElementById('page-profile-avatar-text');
            if (pageImgEl) pageImgEl.remove();
            if (pageTextEl) pageTextEl.classList.remove('d-none');
            var mobileImgEl = document.getElementById('mobile-drawer-avatar-img');
            var mobileTextEl = document.getElementById('mobile-drawer-avatar-text');
            if (mobileImgEl) mobileImgEl.remove();
            if (mobileTextEl) mobileTextEl.classList.remove('d-none');
        }
    }

    // Toggle menu on avatar click
    avatarBtn.addEventListener('click', function (e) {
        e.stopPropagation();
        toggleMenu();
    });

    document.addEventListener('click', function (e) {
        if (avatarMenu && avatarMenu.style.display === 'block') {
            if (!avatarMenu.contains(e.target) && !avatarBtn.contains(e.target)) {
                hideMenu();
            }
        }
    });

    if (menuViewBtn) {
        menuViewBtn.addEventListener('click', function () {
            var currentImg = document.getElementById('modal-profile-avatar-img');
            if (currentImg && largeImg) {
                largeImg.src = currentImg.src;
                largeImg.classList.remove('d-none');
            }
            showViewPhoto();
        });
    }

    if (backViewBtn) backViewBtn.addEventListener('click', showMainView);
    if (closeViewBtn) closeViewBtn.addEventListener('click', showMainView);
    if (editFromViewBtn) {
        editFromViewBtn.addEventListener('click', function () {
            fileInput.click();
        });
    }

    if (menuEditBtn) {
        menuEditBtn.addEventListener('click', function () {
            hideMenu();
            fileInput.click();
        });
    }

    if (menuRemoveBtn) {
        menuRemoveBtn.addEventListener('click', function () {
            hideMenu();
            var formData = new FormData();
            formData.append('remove', '1');
            fetch(getRoot() + 'include/profile-process.php?action=update_avatar', {
                method: 'POST',
                body: formData
            })
                .then(function (r) { return r.json(); })
                .then(function (data) {
                    if (data && data.status) {
                        applyAvatarUI('');
                        if (typeof showLottieSuccessAlert === 'function') {
                            showLottieSuccessAlert('Photo Removed', data.message || 'Profile picture reset to initials.');
                        } else {
                            showFeedback(feedback, data.message || 'Profile picture removed.', false);
                        }
                    } else {
                        showFeedback(feedback, (data && data.message) || 'Failed to remove picture.', true);
                    }
                })
                .catch(function () {
                    showFeedback(feedback, 'Network error.', true);
                });
        });
    }

    // File chosen -> open adjustment/cropper (do NOT auto-upload)
    fileInput.addEventListener('change', function () {
        if (!fileInput.files || !fileInput.files[0]) return;
        var file = fileInput.files[0];
        fileInput.value = '';

        var reader = new FileReader();
        reader.onload = function (ev) {
            var img = new Image();
            img.onload = function () {
                var size = cropCanvas.width;
                cropState.img = img;
                cropState.baseScale = Math.max(size / img.width, size / img.height);
                cropState.zoom = 1;
                cropState.offsetX = 0;
                cropState.offsetY = 0;
                if (zoomSlider) zoomSlider.value = '1';
                showCropView();
                renderCropCanvas();
            };
            img.src = ev.target.result;
        };
        reader.readAsDataURL(file);
    });

    // Drag to pan inside crop viewport
    if (cropViewport) {
        cropViewport.addEventListener('pointerdown', function (e) {
            cropState.dragging = true;
            cropState.startX = e.clientX - cropState.offsetX;
            cropState.startY = e.clientY - cropState.offsetY;
            cropViewport.setPointerCapture(e.pointerId);
        });
        cropViewport.addEventListener('pointermove', function (e) {
            if (!cropState.dragging) return;
            cropState.offsetX = e.clientX - cropState.startX;
            cropState.offsetY = e.clientY - cropState.startY;
            scheduleRender();
        });
        cropViewport.addEventListener('pointerup', function () {
            cropState.dragging = false;
        });
        cropViewport.addEventListener('pointercancel', function () {
            cropState.dragging = false;
        });
        cropViewport.addEventListener('wheel', function (e) {
            e.preventDefault();
            var step = e.deltaY < 0 ? 0.1 : -0.1;
            var next = Math.min(3, Math.max(1, cropState.zoom + step));
            cropState.zoom = next;
            if (zoomSlider) zoomSlider.value = next.toFixed(2);
            scheduleRender();
        }, { passive: false });
    }

    if (zoomSlider) {
        zoomSlider.addEventListener('input', function () {
            cropState.zoom = parseFloat(zoomSlider.value) || 1;
            scheduleRender();
        });
    }
    if (zoomOutBtn && zoomSlider) {
        zoomOutBtn.addEventListener('click', function () {
            var v = Math.max(1, (parseFloat(zoomSlider.value) || 1) - 0.15);
            zoomSlider.value = v.toFixed(2);
            cropState.zoom = v;
            scheduleRender();
        });
    }
    if (zoomInBtn && zoomSlider) {
        zoomInBtn.addEventListener('click', function () {
            var v = Math.min(3, (parseFloat(zoomSlider.value) || 1) + 0.15);
            zoomSlider.value = v.toFixed(2);
            cropState.zoom = v;
            scheduleRender();
        });
    }

    if (cancelCropBtn) cancelCropBtn.addEventListener('click', showMainView);
    if (cancelCropTopBtn) cancelCropTopBtn.addEventListener('click', showMainView);

    if (saveCropBtn) {
        saveCropBtn.addEventListener('click', function () {
            var btnText = saveCropBtn.querySelector('.btn-text');
            var btnSpin = saveCropBtn.querySelector('.btn-spinner');
            saveCropBtn.disabled = true;
            if (btnText) btnText.classList.add('d-none');
            if (btnSpin) btnSpin.classList.remove('d-none');

            exportCroppedBlob(function (blob, fileName) {
                if (!blob) {
                    saveCropBtn.disabled = false;
                    if (btnText) btnText.classList.remove('d-none');
                    if (btnSpin) btnSpin.classList.add('d-none');
                    return;
                }
                var formData = new FormData();
                formData.append('avatar', blob, fileName || 'avatar.webp');

                fetch(getRoot() + 'include/profile-process.php?action=update_avatar', {
                    method: 'POST',
                    body: formData
                })
                    .then(function (r) { return r.json(); })
                    .then(function (data) {
                        saveCropBtn.disabled = false;
                        if (btnText) btnText.classList.remove('d-none');
                        if (btnSpin) btnSpin.classList.add('d-none');

                        if (data && data.status) {
                            applyAvatarUI(data.avatar);
                            showMainView();
                            if (typeof showLottieSuccessAlert === 'function') {
                                showLottieSuccessAlert('Profile Logo Updated!', data.message || 'Your profile picture has been saved.');
                            } else {
                                showFeedback(feedback, data.message || 'Profile picture updated!', false);
                            }
                        } else {
                            showFeedback(cropFeedback, (data && data.message) || 'Upload failed.', true);
                        }
                    })
                    .catch(function () {
                        saveCropBtn.disabled = false;
                        if (btnText) btnText.classList.remove('d-none');
                        if (btnSpin) btnSpin.classList.add('d-none');
                        showFeedback(cropFeedback, 'Network error while saving.', true);
                    });
            });
        });
    }

    // Sync immediately on prefetched/cached page navigations
    syncFromSessionOnLoad();

    // Reset modal to main view whenever closed
    if (typeof jQuery !== 'undefined') {
        jQuery('#modal-user-profile').on('hidden.bs.modal', showMainView);
    }
})();
</script>

<style>
/* ========================================================
   User Profile Modal — Compact Abacoos System Theme
   Light: #e6e7ee Neumorphic | Dark: #131417 Obsidian
   ======================================================== */
#modal-user-profile .modal-dialog {
    transition: transform 0.22s cubic-bezier(0.23, 1, 0.32, 1) !important;
}
#modal-user-profile.fade .modal-dialog {
    transform: scale(0.96) translateY(8px);
}
#modal-user-profile.show .modal-dialog {
    transform: scale(1) translateY(0);
}

.profile-modal-card {
    background: #e6e7ee;
    border-radius: 20px !important;
    border: 1px solid rgba(255, 255, 255, 0.65) !important;
    box-shadow: 10px 10px 24px rgba(0, 0, 0, 0.2), -6px -6px 16px rgba(255, 255, 255, 0.35) !important;
}

.profile-avatar-circle {
    width: 44px;
    height: 44px;
    border-radius: 50%;
    background: linear-gradient(135deg, #22c55e 0%, #15803d 100%);
    font-size: 1rem;
    font-family: 'Outfit', sans-serif;
    letter-spacing: -0.02em;
    cursor: pointer;
    outline: none !important;
    box-shadow: 3px 3px 8px #b8b9be, -3px -3px 8px #ffffff;
    transition: transform 0.16s ease;
}
.profile-avatar-circle:hover {
    transform: scale(1.04);
}
.profile-avatar-img {
    width: 100%;
    height: 100%;
    border-radius: 50%;
    object-fit: cover;
    display: block;
}
.profile-avatar-edit-overlay {
    position: absolute;
    inset: 0;
    border-radius: 50%;
    background: rgba(15, 23, 42, 0.52);
    color: #ffffff;
    font-size: 0.78rem;
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: opacity 0.16s ease;
}
.profile-avatar-circle:hover .profile-avatar-edit-overlay,
.profile-avatar-circle:focus-visible .profile-avatar-edit-overlay {
    opacity: 1;
}
.profile-online-badge {
    position: absolute;
    width: 10px;
    height: 10px;
    background: #22c55e;
    border: 2px solid #e6e7ee;
    border-radius: 50%;
    bottom: 0;
    right: 0;
}

/* Avatar Options Popover */
.profile-avatar-menu {
    position: absolute;
    top: 52px;
    left: 0;
    min-width: 190px;
    background: #e6e7ee;
    border: 1px solid rgba(255, 255, 255, 0.7);
    border-radius: 14px;
    padding: 6px;
    box-shadow: 6px 6px 16px rgba(0, 0, 0, 0.18), -4px -4px 10px rgba(255, 255, 255, 0.6);
    z-index: 20;
}
.profile-avatar-menu-item {
    width: 100%;
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 8px 10px;
    border: none;
    background: transparent;
    border-radius: 10px;
    font-family: 'Outfit', sans-serif;
    font-size: 0.78rem;
    font-weight: 600;
    color: #1e293b;
    text-align: left;
    cursor: pointer;
    outline: none !important;
    transition: background 0.14s ease, color 0.14s ease;
}
.profile-avatar-menu-item:hover {
    background: rgba(33, 172, 77, 0.12);
    color: #16a34a;
}
.profile-avatar-menu-item.is-danger {
    color: #dc2626;
}
.profile-avatar-menu-item.is-danger:hover {
    background: rgba(239, 68, 68, 0.1);
    color: #b91c1c;
}

.profile-user-name {
    font-family: 'Outfit', -apple-system, BlinkMacSystemFont, sans-serif;
    font-size: 1.08rem;
    font-weight: 800;
    letter-spacing: -0.02em;
    color: #0f172a;
    line-height: 1.2;
}
.profile-user-email {
    font-size: 0.76rem;
    color: #64748b;
    max-width: 195px;
    line-height: 1.35;
}

.profile-modal-close {
    width: 30px;
    height: 30px;
    border-radius: 50%;
    border: 1px solid rgba(255, 255, 255, 0.6);
    background: #e6e7ee;
    color: #64748b;
    box-shadow: 3px 3px 6px #b8b9be, -3px -3px 6px #ffffff;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 0.82rem;
    cursor: pointer;
    transition: all 0.16s ease;
    outline: none !important;
}
.profile-modal-close:hover {
    color: #0f172a;
}
.profile-modal-close:active {
    box-shadow: inset 2px 2px 5px #b8b9be, inset -2px -2px 5px #ffffff;
}

/* Subviews (View Photo & Adjust/Crop) */
.profile-subview-title {
    font-family: 'Outfit', sans-serif;
    font-size: 0.95rem;
    font-weight: 700;
    color: #0f172a;
}
.profile-photo-preview-frame {
    width: 180px;
    height: 180px;
    border-radius: 50%;
    overflow: hidden;
    border: 3px solid rgba(255, 255, 255, 0.75);
    box-shadow: 5px 5px 12px #b8b9be, -5px -5px 12px #ffffff;
}
.profile-crop-hint {
    font-size: 0.74rem;
    color: #64748b;
}
.profile-crop-viewport {
    position: relative;
    width: 200px;
    height: 200px;
    border-radius: 50%;
    overflow: hidden;
    background: #d9dbe4;
    cursor: grab;
    touch-action: none;
    user-select: none;
    box-shadow: inset 3px 3px 7px #b8b9be, inset -3px -3px 7px #ffffff;
}
.profile-crop-viewport:active {
    cursor: grabbing;
}
.profile-crop-viewport canvas {
    display: block;
    width: 200px;
    height: 200px;
}
.profile-crop-ring {
    position: absolute;
    inset: 0;
    border-radius: 50%;
    border: 2px solid rgba(33, 172, 77, 0.65);
    pointer-events: none;
}
.profile-zoom-step {
    width: 28px;
    height: 28px;
    border-radius: 50%;
    border: 1px solid rgba(255, 255, 255, 0.6);
    background: #e6e7ee;
    color: #475569;
    font-size: 0.72rem;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    box-shadow: 2px 2px 5px #b8b9be, -2px -2px 5px #ffffff;
    cursor: pointer;
    outline: none !important;
}
.profile-zoom-slider {
    accent-color: #21AC4D;
    cursor: pointer;
}

/* Compact Status Strip */
.profile-status-strip {
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: #e6e7ee;
    border: 1px solid rgba(163, 177, 198, 0.35);
    border-radius: 12px;
    padding: 9px 12px;
    box-shadow: inset 2.5px 2.5px 5px #b8b9be, inset -2.5px -2.5px 5px #ffffff;
}
.profile-status-label {
    font-size: 0.75rem;
    font-weight: 600;
    color: #64748b;
}
.profile-status-value {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-family: 'Outfit', sans-serif;
    font-size: 0.78rem;
    font-weight: 700;
    color: #16a34a;
}
.profile-status-dot {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: #21AC4D;
}

/* Pill Footer Actions */
.btn-profile-fullsettings,
.btn-profile-signout,
.btn-profile-primary {
    height: 38px;
    padding: 0 14px;
    border-radius: 999px;
    font-size: 0.8rem;
    font-weight: 700;
    font-family: 'Outfit', sans-serif;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    text-decoration: none !important;
    cursor: pointer;
    outline: none !important;
    transition: all 0.16s cubic-bezier(0.23, 1, 0.32, 1);
    white-space: nowrap;
}

.btn-profile-fullsettings {
    background: #e6e7ee;
    border: 1px solid rgba(255, 255, 255, 0.65);
    color: #1e293b;
    box-shadow: 4px 4px 8px #b8b9be, -4px -4px 8px #ffffff;
}
.btn-profile-fullsettings:hover {
    color: #21AC4D;
    transform: translateY(-1px);
}
.btn-profile-fullsettings:active {
    transform: translateY(0);
    box-shadow: inset 3px 3px 6px #b8b9be, inset -3px -3px 6px #ffffff;
}

.btn-profile-signout {
    background: #e6e7ee;
    border: 1px solid rgba(255, 255, 255, 0.65);
    color: #dc2626;
    box-shadow: 4px 4px 8px #b8b9be, -4px -4px 8px #ffffff;
}
.btn-profile-signout:hover {
    color: #b91c1c;
    transform: translateY(-1px);
}
.btn-profile-signout:active {
    transform: translateY(0);
    box-shadow: inset 3px 3px 6px #b8b9be, inset -3px -3px 6px #ffffff;
}

.btn-profile-primary {
    background: #21AC4D;
    border: 1px solid #1ba044;
    color: #ffffff !important;
    box-shadow: 3px 3px 8px rgba(33, 172, 77, 0.3);
}
.btn-profile-primary:hover {
    background: #1ba044;
    transform: translateY(-1px);
}

/* ========================================================
   Dark Mode Surface Adaptations (Zero Glow)
   ======================================================== */
body.dark-mode .profile-modal-card {
    background: #131417 !important;
    border: 1px solid rgba(255, 255, 255, 0.08) !important;
    box-shadow: 0 24px 64px -12px rgba(0, 0, 0, 0.8), 0 0 1px rgba(255, 255, 255, 0.1) !important;
}
body.dark-mode .profile-avatar-circle {
    box-shadow: none !important;
}
body.dark-mode .profile-online-badge {
    border-color: #131417 !important;
}
body.dark-mode .profile-avatar-menu {
    background: #1b1c21 !important;
    border: 1px solid rgba(255, 255, 255, 0.1) !important;
    box-shadow: 0 16px 36px rgba(0, 0, 0, 0.65) !important;
}
body.dark-mode .profile-avatar-menu-item {
    color: #e2e8f0 !important;
}
body.dark-mode .profile-avatar-menu-item:hover {
    background: rgba(33, 172, 77, 0.15) !important;
    color: #4ade80 !important;
}
body.dark-mode .profile-avatar-menu-item.is-danger {
    color: #f87171 !important;
}
body.dark-mode .profile-avatar-menu-item.is-danger:hover {
    background: rgba(239, 68, 68, 0.15) !important;
    color: #fca5a5 !important;
}

body.dark-mode .profile-user-name,
body.dark-mode .profile-subview-title {
    color: #f8fafc !important;
}
body.dark-mode .profile-user-email,
body.dark-mode .profile-crop-hint {
    color: #94a3b8 !important;
}
body.dark-mode .profile-modal-close {
    background: transparent !important;
    border-color: rgba(255, 255, 255, 0.08) !important;
    color: #94a3b8 !important;
    box-shadow: none !important;
}
body.dark-mode .profile-modal-close:hover {
    background: rgba(255, 255, 255, 0.08) !important;
    color: #f8fafc !important;
}

body.dark-mode .profile-photo-preview-frame {
    border-color: rgba(255, 255, 255, 0.12) !important;
    box-shadow: none !important;
}
body.dark-mode .profile-crop-viewport {
    background: #1a1c22 !important;
    box-shadow: none !important;
}
body.dark-mode .profile-zoom-step {
    background: #1b1c20 !important;
    border-color: rgba(255, 255, 255, 0.09) !important;
    color: #e2e8f0 !important;
    box-shadow: none !important;
}

body.dark-mode .profile-status-strip {
    background: #18191d !important;
    border: 1px solid rgba(255, 255, 255, 0.07) !important;
    box-shadow: none !important;
}
body.dark-mode .profile-status-label {
    color: #94a3b8 !important;
}
body.dark-mode .profile-status-value {
    color: #4ade80 !important;
}

body.dark-mode .btn-profile-fullsettings {
    background: #1b1c20 !important;
    border: 1px solid rgba(255, 255, 255, 0.09) !important;
    color: #e2e8f0 !important;
    box-shadow: none !important;
}
body.dark-mode .btn-profile-fullsettings:hover {
    background: rgba(33, 172, 77, 0.16) !important;
    border-color: rgba(33, 172, 77, 0.35) !important;
    color: #4ade80 !important;
}

body.dark-mode .btn-profile-signout {
    background: rgba(239, 68, 68, 0.1) !important;
    border: 1px solid rgba(239, 68, 68, 0.24) !important;
    color: #f87171 !important;
    box-shadow: none !important;
}
body.dark-mode .btn-profile-signout:hover {
    background: rgba(239, 68, 68, 0.18) !important;
    border-color: rgba(239, 68, 68, 0.4) !important;
    color: #fca5a5 !important;
}

@media (prefers-reduced-motion: reduce) {
    #modal-user-profile .modal-dialog {
        transition: none !important;
        transform: none !important;
    }
}
</style>
