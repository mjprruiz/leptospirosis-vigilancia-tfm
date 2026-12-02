const selDiresa = document.querySelector("#mis_diresas");
const selRed = document.querySelector("#mis_redes");
const selMicro = document.querySelector("#mis_microredes");
const selEst = document.querySelector("#mis_establecimientos");

function isRbacLocked(campo, name) {
    if (!campo) return true;
    return Boolean(document.querySelector(`input[type="hidden"][name="${name}"]`)) && campo.disabled;
}

function getVal(campo, name) {
    if (campo && !campo.disabled && campo.value !== undefined) return campo.value;
    const hidden = document.querySelector(`input[type="hidden"][name="${name}"]`);
    if (hidden) return hidden.value;
    return campo ? campo.value : '';
}

function desbloquearCampo(campo) {
    if (!campo) return;
    campo.disabled = false;
    campo.classList.remove("bg-light");
}

function reiniciarCampo(campo, name, emptyLabel) {
    if (!campo || isRbacLocked(campo, name)) return;
    desbloquearCampo(campo);
    campo.innerHTML = `<option value="">${emptyLabel}</option>`;
}

function llenarComboSelect(id, text, iddata) {
    const selector = document.getElementById(id);
    if (!selector) return;
    const opt = new Option(String(text || '').toUpperCase(), iddata);
    selector.append(opt);
}

async function cargarRedes() {
    const codDiresa = getVal(selDiresa, 'mis_diresas');

    reiniciarCampo(selRed, 'mis_redes', 'Todas');
    reiniciarCampo(selMicro, 'mis_microredes', 'Todas');
    reiniciarCampo(selEst, 'mis_establecimientos', 'Todos');

    if (!codDiresa || isRbacLocked(selRed, 'mis_redes')) return;

    try {
        const res = await fetch(`${base_url}noti/cargarRedes`, {
            method: "POST",
            headers: { "Content-Type": "application/x-www-form-urlencoded" },
            body: new URLSearchParams({ codigo_diresa: codDiresa }),
        });
        const data = await res.json();
        data.forEach(e => llenarComboSelect('mis_redes', e.nombre, e.codigo));
    } catch (err) {
        console.error("Error cargando redes:", err);
    }
}

async function cargarMicroredes() {
    const codDiresa = getVal(selDiresa, 'mis_diresas');
    const codRed = getVal(selRed, 'mis_redes');

    reiniciarCampo(selMicro, 'mis_microredes', 'Todas');
    reiniciarCampo(selEst, 'mis_establecimientos', 'Todos');

    if (!codDiresa || !codRed || isRbacLocked(selMicro, 'mis_microredes')) return;

    try {
        const res = await fetch(`${base_url}noti/cargarMicroredes`, {
            method: "POST",
            headers: { "Content-Type": "application/x-www-form-urlencoded" },
            body: new URLSearchParams({ codigo_diresa: codDiresa, codigo_red: codRed }),
        });
        const data = await res.json();
        data.forEach(e => llenarComboSelect('mis_microredes', e.nombre, e.codigo));
    } catch (err) {
        console.error("Error cargando microredes:", err);
    }
}

async function cargarEstablecimientos() {
    const codDiresa = getVal(selDiresa, 'mis_diresas');
    const codRed = getVal(selRed, 'mis_redes');
    const codMicro = getVal(selMicro, 'mis_microredes');

    reiniciarCampo(selEst, 'mis_establecimientos', 'Todos');

    if (!codDiresa || !codRed || !codMicro || isRbacLocked(selEst, 'mis_establecimientos')) return;

    try {
        const res = await fetch(`${base_url}noti/cargarEstablecimientos`, {
            method: "POST",
            headers: { "Content-Type": "application/x-www-form-urlencoded" },
            body: new URLSearchParams({
                codigo_diresa: codDiresa,
                codigo_red: codRed,
                codigo_microred: codMicro
            }),
        });
        const data = await res.json();
        data.forEach(e => llenarComboSelect('mis_establecimientos', e.raz_soc, e.cod_est));
    } catch (err) {
        console.error("Error cargando establecimientos:", err);
    }
}

