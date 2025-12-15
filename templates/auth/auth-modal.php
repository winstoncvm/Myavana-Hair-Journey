<?php
/**
 * MYAVANA Authentication Modal Template
 *
 * Clean, modern authentication modal with enhanced UX
 */

if (!defined('ABSPATH')) exit;

$bg_url = MYAVANA_URL . 'assets/images/auth-bg.jpg';

// Debug output
if (defined('WP_DEBUG') && WP_DEBUG) {
    echo '<!-- MYAVANA: Auth modal template loaded -->';
}
?>

<style>
/* MYAVANA Authentication Modal Styles */
.myavana-auth-modal {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(34, 35, 35, 0.8);
    backdrop-filter: blur(12px);
    z-index: 999999;
    align-items: center;
    justify-content: center;
    animation: myavanaFadeIn 0.4s ease-out;
    font-family: 'Archivo', sans-serif;
}

.myavana-auth-modal.show {
    display: flex;
}

@keyframes myavanaFadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

.myavana-modal-container {
    background: #fff;
    width: 95%;
    max-width: 1000px;
    max-height: 90vh;
    border-radius: 16px;
    overflow: hidden;
    display: flex;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
    animation: myavanaSlideUp 0.5s ease-out;
    position: relative;
}

@keyframes myavanaSlideUp {
    from {
        opacity: 0;
        transform: translateY(50px) scale(0.95);
    }
    to {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}

.myavana-close-btn {
    position: absolute;
    top: 20px;
    right: 20px;
    background: rgba(255, 255, 255, 0.95);
    border: none;
    width: 44px;
    height: 44px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    z-index: 10;
    transition: all 0.3s ease;
    font-size: 20px;
    color: var(--myavana-onyx);
    font-weight: 600;
}

.myavana-close-btn:hover {
    background: var(--myavana-white);
    transform: scale(1.1);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
}

.myavana-left-section {
    flex: 1;
    background: linear-gradient(135deg, var(--myavana-coral) 0%, var(--myavana-light-coral) 100%),
                url('<?php echo esc_url($bg_url); ?>');
    background-size: cover;
    background-position: center;
    background-blend-mode: soft-light;
    position: relative;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    justify-content: center;
    padding: 60px 40px;
    min-height: 600px;
}

.myavana-left-section::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(45deg,
        rgba(231, 166, 144, 0.1) 0%,
        rgba(252, 229, 215, 0.05) 50%,
        rgba(74, 77, 104, 0.1) 100%);
    opacity: 0.8;
}

.myavana-floating-elements {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    overflow: hidden;
    pointer-events: none;
}

.myavana-floating-element {
    position: absolute;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.1);
    animation: myavanaFloat 8s ease-in-out infinite;
}

.myavana-floating-element:nth-child(1) {
    top: 15%;
    left: 10%;
    width: 80px;
    height: 80px;
    animation-delay: 0s;
}

.myavana-floating-element:nth-child(2) {
    top: 60%;
    right: 20%;
    width: 60px;
    height: 60px;
    animation-delay: 3s;
}

.myavana-floating-element:nth-child(3) {
    bottom: 25%;
    left: 25%;
    width: 100px;
    height: 100px;
    animation-delay: 6s;
}

@keyframes myavanaFloat {
    0%, 100% { transform: translateY(0px) rotate(0deg); opacity: 0.3; }
    33% { transform: translateY(-30px) rotate(120deg); opacity: 0.6; }
    66% { transform: translateY(-15px) rotate(240deg); opacity: 0.4; }
}

.myavana-left-content {
    position: relative;
    z-index: 2;
    color: var(--myavana-white);
}

.myavana-header-section {
    text-align: center;
    margin-bottom: 40px;
}

.myavana-logo-section img {
    max-width: 120px;
    height: auto;
    margin-bottom: 16px;
}

.myavana-header-section .text {
    font-family: 'Archivo Black', sans-serif;
    font-size: 16px;
    font-weight: 900;
    text-transform: uppercase;
    letter-spacing: 2px;
    color: var(--myavana-onyx);
}

.myavana-tagline {
    font-family: 'Archivo Black', sans-serif;
    font-size: 32px;
    font-weight: 900;
    text-transform: uppercase;
    margin-bottom: 40px;
    line-height: 1.2;
    color: var(--myavana-onyx);
    text-align: center;
}

.myavana-features {
    list-style: none;
    padding: 0;
    margin: 0;
}

.myavana-features li {
    display: flex;
    align-items: center;
    margin-bottom: 24px;
    font-size: 16px;
    font-weight: 400;
    color: var(--myavana-onyx);
    line-height: 1.5;
}

