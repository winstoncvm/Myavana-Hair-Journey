# MYAVANA Hair Journey Plugin - Development Guidelines

## Project Overview

This WordPress plugin provides a comprehensive hair journey tracking and community platform for MYAVANA users. It integrates with BuddyPress/Youzify for social features and provides AI-powered insights, gamification, and community engagement tools.

---

## MYAVANA Brand Styling Guidelines

### Brand Colors (STRICTLY ENFORCED)

```css
/* MYAVANA Primary Color Palette */
:root {
  /* Foundation Colors */
  --myavana-onyx: #222323;          /* R34 G35 B35 - Primary dark */
  --myavana-stone: #f5f5f7;         /* R245 G245 B247 - Light background */
  --myavana-white: #ffffff;         /* R255 G255 B255 - Pure white */
  --myavana-sand: #eeece1;          /* R238 G236 B225 - Warm neutral */

  /* Signature Colors */
  --myavana-coral: #e7a690;         /* R231 G166 B144 - Primary accent */
  --myavana-light-coral: #fce5d7;   /* R252 G229 B215 - Soft accent */
  --myavana-blueberry: #4a4d68;     /* R74 G77 B104 - Secondary accent */
}
```

**RULE:** Only use these 7 approved colors. Never introduce custom colors without brand approval.

---

### Typography Hierarchy (REQUIRED)

```css
/* MYAVANA Typography System */
@import url('https://fonts.googleapis.com/css2?family=Archivo:wght@400;600&family=Archivo+Black:wght@400&display=swap');

/* H1 Headlines - Always uppercase */
.myavana-h1 {
  font-family: 'Archivo Black', sans-serif;
  font-size: 171px; /* Desktop - scale down for mobile */
  font-weight: 900;
  text-transform: uppercase;
  letter-spacing: 0;
  color: var(--myavana-onyx);
}

/* Preheader - Small caps context */
.myavana-preheader {
  font-family: 'Archivo Black', sans-serif;
  font-size: 13.5px;
  font-weight: 900;
  text-transform: uppercase;
  letter-spacing: 0.5px;
  color: var(--myavana-coral);
}

/* Subheader - Secondary headlines */
.myavana-subheader {
  font-family: 'Archivo', sans-serif;
  font-size: 27px;
  font-weight: 600;
  letter-spacing: -4%;
  color: var(--myavana-onyx);
}

/* Body Copy - Main text */
.myavana-body {
  font-family: 'Archivo', sans-serif;
  font-size: 13.5px;
  font-weight: 400;
  letter-spacing: -2%;
  line-height: 1.6;
  color: var(--myavana-onyx);
}
```

**Typography Rules:**
- Headlines MUST be uppercase using Archivo Black
- Body text uses Archivo Regular
- Never use Comic Sans, Times New Roman, or other non-brand fonts
- Maintain specified letter-spacing values

---

### UI Component Standards

```css
/* MYAVANA Button Styles */
.myavana-btn-primary {
  background-color: var(--myavana-coral);
  color: var(--myavana-white);
  font-family: 'Archivo', sans-serif;
  font-weight: 600;
  text-transform: uppercase;
  letter-spacing: 0.5px;
  padding: 12px 24px;
  border: none;
  border-radius: 4px;
  transition: all 0.3s ease;
  min-height: 44px; /* Mobile touch target */
}

.myavana-btn-primary:hover {
  background-color: #d4956f; /* Darker coral */
  transform: translateY(-2px);
}

.myavana-btn-secondary {
  background-color: transparent;
  color: var(--myavana-coral);
  border: 2px solid var(--myavana-coral);
  /* ... same other properties ... */
}

/* MYAVANA Card Components */
.myavana-card {
  background: var(--myavana-white);
  border: 1px solid var(--myavana-stone);
  border-radius: 8px;
  padding: 24px;
  box-shadow: 0 2px 8px rgba(34, 35, 35, 0.1);
}
```

---

### Layout Principles

1. **Clearspace**: All MYAVANA logos and brand elements require clearspace equivalent to the width/height of the "M"
2. **Contrast**: Always use high-contrast color combinations:
   - Onyx text on White/Stone backgrounds
   - White text on Onyx backgrounds
   - Coral for accents and CTAs
3. **Typography**:
   - Headlines MUST be uppercase using Archivo Black
   - Body text uses Archivo Regular
4. **Color Usage**: Primary palette only - never deviate from the 7 approved colors
5. **Responsive**: Mobile-first approach with touch-friendly 44px minimum button sizes

---

### Brand Voice in UI

- **Empowerment**: Use confident, supportive language ("You're making amazing progress!")
- **Expertise**: Professional, knowledgeable tone
- **Innovation**: Modern, tech-forward approach
- **Inclusivity**: Represent diverse hair types and backgrounds

---

## Code Architecture Guidelines

### Avoid Monolithic Partials

❌ **BAD:**
```php
// One massive file with all logic
function render_everything() {
    // 500 lines of code
    // Multiple DB queries
    // Redundant data fetching
}
```

