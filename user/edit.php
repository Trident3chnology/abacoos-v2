<?php
if (!defined('WEB_ROOT')) {
	header('Location: ../index.php');
	exit;
}

$tu_id = (int)($_GET['id'] ?? 0);
$tenantId = (int)($_SESSION['t_id'] ?? 0);
$currentUserId = (int)($_SESSION['user_id'] ?? 0);

if (!$tu_id || !$tenantId) {
	header('Location: ' . WEB_ROOT . 'user/');
	exit;
}

if (!canUser('user_edit')) {
	header('Location: ' . WEB_ROOT . 'user/?error=' . urlencode('Access denied. You do not have permission to edit users.'));
	exit;
}

// Get Target User Data
$stmtUser = $conn->prepare("SELECT tu.tu_id, tu.t_id, u.user_id, u.first_name, u.last_name, u.username, u.email, u.profile_avatar
                            FROM tenant_user tu
                            JOIN bs_user u ON u.user_id = tu.user_id
                            WHERE tu.tu_id = :tu_id AND tu.t_id = :t_id AND u.is_deleted != '1'
                            LIMIT 1");
$stmtUser->execute([':tu_id' => $tu_id, ':t_id' => $tenantId]);
$targetUser = $stmtUser->fetch(PDO::FETCH_ASSOC);

if (!$targetUser) {
	header('Location: ' . WEB_ROOT . 'user/?error=' . urlencode('User not found in this workspace.'));
	exit;
}

// User initials & display name
$fullName = trim(($targetUser['first_name'] ?? '') . ' ' . ($targetUser['last_name'] ?? ''));
if (empty($fullName)) {
    $fullName = $targetUser['username'] ?: 'Workspace User';
}
$userInitials = strtoupper(
    substr($targetUser['first_name'] ?? '', 0, 1) . 
    substr($targetUser['last_name'] ?? ($targetUser['username'] ?? 'U'), 0, 1)
);
if (empty($userInitials)) $userInitials = 'U';

// Get Tenant Accounts and this user's access
$stmtAccounts = $conn->prepare("SELECT a.a_id, a.account_name, 
                                COALESCE(aa.has_access, 1) AS has_access
                                FROM account a
                                LEFT JOIN account_access aa ON aa.a_id = a.a_id AND aa.user_id = :user_id AND aa.t_id = :t_id
                                WHERE a.t_id = :t_id AND a.is_deleted != '1'
                                ORDER BY a.account_name ASC");
$stmtAccounts->execute([':t_id' => $tenantId, ':user_id' => $targetUser['user_id']]);
$accountsList = $stmtAccounts->fetchAll(PDO::FETCH_ASSOC);

// Get Granular Permissions
$userPerms = getUserPermissions($targetUser['user_id'], $tenantId);

function isChecked($val) {
	return ((int)$val === 1) ? 'checked' : '';
}
?>

<style>
/* =========================================================
   Abacoos v2 — Modern Clean RBAC & User Access Theme
   ========================================================= */

/* Hero Header Card */
.user-hero-card {
    background: linear-gradient(135deg, #18191c 0%, #141416 100%);
    border: 1px solid rgba(255, 255, 255, 0.08);
    border-radius: 1.25rem;
    padding: 1.5rem 1.75rem;
    box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.35);
    margin-bottom: 1.75rem;
}

body:not(.dark-mode) .user-hero-card {
    background: linear-gradient(135deg, #ffffff 0%, #f1f5f9 100%);
    border: 1px solid #e2e8f0;
    box-shadow: 4px 4px 14px #b8b9be, -4px -4px 14px #ffffff;
}

.user-avatar-circle {
    width: 58px;
    height: 58px;
    border-radius: 50%;
    background: linear-gradient(135deg, #21AC4D 0%, #15803d 100%);
    color: #ffffff;
    font-weight: 800;
    font-size: 1.35rem;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.25);
    letter-spacing: -0.02em;
    flex-shrink: 0;
    overflow: hidden;
}

/* Main Cards */
.rbac-card {
    background: #18191c;
    border: 1px solid rgba(255, 255, 255, 0.08);
    border-radius: 1.25rem;
    box-shadow: 0 10px 30px -10px rgba(0, 0, 0, 0.4);
    padding: 1.75rem;
    margin-bottom: 1.5rem;
    color: #f8fafc;
    transition: border-color 0.2s ease;
}

body:not(.dark-mode) .rbac-card {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    box-shadow: 4px 4px 14px #b8b9be, -4px -4px 14px #ffffff;
    color: #0f172a;
}

.rbac-card-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding-bottom: 1.15rem;
    margin-bottom: 1.35rem;
    border-bottom: 1px solid rgba(255, 255, 255, 0.08);
}

body:not(.dark-mode) .rbac-card-header {
    border-bottom: 1px solid #e2e8f0;
}

.rbac-card-title {
    font-size: 1.1rem;
    font-weight: 800;
    margin: 0;
    display: flex;
    align-items: center;
    gap: 10px;
    letter-spacing: -0.01em;
}

.rbac-card-subtitle {
    font-size: 0.8rem;
    color: #94a3b8;
    margin: 3px 0 0 0;
    font-weight: 500;
}

body:not(.dark-mode) .rbac-card-subtitle {
    color: #64748b;
}

/* Sticky sidebar for Accessible Accounts on large screens */
@media (min-width: 992px) {
    .sticky-accounts-card {
        position: sticky;
        top: 1.5rem;
    }
}

/* Account Access Tile List */
.account-scope-list {
    display: flex;
    flex-direction: column;
    gap: 9px;
    max-height: 480px;
    overflow-y: auto;
    padding-right: 4px;
}

/* Custom scrollbar */
.account-scope-list::-webkit-scrollbar {
    width: 5px;
}
.account-scope-list::-webkit-scrollbar-track {
    background: rgba(255, 255, 255, 0.03);
    border-radius: 4px;
}
.account-scope-list::-webkit-scrollbar-thumb {
    background: rgba(255, 255, 255, 0.16);
    border-radius: 4px;
}

.account-scope-tile {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0.75rem 1rem;
    background: #141416;
    border: 1px solid rgba(255, 255, 255, 0.06);
    border-radius: 0.85rem;
    cursor: pointer;
    user-select: none;
    transition: all 0.18s ease;
    margin-bottom: 0;
}

body:not(.dark-mode) .account-scope-tile {
    background: #ffffff;
    border: 1px solid #e2e8f0;
}

.account-scope-tile:hover {
    border-color: rgba(255, 255, 255, 0.16);
    background: rgba(255, 255, 255, 0.03);
}

body:not(.dark-mode) .account-scope-tile:hover {
    border-color: #cbd5e1;
    background: #f8fafc;
}

.account-tile-left {
    display: flex;
    align-items: center;
    gap: 12px;
    min-width: 0;
}

.account-tile-icon {
    width: 34px;
    height: 34px;
    border-radius: 10px;
    background: rgba(255, 255, 255, 0.05);
    color: #21AC4D;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.9rem;
    flex-shrink: 0;
}

.account-tile-name {
    font-size: 0.9rem;
    font-weight: 700;
    color: #f1f5f9;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

body:not(.dark-mode) .account-tile-name {
    color: #18191c;
}

/* Modern Clean Toggle Switch */
.clean-switch {
    position: relative;
    display: inline-block;
    width: 38px;
    height: 22px;
    flex-shrink: 0;
    margin: 0;
}

.clean-switch input {
    opacity: 0;
    width: 0;
    height: 0;
    position: absolute;
}

.clean-slider {
    position: absolute;
    cursor: pointer;
    top: 0; left: 0; right: 0; bottom: 0;
    background-color: #2c2d32;
    transition: all 0.22s cubic-bezier(0.23, 1, 0.32, 1);
    border-radius: 22px;
}

body:not(.dark-mode) .clean-slider {
    background-color: #cbd5e1;
}

.clean-slider:before {
    position: absolute;
    content: "";
    height: 16px;
    width: 16px;
    left: 3px;
    top: 3px;
    background-color: #ffffff;
    transition: all 0.22s cubic-bezier(0.23, 1, 0.32, 1);
    border-radius: 50%;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.25);
}

.clean-switch input:checked + .clean-slider {
    background-color: #21AC4D;
    box-shadow: none;
}

.clean-switch input:checked + .clean-slider:before {
    transform: translateX(16px);
}

/* Dedicated Larger Switch for Only Me Banner */
.clean-switch-lg {
    width: 48px;
    height: 26px;
}

.clean-switch-lg .clean-slider {
    border-radius: 26px;
}

.clean-switch-lg .clean-slider:before {
    height: 20px;
    width: 20px;
    left: 3px;
    top: 3px;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.25);
}

.clean-switch-lg input:checked + .clean-slider:before {
    transform: translateX(22px);
}

/* =========================================================
   Granular Module Permission Cards & Chips
   ========================================================= */

.module-perm-block {
    background: #141416;
    border: 1px solid rgba(255, 255, 255, 0.06);
    border-radius: 0.95rem;
    padding: 1.15rem 1.25rem;
    margin-bottom: 1.15rem;
    transition: border-color 0.2s ease, box-shadow 0.2s ease;
}

body:not(.dark-mode) .module-perm-block {
    background: #ffffff;
    border: 1px solid #e2e8f0;
}

.module-perm-block:hover {
    border-color: rgba(255, 255, 255, 0.12);
}

body:not(.dark-mode) .module-perm-block:hover {
    border-color: #cbd5e1;
}

.module-header-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 0.95rem;
}

