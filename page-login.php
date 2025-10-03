<?php
/**
 * Template Name: Tenant Login Page
 * The template for displaying the custom tenant login page.
 *
 * @package MoBooking
 */

// Redirect logged-in users to the dashboard
if ( is_user_logged_in() ) {
    $user = wp_get_current_user();
    if ( in_array( 'mobooking_business_owner', (array) $user->roles ) || in_array( 'mobooking_worker_staff', (array) $user->roles ) ) {
        wp_redirect( home_url( '/dashboard/' ) );
        exit;
    }
}

get_header();
?>

<main id="main" class="site-main">
    <div id="mobooking-login-form-container">
        <h2><?php esc_html_e( 'Business Owner Login', 'mobooking' ); ?></h2>
        <form id="mobooking-login-form">
            <div class="form-group">
                <label for="mobooking-user-login"><?php esc_html_e( 'Email Address', 'mobooking' ); ?></label>
                <input type="text" name="log" id="mobooking-user-login" class="input" value="" size="20" required />
            </div>
            <div class="form-group">
                <label for="mobooking-user-pass"><?php esc_html_e( 'Password', 'mobooking' ); ?></label>
                <input type="password" name="pwd" id="mobooking-user-pass" class="input" value="" size="20" required />
            </div>
            <div class="form-group-inline">
                <input name="rememberme" type="checkbox" id="mobooking-rememberme" value="forever" />
                <label for="mobooking-rememberme"><?php esc_html_e( 'Remember Me', 'mobooking' ); ?></label>
            </div>
            <div class="form-group">
                <input type="submit" name="wp-submit" id="mobooking-wp-submit" class="button button-primary" value="<?php esc_attr_e( 'Log In', 'mobooking' ); ?>" />
                <input type="hidden" name="redirect_to" value="<?php echo esc_url( home_url( '/dashboard/' ) ); ?>" />
            </div>
            <div id="mobooking-login-message" style="display:none;"></div>
        </form>
        <div class="form-footer">
            <p><a href="<?php echo esc_url( wp_lostpassword_url() ); ?>"><?php esc_html_e( 'Lost your password?', 'mobooking' ); ?></a></p>
            <p><?php esc_html_e( 'Don\'t have an account?', 'mobooking' ); ?> <a href="<?php echo esc_url( home_url( '/register/' ) ); ?>"><?php esc_html_e( 'Register', 'mobooking' ); ?></a></p>
        </div>
    </div>
</main><!-- #main -->

<?php
get_footer();