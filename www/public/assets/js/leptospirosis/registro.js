document.addEventListener('DOMContentLoaded', function () {

    const tabsFormulario = Array.from(document.querySelectorAll('#tabFichaLepto [data-bs-toggle="tab"]'));
    const btnContinuarTab = document.getElementById('btnContinuarTab');
    const accionesFinales = document.getElementById('accionesFinales');

    function actualizarAccionesTabs() {
        const tabActivo = document.querySelector('#tabFichaLepto [data-bs-toggle="tab"].active');
        const esUltimoTab = tabActivo && tabActivo.getAttribute('data-bs-target') === '#tabObs';
        if (btnContinuarTab) btnContinuarTab.classList.toggle('d-none', Boolean(esUltimoTab));
        if (accionesFinales) {
            accionesFinales.classList.toggle('d-none', !esUltimoTab);
            accionesFinales.classList.toggle('d-flex', Boolean(esUltimoTab));
        }
    }

    if (btnContinuarTab) {
        btnContinuarTab.addEventListener('click', function () {
            const indiceActivo = tabsFormulario.findIndex(tab => tab.classList.contains('active'));
            const siguienteTab = tabsFormulario[indiceActivo + 1];
            if (siguienteTab) {
                siguienteTab.click();
                document.getElementById('tabFichaLepto')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    }
    tabsFormulario.forEach(tab => tab.addEventListener('shown.bs.tab', actualizarAccionesTabs));
    actualizarAccionesTabs();

    /* ======================================================
     * 1. PACIENTE – VALIDACIONES Y FORMATEO
     * ====================================================== */
    const inputEdad = document.getElementById('edad');
    const inputTipoEdad = document.getElementsByName('tipo_edad')[0];
    const bloqueApoderado = document.getElementById('bloqueApoderado');
    const msgNoAplica = document.getElementById('msgNoAplica');

    // --- 1.1 Validar Menor de Edad (Apoderado) ---
    if (inputEdad && inputTipoEdad && bloqueApoderado) {
        const validarEdad = () => {
            const edad = parseInt(inputEdad.value, 10);
            const tipo = inputTipoEdad.value;
            let esMenor = false;

            if (!isNaN(edad)) {
                if (tipo === 'A' && edad < 18) esMenor = true;
                else if (tipo === 'M' || tipo === 'D') esMenor = true;
            }

            if (esMenor) {
                bloqueApoderado.classList.remove('d-none');
                if (msgNoAplica) msgNoAplica.classList.add('d-none');
            } else {
                bloqueApoderado.classList.add('d-none');
                if (msgNoAplica) msgNoAplica.classList.remove('d-none');
                bloqueApoderado.querySelectorAll('input').forEach(i => i.value = '');
            }
        };
        inputEdad.addEventListener('input', validarEdad);
        inputTipoEdad.addEventListener('change', validarEdad);

        // Ejecutar inmediatamente para manejar pre-llenado (PHP)
        validarEdad();
    }

    // --- 1.2 Formateo: Mayúsculas y Solo Letras ---
    const camposSoloLetras = [
        'apellido_paterno', 'apellido_materno', 'nombres',
        'ocupacion', 'vinculo_apoderado', 'nombre_apoderado'
    ];
    camposSoloLetras.forEach(name => {
        const input = document.getElementsByName(name)[0];
        if (input) {
            input.addEventListener('input', function() {
                // Solo letras y espacios
                this.value = this.value.replace(/[^a-zA-ZáéíóúÁÉÍÓÚñÑ\s]/g, '');
                // Siempre Mayúsculas
                this.value = this.value.toUpperCase();
            });
        }
    });

    // --- 1.3 Solo Números: Teléfono y Documento ---
    const camposSoloNumeros = ['telefono_paciente', 'nro_documento'];
    camposSoloNumeros.forEach(name => {
        const input = document.getElementsByName(name)[0];
        if (input) {
            input.addEventListener('input', function() {
                this.value = this.value.replace(/[^0-9]/g, '');
            });
        }
    });

    // --- 1.4 Validación Dinámica: Tipo Documento ---
    const tipoDoc = document.getElementById("tipo_documento");
    const nroDoc = document.getElementById("nro_documento");

    function aplicarValidacionDocumento() {
        if (!tipoDoc || !nroDoc) return;
        const tipo = tipoDoc.value;
        nroDoc.removeAttribute("maxlength");

        if (tipo === "1") { // DNI
            nroDoc.setAttribute("maxlength", "8");
        } else if (tipo === "3") { // Carnet Extranjería
            nroDoc.setAttribute("maxlength", "20");
        }
    }
    tipoDoc?.addEventListener("change", aplicarValidacionDocumento);
    aplicarValidacionDocumento(); // Ejecutar para pre-llenado

    // --- 1.5 Cascada jurisdiccional (DIRESA -> Red -> Microred -> Establecimiento -> Institución) ---
    const selectDiresa = document.getElementById('diresa');
    const selectRed = document.getElementById('red');
    const selectMicrored = document.getElementById('microred');
    const selectEstablecimiento = document.getElementById('establecimiento');
    const inputInstitucionSalud = document.getElementById('institucion_salud');

    const getJurisdiccionVal = (el) => (el ? el.value : '');

    if (selectDiresa && selectDiresa.tagName === 'SELECT') {
        selectDiresa.addEventListener('change', async function () {
            const codDiresa = this.value;
            if (selectRed && selectRed.tagName === 'SELECT') {
                selectRed.innerHTML = '<option value="">-- Seleccionar Red --</option>';
            }
            if (selectMicrored && selectMicrored.tagName === 'SELECT') {
                selectMicrored.innerHTML = '<option value="">-- Seleccionar Microred --</option>';
            }
            if (selectEstablecimiento && selectEstablecimiento.tagName === 'SELECT') {
                selectEstablecimiento.innerHTML = '<option value="">-- Seleccionar Establecimiento --</option>';
            }
            if (inputInstitucionSalud) inputInstitucionSalud.value = '';
            if (!codDiresa || !selectRed || selectRed.tagName !== 'SELECT') return;

            try {
                const res = await fetch(`${base_url}noti/cargarRedes`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: new URLSearchParams({ codigo_diresa: codDiresa })
                });
                const rows = await res.json();
                (rows || []).forEach(r => {
                    selectRed.append(new Option(r.nombre, r.codigo));
                });
            } catch (e) {}
        });
    }

    if (selectRed && selectRed.tagName === 'SELECT') {
        selectRed.addEventListener('change', async function () {
            const codDiresa = getJurisdiccionVal(selectDiresa);
            const codRed = this.value;
            if (selectMicrored && selectMicrored.tagName === 'SELECT') {
                selectMicrored.innerHTML = '<option value="">-- Seleccionar Microred --</option>';
            }
            if (selectEstablecimiento && selectEstablecimiento.tagName === 'SELECT') {
                selectEstablecimiento.innerHTML = '<option value="">-- Seleccionar Establecimiento --</option>';
            }
            if (inputInstitucionSalud) inputInstitucionSalud.value = '';
            if (!codDiresa || !codRed || !selectMicrored || selectMicrored.tagName !== 'SELECT') return;

            try {
                const res = await fetch(`${base_url}noti/cargarMicroredes`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: new URLSearchParams({ codigo_diresa: codDiresa, codigo_red: codRed })
                });
                const rows = await res.json();
                (rows || []).forEach(m => {
                    selectMicrored.append(new Option(m.nombre, m.codigo));
                });
            } catch (e) {}
        });
    }

    if (selectMicrored && selectMicrored.tagName === 'SELECT') {
        selectMicrored.addEventListener('change', async function () {
            const codDiresa = getJurisdiccionVal(selectDiresa);
            const codRed = getJurisdiccionVal(selectRed);
            const codMicrored = this.value;
            if (selectEstablecimiento && selectEstablecimiento.tagName === 'SELECT') {
                selectEstablecimiento.innerHTML = '<option value="">-- Seleccionar Establecimiento --</option>';
            }
            if (inputInstitucionSalud) inputInstitucionSalud.value = '';
            if (!codDiresa || !codRed || !codMicrored || !selectEstablecimiento || selectEstablecimiento.tagName !== 'SELECT') return;

            try {
                const res = await fetch(`${base_url}noti/cargarEstablecimientos`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: new URLSearchParams({
                        codigo_diresa: codDiresa,
                        codigo_red: codRed,
                        codigo_microred: codMicrored
                    })
                });
                const rows = await res.json();
                (rows || []).forEach(e => {
                    const opt = new Option(e.raz_soc, e.cod_est);
                    opt.setAttribute('data-insti', e.insti_nombre || '');
                    selectEstablecimiento.append(opt);
                });
            } catch (e) {}
        });
    }

    if (selectEstablecimiento && selectEstablecimiento.tagName === 'SELECT' && inputInstitucionSalud) {
        selectEstablecimiento.addEventListener('change', function () {
            const selectedOption = selectEstablecimiento.options[selectEstablecimiento.selectedIndex];
            const instiNombre = selectedOption ? selectedOption.getAttribute('data-insti') : '';
            inputInstitucionSalud.value = instiNombre || '';
        });
    }


    /* ======================================================
     * 2. RESIDENCIA – INGRESO DESDE OTRO PAÍS
     * ====================================================== */
    const chkIngresoPais = document.getElementById('chkIngresoPais');
    const bloqueIngresoPais = document.getElementById('bloqueIngresoPais');

    if (chkIngresoPais && bloqueIngresoPais) {
        chkIngresoPais.addEventListener('change', () => {
            if (chkIngresoPais.checked) {
                bloqueIngresoPais.classList.remove('d-none');
            } else {
                bloqueIngresoPais.classList.add('d-none');
                bloqueIngresoPais.querySelectorAll('input').forEach(input => {
                    input.value = '';
                });
            }
        });
    }

    /* ======================================================
     * 3. SÍNTOMAS – MANEJO DINÁMICO DE CHECKBOXES
     * ====================================================== */
    const sintomasExcluyentes = [
        { leve: '44', alarma: '48' }, // Cefalea
        { leve: '45', alarma: '49' }, // Dolor de pantorrillas
        { leve: '46', alarma: '50' }, // Dolor lumbar
        { leve: '47', alarma: '51' }  // Dolor abdominal
    ];

    function actualizarInputsSintoma(check) {
        const id = check.getAttribute('data-id');
        const evalType = check.getAttribute('data-eval');
        const idInput = document.getElementById(`sintoma_id_${id}_${evalType}`);
        const valInput = document.getElementById(`sintoma_val_${id}_${evalType}`);

        if (idInput) idInput.disabled = !check.checked;
        if (valInput) valInput.disabled = !check.checked;
    }

    function aplicarExclusionSintomas() {
        sintomasExcluyentes.forEach(par => {
            const leve = document.querySelector(`.sintoma-checkbox[data-id="${par.leve}"]`);
            const alarma = document.querySelector(`.sintoma-checkbox[data-id="${par.alarma}"]`);
            if (!leve || !alarma) return;

            if (alarma.checked) {
                leve.checked = false;
                actualizarInputsSintoma(leve);
            }
            leve.disabled = alarma.checked;
        });
    }

    document.addEventListener('change', function(e) {
        if (e.target && e.target.classList.contains('sintoma-checkbox')) {
            const cb = e.target;
            const id = cb.getAttribute('data-id');
            actualizarInputsSintoma(cb);
            aplicarExclusionSintomas();

            if (id === '37') {
                const otroText = document.getElementById('sintoma_otro_text');
                if (otroText) {
                    otroText.disabled = !cb.checked;
                    if (cb.checked) {
                        otroText.style.display = 'inline-block';
                        otroText.focus();
                    } else {
                        otroText.style.display = 'none';
                        otroText.value = '';
                    }
                }
            }

            if (id === '42') {
                const shockText = document.getElementById('signo_alarma_especificar_1');
                if (shockText) {
                    shockText.disabled = !cb.checked;
                    if (cb.checked) {
                        shockText.focus();
                    } else {
                        shockText.value = '';
                    }
                }
            }

            if (id === '43') {
                const hemoText = document.getElementById('signo_alarma_especificar_2');
                if (hemoText) {
                    hemoText.disabled = !cb.checked;
                    if (cb.checked) {
                        hemoText.focus();
                    } else {
                        hemoText.value = '';
                    }
                }
            }
        }
    });
    aplicarExclusionSintomas();

    function sincronizarSignosAlarmaEspecificar() {
        const shockCb = document.querySelector('.sintoma-checkbox[data-id="42"]');
        const shockText = document.getElementById('signo_alarma_especificar_1');
        if (shockText) {
            shockText.disabled = !shockCb || !shockCb.checked;
            if (shockText.disabled) {
                shockText.value = '';
            }
        }

        const hemoCb = document.querySelector('.sintoma-checkbox[data-id="43"]');
        const hemoText = document.getElementById('signo_alarma_especificar_2');
        if (hemoText) {
            hemoText.disabled = !hemoCb || !hemoCb.checked;
            if (hemoText.disabled) {
                hemoText.value = '';
            }
        }
    }
    sincronizarSignosAlarmaEspecificar();

    /* ======================================================
     * 4. CONDICIÓN – TRATAMIENTO
     * ====================================================== */
    const selTratamiento = document.getElementById('recibio_tratamiento');
    const bloqueTratamiento = document.getElementById('bloqueTratamiento');

    if (selTratamiento && bloqueTratamiento) {
        selTratamiento.addEventListener('change', () => {
            const mostrar = selTratamiento.value === '1';
            bloqueTratamiento.classList.toggle('d-none', !mostrar);

            if (!mostrar) {
                bloqueTratamiento.querySelectorAll('input').forEach(i => i.value = '');
            }
        });
    }

    /* ======================================================
     * 5. CONDICIÓN – DIÁLISIS
     * ====================================================== */
    const selDialisis = document.getElementById('requirio_dialisis');
    const bloqueDialisis = document.getElementById('bloqueDialisis');

    if (selDialisis && bloqueDialisis) {
        selDialisis.addEventListener('change', () => {
            const mostrar = selDialisis.value === '1';
            bloqueDialisis.classList.toggle('d-none', !mostrar);

            if (!mostrar) {
                bloqueDialisis.querySelectorAll('input').forEach(i => {
                    if (i.type === 'checkbox') i.checked = false;
                    else i.value = '';
                });
            }
        });
    }

    /* ======================================================
     * 5.1 CONDICIÓN – HOSPITALIZACIÓN
     * ====================================================== */
    const selHospitalizado = document.getElementById('hospitalizado');
    const inputFechaHospitalizacion = document.getElementById('fecha_hospitalizacion');
    const inputTiempoHospitalizacion = document.getElementById('tiempo_hospitalizacion');

    if (selHospitalizado && inputFechaHospitalizacion) {
        const toggleHospitalizacion = () => {
            const esSi = selHospitalizado.value === '1';
            inputFechaHospitalizacion.disabled = !esSi;
            if (inputTiempoHospitalizacion) inputTiempoHospitalizacion.disabled = !esSi;

            if (!esSi) {
                inputFechaHospitalizacion.value = '';
                if (inputTiempoHospitalizacion) inputTiempoHospitalizacion.value = '';
            }
        };

        selHospitalizado.addEventListener('change', toggleHospitalizacion);
        // Ejecutar inmediatamente
        toggleHospitalizacion();
    }

    /* ======================================================
     * 5.2 COMORBILIDAD
     * ====================================================== */
    const tieneComorbilidad = document.getElementById('tiene_comorbilidad');
    const bloqueComorbilidad = document.getElementById('bloqueComorbilidadEspecificar');
    const inputComorbilidad = document.getElementById('comorbilidad_especificar');

    if (tieneComorbilidad && bloqueComorbilidad) {
        const toggleComorbilidad = () => {
            const esSi = tieneComorbilidad.value === '1';
            if (esSi) {
                bloqueComorbilidad.classList.remove('d-none');
            } else {
                bloqueComorbilidad.classList.add('d-none');
                if (inputComorbilidad) inputComorbilidad.value = '';
            }
        };

        tieneComorbilidad.addEventListener('change', toggleComorbilidad);
        toggleComorbilidad();
    }

    /* ======================================================
     * 6. RESIDENCIA
     * ====================================================== */
const pais = document.getElementById("pais_residencia");
const dep  = document.getElementById("departamento_residencia");
const prov = document.getElementById("provincia_residencia");
const dist = document.getElementById("distrito_residencia");
const loc  = document.getElementById("localidad_residencia");

const paisProcedencia = document.getElementById("pais_procedencia");


const PERU = "PER"; // código Perú
const esPaisPeru = (val) => (val === 'PER' || val === '171' || val === 'PERU');

// ========================
// Cargar países (1 SOLO FETCH)
// ========================
fetch("/leptospirosis/ubigeo/paises")
    .then(r => r.json())
    .then(data => {

        // ------------------------
        // País de residencia
        // ------------------------
        pais.innerHTML = "";
        data.forEach(p => {
            pais.innerHTML += `<option value="${p.codigo}">${p.nombre}</option>`;
        });
        pais.value = PERU;
        cargarDepartamentos();

        // ------------------------
        // País de procedencia
        // (solo si existe el select)
        // ------------------------
        if (paisProcedencia) {
            paisProcedencia.innerHTML = `<option value="">-- Seleccione país --</option>`;
            data.forEach(p => {
                if (!esPaisPeru(p.codigo)) {
                    paisProcedencia.innerHTML +=
                        `<option value="${p.codigo}">${p.nombre}</option>`;
                }
            });
        }

        // ------------------------
        // País de viaje (antecedente)
        // ------------------------
        const selectPaisViaje = document.querySelector(".select-pais-viaje");
        if (selectPaisViaje) {
            const currentValue = selectPaisViaje.value;
            selectPaisViaje.innerHTML = `<option value="">-- Seleccionar --</option>`;
            data.forEach(p => {
                selectPaisViaje.innerHTML += `<option value="${p.codigo}">${p.nombre}</option>`;
            });
            selectPaisViaje.value = currentValue || PERU;
            actualizarEstadoCamposViaje();
        }
    });

// =========================================================================
// UBIGEO: CACHING DE DEPARTAMENTOS
// =========================================================================
let cacheDepartamentos = null;
let promesaDepartamentos = null; // Para rastrear si ya hay una descarga en curso

function obtenerDepartamentos() {
    // 1. Si ya tenemos la data, la devolvemos
    if (cacheDepartamentos) return Promise.resolve(cacheDepartamentos);

    // 2. Si hay una descarga en curso, devolvemos ESA misma promesa a todos
    if (promesaDepartamentos) return promesaDepartamentos;

    // 3. Si no hay nada, iniciamos la descarga y guardamos la promesa
    promesaDepartamentos = fetch("/leptospirosis/ubigeo/departamentos")
        .then(r => r.json())
        .then(data => {
            cacheDepartamentos = data;
            promesaDepartamentos = null;
            return data;
        });

    return promesaDepartamentos;
}

// -------------------------
// Residencia (Procedencia)
// -------------------------
function cargarDepartamentos() {
    if (dep.tagName !== "SELECT") return Promise.resolve();

    return obtenerDepartamentos().then(data => {
        dep.innerHTML = `<option value="">-- Seleccionar --</option>`;
        data.forEach(d => {
            dep.innerHTML += `<option value="${d.ubigeo}">${d.nombre}</option>`;
        });
        dep.disabled = false;
    });
}

function cargarProvincias(codDep) {
    if (prov.tagName !== "SELECT") return Promise.resolve();

    prov.disabled = true;
    dist.disabled = true;
    loc.disabled  = true;
    prov.innerHTML = dist.innerHTML = loc.innerHTML = `<option value="">-- Seleccionar --</option>`;
    
    if (!codDep) return Promise.resolve();

    return fetch(`/leptospirosis/ubigeo/provincias/${codDep}`)
        .then(r => r.json())
        .then(data => {
            data.forEach(p => {
                prov.innerHTML += `<option value="${p.ubigeo}">${p.nombre}</option>`;
            });
            prov.disabled = false;
        });
}

function cargarDistritos(codDep, codProv) {
    if (dist.tagName !== "SELECT") return Promise.resolve();

    dist.disabled = true;
    loc.disabled  = true;
    dist.innerHTML = loc.innerHTML = `<option value="">-- Seleccionar --</option>`;

    if (!codProv) return Promise.resolve();

    return fetch(`/leptospirosis/ubigeo/distritos/${codDep}/${codProv}`)
        .then(r => r.json())
        .then(data => {
            data.forEach(d => {
                dist.innerHTML += `<option value="${d.ubigeo}">${d.nombre}</option>`;
            });
            dist.disabled = false;
        });
}

function cargarLocalidades(codDep, codProv, codDist) {
    if (loc.tagName !== "SELECT") return Promise.resolve();

    loc.disabled = true;
    loc.innerHTML = `<option value="">-- Seleccionar --</option>`;

    if (!codDist) return Promise.resolve();

    return fetch(`/leptospirosis/ubigeo/localidades/${codDep}/${codProv}/${codDist}`)
        .then(r => r.json())
        .then(data => {
            data.forEach(l => {
                loc.innerHTML += `<option value="${l.codloc}">${l.nombre}</option>`;
            });
            loc.disabled = false;

            // Si hay un valor inicial definido, lo seleccionamos
            const initLocElem = document.getElementById("init_loc");
            if (initLocElem && initLocElem.value) {
                loc.value = initLocElem.value;
            }
        });
}

if (dep.tagName === "SELECT") {
    dep.addEventListener("change", () => cargarProvincias(dep.value));
}
if (prov.tagName === "SELECT") {
    prov.addEventListener("change", () => cargarDistritos(dep.value, prov.value));
}
if (dist.tagName === "SELECT") {
    dist.addEventListener("change", () => cargarLocalidades(dep.value, prov.value, dist.value));
}

pais.addEventListener("change", () => {
    if (pais.value !== PERU) {
        if (dep.tagName === "SELECT") {
            dep.disabled = prov.disabled = dist.disabled = loc.disabled = true;
            dep.value = prov.value = dist.value = loc.value = "";
        }
    } else if (dep.tagName === "SELECT") {
        cargarDepartamentos();
    }
});

// -------------------------
// Antecedentes (Tab IV)
// -------------------------
// Antecedentes (Tab IV / V)
// -------------------------
function cargarUbigeoAntecedente(index) {
    const dElem = document.getElementById(`ant_dep_${index}`);
    const pElem = document.getElementById(`ant_prov_${index}`);
    const diElem = document.getElementById(`ant_dist_${index}`);
    const lElem = document.getElementById(`ant_localidad_${index}`);

    if (!dElem) return;

    obtenerDepartamentos().then(data => {
        dElem.innerHTML = `<option value="">-- Seleccionar --</option>`;
        data.forEach(d => {
            dElem.innerHTML += `<option value="${d.ubigeo}">${d.nombre}</option>`;
        });
        const pViaje = document.getElementById(`ant_pais_${index}`) || document.querySelector('.select-pais-viaje');
        if (!pViaje || esPaisPeru(pViaje.value) || pViaje.value === '') {
            dElem.disabled = false;
        }
    });

    dElem.addEventListener("change", () => {
        if (pElem) {
            pElem.innerHTML = `<option value="">-- Seleccionar --</option>`;
            pElem.disabled = true;
        }
        if (diElem) {
            diElem.innerHTML = `<option value="">-- Seleccionar --</option>`;
            diElem.disabled = true;
        }
        if (lElem) {
            if (lElem.tagName === 'SELECT') {
                lElem.innerHTML = `<option value="">-- Seleccionar --</option>`;
            } else {
                lElem.value = '';
            }
            lElem.disabled = true;
        }
        if (!dElem.value) return;

        fetch(`/leptospirosis/ubigeo/provincias/${dElem.value}`)
            .then(r => r.json())
            .then(data => {
                if (data && data.length > 0) {
                    data.forEach(p => {
                        pElem.innerHTML += `<option value="${p.ubigeo}">${p.nombre}</option>`;
                    });
                    pElem.disabled = false;
                }
            })
            .catch(err => console.error("Error al cargar provincias:", err));
    });

    if (pElem) {
        pElem.addEventListener("change", () => {
            if (diElem) {
                diElem.innerHTML = `<option value="">-- Seleccionar --</option>`;
                diElem.disabled = true;
            }
            if (lElem) {
                if (lElem.tagName === 'SELECT') {
                    lElem.innerHTML = `<option value="">-- Seleccionar --</option>`;
                } else {
                    lElem.value = '';
                }
                lElem.disabled = true;
            }
            if (!pElem.value) return;

            fetch(`/leptospirosis/ubigeo/distritos/${dElem.value}/${pElem.value}`)
                .then(r => r.json())
                .then(data => {
                    if (data && data.length > 0) {
                        data.forEach(d => {
                            diElem.innerHTML += `<option value="${d.ubigeo}">${d.nombre}</option>`;
                        });
                        diElem.disabled = false;
                    }
                })
                .catch(err => console.error("Error al cargar distritos:", err));
        });
    }

    if (diElem) {
        diElem.addEventListener("change", () => {
            if (!lElem) return;
            if (lElem.tagName === 'SELECT') {
                lElem.innerHTML = `<option value="">-- Seleccionar --</option>`;
                lElem.disabled = true;
            }
            if (!diElem.value) return;

            fetch(`/leptospirosis/ubigeo/localidades/${dElem.value}/${pElem.value}/${diElem.value}`)
                .then(r => r.json())
                .then(data => {
                    if (lElem.tagName === 'SELECT') {
                        if (data && data.length > 0) {
                            data.forEach(l => {
                                lElem.innerHTML += `<option value="${l.codloc}">${l.nombre}</option>`;
                            });
                        } else {
                            lElem.innerHTML += `<option value="0001">CENTRO POBLADO / CAPITAL DISTRITAL</option>`;
                        }
                        lElem.disabled = false;
                    }
                })
                .catch(() => {
                    if (lElem.tagName === 'SELECT') {
                        lElem.innerHTML += `<option value="0001">CENTRO POBLADO / CAPITAL DISTRITAL</option>`;
                        lElem.disabled = false;
                    }
                });
        });
    }
}

// Función para bloquear o desbloquear selectores de viaje según sea Perú u otro país
function actualizarEstadoCamposViaje() {
    const pViaje = document.getElementById('ant_pais_0') || document.querySelector('.select-pais-viaje');
    const dElem = document.getElementById('ant_dep_0');
    const pElem = document.getElementById('ant_prov_0');
    const diElem = document.getElementById('ant_dist_0');
    const lElem = document.getElementById('ant_localidad_0');
    if (!pViaje || !dElem) return;

    const esPeru = esPaisPeru(pViaje.value);

    if (!esPeru && pViaje.value !== '') {
        // País extranjero: bloquear departamento, provincia, distrito y localidad (solo permitir país y fecha)
        dElem.value = '';
        dElem.disabled = true;
        dElem.classList.add('bg-light');
        if (pElem) {
            pElem.innerHTML = '<option value="">-- Seleccionar --</option>';
            pElem.disabled = true;
            pElem.classList.add('bg-light');
        }
        if (diElem) {
            diElem.innerHTML = '<option value="">-- Seleccionar --</option>';
            diElem.disabled = true;
            diElem.classList.add('bg-light');
        }
        if (lElem) {
            if (lElem.tagName === 'SELECT') {
                lElem.innerHTML = '<option value="">-- Seleccionar --</option>';
            } else {
                lElem.value = '';
            }
            lElem.disabled = true;
            lElem.classList.add('bg-light');
        }
    } else {
        // Es Perú (o sin seleccionar aún): reactivar selector de departamento
        dElem.disabled = false;
        dElem.classList.remove('bg-light');
        if (pElem) pElem.classList.remove('bg-light');
        if (diElem) diElem.classList.remove('bg-light');
        if (lElem) lElem.classList.remove('bg-light');

        if (dElem.value && pElem && pElem.options.length > 1) {
            pElem.disabled = false;
        }
        if (pElem && pElem.value && diElem && diElem.options.length > 1) {
            diElem.disabled = false;
        }
        if (diElem && diElem.value && lElem && lElem.options.length > 1) {
            lElem.disabled = false;
        }
    }
}

// Evento para cambio de país de viaje
$(document).on('change', '.select-pais-viaje', actualizarEstadoCamposViaje);
const selPaisViajeInit = document.getElementById('ant_pais_0') || document.querySelector('.select-pais-viaje');
if (selPaisViajeInit) {
    selPaisViajeInit.addEventListener('change', actualizarEstadoCamposViaje);
}

cargarUbigeoAntecedente(0);

// =========================================================================
// DINÁMICA DE ANTECEDENTES (SHOW/HIDE Y DETALLES)
// =========================================================================
const setupToggleBlock = (selectId, blockId) => {
    const select = document.getElementById(selectId);
    const block = document.getElementById(blockId);
    if (select && block) {
        const toggle = () => {
            if (select.value === '1') {
                block.classList.remove('d-none');
                actualizarEstadoCamposViaje();
            } else {
                block.classList.add('d-none');
                block.querySelectorAll('input[type="checkbox"]').forEach(cb => {
                    cb.checked = false;
                    cb.dispatchEvent(new Event('change'));
                });
                block.querySelectorAll('input[type="text"], input[type="date"], select').forEach(input => {
                    if (input.classList.contains('select-pais-viaje')) {
                        input.value = PERU;
                    } else {
                        input.value = "";
                    }
                    if (input.tagName === 'SELECT' && !input.classList.contains('ant-dep') && !input.classList.contains('select-pais-viaje')) {
                        input.disabled = true;
                    }
                });
            }
        };
        select.addEventListener('change', toggle);
        toggle();
    }
};

setupToggleBlock('realizo_viaje', 'bloque_viaje_detalle');
setupToggleBlock('contacto_agua_estancada', 'bloque_agua_estancada_detalle');
setupToggleBlock('actividades_recreativas', 'bloque_actividades_detalle');
setupToggleBlock('cria_animales', 'bloque_animales_detalle');
setupToggleBlock('recibio_tratamiento', 'bloque_tratamiento_detalle');
setupToggleBlock('requirio_dialisis', 'bloque_dialisis_detalle');

// --- 56. Roedores Observación ---
const vistoRoedores = document.getElementById('visto_roedores');
const bloqueRoedoresObs = document.getElementById('bloque_roedores_observacion');
const inputRoedoresObs = document.getElementById('visto_roedores_observacion');
if (vistoRoedores && bloqueRoedoresObs) {
    const toggleRoedoresObs = () => {
        if (vistoRoedores.value === '1') {
            bloqueRoedoresObs.style.display = '';
        } else {
            bloqueRoedoresObs.style.display = 'none';
            if (inputRoedoresObs) inputRoedoresObs.value = '';
        }
    };
    vistoRoedores.addEventListener('change', toggleRoedoresObs);
    toggleRoedoresObs();
}

const setupToggleOtroInput = (checkboxId, textWrapperId, textInputId) => {
    const cb = document.getElementById(checkboxId);
    const wrapper = document.getElementById(textWrapperId);
    const input = document.getElementById(textInputId);
    if (cb && wrapper && input) {
        const toggle = () => {
            if (cb.checked) {
                wrapper.style.display = 'block';
                input.focus();
            } else {
                wrapper.style.display = 'none';
                input.value = '';
            }
        };
        cb.addEventListener('change', toggle);
        toggle();
    }
};

setupToggleOtroInput('agua_otro', 'wrapper_agua_otro_especificar', 'agua_otro_especificar');
setupToggleOtroInput('actividad_otros', 'wrapper_actividad_otros_especificar', 'actividad_otros_especificar');
setupToggleOtroInput('animal_otro', 'wrapper_animal_otro_especificar', 'animal_otro_especificar');

// =========================================================================
// DINÁMICA DE CONDICIÓN DEL CASO Y EGRESO
// =========================================================================
const initEstablecimientosSelect2 = () => {
    if (!window.jQuery || !jQuery().select2) return;
    jQuery('.select-establecimiento-ajax').each(function() {
        var $el = jQuery(this);
            $el.select2({
                ajax: {
                    url: (typeof base_url !== 'undefined' ? base_url : '') + '/leptospirosis/ubigeo/establecimientos',
                    dataType: 'json',
                    delay: 250,
                    data: function (params) {
                        return {
                            q: params.term
                        };
                    },
                    processResults: function (data) {
                        return {
                            results: data.results
                        };
                    },
                    cache: true
                },
                minimumInputLength: 3,
                allowClear: true,
                placeholder: $el.attr('data-placeholder') || 'Buscar establecimiento...',
                width: '100%',
                language: {
                    inputTooShort: function () {
                        return "Por favor, introduzca 3 o más caracteres";
                    },
                    searching: function () {
                        return "Buscando...";
                    },
                    noResults: function () {
                        return "No se encontraron resultados";
                    }
                }
            });
        });
};

const setupSwitchFields = (switchId, fieldIds, noForceDisableIds = []) => {
    const sw = document.getElementById(switchId);
    if (!sw) return;
    const toggle = () => {
        const forceDisable = sw.disabled;
        fieldIds.forEach(id => {
            const field = document.getElementById(id);
            if (field) {
                const shouldDisable = (forceDisable && !noForceDisableIds.includes(id)) ? true : !sw.checked;
                let label = field.closest('div').querySelector('label');
                if (window.jQuery && jQuery(field).hasClass('select2-hidden-accessible')) {
                    jQuery(field).prop('disabled', shouldDisable).trigger('change.select2');
                    if (!sw.checked) {
                        jQuery(field).val(null).trigger('change');
                    }
                } else {
                    field.disabled = shouldDisable;
                    if (!sw.checked) {
                        field.value = '';
                    }
                }
                if (sw.checked) {
                    if (label) label.classList.add('label-required');
                    if (typeof validarCampoVisual === 'function') validarCampoVisual(field);
                } else {
                    if (label) label.classList.remove('label-required');
                    if (typeof resetCampoVisual === 'function') resetCampoVisual(field);
                }
            }
        });
    };
    sw.addEventListener('change', toggle);
    fieldIds.forEach(id => {
        const field = document.getElementById(id);
        if (field) {
            field.addEventListener('change', () => { if (sw.checked && typeof validarCampoVisual === 'function') validarCampoVisual(field); });
            field.addEventListener('input', () => { if (sw.checked && typeof validarCampoVisual === 'function') validarCampoVisual(field); });
            if (window.jQuery && jQuery(field).hasClass('select2-hidden-accessible')) {
                jQuery(field).on('change', () => { if (sw.checked && typeof validarCampoVisual === 'function') validarCampoVisual(field); });
            }
        }
    });
    toggle();
};

initEstablecimientosSelect2();

setupSwitchFields('chk_hospitalizado', ['fecha_hospitalizacion', 'lugar_hospitalizacion'], ['lugar_hospitalizacion']);
setupSwitchFields('chk_referido', ['fecha_referencia', 'lugar_referencia']);
setupSwitchFields('chk_ingreso_uci', ['fecha_ingreso_uci', 'lugar_uci']);
setupSwitchFields('chk_alta', ['fecha_alta', 'lugar_alta']);
setupSwitchFields(
    'chk_fallecido',
    ['fecha_defuncion', 'lugar_defuncion', 'causa_muerte'],
    ['lugar_defuncion', 'causa_muerte']
);

// =========================================================================
// FORMATEO GLOBAL Y REGLAS
// =========================================================================
const today = new Date().toISOString().split('T')[0];
document.querySelectorAll('input[type="date"]').forEach(input => input.setAttribute('max', today));

const fechaIniSync = document.getElementById('fecha_inicio_sintomas');
const dateFieldsToValidate = [
    'fecha_notificacion', 'fecha_muestra', 'fecha_hospitalizacion', 
    'fecha_referencia', 'fecha_ingreso_uci', 'fecha_alta', 'fecha_defuncion'
];
if (fechaIniSync) {
    const updateMinDates = () => {
        const val = fechaIniSync.value;
        dateFieldsToValidate.forEach(id => {
            const el = document.getElementById(id);
            if (el) {
                if (val) { el.setAttribute('min', val); }
                else { el.removeAttribute('min'); }
            }
        });
    };
    fechaIniSync.addEventListener('change', updateMinDates);
    updateMinDates();
}

    /* ======================================================
     * 7. CÁLCULO: TIEMPO DE ENFERMEDAD (DÍAS)
     * ====================================================== */
    const fIni = document.getElementById('fecha_inicio_sintomas');
    const fNot = document.getElementById('fecha_notificacion');
    const tEnf = document.getElementById('tiempo_enfermedad');

    if (fIni && fNot && tEnf) {
        const calcularTiempoEnfermedad = () => {
            if (!fIni.value || !fNot.value) return;

            const di = new Date(fIni.value + 'T00:00:00');
            const dn = new Date(fNot.value + 'T00:00:00');

            if (!isNaN(di.getTime()) && !isNaN(dn.getTime())) {
                const diffTime = dn.getTime() - di.getTime();
                const diffDays = Math.floor(diffTime / (1000 * 60 * 60 * 24));
                tEnf.value = diffDays >= 0 ? diffDays : '0';
            }
        };

        fIni.addEventListener('change', calcularTiempoEnfermedad);
        fNot.addEventListener('change', calcularTiempoEnfermedad);
        
        // Ejecutar inmediatamente
        calcularTiempoEnfermedad();
    }

    // ========== CLASIFICACIÓN CLÍNICA REACTIVA ==========
    const levesIds = [1, 44, 45, 46, 47, 19, 16, 4, 11, 7, 38, 39, 37];
    const alarmaIds = [48, 49, 50, 51, 30, 12, 52, 40, 41, 28, 42, 43, 27, 36, 35];

    const actualizarEstiloClasificacion = (clasificacion) => {
        const opciones = [
            { id: 'class_leve', tipo: 'LEVE', fondo: '#d1e7dd', borde: '#198754', texto: '#0f5132' },
            { id: 'class_mod_sev', tipo: 'MODERADA_SEVERA', fondo: '#f8d7da', borde: '#dc3545', texto: '#842029' }
        ];

        opciones.forEach(opcion => {
            const radio = document.getElementById(opcion.id);
            const contenedor = radio?.closest('.form-check');
            const etiqueta = contenedor?.querySelector('.form-check-label');
            if (!radio || !contenedor || !etiqueta) return;

            const activa = clasificacion === opcion.tipo;
            contenedor.style.backgroundColor = activa ? opcion.fondo : 'transparent';
            contenedor.style.border = activa ? `2px solid ${opcion.borde}` : '2px solid transparent';
            contenedor.style.borderRadius = '0.5rem';
            contenedor.style.padding = '0.65rem 0.9rem 0.65rem 2rem';
            etiqueta.style.color = activa ? opcion.texto : '#6c757d';
            etiqueta.style.fontWeight = activa ? '700' : '600';
            radio.style.opacity = activa ? '1' : '0.65';
        });
    };

    const actualizarClasificacionClinica = () => {
        let countLeve = 0;
        let countAlarma = 0;

        $('.sintoma-checkbox').each(function() {
            const id = parseInt($(this).attr('data-id'), 10);
            if ($(this).is(':checked')) {
                if (levesIds.includes(id)) {
                    countLeve++;
                } else if (alarmaIds.includes(id)) {
                    countAlarma++;
                }
            }
        });

        $('.signo-alarma-especificar').each(function() {
            if ($(this).val().trim() !== '') countAlarma++;
        });

        if (countAlarma > 0) {
            $('#class_mod_sev').prop('checked', true);
            $('#class_leve').prop('checked', false);
            $('#clasificacion_clinica_hidden').val('MODERADA_SEVERA');
            actualizarEstiloClasificacion('MODERADA_SEVERA');
        } else if (countLeve > 0) {
            $('#class_leve').prop('checked', true);
            $('#class_mod_sev').prop('checked', false);
            $('#clasificacion_clinica_hidden').val('LEVE');
            actualizarEstiloClasificacion('LEVE');
        } else {
            $('#class_leve').prop('checked', false);
            $('#class_mod_sev').prop('checked', false);
            $('#clasificacion_clinica_hidden').val('');
            actualizarEstiloClasificacion('');
        }
    };

    $(document).on('change', '.sintoma-checkbox', actualizarClasificacionClinica);
    $(document).on('input', '.signo-alarma-especificar', actualizarClasificacionClinica);
    
    // Ejecutar inmediatamente al cargar para sincronizar con datos prellenados
    actualizarClasificacionClinica();

document.querySelectorAll('input:not([type="checkbox"]):not([type="radio"]):not([type="submit"]):not([type="button"]):not([type="hidden"]):not([type="date"]), textarea')
    .forEach(input => {
        input.addEventListener('input', function() { this.value = this.value.toUpperCase(); });
    });

document.querySelectorAll('input[type="number"]').forEach(input => input.setAttribute('min', '0'));

    // ========== VALIDACIÓN VISUAL Y GUARDADO ==========
    const camposRequeridos = [
        'fecha_investigacion',
        'ocupacion', 
        'tiene_comorbilidad', 
        'tiempo_enfermedad', 
        'forma_inicio',
        'tuvo_leptospirosis_anteriormente',
        'realizo_viaje',
        'contacto_agua_estancada',
        'actividades_recreativas',
        'visto_roedores',
        'cria_animales',
        'recibio_tratamiento',
        'antibiotico_previo_dialisis'
    ];

    const dependencias = [
        { trigger: 'tiene_comorbilidad', expected: '1', targetName: 'comorbilidad_especificar', type: 'input' },
        { trigger: 'tuvo_leptospirosis_anteriormente', expected: '1', targetName: 'tuvo_leptospirosis_ano', type: 'input' },
        { trigger: 'realizo_viaje', expected: '1', targetName: 'antecedente[0][pais]', type: 'input' },
        { trigger: 'visto_roedores', expected: '1', targetName: 'visto_roedores_observacion', type: 'input' },
        { trigger: 'recibio_tratamiento', expected: '1', targetName: 'fecha_tratamiento', type: 'input' },
        { trigger: 'recibio_tratamiento', expected: '1', targetName: 'antibiotico_tratamiento', type: 'input' },
        { trigger: 'contacto_agua_estancada', expected: '1', targetContainer: '#bloque_agua_estancada_detalle', checkSelector: 'input[name^="agua_"]', type: 'grupo' },
        { trigger: 'actividades_recreativas', expected: '1', targetContainer: '#bloque_actividades_detalle', checkSelector: 'input[name^="actividad_"]', type: 'grupo' },
        { trigger: 'cria_animales', expected: '1', targetContainer: '#bloque_animales_detalle', checkSelector: 'input[name^="animal_"]', type: 'grupo' }
    ];

    function getLabelText(el) {
        if (!el) return 'Campo requerido';
        
        if (el.classList && (el.classList.contains('card') || el.id.startsWith('bloque') || el.classList.contains('col-md-12'))) {
            let title = el.querySelector('.card-title') || el.querySelector('h6');
            if (title) return title.innerText.replace(/\*/g,'').replace(/[0-9]+\.\s*/g, '').trim();
            
            let lbl = el.querySelector('.form-label') || el.previousElementSibling;
            if (lbl && (lbl.classList?.contains('form-label') || lbl.tagName === 'LABEL' || lbl.tagName === 'SPAN')) {
                return lbl.innerText.replace(/\*/g,'').replace(/[0-9]+\.\s*/g, '').trim();
            }
        }
        
        let container = el;
        while (container && container !== document.body && !container.classList.contains('row')) {
            let lbl = container.querySelector ? container.querySelector('label') : null;
            if (!lbl && container.previousElementSibling && container.previousElementSibling.tagName === 'LABEL') {
                lbl = container.previousElementSibling;
            }
            if (lbl) return lbl.innerText.replace(/\*/g,'').replace(/[0-9]+\.\s*/g, '').trim();
            container = container.parentElement;
        }
        
        return el.name || el.id || 'Campo requerido';
    }

    function validarCampoVisual(campo) {
        if (!campo) return true;
        if (campo.disabled && !campo.classList.contains('select-pais-viaje')) return true; 
        
        let valor = campo.value.trim();
        if (valor === '') {
            campo.classList.add('input-required-empty');
            campo.classList.remove('input-required-filled');
            return false;
        } else {
            campo.classList.remove('input-required-empty');
            campo.classList.add('input-required-filled');
            return true;
        }
    }

    function resetCampoVisual(campo) {
        if (!campo) return;
        campo.classList.remove('input-required-empty');
        campo.classList.remove('input-required-filled');
        let label = campo.closest('div').querySelector('label');
        if (label) label.classList.remove('label-required');
    }

    function validarGrupoCheckboxes(selectorCheckboxes, contenedorSelector) {
        let checks = document.querySelectorAll(selectorCheckboxes);
        let contenedor = typeof contenedorSelector === 'string' ? document.querySelector(contenedorSelector) : contenedorSelector;
        if(!contenedor) return true;

        let algunoMarcado = Array.from(checks).some(c => c.checked);
        if (!algunoMarcado) {
            contenedor.classList.add('group-required-empty');
            contenedor.classList.remove('group-required-filled');
            return false;
        } else {
            contenedor.classList.remove('group-required-empty');
            contenedor.classList.add('group-required-filled');
            return true;
        }
    }

    function getSintomasCard() {
        let el = document.getElementById('class_leve');
        return el ? el.closest('.card') : null;
    }

    function getMuestrasContainer() {
        let el = document.querySelector('input[name="muestra_sangre_total"]');
        return el ? el.closest('.col-md-12') : null;
    }

    function getPruebasContainer() {
        let el = document.querySelector('input[name="prueba_cultivo_sangre"]');
        return el ? el.closest('.col-md-12') : null;
    }

    function procesarDependencias() {
        let faltantes = [];

        dependencias.forEach(dep => {
            let triggerEl = document.querySelector(`[name="${dep.trigger}"]`);
            if (triggerEl && triggerEl.value === dep.expected) {
                if (dep.type === 'input') {
                    let targetEl = document.querySelector(`[name="${dep.targetName}"]`) || document.getElementById(dep.targetName);
                    if (targetEl) {
                        targetEl.disabled = false;
                        let label = null;
                        let container = targetEl;
                        while(container && !container.classList.contains('row')) {
                            label = container.querySelector ? container.querySelector('label') : null;
                            if (label) break;
                            container = container.parentElement;
                        }
                        if (label && !label.classList.contains('label-required')) label.classList.add('label-required');
                        
                        if (!validarCampoVisual(targetEl)) {
                            faltantes.push(targetEl);
                        }
                    }
                } else if (dep.type === 'grupo') {
                    if (!validarGrupoCheckboxes(dep.checkSelector, dep.targetContainer)) {
                        let contenedor = document.querySelector(dep.targetContainer);
                        if (contenedor) faltantes.push(contenedor);
                    }
                }
            } else {
                if (dep.type === 'input') {
                    let targetEl = document.querySelector(`[name="${dep.targetName}"]`) || document.getElementById(dep.targetName);
                    if (targetEl) {
                        targetEl.value = '';
                        targetEl.disabled = true;
                        resetCampoVisual(targetEl);
                    }
                } else if (dep.type === 'grupo') {
                    let contenedor = document.querySelector(dep.targetContainer);
                    if (contenedor) {
                        document.querySelectorAll(dep.checkSelector).forEach(c => c.checked = false);
                        contenedor.classList.remove('group-required-empty');
                        contenedor.classList.remove('group-required-filled');
                    }
                }
            }
        });
        return faltantes;
    }

    function inicializarValidaciones() {
        camposRequeridos.forEach(nombre => {
            let campo = document.querySelector(`[name="${nombre}"]`);
            if (campo) {
                let label = campo.closest('div').querySelector('label');
                if (label && !label.classList.contains('label-required')) {
                    label.classList.add('label-required');
                }
                validarCampoVisual(campo);
                campo.addEventListener('change', () => { validarCampoVisual(campo); procesarDependencias(); });
                campo.addEventListener('input', () => { validarCampoVisual(campo); procesarDependencias(); });
            }
        });

        dependencias.forEach(dep => {
            if (dep.type === 'input') {
                let targetEl = document.querySelector(`[name="${dep.targetName}"]`) || document.getElementById(dep.targetName);
                if (targetEl) {
                    targetEl.addEventListener('change', () => procesarDependencias());
                    targetEl.addEventListener('input', () => procesarDependencias());
                }
            } else if (dep.type === 'grupo') {
                document.querySelectorAll(dep.checkSelector).forEach(chk => {
                    chk.addEventListener('change', () => procesarDependencias());
                });
            }
        });
    }

    document.querySelectorAll('.sintoma-checkbox, input[name^="muestra_"], input[name^="prueba_"]').forEach(chk => {
        chk.addEventListener('change', () => {
            validarGrupoCheckboxes('.sintoma-checkbox', getSintomasCard());
            validarGrupoCheckboxes('input[name^="muestra_"]', getMuestrasContainer());
            validarGrupoCheckboxes('input[name^="prueba_"]', getPruebasContainer());
        });
    });

    let labelSintomas = document.querySelector('#tabEpi h6');
    if(labelSintomas) labelSintomas.classList.add('label-required');

    setTimeout(() => {
        inicializarValidaciones();
        procesarDependencias();
        validarGrupoCheckboxes('.sintoma-checkbox', getSintomasCard());
        validarGrupoCheckboxes('input[name^="muestra_"]', getMuestrasContainer());
        validarGrupoCheckboxes('input[name^="prueba_"]', getPruebasContainer());

        // Validacion especial para gestante
        let sexoSelect = document.querySelector('select[name="sexo"]');
        let gestanteSelect = document.querySelector('select[name="gestante"]');
        if (sexoSelect && gestanteSelect) {
            let validarGestante = () => {
                if (sexoSelect.value === 'M') {
                    gestanteSelect.value = '';
                    gestanteSelect.disabled = true;
                } else if (sexoSelect.value === 'F' && !gestanteSelect.hasAttribute('data-force-disabled')) {
                    gestanteSelect.disabled = false;
                }
            };
            validarGestante();
            sexoSelect.addEventListener('change', validarGestante);
        }
    }, 500);

    // ========== BOTÓN GUARDAR FICHA — AJAX ==========
    var btnGuardar = document.getElementById('btnGuardarFicha');
    if (btnGuardar) {
        btnGuardar.addEventListener('click', function(e) {
            let fechaIniVal = document.getElementById('fecha_inicio_sintomas')?.value;
            if (fechaIniVal) {
                let errorMsg = '';
                let errorEl = null;
                let dIni = new Date(fechaIniVal + 'T00:00:00');
                const fieldsToCheck = [
                    {id: 'fecha_investigacion', label: 'Fecha de atención'},
                    {id: 'fecha_notificacion', label: 'Fecha de notificación'},
                    {id: 'fecha_muestra', label: 'Fecha de toma de muestra'},
                    {id: 'fecha_hospitalizacion', label: 'Fecha de hospitalización'},
                    {id: 'fecha_referencia', label: 'Fecha de referencia'},
                    {id: 'fecha_ingreso_uci', label: 'Fecha de ingreso a UCI'},
                    {id: 'fecha_alta', label: 'Fecha de alta médica'},
                    {id: 'fecha_defuncion', label: 'Fecha de defunción'}
                ];
                for (let f of fieldsToCheck) {
                    let el = document.getElementById(f.id);
                    if (el && !el.disabled && el.value) {
                        let dField = new Date(el.value + 'T00:00:00');
                        if (dField < dIni) {
                            errorMsg = `La ${f.label} no puede ser anterior a la Fecha de inicio de síntomas.`;
                            errorEl = el;
                            break;
                        }
                    }
                }
                if (errorMsg) {
                    e.preventDefault();
                    Swal.fire('Fecha inválida', errorMsg, 'warning').then(() => {
                        if (errorEl) {
                            let tabPane = errorEl.closest('.tab-pane');
                            if (tabPane) {
                                let tabId = tabPane.id;
                                let triggerEl = document.querySelector(`button[data-bs-target="#${tabId}"]`);
                                if (triggerEl) new bootstrap.Tab(triggerEl).show();
                            }
                            setTimeout(() => errorEl.focus(), 300);
                        }
                    });
                    return;
                }
            }

            const obtenerFecha = (selector) => {
                const valor = document.querySelector(selector)?.value;
                return valor ? new Date(valor + 'T00:00:00') : null;
            };
            const reglasCronologicas = [
                {
                    campo: '#fecha_referencia',
                    etiqueta: 'La fecha de referencia',
                    bases: [
                        { selector: '[name="fecha_investigacion"]', etiqueta: 'la fecha de atención' },
                        { selector: '#fecha_hospitalizacion', etiqueta: 'la fecha de hospitalización' }
                    ]
                },
                {
                    campo: '#fecha_ingreso_uci',
                    etiqueta: 'La fecha de ingreso a UCI',
                    bases: [
                        { selector: '[name="fecha_investigacion"]', etiqueta: 'la fecha de atención' },
                        { selector: '#fecha_hospitalizacion', etiqueta: 'la fecha de hospitalización' }
                    ]
                },
                {
                    campo: '#fecha_alta',
                    etiqueta: 'La fecha de alta médica',
                    bases: [
                        { selector: '#fecha_hospitalizacion', etiqueta: 'la fecha de hospitalización' }
                    ]
                },
                {
                    campo: '#fecha_defuncion',
                    etiqueta: 'La fecha de defunción',
                    bases: [
                        { selector: '#fecha_inicio_sintomas', etiqueta: 'la fecha de inicio de síntomas' }
                    ]
                }
            ];

            for (const regla of reglasCronologicas) {
                const campo = document.querySelector(regla.campo);
                if (!campo?.value) continue;

                const fechaCampo = obtenerFecha(regla.campo);
                const baseInvalida = regla.bases.find(base => {
                    const fechaBase = obtenerFecha(base.selector);
                    return fechaBase && fechaCampo < fechaBase;
                });

                if (baseInvalida) {
                    e.preventDefault();
                    Swal.fire(
                        'Fecha inconsistente',
                        `${regla.etiqueta} no puede ser anterior a ${baseInvalida.etiqueta}.`,
                        'warning'
                    ).then(() => {
                        const tabPane = campo.closest('.tab-pane');
                        const tabId = tabPane?.id;
                        const triggerEl = tabId
                            ? document.querySelector(`button[data-bs-target="#${tabId}"]`)
                            : null;
                        if (triggerEl) new bootstrap.Tab(triggerEl).show();
                        setTimeout(() => campo.focus(), 300);
                    });
                    return;
                }
            }

            let camposFaltantes = [];

            camposRequeridos.forEach(nombre => {
                let campo = document.querySelector(`[name="${nombre}"]`);
                if (campo && !validarCampoVisual(campo)) {
                    camposFaltantes.push(campo);
                }
            });

            let depsFaltantes = procesarDependencias();
            camposFaltantes = camposFaltantes.concat(depsFaltantes);

            ['chk_hospitalizado', 'chk_referido', 'chk_ingreso_uci', 'chk_alta', 'chk_fallecido'].forEach(swId => {
                let sw = document.getElementById(swId);
                if (sw && sw.checked) {
                    let fieldsMap = {
                        'chk_hospitalizado': ['fecha_hospitalizacion', 'lugar_hospitalizacion'],
                        'chk_referido': ['fecha_referencia', 'lugar_referencia'],
                        'chk_ingreso_uci': ['fecha_ingreso_uci', 'lugar_uci'],
                        'chk_alta': ['fecha_alta', 'lugar_alta'],
                        'chk_fallecido': ['fecha_defuncion', 'lugar_defuncion', 'causa_muerte']
                    };
                    fieldsMap[swId].forEach(id => {
                        let f = document.getElementById(id);
                        if (f && !validarCampoVisual(f)) camposFaltantes.push(f);
                    });
                }
            });

            if (!validarGrupoCheckboxes('.sintoma-checkbox', getSintomasCard())) {
                let el = getSintomasCard();
                if (el) camposFaltantes.push(el);
            }
            if (!validarGrupoCheckboxes('input[name^="muestra_"]', getMuestrasContainer())) {
                let el = getMuestrasContainer();
                if (el) camposFaltantes.push(el);
            }
            if (!validarGrupoCheckboxes('input[name^="prueba_"]', getPruebasContainer())) {
                let el = getPruebasContainer();
                if (el) camposFaltantes.push(el);
            }

            if (camposFaltantes.length > 0) {
                // Ordenar por posicion en el DOM
                camposFaltantes.sort((a, b) => {
                    if (a === b) return 0;
                    if (a.compareDocumentPosition(b) & Node.DOCUMENT_POSITION_FOLLOWING) {
                        return -1;
                    }
                    return 1;
                });
                
                let primerCampoFaltante = camposFaltantes[0];
                let nombreCampo = getLabelText(primerCampoFaltante);
                
                Swal.fire({
                    icon: 'warning',
                    title: 'Faltan campos obligatorios',
                    text: `Por favor, completa el campo obligatorio: "${nombreCampo}" (resaltado en rojo)`,
                    confirmButtonText: 'Entendido'
                }).then(() => {
                    if (primerCampoFaltante) {
                        let tabPane = primerCampoFaltante.closest('.tab-pane');
                        if (tabPane) {
                            let tabId = tabPane.id;
                            let triggerEl = document.querySelector(`button[data-bs-target="#${tabId}"]`);
                            if (triggerEl) {
                                let tab = new bootstrap.Tab(triggerEl);
                                tab.show();
                            }
                        }
                        setTimeout(() => {
                            primerCampoFaltante.scrollIntoView({ behavior: 'smooth', block: 'center' });
                            if (window.jQuery && jQuery(primerCampoFaltante).hasClass('select2-hidden-accessible')) {
                                jQuery(primerCampoFaltante).select2('open');
                            } else if (typeof primerCampoFaltante.focus === 'function') {
                                primerCampoFaltante.focus();
                            }
                        }, 300);
                    }
                });
                return;
            }

            var form = document.getElementById('formFichaLeptospirosis');
            var actionUrl = form.getAttribute('action');

            Swal.fire({
                title: '¿Registrar ficha?',
                text: '¿Estás seguro de que deseas registrar esta ficha de leptospirosis?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Sí, registrar',
                cancelButtonText: 'Cancelar',
                confirmButtonColor: '#28a745',
                cancelButtonColor: '#6c757d'
            }).then(function(result) {
                if (result.value || result.isConfirmed) {
                    var formData = new FormData(form);

                    // Deshabilitar botón para evitar doble clic
                    btnGuardar.disabled = true;
                    btnGuardar.textContent = 'Guardando...';

                    fetch(actionUrl, {
                        method: 'POST',
                        body: formData
                    })
                    .then(function(response) {
                        if (!response.ok) {
                            throw new Error('Error HTTP ' + response.status + ' al guardar la ficha. Revisa los logs del servidor.');
                        }
                        return response.json();
                    })
                    .then(function(data) {
                        if (data.status === 'success') {
                            Swal.fire({
                                title: '¡Ficha registrada!',
                                text: data.message || 'La ficha se registró correctamente.',
                                icon: 'success',
                                timer: 2500,
                                showConfirmButton: false
                            }).then(function() {
                                window.location.href = base_url + '/noti/casosNotificados';
                            });
                        } else {
                            Swal.fire('Error al registrar', data.message || 'No se pudo registrar la ficha.', 'error');
                            btnGuardar.disabled = false;
                            btnGuardar.textContent = 'Guardar ficha';
                        }
                    })
                    .catch(function(err) {
                        console.error('[registro.js] Error al guardar ficha:', err.message);
                        Swal.fire('Error de comunicación', err.message || 'No se pudo conectar con el servidor.', 'error');
                        btnGuardar.disabled = false;
                        btnGuardar.textContent = 'Guardar ficha';
                    });
                }
            });
        });
    }

    // ========== CLASIFICACIÓN DE CASO (TAB 10) ==========
    $(document).on('change', '.clas-check', function() {
        if (this.checked) {
            const row = $(this).attr('data-row');
            // Desmarcar otros de la misma fila
            $(`.clas-check[data-row="${row}"]`).not(this).prop('checked', false);
        }
        toggleOtroClasificacion();
    });

    const toggleOtroClasificacion = () => {
        const isAnyChecked = $('.clas-check[data-row="otro"]:checked').length > 0;
        const $especificar = $('#clas_otro_especificar');
        if ($especificar.length) {
            $especificar.prop('disabled', !isAnyChecked);
            if (!isAnyChecked) {
                $especificar.val('');
            }
        }
    };

    // Inicializar el estado de "Otro" al cargar la página
    toggleOtroClasificacion();

    // Si viene prellenado de individual, cargamos las localidades del distrito ya seleccionado
    if (dep && prov && dist && loc && dep.tagName === "INPUT" && prov.tagName === "INPUT" && dist.tagName === "INPUT" && loc.tagName === "SELECT") {
        cargarLocalidades(dep.value, prov.value, dist.value);
    }

});
