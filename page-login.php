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
    if ( in_array( 'mobooking_business_owner', (array) $user->roles, true ) ) {
        wp_redirect( home_url( '/dashboard/' ) );
        exit;
    }
}

get_header();
?>

<main id="main" class="site-main auth-shell">
    <div class="auth-grid">
        <div class="auth-panel auth-panel__accent">
            <div class="auth-panel__inner">
                <span class="auth-badge"><?php esc_html_e( 'MoBooking', 'mobooking' ); ?></span>
                <h1 class="auth-heading">
                    <?php esc_html_e( 'Manage your business with confidence.', 'mobooking' ); ?>
                </h1>
                <p class="auth-description">
                    <?php esc_html_e( 'Access your dashboard to stay on top of bookings, team schedules, and customer communication in one modern workspace.', 'mobooking' ); ?>
                </p>
                <ul class="auth-highlights" role="list">
                    <li><?php esc_html_e( 'Real-time booking insights', 'mobooking' ); ?></li>
                    <li><?php esc_html_e( 'Streamlined team coordination', 'mobooking' ); ?></li>
                    <li><?php esc_html_e( 'Automated customer updates', 'mobooking' ); ?></li>
                </ul>
            </div>
        </div>
        <div class="auth-panel auth-panel__form">
            <div class="auth-card" data-surface>
                <div class="auth-card__header">
                    <h2 class="auth-card__title"><?php esc_html_e( 'Business Owner Login', 'mobooking' ); ?></h2>
                    <p class="auth-card__subtitle"><?php esc_html_e( 'Welcome back! Sign in to continue.', 'mobooking' ); ?></p>
                </div>
                <form id="mobooking-login-form" class="auth-form" novalidate>
                    <div class="auth-field">
                        <label for="mobooking-user-login" class="auth-label"><?php esc_html_e( 'Email Address', 'mobooking' ); ?></label>
                        <input type="email" name="log" id="mobooking-user-login" class="auth-input" autocomplete="email" required />
                    </div>
                    <div class="auth-field">
                        <label for="mobooking-user-pass" class="auth-label"><?php esc_html_e( 'Password', 'mobooking' ); ?></label>
                        <input type="password" name="pwd" id="mobooking-user-pass" class="auth-input" autocomplete="current-password" required />
                    </div>
                    <div class="auth-actions">
                        <label class="auth-checkbox">
                            <input name="rememberme" type="checkbox" id="mobooking-rememberme" value="forever" />
                            <span><?php esc_html_e( 'Remember me', 'mobooking' ); ?></span>
                        </label>
                        <a class="auth-link" href="<?php echo esc_url( wp_lostpassword_url() ); ?>"><?php esc_html_e( 'Forgot password?', 'mobooking' ); ?></a>
                    </div>
                    <button type="submit" name="wp-submit" id="mobooking-wp-submit" class="auth-button auth-button--primary">
                        <?php esc_html_e( 'Log In', 'mobooking' ); ?>
                    </button>
                    <input type="hidden" name="redirect_to" value="<?php echo esc_url( home_url( '/dashboard/' ) ); ?>" />
                    <div id="mobooking-login-message" class="auth-alert" role="alert" aria-live="polite"></div>
                </form>
                <div class="auth-footer">
                    <span><?php esc_html_e( 'Need an account?', 'mobooking' ); ?></span>
                    <a class="auth-link" href="<?php echo esc_url( home_url( '/register/' ) ); ?>"><?php esc_html_e( 'Create your business profile', 'mobooking' ); ?></a>
                </div>
            </div>
        </div>
    </div>
</main>

<?php
get_footer();
