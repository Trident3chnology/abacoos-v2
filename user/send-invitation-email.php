<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/../phpmailer/src/Exception.php';
require_once __DIR__ . '/../phpmailer/src/PHPMailer.php';
require_once __DIR__ . '/../phpmailer/src/SMTP.php';

// Ensure logs directory exists
$logsDir = __DIR__ . '/../logs';
if (!is_dir($logsDir)) {
    mkdir($logsDir, 0755, true);
}
$smtpLogFile = $logsDir . '/invitation-smtp.log';

// Capture SMTP debug output
$smtpDebugOutput = '';

// Create a new PHPMailer object
$mail = new PHPMailer(true);

// Enable SMTP debug to capture to variable (won't output to browser)
$mail->SMTPDebug = SMTP::DEBUG_SERVER;
$mail->Debugoutput = function ($str, $level) use (&$smtpDebugOutput) {
    $smtpDebugOutput .= date('Y-m-d H:i:s') . " [{$level}] " . $str . "\n";
};

// Server settings
$mail->isSMTP();
$mail->Host       = 'smtp.hostinger.com';
$mail->SMTPAuth   = true;
$mail->Username   = 'noreply@trident3chnology.com';
$mail->Password   = '@Gamechanger2025';
$mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
$mail->Port       = 587;
$mail->Timeout    = 15;

// Anti-spam settings
$mail->CharSet = 'UTF-8';
$mail->Encoding = 'base64';
$mail->Priority = 3; // Normal priority (not urgent spam trigger)

// Add authentication headers to improve deliverability
$mail->XMailer = ' '; // Remove X-Mailer header (hides PHPMailer signature)

// Recipients
$mail->setFrom('noreply@trident3chnology.com', 'Abacoos');
$mail->addAddress($email);
$mail->addReplyTo('support@trident3chnology.com', 'Abacoos Support'); // Add reply-to address

// Add custom headers for better deliverability
$mail->addCustomHeader('X-Auto-Response-Suppress', 'OOF, DR, RN, NRN, AutoReply');
$mail->addCustomHeader('List-Unsubscribe', '<mailto:support@trident3chnology.com?subject=unsubscribe>');
$mail->addCustomHeader('Precedence', 'bulk');

// Embed official Abacoos Logo, Email Sent GIF, and Pine Topography Background
if (file_exists(__DIR__ . '/../assets/img/brand/logo.png')) {
    $mail->addEmbeddedImage(__DIR__ . '/../assets/img/brand/logo.png', 'abacoos_logo_img', 'logo.png', 'base64', 'image/png');
}
if (file_exists(__DIR__ . '/../assets/animation/Email Sent.gif')) {
    $mail->addEmbeddedImage(__DIR__ . '/../assets/animation/Email Sent.gif', 'email_sent_gif', 'Email Sent.gif', 'base64', 'image/gif');
}
if (file_exists(__DIR__ . '/../assets/img/coolbackgrounds-topography-pine.png')) {
    $mail->addEmbeddedImage(__DIR__ . '/../assets/img/coolbackgrounds-topography-pine.png', 'canopy_bg_img', 'coolbackgrounds-topography-pine.png', 'base64', 'image/png');
}

// Greeting - use "there" if no first name
$greetName      = !empty($firstName)    ? htmlspecialchars($firstName, ENT_QUOTES, 'UTF-8')    : 'there';
$inviterDisplay = !empty($inviter_name) ? htmlspecialchars($inviter_name, ENT_QUOTES, 'UTF-8') : 'Someone';
$safeUrl        = htmlspecialchars($invitationUrl ?? '#', ENT_QUOTES, 'UTF-8');

// Subject - avoid spam trigger words
$mail->Subject = "You've been invited to Abacoos";

// HTML Body - table-based for email client compatibility
$mail->isHTML(true);
$mail->Body = '<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1.0">
  <title>Abacoos Invitation</title>
