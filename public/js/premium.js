(() => {
    const toggle = document.getElementById('premium-menu-toggle');
    const menu = document.getElementById('premium-mobile-menu');
    const proof = document.getElementById('payment-proof');
    const proofSubmit = document.querySelector('[data-proof-submit]');

    if (proof && proofSubmit) {
        const syncProofButton = () => {
            proofSubmit.hidden = proof.files.length === 0;
        };
        proof.addEventListener('change', syncProofButton);
        window.addEventListener('pageshow', syncProofButton);
        syncProofButton();
    }

    if (!toggle || !menu) return;

    function closeMenu(returnFocus = false) {
        toggle.setAttribute('aria-expanded', 'false');
        toggle.setAttribute('aria-label', 'Buka menu');
        toggle.classList.remove('open');
        menu.classList.remove('open');
        menu.inert = true;
        if (returnFocus) toggle.focus();
    }

    toggle.addEventListener('click', () => {
        if (toggle.getAttribute('aria-expanded') === 'true') {
            closeMenu();
            return;
        }
        toggle.setAttribute('aria-expanded', 'true');
        toggle.setAttribute('aria-label', 'Tutup menu');
        toggle.classList.add('open');
        menu.classList.add('open');
        menu.inert = false;
    });

    menu.querySelectorAll('a').forEach(link => {
        link.addEventListener('click', () => closeMenu(true));
    });

    document.addEventListener('click', event => {
        if (!toggle.contains(event.target) && !menu.contains(event.target)) {
            closeMenu();
        }
    });

    document.addEventListener('keydown', event => {
        if (event.key === 'Escape' && toggle.getAttribute('aria-expanded') === 'true') {
            closeMenu(true);
        }
    });

    window.matchMedia('(min-width: 901px)').addEventListener('change', event => {
        if (event.matches) closeMenu();
    });

})();
