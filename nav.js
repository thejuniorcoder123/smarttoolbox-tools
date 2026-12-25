/**
 * SmartToolbox Layout — wraps every tool page with the site header, nav, and footer.
 * Design system: a precise, organized toolbox. Indigo brand on slate surfaces,
 * Space Grotesk display with Inter body, light/dark/system theme support.
 * Include via:  <script src="nav.js"></script>
 */
(function () {
  /* ---- DESIGN TOKENS ------------------------------------------------------ */
  /* Layout: max-width centered content with a 16px+ side gutter that clears
     phone system bars. Vertical padding uses padding-block (never a shorthand
     that would zero the sides). Color: brand indigo on slate, with deliberate
     neutral hues — no pure mid-grey. Type: Space Grotesk display, Inter body,
     monospace for data. All colors derive from these tokens. */
  function injectStyles() {
    var s = document.createElement('style');
    s.id = 'smart-layout-styles';
    s.textContent = [
      /* ---- Light palette (bare :root) ---- */
      ':root {',
      '  --layout-max-width: 1200px;',
      '  --color-brand: #1d4ed8;',
      '  --color-brand-hover: #1e40af;',
      '  --color-brand-soft: rgba(29, 78, 216, 0.10);',
      '  --color-accent: #0891b2;',
      '  --color-surface: #ffffff;',
      '  --color-surface-soft: #f8fafc;',
      '  --color-bg: #f1f5f9;',
      '  --color-text: #0f172a;',
      '  --color-text-secondary: #334155;',
      '  --color-text-muted: #64748b;',
      '  --color-border: #e2e8f0;',
      '  --color-shadow: 0 1px 3px 0 rgb(0 0 0 / 0.1), 0 1px 2px -1px rgb(0 0 0 / 0.1);',
      '  --color-shadow-lg: 0 20px 25px -5px rgb(0 0 0 / 0.1), 0 8px 10px -6px rgb(0 0 0 / 0.1);',
      '  --radius: 10px;',
      '  --radius-sm: 6px;',
      '  --font-display: "Space Grotesk", system-ui, -apple-system, "Segoe UI", sans-serif;',
      '  --font-body: "Inter", system-ui, -apple-system, "Segoe UI", sans-serif;',
      '  --font-data: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;',
      '  --text-xs: 0.75rem;',
      '  --text-sm: 0.875rem;',
      '  --text-base: 1rem;',
      '  --text-lg: 1.125rem;',
      '  --text-xl: 1.25rem;',
      '  --text-2xl: 1.5rem;',
      '  --text-3xl: 1.875rem;',
      '  --transition: 150ms cubic-bezier(0.4, 0, 0.2, 1);',
      '}',

      /* Base */
      '#smart-layout *, #smart-layout *::before, #smart-layout *::after { box-sizing: border-box; }',
      'html { scroll-behavior: smooth; }',
      'body {',
      '  font-family: var(--font-body);',
      '  color: var(--color-text);',
      '  background: var(--color-bg);',
      '  line-height: 1.6;',
      '  margin: 0;',
      '  padding-block: 0;',
      '  padding-left: max(16px, env(safe-area-inset-left, 0px));',
      '  padding-right: max(16px, env(safe-area-inset-right, 0px));',
      '  min-height: 100vh;',
      '  -webkit-font-smoothing: antialiased;',
      '}',
      'a { color: var(--color-brand); text-decoration: none; transition: var(--transition); }',
      'a:hover { color: var(--color-brand-hover); }',
      'img { max-width: 100%; display: block; }',
      'button, input, select { font-family: inherit; font-size: inherit; }',
      'h1, h2, h3, h4 { font-family: var(--font-display); line-height: 1.25; margin: 0; }',
      'h1 { text-wrap: balance; }',
      'p { margin: 0 0 1rem; }',
      'ul { list-style: none; padding: 0; margin: 0; }',

      /* Band painted above the sticky nav so nothing scrolls behind the OS bar */
      'body::before {',
      '  content: ""; position: fixed; inset: 0 0 auto;',
      '  height: env(safe-area-inset-top, 0px);',
      '  background: var(--color-surface);',
      '  z-index: 10;',
      '}',

      /* Header */
      '#smart-header {',
      '  background: var(--color-surface);',
      '  border-bottom: 1px solid var(--color-border);',
      '  z-index: 40;',
      '}',
      '#smart-header .sh-inner {',
      '  max-width: var(--layout-max-width);',
      '  margin: 0 auto;',
      '  padding: 0.625rem max(16px, env(safe-area-inset-left, 0px)) 0.625rem max(16px, env(safe-area-inset-right, 0px));',
      '  display: flex; align-items: center; gap: 1rem; flex-wrap: wrap;',
      '}',
      '#smart-header .sh-brand { display: flex; align-items: center; gap: 0.5rem; flex-shrink: 0; }',
      '#smart-header .sh-mark {',
      '  width: 30px; height: 30px; border-radius: var(--radius-sm);',
      '  background: var(--color-brand); color: #fff;',
      '  display: flex; align-items: center; justify-content: center;',
      '  font-weight: 800; font-size: 1.1rem;',
      '}',
      '#smart-header .sh-title { font-size: 1.1rem; font-weight: 700; color: var(--color-text); letter-spacing: -0.5px; }',
      '#smart-header .sh-desc { font-size: var(--text-xs); color: var(--color-text-muted); }',
      '#smart-header .sh-actions { margin-left: auto; display: flex; align-items: center; gap: 0.375rem; }',
      '#smart-header .sh-btn {',
      '  display: inline-flex; align-items: center; justify-content: center;',
      '  width: 30px; height: 30px; border-radius: var(--radius-sm);',
      '  border: 1px solid var(--color-border); background: var(--color-surface);',
      '  color: var(--color-text-secondary); cursor: pointer; transition: var(--transition);',
      '}',
      '#smart-header .sh-btn:hover { border-color: var(--color-brand); color: var(--color-brand); background: var(--color-brand-soft); }',

      /* Nav */
      '#smart-nav {',
      '  position: sticky; top: env(safe-area-inset-top, 0px);',
      '  z-index: 50;',
      '  background: var(--color-surface);',
      '  border-bottom: 1px solid var(--color-border);',
      '}',
      '#smart-nav .sn-inner { max-width: var(--layout-max-width); margin: 0 auto; padding: 0 max(16px, env(safe-area-inset-left, 0px)) 0 max(16px, env(safe-area-inset-right, 0px)); }',
      '#smart-nav .sn-scroll { overflow-x: auto; scrollbar-width: none; padding: 0.5rem 0; }',
      '#smart-nav .sn-scroll::-webkit-scrollbar { display: none; }',
      '#smart-nav .sn-list { display: flex; gap: 0.5rem; list-style: none; }',
      '#smart-nav .sn-btn {',
      '  padding: 0.45rem 0.85rem; border-radius: 999px; border: 1px solid var(--color-border);',
      '  background: var(--color-surface-soft); color: var(--color-text-secondary);',
      '  font-size: 0.85rem; font-weight: 600; cursor: pointer; white-space: nowrap;',
      '  transition: var(--transition); font-family: inherit;',
      '}',
      '#smart-nav .sn-btn:hover { border-color: var(--color-brand); color: var(--color-brand); }',
      '#smart-nav .sn-btn.active, #smart-nav .sn-btn.sn-home {',
      '  background: var(--color-brand); color: #fff; border-color: var(--color-brand);',
      '  box-shadow: var(--color-shadow);',
      '}',

      /* Main */
      '#smart-main {',
      '  max-width: var(--layout-max-width);',
      '  margin: 0 auto;',
      '  padding-block: 2.5rem;',
      '  padding-left: max(16px, env(safe-area-inset-left, 0px));',
      '  padding-right: max(16px, env(safe-area-inset-right, 0px));',
      '}',

      /* Footer */
      '#smart-footer {',
      '  background: var(--color-surface);',
      '  color: var(--color-text-secondary);',
      '  border-top: 1px solid var(--color-border);',
      '}',
      '#smart-footer .sf-inner { max-width: var(--layout-max-width); margin: 0 auto; padding: 2rem max(16px, env(safe-area-inset-left, 0px)) 3rem max(16px, env(safe-area-inset-right, 0px)); }',
      '#smart-footer .sf-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 2.5rem; margin-bottom: 3rem; }',
      '#smart-footer .sf-col h4 { color: var(--color-text); font-size: var(--text-lg); font-weight: 700; margin-bottom: 1.25rem; }',
      '#smart-footer .sf-col ul { list-style: none; }',
      '#smart-footer .sf-col li { margin-bottom: 0.75rem; }',
      '#smart-footer .sf-col a { color: var(--color-text-muted); font-size: var(--text-sm); transition: var(--transition); }',
      '#smart-footer .sf-col a:hover { color: var(--color-brand); padding-left: 4px; }',
      '#smart-footer .sf-bottom {',
      '  display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;',
      '  padding-top: 2rem; border-top: 1px solid var(--color-border);',
      '  font-size: var(--text-sm); color: var(--color-text-muted);',
      '}',
      '#smart-footer .socials { display: flex; gap: 0.75rem; }',
      '#smart-footer .socials a {',
      '  width: 32px; height: 32px; border-radius: var(--radius-sm);',
      '  background: var(--color-surface-soft); color: var(--color-text);',
      '  display: flex; align-items: center; justify-content: center; font-size: 0.95rem;',
      '}',
      '#smart-footer .socials a:hover { background: var(--color-brand); color: #fff; }',

      /* Theme toggles on tool pages should also reflect chrome theme */
      '[data-theme="dark"] button, [data-theme="dark"] input, [data-theme="dark"] select { color: var(--color-text); }',

      '@media (max-width: 768px) {',
      '  #smart-nav .sn-list { gap: 0.35rem; }',
      '  #smart-nav .sn-btn { padding: 0.5rem 0.8rem; font-size: 0.85rem; }',
      '}',
      '',

      /* ---- Dark palette: OS preference, unless user picked light explicitly ---- */
      '@media (prefers-color-scheme: dark) {',
      '  :root:not([data-theme="light"]) {',
      '    color-scheme: dark;',
      '    --color-bg: #0b1020;',
      '    --color-surface: #12192b;',
      '    --color-surface-soft: #162036;',
      '    --color-text: #f1f5f9;',
      '    --color-text-secondary: #cbd5e1;',
      '    --color-text-muted: #94a3b8;',
      '    --color-border: #1e293b;',
      '    --color-shadow: 0 1px 3px 0 rgb(0 0 0 / 0.45), 0 1px 2px -1px rgb(0 0 0 / 0.35);',
      '    --color-shadow-lg: 0 20px 25px -5px rgb(0 0 0 / 0.35), 0 8px 10px -6px rgb(0 0 0 / 0.3);',
      '  }',
      '}',

      /* ---- Dark palette: explicit dark choice ---- */
      ':root[data-theme="dark"] {',
      '  color-scheme: dark;',
      '  --color-bg: #0b1020;',
      '  --color-surface: #12192b;',
      '  --color-surface-soft: #162036;',
      '  --color-text: #f1f5f9;',
      '  --color-text-secondary: #cbd5e1;',
      '  --color-text-muted: #94a3b8;',
      '  --color-border: #1e293b;',
      '  --color-shadow: 0 1px 3px 0 rgb(0 0 0 / 0.45), 0 1px 2px -1px rgb(0 0 0 / 0.35);',
      '  --color-shadow-lg: 0 20px 25px -5px rgb(0 0 0 / 0.35), 0 8px 10px -6px rgb(0 0 0 / 0.3);',
      '}',
    ].join('\n');
    document.head.appendChild(s);
  }

  function loadAssets() {
    var linkFA = document.createElement('link');
    linkFA.rel = 'stylesheet';
    linkFA.href = 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css';
    document.head.appendChild(linkFA);

    var link = document.createElement('link');
    link.rel = 'stylesheet';
    link.href = 'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700;800&display=swap';
    document.head.appendChild(link);

    var meta = document.createElement('meta');
    meta.name = 'claude:viewport-fit-sides';
    meta.content = 'cover';
    document.head.appendChild(meta);
  }

  /* ---- Theme -------------------------------------------------------------- */
  function themeKey() { return 'stb-theme'; }
  function readTheme() {
    try { return localStorage.getItem(themeKey()); } catch (e) { return null; }
  }
  function writeTheme(value) {
    try { localStorage.setItem(themeKey(), value); } catch (e) {}
  }
  function applyTheme(value) {
    var root = document.documentElement;
    if (value === 'dark') {
      root.setAttribute('data-theme', 'dark');
    } else if (value === 'light') {
      root.setAttribute('data-theme', 'light');
    } else {
      root.removeAttribute('data-theme');
    }
  }
  function nextTheme(current) {
    var order = ['system', 'light', 'dark'];
    var i = order.indexOf(current);
    if (i === -1) i = 0;
    return order[(i + 1) % order.length];
  }

  /* ========== BUILD LAYOUT ========== */
  function buildLayout() {
    loadAssets();
    injectStyles();

    var theme = readTheme() || 'system';
    applyTheme(theme);

    var toolContent = document.createElement('div');
    toolContent.id = 'smart-main';
    while (document.body.firstChild) {
      toolContent.appendChild(document.body.firstChild);
    }

    var header = document.createElement('header');
    header.id = 'smart-header';
    header.innerHTML =
      '<div class="sh-inner">' +
        '<div class="sh-brand">' +
          '<div class="sh-mark">S</div>' +
          '<div>' +
            '<div class="sh-title">SmartToolbox</div>' +
            '<div class="sh-desc">56+ free client-side tools</div>' +
          '</div>' +
        '</div>' +
        '<div class="sh-actions">' +
          '<button class="sh-btn" id="stb-theme-toggle" aria-label="Switch theme" title="Switch theme">' +
            '<i class="fa-solid fa-moon"></i>' +
          '</button>' +
        '</div>' +
      '</div>';

    var nav = document.createElement('nav');
    nav.id = 'smart-nav';
    nav.innerHTML =
      '<div class="sn-inner">' +
        '<div class="sn-scroll">' +
          '<ul class="sn-list">' +
            '<li><button class="sn-btn sn-home" onclick="location.href=\'index.html\'"><i class="fa-solid fa-home"></i> Home</button></li>' +
            '<li><button class="sn-btn" onclick="location.href=\'index.html#cat-pdf\'"><i class="fa-solid fa-file-pdf"></i> PDF</button></li>' +
            '<li><button class="sn-btn" onclick="location.href=\'index.html#cat-calc\'"><i class="fa-solid fa-calculator"></i> Calculators</button></li>' +
            '<li><button class="sn-btn" onclick="location.href=\'index.html#cat-conv\'"><i class="fa-solid fa-right-left"></i> Converters</button></li>' +
            '<li><button class="sn-btn" onclick="location.href=\'index.html#cat-img\'"><i class="fa-solid fa-image"></i> Images</button></li>' +
            '<li><button class="sn-btn" onclick="location.href=\'index.html#cat-text\'"><i class="fa-solid fa-font"></i> Text/SEO</button></li>' +
            '<li><button class="sn-btn" onclick="location.href=\'index.html#cat-dev\'"><i class="fa-solid fa-code"></i> Dev Tools</button></li>' +
          '</ul>' +
        '</div>' +
      '</div>';

    var footer = document.createElement('footer');
    footer.id = 'smart-footer';
    footer.innerHTML =
      '<div class="sf-inner">' +
        '<div class="sf-grid">' +
          '<div class="sf-col">' +
            '<h4>SmartToolbox</h4>' +
            '<ul>' +
              '<li>56+ free online tools</li>' +
              '<li>100% client-side processing</li>' +
              '<li>No signup required</li>' +
            '</ul>' +
          '</div>' +
          '<div class="sf-col">' +
            '<h4>Popular Tools</h4>' +
            '<ul>' +
              '<li><a href="pdf-compress.html">📄 Compress PDF</a></li>' +
              '<li><a href="calc.html">🧮 Scientific Calculator</a></li>' +
              '<li><a href="currency-converter.html">💱 Currency Converter</a></li>' +
              '<li><a href="image-cropper.html">🖼️ Image Cropper</a></li>' +
            '</ul>' +
          '</div>' +
          '<div class="sf-col">' +
            '<h4>Categories</h4>' +
            '<ul>' +
              '<li><a href="index.html#cat-pdf">📄 PDF Tools</a></li>' +
              '<li><a href="index.html#cat-calc">🧮 Calculators</a></li>' +
              '<li><a href="index.html#cat-conv">🔄 Converters</a></li>' +
              '<li><a href="index.html#cat-img">🖼️ Image Tools</a></li>' +
              '<li><a href="index.html#cat-text">🔤 Text &amp; SEO</a></li>' +
              '<li><a href="index.html#cat-dev">💻 Dev Tools</a></li>' +
            '</ul>' +
          '</div>' +
        '</div>' +
        '<div class="sf-bottom">' +
          '<div>© <span id="yr"></span> SmartToolbox. All rights reserved.</div>' +
          '<div class="socials">' +
            '<a href="#" aria-label="Twitter"><i class="fa-brands fa-x-twitter"></i></a>' +
            '<a href="#" aria-label="GitHub"><i class="fa-brands fa-github"></i></a>' +
          '</div>' +
        '</div>' +
      '</div>';

    document.body.appendChild(header);
    document.body.appendChild(nav);
    document.body.appendChild(toolContent);
    document.body.appendChild(footer);

    document.getElementById('yr').textContent = new Date().getFullYear();

    var toggle = document.getElementById('stb-theme-toggle');
    var icon = toggle.querySelector('i');
    function setIcon() {
      var t = readTheme() || 'system';
      icon.className = t === 'dark' ? 'fa-solid fa-sun' :
                       t === 'light' ? 'fa-solid fa-moon' :
                                       'fa-solid fa-circle-half-stroke';
    }
    setIcon();
    toggle.addEventListener('click', function () {
      var current = readTheme() || 'system';
      var nxt = nextTheme(current);
      writeTheme(nxt);
      applyTheme(nxt);
      setIcon();
    });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', buildLayout);
  } else {
    buildLayout();
  }
})();
