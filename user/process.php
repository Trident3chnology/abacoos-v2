<?php
require_once '../global-library/database.php';
require_once '../include/functions.php';

checkUser();

$action = isset($_GET['action']) ? $_GET['action'] : '';
switch ($action) {

	case 'fetch_user':
		fetch_user_data();
		break;

	case 'check_email':
		check_email_data();
		break;

	case 'invite':
		invite_data();
		break;

	case 'delete':
		delete_data();
		break;

	case 'edit_user_permissions':
		edit_user_permissions();
		break;

	default:
		// if action is not defined or unknown
		// move to main category page
		header('Location: index.php');
}

/*
	Fetch User Data
*/
function fetch_user_data()
{
	include '../global-library/database.php';
	$userId = $_SESSION['user_id'];
	$tenantId = $_SESSION['t_id']; // single value

	header('Content-Type: application/json');

	if (!canUser('user_view')) {
		echo json_encode([]);
		exit;
	}

	if (!$tenantId) {
		echo json_encode(['error' => 'Tenant ID missing']);
		exit;
	}

	$stmt = $conn->prepare("SELECT tu.tu_id, tu.t_id, u.user_id, u.first_name, u.last_name, u.email, u.is_completed, u.profile_avatar
							FROM bs_user u
							LEFT JOIN tenant_user tu ON tu.user_id = u.user_id
							WHERE tu.t_id = :t_id
							AND u.user_id != :user_id
							AND u.is_deleted != '1'
							ORDER BY u.first_name ASC");
	$stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
	$stmt->bindValue(':t_id', $tenantId, PDO::PARAM_INT);
	$stmt->execute();
	$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
	$stmt = null;

	echo json_encode($users);
	exit;
}

/*
	Check Email Data
*/
function check_email_data()
{
	include '../global-library/database.php';
	$userId = $_SESSION['user_id'] ?? null;
	$tenantId = $_SESSION['t_id'] ?? null;

	header('Content-Type: application/json');

	$email = $_GET['email'] ?? '';
	$response = ['status' => false, 'message' => 'Email looks good!'];

	if (!$tenantId || !$email) {
		echo json_encode($response);
		exit;
	}

	$stmt = $conn->prepare("SELECT 
								t.user AS max_users,
								COUNT(DISTINCT tu.user_id) AS total_users,
								SUM(CASE 
									WHEN u.email LIKE :email AND u.is_deleted != '1' 
									THEN 1 ELSE 0 
								END) AS email_exists
							FROM tenant t
							LEFT JOIN tenant_user tu ON tu.t_id = t.t_id
							LEFT JOIN bs_user u ON u.user_id = tu.user_id
							WHERE t.t_id = :t_id
							GROUP BY t.t_id
							LIMIT 1");
	$stmt->execute([
		':email' => '%' . $email . '%',
		':t_id' => $tenantId
	]);
	$data = $stmt->fetch(PDO::FETCH_ASSOC);
	$stmt = null;

	if ($data) {
		if ($data['max_users'] != '0') {
			if ($data['total_users'] < $data['max_users']) {
				if ($data['email_exists'] > 0) {
					$response['status'] = true;
					$response['message'] = 'Email already invited.';
				}
			} else {
				$response['status'] = true;
				$response['message'] = "You've reached your subscription limit.";
			}
		}
	}

	echo json_encode($response);
	exit;
}

/*
	Invite Data
*/
function invite_data()
{
	include '../global-library/database.php';
	$userId = $_SESSION['user_id'];
	$tenantId = $_SESSION['t_id'];

	if (!canUser('user_add')) {
		echo "<script>alert('You do not have permission to invite users.'); window.history.back();</script>";
		exit;
	}

	$email = trim($_POST['email'] ?? '');

	$stmt = $conn->prepare("SELECT 
								t.user AS max_users,
								COUNT(DISTINCT tu.user_id) AS total_users,
								SUM(CASE 
									WHEN u.email LIKE :email AND u.is_deleted != '1' 
									THEN 1 ELSE 0 
								END) AS email_exists
							FROM tenant t
							LEFT JOIN tenant_user tu ON tu.t_id = t.t_id
							LEFT JOIN bs_user u ON u.user_id = tu.user_id
							WHERE t.t_id = :t_id
							GROUP BY t.t_id
							LIMIT 1");
	$stmt->execute([
		':email' => '%' . $email . '%',
		':t_id' => $tenantId
	]);
	$data = $stmt->fetch(PDO::FETCH_ASSOC);
	$stmt = null;

	if ($data) {
		if ($data['max_users'] != '0') {
			if ($data['total_users'] < $data['max_users']) {
				if ($data['email_exists'] > 0) {
					header("Location: " . WEB_ROOT . "user/?promptStatus=error&promptMessage=" . urlencode("Email already invited."));
					exit;
				}
			} else {
				header("Location: " . WEB_ROOT . "user/?promptStatus=error&promptMessage=" . urlencode("You've reached your subscription limit."));
				exit;
			}
		}
	}

	// Get inviter Name
	$gin = $conn->prepare("SELECT first_name
                        FROM bs_user 
                        WHERE user_id = :user_id 
                        AND is_deleted != '1'
                        LIMIT 1");
	$gin->execute([':user_id' => $userId]);
	$gin_data = $gin->fetch(PDO::FETCH_ASSOC);
	$gin = null;

	$inviter_name = $gin_data['first_name'];

	// Check Email
	$chk = $conn->prepare("SELECT user_id, t_id, first_name, last_name, email, is_completed
                        FROM bs_user 
                        WHERE email = :email 
                        AND is_deleted != '1'
                        LIMIT 1");
	$chk->execute([':email' => $email]);
	$user = $chk->fetch(PDO::FETCH_ASSOC);
	$chk = null;

	$firstName = $user ? ($user['first_name'] ?? '') : '';
	$lastName = $user ? ($user['last_name'] ?? '') : '';

	$keyName = ($user && (!empty($user['first_name']) || !empty($user['last_name']))) ? '<br /> Name: <b>' . htmlspecialchars(($firstName ?? '') . ' ' . ($lastName ?? ''), ENT_QUOTES, 'UTF-8') . '</b>' : '';

	// DEBUG: Log what we found
	error_log("INVITATION DEBUG - Email: $email, User exists: " . ($user ? 'YES' : 'NO'));
	if ($user) {
		error_log("INVITATION DEBUG - User ID: {$user['user_id']}, is_completed: " . ($user['is_completed'] ?? 'NULL'));
	}

	if ($user) {
		$chkUserId = $user['user_id'];
		$isCompleted = $user['is_completed'] ?? '0';
		
		// User already exists - just add them to the inviter's tenant_user (they keep their own tenant)
		// Check if already in this tenant
		$checkTU = $conn->prepare("SELECT tu_id FROM tenant_user WHERE t_id = :t_id AND user_id = :user_id LIMIT 1");
		$checkTU->execute([':t_id' => $tenantId, ':user_id' => $chkUserId]);
		$existingTU = $checkTU->fetch(PDO::FETCH_ASSOC);
		$checkTU = null;
		
		if ($existingTU) {
			header("Location: " . WEB_ROOT . "user/?promptStatus=error&promptMessage=" . urlencode("This user is already invited to your workspace."));
			exit;
		}

		// Insert Tenant User Data (cross-tenant access for card sharing)
		$itud = $conn->prepare("INSERT INTO tenant_user (t_id, user_id)
												VALUES (:t_id, :user_id)");
		$itud->bindParam(':t_id', $tenantId, PDO::PARAM_INT);
		$itud->bindParam(':user_id', $chkUserId, PDO::PARAM_INT);
		$itud->execute();

		$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
		$host = $_SERVER['HTTP_HOST'] ?? '127.0.0.1';
		
		// If user exists but hasn't completed registration, send them to register page with their uid
		if ($isCompleted == '0') {
			// Get the user's uid
			$getu = $conn->prepare("SELECT uid FROM bs_user WHERE user_id = :user_id AND is_deleted != '1' LIMIT 1");
			$getu->execute([':user_id' => $chkUserId]);
			$getu_data = $getu->fetch(PDO::FETCH_ASSOC);
			$getu = null;
			
			$existingUid = $getu_data['uid'] ?? '';
			
			// If uid doesn't exist, create one
			if (empty($existingUid)) {
				$existingUid = md5($chkUserId);
				$updateUid = $conn->prepare("UPDATE bs_user SET uid = :uid WHERE user_id = :user_id");
				$updateUid->bindParam(':uid', $existingUid, PDO::PARAM_STR);
				$updateUid->bindParam(':user_id', $chkUserId, PDO::PARAM_INT);
				$updateUid->execute();
			}
			
			$invitationUrl = $scheme . '://' . $host . WEB_ROOT . 'register?uid=' . $existingUid;
			error_log("INVITATION DEBUG - Existing user NOT completed, URL: $invitationUrl");
		} else {
			// User already has an account, send them to homepage
			$invitationUrl = $scheme . '://' . $host . WEB_ROOT;
			error_log("INVITATION DEBUG - Existing user COMPLETED, URL: $invitationUrl");
		}
	} else {
		// Insert User Data
		$iud = $conn->prepare("INSERT INTO bs_user (t_id, email, date_added, added_by, is_deleted)
        									VALUES (:t_id, :email, :date_added, :added_by, '0')");
		$iud->bindParam(':t_id', $tenantId, PDO::PARAM_INT);
		$iud->bindParam(':email', $email, PDO::PARAM_STR);
		$iud->bindParam(':date_added', $today_date1, PDO::PARAM_STR);
		$iud->bindParam(':added_by', $userId, PDO::PARAM_INT);
		$iud->execute();

		$user_id = $conn->lastInsertId();
		$uid = md5($user_id);

		// Insert Tenant User Data
		$itud = $conn->prepare("INSERT INTO tenant_user (t_id, user_id)
												VALUES (:t_id, :user_id)");
		$itud->bindParam(':t_id', $tenantId, PDO::PARAM_INT);
		$itud->bindParam(':user_id', $user_id, PDO::PARAM_INT);
		$itud->execute();

		//  Update User Data
		$sql = $conn->prepare("UPDATE bs_user 
								SET uid = :uid
								WHERE user_id = :user_id");
		$sql->bindParam(':uid', $uid, PDO::PARAM_STR);
		$sql->bindParam(':user_id', $user_id, PDO::PARAM_INT);
		$sql->execute();

		$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
		$host = $_SERVER['HTTP_HOST'] ?? '127.0.0.1';
		$invitationUrl = $scheme . '://' . $host . WEB_ROOT . 'register?uid=' . $uid;
		error_log("INVITATION DEBUG - NEW user created, URL: $invitationUrl");
	}

	$keyword = 'Email: <b>' . htmlspecialchars($email ?? '', ENT_QUOTES, 'UTF-8') . '</b> ' . $keyName;

	$log = $conn->prepare("INSERT INTO activity_log (t_id, module, action, description, action_by, log_action_date)
												VALUES (:t_id, 'User', 'Add', :description, :action_by, :log_action_date)");
	$log->bindParam(':t_id', $tenantId, PDO::PARAM_INT);
	$log->bindParam(':description', $keyword, PDO::PARAM_STR);
	$log->bindParam(':action_by', $userId, PDO::PARAM_INT);
	$log->bindParam(':log_action_date', $today_date1, PDO::PARAM_STR);
	$log->execute();

	include 'send-invitation-email.php';

	header("Location: " . WEB_ROOT . "user/?promptStatus=success&promptMessage=" . urlencode("Invitation sent to " . $email . "."));
	exit;
}

/*
	Delete Data
*/
function delete_data()
{
	include '../global-library/database.php';
	$userId = $_SESSION['user_id'] ?? 0;
	$tenantId = $_SESSION['t_id'] ?? 0;

	header('Content-Type: application/json');

	$input = json_decode(file_get_contents("php://input"), true);
	$tu_id = trim($input['tu_id'] ?? '');

	if (!$tu_id) {
		echo json_encode(['status' => false, 'message' => 'Invalid ID']);
		exit;
	}

	if (!canUser('user_delete')) {
		echo json_encode(['status' => false, 'message' => 'Access denied. You do not have permission to delete users.']);
		exit;
	}

	// Get User Details
	$gud = $conn->prepare("SELECT u.user_id, u.first_name, u.last_name, u.email
							FROM tenant_user tu
							LEFT JOIN bs_user u ON u.user_id = tu.user_id
							WHERE tu.tu_id = :tu_id
							AND u.is_deleted != '1'");
	$gud->execute([':tu_id' => $tu_id]);
	$user = $gud->fetch(PDO::FETCH_ASSOC);
	$gud = null;

	$user_id = $user['user_id'];
	$firstName = $user['first_name'] ?? null;
	$lastName = $user['last_name'] ?? null;
	$email = $user['email'] ?? null;

	$keyName = ($user['first_name'] || $user['last_name']) ? '<br /> Name: <b>' . htmlspecialchars(($firstName ?? '') . ' ' . ($lastName ?? ''), ENT_QUOTES, 'UTF-8') . '</b>' : '';

	try {
		// Delete User Data
		$dud = $conn->prepare("DELETE FROM tenant_user WHERE tu_id = :tu_id");
		$dud->bindParam(':tu_id', $tu_id, PDO::PARAM_INT);
		$dud->execute();

		// Check if user still belongs to another tenant
		$guot = $conn->prepare("SELECT t_id
								FROM tenant_user
								WHERE user_id = :user_id LIMIT 1");
		$guot->execute([':user_id' => $user_id]);
		$guot_data = $guot->fetch(PDO::FETCH_ASSOC);
		$guot = null;

		$userTenantId = $guot_data['t_id'] ?? 0;

		//  Update User Data
		$uud = $conn->prepare("UPDATE bs_user 
								SET t_id = :t_id
								WHERE user_id = :user_id");
		$uud->bindParam(':t_id', $userTenantId, PDO::PARAM_STR);
		$uud->bindParam(':user_id', $user_id, PDO::PARAM_INT);
		$uud->execute();

		$keyword = 'Email: <b>' . htmlspecialchars($email ?? '', ENT_QUOTES, 'UTF-8') . '</b> ' . $keyName;

		$log = $conn->prepare("INSERT INTO activity_log (t_id, module, action, description, action_by, log_action_date)
												VALUES (:t_id, 'User', 'Delete', :description, :action_by, :log_action_date)");
		$log->bindParam(':t_id', $tenantId, PDO::PARAM_INT);
		$log->bindParam(':description', $keyword, PDO::PARAM_STR);
		$log->bindParam(':action_by', $userId, PDO::PARAM_INT);
		$log->bindParam(':log_action_date', $today_date1, PDO::PARAM_STR);
		$log->execute();

		echo json_encode(['status' => true]);

	} catch (Exception $e) {
		echo json_encode([
			'status' => false,
			'message' => $e->getMessage()
		]);
	}

	exit;
}

/*
	Edit User Profile & Access Permissions
*/
function edit_user_permissions()
{
	include '../global-library/database.php';
	header('Content-Type: application/json');

	$currentUserId = $_SESSION['user_id'] ?? 0;
	$tenantId = $_SESSION['t_id'] ?? 0;
	$isOwner = !empty($_SESSION['is_tenant_owner']) && $_SESSION['is_tenant_owner'] == 1;

	if (!$currentUserId || !$tenantId || (!canUser('user_edit') && !$isOwner)) {
		echo json_encode(['status' => false, 'message' => 'Unauthorized access. You do not have permission to edit user permissions.']);
		exit;
	}

	$targetUserId = (int)($_POST['user_id'] ?? 0);
	$tuId = (int)($_POST['tu_id'] ?? 0);

	if (!$targetUserId) {
		echo json_encode(['status' => false, 'message' => 'Invalid user ID.']);
		exit;
	}

	// Verify target user belongs to this tenant
	$stmtCheck = $conn->prepare("SELECT tu.tu_id, u.email, u.first_name, u.last_name, u.username FROM tenant_user tu JOIN bs_user u ON u.user_id = tu.user_id WHERE tu.user_id = :user_id AND tu.t_id = :t_id LIMIT 1");
	$stmtCheck->execute([':user_id' => $targetUserId, ':t_id' => $tenantId]);
	$targetData = $stmtCheck->fetch(PDO::FETCH_ASSOC);

	if (!$targetData) {
		echo json_encode(['status' => false, 'message' => 'User not found in this workspace.']);
		exit;
	}

	try {
		$conn->beginTransaction();

		// 1. Update bs_user profile only if profile fields were submitted
		if (isset($_POST['first_name']) || isset($_POST['username']) || !empty($_POST['password'])) {
			$firstName = trim($_POST['first_name'] ?? '');
			$lastName = trim($_POST['last_name'] ?? '');
			$username = trim($_POST['username'] ?? '');
			$password = trim($_POST['password'] ?? '');

			if (!empty($password)) {
				$hashedPassword = password_hash($password, PASSWORD_DEFAULT);
				$stmtUser = $conn->prepare("UPDATE bs_user SET first_name = :first_name, last_name = :last_name, username = :username, password = :password, date_modified = :now, modified_by = :mod_by WHERE user_id = :user_id");
				$stmtUser->execute([
					':first_name' => $firstName ?: ($targetData['first_name'] ?? ''),
					':last_name' => $lastName ?: ($targetData['last_name'] ?? ''),
					':username' => $username ?: ($targetData['username'] ?? ''),
					':password' => $hashedPassword,
					':now' => date('Y-m-d H:i:s'),
					':mod_by' => $currentUserId,
					':user_id' => $targetUserId
				]);
			} else if (!empty($firstName) || !empty($username)) {
				$stmtUser = $conn->prepare("UPDATE bs_user SET first_name = :first_name, last_name = :last_name, username = :username, date_modified = :now, modified_by = :mod_by WHERE user_id = :user_id");
				$stmtUser->execute([
					':first_name' => $firstName ?: ($targetData['first_name'] ?? ''),
					':last_name' => $lastName ?: ($targetData['last_name'] ?? ''),
					':username' => $username ?: ($targetData['username'] ?? ''),
					':now' => date('Y-m-d H:i:s'),
					':mod_by' => $currentUserId,
					':user_id' => $targetUserId
				]);
			}
		}

		// 2. Update Account Access
		$stmtAcc = $conn->prepare("SELECT a_id FROM account WHERE t_id = :t_id AND is_deleted != '1'");
		$stmtAcc->execute([':t_id' => $tenantId]);
		$allTenantAccounts = $stmtAcc->fetchAll(PDO::FETCH_COLUMN);

		$allowedAccounts = isset($_POST['accounts']) && is_array($_POST['accounts']) ? array_map('intval', $_POST['accounts']) : [];

		foreach ($allTenantAccounts as $aId) {
			$hasAccess = in_array((int)$aId, $allowedAccounts, true) ? 1 : 0;
			$stmtUpsertAcc = $conn->prepare("INSERT INTO account_access (t_id, a_id, user_id, has_access) 
											 VALUES (:t_id, :a_id, :user_id, :has_access)
											 ON DUPLICATE KEY UPDATE has_access = :has_access2, updated_at = NOW()");
			$stmtUpsertAcc->execute([
				':t_id' => $tenantId,
				':a_id' => $aId,
				':user_id' => $targetUserId,
				':has_access' => $hasAccess,
				':has_access2' => $hasAccess
			]);
		}

		// 3. Update Permissions
		$postedPerms = isset($_POST['permissions']) && is_array($_POST['permissions']) ? $_POST['permissions'] : [];
		$cleanPerms = [];

		$configurableKeys = [
			'transaction_view',
			'transaction_add',
			'transaction_edit',
			'transaction_delete',
			'transfer_view',
			'transfer_add',
			'transfer_delete',
		];

		foreach (DEFAULT_PERMISSIONS as $permKey => $defaultVal) {
			if (in_array($permKey, $configurableKeys, true)) {
				$cleanPerms[$permKey] = (isset($postedPerms[$permKey]) && (int)$postedPerms[$permKey] === 1) ? 1 : 0;
			} else {
				$cleanPerms[$permKey] = $defaultVal;
			}
		}

		$jsonPerms = json_encode($cleanPerms);

		$stmtPerm = $conn->prepare("INSERT INTO user_permissions (t_id, user_id, permissions)
									VALUES (:t_id, :user_id, :permissions)
									ON DUPLICATE KEY UPDATE permissions = :permissions2, updated_at = NOW()");
		$stmtPerm->execute([
			':t_id' => $tenantId,
			':user_id' => $targetUserId,
			':permissions' => $jsonPerms,
			':permissions2' => $jsonPerms
		]);

		// 4. Log to activity_log
		$logDesc = "Updated profile and access permissions for user: " . htmlspecialchars($targetData['email'], ENT_QUOTES, 'UTF-8');
		$stmtLog = $conn->prepare("INSERT INTO activity_log (t_id, module, action, description, action_by, log_action_date)
								   VALUES (:t_id, 'User', 'Update Permissions', :description, :action_by, :now)");
		$stmtLog->execute([
			':t_id' => $tenantId,
			':description' => $logDesc,
			':action_by' => $currentUserId,
			':now' => date('Y-m-d H:i:s')
		]);

		$conn->commit();

		echo json_encode([
			'status' => true,
			'message' => 'User profile and permissions updated successfully.'
		]);
	} catch (Exception $e) {
		$conn->rollBack();
		echo json_encode([
			'status' => false,
			'message' => 'Failed to save changes: ' . $e->getMessage()
		]);
	}
	exit;
}

?>