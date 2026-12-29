/**
 * Abacoos PWA Manager
 * Handles Service Worker registration, install prompts, and connection status notifications.
 */
(function () {
  'use strict';

  var deferredPrompt = null;
  var webRoot = window.WEB_ROOT || '/abacoos-v2/';
  var appVersion = window.APP_VERSION || '2.3.7';
  var swUrl = (webRoot.endsWith('/') ? webRoot + 'sw.js' : webRoot + '/sw.js') + '?v=' + encodeURIComponent(appVersion);

  // Proactively purge old stale cache from client-side
  if (typeof caches !== 'undefined') {
    caches.delete('abacoos-pwa-v5').catch(function () {});
  }

  // 1. Register Service Worker
  if ('serviceWorker' in navigator) {
    window.addEventListener('load', function () {
      var refreshing = false;
      navigator.serviceWorker.addEventListener('controllerchange', function () {
        if (!refreshing) {
          refreshing = true;
          window.location.reload();
        }
      });

      navigator.serviceWorker
        .register(swUrl)
        .then(function (reg) {
          // Check for waiting worker
          if (reg.waiting) {
            reg.waiting.postMessage({ action: 'skipWaiting' });
          }

          // Trigger update check on every load
          if (typeof reg.update === 'function') {
            reg.update();
          }

          // Check for SW updates
          reg.onupdatefound = function () {
            var installingWorker = reg.installing;
            if (installingWorker) {
              installingWorker.onstatechange = function () {
                if (installingWorker.state === 'installed' && navigator.serviceWorker.controller) {
                  installingWorker.postMessage({ action: 'skipWaiting' });
                }
              };
            }
          };
        })
        .catch(function (err) {
          console.warn('[PWA] Service Worker registration failed:', err);
        });
    });
  }

  // 2. Check if already installed / standalone mode
  var isStandalone = window.matchMedia('(display-mode: standalone)').matches || window.navigator.standalone === true;

  // 3. Capture PWA Install Prompt
  window.addEventListener('beforeinstallprompt', function (e) {
    e.preventDefault();
    deferredPrompt = e;

    // Only suggest install if user hasn't dismissed it in the last 7 days
    var dismissedUntil = localStorage.getItem('abacoos_pwa_dismissed');
    if (dismissedUntil && Date.now() < parseInt(dismissedUntil, 10)) {
      return;
    }

    if (!isStandalone) {
      showInstallPromptBanner();
    }
  });

  // 4. Handle Successful Installation
  window.addEventListener('appinstalled', function () {
    deferredPrompt = null;
    hideInstallPromptBanner();
    showNotification('Abacoos installed successfully!', 'success');
  });

  // 5. Online / Offline Connectivity Notifications
  window.addEventListener('online', function () {
    showNotification('Back online! Reconnected to server.', 'success');
  });

  window.addEventListener('offline', function () {
    showNotification('You are currently offline. Cached resources remain accessible.', 'warning');
  });

  // UI Helpers
  function showNotification(msg, type) {
    var existingToast = document.getElementById('pwa-status-toast');
    if (existingToast) {
      existingToast.remove();
    }

    var iconClass = 'fa-info-circle';
    if (type === 'success') iconClass = 'fa-check-circle';
    if (type === 'warning') iconClass = 'fa-exclamation-triangle';

    var toast = document.createElement('div');
    toast.id = 'pwa-status-toast';
    toast.className = 'pwa-toast pwa-toast-' + (type || 'info');
    toast.innerHTML = '<i class="fas ' + iconClass + ' pwa-toast-icon"></i><span class="pwa-toast-text">' + msg + '</span>';

    document.body.appendChild(toast);

    setTimeout(function () {
      toast.classList.add('show');
    }, 50);

    setTimeout(function () {
      toast.classList.remove('show');
      setTimeout(function () {
        if (toast.parentNode) {
          toast.parentNode.removeChild(toast);
        }
      }, 300);
    }, 4000);
  }

  function showInstallPromptBanner() {
    if (document.getElementById('pwa-install-banner')) return;

    var banner = document.createElement('div');
    banner.id = 'pwa-install-banner';
    banner.className = 'pwa-install-banner';
    banner.innerHTML = `
      <div class="pwa-install-content">
        <div class="pwa-install-icon">
          <img src="${webRoot}assets/img/favicon/favicon-32x32.png" alt="Abacoos Logo" width="24" height="24">
        </div>
        <div class="pwa-install-text">
          <strong>Install Abacoos App</strong>
          <span>Faster access & standalone experience</span>
        </div>
      </div>
      <div class="pwa-install-actions">
        <button id="pwa-btn-install" class="pwa-btn-primary">Install</button>
        <button id="pwa-btn-dismiss" class="pwa-btn-dismiss" title="Dismiss">&times;</button>
      </div>
    `;

    document.body.appendChild(banner);

    // Fade in
    setTimeout(function () {
      banner.classList.add('visible');
    }, 200);

    // Event listeners
    document.getElementById('pwa-btn-install').addEventListener('click', function () {
      if (deferredPrompt) {
        deferredPrompt.prompt();
        deferredPrompt.userChoice.then(function (choiceResult) {
          if (choiceResult.outcome === 'accepted') {
            // User accepted the install prompt
          }
          deferredPrompt = null;
          hideInstallPromptBanner();
        });
      }
    });

    document.getElementById('pwa-btn-dismiss').addEventListener('click', function () {
      // Dismiss for 7 days
      localStorage.setItem('abacoos_pwa_dismissed', Date.now() + 7 * 24 * 60 * 60 * 1000);
      hideInstallPromptBanner();
    });
  }

  function hideInstallPromptBanner() {
    var banner = document.getElementById('pwa-install-banner');
    if (banner) {
      banner.classList.remove('visible');
      setTimeout(function () {
        if (banner.parentNode) {
          banner.parentNode.removeChild(banner);
        }
      }, 300);
    }
  }

  // Inject PWA styles dynamically
  var pwaStyle = document.createElement('style');
  pwaStyle.textContent = `
    .pwa-toast {
      position: fixed;
      bottom: 24px;
      right: 24px;
      background: #e6e7ee;
      color: #334155;
      padding: 12px 18px;
      border-radius: 50px;
      box-shadow: 4px 4px 10px #b8b9be, -4px -4px 10px #ffffff;
      border: 1px solid rgba(255, 255, 255, 0.7);
      font-size: 0.86rem;
      font-weight: 700;
      letter-spacing: -0.01em;
      z-index: 99999;
      opacity: 0;
      transform: translateY(20px) scale(0.96);
      transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
      display: inline-flex;
      align-items: center;
      gap: 10px;
      pointer-events: none;
    }
    .pwa-toast.show {
      opacity: 1;
      transform: translateY(0) scale(1);
    }
    .pwa-toast-icon {
      font-size: 1rem;
    }
    .pwa-toast-success {
      border-left: 3px solid #21AC4D;
    }
    .pwa-toast-success .pwa-toast-icon {
      color: #21AC4D;
    }
    .pwa-toast-warning {
      border-left: 3px solid #f59e0b;
    }
    .pwa-toast-warning .pwa-toast-icon {
      color: #f59e0b;
    }
    .pwa-toast-info {
      border-left: 3px solid #0284c7;
    }
    .pwa-toast-info .pwa-toast-icon {
      color: #0284c7;
    }

    /* Dark Mode PWA toast */
    body.dark-mode .pwa-toast {
      background: #1e293b !important;
      color: #f1f5f9 !important;
      border: 1px solid #334155 !important;
      box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.6), 0 0 0 1px rgba(255, 255, 255, 0.05) !important;
    }
    body.dark-mode .pwa-toast-success {
      border-left: 3px solid #22c55e !important;
    }
    body.dark-mode .pwa-toast-success .pwa-toast-icon {
      color: #4ade80 !important;
    }
    body.dark-mode .pwa-toast-warning {
      border-left: 3px solid #fbbf24 !important;
    }
    body.dark-mode .pwa-toast-warning .pwa-toast-icon {
      color: #fbbf24 !important;
    }
    body.dark-mode .pwa-toast-info {
      border-left: 3px solid #38bdf8 !important;
    }
    body.dark-mode .pwa-toast-info .pwa-toast-icon {
      color: #38bdf8 !important;
    }

    .pwa-install-banner {
      position: fixed;
      bottom: 24px;
      left: 50%;
      transform: translateX(-50%) translateY(40px);
      background: #ffffff;
      border: 1px solid rgba(0, 0, 0, 0.08);
      border-radius: 14px;
      padding: 12px 18px;
      box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.25), 0 1px 3px rgba(0, 0, 0, 0.06);
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 16px;
      z-index: 99998;
      opacity: 0;
      transition: all 0.35s cubic-bezier(0.16, 1, 0.3, 1);
      max-width: 90vw;
      width: 420px;
    }
    .pwa-install-banner.visible {
      opacity: 1;
      transform: translateX(-50%) translateY(0);
    }
    .pwa-install-content {
      display: flex;
      align-items: center;
      gap: 12px;
    }
    .pwa-install-icon {
      width: 36px;
      height: 36px;
      border-radius: 10px;
      background: #f1f5f9;
      border: 1px solid #e2e8f0;
      box-shadow: none;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .pwa-install-text {
      display: flex;
      flex-direction: column;
    }
    .pwa-install-text strong {
      font-size: 0.88rem;
      color: #0f172a;
      font-weight: 700;
    }
    .pwa-install-text span {
      font-size: 0.75rem;
      color: #64748b;
    }
    .pwa-install-actions {
      display: flex;
      align-items: center;
      gap: 8px;
    }
    .pwa-btn-primary {
      background: #21AC4D;
      color: #ffffff;
      border: none;
      padding: 7px 16px;
      border-radius: 8px;
      font-size: 0.82rem;
      font-weight: 700;
      cursor: pointer;
      box-shadow: none;
      transition: all 0.2s ease;
    }
    .pwa-btn-primary:hover {
      background: #19943f;
    }
    .pwa-btn-primary:active {
      transform: scale(0.97);
    }
    .pwa-btn-dismiss {
      background: transparent;
      border: none;
      color: #94a3b8;
      font-size: 1.25rem;
      line-height: 1;
      padding: 4px 8px;
      cursor: pointer;
      transition: color 0.15s ease;
    }
    .pwa-btn-dismiss:hover {
      color: #0f172a;
    }

    /* Dark Mode PWA banner overrides */
    body.dark-mode .pwa-install-banner {
      background: #1e293b !important;
      border: 1px solid #334155 !important;
      box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.6) !important;
    }
    body.dark-mode .pwa-install-icon {
      background: #0f172a !important;
      border-color: #334155 !important;
    }
    body.dark-mode .pwa-install-text strong {
      color: #f8fafc !important;
    }
    body.dark-mode .pwa-install-text span {
      color: #94a3b8 !important;
    }
    body.dark-mode .pwa-btn-dismiss {
      color: #94a3b8 !important;
    }
    body.dark-mode .pwa-btn-dismiss:hover {
      color: #f8fafc !important;
    }
  `;
  document.head.appendChild(pwaStyle);
})();
