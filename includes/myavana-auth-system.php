<?php
/**
 * Myavana Authentication & Onboarding System
 *
 * Comprehensive authentication, user registration, and onboarding experience
 * Replaces duplicate auth code from main plugin file
 */

if (!defined('ABSPATH')) {
    exit;
}

class Myavana_Auth_System {

    private $options;
    private $onboarding_steps = [
        'welcome' => 'Welcome & Hair Profile',
        'preferences' => 'Your Hair Preferences',
        'complete' => 'You\'re All Set!'
    ];

    public function __construct() {
        $this->init_hooks();
        $this->load_options();
    }

    private function init_hooks() {
        // Admin hooks
        add_action('admin_menu', [$this, 'add_admin_menu']);
        add_action('admin_init', [$this, 'admin_init']);

        // Frontend hooks
        add_action('wp_enqueue_scripts', [$this, 'enqueue_scripts']);
        add_action('wp_footer', [$this, 'render_auth_modal']);
        add_action('wp_head', [$this, 'add_onboarding_meta']);

        // AJAX handlers
        add_action('wp_ajax_nopriv_myavana_auth_submit', [$this, 'handle_auth_submit']);
        add_action('wp_ajax_myavana_auth_submit', [$this, 'handle_auth_submit']);
        add_action('wp_ajax_myavana_onboarding_step', [$this, 'handle_onboarding_step']);
        add_action('wp_ajax_myavana_skip_onboarding', [$this, 'handle_skip_onboarding']);
        add_action('wp_ajax_myavana_get_onboarding_progress', [$this, 'get_onboarding_progress']);
        add_action('wp_ajax_myavana_reset_onboarding', [$this, 'handle_reset_onboarding']);
        add_action('wp_ajax_myavana_trigger_onboarding', [$this, 'handle_trigger_onboarding']);

        // User registration hooks
        add_action('user_register', [$this, 'on_user_register']);
        add_action('wp_login', [$this, 'on_user_login'], 10, 2);

        // Disable WordPress default user activation
        add_filter('wp_new_user_notification_email_admin', [$this, 'disable_admin_notification'], 10, 3);
        add_filter('wp_new_user_notification_email', [$this, 'customize_user_notification'], 10, 3);

        // Onboarding detection
        add_action('template_redirect', [$this, 'detect_onboarding_needed']);
    }

    // private function load_options() {
    //     $this->options = get_option('myavana_auth_options', [
    //         'show_on_homepage' => true,
    //         'show_site_wide' => true, // Changed to true for testing
    //         'delay_seconds' => 2,
    //         'show_once_per_session' => false, // Changed to false for testing
    //         'auto_user_approval' => true,
    //         'enable_onboarding' => true,
    //         'onboarding_completion_reward' => 50 // points
    //     ]);

    //     // Debug logging
    //     if (defined('WP_DEBUG') && WP_DEBUG) {
    //         error_log('MYAVANA Auth Options: ' . print_r($this->options, true));
    //     }
    // }
    private function load_options() {
        $this->options = get_option('myavana_auth_options', [
            'show_on_homepage' => true,
            'show_site_wide' => true,
            'delay_seconds' => 2,
            'show_once_per_session' => false,
            'auto_user_approval' => true,
            'enable_onboarding' => false, // Change this to false
            'onboarding_completion_reward' => 50
        ]);
    
        // Debug logging
        if (defined('WP_DEBUG') && WP_DEBUG) {
            error_log('MYAVANA Auth Options: ' . print_r($this->options, true));
        }
    }

    // =========================
    // ADMIN INTERFACE
    // =========================

    public function add_admin_menu() {
        add_submenu_page(
            'options-general.php',
            'MYAVANA Authentication & Onboarding',
            'MYAVANA Auth',
            'manage_options',
            'myavana-auth-system',
            [$this, 'admin_page']
        );
    }

