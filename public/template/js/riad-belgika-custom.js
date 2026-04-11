document.addEventListener('DOMContentLoaded', function () {
    var header = document.querySelector('.rb-header');
    var root = document.documentElement;
    var mobilePanel = document.querySelector('[data-rb-mobile-panel]');
    var openButton = document.querySelector('[data-rb-mobile-open]');
    var closeButton = document.querySelector('[data-rb-mobile-close]');
    var themeToggles = document.querySelectorAll('[data-rb-theme-toggle]');
    var hero = document.querySelector('.rb-hero');
    var revealItems = document.querySelectorAll('.rb-reveal');

    var setTheme = function (theme) {
        root.setAttribute('data-theme', theme);

        try {
            localStorage.setItem('rb-theme', theme);
        } catch (error) {
            // Ignore storage failures.
        }
    };

    themeToggles.forEach(function (toggle) {
        toggle.addEventListener('click', function () {
            var nextTheme = root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
            setTheme(nextTheme);
        });
    });

    if (header) {
        var syncHeader = function () {
            header.classList.toggle('is-scrolled', window.scrollY > 20);
        };

        syncHeader();
        window.addEventListener('scroll', syncHeader, { passive: true });
    }

    if (hero) {
        window.addEventListener('scroll', function () {
            var offset = window.scrollY * 0.35;
            hero.style.backgroundPosition = 'center calc(50% + ' + offset + 'px)';
        }, { passive: true });
    }

    if (revealItems.length) {
        var revealOnScroll = function () {
            revealItems.forEach(function (item) {
                var rect = item.getBoundingClientRect();

                if (rect.top < window.innerHeight - 24) {
                    item.classList.add('is-visible');
                }
            });
        };

        revealOnScroll();
        window.addEventListener('scroll', revealOnScroll, { passive: true });
    }

    var roomGalleryCards = document.querySelectorAll('.rb-room-gallery-card');

    if (roomGalleryCards.length && 'IntersectionObserver' in window) {
        var roomObserver = new IntersectionObserver(function (entries, observer) {
            entries.forEach(function (entry) {
                if (!entry.isIntersecting) {
                    return;
                }

                entry.target.classList.add('is-visible');
                observer.unobserve(entry.target);
            });
        }, {
            threshold: 0.15
        });

        roomGalleryCards.forEach(function (card) {
            roomObserver.observe(card);
        });
    } else if (roomGalleryCards.length) {
        roomGalleryCards.forEach(function (card) {
            card.classList.add('is-visible');
        });
    }

    var reservationForm = document.querySelector('.rb-reservation__form');

    if (reservationForm) {
        var reservationFields = reservationForm.querySelectorAll('input, textarea');

        reservationFields.forEach(function (field) {
            field.addEventListener('input', function () {
                field.classList.remove('is-invalid');
            });
        });
    }

    if (window.jQuery && jQuery.fn.owlCarousel) {
        jQuery('.rb-exp-section__carousel').each(function () {
            var $carousel = jQuery(this);

            if ($carousel.hasClass('owl-loaded')) {
                return;
            }

            $carousel.owlCarousel({
                items: 3,
                margin: 34,
                loop: $carousel.children().length > 3,
                nav: true,
                dots: true,
                smartSpeed: 700,
                navText: ['<span aria-hidden="true">‹</span>', '<span aria-hidden="true">›</span>'],
                responsive: {
                    0: {
                        items: 1,
                        margin: 20
                    },
                    768: {
                        items: 2,
                        margin: 24
                    },
                    992: {
                        items: 3,
                        margin: 34
                    }
                }
            });
        });
    }

    if (!mobilePanel || !openButton || !closeButton) {
        return;
    }

    var closePanel = function () {
        mobilePanel.classList.remove('is-open');
        document.body.style.overflow = '';
    };

    openButton.addEventListener('click', function () {
        mobilePanel.classList.add('is-open');
        document.body.style.overflow = 'hidden';
    });

    closeButton.addEventListener('click', closePanel);

    mobilePanel.addEventListener('click', function (event) {
        if (event.target === mobilePanel) {
            closePanel();
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            closePanel();
        }
    });
});
