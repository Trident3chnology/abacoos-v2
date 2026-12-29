<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require 'phpmailer/src/Exception.php';
require 'phpmailer/src/PHPMailer.php';
require 'phpmailer/src/SMTP.php';

// Create a new PHPMailer object
$mail = new PHPMailer(true);

// Server settings
$mail->SMTPDebug = 0;
$mail->isSMTP();
$mail->Host = 'smtp.hostinger.com';
$mail->SMTPAuth = true;
$mail->Username = 'noreply@trident3chnology.com';
$mail->Password = '@Gamechanger2025';
$mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
$mail->Port = 587;
$mail->Timeout = 15;

// Anti-spam settings
$mail->CharSet = 'UTF-8';
$mail->Encoding = 'base64';
$mail->Priority = 3;
$mail->XMailer = ' ';

// Recipients
$mail->setFrom('noreply@trident3chnology.com', 'Abacoos');
$mail->addReplyTo('support@trident3chnology.com', 'Abacoos Support');
$mail->addAddress($email);

// Add anti-spam headers
$mail->addCustomHeader('X-Auto-Response-Suppress', 'OOF, DR, RN, NRN, AutoReply');
$mail->addCustomHeader('List-Unsubscribe', '<mailto:support@trident3chnology.com?subject=unsubscribe>');
$mail->addCustomHeader('Precedence', 'bulk');

// Content
$mail->isHTML(true);
$safeFirstName = htmlspecialchars($firstName ?? 'there', ENT_QUOTES, 'UTF-8');
$safeCode = htmlspecialchars($verifyCode ?? '', ENT_QUOTES, 'UTF-8');
$mail->Subject = 'Your Abacoos Verification Code [' . $safeCode . ']';

// Embed the Abacoos Logo, Email Sent animation, and Pine Topography background
if (file_exists(__DIR__ . '/../assets/img/brand/logo.png')) {
    $mail->addEmbeddedImage(__DIR__ . '/../assets/img/brand/logo.png', 'abacoos_logo_img', 'logo.png', 'base64', 'image/png');
}
if (file_exists(__DIR__ . '/../assets/animation/Email Sent.gif')) {
    $mail->addEmbeddedImage(__DIR__ . '/../assets/animation/Email Sent.gif', 'email_sent_gif', 'Email Sent.gif', 'base64', 'image/gif');
}
if (file_exists(__DIR__ . '/../assets/img/coolbackgrounds-topography-pine.png')) {
    $mail->addEmbeddedImage(__DIR__ . '/../assets/img/coolbackgrounds-topography-pine.png', 'canopy_bg_img', 'coolbackgrounds-topography-pine.png', 'base64', 'image/png');
}

// 6 rounded digit badges matching reference Image 1
$digitsArray = str_split($safeCode);
$digitsHtml = '<table cellpadding="0" cellspacing="0" border="0" align="center" style="margin:0 auto;"><tr>';
foreach ($digitsArray as $d) {
    $digitsHtml .= '<td style="padding:0 5px;" align="center">';
    $digitsHtml .= '<div style="width:48px;height:48px;line-height:48px;background:#ffffff;border:1.5px solid #a7f3d0;border-radius:12px;box-shadow:0 2px 6px rgba(33,172,77,0.08);text-align:center;font-size:24px;font-weight:800;color:#188038;font-family:-apple-system,BlinkMacSystemFont,\'Segoe UI\',Roboto,Helvetica,Arial,sans-serif;">' . htmlspecialchars($d) . '</div>';
    $digitsHtml .= '</td>';
}
$digitsHtml .= '</tr></table>';

