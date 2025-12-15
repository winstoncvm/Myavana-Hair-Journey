<?php
/**
 * Renders the Myavana Hair Journey page via shortcode.
 * This file now includes smaller partials under templates/pages/partials/ for maintainability.
 */
function myavana_hair_journey_page_shortcode($atts = [], $content = null){
    // Check login
    $is_logged_in = is_user_logged_in();
    $current_user = wp_get_current_user();

    if (!$is_logged_in) {
        return '<div class="hair-journey-container"><div class="calendar-empty-hjn"><h2>Please sign in to view your hair journey</h2></div></div>';
    }

    // Parse attributes
    $atts = shortcode_atts([
        'show_progress' => 'true',
        'show_stats' => 'true',
        'autoplay' => 'false',
        'entries_per_page' => '10'
    ], (array) $atts, 'myavana_hair_journey_timeline');

    // Fetch ALL data ONCE using centralized data manager
    $shared_data = Myavana_Data_Manager::get_journey_data($current_user->ID);

    // Extract commonly used variables for backward compatibility
    $user_id = $current_user->ID;
    $user_data = $shared_data['user_data'];
    $user_profile = $shared_data['profile'];
    $typeform_data = $shared_data['typeform_data'];
    $hair_goals = $shared_data['hair_goals'];
    $about_me = $shared_data['about_me'];
    $analysis_history = $shared_data['analysis_history'];
    $current_routine = $shared_data['current_routine'];
    $user_stats = $shared_data['stats'];

    // Analysis limit info
    $analysis_limit_info = $shared_data['analysis_limit_info'];
    $analysis_limit = $analysis_limit_info['limit'];
    $analysis_count = $analysis_limit_info['count'];
    $can_analyze = $analysis_limit_info['can_analyze'];

    // Include partials (HTML markup)
    // Note: JavaScript settings and nonces are localized in main plugin file (myavana-hair-journey.php)
    $partials_dir = __DIR__ . '/partials';

    ob_start();
    ?>
    <div class="hair-journey-container" data-theme="light">
    <?php
    // Note: All assets (TourGuideJS, FilePond, Select2) are now properly enqueued
    // in the main plugin file via enqueue_hair_journey_assets() method
    if ( file_exists( $partials_dir . '/header-and-sidebar.php' ) ) {
        include $partials_dir . '/header-and-sidebar.php';
    }
    ?>
    <h1>Testing</h1>
    <?php
    // if ( file_exists( $partials_dir . '/timeline-area.php' ) ) {
    //     include $partials_dir . '/timeline-area.php';
    // }
    // // Include the detailed view offcanvas (entry/goal/routine) used by the new-timeline view handlers
    // if ( file_exists( $partials_dir . '/view-offcanvas.php' ) ) {
    //     include $partials_dir . '/view-offcanvas.php';
    // }
    // // Include the create/edit offcanvas for adding/editing entries, goals, and routines
    // if ( file_exists( $partials_dir . '/create-offcanvas.php' ) ) {
    //     include $partials_dir . '/create-offcanvas.php';
    // }
    ?>
    </div>
    <?php

    return ob_get_clean();
}
