import './public-site';

// El campo del apoderado solo se pide a menores de edad.
const menor = document.querySelector('#menor-de-edad');
const apoderado = document.querySelector('#campo-apoderado');
menor?.addEventListener('change', () => {
    apoderado.hidden = !menor.checked;
    if (menor.checked) apoderado.querySelector('input').focus();
});

// Con errores, el aviso recibe el foco para que el lector de pantalla lo anuncie.
document.querySelector('#reclamos-errores')?.focus();

document.querySelector('[data-imprimir]')?.addEventListener('click', () => window.print());
