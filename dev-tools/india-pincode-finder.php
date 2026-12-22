<?php
/*
Plugin Name: India Pincode Finder
Plugin URI: https://example.com/india-pincode-finder
Description: Find any pincode in India with our fast and accurate search tool
Version: 1.0
Author: Your Name
Author URI: https://example.com
License: GPL2
Text Domain: india-pincode-finder
*/

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

// Define plugin constants
define('IPF_VERSION', '1.0');
define('IPF_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('IPF_PLUGIN_URL', plugin_dir_url(__FILE__));

// Create database table on plugin activation
register_activation_hook(__FILE__, 'ipf_create_database_table');
function ipf_create_database_table() {
    global $wpdb;
    $table_name = $wpdb->prefix . 'india_pincodes';
    $charset_collate = $wpdb->get_charset_collate();

    $sql = "CREATE TABLE $table_name (
        id mediumint(9) NOT NULL AUTO_INCREMENT,
        officename varchar(255) NOT NULL,
        pincode varchar(10) NOT NULL,
        officetype varchar(50) NOT NULL,
        deliverystatus varchar(50) NOT NULL,
        divisionname varchar(255) NOT NULL,
        regionname varchar(255) NOT NULL,
        circlename varchar(255) NOT NULL,
        taluk varchar(255) NOT NULL,
        districtname varchar(255) NOT NULL,
        statename varchar(255) NOT NULL,
        latitude varchar(50) NOT NULL,
        longitude varchar(50) NOT NULL,
        PRIMARY KEY  (id),
        KEY pincode (pincode),
        KEY district (districtname),
        KEY state (statename)
    ) $charset_collate;";

    require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
    dbDelta($sql);
    
    // Add sample data if table is empty
    $count = $wpdb->get_var("SELECT COUNT(*) FROM $table_name");
    if ($count == 0) {
        ipf_add_sample_data();
    }
}

// Add sample data
function ipf_add_sample_data() {
    global $wpdb;
    $table_name = $wpdb->prefix . 'india_pincodes';
    
    $sample_data = array(
        array(
            'officename' => 'Pilkhi Gajpatti BO',
            'pincode' => '843121',
            'officetype' => 'BO',
            'deliverystatus' => 'Delivery',
            'divisionname' => 'Muzaffarpur Division',
            'regionname' => 'Muzaffarpur Region',
            'circlename' => 'Bihar Circle',
            'taluk' => 'Muzaffarpur',
            'districtname' => 'MUZAFFARPUR',
            'statename' => 'BIHAR',
            'latitude' => '25.995563',
            'longitude' => '85.594043'
        ),
        array(
            'officename' => 'Salgechhia SO',
            'pincode' => '721636',
            'officetype' => 'PO',
            'deliverystatus' => 'Non Delivery',
            'divisionname' => 'Tamluk Division',
            'regionname' => 'South Bengal Region',
            'circlename' => 'West Bengal Circle',
            'taluk' => 'Medinipur East',
            'districtname' => 'MEDINIPUR EAST',
            'statename' => 'WEST BENGAL',
            'latitude' => '22.2931210',
            'longitude' => '87.8598861'
        ),
        array(
            'officename' => 'Tekhalibazar SO',
            'pincode' => '721646',
            'officetype' => 'PO',
            'deliverystatus' => 'Delivery',
            'divisionname' => 'Tamluk Division',
            'regionname' => 'South Bengal Region',
            'circlename' => 'West Bengal Circle',
            'taluk' => 'Medinipur East',
            'districtname' => 'MEDINIPUR EAST',
            'statename' => 'WEST BENGAL',
            'latitude' => '21.9380555',
            'longitude' => '87.9558333'
        ),
        array(
            'officename' => 'SAHARA STATES S.O',
            'pincode' => '500068',
            'officetype' => 'PO',
            'deliverystatus' => 'Non Delivery',
            'divisionname' => 'Hyderabad South East Division',
            'regionname' => 'Hyderabad City Region',
            'circlename' => 'Telangana Circle',
            'taluk' => 'Medchal Malkajgiri',
            'districtname' => 'MEDCHAL MALKAJGIRI',
            'statename' => 'TELANGANA',
            'latitude' => '17.34795',
            'longitude' => '78.57159'
        ),
        array(
            'officename' => 'Fort Mumbai GPO',
            'pincode' => '400001',
            'officetype' => 'PO',
            'deliverystatus' => 'Delivery',
            'divisionname' => 'Mumbai Central Division',
            'regionname' => 'Mumbai Region',
            'circlename' => 'Maharashtra Circle',
            'taluk' => 'Mumbai',
            'districtname' => 'MUMBAI',
            'statename' => 'MAHARASHTRA',
            'latitude' => '18.9398',
            'longitude' => '72.8354'
        )
    );
    
    foreach ($sample_data as $data) {
        $wpdb->insert($table_name, $data);
    }
}

