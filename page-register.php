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
    $invitation_token = sanitize_text_field( wp_unslash( $_GET['invitation_token'] ) );
    if ( ! empty( $invitation_token ) ) {
        $transient_key = 'mobooking_invitation_' . $invitation_token;
        $invitation_data = get_transient( $transient_key );

        if (
            $invitation_data &&
            is_array( $invitation_data ) &&
            isset( $invitation_data['worker_email'], $invitation_data['assigned_role'], $invitation_data['inviter_id'] )
        ) {
            $worker_email   = sanitize_email( $invitation_data['worker_email'] );
            $assigned_role  = sanitize_text_field( $invitation_data['assigned_role'] );
            $inviter_id     = absint( $invitation_data['inviter_id'] );
            $is_invitation  = true;

            $inviter_user         = get_userdata( $inviter_id );
            $inviter_display_name = $inviter_user ? $inviter_user->display_name : __( 'their business', 'mobooking' );

            $invitation_message = sprintf(
                esc_html__( 'You have been invited to join %s. Complete your profile to get started.', 'mobooking' ),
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

$step_blueprints = $is_invitation
    ? [
        [
            'title'       => __( 'Personal details', 'mobooking' ),
            'description' => __( 'Introduce yourself to your team.', 'mobooking' ),
        ],
        [
            'title'       => __( 'Secure access', 'mobooking' ),
            'description' => __( 'Create a strong password for your account.', 'mobooking' ),
        ],
    ]
    : [
        [
            'title'       => __( 'Personal details', 'mobooking' ),
            'description' => __( 'Tell us who we will be working with.', 'mobooking' ),
        ],
        [
            'title'       => __( 'Business profile', 'mobooking' ),
            'description' => __( 'Name your company and customize your business slug.', 'mobooking' ),
        ],
        [
            'title'       => __( 'Secure access', 'mobooking' ),
            'description' => __( 'Set up a strong password to protect your account.', 'mobooking' ),
        ],
    ];

$booking_base_url = trailingslashit( home_url( '/bookings' ) );
?>

<main id="main" class="site-main auth-shell">
    <div class="auth-grid">
        <div class="auth-panel auth-panel__accent">
            <div class="auth-panel__inner">
                <span class="auth-badge"><?php esc_html_e( 'MoBooking', 'mobooking' ); ?></span>
                <h1 class="auth-heading"><?php esc_html_e( 'Create your business workspace.', 'mobooking' ); ?></h1>
                <p class="auth-description">
                    <?php esc_html_e( 'Set up your account in a few guided steps. You will be ready to accept bookings and collaborate with your team in minutes.', 'mobooking' ); ?>
                </p>
                <ul class="auth-highlights" role="list">
                    <li><?php esc_html_e( 'Customize your booking experience', 'mobooking' ); ?></li>
                    <li><?php esc_html_e( 'Invite team members with dedicated roles', 'mobooking' ); ?></li>
                    <li><?php esc_html_e( 'Streamline scheduling and customer messaging', 'mobooking' ); ?></li>
                </ul>
            </div>
        </div>
        <div class="auth-panel auth-panel__form">
            <div class="auth-card" data-surface>
                <div class="auth-card__header">
                    <h2 class="auth-card__title">
                        <?php echo $is_invitation ? esc_html__( 'Complete your registration', 'mobooking' ) : esc_html__( 'Register your business', 'mobooking' ); ?>
                    </h2>
                    <p class="auth-card__subtitle">
                        <?php
                        if ( $is_invitation ) {
                            esc_html_e( 'Follow the steps to activate your worker account.', 'mobooking' );
                        } else {
                            esc_html_e( 'We will walk you through the essentials in just a moment.', 'mobooking' );
                        }
                        ?>
                    </p>
                </div>

                <ol class="auth-stepper" role="list">
                    <?php foreach ( $step_blueprints as $index => $step ) : ?>
                        <li class="auth-stepper__item<?php echo 0 === $index ? ' is-active' : ''; ?>" data-step="<?php echo esc_attr( $index + 1 ); ?>">
                            <span class="auth-stepper__index"><?php echo esc_html( $index + 1 ); ?></span>
                            <div class="auth-stepper__copy">
                                <span class="auth-stepper__title"><?php echo esc_html( $step['title'] ); ?></span>
                                <span class="auth-stepper__description"><?php echo esc_html( $step['description'] ); ?></span>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ol>

                <?php if ( ! empty( $invitation_error ) ) : ?>
                    <div class="auth-alert auth-alert--error"><p><?php echo esc_html( $invitation_error ); ?></p></div>
                <?php endif; ?>

                <?php if ( ! empty( $invitation_message ) ) : ?>
                    <div class="auth-alert auth-alert--success"><p><?php echo esc_html( $invitation_message ); ?></p></div>
                <?php endif; ?>

                <form
                    id="mobooking-register-form"
                    class="auth-form auth-form--wizard"
                    novalidate
                    data-booking-base="<?php echo esc_url( $booking_base_url ); ?>"
                    <?php echo $is_invitation ? 'data-has-invitation="true"' : ''; ?>
                >
                    <?php if ( $is_invitation && $invitation_token ) : ?>
                        <input type="hidden" name="inviter_id" id="mobooking-inviter-id" value="<?php echo esc_attr( $inviter_id ); ?>" />
                        <input type="hidden" name="assigned_role" id="mobooking-assigned-role" value="<?php echo esc_attr( $assigned_role ); ?>" />
                        <input type="hidden" name="invitation_token" id="mobooking-invitation-token" value="<?php echo esc_attr( $invitation_token ); ?>" />
                    <?php endif; ?>

                    <section class="mobooking-step is-active" data-step="1">
                        <header class="mobooking-step__header">
                            <h3><?php esc_html_e( 'Personal information', 'mobooking' ); ?></h3>
                            <p><?php esc_html_e( 'We will use these details to personalize your experience.', 'mobooking' ); ?></p>
                        </header>
                        <div class="auth-field-grid">
                            <div class="auth-field">
                                <label for="mobooking-first-name" class="auth-label"><?php esc_html_e( 'First name', 'mobooking' ); ?></label>
                                <input type="text" id="mobooking-first-name" name="first_name" class="auth-input" autocomplete="given-name" required />
                            </div>
                            <div class="auth-field">
                                <label for="mobooking-last-name" class="auth-label"><?php esc_html_e( 'Last name', 'mobooking' ); ?></label>
                                <input type="text" id="mobooking-last-name" name="last_name" class="auth-input" autocomplete="family-name" required />
                            </div>
                        </div>
                        <div class="auth-field">
                            <label for="mobooking-user-email" class="auth-label"><?php esc_html_e( 'Work email', 'mobooking' ); ?></label>
                            <input type="email" name="email" id="mobooking-user-email" class="auth-input" value="<?php echo esc_attr( $worker_email ); ?>" autocomplete="email" required <?php echo ( $is_invitation && ! empty( $worker_email ) ) ? 'readonly' : ''; ?> />
                        </div>
                        <div class="auth-navigation">
                            <button type="button" class="auth-button auth-button--primary" data-next>
                                <?php esc_html_e( 'Continue', 'mobooking' ); ?>
                            </button>
                        </div>
                    </section>

                    <?php if ( ! $is_invitation ) : ?>
                        <section class="mobooking-step" data-step="2">
                            <header class="mobooking-step__header">
                                <h3><?php esc_html_e( 'Business details', 'mobooking' ); ?></h3>
                                <p><?php esc_html_e( 'Choose how your company is presented to clients.', 'mobooking' ); ?></p>
                            </header>
                            <div class="auth-field">
                                <label for="mobooking-company-name" class="auth-label"><?php esc_html_e( 'Company name', 'mobooking' ); ?></label>
                                <input type="text" id="mobooking-company-name" name="company_name" class="auth-input" autocomplete="organization" required />
                            </div>
                            <div class="auth-field">
                                <label for="mobooking-business-slug" class="auth-label">
                                    <?php esc_html_e( 'Business slug', 'mobooking' ); ?>
                                    <span class="auth-label__hint"><?php esc_html_e( 'This creates your public booking link.', 'mobooking' ); ?></span>
                                </label>
                                <input type="text" id="mobooking-business-slug" name="business_slug" class="auth-input" inputmode="text" pattern="[a-z0-9\-]+" />
                                <p class="auth-hint">
                                    <?php esc_html_e( 'Preview:', 'mobooking' ); ?>
                                    <span id="mobooking-business-slug-preview" class="auth-hint__value"></span>
                                </p>
                            </div>
                            <div class="auth-navigation">
                                <button type="button" class="auth-button auth-button--ghost" data-prev>
                                    <?php esc_html_e( 'Back', 'mobooking' ); ?>
                                </button>
                                <button type="button" class="auth-button auth-button--primary" data-next>
                                    <?php esc_html_e( 'Continue', 'mobooking' ); ?>
                                </button>
                            </div>
                        </section>
                    <?php endif; ?>

                    <section class="mobooking-step" data-step="<?php echo esc_attr( $is_invitation ? 2 : 3 ); ?>">
                        <header class="mobooking-step__header">
                            <h3><?php esc_html_e( 'Security', 'mobooking' ); ?></h3>
                            <p><?php esc_html_e( 'Use at least 8 characters with a mix of letters, numbers, or symbols.', 'mobooking' ); ?></p>
                        </header>
                        <div class="auth-field">
                            <label for="mobooking-user-pass" class="auth-label"><?php esc_html_e( 'Password', 'mobooking' ); ?></label>
                            <input type="password" name="password" id="mobooking-user-pass" class="auth-input" autocomplete="new-password" required />
                        </div>
                        <div class="auth-field">
                            <label for="mobooking-user-pass-confirm" class="auth-label"><?php esc_html_e( 'Confirm password', 'mobooking' ); ?></label>
                            <input type="password" name="password_confirm" id="mobooking-user-pass-confirm" class="auth-input" autocomplete="new-password" required />
                        </div>
                        <div class="auth-navigation">
                            <button type="button" class="auth-button auth-button--ghost" data-prev>
                                <?php esc_html_e( 'Back', 'mobooking' ); ?>
                            </button>
                            <button type="submit" name="wp-submit" id="mobooking-wp-submit-register" class="auth-button auth-button--primary">
                                <?php esc_html_e( 'Create account', 'mobooking' ); ?>
                            </button>
                        </div>
                    </section>

                    <div id="mobooking-register-message" class="auth-alert" role="alert" aria-live="polite"></div>
                </form>

                <div class="auth-footer">
                    <span><?php esc_html_e( 'Already have an account?', 'mobooking' ); ?></span>
                    <a class="auth-link" href="<?php echo esc_url( home_url( '/login/' ) ); ?>"><?php esc_html_e( 'Log in instead', 'mobooking' ); ?></a>
                </div>
            </div>
        </div>
    </div>
</main>

<?php
get_footer();
