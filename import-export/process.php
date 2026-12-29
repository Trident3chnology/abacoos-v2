<?php
require_once __DIR__ . '/../global-library/database.php';
require_once __DIR__ . '/../include/functions.php';

checkUser();

$action = isset($_GET['action']) ? $_GET['action'] : '';

switch ($action) {
	case 'filter_options':
		filter_options_data();
		break;

	case 'download_sample':
		download_sample_csv();
		break;

	case 'export_csv':
		export_csv_data();
		break;

	case 'preview_import':
		preview_import_csv();
		break;

	case 'process_import':
		process_import_csv();
		break;

	default:
		header('Content-Type: application/json');
		echo json_encode(['status' => false, 'message' => 'Invalid action']);
		exit;
}

/**
 * Fetch Filter Options (Accounts, Categories) for Export
 */
function filter_options_data()
{
	global $conn;
	$tenantId = $_SESSION['t_id'] ?? 0;
	$userId = $_SESSION['user_id'] ?? 0;

	header('Content-Type: application/json');

	try {
		$stmtAcc = $conn->prepare("
			SELECT DISTINCT a.a_id, a.account_name 
			FROM account a
			LEFT JOIN account_access aa ON aa.a_id = a.a_id AND aa.user_id = :user_id
			WHERE a.is_deleted != '1'
			  AND (
			      a.t_id = :t_id 
			      OR a.t_id IN (SELECT t_id FROM tenant_user WHERE user_id = :user_id)
			  )
			  AND (a.added_by = :user_id OR COALESCE(aa.has_access, 1) = 1)
			ORDER BY a.account_name ASC
		");
		$stmtAcc->bindValue(':t_id', $tenantId, PDO::PARAM_INT);
		$stmtAcc->bindValue(':user_id', $userId, PDO::PARAM_INT);
		$stmtAcc->execute();
		$accounts = $stmtAcc->fetchAll(PDO::FETCH_ASSOC);

		$stmtCat = $conn->prepare("
			SELECT c_id, category_name 
			FROM category 
			WHERE t_id = :t_id 
			AND is_deleted != '1' 
			ORDER BY category_name ASC
		");
		$stmtCat->bindValue(':t_id', $tenantId, PDO::PARAM_INT);
		$stmtCat->execute();
		$categories = $stmtCat->fetchAll(PDO::FETCH_ASSOC);

		echo json_encode([
			'status' => true,
			'accounts' => $accounts,
			'categories' => $categories
		]);
	} catch (Exception $e) {
		echo json_encode(['status' => false, 'message' => $e->getMessage()]);
	}
	exit;
}

/**
 * Download sample CSV template
 */
function download_sample_csv()
{
	$filename = 'abacoos_transactions_template.csv';

	header('Content-Type: text/csv; charset=utf-8');
	header('Content-Disposition: attachment; filename="' . $filename . '"');
	header('Pragma: no-cache');
	header('Expires: 0');

	$output = fopen('php://output', 'w');
	// UTF-8 BOM for Excel compatibility
	fputs($output, "\xEF\xBB\xBF");

	// Header row
	fputcsv($output, [
		'Date',
		'Account',
		'Sub-Account',
		'Category',
		'Type',
		'Amount',
		'Description',
		'Remarks'
	]);

	// Sample rows
	fputcsv($output, [
		date('Y-m-d'),
		'Main Bank',
		'Checking',
		'Sales Revenue',
		'IN',
		'15000.00',
		'Client payment invoice #1024',
		'Received via Online Bank Transfer'
	]);

	fputcsv($output, [
		date('Y-m-d'),
		'Main Bank',
		'Operating Expenses',
		'Office Supplies',
		'OUT',
		'2450.50',
		'Printer ink and bond paper',
		'Official Receipt #8841'
	]);

	fputcsv($output, [
		date('Y-m-d', strtotime('-1 day')),
		'Petty Cash',
		'Branch 1 Cashbox',
		'Meals & Entertainment',
		'OUT',
		'850.00',
		'Team lunch meeting',
		''
	]);

	fclose($output);
	exit;
}

/**
 * Export Transactions as CSV
 */
function export_csv_data()
{
	global $conn;
	$tenantId = $_SESSION['t_id'] ?? 0;
	$userId = $_SESSION['user_id'] ?? 0;

	$startDate = trim($_GET['start_date'] ?? '');
	$endDate = trim($_GET['end_date'] ?? '');
	$accountId = trim($_GET['a_id'] ?? 'all');
	$categoryId = trim($_GET['c_id'] ?? 'all');
	$type = trim($_GET['type'] ?? 'all');

	$whereClauses = [
		"t.is_deleted != '1'",
		"(
			(a.t_id = :t_id OR a.t_id IN (SELECT t_id FROM tenant_user WHERE user_id = :user_id))
			AND (a.added_by = :user_id OR COALESCE(aa.has_access, 1) = 1)
		)"
	];
	$params = [':t_id' => $tenantId, ':user_id' => $userId];

	if (!empty($startDate)) {
		$whereClauses[] = "SUBSTRING(t.tt_date, 1, 10) >= :start_date";
		$params[':start_date'] = $startDate;
	}
	if (!empty($endDate)) {
		$whereClauses[] = "SUBSTRING(t.tt_date, 1, 10) <= :end_date";
		$params[':end_date'] = $endDate;
	}
	if ($accountId !== 'all' && !empty($accountId)) {
		$whereClauses[] = "t.a_id = :a_id";
		$params[':a_id'] = $accountId;
	}
	if ($categoryId !== 'all' && !empty($categoryId)) {
		$whereClauses[] = "t.c_id = :c_id";
		$params[':c_id'] = $categoryId;
	}
	if ($type === '0') {
		$whereClauses[] = "t.type = 0";
	} elseif ($type === '1') {
		$whereClauses[] = "t.type = 1";
	} elseif ($type === 'transfer') {
		$whereClauses[] = "t.transaction_type = 1";
	}

	$whereSql = implode(' AND ', $whereClauses);

	$sql = "SELECT 
				SUBSTRING(t.tt_date, 1, 10) AS tt_date,
				COALESCE(a.account_name, 'Unknown Account') AS account_name,
				COALESCE(sa.sub_account_name, 'General') AS sub_account_name,
				COALESCE(c.category_name, CASE WHEN t.transaction_type = 1 THEN 'Transfer' ELSE 'Uncategorized' END) AS category_name,
				CASE 
					WHEN t.transaction_type = 1 THEN 'TRANSFER'
					WHEN t.type = 0 THEN 'IN'
					ELSE 'OUT'
				END AS tx_type,
				t.amount,
				t.description,
				t.remarks
			FROM transaction t
			LEFT JOIN category c ON t.c_id = c.c_id
			LEFT JOIN account a ON t.a_id = a.a_id
			LEFT JOIN sub_account sa ON t.sa_id = sa.sa_id
			LEFT JOIN account_access aa ON aa.a_id = a.a_id AND aa.user_id = :user_id
			WHERE $whereSql
			ORDER BY SUBSTRING(t.tt_date, 1, 10) DESC, t.tt_id DESC";

	$stmt = $conn->prepare($sql);
	foreach ($params as $k => $v) {
		$stmt->bindValue($k, $v, is_numeric($v) ? PDO::PARAM_INT : PDO::PARAM_STR);
	}
	$stmt->execute();
	$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

	$filename = 'abacoos_transactions_' . date('Ymd_His') . '.csv';

	header('Content-Type: text/csv; charset=utf-8');
	header('Content-Disposition: attachment; filename="' . $filename . '"');
	header('Pragma: no-cache');
	header('Expires: 0');

	$output = fopen('php://output', 'w');
	fputs($output, "\xEF\xBB\xBF");

	fputcsv($output, [
		'Date',
		'Account',
		'Sub-Account',
		'Category',
		'Type',
		'Amount',
		'Description',
		'Remarks'
	]);

	foreach ($rows as $r) {
		fputcsv($output, [
			$r['tt_date'],
			$r['account_name'],
			$r['sub_account_name'],
			$r['category_name'],
			$r['tx_type'],
			number_format((float)$r['amount'], 2, '.', ''),
			$r['description'] ?? '',
			$r['remarks'] ?? ''
		]);
	}

	fclose($output);
	exit;
}

/**
 * Parse & Preview CSV file upload before saving
 */
function preview_import_csv()
{
	header('Content-Type: application/json');

	if (!isset($_FILES['csv_file']) || $_FILES['csv_file']['error'] !== UPLOAD_ERR_OK) {
		echo json_encode(['status' => false, 'message' => 'Please select a valid CSV file.']);
		exit;
	}

	$fileTmp = $_FILES['csv_file']['tmp_name'];
	$fileName = $_FILES['csv_file']['name'];
	$fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

	if ($fileExt !== 'csv' && $fileExt !== 'txt') {
		echo json_encode(['status' => false, 'message' => 'Only .csv files are supported.']);
		exit;
	}

	$handle = fopen($fileTmp, 'r');
	if (!$handle) {
		echo json_encode(['status' => false, 'message' => 'Unable to read CSV file.']);
		exit;
	}

	$header = fgetcsv($handle, 2048, ',');
	if (!$header) {
		fclose($handle);
		echo json_encode(['status' => false, 'message' => 'The uploaded file is empty.']);
		exit;
	}

	// Clean UTF-8 BOM from first column header if present
	if (isset($header[0])) {
		$header[0] = preg_replace('/[\x00-\x1F\x80-\xFF]/', '', $header[0]);
	}

	$headerMap = [];
	foreach ($header as $idx => $colName) {
		$clean = strtolower(trim($colName));
		$clean = str_replace(['-', ' ', '_', '"', "'"], '', $clean);
		$headerMap[$clean] = $idx;
	}

	// Dynamic column resolution supporting both new template and legacy Abacoos export formats
	$dateCol = $headerMap['date'] ?? null;

	// In old Abacoos: Company = Account (e.g. 'trident', 'breadbox'), Account Name = Sub-Account (e.g. 'try', 'trial')
	// In new Abacoos: Account = Account, Sub-Account = Sub-Account
	if (isset($headerMap['company']) && isset($headerMap['accountname'])) {
		$accountCol = $headerMap['company'];
		$subAccountCol = $headerMap['accountname'];
	} else {
		$accountCol = $headerMap['account'] ?? ($headerMap['company'] ?? ($headerMap['accountname'] ?? null));
		$subAccountCol = $headerMap['subaccount'] ?? ($headerMap['subaccountname'] ?? ($headerMap['sub_account'] ?? null));
	}

	$accountNoCol = $headerMap['accountno'] ?? ($headerMap['accountnumber'] ?? null);
	$categoryCol = $headerMap['category'] ?? null;
	$typeCol = $headerMap['type'] ?? null;
	$amountCol = $headerMap['amount'] ?? null;
	$descCol = $headerMap['description'] ?? ($headerMap['desc'] ?? null);
	$remarksCol = $headerMap['remarks'] ?? null;
	$transferIdCol = $headerMap['transferid'] ?? null;

	if ($dateCol === null || $accountCol === null || $amountCol === null || $typeCol === null) {
		fclose($handle);
		echo json_encode([
			'status' => false,
			'message' => 'Missing required columns in CSV header. Required: Date, Account (or Company), Type, Amount.'
		]);
		exit;
	}

	$rows = [];
	$validCount = 0;
	$errorCount = 0;
	$lineNum = 1;

	while (($row = fgetcsv($handle, 2048, ',')) !== false) {
		$lineNum++;
		// Skip entirely empty rows
		if (empty(array_filter($row, fn($val) => trim($val) !== ''))) {
			continue;
		}

		$rawDate = trim($row[$dateCol] ?? '');
		$rawAccount = trim($row[$accountCol] ?? '');
		$rawSubAccount = $subAccountCol !== null ? trim($row[$subAccountCol] ?? '') : '';
		$rawAccountNo = $accountNoCol !== null ? trim($row[$accountNoCol] ?? '') : '';
		$rawCategory = $categoryCol !== null ? trim($row[$categoryCol] ?? '') : '';
		$rawType = trim($row[$typeCol] ?? '');
		$rawAmount = trim($row[$amountCol] ?? '0');
		$rawDesc = $descCol !== null ? trim($row[$descCol] ?? '') : '';
		$rawRemarks = $remarksCol !== null ? trim($row[$remarksCol] ?? '') : '';
		$rawTransferId = $transferIdCol !== null ? (int)trim($row[$transferIdCol] ?? '0') : 0;

		// Default sub-account to "General" if not provided
		if (empty($rawSubAccount)) {
			$rawSubAccount = 'General';
		}

		$rowErrors = [];

		// Validate Date
		$parsedTimestamp = strtotime($rawDate);
		if (empty($rawDate) || !$parsedTimestamp) {
			$rowErrors[] = 'Invalid date format';
			$formattedDate = $rawDate;
		} else {
			$formattedDate = date('Y-m-d', $parsedTimestamp);
		}

		// Validate Account
		if (empty($rawAccount)) {
			$rowErrors[] = 'Account is required';
		}

		// Validate Type (Supports: IN, OUT, DEBIT, CREDIT, INCOME, EXPENSE, TRANSFER)
		$normalizedType = strtoupper($rawType);
		$typeCode = 0; // 0 = IN (Debit), 1 = OUT (Credit)
		$isTransfer = ($rawTransferId > 0 || $normalizedType === 'TRANSFER');

		if (in_array($normalizedType, ['IN', 'DEBIT', 'INCOME', '0', '+'])) {
			$typeCode = 0;
			$typeLabel = $isTransfer ? 'Transfer IN' : 'IN (Income/Debit)';
		} elseif (in_array($normalizedType, ['OUT', 'CREDIT', 'EXPENSE', '1', '-'])) {
			$typeCode = 1;
			$typeLabel = $isTransfer ? 'Transfer OUT' : 'OUT (Expense/Credit)';
		} elseif ($normalizedType === 'TRANSFER') {
			$typeCode = 1;
			$typeLabel = 'Transfer';
		} else {
			$rowErrors[] = 'Unrecognized Type: ' . $rawType;
			$typeLabel = $rawType ?: 'Unknown';
		}

		// Validate Amount
		$cleanedAmount = (float)str_replace([',', '₱', '$', ' '], '', $rawAmount);
		if ($cleanedAmount <= 0) {
			$rowErrors[] = 'Amount must be greater than 0';
		}

		$isValid = empty($rowErrors);
		if ($isValid) {
			$validCount++;
		} else {
			$errorCount++;
		}

		$rows[] = [
			'line' => $lineNum,
			'date' => $formattedDate,
			'account' => $rawAccount,
			'sub_account' => $rawSubAccount,
			'sub_account_number' => $rawAccountNo,
			'category' => $rawCategory ?: 'Uncategorized',
			'type' => $typeCode,
			'transaction_type' => $isTransfer ? 1 : 0,
			'type_label' => $typeLabel,
			'amount' => $cleanedAmount,
			'amount_formatted' => '₱' . number_format($cleanedAmount, 2),
			'description' => $rawDesc,
			'remarks' => $rawRemarks,
			'is_valid' => $isValid,
			'errors' => $rowErrors
		];
	}

	fclose($handle);

	echo json_encode([
		'status' => true,
		'total_rows' => count($rows),
		'valid_count' => $validCount,
		'error_count' => $errorCount,
		'rows' => $rows
	]);
	exit;
}

/**
 * Process and commit imported transactions to database
 */
function process_import_csv()
{
	global $conn, $today_date1;
	if (empty($today_date1)) {
		$today_date1 = date('Y-m-d H:i:s');
	}

	$tenantId = $_SESSION['t_id'] ?? 0;
	$userId = $_SESSION['user_id'] ?? 0;

	header('Content-Type: application/json');

	$inputData = file_get_contents('php://input');
	$data = json_decode($inputData, true);

	$transactions = $data['transactions'] ?? [];
	$autoCreate = !empty($data['auto_create_missing']); // Automatically create accounts/categories if not exist

	if (empty($transactions) || !is_array($transactions)) {
		echo json_encode(['status' => false, 'message' => 'No valid transactions provided to import.']);
		exit;
	}

	try {
		$conn->beginTransaction();

		// Cache user's available accounts and their sub-accounts
		$stmtAcc = $conn->prepare("
			SELECT a.a_id, a.account_name, a.t_id AS acc_t_id, sa.sa_id, sa.sub_account_name
			FROM account a
			LEFT JOIN sub_account sa ON sa.a_id = a.a_id AND sa.is_deleted != '1'
			LEFT JOIN account_access aa ON aa.a_id = a.a_id AND aa.user_id = :user_id
			WHERE a.is_deleted != '1'
			  AND (
			      a.t_id = :t_id 
			      OR a.t_id IN (SELECT t_id FROM tenant_user WHERE user_id = :user_id)
			  )
			  AND (a.added_by = :user_id OR COALESCE(aa.has_access, 1) = 1)
		");
		$stmtAcc->bindValue(':t_id', $tenantId, PDO::PARAM_INT);
		$stmtAcc->bindValue(':user_id', $userId, PDO::PARAM_INT);
		$stmtAcc->execute();
		$accRows = $stmtAcc->fetchAll(PDO::FETCH_ASSOC);

		// Account maps: lowercase name => a_id, and sub-account maps
		$accountMap = [];
		$subAccountMap = []; // [a_id][lowercase_sa_name] => sa_id
		$accountTenantMap = [];

		foreach ($accRows as $r) {
			$accKey = strtolower(trim($r['account_name']));
			$accountMap[$accKey] = (int)$r['a_id'];
			$accountTenantMap[(int)$r['a_id']] = (int)$r['acc_t_id'];

			if (!empty($r['sa_id'])) {
				$saKey = strtolower(trim($r['sub_account_name']));
				$subAccountMap[(int)$r['a_id']][$saKey] = (int)$r['sa_id'];
			}
		}

		// Cache user's categories
		$stmtCat = $conn->prepare("
			SELECT c_id, category_name 
			FROM category 
			WHERE (t_id = :t_id OR t_id IN (SELECT t_id FROM tenant_user WHERE user_id = :user_id))
			  AND is_deleted != '1'
		");
		$stmtCat->bindValue(':t_id', $tenantId, PDO::PARAM_INT);
		$stmtCat->bindValue(':user_id', $userId, PDO::PARAM_INT);
		$stmtCat->execute();
		$catRows = $stmtCat->fetchAll(PDO::FETCH_ASSOC);

		$categoryMap = [];
		foreach ($catRows as $c) {
			$categoryMap[strtolower(trim($c['category_name']))] = (int)$c['c_id'];
		}

		// Fallback default category
		$defaultCatId = 0;
		if (!empty($catRows)) {
			$defaultCatId = (int)$catRows[0]['c_id'];
		}

		$successCount = 0;
		$failedCount = 0;
		$errors = [];

		$insertStmt = $conn->prepare("
			INSERT INTO transaction (t_id, transaction_type, a_id, sa_id, tt_date, c_id, description, type, amount, remarks, date_added, added_by)
			VALUES (:t_id, :transaction_type, :a_id, :sa_id, :tt_date, :c_id, :description, :type, :amount, :remarks, :date_added, :added_by)
		");

		foreach ($transactions as $idx => $t) {
			$rowNum = $idx + 1;
			$accName = trim($t['account'] ?? '');
			$saName = trim($t['sub_account'] ?? '');
			$catName = trim($t['category'] ?? '');
			$tDate = trim($t['date'] ?? date('Y-m-d'));
			$tType = (int)($t['type'] ?? 0);
			$tAmount = (float)($t['amount'] ?? 0);
			$tDesc = trim($t['description'] ?? '');
			$tRemarks = trim($t['remarks'] ?? '');

			if (empty($accName) || empty($saName) || $tAmount <= 0) {
				$failedCount++;
				$errors[] = "Row #{$rowNum}: Missing account, sub-account, or invalid amount.";
				continue;
			}

			$accKey = strtolower($accName);
			$aId = $accountMap[$accKey] ?? null;

			// Handle Account Creation if missing & autoCreate is true
			if (!$aId) {
				if ($autoCreate) {
					$createAccStmt = $conn->prepare("
						INSERT INTO account (t_id, account_name, card_theme, date_added, added_by)
						VALUES (:t_id, :account_name, 'default', :date_added, :added_by)
					");
					$createAccStmt->execute([
						':t_id' => $tenantId,
						':account_name' => $accName,
						':date_added' => $today_date1,
						':added_by' => $userId
					]);
					$aId = (int)$conn->lastInsertId();
					$accountMap[$accKey] = $aId;
					$accountTenantMap[$aId] = $tenantId;
				} else {
					$failedCount++;
					$errors[] = "Row #{$rowNum}: Account '{$accName}' does not exist.";
					continue;
				}
			}

			// Handle Sub-Account Creation if missing
			$saKey = strtolower($saName);
			$saId = $subAccountMap[$aId][$saKey] ?? null;
			$saNumber = trim($t['sub_account_number'] ?? '');

			if (!$saId) {
				if ($autoCreate) {
					$createSaStmt = $conn->prepare("
						INSERT INTO sub_account (t_id, a_id, sub_account_name, sub_account_number, date_added, added_by)
						VALUES (:t_id, :a_id, :sub_account_name, :sub_account_number, :date_added, :added_by)
					");
					$targetAccTenant = $accountTenantMap[$aId] ?? $tenantId;
					$createSaStmt->execute([
						':t_id' => $targetAccTenant,
						':a_id' => $aId,
						':sub_account_name' => $saName,
						':sub_account_number' => $saNumber,
						':date_added' => $today_date1,
						':added_by' => $userId
					]);
					$saId = (int)$conn->lastInsertId();
					$subAccountMap[$aId][$saKey] = $saId;
				} else {
					$failedCount++;
					$errors[] = "Row #{$rowNum}: Sub-Account '{$saName}' does not exist under '{$accName}'.";
					continue;
				}
			}

			// Handle Category
			$cId = $defaultCatId;
			if (!empty($catName)) {
				$catKey = strtolower($catName);
				if (isset($categoryMap[$catKey])) {
					$cId = $categoryMap[$catKey];
				} elseif ($autoCreate) {
					$createCatStmt = $conn->prepare("
						INSERT INTO category (t_id, category_name, date_added, added_by)
						VALUES (:t_id, :category_name, :date_added, :added_by)
					");
					$createCatStmt->execute([
						':t_id' => $tenantId,
						':category_name' => $catName,
						':date_added' => $today_date1,
						':added_by' => $userId
					]);
					$cId = (int)$conn->lastInsertId();
					$categoryMap[$catKey] = $cId;
				}
			}

			// Target tenant ID is the account's parent tenant
			$targetTenantId = $accountTenantMap[$aId] ?? $tenantId;
			$tTransactionType = (int)($t['transaction_type'] ?? 0);

			// Insert Transaction
			$insertStmt->execute([
				':t_id' => $targetTenantId,
				':transaction_type' => $tTransactionType,
				':a_id' => $aId,
				':sa_id' => $saId,
				':tt_date' => $tDate,
				':c_id' => $cId,
				':description' => $tDesc,
				':type' => $tType,
				':amount' => $tAmount,
				':remarks' => $tRemarks,
				':date_added' => $today_date1,
				':added_by' => $userId
			]);

			$successCount++;
		}

		// Log activity
		if ($successCount > 0) {
			$logStmt = $conn->prepare("
				INSERT INTO activity_log (t_id, module, action, description, action_by, log_action_date)
				VALUES (:t_id, 'Import & Export', 'Import', :description, :action_by, :log_action_date)
			");
			$logDesc = "Imported <b>{$successCount}</b> transaction(s) via CSV upload.";
			$logStmt->execute([
				':t_id' => $tenantId,
				':description' => $logDesc,
				':action_by' => $userId,
				':log_action_date' => $today_date1
			]);
		}

		$conn->commit();

		echo json_encode([
			'status' => true,
			'message' => "Successfully imported {$successCount} transaction(s)." . ($failedCount > 0 ? " ({$failedCount} skipped)" : ""),
			'success_count' => $successCount,
			'failed_count' => $failedCount,
			'errors' => $errors
		]);
	} catch (Exception $e) {
		if ($conn->inTransaction()) {
			$conn->rollBack();
		}
		echo json_encode([
			'status' => false,
			'message' => 'Import failed: ' . $e->getMessage()
		]);
	}
	exit;
}