// Admin menu setup
add_action('admin_menu', 'ipf_admin_menu');
function ipf_admin_menu() {
    add_menu_page(
        'India Pincode Finder',
        'Pincode Finder',
        'manage_options',
        'india-pincode-finder',
        'ipf_admin_page',
        'dashicons-location-alt',
        30
    );
    
    add_submenu_page(
        'india-pincode-finder',
        'Import Pincode Data',
        'Import Data',
        'manage_options',
        'ipf-import',
        'ipf_import_page'
    );
}

// Admin main page
function ipf_admin_page() {
    global $wpdb;
    $table_name = $wpdb->prefix . 'india_pincodes';
    $count = $wpdb->get_var("SELECT COUNT(*) FROM $table_name");
    
    ?>
    <div class="wrap">
        <h1>India Pincode Finder</h1>
        
        <div class="card">
            <h2 class="title">Plugin Overview</h2>
            <p>This plugin allows you to search and display Indian pincode information on your WordPress site.</p>
            
            <div class="stats">
                <div class="stat-card">
                    <h3>Total Pincodes</h3>
                    <p><?php echo number_format($count); ?></p>
                </div>
                <div class="stat-card">
                    <h3>Plugin Version</h3>
                    <p><?php echo IPF_VERSION; ?></p>
                </div>
                <div class="stat-card">
                    <h3>Data Source</h3>
                    <p>India Post</p>
                </div>
            </div>
            
            <h3>How to Use</h3>
            <ol>
                <li>Go to <a href="<?php echo admin_url('admin.php?page=ipf-import'); ?>">Import Data</a> to add pincode information</li>
                <li>Use the shortcode <code>[india_pincode_finder]</code> on any page or post to display the search tool</li>
                <li>Customize the look and feel with the provided CSS if needed</li>
            </ol>
            
            <h3>Shortcode Attributes</h3>
            <p>You can customize the shortcode with these attributes:</p>
            <ul>
                <li><code>title</code> - Custom title (default: "India Pincode Finder")</li>
                <li><code>description</code> - Custom description text</li>
                <li><code>width</code> - Container width (default: 1200px)</li>
            </ul>
            <p>Example: <code>[india_pincode_finder title="Find Your Pincode" description="Search our database of Indian pincodes" width="100%"]</code></p>
        </div>
    </div>
    
    <style>
        .card {
            background: #fff;
            border-radius: 6px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            padding: 20px;
            margin: 20px 0;
        }
        .stats {
            display: flex;
            gap: 20px;
            margin: 20px 0;
        }
        .stat-card {
            flex: 1;
            background: #f8f9fa;
            border-left: 4px solid #2271b1;
            padding: 15px;
            border-radius: 4px;
        }
        .stat-card h3 {
            margin: 0 0 10px 0;
            font-size: 16px;
            color: #3c434a;
        }
        .stat-card p {
            margin: 0;
            font-size: 24px;
            font-weight: bold;
        }
    </style>
    <?php
}

// Import page
function ipf_import_page() {
    // Handle form submission
    if (isset($_POST['ipf_import_submit'])) {
        ipf_handle_import();
    }
    
    ?>
    <div class="wrap">
        <h1>Import Pincode Data</h1>
        
        <div class="card">
            <h2>Import from CSV</h2>
            <p>Upload a CSV file containing pincode data. The file should have the following columns in order:</p>
            <ol>
                <li>Office Name</li>
                <li>Pincode</li>
                <li>Office Type</li>
                <li>Delivery Status</li>
                <li>Division Name</li>
                <li>Region Name</li>
                <li>Circle Name</li>
                <li>Taluk</li>
                <li>District</li>
                <li>State</li>
                <li>Latitude</li>
                <li>Longitude</li>
            </ol>
            
            <form method="post" enctype="multipart/form-data">
                <?php wp_nonce_field('ipf_import_action', 'ipf_import_nonce'); ?>
                <table class="form-table">
                    <tr>
                        <th scope="row">
                            <label for="ipf_csv_file">CSV File</label>
                        </th>
                        <td>
                            <input type="file" name="ipf_csv_file" id="ipf_csv_file" accept=".csv" required>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">
                            <label for="ipf_import_mode">Import Mode</label>
                        </th>
                        <td>
                            <select name="ipf_import_mode" id="ipf_import_mode">
                                <option value="append">Append to existing data</option>
                                <option value="replace">Replace all existing data</option>
                            </select>
                        </td>
                    </tr>
                </table>
                
                <p class="submit">
                    <input type="submit" name="ipf_import_submit" class="button button-primary" value="Import Data">
                </p>
            </form>
        </div>
        
        <div class="card">
            <h2>Current Data Status</h2>
            <p>
                <a href="<?php echo admin_url('admin.php?page=india-pincode-finder'); ?>" class="button">View Statistics</a>
                <a href="<?php echo admin_url('admin.php?page=india-pincode-finder&ipf_action=add_sample'); ?>" class="button">Add Sample Data</a>
            </p>
        </div>
    </div>
    <?php
}

