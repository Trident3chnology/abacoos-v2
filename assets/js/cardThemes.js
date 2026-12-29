/**
 * Pro-Max Bank Logos & Vector Card Templates (/ui-ux-pro-max)
 * Verified SVG Fill Color Mappings:
 * - BDO -> Deep Navy Blue (tpl-19: 19.svg #00026C)
 * - China Bank -> Bank Red (tpl-17: 17.svg #6D0000)
 * - BPI -> Crimson Red (tpl-67: 67.svg #991111)
 * - Metrobank -> Royal Blue (tpl-70: 70.svg #0E20CA)
 * - PNB -> Deep Navy Blue (tpl-71: 71.svg #050D58)
 * - Security Bank -> Teal Green (tpl-69: 69.svg #11996C)
 * - UnionBank -> Amber Orange (tpl-24: 24.svg #9E5200)
 */
function getWebRootPath() {
    if (typeof window.WEB_ROOT !== 'undefined' && window.WEB_ROOT) {
        return window.WEB_ROOT.endsWith('/') ? window.WEB_ROOT : window.WEB_ROOT + '/';
    }
    // Auto-detect based on current pathname or hostname
    const hostname = window.location.hostname || '';
    const pathname = window.location.pathname || '';
    
    // Check if it's a subdomain (abacoosv2.abacoos.net) - root is /
    if (hostname.includes('abacoosv2.')) return '/';
    
    // Check if it's in a subdirectory
    if (pathname.includes('/abacoosv2/')) return '/abacoosv2/';
    if (pathname.includes('/abacoos-v2/')) return '/abacoos-v2/';
    
    return '/';
}
var WEB_ROOT_PATH = getWebRootPath();

function resolveAssetUrl(relativePath) {
    const root = getWebRootPath();
    const cleanPath = relativePath.startsWith('/') ? relativePath.slice(1) : relativePath;
    return encodeURI(root + cleanPath);
}

const BANK_LOGOS = {
    'none': {
        id: 'none',
        name: 'No Logo',
        logoUrl: null,
        logoText: '',
        badgeBg: 'transparent',
        badgeText: 'transparent',
        defaultTemplate: 'default',
        logoFilter: 'none'
    },
    'default': {
        id: 'default',
        name: 'Default Wallet',
        logoUrl: null,
        logoText: 'WALLET',
        badgeBg: 'rgba(33, 172, 77, 0.12)',
        badgeText: '#21AC4D',
        defaultTemplate: 'default',
        logoFilter: 'none'
    },
    'bdo': {
        id: 'bdo',
        name: 'BDO Unibank',
        logoUrl: resolveAssetUrl('assets/bank/bank logo/BDO Unibank Logo.svg'),
        logoText: 'BDO',
        defaultTemplate: 'tpl-19', // BDO Deep Navy Blue (19.svg #00026C)
        logoFilter: 'brightness(0) invert(1)'
    },
    'bpi': {
        id: 'bpi',
        name: 'BPI Bank',
        logoUrl: resolveAssetUrl('assets/bank/bank logo/BPI Logo.svg'),
        logoText: 'BPI',
        defaultTemplate: 'tpl-67', // BPI Crimson Red (67.svg #991111)
        logoFilter: 'brightness(0) invert(1)'
    },
    'chinabank': {
        id: 'chinabank',
        name: 'China Bank',
        logoUrl: resolveAssetUrl('assets/bank/bank logo/China Bank Logo.svg'),
        logoText: 'CBC',
        defaultTemplate: 'tpl-17', // China Bank Red (17.svg #6D0000)
        logoFilter: 'brightness(0) invert(1)'
    },
    'metrobank': {
        id: 'metrobank',
        name: 'Metrobank',
        logoUrl: resolveAssetUrl('assets/bank/bank logo/Metrobank Logo.svg'),
        logoText: 'MB',
        defaultTemplate: 'tpl-70', // Metrobank Royal Blue (70.svg #0E20CA)
        logoFilter: 'brightness(0) invert(1)'
    },
    'pnb': {
        id: 'pnb',
        name: 'PNB Bank',
        logoUrl: resolveAssetUrl('assets/bank/bank logo/Philippine National Bank Logo.svg'),
        logoText: 'PNB',
        defaultTemplate: 'tpl-71', // PNB Deep Navy Blue (71.svg #050D58)
        logoFilter: 'none'
    },
    'secbank': {
        id: 'secbank',
        name: 'Security Bank',
        logoUrl: resolveAssetUrl('assets/bank/bank logo/Security Bank Logo.svg'),
        logoText: 'SECB',
        defaultTemplate: 'tpl-69', // Security Bank Teal Green (69.svg #11996C)
        logoFilter: 'brightness(0) invert(1)'
    },
    'unionbank': {
        id: 'unionbank',
        name: 'UnionBank',
        logoUrl: resolveAssetUrl('assets/bank/bank logo/UnionBank Logo.svg'),
        logoText: 'UB',
        defaultTemplate: 'tpl-24', // UnionBank Amber Orange (24.svg #9E5200)
        logoFilter: 'brightness(0) invert(1)'
    }
};

