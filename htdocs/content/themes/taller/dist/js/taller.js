// Filtro de servicios: muestra solo los de carros, de motos o todos.
document.querySelectorAll('.filtro').forEach(function (boton) {
    boton.addEventListener('click', function () {
        var filtro = boton.dataset.filtro;
        document.querySelectorAll('.filtro').forEach(function (b) { b.classList.toggle('activo', b === boton); });
        document.querySelectorAll('.tarjeta').forEach(function (tarjeta) {
            var tipo = tarjeta.dataset.tipo;
            tarjeta.hidden = !(filtro === 'todos' || tipo === filtro || tipo === 'ambos');
        });
    });
});
