/**
 * Main JavaScript
 *
 * @package EasySite_Builder
 */

(function($) {
    'use strict';

    var EasySiteBuilder = {
        init: function() {
            this.mobileMenu();
            this.smoothScroll();
            this.handleContactForm();
            this.animateOnScroll();
        },

        mobileMenu: function() {
            $('.mobile-menu-toggle').on('click', function() {
                $(this).toggleClass('active');
                $('.main-navigation ul').slideToggle(300);
            });

            // Close menu when clicking outside
            $(document).on('click', function(e) {
                if (!$(e.target).closest('.site-header').length) {
                    $('.mobile-menu-toggle').removeClass('active');
                    if ($(window).width() <= 768) {
                        $('.main-navigation ul').slideUp(300);
                    }
                }
            });

            // Handle window resize
            $(window).on('resize', function() {
                if ($(window).width() > 768) {
                    $('.main-navigation ul').css('display', '');
                }
            });
        },

        smoothScroll: function() {
            $('a[href^="#"]').on('click', function(e) {
                var target = $(this.hash);
                if (target.length) {
                    e.preventDefault();
                    $('html, body').animate({
                        scrollTop: target.offset().top - 80
                    }, 800);
                }
            });
        },

        handleContactForm: function() {
            $('.esb-contact-form form').on('submit', function(e) {
                e.preventDefault();

                var $form = $(this);
                var formData = $form.serialize();

                $.ajax({
                    url: ajaxurl || '/wp-admin/admin-ajax.php',
                    type: 'POST',
                    data: formData + '&action=esb_contact_form&nonce=' + (esbData?.nonce || ''),
                    beforeSend: function() {
                        $form.find('button[type="submit"]').prop('disabled', true).text('Sending...');
                    },
                    success: function(response) {
                        if (response.success) {
                            alert(response.data.message);
                            $form[0].reset();
                        } else {
                            alert(response.data.message || 'Error sending message');
                        }
                    },
                    error: function() {
                        alert('Error sending message. Please try again.');
                    },
                    complete: function() {
                        $form.find('button[type="submit"]').prop('disabled', false).text('Send Message');
                    }
                });
            });
        },

        animateOnScroll: function() {
            // Add animation to elements when they enter viewport
            var observerOptions = {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            };

            var observer = new IntersectionObserver(function(entries) {
                entries.forEach(function(entry) {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('esb-animated');
                        observer.unobserve(entry.target);
                    }
                });
            }, observerOptions);

            // Observe all blocks
            document.querySelectorAll('.esb-block').forEach(function(block) {
                observer.observe(block);
            });
        }
    };

    // Initialize on document ready
    $(document).ready(function() {
        EasySiteBuilder.init();
    });

})(jQuery);
