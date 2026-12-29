<?php
$currentPage = $pageTitle ?? ($currentPage ?? 'Home');
$isDarkThemeActive = (isset($_COOKIE['abacoos-theme']) && $_COOKIE['abacoos-theme'] === 'dark');
?>
<header class="header-global py-2 py-md-3">
    <div class="container">
        
        <!-- Main Navbar Bar -->
        <div class="opt3-navbar shadow-soft-lg rounded-pill px-3 px-md-4 py-2 d-flex align-items-center justify-content-between">
            
            <!-- Brand Logo (Left) -->
            <a class="opt3-brand mr-3 mr-lg-4 d-flex align-items-center text-decoration-none" href="<?= WEB_ROOT; ?>">
                <img src="<?= WEB_ROOT; ?>assets/img/brand/logo.png" alt="Abacoos Logo" class="opt3-brand-img app-brand-logo opt3-brand-img-light" style="height: 24px; width: auto; object-fit: contain;">
                <img src="<?= WEB_ROOT; ?>assets/img/brand/logo-dark.png" alt="Abacoos Logo" class="opt3-brand-img app-brand-logo opt3-brand-img-dark" style="height: 24px; width: auto; object-fit: contain;">
            </a>

            <!-- Desktop Nav Links (Left Aligned next to Logo) -->
            <div class="d-none d-md-flex align-items-center">
                <a href="<?= WEB_ROOT; ?>" class="opt3-nav-link mr-2 <?= in_array($currentPage, ['Home', 'Dashboard']) ? 'active' : ''; ?>">
                    Dashboard
                </a>
                <div class="dropdown">
                    <a href="#" class="opt3-nav-link dropdown-toggle <?= in_array($currentPage, ['Account', 'Category', 'Transfer', 'Report', 'User', 'Import & Export', 'Activity logs']) ? 'active' : ''; ?>" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">
                        Modules
                        <i class="fas fa-chevron-down opt3-arrow ml-1"></i>
                    </a>
                    <div class="dropdown-menu dropdown-menu-clean">
                        <a class="dropdown-item dropdown-item-clean <?= ($currentPage === 'Account') ? 'active' : ''; ?>" href="<?= WEB_ROOT; ?>account"><img src="<?= WEB_ROOT; ?>assets/img/icons/account-dropdown.svg" alt="Account" width="16" height="16" class="mr-2 inline-block align-middle">Account</a>
                        <a class="dropdown-item dropdown-item-clean <?= ($currentPage === 'Category') ? 'active' : ''; ?>" href="<?= WEB_ROOT; ?>category"><img src="<?= WEB_ROOT; ?>assets/img/icons/category-dropdown.svg" alt="Category" width="16" height="16" class="mr-2 inline-block align-middle">Category</a>
                        <a class="dropdown-item dropdown-item-clean <?= ($currentPage === 'Transfer') ? 'active' : ''; ?>" href="<?= WEB_ROOT; ?>transfer"><img src="<?= WEB_ROOT; ?>assets/img/icons/transfer-dropdown.svg" alt="Transfer" width="16" height="16" class="mr-2 inline-block align-middle">Transfer</a>
                        <a class="dropdown-item dropdown-item-clean <?= ($currentPage === 'Report') ? 'active' : ''; ?>" href="<?= WEB_ROOT; ?>report"><img src="<?= WEB_ROOT; ?>assets/img/icons/report-dropdown.svg" alt="Report" width="16" height="16" class="mr-2 inline-block align-middle">Report</a>
                        <a class="dropdown-item dropdown-item-clean <?= ($currentPage === 'User') ? 'active' : ''; ?>" href="<?= WEB_ROOT; ?>user"><img src="<?= WEB_ROOT; ?>assets/img/icons/user-dropdown.svg" alt="User" width="16" height="16" class="mr-2 inline-block align-middle">User</a>
                        <a class="dropdown-item dropdown-item-clean <?= ($currentPage === 'Import & Export') ? 'active' : ''; ?>" href="<?= WEB_ROOT; ?>import-export"><img src="<?= WEB_ROOT; ?>assets/img/icons/import-export-dropdown.svg" alt="Import & Export" width="16" height="16" class="mr-2 inline-block align-middle">Import & Export</a>
                        <a class="dropdown-item dropdown-item-clean <?= ($currentPage === 'Activity logs') ? 'active' : ''; ?>" href="<?= WEB_ROOT; ?>activity-log"><img src="<?= WEB_ROOT; ?>assets/img/icons/activity-dropdown.svg" alt="Activity logs" width="16" height="16" class="mr-2 inline-block align-middle">Activity logs</a>
                    </div>
                </div>
            </div>

            <!-- Right Actions (Pushed to Right with ml-auto) -->
            <div class="d-flex align-items-center ml-auto header-action-group" style="gap: 7px;">
                <!-- 1. Theme Toggle Button (Josh W. Comeau Sun/Moon Switch) -->
                <label for="themeToggle" class="themeToggle st-sunMoonThemeToggleBtn m-0" title="Toggle dark mode" aria-label="Toggle dark mode">
                    <input type="checkbox" id="themeToggle" class="themeToggleInput" <?= $isDarkThemeActive ? 'checked' : ''; ?> />
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="currentColor" stroke="none">
                        <mask id="moon-mask">
                            <rect x="0" y="0" width="20" height="20" fill="white" />
                            <circle cx="11" cy="3" r="8" fill="black" />
                        </mask>
                        <circle class="sunMoon" cx="10" cy="10" r="8" mask="url(#moon-mask)" />
                        <g>
                            <circle class="sunRay sunRay1" cx="18" cy="10" r="1.5" />
                            <circle class="sunRay sunRay2" cx="14" cy="16.928" r="1.5" />
                            <circle class="sunRay sunRay3" cx="6" cy="16.928" r="1.5" />
                            <circle class="sunRay sunRay4" cx="2" cy="10" r="1.5" />
                            <circle class="sunRay sunRay5" cx="6" cy="3.1718" r="1.5" />
                            <circle class="sunRay sunRay6" cx="14" cy="3.1718" r="1.5" />
                        </g>
                    </svg>
                </label>

                <!-- 2. Notification Bell Button (Triggers #modal-notifications) -->
                <button type="button" class="opt3-btn-icon rounded-circle position-relative border-0 btn-notification-trigger m-0" data-toggle="modal" data-target="#modal-notifications" title="Notifications" aria-label="Notifications">
                    <img src="<?= WEB_ROOT; ?>assets/svg/bell-svgrepo-com - Copy.svg" alt="Notifications" width="18" height="18" class="opt3-header-svg pointer-events-none">
                    <span class="header-notif-badge d-none">0</span>
                </button>

                <!-- 3. User Profile Button (Triggers #modal-user-profile) -->
                <?php $headerAvatar = $user_data['profile_avatar'] ?? ($_SESSION['profile_avatar'] ?? ''); ?>
                <button type="button" class="opt3-btn-icon rounded-circle border-0 btn-user-profile-trigger m-0 overflow-hidden p-0" data-toggle="modal" data-target="#modal-user-profile" title="User Profile" aria-label="User Profile">
                    <?php if (!empty($headerAvatar)): ?>
                        <img id="header-profile-avatar-img" src="<?= WEB_ROOT . htmlspecialchars($headerAvatar); ?>" alt="User Profile" class="header-user-photo w-100 h-100 pointer-events-none">
                    <?php else: ?>
                        <img id="header-profile-avatar-img" src="<?= WEB_ROOT; ?>assets/svg/user-circle-svgrepo-com.svg" alt="User Profile" width="20" height="20" class="opt3-header-svg pointer-events-none">
                    <?php endif; ?>
                </button>
            </div>

        </div>

        <!-- Mobile Off-Canvas Drawer (Side Navigation Panel Concept) -->
        <div id="mobile-drawer-overlay" class="mobile-drawer-overlay" aria-hidden="true"></div>
        
        <aside id="mobile-drawer" class="mobile-drawer-panel" aria-label="Mobile Navigation">
            <div class="mobile-drawer-content">
                
                <!-- Drawer Header: Brand Title + Burger Close Trigger -->
                <div class="mobile-drawer-header">
                    <a href="<?= WEB_ROOT; ?>" class="d-inline-flex align-items-center text-decoration-none">
                        <img src="<?= WEB_ROOT; ?>assets/img/brand/logo.png" alt="Abacoos Logo" class="opt3-brand-img app-brand-logo opt3-brand-img-light" style="height: 24px; width: auto; object-fit: contain;">
                        <img src="<?= WEB_ROOT; ?>assets/img/brand/logo-dark.png" alt="Abacoos Logo" class="opt3-brand-img app-brand-logo opt3-brand-img-dark" style="height: 24px; width: auto; object-fit: contain;">
                    </a>

                    <button id="mobile-drawer-close" type="button" class="opt3-btn-icon rounded-circle text-primary border-0" aria-label="Close Navigation">
                        <img src="<?= WEB_ROOT; ?>assets/img/icons/burger-menu.svg" alt="Close Menu" width="16" height="16" class="pointer-events-none">
                    </button>
                </div>

                <!-- User Profile & Quick Access Card in Mobile Drawer -->
                <div class="px-4 pt-3 pb-2 border-bottom border-gray-200/50">
                    <div class="d-flex align-items-center justify-content-between p-2 rounded-xl" style="background: rgba(33, 172, 77, 0.08); border: 1px solid rgba(33, 172, 77, 0.18);">
                        <a href="<?= WEB_ROOT; ?>profile" class="d-flex align-items-center text-decoration-none" style="min-width: 0;">
                            <?php $mobileInitials = strtoupper(substr($user_data['first_name'] ?? 'U', 0, 1) . substr($user_data['last_name'] ?? '', 0, 1)); ?>
                            <div id="mobile-drawer-avatar-box" class="rounded-circle d-flex align-items-center justify-content-center text-white font-weight-bold mr-2.5 flex-shrink-0 overflow-hidden" style="width: 34px; height: 34px; background: #21AC4D; font-size: 0.85rem;">
                                <?php if (!empty($headerAvatar)): ?>
                                    <img id="mobile-drawer-avatar-img" src="<?= WEB_ROOT . htmlspecialchars($headerAvatar); ?>" alt="Profile" class="w-100 h-100" style="object-fit: cover;">
                                    <span id="mobile-drawer-avatar-text" class="d-none"><?= $mobileInitials; ?></span>
                                <?php else: ?>
                                    <span id="mobile-drawer-avatar-text"><?= $mobileInitials; ?></span>
                                <?php endif; ?>
                            </div>
                            <div style="min-width: 0;">
                                <span class="d-block font-weight-bold text-dark text-xs mb-0 text-truncate" style="line-height: 1.2;"><?= htmlspecialchars(trim(($user_data['first_name'] ?? '') . ' ' . ($user_data['last_name'] ?? '')) ?: 'My Profile'); ?></span>
                                <span class="text-xs text-muted d-block text-truncate" style="font-size: 0.68rem;"><?= htmlspecialchars($user_data['email'] ?? 'View Account Settings'); ?></span>
                            </div>
                        </a>
                        <button type="button" class="btn btn-sm btn-link p-1 text-primary border-0" data-toggle="modal" data-target="#modal-notifications" title="Notifications">
                            <div class="position-relative">
                                <img src="<?= WEB_ROOT; ?>assets/svg/bell-svgrepo-com - Copy.svg" alt="Bell" width="18" height="18" class="opt3-header-svg">
                                <span class="header-notif-badge d-none">0</span>
                            </div>
                        </button>
                    </div>
                </div>

                <!-- Navigation Links List with Stagger Animations -->
                <nav class="mobile-nav-list px-4 py-2">
                    <a href="<?= WEB_ROOT; ?>" class="opt3-mobile-sublink mobile-stagger-item <?= ($currentPage === 'Home') ? 'active' : ''; ?>">
                        <i class="fa-solid fa-house-chimney mr-3" style="color: #21AC4D;"></i> Dashboard
                    </a>

                    <div class="pt-3">
                        <span class="text-xs font-bold text-gray-500 uppercase tracking-wider px-3 block mb-2.5">Modules</span>
                        <div class="space-y-1">
                            <a class="opt3-mobile-sublink mobile-stagger-item <?= ($currentPage === 'Account') ? 'active' : ''; ?>" href="<?= WEB_ROOT; ?>account"><img src="<?= WEB_ROOT; ?>assets/img/icons/account-dropdown.svg" alt="Account" width="18" height="18" class="mr-3.5 inline-block align-middle"> Account</a>
                            <a class="opt3-mobile-sublink mobile-stagger-item <?= ($currentPage === 'Category') ? 'active' : ''; ?>" href="<?= WEB_ROOT; ?>category"><img src="<?= WEB_ROOT; ?>assets/img/icons/category-dropdown.svg" alt="Category" width="18" height="18" class="mr-3.5 inline-block align-middle"> Category</a>
                            <a class="opt3-mobile-sublink mobile-stagger-item <?= ($currentPage === 'Transfer') ? 'active' : ''; ?>" href="<?= WEB_ROOT; ?>transfer"><img src="<?= WEB_ROOT; ?>assets/img/icons/transfer-dropdown.svg" alt="Transfer" width="18" height="18" class="mr-3.5 inline-block align-middle"> Transfer</a>
                            <a class="opt3-mobile-sublink mobile-stagger-item <?= ($currentPage === 'Report') ? 'active' : ''; ?>" href="<?= WEB_ROOT; ?>report"><img src="<?= WEB_ROOT; ?>assets/img/icons/report-dropdown.svg" alt="Report" width="18" height="18" class="mr-3.5 inline-block align-middle"> Report</a>
                            <a class="opt3-mobile-sublink mobile-stagger-item <?= ($currentPage === 'User') ? 'active' : ''; ?>" href="<?= WEB_ROOT; ?>user"><img src="<?= WEB_ROOT; ?>assets/img/icons/user-dropdown.svg" alt="User" width="18" height="18" class="mr-3.5 inline-block align-middle"> User</a>
                            <a class="opt3-mobile-sublink mobile-stagger-item <?= ($currentPage === 'Import & Export') ? 'active' : ''; ?>" href="<?= WEB_ROOT; ?>import-export"><img src="<?= WEB_ROOT; ?>assets/img/icons/import-export-dropdown.svg" alt="Import & Export" width="18" height="18" class="mr-3.5 inline-block align-middle"> Import & Export</a>
                            <a class="opt3-mobile-sublink mobile-stagger-item <?= ($currentPage === 'Activity logs') ? 'active' : ''; ?>" href="<?= WEB_ROOT; ?>activity-log"><img src="<?= WEB_ROOT; ?>assets/img/icons/activity-dropdown.svg" alt="Activity logs" width="18" height="18" class="mr-3.5 inline-block align-middle"> Activity logs</a>
                        </div>
                    </div>

                    <!-- Mobile Theme Switch Row -->
                    <div class="pt-3 mt-3 border-t border-gray-300/50 mobile-drawer-theme-section">
                        <div class="d-flex align-items-center justify-content-between px-2 py-1 mobile-stagger-item">
                            <span class="text-xs font-bold text-gray-500 uppercase tracking-wider">Appearance</span>
                            <label for="themeToggle-mobile" class="themeToggle st-sunMoonThemeToggleBtn" title="Toggle dark mode" aria-label="Toggle dark mode">
                                <input type="checkbox" id="themeToggle-mobile" class="themeToggleInput" <?= $isDarkThemeActive ? 'checked' : ''; ?> />
                                <svg width="20" height="20" viewBox="0 0 20 20" fill="currentColor" stroke="none">
                                    <mask id="moon-mask-mobile">
                                        <rect x="0" y="0" width="20" height="20" fill="white" />
                                        <circle cx="11" cy="3" r="8" fill="black" />
                                    </mask>
                                    <circle class="sunMoon" cx="10" cy="10" r="8" mask="url(#moon-mask-mobile)" />
                                    <g>
                                        <circle class="sunRay sunRay1" cx="18" cy="10" r="1.5" />
                                        <circle class="sunRay sunRay2" cx="14" cy="16.928" r="1.5" />
                                        <circle class="sunRay sunRay3" cx="6" cy="16.928" r="1.5" />
                                        <circle class="sunRay sunRay4" cx="2" cy="10" r="1.5" />
                                        <circle class="sunRay sunRay5" cx="6" cy="3.1718" r="1.5" />
                                        <circle class="sunRay sunRay6" cx="14" cy="3.1718" r="1.5" />
                                    </g>
                                </svg>
                            </label>
                        </div>
                    </div>

                    <!-- Mobile Logout Button (Triggers #modal-logout-confirm) -->
                    <div class="pt-2 mt-2 border-t border-gray-300/50">
                        <button type="button" class="opt3-mobile-logout text-red-600 mobile-stagger-item border-0 w-100 text-left bg-transparent p-0 d-flex align-items-center" data-toggle="modal" data-target="#modal-logout-confirm">
                            <i class="fa-solid fa-right-from-bracket mr-3 text-red-600"></i> Logout
                        </button>
                    </div>
                </nav>

            </div>
        </aside>

    </div>
</header>

<style>
/* From Uiverse.io by Type-Delta (Pure CSS Sun/Moon Theme Toggle Switch) */
.themeToggle {
  color: #64748b;
  width: 36px;
  height: 36px;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  position: relative;
  cursor: pointer;
  margin-bottom: 0 !important;
  border-radius: 50% !important;
  background-color: #e6e7ee;
  border: 1px solid rgba(184, 185, 190, 0.6) !important;
  box-shadow: none !important;
  transition: all 0.2s ease;
  user-select: none;
  -webkit-tap-highlight-color: transparent;
  padding: 0 !important;
  box-sizing: border-box !important;
  vertical-align: middle;
  z-index: 1000 !important;
  pointer-events: auto !important;
}

.themeToggle:hover {
  background-color: #d8dae2 !important;
  color: #0f172a !important;
  transform: translateY(-1px);
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15) !important;
}

body.dark-mode .themeToggle {
  background-color: transparent !important;
  border-color: rgba(255, 255, 255, 0.12) !important;
  color: #fbbf24 !important;
  box-shadow: none !important;
}

body.dark-mode .themeToggle:hover {
  background-color: rgba(255, 255, 255, 0.06) !important;
  color: #f59e0b !important;
  box-shadow: 0 0 0 2px rgba(245, 158, 11, 0.3) !important;
}

.st-sunMoonThemeToggleBtn {
  position: relative;
  cursor: pointer;
}

.st-sunMoonThemeToggleBtn .themeToggleInput {
  opacity: 0 !important;
  width: 100% !important;
  height: 100% !important;
  aspect-ratio: 1;
  position: absolute !important;
  top: 0 !important;
  left: 0 !important;
  margin: 0 !important;
  padding: 0 !important;
  cursor: pointer !important;
  z-index: 10 !important;
}

.st-sunMoonThemeToggleBtn svg {
  position: absolute;
  left: 50%;
  top: 50%;
  width: 20px;
  height: 20px;
  margin-left: -10px;
  margin-top: -10px;
  transition: transform 0.4s ease;
  transform: rotate(40deg);
  pointer-events: none;
}

.st-sunMoonThemeToggleBtn svg .sunMoon {
  transform-origin: center center;
  transition: inherit;
  transform: scale(1);
}

.st-sunMoonThemeToggleBtn svg .sunRay {
  transform-origin: center center;
  transform: scale(0);
  transition: transform 0.35s ease;
}

.st-sunMoonThemeToggleBtn svg mask > circle {
  transition: transform 0.64s cubic-bezier(0.41, 0.64, 0.32, 1.575);
  transform: translate(0px, 0px);
}

.st-sunMoonThemeToggleBtn svg .sunRay2 {
  animation-delay: 0.05s !important;
}
.st-sunMoonThemeToggleBtn svg .sunRay3 {
  animation-delay: 0.1s !important;
}
.st-sunMoonThemeToggleBtn svg .sunRay4 {
  animation-delay: 0.17s !important;
}
.st-sunMoonThemeToggleBtn svg .sunRay5 {
  animation-delay: 0.25s !important;
}
.st-sunMoonThemeToggleBtn svg .sunRay6 {
  animation-delay: 0.29s !important;
}

.st-sunMoonThemeToggleBtn .themeToggleInput:checked + svg {
  transform: rotate(90deg);
}
.st-sunMoonThemeToggleBtn .themeToggleInput:checked + svg mask > circle {
  transform: translate(16px, -3px);
}
.st-sunMoonThemeToggleBtn .themeToggleInput:checked + svg .sunMoon {
  transform: scale(0.55);
}
.st-sunMoonThemeToggleBtn .themeToggleInput:checked + svg .sunRay {
  animation: showRay1832 0.4s ease 0s 1 forwards;
}

@keyframes showRay1832 {
  0% {
    transform: scale(0);
  }
  100% {
    transform: scale(1);
  }
}

/* Header Action Buttons Styling matching [Theme] [Bell] [Profile] */
.themeToggle,
.btn-notification-trigger,
.btn-user-profile-trigger {
  width: 34px !important;
  height: 34px !important;
  min-width: 34px !important;
  min-height: 34px !important;
  display: inline-flex !important;
  align-items: center !important;
  justify-content: center !important;
  border-radius: 50% !important;
  padding: 0 !important;
}

.btn-notification-trigger,
.btn-user-profile-trigger {
  color: #44476a !important;
  background-color: #e6e7ee;
  border: 1px solid rgba(184, 185, 190, 0.45) !important;
  box-shadow: 2px 2px 5px #b8b9be, -2px -2px 5px #ffffff !important;
  transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1) !important;
  user-select: none;
  -webkit-tap-highlight-color: transparent;
  cursor: pointer;
}
.btn-notification-trigger:hover,
.btn-user-profile-trigger:hover {
  transform: translateY(-1px);
  color: #21AC4D !important;
  box-shadow: inset 1px 1px 3px #b8b9be, inset -1px -1px 3px #ffffff !important;
}
.btn-notification-trigger:active,
.btn-user-profile-trigger:active {
  transform: scale(0.92);
}

.header-notif-badge {
  position: absolute;
  top: -2px;
  right: -2px;
  min-width: 17px;
  height: 17px;
  padding: 0 4px;
  border-radius: 999px;
  background: #21AC4D !important;
  color: #ffffff !important;
  font-family: 'Outfit', -apple-system, BlinkMacSystemFont, sans-serif;
  font-size: 0.62rem;
  font-weight: 800;
  line-height: 14px;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  letter-spacing: -0.02em;
  border: 2px solid #e6e7ee;
  box-shadow: 0 2px 6px rgba(33, 172, 77, 0.45);
  z-index: 3;
  pointer-events: none;
  transition: transform 0.2s cubic-bezier(0.23, 1, 0.32, 1);
}

@keyframes notifPulse {
  0%, 100% { transform: scale(1); }
  50% { transform: scale(1.2); }
}

body.dark-mode .btn-notification-trigger,
body.dark-mode .btn-user-profile-trigger {
  background-color: transparent !important;
  border: 1px solid rgba(255, 255, 255, 0.12) !important;
  color: #cbd5e1 !important;
  box-shadow: none !important;
}
body.dark-mode .btn-notification-trigger:hover,
body.dark-mode .btn-user-profile-trigger:hover {
  background-color: rgba(255, 255, 255, 0.08) !important;
  color: #21AC4D !important;
  border-color: rgba(33, 172, 77, 0.4) !important;
}
body.dark-mode .btn-notification-trigger img,
body.dark-mode .btn-user-profile-trigger img,
body.dark-mode .opt3-header-svg {
  filter: brightness(0) invert(0.88);
}
body.dark-mode .btn-notification-trigger:hover img.opt3-header-svg,
body.dark-mode .btn-user-profile-trigger:hover img.opt3-header-svg {
  filter: invert(48%) sepia(85%) saturate(390%) hue-rotate(92deg) brightness(94%) contrast(89%);
}
.btn-user-profile-trigger img.header-user-photo,
body.dark-mode .btn-user-profile-trigger img.header-user-photo,
body.dark-mode .btn-user-profile-trigger:hover img.header-user-photo {
  filter: none !important;
  width: 100% !important;
  height: 100% !important;
  object-fit: cover !important;
  border-radius: 50% !important;
}
body.dark-mode .header-notif-badge {
  border-color: #18191c !important;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.6) !important;
}
</style>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const menuBtn = document.getElementById('mobile-menu-btn');
        const drawer = document.getElementById('mobile-drawer');
        const overlay = document.getElementById('mobile-drawer-overlay');
        const closeBtn = document.getElementById('mobile-drawer-close');

        function openDrawer() {
            if (!drawer || !overlay) return;
            overlay.classList.add('active');
            drawer.classList.add('open');
            document.body.style.overflow = 'hidden';
        }

        function closeDrawer() {
            if (!drawer || !overlay) return;
            drawer.classList.remove('open');
            overlay.classList.remove('active');
            document.body.style.overflow = '';
        }

        window.openMobileDrawer = openDrawer;
        window.closeMobileDrawer = closeDrawer;

        if (menuBtn) menuBtn.addEventListener('click', openDrawer);
        if (closeBtn) closeBtn.addEventListener('click', closeDrawer);
        if (overlay) overlay.addEventListener('click', closeDrawer);

        // Close mobile drawer when opening any modal
        $('#modal-logout-confirm, #modal-notifications, #modal-user-profile').on('show.bs.modal', function () {
            closeDrawer();
        });

        // Close on ESC key
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && drawer && drawer.classList.contains('open')) {
                closeDrawer();
            }
        });
    });
</script>