/**
 * Orden de trabajo: lógica del formulario de la landing.
 *  1. Filtro de trabajos (Todos / Carros / Motos).
 *  2. Los trabajos marcados en la lista se escriben en la orden.
 *  3. Validación en el navegador y envío por WhatsApp.
 * En la etapa 5 el envío pasará por un controlador de Themosis con validación
 * en el servidor; este archivo seguirá dando la primera ayuda al usuario.
 */
(function () {
    var orden = document.getElementById('orden');
    if (!orden) return;

    var renglones = Array.prototype.slice.call(document.querySelectorAll('.renglon'));
    var checks = Array.prototype.slice.call(document.querySelectorAll('.renglon__check'));
    var lista = orden.querySelector('[data-trabajos-lista]');
    var listaVacia = lista.innerHTML;
    var resumen = document.querySelector('[data-resumen]');
    var resumenN = document.querySelector('[data-resumen-n]');

    // 1. Filtro ---------------------------------------------------------------
    document.querySelectorAll('input[name="filtro"]').forEach(function (radio) {
        radio.addEventListener('change', function () {
            renglones.forEach(function (r) {
                var tipo = r.dataset.tipo;
                r.hidden = !(radio.value === 'todos' || tipo === radio.value || tipo === 'ambos');
            });
        });
    });

    // 2. Trabajos marcados -> orden -------------------------------------------
    function trabajosMarcados() {
        return checks.filter(function (c) { return c.checked; }).map(function (c) { return c.value; });
    }
    function pintarTrabajos() {
        var t = trabajosMarcados();
        if (t.length) {
            lista.textContent = t.join(', ');
        } else {
            lista.innerHTML = listaVacia;
        }
        resumen.hidden = t.length === 0;
        resumenN.textContent = t.length;
    }
    checks.forEach(function (c) { c.addEventListener('change', pintarTrabajos); });

    // Si eligen "Moto" en la orden, el filtro de trabajos los acompaña
    orden.querySelectorAll('input[name="vehiculo"]').forEach(function (radio) {
        radio.addEventListener('change', function () {
            var f = document.querySelector('input[name="filtro"][value="' + radio.value.toLowerCase() + '"]');
            if (f) { f.checked = true; f.dispatchEvent(new Event('change')); }
            limpiarError(orden.querySelector('.campo--vehiculo'));
        });
    });

    // 3. Validación -----------------------------------------------------------
    function campo(nombre) { return orden.querySelector('[data-campo="' + nombre + '"]'); }
    function mostrarError(contenedor, mensaje) {
        var p = contenedor.querySelector('.campo__error');
        contenedor.setAttribute('data-error', '');
        p.textContent = mensaje; p.hidden = false;
        var input = contenedor.querySelector('input, textarea');
        if (input) { input.setAttribute('aria-invalid', 'true'); input.setAttribute('aria-describedby', p.id); }
    }
    function limpiarError(contenedor) {
        if (!contenedor) return;
        contenedor.removeAttribute('data-error');
        var p = contenedor.querySelector('.campo__error'); p.hidden = true; p.textContent = '';
        var input = contenedor.querySelector('input, textarea');
        if (input) input.removeAttribute('aria-invalid');
    }
    orden.querySelectorAll('.campo__tinta').forEach(function (input) {
        input.addEventListener('input', function () { limpiarError(input.closest('.campo')); });
    });

    function validar(datos) {
        var errores = [];
        if (!datos.vehiculo) errores.push([orden.querySelector('.campo--vehiculo'), 'Marca si es carro o moto.']);
        if (datos.detalle.length < 5) errores.push([campo('detalle'), 'Cuéntanos un poco qué le pasa al vehículo.']);
        if (datos.nombre.length < 2) errores.push([campo('nombre'), 'Escribe tu nombre para saber a quién responder.']);
        if (datos.celular.replace(/\D/g, '').length < 7) errores.push([campo('celular'), 'Escribe un celular válido, solo números.']);
        return errores;
    }

    orden.addEventListener('submit', function (e) {
        e.preventDefault();
        var fd = new FormData(orden);
        var datos = {
            vehiculo: fd.get('vehiculo') || '',
            placa: (fd.get('placa') || '').toUpperCase().trim(),
            modelo: (fd.get('modelo') || '').trim(),
            detalle: (fd.get('detalle') || '').trim(),
            nombre: (fd.get('nombre') || '').trim(),
            celular: (fd.get('celular') || '').trim(),
            trabajos: trabajosMarcados()
        };

        orden.querySelectorAll('[data-error]').forEach(limpiarError);
        var errores = validar(datos);
        if (errores.length) {
            errores.forEach(function (err) { mostrarError(err[0], err[1]); });
            var primero = errores[0][0].querySelector('input, textarea');
            if (primero) primero.focus();
            return;
        }

        var lineas = [
            'Hola, quiero una cotización.',
            'Vehículo: ' + datos.vehiculo + (datos.modelo ? ' · ' + datos.modelo : ''),
            datos.placa ? 'Placa: ' + datos.placa : null,
            datos.trabajos.length ? 'Trabajos: ' + datos.trabajos.join(', ') : null,
            'Qué le pasa: ' + datos.detalle,
            'Nombre: ' + datos.nombre,
            'Celular: ' + datos.celular
        ].filter(Boolean);

        var url = 'https://wa.me/' + orden.dataset.whatsapp + '?text=' + encodeURIComponent(lineas.join('\n'));
        window.open(url, '_blank', 'noopener');

        var aviso = orden.querySelector('.orden__enviada');
        if (!aviso) {
            aviso = document.createElement('p');
            aviso.className = 'orden__enviada';
            aviso.setAttribute('role', 'status');
            orden.appendChild(aviso);
        }
        aviso.textContent = 'Listo, abrimos WhatsApp con tu orden. Si no se abrió, escríbenos al ' + orden.dataset.whatsapp + '.';
    });
})();
