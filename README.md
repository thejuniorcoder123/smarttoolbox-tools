# 🛠️ SmartToolbox — 60+ Free Online Tools

A complete collection of **60+ client-side web tools** — calculators, PDF tools, image editors, converters, SEO utilities, and more. All tools run 100% in the browser with zero server dependencies.

---

## 📋 Contents

- [Live Demo](#-live-demo)
- [Quick Start — Static Site (GitHub Pages)](#-quick-start--static-site-github-pages)
- [WordPress Setup](#-wordpress-setup)
- [Project Structure](#-project-structure)
- [Tool Categories](#-tool-categories)
- [Shortcode Reference](#-shortcode-reference-56-tools)
- [Customization](#-customization)
- [Deployment Options](#-deployment-options)
- [FAQ](#-faq)

---

## 🌐 Live Demo

Open the static site in your browser:

```bash
cd "D:\Tools site"
python -m http.server 8080
```

Then visit **http://localhost:8080/**

---

## 🚀 Quick Start — Static Site (GitHub Pages)

### 1. Deploy to GitHub Pages

```bash
cd "D:\Tools site"
git init
git checkout -b main
git add -A
git commit -m "Initial commit — SmartToolbox with 60+ tools"
```

Create a repo on GitHub, then:

```bash
git remote add origin https://github.com/YOUR_USERNAME/YOUR_REPO.git
git push -u origin main
```

In your GitHub repo: **Settings → Pages → Deploy from `main` branch / root** → Save.

Your site is live at `https://YOUR_USERNAME.github.io/YOUR_REPO/`

### 2. Local Development

```bash
# Python (any Python 3)
python -m http.server 8080

# Or Node.js
npx serve .
```

### 3. Adding / Editing Tools

Each tool is a standalone `.html` file in the root folder. To add a new tool:
1. Create a new `.html` file with your tool's HTML/CSS/JS
2. Add `<script src="nav.js"></script>` in the `<head>` section
3. Add a tool card linking to it in `index.html`
4. The nav.js layout will automatically wrap the tool with the site header and footer

---

## 📦 WordPress Setup

### Option A: One-Click Import (Recommended)

The plugin folder is at **`D:\Tools site\smarttoolbox-wp-plugin\`**

**Step 1 — Upload & Activate**

Upload `smarttoolbox-wp-plugin/` to your WordPress site:
- **Plugins → Add New → Upload Plugin** → select the zip of `smarttoolbox-wp-plugin/`
- Activate **"SmartToolbox"**

**Step 2 — Activate the Importer**

1. Also upload and activate **"SmartToolbox - Bulk Page Importer"** (included in the folder)
2. Go to **Tools → SmartToolbox Import**
3. Click **"🚀 Create All 56 Tool Pages"**
4. All pages are created with clean URLs, shortcodes, and categories

**Step 3 — Remove the Importer**

Deactivate and delete **"SmartToolbox - Bulk Page Importer"** after the import. Keep the main **"SmartToolbox"** plugin active.

**Step 4 — Use Shortcodes**

Type shortcodes in any page or post:

```
[stb_calc]                → Scientific Calculator
[stb_pdf_compress]        → PDF Compressor
[stb_currency_converter]  → Currency Converter
[stb_image_cropper]       → Image Cropper
```

Or click the **"SmartToolbox"** button in the post editor to search and insert any tool.

### Option B: Manual Page Creation

1. Create a new WordPress **Page**
2. Add the shortcode: `[stb_calc]`
3. Publish the page — the tool appears at `/calc/`
4. Repeat for each tool

### Plugin Structure

```
smarttoolbox-wp-plugin/
├── smarttoolbox.php               ← Core plugin (always active)
├── smarttoolbox-importer.php      ← Bulk page creator (run once, then remove)
├── readme.txt                     ← WordPress readme
└── tools/                         ← 56 tool HTML files (auto-discovered)
    ├── calc.html          → [stb_calc]
    ├── pdf-compress.html  → [stb_pdf_compress]
    └── ...
```

---

## 📁 Project Structure

```
D:\Tools site\
│
├── index.html                 ← Home page with category-filtered tool grid
├── nav.js                     ← Layout system (header, nav, footer)
│
├── calc.html                  ← Scientific Calculator
├── pdf-compress.html          ← PDF Compression Tool
├── currency-converter.html    ← Live Currency Converter
├── image-cropper.html         ← Image Cropper
│   ... (50+ more tool files)
│
├── smarttoolbox-wp-plugin/    ← WordPress plugin (see above)
│
├── Best Theme ever.html       ← Design reference theme
├── .gitignore
└── README.md                  ← This file
└── README.md                  ← This file
```

---

## 🧰 Tool Categories

### 📄 PDF Tools (8)
Compress, Merge, Split, Password Remover, Rotate & Watermark, PDF ↔ Word, Image → PDF

### 🧮 Calculators (9)
Scientific, Dark Mode Calculator, Date Difference, Calorie, TDEE, Body Fat, Energy, Financial (VAT/GPA/EMI/Interest), SIP

### 🔄 Converters (9)
Currency (live rates), Temperature, Time Zone, Time Unit, Universal Unit, Mass, Storage, Binary Converters, Binary Toolkit

### 🖼️ Image Tools (12)
Background Remover (AI), BG Remover, Cropper, Resizer, Rotate, Enhancer, Brightness & Contrast, Converter, Compress, OCR (Image → Text), Metadata Editor, Text → Image

### 🔤 Text & SEO Tools (10)
Word Counter, Case Changer, Keyword Density, Keyword Research, Keyword Suggestion, Meta Tag Generator, Name Generator, Word Generator, Hindu Baby Names, Password Generator

### 💻 Developer Tools (8)
Color Picker, HTML Tools, JSON Viewer, JSON ↔ CSV, Domain Tools, Meta Tag Analyzer, Statistics Calculator, Storage Units Converter

**Total: 56 tools**

---

## 📝 Shortcode Reference (56 Tools)

### PDF Tools
| Shortcode | Tool |
|---|---|
| `[stb_pdf_compress]` | PDF Compressor |
| `[stb_pdf_merge]` | Merge PDF |
| `[stb_split_merge_pdf]` | Split & Merge PDF |
| `[stb_pdf_password_remover]` | PDF Password Remover |
| `[stb_rotate_watermark_pdf]` | Rotate & Watermark PDF |
| `[stb_pdf_word]` | PDF to Word Converter |
| `[stb_word_pdf]` | Word to PDF Converter |
| `[stb_image_to_pdf]` | Image to PDF Converter |

### Calculators
| Shortcode | Tool |
|---|---|
| `[stb_calc]` | Scientific Calculator |
| `[stb_new_calc]` | Calculator (Dark Mode) |
| `[stb_datediff]` | Date Difference Calculator |
| `[stb_calorie_calculator]` | Calorie Calculator |
| `[stb_tdee_calculator]` | TDEE Calculator |
| `[stb_body_fat_calculator]` | Body Fat Calculator |
| `[stb_energy_calc]` | Energy Calculator |
| `[stb_financial_calculator_pack]` | Financial Calculator |
| `[stb_mf_sip]` | SIP Calculator |

### Converters
| Shortcode | Tool |
|---|---|
| `[stb_currency_converter]` | Currency Converter |
| `[stb_temperature_convertor]` | Temperature Converter |
| `[stb_time_zone_convertor]` | Time Zone Converter |
| `[stb_time_convertor]` | Time Unit Converter |
| `[stb_universal_unit_convertor]` | Unit Converter |
| `[stb_mass_convertor]` | Mass Converter |
| `[stb_volume_storage_convertor]` | Storage Converter |
| `[stb_binary_convertors]` | Binary Converter |
| `[stb_binary_toolkit]` | Binary Toolkit |

### Image Tools
| Shortcode | Tool |
|---|---|
| `[stb_background_remover]` | Background Remover |
| `[stb_bg_remover]` | BG Remover |
| `[stb_image_cropper]` | Image Cropper |
| `[stb_image_resizer]` | Image Resizer |
| `[stb_image_rotate]` | Image Rotate |
| `[stb_image_enhancer]` | Image Enhancer |
| `[stb_brightness_contrast_adjust]` | Brightness & Contrast |
| `[stb_image_convertor]` | Image Converter |
| `[stb_image_compress]` | Image Compressor |
| `[stb_image_to_text]` | Image to Text (OCR) |
| `[stb_image_metadata]` | Image Metadata Editor |
| `[stb_text_to_image]` | Text to Image Generator |

### Text & SEO Tools
| Shortcode | Tool |
|---|---|
| `[stb_word_counter]` | Word Counter |
| `[stb_case_changer]` | Text Case Converter |
| `[stb_keyword_density]` | Keyword Density Checker |
| `[stb_keyword_research]` | Keyword Research Tool |
| `[stb_keyword_suggestion_tool]` | Keyword Suggestion Tool |
| `[stb_title_and_metatag_gen]` | Meta Tag Generator |
| `[stb_name_gen]` | Name Generator |
| `[stb_new_word_gen]` | Word Generator |
| `[stb_baby_names_hindu]` | Hindu Baby Names |
| `[stb_password_gen]` | Password Generator |

### Developer Tools
| Shortcode | Tool |
|---|---|
| `[stb_color_picker]` | Color Picker |
| `[stb_html_tools]` | HTML Tools |
| `[stb_json_viewer]` | JSON Viewer |
| `[stb_json_csv]` | JSON to CSV Converter |
| `[stb_domain_tools]` | Domain Tools |
| `[stb_metadata_tools]` | Meta Tag Analyzer |
| `[stb_statistics_tools]` | Statistics Calculator |
| `[stb_storage_units]` | Storage Units Converter |

---

## 🎨 Customization

### Colors
The theme uses CSS variables. Edit `index.html` or `nav.js` to change:

```css
:root {
  --primary: #4361ee;    /* Main gradient start */
  --secondary: #3f37c9;  /* Main gradient end */
  --accent: #4895ef;     /* Accent color */
  --dark: #1e1e2c;       /* Text & footer */
}
```

### Layout
The `nav.js` file controls the site chrome (header, nav, footer). Edit it to:
- Change navigation links
- Modify footer columns
- Adjust spacing and padding
- Add/remove Google Analytics or tracking

### Adding a New Category
In `index.html`:
1. Add a `<section id="new-cat">` with your tool grid
2. Add a nav button: `<button class="nav-btn" data-cat="new-cat">🏷️ New</button>`
3. In `nav.js`, add a nav link in the sticky nav

---

## 🌍 Deployment Options

| Platform | Cost | Difficulty | Notes |
|---|---|---|---|
| **GitHub Pages** | Free | Easy | Best for static hosting |
| **Netlify** | Free | Easy | Drag-drop deploy |
| **Cloudflare Pages** | Free | Easy | Fast CDN |
| **Vercel** | Free | Easy | Auto HTTPS |
| **WordPress** | $5-15/mo | Moderate | Best for SEO + blog |
| **Blogger** | Free | Moderate | Limited JS support |

---

## ❓ FAQ

**Q: Do the tools need a backend server?**
A: No. Everything runs client-side in the browser. No PHP, Python, or database needed.

**Q: Are there any API dependencies?**
A: The Currency Converter uses `cdn.jsdelivr.net` for live exchange rates. All other tools are fully offline.

**Q: Can I add my own tools?**
A: Yes! Create a new `.html` file, add `<script src="nav.js"></script>` in the `<head>`, and link it from `index.html`.

**Q: Does it work on mobile?**
A: Yes. All tools are responsive and work on phones, tablets, and desktops.

**Q: Can I monetize the site?**
A: Absolutely. The static version supports any ad network. The WordPress version works with any ad plugin.

**Q: How do I update a tool?**
A: Just edit the `.html` file. For WordPress, update the file in `smarttoolbox-wp-plugin/tools/` and re-zip/upload.

---

## 📄 License

This project is open source. Free to use, modify, and distribute. Attribution appreciated.
