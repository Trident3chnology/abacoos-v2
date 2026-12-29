<?php
$user = $user_data ?? [];
$firstName = $user['first_name'] ?? ($_SESSION['first_name'] ?? '');
$lastName = $user['last_name'] ?? ($_SESSION['last_name'] ?? '');
$email = $user['email'] ?? ($_SESSION['email'] ?? '');
$fullName = trim($firstName . ' ' . $lastName) ?: 'User';
$initials = strtoupper(substr($firstName ?: 'U', 0, 1) . substr($lastName ?: '', 0, 1));
$isOwner = !empty($_SESSION['is_tenant_owner']) && $_SESSION['is_tenant_owner'] == 1;
$roleLabel = $isOwner ? 'Workspace Owner' : (!empty($user['is_admin']) ? 'Administrator' : 'Team Member');
$memberSince = !empty($user['date_added']) ? date('M d, Y', strtotime($user['date_added'])) : 'Active';
$lastLogin = !empty($user['last_login']) ? date('M d, Y · h:i A', strtotime($user['last_login'])) : 'Active Now';
?>
<div class="settings-page py-4 px-3 px-md-4">
    <div class="settings-container">

        <!-- Page Header (Clean, Modern, No Random Buttons) -->
        <div class="settings-header-banner mb-4">
            <span class="settings-eyebrow">Account Settings</span>
            <h1 class="settings-title">Profile & Security</h1>
            <p class="settings-subtitle">Manage your personal details, workspace identity, and password security.</p>
        </div>

        <!-- Identity Hero Card -->
        <div class="settings-hero-card mb-4">
            <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between p-3.5 p-md-4" style="gap: 18px;">
                <div class="d-flex align-items-center" style="gap: 16px;">
                    <!-- Avatar with Active Indicator -->
                    <?php $pageAvatar = $user['profile_avatar'] ?? ($_SESSION['profile_avatar'] ?? ''); ?>
                    <div class="position-relative flex-shrink-0">
                        <div class="settings-avatar-box" id="page-profile-avatar-box">
                            <?php if (!empty($pageAvatar)): ?>
                                <img id="page-profile-avatar-img" src="<?= WEB_ROOT . htmlspecialchars($pageAvatar); ?>" alt="<?= htmlspecialchars($fullName); ?>" class="w-100 h-100" style="object-fit: cover; border-radius: 50%;">
                                <span id="page-profile-avatar-text" class="d-none"><?= $initials; ?></span>
                            <?php else: ?>
                                <span id="page-profile-avatar-text"><?= $initials; ?></span>
                            <?php endif; ?>
                        </div>
                        <span class="settings-status-ring" title="Active"></span>
                    </div>

                    <!-- User Identity Meta -->
                    <div>
                        <div class="d-flex flex-wrap align-items-center" style="gap: 8px;">
                            <h2 class="settings-user-name mb-0" id="page-profile-name-text">
                                <?= htmlspecialchars($fullName); ?>
                            </h2>
                            <span class="settings-role-badge <?= $isOwner ? 'is-owner' : ''; ?>">
                                <?= $roleLabel; ?>
                            </span>
                        </div>
                        <p class="settings-user-email mb-1.5" id="page-profile-email-text">
                            <?= htmlspecialchars($email); ?>
                        </p>
                        <div class="settings-meta-row d-flex flex-wrap align-items-center" style="gap: 14px;">
                            <span><i class="fa-regular fa-calendar-check mr-1 text-success"></i> Joined <?= $memberSince; ?></span>
                            <span><i class="fa-regular fa-clock mr-1" style="color: #64748b;"></i> Last active: <?= $lastLogin; ?></span>
                        </div>
                    </div>
                </div>

                <!-- Verified Status Pill -->
                <div class="d-none d-sm-flex align-items-center">
                    <span class="settings-verified-badge">
                        <i class="fa-solid fa-circle-check mr-1.5 text-success"></i> Verified Account
                    </span>
                </div>
            </div>
        </div>

        <!-- 2-Column Responsive Forms Grid -->
        <div class="row" style="row-gap: 24px;">
            <!-- Left Column: Personal Information -->
            <div class="col-12 col-lg-7">
                <div class="settings-box h-100">
                    <div class="settings-box-header">
                        <div class="settings-icon-tag bg-emerald-subtle text-emerald">
                            <i class="fa-regular fa-user"></i>
                        </div>
                        <div>
                            <h3 class="settings-box-title mb-0.5">Personal Details</h3>
                            <p class="settings-box-desc mb-0">Update your workspace display name and email address.</p>
                        </div>
                    </div>

                    <div class="settings-box-body">
                        <form id="page-form-update-profile" autocomplete="off">
                            <div class="row">
                                <div class="col-12 col-sm-6 mb-3">
                                    <label class="settings-input-label" for="page-profile-first-name">First name</label>
                                    <div class="settings-input-group position-relative">
                                        <i class="settings-input-icon fa-regular fa-id-badge"></i>
                                        <input type="text" class="form-control settings-input-field" id="page-profile-first-name" name="first_name" value="<?= htmlspecialchars($firstName); ?>" required placeholder="Enter first name">
                                    </div>
                                </div>
                                <div class="col-12 col-sm-6 mb-3">
                                    <label class="settings-input-label" for="page-profile-last-name">Last name</label>
                                    <div class="settings-input-group position-relative">
                                        <i class="settings-input-icon fa-regular fa-id-badge"></i>
                                        <input type="text" class="form-control settings-input-field" id="page-profile-last-name" name="last_name" value="<?= htmlspecialchars($lastName); ?>" placeholder="Enter last name">
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3.5">
                                <label class="settings-input-label" for="page-profile-email">Email address</label>
                                <div class="settings-input-group position-relative">
                                    <i class="settings-input-icon fa-regular fa-envelope"></i>
                                    <input type="email" class="form-control settings-input-field" id="page-profile-email" name="email" value="<?= htmlspecialchars($email); ?>" required placeholder="name@company.com">
                                </div>
                                <span class="settings-input-hint">Used for login, transactional updates, and workspace security notifications.</span>
                            </div>

                            <div id="page-profile-feedback" class="settings-feedback-box text-xs mb-3 font-weight-bold" style="display: none;"></div>

                            <div class="settings-box-footer d-flex align-items-center justify-content-end pt-3">
                                <button type="submit" id="page-btn-save-profile" class="btn-settings-emerald">
                                    <span class="btn-text"><i class="fa-solid fa-check mr-1.5"></i> Save changes</span>
                                    <span class="btn-spinner d-none"><i class="fas fa-spinner fa-spin mr-1"></i> Saving...</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Right Column: Password & Security -->
            <div class="col-12 col-lg-5">
                <div class="settings-box h-100">
                    <div class="settings-box-header">
                        <div class="settings-icon-tag bg-blue-subtle text-blue">
                            <i class="fa-solid fa-lock"></i>
                        </div>
                        <div>
                            <h3 class="settings-box-title mb-0.5">Password & Security</h3>
                            <p class="settings-box-desc mb-0">Change your password to maintain account protection.</p>
                        </div>
                    </div>

                    <div class="settings-box-body">
                        <form id="page-form-update-password" autocomplete="off">
                            <div class="mb-3">
                                <label class="settings-input-label" for="page-pass-current">Current password</label>
                                <div class="settings-input-group position-relative">
                                    <i class="settings-input-icon fa-solid fa-key"></i>
                                    <input type="password" class="form-control settings-input-field has-toggle" id="page-pass-current" name="current_password" required placeholder="Enter current password">
                                    <button class="settings-eye-btn toggle-password-visibility" type="button" data-target="#page-pass-current" aria-label="Toggle password visibility">
                                        <i class="fa-regular fa-eye"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="settings-input-label" for="page-pass-new">New password</label>
                                <div class="settings-input-group position-relative">
                                    <i class="settings-input-icon fa-solid fa-lock"></i>
                                    <input type="password" class="form-control settings-input-field has-toggle" id="page-pass-new" name="new_password" required placeholder="Minimum 6 characters">
                                    <button class="settings-eye-btn toggle-password-visibility" type="button" data-target="#page-pass-new" aria-label="Toggle password visibility">
                                        <i class="fa-regular fa-eye"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="mb-3.5">
                                <label class="settings-input-label" for="page-pass-confirm">Confirm new password</label>
                                <div class="settings-input-group position-relative">
                                    <i class="settings-input-icon fa-solid fa-shield-check"></i>
                                    <input type="password" class="form-control settings-input-field has-toggle" id="page-pass-confirm" name="confirm_password" required placeholder="Confirm new password">
                                    <button class="settings-eye-btn toggle-password-visibility" type="button" data-target="#page-pass-confirm" aria-label="Toggle password visibility">
                                        <i class="fa-regular fa-eye"></i>
                                    </button>
                                </div>
                            </div>

                            <div id="page-password-feedback" class="settings-feedback-box text-xs mb-3 font-weight-bold" style="display: none;"></div>

                            <div class="settings-box-footer d-flex align-items-center justify-content-end pt-3">
                                <button type="submit" id="page-btn-save-password" class="btn-settings-emerald w-100 w-sm-auto">
                                    <span class="btn-text"><i class="fa-solid fa-shield-halved mr-1.5"></i> Update password</span>
                                    <span class="btn-spinner d-none"><i class="fas fa-spinner fa-spin mr-1"></i> Updating...</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bottom Active Session & Logout Row (Clean, Dedicated Card) -->
        <div class="settings-box mt-4">
            <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between p-3.5 p-md-4" style="gap: 16px;">
                <div class="d-flex align-items-center" style="gap: 14px;">
                    <div class="settings-icon-tag bg-slate-subtle text-slate">
                        <i class="fa-solid fa-laptop"></i>
                    </div>
                    <div>
                        <span class="d-block font-weight-bold text-sm text-dark mb-0.5" style="color: inherit;">Current Active Session</span>
                        <span class="text-xs text-muted d-block">You are currently logged into this workspace on this device.</span>
                    </div>
                </div>

                <div>
                    <button type="button" class="btn-session-signout" data-toggle="modal" data-target="#modal-logout-confirm" title="Sign out of current workspace">
                        <i class="fa-solid fa-arrow-right-from-bracket mr-1.5"></i>
                        <span>Sign out of workspace</span>
                    </button>
                </div>
            </div>
        </div>

    </div>
