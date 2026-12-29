<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<meta name="title" content="Abacoos">
<meta name="author" content="Abacoos">

<link rel="canonical" href="https://abacoos.com/" />

<!-- PWA & Mobile Web App Meta -->
<meta name="application-name" content="Abacoos">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-status-bar-style" content="default">
<meta name="apple-mobile-web-app-title" content="Abacoos">
<meta name="mobile-web-app-capable" content="yes">
<meta name="theme-color" content="#e6e7ee">
<meta name="msapplication-TileColor" content="#e6e7ee">

<!-- Early theme & environment initialization -->
<script>
    window.WEB_ROOT = "<?= WEB_ROOT; ?>";
    window.APP_VERSION = "<?= APP_VERSION; ?>";
    (function () {
        try {
            var theme = localStorage.getItem('abacoos-theme');
            if (!theme) {
                var match = document.cookie.match(/(?:^|;\s*)abacoos-theme=([^;]+)/);
                if (match) theme = match[1];
            }
            var prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
            var isDark = (theme === 'dark' || (!theme && prefersDark));

            // Mark preload to suppress unwanted CSS transitions during initial paint
            document.documentElement.classList.add('preload');

            if (isDark) {
                document.documentElement.classList.add('dark-mode');
                document.cookie = 'abacoos-theme=dark; path=/; max-age=31536000; SameSite=Lax';
                var metaTheme = document.querySelector('meta[name="theme-color"]');
                if (metaTheme) metaTheme.setAttribute('content', '#121214');
            } else {
                document.documentElement.classList.remove('dark-mode');
                document.cookie = 'abacoos-theme=light; path=/; max-age=31536000; SameSite=Lax';
            }

            // Remove preload transition lock after first frame renders
            window.addEventListener('DOMContentLoaded', function () {
                requestAnimationFrame(function () {
                    document.documentElement.classList.remove('preload');
                });
            });
        } catch (e) {}
    })();
</script>

<!-- Favicon & PWA Manifest -->
<link rel="apple-touch-icon" sizes="180x180" href="<?= WEB_ROOT; ?>assets/img/favicon/apple-touch-icon.png">
<link rel="icon" type="image/png" sizes="32x32" href="<?= WEB_ROOT; ?>assets/img/favicon/favicon-32x32.png">
<link rel="icon" type="image/png" sizes="16x16" href="<?= WEB_ROOT; ?>assets/img/favicon/favicon-16x16.png">
<link rel="manifest" href="<?= WEB_ROOT; ?>manifest.json">
<link rel="mask-icon" href="<?= WEB_ROOT; ?>assets/img/favicon/safari-pinned-tab.svg" color="#21AC4D">

<!-- Fontawesome -->
<link type="text/css" href="<?= WEB_ROOT; ?>vendor/@fortawesome/fontawesome-free/css/all.min.css" rel="stylesheet">

<!-- Google Fonts (UI/UX Pro Max Typography) -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@500;600;700;800;900&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">

<!-- Tailwind CSS CDN (Responsive Utilities) -->
<script>
    (function () {
        var origWarn = console.warn;
        console.warn = function (msg) {
            if (typeof msg === 'string' && msg.includes('cdn.tailwindcss.com')) return;
            origWarn.apply(console, arguments);
        };
    })();
</script>
<script src="https://cdn.tailwindcss.com"></script>
<script>
    tailwind.config = {
        corePlugins: {
            preflight: false,
        }
    }
</script>

<!-- Pixel CSS -->
<link type="text/css" href="<?= WEB_ROOT; ?>css/neumorphism.css" rel="stylesheet">
<link type="text/css" href="<?= WEB_ROOT; ?>css/style.css?v=<?= APP_VERSION; ?>" rel="stylesheet">

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/lottie-web/5.12.2/lottie.min.js"></script>
<script src="https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js"></script>

<script src="<?= WEB_ROOT; ?>vendor/jquery/dist/jquery.min.js"></script>

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<!-- Smooth Hardware-Accelerated Page Entrance Animation (/animate) -->
<style>
@keyframes pageSmoothFadeIn {
    0% {
        opacity: 0;
        transform: translate3d(0, 6px, 0);
    }
    100% {
        opacity: 1;
        transform: translate3d(0, 0, 0);
    }
}

html:not(.page-loaded) #main-content-view,
html:not(.page-loaded) .page-view-wrapper {
    animation: pageSmoothFadeIn 0.22s cubic-bezier(0.16, 1, 0.3, 1) both;
    will-change: opacity, transform;
    backface-visibility: hidden;
}

/* Once page is loaded, permanently freeze animation to avoid modal-close reflow stutter */
html.page-loaded #main-content-view,
html.page-loaded .page-view-wrapper {
    animation: none !important;
    opacity: 1 !important;
    transform: none !important;
    will-change: auto !important;
}

/* Ensure backdrop dismiss transitions are smooth and don't flicker */
.modal-backdrop.fade {
    transition: opacity .15s linear !important;
}

@media (prefers-reduced-motion: reduce) {
    #main-content-view,
    .page-view-wrapper {
        animation: none !important;
        opacity: 1 !important;
        transform: none !important;
    }
}
</style>
<script>
    (function() {
        function markPageLoaded() {
            document.documentElement.classList.add('page-loaded');
        }
        if (document.readyState === 'complete' || document.readyState === 'interactive') {
            setTimeout(markPageLoaded, 250);
        } else {
            window.addEventListener('DOMContentLoaded', function() {
                setTimeout(markPageLoaded, 250);
            });
        }
    })();
</script>