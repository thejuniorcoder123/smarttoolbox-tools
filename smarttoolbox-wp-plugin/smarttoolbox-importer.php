<?php
/**
 * Plugin Name: SmartToolbox - Bulk Page Importer
 * Description: One-click import — creates all 56 tool pages with shortcodes, slugs, and categories.
 * Version:     1.0.0
 * Author:      SmartToolbox
 *
 * HOW TO USE:
 * 1. Upload this file to /wp-content/plugins/smarttoolbox-importer/
 * 2. Activate the plugin
 * 3. Go to Tools → SmartToolbox Import
 * 4. Click "Create All Tool Pages"
 * 5. Deactivate & delete this plugin (not needed after import)
 */

defined('ABSPATH') || exit;

class STB_BulkImporter {

    public function __construct() {
        add_action('admin_menu', [$this, 'admin_menu']);
        add_action('admin_post_stb_import', [$this, 'handle_import']);
    }

    public function admin_menu() {
        add_management_page(
            'SmartToolbox Import',
            'SmartToolbox Import',
            'manage_options',
            'stb-import',
            [$this, 'render_page']
        );
    }

    public function render_page() {
        $count = wp_count_posts('page')->publish;
        ?>
        <div class="wrap">
            <h1>🛠️ SmartToolbox — Bulk Page Importer</h1>
            <div style="background:#f0f6ff;padding:20px;border-radius:10px;max-width:800px;margin:20px 0;border-left:4px solid #4361ee;">
                <p style="font-size:16px;">This will create <strong>56 tool pages</strong> with proper shortcodes, slugs, and categories — all at once.</p>
                <p><strong>Already have <?php echo $count; ?> published pages.</strong></p>
                <ul style="list-style:disc;padding-left:20px;">
                    <li>Each page gets the tool's shortcode as content</li>
                    <li>Clean URL slugs like <code>/pdf-compress/</code>, <code>/age-calculator/</code></li>
                    <li>Categories assigned (PDF Tools, Calculators, etc.)</li>
                    <li>✅ Safe to run multiple times (skips existing slugs)</li>
                </ul>
                <form action="<?php echo admin_url('admin-post.php'); ?>" method="post">
                    <?php wp_nonce_field('stb_import_action', 'stb_nonce'); ?>
                    <input type="hidden" name="action" value="stb_import">
                    <input type="submit" class="button button-primary button-hero" value="🚀 Create All 56 Tool Pages" onclick="return confirm('Create 56 tool pages now? This will not duplicate existing pages.');">
                </form>
            </div>
        </div>
        <?php
    }

    public function handle_import() {
        if (!wp_verify_nonce($_POST['stb_nonce'], 'stb_import_action')) wp_die('Security check failed.');
        if (!current_user_can('manage_options')) wp_die('Permission denied.');

        $result = $this->create_pages();
        wp_redirect(admin_url('tools.php?page=stb-import&result=' . urlencode($result)));
        exit;
    }

    private function create_pages() {
        $created = 0;
        $skipped = 0;
        $errors = [];

        $tools = $this->get_tools();

        foreach ($tools as $slug => $info) {
            // Skip if page with this slug already exists
            if (get_page_by_path($slug, OBJECT, 'page')) {
                $skipped++;
                continue;
            }

            // Ensure category exists
            $cat_id = $this->ensure_category($info['category']);

            $page_id = wp_insert_post([
                'post_title'    => $info['title'],
                'post_name'     => $slug,
                'post_content'  => $info['content'],
                'post_status'   => 'publish',
                'post_type'     => 'page',
                'post_category' => $cat_id ? [$cat_id] : [],
            ]);

            if ($page_id && !is_wp_error($page_id)) {
                $created++;
            } else {
                $errors[] = $slug;
            }
        }

        $msg = "✅ Created $created pages.";
        if ($skipped) $msg .= " ⏭️ $skipped already existed (skipped).";
        if ($errors) $msg .= " ❌ Errors: " . implode(', ', $errors);
        return $msg;
    }

