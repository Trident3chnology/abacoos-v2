<?php
require_once __DIR__ . '/../global-library/database.php';
require_once __DIR__ . '/../include/functions.php';

$_SESSION['login_return_url'] = $_SERVER['REQUEST_URI'];
checkUser();

$pageTitle = 'Notifications';
$currentPage = 'Notifications';

$content = __DIR__ . '/list.php';

require_once __DIR__ . '/../include/template.php';
?>

