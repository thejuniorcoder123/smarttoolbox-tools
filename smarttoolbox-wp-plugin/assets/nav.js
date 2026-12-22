/**
 * SmartToolbox Layout — wraps every tool page with the site header, nav, and footer.
 * Design based on "Best Theme Ever" by SmartToolbox.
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
      /* Base reset — override tool page's body styles */
      '#smart-layout *, #smart-layout *::before, #smart-layout *::after { box-sizing: border-box; }',

      /* Google Fonts are loaded via <link> below. These var names match Best Theme Ever. */
      '#smart-layout { --primary: #4361ee; --secondary: #3f37c9; --accent: #4895ef; --dark: #1e1e2c; --light: #f8f9fa; --gray: #6c757d; --card-shadow: 0 10px 20px rgba(0,0,0,0.08); --transition: all 0.3s ease; }',

      /* Force body to use theme styling */
      'body, #smart-layout body { font-family: "Roboto", sans-serif; background: linear-gradient(135deg, #f5f7fa 0%, #e4edf5 100%); color: var(--dark) !important; line-height: 1.6; margin: 0; padding: 0; min-height: 100vh; display: block !important; align-items: initial !important; justify-content: initial !important; }',

      /* ── HEADER ── */
      '#smart-header { background: linear-gradient(to right, #4361ee, #3f37c9); color: #fff; padding: 2rem 0; text-align: center; position: relative; overflow: hidden; }',
      '#smart-header::before { content: ""; position: absolute; top: -50%; left: -50%; width: 200%; height: 200%; background: radial-gradient(circle, rgba(255,255,255,0.15) 0%, rgba(255,255,255,0) 70%); transform: rotate(30deg); }',
      '#smart-header .sh-inner { max-width: 1200px; margin: 0 auto; padding: 0 20px; position: relative; z-index: 2; }',
      '#smart-header .sh-title { font-family: "Poppins", sans-serif; font-size: 2.8rem; font-weight: 700; margin: 0 0 0.5rem; letter-spacing: -0.5px; text-shadow: 0 2px 4px rgba(0,0,0,0.2); }',
      '#smart-header .sh-desc { font-size: 1.15rem; max-width: 650px; margin: 0 auto; opacity: 0.92; }',

      /* ── NAV ── */
      '#smart-nav { background: #fff; position: sticky; top: 0; z-index: 9999; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }',
      '#smart-nav .sn-inner { max-width: 1200px; margin: 0 auto; display: flex; align-items: center; justify-content: center; padding: 0.7rem 20px; gap: 2rem; flex-wrap: wrap; }',
      '#smart-nav a { text-decoration: none; color: #1e1e2c; font-weight: 500; font-size: 1rem; padding: 0.4rem 0.6rem; border-radius: 4px; transition: all 0.3s ease; position: relative; font-family: "Poppins", sans-serif; }',
      '#smart-nav a::after { content: ""; position: absolute; bottom: -2px; left: 0; width: 0; height: 3px; background: #4895ef; transition: all 0.3s ease; border-radius: 2px; }',
      '#smart-nav a:hover { color: #4361ee; }',
      '#smart-nav a:hover::after { width: 100%; }',
      '#smart-nav a.sn-home { font-weight: 600; color: #4361ee; }',

      /* ── MAIN CONTENT AREA (flex-centered, safe for tall content) ── */
      '#smart-main { max-width: 1200px; margin: 0 auto; padding: 2rem 20px; min-height: 70vh; display: flex; flex-direction: column; align-items: center; justify-content: safe center; width: 100%; }',
      '#smart-main > * { width: 100%; }',

      /* ── FOOTER ── */
      '#smart-footer { background: #1e1e2c; color: #fff; padding: 3rem 0 1.5rem; margin-top: 3rem; }',
      '#smart-footer .sf-inner { max-width: 1200px; margin: 0 auto; padding: 0 20px; }',
      '#smart-footer .sf-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 30px; margin-bottom: 2rem; }',
      '#smart-footer .sf-col h3 { font-family: "Poppins", sans-serif; font-size: 1.2rem; margin: 0 0 1rem; position: relative; padding-bottom: 10px; }',
      '#smart-footer .sf-col h3::after { content: ""; position: absolute; bottom: 0; left: 0; width: 35px; height: 3px; background: #4895ef; border-radius: 2px; }',
      '#smart-footer .sf-col p { color: #aaa; margin: 0 0 10px; font-size: 0.92rem; line-height: 1.6; }',
      '#smart-footer .sf-links { list-style: none; margin: 0; padding: 0; }',
      '#smart-footer .sf-links li { margin-bottom: 0.6rem; }',
      '#smart-footer .sf-links a { color: #aaa; text-decoration: none; transition: all 0.3s ease; font-size: 0.92rem; display: flex; align-items: center; gap: 6px; }',
      '#smart-footer .sf-links a:hover { color: #fff; transform: translateX(4px); }',
      '#smart-footer .sf-copyright { text-align: center; padding-top: 1.5rem; border-top: 1px solid rgba(255,255,255,0.1); color: #aaa; font-size: 0.88rem; }',

      /* Responsive */
      '@media (max-width: 768px) {',
        '#smart-header .sh-title { font-size: 2rem; }',
        '#smart-header .sh-desc { font-size: 1rem; }',
        '#smart-nav .sn-inner { gap: 0.5rem; }',
        '#smart-nav a { font-size: 0.85rem; padding: 0.3rem 0.4rem; }',
        '#smart-footer .sf-grid { grid-template-columns: 1fr 1fr; }',
      '}',
      '@media (max-width: 480px) {',
        '#smart-header .sh-title { font-size: 1.6rem; }',
        '#smart-footer .sf-grid { grid-template-columns: 1fr; }',
      '}',
    ].join('\n');
    document.head.appendChild(s);
  }

  /* ========== BUILD LAYOUT ========== */
  function buildLayout() {
    /* Load Google Fonts + FontAwesome */
    var linkFA = document.createElement('link');
    linkFA.rel = 'stylesheet';
    linkFA.href = 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css';
    document.head.appendChild(linkFA);

    var link = document.createElement('link');
    link.rel = 'stylesheet';
    link.href = 'https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Roboto:wght@300;400;500;700&display=swap';
    document.head.appendChild(link);

    injectStyles();

    /* Move all existing body children aside so we can build the layout */
    var toolContent = document.createElement('div');
    toolContent.id = 'smart-main';
    while (document.body.firstChild) {
      toolContent.appendChild(document.body.firstChild);
    }

    /* --- HEADER --- */
    var header = document.createElement('header');
    header.id = 'smart-header';
    header.innerHTML =
      '<div class="sh-inner">' +
        '<h1 class="sh-title">🛠️ SmartToolbox</h1>' +
        '<p class="sh-desc">Free online tools — PDF, calculators, image editors, converters, SEO &amp; more</p>' +
      '</div>';

    /* --- NAV --- */
    var nav = document.createElement('nav');
    nav.id = 'smart-nav';
    nav.innerHTML =
      '<div class="sn-inner">' +
        '<a href="index.html" class="sn-home"><i class="fas fa-home"></i> Home</a>' +
        '<a href="index.html#cat-pdf">📄 PDF</a>' +
        '<a href="index.html#cat-calculators">🧮 Calculators</a>' +
        '<a href="index.html#cat-converters">🔄 Converters</a>' +
        '<a href="index.html#cat-images">🖼️ Images</a>' +
        '<a href="index.html#cat-text-seo">🔤 Text/SEO</a>' +
        '<a href="index.html#cat-dev-tools">💻 Dev Tools</a>' +
      '</div>';

    /* --- FOOTER --- */
    var footer = document.createElement('footer');
    footer.id = 'smart-footer';
    footer.innerHTML =
      '<div class="sf-inner">' +
        '<div class="sf-grid">' +
          '<div class="sf-col">' +
            '<h3>SmartToolbox</h3>' +
            '<p>60+ free online tools — all client-side, no signup needed. PDF tools, calculators, image editors, converters, SEO tools, and more.</p>' +
          '</div>' +
          '<div class="sf-col">' +
            '<h3>Quick Links</h3>' +
            '<ul class="sf-links">' +
              '<li><a href="index.html">🏠 Home</a></li>' +
              '<li><a href="pdf-compress.html">📄 Compress PDF</a></li>' +
              '<li><a href="calc.html">🧮 Calculator</a></li>' +
              '<li><a href="currency-converter.html">💱 Currency Converter</a></li>' +
              '<li><a href="image-cropper.html">🖼️ Image Cropper</a></li>' +
            '</ul>' +
          '</div>' +
          '<div class="sf-col">' +
            '<h3>Categories</h3>' +
            '<ul class="sf-links">' +
              '<li><a href="index.html#pdf">📄 PDF Tools</a></li>' +
              '<li><a href="index.html#calculators">🧮 Calculators</a></li>' +
              '<li><a href="index.html#converters">🔄 Converters</a></li>' +
              '<li><a href="index.html#images">🖼️ Image Tools</a></li>' +
              '<li><a href="index.html#text-seo">🔤 Text &amp; SEO</a></li>' +
            '</ul>' +
          '</div>' +
          '<div class="sf-col">' +
            '<h3>Info</h3>' +
            '<ul class="sf-links">' +
              '<li><a href="index.html">All Tools</a></li>' +
              '<li><a href="#">Privacy Policy</a></li>' +
              '<li><a href="#">Contact</a></li>' +
            '</ul>' +
          '</div>' +
        '</div>' +
        '<div class="sf-copyright">&copy; ' + new Date().getFullYear() + ' SmartToolbox. All rights reserved.</div>' +
      '</div>';

    /* Assemble page: header → nav → main (tool content) → footer */
    document.body.appendChild(header);
    document.body.appendChild(nav);
    document.body.appendChild(toolContent);
    document.body.appendChild(footer);
  }

  /* Run after DOM is ready */
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', buildLayout);
  } else {
    buildLayout();
  }
})();
