// Menú hamburguesa del sitio público.
const boton = document.querySelector('[data-menu-boton]');
const menu = document.querySelector('[data-menu]');

if (boton && menu) {
    const abrir = (abierto) => {
        menu.classList.toggle('hidden', !abierto);
        boton.setAttribute('aria-expanded', String(abierto));
    };

    boton.addEventListener('click', () => abrir(boton.getAttribute('aria-expanded') !== 'true'));
    menu.addEventListener('click', (evento) => evento.target.closest('a') && abrir(false));
    document.addEventListener('keydown', (evento) => evento.key === 'Escape' && abrir(false));
}
