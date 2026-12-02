<div class="d-flex flex-column">
    <!-- Encabezado compacto -->
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <div class="d-flex align-items-center gap-2">
                <h4 class="fw-bold text-dark mb-0" style="letter-spacing:-0.01em;">
                    Casos Notificados (NotiWeb) - Leptospirosis
                </h4>
                <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 rounded-pill px-2 py-1" style="font-size:0.75rem;">
                    <?= !empty($casos) ? count($casos) : 0 ?> pendientes
                </span>
            </div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0" style="font-size:0.78rem;">
                    <li class="breadcrumb-item"><a href="<?= base_url('leptospirosis/resumen') ?>" class="text-decoration-none">Inicio</a></li>
                    <li class="breadcrumb-item text-muted">NotiWeb (CIE-10: A27)</li>
                    <li class="breadcrumb-item active text-muted">Casos Pendientes de Ficha</li>
                </ol>
            </nav>
        </div>
        <div class="d-flex align-items-center gap-2">
            <button type="button" class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center"
                data-bs-toggle="collapse" data-bs-target="#panelFiltrosNoti" aria-expanded="true">
                <i data-feather="sliders" class="me-1" style="width:14px;height:14px;"></i> Filtros
            </button>
        </div>
    </div>

    <!-- Barra de filtros compacta (2 filas, botones integrados) -->
    <div class="collapse show" id="panelFiltrosNoti">
        <div class="card border shadow-sm mb-3" style="border-color:#e2e8f0 !important; border-radius:10px;">
            <form id="form_filtros" action="<?= base_url('noti/casosNotificados') ?>" method="POST">
                <div class="card-body p-3">
                    <div class="row g-2 mb-2">
                        <div class="col-md-3">
                            <label class="form-label fw-semibold text-muted text-uppercase mb-1" style="font-size:0.7rem; letter-spacing:0.4px;">DIRESA</label>
                            <select class="form-select form-select-sm <?= ($nivel >= 5 && !empty($codDiresa)) ? 'bg-light' : '' ?>"
                                    id="mis_diresas" name="mis_diresas"
                                    <?= ($nivel >= 5 && !empty($codDiresa)) ? 'disabled' : '' ?>>
                                <option value="">Todas</option>
                                <?php if (!empty($diresas)): ?>
                                    <?php foreach ($diresas as $d): ?>
                                        <option value="<?= esc($d->codigo) ?>" <?= ($codDiresa == $d->codigo) ? 'selected' : '' ?>>
                                            <?= esc(strtoupper($d->nombre)) ?>
                                        </option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                            <?php if ($nivel >= 5 && !empty($codDiresa)): ?>
                                <input type="hidden" name="mis_diresas" value="<?= esc($codDiresa) ?>">
                            <?php endif; ?>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold text-muted text-uppercase mb-1" style="font-size:0.7rem; letter-spacing:0.4px;">RED</label>
                            <select class="form-select form-select-sm <?= ($nivel >= 6 && !empty($codRed)) ? 'bg-light' : '' ?>"
                                    id="mis_redes" name="mis_redes"
                                    <?= ($nivel >= 6 && !empty($codRed)) ? 'disabled' : '' ?>>
                                <option value="">Todas</option>
                                <?php if (!empty($redes)): ?>
                                    <?php foreach ($redes as $r): ?>
                                        <option value="<?= esc($r->codigo) ?>" <?= ($codRed == $r->codigo) ? 'selected' : '' ?>>
                                            <?= esc(strtoupper($r->nombre)) ?>
                                        </option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                            <?php if ($nivel >= 6 && !empty($codRed)): ?>
                                <input type="hidden" name="mis_redes" value="<?= esc($codRed) ?>">
                            <?php endif; ?>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold text-muted text-uppercase mb-1" style="font-size:0.7rem; letter-spacing:0.4px;">MICRORED</label>
                            <select class="form-select form-select-sm <?= ($nivel >= 7 && !empty($codMicro)) ? 'bg-light' : '' ?>"
                                    id="mis_microredes" name="mis_microredes"
                                    <?= ($nivel >= 7 && !empty($codMicro)) ? 'disabled' : '' ?>>
                                <option value="">Todas</option>
                                <?php if (!empty($microredes)): ?>
                                    <?php foreach ($microredes as $m): ?>
                                        <option value="<?= esc($m->codigo) ?>" <?= ($codMicro == $m->codigo) ? 'selected' : '' ?>>
                                            <?= esc(strtoupper($m->nombre)) ?>
                                        </option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                            <?php if ($nivel >= 7 && !empty($codMicro)): ?>
                                <input type="hidden" name="mis_microredes" value="<?= esc($codMicro) ?>">
                            <?php endif; ?>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold text-muted text-uppercase mb-1" style="font-size:0.7rem; letter-spacing:0.4px;">ESTABLECIMIENTO</label>
                            <select class="form-select form-select-sm <?= ($nivel >= 8 && !empty($codEess)) ? 'bg-light' : '' ?>"
                                    id="mis_establecimientos" name="mis_establecimientos"
                                    <?= ($nivel >= 8 && !empty($codEess)) ? 'disabled' : '' ?>>
                                <option value="">Todos</option>
                                <?php if (!empty($establecimientos)): ?>
                                    <?php foreach ($establecimientos as $e): ?>
                                        <option value="<?= esc($e->cod_est) ?>" <?= ($codEess == $e->cod_est) ? 'selected' : '' ?>>
                                            <?= esc(strtoupper($e->raz_soc)) ?>
                                        </option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                            <?php if ($nivel >= 8 && !empty($codEess)): ?>
                                <input type="hidden" name="mis_establecimientos" value="<?= esc($codEess) ?>">
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="row g-2 align-items-end pt-2 border-top">
                        <div class="col-md-3">
                            <label class="form-label fw-semibold text-muted text-uppercase mb-1" style="font-size:0.7rem; letter-spacing:0.4px;">N° Documento</label>
                            <input type="text" name="nroDocumento" class="form-control form-control-sm" placeholder="Ingrese DNI" value="<?= set_value('nroDocumento') ?>">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold text-muted text-uppercase mb-1" style="font-size:0.7rem; letter-spacing:0.4px;">Ap. Paterno</label>
                            <input type="text" name="apellidoPaterno" class="form-control form-control-sm" placeholder="Apellido paterno" value="<?= set_value('apellidoPaterno') ?>">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold text-muted text-uppercase mb-1" style="font-size:0.7rem; letter-spacing:0.4px;">Ap. Materno</label>
                            <input type="text" name="apellidoMaterno" class="form-control form-control-sm" placeholder="Apellido materno" value="<?= set_value('apellidoMaterno') ?>">
                        </div>
                        <div class="col-md-3 d-flex gap-2">
                            <button type="submit" class="btn btn-primary btn-sm flex-grow-1 fw-semibold d-inline-flex align-items-center justify-content-center">
                                <i data-feather="search" class="me-1" style="width:13px;height:13px;"></i> Buscar
                            </button>
                            <a href="<?= base_url('noti/casosNotificados') ?>" class="btn btn-light border btn-sm d-inline-flex align-items-center justify-content-center" title="Limpiar filtros">
                                <i data-feather="rotate-ccw" style="width:13px;height:13px;"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Lista de Casos Notificados inmediatamente visible -->
    <div class="card border shadow-sm" style="border-color:#e2e8f0 !important; border-radius:10px;">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table id="tabla_casos" class="table table-hover align-middle mb-0">
                    <thead>
                        <tr class="text-uppercase text-muted bg-light border-bottom" style="font-size:0.72rem; letter-spacing:0.4px;">
                            <th class="text-center py-2 ps-3" style="width:120px;">Acción</th>
                            <th class="text-center py-2" style="width:140px;">Documento</th>
                            <th class="text-start py-2">Paciente</th>
                            <th class="text-start py-2">Establecimiento / Jurisdicción</th>
                            <th class="text-center py-2 pe-3" style="width:100px;">CIE-10</th>
                        </tr>
                    </thead>
                    <tbody id="cuerpo_tabla_casos" style="font-size:0.86rem;">
                        <?php if (!empty($casos)): ?>
                            <?php foreach ($casos as $caso): ?>
                                <tr>
                                    <td class="text-center py-2 ps-3">
                                        <?php if (tienePermiso('grabar')): ?>
                                            <a href="<?= base_url('leptospirosis/registro?clave=' . $caso['clave']) ?>" class="btn btn-sm btn-primary fw-semibold px-2 py-1 d-inline-flex align-items-center" title="Registrar Ficha" data-bs-toggle="tooltip">
                                                <i data-feather="plus" class="me-1" style="width:13px; height:13px;"></i> Registrar
                                            </a>
                                        <?php else: ?>
                                            <span class="badge bg-secondary bg-opacity-10 text-secondary">Lectura</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center py-2">
                                        <span class="fw-semibold text-dark">
                                            <?= esc($caso['nom_tipo_doc']) ?>: <?= esc($caso['dni']) ?>
                                        </span>
                                    </td>
                                    <td class="text-start py-2">
                                        <div class="fw-semibold text-dark lh-sm"><?= esc($caso['apepat'] . ' ' . $caso['apemat']) ?></div>
                                        <div class="text-muted small lh-sm"><?= esc($caso['nombres']) ?></div>
                                    </td>
                                    <td class="text-start py-2">
                                        <div class="fw-semibold text-dark lh-sm">
                                            <i data-feather="home" class="align-middle me-1 text-primary" style="width:13px; height:13px;"></i>
                                            <?= esc($caso['nom_eess'] ?: 'No especificado') ?>
                                        </div>
                                        <div class="text-muted text-uppercase lh-sm mt-1" style="font-size:0.72rem;">
                                            <?= esc($caso['nom_diresa'] ?: '-') ?> &raquo; <?= esc($caso['nom_red'] ?: '-') ?> &raquo; <?= esc($caso['nom_microred'] ?: '-') ?>
                                        </div>
                                    </td>
                                    <td class="text-center py-2 pe-3">
                                        <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 fw-bold px-2 py-1">
                                            <?= esc($caso['tipo_dx']) ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center py-5">
                                    <i data-feather="folder" style="width:44px; height:44px;" class="text-muted opacity-50 mb-2"></i>
                                    <div class="text-muted fw-semibold">No se encontraron casos notificados pendientes</div>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    if (typeof base_url !== 'undefined') {
        if (!base_url.endsWith('/')) {
            base_url += '/';
        }
    } else {
        var base_url = "<?= base_url() ?>/";
    }
    var APP_URL = "<?= base_url() ?>/";
</script>

<script src="<?= base_url('public/assets/js/noti/jsCasosNotificados.js') ?>?v=<?= rand() ?>"></script>