    public function admin_init() {
        register_setting('myavana_auth_group', 'myavana_auth_options');

        // Modal Settings Section
        add_settings_section(
            'myavana_auth_modal_section',
            'Authentication Modal Settings',
            [$this, 'modal_section_callback'],
            'myavana-auth-system'
        );

        // Onboarding Settings Section
        add_settings_section(
            'myavana_auth_onboarding_section',
            'User Onboarding Settings',
            [$this, 'onboarding_section_callback'],
            'myavana-auth-system'
        );

        // User Management Section
        add_settings_section(
            'myavana_auth_user_section',
            'User Management Settings',
            [$this, 'user_section_callback'],
            'myavana-auth-system'
        );

        // Add fields
        $this->add_modal_settings_fields();
        $this->add_onboarding_settings_fields();
        $this->add_user_settings_fields();
    }

    private function add_modal_settings_fields() {
        add_settings_field('show_on_homepage', 'Show on Homepage',
            [$this, 'checkbox_callback'], 'myavana-auth-system', 'myavana_auth_modal_section',
            ['name' => 'show_on_homepage', 'label' => 'Show modal on homepage for guests']);

        add_settings_field('show_site_wide', 'Show Site Wide',
            [$this, 'checkbox_callback'], 'myavana-auth-system', 'myavana_auth_modal_section',
            ['name' => 'show_site_wide', 'label' => 'Show modal on all pages for guests']);

        add_settings_field('delay_seconds', 'Delay (seconds)',
            [$this, 'number_callback'], 'myavana-auth-system', 'myavana_auth_modal_section',
            ['name' => 'delay_seconds', 'label' => 'Delay before showing modal', 'min' => 0, 'max' => 60]);

        add_settings_field('show_once_per_session', 'Show Once Per Session',
            [$this, 'checkbox_callback'], 'myavana-auth-system', 'myavana_auth_modal_section',
            ['name' => 'show_once_per_session', 'label' => 'Only show modal once per session']);
    }

    private function add_onboarding_settings_fields() {
        add_settings_field('enable_onboarding', 'Enable Onboarding',
            [$this, 'checkbox_callback'], 'myavana-auth-system', 'myavana_auth_onboarding_section',
            ['name' => 'enable_onboarding', 'label' => 'Enable guided onboarding for new users']);

        add_settings_field('onboarding_completion_reward', 'Completion Reward Points',
            [$this, 'number_callback'], 'myavana-auth-system', 'myavana_auth_onboarding_section',
            ['name' => 'onboarding_completion_reward', 'label' => 'Points awarded for completing onboarding', 'min' => 0, 'max' => 1000]);
    }

    private function add_user_settings_fields() {
        add_settings_field('auto_user_approval', 'Auto-approve New Users',
            [$this, 'checkbox_callback'], 'myavana-auth-system', 'myavana_auth_user_section',
            ['name' => 'auto_user_approval', 'label' => 'Automatically approve new user registrations']);
    }

    public function modal_section_callback() {
        echo '<p>Configure when and how the authentication modal appears to visitors.</p>';
    }

    public function onboarding_section_callback() {
        echo '<p>Set up the welcome experience for new users joining MYAVANA.</p>';
    }

    public function user_section_callback() {
        echo '<p>Control user registration and approval workflow.</p>';
    }

    public function checkbox_callback($args) {
        $value = isset($this->options[$args['name']]) ? $this->options[$args['name']] : false;
        echo '<input type="checkbox" id="' . $args['name'] . '" name="myavana_auth_options[' . $args['name'] . ']" value="1" ' . checked(1, $value, false) . ' />';
        echo '<label for="' . $args['name'] . '">' . $args['label'] . '</label>';
    }

    public function number_callback($args) {
        $value = isset($this->options[$args['name']]) ? $this->options[$args['name']] : ($args['name'] === 'delay_seconds' ? 2 : 50);
        $min = isset($args['min']) ? $args['min'] : 0;
        $max = isset($args['max']) ? $args['max'] : 100;
        echo '<input type="number" id="' . $args['name'] . '" name="myavana_auth_options[' . $args['name'] . ']" value="' . $value . '" min="' . $min . '" max="' . $max . '" />';
        echo '<label for="' . $args['name'] . '">' . $args['label'] . '</label>';
    }