const CARD_TEMPLATES = {
    'default': {
        id: 'default',
        name: 'Neumorphic Soft',
        bg: '#e6e7ee',
        svgUrl: null,
        textColor: '#0f172a',
        subTextColor: '#64748b',
        shadow: '6px 6px 14px #b8b9be, -6px -6px 14px #ffffff',
        isNeumorphic: true
    },
    // Template Group 1 (bank-template_1)
    'tpl-16': {
        id: 'tpl-16',
        name: 'Obsidian Dark',
        bg: '#000000',
        svgUrl: resolveAssetUrl('assets/bank/bank-template_1/16.svg'),
        textColor: '#ffffff',
        subTextColor: '#cbd5e1',
        shadow: '0 12px 28px -6px rgba(15, 23, 42, 0.65)',
        isNeumorphic: false
    },
    'tpl-17': {
        id: 'tpl-17',
        name: 'China Bank Red',
        bg: '#6D0000',
        svgUrl: resolveAssetUrl('assets/bank/bank-template_1/17.svg'),
        textColor: '#ffffff',
        subTextColor: '#fca5a5',
        shadow: '0 12px 28px -6px rgba(109, 0, 0, 0.65)',
        isNeumorphic: false
    },
    'tpl-18': {
        id: 'tpl-18',
        name: 'Bronze Gold',
        bg: '#866900',
        svgUrl: resolveAssetUrl('assets/bank/bank-template_1/18.svg'),
        textColor: '#ffffff',
        subTextColor: '#fef08a',
        shadow: '0 12px 28px -6px rgba(134, 105, 0, 0.65)',
        isNeumorphic: false
    },
    'tpl-19': {
        id: 'tpl-19',
        name: 'BDO Deep Navy',
        bg: '#00026C',
        svgUrl: resolveAssetUrl('assets/bank/bank-template_1/19.svg'),
        textColor: '#ffffff',
        subTextColor: '#93c5fd',
        shadow: '0 12px 28px -6px rgba(0, 2, 108, 0.65)',
        isNeumorphic: false
    },
    'tpl-23': {
        id: 'tpl-23',
        name: 'Slate Grey',
        bg: '#5D5D5D',
        svgUrl: resolveAssetUrl('assets/bank/bank-template_1/23.svg'),
        textColor: '#ffffff',
        subTextColor: '#e2e8f0',
        shadow: '0 12px 28px -6px rgba(93, 93, 93, 0.65)',
        isNeumorphic: false
    },
    'tpl-24': {
        id: 'tpl-24',
        name: 'UnionBank Amber Orange',
        bg: '#9E5200',
        svgUrl: resolveAssetUrl('assets/bank/bank-template_1/24.svg'),
        textColor: '#ffffff',
        subTextColor: '#ffedd5',
        shadow: '0 12px 28px -6px rgba(158, 82, 0, 0.65)',
        isNeumorphic: false
    },
    'tpl-25': {
        id: 'tpl-25',
        name: 'Dark Teal',
        bg: '#025F59',
        svgUrl: resolveAssetUrl('assets/bank/bank-template_1/25.svg'),
        textColor: '#ffffff',
        subTextColor: '#99f6e4',
        shadow: '0 12px 28px -6px rgba(2, 95, 89, 0.65)',
        isNeumorphic: false
    },

    // Template Group 2 (bank-template_2)
    'tpl-26': {
        id: 'tpl-26',
        name: 'Template 26',
        bg: '#1e293b',
        svgUrl: resolveAssetUrl('assets/bank/bank-template_2/26.svg'),
        textColor: '#ffffff',
        subTextColor: '#cbd5e1',
        shadow: '0 12px 28px -6px rgba(30, 41, 59, 0.65)',
        isNeumorphic: false
    },
    'tpl-27': {
        id: 'tpl-27',
        name: 'Template 27',
        bg: '#1d4ed8',
        svgUrl: resolveAssetUrl('assets/bank/bank-template_2/27.svg'),
        textColor: '#ffffff',
        subTextColor: '#bfdbfe',
        shadow: '0 12px 28px -6px rgba(29, 78, 216, 0.65)',
        isNeumorphic: false
    },
    'tpl-28': {
        id: 'tpl-28',
        name: 'Template 28',
        bg: '#be123c',
        svgUrl: resolveAssetUrl('assets/bank/bank-template_2/28.svg'),
        textColor: '#ffffff',
        subTextColor: '#fecdd3',
        shadow: '0 12px 28px -6px rgba(190, 18, 60, 0.65)',
        isNeumorphic: false
    },
    'tpl-29': {
        id: 'tpl-29',
        name: 'Template 29',
        bg: '#047857',
        svgUrl: resolveAssetUrl('assets/bank/bank-template_2/29.svg'),
        textColor: '#ffffff',
        subTextColor: '#a7f3d0',
        shadow: '0 12px 28px -6px rgba(4, 120, 87, 0.65)',
        isNeumorphic: false
    },
    'tpl-30': {
        id: 'tpl-30',
        name: 'Template 30',
        bg: '#b45309',
        svgUrl: resolveAssetUrl('assets/bank/bank-template_2/30.svg'),
        textColor: '#ffffff',
        subTextColor: '#fef08a',
        shadow: '0 12px 28px -6px rgba(180, 83, 9, 0.65)',
        isNeumorphic: false
    },

    // Template Group 3 (bank-template_3)
    'tpl-66': {
        id: 'tpl-66',
        name: 'Purple Prism',
        bg: '#36048B',
        svgUrl: resolveAssetUrl('assets/bank/bank-template_5/66.svg'),
        textColor: '#ffffff',
        subTextColor: '#ddd6fe',
        shadow: '0 12px 28px -6px rgba(54, 4, 139, 0.65)',
        isNeumorphic: false
    },
    'tpl-67': {
        id: 'tpl-67',
        name: 'BPI Crimson Red',
        bg: '#991111',
        svgUrl: resolveAssetUrl('assets/bank/bank-template_5/67.svg'),
        textColor: '#ffffff',
        subTextColor: '#fca5a5',
        shadow: '0 12px 28px -6px rgba(153, 17, 17, 0.65)',
        isNeumorphic: false
    },
    'tpl-68': {
        id: 'tpl-68',
        name: 'Olive Gold',
        bg: '#55660A',
        svgUrl: resolveAssetUrl('assets/bank/bank-template_5/68.svg'),
        textColor: '#ffffff',
        subTextColor: '#fef08a',
        shadow: '0 12px 28px -6px rgba(85, 102, 10, 0.65)',
        isNeumorphic: false
    },
    'tpl-69': {
        id: 'tpl-69',
        name: 'Security Bank Teal',
        bg: '#11996C',
        svgUrl: resolveAssetUrl('assets/bank/bank-template_5/69.svg'),
        textColor: '#ffffff',
        subTextColor: '#a7f3d0',
        shadow: '0 12px 28px -6px rgba(17, 153, 108, 0.65)',
        isNeumorphic: false
    },
    'tpl-70': {
        id: 'tpl-70',
        name: 'Metrobank Royal Blue',
        bg: '#0E20CA',
        svgUrl: resolveAssetUrl('assets/bank/bank-template_5/70.svg'),
        textColor: '#ffffff',
        subTextColor: '#93c5fd',
        shadow: '0 12px 28px -6px rgba(14, 32, 202, 0.65)',
        isNeumorphic: false
    },

    // Template Group 4 (bank-template_4)
    'tpl-71': {
        id: 'tpl-71',
        name: 'PNB Deep Navy',
        bg: '#050D58',
        svgUrl: resolveAssetUrl('assets/bank/bank-template_4/71.svg'),
        textColor: '#ffffff',
        subTextColor: '#cbd5e1',
        shadow: '0 12px 28px -6px rgba(5, 13, 88, 0.65)',
        isNeumorphic: false
    },
    'tpl-72': {
        id: 'tpl-72',
        name: 'Coffee Brown',
        bg: '#634736',
        svgUrl: resolveAssetUrl('assets/bank/bank-template_4/72.svg'),
        textColor: '#ffffff',
        subTextColor: '#fed7aa',
        shadow: '0 12px 28px -6px rgba(99, 71, 54, 0.65)',
        isNeumorphic: false
    },
    'tpl-73': {
        id: 'tpl-73',
        name: 'Deep Cyan',
        bg: '#0C817D',
        svgUrl: resolveAssetUrl('assets/bank/bank-template_4/73.svg'),
        textColor: '#ffffff',
        subTextColor: '#99f6e4',
        shadow: '0 12px 28px -6px rgba(12, 129, 125, 0.65)',
        isNeumorphic: false
    },
    'tpl-74': {
        id: 'tpl-74',
        name: 'Template 74',
        bg: '#1e1b4b',
        svgUrl: resolveAssetUrl('assets/bank/bank-template_4/74.svg'),
        textColor: '#ffffff',
        subTextColor: '#e0e7ff',
        shadow: '0 12px 28px -6px rgba(30, 27, 75, 0.65)',
        isNeumorphic: false
    },
    'tpl-75': {
        id: 'tpl-75',
        name: 'Template 75',
        bg: '#0f766e',
        svgUrl: resolveAssetUrl('assets/bank/bank-template_4/75.svg'),
        textColor: '#ffffff',
        subTextColor: '#ccfbf1',
        shadow: '0 12px 28px -6px rgba(15, 118, 110, 0.65)',
        isNeumorphic: false
    }
};