async function aplicarFiltros(e) {
    if (e) e.preventDefault();

    const form = document.querySelector("#form_filtros");
    if (!form) return;

    const formData = new FormData(form);
    [
        { campo: selDiresa, name: 'mis_diresas' },
        { campo: selRed, name: 'mis_redes' },
        { campo: selMicro, name: 'mis_microredes' },
        { campo: selEst, name: 'mis_establecimientos' }
    ].forEach(({ campo, name }) => {
        const val = getVal(campo, name);
        formData.set(name, val || '');
    });

    const cuerpoTabla = document.querySelector("#cuerpo_tabla_casos");
    const btnFiltrar = form.querySelector('button[type="submit"]');

    const originalText = btnFiltrar.innerHTML;
    btnFiltrar.disabled = true;
    btnFiltrar.innerHTML = '<span class="spinner-border spinner-border-sm align-middle me-1"></span> Buscando...';

    try {
        const res = await fetch(form.action, {
            method: "POST",
            body: formData,
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        });
        const data = await res.json();

        let html = '';
        if (data.length > 0) {
            data.forEach(caso => {
                html += `
                    <tr>
                        <td class="text-center py-2 ps-3">
                            <a href="${base_url}leptospirosis/registro?clave=${encodeURIComponent(caso.clave)}" class="btn btn-sm btn-primary fw-semibold px-2 py-1 d-inline-flex align-items-center" title="Registrar Ficha" data-bs-toggle="tooltip">
                                <i data-feather="plus" class="me-1" style="width:13px; height:13px;"></i> Registrar
                            </a>
                        </td>
                        <td class="text-center py-2">
                            <span class="fw-semibold text-dark">
                                ${caso.nom_tipo_doc || 'DNI'}: ${caso.dni || ''}
                            </span>
                        </td>
                        <td class="text-start py-2">
                            <div class="fw-semibold text-dark lh-sm">${caso.apepat || ''} ${caso.apemat || ''}</div>
                            <div class="text-muted small lh-sm">${caso.nombres || ''}</div>
                        </td>
                        <td class="text-start py-2">
                            <div class="fw-semibold text-dark lh-sm">
                                <i data-feather="home" class="align-middle me-1 text-primary" style="width:13px; height:13px;"></i>
                                ${caso.nom_eess || 'No especificado'}
                            </div>
                            <div class="text-muted text-uppercase lh-sm mt-1" style="font-size:0.72rem;">
                                ${caso.nom_diresa || '-'} &raquo; ${caso.nom_red || '-'} &raquo; ${caso.nom_microred || '-'}
                            </div>
                        </td>
                        <td class="text-center py-2 pe-3">
                            <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 fw-bold px-2 py-1">
                                ${caso.tipo_dx || ''}
                            </span>
                        </td>
                    </tr>
                `;
            });
        } else {
            html = `
                <tr>
                    <td colspan="5" class="text-center py-5">
                        <i data-feather="folder" style="width:44px; height:44px;" class="text-muted opacity-50 mb-2"></i>
                        <div class="text-muted fw-semibold">No se encontraron casos notificados pendientes</div>
                    </td>
                </tr>
            `;
        }

        cuerpoTabla.innerHTML = html;
        if (typeof feather !== 'undefined') {
            feather.replace();
        }
    } catch (err) {
        console.error("Error al filtrar:", err);
    } finally {
        btnFiltrar.disabled = false;
        btnFiltrar.innerHTML = originalText;
        if (typeof feather !== 'undefined') {
            feather.replace();
        }
    }
}

document.addEventListener("DOMContentLoaded", () => {
    if (typeof feather !== 'undefined') {
        feather.replace();
    }
    if (selDiresa && !isRbacLocked(selDiresa, 'mis_diresas')) selDiresa.addEventListener("change", cargarRedes);
    if (selRed && !isRbacLocked(selRed, 'mis_redes')) selRed.addEventListener("change", cargarMicroredes);
    if (selMicro && !isRbacLocked(selMicro, 'mis_microredes')) selMicro.addEventListener("change", cargarEstablecimientos);

    const formFiltros = document.querySelector("#form_filtros");
    if (formFiltros) {
        formFiltros.addEventListener("submit", aplicarFiltros);
    }
});
