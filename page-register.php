<?php
/**
 * Template Name: Tenant Registration Page
 *
 * @package MoBooking
 */

if ( is_user_logged_in() ) {
    wp_redirect( home_url( '/dashboard/' ) );
    exit;
}

get_header();

$invitation_token = null;
$invitation_data = null;
$worker_email = '';
$assigned_role = '';
$inviter_id = '';
$is_invitation = false;
$invitation_error = '';
$invitation_message = '';

if ( isset( $_GET['invitation_token'] ) ) {
    $invitation_token = sanitize_text_field( $_GET['invitation_token'] );
    if ( ! empty( $invitation_token ) ) {
        $transient_key = 'mobooking_invitation_' . $invitation_token;
        $invitation_data = get_transient( $transient_key );

        if ( $invitation_data && is_array( $invitation_data ) &&
             isset( $invitation_data['worker_email'], $invitation_data['assigned_role'], $invitation_data['inviter_id'] ) ) {

            $worker_email = sanitize_email( $invitation_data['worker_email'] );
            $assigned_role = sanitize_text_field( $invitation_data['assigned_role'] );
            $inviter_id = absint( $invitation_data['inviter_id'] );
            $is_invitation = true;

            $inviter_user = get_userdata($inviter_id);
            $inviter_display_name = $inviter_user ? $inviter_user->display_name : __('their business', 'mobooking');
            
            $invitation_message = sprintf(
                esc_html__( 'You have been invited to join %s. Please complete your registration below. Your email is pre-filled.', 'mobooking' ),
                esc_html( $inviter_display_name )
            );

        } else {
            $invitation_error = esc_html__( 'Invalid or expired invitation token. Please proceed with normal registration or request a new invitation.', 'mobooking' );
            $invitation_token = null;
        }
    } else {
        $invitation_error = esc_html__( 'The invitation token is missing or invalid.', 'mobooking' );
        $invitation_token = null;
    }
}
?>

<main id="main" class="site-main">
    <div id="mobooking-register-form-container">
        <h2><?php
            if ($is_invitation) {
                esc_html_e( 'Complete Your Worker Registration', 'mobooking' );
            } else {
                esc_html_e( 'Register Your Business', 'mobooking' );
            }
        ?></h2>

        <?php if ( ! empty( $invitation_error ) ) : ?>
            <div class="mobooking-message error"><p><?php echo $invitation_error; ?></p></div>
        <?php endif; ?>

        <?php if ( ! empty( $invitation_message ) ) : ?>
            <div class="mobooking-message success"><p><?php echo $invitation_message; ?></p></div>
        <?php endif; ?>

        <form id="mobooking-register-form">
            <?php if ( $is_invitation && $invitation_token ) : ?>
                <!-- Worker Registration Form -->
                <input type="hidden" name="inviter_id" id="mobooking-inviter-id" value="<?php echo esc_attr( $inviter_id ); ?>" />
                <input type="hidden" name="assigned_role" id="mobooking-assigned-role" value="<?php echo esc_attr( $assigned_role ); ?>" />
                <input type="hidden" name="invitation_token" id="mobooking-invitation-token" value="<?php echo esc_attr( $invitation_token ); ?>" />
                
                <div class="form-group">
                    <label for="mobooking-user-email"><?php esc_html_e( 'Email Address', 'mobooking' ); ?></label>
                    <input type="email" name="email" id="mobooking-user-email" class="input" value="<?php echo esc_attr( $worker_email ); ?>" required readonly />
                </div>
                <div class="form-group">
                    <label for="mobooking-user-pass"><?php esc_html_e( 'Password (min. 8 characters)', 'mobooking' ); ?></label>
                    <input type="password" name="password" id="mobooking-user-pass" class="input" value="" required />
                </div>
                <div class="form-group">
                    <label for="mobooking-user-pass-confirm"><?php esc_html_e( 'Confirm Password', 'mobooking' ); ?></label>
                    <input type="password" name="password_confirm" id="mobooking-user-pass-confirm" class="input" value="" required />
                </div>
                <div class="form-group">
                    <input type="submit" name="wp-submit" id="mobooking-wp-submit-register" class="button button-primary" value="<?php esc_attr_e( 'Register', 'mobooking' ); ?>" />
                </div>
            <?php else: ?>
                <!-- Multi-Step Business Registration Form -->
                <div class="progress-bar">
                    <div class="progress-step active" data-step="1">1</div>
                    <div class="progress-step" data-step="2">2</div>
                    <div class="progress-step" data-step="3">3</div>
                </div>

                <div class="form-step active" data-step="1">
                    <div class="form-group">
                        <label for="mobooking-first-name"><?php esc_html_e( 'First Name', 'mobooking' ); ?></label>
                        <input type="text" name="first_name" id="mobooking-first-name" class="input" value="" required />
                    </div>
                    <div class="form-group">
                        <label for="mobooking-last-name"><?php esc_html_e( 'Last Name', 'mobooking' ); ?></label>
                        <input type="text" name="last_name" id="mobooking-last-name" class="input" value="" required />
                    </div>
                    <div class="form-group">
                        <label for="mobooking-user-email"><?php esc_html_e( 'Email Address', 'mobooking' ); ?></label>
                        <input type="email" name="email" id="mobooking-user-email" class="input" value="" required />
                    </div>
                    <div class="form-group">
                        <button type="button" class="button next-btn"><?php esc_html_e( 'Next', 'mobooking' ); ?></button>
                    </div>
                </div>

                <div class="form-step" data-step="2">
                    <div class="form-group">
                        <label for="mobooking-company-name"><?php esc_html_e( 'Company Name', 'mobooking' ); ?></label>
                        <input type="text" name="company_name" id="mobooking-company-name" class="input" value="" required />
                    </div>
                    <div class="form-group button-group">
                        <button type="button" class="button back-btn"><?php esc_html_e( 'Back', 'mobooking' ); ?></button>
                        <button type="button" class="button next-btn"><?php esc_html_e( 'Next', 'mobooking' ); ?></button>
                    </div>
                </div>

                <div class="form-step" data-step="3">
                    <div class="form-group">
                        <label for="mobooking-user-pass"><?php esc_html_e( 'Password (min. 8 characters)', 'mobooking' ); ?></label>
                        <input type="password" name="password" id="mobooking-user-pass" class="input" value="" required />
                    </div>
                    <div class="form-group">
                        <label for="mobooking-user-pass-confirm"><?php esc_html_e( 'Confirm Password', 'mobooking' ); ?></label>
                        <input type="password" name="password_confirm" id="mobooking-user-pass-confirm" class="input" value="" required />
                    </div>
                    <div class="form-group button-group">
                        <button type="button" class="button back-btn"><?php esc_html_e( 'Back', 'mobooking' ); ?></button>
                        <input type="submit" name="wp-submit" id="mobooking-wp-submit-register" class="button button-primary" value="<?php esc_attr_e( 'Register', 'mobooking' ); ?>" />
                    </div>
                </div>
            <?php endif; ?>
            <div id="mobooking-register-message" style="display:none;"></div>
        </form>
        <div class="form-footer">
            <p><?php esc_html_e( 'Already have an account?', 'mobooking' ); ?> <a href="<?php echo esc_url( home_url( '/login/' ) ); ?>"><?php esc_html_e( 'Log In', 'mobooking' ); ?></a></p>
        </div>
    </div>
</main>

<?php
get_footer();