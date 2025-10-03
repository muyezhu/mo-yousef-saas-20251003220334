jQuery(document).ready(function($) {
    'use strict';

    const $loginForm = $('#mobooking-login-form');
    const $messageDiv = $('#mobooking-login-message');

    if ($loginForm.length) {
        $loginForm.on('submit', function(e) {
            e.preventDefault();
            $messageDiv.hide().removeClass('error success').empty();

            const formData = {
                action: 'mobooking_login',
                log: $('#mobooking-user-login').val(),
                pwd: $('#mobooking-user-pass').val(),
                rememberme: $('#mobooking-rememberme').is(':checked') ? 'forever' : '',
                nonce: mobooking_auth_params.login_nonce,
            };

            $.ajax({
                type: 'POST',
                url: mobooking_auth_params.ajax_url,
                data: formData,
                dataType: 'json',
                beforeSend: function() {
                    $loginForm.find('input[type="submit"]').prop('disabled', true).val('Logging in...');
                },
                success: function(response) {
                    if (response.success) {
                        $messageDiv.addClass('success').html(response.data.message).show();
                        if (response.data.redirect_url) {
                            window.location.href = response.data.redirect_url;
                        }
                    } else {
                        $messageDiv.addClass('error').html(response.data.message).show();
                        $loginForm.find('input[type="submit"]').prop('disabled', false).val('Log In');
                    }
                },
                error: function(xhr, status, error) {
                    $messageDiv.addClass('error').html('An unexpected error occurred. Please try again.').show();
                    $loginForm.find('input[type="submit"]').prop('disabled', false).val('Log In');
                    console.error("Login error:", status, error, xhr.responseText);
                }
            });
        });
    }

    const $registerForm = $('#mobooking-register-form');
    const $registerMessageDiv = $('#mobooking-register-message');

    if ($registerForm.length) {
        // Multi-step form logic
        if ($registerForm.find('.progress-bar').length) {
            let currentStep = 1;
            const $formSteps = $registerForm.find('.form-step');
            const $progressSteps = $registerForm.find('.progress-step');

            const showStep = (step) => {
                $formSteps.removeClass('active').hide();
                $formSteps.filter(`[data-step="${step}"]`).addClass('active').show();
                $progressSteps.removeClass('active');
                $progressSteps.filter(`[data-step="${step}"]`).addClass('active');
            };

            $registerForm.find('.next-btn').on('click', function() {
                let isValid = true;
                $formSteps.filter(`[data-step="${currentStep}"]`).find('input[required]').each(function() {
                    if (!$(this).val()) {
                        isValid = false;
                        $registerMessageDiv.addClass('error').html('Please fill out all required fields.').show();
                        return false;
                    }
                });

                if (isValid) {
                    $registerMessageDiv.hide().empty();
                    currentStep++;
                    if (currentStep <= $formSteps.length) {
                        showStep(currentStep);
                    }
                }
            });

            $registerForm.find('.back-btn').on('click', function() {
                currentStep--;
                if (currentStep >= 1) {
                    showStep(currentStep);
                }
            });
        }

        // Form submission logic (handles both single-step and multi-step)
        $registerForm.on('submit', function(e) {
            e.preventDefault();
            $registerMessageDiv.hide().removeClass('error success').empty();

            const password = $('#mobooking-user-pass').val();
            const passwordConfirm = $('#mobooking-user-pass-confirm').val();

            if (password !== passwordConfirm) {
                $registerMessageDiv.addClass('error').html('Passwords do not match.').show();
                return;
            }
            if (password.length < 8) {
                $registerMessageDiv.addClass('error').html('Password must be at least 8 characters long.').show();
                return;
            }

            const formData = {
                action: 'mobooking_register',
                email: $('#mobooking-user-email').val(),
                password: password,
                password_confirm: passwordConfirm,
                first_name: $('#mobooking-first-name').val(),
                last_name: $('#mobooking-last-name').val(),
                company_name: $('#mobooking-company-name').val(),
                nonce: mobooking_auth_params.register_nonce
            };

            const inviterId = $('#mobooking-inviter-id').val();
            if (inviterId) {
                formData.inviter_id = inviterId;
                formData.role_to_assign = $('#mobooking-assigned-role').val();
                formData.invitation_token = $('#mobooking-invitation-token').val();
            }

            $.ajax({
                type: 'POST',
                url: mobooking_auth_params.ajax_url,
                data: formData,
                dataType: 'json',
                beforeSend: function() {
                    $registerForm.find('input[type="submit"]').prop('disabled', true).val('Registering...');
                },
                success: function(response) {
                    if (response.success) {
                        $registerMessageDiv.addClass('success').html(response.data.message).show();
                        if (response.data.redirect_url) {
                            window.location.href = response.data.redirect_url;
                        }
                    } else {
                        $registerMessageDiv.addClass('error').html(response.data.message).show();
                        $registerForm.find('input[type="submit"]').prop('disabled', false).val('Register');
                    }
                },
                error: function() {
                    $registerMessageDiv.addClass('error').html('An unexpected error occurred. Please try again.').show();
                    $registerForm.find('input[type="submit"]').prop('disabled', false).val('Register');
                }
            });
        });
    }
});