</head>
<body style="margin:0;padding:0;background-color:#0b2014;font-family:-apple-system,BlinkMacSystemFont,\'Segoe UI\',Roboto,Helvetica,Arial,sans-serif;">
  <table width="100%" cellpadding="0" cellspacing="0" border="0" background="cid:canopy_bg_img" style="background-color:#0b2014;background-image:url(\'https://abacoosv2.abacoos.net/assets/img/coolbackgrounds-topography-pine.png\'), url(\'cid:canopy_bg_img\');background-size:cover;background-position:center;padding:45px 15px;">
    <tr>
      <td align="center">
        <table width="560" cellpadding="0" cellspacing="0" border="0" style="background:#ffffff;border-radius:24px;overflow:hidden;box-shadow:0 24px 60px rgba(0,0,0,0.38);border:1px solid #e2e8f0;max-width:560px;">

          <!-- Header with Abacoos Logo and Envelope Badge -->
          <tr>
            <td style="padding:36px 30px 24px;text-align:center;background:#ffffff;border-bottom:1px solid #f1f5f9;">
              <table width="100%" cellpadding="0" cellspacing="0" border="0">
                <tr>
                  <td align="center">
                    <!-- Abacoos Brand Logo -->
                    <div style="margin:0 auto 18px;text-align:center;">
                      <img src="cid:abacoos_logo_img" alt="Abacoos Logo" style="height:32px;width:auto;display:inline-block;border:0;outline:none;" />
                    </div>

                    <!-- Invitation Animation GIF Badge -->
                    <div style="width:76px;height:76px;margin:0 auto 16px;background:#f0fdf4;border-radius:18px;padding:6px;border:1px solid #bbf7d0;">
                      <img src="cid:email_sent_gif" alt="Invitation" style="width:100%;height:100%;object-fit:contain;display:block;" />
                    </div>

                    <h1 style="margin:0 0 6px;font-size:24px;font-weight:800;color:#0f172a;letter-spacing:-0.4px;">You\'re Invited!</h1>
                    <p style="margin:0;font-size:13px;color:#64748b;">Collaborate on Abacoos Smart Accounting</p>
                  </td>
                </tr>
              </table>
            </td>
          </tr>

          <!-- Body Content -->
          <tr>
            <td style="padding:36px 36px 28px;">
              <p style="margin:0 0 14px;font-size:16px;line-height:1.6;color:#1e293b;">
                Hi <strong>' . $greetName . '</strong>,
              </p>
              <p style="margin:0 0 32px;font-size:14px;line-height:1.65;color:#475569;">
                <strong>' . $inviterDisplay . '</strong> has invited you to join and collaborate on <strong>Abacoos</strong>, a smart accounting and financial management platform. Click below to accept your invitation:
              </p>

              <!-- CTA Accept Invitation Button -->
              <table cellpadding="0" cellspacing="0" border="0" align="center" style="margin:0 auto 28px;">
                <tr>
                  <td align="center" style="border-radius:14px;background:#21AC4D;box-shadow:0 6px 20px rgba(33,172,77,0.38);">
                    <a href="' . $safeUrl . '" target="_blank"
                       style="display:inline-block;padding:16px 42px;color:#ffffff;font-size:15px;font-weight:800;text-decoration:none;border-radius:14px;letter-spacing:0.2px;">
                      Accept Invitation
                    </a>
                  </td>
                </tr>
              </table>

              <!-- Direct Link Fallback Box -->
              <table width="100%" cellpadding="0" cellspacing="0" border="0" style="background:#f1f5f9;border-radius:12px;padding:14px 16px;margin:0 0 24px;">
                <tr>
                  <td>
                    <p style="margin:0 0 6px;font-size:12px;font-weight:600;color:#64748b;">Or copy and paste this link into your browser:</p>
                    <p style="margin:0;font-size:12px;word-break:break-all;"><a href="' . $safeUrl . '" style="color:#188038;text-decoration:underline;">' . $safeUrl . '</a></p>
                  </td>
                </tr>
              </table>

              <!-- Security Notice Box -->
              <table width="100%" cellpadding="0" cellspacing="0" border="0" style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:12px;padding:14px 18px;">
                <tr>
                  <td>
                    <p style="margin:0;font-size:12px;line-height:1.5;color:#64748b;">
                      <strong style="color:#0f172a;">Security Note:</strong> If you did not expect this invitation or do not recognize the sender, you can safely ignore this email.
                    </p>
                  </td>
                </tr>
              </table>
            </td>
          </tr>

          <!-- Footer -->
          <tr>
            <td style="background:#f8fafc;padding:24px 36px;border-top:1px solid #f1f5f9;text-align:center;">
              <p style="margin:0 0 4px;font-size:13px;font-weight:700;color:#334155;">Abacoos - Smart Accounting &amp; Financial Management</p>
              <p style="margin:0;font-size:11px;color:#94a3b8;">&copy; 2026 Trident3chnology. All rights reserved.</p>
            </td>
          </tr>

        </table>
      </td>
    </tr>
  </table>
</body>
</html>';

// Plain text fallback (critical for spam filter scores)
$mail->AltBody = "ABACOOS - ACCOUNT INVITATION\n\n"
    . "Hi {$greetName},\n\n"
    . "{$inviterDisplay} has invited you to collaborate on Abacoos, a smart accounting and financial management platform.\n\n"
    . "Accept your invitation here:\n{$safeUrl}\n\n"
    . "If you did not expect this invitation, you can safely ignore this email.\n\n"
    . "---\n"
    . "Abacoos - Smart Accounting & Financial Management\n"
    . "Trident3chnology\n"
    . "(c) 2026. All rights reserved.";

try {
    $mail->send();
    // Log success with full SMTP trace
    $logEntry  = str_repeat('=', 80) . "\n";
    $logEntry .= date('Y-m-d H:i:s') . " | SUCCESS | To: {$email}\n";
    $logEntry .= $smtpDebugOutput;
    $logEntry .= str_repeat('-', 80) . "\n";
    file_put_contents($smtpLogFile, $logEntry, FILE_APPEND | LOCK_EX);
} catch (Exception $e) {
    // Log failure with full SMTP trace
    $logEntry  = str_repeat('=', 80) . "\n";
    $logEntry .= date('Y-m-d H:i:s') . " | FAILED  | To: {$email} | Error: " . $mail->ErrorInfo . "\n";
    $logEntry .= $smtpDebugOutput;
    $logEntry .= str_repeat('-', 80) . "\n";
    file_put_contents($smtpLogFile, $logEntry, FILE_APPEND | LOCK_EX);
    error_log("Invitation email FAILED to {$email}: " . $mail->ErrorInfo);
}