$mail->Body = '<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Abacoos Verification Code</title>
</head>
<body style="margin:0;padding:0;background-color:#0b2014;font-family:-apple-system,BlinkMacSystemFont,\'Segoe UI\',Roboto,Helvetica,Arial,sans-serif;">
    <table width="100%" cellpadding="0" cellspacing="0" border="0" background="cid:canopy_bg_img" style="background-color:#0b2014;background-image:url(\'https://abacoosv2.abacoos.net/assets/img/coolbackgrounds-topography-pine.png\'), url(\'cid:canopy_bg_img\');background-size:cover;background-position:center;padding:45px 15px;">
        <tr>
            <td align="center">
                <table width="560" cellpadding="0" cellspacing="0" border="0" style="background:#ffffff;border-radius:24px;overflow:hidden;box-shadow:0 24px 60px rgba(0,0,0,0.38);border:1px solid #e2e8f0;max-width:560px;">
                    
                    <!-- Header with Abacoos Logo and Email Sent Animation -->
                    <tr>
                        <td style="padding:36px 30px 24px;text-align:center;background:#ffffff;border-bottom:1px solid #f1f5f9;">
                            <table width="100%" cellpadding="0" cellspacing="0" border="0">
                                <tr>
                                    <td align="center">
                                        <!-- Abacoos Brand Logo -->
                                        <div style="margin:0 auto 18px;text-align:center;">
                                            <img src="cid:abacoos_logo_img" alt="Abacoos Logo" style="height:32px;width:auto;display:inline-block;border:0;outline:none;" />
                                        </div>

                                        <!-- Email Sent Animation GIF Badge -->
                                        <div style="width:76px;height:76px;margin:0 auto 16px;background:#f0fdf4;border-radius:18px;padding:6px;border:1px solid #bbf7d0;">
                                            <img src="cid:email_sent_gif" alt="Email Sent" style="width:100%;height:100%;object-fit:contain;display:block;" />
                                        </div>

                                        <h1 style="margin:0 0 6px;font-size:24px;font-weight:800;color:#0f172a;letter-spacing:-0.4px;">Email Verification</h1>
                                        <p style="margin:0;font-size:13px;color:#64748b;">Thank you for registering with Abacoos</p>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Body Content -->
                    <tr>
                        <td style="padding:36px 36px 28px;">
                            <p style="margin:0 0 14px;font-size:16px;line-height:1.6;color:#1e293b;">
                                Hi <strong>' . $safeFirstName . '</strong>,
                            </p>
                            <p style="margin:0 0 28px;font-size:14px;line-height:1.6;color:#475569;">
                                Please use the 6-digit verification code below to verify your email address and activate your account:
                            </p>

                            <!-- 6 Rounded Digit Boxes Section (Matching Image 1) -->
                            <table width="100%" cellpadding="0" cellspacing="0" border="0" style="margin:0 0 30px;">
                                <tr>
                                    <td align="center">
                                        ' . $digitsHtml . '
                                    </td>
                                </tr>
                            </table>

                            <!-- Notice Box -->
                            <table width="100%" cellpadding="0" cellspacing="0" border="0" style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:12px;padding:14px 18px;">
                                <tr>
                                    <td>
                                        <p style="margin:0;font-size:13px;line-height:1.5;color:#475569;">
                                            <strong style="color:#0f172a;">Security Note:</strong> This code will expire in <strong>30 minutes</strong>. If you did not request this verification, please safely ignore this email.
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

// Plain text version (critical for spam filters)
$mail->AltBody = "ABACOOS - EMAIL VERIFICATION\n\n"
    . "Hi {$safeFirstName},\n\n"
    . "Thank you for creating an Abacoos account. Please verify your email address using the code below:\n\n"
    . "VERIFICATION CODE: {$safeCode}\n\n"
    . "This code will expire in 30 minutes.\n\n"
    . "If you did not create an Abacoos account, please disregard this email.\n\n"
    . "For security reasons, never share this code with anyone.\n\n"
    . "---\n"
    . "Abacoos - Smart Accounting & Financial Management\n"
    . "Trident3chnology\n"
    . "(c) 2026. All rights reserved.";

try {
    $mail->send();
} catch (Exception $e) {
    error_log("Verification email failed: " . $mail->ErrorInfo);
}