.module-title-box {
    display: flex;
    align-items: center;
    gap: 10px;
}

.module-icon-badge {
    width: 34px;
    height: 34px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.95rem;
    background: rgba(33, 172, 77, 0.12);
    color: #21AC4D;
    flex-shrink: 0;
}

.module-name {
    font-size: 1rem;
    font-weight: 800;
    color: #f8fafc;
    letter-spacing: -0.01em;
}

body:not(.dark-mode) .module-name {
    color: #0f172a;
}

.btn-toggle-module {
    font-size: 0.72rem;
    font-weight: 700;
    color: #94a3b8;
    background: transparent;
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 20px;
    padding: 3px 11px;
    cursor: pointer;
    transition: all 0.18s ease;
}

body:not(.dark-mode) .btn-toggle-module {
    border-color: #cbd5e1;
    color: #64748b;
}

.btn-toggle-module:hover {
    color: #21AC4D;
    border-color: #21AC4D;
    background: rgba(33, 172, 77, 0.08);
}

/* Action Chips Grid */
.actions-chip-grid {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
}

.perm-action-chip {
    display: inline-flex;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
    background: rgba(255, 255, 255, 0.03);
    border: 1px solid rgba(255, 255, 255, 0.07);
    border-radius: 10px;
    padding: 0.6rem 1rem;
    cursor: pointer;
    user-select: none;
    transition: all 0.2s cubic-bezier(0.23, 1, 0.32, 1);
    margin: 0;
    flex: 1 1 185px;
    max-width: 260px;
    min-width: 175px;
    box-sizing: border-box;
}

