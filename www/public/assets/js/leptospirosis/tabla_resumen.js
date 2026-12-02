(function () {
    var idFichaEliminar = null;

    // Inicializar tooltips de Bootstrap en los botones de acción
    document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(function(el) {
        new bootstrap.Tooltip(el, { trigger: 'hover' });
    });

    // Remover listeners previos para evitar duplicados en búsquedas repetidas
    var btnConfirmar = document.getElementById('btnConfirmarEliminar');
    if (btnConfirmar) {
        var nuevoBtn = btnConfirmar.cloneNode(true);
        btnConfirmar.parentNode.replaceChild(nuevoBtn, btnConfirmar);
    }

    // Click en Editar
    if (window._editarHandler) document.removeEventListener('click', window._editarHandler);
    window._editarHandler = function(e) {
        var btn = e.target.closest('.btnEditar');
        if (!btn) return;
        window.location.href = base_url + 'leptospirosis/editar/' + btn.dataset.id;
    };
    document.addEventListener('click', window._editarHandler);

    // Click en Ver PDF
    if (window._pdfHandler) document.removeEventListener('click', window._pdfHandler);
    window._pdfHandler = function(e) {
        var btn = e.target.closest('.btnVerPDF');
        if (!btn) return;
        var id = btn.dataset.id;

        var originalHtml = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm" style="width:12px;height:12px;"></span>';

        // Abrir en nueva pestaña (window.open es más confiable que simular click)
        window.open(base_url + 'leptospirosis/resumen/pdf/' + id, '_blank');

        setTimeout(function() {
            btn.disabled = false;
            btn.innerHTML = originalHtml;
            if (typeof feather !== 'undefined') feather.replace();
        }, 2500);
    };
    document.addEventListener('click', window._pdfHandler);

    // Click en Eliminar
    if (window._eliminarHandler) {
        document.removeEventListener('click', window._eliminarHandler);
    }
    window._eliminarHandler = function (e) {
        var btn = e.target.closest('.btnEliminar');
        if (!btn) return;

        idFichaEliminar = btn.dataset.id;
        var nombre = btn.dataset.nombre;

        document.getElementById('nombrePacienteEliminar').textContent = nombre;
        var modal = new bootstrap.Modal(document.getElementById('modalConfirmarEliminar'));
        modal.show();
    };
    document.addEventListener('click', window._eliminarHandler);

    // Confirmar eliminación
    var btnConfirmarFinal = document.getElementById('btnConfirmarEliminar');
    if (btnConfirmarFinal) {
        btnConfirmarFinal.addEventListener('click', function () {
            if (!idFichaEliminar) return;

            var btn = this;
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Eliminando...';

            fetch(base_url + 'leptospirosis/resumen/eliminar/' + idFichaEliminar, {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Content-Type': 'application/json'
                }
            })
            .then(function(r) { return r.json(); })
            .then(function(data) {
                bootstrap.Modal.getInstance(document.getElementById('modalConfirmarEliminar')).hide();
                if (data.success) {
                    var fila = document.getElementById('fila-ficha-' + idFichaEliminar);
                    if (fila) {
                        fila.style.transition = 'opacity .3s';
                        fila.style.opacity = '0';
                        setTimeout(function() { fila.remove(); }, 300);
                    }
                    var alertEl = document.createElement('div');
                    alertEl.className = 'alert alert-success alert-dismissible fade show mt-2';
                    alertEl.innerHTML = '<i class="fa fa-check-circle me-1"></i> ' + data.message +
                        '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>';
                    var tableResponsive = document.querySelector('.table-responsive');
                    if (tableResponsive) {
                        tableResponsive.parentElement.prepend(alertEl);
                    }
                } else {
                    alert('Error: ' + data.message);
                }
            })
            .catch(function() {
                alert('Error de conexión al eliminar la ficha.');
            })
            .finally(function() {
                btn.disabled = false;
                btn.innerHTML = '<i class="fa fa-trash me-1"></i> Sí, eliminar';
                idFichaEliminar = null;
            });
        });
    }
})();