    private function ensure_category($name) {
        if (!$name) return 0;
        $term = term_exists($name, 'category');
        if ($term) return $term['term_id'];
        $new = wp_insert_term($name, 'category');
        return is_wp_error($new) ? 0 : $new['term_id'];
    }

    private function get_tools() {
        $tag = function($file) { return '[stb_' . str_replace('-', '_', $file) . ']'; };

        return [
            // ── PDF Tools ──
            'pdf-compress'          => ['title' => 'PDF Compressor',          'category' => 'PDF Tools',          'content' => $tag('pdf-compress') . "\n\nCompress PDF files online for free. Reduce file size without losing quality."],
            'pdf-merge'             => ['title' => 'Merge PDF',               'category' => 'PDF Tools',          'content' => $tag('pdf-merge') . "\n\nCombine multiple PDF files into one document."],
            'split-merge-pdf'       => ['title' => 'Split & Merge PDF',       'category' => 'PDF Tools',          'content' => $tag('split-merge-pdf') . "\n\nSplit or merge PDF pages with ease."],
            'pdf-password-remover'  => ['title' => 'PDF Password Remover',    'category' => 'PDF Tools',          'content' => $tag('pdf-password-remover') . "\n\nRemove password protection from PDF files."],
            'rotate-watermark-pdf'  => ['title' => 'Rotate & Watermark PDF',  'category' => 'PDF Tools',          'content' => $tag('rotate-watermark-pdf') . "\n\nRotate PDF pages and add text watermarks."],
            'pdf-word'              => ['title' => 'PDF to Word Converter',   'category' => 'PDF Tools',          'content' => $tag('pdf-word') . "\n\nConvert PDF documents to editable Word format."],
            'word-pdf'              => ['title' => 'Word to PDF Converter',   'category' => 'PDF Tools',          'content' => $tag('word-pdf') . "\n\nConvert Word documents to PDF format."],
            'image-to-pdf'          => ['title' => 'Image to PDF Converter',  'category' => 'PDF Tools',          'content' => $tag('image-to-pdf') . "\n\nConvert images to PDF documents online."],

            // ── Calculators ──
            'calc'                  => ['title' => 'Scientific Calculator',   'category' => 'Calculators',        'content' => $tag('calc') . "\n\nAdvanced scientific calculator with trigonometry, logarithms, and memory functions."],
            'new-calc'              => ['title' => 'Calculator (Dark Mode)',  'category' => 'Calculators',        'content' => $tag('new-calc') . "\n\nScientific calculator with dark mode support."],
            'datediff'              => ['title' => 'Date Difference Calculator','category' => 'Calculators',       'content' => $tag('datediff') . "\n\nCalculate days between dates or add/subtract time."],
            'calorie-calculator'    => ['title' => 'Calorie Calculator',      'category' => 'Calculators',        'content' => $tag('calorie-calculator') . "\n\nCalculate your daily calorie needs based on activity level."],
            'tdee-calculator'       => ['title' => 'TDEE Calculator',         'category' => 'Calculators',        'content' => $tag('tdee-calculator') . "\n\nCalculate your Total Daily Energy Expenditure."],
            'body-fat-calculator'   => ['title' => 'Body Fat Calculator',     'category' => 'Calculators',        'content' => $tag('body-fat-calculator') . "\n\nEstimate your body fat percentage."],
            'energy-calc'           => ['title' => 'Energy Calculator',       'category' => 'Calculators',        'content' => $tag('energy-calc') . "\n\nCalculate energy consumption and costs."],
            'financial-calculator-pack' => ['title' => 'Financial Calculator','category' => 'Calculators',         'content' => $tag('financial-calculator-pack') . "\n\nVAT, sales tax, GPA, savings, interest, EMI, and more financial calculators."],
            'mf-sip'                => ['title' => 'SIP Calculator',          'category' => 'Calculators',        'content' => $tag('mf-sip') . "\n\nMutual Fund SIP investment return calculator with charts."],

            // ── Converters ──
            'currency-converter'    => ['title' => 'Currency Converter',      'category' => 'Converters',         'content' => $tag('currency-converter') . "\n\nConvert currencies with live exchange rates."],
            'temperature-convertor' => ['title' => 'Temperature Converter',   'category' => 'Converters',         'content' => $tag('temperature-convertor') . "\n\nConvert between Celsius, Fahrenheit, and Kelvin."],
            'time-zone-convertor'   => ['title' => 'Time Zone Converter',     'category' => 'Converters',         'content' => $tag('time-zone-convertor') . "\n\nConvert time between different time zones worldwide."],
            'time-convertor'        => ['title' => 'Time Unit Converter',     'category' => 'Converters',         'content' => $tag('time-convertor') . "\n\nConvert between seconds, minutes, hours, days, and more."],
            'universal-unit-convertor' => ['title' => 'Unit Converter',       'category' => 'Converters',         'content' => $tag('universal-unit-convertor') . "\n\nConvert length, weight, area, volume, and more."],
            'mass-convertor'        => ['title' => 'Mass Converter',          'category' => 'Converters',         'content' => $tag('mass-convertor') . "\n\nConvert between kilograms, pounds, ounces, and more."],
            'volume-storage-convertor' => ['title' => 'Storage Converter',    'category' => 'Converters',         'content' => $tag('volume-storage-convertor') . "\n\nConvert data storage units."],
            'binary-convertors'     => ['title' => 'Binary Converter',        'category' => 'Converters',         'content' => $tag('binary-convertors') . "\n\nConvert between binary, decimal, hexadecimal, and octal."],
            'binary-toolkit'        => ['title' => 'Binary Toolkit',          'category' => 'Converters',         'content' => $tag('binary-toolkit') . "\n\nBase64, ASCII, and binary utilities."],

            // ── Image Tools ──
            'background-remover'    => ['title' => 'Background Remover',      'category' => 'Image Tools',        'content' => $tag('background-remover') . "\n\nRemove image backgrounds using AI."],
            'bg-remover'            => ['title' => 'BG Remover',              'category' => 'Image Tools',        'content' => $tag('bg-remover') . "\n\nSimple background removal tool."],
            'image-cropper'         => ['title' => 'Image Cropper',           'category' => 'Image Tools',        'content' => $tag('image-cropper') . "\n\nCrop images to any size or aspect ratio."],
            'image-resizer'         => ['title' => 'Image Resizer',           'category' => 'Image Tools',        'content' => $tag('image-resizer') . "\n\nResize images to custom dimensions."],
            'image-rotate'          => ['title' => 'Image Rotate',            'category' => 'Image Tools',        'content' => $tag('image-rotate') . "\n\nRotate and flip images."],
            'image-enhancer'        => ['title' => 'Image Enhancer',          'category' => 'Image Tools',        'content' => $tag('image-enhancer') . "\n\nAdjust brightness, contrast, and sharpness."],
            'brightness-contrast-adjust' => ['title' => 'Brightness & Contrast','category' => 'Image Tools',       'content' => $tag('brightness-contrast-adjust') . "\n\nFine-tune image brightness and contrast."],
            'image-convertor'       => ['title' => 'Image Converter',         'category' => 'Image Tools',        'content' => $tag('image-convertor') . "\n\nConvert between PNG, JPG, WebP, and more."],
            'image-compress'        => ['title' => 'Image Compressor',        'category' => 'Image Tools',        'content' => $tag('image-compress') . "\n\nReduce image file size for web use."],
            'image-to-text'         => ['title' => 'Image to Text (OCR)',    'category' => 'Image Tools',        'content' => $tag('image-to-text') . "\n\nExtract text from images using OCR technology."],
            'image-metadata'        => ['title' => 'Image Metadata Editor',   'category' => 'Image Tools',        'content' => $tag('image-metadata') . "\n\nView and edit image EXIF metadata."],
            'text-to-image'         => ['title' => 'Text to Image Generator', 'category' => 'Image Tools',        'content' => $tag('text-to-image') . "\n\nGenerate images from text input."],

            // ── Text & SEO ──
            'word-counter'          => ['title' => 'Word Counter',            'category' => 'Text & SEO Tools',   'content' => $tag('word-counter') . "\n\nCount words, characters, sentences, and paragraphs."],
            'case-changer'          => ['title' => 'Text Case Converter',     'category' => 'Text & SEO Tools',   'content' => $tag('case-changer') . "\n\nConvert text between upper, lower, title, and toggle case."],
            'keyword-density'       => ['title' => 'Keyword Density Checker', 'category' => 'Text & SEO Tools',   'content' => $tag('keyword-density') . "\n\nAnalyze keyword frequency and density in any text."],
            'keyword-research'      => ['title' => 'Keyword Research Tool',   'category' => 'Text & SEO Tools',   'content' => $tag('keyword-research') . "\n\nResearch keywords for SEO optimization."],
            'keyword-suggestion-tool' => ['title' => 'Keyword Suggestion Tool','category' => 'Text & SEO Tools',   'content' => $tag('keyword-suggestion-tool') . "\n\nGet keyword suggestions for your content strategy."],
            'title-and-metatag-gen' => ['title' => 'Meta Tag Generator',      'category' => 'Text & SEO Tools',   'content' => $tag('title-and-metatag-gen') . "\n\nGenerate SEO-friendly titles and meta tags."],
            'name-gen'              => ['title' => 'Name Generator',          'category' => 'Text & SEO Tools',   'content' => $tag('name-gen') . "\n\nGenerate random names for characters, brands, and projects."],
            'new-word-gen'          => ['title' => 'Word Generator',          'category' => 'Text & SEO Tools',   'content' => $tag('new-word-gen') . "\n\nGenerate random words for creative writing and brainstorming."],
            'baby-names-hindu'      => ['title' => 'Hindu Baby Names',        'category' => 'Text & SEO Tools',   'content' => $tag('baby-names-hindu') . "\n\nBrowse traditional Hindu baby names with meanings."],
            'password-gen'          => ['title' => 'Password Generator',      'category' => 'Text & SEO Tools',   'content' => $tag('password-gen') . "\n\nGenerate strong, secure passwords."],

            // ── Dev Tools ──
            'color-picker'          => ['title' => 'Color Picker',            'category' => 'Developer Tools',    'content' => $tag('color-picker') . "\n\nPick, preview, and copy color values in HEX and RGB."],
            'html-tools'            => ['title' => 'HTML Tools',              'category' => 'Developer Tools',    'content' => $tag('html-tools') . "\n\nHTML formatter, minifier, and validator."],
            'json-viewer'           => ['title' => 'JSON Viewer',             'category' => 'Developer Tools',    'content' => $tag('json-viewer') . "\n\nFormat, validate, and browse JSON data."],
            'json-csv'              => ['title' => 'JSON to CSV Converter',   'category' => 'Developer Tools',    'content' => $tag('json-csv') . "\n\nConvert JSON data to CSV format and vice versa."],
            'domain-tools'          => ['title' => 'Domain Tools',            'category' => 'Developer Tools',    'content' => $tag('domain-tools') . "\n\nDomain age, authority, and WHOIS lookup tools."],
            'metadata-tools'        => ['title' => 'Meta Tag Analyzer',       'category' => 'Developer Tools',    'content' => $tag('metadata-tools') . "\n\nAnalyze and generate meta tags for better SEO."],
            'statistics-tools'      => ['title' => 'Statistics Calculator',   'category' => 'Developer Tools',    'content' => $tag('statistics-tools') . "\n\nStatistical analysis with charts and data distributions."],
            'storage-units'         => ['title' => 'Storage Units Converter',  'category' => 'Developer Tools',    'content' => $tag('storage-units') . "\n\nConvert between data storage units like MB, GB, TB."],
        ];
    }
}

new STB_BulkImporter();