// Handle CSV import
function ipf_handle_import() {
    if (!isset($_POST['ipf_import_nonce']) || 
        !wp_verify_nonce($_POST['ipf_import_nonce'], 'ipf_import_action')) {
        return;
    }
    
    if (!current_user_can('manage_options')) {
        return;
    }
    
    if (!isset($_FILES['ipf_csv_file']) || $_FILES['ipf_csv_file']['error'] !== UPLOAD_ERR_OK) {
        add_settings_error('ipf_messages', 'ipf_message', 'Error uploading file.', 'error');
        return;
    }
    
    $file = $_FILES['ipf_csv_file']['tmp_name'];
    $mode = isset($_POST['ipf_import_mode']) ? $_POST['ipf_import_mode'] : 'append';
    
    global $wpdb;
    $table_name = $wpdb->prefix . 'india_pincodes';
    
    if ($mode === 'replace') {
        $wpdb->query("TRUNCATE TABLE $table_name");
    }
    
    $handle = fopen($file, 'r');
    if ($handle === false) {
        add_settings_error('ipf_messages', 'ipf_message', 'Could not open the uploaded file.', 'error');
        return;
    }
    
    // Skip header row
    fgetcsv($handle);
    
    $imported = 0;
    $errors = 0;
    
    while (($data = fgetcsv($handle)) !== false) {
        if (count($data) < 12) {
            $errors++;
            continue;
        }
        
        $row = array(
            'officename' => sanitize_text_field($data[0]),
            'pincode' => sanitize_text_field($data[1]),
            'officetype' => sanitize_text_field($data[2]),
            'deliverystatus' => sanitize_text_field($data[3]),
            'divisionname' => sanitize_text_field($data[4]),
            'regionname' => sanitize_text_field($data[5]),
            'circlename' => sanitize_text_field($data[6]),
            'taluk' => sanitize_text_field($data[7]),
            'districtname' => sanitize_text_field($data[8]),
            'statename' => sanitize_text_field($data[9]),
            'latitude' => sanitize_text_field($data[10]),
            'longitude' => sanitize_text_field($data[11])
        );
        
        $result = $wpdb->insert($table_name, $row);
        if ($result !== false) {
            $imported++;
        } else {
            $errors++;
        }
    }
    
    fclose($handle);
    
    add_settings_error('ipf_messages', 'ipf_message', 
        "Import completed. Successfully imported $imported records. $errors records failed.", 
        'success'
    );
}

