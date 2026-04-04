(() => {
    if (window.__RB_SITE_INIT__) return;
    window.__RB_SITE_INIT__ = true;

    const MOBILE_BREAKPOINT = 991;

    const qs = (selector, scope = document) => scope.querySelector(selector);
    const qsa = (selector, scope = document) => Array.from(scope.querySelectorAll(selector));

    const setAriaExpanded = (element, value) => {
        if (element) {
            element.setAttribute('aria-expanded', value ? 'true' : 'false');
        }
    };

    document.addEventListener('DOMContentLoaded', () => {
        const body = document.body;

        const header = qs('#siteHeader');
        const toggle = qs('#siteToggle');
        const menu = qs('#siteMenu');
        const homeHero = qs('.home-hero');
        const heroScrollButton = qs('.home-hero__scroll');

        const dropdownItems = qsa('.has-dropdown');
        const revealElements = qsa('.js-reveal');

        /* =========================
           HEADER SCROLL
        ========================= */
        const updateHeaderState = () => {
            if (!header) return;

            const shouldBeScrolled = !homeHero || window.scrollY > 40;
            header.classList.toggle('is-scrolled', shouldBeScrolled);
        };

        /* =========================
           MOBILE MENU
        ========================= */
        const closeDropdowns = (exceptItem = null) => {
            dropdownItems.forEach((item) => {
                if (exceptItem && item === exceptItem) return;

                item.classList.remove('is-open');

                const button = qs('.dropdown-toggle', item);
                setAriaExpanded(button, false);
            });
        };

        const openMobileMenu = () => {
            if (!menu || !toggle) return;

            menu.classList.add('is-open');
            toggle.classList.add('is-open');
            body.classList.add('menu-open');

            setAriaExpanded(toggle, true);
        };

        const closeMobileMenu = () => {
            if (!menu || !toggle) return;

            menu.classList.remove('is-open');
            toggle.classList.remove('is-open');
            body.classList.remove('menu-open');

            setAriaExpanded(toggle, false);
            closeDropdowns();
        };

        const toggleMobileMenu = () => {
            if (!menu || !toggle) return;

            const isOpen = menu.classList.contains('is-open');

            if (isOpen) {
                closeMobileMenu();
            } else {
                openMobileMenu();
            }
        };

        if (toggle && menu) {
            toggle.addEventListener('click', toggleMobileMenu);
        }

        /* =========================
           MOBILE DROPDOWNS
        ========================= */
        dropdownItems.forEach((item) => {
            const button = qs('.dropdown-toggle', item);

            if (!button) return;

            button.addEventListener('click', (event) => {
                if (window.innerWidth > MOBILE_BREAKPOINT) return;

                event.preventDefault();

                const isOpen = item.classList.contains('is-open');

                closeDropdowns(item);

                item.classList.toggle('is-open', !isOpen);
                setAriaExpanded(button, !isOpen);
            });
        });

        /* =========================
           CLOSE MOBILE MENU ON LINK CLICK
        ========================= */
        if (menu) {
            qsa('a', menu).forEach((link) => {
                link.addEventListener('click', () => {
                    if (window.innerWidth <= MOBILE_BREAKPOINT) {
                        closeMobileMenu();
                    }
                });
            });
        }

        /* =========================
           OUTSIDE CLICK
        ========================= */
        document.addEventListener('click', (event) => {
            if (window.innerWidth > MOBILE_BREAKPOINT) return;
            if (!menu || !toggle) return;

            const insideMenu = event.target.closest('#siteMenu');
            const insideToggle = event.target.closest('#siteToggle');

            if (!insideMenu && !insideToggle) {
                closeMobileMenu();
            }
        });

        /* =========================
           ESC KEY
        ========================= */
        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                closeMobileMenu();
            }
        });

        /* =========================
           RESIZE
        ========================= */
        window.addEventListener('resize', () => {
            if (window.innerWidth > MOBILE_BREAKPOINT) {
                closeMobileMenu();
            }

            updateHeaderState();
        });

        /* =========================
           REVEAL ON SCROLL
        ========================= */
        if (revealElements.length) {
            if ('IntersectionObserver' in window) {
                const observer = new IntersectionObserver(
                    (entries) => {
                        entries.forEach((entry) => {
                            if (entry.isIntersecting) {
                                entry.target.classList.add('is-visible');
                                observer.unobserve(entry.target);
                            }
                        });
                    },
                    {
                        threshold: 0.15,
                        rootMargin: '0px 0px -40px 0px',
                    }
                );

                revealElements.forEach((element) => observer.observe(element));
            } else {
                revealElements.forEach((element) => {
                    element.classList.add('is-visible');
                });
            }
        }

        /* =========================
           HERO SCROLL BUTTON
        ========================= */
        if (heroScrollButton) {
            heroScrollButton.addEventListener('click', () => {
                const heroSection = heroScrollButton.closest('.home-hero');
                const nextSection =
                    heroSection?.nextElementSibling ||
                    qs('.page-section, .experiences-section, .reservation-page');

                if (nextSection) {
                    nextSection.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start',
                    });
                }
            });
        }

        /* =========================
           INIT
        ========================= */
        updateHeaderState();
        window.addEventListener('scroll', updateHeaderState, { passive: true });
    });
})();