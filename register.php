<?php
require_once 'global-library/database.php';
require_once 'include/functions.php';

$uid = trim($_GET['uid'] ?? '');

// Get Email from uid
$stmt = $conn->prepare("SELECT email FROM bs_user WHERE uid = :uid AND is_deleted != '1' LIMIT 1");
$stmt->execute([':uid' => $uid]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);
$stmt = null;

$email = $user['email'] ?? '';

$data = [
    "firstName" => null,
    "lastName" => null,
    "email" => $email,
    "message" => null,
    "field" => null
];

if (isset($_POST['email'])) {
    $result = doCompleteRegistration();
    if (!empty($result) && is_array($result)) {
        $data = $result;
    }
}

$isDarkTheme = (isset($_COOKIE['abacoos-theme']) && $_COOKIE['abacoos-theme'] === 'dark');
$themeClass = $isDarkTheme ? 'dark-mode' : '';
?>

<!DOCTYPE html>
<html lang="en" class="<?= $themeClass; ?>">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Abacoos - Sign up</title>

    <?php include SRV_ROOT . 'include/global-css.php'; ?>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />

    <style>
        :root {
            --neu-bg: #e6e7ee;
            --neu-text: #44476A;
            --neu-muted: #7e879b;
            --neu-primary: #21AC4D;
            --neu-primary-hover: #1b9241;
            --neu-shadow-dark: #b8b9be;
            --neu-shadow-light: #ffffff;
        }

        body.dark-mode {
            --neu-bg: #121214;
            --neu-text: #e2e8f0;
            --neu-muted: #94a3b8;
        }

        body.dark-mode .auth-card {
            background: #18191c !important;
            border: 1px solid rgba(255, 255, 255, 0.08) !important;
            box-shadow: none !important;
        }

        body.dark-mode .neu-input {
            background: #141416 !important;
            border: 1px solid rgba(255, 255, 255, 0.08) !important;
            box-shadow: none !important;
            color: #f8fafc !important;
        }

        body.dark-mode .neu-input:focus {
            border-color: #21AC4D !important;
            box-shadow: 0 0 0 3px rgba(33, 172, 77, 0.25) !important;
        }

        body.dark-mode .auth-canvas {
            background: #121214 !important;
        }

        body.dark-mode .auth-footer-text,
        body.dark-mode .auth-link-secondary {
            color: #94a3b8 !important;
        }

        body.dark-mode .toggle-password-btn {
            color: #94a3b8 !important;
        }

        body.dark-mode .neu-btn-secondary {
            background: #141416 !important;
            border: 1px solid rgba(255, 255, 255, 0.08) !important;
            box-shadow: none !important;
            color: #e2e8f0 !important;
        }

        body.dark-mode .neu-btn-secondary:hover {
            background: #18191c !important;
            border-color: #21AC4D !important;
            color: #21AC4D !important;
            box-shadow: none !important;
        }

        body.dark-mode .neu-btn-secondary:active {
            background: #121214 !important;
            box-shadow: none !important;
        }

        body.dark-mode .neu-divider::before,
        body.dark-mode .neu-divider::after {
            border-bottom-color: rgba(255, 255, 255, 0.08) !important;
        }

        body.dark-mode .invalid-alert-pill {
            background: rgba(239, 68, 68, 0.12) !important;
            color: #fca5a5 !important;
            border: 1px solid rgba(239, 68, 68, 0.3) !important;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.25) !important;
        }

        body.dark-mode .invalid-alert-pill i {
            color: #f87171 !important;
        }

        body {
            background-color: var(--neu-bg);
            color: var(--neu-text);
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            min-height: 100vh;
            margin: 0;
            padding: 0;
        }

        .auth-canvas {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2.5rem 1.25rem;
            position: relative;
            background: 
                radial-gradient(circle at 18% 18%, rgba(33, 172, 77, 0.06) 0%, transparent 45%),
                radial-gradient(circle at 82% 82%, rgba(33, 172, 77, 0.05) 0%, transparent 45%),
                var(--neu-bg);
        }

        .auth-card {
            max-width: 480px;
            width: 100%;
            background: var(--neu-bg);
            border-radius: 1.75rem;
            box-shadow: 14px 14px 28px var(--neu-shadow-dark), -14px -14px 28px var(--neu-shadow-light);
            border: 1px solid rgba(255, 255, 255, 0.85);
            padding: 2.75rem 2.25rem 2.25rem;
            position: relative;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .auth-title {
            font-weight: 900;
            font-style: italic;
            font-size: 2.2rem;
            letter-spacing: -0.02em;
            color: var(--neu-primary);
            line-height: 1.1;
            margin-bottom: 0.35rem;
        }

        .auth-pill-hint {
            display: inline-flex;
            align-items: center;
            background: rgba(33, 172, 77, 0.08);
            color: var(--neu-primary);
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            padding: 0.35rem 0.95rem;
            border-radius: 50px;
            margin-top: 0.25rem;
            margin-bottom: 0.5rem;
        }

        .neu-label {
            font-size: 0.84rem;
            font-weight: 700;
            color: var(--neu-text);
            margin-bottom: 0.45rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .neu-input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
            margin-bottom: 1.15rem;
        }

        .neu-input-icon {
            position: absolute;
            left: 1.1rem;
            color: var(--neu-muted);
            font-size: 0.95rem;
            pointer-events: none;
            z-index: 5;
            transition: color 0.2s ease;
        }

        .neu-input {
            width: 100%;
            height: 48px;
            padding-left: 2.85rem;
            padding-right: 1.15rem;
            border-radius: 14px;
            background: var(--neu-bg);
            border: 1.5px solid transparent;
            box-shadow: inset 3px 3px 6px var(--neu-shadow-dark), inset -3px -3px 6px var(--neu-shadow-light);
            color: var(--neu-text);
            font-size: 0.92rem;
            font-weight: 600;
            transition: all 0.22s ease;
        }

        .neu-input::placeholder {
            color: #9aa1b3;
            font-weight: 400;
            font-size: 0.88rem;
        }

        .neu-input:focus {
            outline: none;
            border-color: var(--neu-primary);
            background: #f0f2f8;
            box-shadow: inset 1.5px 1.5px 4px var(--neu-shadow-dark), inset -1.5px -1.5px 4px var(--neu-shadow-light), 0 0 0 3px rgba(33, 172, 77, 0.15);
        }

        .neu-input:read-only {
            background: #e1e3ea;
            color: #646b80;
            cursor: not-allowed;
            box-shadow: inset 2px 2px 4px var(--neu-shadow-dark), inset -2px -2px 4px var(--neu-shadow-light);
        }

        .neu-input-wrapper:focus-within .neu-input-icon {
            color: var(--neu-primary);
        }

        .neu-input.is-invalid {
            border-color: #dc3545 !important;
            box-shadow: inset 2px 2px 4px var(--neu-shadow-dark), inset -2px -2px 4px var(--neu-shadow-light), 0 0 0 3px rgba(220, 53, 69, 0.15) !important;
        }

        .neu-input-password {
            padding-right: 3.1rem;
        }

        .neu-password-toggle {
            position: absolute;
            right: 0.65rem;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: var(--neu-muted);
            padding: 0.5rem;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.95rem;
            border-radius: 8px;
            transition: color 0.15s ease;
            z-index: 6;
        }

        .neu-password-toggle:hover {
            color: var(--neu-primary);
        }

        .neu-btn-primary {
            width: 100%;
            height: 50px;
            border: none;
            border-radius: 14px;
            background: linear-gradient(135deg, var(--neu-primary) 0%, var(--neu-primary-hover) 100%);
            color: #ffffff !important;
            font-weight: 700;
            font-size: 0.96rem;
            letter-spacing: 0.02em;
            box-shadow: 0 8px 20px -4px rgba(33, 172, 77, 0.45), inset 0 1px 0 rgba(255, 255, 255, 0.25);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.22s cubic-bezier(0.16, 1, 0.3, 1);
            text-decoration: none;
        }

        .neu-btn-primary:hover {
            transform: translateY(-1.5px);
            box-shadow: 0 12px 24px -4px rgba(33, 172, 77, 0.55);
            color: #ffffff !important;
            text-decoration: none;
        }

        .neu-btn-primary:active {
            transform: translateY(1px);
            box-shadow: 0 4px 10px rgba(33, 172, 77, 0.4);
        }

        .neu-divider {
            display: flex;
            align-items: center;
            text-align: center;
            margin: 1.75rem 0 1.25rem;
            color: var(--neu-muted);
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        .neu-divider::before,
        .neu-divider::after {
            content: '';
            flex: 1;
            border-bottom: 1px solid #d3d7e2;
        }

        .neu-divider span {
            padding: 0 0.85rem;
        }

        .neu-btn-secondary {
            width: 100%;
            height: 46px;
            border-radius: 14px;
            background: var(--neu-bg);
            color: var(--neu-text) !important;
            font-weight: 700;
            font-size: 0.88rem;
            box-shadow: 4px 4px 10px var(--neu-shadow-dark), -4px -4px 10px var(--neu-shadow-light);
            border: 1px solid rgba(255, 255, 255, 0.85);
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.22s ease;
            text-decoration: none;
        }

        .neu-btn-secondary:hover {
            color: var(--neu-primary) !important;
            transform: translateY(-1.5px);
            box-shadow: 6px 6px 14px var(--neu-shadow-dark), -6px -6px 14px var(--neu-shadow-light);
            text-decoration: none;
        }

        .neu-btn-secondary:active {
            transform: translateY(1px);
            box-shadow: inset 2px 2px 5px var(--neu-shadow-dark), inset -2px -2px 5px var(--neu-shadow-light);
        }

        .auth-footer-shield {
            font-size: 0.78rem;
            color: var(--neu-muted);
            text-align: center;
            margin-top: 1.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }

        .invalid-alert-pill {
            background: #fef2f2;
            color: #b91c1c;
            border: 1px solid #fecaca;
            border-radius: 12px;
            padding: 0.65rem 1rem;
            font-size: 0.84rem;
            font-weight: 600;
            margin-bottom: 1.25rem;
            display: flex;
            align-items: center;
            gap: 10px;
            box-shadow: 0 2px 6px rgba(239, 68, 68, 0.08);
            transition: all 0.2s ease;
        }

        .invalid-alert-pill i {
            font-size: 0.95rem;
            flex-shrink: 0;
            color: #dc2626;
        }

        @media (max-width: 576px) {
            .auth-card {
                padding: 2.25rem 1.4rem 1.75rem;
                border-radius: 1.35rem;
            }
            .auth-title {
                font-size: 1.85rem;
            }
        }
    </style>
</head>

<body class="<?= $themeClass; ?>">
    <script>
        if (document.documentElement.classList.contains('dark-mode') && !document.body.classList.contains('dark-mode')) {
            document.body.classList.add('dark-mode');
        }
    </script>
    <main>
        <section class="auth-canvas position-relative">
            <!-- Top Right Theme Toggle -->
            <div style="position: absolute; top: 18px; right: 18px; z-index: 10;">
                <label for="themeToggle" class="themeToggle st-sunMoonThemeToggleBtn" title="Toggle dark mode" aria-label="Toggle dark mode">
                    <input type="checkbox" id="themeToggle" class="themeToggleInput" <?= $isDarkTheme ? 'checked' : ''; ?> />
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="currentColor" stroke="none">
                        <mask id="moon-mask">
                            <rect x="0" y="0" width="20" height="20" fill="white" />
                            <circle cx="11" cy="3" r="8" fill="black" />
                        </mask>
                        <circle class="sunMoon" cx="10" cy="10" r="8" mask="url(#moon-mask)" />
                        <g>
                            <circle class="sunRay sunRay1" cx="18" cy="10" r="1.5" />
                            <circle class="sunRay sunRay2" cx="14" cy="16.928" r="1.5" />
                            <circle class="sunRay sunRay3" cx="6" cy="16.928" r="1.5" />
                            <circle class="sunRay sunRay4" cx="2" cy="10" r="1.5" />
                            <circle class="sunRay sunRay5" cx="6" cy="3.1718" r="1.5" />
                            <circle class="sunRay sunRay6" cx="14" cy="3.1718" r="1.5" />
                        </g>
                    </svg>
                </label>
            </div>

            <div class="auth-card animate__animated animate__fadeIn">
                <!-- Header Branding -->
                <div class="text-center mb-4">
                    <div class="d-block mb-2">
                        <a href="<?= WEB_ROOT; ?>" class="d-inline-block">
                            <img src="<?= WEB_ROOT; ?>assets/img/brand/logo.png" alt="Abacoos Logo" class="auth-brand-logo app-brand-logo opt3-brand-img-light" style="max-height: 40px; width: auto; object-fit: contain;">
                            <img src="<?= WEB_ROOT; ?>assets/img/brand/logo-dark.png" alt="Abacoos Logo" class="auth-brand-logo app-brand-logo opt3-brand-img-dark" style="max-height: 40px; width: auto; object-fit: contain;">
                        </a>
                    </div>
                    <div>
                        <div class="auth-pill-hint">
                            <i class="fa-solid fa-user-plus mr-1" style="font-size: 0.72rem;"></i> Create Account
                        </div>
                    </div>
                </div>

                <!-- Validation Error Message Alert -->
                <?php if (!empty($data['message'])): ?>
                    <div class="invalid-alert-pill">
                        <i class="fa-solid fa-circle-exclamation text-danger"></i>
                        <span><?= htmlspecialchars($data['message']); ?></span>
                    </div>
                <?php endif; ?>

                <!-- Form -->
                <form id="form" name="frmRegister" method="post" class="form-submit-loader">
                    <input type="hidden" name="uid" value="<?= htmlspecialchars($uid); ?>">

                    <!-- First Name & Last Name (2 columns) -->
                    <div class="form-row">
                        <div class="col-12 col-sm-6">
                            <div class="form-group mb-1">
                                <label for="firstName" class="neu-label">First name</label>
                                <div class="neu-input-wrapper">
                                    <i class="fa-regular fa-user neu-input-icon"></i>
                                    <input type="text"
                                        class="neu-input <?= ($data['field'] == 'firstName') ? 'is-invalid' : ''; ?>"
                                        name="firstName" id="firstName"
                                        value="<?= htmlspecialchars($data['firstName'] ?? ''); ?>"
                                        placeholder="First name" autocomplete="given-name" required autofocus>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-sm-6">
                            <div class="form-group mb-1">
                                <label for="lastName" class="neu-label">Last name</label>
                                <div class="neu-input-wrapper">
                                    <i class="fa-regular fa-user neu-input-icon"></i>
                                    <input type="text"
                                        class="neu-input <?= ($data['field'] == 'lastName') ? 'is-invalid' : ''; ?>"
                                        name="lastName" id="lastName"
                                        value="<?= htmlspecialchars($data['lastName'] ?? ''); ?>"
                                        placeholder="Last name" autocomplete="family-name" required>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Email Field -->
                    <div class="form-group mb-1">
                        <label for="email" class="neu-label">Email Address</label>
                        <div class="neu-input-wrapper">
                            <i class="fa-regular fa-envelope neu-input-icon"></i>
                            <input type="email"
                                class="neu-input <?= ($data['field'] == 'email') ? 'is-invalid' : ''; ?>"
                                name="email" id="email"
                                value="<?= htmlspecialchars($data['email'] ?? ''); ?>"
                                placeholder="name@example.com" autocomplete="email" required readonly>
                        </div>
                    </div>

                    <!-- Password Field -->
                    <div class="form-group mb-1">
                        <label for="password" class="neu-label">Password</label>
                        <div class="neu-input-wrapper">
                            <i class="fa-solid fa-lock neu-input-icon"></i>
                            <input type="password"
                                class="neu-input neu-input-password <?= ($data['field'] == 'password') ? 'is-invalid' : ''; ?>"
                                name="password" id="password" placeholder="Create password" autocomplete="new-password"
                                required>
                            <button type="button" id="togglePasswordBtn" class="neu-password-toggle" title="Show or hide password" aria-label="Toggle password visibility">
                                <i class="fa-regular fa-eye" id="togglePasswordIcon"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Confirm Password Field -->
                    <div class="form-group mb-2">
                        <label for="confirmPassword" class="neu-label">Confirm Password</label>
                        <div class="neu-input-wrapper">
                            <i class="fa-solid fa-shield-halved neu-input-icon"></i>
                            <input type="password"
                                class="neu-input neu-input-password <?= ($data['field'] == 'confirmPassword') ? 'is-invalid' : ''; ?>"
                                name="confirmPassword" id="confirmPassword"
                                placeholder="Confirm password" autocomplete="new-password" required>
                            <button type="button" id="toggleConfirmPasswordBtn" class="neu-password-toggle" title="Show or hide password" aria-label="Toggle confirm password visibility">
                                <i class="fa-regular fa-eye" id="toggleConfirmPasswordIcon"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Submit CTA Button -->
                    <div class="mt-4">
                        <button type="submit" id="submitBtn" class="neu-btn-primary submitBtn">
                            <span>Try it free</span>
                            <i class="fa-solid fa-arrow-right ml-2" style="font-size: 0.85rem;"></i>
                        </button>

                        <button type="button" id="loadingBtn" class="neu-btn-primary loadingBtn d-none" disabled>
                            <span class="spinner-border spinner-border-sm mr-2" role="status" aria-hidden="true"></span>
                            <span>Completing registration...</span>
                        </button>
                    </div>
                </form>

                <!-- Divider -->
                <div class="neu-divider">
                    <span>Already have an account?</span>
                </div>

                <!-- Login Link Button -->
                <div>
                    <a href="<?= WEB_ROOT; ?>login" class="neu-btn-secondary">
                        <i class="fa-solid fa-right-to-bracket mr-2" style="font-size: 0.82rem; color: var(--neu-primary);"></i>
                        <span>Login here</span>
                    </a>
                </div>

                <!-- Trust Indicator -->
                <div class="auth-footer-shield">
                    <i class="fa-solid fa-shield-halved text-success"></i>
                    <span>Secure multi-tenant encrypted ledger</span>
                </div>
            </div>
        </section>
    </main>

    <?php include($_SERVER["DOCUMENT_ROOT"] . '/' . WEB_ROOT . '/include/global-js.php'); ?>

    <!-- Interactive Polish: Password Visibility Reveals -->
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            function setupToggle(btnId, inputId, iconId) {
                const btn = document.getElementById(btnId);
                const input = document.getElementById(inputId);
                const icon = document.getElementById(iconId);
                if (btn && input && icon) {
                    btn.addEventListener('click', function (e) {
                        e.preventDefault();
                        const isPassword = input.type === 'password';
                        input.type = isPassword ? 'text' : 'password';
                        icon.className = isPassword ? 'fa-regular fa-eye-slash' : 'fa-regular fa-eye';
                    });
                }
            }

            setupToggle('togglePasswordBtn', 'password', 'togglePasswordIcon');
            setupToggle('toggleConfirmPasswordBtn', 'confirmPassword', 'toggleConfirmPasswordIcon');
        });
    </script>
</body>

</html>