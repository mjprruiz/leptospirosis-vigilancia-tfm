<style>
    /* Campos bloqueados por provenir de la tabla Individual */
    #formFichaLeptospirosis input:disabled,
    #formFichaLeptospirosis select:disabled,
    #formFichaLeptospirosis textarea:disabled {
        background-color: #e9ecef !important;
        color: #495057 !important;
        cursor: not-allowed !important;
        opacity: 1 !important;
        border-color: #ced4da !important;
    }

    #formFichaLeptospirosis .select2-container--disabled {
        cursor: not-allowed !important;
    }

    #formFichaLeptospirosis .select2-container--disabled .select2-selection {
        background-color: #e9ecef !important;
        color: #495057 !important;
        border-color: #ced4da !important;
        pointer-events: none !important;
    }

    /* Estilo para destacar la pestaña activa */
    #tabFichaLepto .nav-link.active {
        background-color: #0d6efd !important;
        color: #ffffff !important;
        border-color: #0d6efd !important;
        font-weight: bold !important;
    }

    /* --- Validación Visual --- */
    .label-required::after {
        content: " *";
        color: #dc3545;
        font-weight: bold;
    }
    .input-required-empty {
        border-color: #dc3545 !important;
        background-color: #fff8f8 !important;
    }
    .input-required-filled {
        border-color: #198754 !important;
        background-color: #f8fff9 !important;
    }
    .select2-hidden-accessible.input-required-empty + .select2-container .select2-selection {
        border-color: #dc3545 !important;
        background-color: #fff8f8 !important;
    }
    .select2-hidden-accessible.input-required-filled + .select2-container .select2-selection {
        border-color: #198754 !important;
        background-color: #f8fff9 !important;
    }
    .group-required-empty {
        border: 1px dashed #dc3545 !important;
        padding: 10px;
        border-radius: 5px;
        background-color: #fff8f8;
    }
    .group-required-filled {
        border: 1px solid #198754 !important;
        padding: 10px;
        border-radius: 5px;
    }
</style>