@media (max-width: 576px) {
    .perm-action-chip {
        flex: 1 1 100%;
        max-width: 100%;
    }
}

body:not(.dark-mode) .perm-action-chip {
    background: #f1f5f9;
    border: 1px solid #e2e8f0;
}

.perm-action-chip:hover {
    border-color: rgba(255, 255, 255, 0.16);
    background: rgba(255, 255, 255, 0.04);
}

body:not(.dark-mode) .perm-action-chip:hover {
    border-color: #cbd5e1;
    background: #f8fafc;
}

.perm-action-chip.is-active {
    border-color: rgba(255, 255, 255, 0.12);
    background: rgba(255, 255, 255, 0.03);
}

body:not(.dark-mode) .perm-action-chip.is-active {
    border-color: #e2e8f0;
    background: #f1f5f9;
}

.perm-action-label {
    font-size: 0.84rem;
    font-weight: 700;
    color: #e2e8f0;
    white-space: nowrap;
    display: flex;
    align-items: center;
    gap: 8px;
    min-width: 0;
}

body:not(.dark-mode) .perm-action-label {
    color: #18191c;
}

/* Micro color dots for action types */
.action-dot {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    display: inline-block;
}
.dot-view { background-color: #21AC4D; }
.dot-add { background-color: #06b6d4; }
.dot-edit { background-color: #f59e0b; }
.dot-delete { background-color: #ef4444; }



/* Global Buttons */
.btn-save-hero {
    background: #21AC4D;
    border: none;
    color: #ffffff !important;
    font-weight: 800;
    font-size: 0.9rem;
    letter-spacing: 0.02em;
    border-radius: 0.75rem;
    padding: 0.65rem 1.35rem;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.25);
    transition: all 0.2s cubic-bezier(0.23, 1, 0.32, 1);
    display: inline-flex;
    align-items: center;
    gap: 8px;
    cursor: pointer;
}

.btn-save-hero:hover {
    transform: translateY(-1px);
    background: #1eb851;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.35);
}

.btn-save-hero:active {
    transform: scale(0.98);
}

.btn-cancel-hero {
    background: transparent;
    border: 1px solid rgba(255, 255, 255, 0.15);
    color: #94a3b8 !important;
    font-weight: 700;
    font-size: 0.9rem;
    border-radius: 0.75rem;
    padding: 0.65rem 1.25rem;
    transition: all 0.2s ease;
    text-decoration: none !important;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

body:not(.dark-mode) .btn-cancel-hero {
    border-color: #cbd5e1;
    color: #475569 !important;
}

.btn-cancel-hero:hover {
    color: #ffffff !important;
    border-color: #cbd5e1;
    background: rgba(255, 255, 255, 0.05);
}

body:not(.dark-mode) .btn-cancel-hero:hover {
    color: #0f172a !important;
    background: #e2e8f0;
}

/* Quick Tool Buttons */
.btn-tool-pill {
    font-size: 0.75rem;
    font-weight: 800;
    border-radius: 20px;
    padding: 4px 12px;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    cursor: pointer;
    transition: all 0.18s ease;
    border: none;
}

.btn-tool-select {
    background: rgba(255, 255, 255, 0.06);
    color: #cbd5e1;
    border: 1px solid rgba(255, 255, 255, 0.12);
}

body:not(.dark-mode) .btn-tool-select {
    background: #f1f5f9;
    color: #475569;
    border: 1px solid #cbd5e1;
}

.btn-tool-select:hover {
    background: #21AC4D;
    color: #ffffff;
    border-color: #21AC4D;
}

.btn-tool-clear {
    background: rgba(239, 68, 68, 0.12);
    color: #ef4444;
    border: 1px solid rgba(239, 68, 68, 0.25);
}

.btn-tool-clear:hover {
    background: #ef4444;
    color: #ffffff;
}

/* Mobile Responsive Styling for RBAC Header & Controls */
@media (max-width: 768px) {
    .rbac-card {
        padding: 1.25rem 1rem !important;
        border-radius: 1rem !important;
        margin-bottom: 1.15rem !important;
    }

    .rbac-card-header {
        flex-direction: column !important;
        align-items: center !important;
        text-align: center !important;
        gap: 12px !important;
        padding-bottom: 1.15rem !important;
        margin-bottom: 1.15rem !important;
    }

    .rbac-header-text,
    .rbac-card-header > div:first-child {
        display: flex !important;
        flex-direction: column !important;
        align-items: center !important;
        text-align: center !important;
        width: 100% !important;
    }

    .rbac-card-title {
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        text-align: center !important;
        font-size: 1.1rem !important;
        width: 100% !important;
        gap: 8px !important;
    }

    .rbac-card-subtitle {
        text-align: center !important;
        font-size: 0.78rem !important;
        margin-top: 4px !important;
        max-width: 320px !important;
        margin-left: auto !important;
        margin-right: auto !important;
        line-height: 1.4 !important;
    }

    .rbac-header-actions,
    .rbac-card-header > div:last-child {
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        width: 100% !important;
        gap: 10px !important;
    }

    .btn-tool-pill {
        padding: 6px 16px !important;
        font-size: 0.8rem !important;
        border-radius: 50px !important;
        min-height: 32px !important;
    }

    /* Top User Hero Card on Mobile */
    .user-hero-card {
        padding: 1.15rem 1rem !important;
        border-radius: 1rem !important;
        margin-bottom: 1.25rem !important;
    }

    .user-hero-card .d-flex.flex-column.flex-md-row {
        gap: 14px !important;
    }

    .user-hero-card .btn-cancel-hero,
    .user-hero-card .btn-save-hero {
        flex: 1 1 0 !important;
        justify-content: center !important;
        text-align: center !important;
        padding: 0.6rem 1rem !important;
        font-size: 0.85rem !important;
    }

    /* Only Me Feature Banner on Mobile */
    .only-me-card {
        padding: 1rem !important;
        gap: 12px !important;
    }

    .only-me-left {
        gap: 12px !important;
        padding-right: 6px !important;
    }

    .only-me-icon-box {
        width: 38px !important;
        height: 38px !important;
        font-size: 1rem !important;
        border-radius: 10px !important;
    }

    .only-me-title {
        font-size: 0.9rem !important;
    }

    .only-me-desc {
        font-size: 0.74rem !important;
        line-height: 1.35 !important;
    }

    /* Bottom Action Bar on Mobile */
    .btn-cancel-hero,
    .btn-save-hero {
        font-size: 0.85rem !important;
        padding: 0.6rem 1.15rem !important;
    }
}
</style>

<div class="section bg-primary text-dark py-4">
    <div class="container-fluid px-lg-4 px-xl-5">

        <form id="editUserPermissionsForm" method="post" action="process.php?action=edit_user_permissions">
            <input type="hidden" name="tu_id" value="<?= htmlspecialchars($targetUser['tu_id']); ?>">
            <input type="hidden" name="user_id" value="<?= htmlspecialchars($targetUser['user_id']); ?>">

            <!-- TOP HERO BANNER -->
            <div class="user-hero-card">
                <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between" style="gap: 16px;">
                    <div class="d-flex align-items-center" style="gap: 16px;">
                        <div class="user-avatar-circle">
                            <?php if (!empty($targetUser['profile_avatar'])): ?>
                                <img src="<?= WEB_ROOT . htmlspecialchars($targetUser['profile_avatar']); ?>" alt="<?= htmlspecialchars($fullName); ?>" style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%; display: block;" onerror="this.style.display='none'; if(this.nextElementSibling) this.nextElementSibling.style.display='inline';">
                                <span style="display: none;"><?= htmlspecialchars($userInitials); ?></span>
                            <?php else: ?>
                                <?= htmlspecialchars($userInitials); ?>
                            <?php endif; ?>
                        </div>
                        <div>
                            <div class="d-flex align-items-center flex-wrap" style="gap: 8px;">
                                <h3 class="font-weight-black mb-0 text-white" style="font-size: 1.35rem; letter-spacing: -0.02em;">
                                    <?= htmlspecialchars($fullName); ?>
                                </h3>
                                <span class="badge badge-pill px-2.5 py-1 text-xs font-weight-bold" style="background: rgba(255, 255, 255, 0.08); color: #cbd5e1; border: 1px solid rgba(255, 255, 255, 0.1);">
                                    @<?= htmlspecialchars($targetUser['username'] ?: 'user'); ?>
                                </span>
                            </div>
                            <div class="d-flex align-items-center text-xs text-muted mt-1" style="gap: 14px;">
                                <span><i class="fas fa-envelope mr-1.5 text-gray-500"></i><?= htmlspecialchars($targetUser['email']); ?></span>
                                <span><i class="fas fa-id-badge mr-1.5 text-gray-500"></i>ID: #<?= (int)$targetUser['user_id']; ?></span>
                            </div>
                        </div>
                    </div>

                    <!-- Top Action Buttons -->
                    <div class="d-flex align-items-center" style="gap: 10px;">
                        <a href="<?= WEB_ROOT; ?>user/" class="btn-cancel-hero">
                            <i class="fas fa-arrow-left"></i> Cancel
                        </a>
                        <button type="submit" id="savePermissionsBtn" class="btn-save-hero">
                            <i class="fas fa-check"></i> Save Changes
                        </button>
                    </div>
                </div>
            </div>

            <!-- TWO COLUMN MAIN LAYOUT -->
            <div class="row">
                
                <!-- LEFT COLUMN: Accessible Bank Accounts Sidebar -->
                <div class="col-lg-5 col-xl-4 mb-4 mb-lg-0">
                    <div class="rbac-card sticky-accounts-card">
                        <div class="rbac-card-header">
                            <div class="rbac-header-text">
                                <h4 class="rbac-card-title">
                                    <i class="fas fa-building-columns text-success"></i> Accessible Accounts
                                </h4>
                                <p class="rbac-card-subtitle">Choose which accounts this user can access</p>
                            </div>
                            <div class="d-flex align-items-center rbac-header-actions" style="gap: 6px;">
                                <button type="button" id="btnSelectAllAccounts" class="btn-tool-pill btn-tool-select" title="Enable all accounts">All</button>
                                <button type="button" id="btnClearAllAccounts" class="btn-tool-pill btn-tool-clear" title="Disable all accounts">None</button>
                            </div>
                        </div>

                        <?php if (!empty($accountsList)): ?>
                            <div class="account-scope-list" id="accountScopeList">
                                <?php foreach ($accountsList as $acc): ?>
                                    <label class="account-scope-tile" for="acc_<?= (int)$acc['a_id']; ?>">
                                        <div class="account-tile-left">
                                            <div class="account-tile-icon">
                                                <i class="fas fa-wallet"></i>
                                            </div>
                                            <span class="account-tile-name"><?= htmlspecialchars($acc['account_name']); ?></span>
                                        </div>
                                        <div class="clean-switch">
                                            <input type="checkbox" id="acc_<?= (int)$acc['a_id']; ?>" name="accounts[]" value="<?= (int)$acc['a_id']; ?>" <?= isChecked($acc['has_access']); ?>>
                                            <span class="clean-slider"></span>
                                        </div>
                                    </label>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <div class="text-center py-4 text-muted">
                                <i class="fas fa-inbox mb-2" style="font-size: 1.5rem; opacity: 0.5;"></i>
                                <p class="text-xs mb-0">No bank accounts registered in this workspace.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- RIGHT COLUMN: Transaction & Transfer Permissions -->
                <div class="col-lg-7 col-xl-8">
                    <div class="rbac-card">
                        <div class="rbac-card-header">
                            <div class="rbac-header-text">
                                <h4 class="rbac-card-title">
                                    <i class="fas fa-sliders text-success"></i> User Access &amp; Permissions
                                </h4>
                                <p class="rbac-card-subtitle">Configure transaction and transfer privileges for this invited user</p>
                            </div>
                            <div class="d-flex align-items-center rbac-header-actions" style="gap: 8px;">
                                <button type="button" class="btn-tool-pill btn-tool-select" id="btnSelectAllPerms">
                                    <i class="fas fa-check-double"></i> Select All
                                </button>
                                <button type="button" class="btn-tool-pill btn-tool-clear" id="btnClearAllPerms">
                                    <i class="fas fa-times"></i> Clear All
                                </button>
                            </div>
                        </div>

                        <!-- 1. Transaction Module -->
                        <div class="module-perm-block" data-module="transaction">
                            <div class="module-header-row">
                                <div class="module-title-box">
                                    <div class="module-icon-badge"><i class="fas fa-receipt"></i></div>
                                    <span class="module-name">Transaction</span>
                                </div>
                                <button type="button" class="btn-toggle-module" data-action="toggle-module">Toggle All</button>
                            </div>
                            <div class="actions-chip-grid">
                                <label class="perm-action-chip <?= !empty($userPerms['transaction_view']) ? 'is-active' : ''; ?>">
                                    <span class="perm-action-label"><span class="action-dot dot-view"></span>View</span>
                                    <div class="clean-switch">
                                        <input type="checkbox" name="permissions[transaction_view]" value="1" <?= isChecked($userPerms['transaction_view'] ?? 1); ?>>
                                        <span class="clean-slider"></span>
                                    </div>
                                </label>
                                <label class="perm-action-chip <?= !empty($userPerms['transaction_add']) ? 'is-active' : ''; ?>">
                                    <span class="perm-action-label"><span class="action-dot dot-add"></span>Add</span>
                                    <div class="clean-switch">
                                        <input type="checkbox" name="permissions[transaction_add]" value="1" <?= isChecked($userPerms['transaction_add'] ?? 1); ?>>
                                        <span class="clean-slider"></span>
                                    </div>
                                </label>
                                <label class="perm-action-chip <?= !empty($userPerms['transaction_edit']) ? 'is-active' : ''; ?>">
                                    <span class="perm-action-label"><span class="action-dot dot-edit"></span>Edit</span>
                                    <div class="clean-switch">
                                        <input type="checkbox" name="permissions[transaction_edit]" value="1" <?= isChecked($userPerms['transaction_edit'] ?? 1); ?>>
                                        <span class="clean-slider"></span>
                                    </div>
                                </label>
                                <label class="perm-action-chip <?= !empty($userPerms['transaction_delete']) ? 'is-active' : ''; ?>">
                                    <span class="perm-action-label"><span class="action-dot dot-delete"></span>Delete</span>
                                    <div class="clean-switch">
                                        <input type="checkbox" name="permissions[transaction_delete]" value="1" <?= isChecked($userPerms['transaction_delete'] ?? 0); ?>>
                                        <span class="clean-slider"></span>
                                    </div>
                                </label>
                            </div>
                        </div>

                        <!-- 2. Transfer Module -->
                        <div class="module-perm-block" data-module="transfer">
                            <div class="module-header-row">
                                <div class="module-title-box">
                                    <div class="module-icon-badge"><i class="fas fa-money-bill-transfer"></i></div>
                                    <span class="module-name">Transfer</span>
                                </div>
                                <button type="button" class="btn-toggle-module" data-action="toggle-module">Toggle All</button>
                            </div>
                            <div class="actions-chip-grid">
                                <label class="perm-action-chip <?= !empty($userPerms['transfer_view']) ? 'is-active' : ''; ?>">
                                    <span class="perm-action-label"><span class="action-dot dot-view"></span>Transfer View</span>
                                    <div class="clean-switch">
                                        <input type="checkbox" name="permissions[transfer_view]" value="1" <?= isChecked($userPerms['transfer_view'] ?? 1); ?>>
                                        <span class="clean-slider"></span>
                                    </div>
                                </label>
                                <label class="perm-action-chip <?= !empty($userPerms['transfer_add']) ? 'is-active' : ''; ?>">
                                    <span class="perm-action-label"><span class="action-dot dot-add"></span>Add</span>
                                    <div class="clean-switch">
                                        <input type="checkbox" name="permissions[transfer_add]" value="1" <?= isChecked($userPerms['transfer_add'] ?? 1); ?>>
                                        <span class="clean-slider"></span>
                                    </div>
                                </label>
                                <label class="perm-action-chip <?= !empty($userPerms['transfer_delete']) ? 'is-active' : ''; ?>">
                                    <span class="perm-action-label"><span class="action-dot dot-delete"></span>Delete</span>
                                    <div class="clean-switch">
                                        <input type="checkbox" name="permissions[transfer_delete]" value="1" <?= isChecked($userPerms['transfer_delete'] ?? 0); ?>>
                                        <span class="clean-slider"></span>
                                    </div>
                                </label>
                            </div>
                        </div>


                        <!-- Bottom Save Bar -->
                        <div class="d-flex align-items-center justify-content-between pt-4 mt-4 border-top border-gray-700/50">
                            <a href="<?= WEB_ROOT; ?>user/" class="btn-cancel-hero">
                                <i class="fas fa-arrow-left"></i> Go Back
                            </a>
                            <button type="submit" id="savePermissionsBtnBottom" class="btn-save-hero">
                                <i class="fas fa-check"></i> Save Changes
                            </button>
                        </div>

                    </div>
                </div>

            </div>
        </form>

    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('editUserPermissionsForm');
    const saveBtn = document.getElementById('savePermissionsBtn');
    const saveBtnBottom = document.getElementById('savePermissionsBtnBottom');

    // Interactive Chip Highlight on Toggle
    function syncChipState(checkbox) {
        const chip = checkbox.closest('.perm-action-chip');
        if (chip) {
            if (checkbox.checked) {
                chip.classList.add('is-active');
            } else {
                chip.classList.remove('is-active');
            }
        }
    }

    form.querySelectorAll('.actions-chip-grid input[type="checkbox"]').forEach(cb => {
        cb.addEventListener('change', function () {
            syncChipState(this);
        });
    });

    // Module-level "Toggle All" buttons
    document.querySelectorAll('[data-action="toggle-module"]').forEach(btn => {
        btn.addEventListener('click', function () {
            const block = this.closest('.module-perm-block');
            if (!block) return;
            const checkboxes = block.querySelectorAll('input[type="checkbox"]');
            if (!checkboxes.length) return;

            // If some or all are unchecked -> check all; if all are checked -> uncheck all
            const allChecked = Array.from(checkboxes).every(cb => cb.checked);
            const targetState = !allChecked;

            checkboxes.forEach(cb => {
                cb.checked = targetState;
                syncChipState(cb);
            });
        });
    });

    // Global Select All / Clear All permission buttons
    const btnSelectAll = document.getElementById('btnSelectAllPerms');
    const btnClearAll = document.getElementById('btnClearAllPerms');

    if (btnSelectAll) {
        btnSelectAll.addEventListener('click', function () {
            form.querySelectorAll('input[name^="permissions["]').forEach(cb => {
                cb.checked = true;
                syncChipState(cb);
            });
        });
    }

    if (btnClearAll) {
        btnClearAll.addEventListener('click', function () {
            form.querySelectorAll('input[name^="permissions["]').forEach(cb => {
                cb.checked = false;
                syncChipState(cb);
            });
        });
    }

    // Accounts Select All / None
    const btnSelectAllAccounts = document.getElementById('btnSelectAllAccounts');
    const btnClearAllAccounts = document.getElementById('btnClearAllAccounts');

    if (btnSelectAllAccounts) {
        btnSelectAllAccounts.addEventListener('click', function () {
            form.querySelectorAll('input[name="accounts[]"]').forEach(cb => {
                cb.checked = true;
            });
        });
    }

    if (btnClearAllAccounts) {
        btnClearAllAccounts.addEventListener('click', function () {
            form.querySelectorAll('input[name="accounts[]"]').forEach(cb => {
                cb.checked = false;
            });
        });
    }

    // AJAX Form Submission
    if (form) {
        form.addEventListener('submit', function (e) {
            e.preventDefault();

            const btns = [saveBtn, saveBtnBottom].filter(Boolean);
            btns.forEach(b => {
                b.disabled = true;
                b.innerHTML = '<span class="spinner-border spinner-border-sm mr-2" role="status" aria-hidden="true"></span> Saving...';
            });

            const formData = new FormData(form);

            fetch('process.php?action=edit_user_permissions', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                btns.forEach(b => {
                    b.disabled = false;
                    b.innerHTML = '<i class="fas fa-check"></i> Save Changes';
                });

                if (data.status) {
                    if (typeof showLottieSuccessAlert === 'function') {
                        showLottieSuccessAlert('Updated!', data.message || 'User permissions saved.');
                    } else if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'success',
                            title: 'Updated!',
                            text: data.message || 'User permissions saved successfully.',
                            timer: 2000,
                            showConfirmButton: false,
                            background: document.body.classList.contains('dark-mode') ? '#18191c' : '#ffffff',
                            color: document.body.classList.contains('dark-mode') ? '#f8fafc' : '#0f172a'
                        });
                    } else {
                        alert(data.message || 'Saved successfully.');
                    }
                } else {
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: data.message || 'Failed to update permissions.',
                            background: document.body.classList.contains('dark-mode') ? '#18191c' : '#ffffff',
                            color: document.body.classList.contains('dark-mode') ? '#f8fafc' : '#0f172a'
                        });
                    } else {
                        alert(data.message || 'Failed to update.');
                    }
                }
            })
            .catch(err => {
                btns.forEach(b => {
                    b.disabled = false;
                    b.innerHTML = '<i class="fas fa-check"></i> Save Changes';
                });
                console.error('Error saving permissions:', err);
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'An unexpected network error occurred.',
                        background: document.body.classList.contains('dark-mode') ? '#18191c' : '#ffffff',
                        color: document.body.classList.contains('dark-mode') ? '#f8fafc' : '#0f172a'
                    });
                } else {
                    alert('An error occurred.');
                }
            });
        });
    }
});
</script>
