<div class="d-flex flex-column">
    <?php if (session()->getFlashdata('mensaje')): ?>
        <div class="alert alert-success alert-dismissible fade show py-2 mb-2" role="alert">
            <?= session()->getFlashdata('mensaje') ?>
            <button type="button" class="btn-close py-2" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show py-2 mb-2" role="alert">
            <?= session()->getFlashdata('error') ?>
            <button type="button" class="btn-close py-2" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Encabezado compacto -->
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h4 class="fw-bold text-dark mb-0" style="letter-spacing:-0.01em;">
                Resumen de Casos - Leptospirosis
            </h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0" style="font-size:0.78rem;">
                    <li class="breadcrumb-item"><a href="<?= base_url() ?>" class="text-decoration-none">Inicio</a></li>
                    <li class="breadcrumb-item text-muted">Leptospirosis</li>
                    <li class="breadcrumb-item active text-muted">Bandeja de Fichas</li>
                </ol>
            </nav>
        </div>
        <div class="d-flex align-items-center gap-2">
            <button type="button" class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center"
                data-bs-toggle="collapse" data-bs-target="#panelFiltrosResumen" aria-expanded="true">
                <i data-feather="sliders" class="me-1" style="width:14px;height:14px;"></i> Filtros
            </button>
        </div>
    </div>

    <!-- Barra de filtros compacta (2 filas) -->
    <?php
        $lockDiresa = ($nivelUsuario >= 5 && !empty($codDiresa));
        $lockRed    = ($nivelUsuario >= 6 && !empty($codRed));
        $lockMicro  = ($nivelUsuario >= 7 && !empty($codMicro));
        $lockEess   = ($nivelUsuario >= 8 && !empty($codEess));
    ?>
    <div class="collapse show" id="panelFiltrosResumen">
        <div class="card border shadow-sm mb-3" style="border-color:#e2e8f0 !important; border-radius:10px;">
            <div class="card-body p-3">
                <form id="formFiltros" autocomplete="off">
                    <!-- Fila 1: Ubicación Sanitaria -->
                    <div class="row g-2 mb-2">
                        <div class="col-md-3">
                            <label class="form-label fw-semibold text-muted text-uppercase mb-1" style="font-size:0.7rem; letter-spacing:0.4px;">Diresa</label>
                            <select name="diresa" id="diresa"
                                class="form-select form-select-sm <?= $lockDiresa ? 'bg-light' : '' ?>"
                                <?= $lockDiresa ? 'disabled data-rbac-locked="1"' : '' ?>>
                                <?php if (!$lockDiresa): ?>
                                    <option value="">Todas</option>
                                <?php endif; ?>
                                <?php foreach ($diresas as $d): ?>
                                    <option value="<?= esc($d->codigo) ?>" <?= ($codDiresa == $d->codigo) ? 'selected' : '' ?>>
                                        <?= esc(strtoupper($d->nombre)) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <?php if ($lockDiresa): ?>
                                <input type="hidden" name="diresa" value="<?= esc($codDiresa) ?>">
                            <?php endif; ?>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label fw-semibold text-muted text-uppercase mb-1" style="font-size:0.7rem; letter-spacing:0.4px;">Red</label>
                            <select name="red" id="red"
                                class="form-select form-select-sm <?= $lockRed ? 'bg-light' : '' ?>"
                                <?= $lockRed ? 'disabled data-rbac-locked="1"' : '' ?>>
                                <?php if (!$lockRed): ?>
                                    <option value="">Todas</option>
                                <?php endif; ?>
                                <?php foreach ($redes as $r): ?>
                                    <option value="<?= esc($r->codigo) ?>" <?= ($codRed == $r->codigo) ? 'selected' : '' ?>>
                                        <?= esc(strtoupper($r->nombre)) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <?php if ($lockRed): ?>
                                <input type="hidden" name="red" value="<?= esc($codRed) ?>">
                            <?php endif; ?>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label fw-semibold text-muted text-uppercase mb-1" style="font-size:0.7rem; letter-spacing:0.4px;">Microred</label>
                            <select name="microred" id="microred"
                                class="form-select form-select-sm <?= $lockMicro ? 'bg-light' : '' ?>"
                                <?= $lockMicro ? 'disabled data-rbac-locked="1"' : '' ?>>
                                <?php if (!$lockMicro): ?>
                                    <option value="">Todas</option>
                                <?php endif; ?>
                                <?php foreach ($micros as $m): ?>
                                    <option value="<?= esc($m->codigo) ?>" <?= ($codMicro == $m->codigo) ? 'selected' : '' ?>>
                                        <?= esc(strtoupper($m->nombre)) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <?php if ($lockMicro): ?>
                                <input type="hidden" name="microred" value="<?= esc($codMicro) ?>">
                            <?php endif; ?>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label fw-semibold text-muted text-uppercase mb-1" style="font-size:0.7rem; letter-spacing:0.4px;">Establecimiento</label>
                            <select name="establecimiento" id="establecimiento"
                                class="form-select form-select-sm <?= $lockEess ? 'bg-light' : '' ?>"
                                <?= $lockEess ? 'disabled data-rbac-locked="1"' : '' ?>>
                                <?php if (!$lockEess): ?>
                                    <option value="">Todos</option>
                                <?php endif; ?>
                                <?php foreach ($eess as $e): ?>
                                    <option value="<?= esc($e->cod_est) ?>" <?= ($codEess == $e->cod_est) ? 'selected' : '' ?>>
                                        <?= esc(strtoupper($e->raz_soc)) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <?php if ($lockEess): ?>
                                <input type="hidden" name="establecimiento" value="<?= esc($codEess) ?>">
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Fila 2: Documento y Año -->
                    <div class="row g-2 mb-2 pt-2 border-top">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-muted text-uppercase text-nowrap mb-1" style="font-size:0.7rem; letter-spacing:0.4px;">Tipo Doc.</label>
                            <select name="tipo_documento" id="tipo_documento" class="form-select form-select-sm">
                                <option value="">Todos</option>
                                <option value="1">DNI</option>
                                <option value="2">Carnet Extranjería</option>
                                <option value="3">Pasaporte</option>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-muted text-uppercase text-nowrap mb-1" style="font-size:0.7rem; letter-spacing:0.4px;">N° Documento</label>
                            <input type="text" name="dni" id="dni"
                                class="form-control form-control-sm"
                                placeholder="DNI / N° Documento">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-muted text-uppercase text-nowrap mb-1" style="font-size:0.7rem; letter-spacing:0.4px;">Año</label>
                            <select name="anio" id="anio" class="form-select form-select-sm">
                                <option value="">Todos</option>
                                <?php foreach ($anios as $a): ?>
                                    <option value="<?= $a->anio ?>"
                                        <?= (date('Y') == $a->anio) ? 'selected' : '' ?>>
                                        <?= $a->anio ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <!-- Fila 3: Apellidos, Nombres y Acciones -->
                    <div class="row g-2 align-items-end">
                        <div class="col-lg-3 col-md-4">
                            <label class="form-label fw-semibold text-muted text-uppercase text-nowrap mb-1" style="font-size:0.7rem; letter-spacing:0.4px;">Ap. Paterno</label>
                            <input type="text" name="apellido_paterno" id="apellido_paterno"
                                class="form-control form-control-sm" placeholder="Apellido paterno">
                        </div>

                        <div class="col-lg-3 col-md-4">
                            <label class="form-label fw-semibold text-muted text-uppercase text-nowrap mb-1" style="font-size:0.7rem; letter-spacing:0.4px;">Ap. Materno</label>
                            <input type="text" name="apellido_materno" id="apellido_materno"
                                class="form-control form-control-sm" placeholder="Apellido materno">
                        </div>

                        <div class="col-lg-4 col-md-4">
                            <label class="form-label fw-semibold text-muted text-uppercase text-nowrap mb-1" style="font-size:0.7rem; letter-spacing:0.4px;">Nombres</label>
                            <input type="text" name="nombres" id="nombres"
                                class="form-control form-control-sm" placeholder="Nombres del paciente">
                        </div>

                        <div class="col-lg-2 col-md-12 d-flex gap-2 justify-content-lg-end">
                            <button type="submit" class="btn btn-primary btn-sm flex-grow-1 fw-semibold d-inline-flex align-items-center justify-content-center gap-1 px-2" title="Buscar">
                                <i data-feather="search" style="width:13px;height:13px;"></i>
                                <span>Buscar</span>
                            </button>
                            <button type="button" class="btn btn-light border btn-sm px-2" onclick="limpiarFiltros()" title="Limpiar filtros">
                                <i data-feather="rotate-ccw" style="width:13px;height:13px;"></i>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Resultados visibles de inmediato -->
    <div id="tablaResultados"></div>
</div>

<script src="<?= base_url('public/assets/js/leptospirosis/resumen.js') ?>?v=<?= time() ?>"></script>
