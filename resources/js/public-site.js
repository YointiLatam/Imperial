export function initializePublicNavigation() {
    const header = document.querySelector('#site-header');
    const menu = document.querySelector('#main-menu');
    const toggle = document.querySelector('#menu-toggle');
    if (!header || !menu || !toggle) return;
    function setOpen(open) {
        header.classList.toggle('navigation-open', open);
        if (document.body.classList.contains('product-detail-page')) document.body.classList.toggle('navigation-open', open);
        menu.inert = !open;
        menu.setAttribute('aria-hidden', String(!open));
        toggle.setAttribute('aria-expanded', String(open));
        toggle.setAttribute('aria-label', open ? 'Cerrar menú' : 'Abrir menú');
        try { sessionStorage.setItem('imperial-public-menu-open', String(open)); } catch {}
    }
    toggle.addEventListener('click', () => setOpen(toggle.getAttribute('aria-expanded') !== 'true'));
    try { setOpen(sessionStorage.getItem('imperial-public-menu-open') === 'true'); } catch {}
}
export function initializePublicContact() {
    const button = document.querySelector('.floating-whatsapp-button');
    const hint = document.querySelector('#floating-whatsapp-status');
    if (button && hint) button.addEventListener('click', () => { hint.hidden = !hint.hidden; });
}
initializePublicNavigation();
initializePublicContact();