.myavana-features li::before {
    content: '✨';
    margin-right: 16px;
    font-size: 20px;
    flex-shrink: 0;
}

.myavana-right-section {
    flex: 1;
    background: var(--myavana-white);
    display: flex;
    flex-direction: column;
    justify-content: center;
    padding: 60px 40px;
    position: relative;
    overflow-y: auto;
}

.myavana-auth-toggle {
    display: flex;
    background: var(--myavana-stone);
    border-radius: 12px;
    padding: 6px;
    margin-bottom: 40px;
    position: relative;
}

.myavana-auth-toggle button {
    flex: 1;
    padding: 14px 24px;
    background: none;
    border: none;
    border-radius: 8px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    position: relative;
    z-index: 2;
    font-size: 14px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.myavana-auth-toggle button.active {
    background: var(--myavana-white);
    color: var(--myavana-coral);
    box-shadow: 0 2px 8px rgba(231, 166, 144, 0.2);
}

.myavana-auth-toggle button:not(.active) {
    color: var(--myavana-blueberry);
}

.myavana-form-container {
    position: relative;
    min-height: 400px;
}

.myavana-auth-form {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    opacity: 0;
    visibility: hidden;
    transition: all 0.4s ease;
    transform: translateY(30px);
}

.myavana-auth-form.active {
    opacity: 1;
    visibility: visible;
    transform: translateY(0);
}

.myavana-form-group {
    margin-bottom: 28px;
}

.myavana-form-group label {
    display: block;
    margin-bottom: 10px;
    font-weight: 600;
    color: var(--myavana-onyx);
    font-size: 14px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.myavana-form-group input {
    width: 100%;
    padding: 18px 20px;
    border: 2px solid var(--myavana-sand);
    border-radius: 12px;
    font-size: 16px;
    transition: all 0.3s ease;
    background: var(--myavana-white);
    box-sizing: border-box;
    font-family: 'Archivo', sans-serif;
}

.myavana-form-group input:focus {
    outline: none;
    border-color: var(--myavana-coral);
    box-shadow: 0 0 0 4px rgba(231, 166, 144, 0.1);
    transform: translateY(-2px);
}

.myavana-form-group input::placeholder {
    color: #999;
}

.myavana-checkbox-group {
    display: flex;
    align-items: flex-start;
    margin-bottom: 28px;
}

.myavana-checkbox-group input[type="checkbox"] {
    width: 20px;
    height: 20px;
    margin-right: 12px;
    margin-top: 2px;
    accent-color: var(--myavana-coral);
    cursor: pointer;
}

.myavana-checkbox-group label {
    margin-bottom: 0;
    font-size: 14px;
    color: var(--myavana-blueberry);
    font-weight: 400;
    text-transform: none;
    letter-spacing: 0;
    line-height: 1.5;
    cursor: pointer;
}

.myavana-submit-btn {
    width: 100%;
    padding: 18px 24px;
    background: linear-gradient(135deg, var(--myavana-coral) 0%, #d4956f 100%);
    border: none;
    border-radius: 12px;
    color: var(--myavana-white);
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    margin-bottom: 28px;
    text-transform: uppercase;
    letter-spacing: 1px;
    position: relative;
    overflow: hidden;
    font-family: 'Archivo', sans-serif;
}

.myavana-submit-btn:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 30px rgba(231, 166, 144, 0.4);
}

.myavana-submit-btn:active {
    transform: translateY(-1px);
}

.myavana-submit-btn:disabled {
    opacity: 0.7;
    cursor: not-allowed;
    transform: none;
}

.myavana-submit-btn.loading {
    color: transparent;
}

.myavana-submit-btn.loading::after {
    content: '';
    position: absolute;
    width: 24px;
    height: 24px;
    top: 50%;
    left: 50%;
    margin-left: -12px;
    margin-top: -12px;
    border: 3px solid rgba(255, 255, 255, 0.3);
    border-radius: 50%;
    border-top-color: var(--myavana-white);
    animation: myavanaSpinLoader 1s ease-in-out infinite;
}

@keyframes myavanaSpinLoader {
    to { transform: rotate(360deg); }
}

.myavana-forgot-link {
    text-align: center;
    color: var(--myavana-coral);
    text-decoration: none;
    font-size: 14px;
    font-weight: 500;
    display: block;
    transition: all 0.2s ease;
}

.myavana-forgot-link:hover {
    text-decoration: underline;
    color: #d4956f;
}

.myavana-error-message,
.myavana-success-message {
    padding: 16px 20px;
    border-radius: 8px;
    font-size: 14px;
    margin-top: 16px;
    display: none;
    animation: myavanaSlideIn 0.3s ease-out;
}

.myavana-error-message {
    color: #d32f2f;
    background: rgba(211, 47, 47, 0.1);
    border: 1px solid rgba(211, 47, 47, 0.2);
}

.myavana-success-message {
    color: #388e3c;
    background: rgba(56, 142, 60, 0.1);
    border: 1px solid rgba(56, 142, 60, 0.2);
}

@keyframes myavanaSlideIn {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Mobile Responsive Design */
@media (max-width: 768px) {
    .myavana-modal-container {
        width: 98%;
        height: 95vh;
        flex-direction: column;
        border-radius: 12px;
    }

    .myavana-left-section {
        padding: 30px 24px;
        min-height: 250px;
    }

    .myavana-tagline {
        font-size: 24px;
        margin-bottom: 30px;
    }

    .myavana-features li {
        font-size: 14px;
        margin-bottom: 16px;
    }

    .myavana-right-section {
        padding: 30px 24px;
        justify-content: flex-start;
    }

    .myavana-form-container {
        min-height: auto;
    }

    .myavana-form-group input {
        padding: 16px 18px;
    }

    .myavana-submit-btn {
        padding: 16px 20px;
    }
}

@media (max-width: 480px) {
    .myavana-modal-container {
        width: 100%;
        height: 100vh;
        border-radius: 0;
    }

    .myavana-close-btn {
        top: 16px;
        right: 16px;
        width: 40px;
        height: 40px;
    }

    .myavana-left-section {
        padding: 24px 20px;
        min-height: 200px;
    }

    .myavana-right-section {
        padding: 24px 20px;
    }
}

/* High contrast mode support */
@media (prefers-contrast: high) {
    .myavana-form-group input {
        border-width: 3px;
    }

    .myavana-submit-btn {
        border: 2px solid var(--myavana-onyx);
    }
}

/* Reduced motion support */
@media (prefers-reduced-motion: reduce) {
    .myavana-auth-modal,
    .myavana-modal-container,
    .myavana-floating-element,
    .myavana-auth-form,
    .myavana-submit-btn {
        animation: none;
        transition: none;
    }
}
</style>

<div class="myavana-auth-modal" id="myavanaAuthModal">
    <div class="myavana-modal-container">
        <button class="myavana-close-btn" id="myavanaCloseBtn" aria-label="Close authentication modal">×</button>

        <div class="myavana-left-section">
            <div class="myavana-floating-elements">
                <div class="myavana-floating-element"></div>
                <div class="myavana-floating-element"></div>
                <div class="myavana-floating-element"></div>
            </div>

            <div class="myavana-left-content">
                <div class="myavana-header-section">
                    <span class="myavana-logo-section">
                        <img src="<?php echo esc_url(MYAVANA_URL); ?>assets/images/myavana-primary-logo.png"
                             alt="MYAVANA Logo" />
                    </span>
                    <div class="text">✨ Hair Journey ✨</div>
                </div>

                <h2 class="myavana-tagline">Your Hair Journey Starts Here</h2>

                <ul class="myavana-features">
                    <li>AI-powered hair analysis & personalized recommendations</li>
                    <li>Track your progress with photos and timeline entries</li>
                    <li>Connect with a supportive hair care community</li>
                    <li>Expert guidance for all hair types and textures</li>
                    <li>Achieve your hair goals with data-driven insights</li>
                </ul>
            </div>
        </div>

        <div class="myavana-right-section">
            <div class="myavana-auth-toggle" role="tablist">
                <button class="active" id="myavanaSigninTab" role="tab" aria-selected="true" aria-controls="myavanaSigninForm">Sign In</button>
                <button id="myavanaSignupTab" role="tab" aria-selected="false" aria-controls="myavanaSignupForm">Sign Up</button>
            </div>

            <div class="myavana-form-container">
                <!-- Sign In Form -->
                <form class="myavana-auth-form active" id="myavanaSigninForm" role="tabpanel" aria-labelledby="myavanaSigninTab">
                    <div class="myavana-form-group">
                        <label for="myavana-signin-login">Email or Username</label>
                        <input type="text" id="myavana-signin-login" name="login"
                               placeholder="Enter your email or username"
                               required aria-required="true" autocomplete="username">
                    </div>

                    <div class="myavana-form-group">
                        <label for="myavana-signin-password">Password</label>
                        <input type="password" id="myavana-signin-password" name="password"
                               placeholder="Enter your password"
                               required aria-required="true" autocomplete="current-password">
                    </div>

                    <div class="myavana-checkbox-group">
                        <input type="checkbox" id="myavana-remember" name="remember" value="1">
                        <label for="myavana-remember">Remember me for 30 days</label>
                    </div>

                    <button type="submit" class="myavana-submit-btn">Sign In to MYAVANA</button>

                    <div class="myavana-error-message" id="myavana-signin-error" role="alert"></div>
                    <div class="myavana-success-message" id="myavana-signin-success" role="alert"></div>

                    <a href="#" class="myavana-forgot-link" id="myavanaForgotLink">Forgot your password?</a>
                </form>

                <!-- Sign Up Form -->
                <form class="myavana-auth-form" id="myavanaSignupForm" role="tabpanel" aria-labelledby="myavanaSignupTab">
                    <div class="myavana-form-group">
                        <label for="myavana-signup-name">Full Name</label>
                        <input type="text" id="myavana-signup-name" name="name"
                               placeholder="Enter your full name"
                               required aria-required="true" autocomplete="name">
                    </div>

                    <div class="myavana-form-group">
                        <label for="myavana-signup-email">Email Address</label>
                        <input type="email" id="myavana-signup-email" name="email"
                               placeholder="Enter your email address"
                               required aria-required="true" autocomplete="email">
                    </div>

                    <div class="myavana-form-group">
                        <label for="myavana-signup-password">Create Password</label>
                        <input type="password" id="myavana-signup-password" name="password"
                               placeholder="Create a secure password (min 8 characters)"
                               required aria-required="true" autocomplete="new-password" minlength="8">
                    </div>

                    <div class="myavana-checkbox-group">
                        <input type="checkbox" id="myavana-terms" name="terms" required aria-required="true" value="1">
                        <label for="myavana-terms">I agree to the <a href="#" target="_blank" style="color: var(--myavana-coral);">Terms of Service</a> and <a href="#" target="_blank" style="color: var(--myavana-coral);">Privacy Policy</a></label>
                    </div>

                    <button type="submit" class="myavana-submit-btn">Create My MYAVANA Account</button>

                    <div class="myavana-error-message" id="myavana-signup-error" role="alert"></div>
                    <div class="myavana-success-message" id="myavana-signup-success" role="alert"></div>
                </form>

                <!-- Forgot Password Form -->
                <form class="myavana-auth-form" id="myavanaForgotForm" style="display: none;">
                    <div class="myavana-form-group">
                        <label for="myavana-forgot-email">Email Address</label>
                        <input type="email" id="myavana-forgot-email" name="email"
                               placeholder="Enter your email address"
                               required aria-required="true" autocomplete="email">
                    </div>

                    <button type="submit" class="myavana-submit-btn">Send Reset Link</button>

                    <div class="myavana-error-message" id="myavana-forgot-error" role="alert"></div>
                    <div class="myavana-success-message" id="myavana-forgot-success" role="alert"></div>

                    <a href="#" class="myavana-forgot-link" id="myavanaBackToSignin">← Back to Sign In</a>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- JavaScript functionality is handled by the external myavana-auth-system.js file -->
<script>
// Test function to ensure modal can be shown manually
jQuery(document).ready(function($) {
    console.log('MYAVANA: Auth modal template loaded');
    console.log('MYAVANA: Modal element exists:', $('#myavanaAuthModal').length > 0);

    // Global helper functions for testing
    window.resetMyavanaOnboarding = function() {
        console.log('MYAVANA: Resetting onboarding status...');
        fetch('/wp-admin/admin-ajax.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: new URLSearchParams({
                action: 'myavana_reset_onboarding',
                nonce: window.myavanaAuth ? window.myavanaAuth.nonce : ''
            })
        })
        .then(response => response.json())
        .then(data => {
            console.log('MYAVANA: Reset response:', data);
            alert('Onboarding reset! Refresh the page to see the onboarding overlay.');
        })
        .catch(error => {
            console.error('MYAVANA: Reset failed:', error);
        });
    };

    // Add a test button for debugging
    if (window.location.search.includes('debug=1')) {
        $('body').append('<button id="myavanaTestBtn" style="position:fixed;top:10px;right:10px;z-index:99999;background:red;color:white;padding:10px;border:none;border-radius:5px;cursor:pointer;">🔧 Test Modal</button>');
        $('#myavanaTestBtn').click(function() {
            if (typeof window.showMyavanaModal === 'function') {
                window.showMyavanaModal('signin');
            } else {
                console.error('showMyavanaModal function not available');
            }
        });

        $('body').append('<button id="myavanaResetBtn" style="position:fixed;top:60px;right:10px;z-index:99999;background:orange;color:white;padding:10px;border:none;border-radius:5px;cursor:pointer;">🔄 Reset Onboarding</button>');
        $('#myavanaResetBtn').click(function() {
            window.resetMyavanaOnboarding();
        });
    }
});
</script>