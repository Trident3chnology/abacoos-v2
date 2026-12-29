<?php
require_once '../global-library/database.php';
require_once '../include/functions.php';

checkUser();

$action = isset($_GET['action']) ? $_GET['action'] : '';
switch ($action) {

	case 'categories':
		categories_data();
		break;

	case 'add_transaction':
		add_transaction_data();
		break;

	case 'fetch_account_options':
		fetch_account_options_data();
		break;

	case 'fetch_transaction':
		fetch_transaction_data();
		break;

	case 'check_add_sub_account_name':
		check_add_sub_account_name_data();
		break;

	case 'add_sub_account':
		add_sub_account_data();
		break;

	case 'check_edit_sub_account_name':
		check_edit_sub_account_name_data();
		break;

	case 'edit_sub_account':
		edit_sub_account_data();
		break;

	case 'fetch_single_transaction':
		fetch_single_transaction_data();
		break;

	case 'edit_transaction':
		edit_transaction_data();
		break;

	case 'delete_transaction':
		delete_transaction_data();
		break;

	case 'delete':
		delete_transaction_data();
		break;

	default:
		// if action is not defined or unknown
		// move to main category page
		header('Location: index.php');
}

/*
	Categories Data
*/
function categories_data()
{
	include '../global-library/database.php';
	$userId = $_SESSION['user_id'] ?? 0;
	$tenantId = $_SESSION['t_id'] ?? 0;

	header('Content-Type: application/json');

	try {
		$stmt = $conn->prepare("
			SELECT c_id, category_name 
			FROM category 
			WHERE (
			    t_id = :t_id 
			    OR t_id IN (SELECT t_id FROM tenant_user WHERE user_id = :user_id)
			)
			AND is_deleted != '1' 
			ORDER BY category_name ASC
		");
		$stmt->bindValue(':t_id', $tenantId, PDO::PARAM_INT);
		$stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
		$stmt->execute();

		$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

		echo json_encode([
			'status' => true,
			'data' => $categories
		]);
	} catch (Exception $e) {
		echo json_encode([
			'status' => false,
			'message' => $e->getMessage()
		]);
	}
}

// function upload_multi_image($inputName, $uploadDir)
// {
// 	// $dateTime = date("YmdHis");

// 	$uploadedImages = [];

// 	// Ensure the input exists before processing
// 	if (!isset($_FILES[$inputName]) || empty($_FILES[$inputName]['tmp_name'][0])) {
// 		return $uploadedImages;
// 	}

// 	$images = $_FILES[$inputName];

// 	foreach ($images['tmp_name'] as $index => $tmpName) {
// 		if (!empty($tmpName)) {
// 			$originalName = $images['name'][$index];
// 			$ext = pathinfo($images['name'][$index], PATHINFO_EXTENSION);
// 			$newFileName = md5(uniqid(rand(), true)) . "_" . date("YmdHis") . ".$ext";
// 			$filePath = $uploadDir . $newFileName;

// 			if (move_uploaded_file($tmpName, $filePath)) {
// 				$uploadedImages[] = [
// 					'original_name' => $originalName,
// 					'image' => $newFileName,
// 					'ext' => $ext
// 				];
// 			}
// 		}
// 	}

// 	return $uploadedImages;
// }

/**
 * Convert raster image file to WebP format using PHP GD
 * Supports JPEG, PNG, WEBP, GIF, BMP with alpha channel transparency preservation
 */
function convertImageToWebP($sourcePath, $destPath, $quality = 85)
{
	if (!file_exists($sourcePath)) {
		return false;
	}

	$info = @getimagesize($sourcePath);
	if (!$info) {
		return false;
	}

	$mime = $info['mime'] ?? '';
	$width = $info[0] ?? 0;
	$height = $info[1] ?? 0;
	$img = null;

	switch ($mime) {
		case 'image/jpeg':
		case 'image/jpg':
			$img = @imagecreatefromjpeg($sourcePath);
			break;
		case 'image/png':
			$img = @imagecreatefrompng($sourcePath);
			break;
		case 'image/webp':
			$img = @imagecreatefromwebp($sourcePath);
			break;
		case 'image/gif':
			$img = @imagecreatefromgif($sourcePath);
			break;
		case 'image/bmp':
		case 'image/x-ms-bmp':
			if (function_exists('imagecreatefrombmp')) {
				$img = @imagecreatefrombmp($sourcePath);
			}
			break;
		default:
			return false;
	}

	if (!$img) {
		return false;
	}

	// Proportional downscale if image exceeds max dimension (1920px) to save space and load fast
	$maxDimension = 1920;
	if ($width > $maxDimension || $height > $maxDimension) {
		if ($width >= $height) {
			$newWidth = $maxDimension;
			$newHeight = (int)round(($height / $width) * $maxDimension);
		} else {
			$newHeight = $maxDimension;
			$newWidth = (int)round(($width / $height) * $maxDimension);
		}

		$resized = imagecreatetruecolor($newWidth, $newHeight);
		imagealphablending($resized, false);
		imagesavealpha($resized, true);
		$transparent = imagecolorallocatealpha($resized, 255, 255, 255, 127);
		imagefilledrectangle($resized, 0, 0, $newWidth, $newHeight, $transparent);

		imagecopyresampled($resized, $img, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
		imagedestroy($img);
		$img = $resized;
	} else {
		// Ensure transparency is preserved
		imagepalettetotruecolor($img);
		imagealphablending($img, true);
		imagesavealpha($img, true);
	}

	$success = @imagewebp($img, $destPath, $quality);
	imagedestroy($img);

	return $success;
}

function upload_multi_image($inputName, $uploadDir)
{
	$uploadedImages = [];

	if (!isset($_FILES[$inputName]) || empty($_FILES[$inputName]['tmp_name'][0])) {
		return $uploadedImages;
	}

	if (!is_dir($uploadDir)) {
		@mkdir($uploadDir, 0755, true);
	}

	$files = $_FILES[$inputName];

	foreach ($files['tmp_name'] as $index => $tmpName) {
		if (empty($tmpName) || !is_uploaded_file($tmpName)) {
			continue;
		}

		$originalName = $files['name'][$index];
		$ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
		$baseName = md5(uniqid(rand(), true)) . "_" . date("YmdHis");

		// Convert image types to WebP
		if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'bmp', 'gif'])) {
			$webpName = $baseName . ".webp";
			$webpPath = $uploadDir . $webpName;

			$converted = convertImageToWebP($tmpName, $webpPath, 85);
			if ($converted && file_exists($webpPath)) {
				$uploadedImages[] = [
					'original_name' => $originalName,
					'image' => $webpName,
					'ext' => 'webp'
				];
				continue;
			}
		}

		// Non-image files (e.g. PDF) or fallback if conversion unsupported
		$safeExt = preg_replace('/[^a-zA-Z0-9]/', '', $ext);
		$newFileName = $baseName . "." . $safeExt;
		$filePath = $uploadDir . $newFileName;

		if (move_uploaded_file($tmpName, $filePath)) {
			$uploadedImages[] = [
				'original_name' => $originalName,
				'image' => $newFileName,
				'ext' => $safeExt
			];
		}
	}

	return $uploadedImages;
}

