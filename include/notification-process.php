<?php
require_once __DIR__ . '/../global-library/database.php';
require_once __DIR__ . '/../include/functions.php';

header('Content-Type: application/json');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$userId = $_SESSION['user_id'] ?? null;
$tenantId = $_SESSION['t_id'] ?? null;

if (!$userId) {
    echo json_encode(['status' => false, 'message' => 'Unauthorized access. Please log in.']);
    exit;
}

if (!isset($_SESSION['read_notifications']) || !is_array($_SESSION['read_notifications'])) {
    $_SESSION['read_notifications'] = [];
}
if (!isset($_SESSION['cleared_notifications']) || !is_array($_SESSION['cleared_notifications'])) {
    $_SESSION['cleared_notifications'] = [];
}
if (!isset($_SESSION['last_read_notif_id'])) {
    $_SESSION['last_read_notif_id'] = 0;
}
if (!isset($_SESSION['cleared_until_id'])) {
    $_SESSION['cleared_until_id'] = 0;
}

$action = $_GET['action'] ?? ($_POST['action'] ?? '');

switch ($action) {
    case 'fetch_notifications':
        fetch_notifications($conn, $userId, $tenantId);
        break;

    case 'check_unread':
        check_unread($conn, $userId, $tenantId);
        break;

    case 'mark_read':
        mark_read($conn, $userId, $tenantId);
        break;

    case 'mark_all_read':
        mark_all_read($conn, $userId, $tenantId);
        break;

    case 'clear_all':
        clear_all($conn, $userId, $tenantId);
        break;

    default:
        echo json_encode(['status' => false, 'message' => 'Invalid action']);
        exit;
}

/**
 * Format relative elapsed time cleanly
 */
function time_elapsed_string($datetime, $full = false) {
    if (!$datetime || $datetime === '0000-00-00 00:00:00') return 'Just now';
    $now = new DateTime;
    try {
        $ago = new DateTime($datetime);
    } catch (Exception $e) {
        return 'Just now';
    }
    $diff = $now->diff($ago);

    $diff->w = floor($diff->d / 7);
    $diff->d -= $diff->w * 7;

    $string = [
        'y' => 'year',
        'm' => 'month',
        'w' => 'week',
        'd' => 'day',
        'h' => 'hr',
        'i' => 'min',
        's' => 'sec',
    ];
    foreach ($string as $k => &$v) {
        if ($diff->$k) {
            $v = $diff->$k . ' ' . $v . ($diff->$k > 1 ? 's' : '');
        } else {
            unset($string[$k]);
        }
    }

    if (!$full) $string = array_slice($string, 0, 1);
    return $string ? implode(', ', $string) . ' ago' : 'just now';
}

/**
 * Transform raw activity log entries into human-centric, narrative notifications
 */
