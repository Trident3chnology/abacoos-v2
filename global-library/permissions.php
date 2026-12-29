<?php
/**
 * Role-Based Access Control (RBAC) & Granular Permissions System
 * Abacoos v2
 */

if (!defined('DEFAULT_PERMISSIONS')) {
    define('DEFAULT_PERMISSIONS', [
        // Account (Invited members can view shared accounts)
        'account_view'               => 1,
        'account_give_access'        => 0,
        'account_add'                => 0,
        'account_edit'               => 0,
        'account_delete'             => 0,

        // Sub-account (Invited members can view sub-accounts in shared accounts)
        'sub_account_view'           => 1,
        'sub_account_give_access'    => 0,
        'sub_account_add'            => 0,
        'sub_account_edit'           => 0,
        'sub_account_delete'         => 0,

        // Sub-account Detail (Invited members can view transaction details)
        'sub_account_detail_view'    => 1,
        'sub_account_detail_add'     => 0,
        'sub_account_detail_edit'    => 0,
        'sub_account_detail_delete'  => 0,

        // Category (Workspace configuration - disabled for invited members)
        'category_view'              => 0,
        'category_add'               => 0,
        'category_edit'              => 0,
        'category_delete'            => 0,

        // Transfer (Permitted operations)
        'transfer_view'              => 1,
        'transfer_add'               => 1,
        'transfer_delete'            => 0,

        // Transaction (Permitted operations)
        'transaction_view'           => 1,
        'transaction_add'            => 1,
        'transaction_edit'           => 1,
        'transaction_delete'         => 0,

        // Activity Log (Disabled for invited members)
        'activity_log_view'          => 0,

        // User (Workspace administration - disabled for invited members)
        'user_view'                  => 0,
        'user_add'                   => 0,
        'user_edit'                  => 0,
        'user_delete'                => 0,

        // Only Me View (Filters records to only those created by this user)
        'only_me_view'               => 0,
    ]);
}

/**
 * Check if a specific user is the true owner of a given workspace/tenant
 */
function isUserTenantOwner($userId, $tenantId) {
    if (!$userId || !$tenantId) {
        return false;
    }
    global $conn;
    if (!$conn) {
        require_once __DIR__ . '/database.php';
    }
    try {
        $stmt = $conn->prepare("SELECT user_id FROM tenant WHERE t_id = :t_id LIMIT 1");
        $stmt->execute([':t_id' => (int)$tenantId]);
        $owner = $stmt->fetch(PDO::FETCH_ASSOC);
        return ($owner && (int)$owner['user_id'] === (int)$userId);
    } catch (Exception $e) {
        error_log("isUserTenantOwner error: " . $e->getMessage());
        return false;
    }
}

/**
 * Get all permissions for a user in a tenant.
 * Workspace owner always has all permissions enabled (1), except only_me_view which is 0.
 */
