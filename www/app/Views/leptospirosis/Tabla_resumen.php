<?php if (!empty($pacientes)): ?>
    <div class="card border shadow-sm" style="border-color:#e2e8f0 !important; border-radius:10px;">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" style="font-size:0.86rem;">
                    <thead>
                        <tr class="text-start text-muted fw-bold text-uppercase bg-light border-bottom" style="font-size:0.72rem; letter-spacing:0.4px;">
                            <th class="ps-3 py-2" style="width:50px;">#</th>
                            <th class="py-2">Paciente</th>
                            <th class="py-2 text-center pe-3" style="width:140px;">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="fw-semibold text-gray-600">
                        <?php $i = 1; ?>
                        <?php foreach ($pacientes as $p): ?>
                            <tr id="fila-ficha-<?= $p->id_ficha ?>" class="border-bottom">
                                <td class="ps-3 py-2 text-muted small"><?= $i++ ?></td>
                                <td class="py-2">
                                    <div>
                                        <span class="fw-bold text-dark d-block lh-sm">
                                            <?= esc(trim(($p->apellido_paterno ?? '') . ' ' . ($p->apellido_materno ?? '') . ', ' . ($p->nombres ?? ''))) ?>
                                        </span>
                                        <span class="text-muted small">
                                            DNI: <strong><?= !empty($p->nro_documento) ? esc($p->nro_documento) : '---' ?></strong>
                                            <?php if (!empty($p->fecha_notificacion)): ?>
                                                &nbsp;·&nbsp; F. Notificación: <?= date('d/m/Y', strtotime($p->fecha_notificacion)) ?>
                                            <?php endif; ?>
                                        </span>
                                    </div>
                                </td>
                                <td class="pe-3 py-2">
                                    <div class="d-flex justify-content-center gap-1">
                                        <?php if (tienePermiso('modificar')): ?>
                                            <button class="btn btn-icon btn-sm btn-light-warning btnEditar"
                                                data-id="<?= $p->id_ficha ?>"
                                                data-bs-toggle="tooltip" title="Editar ficha"
                                                style="border-radius:8px; width:32px; height:32px;">
                                                <i data-feather="edit-2" style="width:14px;height:14px;"></i>
                                            </button>
                                        <?php endif; ?>

                                        <?php if (tienePermiso('descargar')): ?>
                                            <button class="btn btn-icon btn-sm btn-light-info btnVerPDF"
                                                data-id="<?= $p->id_ficha ?>"
                                                data-bs-toggle="tooltip" title="Imprimir / descargar ficha PDF"
                                                style="border-radius:8px; width:32px; height:32px;">
                                                <i data-feather="file-text" style="width:14px;height:14px;"></i>
                                            </button>
                                        <?php endif; ?>

                                        <?php if (tienePermiso('eliminar')): ?>
                                            <button class="btn btn-icon btn-sm btn-light-secondary btnEliminar"
                                                data-id="<?= $p->id_ficha ?>"
                                                data-nombre="<?= esc(($p->nombres ?? '') . ' ' . ($p->apellido_paterno ?? '')) ?>"
                                                data-bs-toggle="tooltip" title="Eliminar ficha"
                                                style="border-radius:8px; width:32px; height:32px;">
                                                <i data-feather="trash-2" style="width:14px;height:14px;"></i>
                                            </button>
                                        <?php endif; ?>

                                        <?php if (!tienePermiso('modificar') && !tienePermiso('eliminar') && !tienePermiso('descargar')): ?>
                                            <span class="badge badge-light-secondary text-muted">Solo lectura</span>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
<?php else: ?>
    <div class="card border shadow-sm" style="border-color:#e2e8f0 !important; border-radius:10px;">
        <div class="card-body text-center py-5">
            <div class="mb-2"><i class="fa fa-clipboard text-secondary" style="font-size:32px; opacity:.45;"></i></div>
            <p class="fw-bold text-secondary mb-1">No se encontraron fichas registradas</p>
            <p class="text-muted small mb-0">Ajuste los filtros de búsqueda o registre una nueva ficha desde <strong>Casos Notificados (NotiWeb)</strong>.</p>
        </div>
    </div>
<?php endif; ?>


<!-- Modal de confirmación de eliminación -->
<div class="modal fade" id="modalConfirmarEliminar" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title"><i class="fa fa-trash me-2"></i>Confirmar eliminación</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>¿Está seguro que desea eliminar la ficha de <strong id="nombrePacienteEliminar"></strong>?</p>
                <p class="text-muted small">Esta acción desactivará la ficha y devolverá el caso a la lista de notificados pendientes.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-danger" id="btnConfirmarEliminar">
                    <i data-feather="trash-2" class="me-1"></i> Sí, eliminar
                </button>
            </div>
        </div>
    </div>
</div>

<script>
(function() {
    // Cargar tabla_resumen.js dinámicamente (esta vista se inyecta via AJAX)
    if (!window._tablaResumenJsLoaded) {
        window._tablaResumenJsLoaded = true;
        var s = document.createElement('script');
        s.src = base_url + 'public/assets/js/leptospirosis/tabla_resumen.js?v=' + Date.now();
        document.body.appendChild(s);
    } else {
        // Si ya está cargado, sólo re-ejecutar la lógica de listeners
        var s = document.createElement('script');
        s.src = base_url + 'public/assets/js/leptospirosis/tabla_resumen.js?_=' + Date.now();
        document.body.appendChild(s);
    }
})();
</script>