function format_activity_narrative($module, $action, $rawDesc) {
    $modLower = strtolower(trim($module));
    $actLower = strtolower(trim($action));

    // Default fallbacks
    $title = ucwords($module . ' ' . $action);
    $desc = strip_tags(str_replace(['<br />', '<br>', '<br/>'], ' · ', $rawDesc));
    $theme = 'system';
    $icon = 'fa-solid fa-bell';
    $accentColor = '#64748b';

    // 1. Account module
    if ($modLower === 'account' || $modLower === 'sub-account') {
        $theme = 'account';
        $accentColor = '#3b82f6';
        $icon = 'fa-solid fa-wallet';

        // Extract account name if present
        $accountName = '';
        if (preg_match('/(?:Account Name|New Account Name):\s*<b>([^<]+)<\/b>/i', $rawDesc, $m)) {
            $accountName = trim($m[1]);
        } elseif (preg_match('/(?:Account Name|New Account Name):\s*([^<·]+)/i', $rawDesc, $m)) {
            $accountName = trim($m[1]);
        }

        if (str_contains($actLower, 'add') || str_contains($actLower, 'create')) {
            $title = 'New Account Added';
            $desc = $accountName ? "Account \"{$accountName}\" was created in your workspace." : 'A new account was created successfully.';
            $icon = 'fa-solid fa-folder-plus';
        } elseif (str_contains($actLower, 'delete') || str_contains($actLower, 'remove')) {
            $title = 'Account Removed';
            $desc = $accountName ? "Account \"{$accountName}\" was deleted from your workspace." : 'An account was removed from your workspace.';
            $icon = 'fa-solid fa-trash-can';
            $accentColor = '#ef4444';
        } elseif (str_contains($actLower, 'edit') || str_contains($actLower, 'update')) {
            $title = 'Account Updated';
            $desc = $accountName ? "Details for account \"{$accountName}\" were updated." : 'Account details were updated.';
            $icon = 'fa-solid fa-pen-to-square';
        }
    }

    // 2. Transfer module
    elseif ($modLower === 'transfer') {
        $theme = 'transfer';
        $accentColor = '#21AC4D';
        $icon = 'fa-solid fa-arrow-right-arrow-left';
        $title = 'Transfer Completed';

        // Clean up transfer string (e.g. "Transferred ₱4,000.00 from idiot to...")
        $clean = strip_tags(str_replace(['<br />', '<br>', '<br/>'], ' ', $rawDesc));
        $desc = preg_replace('/\s+/', ' ', trim($clean));
    }

    // 3. Transaction module
    elseif ($modLower === 'transaction') {
        $theme = 'transfer';
        $icon = 'fa-solid fa-receipt';
        $accentColor = '#21AC4D';

        // Extract Amount and Type
        $amount = '';
        $type = '';
        $accountName = '';

        if (preg_match('/Amount:\s*<b>([^<]+)<\/b>/i', $rawDesc, $m)) {
            $amount = trim($m[1]);
        }
        if (preg_match('/Type:\s*<b>([^<]+)<\/b>/i', $rawDesc, $m)) {
            $type = trim($m[1]);
        }
        if (preg_match('/Account Name:\s*<b>([^<]+)<\/b>/i', $rawDesc, $m)) {
            $accountName = trim($m[1]);
        }

        $isIncome = (str_contains(strtoupper($type), 'IN') || str_contains(strtoupper($type), 'DEBIT'));

        if ($isIncome) {
            $title = 'Funds Received';
            $desc = $amount ? "Received ₱{$amount}" . ($accountName ? " into {$accountName}" : '') . "." : 'Funds were added to your account.';
            $icon = 'fa-solid fa-arrow-down';
            $accentColor = '#21AC4D';
        } else {
            $title = 'Payment Recorded';
            $desc = $amount ? "Expense of ₱{$amount}" . ($accountName ? " from {$accountName}" : '') . "." : 'A payment was recorded.';
            $icon = 'fa-solid fa-arrow-up';
            $accentColor = '#f59e0b';
        }
    }

    // 4. User & Security module
    elseif ($modLower === 'user') {
        $theme = 'security';
        $accentColor = '#8b5cf6';
        $icon = 'fa-solid fa-user-shield';

        if (str_contains($actLower, 'security') || str_contains($actLower, 'password')) {
            $title = 'Security Credentials Updated';
            $desc = 'Your account password was securely changed.';
            $icon = 'fa-solid fa-key';
        } elseif (str_contains($actLower, 'profile')) {
            $title = 'Profile Details Updated';
            $desc = 'Your personal profile information was updated.';
            $icon = 'fa-solid fa-user-check';
        } else {
            $title = 'User Activity';
            $desc = strip_tags($rawDesc);
        }
    }

    // 5. Category module
    elseif ($modLower === 'category') {
        $theme = 'category';
        $accentColor = '#f59e0b';
        $icon = 'fa-solid fa-tags';
        $title = 'Category Updated';
        $desc = strip_tags($rawDesc);
    }

    // Truncate cleanly if too long
    if (mb_strlen($desc) > 140) {
        $desc = mb_substr($desc, 0, 137) . '...';
    }

    return [
        'title' => $title,
        'description' => $desc,
        'theme' => $theme,
        'icon' => $icon,
        'accent_color' => $accentColor
    ];
}

/**
 * Check if the dedicated 'notifications' table exists in the database
 */
function table_exists($conn, $tableName) {
    try {
        $result = $conn->query("SHOW TABLES LIKE '{$tableName}'");
        return $result && $result->rowCount() > 0;
    } catch (Exception $e) {
        return false;
    }
}

/**
 * Lightweight heartbeat to check for unread notifications and latest activity ID
 */
