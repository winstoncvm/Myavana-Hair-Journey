<?php
/*
Plugin Name: Myavana Hair Journey
Description: A custom plugin for users to manage their hair journey with BuddyPress, Youzify, TimelineJS, AI insights, virtual try-on, and analytics.
Version: 1.0.0
Author: Myavana

*/

defined('ABSPATH') or die('No script kiddies please!');

define('MYAVANA_DIR', plugin_dir_path(__FILE__));
define('MYAVANA_URL', plugin_dir_url(__FILE__));

require_once MYAVANA_DIR . 'includes/shortcodes.php';
require_once MYAVANA_DIR . 'includes/class-myavana-data-manager.php';
require_once MYAVANA_DIR . 'includes/myavana-auth-system.php';
require_once MYAVANA_DIR . 'includes/myavana_admin_settings.php';
require_once MYAVANA_DIR . 'includes/asset-optimizer.php';
require_once MYAVANA_DIR . 'includes/error-handler.php';
require_once MYAVANA_DIR . 'includes/extras.php';
require_once MYAVANA_DIR . 'includes/myavana_database_setup.php';
// Include new advanced features
require_once MYAVANA_DIR . 'includes/ai-recommendations.php';
require_once MYAVANA_DIR . 'includes/social-features.php';
require_once MYAVANA_DIR . 'includes/share-to-community.php';
require_once MYAVANA_DIR . 'includes/profile-privacy.php';
require_once MYAVANA_DIR . 'includes/photo-comparison.php';
require_once MYAVANA_DIR . 'includes/gamification.php';

//home
require_once MYAVANA_DIR . 'templates/pages/home/luxury-home.php';
//hair journey
require_once MYAVANA_DIR . 'templates/pages/hair-journey/hair-journey.php';
//community
require_once MYAVANA_DIR . 'templates/pages/community/community-feed.php';

// Initialize Auth System
if (function_exists('myavana_init_auth_system')) {
    $myavana_auth_system = myavana_init_auth_system();
}

class Myavana_Hair_Journey {
    private $shortcodes;
    private $extras;
    private $youzify;
    private $ai;

    public function __construct() {
        // Instantiate classes
        $this->shortcodes = new Myavana_Shortcodes();
        $this->extras = new Myavana_Extras();
        // $this->youzify = new Myavana_Youzify();
        // $this->ai = new Myavana_AI();
        

        // Register hooks
        register_activation_hook(__FILE__, [$this, 'activate']);
        add_action('init', [$this, 'register_post_types']);
        add_action('init', [$this->shortcodes, 'register_shortcodes']);
        add_action('wp_enqueue_scripts', [$this, 'enqueue_scripts']);
        add_action('wp_head', [$this, 'add_pwa_meta_tags']);
        add_action('admin_notices', [$this, 'debug_notices']);
        add_action('user_register', [$this, 'create_default_profile']);
        add_action('wp_footer', [$this, 'show_preloader']);
    }

    public function activate() {
        global $wpdb;
        $table_name = $wpdb->prefix . 'myavana_profiles';
        $charset_collate = $wpdb->get_charset_collate();
        $sql = "CREATE TABLE $table_name (
            id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
            user_id BIGINT(20) UNSIGNED NOT NULL,
            hair_journey_stage VARCHAR(255),
            hair_health_rating INT,
            life_journey_stage VARCHAR(255),
            birthday DATE,
            location VARCHAR(255),
            hair_type VARCHAR(50),
            hair_goals TEXT,
            PRIMARY KEY (id)
        ) $charset_collate;";
        require_once ABSPATH . 'wp-admin/includes/upgrade.php';
        dbDelta($sql);