    public function admin_page() {
        ?>
        <div class="wrap">
            <h1>🚀 MYAVANA Authentication & Onboarding System</h1>

            <div style="background: white; padding: 20px; margin: 20px 0; border-left: 4px solid #e7a690;">
                <h3>🎯 System Status</h3>
                <p><strong>Total Registered Users:</strong> <?php echo count_users()['total_users']; ?></p>
                <p><strong>Users Completed Onboarding:</strong> <?php echo $this->get_onboarding_completion_stats(); ?>%</p>
                <p><strong>Recent Registrations:</strong> <?php echo $this->get_recent_registrations_count(); ?> (last 7 days)</p>
            </div>

            <form method="post" action="options.php">
                <?php
                settings_fields('myavana_auth_group');
                do_settings_sections('myavana-auth-system');
                submit_button('💾 Save Settings');
                ?>
            </form>

            <div style="background: #f5f5f7; padding: 20px; margin: 20px 0; border-radius: 8px;">
                <h3>🔧 Quick Actions</h3>
                <button type="button" class="button button-secondary" onclick="myavanaTestModal()">🧪 Test Auth Modal</button>
                <button type="button" class="button button-secondary" onclick="myavanaResetOnboarding()">🔄 Reset My Onboarding</button>
                <button type="button" class="button button-primary" onclick="myavanaExportUsers()">📊 Export User Data</button>
            </div>
        </div>

        <script>
        function myavanaTestModal() {
            if (typeof window.showMyavanaModal === 'function') {
                window.showMyavanaModal('signin');
            } else {
                alert('Modal not available on admin pages. Test on frontend.');
            }
        }

        function myavanaResetOnboarding() {
            if (confirm('Reset your onboarding progress? This will restart your welcome experience.')) {
                fetch(ajaxurl, {
                    method: 'POST',
                    headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                    body: 'action=myavana_skip_onboarding&reset=true&nonce=' + '<?php echo wp_create_nonce('myavana_onboarding'); ?>'
                }).then(() => location.reload());
            }
        }

        function myavanaExportUsers() {
            window.open(ajaxurl + '?action=myavana_export_users&nonce=' + '<?php echo wp_create_nonce('myavana_export'); ?>');
        }
        </script>
        <?php
    }

    // =========================
    // AUTHENTICATION HANDLING
    // =========================

    public function handle_auth_submit() {
        if (!wp_verify_nonce($_POST['nonce'], 'myavana_auth_nonce')) {
            wp_send_json_error(['message' => '🔒 Security check failed']);
        }

        $action = sanitize_text_field($_POST['auth_action'] ?? '');

        switch ($action) {
            case 'signin':
                $this->handle_signin();
                break;
            case 'signup':
                $this->handle_signup();
                break;
            case 'forgot':
                $this->handle_forgot_password();
                break;
            default:
                wp_send_json_error(['message' => '❌ Invalid action']);
        }
    }

    private function handle_signin() {
        $login = sanitize_text_field($_POST['login'] ?? '');
        $password = wp_unslash($_POST['password'] ?? '');
        $remember = isset($_POST['remember']);

        if (empty($login) || empty($password)) {
            wp_send_json_error(['message' => '📝 Please fill in all required fields']);
        }

        $user = wp_authenticate($login, $password);

        if (is_wp_error($user)) {
            wp_send_json_error(['message' => '🚫 Invalid email/username or password']);
        }

        wp_set_current_user($user->ID);
        wp_set_auth_cookie($user->ID, $remember);

        // Track login
        $this->track_user_event($user->ID, 'login');

        wp_send_json_success(['message' => '✅ Welcome back to MYAVANA!']);
    }

