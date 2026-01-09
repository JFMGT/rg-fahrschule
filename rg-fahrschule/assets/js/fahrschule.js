/**
 * RG Fahrschule - Custom JavaScript
 *
 * @package RG_Fahrschule
 * @since 1.0.0
 */

(function($) {
    'use strict';

    $(document).ready(function() {

        /**
         * Smooth Scroll to Anchor Links
         */
        $('a[href^="#"]').on('click', function(e) {
            var target = $(this.getAttribute('href'));
            if (target.length) {
                e.preventDefault();
                $('html, body').stop().animate({
                    scrollTop: target.offset().top - 100
                }, 800);
            }
        });


        /**
         * FAQ Accordion Toggle
         */
        $('.faq-question').on('click', function() {
            var $answer = $(this).next('.faq-answer');
            var $item = $(this).parent('.faq-item');

            // Toggle current item
            $item.toggleClass('active');
            $answer.slideToggle(300);

            // Optional: Close other items (Accordion-Style)
            // $('.faq-item').not($item).removeClass('active').find('.faq-answer').slideUp(300);
        });


        /**
         * Add animation on scroll (optional)
         */
        function checkVisible($element) {
            var elementTop = $element.offset().top;
            var elementBottom = elementTop + $element.outerHeight();
            var viewportTop = $(window).scrollTop();
            var viewportBottom = viewportTop + $(window).height();

            return elementBottom > viewportTop && elementTop < viewportBottom;
        }

        $(window).on('scroll resize', function() {
            $('.stat-number, .course-card, .testimonial-card').each(function() {
                if (checkVisible($(this)) && !$(this).hasClass('animated')) {
                    $(this).addClass('animated');
                }
            });
        });


        /**
         * Number Counter Animation for Statistics
         */
        $('.stat-number').each(function() {
            var $this = $(this);
            var countTo = parseInt($this.text().replace(/\D/g, ''));

            if (countTo > 0) {
                $this.data('count-to', countTo);
                $this.text('0');
            }
        });

        $(window).on('scroll resize', function() {
            $('.stat-number').each(function() {
                var $this = $(this);

                if (checkVisible($this) && !$this.hasClass('counted')) {
                    $this.addClass('counted');
                    var countTo = $this.data('count-to');
                    var suffix = $this.text().replace(/[0-9]/g, ''); // Keep non-numeric chars

                    $({ countNum: 0 }).animate({
                        countNum: countTo
                    }, {
                        duration: 2000,
                        easing: 'swing',
                        step: function() {
                            $this.text(Math.floor(this.countNum) + suffix);
                        },
                        complete: function() {
                            $this.text(countTo + suffix);
                        }
                    });
                }
            });
        });


        /**
         * Mobile Menu Enhancement (if needed)
         */
        $('.mobile-menu-toggle').on('click', function() {
            $(this).toggleClass('active');
            $('.main-navigation').toggleClass('active');
        });


        /**
         * Form Validation Enhancement
         */
        $('form.contact-form').on('submit', function(e) {
            var valid = true;
            var $form = $(this);

            $form.find('input[required], textarea[required]').each(function() {
                if ($(this).val() === '') {
                    $(this).addClass('error');
                    valid = false;
                } else {
                    $(this).removeClass('error');
                }
            });

            // Email validation
            var emailField = $form.find('input[type="email"]');
            if (emailField.length > 0) {
                var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (!emailRegex.test(emailField.val())) {
                    emailField.addClass('error');
                    valid = false;
                }
            }

            if (!valid) {
                e.preventDefault();
                alert('Bitte füllen Sie alle Pflichtfelder korrekt aus.');
            }
        });


        /**
         * Scroll to Top Button (optional)
         */
        var $scrollTop = $('<button class="scroll-to-top" style="display:none;">↑</button>');
        $('body').append($scrollTop);

        $(window).on('scroll', function() {
            if ($(this).scrollTop() > 300) {
                $scrollTop.fadeIn();
            } else {
                $scrollTop.fadeOut();
            }
        });

        $scrollTop.on('click', function() {
            $('html, body').animate({ scrollTop: 0 }, 800);
        });

    });

})(jQuery);
