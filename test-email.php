<?php
$pageTitle = "Email Verification & Delivery Diagnostics";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Abacoos - Email Verification</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Outfit:wght@600;700;800;900&family=Fira+Code:wght@400;500&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        :root {
            --brand-green: #21AC4D;
            --brand-green-hover: #199540;
            --ease-out: cubic-bezier(0.23, 1, 0.32, 1);
        }

        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #0b2014;
            background-image: url('assets/img/coolbackgrounds-topography-pine.png');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            background-repeat: no-repeat;
            min-height: 100vh;
            color: #1e293b;
        }

        /* Clean Glass Card */
        .email-preview-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-radius: 28px;
            box-shadow: 0 24px 60px -12px rgba(0, 0, 0, 0.5), 0 0 0 1px rgba(255, 255, 255, 0.7);
            animation: cardEntrance 450ms var(--ease-out) backwards;
        }

        @keyframes cardEntrance {
            from {
                opacity: 0;
                transform: translateY(20px) scale(0.97);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        /* 6 Rounded Digit Badge Boxes */
        .digit-box {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            font-weight: 800;
            color: #188038;
            font-size: 1.75rem;
            line-height: 1;
            width: 50px;
            height: 50px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: #ffffff;
            border-radius: 12px;
            border: 1.5px solid #a7f3d0;
            box-shadow: 0 2px 6px rgba(33, 172, 77, 0.08), 0 1px 3px rgba(0, 0, 0, 0.04);
            transition: transform 180ms var(--ease-out), border-color 180ms var(--ease-out), box-shadow 180ms var(--ease-out);
            animation: digitPop 350ms var(--ease-out) backwards;
        }

        @media (hover: hover) and (pointer: fine) {
            .digit-box:hover {
                transform: translateY(-2px);
                border-color: #34d399;
                box-shadow: 0 8px 18px rgba(33, 172, 77, 0.18);
            }
        }

        @keyframes digitPop {
            from {
                opacity: 0;
                transform: translateY(12px) scale(0.92);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        /* Form Inset Input */
        .input-inset {
            background: #f8fafc;
            border-radius: 14px;
            border: 1.5px solid #e2e8f0;
            transition: border-color 160ms var(--ease-out), box-shadow 160ms var(--ease-out);
        }
        .input-inset:focus-within {
            border-color: var(--brand-green);
            box-shadow: 0 0 0 3px rgba(33, 172, 77, 0.15);
            background: #ffffff;
        }

        /* Primary Button */
        .btn-brand {
            background: #21AC4D;
            color: #ffffff;
            font-weight: 700;
            border-radius: 16px;
            box-shadow: 0 8px 20px -4px rgba(33, 172, 77, 0.45);
            transition: transform 140ms var(--ease-out), background-color 140ms var(--ease-out), box-shadow 140ms var(--ease-out);
        }
        @media (hover: hover) and (pointer: fine) {
            .btn-brand:hover {
                background: var(--brand-green-hover);
                transform: translateY(-2px);
                box-shadow: 0 12px 24px -2px rgba(33, 172, 77, 0.55);
            }
        }
        .btn-brand:active {
            transform: translateY(1px);
        }

        /* Subtle Utility Buttons */
        .btn-ghost-sm {
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 700;
            background: #f1f5f9;
            color: #475569;
            padding: 6px 14px;
            transition: background-color 140ms var(--ease-out), color 140ms var(--ease-out);
        }
        .btn-ghost-sm:hover {
            background: #e2e8f0;
            color: #0f172a;
        }

        .smtp-log-console {
            background: #090d16;
            color: #34d399;
            font-family: 'Fira Code', monospace;
            border-radius: 14px;
            border: 1px solid #1e293b;
        }

        @media (prefers-reduced-motion: reduce) {
            .email-preview-card,
            .digit-box {
                animation: none !important;
                transform: none !important;
            }
        }
    </style>
</head>
<body class="min-h-screen py-10 px-4 flex items-center justify-center">

    <div class="email-preview-card w-full max-w-xl p-6 sm:p-10 relative overflow-hidden">

        <!-- Top Abacoos Brand Logo & Animation Section -->
        <div class="text-center pb-6 border-b border-slate-100">
            <!-- Official Abacoos Brand Logo -->
            <div class="flex items-center justify-center mb-5">
                <img src="assets/img/brand/logo.png" alt="Abacoos Logo" class="h-8 w-auto object-contain">
            </div>

            <!-- Email Sent Animation GIF Badge -->
            <div class="inline-block p-2 bg-emerald-50/70 border border-emerald-100 rounded-2xl mb-4 shadow-sm">
                <img src="assets/animation/Email Sent.gif" alt="Email Sent" class="w-16 h-16 sm:w-20 sm:h-20 object-contain mx-auto rounded-xl">
            </div>

            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                Email Verification
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 font-medium mt-1">
                Use the verification code below to verify your account
            </p>
        </div>

        <?php
        $verifyCode = isset($_POST['custom_code']) && !empty(trim($_POST['custom_code'])) 
            ? trim($_POST['custom_code']) 
            : sprintf("%06d", mt_rand(100000, 999999));

        $recipientEmail = trim($_POST['recipient_email'] ?? 'amaralex503@gmail.com');
        $recipientName = trim($_POST['recipient_name'] ?? 'Alex');
        ?>

        <!-- 6 Rounded Digit Boxes Section (Matching User Reference Image 1) -->
        <div class="my-8 text-center">
            <div class="flex items-center justify-center gap-2 sm:gap-3 flex-wrap mb-4" id="digitsContainer">
                <?php
                $digits = str_split($verifyCode);
                foreach ($digits as $idx => $d):
                    $stagger = ($idx * 40) . 'ms';
                ?>
                    <div class="digit-box" style="animation-delay: <?= $stagger; ?>;">
                        <?= htmlspecialchars($d); ?>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Copy & Refresh Actions -->
            <div class="flex items-center justify-center gap-2 mt-4">
                <button type="button" onclick="copyCode('<?= htmlspecialchars($verifyCode); ?>')" id="copyBtn" class="btn-ghost-sm flex items-center gap-1.5">
                    <i class="fa-regular fa-copy"></i>
                    <span id="copyBtnText">Copy Code</span>
                </button>
                <button type="button" onclick="regenerateRandomCode()" class="btn-ghost-sm flex items-center gap-1.5">
                    <i class="fa-solid fa-arrows-rotate"></i>
                    <span>Generate New</span>
                </button>
            </div>
        </div>

        <!-- Form Dispatcher -->
        <form method="POST" action="" class="space-y-4 pt-4 border-t border-slate-100" id="emailSendForm">
            <input type="hidden" name="custom_code" id="customCodeInput" value="<?= htmlspecialchars($verifyCode); ?>">

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">First Name</label>
                    <div class="input-inset px-3.5 py-2.5 flex items-center">
                        <i class="fa-regular fa-user text-slate-400 mr-2 text-sm"></i>
                        <input type="text" name="recipient_name" required
                               value="<?= htmlspecialchars($recipientName); ?>"
                               placeholder="Your Name"
                               class="bg-transparent border-0 outline-none w-full text-slate-800 font-semibold text-sm">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">Send Test To Email</label>
                    <div class="input-inset px-3.5 py-2.5 flex items-center">
                        <i class="fa-regular fa-envelope text-slate-400 mr-2 text-sm"></i>
                        <input type="email" name="recipient_email" required
                               value="<?= htmlspecialchars($recipientEmail); ?>"
                               placeholder="email@example.com"
                               class="bg-transparent border-0 outline-none w-full text-slate-800 font-semibold text-sm">
                    </div>
                </div>
            </div>

            <button type="submit" name="send_test" class="btn-brand w-full py-3.5 flex items-center justify-center gap-2 mt-2">
                <i class="fa-solid fa-paper-plane text-sm"></i>
                <span>Send Verification Email</span>
            </button>
        </form>

        <?php
        if (isset($_POST['send_test'])) {
            $toEmail = trim($_POST['recipient_email'] ?? '');
            $toName  = trim($_POST['recipient_name'] ?? 'Alex');
            $sentCode = trim($_POST['custom_code'] ?? $verifyCode);

            echo '<div class="mt-8 pt-6 border-t border-slate-200">';

            require_once __DIR__ . '/phpmailer/src/Exception.php';
            require_once __DIR__ . '/phpmailer/src/PHPMailer.php';
            require_once __DIR__ . '/phpmailer/src/SMTP.php';

            $mail = new PHPMailer\PHPMailer\PHPMailer(true);
            $smtpLog = '';
            $mail->Debugoutput = function($str, $level) use (&$smtpLog) {
                $smtpLog .= htmlspecialchars($str) . "\n";
            };
            $mail->SMTPDebug = 2;

            try {
                $mail->isSMTP();
                $mail->Host       = 'smtp.hostinger.com';
                $mail->SMTPAuth   = true;
                $mail->Username   = 'noreply@trident3chnology.com';
                $mail->Password   = '@Gamechanger2025';
                $mail->SMTPSecure = PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
                $mail->Port       = 587;
                $mail->Timeout    = 15;

                $mail->CharSet = 'UTF-8';
                $mail->Encoding = 'base64';
                $mail->Priority = 3;
                $mail->XMailer = ' ';

                $mail->setFrom('noreply@trident3chnology.com', 'Abacoos');
                $mail->addAddress($toEmail, $toName);
                $mail->addReplyTo('support@trident3chnology.com', 'Abacoos Support');

                // Embed official Abacoos Logo, Email Sent GIF, and Pine Topography Background
                if (file_exists(__DIR__ . '/assets/img/brand/logo.png')) {
                    $mail->addEmbeddedImage(__DIR__ . '/assets/img/brand/logo.png', 'abacoos_logo_img', 'logo.png', 'base64', 'image/png');
                }
                if (file_exists(__DIR__ . '/assets/animation/Email Sent.gif')) {
                    $mail->addEmbeddedImage(__DIR__ . '/assets/animation/Email Sent.gif', 'email_sent_gif', 'Email Sent.gif', 'base64', 'image/gif');
                }
                if (file_exists(__DIR__ . '/assets/img/coolbackgrounds-topography-pine.png')) {
                    $mail->addEmbeddedImage(__DIR__ . '/assets/img/coolbackgrounds-topography-pine.png', 'canopy_bg_img', 'coolbackgrounds-topography-pine.png', 'base64', 'image/png');
                }

                $mail->addCustomHeader('X-Auto-Response-Suppress', 'OOF, DR, RN, NRN, AutoReply');
                $mail->addCustomHeader('List-Unsubscribe', '<mailto:support@trident3chnology.com?subject=unsubscribe>');
                $mail->addCustomHeader('Precedence', 'bulk');

                $safeUserName = htmlspecialchars($toName, ENT_QUOTES, 'UTF-8');
                $safePasscode = htmlspecialchars($sentCode, ENT_QUOTES, 'UTF-8');
                $digitsArray  = str_split($safePasscode);

                // Build 6 digit HTML table cells
                $digitsHtml = '<table cellpadding="0" cellspacing="0" border="0" align="center" style="margin:0 auto;"><tr>';
                foreach ($digitsArray as $d) {
                    $digitsHtml .= '<td style="padding:0 5px;" align="center">';
                    $digitsHtml .= '<div style="width:48px;height:48px;line-height:48px;background:#ffffff;border:1.5px solid #a7f3d0;border-radius:12px;box-shadow:0 2px 6px rgba(33,172,77,0.08);text-align:center;font-size:24px;font-weight:800;color:#188038;font-family:-apple-system,BlinkMacSystemFont,\'Segoe UI\',Roboto,Helvetica,Arial,sans-serif;">' . htmlspecialchars($d) . '</div>';
                    $digitsHtml .= '</td>';
                }
                $digitsHtml .= '</tr></table>';

                $mail->isHTML(true);
                $mail->Subject = 'Your Abacoos Verification Code [' . $safePasscode . ']';

                // Email Client HTML Template
                $mail->Body = '
                <!DOCTYPE html>
                <html lang="en">
                <head>
                    <meta charset="UTF-8">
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

                                                        <!-- Email Sent GIF Badge -->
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
                                                Hi <strong>' . $safeUserName . '</strong>,
                                            </p>
                                            <p style="margin:0 0 28px;font-size:14px;line-height:1.6;color:#475569;">
                                                Please use the 6-digit verification code below to verify your email address and activate your account:
                                            </p>

                                            <!-- 6 Rounded Digit Boxes Section -->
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

                $mail->AltBody = "Hi {$safeUserName},\n\n"
                    . "Your Abacoos verification code is: {$safePasscode}\n\n"
                    . "This code expires in 30 minutes.\n\n"
                    . "Abacoos - Smart Accounting\nTrident3chnology (c) 2026";

                $mail->send();

                echo '<div class="mb-4 p-4 rounded-xl bg-emerald-100 border border-emerald-300 text-emerald-950 text-sm font-bold flex items-center gap-3">';
                echo '  <i class="fa-solid fa-circle-check text-xl text-emerald-600"></i>';
                echo '  <div>';
                echo '    <div>Email Successfully Sent with Abacoos Logo and 6-Digit Badge Layout!</div>';
                echo '    <div class="text-xs font-normal text-emerald-800 mt-0.5">Delivered to: <b>' . htmlspecialchars($toEmail) . '</b> with passcode <b>' . htmlspecialchars($sentCode) . '</b></div>';
                echo '  </div>';
                echo '</div>';

            } catch (Exception $e) {
                echo '<div class="mb-4 p-4 rounded-xl bg-rose-100 border border-rose-300 text-rose-950 text-sm font-bold flex items-center gap-3">';
                echo '  <i class="fa-solid fa-triangle-exclamation text-xl text-rose-600"></i>';
                echo '  <div>Error: ' . htmlspecialchars($mail->ErrorInfo) . '</div>';
                echo '</div>';
            }

            echo '<div class="smtp-log-console p-4 max-h-56 overflow-y-auto text-xs mt-3">';
            echo '  <pre class="whitespace-pre-wrap">' . ($smtpLog ?: 'No debug log available.') . '</pre>';
            echo '</div>';

            echo '</div>';
        }
        ?>

        <!-- Return Link -->
        <div class="mt-8 pt-4 border-t border-slate-100 flex items-center justify-between text-xs font-semibold text-slate-400">
            <a href="home/" class="hover:text-emerald-700 transition-colors flex items-center gap-1.5">
                <i class="fa-solid fa-arrow-left"></i> Return to Abacoos Home
            </a>
            <span>&copy; 2026 Trident3chnology</span>
        </div>

    </div>

    <script>
        function copyCode(code) {
            navigator.clipboard.writeText(code).then(() => {
                const btnText = document.getElementById('copyBtnText');
                const originalText = btnText.textContent;
                btnText.textContent = 'Copied!';
                btnText.parentElement.classList.add('bg-emerald-600', 'text-white');
                
                setTimeout(() => {
                    btnText.textContent = originalText;
                    btnText.parentElement.classList.remove('bg-emerald-600', 'text-white');
                }, 1600);
            });
        }

        function regenerateRandomCode() {
            const newCode = Math.floor(100000 + Math.random() * 900000).toString();
            document.getElementById('customCodeInput').value = newCode;
            
            const container = document.getElementById('digitsContainer');
            container.innerHTML = '';
            
            newCode.split('').forEach((digit, index) => {
                const box = document.createElement('div');
                box.className = 'digit-box';
                box.style.animationDelay = (index * 40) + 'ms';
                box.textContent = digit;
                container.appendChild(box);
            });

            const copyBtn = document.getElementById('copyBtn');
            copyBtn.setAttribute('onclick', `copyCode('${newCode}')`);
        }
    </script>
</body>
</html>