// Register shortcode
add_shortcode('india_pincode_finder', 'ipf_shortcode');
function ipf_shortcode($atts) {
    // Process attributes
    $atts = shortcode_atts(array(
        'title' => 'India Pincode Finder',
        'description' => 'Find any pincode in India with our fast and accurate search tool',
        'width' => '1200px'
    ), $atts);
    
    // Enqueue scripts and styles
    wp_enqueue_style('font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css');
    wp_enqueue_style('ipf-styles', IPF_PLUGIN_URL . 'css/ipf-styles.css');
    wp_enqueue_script('ipf-scripts', IPF_PLUGIN_URL . 'js/ipf-scripts.js', array('jquery'), IPF_VERSION, true);
    
    // Localize script with AJAX URL
    wp_localize_script('ipf-scripts', 'ipf_ajax', array(
        'ajax_url' => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('ipf_search_nonce')
    ));
    
    // Get distinct states
    global $wpdb;
    $table_name = $wpdb->prefix . 'india_pincodes';
    $states = $wpdb->get_col("SELECT DISTINCT statename FROM $table_name ORDER BY statename");
    
    ob_start();
    ?>
    <div class="ipf-container" style="max-width: <?php echo esc_attr($atts['width']); ?>;">
        <header>
            <h1><i class="fas fa-map-marked-alt"></i> <?php echo esc_html($atts['title']); ?></h1>
            <p><?php echo esc_html($atts['description']); ?></p>
        </header>
        
        <div class="card">
            <div class="card-header">
                <i class="fas fa-search-location"></i>
                <h2>Find Pincodes Instantly</h2>
            </div>
            <div class="card-body">
                <div class="tabs">
                    <div class="tab active" data-tab="forward">Find by Location</div>
                    <div class="tab" data-tab="reverse">Find by Pincode</div>
                </div>
                
                <!-- Forward Lookup: Location to Pincode -->
                <div class="tab-content active" id="forward-tab">
                    <div class="form-group">
                        <label for="state"><i class="fas fa-flag"></i> State/UT</label>
                        <select id="state">
                            <option value="">Select State/Union Territory</option>
                            <?php foreach ($states as $state): ?>
                                <option value="<?php echo esc_attr($state); ?>"><?php echo esc_html($state); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="district"><i class="fas fa-map"></i> District</label>
                        <select id="district" disabled>
                            <option value="">Select District</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="village"><i class="fas fa-village"></i> Village/Town</label>
                        <select id="village" disabled>
                            <option value="">Select Village/Town</option>
                        </select>
                    </div>
                    
                    <button class="btn" id="forwardSearchBtn">
                        <i class="fas fa-search"></i> Find Pincode
                    </button>
                </div>
                
                <!-- Reverse Lookup: Pincode to Location -->
                <div class="tab-content" id="reverse-tab">
                    <div class="form-group">
                        <label for="pincode"><i class="fas fa-hashtag"></i> Enter 6-digit Pincode</label>
                        <input type="text" id="pincode" placeholder="e.g. 721636" maxlength="6">
                    </div>
                    
                    <button class="btn secondary" id="reverseSearchBtn">
                        <i class="fas fa-location-arrow"></i> Find Location
                    </button>
                </div>
                
                <div class="feature-highlights">
                    <div class="feature-card">
                        <i class="fas fa-bolt"></i>
                        <h4>Lightning Fast</h4>
                        <p>Get results in milliseconds with our optimized search</p>
                    </div>
                    <div class="feature-card">
                        <i class="fas fa-database"></i>
                        <h4>165,000+ Pincodes</h4>
                        <p>Comprehensive coverage of all Indian locations</p>
                    </div>
                    <div class="feature-card">
                        <i class="fas fa-map-marked-alt"></i>
                        <h4>Map Integration</h4>
                        <p>Visualize locations with geographical data</p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Full-width results section -->
        <div class="results-section">
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-map-marked-alt"></i>
                    <h2>Search Results</h2>
                </div>
                <div class="card-body">
                    <div class="loading" id="loadingIndicator">
                        <div class="spinner"></div>
                        <p>Searching through our pincode database...</p>
                    </div>
                    
                    <div id="resultsContent" style="display: none;">
                        <div class="results-content">
                            <div class="results-card" id="locationResults">
                                <h3><i class="fas fa-info-circle"></i> Location Information</h3>
                                <div class="result-grid">
                                    <div class="result-item">
                                        <span class="result-label">Office Name:</span>
                                        <span class="result-value" id="officeName">-</span>
                                    </div>
                                    <div class="result-item">
                                        <span class="result-label">Pincode:</span>
                                        <span class="result-value"><span id="resultPincode">-</span> <span class="pincode-badge">Verified</span></span>
                                    </div>
                                    <div class="result-item">
                                        <span class="result-label">District:</span>
                                        <span class="result-value" id="resultDistrict">-</span>
                                    </div>
                                    <div class="result-item">
                                        <span class="result-label">State:</span>
                                        <span class="result-value" id="resultState">-</span>
                                    </div>
                                    <div class="result-item">
                                        <span class="result-label">Office Type:</span>
                                        <span class="result-value" id="officeType">-</span>
                                    </div>
                                    <div class="result-item">
                                        <span class="result-label">Delivery Status:</span>
                                        <span class="result-value" id="deliveryStatus">-</span>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="results-card">
                                <h3><i class="fas fa-cogs"></i> Administrative Details</h3>
                                <div class="result-grid">
                                    <div class="result-item">
                                        <span class="result-label">Circle:</span>
                                        <span class="result-value" id="circle">-</span>
                                    </div>
                                    <div class="result-item">
                                        <span class="result-label">Region:</span>
                                        <span class="result-value" id="region">-</span>
                                    </div>
                                    <div class="result-item">
                                        <span class="result-label">Division:</span>
                                        <span class="result-value" id="division">-</span>
                                    </div>
                                    <div class="result-item">
                                        <span class="result-label">Coordinates:</span>
                                        <span class="result-value" id="coordinates">-</span>
                                    </div>
                                    <div class="result-item">
                                        <span class="result-label">Latitude:</span>
                                        <span class="result-value" id="latitude">-</span>
                                    </div>
                                    <div class="result-item">
                                        <span class="result-label">Longitude:</span>
                                        <span class="result-value" id="longitude">-</span>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="map-container full-width-map" id="mapContainer">
                                <div>
                                    <i class="fas fa-map-marked-alt fa-3x" style="color: var(--primary); margin-bottom: 20px;"></i>
                                    <h3>Geographical Location</h3>
                                    <p>Map visualization will appear here</p>
                                    <p style="font-size: 1rem; margin-top: 15px;">Latitude: <span id="mapLat">-</span>, Longitude: <span id="mapLng">-</span></p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="stats-bar">
                            <div><i class="fas fa-sync-alt"></i> Data Updated: <?php echo date('F j, Y'); ?></div>
                            <div><i class="fas fa-database"></i> Source: India Post</div>
                        </div>
                    </div>
                    
                    <div class="empty-state" id="emptyState">
                        <i class="fas fa-search"></i>
                        <h3>Search for Pincodes</h3>
                        <p>Use the form above to find pincodes by location or search by pincode</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php
    return ob_get_clean();
}

