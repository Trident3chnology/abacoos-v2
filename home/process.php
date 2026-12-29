<?php
require_once '../global-library/database.php';
require_once '../include/functions.php';
require_once '../global-library/permissions.php';

checkUser();

$action = isset($_GET['action']) ? $_GET['action'] : '';
switch ($action) {

	case 'fetch_account':
		fetch_account_data();
		break;

	case 'fetch_recent_activity':
		fetch_recent_activity_data();
		break;

	case 'fetch_account_access':
		fetch_account_access_data();
		break;

	case 'toggle_account_access':
		toggle_account_access_data();
		break;

	default:
		// if action is not defined or unknown
		// move to main category page
		header('Location: index.php');
}

/*
	Fetch Account Data
*/
function fetch_account_data()
{
	include '../global-library/database.php';
	$userId = $_SESSION['user_id'];
	$tenantId = $_SESSION['t_id']; // single value

	header('Content-Type: application/json');

	$response = [];

	try {
		$accessibleAccounts = getUserAccessibleAccountIds($userId, $tenantId);
		if (empty($accessibleAccounts)) {
			$_SESSION['account_count'] = 0;
			echo json_encode([
				'status' => true,
				'data' => []
			]);
			exit;
		}

		$accIn = implode(',', array_map('intval', $accessibleAccounts));
		$isTenantOwner = ($tenantId && isUserTenantOwner($userId, $tenantId)) ? 1 : 0;

		$stmt = $conn->prepare("
			SELECT 
				a.a_id, 
				a.account_name,
				COALESCE(a.card_theme, 'default') AS card_theme,
				COALESCE((
					SELECT SUM(
						CASE 
							WHEN t.type = 0 THEN t.amount 
							WHEN t.type = 1 THEN -t.amount 
							ELSE 0 
						END
					)
					FROM sub_account sa
					LEFT JOIN transaction t ON sa.sa_id = t.sa_id AND t.is_deleted != '1'
					WHERE sa.a_id = a.a_id AND sa.is_deleted != '1'
				), 0) AS balance,
				CASE 
					WHEN (a.added_by = :user_id OR (:is_tenant_owner = 1 AND a.t_id = :t_id)) THEN 1 
					ELSE 0 
				END AS is_owner,
				CASE 
					WHEN (a.added_by != :user_id AND (:is_tenant_owner != 1 OR a.t_id != :t_id)) THEN 1 
					ELSE 0 
				END AS is_shared
			FROM account a
			WHERE a.is_deleted != '1'
			  AND a.a_id IN ($accIn)
			ORDER BY a.account_name ASC
		");
		$stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
		$stmt->bindValue(':t_id', $tenantId, PDO::PARAM_INT);
		$stmt->bindValue(':is_tenant_owner', $isTenantOwner, PDO::PARAM_INT);
		$stmt->execute();
		$response = $stmt->fetchAll(PDO::FETCH_ASSOC);
		$_SESSION['account_count'] = count($response);
		$stmt = null;

	} catch (Exception $e) {
		echo json_encode([
			'status' => false,
			'message' => $e->getMessage()
		]);
		exit;
	}

	echo json_encode([
		'status' => true,
		'data' => $response
	]);
}

/*
	Fetch Recent Activity Data for Dashboard Stream
*/
function fetch_recent_activity_data()
{
	include '../global-library/database.php';
	$tenantId = $_SESSION['t_id'];

	header('Content-Type: application/json');

	try {
		$stmt = $conn->prepare("
			SELECT 
				id,
				module,
				action,
				description,
				action_by,
				log_action_date
			FROM activity_log
			WHERE t_id = :t_id
			ORDER BY id DESC
			LIMIT 5
		");
		$stmt->bindValue(':t_id', $tenantId, PDO::PARAM_INT);
		$stmt->execute();
		$logs = $stmt->fetchAll(PDO::FETCH_ASSOC);

		echo json_encode([
			'status' => true,
			'data' => $logs
		]);
	} catch (Exception $e) {
		echo json_encode([
			'status' => false,
			'message' => $e->getMessage()
		]);
	}
}

/*
	Fetch Account Access & Team Users
*/
function fetch_account_access_data()
{
	include '../global-library/database.php';
	$tenantId = $_SESSION['t_id'] ?? null;
	$currentUserId = $_SESSION['user_id'] ?? null;
	$accountId = isset($_GET['a_id']) ? (int)$_GET['a_id'] : 0;

	header('Content-Type: application/json');

	if (!$tenantId || !$accountId) {
		echo json_encode(['status' => false, 'message' => 'Missing account or tenant information.']);
		exit;
	}

	try {
		// Verify account exists in this tenant
		$accStmt = $conn->prepare("SELECT a_id, account_name FROM account WHERE a_id = :a_id AND t_id = :t_id AND is_deleted != '1' LIMIT 1");
		$accStmt->execute([':a_id' => $accountId, ':t_id' => $tenantId]);
		$account = $accStmt->fetch(PDO::FETCH_ASSOC);

		if (!$account) {
			echo json_encode(['status' => false, 'message' => 'Account not found.']);
			exit;
		}

		// Fetch all tenant users except the owner/logged-in user
		$userStmt = $conn->prepare("
			SELECT DISTINCT 
				u.user_id, 
				u.first_name, 
				u.last_name, 
				u.email,
				u.profile_avatar,
				COALESCE(aa.has_access, 1) AS has_access
			FROM bs_user u
			LEFT JOIN tenant_user tu ON tu.user_id = u.user_id
			LEFT JOIN account_access aa ON aa.a_id = :a_id AND aa.user_id = u.user_id
			WHERE (tu.t_id = :t_id OR u.t_id = :t_id)
			  AND u.user_id != :current_user_id
			  AND u.is_deleted != '1'
			ORDER BY u.first_name ASC, u.last_name ASC
		");
		$userStmt->execute([
			':a_id' => $accountId,
			':t_id' => $tenantId,
			':current_user_id' => $currentUserId
		]);
		$users = $userStmt->fetchAll(PDO::FETCH_ASSOC);

		echo json_encode([
			'status' => true,
			'account' => $account,
			'users' => $users
		]);
	} catch (Exception $e) {
		echo json_encode([
			'status' => false,
			'message' => $e->getMessage()
		]);
	}
	exit;
}

/*
	Toggle Account Access for User
*/
function toggle_account_access_data()
{
	include '../global-library/database.php';
	$tenantId = $_SESSION['t_id'] ?? null;
	$currentUserId = $_SESSION['user_id'] ?? null;

	header('Content-Type: application/json');

	$accountId = isset($_POST['a_id']) ? (int)$_POST['a_id'] : 0;
	$targetUserId = isset($_POST['user_id']) ? (int)$_POST['user_id'] : 0;
	$hasAccess = isset($_POST['has_access']) ? (int)$_POST['has_access'] : 1;

	if (!$tenantId || !$accountId || !$targetUserId) {
		echo json_encode(['status' => false, 'message' => 'Invalid parameters.']);
		exit;
	}

	try {
		// Verify account exists in this tenant
		$accStmt = $conn->prepare("SELECT a_id, account_name FROM account WHERE a_id = :a_id AND t_id = :t_id AND is_deleted != '1' LIMIT 1");
		$accStmt->execute([':a_id' => $accountId, ':t_id' => $tenantId]);
		$account = $accStmt->fetch(PDO::FETCH_ASSOC);

		if (!$account) {
			echo json_encode(['status' => false, 'message' => 'Account not found.']);
			exit;
		}

		// Insert or update access in account_access
		$stmt = $conn->prepare("
			INSERT INTO account_access (t_id, a_id, user_id, has_access)
			VALUES (:t_id, :a_id, :user_id, :has_access)
			ON DUPLICATE KEY UPDATE has_access = :has_access_update, updated_at = NOW()
		");
		$stmt->execute([
			':t_id' => $tenantId,
			':a_id' => $accountId,
			':user_id' => $targetUserId,
			':has_access' => $hasAccess,
			':has_access_update' => $hasAccess
		]);

		echo json_encode(['status' => true, 'message' => 'Account access updated successfully.']);
	} catch (Exception $e) {
		echo json_encode(['status' => false, 'message' => $e->getMessage()]);
	}
	exit;
}
?>