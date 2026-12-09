// Avisos en español cuando una petición de Livewire falla.
// Sin esto, Livewire muestra un confirm() en inglés al expirar la sesión
// y una ventana con el HTML del error cuando el servidor responde 500.

let sesionExpirada = false;
const enDepuracion = document.documentElement.hasAttribute('data-debug');

function mostrarAviso(mensaje, { recargar = false } = {}) {
    document.querySelector('.aviso-flotante')?.remove();

    const aviso = document.createElement('div');
    aviso.className = 'aviso-flotante';
    aviso.setAttribute('role', 'alert');

    const texto = document.createElement('p');
    texto.textContent = mensaje;
    aviso.append(texto);

    const acciones = document.createElement('div');
    if (recargar) {
        const boton = document.createElement('button');
        boton.type = 'button';
        boton.className = 'aviso-principal';
        boton.textContent = 'Recargar página';
        boton.addEventListener('click', () => location.reload());
        acciones.append(boton);
    }
    const cerrar = document.createElement('button');
    cerrar.type = 'button';
    cerrar.textContent = 'Cerrar';
    cerrar.addEventListener('click', () => aviso.remove());
    acciones.append(cerrar);
    aviso.append(acciones);

    document.body.append(aviso);
    (recargar ? aviso.querySelector('.aviso-principal') : cerrar).focus({ preventScroll: true });
}

document.addEventListener('livewire:init', () => {
    window.Livewire.interceptRequest(({ onError, onFailure }) => {
        onError(({ response, preventDefault }) => {
            if (response.status === 419) {
                preventDefault();
                if (sesionExpirada) return;
                sesionExpirada = true;
                mostrarAviso('Tu sesión expiró por inactividad. Recarga la página para continuar.', { recargar: true });
                return;
            }

            // En local se deja la ventana de Livewire con el detalle del error.
            if (response.status >= 500 && !enDepuracion) {
                preventDefault();
                mostrarAviso(
                    response.status === 503
                        ? 'Estamos haciendo mejoras en el sitio. Inténtalo de nuevo en unos minutos.'
                        : 'No pudimos completar la acción. Inténtalo de nuevo; si sigue fallando, recarga la página.',
                    { recargar: true },
                );
            }
        });

        onFailure(() => {
            mostrarAviso(navigator.onLine === false
                ? 'Parece que no tienes conexión a internet. Revisa tu conexión e inténtalo de nuevo.'
                : 'No pudimos conectar con el servidor. Inténtalo de nuevo en unos segundos.');
        });
    });
});
