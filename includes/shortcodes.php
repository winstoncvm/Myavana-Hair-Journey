<?php
class Myavana_Shortcodes {
   

    public function register_shortcodes() {
        add_shortcode('myavana_luxury_home', [$this, 'luxury_home_shortcode']);
        add_shortcode('myavana_hair-journey-page', [$this, 'hair_journey_shortcode']);
        add_shortcode('myavana_community_feed', [$this, 'community_feed_shortcode']);
        add_shortcode('myavana_user_profile', [$this, 'user_profile_shortcode']);
    }


    public function luxury_home_shortcode() {
        return myavana_luxury_home_shortcode();
    }
    public function hair_journey_shortcode(){
        return myavana_hair_journey_page_shortcode();
    }
    public function community_feed_shortcode($atts = []) {
        return myavana_community_feed_shortcode($atts);
    }
    public function user_profile_shortcode($atts = []) {
        return myavana_user_profile_shortcode($atts);
    }

    
}
?>