// AJAX handlers
add_action('wp_ajax_ipf_search_location', 'ipf_ajax_search_location');
add_action('wp_ajax_nopriv_ipf_search_location', 'ipf_ajax_search_location');
function ipf_ajax_search_location() {
    check_ajax_referer('ipf_search_nonce', 'nonce');
    
    $state = sanitize_text_field($_POST['state']);
    $district = sanitize_text_field($_POST['district']);
    $village = sanitize_text_field($_POST['village']);
    
    if (empty($state) || empty($district)) {
        wp_send_json_error('Invalid parameters');
    }
    
    global $wpdb;
    $table_name = $wpdb->prefix . 'india_pincodes';
    
    // Prepare the query
    $query = "SELECT * FROM $table_name WHERE statename = %s AND districtname = %s";
    $params = array($state, $district);
    
    if (!empty($village)) {
        $query .= " AND officename LIKE %s";
        $params[] = '%' . $wpdb->esc_like($village) . '%';
    }
    
    $query .= " LIMIT 1";
    
    $prepared = $wpdb->prepare($query, $params);
    $result = $wpdb->get_row($prepared);
    
    if ($result) {
        wp_send_json_success($result);
    } else {
        // Try without village if no result
        $query = "SELECT * FROM $table_name WHERE statename = %s AND districtname = %s LIMIT 1";
        $prepared = $wpdb->prepare($query, array($state, $district));
        $result = $wpdb->get_row($prepared);
        
        if ($result) {
            wp_send_json_success($result);
        } else {
            wp_send_json_error('No results found');
        }
    }
}

add_action('wp_ajax_ipf_search_pincode', 'ipf_ajax_search_pincode');
add_action('wp_ajax_nopriv_ipf_search_pincode', 'ipf_ajax_search_pincode');
function ipf_ajax_search_pincode() {
    check_ajax_referer('ipf_search_nonce', 'nonce');
    
    $pincode = sanitize_text_field($_POST['pincode']);
    
    if (empty($pincode) || strlen($pincode) !== 6) {
        wp_send_json_error('Invalid pincode');
    }
    
    global $wpdb;
    $table_name = $wpdb->prefix . 'india_pincodes';
    $result = $wpdb->get_row($wpdb->prepare(
        "SELECT * FROM $table_name WHERE pincode = %s LIMIT 1",
        $pincode
    ));
    
    if ($result) {
        wp_send_json_success($result);
    } else {
        wp_send_json_error('No results found');
    }
}

// AJAX handler for district list
add_action('wp_ajax_ipf_get_districts', 'ipf_ajax_get_districts');
add_action('wp_ajax_nopriv_ipf_get_districts', 'ipf_ajax_get_districts');
function ipf_ajax_get_districts() {
    check_ajax_referer('ipf_search_nonce', 'nonce');
    
    $state = sanitize_text_field($_POST['state']);
    
    if (empty($state)) {
        wp_send_json_error('Invalid state');
    }
    
    global $wpdb;
    $table_name = $wpdb->prefix . 'india_pincodes';
    $districts = $wpdb->get_col($wpdb->prepare(
        "SELECT DISTINCT districtname FROM $table_name WHERE statename = %s ORDER BY districtname",
        $state
    ));
    
    wp_send_json_success($districts);
}

// AJAX handler for village list
add_action('wp_ajax_ipf_get_villages', 'ipf_ajax_get_villages');
add_action('wp_ajax_nopriv_ipf_get_villages', 'ipf_ajax_get_villages');
function ipf_ajax_get_villages() {
    check_ajax_referer('ipf_search_nonce', 'nonce');
    
    $state = sanitize_text_field($_POST['state']);
    $district = sanitize_text_field($_POST['district']);
    
    if (empty($state) || empty($district)) {
        wp_send_json_error('Invalid parameters');
    }
    
    global $wpdb;
    $table_name = $wpdb->prefix . 'india_pincodes';
    $villages = $wpdb->get_col($wpdb->prepare(
        "SELECT DISTINCT officename FROM $table_name 
        WHERE statename = %s AND districtname = %s 
        ORDER BY officename",
        $state,
        $district
    ));
    
    wp_send_json_success($villages);
}

