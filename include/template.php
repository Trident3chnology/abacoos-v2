<?php
if (!defined('WEB_ROOT')) {
    header('Location: ../index.php');
    exit;
}

$self = WEB_ROOT . 'index.php';
$isDarkTheme = (isset($_COOKIE['abacoos-theme']) && $_COOKIE['abacoos-theme'] === 'dark');
$themeClass = $isDarkTheme ? 'dark-mode' : '';
?>
<!DOCTYPE html>
<html lang="en" class="<?= $themeClass; ?>">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <!-- Primary Meta Tags -->
    <title>Abacoos - <?= $pageTitle; ?></title>

    <?php include SRV_ROOT . 'include/global-css.php'; ?>

    <!-- NOTICE: You can use the _analytics.html partial to include production code specific code & trackers -->

</head>

<body class="<?= $themeClass; ?>">
    <script>
        // Ensure body class is immediately synchronized before header paints
        if (document.documentElement.classList.contains('dark-mode') && !document.body.classList.contains('dark-mode')) {
            document.body.classList.add('dark-mode');
        }
    </script>
    <?php include SRV_ROOT . 'include/header.php'; ?>

    <main id="main-content-view" class="page-view-wrapper">
        <?php
        if ($user_data['is_verified'] == '1'):
            require_once $content;
        else:
            include 'verification.php';
        endif;
        ?>
    </main>

    <?php include SRV_ROOT . 'include/modal-delete-confirm.php'; ?>
    <?php include SRV_ROOT . 'include/modal-logout-confirm.php'; ?>
    <?php include SRV_ROOT . 'include/modal-notifications.php'; ?>
    <?php include SRV_ROOT . 'include/modal-user-profile.php'; ?>

    <?php include SRV_ROOT . 'include/footer.php'; ?>

    <?php include SRV_ROOT . 'include/global-js.php'; ?>
</body>

</html>