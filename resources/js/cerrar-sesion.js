// Confirmación antes de cerrar sesión en el panel.
const dialogo = document.getElementById("confirmar-cierre");
const boton = document.querySelector("[data-cerrar-sesion]");

if (dialogo && boton) {
    boton.addEventListener("click", () => dialogo.showModal());
    dialogo.querySelector("[data-cancelar]").addEventListener("click", () => dialogo.close());
    // Clic fuera del recuadro también cancela.
    dialogo.addEventListener("click", (event) => {
        if (event.target === dialogo) dialogo.close();
    });
}