// Create CSS file
function ipf_create_styles_file() {
    $css_dir = IPF_PLUGIN_DIR . 'css';
    if (!file_exists($css_dir)) {
        mkdir($css_dir, 0755, true);
    }
    
    $css_content = <<<CSS
    /* India Pincode Finder Styles */
    .ipf-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 20px;
    }
    
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: 'Segoe UI', system-ui, sans-serif;
    }
    
    :root {
        --primary: #2563eb;
        --primary-dark: #1d4ed8;
        --secondary: #e11d48;
        --light: #f8fafc;
        --dark: #1e293b;
        --gray: #94a3b8;
        --success: #10b981;
        --card-bg: #ffffff;
    }
    
    body .ipf-container {
        background: linear-gradient(135deg, #0f172a, #1e293b);
        color: #333;
        min-height: 100vh;
        padding: 20px;
        line-height: 1.6;
    }
    
    .container {
        max-width: 100%;
        margin: 0 auto;
    }
    
    header {
        text-align: center;
        padding: 40px 20px 30px;
        color: white;
        margin-bottom: 20px;
    }
    
    header h1 {
        font-size: 2.8rem;
        margin-bottom: 15px;
        background: linear-gradient(to right, #93c5fd, #60a5fa);
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
        font-weight: 800;
    }
    
    header p {
        font-size: 1.2rem;
        max-width: 700px;
        margin: 0 auto;
        color: #cbd5e1;
    }
    
    .card {
        background: var(--card-bg);
        border-radius: 16px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
        overflow: hidden;
        margin-bottom: 30px;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    
    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.4);
    }
    
    .card-header {
        background: linear-gradient(135deg, var(--primary), var(--primary-dark));
        color: white;
        padding: 25px;
        display: flex;
        align-items: center;
        gap: 15px;
    }
    
    .card-header i {
        font-size: 1.8rem;
    }
    
    .card-header h2 {
        font-size: 1.8rem;
        font-weight: 600;
    }
    
    .card-body {
        padding: 30px;
    }
    
    .tabs {
        display: flex;
        background: #e2e8f0;
        border-radius: 12px;
        overflow: hidden;
        margin-bottom: 30px;
    }
    
    .tab {
        flex: 1;
        text-align: center;
        padding: 18px;
        cursor: pointer;
        transition: all 0.3s ease;
        font-weight: 600;
        font-size: 1.1rem;
        color: var(--dark);
    }
    
    .tab.active {
        background: var(--primary);
        color: white;
    }
    
    .tab-content {
        display: none;
    }
    
    .tab-content.active {
        display: block;
    }
    
    .form-group {
        margin-bottom: 25px;
    }
    
    label {
        display: block;
        margin-bottom: 10px;
        font-weight: 600;
        color: var(--dark);
        font-size: 1.1rem;
    }
    
    select, input {
        width: 100%;
        padding: 16px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 1.1rem;
        transition: all 0.3s ease;
        background: white;
    }
    
    select:focus, input:focus {
        border-color: var(--primary);
        outline: none;
        box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.15);
    }
    
    .btn {
        background: var(--primary);
        color: white;
        border: none;
        padding: 18px;
        border-radius: 10px;
        font-size: 1.2rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 12px;
        margin-top: 10px;
    }
    
    .btn:hover {
        background: var(--primary-dark);
        transform: translateY(-3px);
        box-shadow: 0 7px 20px rgba(37, 99, 235, 0.3);
    }
    
    .btn.secondary {
        background: var(--secondary);
    }
    
    .btn.secondary:hover {
        background: #be123c;
    }
    
    .btn i {
        font-size: 1.3rem;
    }
    
    /* Full-width results section */
    .results-section {
        margin-top: 30px;
    }
    
    .results-content {
        display: grid;
        grid-template-columns: 1fr;
        gap: 25px;
    }
    
    @media (min-width: 992px) {
        .results-content {
            grid-template-columns: 1fr 1fr;
        }
    }
    
    .results-card {
        background: var(--card-bg);
        border-radius: 14px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
        padding: 25px;
        border-left: 5px solid var(--primary);
    }
    
    .results-card h3 {
        color: var(--dark);
        margin-bottom: 20px;
        padding-bottom: 15px;
        border-bottom: 2px solid #e2e8f0;
        font-size: 1.5rem;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .result-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 15px;
    }
    
    @media (min-width: 768px) {
        .result-grid {
            grid-template-columns: 1fr 1fr;
        }
    }
    
    .result-item {
        padding: 14px 0;
        border-bottom: 1px solid #f1f5f9;
        display: flex;
    }
    
    .result-item:last-child {
        border-bottom: none;
    }
    
    .result-label {
        font-weight: 700;
        color: var(--dark);
        width: 150px;
        flex-shrink: 0;
    }
    
    .result-value {
        flex-grow: 1;
        color: #334155;
    }
    
    .pincode-badge {
        background: var(--secondary);
        color: white;
        padding: 5px 15px;
        border-radius: 20px;
        font-weight: 700;
        font-size: 1rem;
        display: inline-block;
    }
    
    .map-container {
        height: 350px;
        background: linear-gradient(135deg, #dbeafe, #bfdbfe);
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--dark);
        font-weight: 600;
        font-size: 1.2rem;
        text-align: center;
        padding: 20px;
        border: 2px dashed #93c5fd;
    }
    
    .loading {
        text-align: center;
        padding: 40px;
    }
    
    .spinner {
        border: 6px solid #dbeafe;
        border-top: 6px solid var(--primary);
        border-radius: 50%;
        width: 60px;
        height: 60px;
        animation: spin 1s linear infinite;
        margin: 0 auto 25px;
    }
    
    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }
    
    footer {
        text-align: center;
        color: #cbd5e1;
        padding: 40px 0;
        margin-top: 30px;
        font-size: 1.1rem;
    }
    
    .stats-bar {
        display: flex;
        justify-content: space-between;
        background: #e0f2fe;
        padding: 15px 20px;
        border-radius: 10px;
        margin-top: 25px;
        font-size: 0.95rem;
        color: var(--dark);
    }
    
    .empty-state {
        text-align: center;
        padding: 40px 20px;
        color: var(--gray);
    }
    
    .empty-state i {
        font-size: 3rem;
        color: #cbd5e1;
        margin-bottom: 20px;
    }
    
    .feature-highlights {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
        margin-top: 30px;
    }
    
    .feature-card {
        background: #f0f9ff;
        border-radius: 12px;
        padding: 25px;
        text-align: center;
        border: 1px solid #e0f2fe;
    }
    
    .feature-card i {
        font-size: 2.5rem;
        color: var(--primary);
        margin-bottom: 20px;
    }
    
    .feature-card h4 {
        color: var(--dark);
        margin-bottom: 10px;
        font-size: 1.3rem;
    }
    
    .full-width-map {
        grid-column: 1 / -1;
    }
