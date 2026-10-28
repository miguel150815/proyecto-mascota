export function initNavbar() {
    const navbar = document.querySelector('[data-navbar]');
    const toggle = document.querySelector('[data-nav-toggle]');
    const menu = document.querySelector('[data-nav-menu]');

    if (!navbar || !toggle || !menu) {
        return;
    }

    const desktop = window.matchMedia('(min-width: 1120px)');

    const setOpen = (open) => {
        menu.classList.toggle('is-open', open);
        toggle.setAttribute('aria-expanded', String(open));
        toggle.setAttribute('aria-label', open ? 'Cerrar menú de navegación' : 'Abrir menú de navegación');

        if (!open || desktop.matches) {
            document.body.classList.remove('is-locked');
        } else {
            document.body.classList.add('is-locked');
        }
    };

    toggle.addEventListener('click', () => {
        setOpen(toggle.getAttribute('aria-expanded') !== 'true');
    });

    menu.addEventListener('click', (event) => {
        if (event.target.closest('a[href^="#"]') || event.target.closest('[data-modal-target]')) {
            setOpen(false);
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && menu.classList.contains('is-open')) {
            setOpen(false);
            toggle.focus();
        }
    });

    document.addEventListener('click', (event) => {
        if (menu.classList.contains('is-open') && !navbar.contains(event.target)) {
            setOpen(false);
        }
    });

    desktop.addEventListener('change', (event) => {
        if (event.matches) {
            setOpen(false);
        }
    });

    const syncScrolled = () => {
        navbar.classList.toggle('is-scrolled', window.scrollY > 8);
    };

    syncScrolled();
    window.addEventListener('scroll', syncScrolled, { passive: true });

    initScrollSpy();
}

function initScrollSpy() {
    const links = Array.from(document.querySelectorAll('[data-nav-link]'))
        .filter((link) => link.hash && link.hash.length > 1);

    if (links.length === 0 || !('IntersectionObserver' in window)) {
        return;
    }

    const sections = links
        .map((link) => document.getElementById(link.hash.slice(1)))
        .filter(Boolean);

    if (sections.length === 0) {
        return;
    }

    const setActive = (id) => {
        links.forEach((link) => {
            link.classList.toggle('is-active', link.hash === `#${id}`);
        });
    };

    const observer = new IntersectionObserver((entries) => {
        const visible = entries
            .filter((entry) => entry.isIntersecting)
            .sort((a, b) => b.intersectionRatio - a.intersectionRatio);

        if (visible.length > 0) {
            setActive(visible[0].target.id);
        }
    }, {
        rootMargin: '-35% 0px -55% 0px',
        threshold: [0, 0.25, 0.5],
    });

    sections.forEach((section) => observer.observe(section));
}