✅ **GOOD:**
```php
// Centralized data manager
$shared_data = Myavana_Data_Manager::get_journey_data($user_id);

// Small, focused partials
include 'partials/header.php';  // Uses $shared_data
include 'partials/sidebar.php'; // Uses $shared_data
include 'partials/feed.php';    // Uses $shared_data
```

### Avoid Redundant Data Fetching

❌ **BAD:**
```php
// header.php
$user = get_userdata($user_id);
$profile = get_user_profile($user_id);

// sidebar.php
$user = get_userdata($user_id); // REDUNDANT!
$profile = get_user_profile($user_id); // REDUNDANT!
```

✅ **GOOD:**
```php
// main-template.php
$shared_data = Myavana_Data_Manager::get_journey_data($user_id); // ONCE!

// All partials receive $shared_data via scope inheritance
include 'header.php';
include 'sidebar.php';
```

**Use the Data Manager:**
- `Myavana_Data_Manager::get_journey_data($user_id)` - Fetches ALL data once with 5-minute caching
- `Myavana_Data_Manager::clear_user_cache($user_id)` - Clear cache when data changes

---

## File Structure

```
myavana-hair-journey/
├── assets/
│   ├── css/
│   │   ├── myavana-styles.css           # Main styles
│   │   ├── social-feed.css              # Community feed styles
│   │   ├── partials/                    # Component-specific styles
│   │   └── fonts.css                    # Font declarations
│   ├── js/
│   │   ├── myavana-unified-core.js      # Core framework
│   │   ├── social-feed.js               # Feed interactions
│   │   ├── share-to-community.js        # Share functionality
│   │   ├── gamification.js              # Gamification system
│   │   └── analytics.js                 # Analytics tracking
│   └── images/
├── includes/
│   ├── class-myavana-data-manager.php   # Centralized data fetching
│   ├── social-features.php              # Social backend
│   ├── share-to-community.php           # Share integration
│   ├── gamification.php                 # Badges, points, streaks
│   ├── ai-recommendations.php           # AI insights
│   └── shortcodes.php                   # Shortcode registration
├── templates/
│   ├── pages/
│   │   ├── home/
│   │   │   └── luxury-home.php
│   │   ├── hair-journey/
│   │   │   ├── hair-journey.php         # Main page
│   │   │   └── partials/                # Modular components
│   │   │       └── header-and-sidebar.php
│   │   └── community/
│   │       └── community-feed.php       # Social feed
│   └── auth/
├── actions/                             # AJAX handlers
├── SOCIAL_FEATURES_IMPLEMENTATION.md    # Social features roadmap
└── CLAUDE.md                            # This file
```

---

## Key Features

### 1. Hair Journey Tracking
- Timeline view (calendar, list, slider)
- Entry creation with photos
- Health ratings, mood tracking
- AI-powered insights

### 2. Community Feed
- Instagram-style social feed
- Like, comment, share functionality
- Filter by: All, Following, Trending, Featured
- Privacy controls (public, followers-only)

### 3. Gamification
- Daily check-ins
- Streak tracking
- Badges and achievements
- Points system

### 4. Analytics
- Progress tracking
- Health score trends
- Activity heatmaps
- Engagement metrics

---

## Shortcodes

### Available Shortcodes:
```
[myavana_luxury_home]              # Homepage
[myavana_hair-journey-page]        # Hair journey dashboard
[myavana_community_feed]           # Community feed
```

### Shortcode Attributes:
```php
[myavana_community_feed
    filter="all"                   # all|following|trending|featured
    per_page="10"                  # Posts per page
    show_filters="true"            # Show filter tabs
    show_create_post="true"]       # Show create post button
```

---

## Database Schema

### Core Tables:
- `wp_myavana_profiles` - User profiles
- `wp_myavana_community_posts` - Social posts
- `wp_myavana_post_likes` - Post likes
- `wp_myavana_post_comments` - Comments
- `wp_myavana_user_followers` - Follow relationships
- `wp_myavana_community_challenges` - Challenges
- `wp_myavana_challenge_participants` - Challenge participation

### Custom Post Types:
- `hair_journey_entry` - Hair journey entries

---

## AJAX Actions

### Community Feed:
- `get_community_feed` - Load posts
- `create_community_post` - Create new post
- `like_post` - Like/unlike post
- `comment_on_post` - Add comment
- `follow_user` - Follow/unfollow user
- `share_entry_to_community` - Share hair journey entry

### Gamification:
- `myavana_checkin` - Daily check-in
- `myavana_get_stats` - Get user stats

---

## Development Best Practices

### 1. Security
```php
// Always verify nonces
if (!wp_verify_nonce($_POST['nonce'], 'myavana_nonce')) {
    wp_die('Security check failed');
}

// Sanitize inputs
$title = sanitize_text_field($_POST['title']);
$content = sanitize_textarea_field($_POST['content']);

// Escape outputs
echo esc_html($user->display_name);
echo esc_url($post->image_url);
```