        // Create pages
        
    }

    public function register_post_types() {
        register_post_type('hair_journey_entry', [
            'labels' => [
                'name' => __('Hair Journey Entries'),
                'singular_name' => __('Hair Journey Entry')
            ],
            'public' => false,
            'show_ui' => true,
            'supports' => ['title', 'editor', 'author', 'thumbnail', 'custom-fields'],
            'show_in_rest' => true,
            'capability_type' => 'post',
            'capabilities' => [
                'create_posts' => 'edit_posts'
            ],
            'map_meta_cap' => true
        ]);
    }

    public function add_pwa_meta_tags() {
        // PWA meta tags
        echo '<meta name="theme-color" content="#e7a690">' . "\n";
        echo '<meta name="background-color" content="#ffffff">' . "\n";
        echo '<meta name="apple-mobile-web-app-capable" content="yes">' . "\n";
        echo '<meta name="apple-mobile-web-app-status-bar-style" content="default">' . "\n";
        echo '<meta name="apple-mobile-web-app-title" content="MYAVANA">' . "\n";
        echo '<meta name="mobile-web-app-capable" content="yes">' . "\n";
        echo '<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">' . "\n";

        // PWA manifest
        echo '<link rel="manifest" href="' . MYAVANA_URL . 'manifest.json">' . "\n";

        // Apple touch icons
        echo '<link rel="apple-touch-icon" sizes="72x72" href="' . MYAVANA_URL . 'assets/images/icon-72x72.png">' . "\n";
        echo '<link rel="apple-touch-icon" sizes="96x96" href="' . MYAVANA_URL . 'assets/images/icon-96x96.png">' . "\n";
        echo '<link rel="apple-touch-icon" sizes="128x128" href="' . MYAVANA_URL . 'assets/images/icon-128x128.png">' . "\n";
        echo '<link rel="apple-touch-icon" sizes="144x144" href="' . MYAVANA_URL . 'assets/images/icon-144x144.png">' . "\n";
        echo '<link rel="apple-touch-icon" sizes="152x152" href="' . MYAVANA_URL . 'assets/images/icon-152x152.png">' . "\n";
        echo '<link rel="apple-touch-icon" sizes="192x192" href="' . MYAVANA_URL . 'assets/images/icon-192x192.png">' . "\n";
        echo '<link rel="apple-touch-icon" sizes="384x384" href="' . MYAVANA_URL . 'assets/images/icon-384x384.png">' . "\n";
        echo '<link rel="apple-touch-icon" sizes="512x512" href="' . MYAVANA_URL . 'assets/images/icon-512x512.png">' . "\n";

        // Microsoft tiles
        echo '<meta name="msapplication-TileImage" content="' . MYAVANA_URL . 'assets/images/icon-144x144.png">' . "\n";
        echo '<meta name="msapplication-TileColor" content="#e7a690">' . "\n";

        // Preload critical resources
        echo '<link rel="preload" href="' . MYAVANA_URL . 'assets/js/myavana-unified-core.js" as="script">' . "\n";
        echo '<link rel="preload" href="' . MYAVANA_URL . 'assets/css/myavana-styles.css" as="style">' . "\n";
        echo '<link rel="preload" href="https://fonts.googleapis.com/css2?family=Archivo:wght@400;600&family=Archivo+Black:wght@400&display=swap" as="style">' . "\n";
    }

    public function enqueue_scripts() {
        // Debug: Log that enqueue_scripts is being called
        if (defined('WP_DEBUG') && WP_DEBUG) {
            error_log('Myavana: enqueue_scripts() called. User logged in: ' . (is_user_logged_in() ? 'YES' : 'NO'));
        }

        // Ensure jQuery is available for inline scripts printed by shortcodes/templates
        wp_enqueue_script('jquery');

         // Enqueue Google Fonts and Archivo Expanded
        wp_enqueue_style('myavana-fonts', 'https://fonts.googleapis.com/css2?family=Archivo:wght@400;600&display=swap', [], null);
        wp_enqueue_style('myavana-expanded-font', 'https://db.onlinewebfonts.com/c/79e533eca247728ccfc8113ddc2c56ca?family=Archivo+Expanded+Medium', [], null);
        wp_enqueue_style(
            'my-plugin-fonts',
            plugin_dir_url(__FILE__) . 'assets/css/fonts.css',
            [],
            '1.0'
        );

       
        // Enqueue TourGuideJS
        wp_enqueue_style('tourguide-stylesheet', 'https://unpkg.com/@sjmc11/tourguidejs/dist/css/tour.min.css', [], '1.0.5');
        wp_enqueue_script('tourguide-javascript', 'https://unpkg.com/@sjmc11/tourguidejs/dist/tour.js', [], '1.0.5', true);
        
        // Add Splide.js for sliders
        wp_enqueue_script('splide-js', 'https://cdn.jsdelivr.net/npm/@splidejs/splide@4.1.4/dist/js/splide.min.js', [], '4.1.4', true);
        wp_enqueue_style('splide-css', 'https://cdn.jsdelivr.net/npm/@splidejs/splide@4.1.4/dist/css/splide.min.css', [], '4.1.4');

        // Load custom stylesheets
        wp_enqueue_style('myavana-styles', MYAVANA_URL . 'assets/css/myavana-styles.css');

        wp_enqueue_style('myavana-analytics-css', MYAVANA_URL . 'assets/css/analytics.css', [], '1.0.0');
        wp_enqueue_style('myavana-sidebar-analytics2', MYAVANA_URL . 'assets/css/partials/sidebar-analytics.css', [], '1.0.0');
        wp_enqueue_style('myavana-sidebar-profile', MYAVANA_URL . 'assets/css/partials/sidebar-profile.css', [], '1.0.0');


        // GAMIFICATION SYSTEM (Phase 1: Daily Check-ins, Streaks, Badges, Points)
        wp_enqueue_style('myavana-gamification', MYAVANA_URL . 'assets/css/gamification.css', [], '1.0.0');
        wp_enqueue_script('myavana-gamification', MYAVANA_URL . 'assets/js/gamification.js', ['jquery'], '1.0.0', true);
       
        // Enqueue unified core framework
        wp_enqueue_script('myavana-unified-core', MYAVANA_URL . 'assets/js/myavana-unified-core.js', ['jquery'], '1.0.0', true);
        wp_enqueue_script('myavana-scripts', MYAVANA_URL . 'assets/js/myavana-scripts.js', ['jquery', 'myavana-unified-core'], '2.0.0', true);
        
        // Localize scripts for both unified core and regular scripts

        // External CDN assets - properly enqueued
        wp_enqueue_style('tourguidejs-css', 'https://unpkg.com/@sjmc11/tourguidejs/dist/css/tour.min.css', [], '2.0.0');
        wp_enqueue_style('select2-css', 'https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css', [], '4.1.0');
        wp_enqueue_script('select2-js', 'https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js', ['jquery'], '4.1.0', true);

         wp_enqueue_style('myavana-new-timeline-hair-journey', MYAVANA_URL . 'assets/css/new-timeline.css', [], '1.0.0');

        wp_enqueue_script('myavana-compare-analysis', MYAVANA_URL . 'assets/js/compare-analysis.js', ['jquery'], '1.0.0', true);
        // Profile scripts
        wp_enqueue_script('myavana-profile-js', MYAVANA_URL . 'assets/js/profile-shortcode.js', ['jquery'], '1.0.0', true);
        wp_enqueue_script('myavana-profile-inline-js', MYAVANA_URL . 'assets/js/profile-inline-functionality.js', ['jquery', 'myavana-profile-js', 'splide-js'], '1.0.1', true);
         // Chart.js for analytics
        wp_enqueue_script('chart-js', 'https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.js', [], '4.4.0', true);
        wp_enqueue_script('myavana-analytics-js', MYAVANA_URL . 'assets/js/analytics.js', ['jquery', 'chart-js'], '1.0.0', true);
        wp_enqueue_script('myavana-analytics-export', MYAVANA_URL . 'assets/js/analytics-export.js', ['jquery'], '1.0.0', true);
        wp_enqueue_script('myavana-sidebar-analytics', MYAVANA_URL . 'assets/js/sidebar-analytics.js', ['jquery', 'chart-js'], '1.0.0', true);
       
         // PREMIUM 3-STEP ENTRY FORM (Luxury UI with interactive validation)
        wp_enqueue_style('myavana-premium-entry-form', MYAVANA_URL . 'assets/css/premium-entry-form.css', [], '1.0.0');
        wp_enqueue_script('myavana-premium-entry-form', MYAVANA_URL . 'assets/js/premium-entry-form.js', ['jquery'], '1.0.0', true);

        // PREMIUM GOAL FORM (Luxury UI for goals)
        wp_enqueue_script('myavana-premium-goal-form', MYAVANA_URL . 'assets/js/premium-goal-form.js', ['jquery'], '1.0.0', true);

        // PREMIUM ROUTINE FORM (Luxury UI for routines)
        wp_enqueue_script('myavana-premium-routine-form', MYAVANA_URL . 'assets/js/premium-routine-form.js', ['jquery'], '1.0.0', true);

        // COMMUNITY SOCIAL FEED
        wp_enqueue_style('myavana-social-feed-css', MYAVANA_URL . 'assets/css/social-feed.css', [], '1.0.0');
        wp_enqueue_script('myavana-social-feed-js', MYAVANA_URL . 'assets/js/social-feed.js', ['jquery'], '1.0.0', true);
        wp_enqueue_script('myavana-share-to-community-js', MYAVANA_URL . 'assets/js/share-to-community.js', ['jquery'], '1.0.0', true);

        // FilePond and plugins
        wp_enqueue_style('filepond', 'https://unpkg.com/filepond@4.30.4/dist/filepond.min.css', [], '4.30.4');
        wp_enqueue_style('filepond-image-preview', 'https://unpkg.com/filepond-plugin-image-preview@4.6.11/dist/filepond-plugin-image-preview.min.css', [], '4.6.11');
        wp_enqueue_script('filepond', 'https://unpkg.com/filepond@4.30.4/dist/filepond.min.js', [], '4.30.4', true);
        wp_enqueue_script('filepond-plugin-file-validate-type', 'https://unpkg.com/filepond-plugin-file-validate-type/dist/filepond-plugin-file-validate-type.js', ['filepond'], '1.2.8', true);
        wp_enqueue_script('filepond-image-preview', 'https://unpkg.com/filepond-plugin-image-preview@4.6.11/dist/filepond-plugin-image-preview.min.js', ['filepond'], '4.6.11', true);
        wp_enqueue_script('filepond-validate-size', 'https://unpkg.com/filepond-plugin-image-validate-size@1.2.6/dist/filepond-plugin-image-validate-size.min.js', ['filepond'], '1.2.6', true);
        $user_id = get_current_user_id();
        $ajax_data = [
            'ajaxurl' => admin_url('admin-ajax.php'),
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('myavana_profile_nonce')
        ];

        wp_localize_script('myavana-profile-js', 'myavanaProfileAjax', array_merge($ajax_data, [
            'tryonNonce' => wp_create_nonce('myavana_tryon_nonce'),
            'userId' => $user_id
        ]));

        wp_localize_script('myavana-scripts', 'myavana', [
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('myavana_nonce')
        ]);
        // Only localize API keys if properly configured
        $openai_key = defined('MYAVANA_OPENAI_API_KEY') ? MYAVANA_OPENAI_API_KEY : '';
        $xai_key = defined('MYAVANA_XAI_API_KEY') ? MYAVANA_XAI_API_KEY : '';

        // GAMIFICATION SETTINGS
        wp_localize_script('myavana-gamification', 'myavanaGamificationSettings', [
            'ajaxUrl' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('myavana_gamification'),
            'userId' => $user_id
        ]);
        
        

        // Hair Journey Page specific assets
        // $this->enqueue_hair_journey_assets();
    }

    /**
     * Enqueue assets specifically for the Hair Journey page shortcode
     * Moved from shortcode to ensure proper loading order
     */
  

    public function show_preloader() {
		?>

            <div class="myavana-loader-container" id="myavanaLoader">
                <div class="myavana-loader">
                    <div class="box">
                        <div class="logo">
                            <img src="<?php echo esc_url(home_url()); ?>/wp-content/plugins/myavana-hair-journey/assets/images/signature-blueberry.png" alt="logo" />
                        </div>
                    </div>
                    <div class="box"></div>
                    <div class="box"></div>
                    <div class="box"></div>
                    <div class="box"></div>
                </div>
                <div class="loader-tips">
                    <div class="loader-tip"></div>
                </div>
            </div>
            <script>
                jQuery(document).ready(function($) {
                    const tips = [
                        'Moisturize daily to keep hair hydrated.',
                        'Use a wide-tooth comb to detangle wet hair.',
                        'Trim ends every 6-8 weeks to prevent split ends.',
                        'Avoid heat styling on damp hair.',
                        'Massage your scalp to boost circulation.',
                        'Use a silk pillowcase to reduce frizz.',
                        'Apply a leave-in conditioner for extra moisture.',
                        'Protect hair from sun exposure with a hat.',
                        'Deep condition weekly for stronger strands.',
                        'Avoid tight hairstyles to prevent breakage.',
                        'Use sulfate-free shampoos to preserve natural oils.',
                        'Incorporate protein treatments for hair strength.',
                        'Stay hydrated to promote healthy hair growth.',
                        'Use a clarifying shampoo monthly to remove buildup.',
                        'Apply oil to ends to seal in moisture.',
                        'Avoid brushing curly hair when dry.',
                        'Use a microfiber towel to reduce drying time.',
                        'Limit chemical treatments to prevent damage.',
                        'Eat a balanced diet rich in vitamins for hair health.',
                        'Test products on a small section before full use.'
                    ];

                    function setRandomTip() {
                        const tipElement = $('.loader-tip');
                        const currentTip = tipElement.text();
                        let newTip;
                        do {
                            newTip = tips[Math.floor(Math.random() * tips.length)];
                        } while (newTip === currentTip && tips.length > 1);
                        tipElement.text(newTip).css('animation', 'none').show();
                        setTimeout(() => {
                            tipElement.css('animation', 'slideUp 5s ease-in-out infinite');
                        }, 10);
                    }
                    $('body').prepend($(".mask"));
                    setRandomTip();
                    setInterval(setRandomTip, 5000);

                    // Hide loader with multiple fallback methods
                    let loaderHidden = false;

                    function hideLoader() {
                        if (loaderHidden) return;
                        loaderHidden = true;
                        console.log('[Loader] Hiding loader');
                        $("#myavanaLoader").fadeOut(300, function() {
                            $(this).remove();
                        });
                        $(".mask").fadeOut(500, function() {
                            $(this).remove();
                        });
                    }

                    // Method 1: Window load event
                    $(window).on('load', function() {
                        setTimeout(hideLoader, 500);
                    });

                    // Method 2: Document ready with timeout fallback
                    $(document).ready(function() {
                        setTimeout(hideLoader, 3000); // Hide after 3s max
                    });

                    // Method 3: Manual trigger for other scripts
                    window.hideMyavanaLoader = hideLoader;

                    // Emergency loader killer (for console debugging)
                    window.killLoader = function() {
                        console.warn('[Loader] EMERGENCY KILL ACTIVATED');
                        $('#myavanaLoader, .mask, .myavana-loader-container').remove();
                        loaderHidden = true;
                    };
                });
            </script>
        <?php
	}

    public function debug_notices() {
        if (current_user_can('manage_options')) {
            global $wp_query;
            if (isset($wp_query->post->post_content) && strpos($wp_query->post->post_content, '[myavana_') !== false) {
                echo '<div class="notice notice-error"><p>Myavana Hair Journey: Shortcode detected but not rendering. Ensure plugin is active and shortcodes are registered.</p></div>';
            }
        }
    }

    public function create_default_profile($user_id) {
        global $wpdb;
        $exists = $wpdb->get_var($wpdb->prepare("SELECT COUNT(*) FROM {$wpdb->prefix}myavana_profiles WHERE user_id = %d", $user_id));
        if (!$exists) {
            $result = $wpdb->insert(
                $wpdb->prefix . 'myavana_profiles',
                [
                    'user_id' => $user_id,
                    'hair_journey_stage' => 'Not set',
                    'hair_health_rating' => 5,
                    'life_journey_stage' => 'Not set',
                    'birthday' => '',
                    'location' => '',
                    'hair_type' => '',
                    'hair_goals' => ''
                ]
            );
            if ($result === false) {
                error_log('Myavana Hair Journey: Failed to create default profile for user ' . $user_id);
            }
        }
    }

}

new Myavana_Hair_Journey();


?>