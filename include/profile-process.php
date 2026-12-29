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

$action = $_GET['action'] ?? ($_POST['action'] ?? '');

switch ($action) {
    case 'fetch_profile':
        fetch_profile($conn, $userId, $tenantId);
        break;

    case 'update_profile':
        update_profile($conn, $userId, $tenantId);
        break;

    case 'update_password':
        update_password($conn, $userId, $tenantId);
        break;

    case 'update_avatar':
        update_avatar($conn, $userId, $tenantId);
        break;

    default:
        echo json_encode(['status' => false, 'message' => 'Invalid action']);
        exit;
}

function fetch_profile($conn, $userId, $tenantId) {
    $stmt = $conn->prepare("SELECT user_id, t_id, first_name, last_name, email, is_verified, is_admin, last_login, date_added
                            FROM bs_user 
                            WHERE user_id = :user_id AND is_deleted != '1'
                            LIMIT 1");
    $stmt->execute([':user_id' => $userId]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        echo json_encode(['status' => false, 'message' => 'User profile not found.']);
        exit;
    }

    $isOwner = (!empty($_SESSION['is_tenant_owner']) && $_SESSION['is_tenant_owner'] == 1);
    if (!isset($_SESSION['is_tenant_owner']) && $tenantId) {
        $stmtOwner = $conn->prepare("SELECT user_id FROM tenant WHERE t_id = :t_id LIMIT 1");
        $stmtOwner->execute([':t_id' => $tenantId]);
        $tData = $stmtOwner->fetch(PDO::FETCH_ASSOC);
        $isOwner = ($tData && $tData['user_id'] == $userId);
        $_SESSION['is_tenant_owner'] = $isOwner ? 1 : 0;
    }

    $initials = strtoupper(substr($user['first_name'] ?? 'U', 0, 1) . substr($user['last_name'] ?? '', 0, 1));
    if (!$initials) $initials = 'U';

    $roleLabel = $isOwner ? 'Workspace Owner' : (!empty($user['is_admin']) ? 'Administrator' : 'Team Member');

    echo json_encode([
        'status' => true,
        'user' => [
            'user_id' => (int)$user['user_id'],
            'first_name' => $user['first_name'] ?? '',
            'last_name' => $user['last_name'] ?? '',
            'full_name' => trim(($user['first_name'] ?? '') . ' ' . ($user['last_name'] ?? '')) ?: 'User',
            'email' => $user['email'] ?? '',
            'initials' => $initials,
            'role' => $roleLabel,
            'is_owner' => $isOwner,
            'last_login' => $user['last_login'] ? date('M d, Y · h:i A', strtotime($user['last_login'])) : 'Recent',
            'member_since' => $user['date_added'] ? date('M d, Y', strtotime($user['date_added'])) : 'Active'
        ]
    ]);
    exit;
}

function update_profile($conn, $userId, $tenantId) {
    $firstName = trim($_POST['first_name'] ?? '');
    $lastName = trim($_POST['last_name'] ?? '');
    $email = trim($_POST['email'] ?? '');

    if ($firstName === '') {
        echo json_encode(['status' => false, 'message' => 'First name cannot be empty.']);
        exit;
    }

    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['status' => false, 'message' => 'Please provide a valid email address.']);
        exit;
    }

    // Check if email already used by another active user
    $stmtCheck = $conn->prepare("SELECT user_id FROM bs_user WHERE email = :email AND user_id != :user_id AND is_deleted != '1' LIMIT 1");
    $stmtCheck->execute([':email' => $email, ':user_id' => $userId]);
    if ($stmtCheck->fetch()) {
        echo json_encode(['status' => false, 'message' => 'This email address is already in use by another member.']);
        exit;
    }

    try {
        $now = date('Y-m-d H:i:s');
        $stmtUpdate = $conn->prepare("UPDATE bs_user 
                                      SET first_name = :first_name, 
                                          last_name = :last_name, 
                                          email = :email, 
                                          date_modified = :now, 
                                          modified_by = :uid 
                                      WHERE user_id = :user_id");
        $stmtUpdate->execute([
            ':first_name' => $firstName,
            ':last_name' => $lastName,
            ':email' => $email,
            ':now' => $now,
            ':uid' => $userId,
            ':user_id' => $userId
        ]);

        // CRITICAL: Synchronize session variables immediately
        $_SESSION['first_name'] = $firstName;
        $_SESSION['last_name'] = $lastName;
        $_SESSION['email'] = $email;

        // Log to activity_log
        $fullName = trim($firstName . ' ' . $lastName);
        $desc = "User updated profile: <b>" . htmlspecialchars($fullName, ENT_QUOTES, 'UTF-8') . "</b> (" . htmlspecialchars($email, ENT_QUOTES, 'UTF-8') . ")";
        $logStmt = $conn->prepare("INSERT INTO activity_log (t_id, module, action, description, action_by, log_action_date)
                                   VALUES (:t_id, 'User', 'Profile Update', :description, :action_by, :log_action_date)");
        $logStmt->execute([
            ':t_id' => $tenantId ?: 1,
            ':description' => $desc,
            ':action_by' => $userId,
            ':log_action_date' => $now
        ]);

        $initials = strtoupper(substr($firstName, 0, 1) . substr($lastName, 0, 1));
        if (!$initials) $initials = 'U';

        echo json_encode([
            'status' => true,
            'message' => 'Profile updated successfully!',
            'first_name' => $firstName,
            'last_name' => $lastName,
            'full_name' => $fullName,
            'email' => $email,
            'initials' => $initials
        ]);
    } catch (Exception $e) {
        echo json_encode(['status' => false, 'message' => 'Database error: ' . $e->getMessage()]);
    }
    exit;
}

function update_password($conn, $userId, $tenantId) {
    $currentPassword = $_POST['current_password'] ?? '';
    $newPassword = $_POST['new_password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    if (empty($currentPassword)) {
        echo json_encode(['status' => false, 'message' => 'Current password is required.']);
        exit;
    }

    if (strlen($newPassword) < 6) {
        echo json_encode(['status' => false, 'message' => 'New password must be at least 6 characters long.']);
        exit;
    }

    if ($newPassword !== $confirmPassword) {
        echo json_encode(['status' => false, 'message' => 'New password and confirmation do not match.']);
        exit;
    }

    // Verify current password
    $stmt = $conn->prepare("SELECT password FROM bs_user WHERE user_id = :user_id LIMIT 1");
    $stmt->execute([':user_id' => $userId]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user || !password_verify($currentPassword, $user['password'])) {
        echo json_encode(['status' => false, 'message' => 'Incorrect current password.']);
        exit;
    }

    try {
        $now = date('Y-m-d H:i:s');
        $hashed = password_hash($newPassword, PASSWORD_DEFAULT);
        $stmtUpdate = $conn->prepare("UPDATE bs_user 
                                      SET password = :password, 
                                          date_modified = :now, 
                                          modified_by = :uid 
                                      WHERE user_id = :user_id");
        $stmtUpdate->execute([
            ':password' => $hashed,
            ':now' => $now,
            ':uid' => $userId,
            ':user_id' => $userId
        ]);

        // Insert into activity_log
        $desc = "User securely changed account password.";
        $logStmt = $conn->prepare("INSERT INTO activity_log (t_id, module, action, description, action_by, log_action_date)
                                   VALUES (:t_id, 'User', 'Security Update', :description, :action_by, :log_action_date)");
        $logStmt->execute([
            ':t_id' => $tenantId ?: 1,
            ':description' => $desc,
            ':action_by' => $userId,
            ':log_action_date' => $now
        ]);

        echo json_encode([
            'status' => true,
            'message' => 'Password updated successfully! Keep your new credentials secure.'
        ]);
    } catch (Exception $e) {
        echo json_encode(['status' => false, 'message' => 'Database error: ' . $e->getMessage()]);
    }
    exit;
}

function ensure_user_avatar_column($conn) {
    static $checked = false;
    if ($checked) return true;
    try {
        $stmt = $conn->query("SHOW COLUMNS FROM bs_user LIKE 'profile_avatar'");
        if (!$stmt->fetch(PDO::FETCH_ASSOC)) {
            $conn->exec("ALTER TABLE bs_user ADD COLUMN profile_avatar VARCHAR(255) NULL DEFAULT NULL");
        }
        $checked = true;
        return true;
    } catch (Exception $e) {
        return false;
    }
}

function update_avatar($conn, $userId, $tenantId) {
    ensure_user_avatar_column($conn);

    $remove = !empty($_POST['remove']) && $_POST['remove'] === '1';

    $oldAvatar = null;
    try {
        $stmtOld = $conn->prepare("SELECT profile_avatar FROM bs_user WHERE user_id = :uid LIMIT 1");
        $stmtOld->execute([':uid' => $userId]);
        $oldAvatar = $stmtOld->fetchColumn() ?: null;
    } catch (Exception $e) {}

    if ($remove) {
        try {
            $stmt = $conn->prepare("UPDATE bs_user SET profile_avatar = NULL, date_modified = :now, modified_by = :uid WHERE user_id = :user_id");
            $stmt->execute([':now' => date('Y-m-d H:i:s'), ':uid' => $userId, ':user_id' => $userId]);
            $_SESSION['profile_avatar'] = '';

            if ($oldAvatar && strpos($oldAvatar, 'assets/uploads/avatars/') === 0) {
                $oldFile = __DIR__ . '/../' . $oldAvatar;
                if (is_file($oldFile)) @unlink($oldFile);
            }

            echo json_encode(['status' => true, 'avatar' => '', 'message' => 'Profile logo reset to initials.']);
        } catch (Exception $e) {
            echo json_encode(['status' => false, 'message' => 'Failed to reset profile logo.']);
        }
        exit;
    }

    if (empty($_FILES['avatar']) || $_FILES['avatar']['error'] !== UPLOAD_ERR_OK) {
        echo json_encode(['status' => false, 'message' => 'Please select a valid image file.']);
        exit;
    }

    $file = $_FILES['avatar'];
    if ($file['size'] > 2 * 1024 * 1024) {
        echo json_encode(['status' => false, 'message' => 'Image size must be 2MB or smaller.']);
        exit;
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);
    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
        'image/gif' => 'gif'
    ];

    if (!isset($allowed[$mime])) {
        echo json_encode(['status' => false, 'message' => 'Unsupported image format. Use PNG, JPG, WEBP, or GIF.']);
        exit;
    }

    $uploadDir = __DIR__ . '/../assets/uploads/avatars';
    if (!is_dir($uploadDir) && !@mkdir($uploadDir, 0755, true)) {
        echo json_encode(['status' => false, 'message' => 'Unable to create avatar upload directory.']);
        exit;
    }

    $ext = $allowed[$mime];
    $fileName = 'user_' . (int)$userId . '_' . time() . '.' . $ext;
    $destPath = $uploadDir . '/' . $fileName;
    $relPath = 'assets/uploads/avatars/' . $fileName;

    if (!@move_uploaded_file($file['tmp_name'], $destPath)) {
        echo json_encode(['status' => false, 'message' => 'Failed to save uploaded image.']);
        exit;
    }

    try {
        $stmt = $conn->prepare("UPDATE bs_user SET profile_avatar = :avatar, date_modified = :now, modified_by = :uid WHERE user_id = :user_id");
        $stmt->execute([
            ':avatar' => $relPath,
            ':now' => date('Y-m-d H:i:s'),
            ':uid' => $userId,
            ':user_id' => $userId
        ]);
        $_SESSION['profile_avatar'] = $relPath;

        if ($oldAvatar && $oldAvatar !== $relPath && strpos($oldAvatar, 'assets/uploads/avatars/') === 0) {
            $oldFile = __DIR__ . '/../' . $oldAvatar;
            if (is_file($oldFile)) @unlink($oldFile);
        }

        echo json_encode([
            'status' => true,
            'avatar' => $relPath,
            'message' => 'Profile logo updated!'
        ]);
    } catch (Exception $e) {
        @unlink($destPath);
        echo json_encode(['status' => false, 'message' => 'Database error: ' . $e->getMessage()]);
    }
    exit;
}
