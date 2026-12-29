<script>
	window.WEB_ROOT = "<?= WEB_ROOT; ?>";
	window.APP_VERSION = "<?= APP_VERSION; ?>";
</script>

<!-- Core -->
<script src="<?= WEB_ROOT; ?>vendor/popper.js/dist/umd/popper.min.js"></script>
<script src="<?= WEB_ROOT; ?>vendor/bootstrap/dist/js/bootstrap.min.js"></script>
<script src="<?= WEB_ROOT; ?>vendor/headroom.js/dist/headroom.min.js"></script>

<!-- DataTables -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<!-- Vendor JS -->
<script src="<?= WEB_ROOT; ?>vendor/onscreen/dist/on-screen.umd.min.js"></script>
<script src="<?= WEB_ROOT; ?>vendor/nouislider/distribute/nouislider.min.js"></script>
<script src="<?= WEB_ROOT; ?>vendor/bootstrap-datepicker/dist/js/bootstrap-datepicker.min.js"></script>
<script src="<?= WEB_ROOT; ?>vendor/waypoints/lib/jquery.waypoints.min.js"></script>
<script src="<?= WEB_ROOT; ?>vendor/jarallax/dist/jarallax.min.js"></script>
<script src="<?= WEB_ROOT; ?>vendor/jquery.counterup/jquery.counterup.min.js"></script>
<script src="<?= WEB_ROOT; ?>vendor/jquery-countdown/dist/jquery.countdown.min.js"></script>
<script src="<?= WEB_ROOT; ?>vendor/smooth-scroll/dist/smooth-scroll.polyfills.min.js"></script>
<script src="<?= WEB_ROOT; ?>vendor/prismjs/prism.js"></script>

<script async defer src="https://buttons.github.io/buttons.js"></script>

<!-- GSAP Animation Engine -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>

<!-- Neumorphism JS -->
<script src="<?= WEB_ROOT; ?>assets/js/neumorphism.js"></script>
<script src="<?= WEB_ROOT; ?>assets/js/cardThemes.js?v=<?= APP_VERSION; ?>"></script>
<script src="<?= WEB_ROOT; ?>assets/js/sweetAlert.js?v=<?= APP_VERSION; ?>"></script>
<script src="<?= WEB_ROOT; ?>assets/js/darkMode.js?v=<?= APP_VERSION; ?>"></script>
<script src="<?= WEB_ROOT; ?>assets/js/formSubmitLoader.js?v=<?= APP_VERSION; ?>"></script>
<script src="<?= WEB_ROOT; ?>assets/js/notifications-profile.js?v=<?= APP_VERSION; ?>"></script>

<script>
	// Set global WEB_ROOT for scripts and service workers
	window.WEB_ROOT = "<?= WEB_ROOT; ?>";

	// Console branding and security warning
	(function() {
		const css = {
			brand: 'color: #21AC4D; font-size: 24px; font-weight: 900; font-style: italic; letter-spacing: -0.5px;',
			tagline: 'color: #64748b; font-size: 11px; font-weight: 500; letter-spacing: 0.5px;',
			warning: 'color: #dc2626; font-size: 18px; font-weight: 700;',
			body: 'color: #334155; font-size: 12px; line-height: 1.6;',
			muted: 'color: #94a3b8; font-size: 11px;'
		};

		console.log('%cabacoos', css.brand);
		console.log('%cFINANCIAL MANAGEMENT SYSTEM', css.tagline);
		console.log('\n%cWARNING', css.warning);
		console.log('%cThis console is for developers only.\nPasting code here can compromise your account and financial data.\nIf someone told you to copy-paste something here, it is a scam.', css.body);
		console.log('\n%cFor security issues: trident3chnology@gmail.com', css.muted);
	})();

	// Guarantee modal dialogs always render on top of backdrops without screen blur
	$(document).on('show.bs.modal', '.modal', function () {
		$(this).appendTo('body');
	});
</script>

<!-- PWA Controller (Service Worker & Install Handler) -->
<script src="<?= WEB_ROOT; ?>assets/js/pwa.js?v=<?= APP_VERSION; ?>"></script>

<!-- Instant Page Prefetcher (Speculation Rules + Smart Hover Intent) -->
<script type="speculationrules">
{
  "prefetch": [
    {
      "source": "list",
      "urls": [
        "<?= WEB_ROOT; ?>",
        "<?= WEB_ROOT; ?>sub-account/",
        "<?= WEB_ROOT; ?>transaction/",
        "<?= WEB_ROOT; ?>category/",
        "<?= WEB_ROOT; ?>transfer/",
        "<?= WEB_ROOT; ?>report/",
        "<?= WEB_ROOT; ?>notifications/",
        "<?= WEB_ROOT; ?>profile/"
      ]
    }
  ]
}
</script>
<script>
(function() {
    const prefetchedUrls = new Set();
    function prefetchUrl(url) {
        if (!url || prefetchedUrls.has(url)) return;
        if (url.startsWith('#') || url.startsWith('javascript:') || url.includes('action=') || url.toLowerCase().includes('logout')) return;
        prefetchedUrls.add(url);
        const link = document.createElement('link');
        link.rel = 'prefetch';
        link.href = url;
        document.head.appendChild(link);
    }

    let prefetchTimeout = null;
    document.addEventListener('mouseover', function(e) {
        const a = e.target.closest('a[href], .sub-account[data-a-id]');
        if (!a) return;
        let url = a.getAttribute('href');
        if (!url && a.classList.contains('sub-account')) {
            url = '<?= WEB_ROOT; ?>sub-account/';
        }
        if (url) {
            clearTimeout(prefetchTimeout);
            prefetchTimeout = setTimeout(() => prefetchUrl(url), 65);
        }
    }, { passive: true });

    document.addEventListener('touchstart', function(e) {
        const a = e.target.closest('a[href], .sub-account[data-a-id]');
        if (!a) return;
        let url = a.getAttribute('href');
        if (!url && a.classList.contains('sub-account')) {
            url = '<?= WEB_ROOT; ?>sub-account/';
        }
        if (url) prefetchUrl(url);
    }, { passive: true });
})();
</script>


