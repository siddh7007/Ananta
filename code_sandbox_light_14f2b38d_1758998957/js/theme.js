/**
 * Ananta Cable Solutions Theme JavaScript
 */

(function($) {
    'use strict';

    // Document ready
    $(document).ready(function() {
        initMobileMenu();
        initSmoothScrolling();
        initHeaderScroll();
        initFadeInAnimations();
        initFormValidation();
        initFAQToggle();
        initContactForm();
        initCableConfigurator();
    });

    /**
     * Initialize mobile menu functionality
     */
    function initMobileMenu() {
        $('.mobile-menu-toggle').on('click', function(e) {
            e.preventDefault();
            
            const $navigation = $('.main-navigation');
            const $toggle = $(this);
            
            $navigation.toggleClass('active');
            
            // Update aria-expanded attribute
            const expanded = $navigation.hasClass('active');
            $toggle.attr('aria-expanded', expanded);
            
            // Toggle icon
            const $icon = $toggle.find('i');
            if (expanded) {
                $icon.removeClass('fa-bars').addClass('fa-times');
            } else {
                $icon.removeClass('fa-times').addClass('fa-bars');
            }
        });

        // Close mobile menu when clicking on a link
        $('.main-navigation a').on('click', function() {
            const $navigation = $('.main-navigation');
            const $toggle = $('.mobile-menu-toggle');
            
            if ($navigation.hasClass('active')) {
                $navigation.removeClass('active');
                $toggle.attr('aria-expanded', 'false');
                $toggle.find('i').removeClass('fa-times').addClass('fa-bars');
            }
        });

        // Close mobile menu when clicking outside
        $(document).on('click', function(e) {
            const $navigation = $('.main-navigation');
            const $toggle = $('.mobile-menu-toggle');
            
            if ($navigation.hasClass('active') && 
                !$navigation.is(e.target) && 
                !$navigation.has(e.target).length &&
                !$toggle.is(e.target) && 
                !$toggle.has(e.target).length) {
                
                $navigation.removeClass('active');
                $toggle.attr('aria-expanded', 'false');
                $toggle.find('i').removeClass('fa-times').addClass('fa-bars');
            }
        });
    }

    /**
     * Initialize smooth scrolling for anchor links
     */
    function initSmoothScrolling() {
        $('a[href^="#"]').on('click', function(e) {
            const target = $(this.getAttribute('href'));
            
            if (target.length) {
                e.preventDefault();
                
                const headerHeight = $('.site-header').outerHeight();
                const targetPosition = target.offset().top - headerHeight - 20;
                
                $('html, body').animate({
                    scrollTop: targetPosition
                }, 800, 'easeInOutCubic');
            }
        });
    }

    /**
     * Initialize header scroll effects
     */
    function initHeaderScroll() {
        const $header = $('.site-header');
        let lastScrollTop = 0;
        
        $(window).on('scroll', function() {
            const scrollTop = $(this).scrollTop();
            
            // Add/remove scrolled class
            if (scrollTop > 100) {
                $header.addClass('scrolled');
            } else {
                $header.removeClass('scrolled');
            }
            
            lastScrollTop = scrollTop;
        });
    }

    /**
     * Initialize fade-in animations
     */
    function initFadeInAnimations() {
        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(function(entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        }, {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        });

        // Observe all elements with fade-in class
        document.querySelectorAll('.fade-in').forEach(function(element) {
            observer.observe(element);
        });
    }

    /**
     * Initialize form validation
     */
    function initFormValidation() {
        // Add required field indicators
        $('input[required], textarea[required], select[required]').each(function() {
            const $label = $('label[for="' + this.id + '"]');
            if ($label.length && !$label.find('.required-indicator').length) {
                $label.append(' <span class="required-indicator" style="color: #dc3545;">*</span>');
            }
        });

        // Real-time validation
        $('input, textarea, select').on('blur', function() {
            validateField($(this));
        });

        // Form submission validation
        $('form').on('submit', function(e) {
            const $form = $(this);
            let isValid = true;

            // Validate all required fields
            $form.find('input[required], textarea[required], select[required]').each(function() {
                if (!validateField($(this))) {
                    isValid = false;
                }
            });

            // Validate email fields
            $form.find('input[type="email"]').each(function() {
                if (!validateEmail($(this))) {
                    isValid = false;
                }
            });

            if (!isValid) {
                e.preventDefault();
                
                // Scroll to first error
                const $firstError = $form.find('.field-error').first();
                if ($firstError.length) {
                    $('html, body').animate({
                        scrollTop: $firstError.offset().top - 100
                    }, 500);
                }
            }
        });
    }

    /**
     * Validate individual field
     */
    function validateField($field) {
        const value = $field.val().trim();
        const isRequired = $field.prop('required');
        
        // Clear previous error
        clearFieldError($field);
        
        // Check required fields
        if (isRequired && !value) {
            showFieldError($field, 'This field is required.');
            return false;
        }
        
        // Validate email
        if ($field.attr('type') === 'email' && value) {
            return validateEmail($field);
        }
        
        return true;
    }

    /**
     * Validate email field
     */
    function validateEmail($field) {
        const email = $field.val().trim();
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        
        if (email && !emailRegex.test(email)) {
            showFieldError($field, 'Please enter a valid email address.');
            return false;
        }
        
        clearFieldError($field);
        return true;
    }

    /**
     * Show field error
     */
    function showFieldError($field, message) {
        clearFieldError($field);
        
        $field.addClass('field-error');
        $field.after('<div class="field-error-message" style="color: #dc3545; font-size: 0.875rem; margin-top: 0.25rem;">' + message + '</div>');
    }

    /**
     * Clear field error
     */
    function clearFieldError($field) {
        $field.removeClass('field-error');
        $field.siblings('.field-error-message').remove();
    }

    /**
     * Initialize FAQ toggle functionality
     */
    function initFAQToggle() {
        $('.faq-question').on('click', function() {
            const $question = $(this);
            const $answer = $question.siblings('.faq-answer');
            const $item = $question.parent();
            
            // Toggle current item
            $item.toggleClass('active');
            $answer.slideToggle(300);
            
            // Close other open items (optional - for accordion behavior)
            // $item.siblings().removeClass('active').find('.faq-answer').slideUp(300);
        });
    }

    /**
     * Initialize contact form handling
     */
    function initContactForm() {
        $('.contact-form').on('submit', function(e) {
            e.preventDefault();
            
            const $form = $(this);
            const $submitBtn = $form.find('button[type="submit"]');
            const originalText = $submitBtn.html();
            
            // Show loading state
            $submitBtn.html('<i class="fas fa-spinner fa-spin"></i> Sending...').prop('disabled', true);
            
            // Simulate form submission (replace with actual AJAX call)
            setTimeout(function() {
                // Reset button
                $submitBtn.html(originalText).prop('disabled', false);
                
                // Show success message (you can customize this)
                showNotification('Thank you! Your message has been sent successfully. We will respond within 12 hours.', 'success');
                
                // Reset form
                $form[0].reset();
                
            }, 2000);
        });
    }

    /**
     * Initialize cable configurator functionality
     */
    function initCableConfigurator() {
        // Dynamic form updates
        $('#cable_type').on('change', function() {
            const cableType = $(this).val();
            updateConductorOptions(cableType);
        });
        
        $('#connector_b_type').on('change', function() {
            const connectorType = $(this).val();
            if (connectorType === 'same') {
                // Copy values from connector A
                const $connectorAType = $('#connector_a_type');
                const $connectorAPins = $('#connector_a_pins');
                const $connectorADetails = $('#connector_a_details');
                
                $('#connector_b_pins').val($connectorAPins.val());
                $('#connector_b_details').val($connectorADetails.val());
            }
        });

        // Shielding mutual exclusivity
        $('#shield_none').on('change', function() {
            if ($(this).is(':checked')) {
                $('input[name="shielding[]"]').not(this).prop('checked', false);
            }
        });

        $('input[name="shielding[]"]').not('#shield_none').on('change', function() {
            if ($(this).is(':checked')) {
                $('#shield_none').prop('checked', false);
            }
        });

        // Form progress indicator
        updateFormProgress();
        $('.configure-form input, .configure-form select, .configure-form textarea').on('change', function() {
            updateFormProgress();
        });
    }

    /**
     * Update conductor options based on cable type
     */
    function updateConductorOptions(cableType) {
        const $conductorCount = $('#conductor_count');
        const $wireGauge = $('#wire_gauge');
        
        // Reset and update placeholder/options based on cable type
        switch(cableType) {
            case 'fiber-optic':
                $conductorCount.attr('placeholder', 'Number of fibers (e.g., 12)');
                $wireGauge.prop('disabled', true).val('');
                break;
            case 'coaxial':
                $conductorCount.attr('placeholder', '1 (typically single conductor)').val('1');
                $wireGauge.prop('disabled', false);
                break;
            case 'power':
                $conductorCount.attr('placeholder', 'Number of conductors (e.g., 3)');
                $wireGauge.prop('disabled', false);
                break;
            default:
                $conductorCount.attr('placeholder', 'e.g., 24');
                $wireGauge.prop('disabled', false);
        }
    }

    /**
     * Update form completion progress
     */
    function updateFormProgress() {
        const $form = $('.configure-form');
        const totalFields = $form.find('input[required], select[required], textarea[required]').length;
        const completedFields = $form.find('input[required], select[required], textarea[required]').filter(function() {
            return $(this).val().trim() !== '';
        }).length;
        
        const progress = Math.round((completedFields / totalFields) * 100);
        
        // Update progress indicator (if you want to add one)
        console.log('Form progress:', progress + '%');
    }

    /**
     * Show notification message
     */
    function showNotification(message, type = 'info') {
        const $notification = $('<div class="notification notification-' + type + '">' +
            '<i class="fas fa-' + (type === 'success' ? 'check-circle' : 'info-circle') + '"></i>' +
            '<span>' + message + '</span>' +
            '<button class="notification-close"><i class="fas fa-times"></i></button>' +
        '</div>');
        
        // Add styles
        $notification.css({
            position: 'fixed',
            top: '20px',
            right: '20px',
            backgroundColor: type === 'success' ? '#d4edda' : '#d1ecf1',
            color: type === 'success' ? '#155724' : '#0c5460',
            border: '1px solid ' + (type === 'success' ? '#c3e6cb' : '#bee5eb'),
            borderRadius: '5px',
            padding: '15px 20px',
            maxWidth: '400px',
            zIndex: 9999,
            boxShadow: '0 5px 15px rgba(0,0,0,0.2)',
            display: 'flex',
            alignItems: 'center',
            gap: '10px'
        });
        
        $('body').append($notification);
        
        // Auto-hide after 5 seconds
        setTimeout(function() {
            $notification.fadeOut(300, function() {
                $(this).remove();
            });
        }, 5000);
        
        // Manual close
        $notification.find('.notification-close').on('click', function() {
            $notification.fadeOut(300, function() {
                $(this).remove();
            });
        });
    }

    /**
     * Easing function for smooth animations
     */
    $.easing.easeInOutCubic = function(x, t, b, c, d) {
        if ((t /= d / 2) < 1) return c / 2 * t * t * t + b;
        return c / 2 * ((t -= 2) * t * t + 2) + b;
    };

    /**
     * Initialize counter animations for statistics
     */
    function initCounterAnimations() {
        $('.stat-number').each(function() {
            const $counter = $(this);
            const target = parseInt($counter.text().replace(/[^0-9]/g, ''));
            
            if (target > 0) {
                $counter.text('0');
                
                const observer = new IntersectionObserver(function(entries) {
                    if (entries[0].isIntersecting) {
                        animateCounter($counter, 0, target, 2000);
                        observer.unobserve($counter[0]);
                    }
                });
                
                observer.observe($counter[0]);
            }
        });
    }

    /**
     * Animate counter to target value
     */
    function animateCounter($element, start, end, duration) {
        const startTime = Date.now();
        const originalText = $element.text();
        const suffix = originalText.replace(/[0-9]/g, '');
        
        function updateCounter() {
            const elapsed = Date.now() - startTime;
            const progress = Math.min(elapsed / duration, 1);
            
            // Easing function
            const easeProgress = progress < 0.5 ? 
                2 * progress * progress : 
                1 - Math.pow(-2 * progress + 2, 3) / 2;
            
            const current = Math.floor(start + (end - start) * easeProgress);
            $element.text(current + suffix);
            
            if (progress < 1) {
                requestAnimationFrame(updateCounter);
            }
        }
        
        updateCounter();
    }

    // Initialize counter animations when document is ready
    $(document).ready(function() {
        initCounterAnimations();
    });

})(jQuery);