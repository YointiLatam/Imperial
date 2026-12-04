import './public-site';

// Carrusel de productos similares: 3 por página, con flechas y puntos.
const tarjetas = [...document.querySelectorAll('#similar-products .product-card')];
const nav = document.querySelector('#similar-pagination');
const porPagina = 3;
const paginas = Math.ceil(tarjetas.length / porPagina);
let pagina = 0;

const flecha = (direccion) => {
    const boton = document.createElement('button');
    boton.type = 'button';
    boton.disabled = pagina + direccion < 0 || pagina + direccion >= paginas;
    boton.setAttribute('aria-label', direccion < 0 ? 'Página anterior' : 'Página siguiente');
    boton.innerHTML = `<svg viewBox="0 0 24 24" aria-hidden="true"><path d="${direccion < 0 ? 'm15 5-7 7 7 7' : 'm9 5 7 7-7 7'}"/></svg>`;
    boton.addEventListener('click', () => mostrar(pagina + direccion));
    return boton;
};

function mostrar(nueva) {
    pagina = nueva;
    tarjetas.forEach((tarjeta, i) => { tarjeta.hidden = Math.floor(i / porPagina) !== pagina; });

    const puntos = document.createElement('div');
    puntos.className = 'pagination-dots';
    for (let i = 0; i < paginas; i++) {
        const punto = document.createElement('button');
        punto.type = 'button';
        punto.className = 'pagination-dot';
        punto.setAttribute('aria-label', `Página ${i + 1}`);
        if (i === pagina) punto.setAttribute('aria-current', 'page');
        punto.addEventListener('click', () => mostrar(i));
        puntos.append(punto);
    }
    nav.replaceChildren(flecha(-1), puntos, flecha(1));
}

// Sin productos similares la sección no se muestra.
if (nav) mostrar(0);

// Deslizar en pantallas táctiles.
const lista = document.querySelector('#similar-products');
let inicioX = null;
lista?.addEventListener('touchstart', (e) => { inicioX = e.touches[0].clientX; }, { passive: true });
lista?.addEventListener('touchend', (e) => {
    if (inicioX === null) return;
    const delta = e.changedTouches[0].clientX - inicioX;
    inicioX = null;
    const destino = pagina + (delta < 0 ? 1 : -1);
    if (Math.abs(delta) > 50 && destino >= 0 && destino < paginas) mostrar(destino);
}, { passive: true });
