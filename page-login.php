<?php
/**
 * Template Name: Tenant Login Page
 * The template for displaying the custom tenant login page.
 *
 * @package MoBooking
 */

// Redirect logged-in users to the dashboard
if ( is_user_logged_in() ) {
    // Check if user has the 'mobooking_business_owner' role
    $user = wp_get_current_user();
    if ( in_array( 'mobooking_business_owner', (array) $user->roles ) ) {
        wp_redirect( home_url( '/dashboard/' ) ); // Adjust dashboard URL if needed
        exit;
    }
    // For other logged-in users, maybe redirect to account or homepage
    // wp_redirect( home_url( '/account/' ) );
    // exit;
}

// Remove default header/footer for clean auth page
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class( 'auth-page login-page' ); ?>>

<div class="auth-container">
    <div class="auth-card">
        <div class="auth-header">
            <h1 class="auth-title"><?php esc_html_e( 'Welcome Back', 'mobooking' ); ?></h1>
            <p class="auth-subtitle"><?php esc_html_e( 'Sign in to your business dashboard', 'mobooking' ); ?></p>
        </div>
        
        <div id="mobooking-login-message" class="message" style="display:none;"></div>
        
        <form id="mobooking-login-form" class="auth-form">
            <div class="form-group">
                <label for="mobooking-user-login" class="form-label">
                    <?php esc_html_e( 'Email Address', 'mobooking' ); ?>
                </label>
                <div class="form-input-group">
                    <svg class="form-input-icon icon" viewBox="0 0 24 24">
                        <path d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                    <input type="email" 
                           name="log" 
                           id="mobooking-user-login" 
                           class="form-input" 
                           placeholder="you@example.com"
                           required />
                </div>
            </div>
            
            <div class="form-group">
                <label for="mobooking-user-pass" class="form-label">
                    <?php esc_html_e( 'Password', 'mobooking' ); ?>
                </label>
                <div class="form-input-group">
                    <svg class="form-input-icon icon" viewBox="0 0 24 24">
                        <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                        <path d="M7 11V7a5 5 0 0110 0v4"/>
                    </svg>
                    <input type="password" 
                           name="pwd" 
                           id="mobooking-user-pass" 
                           class="form-input" 
                           placeholder="Enter your password"
                           required />
                </div>
            </div>
            
            <div class="form-checkbox-group">
                <input type="checkbox" 
                       name="rememberme" 
                       id="mobooking-rememberme" 
                       class="form-checkbox" 
                       value="forever" />
                <label for="mobooking-rememberme" class="form-checkbox-label">
                    <?php esc_html_e( 'Remember me for 30 days', 'mobooking' ); ?>
                </label>
            </div>
            
            <button type="submit" id="mobooking-wp-submit" class="btn btn-primary btn-full">
                <?php esc_html_e( 'Sign In', 'mobooking' ); ?>
            </button>
            
            <input type="hidden" name="redirect_to" value="<?php echo esc_url( home_url( '/dashboard/' ) ); ?>" />
        </form>
        
        <div class="auth-footer">
            <p>
                <a href="<?php echo esc_url( wp_lostpassword_url() ); ?>" class="auth-link">
                    <?php esc_html_e( 'Forgot your password?', 'mobooking' ); ?>
                </a>
            </p>
            <p>
                <?php esc_html_e( "Don't have an account?", 'mobooking' ); ?>
                <a href="<?php echo esc_url( home_url( '/register/' ) ); ?>" class="auth-link">
                    <?php esc_html_e( 'Sign up for free', 'mobooking' ); ?>
                </a>
            </p>
        </div>
    </div>
</div>

<?php wp_footer(); ?>
</body>
</html>