// Smart Card Contrast & Luminance Detection Cache
const _cardBrightnessCache = new Map();

/**
 * Calculate perceived luminance of a hex or rgb/rgba color string (0 - 255)
 */
function getColorBrightness(colorStr) {
    if (!colorStr) return 0;
    const str = String(colorStr).trim().toLowerCase();

    // Transparent
    if (str === 'transparent' || str === 'rgba(0, 0, 0, 0)' || str === 'none') {
        return 240; // treat transparent neumorphic background as light
    }

    // Hex code #fff or #ffffff
    if (str.startsWith('#')) {
        let hex = str.slice(1);
        if (hex.length === 3) {
            hex = hex.split('').map(c => c + c).join('');
        }
        if (hex.length >= 6) {
            const r = parseInt(hex.substring(0, 2), 16) || 0;
            const g = parseInt(hex.substring(2, 4), 16) || 0;
            const b = parseInt(hex.substring(4, 6), 16) || 0;
            return (0.299 * r + 0.587 * g + 0.114 * b);
        }
    }

    // rgb/rgba
    const rgbMatch = str.match(/rgba?\((\d+),\s*(\d+),\s*(\d+)/);
    if (rgbMatch) {
        return (0.299 * parseInt(rgbMatch[1], 10) + 0.587 * parseInt(rgbMatch[2], 10) + 0.114 * parseInt(rgbMatch[3], 10));
    }

    return 0; // Default dark
}

/**
 * Detect whether an image is predominantly light or dark using downsampled 16x16 canvas
 * @param {string} imgSrc - Image URL, blob URL, or base64 data URL
 * @param {function(boolean)} callback - Receives true if light, false if dark
 */
function getImageBrightness(imgSrc, callback) {
    if (!imgSrc || typeof callback !== 'function') return;

    if (_cardBrightnessCache.has(imgSrc)) {
        callback(_cardBrightnessCache.get(imgSrc));
        return;
    }

    const img = new Image();
    // Only set crossOrigin for remote http/https URLs that are from a different origin.
    // Setting crossOrigin on data:, blob:, or same-origin paths causes CORS canvas blocks in browsers!
    if (imgSrc.startsWith('http://') || imgSrc.startsWith('https://')) {
        try {
            const urlObj = new URL(imgSrc);
            if (urlObj.origin !== window.location.origin) {
                img.crossOrigin = 'Anonymous';
            }
        } catch (e) {
            img.crossOrigin = 'Anonymous';
        }
    }

    img.onload = function () {
        try {
            const canvas = document.createElement('canvas');
            canvas.width = 16;
            canvas.height = 16;
            const ctx = canvas.getContext('2d', { willReadFrequently: true });
            if (!ctx) {
                _cardBrightnessCache.set(imgSrc, false);
                callback(false);
                return;
            }

            ctx.drawImage(img, 0, 0, 16, 16);
            const imgData = ctx.getImageData(0, 0, 16, 16).data;
            let totalBrightness = 0;
            let sampleCount = 0;

            for (let y = 0; y < 16; y++) {
                for (let x = 0; x < 16; x++) {
                    const idx = (y * 16 + x) * 4;
                    const a = imgData[idx + 3];
                    // Only consider non-transparent pixels
                    if (a > 30) {
                        const r = imgData[idx];
                        const g = imgData[idx + 1];
                        const b = imgData[idx + 2];
                        const lum = (0.299 * r + 0.587 * g + 0.114 * b);
                        // Weight the left half where account name & balance reside
                        const weight = (x < 11 && y < 13) ? 2 : 1;
                        totalBrightness += (lum * weight);
                        sampleCount += weight;
                    }
                }
            }

            const avgBrightness = sampleCount > 0 ? (totalBrightness / sampleCount) : 128;
            const isLight = avgBrightness >= 135;
            _cardBrightnessCache.set(imgSrc, isLight);
            callback(isLight);
        } catch (e) {
            const lower = (imgSrc || '').toLowerCase();
            const isPale = lower.includes('white') || lower.includes('light') || lower.includes('pink') || lower.includes('pastel') || lower.includes('kitty') || lower.includes('yellow');
            _cardBrightnessCache.set(imgSrc, isPale);
            callback(isPale);
        }
    };

    img.onerror = function () {
        const lower = (imgSrc || '').toLowerCase();
        const isPale = lower.includes('white') || lower.includes('light') || lower.includes('pink') || lower.includes('pastel') || lower.includes('kitty') || lower.includes('yellow');
        _cardBrightnessCache.set(imgSrc, isPale);
        callback(isPale);
    };

    img.src = imgSrc;
}

/**
 * Smart Auto-Invert Contrast Applicator (/impeccable)
 * Automatically adapts text, balance, cents, wifi, labels, and borders based on card background luminance.
 * If light: font turns dark (#0f172a / #475569), no text-shadow
 * If dark: font turns white (#ffffff / #cbd5e1), no text-shadow
 */
function applySmartCardContrast(cardElement, bgUrlOrColor) {
    if (!cardElement) return;
    const card = (cardElement instanceof jQuery) ? cardElement[0] : cardElement;
    if (!card) return;

    function applyContrast(isLight) {
        const textColor = isLight ? '#0f172a' : '#ffffff';
        const subTextColor = isLight ? '#475569' : 'rgba(255, 255, 255, 0.78)';
        const tapBorder = isLight ? '1px solid rgba(15, 23, 42, 0.15)' : '1px solid rgba(255, 255, 255, 0.2)';

        card.classList.toggle('card-theme-light', isLight);
        card.classList.toggle('card-theme-dark', !isLight);
        card.style.setProperty('color', textColor, 'important');

        // Account Name (NEW ACCOUNT, etc.) - Crisp, zero shadow
        const nameEls = card.querySelectorAll('.card-holder-name, [id$="-account-name"]');
        nameEls.forEach(el => {
            el.style.setProperty('color', textColor, 'important');
            el.style.setProperty('text-shadow', 'none', 'important');
        });

        // Balance Amount & Cents - Crisp, zero shadow
        const balEls = card.querySelectorAll('.card-balance-amount, [id$="-balance"]');
        balEls.forEach(el => {
            el.style.setProperty('color', textColor, 'important');
            el.style.setProperty('text-shadow', 'none', 'important');
        });

        const centsEls = card.querySelectorAll('.cents-clean');
        centsEls.forEach(el => {
            el.style.setProperty('color', textColor, 'important');
            el.style.setProperty('text-shadow', 'none', 'important');
        });

        // Balance Sublabel (AVAILABLE BALANCE)
        const subEls = card.querySelectorAll('.card-balance-sub, [id$="-balance-label"]');
        subEls.forEach(el => {
            el.style.setProperty('color', subTextColor, 'important');
            el.style.setProperty('font-weight', isLight ? '700' : '600', 'important');
            el.style.setProperty('text-shadow', 'none', 'important');
        });

        // Wifi & Menu Icons
        const wifiEls = card.querySelectorAll('.card-wifi-icon, [id$="-wifi"]');
        wifiEls.forEach(el => {
            el.style.setProperty('color', textColor, 'important');
            el.style.setProperty('opacity', isLight ? '0.85' : '0.65', 'important');
        });

        const menuBtns = card.querySelectorAll('.btn-trigger-access-modal');
        menuBtns.forEach(btn => {
            btn.style.setProperty('color', textColor, 'important');
            btn.style.setProperty('opacity', isLight ? '0.85' : '0.75', 'important');
        });

        // Tap Hint Footer
        const tapFooters = card.querySelectorAll('.card-tap-hint-footer, .card-tap-hint-divider');
        tapFooters.forEach(el => {
            el.style.setProperty('color', subTextColor, 'important');
            el.style.setProperty('border-top', tapBorder, 'important');
        });

        // Bank Logo Smart Adapt
        const logoImgs = card.querySelectorAll('.card-logo-container img, [id$="-logo-container"] img');
        logoImgs.forEach(img => {
            const currentFilter = img.style.filter || '';
            if (isLight) {
                if (currentFilter.includes('invert(1)') || currentFilter.includes('brightness(0) invert(1)')) {
                    img.setAttribute('data-orig-filter', currentFilter);
                    img.style.filter = 'none';
                }
            } else {
                const orig = img.getAttribute('data-orig-filter');
                if (orig) {
                    img.style.filter = orig;
                }
            }
        });
    }

    // Determine target background source
    let cleanBg = bgUrlOrColor;
    if (!cleanBg) {
        const style = card.getAttribute('style') || '';
        const match = style.match(/url\(["']?([^"']+)["']?\)/);
        if (match && match[1]) {
            cleanBg = match[1];
        } else {
            cleanBg = card.style.backgroundColor || window.getComputedStyle(card).backgroundColor;
        }
    }

    const isDarkMode = document.body.classList.contains('dark-mode');
    const isDefaultCard = card.classList.contains('card-preview-default') ||
                          card.classList.contains('bg-primary') ||
                          (!cleanBg && isDarkMode) ||
                          (cleanBg === '#e6e7ee' && isDarkMode);

    // If default card in Dark Mode, force dark card styling: crisp white font (#ffffff), zero shadow
    if (isDefaultCard && isDarkMode) {
        applyContrast(false);
        return;
    }
    // If default card in Light Mode, force light card styling: dark font (#0f172a), zero shadow
    if (isDefaultCard && !isDarkMode) {
        applyContrast(true);
        return;
    }

    if (cleanBg && (cleanBg.startsWith('data:') || cleanBg.startsWith('blob:') || cleanBg.startsWith('http') || cleanBg.startsWith('/') || cleanBg.includes('assets/'))) {
        // If image URL is in cache, apply instantly with zero delay
        if (_cardBrightnessCache.has(cleanBg)) {
            applyContrast(_cardBrightnessCache.get(cleanBg));
        } else {
            getImageBrightness(cleanBg, applyContrast);
        }
    } else {
        const brightness = getColorBrightness(cleanBg);
        applyContrast(brightness >= 135);
    }
}

/**
 * Helper to get theme object with fallback to default
 * Supports presets and custom uploads (custom:<filename> or custom:<dataUrl>)
 */
function getBankCardTheme(themeKey) {
    if (!themeKey) return { logo: BANK_LOGOS['default'], template: CARD_TEMPLATES['default'] };

    let logoKey = 'default';
    let templateKey = 'default';

    const firstUnderscore = themeKey.indexOf('_');
    if (firstUnderscore !== -1) {
        logoKey = themeKey.substring(0, firstUnderscore);
        templateKey = themeKey.substring(firstUnderscore + 1);
    } else {
        logoKey = themeKey;
        templateKey = BANK_LOGOS[logoKey] ? BANK_LOGOS[logoKey].defaultTemplate : 'default';
    }

    // Determine Logo
    let logo;
    if (logoKey && logoKey.startsWith('custom:')) {
        const logoVal = logoKey.slice(7);
        const logoUrl = (logoVal.startsWith('data:') || logoVal.startsWith('blob:') || logoVal.startsWith('http')) 
            ? logoVal 
            : resolveAssetUrl('assets/img/upload/' + logoVal);
        logo = {
            id: 'custom',
            name: 'Custom Logo',
            logoUrl: logoUrl,
            logoText: '',
            badgeBg: 'rgba(33, 172, 77, 0.12)',
            badgeText: '#21AC4D',
            defaultTemplate: 'default',
            logoFilter: 'none'
        };
    } else {
        logo = BANK_LOGOS[logoKey] || BANK_LOGOS['default'];
    }

    // Determine Template
    let template;
    if (templateKey && (templateKey.startsWith('custom:') || templateKey === 'custom')) {
        let bgVal = templateKey.startsWith('custom:') ? templateKey.slice(7) : '';
        if (!bgVal && window._lastCustomBg) {
            bgVal = window._lastCustomBg;
        }

        if (bgVal) {
            const bgUrl = (bgVal.startsWith('data:') || bgVal.startsWith('blob:') || bgVal.startsWith('http'))
                ? bgVal
                : resolveAssetUrl('assets/img/upload/' + bgVal);

            const isKnownLight = _cardBrightnessCache.get(bgUrl) === true;
            template = {
                id: 'custom',
                name: 'Custom Cover',
                bg: `url('${bgUrl}') center/cover no-repeat`,
                svgUrl: bgUrl,
                textColor: isKnownLight ? '#0f172a' : '#ffffff',
                subTextColor: isKnownLight ? '#475569' : '#cbd5e1',
                shadow: '0 12px 28px -6px rgba(0, 0, 0, 0.45)',
                isNeumorphic: false
            };

            // Asynchronously populate cache in background if not yet cached
            if (!_cardBrightnessCache.has(bgUrl)) {
                getImageBrightness(bgUrl, function () {});
            }
        } else {
            template = CARD_TEMPLATES['default'];
        }
    } else {
        template = CARD_TEMPLATES[templateKey] || CARD_TEMPLATES['default'];
    }

    return {
        id: themeKey,
        logo: logo,
        template: template,
        bg: template.bg,
        svgUrl: template.svgUrl,
        textColor: template.textColor,
        subTextColor: template.subTextColor,
        shadow: template.shadow,
        isNeumorphic: template.isNeumorphic,
        logoUrl: logo.logoUrl,
        logoText: logo.logoText,
        logoFilter: logo.logoFilter
    };
}

// Global Exports
window.getBankCardTheme = getBankCardTheme;
window.applySmartCardContrast = applySmartCardContrast;
window.getImageBrightness = getImageBrightness;
window.getColorBrightness = getColorBrightness;