    private function handle_signup() {
        $name = sanitize_text_field($_POST['name'] ?? '');
        $email = sanitize_email($_POST['email'] ?? '');
        $password = wp_unslash($_POST['password'] ?? '');
        $terms = isset($_POST['terms']);

        if (empty($name) || empty($email) || empty($password) || !$terms) {
            wp_send_json_error(['message' => '📝 Please fill in all fields and accept the terms']);
        }

        if (email_exists($email)) {
            wp_send_json_error(['message' => '📧 This email is already registered']);
        }

        // Create user
        $username = $this->generate_unique_username($email);
        $user_id = wp_create_user($username, $password, $email);

        if (is_wp_error($user_id)) {
            wp_send_json_error(['message' => '❌ ' . $user_id->get_error_message()]);
        }

        // Set user meta
        update_user_meta($user_id, 'first_name', $name);
        update_user_meta($user_id, 'myavana_signup_date', current_time('mysql'));
        update_user_meta($user_id, 'myavana_onboarding_status', 'pending');

        // Auto-approve if enabled
        if ($this->options['auto_user_approval']) {
            wp_update_user(['ID' => $user_id, 'role' => 'subscriber']);
        } else {
            wp_update_user(['ID' => $user_id, 'role' => 'pending']);
        }

        // Log them in
        wp_set_current_user($user_id);
        wp_set_auth_cookie($user_id, true);

        // Track registration
        $this->track_user_event($user_id, 'registration');

        wp_send_json_success([
            'message' => '🎉 Welcome to MYAVANA! Let\'s get your hair journey started.',
            'user_id' => $user_id,
            'trigger_onboarding' => true
        ]);
    }

    private function handle_forgot_password() {
        $email = sanitize_email($_POST['email'] ?? '');

        if (empty($email) || !is_email($email)) {
            wp_send_json_error(['message' => '📧 Please enter a valid email address']);
        }

        if (!email_exists($email)) {
            wp_send_json_error(['message' => '❌ No account found with this email address']);
        }

        $user = get_user_by('email', $email);
        $key = get_password_reset_key($user);

        if (is_wp_error($key)) {
            wp_send_json_error(['message' => '❌ ' . $key->get_error_message()]);
        }

        $sent = $this->send_password_reset_email($user, $key);

        if ($sent) {
            wp_send_json_success(['message' => '✅ Password reset link sent! Check your email inbox.']);
        } else {
            wp_send_json_error(['message' => '❌ Failed to send reset email. Please try again.']);
        }
    }

    // =========================
    // ONBOARDING SYSTEM
    // =========================

    public function detect_onboarding_needed() {
        if (!is_user_logged_in() || !$this->options['enable_onboarding']) {
            return;
        }

        $user_id = get_current_user_id();
        $onboarding_status = get_user_meta($user_id, 'myavana_onboarding_status', true);

        if ($onboarding_status === 'pending' && !$this->is_onboarding_page()) {
            $this->start_onboarding_experience();
        }
    }

    private function is_onboarding_page() {
        global $wp;
        return strpos($wp->request, 'myavana-onboarding') !== false;
    }

    private function start_onboarding_experience() {
        // Add onboarding overlay to current page
        add_action('wp_footer', [$this, 'render_onboarding_overlay']);
    }

    public function handle_onboarding_step() {
        if (!is_user_logged_in() || !wp_verify_nonce($_POST['nonce'], 'myavana_onboarding')) {
            wp_send_json_error(['message' => 'Security check failed']);
        }

        $user_id = get_current_user_id();
        $step = sanitize_text_field($_POST['step'] ?? '');
        $data = $_POST['data'] ?? [];

        $progress = $this->process_onboarding_step($user_id, $step, $data);

        wp_send_json_success([
            'message' => 'Step completed!',
            'progress' => $progress,
            'next_step' => $this->get_next_onboarding_step($progress)
        ]);
    }

    public function handle_skip_onboarding() {
        if (!is_user_logged_in() || !wp_verify_nonce($_POST['nonce'], 'myavana_onboarding')) {
            wp_send_json_error(['message' => 'Security check failed']);
        }

        $user_id = get_current_user_id();

        if (isset($_POST['reset']) && $_POST['reset'] === 'true') {
            update_user_meta($user_id, 'myavana_onboarding_status', 'pending');
            delete_user_meta($user_id, 'myavana_onboarding_progress');
        } else {
            update_user_meta($user_id, 'myavana_onboarding_status', 'skipped');
        }

        wp_send_json_success(['message' => 'Onboarding updated']);
    }

    public function get_onboarding_progress() {
        if (!is_user_logged_in() || !wp_verify_nonce($_POST['nonce'], 'myavana_onboarding')) {
            wp_send_json_error(['message' => 'Security check failed']);
        }

        $user_id = get_current_user_id();
        $progress = get_user_meta($user_id, 'myavana_onboarding_progress', true) ?: [];
        $status = get_user_meta($user_id, 'myavana_onboarding_status', true);

        wp_send_json_success([
            'progress' => $progress,
            'status' => $status,
            'steps' => $this->onboarding_steps
        ]);
    }

