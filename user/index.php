<?php
require_once '../global-library/database.php';
require_once '../include/functions.php';

$_SESSION['login_return_url'] = $_SERVER['REQUEST_URI'];
checkUser();

// Debug: Check tenant owner status
// TODO: Remove this debug code after testing
if (!isset($_SESSION['is_tenant_owner'])) {
    // Force re-check from database
    $t_id = $_SESSION['t_id'] ?? null;
    $user_id = $_SESSION['user_id'] ?? null;
    
    if ($t_id && $user_id) {
        $stmt = $conn->prepare("SELECT user_id FROM tenant WHERE t_id = :t_id LIMIT 1");
        $stmt->execute([':t_id' => $t_id]);
        $tenantData = $stmt->fetch(PDO::FETCH_ASSOC);
        $_SESSION['is_tenant_owner'] = ($tenantData && $tenantData['user_id'] == $user_id) ? 1 : 0;
    }
}

// Only tenant owners can invite/manage users - check before template loads
if (!isset($_SESSION['is_tenant_owner']) || $_SESSION['is_tenant_owner'] != 1) {
	header('Location: ' . WEB_ROOT . '?error=' . urlencode('Access denied. Only account owners can manage users.'));
	exit;
}

$pageTitle = 'User';

$view = (isset($_GET['view']) && $_GET['view'] != '') ? $_GET['view'] : '';

switch ($view) {
	case 'list':
		$content = 'list.php';
		break;

	case 'edit':
		$content = 'edit.php';
		break;

	default:
		$content = 'list.php';
}

require_once '../include/template.php';
?>