<form id="formFichaLeptospirosis" method="post" action="<?= base_url('leptospirosis/guardar') ?>">
    <?php $esPrefill = !empty($prefill); ?>
    <?php if ($esPrefill): ?>
        <!-- Clave de unión con tabla individual (usada en el servidor para re-leer datos) -->
        <input type="hidden" name="clave" value="<?= esc($prefill['clave'] ?? '') ?>">
    <?php endif; ?>

    <!-- ================================== -->
    <!-- I. SUBSISTEMA DE VIGILANCIA -->
    <!-- ================================== -->
    <div class="card mb-4 bg-light">
        <div class="card-header">
            <h5 class="mb-0">I. SUBSISTEMA DE VIGILANCIA (Elegir la que corresponda)</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="subsistema_vigilancia" id="sub_caso_probable"
                            value="1" <?= ($prefill['subsistema_vigilancia'] ?? '1') == '1' ? 'checked' : '' ?>>
                        <label class="form-check-label fw-bold" for="sub_caso_probable">
                            a. Definición de caso probable <span class="text-muted fw-normal">(cumple con el criterio
                                clínico y epidemiológico o laboratorial)</span>
                        </label>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="subsistema_vigilancia"
                            id="sub_vigilancia_febriles" value="2" <?= ($prefill['subsistema_vigilancia'] ?? '1') == '2' ? 'checked' : '' ?>>
                        <label class="form-check-label fw-bold" for="sub_vigilancia_febriles">
                            b. Vigilancia de febriles <span class="text-muted fw-normal">(frente al incremento de
                                febriles en EESS)</span>
                        </label>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ===================== -->
    <!-- II. DATOS GENERALES -->
    <!-- ===================== -->
    <div class="card mb-4 bg-light">
        <div class="card-header">
            <h5 class="mb-0">II. DATOS GENERALES</h5>
        </div>

        <div class="card-body">
            <div class="row">

                <!-- 1. Fecha de atención -->
                <div class="col-md-3 mb-3">
                    <label for="fecha_investigacion" class="form-label text-truncate d-inline-block w-100">1. Fecha de atención</label>
                    <input type="date" id="fecha_investigacion" class="form-control"
                        name="fecha_investigacion"
                        value="<?= esc(old('fecha_investigacion', '')) ?>"
                        required>
                </div>

                <!-- 2. Fecha de notificación -->
                <div class="col-md-3 mb-3">
                    <label class="form-label">2. Fecha de notificación</label>
                    <input type="date" id="fecha_notificacion" class="form-control <?= $esPrefill ? 'bg-light' : '' ?>"
                        name="fecha_notificacion"
                        value="<?= isset($prefill['fecha_not']) ? substr($prefill['fecha_not'], 0, 10) : '' ?>"
                        <?= $esPrefill ? 'disabled' : '' ?>>
                    <?php if ($esPrefill): ?>
                        <input type="hidden" name="fecha_notificacion"
                            value="<?= isset($prefill['fecha_not']) ? substr($prefill['fecha_not'], 0, 10) : '' ?>">
                    <?php endif; ?>
                </div>

                <!-- 3. GERESA/DIRESA/DIRIS -->
                <div class="col-md-3 mb-3">
                    <label for="diresa" class="form-label">3. GERESA/DIRESA/DIRIS</label>
                    <?php if ($nivelUsuario == 5 || $nivelUsuario >= 6): ?>
                        <input type="text" class="form-control bg-light" value="<?= $nombreDiresa ?>" disabled>
                        <input type="hidden" name="diresa" id="diresa" value="<?= $codDiresa ?>">
                    <?php else: ?>
                        <select class="form-select" name="diresa" id="diresa">
                            <option value="">-- Seleccionar DIRESA --</option>
                            <?php foreach ($diresas as $d): ?>
                                <option value="<?= $d->codigo ?>" <?= ($codDiresa == $d->codigo ? 'selected' : '') ?>>
                                    <?= $d->nombre ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    <?php endif; ?>
                </div>

                <!-- 4. Red/RIS -->
                <div class="col-md-3 mb-3">
                    <label for="red" class="form-label">4. Red/RIS</label>
                    <?php if ($nivelUsuario == 6 || $nivelUsuario >= 7): ?>
                        <input type="text" class="form-control bg-light" value="<?= $nombreRed ?>" disabled>
                        <input type="hidden" name="red" id="red" value="<?= $codRed ?>">
                    <?php else: ?>
                        <select class="form-select" name="red" id="red">
                            <option value="">-- Seleccionar Red --</option>
                            <?php foreach ($redes as $r): ?>
                                <option value="<?= $r->codigo ?>" <?= ($codRed == $r->codigo ? 'selected' : '') ?>>
                                    <?= $r->nombre ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    <?php endif; ?>
                </div>

                <!-- 5. Micro Red -->
                <div class="col-md-3 mb-3">
                    <label for="microred" class="form-label">5. Micro Red</label>
                    <?php if ($nivelUsuario == 7 || $nivelUsuario >= 8): ?>
                        <input type="text" class="form-control bg-light" value="<?= $nombreMicro ?>" disabled>
                        <input type="hidden" name="microred" id="microred" value="<?= $codMicro ?>">
                    <?php else: ?>
                        <select class="form-select" name="microred" id="microred">
                            <option value="">-- Seleccionar Microred --</option>
                            <?php foreach ($micros as $m): ?>
                                <option value="<?= $m->codigo ?>" <?= ($codMicro == $m->codigo ? 'selected' : '') ?>>
                                    <?= $m->nombre ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    <?php endif; ?>
                </div>

                <!-- 6. EESS notificante -->
                <div class="col-md-3 mb-3">
                    <label for="establecimiento" class="form-label">6. EESS notificante</label>
                    <?php if ($nivelUsuario == 8): ?>
                        <input type="text" class="form-control bg-light" value="<?= $nombreEess ?>" disabled>
                        <input type="hidden" name="establecimiento" id="establecimiento" value="<?= $codEess ?>">
                    <?php else: ?>
                        <select class="form-select" name="establecimiento" id="establecimiento">
                            <option value="">-- Seleccionar Establecimiento --</option>
                            <?php foreach ($eess as $e): ?>
                                <option value="<?= $e->cod_est ?>" <?= ($codEess == $e->cod_est ? 'selected' : '') ?>
                                    data-insti="<?= esc($e->insti_nombre ?? '') ?>">
                                    <?= $e->raz_soc ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    <?php endif; ?>
                </div>

                <!-- 7. Institución de salud -->
                <div class="col-md-3 mb-3">
                    <label class="form-label">7. Institución de salud</label>
                    <input type="text" class="form-control bg-light" id="institucion_salud"
                        value="<?= esc($institucionEess ?? '') ?>" disabled>
                </div>

                <input type="hidden" name="nro_ficha" value="<?= esc($prefill['nro_ficha'] ?? '') ?>">

            </div>
        </div>
    </div>


    <!-- ===================== -->
    <!-- TABS -->
    <!-- ===================== -->
    <ul class="nav nav-tabs" id="tabFichaLepto" role="tablist">
        <li class="nav-item">
            <button type="button" class="nav-link active" data-bs-toggle="tab" data-bs-target="#tabPaciente">
                III. DATOS DEL PACIENTE
            </button>
        </li>

        <li class="nav-item">
            <button type="button" class="nav-link" data-bs-toggle="tab" data-bs-target="#tabEpi">
                IV. DATOS CLÍNICOS
            </button>
        </li>
        <li class="nav-item">
            <button type="button" class="nav-link" data-bs-toggle="tab" data-bs-target="#tabAntecedentes">
                V. ANTECEDENTES EPIDEMIOLÓGICOS
            </button>
        </li>
        <li class="nav-item">
            <button type="button" class="nav-link" data-bs-toggle="tab" data-bs-target="#tabLaboratorio">
                VI. LABORATORIO
            </button>
        </li>

        <li class="nav-item">
            <button type="button" class="nav-link" data-bs-toggle="tab" data-bs-target="#tabTratamiento">
                VII. TRATAMIENTO
            </button>
        </li>

        <li class="nav-item">
            <button type="button" class="nav-link" data-bs-toggle="tab" data-bs-target="#tabResultados">
                VIII. RESULTADOS DE LABORATORIO
            </button>
        </li>
        <li class="nav-item">
            <button type="button" class="nav-link" data-bs-toggle="tab" data-bs-target="#tabCondicion">
                IX. CONDICIÓN DEL CASO
            </button>
        </li>

        <li class="nav-item">
            <button type="button" class="nav-link" data-bs-toggle="tab" data-bs-target="#tabClasificacion">
                X. CLASIFICACIÓN DE ACUERDO A DEFINICIÓN DE CASO
            </button>
        </li>

        <li class="nav-item">
            <button type="button" class="nav-link" data-bs-toggle="tab" data-bs-target="#tabObs">
                XI. OBSERVACIONES Y RESPONSABLE
            </button>
        </li>
    </ul>

    <!-- ===================== -->
    <!-- CONTENIDO DE TABS -->
    <!-- ===================== -->
    <div class="tab-content border border-top-0 p-4">

        <!-- TAB PACIENTE -->
        <div class="tab-pane fade show active" id="tabPaciente">
            <div class="row">

                <!-- 8. Apellido Paterno -->
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-bold">8. Apellido Paterno</label>
                    <input class="form-control <?= $esPrefill ? 'bg-light' : '' ?>" name="apellido_paterno"
                        value="<?= esc($prefill['apepat'] ?? '') ?>" <?= $esPrefill ? 'disabled' : '' ?>>
                    <?php if ($esPrefill): ?>
                        <input type="hidden" name="apellido_paterno" value="<?= esc($prefill['apepat'] ?? '') ?>">
                    <?php endif; ?>
                </div>

                <!-- 9. Apellido materno -->
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-bold">9. Apellido materno</label>
                    <input class="form-control <?= $esPrefill ? 'bg-light' : '' ?>" name="apellido_materno"
                        value="<?= esc($prefill['apemat'] ?? '') ?>" <?= $esPrefill ? 'disabled' : '' ?>>
                    <?php if ($esPrefill): ?>
                        <input type="hidden" name="apellido_materno" value="<?= esc($prefill['apemat'] ?? '') ?>">
                    <?php endif; ?>
                </div>

                <!-- 10. Nombres -->
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-bold">10. Nombres</label>
                    <input class="form-control <?= $esPrefill ? 'bg-light' : '' ?>" name="nombres"
                        value="<?= esc($prefill['nombres'] ?? '') ?>" <?= $esPrefill ? 'disabled' : '' ?>>
                    <?php if ($esPrefill): ?>
                        <input type="hidden" name="nombres" value="<?= esc($prefill['nombres'] ?? '') ?>">
                    <?php endif; ?>
                </div>

                <!-- 11. Fecha de Nacimiento -->
                <div class="col-md-3 mb-3">
                    <label class="form-label fw-bold">11. Fecha de Nacimiento</label>
                    <input type="date" class="form-control" name="fecha_nacimiento" id="fecha_nacimiento"
                        value="<?= isset($prefill['fecha_nac']) ? substr($prefill['fecha_nac'], 0, 10) : '' ?>">
                </div>

                <!-- 12. Edad -->
                <div class="col-md-2 mb-3">
                    <label class="form-label fw-bold">12. Edad</label>
                    <input type="number" class="form-control <?= $esPrefill ? 'bg-light' : '' ?>" name="edad" id="edad"
                        value="<?= esc($prefill['edad'] ?? '') ?>" <?= $esPrefill ? 'disabled' : '' ?>>
                    <?php if ($esPrefill): ?>
                        <input type="hidden" name="edad" value="<?= esc($prefill['edad'] ?? '') ?>">
                    <?php endif; ?>
                </div>

                <!-- Tipo edad -->
                <div class="col-md-2 mb-3">
                    <label class="form-label">Tipo edad</label>
                    <select class="form-select <?= $esPrefill ? 'bg-light' : '' ?>" name="tipo_edad" <?= $esPrefill ? 'disabled' : 'disabled' ?>>
                        <option value="A" <?= ($prefill['tipo_edad'] ?? '') == 'A' ? 'selected' : '' ?>>Años</option>
                        <option value="M" <?= ($prefill['tipo_edad'] ?? '') == 'M' ? 'selected' : '' ?>>Meses</option>
                        <option value="D" <?= ($prefill['tipo_edad'] ?? '') == 'D' ? 'selected' : '' ?>>Días</option>
                    </select>
                    <?php if ($esPrefill): ?>
                        <input type="hidden" name="tipo_edad" value="<?= esc($prefill['tipo_edad'] ?? 'A') ?>">
                    <?php endif; ?>
                </div>

                <!-- 13. Sexo -->
                <div class="col-md-2 mb-3">
                    <label class="form-label fw-bold">13. Sexo</label>
                    <select class="form-select <?= $esPrefill ? 'bg-light' : '' ?>" name="sexo" <?= $esPrefill ? 'disabled' : 'disabled' ?>>
                        <option value="M" <?= ($prefill['sexo'] ?? '') == 'M' ? 'selected' : '' ?>>Masculino</option>
                        <option value="F" <?= ($prefill['sexo'] ?? '') == 'F' ? 'selected' : '' ?>>Femenino</option>
                    </select>
                    <?php if ($esPrefill): ?>
                        <input type="hidden" name="sexo" value="<?= esc($prefill['sexo'] ?? '') ?>">
                    <?php endif; ?>
                </div>

                <!-- 14. Teléfono/Celular -->
                <div class="col-md-3 mb-3">
                    <label class="form-label fw-bold">14. Teléfono/Celular</label>
                    <input class="form-control" name="telefono_paciente" value="<?= esc($prefill['telefono'] ?? '') ?>">
                </div>

                <!-- 15. Historia Clínica N° -->
                <div class="col-md-3 mb-3">
                    <label class="form-label fw-bold">15. Historia Clínica N°</label>
                    <input class="form-control <?= $esPrefill ? 'bg-light' : '' ?>" name="nro_historia_clinica"
                        value="<?= esc($prefill['hc'] ?? '') ?>" <?= $esPrefill ? 'disabled' : '' ?>>
                    <?php if ($esPrefill): ?>
                        <input type="hidden" name="nro_historia_clinica" value="<?= esc($prefill['hc'] ?? '') ?>">
                    <?php endif; ?>
                </div>

                <!-- 16. Nacionalidad -->
                <div class="col-md-3 mb-3">
                    <label class="form-label fw-bold">16. Nacionalidad</label>
                    <input type="text" class="form-control bg-light"
                        value="<?= esc($prefill['nom_nacionalidad'] ?? '') ?>" disabled>
                </div>

                <!-- 17. Documento de identidad -->
                <div class="col-md-3 mb-3">
                    <label class="form-label fw-bold">17. Documento de identidad</label>
                    <select id="tipo_documento" name="tipo_documento"
                        class="form-select <?= $esPrefill ? 'bg-light' : '' ?>" <?= $esPrefill ? 'disabled' : '' ?>>
                        <option value="">-- Seleccionar --</option>
                        <?php foreach ($tiposDocumento as $td): ?>
                            <option value="<?= $td->valor ?>" <?= ($prefill['tipo_doc'] ?? '') == $td->valor ? 'selected' : '' ?>>
                                <?= esc($td->nombre) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <?php if ($esPrefill): ?>
                        <input type="hidden" name="tipo_documento" value="<?= esc($prefill['tipo_doc'] ?? '') ?>">
                    <?php endif; ?>
                </div>

                <!-- N° documento -->
                <div class="col-md-3 mb-3">
                    <label class="form-label fw-bold">N° documento</label>
                    <input id="nro_documento" class="form-control <?= $esPrefill ? 'bg-light' : '' ?>"
                        name="nro_documento" value="<?= esc($prefill['dni'] ?? '') ?>" <?= $esPrefill ? 'disabled' : '' ?>>
                    <?php if ($esPrefill): ?>
                        <input type="hidden" name="nro_documento" value="<?= esc($prefill['dni'] ?? '') ?>">
                    <?php endif; ?>
                </div>

                <!-- 18. Gestante -->
                <div class="col-md-3 mb-3">
                    <label class="form-label fw-bold">18. Gestante</label>
                    <select class="form-select" name="gestante" id="gestante">
                        <option value="">-- Seleccionar --</option>
                        <option value="S" <?= (isset($prefill['gestante']) && $prefill['gestante'] == 'S') ? 'selected' : '' ?>>Sí</option>
                        <option value="N" <?= (isset($prefill['gestante']) && $prefill['gestante'] == 'N') ? 'selected' : '' ?>>No</option>
                        <option value="I" <?= (isset($prefill['gestante']) && $prefill['gestante'] == 'I') ? 'selected' : '' ?>>Ignorado</option>
                    </select>
                </div>

                <!-- 19. Ocupación -->
                <div class="col-md-5 mb-3">
                    <label class="form-label fw-bold">19. Ocupación</label>
                    <input class="form-control" name="ocupacion" value="<?= esc($prefill['ocupacion'] ?? '') ?>">
                </div>

                <!-- 20. Tiene comorbilidad -->
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-bold">20. ¿Tiene comorbilidad?</label>
                    <select class="form-select" name="tiene_comorbilidad" id="tiene_comorbilidad">
                        <option value="">-- Seleccionar --</option>
                        <option value="1" <?= (isset($prefill['tiene_comorbilidad']) && $prefill['tiene_comorbilidad'] == '1') ? 'selected' : '' ?>>Sí</option>
                        <option value="0" <?= (isset($prefill['tiene_comorbilidad']) && $prefill['tiene_comorbilidad'] == '0') ? 'selected' : '' ?>>No</option>
                    </select>
                </div>

                <!-- Especifique comorbilidad -->
                <div class="col-md-6 mb-3 <?= (isset($prefill['tiene_comorbilidad']) && $prefill['tiene_comorbilidad'] == '1') ? '' : 'd-none' ?>"
                    id="bloqueComorbilidadEspecificar">
                    <div class="card p-3 bg-light h-100 justify-content-center">
                        <label class="form-label fw-semibold">Especifique comorbilidad</label>
                        <input type="text" class="form-control" name="comorbilidad_especificar"
                            id="comorbilidad_especificar" value="<?= esc($prefill['comorbilidad_especificar'] ?? '') ?>"
                            placeholder="Detalle las comorbilidades aquí...">
                    </div>
                </div>

                <!-- 21. Etnia o raza -->
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">21. Etnia o raza</label>
                    <select name="etnia" id="etnia" class="form-select <?= $esPrefill ? 'bg-light' : '' ?>"
                        <?= $esPrefill ? 'disabled' : 'disabled' ?>>
                        <option value="">-- Seleccionar --</option>
                        <?php if (!empty($etnias)): ?>
                            <?php foreach ($etnias as $e): ?>
                                <option value="<?= esc($e->valor) ?>" <?= ($prefill['etniaproc'] ?? '') == $e->valor ? 'selected' : '' ?>>
                                    <?= esc($e->nombre) ?>
                                </option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                    <?php if ($esPrefill): ?>
                        <input type="hidden" name="etnia" value="<?= esc($prefill['etniaproc'] ?? '') ?>">
                    <?php endif; ?>
                </div>

                <!-- =============================== -->
                <!-- BLOQUE PARA MENOR DE EDAD -->
                <!-- Se activa si edad <= 16 -->
                <!-- =============================== -->
                <div class="col-12 mt-3 d-none" id="bloqueApoderado">
                    <div class="card p-3 border-primary bg-light bg-opacity-10">
                        <h6 class="text-primary mb-3 fw-bold">
                            Datos del apoderado / familiar (obligatorio si es menor de edad)
                        </h6>
                        <div class="row">
                            <!-- 22. Si es menor de edad: nombre del padre, madre o tutor -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">22. Nombre del padre, madre o tutor</label>
                                <input type="text" class="form-control" name="nombre_apoderado"
                                    placeholder="Nombre completo"
                                    value="<?= esc($prefill['nombre_apoderado'] ?? '') ?>">
                            </div>

                            <!-- 23. Vínculo -->
                            <div class="col-md-3 mb-3">
                                <label class="form-label fw-bold">23. Vínculo</label>
                                <input type="text" class="form-control" name="vinculo_apoderado"
                                    placeholder="Padre, Madre, Tutor"
                                    value="<?= esc($prefill['vinculo_apoderado'] ?? '') ?>">
                            </div>

                            <!-- 24. Celular (Apoderado) -->
                            <div class="col-md-3 mb-3">
                                <label class="form-label fw-bold">24. Celular</label>
                                <input type="tel" class="form-control" name="celular_apoderado"
                                    id="celular_apoderado" maxlength="20" inputmode="tel"
                                    autocomplete="tel" placeholder="Celular del apoderado"
                                    value="<?= esc($prefill['celular_apoderado'] ?? '') ?>">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Dirección de residencia actual -->
                <div class="col-12 mt-4">
                    <hr>
                    <h5 class="text-primary mb-3 fw-bold">Dirección de residencia actual</h5>
                </div>

                <!-- País de residencia -->
                <input type="hidden" id="init_dep" value="<?= $prefill['coddep'] ?? '' ?>">
                <input type="hidden" id="init_prov" value="<?= $prefill['codprov'] ?? '' ?>">
                <input type="hidden" id="init_dist" value="<?= $prefill['coddist'] ?? '' ?>">
                <input type="hidden" id="init_loc" value="<?= $prefill['localidad_residencia'] ?? '' ?>">

                <div class="col-md-3 mb-3">
                    <label class="form-label fw-bold">País de residencia</label>
                    <select id="pais_residencia" name="pais_residencia"
                        class="form-select <?= $esPrefill ? 'bg-light' : '' ?>" <?= $esPrefill ? 'disabled' : '' ?>></select>
                    <?php if ($esPrefill): ?>
                        <input type="hidden" name="pais_residencia"
                            value="<?= esc($prefill['pais_residencia'] ?? '171') ?>">
                    <?php endif; ?>
                </div>

                <!-- 25. Departamento -->
                <div class="col-md-3 mb-3">
                    <label class="form-label fw-bold">25. Departamento</label>
                    <?php if ($esPrefill): ?>
                        <input type="text" class="form-control bg-light" value="<?= esc($prefill['nomdep'] ?? '') ?>"
                            disabled>
                        <input type="hidden" id="departamento_residencia" name="departamento_residencia"
                            value="<?= $prefill['coddep'] ?? '' ?>">
                    <?php else: ?>
                        <select id="departamento_residencia" name="departamento_residencia" class="form-select"></select>
                    <?php endif; ?>
                </div>

                <!-- 26. Provincia -->
                <div class="col-md-3 mb-3">
                    <label class="form-label fw-bold">26. Provincia</label>
                    <?php if ($esPrefill): ?>
                        <input type="text" class="form-control bg-light" value="<?= esc($prefill['nomprov'] ?? '') ?>"
                            disabled>
                        <input type="hidden" id="provincia_residencia" name="provincia_residencia"
                            value="<?= $prefill['codprov'] ?? '' ?>">
                    <?php else: ?>
                        <select id="provincia_residencia" name="provincia_residencia" class="form-select" disabled></select>
                    <?php endif; ?>
                </div>

                <!-- 27. Distrito -->
                <div class="col-md-3 mb-3">
                    <label class="form-label fw-bold">27. Distrito</label>
                    <?php if ($esPrefill): ?>
                        <input type="text" class="form-control bg-light" value="<?= esc($prefill['nomdist'] ?? '') ?>"
                            disabled>
                        <input type="hidden" id="distrito_residencia" name="distrito_residencia"
                            value="<?= $prefill['coddist'] ?? '' ?>">
                    <?php else: ?>
                        <select id="distrito_residencia" name="distrito_residencia" class="form-select" disabled></select>
                    <?php endif; ?>
                </div>

                <!-- 28. Localidad -->
                <div class="col-md-3 mb-3">
                    <label class="form-label fw-bold">28. Localidad</label>
                    <select id="localidad_residencia" name="localidad_residencia" class="form-select" <?= $esPrefill ? '' : 'disabled' ?>></select>
                </div>

                <!-- 29. Dirección -->
                <div class="col-md-9 mb-3">
                    <label class="form-label fw-bold">29. Dirección</label>
                    <input class="form-control <?= $esPrefill ? 'bg-light' : '' ?>" name="nombre_via"
                        value="<?= esc($prefill['direccion'] ?? '') ?>" <?= $esPrefill ? 'disabled' : '' ?>>
                    <?php if ($esPrefill): ?>
                        <input type="hidden" name="nombre_via" value="<?= esc($prefill['direccion'] ?? '') ?>">
                    <?php endif; ?>
                </div>

                <!-- 30. Zona de residencia -->
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-bold">30. Zona de residencia</label>
                    <select class="form-select <?= $esPrefill ? 'bg-light' : '' ?>" name="zona_residencia" <?= $esPrefill ? 'disabled' : '' ?>>
                        <option value="U" <?= ($prefill['zona_residencia'] ?? '') == 'U' ? 'selected' : '' ?>>Urbano
                        </option>
                        <option value="R" <?= ($prefill['zona_residencia'] ?? '') == 'R' ? 'selected' : '' ?>>Rural
                        </option>
                    </select>
                    <?php if ($esPrefill): ?>
                        <input type="hidden" name="zona_residencia" value="<?= esc($prefill['zona_residencia'] ?? 'U') ?>">
                    <?php endif; ?>
                </div>

                <!-- 31. Tipo de vía -->
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-bold">31. Tipo de vía</label>
                    <input class="form-control <?= $esPrefill ? 'bg-light' : '' ?>" name="tipo_via_display"
                        value="<?= esc($prefill['nom_tipo_via'] ?? ($prefill['tipo_via'] ?? '')) ?>" <?= $esPrefill ? 'disabled' : '' ?>>
                    <?php if ($esPrefill): ?>
                        <input type="hidden" name="tipo_via" value="<?= esc($prefill['tipo_via'] ?? '') ?>">
                    <?php endif; ?>
                </div>

                <!-- 32. Nombre de vía -->
                <div class="col-md-8 mb-3">
                    <label class="form-label fw-bold">32. Nombre de vía</label>
                    <input type="text" class="form-control bg-light" value="<?= esc($prefill['direccion'] ?? '') ?>"
                        disabled>
                </div>

                <!-- 33. Manzana -->
                <div class="col-md-2 mb-3">
                    <label class="form-label fw-bold">33. Mz</label>
                    <input class="form-control <?= $esPrefill ? 'bg-light' : '' ?>" name="manzana"
                        value="<?= esc($prefill['manzana'] ?? '') ?>" <?= $esPrefill ? 'disabled' : '' ?>>
                    <?php if ($esPrefill): ?>
                        <input type="hidden" name="manzana" value="<?= esc($prefill['manzana'] ?? '') ?>">
                    <?php endif; ?>
                </div>

                <!-- 34. Lote -->
                <div class="col-md-2 mb-3">
                    <label class="form-label fw-bold">34. Lote</label>
                    <input class="form-control <?= $esPrefill ? 'bg-light' : '' ?>" name="lote"
                        value="<?= esc($prefill['lote'] ?? '') ?>" <?= $esPrefill ? 'disabled' : '' ?>>
                    <?php if ($esPrefill): ?>
                        <input type="hidden" name="lote" value="<?= esc($prefill['lote'] ?? '') ?>">
                    <?php endif; ?>
                </div>

                <!-- 35. Número de puerta -->
                <div class="col-md-2 mb-3">
                    <label class="form-label fw-bold">35. N° Puerta</label>
                    <input type="text" class="form-control bg-light" value="<?= esc($prefill['num_puerta'] ?? '') ?>"
                        disabled>
                </div>

                <!-- 36. Interior -->
                <div class="col-md-2 mb-3">
                    <label class="form-label fw-bold">36. Interior</label>
                    <input class="form-control <?= $esPrefill ? 'bg-light' : '' ?>" name="interior"
                        value="<?= esc($prefill['interior'] ?? '') ?>" <?= $esPrefill ? 'disabled' : '' ?>>
                    <?php if ($esPrefill): ?>
                        <input type="hidden" name="interior" value="<?= esc($prefill['interior'] ?? '') ?>">
                    <?php endif; ?>
                </div>

                <!-- 37. Block -->
                <div class="col-md-2 mb-3">
                    <label class="form-label fw-bold">37. Block</label>
                    <input class="form-control <?= $esPrefill ? 'bg-light' : '' ?>" name="block"
                        value="<?= esc($prefill['block'] ?? '') ?>" <?= $esPrefill ? 'disabled' : '' ?>>
                    <?php if ($esPrefill): ?>
                        <input type="hidden" name="block" value="<?= esc($prefill['block'] ?? '') ?>">
                    <?php endif; ?>
                </div>

                <!-- 38. Kilómetro -->
                <div class="col-md-2 mb-3">
                    <label class="form-label fw-bold">38. Kilómetro</label>
                    <input class="form-control <?= $esPrefill ? 'bg-light' : '' ?>" name="kilometro"
                        value="<?= esc($prefill['kilometro'] ?? '') ?>" <?= $esPrefill ? 'disabled' : '' ?>>
                    <?php if ($esPrefill): ?>
                        <input type="hidden" name="kilometro" value="<?= esc($prefill['kilometro'] ?? '') ?>">
                    <?php endif; ?>
                </div>

                <!-- 39. Agrupamiento humano -->
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-bold">39. Agrupamiento humano</label>
                    <select class="form-select bg-light" disabled>
                        <option value="">-- Seleccionar --</option>
                        <?php foreach ($agrupamientos as $ag): ?>
                            <option value="<?= $ag->valor ?>" <?= (($prefill['agrup_rural'] ?? '') == $ag->valor) ? 'selected' : '' ?>><?= esc($ag->nombre) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- 40. Nombre del agrupamiento -->
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-bold">40. Nombre de agrupamiento</label>
                    <input class="form-control <?= $esPrefill ? 'bg-light' : '' ?>" name="agrupamiento"
                        value="<?= esc($prefill['nombre_agrup'] ?? '') ?>" <?= $esPrefill ? 'disabled' : '' ?>>
                    <?php if ($esPrefill): ?>
                        <input type="hidden" name="agrupamiento" value="<?= esc($prefill['nombre_agrup'] ?? '') ?>">
                    <?php endif; ?>
                </div>

                <!-- 41. Referencia -->
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-bold">41. Referencia</label>
                    <input class="form-control" name="referencia" value="<?= esc($prefill['referencia'] ?? '') ?>">
                </div>

                <!-- Coordenadas (Comentadas visualmente) -->
                <input type="hidden" name="longitud" value="<?= esc($prefill['longitud'] ?? '') ?>">
                <input type="hidden" name="latitud" value="<?= esc($prefill['latitud'] ?? '') ?>">
                <input type="hidden" name="altitud" value="<?= esc($prefill['altitud'] ?? '') ?>">

                <!-- INGRESO DESDE OTRO PAÍS -->
                <div class="col-12 mt-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="chkIngresoPais"
                            name="ingreso_desde_otro_pais" value="1">
                        <label class="form-check-label fw-bold" for="chkIngresoPais">
                            El paciente ingresó recientemente desde otro país
                        </label>
                    </div>
                </div>

                <div class="col-12 mt-3 d-none" id="bloqueIngresoPais">
                    <hr>
                    <h6 class="text-primary mb-3 fw-bold">Datos de ingreso al país</h6>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">País de procedencia</label>
                            <select class="form-select" id="pais_procedencia" name="pais_origen">
                                <option value="">-- Seleccione país --</option>
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Fecha de ingreso al país</label>
                            <input type="date" class="form-control" name="fecha_ingreso_pais">
                        </div>
                    </div>
                </div>

            </div>
        </div>
        <!-- TAB DATOS CLÍNICOS -->
        <div class="tab-pane fade" id="tabEpi">
            <div class="row">

                <div class="col-md-4">
                    <label class="form-label fw-bold">43. Fecha inicio de síntomas</label>
                    <input type="date" id="fecha_inicio_sintomas"
                        class="form-control <?= $esPrefill ? 'bg-light' : '' ?>" name="fecha_inicio_sintomas"
                        value="<?= isset($prefill['fecha_ini']) ? substr($prefill['fecha_ini'], 0, 10) : '' ?>"
                        <?= $esPrefill ? 'disabled' : '' ?>>
                    <?php if ($esPrefill): ?>
                        <input type="hidden" name="fecha_inicio_sintomas"
                            value="<?= isset($prefill['fecha_ini']) ? substr($prefill['fecha_ini'], 0, 10) : '' ?>">
                    <?php endif; ?>
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-bold">44. Tiempo de enfermedad (días)</label>
                    <input type="number" id="tiempo_enfermedad" class="form-control" name="tiempo_enfermedad"
                        value="<?= esc($prefill['tiempo_enfermedad'] ?? '') ?>">
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-bold">45. Forma de inicio</label>
                    <select class="form-select" name="forma_inicio">
                        <option value="">-- Seleccionar --</option>
                        <option value="B">Brusco</option>
                        <option value="I">Insidioso</option>
                    </select>
                </div>

            </div>

            <hr>

            <?php
            // Mapear los síntomas activos de la ficha para buscar rápido (vacío en registro)
            $fichaSintomasMap = [];

            // Función helper para renderizar un checkbox de síntoma
            if (!function_exists('renderSintomaCheckbox')) {
                function renderSintomaCheckbox($id, $label, $evalType = 'eval1', $fichaSintomasMap = [], $extraHtml = '')
                {
                    $isChecked = false;
                    $otroSintomaVal = '';
                    if (isset($fichaSintomasMap[$id])) {
                        $sf = $fichaSintomasMap[$id];
                        if ($evalType === 'eval1' && ($sf['eval_1'] ?? '') == '1') {
                            $isChecked = true;
                        } elseif ($evalType === 'eval2' && ($sf['eval_2'] ?? '') == '1') {
                            $isChecked = true;
                        }
                        $otroSintomaVal = $sf['otro_sintoma'] ?? '';
                    }

                    $checkboxId = "sintoma_check_{$id}_{$evalType}";
                    $idInputName = "sintomas[{$id}][id_sintoma]";
                    $evalInputName = "sintomas[{$id}][{$evalType}]";

                    $disabledAttr = $isChecked ? '' : 'disabled';
                    $checkedAttr = $isChecked ? 'checked' : '';

                    if ($id == 37) {
                        $inputStyle = $isChecked ? '' : 'display: none;';
                        $extraHtml = '&nbsp;&nbsp;<input type="text" name="sintomas[' . $id . '][otro_sintoma]" value="' . esc($otroSintomaVal) . '" id="sintoma_otro_text" class="form-control form-control-sm d-inline-block border-primary text-dark px-2 py-1" style="width: 250px; ' . $inputStyle . '" placeholder="Especificar" ' . $disabledAttr . '>';
                    }

                    return '
                    <div class="form-check mb-2 d-inline-flex align-items-center flex-wrap" style="width: 100%;">
                        <input class="form-check-input sintoma-checkbox me-2" type="checkbox" id="' . $checkboxId . '" data-id="' . $id . '" data-eval="' . $evalType . '" ' . $checkedAttr . '>
                        <label class="form-check-label fw-semibold text-dark mb-0 me-2" for="' . $checkboxId . '">' . esc($label) . '</label>
                        ' . $extraHtml . '
                        <input type="hidden" name="' . $idInputName . '" value="' . $id . '" id="sintoma_id_' . $id . '_' . $evalType . '" class="sintoma-input-' . $id . '" ' . $disabledAttr . '>
                        <input type="hidden" name="' . $evalInputName . '" value="1" id="sintoma_val_' . $id . '_' . $evalType . '" ' . $disabledAttr . '>
                    </div>';
                }
            }

            if (!function_exists('renderSintomaNoBD')) {
                function renderSintomaNoBD($label, $extraHtml = '')
                {
                    return '
                    <div class="form-check mb-2 text-muted">
                        <input class="form-check-input border-warning" type="checkbox" disabled style="border-style: dashed;">
                        <label class="form-check-label text-warning-emphasis mb-0">' . esc($label) . ' <span class="badge bg-warning-subtle text-warning border border-warning px-1 py-0" style="font-size: 0.7rem;">No en BD</span></label>
                        ' . $extraHtml . '
                    </div>';
                }
            }
            ?>

            <div class="card mb-4 border-primary border-opacity-25 shadow-sm">
                <div class="card-header bg-primary bg-opacity-10 py-2">
                    <h6 class="card-title mb-0 fw-bold text-primary">Clasificación clínica</h6>
                </div>
                <div class="card-body">
                    <div class="d-flex gap-4">
                        <div class="form-check">
                            <input class="form-check-input" type="radio" id="class_leve" value="LEVE"
                                <?= ($prefill['clasificacion_clinica'] ?? '') === 'LEVE' ? 'checked' : '' ?> disabled>
                            <label class="form-check-label fw-semibold text-dark mb-0" for="class_leve">
                                Leptospirosis leve
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" id="class_mod_sev" value="MODERADA_SEVERA"
                                <?= ($prefill['clasificacion_clinica'] ?? '') === 'MODERADA_SEVERA' ? 'checked' : '' ?>
                                disabled>
                            <label class="form-check-label fw-semibold text-dark mb-0" for="class_mod_sev">
                                Leptospirosis Grave
                            </label>
                        </div>
                        <input type="hidden" name="clasificacion_clinica" id="clasificacion_clinica_hidden"
                            value="<?= esc($prefill['clasificacion_clinica'] ?? '') ?>">
                    </div>
                </div>
            </div>

            <div class="row">
                <!-- Columna 1: Signos leves -->
                <div class="col-lg-6 mb-4">
                    <div class="card h-100 border-light shadow-sm">
                        <div class="card-header bg-light py-2">
                            <h6 class="card-title mb-0 fw-bold text-secondary">46. Signos y síntomas (Signos leves)</h6>
                        </div>
                        <div class="card-body">
                            <!-- Fiebre > 38 °C (con T° input) -->
                            <?= renderSintomaCheckbox(1, 'Fiebre > 38 °C', 'eval1', $fichaSintomasMap) ?>

                            <?= renderSintomaCheckbox(44, 'Cefalea leve', 'eval1', $fichaSintomasMap) ?>
                            <?= renderSintomaCheckbox(45, 'Dolor de pantorrillas leve', 'eval1', $fichaSintomasMap) ?>
                            <?= renderSintomaCheckbox(46, 'Dolor lumbar leve', 'eval1', $fichaSintomasMap) ?>
                            <?= renderSintomaCheckbox(47, 'Dolor abdominal leve', 'eval1', $fichaSintomasMap) ?>
                            <?= renderSintomaCheckbox(19, 'Vómitos', 'eval1', $fichaSintomasMap) ?>
                            <?= renderSintomaCheckbox(16, 'Diarrea', 'eval1', $fichaSintomasMap) ?>
                            <?= renderSintomaCheckbox(4, 'Astenia', 'eval1', $fichaSintomasMap) ?>
                            <?= renderSintomaCheckbox(11, 'Tos', 'eval1', $fichaSintomasMap) ?>
                            <?= renderSintomaCheckbox(7, 'Escalofríos', 'eval1', $fichaSintomasMap) ?>

                            <!-- Inyección conjuntival y Fotofobia ya están en la BD -->
                            <?= renderSintomaCheckbox(38, 'Inyección conjuntival', 'eval1', $fichaSintomasMap) ?>
                            <?= renderSintomaCheckbox(39, 'Fotofobia', 'eval1', $fichaSintomasMap) ?>

                            <!-- Otros (con input de texto) -->
                            <?= renderSintomaCheckbox(37, 'Otros', 'eval1', $fichaSintomasMap) ?>
                        </div>
                    </div>
                </div>

                <!-- Columna 2: Signos de alarma -->
                <div class="col-lg-6 mb-4">
                    <div
                        class="card h-100 border-danger border-opacity-25 shadow-sm bg-danger bg-opacity-10 bg-gradient">
                        <div class="card-header bg-danger bg-opacity-10 border-danger border-opacity-25 py-2">
                            <h6 class="card-title mb-0 fw-bold text-danger">Signos de alarma</h6>
                        </div>
                        <div class="card-body">
                            <?= renderSintomaCheckbox(48, 'Cefalea intensa', 'eval1', $fichaSintomasMap) ?>
                            <?= renderSintomaCheckbox(49, 'Dolor de pantorrillas severa', 'eval1', $fichaSintomasMap) ?>
                            <?= renderSintomaCheckbox(50, 'Dolor lumbar severo', 'eval1', $fichaSintomasMap) ?>
                            <?= renderSintomaCheckbox(51, 'Dolor abdominal severo', 'eval1', $fichaSintomasMap) ?>
                            <?= renderSintomaCheckbox(30, 'Ictericia', 'eval1', $fichaSintomasMap) ?>
                            <?= renderSintomaCheckbox(12, 'Dificultad respiratoria', 'eval1', $fichaSintomasMap) ?>
                            <?= renderSintomaCheckbox(52, 'Tos con rasgos de sangre', 'eval1', $fichaSintomasMap) ?>

                            <!-- Dolor torácico e Hipotensión ya están en la BD -->
                            <?= renderSintomaCheckbox(40, 'Dolor torácico', 'eval1', $fichaSintomasMap) ?>
                            <?= renderSintomaCheckbox(41, 'Hipotensión', 'eval1', $fichaSintomasMap) ?>

                            <!-- Alteración cardiaca -->
                            <?= renderSintomaCheckbox(28, 'Alteración cardiaca', 'eval1', $fichaSintomasMap) ?>

                            <!-- Signos de shock y Hemorragia ya están en la BD -->
                            <?= renderSintomaCheckbox(42, 'Signos de shock', 'eval1', $fichaSintomasMap) ?>
                            <?= renderSintomaCheckbox(43, 'Hemorragia', 'eval1', $fichaSintomasMap) ?>

                            <?= renderSintomaCheckbox(27, 'Oliguria/Anuria', 'eval1', $fichaSintomasMap) ?>
                            <?= renderSintomaCheckbox(36, 'Trastorno del sensorio', 'eval1', $fichaSintomasMap) ?>
                            <?= renderSintomaCheckbox(35, 'Rigidez de Nuca', 'eval1', $fichaSintomasMap) ?>

                            <div class="mt-3 pt-3 border-top border-danger border-opacity-25">
                                <?php
                                $shockActivo = false;
                                if (isset($fichaSintomasMap[42])) {
                                    $shockActivo = (($fichaSintomasMap[42]['eval_1'] ?? '') == '1');
                                }
                                $hemoActivo = false;
                                if (isset($fichaSintomasMap[43])) {
                                    $hemoActivo = (($fichaSintomasMap[43]['eval_1'] ?? '') == '1');
                                }
                                ?>
                                <div class="mb-3">
                                    <label for="signo_alarma_especificar_1" class="form-label fw-semibold">Especificar signo de shock</label>
                                    <input type="text" class="form-control signo-alarma-especificar"
                                        id="signo_alarma_especificar_1" name="signo_alarma_especificar_1"
                                        maxlength="255" value="<?= $shockActivo ? esc($prefill['signo_alarma_especificar_1'] ?? '') : '' ?>"
                                        placeholder="Describa signo de shock"
                                        <?= $shockActivo ? '' : 'disabled' ?>>
                                </div>
                                <div>
                                    <label for="signo_alarma_especificar_2" class="form-label fw-semibold">Especificar signo de hemorragia</label>
                                    <input type="text" class="form-control signo-alarma-especificar"
                                        id="signo_alarma_especificar_2" name="signo_alarma_especificar_2"
                                        maxlength="255" value="<?= $hemoActivo ? esc($prefill['signo_alarma_especificar_2'] ?? '') : '' ?>"
                                        placeholder="Describa signo de hemorragia"
                                        <?= $hemoActivo ? '' : 'disabled' ?>>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- TAB ANTECEDENTES -->
        <!-- <div class="tab-pane fade" id="tabAntecedentes">
            <h6 class="fw-bold mb-3">
                Antecedentes (últimas 3–4 semanas antes de enfermar)
            </h6>

            <div class="table-responsive">
                <table class="table table-bordered table-sm align-middle">
                    <thead class="table-light text-center">
                        <tr>
                            <th>Antecedente</th>
                            <th>Fecha</th>
                            <th>Departamento</th>
                            <th>Provincia</th>
                            <th>Lugar/Distrito</th>
                            <th>Días</th>
                        </tr>
                    </thead>
                    <tbody>

                        <?php
                        $antecedentes = [
                            'VIAJE' => 'Viaje',
                            'AGUA' => 'Agua estancada / inundaciones',
                            'RIO' => 'Río / lago / piscinas/ canales/ etc.',
                            'CHARCA' => 'Charcas / barro/ suelo de estancia de animales',
                            'POZO' => 'Pozo séptico/ letrina/ desagüe',
                            'ANIMALES' => 'Porcinos/ vacunos/ canes',
                            'ROEDORES' => 'Ratas/ ratones/ mucas o zarigüeyas',
                            'OTRO' => 'Otros'
                        ];
                        ?>

                        <?php foreach ($antecedentes as $k => $v): ?>
                            <tr>
                                <td>
                                    <?= $v ?>
                                    <input type="hidden" name="antecedente_tipo[]" value="<?= $k ?>">
                                </td>
                                <td><input type="date" class="form-control form-control-sm" name="antecedente_fecha[]"></td>
                                <td><input type="text" class="form-control form-control-sm" name="antecedente_lugar[]"></td>
                                <td><input type="text" class="form-control form-control-sm" name="antecedente_provincia[]">
                                </td>
                                <td><input type="text" class="form-control form-control-sm"
                                        name="antecedente_departamento[]"></td>
                                <td><input type="number" class="form-control form-control-sm" name="antecedente_dias[]">
                                </td>
                            </tr>
                        <?php endforeach; ?>

                    </tbody>
                </table>
            </div>
        </div> -->
        <!-- TAB ANTECEDENTES -->
        <div class="tab-pane fade" id="tabAntecedentes">
            <div class="text-muted small mb-3">
                (En las últimas 3-4 semanas antes de enfermar)
            </div>

            <!-- Fila 1: Preguntas 47 - 50 -->
            <div class="card mb-4 border-light shadow-sm">
                <div class="card-body">
                    <div class="row">
                        <!-- Q47 -->
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-semibold">47. Tuvo leptospirosis anteriormente:</label>
                            <select class="form-select" name="tuvo_leptospirosis_anteriormente"
                                id="tuvo_leptospirosis_anteriormente">
                                <option value="">-- Seleccionar --</option>
                                <option value="1">Sí</option>
                                <option value="0">No</option>
                            </select>
                        </div>
                        <!-- Q48 -->
                        <div class="col-md-2 mb-3">
                            <label class="form-label fw-semibold">48. Año:</label>
                            <input type="number" class="form-control" name="tuvo_leptospirosis_ano"
                                id="tuvo_leptospirosis_ano" min="1900" max="<?= date('Y') ?>">
                        </div>
                        <!-- Q49 -->
                        <div class="col-md-3 mb-3">
                            <label class="form-label fw-semibold">49. Vacuna contra dengue:</label>
                            <select class="form-select" name="vacuna_dengue" id="vacuna_dengue">
                                <option value="">-- Seleccionar --</option>
                                <option value="1">Sí</option>
                                <option value="0">No</option>
                            </select>
                        </div>
                        <!-- Q50 -->
                        <div class="col-md-3 mb-3">
                            <label class="form-label fw-semibold">50. Vacuna contra fiebre amarilla:</label>
                            <select class="form-select" name="vacuna_fiebre_amarilla" id="vacuna_fiebre_amarilla">
                                <option value="">-- Seleccionar --</option>
                                <option value="1">Sí</option>
                                <option value="0">No</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Fila 2: Pregunta 51 (Viaje) -->
            <div class="card mb-4 border-light shadow-sm">
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-12">
                            <label class="form-label fw-semibold d-inline-block me-3">51. ¿Realizó algún viaje en el
                                último mes antes de enfermar?</label>
                            <div class="d-inline-block" style="width: 150px;">
                                <select class="form-select" name="realizo_viaje" id="realizo_viaje">
                                    <option value="">-- Seleccionar --</option>
                                    <option value="1">Sí</option>
                                    <option value="0">No</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Detalle de Viaje (2 filas equilibradas) -->
                    <div id="bloque_viaje_detalle"
                        class="d-none border rounded p-3 bg-light bg-opacity-50">
                        <span class="d-block fw-bold text-secondary mb-3">Si la respuesta es afirmativa, complete el
                            cuadro:</span>
                        <div class="bg-white border rounded p-3">
                            <div class="row g-3 mb-3">
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold" for="ant_pais_0">País</label>
                                    <select class="form-select select-pais-viaje" name="antecedente[0][pais]"
                                        id="ant_pais_0">
                                        <option value="">-- Seleccionar --</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold" for="ant_dep_0">Departamento</label>
                                    <select class="form-select ant-dep select-departamento" data-index="0"
                                        name="antecedente[0][departamento]" id="ant_dep_0">
                                        <option value="">-- Seleccionar --</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold" for="ant_prov_0">Provincia</label>
                                    <select class="form-select ant-prov select-provincia" data-index="0"
                                        name="antecedente[0][provincia]" id="ant_prov_0" disabled>
                                        <option value="">-- Seleccionar --</option>
                                    </select>
                                </div>
                            </div>
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold" for="ant_dist_0">Distrito</label>
                                    <select class="form-select ant-dist select-distrito" data-index="0"
                                        name="antecedente[0][distrito]" id="ant_dist_0" disabled>
                                        <option value="">-- Seleccionar --</option>
                                    </select>
                                </div>
                                <div class="col-md-5">
                                    <label class="form-label fw-semibold" for="ant_localidad_0">Localidad</label>
                                    <select class="form-select ant-loc select-localidad" data-index="0"
                                        name="antecedente[0][localidad]" id="ant_localidad_0" disabled>
                                        <option value="">-- Seleccionar --</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label fw-semibold" for="ant_fecha_0">Fecha</label>
                                    <input type="date" class="form-control" name="antecedente[0][fecha]"
                                        id="ant_fecha_0">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Fila 3: Preguntas 52 - 53 (Contacto con agua estancada) -->
            <div class="card mb-4 border-light shadow-sm">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">52. ¿Ha estado en contacto con agua estancada en los
                                últimos 30 días?</label>
                            <select class="form-select" name="contacto_agua_estancada" id="contacto_agua_estancada">
                                <option value="">-- Seleccionar --</option>
                                <option value="1">Sí</option>
                                <option value="0">No</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div id="bloque_agua_estancada_detalle"
                                class="d-none border rounded p-3 bg-light bg-opacity-50">
                                <label class="form-label fw-bold text-secondary d-block">53. Indique:</label>
                                <div class="d-flex flex-wrap gap-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="agua_inundaciones"
                                            id="agua_inundaciones" value="1">
                                        <label class="form-check-label" for="agua_inundaciones">Inundaciones</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="agua_letrina"
                                            id="agua_letrina" value="1">
                                        <label class="form-check-label" for="agua_letrina">Letrina/Desagüe</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="agua_otro" id="agua_otro"
                                            value="1">
                                        <label class="form-check-label" for="agua_otro">Otro</label>
                                    </div>
                                    <div class="flex-grow-1" id="wrapper_agua_otro_especificar" style="display: none;">
                                        <input type="text" class="form-control form-control-sm"
                                            name="agua_otro_especificar" id="agua_otro_especificar"
                                            placeholder="Especificar...">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Fila 4: Preguntas 54 - 55 (Actividades recreativas) -->
            <div class="card mb-4 border-light shadow-sm">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">54. ¿Ha realizado actividades
                                recreativas/ocupacionales en canales, lago o charco en los últimos 30 días?</label>
                            <select class="form-select" name="actividades_recreativas" id="actividades_recreativas">
                                <option value="">-- Seleccionar --</option>
                                <option value="1">Sí</option>
                                <option value="0">No</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div id="bloque_actividades_detalle"
                                class="d-none border rounded p-3 bg-light bg-opacity-50">
                                <label class="form-label fw-bold text-secondary d-block">55. Indique:</label>
                                <div class="d-flex flex-wrap gap-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="actividad_rio"
                                            id="actividad_rio" value="1">
                                        <label class="form-check-label" for="actividad_rio">Río</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="actividad_lago"
                                            id="actividad_lago" value="1">
                                        <label class="form-check-label" for="actividad_lago">Lago/laguna</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="actividad_piscina"
                                            id="actividad_piscina" value="1">
                                        <label class="form-check-label" for="actividad_piscina">Piscina</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="actividad_canales"
                                            id="actividad_canales" value="1">
                                        <label class="form-check-label" for="actividad_canales">Canales/acequias</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="actividad_charco"
                                            id="actividad_charco" value="1">
                                        <label class="form-check-label" for="actividad_charco">Charco/barro</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="actividad_corral"
                                            id="actividad_corral" value="1">
                                        <label class="form-check-label" for="actividad_corral">Corral de animales</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="actividad_otros"
                                            id="actividad_otros" value="1">
                                        <label class="form-check-label" for="actividad_otros">Otros</label>
                                    </div>
                                    <div class="flex-grow-1" id="wrapper_actividad_otros_especificar"
                                        style="display: none;">
                                        <input type="text" class="form-control form-control-sm"
                                            name="actividad_otros_especificar" id="actividad_otros_especificar"
                                            placeholder="Especificar...">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Fila 5: Pregunta 56 (Roedores) -->
            <div class="card mb-4 border-light shadow-sm">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">56. ¿Ha visto ratas o rastros de roedores dentro o
                                alrededor de su domicilio o lugar de trabajo?</label>
                            <div style="width: 200px;">
                                <select class="form-select" name="visto_roedores" id="visto_roedores">
                                    <option value="">-- Seleccionar --</option>
                                    <option value="1">Sí</option>
                                    <option value="0">No</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6" id="bloque_roedores_observacion" style="display: none;">
                            <label class="form-label fw-semibold">Observación</label>
                            <input type="text" class="form-control" name="visto_roedores_observacion"
                                id="visto_roedores_observacion" placeholder="Detalle adicional...">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Fila 6: Preguntas 57 - 58 (Cría de animales) -->
            <div class="card mb-4 border-light shadow-sm">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">57. ¿Cría animales en casa o trabaja con
                                animales?</label>
                            <select class="form-select" name="cria_animales" id="cria_animales">
                                <option value="">-- Seleccionar --</option>
                                <option value="1">Sí</option>
                                <option value="0">No</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div id="bloque_animales_detalle" class="d-none border rounded p-3 bg-light bg-opacity-50">
                                <label class="form-label fw-bold text-secondary d-block">58. Indique:</label>
                                <div class="d-flex flex-wrap gap-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="animal_perro"
                                            id="animal_perro" value="1">
                                        <label class="form-check-label" for="animal_perro">Perro</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="animal_gatos"
                                            id="animal_gatos" value="1">
                                        <label class="form-check-label" for="animal_gatos">Gatos</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="animal_bovinos"
                                            id="animal_bovinos" value="1">
                                        <label class="form-check-label" for="animal_bovinos">Bovinos</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="animal_porcinos"
                                            id="animal_porcinos" value="1">
                                        <label class="form-check-label" for="animal_porcinos">Porcinos</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="animal_equinos"
                                            id="animal_equinos" value="1">
                                        <label class="form-check-label" for="animal_equinos">Equinos</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="animal_otro"
                                            id="animal_otro" value="1">
                                        <label class="form-check-label" for="animal_otro">Otro</label>
                                    </div>
                                    <div class="flex-grow-1" id="wrapper_animal_otro_especificar"
                                        style="display: none;">
                                        <input type="text" class="form-control form-control-sm"
                                            name="animal_otro_especificar" id="animal_otro_especificar"
                                            placeholder="Especificar...">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- TAB V. LABORATORIO -->
        <div class="tab-pane fade" id="tabLaboratorio">

            <!-- VI. LABORATORIO CLÍNICO -->
            <!-- =============================== -->
            <h6 class="text-primary mb-3">Laboratorio clínico</h6>

            <div class="row">

                <div class="col-md-6">
                    <label class="form-label fw-bold">59. Hemograma:</label>
                    <input type="text" class="form-control" name="hemograma">
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-bold">60. Hematocrito:</label>
                    <input type="text" class="form-control" name="hto">
                </div>

                <div class="col-md-6 mt-3">
                    <label class="form-label fw-bold">61. Recuento de plaquetas:</label>
                    <input type="text" class="form-control" name="recuento_plaquetas">
                </div>

                <div class="col-md-6 mt-3">
                    <label class="form-label fw-bold">62. Proteínas en orina:</label>
                    <input type="text" class="form-control" name="proteinas_orina">
                </div>

            </div>

            <hr class="my-4">

            <!-- =============================== -->
            <!-- VII. LABORATORIO DE INVESTIGACIÓN -->
            <!-- =============================== -->
            <h6 class="text-primary mb-3">Laboratorio de investigación</h6>

            <div class="row">

                <!-- 63. Muestras obtenidas -->
                <div class="col-md-12">
                    <label class="form-label fw-bold mb-2">63. Muestras obtenidas:</label>

                    <div class="row g-2 align-items-center">
                        <div class="col-lg-8">
                            <div class="d-flex flex-wrap align-items-center gap-4">
                                <div class="form-check mb-0">
                                    <input class="form-check-input" type="checkbox" name="muestra_sangre_total" value="1">
                                    <label class="form-check-label text-nowrap">Sangre total</label>
                                </div>
                                <div class="form-check mb-0">
                                    <input class="form-check-input" type="checkbox" name="muestra_suero" value="1">
                                    <label class="form-check-label text-nowrap">Suero</label>
                                </div>
                                <div class="form-check mb-0">
                                    <input class="form-check-input" type="checkbox" name="muestra_orina" value="1">
                                    <label class="form-check-label text-nowrap">Orina</label>
                                </div>
                                <div class="form-check mb-0">
                                    <input class="form-check-input" type="checkbox" name="muestra_gota_gruesa" value="1">
                                    <label class="form-check-label text-nowrap">Gota gruesa o frotis</label>
                                </div>
                                <div class="form-check mb-0">
                                    <input class="form-check-input" type="checkbox" name="muestra_lcr" value="1">
                                    <label class="form-check-label text-nowrap">LCR</label>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4">
                            <div class="d-flex align-items-center justify-content-lg-end gap-2">
                                <label class="form-label mb-0 text-nowrap fw-semibold small">Fecha de toma de muestra:</label>
                                <input type="date" class="form-control form-control-sm" name="fecha_muestra" style="max-width: 165px;">
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Otros -->
                <div class="col-md-12 mt-3">
                    <label>Otros (especificar)</label>
                    <input type="text" class="form-control" name="otras_pruebas_muestra">
                </div>

                <!-- 64. Pruebas solicitadas -->
                <div class="col-md-12 mt-4">
                    <label class="form-label fw-bold mb-2">64. Pruebas solicitadas:</label>

                    <div class="d-flex flex-wrap align-items-center gap-4">
                        <div class="form-check mb-0">
                            <input class="form-check-input" type="checkbox" name="prueba_cultivo_sangre" value="1">
                            <label class="form-check-label text-nowrap">Cultivo de sangre</label>
                        </div>
                        <div class="form-check mb-0">
                            <input class="form-check-input" type="checkbox" name="prueba_cultivo_orina" value="1">
                            <label class="form-check-label text-nowrap">Cultivo de orina</label>
                        </div>
                        <div class="form-check mb-0">
                            <input class="form-check-input" type="checkbox" name="prueba_elisa" value="1">
                            <label class="form-check-label text-nowrap">ELISA</label>
                        </div>
                        <div class="form-check mb-0">
                            <input class="form-check-input" type="checkbox" name="prueba_mat" value="1">
                            <label class="form-check-label text-nowrap">Microaglutinación (MAT)</label>
                        </div>
                        <div class="form-check mb-0">
                            <input class="form-check-input" type="checkbox" name="prueba_pcr" value="1">
                            <label class="form-check-label text-nowrap">PCR</label>
                        </div>
                    </div>
                </div>

                <div class="col-md-12 mt-3">
                    <label>Otros (especificar)</label>
                    <input type="text" class="form-control" name="otras_pruebas_laboratorio">
                </div>

                <!-- 65. Muestras previas (Comentado temporalmente por solicitud)
                <div class="col-md-6 mt-4">
                    <label>Muestras previas enviadas</label><br>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="muestra_previa" value="1">
                        <label class="form-check-label">Sí</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="muestra_previa" value="0">
                        <label class="form-check-label">No</label>
                    </div>
                </div>

                <div class="col-md-6 mt-4">
                    <label>Fecha</label>
                    <input type="date" class="form-control" name="fecha_muestra_previa">
                </div>

                <div class="col-md-6 mt-3">
                    <label>Resultado</label>
                    <input type="text" class="form-control" name="resultado_laboratorio">
                </div>

                <div class="col-md-6 mt-3">
                    <label>Prueba</label>
                    <input type="text" class="form-control" name="prueba_resultado">
                </div>
                -->

            </div>
        </div>


        <!-- TAB VIII. RESULTADOS DE LABORATORIO -->
        <div class="tab-pane fade" id="tabResultados">

            <div class="row">

                <!-- =============================== -->
                <!-- 68. RESULTADOS PRIMERA MUESTRA -->
                <!-- =============================== -->
                <div class="col-md-6 border-end">
                    <h6 class="fw-bold mb-3">68. Resultados primera muestra</h6>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Fecha de la primera muestra</label>
                        <input type="date" class="form-control" name="fecha_muestra_1">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">ELISA IgM</label>
                        <select class="form-select" name="elisa_igm_1">
                            <option value="">-- Seleccionar --</option>
                            <option value="I">Indeterminado</option>
                            <option value="R">Reactivo</option>
                            <option value="NR">No reactivo</option>
                            <option value="PR">Pendiente de resultado</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">MAT</label>
                        <select class="form-select" name="mat_1">
                            <option value="">-- Seleccionar --</option>
                            <option value="R">Reactivo</option>
                            <option value="NR">No reactivo</option>
                            <option value="PR">Pendiente de resultado</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">PCR</label>
                        <select class="form-select" name="pcr_1">
                            <option value="">-- Seleccionar --</option>
                            <option value="P">Positivo</option>
                            <option value="N">Negativo</option>
                            <option value="PR">Pendiente de resultado</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Cultivo</label>
                        <select class="form-select" name="unidad_lepto_1">
                            <option value="">-- Seleccionar --</option>
                            <option value="P">Positivo</option>
                            <option value="N">Negativo</option>
                            <option value="PR">Pendiente de resultado</option>
                        </select>
                    </div>

                    <h6 class="text-secondary fw-semibold mt-4 mb-2">Microaglutinación-MAT</h6>

                    <div class="mb-2">
                        <label class="form-label">1er Serovar</label>
                        <input type="text" class="form-control" name="serovar1_1">
                        <small class="text-muted">Título</small>
                        <input type="text" class="form-control" name="titulo_serovar1_1">
                    </div>

                    <div class="mb-2">
                        <label class="form-label">2do Serovar</label>
                        <input type="text" class="form-control" name="serovar2_1">
                        <small class="text-muted">Título</small>
                        <input type="text" class="form-control" name="titulo_serovar2_1">
                    </div>

                    <div class="mb-2">
                        <label class="form-label">3er Serovar</label>
                        <input type="text" class="form-control" name="serovar3_1">
                        <small class="text-muted">Título</small>
                        <input type="text" class="form-control" name="titulo_serovar3_1">
                    </div>
                </div>

                <!-- =============================== -->
                <!-- 69. RESULTADOS SEGUNDA MUESTRA -->
                <!-- =============================== -->
                <div class="col-md-6">
                    <h6 class="fw-bold mb-3">69. Resultados segunda muestra</h6>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Fecha de la segunda muestra</label>
                        <input type="date" class="form-control" name="fecha_muestra_2">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">ELISA IgM</label>
                        <select class="form-select" name="elisa_igm_2">
                            <option value="">-- Seleccionar --</option>
                            <option value="I">Indeterminado</option>
                            <option value="R">Reactivo</option>
                            <option value="NR">No reactivo</option>
                            <option value="PR">Pendiente de resultado</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">MAT</label>
                        <select class="form-select" name="mat_2">
                            <option value="">-- Seleccionar --</option>
                            <option value="R">Reactivo</option>
                            <option value="NR">No reactivo</option>
                            <option value="PR">Pendiente de resultado</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">PCR</label>
                        <select class="form-select" name="pcr_2">
                            <option value="">-- Seleccionar --</option>
                            <option value="P">Positivo</option>
                            <option value="N">Negativo</option>
                            <option value="PR">Pendiente de resultado</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Cultivo</label>
                        <select class="form-select" name="unidad_lepto_2">
                            <option value="">-- Seleccionar --</option>
                            <option value="P">Positivo</option>
                            <option value="N">Negativo</option>
                            <option value="PR">Pendiente de resultado</option>
                        </select>
                    </div>

                    <h6 class="text-secondary fw-semibold mt-4 mb-2">Microaglutinación-MAT</h6>

                    <div class="mb-2">
                        <label class="form-label">1er Serovar</label>
                        <input type="text" class="form-control" name="serovar1_2">
                        <small class="text-muted">Título</small>
                        <input type="text" class="form-control" name="titulo_serovar1_2">
                    </div>

                    <div class="mb-2">
                        <label class="form-label">2do Serovar</label>
                        <input type="text" class="form-control" name="serovar2_2">
                        <small class="text-muted">Título</small>
                        <input type="text" class="form-control" name="titulo_serovar2_2">
                    </div>

                    <div class="mb-2">
                        <label class="form-label">3er Serovar</label>
                        <input type="text" class="form-control" name="serovar3_2">
                        <small class="text-muted">Título</small>
                        <input type="text" class="form-control" name="titulo_serovar3_2">
                    </div>
                </div>

            </div>
        </div>

        <!-- TAB VII. TRATAMIENTO -->
        <div class="tab-pane fade" id="tabTratamiento">
            <h6 class="text-primary mb-3">Tratamiento y Diálisis</h6>

            <div class="card mb-4 border-light shadow-sm">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-bold">65. ¿Recibió tratamiento?</label>
                            <select class="form-select" name="recibio_tratamiento" id="recibio_tratamiento">
                                <option value="">-- Seleccionar --</option>
                                <option value="1">Sí</option>
                                <option value="0">No</option>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-bold">66. Antibiótico:</label>
                            <select class="form-select" name="antibiotico_previo_dialisis"
                                id="antibiotico_previo_dialisis">
                                <option value="">-- Seleccionar --</option>
                                <option value="1">Sí</option>
                                <option value="0">No</option>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-bold">67. Diálisis:</label>
                            <select class="form-select" name="requirio_dialisis" id="requirio_dialisis">
                                <option value="">-- Seleccionar --</option>
                                <option value="1">Sí</option>
                                <option value="0">No</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Detalle de Diálisis (Visible si Diálisis es Sí) -->
            <div id="bloque_dialisis_detalle" class="card mb-4 border-light shadow-sm d-none">
                <div class="card-body">
                    <h6 class="text-secondary mb-3 fw-bold">Detalle de Diálisis</h6>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">N° de días</label>
                            <input type="number" class="form-control" name="dialisis_dias" id="dialisis_dias">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Fecha de inicio</label>
                            <input type="date" class="form-control" name="dialisis_fecha_inicio"
                                id="dialisis_fecha_inicio">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Detalle de Tratamientos (Visible si Tratamiento es Sí) -->
            <div id="bloque_tratamiento_detalle" class="card mb-4 border-light shadow-sm d-none">
                <div class="card-body">
                    <h6 class="text-secondary mb-3 fw-bold">Detalle de Tratamientos</h6>

                    <!-- Tratamiento 1 -->
                    <div class="row align-items-center mb-3">
                        <div class="col-md-5">
                            <label class="form-label fw-semibold">1. Tratamiento</label>
                            <input class="form-control" name="tratamiento_1" placeholder="Nombre del tratamiento">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">N° días</label>
                            <input type="number" class="form-control" name="tratamiento_1_dias">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Fecha inicio</label>
                            <input type="date" class="form-control" name="tratamiento_1_fecha">
                        </div>
                    </div>

                    <!-- Tratamiento 2 -->
                    <div class="row align-items-center mb-3">
                        <div class="col-md-5">
                            <label class="form-label fw-semibold">2. Tratamiento</label>
                            <input class="form-control" name="tratamiento_2" placeholder="Nombre del tratamiento">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">N° días</label>
                            <input type="number" class="form-control" name="tratamiento_2_dias">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Fecha inicio</label>
                            <input type="date" class="form-control" name="tratamiento_2_fecha">
                        </div>
                    </div>

                    <!-- Tratamiento 3 -->
                    <div class="row align-items-center mb-3">
                        <div class="col-md-5">
                            <label class="form-label fw-semibold">3. Tratamiento</label>
                            <input class="form-control" name="tratamiento_3" placeholder="Nombre del tratamiento">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">N° días</label>
                            <input type="number" class="form-control" name="tratamiento_3_dias">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Fecha inicio</label>
                            <input type="date" class="form-control" name="tratamiento_3_fecha">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- TAB CONDICIÓN DEL CASO -->
        <div class="tab-pane fade" id="tabCondicion">

            <div class="card mb-4 border-light shadow-sm">
                <div class="card-body">
                    <?php
                    $fHosVal = !empty($prefill['fecha_hos']) ? substr($prefill['fecha_hos'] ?? '', 0, 10) : '';
                    $hasIndividualHos = (!empty($prefill['fecha_hos']) && substr($prefill['fecha_hos'], 0, 10) !== '0000-00-00');
                    $isHosChecked = ($hasIndividualHos || ($prefill['hospitalizado'] ?? '') == '1') ? 'checked' : '';
                    ?>
                    <!-- 70. Hospitalizado -->
                    <div class="row align-items-center mb-3 pb-3 border-bottom">
                        <div class="col-md-3">
                            <div class="form-check form-switch fs-6">
                                <input class="form-check-input" type="checkbox" name="hospitalizado"
                                    id="chk_hospitalizado" value="1" <?= $isHosChecked ?> <?= $hasIndividualHos ? 'disabled' : '' ?>>
                                <label class="form-check-label fw-bold text-dark" for="chk_hospitalizado">70.
                                    Hospitalizado</label>
                            </div>
                            <?php if ($hasIndividualHos): ?>
                                <input type="hidden" name="hospitalizado" value="1">
                            <?php endif; ?>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small mb-1 fw-semibold text-muted">Fecha de hospitalización</label>
                            <input type="date" id="fecha_hospitalizacion"
                                class="form-control form-control-sm <?= $hasIndividualHos ? 'bg-light' : '' ?>"
                                name="fecha_hospitalizacion" value="<?= $fHosVal ?>" <?= $hasIndividualHos ? 'disabled' : ($isHosChecked ? '' : 'disabled') ?>>
                            <?php if ($hasIndividualHos): ?>
                                <input type="hidden" name="fecha_hospitalizacion" value="<?= $fHosVal ?>">
                            <?php endif; ?>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small mb-1 fw-semibold text-muted">Lugar (IPRESS u otros)</label>
                            <select id="lugar_hospitalizacion"
                                class="form-select form-select-sm select-establecimiento-ajax"
                                name="lugar_hospitalizacion" data-placeholder="Buscar establecimiento..." <?= ($isHosChecked || $hasIndividualHos) ? '' : 'disabled' ?>>
                                <option value="">-- Seleccionar establecimiento --</option>
                            </select>
                        </div>
                    </div>

                    <!-- 71. Referido -->
                    <div class="row align-items-center mb-3 pb-3 border-bottom">
                        <div class="col-md-3">
                            <div class="form-check form-switch fs-6">
                                <input class="form-check-input" type="checkbox" name="referido" id="chk_referido"
                                    value="1">
                                <label class="form-check-label fw-bold text-dark" for="chk_referido">71.
                                    Referido</label>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small mb-1 fw-semibold text-muted">Fecha de referencia</label>
                            <input type="date" id="fecha_referencia" class="form-control form-control-sm"
                                name="fecha_referencia" disabled>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small mb-1 fw-semibold text-muted">Lugar (IPRESS u otros)</label>
                            <select id="lugar_referencia" class="form-select form-select-sm select-establecimiento-ajax"
                                name="lugar_referencia" data-placeholder="Buscar establecimiento..." disabled>
                                <option value="">-- Seleccionar establecimiento --</option>
                            </select>
                        </div>
                    </div>

                    <!-- 72. Ingresó a UCI -->
                    <div class="row align-items-center mb-3 pb-3 border-bottom">
                        <div class="col-md-3">
                            <div class="form-check form-switch fs-6">
                                <input class="form-check-input" type="checkbox" name="ingreso_uci" id="chk_ingreso_uci"
                                    value="1">
                                <label class="form-check-label fw-bold text-dark" for="chk_ingreso_uci">72. Ingresó a
                                    UCI</label>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small mb-1 fw-semibold text-muted">Fecha de ingreso</label>
                            <input type="date" id="fecha_ingreso_uci" class="form-control form-control-sm"
                                name="fecha_ingreso_uci" disabled>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small mb-1 fw-semibold text-muted">Lugar (IPRESS u otros)</label>
                            <select id="lugar_uci" class="form-select form-select-sm select-establecimiento-ajax"
                                name="lugar_uci" data-placeholder="Buscar establecimiento..." disabled>
                                <option value="">-- Seleccionar establecimiento --</option>
                            </select>
                        </div>
                    </div>

                    <!-- 73. Alta -->
                    <div class="row align-items-center mb-3 pb-3 border-bottom">
                        <div class="col-md-3">
                            <div class="form-check form-switch fs-6">
                                <input class="form-check-input" type="checkbox" name="alta" id="chk_alta" value="1">
                                <label class="form-check-label fw-bold text-dark" for="chk_alta">73. Alta</label>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small mb-1 fw-semibold text-muted">Fecha de alta médica</label>
                            <input type="date" id="fecha_alta" class="form-control form-control-sm" name="fecha_alta"
                                disabled>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small mb-1 fw-semibold text-muted">Lugar (IPRESS u otros)</label>
                            <select id="lugar_alta" class="form-select form-select-sm select-establecimiento-ajax"
                                name="lugar_alta" data-placeholder="Buscar establecimiento..." disabled>
                                <option value="">-- Seleccionar establecimiento --</option>
                            </select>
                        </div>
                    </div>

                    <?php
                    $fDefVal = !empty($prefill['fecha_def']) ? substr($prefill['fecha_def'], 0, 10) : '';
                    $hasIndividualDef = ($fDefVal !== '' && $fDefVal !== '0000-00-00');
                    $isDefChecked = ($hasIndividualDef || ($prefill['fallecido'] ?? '') == '1') ? 'checked' : '';
                    ?>
                    <!-- 74. Fallecido -->
                    <div class="row align-items-center mb-3">
                        <div class="col-md-3">
                            <div class="form-check form-switch fs-6">
                                <input class="form-check-input" type="checkbox" name="fallecido" id="chk_fallecido"
                                    value="1" <?= $isDefChecked ?> <?= $hasIndividualDef ? 'disabled' : '' ?>>
                                <label class="form-check-label fw-bold text-dark" for="chk_fallecido">74.
                                    Fallecido</label>
                            </div>
                            <?php if ($hasIndividualDef): ?>
                                <input type="hidden" name="fallecido" value="1">
                            <?php endif; ?>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small mb-1 fw-semibold text-muted">Fecha de defunción</label>
                            <input type="date" id="fecha_defuncion" class="form-control form-control-sm"
                                name="fecha_defuncion" value="<?= esc($fDefVal) ?>"
                                <?= $hasIndividualDef ? 'disabled' : ($isDefChecked ? '' : 'disabled') ?>>
                            <?php if ($hasIndividualDef): ?>
                                <input type="hidden" name="fecha_defuncion" value="<?= esc($fDefVal) ?>">
                            <?php endif; ?>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small mb-1 fw-semibold text-muted">Lugar (IPRESS u otros)</label>
                            <select id="lugar_defuncion" class="form-select form-select-sm select-establecimiento-ajax"
                                name="lugar_defuncion" data-placeholder="Buscar establecimiento..." <?= $isDefChecked ? '' : 'disabled' ?>>
                                <option value="">-- Seleccionar establecimiento --</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small mb-1 fw-semibold text-muted">Causas de muerte</label>
                            <input type="text" id="causa_muerte" class="form-control form-control-sm"
                                name="causa_muerte" placeholder="Certificado de defunción" <?= $isDefChecked ? '' : 'disabled' ?>>
                        </div>
                    </div>
                </div>
            </div>
        </div>



        <!-- TAB X. CLASIFICACIÓN DE ACUERDO A DEFINICIÓN DE CASO -->
        <div class="tab-pane fade" id="tabClasificacion">
            <div class="card border-0 shadow-sm mt-3">
                <div class="card-body p-4">

                    <div class="row">
                        <!-- Columna Izquierda (75 - 78) -->
                        <div class="col-lg-6 border-end pe-lg-4">
                            <div class="table-responsive">
                                <table class="table table-bordered table-sm align-middle text-center">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="text-start" style="width: 50%;">Enfermedad</th>
                                            <th style="width: 16%;">Probable</th>
                                            <th style="width: 16%;">Confirmado</th>
                                            <th style="width: 16%;">Descartado</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <!-- Leptospirosis -->
                                        <tr>
                                            <td class="text-start fw-semibold">75. Leptospirosis</td>
                                            <td>
                                                <input class="form-check-input clas-check" type="checkbox"
                                                    name="clas_leptospirosis" value="1" data-row="leptospirosis">
                                            </td>
                                            <td>
                                                <input class="form-check-input clas-check" type="checkbox"
                                                    name="clas_leptospirosis" value="2" data-row="leptospirosis">
                                            </td>
                                            <td>
                                                <input class="form-check-input clas-check" type="checkbox"
                                                    name="clas_leptospirosis" value="3" data-row="leptospirosis">
                                            </td>
                                        </tr>
                                        <!-- Dengue sin signos -->
                                        <tr>
                                            <td class="text-start fw-semibold">76. Dengue sin signos de alarma</td>
                                            <td>
                                                <input class="form-check-input clas-check" type="checkbox"
                                                    name="clas_dengue_sin_alarma" value="1"
                                                    data-row="dengue_sin_alarma">
                                            </td>
                                            <td>
                                                <input class="form-check-input clas-check" type="checkbox"
                                                    name="clas_dengue_sin_alarma" value="2"
                                                    data-row="dengue_sin_alarma">
                                            </td>
                                            <td>
                                                <input class="form-check-input clas-check" type="checkbox"
                                                    name="clas_dengue_sin_alarma" value="3"
                                                    data-row="dengue_sin_alarma">
                                            </td>
                                        </tr>
                                        <!-- Dengue con signos -->
                                        <tr>
                                            <td class="text-start fw-semibold">77. Dengue con signos de alarma</td>
                                            <td>
                                                <input class="form-check-input clas-check" type="checkbox"
                                                    name="clas_dengue_con_alarma" value="1"
                                                    data-row="dengue_con_alarma">
                                            </td>
                                            <td>
                                                <input class="form-check-input clas-check" type="checkbox"
                                                    name="clas_dengue_con_alarma" value="2"
                                                    data-row="dengue_con_alarma">
                                            </td>
                                            <td>
                                                <input class="form-check-input clas-check" type="checkbox"
                                                    name="clas_dengue_con_alarma" value="3"
                                                    data-row="dengue_con_alarma">
                                            </td>
                                        </tr>
                                        <!-- Dengue grave -->
                                        <tr>
                                            <td class="text-start fw-semibold">78. Dengue grave</td>
                                            <td>
                                                <input class="form-check-input clas-check" type="checkbox"
                                                    name="clas_dengue_grave" value="1" data-row="dengue_grave">
                                            </td>
                                            <td>
                                                <input class="form-check-input clas-check" type="checkbox"
                                                    name="clas_dengue_grave" value="2" data-row="dengue_grave">
                                            </td>
                                            <td>
                                                <input class="form-check-input clas-check" type="checkbox"
                                                    name="clas_dengue_grave" value="3" data-row="dengue_grave">
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Columna Derecha (79 - 81) -->
                        <div class="col-lg-6 ps-lg-4">
                            <div class="table-responsive">
                                <table class="table table-bordered table-sm align-middle text-center">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="text-start" style="width: 50%;">Enfermedad</th>
                                            <th style="width: 16%;">Probable</th>
                                            <th style="width: 16%;">Confirmado</th>
                                            <th style="width: 16%;">Descartado</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <!-- Fiebre amarilla -->
                                        <tr>
                                            <td class="text-start fw-semibold">79. Fiebre amarilla</td>
                                            <td>
                                                <input class="form-check-input clas-check" type="checkbox"
                                                    name="clas_fiebre_amarilla" value="1" data-row="fiebre_amarilla">
                                            </td>
                                            <td>
                                                <input class="form-check-input clas-check" type="checkbox"
                                                    name="clas_fiebre_amarilla" value="2" data-row="fiebre_amarilla">
                                            </td>
                                            <td>
                                                <input class="form-check-input clas-check" type="checkbox"
                                                    name="clas_fiebre_amarilla" value="3" data-row="fiebre_amarilla">
                                            </td>
                                        </tr>
                                        <!-- Malaria -->
                                        <tr>
                                            <td class="text-start fw-semibold">80. Malaria</td>
                                            <td>
                                                <input class="form-check-input clas-check" type="checkbox"
                                                    name="clas_malaria" value="1" data-row="malaria">
                                            </td>
                                            <td>
                                                <input class="form-check-input clas-check" type="checkbox"
                                                    name="clas_malaria" value="2" data-row="malaria">
                                            </td>
                                            <td>
                                                <input class="form-check-input clas-check" type="checkbox"
                                                    name="clas_malaria" value="3" data-row="malaria">
                                            </td>
                                        </tr>
                                        <!-- Otro -->
                                        <tr>
                                            <td class="text-start fw-semibold">81. Otro. Esp.</td>
                                            <td>
                                                <input class="form-check-input clas-check" type="checkbox"
                                                    name="clas_otro" value="1" data-row="otro" id="clas_otro_prob">
                                            </td>
                                            <td>
                                                <input class="form-check-input clas-check" type="checkbox"
                                                    name="clas_otro" value="2" data-row="otro" id="clas_otro_conf">
                                            </td>
                                            <td>
                                                <input class="form-check-input clas-check" type="checkbox"
                                                    name="clas_otro" value="3" data-row="otro" id="clas_otro_desc">
                                            </td>
                                        </tr>
                                        <!-- Especificar input -->
                                        <tr>
                                            <td colspan="4" class="text-start border-top-0 pt-0">
                                                <div class="input-group input-group-sm">
                                                    <span
                                                        class="input-group-text bg-light text-muted">Especifique:</span>
                                                    <input type="text" class="form-control" name="clas_otro_especificar"
                                                        id="clas_otro_especificar"
                                                        placeholder="Nombre de otra enfermedad" disabled>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>



        <!-- TAB OBSERVACIONES Y RESPONSABLE -->
        <div class="tab-pane fade" id="tabObs">
            <div class="card border-0 shadow-sm mt-3">
                <div class="card-body p-4">
                    <!-- SECCIÓN XI: OBSERVACIONES -->
                    <h5 class="card-title text-primary fw-bold mb-4">XI. OBSERVACIONES</h5>

                    <div class="row g-3 mb-4">
                        <input type="hidden" name="resultado_gota_gruesa" id="resultado_gota_gruesa" value="">
                        <input type="hidden" name="resultado_lcr" id="resultado_lcr" value="">
                        
                        <div class="col-12">
                            <label class="form-label small mb-1 fw-semibold text-muted"
                                for="observaciones">Observaciones generales</label>
                            <textarea class="form-control" name="observaciones" id="observaciones" rows="4"
                                placeholder="Comentarios o notas adicionales..."></textarea>
                        </div>
                    </div>

                    <hr class="my-4 text-muted">

                    <!-- SECCIÓN XII: RESPONSABLE DE LA INVESTIGACIÓN -->
                    <h5 class="card-title text-primary fw-bold mb-4">XII. RESPONSABLE DE LA INVESTIGACIÓN</h5>

                    <div class="row g-3">
                        <div class="col-md-5">
                            <label class="form-label small mb-1 fw-semibold text-muted" for="responsable_nombre">82.
                                Nombre y Apellidos</label>
                            <input type="text" class="form-control form-control-sm" name="responsable_nombre"
                                id="responsable_nombre" placeholder="Nombre completo del responsable">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small mb-1 fw-semibold text-muted" for="responsable_cargo">83.
                                Cargo</label>
                            <input type="text" class="form-control form-control-sm" name="responsable_cargo"
                                id="responsable_cargo" placeholder="Cargo o función">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small mb-1 fw-semibold text-muted" for="responsable_celular">84.
                                Celular</label>
                            <input type="text" class="form-control form-control-sm" name="responsable_celular"
                                id="responsable_celular" placeholder="Número de celular">
                        </div>
                    </div>
                </div>
            </div>
        </div>




        <!-- ACCIONES -->
        <div class="d-flex justify-content-end mt-4">
            <button type="button" id="btnContinuarTab" class="btn btn-primary">
                Continuar <i data-feather="arrow-right" class="ms-1"></i>
            </button>
            <div id="accionesFinales" class="d-none gap-2">
                <button type="button" id="btnGuardarFicha" class="btn btn-success">Guardar ficha</button>
                <button type="reset" class="btn btn-secondary">Cancelar</button>
            </div>
        </div>

</form>
<link rel="stylesheet" href="<?= base_url('public/assets/css/select2.min.css') ?>">
<style>
    .select2-container--default .select2-selection--single {
        height: 31px !important;
        padding: 2px 0 !important;
        border: 1px solid #ced4da !important;
        border-radius: 0.2rem !important;
    }

    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 26px !important;
        font-size: 0.875rem !important;
        color: #495057 !important;
    }

    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 29px !important;
    }

    .select2-container--default.select2-container--disabled .select2-selection--single {
        background-color: #e9ecef !important;
        opacity: 1;
    }

    .select2-container {
        display: block;
    }
</style>
<script src="<?= base_url('public/assets/js/select2.min.js') ?>"></script>
<script src="<?= base_url('public/assets/js/leptospirosis/registro.js?v=' . time()) ?>"></script>