    public function handle_reset_onboarding() {
        if (!is_user_logged_in() || !wp_verify_nonce($_POST['nonce'], 'myavana_onboarding')) {
            wp_send_json_error(['message' => 'Security check failed']);
        }

        $user_id = get_current_user_id();

        // Reset onboarding status and progress
        update_user_meta($user_id, 'myavana_onboarding_status', 'pending');
        delete_user_meta($user_id, 'myavana_onboarding_progress');
        update_user_meta($user_id, 'myavana_show_onboarding', true);

        wp_send_json_success(['message' => 'Onboarding status reset successfully']);
    }

    public function handle_trigger_onboarding() {
        if (!is_user_logged_in() || !wp_verify_nonce($_POST['nonce'], 'myavana_onboarding')) {
            wp_send_json_error(['message' => 'Security check failed']);
        }

        $user_id = get_current_user_id();

        // Set onboarding to show immediately
        update_user_meta($user_id, 'myavana_show_onboarding', true);
        update_user_meta($user_id, 'myavana_onboarding_status', 'pending');

        wp_send_json_success(['message' => 'Onboarding triggered successfully']);
    }

    // =========================
    // USER MANAGEMENT
    // =========================

    public function on_user_register($user_id) {
        // Create default MYAVANA profile
        global $wpdb;

        $exists = $wpdb->get_var($wpdb->prepare(
            "SELECT COUNT(*) FROM {$wpdb->prefix}myavana_profiles WHERE user_id = %d",
            $user_id
        ));

        if (!$exists) {
            $wpdb->insert(
                $wpdb->prefix . 'myavana_profiles',
                [
                    'user_id' => $user_id,
                    'hair_journey_stage' => 'Getting Started',
                    'hair_health_rating' => 5,
                    'life_journey_stage' => 'Exploring',
                    'hair_type' => '',
                    'hair_goals' => 'Healthy, beautiful hair'
                ]
            );
        }

        // Set onboarding status
        update_user_meta($user_id, 'myavana_onboarding_status', 'pending');
        update_user_meta($user_id, 'myavana_registration_source', 'myavana_modal');

        // Track registration
        $this->track_user_event($user_id, 'registration');
    }

    public function on_user_login($user_login, $user) {
        $this->track_user_event($user->ID, 'login');

        // Check if onboarding is needed
        $onboarding_status = get_user_meta($user->ID, 'myavana_onboarding_status', true);
        if ($onboarding_status === 'pending' && $this->options['enable_onboarding']) {
            update_user_meta($user->ID, 'myavana_show_onboarding', true);
        }
    }

    // =========================
    // FRONTEND ASSETS & RENDERING
    // =========================

    public function enqueue_scripts() {
        // Always enqueue for logged in users (for onboarding)
        if (is_user_logged_in()) {
            $this->enqueue_onboarding_assets();
        }

        // Always enqueue auth scripts for non-logged-in users
        if (!is_user_logged_in()) {
            wp_enqueue_script('myavana-auth-system', MYAVANA_URL . 'assets/js/myavana-auth-system.js', ['jquery'], '1.0.1', true);

            wp_localize_script('myavana-auth-system', 'myavanaAuth', [
                'ajax_url' => admin_url('admin-ajax.php'),
                'nonce' => wp_create_nonce('myavana_auth_nonce'),
                'delay' => $this->options['delay_seconds'] * 1000,
                'show_once' => $this->options['show_once_per_session'],
                'onboarding_enabled' => $this->options['enable_onboarding'],
                'is_logged_in' => is_user_logged_in(),
                'debug' => defined('WP_DEBUG') && WP_DEBUG,
                'show_site_wide' => $this->options['show_site_wide'],
                'show_on_homepage' => $this->options['show_on_homepage']
            ]);
        }
    }

