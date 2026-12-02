<div class="d-flex flex-column">
    <!-- Encabezado compacto -->
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h4 class="fw-bold text-dark mb-0" style="letter-spacing:-0.01em;">
                Descarga de Base de Datos - Leptospirosis
            </h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0" style="font-size:0.78rem;">
                    <li class="breadcrumb-item"><a href="<?= base_url('leptospirosis/resumen') ?>" class="text-decoration-none">Inicio</a></li>
                    <li class="breadcrumb-item text-muted">Leptospirosis</li>
                    <li class="breadcrumb-item active text-muted">Descarga de Base de Datos</li>
                </ol>
            </nav>
        </div>
    </div>

    <!-- Panel de parámetros de exportación -->
    <div class="card border shadow-sm mb-3" style="border-color:#e2e8f0 !important; border-radius:10px;">
        <div class="card-body p-3">
            <form id="formExportacion" autocomplete="off">
                <div class="row g-2 mb-2">
                    <div class="col-md-3">
                        <label class="form-label fw-semibold text-muted text-uppercase mb-1" style="font-size:0.7rem; letter-spacing:0.4px;">DIRESA / GERESA</label>
                        <select class="form-select form-select-sm <?= ($nivel >= 5 && !empty($codDiresa)) ? 'bg-light' : '' ?>"
                                id="exp_diresa" name="diresa"
                                <?= ($nivel >= 5 && !empty($codDiresa)) ? 'disabled' : '' ?>>
                            <option value="">Todas (Nacional)</option>
                            <?php foreach ($diresas as $d): ?>
                                <option value="<?= esc($d->codigo) ?>" <?= ($codDiresa == $d->codigo) ? 'selected' : '' ?>>
                                    <?= esc(strtoupper($d->nombre)) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <?php if ($nivel >= 5 && !empty($codDiresa)): ?>
                            <input type="hidden" id="exp_diresa_hidden" value="<?= esc($codDiresa) ?>">
                        <?php endif; ?>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-semibold text-muted text-uppercase mb-1" style="font-size:0.7rem; letter-spacing:0.4px;">Red</label>
                        <select class="form-select form-select-sm <?= ($nivel >= 6 && !empty($codRed)) ? 'bg-light' : '' ?>"
                                id="exp_red" name="red"
                                <?= ($nivel >= 6 && !empty($codRed)) ? 'disabled' : '' ?>>
                            <option value="">Todas</option>
                            <?php foreach ($redes as $r): ?>
                                <option value="<?= esc($r->codigo) ?>" <?= ($codRed == $r->codigo) ? 'selected' : '' ?>>
                                    <?= esc(strtoupper($r->nombre)) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <?php if ($nivel >= 6 && !empty($codRed)): ?>
                            <input type="hidden" id="exp_red_hidden" value="<?= esc($codRed) ?>">
                        <?php endif; ?>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-semibold text-muted text-uppercase mb-1" style="font-size:0.7rem; letter-spacing:0.4px;">Microred</label>
                        <select class="form-select form-select-sm <?= ($nivel >= 7 && !empty($codMicro)) ? 'bg-light' : '' ?>"
                                id="exp_microred" name="microred"
                                <?= ($nivel >= 7 && !empty($codMicro)) ? 'disabled' : '' ?>>
                            <option value="">Todas</option>
                            <?php foreach ($micros as $m): ?>
                                <option value="<?= esc($m->codigo) ?>" <?= ($codMicro == $m->codigo) ? 'selected' : '' ?>>
                                    <?= esc(strtoupper($m->nombre)) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <?php if ($nivel >= 7 && !empty($codMicro)): ?>
                            <input type="hidden" id="exp_microred_hidden" value="<?= esc($codMicro) ?>">
                        <?php endif; ?>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-semibold text-muted text-uppercase mb-1" style="font-size:0.7rem; letter-spacing:0.4px;">Establecimiento</label>
                        <select class="form-select form-select-sm <?= ($nivel >= 8 && !empty($codEess)) ? 'bg-light' : '' ?>"
                                id="exp_establecimiento" name="establecimiento"
                                <?= ($nivel >= 8 && !empty($codEess)) ? 'disabled' : '' ?>>
                            <option value="">Todos</option>
                            <?php foreach ($eess as $e): ?>
                                <option value="<?= esc($e->cod_est) ?>" <?= ($codEess == $e->cod_est) ? 'selected' : '' ?>>
                                    <?= esc(strtoupper($e->raz_soc)) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <?php if ($nivel >= 8 && !empty($codEess)): ?>
                            <input type="hidden" id="exp_establecimiento_hidden" value="<?= esc($codEess) ?>">
                        <?php endif; ?>
                    </div>
                </div>

                <div class="row g-2 align-items-end pt-2 border-top">
                    <div class="col-md-3">
                        <label class="form-label fw-semibold text-muted text-uppercase mb-1" style="font-size:0.7rem; letter-spacing:0.4px;">Año de Notificación</label>
                        <select id="exp_ano" name="ano" class="form-select form-select-sm">
                            <option value="">Todos los años</option>
                            <?php foreach ($anios as $a): ?>
                                <option value="<?= esc($a->anio) ?>" <?= (date('Y') == $a->anio) ? 'selected' : '' ?>>
                                    <?= esc($a->anio) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-9 d-flex justify-content-md-end align-items-center gap-2">
                        <button type="submit" id="btnEncolarExportacion" class="btn btn-primary btn-sm fw-semibold px-3 d-inline-flex align-items-center justify-content-center shadow-sm">
                            <span id="btnIconoNormal" class="d-inline-flex align-items-center">
                                <i data-feather="download-cloud" class="me-1" style="width:15px;height:15px;"></i>
                                <span>Generar Exportación (ZIP)</span>
                            </span>
                            <span id="btnIconoCargando" class="d-none align-items-center">
                                <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                                <span>Generando exportación...</span>
                            </span>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Aviso visible mientras una exportación está en curso -->
    <div id="bannerEnProceso" class="alert alert-info border-0 shadow-sm py-2 px-3 mb-3 d-none align-items-center gap-2" role="alert" style="border-radius:10px; background:#eff6ff; color:#1e40af;">
        <span class="spinner-border spinner-border-sm flex-shrink-0" role="status" aria-hidden="true"></span>
        <div class="small">
            <strong>Exportación en proceso:</strong> su archivo se está generando en segundo plano con los registros existentes hasta este momento. Puede continuar registrando o consultando fichas en otras pantallas y regresar luego para descargar el archivo <strong>ZIP</strong>.
        </div>
    </div>

    <!-- Historial de Exportaciones -->
    <div class="card border shadow-sm" style="border-color:#e2e8f0 !important; border-radius:10px;">
        <div class="card-header bg-white py-2 px-3 border-bottom d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-2">
                <i data-feather="layers" class="text-primary" style="width:15px;height:15px;"></i>
                <span class="fw-bold text-dark" style="font-size:0.9rem;">Descargas Recientes</span>
                <span class="text-muted small">(disponibles por 24 horas)</span>
            </div>
            <button type="button" id="btnLimpiarHistorial" class="btn btn-link btn-sm text-muted text-decoration-none p-0" style="font-size:0.78rem;">
                Limpiar historial
            </button>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" style="font-size:0.85rem;">
                    <thead>
                        <tr class="text-uppercase text-muted bg-light border-bottom" style="font-size:0.71rem; letter-spacing:0.4px;">
                            <th class="py-2 ps-3" style="width:110px;">Código</th>
                            <th class="py-2">Ámbito / Filtros</th>
                            <th class="py-2" style="width:150px;">Solicitado</th>
                            <th class="py-2" style="width:220px;">Progreso</th>
                            <th class="py-2 text-center" style="width:120px;">Estado</th>
                            <th class="py-2 text-center pe-3" style="width:155px;">Acción</th>
                        </tr>
                    </thead>
                    <tbody id="tbodyTrabajos">
                        <tr id="filaSinTrabajos">
                            <td colspan="6" class="text-center py-5 text-muted">
                                <div class="fw-semibold mb-1">Aún no se han solicitado descargas en esta sesión</div>
                                <div class="small">Seleccione los filtros deseados y pulse <strong>Generar Exportación (ZIP)</strong>.</div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Cliente Socket.IO en segundo plano (sin avisos técnicos visibles) -->
