<?php
// Security: Only allow localhost / LAN access
$allowedIPs = ['127.0.0.1', '::1'];
$clientIP   = $_SERVER['REMOTE_ADDR'] ?? '';
$isLAN      = str_starts_with($clientIP, '192.168.') || str_starts_with($clientIP, '10.');

if (!in_array($clientIP, $allowedIPs) && !$isLAN) {
    http_response_code(403);
    exit('Access denied.');
}

$logFile    = __DIR__ . '/logs/invitation-smtp.log';
$logContent = file_exists($logFile) ? file_get_contents($logFile) : 'No log file yet. Send an invitation first.';

if (isset($_GET['clear'])) {
    file_put_contents($logFile, '');
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}

$fileSize = file_exists($logFile) ? number_format(filesize($logFile)) . ' bytes' : '0 bytes';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<meta http-equiv="refresh" content="10">
<title>Invitation SMTP Log</title>
<style>
* { box-sizing: border-box; margin: 0; padding: 0; }
body { background: #0f172a; font-family: 'Courier New', monospace; color: #e2e8f0; min-height: 100vh; }
header { display: flex; align-items: center; justify-content: space-between; padding: 14px 24px; background: #1e293b; border-bottom: 1px solid #334155; flex-wrap: wrap; gap: 8px; }
h1 { font-size: 15px; font-weight: 700; color: #22c55e; font-family: sans-serif; }
.meta { font-size: 12px; color: #64748b; font-family: sans-serif; }
.actions { display: flex; gap: 8px; align-items: center; }
.log-box { padding: 24px; white-space: pre-wrap; word-break: break-all; font-size: 12px; line-height: 1.7; color: #94a3b8; }
.btn { display: inline-flex; align-items: center; gap: 6px; padding: 7px 14px; border-radius: 6px; font-size: 12px; font-weight: 700; text-decoration: none; font-family: sans-serif; }
.btn-clear   { background: #7f1d1d; color: #fca5a5; border: 1px solid #991b1b; }
.btn-refresh { background: #1e3a5f; color: #93c5fd; border: 1px solid #1e40af; }
</style>
</head>
<body>
<header>
  <h1>Invitation SMTP Log</h1>
  <div class="actions">
    <span class="meta">Auto-refreshes every 10s &bull; <?= $fileSize ?></span>
    <a href="?clear=1" class="btn btn-clear">Clear Log</a>
    <a href="test-email.php" class="btn btn-refresh">Test Email Tool</a>
  </div>
</header>
<div class="log-box"><?= htmlspecialchars($logContent ?: 'Log is empty.') ?></div>
</body>
</html>