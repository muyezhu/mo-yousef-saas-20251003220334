jQuery(document).ready(function ($) {
    'use strict';

    window.mbAuthI18n = window.mbAuthI18n || {};

    const $loginForm = $('#mobooking-login-form');
    const $loginMessage = $('#mobooking-login-message');

    const showLoginMessage = (type, message) => {
        if (!$loginMessage.length) {
            return;
        }
        $loginMessage.removeClass('auth-alert--error auth-alert--success');
        if (!message) {
            $loginMessage.hide().empty();
            return;
        }
        const alertClass = type === 'success' ? 'auth-alert--success' : 'auth-alert--error';
        $loginMessage.addClass(alertClass).html(`<p>${message}</p>`).fadeIn(180);
    };

    if ($loginForm.length) {
        const $loginSubmit = $loginForm.find('button[type="submit"]');
        const defaultLoginLabel = $loginSubmit.text();

        $loginForm.on('submit', function (e) {
            e.preventDefault();
            showLoginMessage('', '');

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
                beforeSend: function () {
                    $loginSubmit.prop('disabled', true).addClass('is-loading').text(mbAuthI18n.loggingIn || 'Logging in...');
                },
                success: function (response) {
                    if (response.success) {
                        showLoginMessage('success', response.data.message);
                        if (response.data.redirect_url) {
                            window.location.href = response.data.redirect_url;
                        }
                    } else if (response && response.data && response.data.message) {
                        showLoginMessage('error', response.data.message);
                        $loginSubmit.prop('disabled', false).removeClass('is-loading').text(defaultLoginLabel);
                    } else {
                        showLoginMessage('error', 'Unable to log in. Please try again.');
                        $loginSubmit.prop('disabled', false).removeClass('is-loading').text(defaultLoginLabel);
                    }
                },
                error: function (xhr, status, error) {
                    console.error('Login error:', status, error, xhr.responseText);
                    showLoginMessage('error', 'An unexpected error occurred. Please try again.');
                    $loginSubmit.prop('disabled', false).removeClass('is-loading').text(defaultLoginLabel);
                }
            });
        });
    }

    const $registerForm = $('#mobooking-register-form');
    const $registerMessage = $('#mobooking-register-message');
    const $stepperItems = $('.auth-stepper__item');
    const $steps = $registerForm.find('.mobooking-step');
    const totalSteps = $steps.length;
    const lastStepIndex = totalSteps > 0 ? totalSteps - 1 : 0;
    let currentStep = 0;

    const showRegisterMessage = (type, message) => {
        if (!$registerMessage.length) {
            return;
        }
        $registerMessage.removeClass('auth-alert--error auth-alert--success');
        if (!message) {
            $registerMessage.hide().empty();
            return;
        }
        const alertClass = type === 'success' ? 'auth-alert--success' : 'auth-alert--error';
        $registerMessage.addClass(alertClass).html(`<p>${message}</p>`).fadeIn(180);
        const offsetTop = $registerMessage.offset() ? $registerMessage.offset().top - 120 : 0;
        if (offsetTop > 0) {
            $('html, body').animate({ scrollTop: offsetTop }, 240);
        }
    };

    const sanitizeSlug = (value) => {
        if (!value) return '';
        return value
            .toString()
            .normalize('NFD').replace(/[\u0300-\u036f]/g, '')
            .toLowerCase()
            .replace(/[^a-z0-9]+/g, '-')
            .replace(/-{2,}/g, '-')
            .replace(/^-+|-+$/g, '');
    };

    const updateStepStates = (targetIndex) => {
        $steps.each(function (index) {
            const $step = $(this);
            $step.toggleClass('is-active', index === targetIndex);
            $step.toggleClass('is-complete', index < targetIndex);
            $step.toggleClass('is-before', index < targetIndex);
        });

        $stepperItems.each(function (index) {
            const $item = $(this);
            $item.toggleClass('is-active', index === targetIndex);
            $item.toggleClass('is-complete', index < targetIndex);
        });

        currentStep = targetIndex;
    };

    const validateEmail = (email) => {
        const pattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return pattern.test(email);
    };

    const validateStep = (index) => {
        if (index === 0) {
            const firstName = $('#mobooking-first-name').val().trim();
            const lastName = $('#mobooking-last-name').val().trim();
            const email = $('#mobooking-user-email').val().trim();

            if (!firstName || !lastName) {
                showRegisterMessage('error', mbAuthI18n.missingPersonal || 'Please add your first and last name.');
                return false;
            }
            if (!email || !validateEmail(email)) {
                showRegisterMessage('error', mbAuthI18n.invalidEmail || 'Enter a valid email address.');
                return false;
            }
        } else if (index === lastStepIndex) {
            const password = $('#mobooking-user-pass').val();
            const passwordConfirm = $('#mobooking-user-pass-confirm').val();

            if (!password || !passwordConfirm) {
                showRegisterMessage('error', mbAuthI18n.missingPassword || 'Password fields cannot be empty.');
                return false;
            }
            if (password !== passwordConfirm) {
                showRegisterMessage('error', mbAuthI18n.passwordMismatch || 'Passwords do not match.');
                return false;
            }
            if (password.length < 8) {
                showRegisterMessage('error', mbAuthI18n.passwordLength || 'Password must be at least 8 characters long.');
                return false;
            }
        } else {
            const $companyField = $('#mobooking-company-name');
            if ($companyField.length) {
                const companyName = $companyField.val().trim();
                let businessSlug = $('#mobooking-business-slug').val().trim();

                if (!companyName) {
                    showRegisterMessage('error', mbAuthI18n.missingCompany || 'Please provide your company name.');
                    return false;
                }

                businessSlug = sanitizeSlug(businessSlug) || sanitizeSlug(companyName);
                $('#mobooking-business-slug').val(businessSlug);

                if (!businessSlug) {
                    showRegisterMessage('error', mbAuthI18n.missingSlug || 'Please choose a business slug.');
                    return false;
                }
            }
        }
        showRegisterMessage('', '');
        return true;
    };

    if ($registerForm.length) {
        const $submitButton = $('#mobooking-wp-submit-register');
        const defaultRegisterLabel = $submitButton.text();
        const $companyInput = $('#mobooking-company-name');
        const $slugInput = $('#mobooking-business-slug');
        const $slugPreview = $('#mobooking-business-slug-preview');
        const bookingBase = ($registerForm.data('booking-base') || '').toString();
        let slugManuallyEdited = false;

        const updateSlugPreview = () => {
            if (!$slugPreview.length) {
                return;
            }
            const slug = $slugInput.val().trim();
            $slugPreview.text(slug ? `${bookingBase}${slug}/` : '');
        };

        if ($companyInput.length) {
            $companyInput.on('input', function () {
                if (!slugManuallyEdited) {
                    const generatedSlug = sanitizeSlug($(this).val());
                    $slugInput.val(generatedSlug);
                    updateSlugPreview();
                }
            });
        }

        if ($slugInput.length) {
            $slugInput.on('input', function () {
                slugManuallyEdited = true;
                const sanitized = sanitizeSlug($(this).val());
                $(this).val(sanitized);
                updateSlugPreview();
            });
            updateSlugPreview();
        }

        $registerForm.on('click', '[data-next]', function () {
            if (validateStep(currentStep)) {
                updateStepStates(Math.min(currentStep + 1, totalSteps - 1));
            }
        });

        $registerForm.on('click', '[data-prev]', function () {
            if (currentStep === 0) {
                return;
            }
            updateStepStates(Math.max(currentStep - 1, 0));
        });

        $registerForm.on('submit', function (e) {
            e.preventDefault();
            if (!validateStep(currentStep)) {
                return;
            }

            showRegisterMessage('', '');

            const formData = {
                action: 'mobooking_register',
                first_name: $('#mobooking-first-name').val().trim(),
                last_name: $('#mobooking-last-name').val().trim(),
                email: $('#mobooking-user-email').val().trim(),
                password: $('#mobooking-user-pass').val(),
                password_confirm: $('#mobooking-user-pass-confirm').val(),
                company_name: $companyInput.length ? $companyInput.val().trim() : '',
                business_slug: $slugInput.length ? $slugInput.val().trim() : '',
                nonce: mobooking_auth_params.register_nonce,
            };

            const inviterId = $('#mobooking-inviter-id').val();
            const assignedRole = $('#mobooking-assigned-role').val();
            const invitationToken = $('#mobooking-invitation-token').val();

            if (inviterId && assignedRole && invitationToken) {
                formData.inviter_id = inviterId;
                formData.role_to_assign = assignedRole;
                formData.invitation_token = invitationToken;
            }

            $.ajax({
                type: 'POST',
                url: mobooking_auth_params.ajax_url,
                data: formData,
                dataType: 'json',
                beforeSend: function () {
                    $submitButton.prop('disabled', true).addClass('is-loading').text(mbAuthI18n.registering || 'Creating account...');
                },
                success: function (response) {
                    if (response.success) {
                        showRegisterMessage('success', response.data.message);
                        if (response.data.redirect_url) {
                            window.location.href = response.data.redirect_url;
                        }
                    } else if (response && response.data && response.data.message) {
                        showRegisterMessage('error', response.data.message);
                        $submitButton.prop('disabled', false).removeClass('is-loading').text(defaultRegisterLabel);
                    } else {
                        showRegisterMessage('error', 'Registration failed. Please try again.');
                        $submitButton.prop('disabled', false).removeClass('is-loading').text(defaultRegisterLabel);
                    }
                },
                error: function () {
                    showRegisterMessage('error', 'An unexpected error occurred. Please try again.');
                    $submitButton.prop('disabled', false).removeClass('is-loading').text(defaultRegisterLabel);
                }
            });
        });
    }
});
