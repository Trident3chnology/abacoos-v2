<?php
require_once '../global-library/database.php';
require_once '../include/functions.php';

checkUser();

$action = isset($_GET['action']) ? $_GET['action'] : '';
switch ($action) {

	case 'verify':
		verify_data();
		break;

	default:
		// if action is not defined or unknown
		// move to main category page
		header('Location: index.php');
}

function verify_data()
{
	ob_start();
	include '../global-library/database.php';

	// Decode JSON input
	$input = json_decode(file_get_contents('php://input'), true);

	$userId = $_SESSION['user_id'] ?? null;
	$tenantId = $_SESSION['t_id'] ?? null;
	$email = trim($input['email'] ?? '');
	$pin = trim($input['pin'] ?? '');

	if (!$userId || !$email || !$pin) {
		ob_clean();
		header('Content-Type: application/json');
		http_response_code(400);
		echo json_encode([
			'status' => 'error',
			'message' => 'Missing required data.'
		]);
		exit;
	}

	// Get verification code from database
	$gev = $conn->prepare("SELECT verification_code FROM bs_user WHERE user_id = :user_id AND email = :email AND is_deleted != '1'");
	$gev->bindParam(':user_id', $userId, PDO::PARAM_INT);
	$gev->bindParam(':email', $email, PDO::PARAM_STR);
	$gev->execute();
	$gev_data = $gev->fetch(PDO::FETCH_ASSOC);

	if (!$gev_data) {
		ob_clean();
		header('Content-Type: application/json');
		http_response_code(404);
		echo json_encode([
			'status' => 'error',
			'message' => 'No verification record found.'
		]);
		exit;
	}

	$hashedCode = $gev_data['verification_code'];

	// Verify hashed PIN (stored with password_hash)
	$isValid = password_verify($pin, $hashedCode);

	ob_clean();
	header('Content-Type: application/json');

	if ($isValid) {
		// Update verification status safely
		$sql = $conn->prepare("UPDATE bs_user SET is_verified = '1' WHERE user_id = :user_id AND email = :email AND is_deleted != 1");
		$sql->bindParam(':user_id', $userId, PDO::PARAM_INT);
		$sql->bindParam(':email', $email, PDO::PARAM_STR);
		$sql->execute();

		$_SESSION['is_verified'] = '1';

		echo json_encode([
			'status' => 'success',
			'message' => 'Verification successful!'
		]);
		exit;

	} else {
		echo json_encode([
			'status' => 'error',
			'message' => 'Invalid verification code.'
		]);
		exit;
	}
}
?>