jQuery(document).ready(function($) {
    'use strict';

    // Multi-step Registration Wizard
    const RegistrationWizard = {
        currentStep: 1,
        totalSteps: 3,
        formData: {},
        
        init: function() {
            this.cacheElements();
            this.bindEvents();
            this.showStep(1);
            this.updateProgressBar();
        },
        
        cacheElements: function() {
            this.$form = $('#mobooking-register-form');
            this.$messageDiv = $('#mobooking-register-message');
            this.$steps = $('.wizard-step-content');
            this.$stepIndicators = $('.wizard-step');
            this.$progressBar = $('.wizard-progress-bar');
            this.$nextBtn = $('.btn-next');
            this.$prevBtn = $('.btn-prev');
            this.$submitBtn = $('.btn-submit');
            
            // Form fields
            this.$email = $('#mobooking-user-email');
            this.$firstName = $('#mobooking-first-name');
            this.$lastName = $('#mobooking-last-name');
            this.$businessName = $('#mobooking-business-name');
            this.$businessSlug = $('#mobooking-business-slug');
            this.$password = $('#mobooking-user-pass');
            this.$passwordConfirm = $('#mobooking-user-pass-confirm');
            this.$termsCheckbox = $('#mobooking-terms');
        },
        
        bindEvents: function() {
            const self = this;
            
            // Navigation buttons
            this.$nextBtn.on('click', function(e) {
                e.preventDefault();
                self.nextStep();
            });
            
            this.$prevBtn.on('click', function(e) {
                e.preventDefault();
                self.prevStep();
            });
            
            this.$submitBtn.on('click', function(e) {
                e.preventDefault();
                self.submitForm();
            });
            
            // Business name to slug generation
            this.$businessName.on('input', function() {
                self.generateSlug();
            });
            
            // Manual slug editing
            this.$businessSlug.on('input', function() {
                self.validateSlug();
            });
            
            // Password strength checker
            this.$password.on('input', function() {
                self.checkPasswordStrength();
            });
            
            // Real-time validation
            this.$email.on('blur', function() {
                self.validateEmail();
            });
            
            this.$password.on('blur', function() {
                self.validatePasswords();
            });
            
            this.$passwordConfirm.on('blur', function() {
                self.validatePasswords();
            });
        },
        
        showStep: function(step) {
            this.$steps.hide();
            $(`#wizard-step-${step}`).show();
            
            // Update step indicators
            this.$stepIndicators.removeClass('active completed');
            for (let i = 1; i < step; i++) {
                $(`.wizard-step[data-step="${i}"]`).addClass('completed');
            }
            $(`.wizard-step[data-step="${step}"]`).addClass('active');
            
            // Update button visibility
            this.$prevBtn.toggle(step > 1);
            this.$nextBtn.toggle(step < this.totalSteps);
            this.$submitBtn.toggle(step === this.totalSteps);
            
            this.currentStep = step;
            this.updateProgressBar();
        },
        
        updateProgressBar: function() {
            const progress = ((this.currentStep - 1) / (this.totalSteps - 1)) * 100;
            const width = `calc(${progress}% + ${progress === 0 ? 0 : 2}rem)`;
            this.$progressBar.css('width', width);
        },
        
        nextStep: function() {
            if (this.validateCurrentStep()) {
                this.saveStepData();
                if (this.currentStep < this.totalSteps) {
                    this.showStep(this.currentStep + 1);
                }
            }
        },
        
        prevStep: function() {
            if (this.currentStep > 1) {
                this.showStep(this.currentStep - 1);
            }
        },
        
        validateCurrentStep: function() {
            this.clearMessages();
            
            switch (this.currentStep) {
                case 1:
                    return this.validateStep1();
                case 2:
                    return this.validateStep2();
                case 3:
                    return this.validateStep3();
                default:
                    return true;
            }
        },
        
        validateStep1: function() {
            let isValid = true;
            
            // Email validation
            if (!this.validateEmail()) {
                isValid = false;
            }
            
            // Name validation
            if (!this.$firstName.val().trim()) {
                this.showFieldError(this.$firstName, 'First name is required.');
                isValid = false;
            }
            
            if (!this.$lastName.val().trim()) {
                this.showFieldError(this.$lastName, 'Last name is required.');
                isValid = false;
            }
            
            return isValid;
        },
        
        validateStep2: function() {
            let isValid = true;
            
            // Business name validation
            if (!this.$businessName.val().trim()) {
                this.showFieldError(this.$businessName, 'Business name is required.');
                isValid = false;
            }
            
            // Business slug validation
            if (!this.$businessSlug.val().trim()) {
                this.showFieldError(this.$businessSlug, 'Business URL is required.');
                isValid = false;
            } else if (!this.validateSlug()) {
                isValid = false;
            }
            
            return isValid;
        },
        
        validateStep3: function() {
            let isValid = true;
            
            // Password validation
            if (!this.validatePasswords()) {
                isValid = false;
            }
            
            // Terms acceptance
            if (!this.$termsCheckbox.is(':checked')) {
                this.showFieldError(this.$termsCheckbox, 'You must accept the terms and conditions.');
                isValid = false;
            }
            
            return isValid;
        },
        
        validateEmail: function() {
            const email = this.$email.val().trim();
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            
            if (!email) {
                this.showFieldError(this.$email, 'Email is required.');
                return false;
            }
            
            if (!emailRegex.test(email)) {
                this.showFieldError(this.$email, 'Please enter a valid email address.');
                return false;
            }
            
            this.clearFieldError(this.$email);
            return true;
        },
        
        validatePasswords: function() {
            const password = this.$password.val();
            const passwordConfirm = this.$passwordConfirm.val();
            let isValid = true;
            
            if (!password) {
                this.showFieldError(this.$password, 'Password is required.');
                isValid = false;
            } else if (password.length < 8) {
                this.showFieldError(this.$password, 'Password must be at least 8 characters long.');
                isValid = false;
            } else {
                this.clearFieldError(this.$password);
            }
            
            if (!passwordConfirm) {
                this.showFieldError(this.$passwordConfirm, 'Please confirm your password.');
                isValid = false;
            } else if (password !== passwordConfirm) {
                this.showFieldError(this.$passwordConfirm, 'Passwords do not match.');
                isValid = false;
            } else {
                this.clearFieldError(this.$passwordConfirm);
            }
            
            return isValid;
        },
        
        generateSlug: function() {
            const businessName = this.$businessName.val().trim();
            if (businessName) {
                const slug = businessName
                    .toLowerCase()
                    .replace(/[^a-z0-9]+/g, '-')
                    .replace(/^-+|-+$/g, '');
                
                this.$businessSlug.val(slug);
                this.updateSlugPreview(slug);
                this.validateSlug();
            }
        },
        
        validateSlug: function() {
            const slug = this.$businessSlug.val().trim();
            const slugRegex = /^[a-z0-9]+(-[a-z0-9]+)*$/;
            
            if (!slug) {
                this.showFieldError(this.$businessSlug, 'Business URL is required.');
                return false;
            }
            
            if (!slugRegex.test(slug)) {
                this.showFieldError(this.$businessSlug, 'URL can only contain lowercase letters, numbers, and hyphens.');
                return false;
            }
            
            if (slug.length < 3) {
                this.showFieldError(this.$businessSlug, 'URL must be at least 3 characters long.');
                return false;
            }
            
            this.clearFieldError(this.$businessSlug);
            this.updateSlugPreview(slug);
            return true;
        },
        
        updateSlugPreview: function(slug) {
            const $preview = $('#slug-preview-url');
            if ($preview.length) {
                $preview.text(slug);
            }
        },
        
        checkPasswordStrength: function() {
            const password = this.$password.val();
            const $strengthBar = $('.password-strength-bar');
            const $strengthText = $('.password-strength-text');
            
            if (!password) {
                $strengthBar.removeClass('weak medium strong');
                $strengthText.text('');
                return;
            }
            
            let strength = 0;
            
            // Length check
            if (password.length >= 8) strength++;
            if (password.length >= 12) strength++;
            
            // Character variety checks
            if (/[a-z]/.test(password)) strength++;
            if (/[A-Z]/.test(password)) strength++;
            if (/[0-9]/.test(password)) strength++;
            if (/[^a-zA-Z0-9]/.test(password)) strength++;
            
            // Update UI
            $strengthBar.removeClass('weak medium strong');
            if (strength <= 2) {
                $strengthBar.addClass('weak');
                $strengthText.text('Weak password');
            } else if (strength <= 4) {
                $strengthBar.addClass('medium');
                $strengthText.text('Medium strength');
            } else {
                $strengthBar.addClass('strong');
                $strengthText.text('Strong password');
            }
        },
        
        saveStepData: function() {
            switch (this.currentStep) {
                case 1:
                    this.formData.email = this.$email.val().trim();
                    this.formData.firstName = this.$firstName.val().trim();
                    this.formData.lastName = this.$lastName.val().trim();
                    break;
                case 2:
                    this.formData.businessName = this.$businessName.val().trim();
                    this.formData.businessSlug = this.$businessSlug.val().trim();
                    break;
                case 3:
                    this.formData.password = this.$password.val();
                    this.formData.passwordConfirm = this.$passwordConfirm.val();
                    this.formData.termsAccepted = this.$termsCheckbox.is(':checked');
                    break;
            }
        },
        
        submitForm: function() {
            if (!this.validateCurrentStep()) {
                return;
            }
            
            this.saveStepData();
            
            const $submitBtn = this.$submitBtn;
            const originalText = $submitBtn.text();
            
            // Add spinner
            $submitBtn.prop('disabled', true).html('<span class="spinner"></span>Creating your account...');
            
            // Check for invitation fields
            const inviterId = $('#mobooking-inviter-id').val();
            const assignedRole = $('#mobooking-assigned-role').val();
            const invitationToken = $('#mobooking-invitation-token').val();
            
            const ajaxData = {
                action: 'mobooking_register',
                email: this.formData.email,
                password: this.formData.password,
                password_confirm: this.formData.passwordConfirm,
                first_name: this.formData.firstName,
                last_name: this.formData.lastName,
                business_name: this.formData.businessName,
                business_slug: this.formData.businessSlug,
                nonce: mobooking_auth_params.register_nonce
            };
            
            if (inviterId && assignedRole && invitationToken) {
                ajaxData.inviter_id = inviterId;
                ajaxData.role_to_assign = assignedRole;
                ajaxData.invitation_token = invitationToken;
            }
            
            $.ajax({
                type: 'POST',
                url: mobooking_auth_params.ajax_url,
                data: ajaxData,
                dataType: 'json',
                success: (response) => {
                    if (response.success) {
                        this.$messageDiv.removeClass('error').addClass('success').html(response.data.message).show();
                        if (response.data.redirect_url) {
                            setTimeout(() => {
                                window.location.href = response.data.redirect_url;
                            }, 1000);
                        }
                    } else {
                        this.$messageDiv.removeClass('success').addClass('error').html(response.data.message).show();
                        $submitBtn.prop('disabled', false).text(originalText);
                    }
                },
                error: () => {
                    this.$messageDiv.removeClass('success').addClass('error').html('An unexpected error occurred. Please try again.').show();
                    $submitBtn.prop('disabled', false).text(originalText);
                }
            });
        },
        
        showFieldError: function($field, message) {
            $field.addClass('error');
            const $error = $(`<div class="form-error">${message}</div>`);
            $field.closest('.form-group').find('.form-error').remove();
            $field.closest('.form-group').append($error);
        },
        
        clearFieldError: function($field) {
            $field.removeClass('error');
            $field.closest('.form-group').find('.form-error').remove();
        },
        
        clearMessages: function() {
            this.$messageDiv.hide().empty();
        }
    };

    // Enhanced Login Form
    const LoginForm = {
        init: function() {
            this.cacheElements();
            this.bindEvents();
        },
        
        cacheElements: function() {
            this.$form = $('#mobooking-login-form');
            this.$messageDiv = $('#mobooking-login-message');
            this.$email = $('#mobooking-user-login');
            this.$password = $('#mobooking-user-pass');
            this.$rememberMe = $('#mobooking-rememberme');
            this.$submitBtn = $('#mobooking-wp-submit');
        },
        
        bindEvents: function() {
            const self = this;
            
            this.$form.on('submit', function(e) {
                e.preventDefault();
                self.handleSubmit();
            });
            
            // Enter key on password field
            this.$password.on('keypress', function(e) {
                if (e.which === 13) {
                    self.handleSubmit();
                }
            });
        },
        
        handleSubmit: function() {
            this.clearMessages();
            
            if (!this.validate()) {
                return;
            }
            
            const originalText = this.$submitBtn.val();
            this.$submitBtn.prop('disabled', true).val('Logging in...');
            
            const formData = {
                action: 'mobooking_login',
                log: this.$email.val(),
                pwd: this.$password.val(),
                rememberme: this.$rememberMe.is(':checked') ? 'forever' : '',
                nonce: mobooking_auth_params.login_nonce,
            };
            
            $.ajax({
                type: 'POST',
                url: mobooking_auth_params.ajax_url,
                data: formData,
                dataType: 'json',
                success: (response) => {
                    if (response.success) {
                        this.$messageDiv.removeClass('error').addClass('success').html(response.data.message).show();
                        if (response.data.redirect_url) {
                            window.location.href = response.data.redirect_url;
                        }
                    } else {
                        this.$messageDiv.removeClass('success').addClass('error').html(response.data.message).show();
                        this.$submitBtn.prop('disabled', false).val(originalText);
                        
                        // Shake animation on error
                        this.$form.addClass('shake');
                        setTimeout(() => {
                            this.$form.removeClass('shake');
                        }, 500);
                    }
                },
                error: (xhr, status, error) => {
                    this.$messageDiv.removeClass('success').addClass('error').html('An unexpected error occurred. Please try again.').show();
                    this.$submitBtn.prop('disabled', false).val(originalText);
                    console.error("Login error:", status, error, xhr.responseText);
                }
            });
        },
        
        validate: function() {
            let isValid = true;
            
            if (!this.$email.val().trim()) {
                this.showFieldError(this.$email, 'Email is required.');
                isValid = false;
            } else {
                this.clearFieldError(this.$email);
            }
            
            if (!this.$password.val()) {
                this.showFieldError(this.$password, 'Password is required.');
                isValid = false;
            } else {
                this.clearFieldError(this.$password);
            }
            
            return isValid;
        },
        
        showFieldError: function($field, message) {
            $field.addClass('error');
            const $error = $(`<div class="form-error">${message}</div>`);
            $field.closest('.form-group').find('.form-error').remove();
            $field.closest('.form-group').append($error);
        },
        
        clearFieldError: function($field) {
            $field.removeClass('error');
            $field.closest('.form-group').find('.form-error').remove();
        },
        
        clearMessages: function() {
            this.$messageDiv.hide().empty();
        }
    };

    // Initialize based on which form is present
    if ($('#mobooking-register-form').length && $('.wizard-container').length) {
        RegistrationWizard.init();
    } else if ($('#mobooking-login-form').length) {
        LoginForm.init();
    }
    
    // Add shake animation styles
    const style = document.createElement('style');
    style.textContent = `
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            10%, 30%, 50%, 70%, 90% { transform: translateX(-5px); }
            20%, 40%, 60%, 80% { transform: translateX(5px); }
        }
        .shake {
            animation: shake 0.5s ease-in-out;
        }
    `;
    document.head.appendChild(style);
});