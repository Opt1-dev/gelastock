/**
 * GelaStock · Comportamiento común a todas las páginas.
 */
document.addEventListener('submit', (event) => {
    // Formularios con confirmación: <form data-confirm="¿Seguro?">
    const message = event.target.dataset?.confirm;
    if (message && !window.confirm(message)) {
        event.preventDefault();
    }
});