    private function enqueue_onboarding_assets() {
        $user_id = get_current_user_id();
        $show_onboarding = get_user_meta($user_id, 'myavana_show_onboarding', true);

        if (!$show_onboarding) {
            return;
        }

        wp_enqueue_script('myavana-onboarding', MYAVANA_URL . 'assets/js/myavana-onboarding.js', ['jquery'], '1.0.0', true);

        wp_localize_script('myavana-onboarding', 'myavanaOnboarding', [
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('myavana_onboarding'),
            'steps' => $this->onboarding_steps,
            'user_id' => $user_id
        ]);
    }

    public function add_onboarding_meta() {
        if (!is_user_logged_in()) {
            return;
        }

        $user_id = get_current_user_id();
        $show_onboarding = get_user_meta($user_id, 'myavana_show_onboarding', true);

        if ($show_onboarding) {
            echo '<meta name="myavana-onboarding" content="true">' . "\n";
        }
    }

    // =========================
    // HELPER METHODS
    // =========================

    private function should_show_auth_modal() {
        if ($this->options['show_site_wide']) {
            return true;
        }

        if ($this->options['show_on_homepage'] && is_home()) {
            return true;
        }

        return false;
    }

    private function generate_unique_username($email) {
        $base_username = sanitize_user(current(explode('@', $email)), true);
        $username = $base_username;
        $counter = 1;

        while (username_exists($username)) {
            $username = $base_username . $counter;
            $counter++;
        }

        return $username;
    }

    private function track_user_event($user_id, $event) {
        // Integration with analytics system if available
        if (function_exists('myavana_track_event')) {
            myavana_track_event($event, [
                'user_id' => $user_id,
                'timestamp' => current_time('mysql')
            ]);
        }

        // Log for debugging
        error_log("MYAVANA: User {$user_id} - {$event}");
    }

    private function send_password_reset_email($user, $key) {
        $site_name = get_bloginfo('name');
        $reset_url = network_site_url("wp-login.php?action=rp&key=$key&login=" . rawurlencode($user->user_login), 'login');

        $subject = "🔑 Reset Your MYAVANA Password";
        $message = $this->get_password_reset_email_template($user, $reset_url, $site_name);

        $headers = [
            'Content-Type: text/html; charset=UTF-8',
            'From: ' . $site_name . ' <noreply@' . wp_parse_url(home_url(), PHP_URL_HOST) . '>'
        ];

        return wp_mail($user->user_email, $subject, $message, $headers);
    }