<script src="<?= esc(rtrim($wsUrl, '/')) ?>/socket.io/socket.io.js"></script>

<script>
(function() {
    const WS_URL      = <?= json_encode(rtrim($wsUrl, '/')) ?>;
    const BASE_URL    = (typeof base_url !== 'undefined' && base_url) ? (base_url.endsWith('/') ? base_url : base_url + '/') : '/';
    const STORAGE_KEY = 'lepto_export_jobs_' + <?= json_encode((string)(session('usuario') ?? 'anon')) ?>;

    const selDiresa = document.getElementById('exp_diresa');
    const selRed    = document.getElementById('exp_red');
    const selMicro  = document.getElementById('exp_microred');
    const selEess   = document.getElementById('exp_establecimiento');
    const selAno    = document.getElementById('exp_ano');
    const tbody     = document.getElementById('tbodyTrabajos');
    const banner    = document.getElementById('bannerEnProceso');
    const btn       = document.getElementById('btnEncolarExportacion');
    const icoNormal = document.getElementById('btnIconoNormal');
    const icoLoad   = document.getElementById('btnIconoCargando');

    let jobs = loadJobs();
    let socket = null;
    const pollTimers = {};

    function loadJobs() {
        try {
            const raw = localStorage.getItem(STORAGE_KEY);
            return raw ? JSON.parse(raw).filter(j => j.job_id && !String(j.job_id).startsWith('temp_')) : [];
        } catch (e) { return []; }
    }

    function saveJobs() {
        try {
            const persistable = jobs.filter(j => j.job_id && !String(j.job_id).startsWith('temp_')).slice(0, 15);
            localStorage.setItem(STORAGE_KEY, JSON.stringify(persistable));
        } catch (e) {}
    }

    function syncBusyState() {
        const hasActive = jobs.some(j => j.status === 'starting' || j.status === 'queued' || j.status === 'processing');
        if (hasActive) {
            banner.classList.remove('d-none');
            banner.classList.add('d-flex');
        } else {
            banner.classList.add('d-none');
            banner.classList.remove('d-flex');
        }
    }

    function setButtonLoading(loading) {
        btn.disabled = loading;
        if (loading) {
            icoNormal.classList.add('d-none');
            icoNormal.classList.remove('d-inline-flex');
            icoLoad.classList.remove('d-none');
            icoLoad.classList.add('d-inline-flex');
        } else {
            icoLoad.classList.add('d-none');
            icoLoad.classList.remove('d-inline-flex');
            icoNormal.classList.remove('d-none');
            icoNormal.classList.add('d-inline-flex');
        }
    }

    function getFieldVal(sel, hiddenId) {
        const h = document.getElementById(hiddenId);
        return h ? h.value : (sel ? sel.value : '');
    }

    function getSelectedText(sel, fallback) {
        if (!sel || sel.selectedIndex < 0) return fallback;
        const opt = sel.options[sel.selectedIndex];
        return (opt && opt.value) ? opt.text.trim() : fallback;
    }

    // Cascada de filtros geográficos
    if (selDiresa && !selDiresa.disabled) {
        selDiresa.addEventListener('change', async () => {
            const cod = selDiresa.value;
            selRed.innerHTML = '<option value="">Todas</option>';
            selMicro.innerHTML = '<option value="">Todas</option>';
            selEess.innerHTML = '<option value="">Todos</option>';
            if (!cod) return;
            try {
                const res = await fetch(BASE_URL + 'noti/cargarRedes', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: new URLSearchParams({ codigo_diresa: cod })
                });
                const rows = await res.json();
                rows.forEach(r => selRed.append(new Option(r.nombre.toUpperCase(), r.codigo)));
            } catch (e) {}
        });
    }

    if (selRed && !selRed.disabled) {
        selRed.addEventListener('change', async () => {
            const codD = getFieldVal(selDiresa, 'exp_diresa_hidden');
            const codR = selRed.value;
            selMicro.innerHTML = '<option value="">Todas</option>';
            selEess.innerHTML = '<option value="">Todos</option>';
            if (!codD || !codR) return;
            try {
                const res = await fetch(BASE_URL + 'noti/cargarMicroredes', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: new URLSearchParams({ codigo_diresa: codD, codigo_red: codR })
                });
                const rows = await res.json();
                rows.forEach(m => selMicro.append(new Option(m.nombre.toUpperCase(), m.codigo)));
            } catch (e) {}
        });
    }

    if (selMicro && !selMicro.disabled) {
        selMicro.addEventListener('change', async () => {
            const codD = getFieldVal(selDiresa, 'exp_diresa_hidden');
            const codR = getFieldVal(selRed, 'exp_red_hidden');
            const codM = selMicro.value;
            selEess.innerHTML = '<option value="">Todos</option>';
            if (!codD || !codR || !codM) return;
            try {
                const res = await fetch(BASE_URL + 'noti/cargarEstablecimientos', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: new URLSearchParams({ codigo_diresa: codD, codigo_red: codR, codigo_microred: codM })
                });
                const rows = await res.json();
                rows.forEach(e => selEess.append(new Option(e.raz_soc.toUpperCase(), e.cod_est)));
            } catch (e) {}
        });
    }

    // WebSocket silencioso en segundo plano
    function initSocket() {
        if (typeof io === 'undefined') return;
        try {
            socket = io(WS_URL, { transports: ['websocket', 'polling'], reconnectionAttempts: 5 });
            socket.on('connect', () => {
                jobs.forEach(j => {
                    if (j.status === 'queued' || j.status === 'processing') {
                        socket.emit('subscribe', { job_id: j.job_id });
                    }
                });
            });
            socket.on('progress', (data) => {
                if (data && data.job_id) {
                    applyJobUpdate(data.job_id, data);
                }
            });
        } catch (e) {}
    }

    function applyJobUpdate(jobId, data) {
        const idx = jobs.findIndex(j => j.job_id === jobId);
        if (idx === -1) return;
        const prevStatus = jobs[idx].status;
        jobs[idx] = {
            ...jobs[idx],
            status:       data.status       || jobs[idx].status,
            progress:     Number(data.progress ?? jobs[idx].progress ?? 0),
            processed:    Number(data.processed ?? jobs[idx].processed ?? 0),
            total:        Number(data.total ?? jobs[idx].total ?? 0),
            filename:     data.filename     ?? jobs[idx].filename ?? '',
            error:        data.error        ?? jobs[idx].error ?? '',
            completed_at: data.completed_at ?? jobs[idx].completed_at ?? ''
        };
        saveJobs();
        renderJobs();
        syncBusyState();

        if (['completed', 'no_data', 'error'].includes(jobs[idx].status)) {
            if (pollTimers[jobId]) {
                clearInterval(pollTimers[jobId]);
                delete pollTimers[jobId];
            }
            if (prevStatus !== jobs[idx].status && typeof Swal !== 'undefined') {
                if (jobs[idx].status === 'completed') {
                    Swal.fire({
                        toast: true, position: 'top-end', icon: 'success',
                        title: 'Exportación lista para descargar',
                        showConfirmButton: false, timer: 3500, timerProgressBar: true
                    });
                } else if (jobs[idx].status === 'no_data') {
                    Swal.fire({
                        toast: true, position: 'top-end', icon: 'info',
                        title: 'No se encontraron registros para los filtros seleccionados',
                        showConfirmButton: false, timer: 3500
                    });
                }
            }
        }
    }

    function startPolling(jobId) {
        if (pollTimers[jobId]) return;
        const pollOnce = async () => {
            try {
                const res = await fetch(BASE_URL + 'leptospirosis/estado-trabajo/' + encodeURIComponent(jobId), {
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                });
                if (!res.ok) {
                    if (res.status === 404) {
                        clearInterval(pollTimers[jobId]);
                        delete pollTimers[jobId];
                    }
                    return;
                }
                const json = await res.json();
                if (json.success && json.data) {
                    applyJobUpdate(jobId, json.data);
                }
            } catch (e) {}
        };
        pollOnce();
        pollTimers[jobId] = setInterval(pollOnce, 1200);
    }

    function statusBadgeHtml(status) {
        switch (status) {
            case 'starting':
                return '<span class="badge bg-info bg-opacity-10 text-info border border-info border-opacity-25">Iniciando...</span>';
            case 'queued':
                return '<span class="badge bg-secondary bg-opacity-10 text-secondary border">En cola</span>';
            case 'processing':
                return '<span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25">Procesando</span>';
            case 'completed':
                return '<span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25">Completado</span>';
            case 'no_data':
                return '<span class="badge bg-warning bg-opacity-10 text-dark border border-warning border-opacity-25">Sin registros</span>';
            default:
                return '<span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25">Error</span>';
        }
    }

    function renderJobs() {
        if (!jobs.length) {
            tbody.innerHTML = `
                <tr id="filaSinTrabajos">
                    <td colspan="6" class="text-center py-5 text-muted">
                        <div class="fw-semibold mb-1">Aún no se han solicitado descargas en esta sesión</div>
                        <div class="small">Seleccione los filtros deseados y pulse <strong>Generar Exportación (ZIP)</strong>.</div>
                    </td>
                </tr>`;
            return;
        }

        tbody.innerHTML = jobs.map(j => {
            const isStarting = j.status === 'starting';
            const pct = isStarting ? 20 : Math.min(100, Math.max(0, Number(j.progress || 0)));
            const barClass = j.status === 'completed' ? 'bg-success'
                           : j.status === 'error'     ? 'bg-danger'
                           : j.status === 'no_data'   ? 'bg-warning'
                           : 'bg-primary progress-bar-striped progress-bar-animated';

            const countTxt = isStarting
                ? 'Enviando solicitud de exportación...'
                : (j.total > 0
                    ? `${j.processed} / ${j.total} registros (${pct}%)`
                    : (j.status === 'no_data' ? '0 registros encontrados' : (j.status === 'error' ? (j.error || 'Error al generar archivo') : `${pct}%`)));

            let actionHtml = '<span class="text-muted small d-inline-flex align-items-center gap-1"><span class="spinner-border spinner-border-sm" style="width:12px;height:12px;"></span> Preparando...</span>';
            if (j.status === 'completed') {
                actionHtml = `
                    <a href="${BASE_URL}leptospirosis/descargar-exportacion/${encodeURIComponent(j.job_id)}"
                       class="btn btn-success btn-sm fw-semibold d-inline-flex align-items-center px-2 py-1">
                        <i data-feather="download" class="me-1" style="width:13px;height:13px;"></i> Descargar ZIP
                    </a>`;
            } else if (j.status === 'no_data') {
                actionHtml = '<span class="text-muted small">Sin archivo</span>';
            } else if (j.status === 'error') {
                actionHtml = '<span class="text-danger small">Reintentar</span>';
            }

            const codeLabel = isStarting ? '...' : j.job_id.slice(0, 8);

            return `
                <tr>
                    <td class="ps-3 py-2">
                        <code class="text-primary fw-semibold" title="${j.job_id}">${codeLabel}</code>
                    </td>
                    <td class="py-2">
                        <div class="fw-semibold text-dark lh-sm">${j.resumenFiltros || 'Nacional · Todos los años'}</div>
                        ${j.filename ? `<div class="text-muted small lh-sm">${j.filename}</div>` : ''}
                    </td>
                    <td class="py-2 text-muted small">${j.created_at || 'Ahora'}</td>
                    <td class="py-2">
                        <div class="progress mb-1" style="height:7px; border-radius:999px;">
                            <div class="progress-bar ${barClass}" role="progressbar" style="width:${pct}%"></div>
                        </div>
                        <div class="text-muted" style="font-size:0.74rem;">${countTxt}</div>
                    </td>
                    <td class="py-2 text-center">${statusBadgeHtml(j.status)}</td>
                    <td class="py-2 text-center pe-3">${actionHtml}</td>
                </tr>`;
        }).join('');

        if (typeof feather !== 'undefined') {
            feather.replace();
        }
    }

    // Encolar nueva exportación con retroalimentación inmediata
    document.getElementById('formExportacion').addEventListener('submit', async (e) => {
        e.preventDefault();
        setButtonLoading(true);

        const diresa  = getFieldVal(selDiresa, 'exp_diresa_hidden');
        const red     = getFieldVal(selRed, 'exp_red_hidden');
        const micro   = getFieldVal(selMicro, 'exp_microred_hidden');
        const eess    = getFieldVal(selEess, 'exp_establecimiento_hidden');
        const ano     = selAno.value;

        const diresaTxt = getSelectedText(selDiresa, 'Nacional');
        const redTxt    = getSelectedText(selRed, '');
        const microTxt  = getSelectedText(selMicro, '');
        const eessTxt   = getSelectedText(selEess, '');

        const scopeParts = [diresaTxt, redTxt, microTxt, eessTxt].filter(Boolean);
        const resumenFiltros = `${scopeParts.join(' › ')} · Año: ${ano || 'Todos'}`;

        // Fila optimista inmediata para que el usuario vea actividad al instante (0 ms)
        const tempId = 'temp_' + Date.now();
        jobs.unshift({
            job_id: tempId,
            status: 'starting',
            progress: 20,
            processed: 0,
            total: 0,
            filename: '',
            error: '',
            created_at: 'En curso...',
            resumenFiltros
        });
        renderJobs();
        syncBusyState();

        try {
            const res = await fetch(BASE_URL + 'leptospirosis/encolar-exportacion', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: new URLSearchParams({
                    diresa, red, microred: micro, establecimiento: eess, ano,
                    diresaTxt, redTxt, microredTxt: microTxt, eessTxt, baseTxt: 'Leptospirosis'
                })
            });

            const json = await res.json();
            // Reemplazar fila temporal
            const tIdx = jobs.findIndex(j => j.job_id === tempId);
            if (!json.success || !json.job_id) {
                if (tIdx !== -1) jobs.splice(tIdx, 1);
                renderJobs();
                syncBusyState();
                Swal.fire({ icon: 'error', title: 'No se pudo iniciar la exportación', text: json.mensaje || 'Error al encolar la exportación.' });
                return;
            }

            const realJob = {
                job_id: json.job_id,
                status: json.status || 'queued',
                progress: 10,
                processed: 0,
                total: 0,
                filename: '',
                error: '',
                created_at: json.created_at || '',
                resumenFiltros
            };
            if (tIdx !== -1) {
                jobs[tIdx] = realJob;
            } else {
                jobs.unshift(realJob);
            }
            saveJobs();
            renderJobs();
            syncBusyState();

            if (socket && socket.connected) {
                socket.emit('subscribe', { job_id: realJob.job_id });
            }
            startPolling(realJob.job_id);
        } catch (err) {
            const tIdx = jobs.findIndex(j => j.job_id === tempId);
            if (tIdx !== -1) jobs.splice(tIdx, 1);
            renderJobs();
            syncBusyState();
            Swal.fire({ icon: 'error', title: 'Error de conexión', text: 'No se pudo comunicar con el servidor de descargas.' });
        } finally {
            setButtonLoading(false);
        }
    });

    document.getElementById('btnLimpiarHistorial').addEventListener('click', () => {
        Object.keys(pollTimers).forEach(k => clearInterval(pollTimers[k]));
        jobs = [];
        saveJobs();
        renderJobs();
        syncBusyState();
    });

    renderJobs();
    syncBusyState();
    initSocket();
    jobs.forEach(j => {
        if (j.status === 'queued' || j.status === 'processing') {
            startPolling(j.job_id);
        }
    });
})();
</script>
