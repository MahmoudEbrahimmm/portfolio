/* ==========================================================================
   Mahmoud Ebrahim Portfolio - Core Optimized JavaScript
   ========================================================================== */

(function($) {
    "use strict";

    /* 1. Throttled Navbar & Back-to-Top Scroll Handling (60-120fps performance) */
    var isScrolling = false;
    var $navbar = $(".app-navbar");
    var $backToTop = $('#backToTopBtn');

    function onScrollTick() {
        var top = window.pageYOffset || document.documentElement.scrollTop;

        // Navbar Collapse
        if ($navbar.length) {
            if (top > 40) {
                $navbar.addClass("top-nav-collapse");
            } else {
                $navbar.removeClass("top-nav-collapse");
            }
        }

        // Back to top visibility
        if ($backToTop.length) {
            if (top > 300) {
                $backToTop.addClass('visible');
            } else {
                $backToTop.removeClass('visible');
            }
        }

        isScrolling = false;
    }

    function requestScrollTick() {
        if (!isScrolling) {
            window.requestAnimationFrame(onScrollTick);
            isScrolling = true;
        }
    }

    window.addEventListener('scroll', requestScrollTick, { passive: true });
    window.addEventListener('load', onScrollTick, { passive: true });

    /* 2. Page Smooth Scrolling for local hashes */
    $(function() {
        $(document).on('click', 'a.page-scroll', function(event) {
            var $anchor = $(this);
            var href = $anchor.attr('href');

            if (href) {
                var hashIndex = href.indexOf('#');
                if (hashIndex !== -1) {
                    var hash = href.substring(hashIndex);
                    if ($(hash).length) {
                        event.preventDefault();

                        // Close offcanvas menu on mobile if open
                        $('.offcanvas-collapse').removeClass('open');
                        $('.custom-toggler').removeClass('is-active');
                        $('body').removeClass('nav-open');

                        var targetOffset = $(hash).offset().top - 70;
                        $('html, body').stop(true, true).animate({
                            scrollTop: Math.max(0, targetOffset)
                        }, 480, 'easeInOutCubic');
                    }
                }
            }
        });
    });

    /* 3. Offcanvas Mobile Navigation with Toggler state & outside click */
    function toggleOffcanvas(open) {
        var $offcanvas = $('.offcanvas-collapse');
        var $toggler = $('.custom-toggler');
        var shouldOpen = (typeof open === 'boolean') ? open : !$offcanvas.hasClass('open');

        $offcanvas.toggleClass('open', shouldOpen);
        $toggler.toggleClass('is-active', shouldOpen);
        $('body').toggleClass('nav-open', shouldOpen);
    }

    $('[data-toggle="offcanvas"]').on('click', function(e) {
        e.preventDefault();
        e.stopPropagation();
        toggleOffcanvas();
    });

    // Close when clicking nav items (except dropdown toggle)
    $('.navbar-nav li a:not(.dropdown-toggle), .nav-actions-wrap a:not(.dropdown-toggle)').on('click', function() {
        if ($('.offcanvas-collapse').hasClass('open')) {
            toggleOffcanvas(false);
        }
    });

    // Close when clicking outside offcanvas
    $(document).on('click', function(e) {
        if ($('.offcanvas-collapse').hasClass('open')) {
            if (!$(e.target).closest('.offcanvas-collapse, .custom-toggler').length) {
                toggleOffcanvas(false);
            }
        }
    });

    // Close on Escape key
    $(document).on('keydown', function(e) {
        if (e.key === 'Escape' && $('.offcanvas-collapse').hasClass('open')) {
            toggleOffcanvas(false);
        }
    });

    /* 4. Dropdown Hover on Desktop */
    function toggleDropdown(e) {
        if (window.innerWidth >= 992) {
            var _d = $(e.target).closest('.dropdown'),
                _m = $('.dropdown-menu', _d);
            setTimeout(function() {
                var shouldOpen = e.type !== 'click' && _d.is(':hover');
                _m.toggleClass('show', shouldOpen);
                _d.toggleClass('show', shouldOpen);
                $('[data-toggle="dropdown"]', _d).attr('aria-expanded', shouldOpen);
            }, e.type === 'mouseleave' ? 180 : 0);
        }
    }

    $('body')
        .on('mouseenter mouseleave', '.dropdown', toggleDropdown)
        .on('click', '.dropdown-menu a', toggleDropdown);

    /* 5. Back to Top Button Interaction */
    $('#backToTopBtn').on('click', function(e) {
        e.preventDefault();
        $('html, body').stop(true, true).animate({
            scrollTop: 0
        }, 480, 'easeInOutCubic');
    });

    /* 6. Blur active buttons after click */
    $("a, button").on('mouseup', function() {
        $(this).blur();
    });

})(jQuery);