### 2. Performance
```php
// Use Data Manager for caching
$data = Myavana_Data_Manager::get_journey_data($user_id);

// Clear cache when data changes
add_action('save_post_hair_journey_entry', function($post_id, $post) {
    myavana_clear_user_cache($post->post_author);
}, 10, 2);
```

### 3. Accessibility
```css
/* Minimum touch targets */
button {
    min-height: 44px;
    min-width: 44px;
}

/* Focus states */
button:focus-visible {
    outline: 3px solid var(--myavana-coral);
    outline-offset: 2px;
}

/* Reduced motion */
@media (prefers-reduced-motion: reduce) {
    * {
        animation-duration: 0.01ms !important;
        transition-duration: 0.01ms !important;
    }
}
```

### 4. Responsive Design
```css
/* Mobile-first approach */
.container {
    padding: 16px; /* Mobile */
}

@media (min-width: 768px) {
    .container {
        padding: 24px; /* Tablet */
    }
}

@media (min-width: 1024px) {
    .container {
        padding: 40px; /* Desktop */
    }
}
```

---

## Testing Checklist

### Before Deployment:
- [ ] Test on mobile (iOS Safari, Android Chrome)
- [ ] Test on tablet (iPad)
- [ ] Test on desktop (Chrome, Firefox, Safari)
- [ ] Verify MYAVANA brand colors are used consistently
- [ ] Check all typography follows brand guidelines
- [ ] Test with screen reader (NVDA/JAWS)
- [ ] Verify minimum 44px touch targets
- [ ] Test all AJAX functionality
- [ ] Check database queries for N+1 issues
- [ ] Verify nonce security on all forms
- [ ] Test cache clearing on data updates

---

## Common Issues & Solutions

### Issue: "Shortcode not rendering"
**Solution:** Ensure template file is included in main plugin file:
```php
require_once MYAVANA_DIR . 'templates/pages/community/community-feed.php';
```

### Issue: "JavaScript not working"
**Solution:** Check if script is enqueued and has correct dependencies:
```php
wp_enqueue_script('myavana-social-feed-js', MYAVANA_URL . 'assets/js/social-feed.js', ['jquery'], '1.0.0', true);
```

### Issue: "Styles not applying"
**Solution:** Verify CSS file is enqueued and uses !important sparingly:
```php
wp_enqueue_style('myavana-social-feed-css', MYAVANA_URL . 'assets/css/social-feed.css', [], '1.0.0');
```

### Issue: "Data not updating"
**Solution:** Clear user cache after changes:
```php
Myavana_Data_Manager::clear_user_cache($user_id);
```

---

## Brand Assets Location

- **Fonts**: Google Fonts (Archivo, Archivo Black)
- **Logo**: `/assets/images/signature-blueberry.png`
- **Icons**: Inline SVG (optimized for performance)
- **Color Palette**: Defined in CSS variables (see above)

---

## Support & Documentation

- **Plugin Directory**: `/wp-content/plugins/myavana-hair-journey/`
- **Social Features Guide**: `SOCIAL_FEATURES_IMPLEMENTATION.md`
- **WordPress Codex**: https://codex.wordpress.org/
- **MYAVANA Brand Guidelines**: (Contact brand team)

---

## Changelog

### Version 1.0.0
- Initial plugin release
- Hair journey tracking system
- Basic analytics
- Gamification (badges, streaks)

### Version 1.1.0 (Current)
- Added community feed functionality
- Social features (likes, comments, follow)
- Share to community from entries
- MYAVANA brand styling enforcement
- Performance optimizations (Data Manager)

---

## Contributors

- Development Team: MYAVANA Engineering
- Brand Guidelines: MYAVANA Creative Team
- AI Assistant: Claude (Anthropic)

---

## License

Proprietary - MYAVANA Inc. All rights reserved.

---

## Notes for Developers

1. **Always use MYAVANA brand colors** - No exceptions
2. **Follow mobile-first approach** - Design for mobile, enhance for desktop
3. **Use Data Manager** - Avoid redundant database queries
4. **Keep partials small** - Each partial should have a single responsibility
5. **Test accessibility** - Keyboard navigation and screen readers
6. **Secure all AJAX** - Verify nonces and sanitize inputs
7. **Cache aggressively** - Use transients for expensive queries
8. **Comment your code** - Future you will thank you

---

## Quick Reference

### Adding a New Feature:
1. Create template file in `templates/pages/[feature]/`
2. Create CSS file in `assets/css/`
3. Create JS file in `assets/js/`
4. Register shortcode in `includes/shortcodes.php`
5. Enqueue assets in `myavana-hair-journey.php`
6. Add AJAX handlers if needed
7. Update this CLAUDE.md file
8. Test thoroughly

### MYAVANA Brand Colors Quick Copy:
```css
--myavana-onyx: #222323;
--myavana-coral: #e7a690;
--myavana-blueberry: #4a4d68;
--myavana-stone: #f5f5f7;
--myavana-white: #ffffff;
--myavana-sand: #eeece1;
--myavana-light-coral: #fce5d7;
```

---

**Last Updated:** 2025-01-05
**Plugin Version:** 1.1.0
