/**
 * Abacoos Dark Mode Controller
 * - Josh W. Comeau Sun/Moon Theme Toggle Switch
 * - Preserves user preference in localStorage ('abacoos-theme')
 * - Full-screen expanding circular wave animation (/animate)
 * - Synchronizes all toggle switch inputs on desktop & mobile
 * - Updates meta theme-color for mobile PWA/browser chrome
 */
(function () {
    const THEME_STORAGE_KEY = 'abacoos-theme';
    const DARK_CLASS = 'dark-mode';

    function getPreferredTheme() {
        const stored = localStorage.getItem(THEME_STORAGE_KEY);
        if (stored === 'dark' || stored === 'light') {
            return stored;
        }
        const cookieMatch = document.cookie.match(new RegExp('(?:^|;\\s*)' + THEME_STORAGE_KEY + '=([^;]+)'));
        if (cookieMatch && (cookieMatch[1] === 'dark' || cookieMatch[1] === 'light')) {
            return cookieMatch[1];
        }
        return window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches
            ? 'dark'
            : 'light';
    }

    function applyTheme(theme, save = true) {
        const isDark = theme === 'dark';

        if (isDark) {
            document.documentElement.classList.add(DARK_CLASS);
            if (document.body) {
                document.body.classList.add(DARK_CLASS);
            }
        } else {
            document.documentElement.classList.remove(DARK_CLASS);
            if (document.body) {
                document.body.classList.remove(DARK_CLASS);
            }
        }

        // Sync all toggle switch inputs
        const toggles = document.querySelectorAll('.themeToggleInput');
        toggles.forEach(function (input) {
            input.checked = isDark;
            const parentLabel = input.closest('.themeToggle, .st-sunMoonThemeToggleBtn');
            if (parentLabel) {
                parentLabel.setAttribute('title', isDark ? 'Switch to light mode' : 'Switch to dark mode');
                parentLabel.setAttribute('aria-label', isDark ? 'Switch to light mode' : 'Switch to dark mode');
            }
        });

        // Update mobile theme color meta tag
        const metaThemeColor = document.querySelector('meta[name="theme-color"]');
        if (metaThemeColor) {
            metaThemeColor.setAttribute('content', isDark ? '#121214' : '#e6e7ee');
        }

        const metaTileColor = document.querySelector('meta[name="msapplication-TileColor"]');
        if (metaTileColor) {
            metaTileColor.setAttribute('content', isDark ? '#121214' : '#e6e7ee');
        }

        // Swap brand logo for dark/light mode
        const logos = document.querySelectorAll('.app-brand-logo');
        const rootPath = window.WEB_ROOT || '/abacoos-v2/';
        logos.forEach(function (img) {
            img.src = rootPath + (isDark ? 'assets/img/brand/logo-dark.png' : 'assets/img/brand/logo.png');
        });

        if (save) {
            localStorage.setItem(THEME_STORAGE_KEY, theme);
            document.cookie = THEME_STORAGE_KEY + '=' + theme + '; path=/; max-age=31536000; SameSite=Lax';
        }

        // Dispatch custom event in case charts or components need to re-render
        window.dispatchEvent(new CustomEvent('abacoos:themeChange', { detail: { theme, isDark } }));
    }

    let activeTransition = null;
    let activeFallbackWave = null;
    let activeFallbackAnim = null;

    function toggleThemeWithWave(nextTheme, originX, originY, sourceToggle) {
        const isReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        // If reduced motion is requested, do instant transition with zero motion
        if (isReduced) {
            applyTheme(nextTheme, true);
            return;
        }

        // Cancel any pending fallback animation if user clicks rapidly
        if (activeFallbackAnim) {
            try { activeFallbackAnim.cancel(); } catch (e) {}
            activeFallbackAnim = null;
        }
        if (activeFallbackWave && activeFallbackWave.parentNode) {
            try { activeFallbackWave.remove(); } catch (e) {}
            activeFallbackWave = null;
        }

        // If a native View Transition is currently running, skip starting a new one concurrently
        // to avoid browser layout thrashing / frame stuttering
        if (activeTransition) {
            try {
                if (typeof activeTransition.skipTransition === 'function') {
                    activeTransition.skipTransition();
                }
            } catch (e) {}
            activeTransition = null;
        }

        // Get coordinates from the source toggle button element directly
        let x = originX;
        let y = originY;
        let toggleElement = sourceToggle;

        // Always get fresh button position - prioritize the toggle that was actually clicked
        if (typeof x !== 'number' || isNaN(x) || typeof y !== 'number' || isNaN(y) || !toggleElement) {
            // Find ALL toggle buttons and pick the one that's actually visible and in viewport
            const allToggles = document.querySelectorAll('.st-sunMoonThemeToggleBtn, .themeToggle');
            let bestToggle = null;
            
            for (let i = 0; i < allToggles.length; i++) {
                const toggle = allToggles[i];
                const style = window.getComputedStyle(toggle);
                const rect = toggle.getBoundingClientRect();
                
                // Check if toggle is actually visible (not display:none, not hidden, and in viewport)
                const isVisible = style.display !== 'none' && 
                                style.visibility !== 'hidden' && 
                                style.opacity !== '0' &&
                                rect.width > 0 && 
                                rect.height > 0 &&
                                rect.top >= 0 &&
                                rect.top < window.innerHeight;
                
                if (isVisible) {
                    bestToggle = toggle;
                    break; // Use the first visible one
                }
            }
            
            if (bestToggle) {
                toggleElement = bestToggle;
                const r = bestToggle.getBoundingClientRect();
                x = r.left + r.width / 2;
                y = r.top + r.height / 2;
            } else {
                // Fallback: top-right corner
                x = window.innerWidth - 60;
                y = 50;
            }
        } else if (toggleElement) {
            // Recalculate from the toggle element to ensure fresh coordinates
            const r = toggleElement.getBoundingClientRect();
            x = r.left + r.width / 2;
            y = r.top + r.height / 2;
        }
        
        // Ensure coordinates are valid and within viewport
        if (x < 0 || x > window.innerWidth || y < 0 || y > window.innerHeight) {
            const anyToggle = document.querySelector('.themeToggle, .st-sunMoonThemeToggleBtn');
            if (anyToggle) {
                toggleElement = anyToggle;
                const r = anyToggle.getBoundingClientRect();
                x = r.left + r.width / 2;
                y = r.top + r.height / 2;
            }
        }

        // Add extra margin to ensure full screen coverage on all devices
        // Use exact radius calculation (same as View Transition API) for consistency
        const endRadius = Math.hypot(
            Math.max(x, window.innerWidth - x),
            Math.max(y, window.innerHeight - y)
        ); // Removed 1.5x multiplier for accurate shrink-back animation

        const isDark = nextTheme === 'dark';

        // Pre-configure CSS variables and transition direction for compositor-accelerated View Transition
        document.documentElement.style.setProperty('--wave-x', `${Math.round(x)}px`);
        document.documentElement.style.setProperty('--wave-y', `${Math.round(y)}px`);
        document.documentElement.style.setProperty('--wave-r', `${Math.ceil(endRadius)}px`);
        document.documentElement.setAttribute('data-theme-transition', isDark ? 'to-dark' : 'to-light');

        // Native View Transition API (Chrome, Edge, Safari 18+)
        // Note: Mobile browsers have issues with View Transition coordinate systems
        // Use hardware-accelerated fallback for better mobile compatibility
        const isMobileDevice = /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent);
        
        if (typeof document.startViewTransition === 'function' && !isMobileDevice) {
            try {
                const transition = document.startViewTransition(function () {
                    // Apply theme immediately so overlay can shrink to reveal it
                    applyTheme(nextTheme, true);
                });
                activeTransition = transition;

                if (transition && transition.ready && typeof transition.ready.then === 'function') {
                    transition.ready.then(function () {
                        try {
                            // Recalculate from toggleElement to get current position
                            var clipRadius = endRadius;
                            var clipX = x;
                            var clipY = y;
                            
                            // Use the actual toggle button position if available
                            if (toggleElement && toggleElement.getBoundingClientRect) {
                                var freshRect = toggleElement.getBoundingClientRect();
                                if (freshRect.width > 0 && freshRect.height > 0) {
                                    clipX = freshRect.left + freshRect.width / 2;
                                    clipY = freshRect.top + freshRect.height / 2;
                                    
                                    // Update CSS variables with fresh coordinates
                                    document.documentElement.style.setProperty('--wave-x', Math.round(clipX) + 'px');
                                    document.documentElement.style.setProperty('--wave-y', Math.round(clipY) + 'px');
                                }
                            }

                            if (isDark) {
                                // Light → Dark: new (dark) snapshot expands outward from button
                                document.documentElement.animate([
                                    { clipPath: 'circle(0px at ' + clipX + 'px ' + clipY + 'px)' },
                                    { clipPath: 'circle(' + clipRadius + 'px at ' + clipX + 'px ' + clipY + 'px)' }
                                ], {
                                    duration: 320,
                                    easing: 'cubic-bezier(0.16, 1, 0.3, 1)',
                                    fill: 'forwards',
                                    pseudoElement: '::view-transition-new(root)'
                                });
                            } else {
                                // Dark → Light: old (dark) snapshot contracts back into button
                                document.documentElement.animate([
                                    { clipPath: 'circle(' + clipRadius + 'px at ' + clipX + 'px ' + clipY + 'px)' },
                                    { clipPath: 'circle(0px at ' + clipX + 'px ' + clipY + 'px)' }
                                ], {
                                    duration: 320,
                                    easing: 'cubic-bezier(0.16, 1, 0.3, 1)',
                                    fill: 'forwards',
                                    pseudoElement: '::view-transition-old(root)'
                                });
                            }
                        } catch (e) {
                            // Handled by declarative CSS keyframes if pseudoElement is unsupported
                        }
                    }).catch(function () {});
                }

                const cleanup = function () {
                    if (activeTransition === transition) {
                        activeTransition = null;
                    }
                    document.documentElement.removeAttribute('data-theme-transition');
                };

                if (transition && transition.finished && typeof transition.finished.finally === 'function') {
                    transition.finished.finally(cleanup);
                } else {
                    setTimeout(cleanup, 280);
                }
                return;
            } catch (err) {
                activeTransition = null;
                document.documentElement.removeAttribute('data-theme-transition');
                applyTheme(nextTheme, true);
            }
        }

        // Hardware-Accelerated Fallback Wave Overlay (mobile browsers & Firefox)
        // Both directions use same pattern: expand wave -> shrink wave
        // With logo in the center for brand consistency
        const wave = document.createElement('div');
        wave.className = 'theme-wave-fallback';
        activeFallbackWave = wave;

        const rootPath = window.WEB_ROOT || '/abacoos-v2/';

        if (isDark) {
            // Light -> Dark: Dark wave with dark logo expands then shrinks back
            wave.style.cssText = `
                position: fixed;
                top: 0;
                left: 0;
                width: 100vw;
                height: 100vh;
                z-index: 999998;
                pointer-events: none;
                background-color: #121214;
                clip-path: circle(0px at ${x}px ${y}px);
                -webkit-clip-path: circle(0px at ${x}px ${y}px);
                transform: translate3d(0, 0, 0);
                will-change: clip-path;
                display: flex;
                align-items: center;
                justify-content: center;
            `;
            
            // Add dark mode logo in the center
            const logo = document.createElement('img');
            logo.src = rootPath + 'assets/img/brand/logo-dark.png';
            logo.style.cssText = `
                width: 180px;
                height: auto;
                opacity: 0;
                transition: opacity 0.2s ease;
            `;
            wave.appendChild(logo);
            document.body.appendChild(wave);

            // Get button position
            let finalX = x;
            let finalY = y;
            if (toggleElement) {
                const rect = toggleElement.getBoundingClientRect();
                finalX = rect.left + rect.width / 2;
                finalY = rect.top + rect.height / 2;
            }

            // Wait for overlay to be composited
            requestAnimationFrame(function () {
                requestAnimationFrame(function () {
                    // Step 1: Expand wave outward (0 -> full screen)
                    const expandAnim = wave.animate([
                        { clipPath: `circle(0px at ${finalX}px ${finalY}px)` },
                        { clipPath: `circle(${endRadius}px at ${finalX}px ${finalY}px)` }
                    ], {
                        duration: 300,
                        easing: 'cubic-bezier(0.16, 1, 0.3, 1)',
                        fill: 'forwards'
                    });

                    // Fade in logo as wave expands
                    setTimeout(function() {
                        logo.style.opacity = '1';
                    }, 100);

                    expandAnim.onfinish = function () {
                        // Apply theme when wave is fully expanded
                        document.documentElement.classList.add('preload');
                        applyTheme('dark', true);
                        
                        setTimeout(function() {
                            document.documentElement.classList.remove('preload');
                            
                            // Fade out logo before shrinking
                            logo.style.opacity = '0';
                            
                            // Step 2: Shrink wave back to button (full screen -> 0)
                            setTimeout(function() {
                                const shrinkAnim = wave.animate([
                                    { clipPath: `circle(${endRadius}px at ${finalX}px ${finalY}px)` },
                                    { clipPath: `circle(0px at ${finalX}px ${finalY}px)` }
                                ], {
                                    duration: 300,
                                    easing: 'cubic-bezier(0.16, 1, 0.3, 1)',
                                    fill: 'forwards'
                                });
                                activeFallbackAnim = shrinkAnim;

                                shrinkAnim.onfinish = function () {
                                    if (wave.parentNode) wave.remove();
                                    if (activeFallbackWave === wave) activeFallbackWave = null;
                                    if (activeFallbackAnim === shrinkAnim) activeFallbackAnim = null;
                                };
                            }, 100);
                        }, 50);
                    };
                });
            });
        } else {
            // Dark -> Light: Light wave with light logo expands then shrinks back
            wave.style.cssText = `
                position: fixed;
                top: 0;
                left: 0;
                width: 100vw;
                height: 100vh;
                z-index: 999998;
                pointer-events: none;
                background-color: #ffffff;
                clip-path: circle(0px at ${x}px ${y}px);
                -webkit-clip-path: circle(0px at ${x}px ${y}px);
                transform: translate3d(0, 0, 0);
                will-change: clip-path;
                display: flex;
                align-items: center;
                justify-content: center;
            `;
            
            // Add light mode logo in the center
            const logo = document.createElement('img');
            logo.src = rootPath + 'assets/img/brand/logo.png';
            logo.style.cssText = `
                width: 180px;
                height: auto;
                opacity: 0;
                transition: opacity 0.2s ease;
            `;
            wave.appendChild(logo);
            document.body.appendChild(wave);

            // Get button position
            let finalX = x;
            let finalY = y;
            if (toggleElement) {
                const rect = toggleElement.getBoundingClientRect();
                finalX = rect.left + rect.width / 2;
                finalY = rect.top + rect.height / 2;
            }

            // Wait for overlay to be composited
            requestAnimationFrame(function () {
                requestAnimationFrame(function () {
                    // Step 1: Expand wave outward (0 -> full screen)
                    const expandAnim = wave.animate([
                        { clipPath: `circle(0px at ${finalX}px ${finalY}px)` },
                        { clipPath: `circle(${endRadius}px at ${finalX}px ${finalY}px)` }
                    ], {
                        duration: 300,
                        easing: 'cubic-bezier(0.16, 1, 0.3, 1)',
                        fill: 'forwards'
                    });

                    // Fade in logo as wave expands
                    setTimeout(function() {
                        logo.style.opacity = '1';
                    }, 100);

                    expandAnim.onfinish = function () {
                        // Apply theme when wave is fully expanded
                        document.documentElement.classList.add('preload');
                        applyTheme('light', true);
                        
                        setTimeout(function() {
                            document.documentElement.classList.remove('preload');
                            
                            // Fade out logo before shrinking
                            logo.style.opacity = '0';
                            
                            // Step 2: Shrink wave back to button (full screen -> 0)
                            setTimeout(function() {
                                const shrinkAnim = wave.animate([
                                    { clipPath: `circle(${endRadius}px at ${finalX}px ${finalY}px)` },
                                    { clipPath: `circle(0px at ${finalX}px ${finalY}px)` }
                                ], {
                                    duration: 300,
                                    easing: 'cubic-bezier(0.16, 1, 0.3, 1)',
                                    fill: 'forwards'
                                });
                                activeFallbackAnim = shrinkAnim;

                                shrinkAnim.onfinish = function () {
                                    if (wave.parentNode) wave.remove();
                                    if (activeFallbackWave === wave) activeFallbackWave = null;
                                    if (activeFallbackAnim === shrinkAnim) activeFallbackAnim = null;
                                };
                            }, 100);
                        }, 50);
                    };
                });
            });
        }
    }

    function initTheme() {
        const currentTheme = getPreferredTheme();
        applyTheme(currentTheme, false);

        // Global delegated change event for theme toggles
        document.addEventListener('change', function (e) {
            if (e.target && e.target.classList.contains('themeToggleInput')) {
                const nextTheme = e.target.checked ? 'dark' : 'light';
                
                // Get the actual toggle button element that was clicked
                let toggle = e.target.closest('.st-sunMoonThemeToggleBtn, .themeToggle');
                
                // CRITICAL FIX: Ensure we're using a VISIBLE toggle
                // On mobile, both header and drawer toggles exist, but only one is visible at a time
                if (toggle) {
                    const style = window.getComputedStyle(toggle);
                    const rect = toggle.getBoundingClientRect();
                    const isVisible = style.display !== 'none' && 
                                    style.visibility !== 'hidden' && 
                                    style.opacity !== '0' &&
                                    rect.width > 0 && 
                                    rect.height > 0;
                    
                    // If the found toggle is not visible, find the visible one
                    if (!isVisible) {
                        const allToggles = document.querySelectorAll('.st-sunMoonThemeToggleBtn, .themeToggle');
                        for (let i = 0; i < allToggles.length; i++) {
                            const testToggle = allToggles[i];
                            const testStyle = window.getComputedStyle(testToggle);
                            const testRect = testToggle.getBoundingClientRect();
                            const testVisible = testStyle.display !== 'none' && 
                                            testStyle.visibility !== 'hidden' && 
                                            testStyle.opacity !== '0' &&
                                            testRect.width > 0 && 
                                            testRect.height > 0;
                            
                            if (testVisible) {
                                toggle = testToggle;
                                break;
                            }
                        }
                    }
                }
                
                if (toggle) {
                    // Get FRESH bounding rect at toggle time
                    const rect = toggle.getBoundingClientRect();
                    const coords = { 
                        x: rect.left + rect.width / 2, 
                        y: rect.top + rect.height / 2
                    };
                    
                    // Pass the toggle element itself to the animation function
                    toggleThemeWithWave(nextTheme, coords.x, coords.y, toggle);
                } else {
                    // Fallback: find ANY visible toggle button and use its current position
                    const allToggles = document.querySelectorAll('.st-sunMoonThemeToggleBtn, .themeToggle');
                    let visibleToggle = null;
                    
                    for (let i = 0; i < allToggles.length; i++) {
                        const testToggle = allToggles[i];
                        const testStyle = window.getComputedStyle(testToggle);
                        const testRect = testToggle.getBoundingClientRect();
                        const isVisible = testStyle.display !== 'none' && 
                                        testStyle.visibility !== 'hidden' && 
                                        testStyle.opacity !== '0' &&
                                        testRect.width > 0 && 
                                        testRect.height > 0;
                        
                        if (isVisible) {
                            visibleToggle = testToggle;
                            break;
                        }
                    }
                    
                    if (visibleToggle) {
                        const rect = visibleToggle.getBoundingClientRect();
                        const coords = { 
                            x: rect.left + rect.width / 2, 
                            y: rect.top + rect.height / 2
                        };
                        toggleThemeWithWave(nextTheme, coords.x, coords.y, visibleToggle);
                    } else {
                        // Last resort: center top of screen
                        toggleThemeWithWave(nextTheme, window.innerWidth / 2, 50, null);
                    }
                }
            }
        });

        // Listen for OS system theme changes if user hasn't explicitly set a preference
        if (window.matchMedia) {
            window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', function (e) {
                if (!localStorage.getItem(THEME_STORAGE_KEY)) {
                    applyTheme(e.matches ? 'dark' : 'light', false);
                }
            });
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initTheme);
    } else {
        initTheme();
    }

    // Expose utility globally
    window.AbacoosTheme = {
        getTheme: function () {
            return (document.body && document.body.classList.contains(DARK_CLASS)) ? 'dark' : 'light';
        },
        setTheme: applyTheme,
        toggle: function (originX, originY) {
            const current = this.getTheme();
            const nextTheme = current === 'dark' ? 'light' : 'dark';
            toggleThemeWithWave(nextTheme, originX, originY);
        }
    };
})();
