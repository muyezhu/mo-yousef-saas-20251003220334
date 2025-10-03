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

            // Try to get inviter's business name or display name
            $inviter_user = get_userdata($inviter_id);
            $inviter_display_name = $inviter_user ? $inviter_user->display_name : __('their business', 'mobooking');

            $invitation_message = sprintf(
                esc_html__( 'You have been invited to join %s. Please complete your registration below.', 'mobooking' ),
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

// Remove default header/footer for clean auth page
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class( 'auth-page registration-page' ); ?>>

<div class="auth-container">
    <div class="auth-card wizard-container">
        <?php if ( ! $is_invitation ) : ?>
        <!-- Multi-step wizard progress -->
        <div class="wizard-progress">
            <div class="wizard-progress-bar"></div>
            <div class="wizard-step active" data-step="1">
                <div class="wizard-step-number">1</div>
                <div class="wizard-step-label"><?php esc_html_e( 'Personal Info', 'mobooking' ); ?></div>
            </div>
            <div class="wizard-step" data-step="2">
                <div class="wizard-step-number">2</div>
                <div class="wizard-step-label"><?php esc_html_e( 'Business Details', 'mobooking' ); ?></div>
            </div>
            <div class="wizard-step" data-step="3">
                <div class="wizard-step-number">3</div>
                <div class="wizard-step-label"><?php esc_html_e( 'Security', 'mobooking' ); ?></div>
            </div>
        </div>
        <?php endif; ?>
        
        <div class="auth-header">
            <h1 class="auth-title">
                <?php
                if ($is_invitation) {
                    esc_html_e( 'Complete Your Registration', 'mobooking' );
                } else {
                    esc_html_e( 'Create Your Account', 'mobooking' );
                }
                ?>
            </h1>
            <p class="auth-subtitle">
                <?php
                if ($is_invitation) {
                    echo esc_html( $invitation_message );
                } else {
                    esc_html_e( 'Start your 14-day free trial', 'mobooking' );
                }
                ?>
            </p>
        </div>

        <?php if ( ! empty( $invitation_error ) ) : ?>
            <div class="message error"><?php echo $invitation_error; ?></div>
        <?php endif; ?>

        <div id="mobooking-register-message" class="message" style="display:none;"></div>

        <form id="mobooking-register-form" class="auth-form">
            <?php if ( $is_invitation && $invitation_token ) : ?>
                <input type="hidden" name="inviter_id" id="mobooking-inviter-id" value="<?php echo esc_attr( $inviter_id ); ?>" />
                <input type="hidden" name="assigned_role" id="mobooking-assigned-role" value="<?php echo esc_attr( $assigned_role ); ?>" />
                <input type="hidden" name="invitation_token" id="mobooking-invitation-token" value="<?php echo esc_attr( $invitation_token ); ?>" />
            <?php endif; ?>

            <?php if ( ! $is_invitation ) : ?>
            <!-- Step 1: Personal Information -->
            <div id="wizard-step-1" class="wizard-step-content wizard-content">
                <div class="form-group">
                    <label for="mobooking-user-email" class="form-label">
                        <?php esc_html_e( 'Email Address', 'mobooking' ); ?>
                    </label>
                    <div class="form-input-group">
                        <svg class="form-input-icon icon" viewBox="0 0 24 24">
                            <path d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                        <input type="email" 
                               name="email" 
                               id="mobooking-user-email" 
                               class="form-input" 
                               placeholder="you@example.com"
                               required />
                    </div>
                    <div class="form-hint"><?php esc_html_e( 'We\'ll use this for your account login', 'mobooking' ); ?></div>
                </div>

                <div class="form-group">
                    <label for="mobooking-first-name" class="form-label">
                        <?php esc_html_e( 'First Name', 'mobooking' ); ?>
                    </label>
                    <div class="form-input-group">
                        <svg class="form-input-icon icon" viewBox="0 0 24 24">
                            <path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2M12 11a4 4 0 100-8 4 4 0 000 8z"/>
                        </svg>
                        <input type="text" 
                               name="first_name" 
                               id="mobooking-first-name" 
                               class="form-input" 
                               placeholder="John"
                               required />
                    </div>
                </div>

                <div class="form-group">
                    <label for="mobooking-last-name" class="form-label">
                        <?php esc_html_e( 'Last Name', 'mobooking' ); ?>
                    </label>
                    <div class="form-input-group">
                        <svg class="form-input-icon icon" viewBox="0 0 24 24">
                            <path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2M12 11a4 4 0 100-8 4 4 0 000 8z"/>
                        </svg>
                        <input type="text" 
                               name="last_name" 
                               id="mobooking-last-name" 
                               class="form-input" 
                               placeholder="Doe"
                               required />
                    </div>
                </div>
            </div>

            <!-- Step 2: Business Information -->
            <div id="wizard-step-2" class="wizard-step-content wizard-content" style="display: none;">
                <div class="form-group">
                    <label for="mobooking-business-name" class="form-label">
                        <?php esc_html_e( 'Business Name', 'mobooking' ); ?>
                    </label>
                    <div class="form-input-group">
                        <svg class="form-input-icon icon" viewBox="0 0 24 24">
                            <path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/>
                            <polyline points="9 22 9 12 15 12 15 22"/>
                        </svg>
                        <input type="text" 
                               name="business_name" 
                               id="mobooking-business-name" 
                               class="form-input" 
                               placeholder="Sparkle Clean Services"
                               required />
                    </div>
                    <div class="form-hint"><?php esc_html_e( 'Your business name will be visible to customers', 'mobooking' ); ?></div>
                </div>

                <div class="form-group">
                    <label for="mobooking-business-slug" class="form-label">
                        <?php esc_html_e( 'Business URL', 'mobooking' ); ?>
                    </label>
                    <div class="form-input-group">
                        <svg class="form-input-icon icon" viewBox="0 0 24 24">
                            <path d="M10 13a5 5 0 007.54.54l3-3a5 5 0 00-7.07-7.07l-1.72 1.71"/>
                            <path d="M14 11a5 5 0 00-7.54-.54l-3 3a5 5 0 007.07 7.07l1.71-1.71"/>
                        </svg>
                        <input type="text" 
                               name="business_slug" 
                               id="mobooking-business-slug" 
                               class="form-input" 
                               placeholder="sparkle-clean"
                               pattern="[a-z0-9\-]+"
                               required />
                    </div>
                    <div class="slug-preview">
                        <?php echo esc_url( home_url() ); ?>/booking/<strong id="slug-preview-url">sparkle-clean</strong>
                    </div>
                    <div class="form-hint"><?php esc_html_e( 'This will be your unique booking page URL', 'mobooking' ); ?></div>
                </div>
            </div>

            <!-- Step 3: Password Setup -->
            <div id="wizard-step-3" class="wizard-step-content wizard-content" style="display: none;">
                <div class="form-group">
                    <label for="mobooking-user-pass" class="form-label">
                        <?php esc_html_e( 'Create Password', 'mobooking' ); ?>
                    </label>
                    <div class="form-input-group">
                        <svg class="form-input-icon icon" viewBox="0 0 24 24">
                            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                            <path d="M7 11V7a5 5 0 0110 0v4"/>
                        </svg>
                        <input type="password" 
                               name="password" 
                               id="mobooking-user-pass" 
                               class="form-input" 
                               placeholder="Enter a strong password"
                               required />
                    </div>
                    <div class="password-strength">
                        <div class="password-strength-bar"></div>
                    </div>
                    <div class="password-strength-text"></div>
                </div>

                <div class="form-group">
                    <label for="mobooking-user-pass-confirm" class="form-label">
                        <?php esc_html_e( 'Confirm Password', 'mobooking' ); ?>
                    </label>
                    <div class="form-input-group">
                        <svg class="form-input-icon icon" viewBox="0 0 24 24">
                            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                            <path d="M7 11V7a5 5 0 0110 0v4"/>
                        </svg>
                        <input type="password" 
                               name="password_confirm" 
                               id="mobooking-user-pass-confirm" 
                               class="form-input" 
                               placeholder="Re-enter your password"
                               required />
                    </div>
                </div>

                <div class="form-checkbox-group">
                    <input type="checkbox" 
                           id="mobooking-terms" 
                           class="form-checkbox" 
                           required />
                    <label for="mobooking-terms" class="form-checkbox-label">
                        <?php 
                        printf(
                            esc_html__( 'I agree to the %1$sTerms of Service%2$s and %3$sPrivacy Policy%4$s', 'mobooking' ),
                            '<a href="#" class="auth-link">',
                            '</a>',
                            '<a href="#" class="auth-link">',
                            '</a>'
                        );
                        ?>
                    </label>
                </div>
            </div>

            <!-- Navigation buttons -->
            <div class="wizard-buttons">
                <button type="button" class="btn btn-outline btn-prev" style="display: none;">
                    <?php esc_html_e( 'Previous', 'mobooking' ); ?>
                </button>
                <button type="button" class="btn btn-primary btn-next">
                    <?php esc_html_e( 'Next', 'mobooking' ); ?>
                </button>
                <button type="submit" class="btn btn-primary btn-submit" style="display: none;">
                    <?php esc_html_e( 'Create Account', 'mobooking' ); ?>
                </button>
            </div>

            <?php else : // Worker invitation registration ?>
            
            <div class="form-group">
                <label for="mobooking-user-email" class="form-label">
                    <?php esc_html_e( 'Email Address', 'mobooking' ); ?>
                </label>
                <div class="form-input-group">
                    <svg class="form-input-icon icon" viewBox="0 0 24 24">
                        <path d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                    <input type="email" 
                           name="email" 
                           id="mobooking-user-email" 
                           class="form-input" 
                           value="<?php echo esc_attr( $worker_email ); ?>" 
                           required 
                           <?php if ( $is_invitation && !empty($worker_email) ) echo 'readonly'; ?> />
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
                           name="password" 
                           id="mobooking-user-pass" 
                           class="form-input" 
                           placeholder="Minimum 8 characters"
                           required />
                </div>
            </div>

            <div class="form-group">
                <label for="mobooking-user-pass-confirm" class="form-label">
                    <?php esc_html_e( 'Confirm Password', 'mobooking' ); ?>
                </label>
                <div class="form-input-group">
                    <svg class="form-input-icon icon" viewBox="0 0 24 24">
                        <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                        <path d="M7 11V7a5 5 0 0110 0v4"/>
                    </svg>
                    <input type="password" 
                           name="password_confirm" 
                           id="mobooking-user-pass-confirm" 
                           class="form-input" 
                           placeholder="Re-enter your password"
                           required />
                </div>
            </div>

            <button type="submit" id="mobooking-wp-submit-register" class="btn btn-primary btn-full">
                <?php esc_html_e( 'Complete Registration', 'mobooking' ); ?>
            </button>

            <?php endif; ?>
        </form>

        <div class="auth-footer">
            <p>
                <?php esc_html_e( 'Already have an account?', 'mobooking' ); ?>
                <a href="<?php echo esc_url( home_url( '/login/' ) ); ?>" class="auth-link">
                    <?php esc_html_e( 'Sign in', 'mobooking' ); ?>
                </a>
            </p>
        </div>
    </div>
</div>

<?php wp_footer(); ?>
</body>
</html>