/*
	Add Transaction
*/
function add_transaction_data()
{
	include '../global-library/database.php';
	$userId = $_SESSION['user_id'];
	$tenantId = $_SESSION['t_id'];

	$ttType = $_POST['ttType'] ?? 0;
	$aId = $_POST['aId'] ?? 0;
	$saId = $_POST['saId'] ?? 0;

	if (!canUser('transaction_add')) {
		echo "<script>alert('You do not have permission to add transactions.'); window.history.back();</script>";
		exit;
	}

	if (!canUserAccessAccount($aId)) {
		echo "<script>alert('You do not have access to this account.'); window.history.back();</script>";
		exit;
	}

	$uploadedFiles = upload_multi_image('transactionAttachment', SRV_ROOT . 'assets/img/upload/');

	// Get Account and Sub-Account name, along with Account's tenant ID
	$gasan = $conn->prepare("SELECT sa.sub_account_name, a.account_name, a.t_id AS account_tenant_id
							FROM sub_account sa
							JOIN account a ON sa.a_id = a.a_id
							WHERE sa.sa_id = :sa_id AND sa.a_id = :a_id LIMIT 1");
	$gasan->execute([
		':sa_id' => $saId,
		':a_id' => $aId
	]);
	$gasan_data = $gasan->fetch(PDO::FETCH_ASSOC);
	$gasan = null;

	// Target tenant is the owner tenant of the account (important for shared accounts)
	$targetTenantId = !empty($gasan_data['account_tenant_id']) ? (int)$gasan_data['account_tenant_id'] : (int)$tenantId;

	if (!canUser('transaction_add', $userId, $targetTenantId)) {
		echo "<script>alert('You do not have permission to add transactions.'); window.history.back();</script>";
		exit;
	}

	if ($ttType == 0) {
		$ttTypeLabel = 'Transaction';
		$transactionDate = date("Y-m-d", strtotime($_POST['transactionDate']));
		$transactionCategory = $_POST['transactionCategory'] ?? 0;
		$transactionDescription = trim($_POST['transactionDescription'] ?? null);
		$transactionAmount = str_replace(',', '', $_POST['transactionAmount'] ?? 0.00);
		$transactionType = $_POST['transactionType'] ?? 0;
		$transactionTypeLabel = ($transactionType == 1) ? 'OUT (Credit)' : 'IN (Debit)';

		// Get Category Name
		$gcn = $conn->prepare("SELECT category_name FROM category WHERE c_id = :c_id");
		$gcn->execute([
			':c_id' => $transactionCategory
		]);
		$gcn_data = $gcn->fetch(PDO::FETCH_ASSOC);
		$gcn = null;

		if (!empty($gcn_data)) {
			$categoryName = $gcn_data['category_name'];
		} else {
			$categoryName = null;
		}

		// Insert Transaction Data
		$itd = $conn->prepare("INSERT INTO transaction (t_id, a_id, sa_id, tt_date, c_id, description, type, amount, date_added, added_by)
												VALUES (:t_id, :a_id, :sa_id, :tt_date, :c_id, :description, :type, :amount, :date_added, :added_by)");
		$itd->bindParam(':t_id', $targetTenantId, PDO::PARAM_INT);
		$itd->bindParam(':a_id', $aId, PDO::PARAM_INT);
		$itd->bindParam(':sa_id', $saId, PDO::PARAM_INT);
		$itd->bindParam(':tt_date', $transactionDate, PDO::PARAM_STR);
		$itd->bindParam(':c_id', $transactionCategory, PDO::PARAM_INT);
		$itd->bindParam(':description', $transactionDescription, PDO::PARAM_STR);
		$itd->bindParam(':type', $transactionType, PDO::PARAM_STR);
		$itd->bindParam(':amount', $transactionAmount, PDO::PARAM_STR);
		$itd->bindParam(':date_added', $today_date1, PDO::PARAM_STR);
		$itd->bindParam(':added_by', $userId, PDO::PARAM_INT);
		$itd->execute();

		$transactionId = $conn->lastInsertId();

		foreach ($uploadedFiles as $file) {
			$originalName = $file['original_name'];
			$mainImage = $file['image'];
			$ext = $file['ext'];

			// echo "Uploaded: $mainImage <br>";
			$tImg = $conn->prepare("INSERT INTO transaction_img (t_id, tt_id, original_file_name, new_file_name, file_extension, date_added, added_by, is_deleted)
														VALUES (:t_id, :tt_id, :original_file_name, :new_file_name, :file_extension, :date_added, :added_by, '0')");
			$tImg->bindParam(':t_id', $targetTenantId, PDO::PARAM_INT);
			$tImg->bindParam(':tt_id', $transactionId, PDO::PARAM_INT);
			$tImg->bindParam(':original_file_name', $originalName, PDO::PARAM_STR);
			$tImg->bindParam(':new_file_name', $mainImage, PDO::PARAM_STR);
			$tImg->bindParam(':file_extension', $ext, PDO::PARAM_STR);
			$tImg->bindParam(':date_added', $today_date1, PDO::PARAM_STR);
			$tImg->bindParam(':added_by', $userId, PDO::PARAM_INT);
			$tImg->execute();
		}

		$keyword = 'Account Name: <b>' . htmlspecialchars($gasan_data['account_name'] ?? '', ENT_QUOTES, 'UTF-8') . '</b> <br />' .
			'Sub-Account Name: <b>' . htmlspecialchars($gasan_data['sub_account_name'] ?? '', ENT_QUOTES, 'UTF-8') . '</b> <br />' .
			'Date: <b>' . date("M d, Y", strtotime($transactionDate)) . '</b> <br />' .
			'Category: <b>' . htmlspecialchars($categoryName ?? '', ENT_QUOTES, 'UTF-8') . '</b> <br />' .
			'Description: <b>' . htmlspecialchars($transactionDescription ?? '', ENT_QUOTES, 'UTF-8') . '</b> <br />' .
			'Amount: <b>' . number_format($transactionAmount, 2) . '</b> <br />' .
			'Type: <b>' . htmlspecialchars($transactionTypeLabel ?? '', ENT_QUOTES, 'UTF-8') . '</b> <br />';
	} elseif ($ttType == 1) {
		$ttTypeLabel = 'Transfer';
	}

	$log = $conn->prepare("INSERT INTO activity_log (t_id, module, action, description, action_by, log_action_date)
												VALUES (:t_id, :module, 'Add', :description, :action_by, :log_action_date)");
	$log->bindParam(':t_id', $targetTenantId, PDO::PARAM_INT);
	$log->bindParam(':module', $ttTypeLabel, PDO::PARAM_STR);
	$log->bindParam(':description', $keyword, PDO::PARAM_STR);
	$log->bindParam(':action_by', $userId, PDO::PARAM_INT);
	$log->bindParam(':log_action_date', $today_date1, PDO::PARAM_STR);
	$log->execute();

	header("Location: " . WEB_ROOT . "transaction/?promptStatus=success&promptMessage=" . urlencode("$ttTypeLabel added successfully."));
	exit;
}

/*
	Fetch Account & Sub-Account Options for Dropdowns
*/
function fetch_account_options_data()
{
	include '../global-library/database.php';
	$tenantId = $_SESSION['t_id'] ?? 0;
	$userId = $_SESSION['user_id'] ?? 0;

	header('Content-Type: application/json');

	try {
		$accessibleAccounts = getUserAccessibleAccountIds($userId, $tenantId);
		if (empty($accessibleAccounts)) {
			echo json_encode(['status' => true, 'data' => []]);
			exit;
		}
		$accIn = implode(',', array_map('intval', $accessibleAccounts));

		$stmt = $conn->prepare("
			SELECT 
				a.a_id, 
				a.account_name,
				a.t_id,
				sa.sa_id,
				sa.sub_account_name,
				sa.sub_account_number
			FROM account a
			LEFT JOIN sub_account sa ON a.a_id = sa.a_id AND sa.is_deleted != '1'
			WHERE a.is_deleted != '1'
			  AND a.a_id IN ($accIn)
			ORDER BY a.account_name ASC, sa.sub_account_name ASC
		");
		$stmt->execute();
		$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

		$accountsMap = [];
		foreach ($rows as $row) {
			$aId = (int)$row['a_id'];
			if (!isset($accountsMap[$aId])) {
				$accTenant = (int)($row['t_id'] ?? 0);
				$accountsMap[$aId] = [
					'a_id' => $aId,
					'account_name' => $row['account_name'],
					'can_add' => canUser('transaction_add', $userId, $accTenant),
					'sub_accounts' => []
				];
			}
			if (!empty($row['sa_id'])) {
				$accountsMap[$aId]['sub_accounts'][] = [
					'sa_id' => $row['sa_id'],
					'sub_account_name' => $row['sub_account_name'],
					'sub_account_number' => $row['sub_account_number']
				];
			}
		}

		echo json_encode(['status' => true, 'data' => array_values($accountsMap)]);
	} catch (Exception $e) {
		echo json_encode(['status' => false, 'message' => $e->getMessage()]);
	}
	exit;
}

/*
	Fetch Transaction Data (Master Ledger with Multi-level Filters)
*/
function fetch_transaction_data()
{
	include '../global-library/database.php';
	$userId = $_SESSION['user_id'] ?? 0;
	$tenantId = $_SESSION['t_id'] ?? 0;

	$accountId = $_GET['a_id'] ?? 'all';
	$subAccountId = $_GET['sa_id'] ?? 'all';
	$typeFilter = $_GET['type'] ?? 'all';

	header('Content-Type: application/json');

	if (!canUser('transaction_view', $userId, $tenantId)) {
		echo json_encode([
			'status' => true,
			'data' => [],
			'summary' => [
				'total_inflow' => 0,
				'total_outflow' => 0,
				'net_balance' => 0
			]
		]);
		exit;
	}

	try {
		$whereClauses = [
			"t.is_deleted != '1'",
		];
		
		// Filter by accessible accounts (bidirectional: includes user's own accounts & accounts shared with them)
		$accessibleAccounts = getUserAccessibleAccountIds($userId, $tenantId);
		if (empty($accessibleAccounts)) {
			echo json_encode([
				'status' => true,
				'data' => [],
				'summary' => [
					'total_inflow' => 0,
					'total_outflow' => 0,
					'net_balance' => 0
				]
			]);
			exit;
		}
		$accIn = implode(',', array_map('intval', $accessibleAccounts));
		$whereClauses[] = "t.a_id IN ($accIn)";

		$params = [];

		if ($accountId && $accountId !== 'all') {
			if (!in_array((int)$accountId, array_map('intval', $accessibleAccounts), true)) {
				echo json_encode([
					'status' => true,
					'data' => [],
					'summary' => [
						'total_inflow' => 0,
						'total_outflow' => 0,
						'net_balance' => 0
					]
				]);
				exit;
			}
			$whereClauses[] = "t.a_id = :a_id";
			$params[':a_id'] = $accountId;
		}

		if ($subAccountId && $subAccountId !== 'all') {
			$whereClauses[] = "t.sa_id = :sa_id";
			$params[':sa_id'] = $subAccountId;
		}

		if ($typeFilter === '0') {
			$whereClauses[] = "t.type = 0";
		} elseif ($typeFilter === '1') {
			$whereClauses[] = "t.type = 1";
		} elseif ($typeFilter === 'transfer') {
			$whereClauses[] = "t.transaction_type = 1";
		}

		$whereSql = implode(' AND ', $whereClauses);

		$sql = "SELECT 
					t.tt_id, 
					t.t_id,
					t.a_id,
					a.t_id AS account_tenant_id,
					t.transaction_type, 
					t.tt_date, 
					t.c_id, 
					COALESCE(c.category_name, 'Transfer') AS category_name, 
					t.description, 
					t.type, 
					t.from_account, 
					t.to_account, 
					t.remarks, 
					t.amount,
					a.account_name,
					sa.sub_account_name
				FROM transaction t
				LEFT JOIN category c ON t.c_id = c.c_id
				LEFT JOIN sub_account sa ON t.sa_id = sa.sa_id
				LEFT JOIN account a ON t.a_id = a.a_id
				WHERE $whereSql
				ORDER BY t.tt_date ASC, t.tt_id ASC";

		$stmt = $conn->prepare($sql);
		foreach ($params as $k => $v) {
			$stmt->bindValue($k, $v, is_numeric($v) ? PDO::PARAM_INT : PDO::PARAM_STR);
		}
		$stmt->execute();
		$transactions = $stmt->fetchAll(PDO::FETCH_ASSOC);

	// Fetch attachments for these transactions
	$ttIds = array_column($transactions, 'tt_id');
	$attachmentsMap = [];
	if (!empty($ttIds)) {
		$placeholders = implode(',', array_fill(0, count($ttIds), '?'));
		$stmtImg = $conn->prepare("SELECT tt_id, ti_id, original_file_name, new_file_name, file_extension 
								   FROM transaction_img 
								   WHERE tt_id IN ($placeholders) AND is_deleted != '1' 
								   ORDER BY ti_id ASC");
		$stmtImg->execute($ttIds);
		$imgs = $stmtImg->fetchAll(PDO::FETCH_ASSOC);
		foreach ($imgs as $img) {
			$attachmentsMap[$img['tt_id']][] = [
				'ti_id' => $img['ti_id'],
				'original_name' => $img['original_file_name'],
				'file_name' => $img['new_file_name'],
				'url' => WEB_ROOT . 'assets/img/upload/' . $img['new_file_name'],
				'ext' => strtolower($img['file_extension'] ?? '')
			];
		}
	}

	$filteredTransactions = [];
	foreach ($transactions as $t) {
		$accTenant = !empty($t['account_tenant_id']) ? (int)$t['account_tenant_id'] : (int)$t['t_id'];

		// Enforce transaction_view for the account's tenant
		if (!canUser('transaction_view', $userId, $accTenant)) {
			continue;
		}

		$isTransfer = ((int)($t['transaction_type'] ?? 0) === 1);
		$t['attachments'] = $attachmentsMap[$t['tt_id']] ?? [];
		$t['can_edit'] = !$isTransfer && canUser('transaction_edit', $userId, $accTenant);
		$t['can_delete'] = $isTransfer 
			? canUser('transfer_delete', $userId, $accTenant) 
			: canUser('transaction_delete', $userId, $accTenant);

		$filteredTransactions[] = $t;
	}
	$transactions = $filteredTransactions;

	// Calculate summary stats
	$totalInflow = 0;
	$totalOutflow = 0;
	foreach ($transactions as $t) {
		$amt = floatval($t['amount']);
		if ($t['type'] == 0) {
			$totalInflow += $amt;
		} else if ($t['type'] == 1) {
			$totalOutflow += $amt;
		}
	}

		echo json_encode([
			'status' => true,
			'data' => $transactions,
			'summary' => [
				'total_inflow' => $totalInflow,
				'total_outflow' => $totalOutflow,
				'net_balance' => $totalInflow - $totalOutflow
			]
		]);
	} catch (Throwable $e) {
		echo json_encode([
			'status' => false,
			'message' => $e->getMessage(),
			'data' => [],
			'summary' => [
				'total_inflow' => 0,
				'total_outflow' => 0,
				'net_balance' => 0
			]
		]);
	}
	exit;
}

/*
	Check Add Sub-Account Name Data
*/
function check_add_sub_account_name_data()
{
	include '../global-library/database.php';
	$userId = $_SESSION['user_id'] ?? null;
	$tenantId = $_SESSION['t_id'] ?? null;

	header('Content-Type: application/json');

	$addSubAccountName = $_GET['addSubAccountName'] ?? '';
	$aId = $_GET['aId'] ?? '';
	$response = ['status' => false, 'message' => 'Sub-account name looks good!'];

	if (!$tenantId || !$addSubAccountName) {
		echo json_encode($response);
		exit;
	}

	// Get Tenant Sub-Account Limits
	$gtal = $conn->prepare("SELECT sub_account FROM tenant WHERE t_id = :t_id LIMIT 1");
	$gtal->execute([':t_id' => $tenantId]);
	$tenantData = $gtal->fetch(PDO::FETCH_ASSOC);
	$gtal = null;

	$subAccLimit = $tenantData['sub_account'] ?? '0'; // 0 means unlimited

	$stmt = $conn->prepare("SELECT 
								COUNT(DISTINCT sa_id) AS total_sub_accounts,
								SUM(CASE 
									WHEN sub_account_name = :sub_account_name AND is_deleted != '1' 
									THEN 1 ELSE 0 
								END) AS sub_account_name_exists
							FROM sub_account
							WHERE a_id = :a_id AND is_deleted != '1'");
	$stmt->execute([
		':sub_account_name' => $addSubAccountName,
		':a_id' => $aId
	]);
	$data = $stmt->fetch(PDO::FETCH_ASSOC);
	$stmt = null;

	if ($data) {
		if ($subAccLimit != '0') {
			if ($data['total_sub_accounts'] < $subAccLimit) {
				if ($data['sub_account_name_exists'] > 0) {
					$response['status'] = true;
					$response['message'] = 'Sub-account name already exists.';
				}
			} else {
				$response['status'] = true;
				$response['message'] = "You've reached your subscription limit";
			}
		}
	}

	echo json_encode($response);
	exit;
}

/*
	Add Sub-Account Data
*/
function add_sub_account_data()
{
	include '../global-library/database.php';
	$userId = $_SESSION['user_id'];
	$tenantId = $_SESSION['t_id'];

	$addSubAccountName = trim($_POST['addSubAccountName'] ?? '');
	$addSubAccountNumber = $_POST['addSubAccountNumber'] ?? '';
	$aId = $_POST['aId'] ?? '';

	// Get Tenant Sub-Account Limits
	$gtal = $conn->prepare("SELECT sub_account FROM tenant WHERE t_id = :t_id LIMIT 1");
	$gtal->execute([':t_id' => $tenantId]);
	$tenantData = $gtal->fetch(PDO::FETCH_ASSOC);
	$gtal = null;

	$subAccLimit = $tenantData['sub_account'] ?? '0'; // 0 means unlimited

	$stmt = $conn->prepare("SELECT 
								COUNT(DISTINCT sa_id) AS total_sub_accounts,
								SUM(CASE 
									WHEN sub_account_name = :sub_account_name AND is_deleted != '1' 
									THEN 1 ELSE 0 
								END) AS sub_account_name_exists
							FROM sub_account
							WHERE a_id = :a_id AND is_deleted != '1'");
	$stmt->execute([
		':sub_account_name' => $addSubAccountName,
		':a_id' => $aId
	]);
	$data = $stmt->fetch(PDO::FETCH_ASSOC);
	$stmt = null;

	if ($data) {
		if ($subAccLimit != '0') {
			if ($data['total_sub_accounts'] < $subAccLimit) {
				if ($data['sub_account_name_exists'] > 0) {
					header("Location: " . WEB_ROOT . "sub-account/?promptStatus=error&promptMessage=" . urlencode("Sub-account name already exists."));
					exit;
				}
			} else {
				header("Location: " . WEB_ROOT . "sub-account/?promptStatus=error&promptMessage=" . urlencode("You've reached your subscription limit"));
				exit;
			}
		}
	}

	// Insert Sub-Account Data
	$itud = $conn->prepare("INSERT INTO sub_account (a_id, sub_account_name, sub_account_number, date_added, added_by)
											VALUES (:a_id, :sub_account_name, :sub_account_number, :date_added, :added_by)");
	$itud->bindParam(':a_id', $aId, PDO::PARAM_INT);
	$itud->bindParam(':sub_account_name', $addSubAccountName, PDO::PARAM_STR);
	$itud->bindParam(':sub_account_number', $addSubAccountNumber, PDO::PARAM_STR);
	$itud->bindParam(':date_added', $today_date1, PDO::PARAM_STR);
	$itud->bindParam(':added_by', $userId, PDO::PARAM_INT);
	$itud->execute();

	$keyword = 'Sub-Account Name: <b>' . htmlspecialchars($addSubAccountName ?? '', ENT_QUOTES, 'UTF-8') . '</b> <br />' .
		'Sub-Account Number: <b>' . htmlspecialchars($addSubAccountNumber ?? '', ENT_QUOTES, 'UTF-8') . '</b>';

	$log = $conn->prepare("INSERT INTO activity_log (t_id, module, action, description, action_by, log_action_date)
												VALUES (:t_id, 'Sub-Account', 'Add', :description, :action_by, :log_action_date)");
	$log->bindParam(':t_id', $tenantId, PDO::PARAM_INT);
	$log->bindParam(':description', $keyword, PDO::PARAM_STR);
	$log->bindParam(':action_by', $userId, PDO::PARAM_INT);
	$log->bindParam(':log_action_date', $today_date1, PDO::PARAM_STR);
	$log->execute();

	header("Location: " . WEB_ROOT . "sub-account/?promptStatus=success&promptMessage=" . urlencode("Sub-account added successfully."));
	exit;
}

/*
	Check Edit Sub-Account Name Data
*/
function check_edit_sub_account_name_data()
{
	include '../global-library/database.php';
	$userId = $_SESSION['user_id'] ?? null;
	$tenantId = $_SESSION['t_id'] ?? null;

	header('Content-Type: application/json');

	$editSubAccountName = $_GET['editSubAccountName'] ?? '';
	$saId = $_GET['saId'] ?? '';
	$aId = $_GET['aId'] ?? '';
	$response = ['status' => false, 'message' => 'Sub-account name looks good!'];

	if (!$tenantId || !$editSubAccountName || !$saId || !$aId) {
		echo json_encode($response);
		exit;
	}

	// Get Tenant Sub-Account Limits
	$gtal = $conn->prepare("SELECT sub_account FROM tenant WHERE t_id = :t_id LIMIT 1");
	$gtal->execute([':t_id' => $tenantId]);
	$tenantData = $gtal->fetch(PDO::FETCH_ASSOC);
	$gtal = null;

	$subAccLimit = $tenantData['sub_account'] ?? '0'; // 0 means unlimited

	$stmt = $conn->prepare("SELECT 
								COUNT(DISTINCT sa_id) AS total_sub_accounts,
								SUM(CASE 
									WHEN sub_account_name = :sub_account_name AND is_deleted != '1' 
									THEN 1 ELSE 0 
								END) AS sub_account_name_exists
							FROM sub_account
							WHERE sa_id != :sa_id AND a_id = :a_id AND is_deleted != '1'");
	$stmt->execute([
		':sub_account_name' => $editSubAccountName,
		':sa_id' => $saId,
		':a_id' => $aId
	]);
	$data = $stmt->fetch(PDO::FETCH_ASSOC);
	$stmt = null;

	if ($data) {
		if ($subAccLimit != '0') {
			if ($data['total_sub_accounts'] < $subAccLimit) {
				if ($data['sub_account_name_exists'] > 0) {
					$response['status'] = true;
					$response['message'] = 'Sub-account name already exists.';
				}
			} else {
				$response['status'] = true;
				$response['message'] = "You've reached your subscription limit";
			}
		}
	}

	echo json_encode($response);
	exit;
}

/*
	Edit Sub-Account Data
*/
function edit_sub_account_data()
{
	include '../global-library/database.php';
	$userId = $_SESSION['user_id'] ?? 0;
	$tenantId = $_SESSION['t_id'] ?? 0;

	$editSubAccountName = trim($_POST['editSubAccountName'] ?? '');
	$editSubAccountNumber = $_POST['editSubAccountNumber'] ?? '';
	$sa_id = ($_POST['sa_id'] ?? '');
	$aId = $_GET['aId'] ?? '';

	// Get Tenant Sub-Account Limits
	$gtal = $conn->prepare("SELECT sub_account FROM tenant WHERE t_id = :t_id LIMIT 1");
	$gtal->execute([':t_id' => $tenantId]);
	$tenantData = $gtal->fetch(PDO::FETCH_ASSOC);
	$gtal = null;

	$subAccLimit = $tenantData['sub_account'] ?? '0'; // 0 means unlimited

	$stmt = $conn->prepare("SELECT 
								COUNT(DISTINCT sa_id) AS total_sub_accounts,
								SUM(CASE 
									WHEN sub_account_name = :sub_account_name AND is_deleted != '1' 
									THEN 1 ELSE 0 
								END) AS sub_account_name_exists
							FROM sub_account
							WHERE sa_id != :sa_id AND a_id = :a_id AND is_deleted != '1'");
	$stmt->execute([
		':sub_account_name' => $editSubAccountName,
		':sa_id' => $sa_id,
		':a_id' => $aId
	]);
	$data = $stmt->fetch(PDO::FETCH_ASSOC);
	$stmt = null;

	if ($data) {
		if ($subAccLimit != '0') {
			if ($data['total_sub_accounts'] < $subAccLimit) {
				if ($data['sub_account_name_exists'] > 0) {
					header("Location: " . WEB_ROOT . "sub-account/?promptStatus=error&promptMessage=" . urlencode("Sub-account name already exists."));
					exit;
				}
			} else {
				header("Location: " . WEB_ROOT . "sub-account/?promptStatus=error&promptMessage=" . urlencode("You've reached your subscription limit"));
				exit;
			}
		}
	}

	// Get Old Sub-account Details
	$goad = $conn->prepare("SELECT sub_account_name, sub_account_number
							FROM sub_account
							WHERE sa_id = :sa_id
							AND is_deleted != '1'");
	$goad->execute([':sa_id' => $sa_id]);
	$account = $goad->fetch(PDO::FETCH_ASSOC);
	$goad = null;
	$oldSubAccountName = $account['sub_account_name'] ?? null;
	$oldSubAccountNumber = $account['sub_account_number'] ?? null;

	$keyword = 'Old Sub-account Name: <b>' . htmlspecialchars($oldSubAccountName ?? '', ENT_QUOTES, 'UTF-8') . '</b> <br />';
	$keyword .= 'Old Sub-account Number: <b>' . htmlspecialchars($oldSubAccountNumber ?? '', ENT_QUOTES, 'UTF-8') . '</b> <br />';

	//  Update Sub-account Data
	$uad = $conn->prepare("UPDATE sub_account 
							SET sub_account_name = :sub_account_name, sub_account_number = :sub_account_number
							WHERE sa_id = :sa_id");
	$uad->bindParam(':sub_account_name', $editSubAccountName, PDO::PARAM_STR);
	$uad->bindParam(':sub_account_number', $editSubAccountNumber, PDO::PARAM_STR);
	$uad->bindParam(':sa_id', $sa_id, PDO::PARAM_INT);
	$uad->execute();

	$keyword .= 'New Sub-account Name: <b>' . htmlspecialchars($editSubAccountName ?? '', ENT_QUOTES, 'UTF-8') . '</b> <br />';
	$keyword .= 'New Sub-account Number: <b>' . htmlspecialchars($editSubAccountNumber ?? '', ENT_QUOTES, 'UTF-8') . '</b>';

	$log = $conn->prepare("INSERT INTO activity_log (t_id, module, action, description, action_by, log_action_date)
												VALUES (:t_id, 'Sub-account', 'Edit', :description, :action_by, :log_action_date)");
	$log->bindParam(':t_id', $tenantId, PDO::PARAM_INT);
	$log->bindParam(':description', $keyword, PDO::PARAM_STR);
	$log->bindParam(':action_by', $userId, PDO::PARAM_INT);
	$log->bindParam(':log_action_date', $today_date1, PDO::PARAM_STR);
	$log->execute();

	header("Location: " . WEB_ROOT . "sub-account/?promptStatus=success&promptMessage=" . urlencode("Sub-account edited successfully."));
	exit;
}

/*
	Fetch Single Transaction (for Edit modal)
*/
function fetch_single_transaction_data()
{
	include '../global-library/database.php';
	$userId = $_SESSION['user_id'] ?? 0;
	$tenantId = $_SESSION['t_id'] ?? 0;

	header('Content-Type: application/json');

	$tt_id = (int)($_GET['tt_id'] ?? 0);
	if (!$tt_id) {
		echo json_encode(['status' => false, 'message' => 'Invalid transaction ID']);
		exit;
	}

	$stmt = $conn->prepare("SELECT t.tt_id, t.t_id, t.a_id, t.sa_id, t.tt_date, t.c_id, t.description, t.type, t.amount,
								   a.account_name, sa.sub_account_name, c.category_name
							FROM transaction t
							LEFT JOIN account a ON a.a_id = t.a_id
							LEFT JOIN sub_account sa ON sa.sa_id = t.sa_id
							LEFT JOIN category c ON c.c_id = t.c_id
							WHERE t.tt_id = :tt_id AND t.is_deleted != '1' LIMIT 1");
	$stmt->execute([':tt_id' => $tt_id]);
	$tx = $stmt->fetch(PDO::FETCH_ASSOC);

	if (!$tx) {
		echo json_encode(['status' => false, 'message' => 'Transaction not found or deleted']);
		exit;
	}

	// Fetch attachments
	$stmtImg = $conn->prepare("SELECT ti_id, original_file_name, new_file_name, file_extension
							   FROM transaction_img
							   WHERE tt_id = :tt_id AND is_deleted != '1'
							   ORDER BY ti_id ASC");
	$stmtImg->execute([':tt_id' => $tt_id]);
	$imgs = $stmtImg->fetchAll(PDO::FETCH_ASSOC);

	$attachments = [];
	foreach ($imgs as $img) {
		$attachments[] = [
			'ti_id' => $img['ti_id'],
			'original_name' => $img['original_file_name'],
			'file_name' => $img['new_file_name'],
			'url' => WEB_ROOT . 'assets/img/upload/' . $img['new_file_name'],
			'ext' => strtolower($img['file_extension'] ?? '')
		];
	}
	$tx['attachments'] = $attachments;

	echo json_encode(['status' => true, 'data' => $tx]);
	exit;
}

/*
	Edit Transaction Data
*/
function edit_transaction_data()
{
	include '../global-library/database.php';
	$userId = $_SESSION['user_id'] ?? 0;
	$tenantId = $_SESSION['t_id'] ?? 0;

	$isAjax = (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') 
			  || (isset($_POST['is_ajax']) && $_POST['is_ajax'] == '1');

	if (!canUser('transaction_edit')) {
		if ($isAjax) {
			header('Content-Type: application/json');
			echo json_encode(['status' => false, 'message' => 'You do not have permission to edit transactions.']);
			exit;
		}
		header("Location: index.php?promptStatus=error&promptMessage=" . urlencode("You do not have permission to edit transactions."));
		exit;
	}

	$tt_id = (int)($_POST['tt_id'] ?? 0);
	if (!$tt_id) {
		if ($isAjax) {
			header('Content-Type: application/json');
			echo json_encode(['status' => false, 'message' => 'Invalid transaction ID']);
			exit;
		}
		header("Location: index.php?error=" . urlencode("Invalid transaction ID"));
		exit;
	}

	// Fetch existing transaction
	$check = $conn->prepare("SELECT t.*, a.account_name, sa.sub_account_name 
							 FROM transaction t
							 LEFT JOIN account a ON a.a_id = t.a_id
							 LEFT JOIN sub_account sa ON sa.sa_id = t.sa_id
							 WHERE t.tt_id = :tt_id AND t.is_deleted != '1' LIMIT 1");
	$check->execute([':tt_id' => $tt_id]);
	$oldTx = $check->fetch(PDO::FETCH_ASSOC);

	if (!$oldTx) {
		if ($isAjax) {
			header('Content-Type: application/json');
			echo json_encode(['status' => false, 'message' => 'Transaction not found or already deleted']);
			exit;
		}
		header("Location: index.php?error=" . urlencode("Transaction not found"));
		exit;
	}

	if ((int)($oldTx['transaction_type'] ?? 0) === 1) {
		if ($isAjax) {
			header('Content-Type: application/json');
			echo json_encode(['status' => false, 'message' => 'Transfers cannot be edited. Delete and recreate the transfer if changes are needed.']);
			exit;
		}
		header("Location: index.php?promptStatus=error&promptMessage=" . urlencode("Transfers cannot be edited."));
		exit;
	}

	if (!canUserAccessAccount($oldTx['a_id'])) {
		if ($isAjax) {
			header('Content-Type: application/json');
			echo json_encode(['status' => false, 'message' => 'You do not have access to this account.']);
			exit;
		}
		header("Location: index.php?promptStatus=error&promptMessage=" . urlencode("You do not have access to this account."));
		exit;
	}

	$txTenantId = !empty($oldTx['t_id']) ? (int)$oldTx['t_id'] : (int)$tenantId;
	if (!canUser('transaction_edit', $userId, $txTenantId)) {
		if ($isAjax) {
			header('Content-Type: application/json');
			echo json_encode(['status' => false, 'message' => 'You do not have permission to edit transactions.']);
			exit;
		}
		header("Location: index.php?promptStatus=error&promptMessage=" . urlencode("You do not have permission to edit transactions."));
		exit;
	}

	if (!$oldTx) {
		if ($isAjax) {
			header('Content-Type: application/json');
			echo json_encode(['status' => false, 'message' => 'Transaction not found or already deleted']);
			exit;
		}
		header("Location: index.php?error=" . urlencode("Transaction not found"));
		exit;
	}

	$transactionDate = date("Y-m-d", strtotime($_POST['transactionDate'] ?? date('Y-m-d')));
	$transactionCategory = (int)($_POST['transactionCategory'] ?? 0);
	$transactionDescription = trim($_POST['transactionDescription'] ?? '');
	$transactionAmount = (float)str_replace(',', '', $_POST['transactionAmount'] ?? 0.00);
	$transactionType = (int)($_POST['transactionType'] ?? 0);
	$targetTenantId = !empty($oldTx['t_id']) ? (int)$oldTx['t_id'] : (int)$tenantId;

	// Update Transaction Record
	$stmt = $conn->prepare("UPDATE transaction 
						   SET tt_date = :tt_date,
							   c_id = :c_id,
							   description = :description,
							   type = :type,
							   amount = :amount,
							   date_modified = :date_modified,
							   modified_by = :modified_by
						   WHERE tt_id = :tt_id");
	$stmt->execute([
		':tt_date' => $transactionDate,
		':c_id' => $transactionCategory,
		':description' => $transactionDescription,
		':type' => $transactionType,
		':amount' => $transactionAmount,
		':date_modified' => $today_date1,
		':modified_by' => $userId,
		':tt_id' => $tt_id
	]);

	// Soft delete any marked attachments
	if (!empty($_POST['deleted_attachment_ids'])) {
		$delIds = explode(',', $_POST['deleted_attachment_ids']);
		foreach ($delIds as $delId) {
			$delId = (int)trim($delId);
			if ($delId > 0) {
				$delStmt = $conn->prepare("UPDATE transaction_img 
										  SET is_deleted = '1', date_deleted = :date_deleted, deleted_by = :deleted_by
										  WHERE ti_id = :ti_id AND tt_id = :tt_id");
				$delStmt->execute([
					':date_deleted' => $today_date1,
					':deleted_by' => $userId,
					':ti_id' => $delId,
					':tt_id' => $tt_id
				]);
			}
		}
	}

	// Process newly uploaded files (converts images automatically to WebP!)
	$uploadedFiles = upload_multi_image('editTransactionAttachment', SRV_ROOT . 'assets/img/upload/');
	foreach ($uploadedFiles as $file) {
		$tImg = $conn->prepare("INSERT INTO transaction_img (t_id, tt_id, original_file_name, new_file_name, file_extension, date_added, added_by, is_deleted)
								VALUES (:t_id, :tt_id, :original_file_name, :new_file_name, :file_extension, :date_added, :added_by, '0')");
		$tImg->execute([
			':t_id' => $targetTenantId,
			':tt_id' => $tt_id,
			':original_file_name' => $file['original_name'],
			':new_file_name' => $file['image'],
			':file_extension' => $file['ext'],
			':date_added' => $today_date1,
			':added_by' => $userId
		]);
	}

	// Activity Log
	$typeLabel = ($transactionType == 1) ? 'OUT (Credit)' : 'IN (Debit)';
	$keyword = 'Transaction #' . $tt_id . ' modified: Date: <b>' . $transactionDate . '</b>, Type: <b>' . $typeLabel . '</b>, Amount: <b>₱' . number_format($transactionAmount, 2) . '</b>, Desc: <b>' . htmlspecialchars($transactionDescription) . '</b>';
	$log = $conn->prepare("INSERT INTO activity_log (t_id, module, action, description, action_by, log_action_date)
						   VALUES (:t_id, 'Transaction', 'Edit', :description, :action_by, :log_action_date)");
	$log->execute([
		':t_id' => $targetTenantId,
		':description' => $keyword,
		':action_by' => $userId,
		':log_action_date' => $today_date1
	]);

	if ($isAjax) {
		header('Content-Type: application/json');
		echo json_encode(['status' => true, 'message' => 'Transaction updated successfully']);
		exit;
	}

	header("Location: index.php?promptStatus=success&promptMessage=" . urlencode("Transaction updated successfully"));
	exit;
}

/*
	Delete Transaction Data
*/
function delete_transaction_data()
{
	include '../global-library/database.php';
	$userId = $_SESSION['user_id'] ?? 0;
	$tenantId = $_SESSION['t_id'] ?? 0;

	header('Content-Type: application/json');

	$input = json_decode(file_get_contents("php://input"), true);
	$tt_id = (int)($input['tt_id'] ?? ($_POST['tt_id'] ?? 0));

	if (!$tt_id) {
		echo json_encode(['status' => false, 'message' => 'Invalid transaction ID']);
		exit;
	}

	$check = $conn->prepare("SELECT tt_id, t_id, a_id, transaction_type, description, amount, type, tt_date FROM transaction WHERE tt_id = :tt_id AND is_deleted != '1' LIMIT 1");
	$check->execute([':tt_id' => $tt_id]);
	$tx = $check->fetch(PDO::FETCH_ASSOC);

	if (!$tx) {
		echo json_encode(['status' => false, 'message' => 'Transaction not found or already deleted']);
		exit;
	}

	$txTenantId = !empty($tx['t_id']) ? (int)$tx['t_id'] : (int)$tenantId;
	$isTransfer = ((int)($tx['transaction_type'] ?? 0) === 1);
	if ($isTransfer) {
		if (!canUser('transfer_delete', $userId, $txTenantId)) {
			echo json_encode(['status' => false, 'message' => 'You do not have permission to delete transfers.']);
			exit;
		}
	} else {
		if (!canUser('transaction_delete', $userId, $txTenantId)) {
			echo json_encode(['status' => false, 'message' => 'You do not have permission to delete transactions.']);
			exit;
		}
	}

	if (!canUserAccessAccount($tx['a_id'] ?? 0)) {
		echo json_encode(['status' => false, 'message' => 'You do not have access to this account.']);
		exit;
	}

	try {
		$del = $conn->prepare("UPDATE transaction 
							   SET is_deleted = '1', date_deleted = :date_deleted, deleted_by = :deleted_by 
							   WHERE tt_id = :tt_id");
		$del->execute([
			':date_deleted' => $today_date1,
			':deleted_by' => $userId,
			':tt_id' => $tt_id
		]);

		$delImg = $conn->prepare("UPDATE transaction_img 
								  SET is_deleted = '1', date_deleted = :date_deleted, deleted_by = :deleted_by 
								  WHERE tt_id = :tt_id");
		$delImg->execute([
			':date_deleted' => $today_date1,
			':deleted_by' => $userId,
			':tt_id' => $tt_id
		]);

		$typeLabel = ($tx['type'] == 1) ? 'OUT (Credit)' : 'IN (Debit)';
		$keyword = 'Transaction #' . $tt_id . ' deleted: Date: <b>' . $tx['tt_date'] . '</b>, Type: <b>' . $typeLabel . '</b>, Amount: <b>₱' . number_format($tx['amount'], 2) . '</b>, Desc: <b>' . htmlspecialchars($tx['description'] ?? '') . '</b>';
		$log = $conn->prepare("INSERT INTO activity_log (t_id, module, action, description, action_by, log_action_date)
							   VALUES (:t_id, 'Transaction', 'Delete', :description, :action_by, :log_action_date)");
		$log->execute([
			':t_id' => $tx['t_id'] ?: $tenantId,
			':description' => $keyword,
			':action_by' => $userId,
			':log_action_date' => $today_date1
		]);

		echo json_encode(['status' => true, 'message' => 'Transaction deleted successfully']);
	} catch (Exception $e) {
		echo json_encode([
			'status' => false,
			'message' => $e->getMessage()
		]);
	}

	exit;
}

?>