</div>

<style>
/* ========================================================
   Abacoos High-Craft Profile & Settings Page (/impeccable)
   FinTech Standard: Deep Obsidian, Crisp Hairlines, Zero Slop
   ======================================================== */
.settings-page {
    width: 100%;
}
.settings-container {
    max-width: 980px;
    margin: 0 auto;
}

/* 1. Header Area */
.settings-header-banner {
    padding-bottom: 8px;
}
.settings-eyebrow {
    display: inline-block;
    font-size: 0.72rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    color: #21AC4D;
    margin-bottom: 4px;
    font-family: 'Outfit', sans-serif;
}
.settings-title {
    font-family: 'Outfit', -apple-system, BlinkMacSystemFont, sans-serif;
    font-size: 1.6rem;
    font-weight: 800;
    letter-spacing: -0.025em;
    color: #0f172a;
    line-height: 1.2;
    margin-bottom: 4px;
}
.settings-subtitle {
    font-size: 0.86rem;
    color: #64748b;
    line-height: 1.45;
}

/* 2. Hero Identity Card (Neumorphic Light Mode) */
.settings-hero-card {
    background: #e6e7ee;
    border: 1px solid rgba(255, 255, 255, 0.55);
    border-radius: 18px;
    box-shadow: 6px 6px 14px #b8b9be, -6px -6px 14px #ffffff;
    transition: all 0.2s ease;
}
.settings-avatar-box {
    width: 54px;
    height: 54px;
    border-radius: 50%;
    overflow: hidden;
    background: linear-gradient(135deg, #22c55e 0%, #15803d 100%);
    color: #ffffff;
    font-weight: 800;
    font-size: 1.25rem;
    font-family: 'Outfit', -apple-system, sans-serif;
    display: flex;
    align-items: center;
    justify-content: center;
    letter-spacing: -0.02em;
    box-shadow: 4px 4px 10px #b8b9be, -3px -3px 8px #ffffff;
}
.settings-status-ring {
    position: absolute;
    width: 12px;
    height: 12px;
    background: #22c55e;
    border: 2px solid #e6e7ee;
    border-radius: 50%;
    bottom: 1px;
    right: 1px;
}
.settings-user-name {
    font-family: 'Outfit', -apple-system, BlinkMacSystemFont, sans-serif;
    font-size: 1.25rem;
    font-weight: 700;
    letter-spacing: -0.02em;
    color: #0f172a;
    line-height: 1.25;
}
.settings-user-email {
    font-size: 0.84rem;
    color: #64748b;
    line-height: 1.35;
}
.settings-meta-row {
    font-size: 0.78rem;
    color: #64748b;
}

.settings-role-badge {
    font-size: 0.7rem;
    font-weight: 600;
    color: #475569;
    background: #e6e7ee;
    border: 1px solid rgba(255, 255, 255, 0.55);
    box-shadow: 2px 2px 5px #b8b9be, -2px -2px 5px #ffffff;
    padding: 3px 10px;
    border-radius: 8px;
    line-height: 1.3;
}
.settings-role-badge.is-owner {
    color: #166534;
    background: #e6e7ee;
    border-color: rgba(33, 172, 77, 0.35);
}
.settings-verified-badge {
    display: inline-flex;
    align-items: center;
    padding: 6px 14px;
    border-radius: 999px;
    background: #e6e7ee;
    border: 1px solid rgba(255, 255, 255, 0.55);
    box-shadow: inset 2px 2px 5px #b8b9be, inset -2px -2px 5px #ffffff;
    color: #334155;
    font-size: 0.76rem;
    font-weight: 600;
}

/* 3. Settings Form Boxes (Neumorphic Light Mode) */
.settings-box {
    background: #e6e7ee;
    border: 1px solid rgba(255, 255, 255, 0.55);
    border-radius: 18px;
    box-shadow: 6px 6px 14px #b8b9be, -6px -6px 14px #ffffff;
    overflow: hidden;
    transition: all 0.2s ease;
}
.settings-box-header {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 18px 22px;
    border-bottom: 1px solid rgba(163, 177, 198, 0.35);
}
.settings-icon-tag {
    width: 38px;
    height: 38px;
    border-radius: 12px;
    background: #e6e7ee !important;
    box-shadow: 3px 3px 6px #b8b9be, -3px -3px 6px #ffffff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.95rem;
    flex-shrink: 0;
}
.bg-emerald-subtle { background: #e6e7ee; }
.text-emerald { color: #21AC4D; }
.bg-blue-subtle { background: #e6e7ee; }
.text-blue { color: #3b82f6; }
.bg-slate-subtle { background: #e6e7ee; }
.text-slate { color: #64748b; }

.settings-box-title {
    font-family: 'Outfit', -apple-system, sans-serif;
    font-size: 1.02rem;
    font-weight: 700;
    color: #0f172a;
    letter-spacing: -0.01em;
}
.settings-box-desc {
    font-size: 0.78rem;
    color: #64748b;
    line-height: 1.35;
}
.settings-box-body {
    padding: 22px;
}
.settings-box-footer {
    border-top: 1px solid rgba(163, 177, 198, 0.35);
}

/* 4. Sleek Interactive Inputs with Leading Icons */
.settings-input-label {
    display: block;
    font-size: 0.8125rem;
    font-weight: 600;
    color: #334155;
    margin-bottom: 7px;
    font-family: 'Outfit', -apple-system, sans-serif;
    letter-spacing: -0.005em;
}
.settings-input-group {
    position: relative;
    width: 100%;
}
.settings-input-icon {
    position: absolute;
    left: 14px;
    top: 50%;
    transform: translateY(-50%);
    font-size: 0.88rem;
    color: #94a3b8;
    pointer-events: none;
    z-index: 2;
    transition: color 0.15s ease;
}
.settings-input-field {
    background: #e6e7ee !important;
    border: 1px solid rgba(163, 177, 198, 0.35) !important;
    border-radius: 12px !important;
    height: 42px !important;
    padding: 9px 14px 9px 40px !important;
    font-size: 0.875rem !important;
    font-weight: 500 !important;
    color: #0f172a !important;
    box-shadow: inset 3px 3px 6px #b8b9be, inset -3px -3px 6px #ffffff !important;
    transition: border-color 0.15s ease, box-shadow 0.15s ease, background-color 0.15s ease !important;
}
.settings-input-field.has-toggle {
    padding-right: 42px !important;
}
.settings-input-field:focus {
    background: #e6e7ee !important;
    border-color: #21AC4D !important;
    outline: none !important;
    box-shadow: inset 3px 3px 6px #b8b9be, inset -3px -3px 6px #ffffff, 0 0 0 3px rgba(33, 172, 77, 0.15) !important;
}
.settings-input-field:focus + .settings-input-icon,
.settings-input-group:focus-within .settings-input-icon {
    color: #21AC4D;
}
.settings-input-hint {
    display: block;
    font-size: 0.74rem;
    color: #64748b;
    margin-top: 6px;
    line-height: 1.4;
}

/* Eye Toggle inside input */
.settings-eye-btn {
    position: absolute;
    right: 8px;
    top: 50%;
    transform: translateY(-50%);
    background: transparent !important;
    border: none !important;
    color: #94a3b8;
    padding: 8px 10px;
    font-size: 0.88rem;
    cursor: pointer;
    line-height: 1;
    z-index: 3;
    transition: color 0.15s ease;
}
.settings-eye-btn:hover {
    color: #475569;
}

/* 5. Production FinTech Buttons */
.btn-settings-emerald {
    background: #21AC4D;
    border: 1px solid #1ba044;
    color: #ffffff !important;
    border-radius: 9px;
    height: 40px;
    padding: 0 20px;
    font-size: 0.84rem;
    font-weight: 600;
    font-family: 'Outfit', sans-serif;
    letter-spacing: 0.005em;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.06);
    transition: all 0.15s ease;
    cursor: pointer;
}
.btn-settings-emerald:hover {
    background: #1ba044;
    border-color: #158037;
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(33, 172, 77, 0.25);
}
.btn-settings-emerald:active {
    transform: scale(0.99);
}

/* Dedicated Sign Out Button in Session Panel */
.btn-session-signout {
    background: #e6e7ee;
    border: 1px solid rgba(255, 255, 255, 0.55);
    color: #dc2626;
    border-radius: 10px;
    height: 38px;
    padding: 0 16px;
    font-size: 0.8125rem;
    font-weight: 600;
    font-family: 'Outfit', sans-serif;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    box-shadow: 4px 4px 8px #b8b9be, -4px -4px 8px #ffffff;
    transition: all 0.15s ease;
    cursor: pointer;
}
.btn-session-signout:hover {
    color: #b91c1c;
}
.btn-session-signout:active {
    box-shadow: inset 3px 3px 6px #b8b9be, inset -3px -3px 6px #ffffff;
}

/* ========================================================
   Dark Mode Precision Theme
   Obsidian Canvas: #111216 | Card Surface: #17181d
   ======================================================== */
body.dark-mode .settings-eyebrow {
    color: #4ade80;
}
body.dark-mode .settings-title {
    color: #f8fafc;
}
body.dark-mode .settings-subtitle {
    color: #94a3b8;
}

body.dark-mode .settings-hero-card,
body.dark-mode .settings-box {
    background: #17181d !important;
    border-color: rgba(255, 255, 255, 0.08) !important;
    box-shadow: 0 4px 24px -2px rgba(0, 0, 0, 0.45) !important;
}
body.dark-mode .settings-avatar-box {
    box-shadow: none !important;
}
body.dark-mode .settings-status-ring {
    border-color: #17181d !important;
}
body.dark-mode .settings-icon-tag {
    background: rgba(255, 255, 255, 0.06) !important;
    box-shadow: none !important;
}
body.dark-mode .settings-user-name,
body.dark-mode .settings-box-title {
    color: #f8fafc !important;
}
body.dark-mode .settings-user-email,
body.dark-mode .settings-meta-row,
body.dark-mode .settings-box-desc,
body.dark-mode .settings-input-hint {
    color: #94a3b8 !important;
}

body.dark-mode .settings-box-header,
body.dark-mode .settings-box-footer {
    border-color: rgba(255, 255, 255, 0.06) !important;
}

body.dark-mode .settings-role-badge {
    color: #cbd5e1 !important;
    background: rgba(255, 255, 255, 0.05) !important;
    border-color: rgba(255, 255, 255, 0.08) !important;
    box-shadow: none !important;
}
body.dark-mode .settings-role-badge.is-owner {
    color: #4ade80 !important;
    background: rgba(34, 197, 94, 0.12) !important;
    border-color: rgba(34, 197, 94, 0.25) !important;
    box-shadow: none !important;
}

body.dark-mode .settings-verified-badge {
    background: rgba(255, 255, 255, 0.04) !important;
    border-color: rgba(255, 255, 255, 0.08) !important;
    color: #cbd5e1 !important;
    box-shadow: none !important;
}

body.dark-mode .settings-input-label {
    color: #cbd5e1 !important;
}
body.dark-mode .settings-input-field {
    background: #111215 !important;
    border-color: rgba(255, 255, 255, 0.1) !important;
    color: #f8fafc !important;
    box-shadow: none !important;
}
body.dark-mode .settings-input-field:focus {
    background: #131418 !important;
    border-color: #21AC4D !important;
    box-shadow: 0 0 0 3px rgba(33, 172, 77, 0.2) !important;
}
body.dark-mode .settings-input-icon {
    color: #64748b !important;
}
body.dark-mode .settings-eye-btn {
    color: #64748b !important;
}
body.dark-mode .settings-eye-btn:hover {
    color: #cbd5e1 !important;
}

body.dark-mode .btn-session-signout {
    background: rgba(239, 68, 68, 0.08) !important;
    border-color: rgba(239, 68, 68, 0.2) !important;
    color: #f87171 !important;
    box-shadow: none !important;
}
body.dark-mode .btn-session-signout:hover {
    background: rgba(239, 68, 68, 0.16) !important;
    border-color: rgba(239, 68, 68, 0.38) !important;
    color: #ef4444 !important;
    box-shadow: none !important;
}

/* Backward-compatible class aliases */
.profile-page-input { }
.profile-page-save-btn { }
</style>
