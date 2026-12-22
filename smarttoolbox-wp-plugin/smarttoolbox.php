<?php
/**
 * Plugin Name: SmartToolbox
 * Plugin URI:  https://github.com/YOUR_USERNAME/smarttoolbox
 * Description: 60+ free online tools — calculators, PDF tools, converters, image editors, SEO, and more. Shortcodes: [stb_calc], [stb_pdf_compress], etc.
 * Version:     1.0.0
 * Author:      SmartToolbox
 * License:     GPL-2.0+
 */

defined('ABSPATH') || exit;

define('STB_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('STB_PLUGIN_URL', plugin_dir_url(__FILE__));
define('STB_TOOLS_DIR', STB_PLUGIN_DIR . 'tools/');
define('STB_ASSETS_URL', STB_PLUGIN_URL . 'assets/');
define('STB_VERSION', '1.0.0');

/**
 * Class SmartToolbox
 */
class SmartToolbox {

    private static $tools = [];
    private static $has_shortcode = false;

    public function __construct() {
        add_action('init', [$this, 'discover_tools']);
        add_action('wp_enqueue_scripts', [$this, 'enqueue_assets']);
        add_action('wp_footer', [$this, 'inject_nav_once']);

        // TinyMCE shortcode inserter
        add_action('media_buttons', [$this, 'add_shortcode_button'], 15);
        add_action('admin_enqueue_scripts', [$this, 'admin_assets']);
    }

    /**
     * Scan the tools/ directory and register shortcodes.
     */
    public function discover_tools() {
        if (!is_dir(STB_TOOLS_DIR)) return;

        $files = glob(STB_TOOLS_DIR . '*.html');
        sort($files);

        foreach ($files as $file) {
            $name = basename($file, '.html');
            $slug = sanitize_title_with_dashes($name);
            // Replace hyphens with underscores for PHP function naming
            $tag  = 'stb_' . str_replace('-', '_', $slug);

            self::$tools[$tag] = [
                'file' => $file,
                'name' => $this->get_tool_title($file, $name),
                'slug' => $slug,
            ];

            add_shortcode($tag, function () use ($file) {
                self::$has_shortcode = true;
                return $this->render_tool($file);
            });
        }
    }

    /**
     * Extract the <title> from an HTML file, or prettify the filename.
     */
    private function get_tool_title($file, $fallback) {
        $content = file_get_contents($file);
        if (preg_match('/<title>([^<]+)<\/title>/i', $content, $m)) {
            return trim($m[1]);
        }
        return ucwords(str_replace(['-', '_'], ' ', $fallback));
    }

    /**
     * Render a tool: extract its inline styles, body HTML, and scripts.
     */
    private function render_tool($file) {
        $content = file_get_contents($file);
        if (!$content) return '<p>❌ Tool not found.</p>';

        // Remove DOCTYPE, <html>, <head>, <body> tags
        $content = preg_replace('/<!DOCTYPE[^>]*>/i', '', $content);
        $content = preg_replace('/<\/?(?:html|head|body)[^>]*>/i', '', $content);

        // Extract <style> blocks (keep them)
        $styles = '';
        if (preg_match_all('/<style[^>]*>([\s\S]*?)<\/style>/i', $content, $style_matches)) {
            $styles = implode("\n", $style_matches[0]);
            $content = preg_replace('/<style[^>]*>([\s\S]*?)<\/style>/i', '', $content);
        }

        // Extract <link> tags for CSS (like FontAwesome, Google Fonts)
        $links = '';
        if (preg_match_all('/<link[^>]*rel=["\']stylesheet["\'][^>]*>/i', $content, $link_matches)) {
            $links = implode("\n", $link_matches[0]);
            $content = preg_replace('/<link[^>]*rel=["\']stylesheet["\'][^>]*>/i', '', $content);
        }

        // Remove <script src="nav.js"> tags (layout handled by WP)
        $content = preg_replace('/<script[^>]*src=["\'][^"\']*nav\.js["\'][^>]*><\/script>/i', '', $content);

        // Remove <meta> tags
        $content = preg_replace('/<meta[^>]*>/i', '', $content);

        // Remove empty lines from stripping
        $content = preg_replace('/^\s*[\r\n]/m', '', $content);

        // Wrap styles
        $output = '';
        if ($styles) {
            $output .= "\n<!-- SmartToolbox Styles -->\n" . $styles . "\n";
        }
        if ($links) {
            $output .= $links . "\n";
        }

        // Wrap tool content in a div
        $output .= '<div class="stb-tool-wrapper">';
        $output .= trim($content);
        $output .= '</div>';

        // Small back-link
        $output .= "\n" . '<p style="text-align:center;margin-top:30px;"><a href="' . home_url() . '" style="color:#4361ee;text-decoration:none;font-weight:500;">&larr; Back to All Tools</a></p>';

        return $output;
    }

    /**
     * Enqueue shared assets (only on pages that use a tool shortcode).
     */
    public function enqueue_assets() {
        global $post;
        if (is_a($post, 'WP_Post') && has_shortcode($post->post_content, 'stb_')) {
            // Google Fonts & FontAwesome
            wp_enqueue_style('stb-fonts', 'https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Roboto:wght@300;400;500;700&display=swap', [], null);
            wp_enqueue_style('stb-fontawesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css', [], null);
        }
    }

    /**
     * Inject the SmartToolbox nav once in the footer (only on tool pages).
     */
    public function inject_nav_once() {
        if (!self::$has_shortcode) return;

        // In WordPress, the theme handles header/footer. We just add
        // lightweight styles so tool content looks clean.
        wp_add_inline_style('stb-fonts', '
            .stb-tool-wrapper { margin: 0 auto; padding: 20px 0; width: 100%; display: flex; flex-direction: column; align-items: center; }
            .stb-tool-wrapper > * { width: 100%; max-width: 100%; }
            .stb-tool-wrapper h1:first-child, .stb-tool-wrapper h2:first-child, .stb-tool-wrapper h3:first-child { margin-top: 0; }
        ');
    }

    /**
     * Add a shortcode inserter button in the WordPress editor.
     */
    public function add_shortcode_button() {
        if (!current_user_can('edit_posts')) return;
        $tools = self::$tools;
        if (empty($tools)) return;

        echo '<button type="button" class="button stb-tools-btn" onclick="stbShowPicker()">';
        echo '<span class="dashicons dashicons-hammer" style="vertical-align:middle;margin-right:4px;"></span> SmartToolbox';
        echo '</button>';

        // Modal
        echo '<div id="stb-picker" style="display:none;position:fixed;top:0;left:0;right:0;bottom:0;background:rgba(0,0,0,0.6);z-index:99999;overflow-y:auto;" onclick="if(event.target===this)stbHidePicker()">';
        echo '<div style="background:#fff;max-width:700px;margin:60px auto;border-radius:12px;padding:30px;font-family:sans-serif;">';
        echo '<h2 style="margin:0 0 20px;">🛠️ SmartToolbox — Insert Tool</h2>';
        echo '<input id="stb-search" type="text" placeholder="Search tools..." style="width:100%;padding:10px;border:1px solid #ddd;border-radius:6px;margin-bottom:20px;font-size:15px;">';
        echo '<div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;max-height:400px;overflow-y:auto;">';

        foreach ($tools as $tag => $info) {
            $shortcode = '[' . $tag . ']';
            echo '<div class="stb-item" data-keyword="' . esc_attr(strtolower($info['name'] . ' ' . $info['slug'])) . '" style="padding:10px;border:1px solid #e0e0e0;border-radius:8px;cursor:pointer;transition:0.2s;" onclick="stbInsert(\'' . esc_js($shortcode) . '\')" onmouseover="this.style.borderColor=\'#4361ee\';this.style.background=\'#f5f7ff\'" onmouseout="this.style.borderColor=\'#e0e0e0\';this.style.background=\'\'">';
            echo '<div style="font-weight:600;font-size:13px;color:#333;">' . esc_html($info['name']) . '</div>';
            echo '<div style="font-size:11px;color:#888;margin-top:3px;font-family:monospace;">' . $shortcode . '</div>';
            echo '</div>';
        }

        echo '</div></div></div>';

        echo '<script>
        function stbShowPicker(){document.getElementById("stb-picker").style.display="block";document.getElementById("stb-search").focus();}
        function stbHidePicker(){document.getElementById("stb-picker").style.display="none";}
        function stbInsert(code){
            if(window.wp && wp.data && wp.data.dispatch){
                wp.data.dispatch("core/block-editor").insertBlocks(wp.blocks.createBlock("core/shortcode",{text:code}));
            } else {
                var editor = document.getElementById("content");
                if(editor){editor.value += code;}
            }
            stbHidePicker();
        }
        document.getElementById("stb-search").addEventListener("input",function(){
            var q = this.value.toLowerCase();
            document.querySelectorAll(".stb-item").forEach(function(el){
                el.style.display = el.getAttribute("data-keyword").indexOf(q) > -1 ? "" : "none";
            });
        });
        </script>';
    }

    /**
     * Admin assets for the shortcode picker.
     */
    public function admin_assets() {
        wp_enqueue_style('dashicons');
    }
}

new SmartToolbox();