    private function get_password_reset_email_template($user, $reset_url, $site_name) {
        ob_start();
        ?>
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset="utf-8">
            <title>Reset Your Password - <?php echo esc_html($site_name); ?></title>
            <style>
                body { font-family: 'Archivo', Arial, sans-serif; background: #f5f5f7; margin: 0; padding: 20px; }
                .container { max-width: 600px; margin: 0 auto; background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,0.1); }
                .header { background: linear-gradient(135deg, #e7a690 0%, #fce5d7 100%); padding: 40px 20px; text-align: center; color: white; }
                .logo { font-size: 28px; font-weight: 900; text-transform: uppercase; margin-bottom: 10px; }
                .content { padding: 40px 30px; }
                .button { display: inline-block; background: #e7a690; color: white !important; padding: 16px 32px; text-decoration: none; border-radius: 8px; font-weight: 600; text-transform: uppercase; margin: 20px 0; }
                .footer { background: #f5f5f7; padding: 20px; text-align: center; color: #666; font-size: 14px; }
            </style>
        </head>
        <body>
            <div class="container">
                <div class="header">
                    <div class="logo">MYAVANA</div>
                    <p style="margin: 0; font-size: 18px;">Password Reset Request</p>
                </div>
                <div class="content">
                    <p>Hi <strong><?php echo esc_html($user->display_name ?: $user->user_login); ?></strong>,</p>
                    <p>Someone requested a password reset for your MYAVANA account. If this was you, click the button below to reset your password:</p>
                    <p style="text-align: center;">
                        <a href="<?php echo esc_url($reset_url); ?>" class="button">Reset My Password</a>
                    </p>
                    <p><strong>🔒 Security Notes:</strong></p>
                    <ul>
                        <li>This link expires in 24 hours</li>
                        <li>If you didn't request this, ignore this email</li>
                        <li>Your password remains secure until you use this link</li>
                    </ul>
                </div>
                <div class="footer">
                    <p>This email was sent from MYAVANA Hair Journey</p>
                </div>
            </div>
        </body>
        </html>
        <?php
        return ob_get_clean();
    }

    private function get_onboarding_completion_stats() {
        global $wpdb;

        $total = $wpdb->get_var("SELECT COUNT(*) FROM {$wpdb->users}");
        $completed = $wpdb->get_var("SELECT COUNT(*) FROM {$wpdb->usermeta} WHERE meta_key = 'myavana_onboarding_status' AND meta_value = 'completed'");

        return $total > 0 ? round(($completed / $total) * 100) : 0;
    }

    private function get_recent_registrations_count() {
        global $wpdb;

        $seven_days_ago = date('Y-m-d H:i:s', strtotime('-7 days'));
        return $wpdb->get_var($wpdb->prepare(
            "SELECT COUNT(*) FROM {$wpdb->users} WHERE user_registered >= %s",
            $seven_days_ago
        ));
    }

    // Disable WordPress default user notifications
    public function disable_admin_notification($email, $user, $blogname) {
        return null; // Disable admin notification
    }

    public function customize_user_notification($email, $user, $blogname) {
        // Send custom welcome email instead
        $this->send_welcome_email($user);
        return $email;
    }

    private function send_welcome_email($user) {
        $subject = "🌟 Welcome to MYAVANA - Your Hair Journey Starts Now!";
        $message = $this->get_welcome_email_template($user);

        $headers = [
            'Content-Type: text/html; charset=UTF-8',
            'From: MYAVANA <noreply@' . wp_parse_url(home_url(), PHP_URL_HOST) . '>'
        ];

        wp_mail($user->user_email, $subject, $message, $headers);
    }

    private function get_welcome_email_template($user) {
        $dashboard_url = home_url('/dashboard'); // Adjust based on your setup

        ob_start();
        ?>
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset="utf-8">
            <title>Welcome to MYAVANA</title>
            <style>
                body { font-family: 'Archivo', Arial, sans-serif; background: #f5f5f7; margin: 0; padding: 20px; }
                .container { max-width: 600px; margin: 0 auto; background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,0.1); }
                .header { background: linear-gradient(135deg, #e7a690 0%, #fce5d7 100%); padding: 40px 20px; text-align: center; color: white; }
                .logo { font-size: 32px; font-weight: 900; text-transform: uppercase; margin-bottom: 10px; }
                .content { padding: 40px 30px; }
                .button { display: inline-block; background: #e7a690; color: white !important; padding: 16px 32px; text-decoration: none; border-radius: 8px; font-weight: 600; text-transform: uppercase; margin: 20px 0; }
                .features { background: #f8f9fa; padding: 20px; border-radius: 8px; margin: 20px 0; }
                .feature { display: flex; align-items: center; margin: 10px 0; }
                .feature-icon { margin-right: 12px; font-size: 18px; }
            </style>
        </head>
        <body>
            <div class="container">
                <div class="header">
                    <div class="logo">MYAVANA</div>
                    <h2 style="margin: 0; font-size: 24px;">Welcome to Your Hair Journey!</h2>
                </div>
                <div class="content">
                    <p>Hi <strong><?php echo esc_html($user->display_name ?: $user->user_login); ?></strong>,</p>
                    <p>🎉 Welcome to MYAVANA! We're thrilled you've joined our community of hair care enthusiasts.</p>

                    <div class="features">
                        <h3 style="margin-top: 0; color: #e7a690;">What You Can Do:</h3>
                        <div class="feature">
                            <span class="feature-icon">🤖</span>
                            <span>Get AI-powered hair analysis and personalized recommendations</span>
                        </div>
                        <div class="feature">
                            <span class="feature-icon">📸</span>
                            <span>Track your progress with photos and timeline entries</span>
                        </div>
                        <div class="feature">
                            <span class="feature-icon">👥</span>
                            <span>Connect with a supportive community</span>
                        </div>
                        <div class="feature">
                            <span class="feature-icon">🎯</span>
                            <span>Set and achieve your hair goals</span>
                        </div>
                    </div>

                    <p style="text-align: center;">
                        <a href="<?php echo esc_url($dashboard_url); ?>" class="button">Start Your Journey</a>
                    </p>

                    <p><small>💡 <strong>Pro Tip:</strong> Complete your profile setup to get the most personalized experience!</small></p>
                </div>
            </div>
        </body>
        </html>
        <?php
        return ob_get_clean();
    }

    // Render methods will be added in separate files for better organization
    public function render_auth_modal() {
        // Debug logging
        if (defined('WP_DEBUG') && WP_DEBUG) {
            error_log('MYAVANA: render_auth_modal called. User logged in: ' . (is_user_logged_in() ? 'yes' : 'no'));
        }

        // Always render for non-logged-in users
        if (is_user_logged_in()) {
            return;
        }

        // Check if template exists
        $template_path = MYAVANA_DIR . 'templates/auth/auth-modal.php';
        if (!file_exists($template_path)) {
            if (defined('WP_DEBUG') && WP_DEBUG) {
                error_log('MYAVANA: Auth modal template not found at: ' . $template_path);
            }
            return;
        }

        // Include the auth modal template
        include $template_path;
    }

    public function render_onboarding_overlay() {
        if (!is_user_logged_in()) {
            return;
        }

        $user_id = get_current_user_id();
        if (!get_user_meta($user_id, 'myavana_show_onboarding', true)) {
            return;
        }

        // Include the onboarding template
        include MYAVANA_DIR . 'templates/onboarding/onboarding-overlay.php';

        // Remove flag so it only shows once
        delete_user_meta($user_id, 'myavana_show_onboarding');
    }

    private function process_onboarding_step($user_id, $step, $data) {
        $progress = get_user_meta($user_id, 'myavana_onboarding_progress', true) ?: [];

        // Process step-specific data (Simplified 3-step flow)
        switch ($step) {
            case 'welcome':
                // Step 1: Welcome + Hair Type + Primary Goal
                if (isset($data['hair_type'])) {
                    update_user_meta($user_id, 'myavana_hair_type', sanitize_text_field($data['hair_type']));
                }
                if (isset($data['primary_goal'])) {
                    update_user_meta($user_id, 'myavana_primary_goal', sanitize_text_field($data['primary_goal']));
                }
                $progress['welcome'] = true;
                break;

            case 'preferences':
                // Step 2: Additional profile preferences
                if (isset($data['hair_length'])) {
                    update_user_meta($user_id, 'myavana_hair_length', sanitize_text_field($data['hair_length']));
                }
                if (isset($data['hair_concern'])) {
                    update_user_meta($user_id, 'myavana_hair_concern', sanitize_text_field($data['hair_concern']));
                }
                if (isset($data['name'])) {
                    update_user_meta($user_id, 'first_name', sanitize_text_field($data['name']));
                }
                $progress['preferences'] = true;
                break;

            case 'complete':
                // Step 3: Completion - Award points and mark as complete
                update_user_meta($user_id, 'myavana_onboarding_status', 'completed');
                update_user_meta($user_id, 'myavana_onboarding_completed_date', current_time('mysql'));
                $progress['complete'] = true;

                // Award completion points
                $this->award_onboarding_points($user_id);
                break;
        }

        update_user_meta($user_id, 'myavana_onboarding_progress', $progress);
        return $progress;
    }

    private function get_next_onboarding_step($progress) {
        $steps = array_keys($this->onboarding_steps);

        foreach ($steps as $step) {
            if (!isset($progress[$step]) || !$progress[$step]) {
                return $step;
            }
        }

        return 'complete';
    }

    private function award_onboarding_points($user_id) {
        $points = $this->options['onboarding_completion_reward'];

        // Integration with gamification system if available
        if (function_exists('myavana_award_points')) {
            myavana_award_points($user_id, $points, 'onboarding_completion');
        } else {
            // Store points in user meta as fallback
            $current_points = get_user_meta($user_id, 'myavana_points', true) ?: 0;
            update_user_meta($user_id, 'myavana_points', $current_points + $points);
        }
    }
}



// Initialize the auth system
if (!function_exists('myavana_init_auth_system')) {
    function myavana_init_auth_system() {
        return new Myavana_Auth_System();
    }
}

// Auto-initialize when file is loaded
add_action('plugins_loaded', 'myavana_init_auth_system');