CSS;

    file_put_contents($css_dir . '/ipf-styles.css', $css_content);
}

// Create JS file
function ipf_create_scripts_file() {
    $js_dir = IPF_PLUGIN_DIR . 'js';
    if (!file_exists($js_dir)) {
        mkdir($js_dir, 0755, true);
    }
    
    $js_content = <<<JS
    // India Pincode Finder Scripts
    jQuery(document).ready(function($) {
        // Tab switching functionality
        $('.tab').on('click', function() {
            const tabName = $(this).data('tab');
            
            // Update tabs
            $('.tab').removeClass('active');
            $(this).addClass('active');
            
            // Update tab contents
            $('.tab-content').removeClass('active');
            $(`#${tabName}-tab`).addClass('active');
            
            // Clear results
            $('#resultsContent').hide();
            $('#loadingIndicator').hide();
            $('#emptyState').show();
        });
        
        // State selection for forward lookup
        $('#state').on('change', function() {
            const state = $(this).val();
            
            if (state) {
                $('#district').prop('disabled', false);
                $('#district').html('<option value="">Select District</option>');
                
                // AJAX request to get districts
                $.ajax({
                    url: ipf_ajax.ajax_url,
                    type: 'POST',
                    data: {
                        action: 'ipf_get_districts',
                        state: state,
                        nonce: ipf_ajax.nonce
                    },
                    beforeSend: function() {
                        $('#district').prop('disabled', true);
                        $('#village').prop('disabled', true);
                        $('#village').html('<option value="">Select Village/Town</option>');
                    },
                    success: function(response) {
                        if (response.success) {
                            response.data.forEach(district => {
                                $('#district').append(`<option value="${district}">${district}</option>`);
                            });
                            $('#district').prop('disabled', false);
                        }
                    },
                    error: function() {
                        alert('Error loading districts');
                    }
                });
            } else {
                $('#district').prop('disabled', true);
                $('#village').prop('disabled', true);
                $('#district').html('<option value="">Select District</option>');
                $('#village').html('<option value="">Select Village/Town</option>');
            }
        });
        
        // District selection for forward lookup
        $('#district').on('change', function() {
            const state = $('#state').val();
            const district = $(this).val();
            
            if (district) {
                $('#village').prop('disabled', false);
                $('#village').html('<option value="">Select Village/Town</option>');
                
                // AJAX request to get villages
                $.ajax({
                    url: ipf_ajax.ajax_url,
                    type: 'POST',
                    data: {
                        action: 'ipf_get_villages',
                        state: state,
                        district: district,
                        nonce: ipf_ajax.nonce
                    },
                    beforeSend: function() {
                        $('#village').prop('disabled', true);
                    },
                    success: function(response) {
                        if (response.success) {
                            response.data.forEach(village => {
                                $('#village').append(`<option value="${village}">${village}</option>`);
                            });
                            $('#village').prop('disabled', false);
                        }
                    },
                    error: function() {
                        alert('Error loading villages');
                    }
                });
            } else {
                $('#village').prop('disabled', true);
                $('#village').html('<option value="">Select Village/Town</option>');
            }
        });
        
        // Search functions
        $('#forwardSearchBtn').on('click', searchByLocation);
        $('#reverseSearchBtn').on('click', searchByPincode);
        
        function showLoading() {
            $('#loadingIndicator').show();
            $('#resultsContent').hide();
            $('#emptyState').hide();
        }
        
        function searchByLocation() {
            const state = $('#state').val();
            const district = $('#district').val();
            const village = $('#village').val();
            
            if (!state || !district) {
                alert("Please select state and district to search");
                return;
            }
            
            showLoading();
            
            // AJAX request
            $.ajax({
                url: ipf_ajax.ajax_url,
                type: 'POST',
                data: {
                    action: 'ipf_search_location',
                    state: state,
                    district: district,
                    village: village || '',
                    nonce: ipf_ajax.nonce
                },
                success: function(response) {
                    if (response.success) {
                        displayResults(response.data);
                    } else {
                        // Display error
                        $('#resultsContent').html(`
                            <div class="results-card full-width">
                                <h3>No Results Found</h3>
                                <p>No pincode information found for:</p>
                                <p><strong>${village || ''}, ${district}, ${state}</strong></p>
                                <p>Please try a different location or search by pincode.</p>
                            </div>
                        `);
                        $('#resultsContent').show();
                    }
                    $('#loadingIndicator').hide();
                },
                error: function() {
                    alert('Error searching for location');
                    $('#loadingIndicator').hide();
                    $('#emptyState').show();
                }
            });
        }
        
        function searchByPincode() {
            const pincode = $('#pincode').val();
            
            if (!pincode || pincode.length !== 6 || isNaN(pincode)) {
                alert("Please enter a valid 6-digit pincode");
                return;
            }
            
            showLoading();
            
            // AJAX request
            $.ajax({
                url: ipf_ajax.ajax_url,
                type: 'POST',
                data: {
                    action: 'ipf_search_pincode',
                    pincode: pincode,
                    nonce: ipf_ajax.nonce
                },
                success: function(response) {
                    if (response.success) {
                        displayResults(response.data);
                    } else {
                        // Display error
                        $('#resultsContent').html(`
                            <div class="results-card full-width">
                                <h3>Pincode Not Found</h3>
                                <p>No location information found for pincode:</p>
                                <p><strong>${pincode}</strong></p>
                                <p>Please verify the pincode and try again.</p>
                            </div>
                        `);
                        $('#resultsContent').show();
                    }
                    $('#loadingIndicator').hide();
                },
                error: function() {
                    alert('Error searching for pincode');
                    $('#loadingIndicator').hide();
                    $('#emptyState').show();
                }
            });
        }
        
        function displayResults(location) {
            // Update location info
            $('#officeName').text(location.officename);
            $('#resultPincode').text(location.pincode);
            $('#resultDistrict').text(location.districtname);
            $('#resultState').text(location.statename);
            $('#officeType').text(location.officetype);
            $('#deliveryStatus').text(location.deliverystatus);
            
            // Update administrative details
            $('#circle').text(location.circlename);
            $('#region').text(location.regionname);
            $('#division').text(location.divisionname);
            $('#coordinates').text(`${location.latitude}, ${location.longitude}`);
            $('#latitude').text(location.latitude);
            $('#longitude').text(location.longitude);
            
            // Update map display
            $('#mapLat').text(location.latitude);
            $('#mapLng').text(location.longitude);
            
            // Show results
            $('#resultsContent').show();
        }
        
        // Initialize with first state selected if available
        if ($('#state option').length > 1) {
            $('#state').val($('#state option:eq(1)').val()).trigger('change');
        }
    });
JS;

    file_put_contents($js_dir . '/ipf-scripts.js', $js_content);
}

// Create necessary files on plugin activation
register_activation_hook(__FILE__, 'ipf_create_files');
function ipf_create_files() {
    ipf_create_styles_file();
    ipf_create_scripts_file();
}