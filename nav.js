/**
 * SmartToolbox Layout — wraps every tool page with the site header, nav, and footer.
 * Consistent with the new SEO-optimized index.html design.
 * Include via:  <script src="nav.js"></script>
 */
(function () {
  // Skip on the index page (it has its own layout)
  var path = window.location.pathname.replace(/\/+$/, '');
  var fileName = path.split('/').pop();
  if (path === '' || fileName === '' || fileName === 'index.html') return;

  /* ========== INJECT CSS ========== */
  function injectStyles() {
    var s = document.createElement('style');
    s.id = 'smart-layout-styles';
    s.textContent = [
      '#smart-layout *, #smart-layout *::before, #smart-layout *::after { box-sizing: border-box; }',

      ':root { --primary: #4361ee; --primary-hover: #3653d2; --secondary: #3f37c9; --accent: #4895ef; --dark: #1e293b; --gray: #64748b; --light: #f8fafc; --border: #e2e8f0; --white: #ffffff; --shadow: 0 10px 25px -5px rgba(0,0,0,0.06), 0 8px 10px -6px rgba(0,0,0,0.02); --shadow-lg: 0 20px 40px -8px rgba(0,0,0,0.08); --radius: 12px; --transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1); }',

      'body { font-family: "Inter", system-ui, -apple-system, sans-serif; color: var(--dark); background: var(--light); line-height: 1.6; margin: 0; padding: 0; min-height: 100vh; }',
      'h1, h2, h3, h4 { font-family: "Poppins", system-ui, -apple-system, sans-serif; line-height: 1.25; }',
      'a { color: var(--primary); text-decoration: none; transition: var(--transition); }',
      'a:hover { color: var(--primary-hover); }',
      'img { max-width: 100%; display: block; }',

      /* Header */
      '#smart-header { background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%); color: #fff; padding: 2.5rem 0 2rem; position: relative; overflow: hidden; }',
      '#smart-header::after { content: ""; position: absolute; right: -8%; bottom: -18%; width: 420px; height: 420px; background: rgba(255,255,255,0.12); border-radius: 50%; filter: blur(40px); pointer-events: none; }',
      '#smart-header .sh-inner { max-width: 1200px; margin: 0 auto; padding: 0 1.5rem; position: relative; z-index: 2; }',
      '#smart-header .sh-title { font-family: "Poppins", sans-serif; font-size: clamp(1.75rem, 4vw, 2.25rem); font-weight: 800; margin: 0 0 0.5rem; letter-spacing: -0.5px; }',
      '#smart-header .sh-desc { font-size: 1rem; opacity: 0.95; max-width: 640px; line-height: 1.6; }',

      /* Nav */
      '#smart-nav { position: sticky; top: 0; z-index: 50; background: rgba(255,255,255,0.9); backdrop-filter: blur(12px); border-bottom: 1px solid var(--border); }',
      '#smart-nav .sn-inner { max-width: 1200px; margin: 0 auto; padding: 0 1.5rem; }',
      '#smart-nav .sn-scroll { overflow-x: auto; scrollbar-width: none; padding: 0.75rem 0; }',
      '#smart-nav .sn-scroll::-webkit-scrollbar { display: none; }',
      '#smart-nav .sn-list { display: flex; gap: 0.5rem; list-style: none; }',
      '#smart-nav .sn-btn { padding: 0.6rem 1.1rem; border-radius: 999px; border: 1px solid var(--border); background: var(--white); color: var(--dark); font-size: 0.95rem; font-weight: 600; cursor: pointer; white-space: nowrap; transition: var(--transition); font-family: inherit; }',
      '#smart-nav .sn-btn:hover { border-color: var(--primary); color: var(--primary); transform: translateY(-1px); }',
      '#smart-nav .sn-btn.active, #smart-nav .sn-btn.sn-home { background: var(--primary); color: #fff; border-color: var(--primary); box-shadow: var(--shadow); }',

      /* Main */
      '#smart-main { max-width: 1200px; margin: 0 auto; padding: 3rem 1.5rem 4rem; }',

      /* Footer */
      '#smart-footer { background: var(--dark); color: #cbd5e1; padding: 4rem 0 2rem; border-top: 1px solid rgba(255,255,255,0.06); }',
      '#smart-footer .sf-inner { max-width: 1200px; margin: 0 auto; padding: 0 1.5rem; }',
      '#smart-footer .sf-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 2.5rem; margin-bottom: 3rem; }',
      '#smart-footer .sf-col h4 { color: #fff; font-size: 1.1rem; font-weight: 700; margin-bottom: 1.25rem; }',
      '#smart-footer .sf-col ul { list-style: none; }',
      '#smart-footer .sf-col li { margin-bottom: 0.75rem; }',
      '#smart-footer .sf-col a { color: #94a3b8; font-size: 0.95rem; transition: var(--transition); }',
      '#smart-footer .sf-col a:hover { color: var(--accent); padding-left: 4px; }',
      '#smart-footer .sf-bottom { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem; padding-top: 2rem; border-top: 1px solid rgba(255,255,255,0.06); font-size: 0.9rem; color: #64748b; }',
      '#smart-footer .socials { display: flex; gap: 0.75rem; }',
      '#smart-footer .socials a { width: 32px; height: 32px; border-radius: 8px; background: rgba(255,255,255,0.08); color: #fff; display: flex; align-items: center; justify-content: center; font-size: 0.95rem; }',
      '#smart-footer .socials a:hover { background: var(--primary); }',

      '@media (max-width: 768px) { #smart-nav .sn-list { gap: 0.35rem; } #smart-nav .sn-btn { padding: 0.5rem 0.8rem; font-size: 0.85rem; } }'
    ].join('\n');
    document.head.appendChild(s);
  }

  /* ========== LOAD FONTS + ICONS ========== */
  function loadAssets() {
    var linkFA = document.createElement('link');
    linkFA.rel = 'stylesheet';
    linkFA.href = 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css';
    document.head.appendChild(linkFA);

    var link = document.createElement('link');
    link.rel = 'stylesheet';
    link.href = 'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@500;600;700;800&display=swap';
    document.head.appendChild(link);
  }

  /* ========== BUILD LAYOUT ========== */
  function buildLayout() {
    loadAssets();
    injectStyles();

    var toolContent = document.createElement('div');
    toolContent.id = 'smart-main';
    while (document.body.firstChild) {
      toolContent.appendChild(document.body.firstChild);
    }

    var header = document.createElement('header');
    header.id = 'smart-header';
    header.innerHTML =
      '<div class="sh-inner">' +
        '<h1 class="sh-title">🛠️ SmartToolbox</h1>' +
        '<p class="sh-desc">Free online tools — PDF, calculators, converters, image editors, SEO &amp; developer tools. 100% client-side.</p>' +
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
              '<li>60+ free online tools</li>' +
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
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', buildLayout);
  } else {
    buildLayout();
  }
})();
