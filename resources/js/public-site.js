// En escritorio el menú está siempre visible; en pantallas angostas se abre con el botón.
export function initializePublicNavigation() {
    const header = document.querySelector('#site-header');
    const menu = document.querySelector('#main-menu');
    const toggle = document.querySelector('#menu-toggle');
    if (!header || !menu || !toggle) return;

    const escritorio = matchMedia('(min-width: 1024px)');

    function setOpen(open) {
        header.classList.toggle('navigation-open', open);
        menu.inert = !open && !escritorio.matches;
        toggle.setAttribute('aria-expanded', String(open));
        toggle.setAttribute('aria-label', open ? 'Cerrar menú' : 'Abrir menú');
    }

    toggle.addEventListener('click', () => setOpen(toggle.getAttribute('aria-expanded') !== 'true'));
    menu.addEventListener('click', (event) => event.target.closest('a') && setOpen(false));
    document.addEventListener('keydown', (event) => event.key === 'Escape' && setOpen(false));
    escritorio.addEventListener('change', () => setOpen(false));
    setOpen(false);
}

export function initializePublicContact() {
    const button = document.querySelector('.floating-whatsapp-button');
    const hint = document.querySelector('#floating-whatsapp-status');
    if (button && hint) button.addEventListener('click', () => { hint.hidden = !hint.hidden; });

    document.querySelectorAll('[data-aviso]').forEach((boton) => boton.addEventListener('click', () => {
        const aviso = document.getElementById(boton.dataset.aviso);
        aviso.hidden = !aviso.hidden;
    }));
}

initializePublicNavigation();
initializePublicContact();