/**
 * Ensure per-user notification state table exists for cross-session persistence
 */
function ensure_notif_state_table($conn) {
    static $checked = false;
    if ($checked) return true;
    try {
        $conn->exec("CREATE TABLE IF NOT EXISTS notification_user_state (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            t_id INT NOT NULL DEFAULT 1,
            last_read_id INT NOT NULL DEFAULT 0,
            cleared_until_id INT NOT NULL DEFAULT 0,
            read_ids_json TEXT NULL,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            UNIQUE KEY uniq_user_tenant (user_id, t_id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
        $checked = true;
        return true;
    } catch (Exception $e) {
        return false;
    }
}

/**
 * Parse comma-separated positive integer IDs
 */
function parse_notif_id_list($raw) {
    if (empty($raw)) return [];
    $parts = is_array($raw) ? $raw : explode(',', (string)$raw);
    $ids = [];
    foreach ($parts as $p) {
        $v = (int)trim((string)$p);
        if ($v > 0) $ids[$v] = $v;
    }
    return array_values($ids);
}

/**
 * Load persisted per-user notification state from database
 */
function get_user_notif_state($conn, $userId, $tenantId) {
    $state = ['last_read_id' => 0, 'cleared_until_id' => 0, 'read_ids' => []];
    $userId = (int)$userId;
    $tenantId = (int)($tenantId ?: 1);
    if ($userId <= 0 || !ensure_notif_state_table($conn)) {
        return $state;
    }
    try {
        $stmt = $conn->prepare("SELECT last_read_id, cleared_until_id, read_ids_json FROM notification_user_state WHERE user_id = :uid AND t_id = :t_id LIMIT 1");
        $stmt->execute([':uid' => $userId, ':t_id' => $tenantId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($row) {
            $state['last_read_id'] = (int)($row['last_read_id'] ?? 0);
            $state['cleared_until_id'] = (int)($row['cleared_until_id'] ?? 0);
            if (!empty($row['read_ids_json'])) {
                $decoded = json_decode($row['read_ids_json'], true);
                if (is_array($decoded)) {
                    $state['read_ids'] = parse_notif_id_list($decoded);
                }
            }
        }
    } catch (Exception $e) {}
    return $state;
}

/**
 * Persist per-user notification state to database
 */
function save_user_notif_state($conn, $userId, $tenantId, $lastReadId, $clearedUntilId, $readIds = null) {
    $userId = (int)$userId;
    $tenantId = (int)($tenantId ?: 1);
    if ($userId <= 0 || !ensure_notif_state_table($conn)) {
        return;
    }
    $lastReadId = max(0, (int)$lastReadId);
    $clearedUntilId = max(0, (int)$clearedUntilId);
    $minId = max($lastReadId, $clearedUntilId);

    try {
        if ($readIds === null) {
            $stmt = $conn->prepare("INSERT INTO notification_user_state (user_id, t_id, last_read_id, cleared_until_id)
                                    VALUES (:uid, :t_id, :last_read, :cleared_until)
                                    ON DUPLICATE KEY UPDATE
                                        last_read_id = GREATEST(last_read_id, VALUES(last_read_id)),
                                        cleared_until_id = GREATEST(cleared_until_id, VALUES(cleared_until_id))");
            $stmt->execute([
                ':uid' => $userId,
                ':t_id' => $tenantId,
                ':last_read' => $lastReadId,
                ':cleared_until' => $clearedUntilId
            ]);
        } else {
            // Keep only IDs above the watermark and cap at 200 entries
            $filtered = array_values(array_filter(parse_notif_id_list($readIds), function ($id) use ($minId) {
                return $id > $minId;
            }));
            if (count($filtered) > 200) {
                $filtered = array_slice($filtered, -200);
            }
            $json = json_encode($filtered);
            $stmt = $conn->prepare("INSERT INTO notification_user_state (user_id, t_id, last_read_id, cleared_until_id, read_ids_json)
                                    VALUES (:uid, :t_id, :last_read, :cleared_until, :read_json)
                                    ON DUPLICATE KEY UPDATE
                                        last_read_id = GREATEST(last_read_id, VALUES(last_read_id)),
                                        cleared_until_id = GREATEST(cleared_until_id, VALUES(cleared_until_id)),
                                        read_ids_json = VALUES(read_ids_json)");
            $stmt->execute([
                ':uid' => $userId,
                ':t_id' => $tenantId,
                ':last_read' => $lastReadId,
                ':cleared_until' => $clearedUntilId,
                ':read_json' => $json
            ]);
        }
    } catch (Exception $e) {}
}

function check_unread($conn, $userId, $tenantId) {
    $lastKnownId = (int)($_GET['last_known_id'] ?? 0);
    $clientLastReadId = (int)($_GET['last_read_id'] ?? 0);
    $clientClearedUntil = (int)($_GET['cleared_until_id'] ?? 0);
    $clientReadIds = parse_notif_id_list($_GET['read_ids'] ?? '');

    $tenantId = $tenantId ?: 1;
    $dbState = get_user_notif_state($conn, $userId, $tenantId);

    $effectiveLastReadId = max((int)($_SESSION['last_read_notif_id'] ?? 0), $clientLastReadId, $dbState['last_read_id']);
    $effectiveClearedUntil = max((int)($_SESSION['cleared_until_id'] ?? 0), $clientClearedUntil, $dbState['cleared_until_id']);
    $readIds = array_values(array_unique(array_merge($_SESSION['read_notifications'] ?? [], $dbState['read_ids'], $clientReadIds)));

    $_SESSION['last_read_notif_id'] = $effectiveLastReadId;
    $_SESSION['cleared_until_id'] = $effectiveClearedUntil;
    $_SESSION['read_notifications'] = $readIds;

    // Release session lock immediately so concurrent navigation requests never wait
    session_write_close();

    if ($clientLastReadId > $dbState['last_read_id'] || $clientClearedUntil > $dbState['cleared_until_id'] || !empty(array_diff($clientReadIds, $dbState['read_ids']))) {
        save_user_notif_state($conn, $userId, $tenantId, $effectiveLastReadId, $effectiveClearedUntil, $readIds);
    }

    $effectiveMinId = max($effectiveLastReadId, $effectiveClearedUntil);

    try {
        $usedNotifTable = false;
        $latestId = 0;
        $unreadCount = 0;

        if (table_exists($conn, 'notifications')) {
            $stmtTotal = $conn->prepare("SELECT COUNT(*) FROM notifications WHERE (t_id = :t_id OR t_id = 0) AND (user_id = :uid OR user_id = 0)");
            $stmtTotal->execute([':t_id' => $tenantId, ':uid' => $userId]);
            if ((int)$stmtTotal->fetchColumn() > 0) {
                $usedNotifTable = true;
                $params = [':t_id' => $tenantId, ':uid' => $userId, ':min_id' => $effectiveMinId];
                $excludeSql = '';
                $aboveMinRead = array_values(array_filter($readIds, function ($id) use ($effectiveMinId) {
                    return $id > $effectiveMinId;
                }));
                if (!empty($aboveMinRead)) {
                    $phs = [];
                    foreach ($aboveMinRead as $idx => $rId) {
                        $k = ':rid_' . $idx;
                        $phs[] = $k;
                        $params[$k] = (int)$rId;
                    }
                    $excludeSql = " AND id NOT IN (" . implode(',', $phs) . ")";
                }

                $stmtLatest = $conn->prepare("SELECT MAX(id) FROM notifications WHERE (t_id = :t_id OR t_id = 0) AND (user_id = :uid OR user_id = 0)");
                $stmtLatest->execute([':t_id' => $tenantId, ':uid' => $userId]);
                $latestId = (int)$stmtLatest->fetchColumn();

                $stmt = $conn->prepare("SELECT COUNT(*) AS unread_count 
                                        FROM notifications 
                                        WHERE (t_id = :t_id OR t_id = 0) 
                                          AND (user_id = :uid OR user_id = 0)
                                          AND is_read = 0
                                          AND id > :min_id" . $excludeSql);
                $stmt->execute($params);
                $unreadCount = (int)$stmt->fetchColumn();
            }
        }

        if (!$usedNotifTable) {
            // Activity log check
            $stmt = $conn->prepare("SELECT MAX(id) AS latest_id FROM activity_log WHERE t_id = :t_id");
            $stmt->execute([':t_id' => $tenantId]);
            $latestId = (int)$stmt->fetchColumn();

            $params = [':t_id' => $tenantId, ':min_id' => $effectiveMinId];
            $excludeSql = '';
            $aboveMinRead = array_values(array_filter($readIds, function ($id) use ($effectiveMinId) {
                return $id > $effectiveMinId;
            }));
            if (!empty($aboveMinRead)) {
                $phs = [];
                foreach ($aboveMinRead as $idx => $rId) {
                    $k = ':rid_' . $idx;
                    $phs[] = $k;
                    $params[$k] = (int)$rId;
                }
                $excludeSql = " AND id NOT IN (" . implode(',', $phs) . ")";
            }

            $stmtCount = $conn->prepare("SELECT COUNT(*) FROM activity_log WHERE t_id = :t_id AND id > :min_id" . $excludeSql);
            $stmtCount->execute($params);
            $unreadCount = (int)$stmtCount->fetchColumn();
        }

        echo json_encode([
            'status' => true,
            'latest_id' => $latestId,
            'unread_count' => $unreadCount,
            'last_read_id' => $effectiveLastReadId,
            'cleared_until_id' => $effectiveClearedUntil,
            'has_new' => ($lastKnownId > 0 && $latestId > $lastKnownId)
        ]);
    } catch (Exception $e) {
        echo json_encode([
            'status' => false,
            'message' => $e->getMessage()
        ]);
    }
    exit;
}

/**
 * Fetch notifications from dedicated 'notifications' table or fall back gracefully to 'activity_log'
 */
function fetch_notifications($conn, $userId, $tenantId) {
    $cleared = $_SESSION['cleared_notifications'] ?? [];
    $tenantId = $tenantId ?: 1;

    $clientLastReadId = (int)($_GET['last_read_id'] ?? ($_POST['last_read_id'] ?? 0));
    $clientClearedUntil = (int)($_GET['cleared_until_id'] ?? ($_POST['cleared_until_id'] ?? 0));
    $clientReadIds = parse_notif_id_list($_GET['read_ids'] ?? ($_POST['read_ids'] ?? ''));

    $dbState = get_user_notif_state($conn, $userId, $tenantId);

    $effectiveLastReadId = max((int)($_SESSION['last_read_notif_id'] ?? 0), $clientLastReadId, $dbState['last_read_id']);
    $effectiveClearedUntil = max((int)($_SESSION['cleared_until_id'] ?? 0), $clientClearedUntil, $dbState['cleared_until_id']);
    $readIds = array_values(array_unique(array_merge($_SESSION['read_notifications'] ?? [], $dbState['read_ids'], $clientReadIds)));

    $_SESSION['last_read_notif_id'] = $effectiveLastReadId;
    $_SESSION['cleared_until_id'] = $effectiveClearedUntil;
    $_SESSION['read_notifications'] = $readIds;

    // Release session lock before running database queries
    session_write_close();

    if ($clientLastReadId > $dbState['last_read_id'] || $clientClearedUntil > $dbState['cleared_until_id'] || !empty(array_diff($clientReadIds, $dbState['read_ids']))) {
        save_user_notif_state($conn, $userId, $tenantId, $effectiveLastReadId, $effectiveClearedUntil, $readIds);
    }

    $limit = isset($_GET['limit']) ? max(1, min(100, (int)$_GET['limit'])) : 40;

    $notifications = [];
    $unreadCount = 0;

    $hasNotifTable = table_exists($conn, 'notifications');

    if ($hasNotifTable) {
        $stmt = $conn->prepare("SELECT id, t_id, user_id, module, action, title, message AS description, 
                                       icon, theme, is_read, created_at
                                FROM notifications
                                WHERE (t_id = :t_id OR t_id = 0) 
                                  AND (user_id = :uid OR user_id = 0)
                                  AND id > :cleared_until
                                ORDER BY created_at DESC, id DESC
                                LIMIT " . (int)$limit);
        $stmt->execute([
            ':t_id' => $tenantId ?: 1,
            ':uid' => $userId,
            ':cleared_until' => $effectiveClearedUntil
        ]);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if (!empty($rows)) {
            $latestId = 0;
            foreach ($rows as $row) {
                $id = (int)$row['id'];
                if ($id > $latestId) $latestId = $id;
                if (in_array($id, $cleared)) continue;

                $isRead = ($row['is_read'] == 1) || ($id <= $effectiveLastReadId) || in_array($id, $readIds);
                if (!$isRead) $unreadCount++;

                $narrative = format_activity_narrative($row['module'], $row['action'], $row['description']);

                $notifications[] = [
                    'id' => $id,
                    'module' => $row['module'],
                    'action' => $row['action'],
                    'title' => !empty($row['title']) ? $row['title'] : $narrative['title'],
                    'description' => !empty($row['description']) ? $row['description'] : $narrative['description'],
                    'date' => $row['created_at'],
                    'time_ago' => time_elapsed_string($row['created_at']),
                    'is_read' => $isRead,
                    'theme' => !empty($row['theme']) ? $row['theme'] : $narrative['theme'],
                    'icon' => !empty($row['icon']) ? $row['icon'] : $narrative['icon'],
                    'accent_color' => $narrative['accent_color']
                ];
            }

            echo json_encode([
                'status' => true,
                'source' => 'notifications_table',
                'unread_count' => $unreadCount,
                'total_count' => count($notifications),
                'latest_id' => $latestId,
                'last_read_id' => $effectiveLastReadId,
                'cleared_until_id' => $effectiveClearedUntil,
                'notifications' => $notifications
            ]);
            exit;
        }
    }

    // Graceful fallback to activity_log table
    $params = [
        ':t_id' => $tenantId ?: 1,
        ':cleared_until' => $effectiveClearedUntil
    ];
    $clearedSql = " AND al.id > :cleared_until ";
    if (!empty($cleared)) {
        $placeholders = [];
        foreach ($cleared as $idx => $cId) {
            $pKey = ':clear_' . $idx;
            $placeholders[] = $pKey;
            $params[$pKey] = (int)$cId;
        }
        $clearedSql .= " AND al.id NOT IN (" . implode(',', $placeholders) . ") ";
    }

    // Query total activity count for accurate badges/stats
    $countStmt = $conn->prepare("SELECT COUNT(*) FROM activity_log al WHERE al.t_id = :t_id $clearedSql");
    $countStmt->execute($params);
    $totalCount = (int)$countStmt->fetchColumn();

    $stmt = $conn->prepare("SELECT al.id, al.module, al.action, al.description, al.action_by, al.log_action_date,
                                   u.first_name, u.last_name
                            FROM activity_log al
                            LEFT JOIN bs_user u ON al.action_by = u.user_id
                            WHERE al.t_id = :t_id $clearedSql
                            ORDER BY al.log_action_date DESC, al.id DESC
                            LIMIT " . (int)$limit);
    $stmt->execute($params);
    $logs = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $latestId = 0;
    foreach ($logs as $log) {
        $id = (int)$log['id'];
        if ($id > $latestId) $latestId = $id;

        $isRead = ($id <= $effectiveLastReadId) || in_array($id, $readIds);
        if (!$isRead) {
            $unreadCount++;
        }

        $module = $log['module'] ?: 'System';
        $act = $log['action'] ?: 'Alert';
        $actorName = trim(($log['first_name'] ?? '') . ' ' . ($log['last_name'] ?? '')) ?: 'System';

        $narrative = format_activity_narrative($module, $act, $log['description']);

        $notifications[] = [
            'id' => $id,
            'module' => $module,
            'action' => $act,
            'title' => $narrative['title'],
            'description' => $narrative['description'],
            'actor' => $actorName,
            'date' => $log['log_action_date'],
            'time_ago' => time_elapsed_string($log['log_action_date']),
            'is_read' => $isRead,
            'theme' => $narrative['theme'],
            'icon' => $narrative['icon'],
            'accent_color' => $narrative['accent_color']
        ];
    }

    echo json_encode([
        'status' => true,
        'source' => 'activity_log_table',
        'unread_count' => $unreadCount,
        'total_count' => $totalCount,
        'latest_id' => $latestId,
        'last_read_id' => $effectiveLastReadId,
        'cleared_until_id' => $effectiveClearedUntil,
        'notifications' => $notifications
    ]);
    exit;
}

/**
 * Mark a single notification as read
 */
function mark_read($conn, $userId, $tenantId) {
    $tenantId = $tenantId ?: 1;
    $id = (int)($_POST['id'] ?? ($_GET['id'] ?? 0));
    if ($id > 0) {
        if (!in_array($id, $_SESSION['read_notifications'])) {
            $_SESSION['read_notifications'][] = $id;
        }

        $dbState = get_user_notif_state($conn, $userId, $tenantId);
        $mergedReadIds = array_values(array_unique(array_merge($dbState['read_ids'], $_SESSION['read_notifications'], [$id])));
        $effectiveLastRead = max((int)($_SESSION['last_read_notif_id'] ?? 0), $dbState['last_read_id']);
        $effectiveCleared = max((int)($_SESSION['cleared_until_id'] ?? 0), $dbState['cleared_until_id']);
        save_user_notif_state($conn, $userId, $tenantId, $effectiveLastRead, $effectiveCleared, $mergedReadIds);

        if (table_exists($conn, 'notifications')) {
            try {
                $stmt = $conn->prepare("UPDATE notifications SET is_read = 1, read_at = NOW() WHERE id = :id AND (user_id = :uid OR user_id = 0)");
                $stmt->execute([':id' => $id, ':uid' => $userId]);
            } catch (Exception $e) {}
        }
    }
    echo json_encode(['status' => true, 'id' => $id]);
    exit;
}

/**
 * Mark all notifications as read
 */
function mark_all_read($conn, $userId, $tenantId) {
    $tenantId = $tenantId ?: 1;
    $maxId = 0;

    if (table_exists($conn, 'notifications')) {
        try {
            $stmt = $conn->prepare("UPDATE notifications SET is_read = 1, read_at = NOW() 
                                    WHERE (t_id = :t_id OR t_id = 0) AND (user_id = :uid OR user_id = 0)");
            $stmt->execute([':t_id' => $tenantId, ':uid' => $userId]);

            $stmtMax = $conn->prepare("SELECT MAX(id) FROM notifications WHERE (t_id = :t_id OR t_id = 0) AND (user_id = :uid OR user_id = 0)");
            $stmtMax->execute([':t_id' => $tenantId, ':uid' => $userId]);
            $maxId = (int)$stmtMax->fetchColumn();
        } catch (Exception $e) {}
    }

    // Also get max id from activity_log
    $stmt = $conn->prepare("SELECT MAX(id) FROM activity_log WHERE t_id = :t_id");
    $stmt->execute([':t_id' => $tenantId]);
    $actMax = (int)$stmt->fetchColumn();
    $maxId = max($maxId, $actMax);

    $_SESSION['last_read_notif_id'] = $maxId;
    $_SESSION['read_notifications'] = [];
    save_user_notif_state($conn, $userId, $tenantId, $maxId, (int)($_SESSION['cleared_until_id'] ?? 0), []);

    echo json_encode([
        'status' => true,
        'unread_count' => 0,
        'last_read_id' => $maxId
    ]);
    exit;
}

/**
 * Clear all notifications
 */
function clear_all($conn, $userId, $tenantId) {
    $tenantId = $tenantId ?: 1;
    $maxId = 0;

    if (table_exists($conn, 'notifications')) {
        try {
            $stmtMax = $conn->prepare("SELECT MAX(id) FROM notifications WHERE (t_id = :t_id OR t_id = 0) AND (user_id = :uid OR user_id = 0)");
            $stmtMax->execute([':t_id' => $tenantId, ':uid' => $userId]);
            $maxId = (int)$stmtMax->fetchColumn();
        } catch (Exception $e) {}
    }

    $stmt = $conn->prepare("SELECT MAX(id) FROM activity_log WHERE t_id = :t_id");
    $stmt->execute([':t_id' => $tenantId]);
    $actMax = (int)$stmt->fetchColumn();
    $maxId = max($maxId, $actMax);

    $_SESSION['cleared_until_id'] = $maxId;
    $_SESSION['last_read_notif_id'] = $maxId;
    $_SESSION['cleared_notifications'] = [];
    $_SESSION['read_notifications'] = [];
    save_user_notif_state($conn, $userId, $tenantId, $maxId, $maxId, []);

    echo json_encode([
        'status' => true,
        'unread_count' => 0,
        'cleared_until_id' => $maxId,
        'last_read_id' => $maxId
    ]);
    exit;
}