function getUserPermissions($userId = null, $tenantId = null) {
    if (!$userId && isset($_SESSION['user_id'])) {
        $userId = (int)$_SESSION['user_id'];
    }
    if (!$tenantId && isset($_SESSION['t_id'])) {
        $tenantId = (int)$_SESSION['t_id'];
    }

    if (!$userId) {
        return DEFAULT_PERMISSIONS;
    }

    global $conn;
    if (!$conn) {
        require_once __DIR__ . '/database.php';
    }

    try {
        // True owner check: only grant full owner access if user owns this specific tenant
        if ($tenantId && isUserTenantOwner($userId, $tenantId)) {
            $allPerms = DEFAULT_PERMISSIONS;
            foreach ($allPerms as $k => $v) {
                $allPerms[$k] = 1;
            }
            $allPerms['only_me_view'] = 0;
            return $allPerms;
        }

        // Query user permissions: first try exact tenant, then any workspace user was invited to
        $stmt = $conn->prepare("
            SELECT permissions 
            FROM user_permissions 
            WHERE user_id = :user_id 
              AND (
                  t_id = :t_id 
                  OR t_id IN (SELECT t_id FROM tenant_user WHERE user_id = :user_id)
              )
            ORDER BY (t_id = :t_id) DESC, up_id DESC 
            LIMIT 1
        ");
        $stmt->execute([
            ':t_id' => $tenantId ?: 0,
            ':user_id' => $userId
        ]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row && !empty($row['permissions'])) {
            $decoded = json_decode($row['permissions'], true);
            if (is_array($decoded)) {
                $merged = array_merge(DEFAULT_PERMISSIONS, $decoded);
                // Ensure view permissions for accounts and sub-accounts are always active
                // (these are controlled via account_access assignments, not UI switches)
                $merged['account_view'] = 1;
                $merged['sub_account_view'] = 1;
                $merged['sub_account_detail_view'] = 1;
                return $merged;
            }
        }
    } catch (Exception $e) {
        error_log("Error loading permissions: " . $e->getMessage());
    }

    return DEFAULT_PERMISSIONS;
}

/**
 * Look up which tenant owns a specific account
 */
function getAccountTenantId($accountId) {
    if (!$accountId) {
        return 0;
    }
    global $conn;
    if (!$conn) {
        require_once __DIR__ . '/database.php';
    }
    try {
        $stmt = $conn->prepare("SELECT t_id FROM account WHERE a_id = :a_id LIMIT 1");
        $stmt->execute([':a_id' => (int)$accountId]);
        return (int)$stmt->fetchColumn();
    } catch (Exception $e) {
        return 0;
    }
}

/**
 * Check if the currently logged-in user has permission for a specific action
 */
function canUser($permissionKey, $userId = null, $tenantId = null) {
    if (!$userId && isset($_SESSION['user_id'])) {
        $userId = (int)$_SESSION['user_id'];
    }

    // Auto-resolve tenant from active account context if not explicitly provided
    if (!$tenantId) {
        $accId = (int)($_GET['a_id'] ?? ($_POST['aId'] ?? ($_POST['a_id'] ?? 0)));
        if ($accId > 0) {
            $tenantId = getAccountTenantId($accId);
        }
    }

    if (!$tenantId && isset($_SESSION['t_id'])) {
        $tenantId = (int)$_SESSION['t_id'];
    }

    if (!$userId) {
        return false;
    }

    $perms = getUserPermissions($userId, $tenantId);

    // Viewing accounts and sub-accounts is inherent to any accessible account
    if (in_array($permissionKey, ['account_view', 'sub_account_view', 'sub_account_detail_view'], true)) {
        return true;
    }

    // only_me_view is a privacy filter / restriction
    if ($permissionKey === 'only_me_view') {
        return !empty($perms['only_me_view']) && (int)$perms['only_me_view'] === 1;
    }

    return !empty($perms[$permissionKey]) && (int)$perms[$permissionKey] === 1;
}

/**
 * Check if user is in 'Only Me' view mode
 */
function isOnlyMeMode($userId = null, $tenantId = null) {
    return canUser('only_me_view', $userId, $tenantId);
}

/**
 * Check if user can access a specific bank account
 */
function canUserAccessAccount($accountId, $userId = null, $tenantId = null) {
    if (!$userId && isset($_SESSION['user_id'])) {
        $userId = $_SESSION['user_id'];
    }
    if (!$tenantId && isset($_SESSION['t_id'])) {
        $tenantId = $_SESSION['t_id'];
    }

    if (!$userId || !$accountId) {
        return false;
    }

    $accessibleIds = getUserAccessibleAccountIds($userId, $tenantId);
    return in_array((int)$accountId, $accessibleIds, true);
}

/**
 * Get all account IDs accessible by a user (own workspace accounts + specifically shared accounts)
 */
function getUserAccessibleAccountIds($userId = null, $tenantId = null) {
    if (!$userId && isset($_SESSION['user_id'])) {
        $userId = (int)$_SESSION['user_id'];
    }
    if (!$tenantId && isset($_SESSION['t_id'])) {
        $tenantId = (int)$_SESSION['t_id'];
    }

    if (!$userId) {
        return [];
    }

    $isOwner = ($tenantId && isUserTenantOwner($userId, $tenantId)) ? 1 : 0;

    global $conn;
    if (!$conn) {
        require_once __DIR__ . '/database.php';
    }

    try {
        $stmt = $conn->prepare("
            SELECT DISTINCT a.a_id
            FROM account a
            LEFT JOIN account_access aa ON aa.a_id = a.a_id AND aa.user_id = :user_id
            WHERE a.is_deleted != '1'
              AND (
                  -- 1. Explicitly granted access via account_access (shared cards)
                  aa.has_access = 1

                  -- 2. User created this account
                  OR a.added_by = :user_id

                  -- 3. Belongs to active tenant where user is tenant owner
                  OR (:is_owner = 1 AND :t_id > 0 AND a.t_id = :t_id)

                  -- 4. Belongs to active tenant where user is an invited member and not restricted
                  OR (
                      :t_id > 0 AND a.t_id = :t_id
                      AND (
                          aa.has_access = 1
                          OR (
                              aa.has_access IS NULL
                              AND a.t_id NOT IN (SELECT t_id FROM account_access WHERE user_id = :user_id AND has_access = 0)
                          )
                      )
                  )

                  -- 5. Belongs to an invited workspace (tenant_user) and not restricted
                  OR (
                      a.t_id IN (SELECT t_id FROM tenant_user WHERE user_id = :user_id)
                      AND (
                          aa.has_access = 1
                          OR (
                              aa.has_access IS NULL
                              AND a.t_id NOT IN (SELECT t_id FROM account_access WHERE user_id = :user_id AND has_access = 0)
                          )
                      )
                  )
              )
        ");
        $stmt->execute([
            ':user_id' => $userId,
            ':t_id' => $tenantId ?: 0,
            ':is_owner' => $isOwner
        ]);
        return array_map('intval', $stmt->fetchAll(PDO::FETCH_COLUMN));
    } catch (Exception $e) {
        error_log("getUserAccessibleAccountIds error: " . $e->getMessage());
        return [];
    }
}

