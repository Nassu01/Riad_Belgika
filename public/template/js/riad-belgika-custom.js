document.addEventListener('DOMContentLoaded', function () {
    var header = document.querySelector('.rb-header');
    var mobilePanel = document.querySelector('[data-rb-mobile-panel]');
    var openButton = document.querySelector('[data-rb-mobile-open]');
    var closeButton = document.querySelector('[data-rb-mobile-close]');
    var hero = document.querySelector('.rb-hero');
    var revealItems = document.querySelectorAll('.rb-reveal');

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

                if (rect.top < window.innerHeight - 80) {
                    item.classList.add('is-visible');
                }
            });
        };

        revealOnScroll();
        window.addEventListener('scroll', revealOnScroll, { passive: true });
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
