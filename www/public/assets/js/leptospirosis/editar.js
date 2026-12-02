jQuery(document).ready(function($) {
    console.log("editar.js: Iniciado");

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

    // ========== SÍNTOMAS ==========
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

    // ========== OTROS CAMPOS DINÁMICOS ==========
    $('#chkIngresoPais').on('change', function() {
        $('#bloqueIngresoPais').toggleClass('d-none', !this.checked);
    }).trigger('change');

    $('#edad').on('input', function() {
        var edad = parseInt($(this).val()) || 0;
        $('#bloqueApoderado').toggleClass('d-none', edad > 16);
    }).trigger('input');

    $('#tiene_comorbilidad').on('change', function() {
        var esSi = $(this).val() === '1';
        $('#bloqueComorbilidadEspecificar').toggleClass('d-none', !esSi);
        if (!esSi) {
            $('#comorbilidad_especificar').val('');
        }
    }).trigger('change');

    // ========== TRATAMIENTO Y DIÁLISIS ==========
    $('#recibio_tratamiento').on('change', function() {
        var esSi = $(this).val() === '1';
        $('#bloque_tratamiento_detalle').toggleClass('d-none', !esSi);
        if (!esSi) {
            $('#bloque_tratamiento_detalle').find('input').val('');
        }
    }).trigger('change');

    $('#requirio_dialisis').on('change', function() {
        var esSi = $(this).val() === '1';
        $('#bloque_dialisis_detalle').toggleClass('d-none', !esSi);
        if (!esSi) {
            $('#bloque_dialisis_detalle').find('input').val('');
        }
    }).trigger('change');

    // ========== CONDICIÓN DEL CASO Y EGRESO ==========
    const initEstablecimientosSelect2 = () => {
        if (!$.fn.select2) return;
        $('.select-establecimiento-ajax').each(function() {
            var $el = $(this);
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
                    if ($(field).hasClass('select2-hidden-accessible')) {
                        $(field).prop('disabled', shouldDisable).trigger('change.select2');
                        if (!sw.checked) {
                            $(field).val(null).trigger('change');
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
                if ($(field).hasClass('select2-hidden-accessible')) {
                    $(field).on('change', () => { if (sw.checked && typeof validarCampoVisual === 'function') validarCampoVisual(field); });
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
    setupSwitchFields('chk_fallecido', ['fecha_defuncion', 'lugar_defuncion', 'causa_muerte']);

    const todayStr = new Date().toISOString().split('T')[0];
    document.querySelectorAll('input[type="date"]').forEach(input => input.setAttribute('max', todayStr));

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

    // ========== UBIGEO RESIDENCIA ==========
    $('#departamento_residencia').on('change', function() {
        var dep = $(this).val();
        $('#provincia_residencia').prop('disabled', true).html('<option value="">-- Seleccionar --</option>');
        $('#distrito_residencia').prop('disabled', true).html('<option value="">-- Seleccionar --</option>');
        if (dep) {
            $.getJSON(base_url + '/leptospirosis/ubigeo/provincias/' + dep, function(data) {
                var html = '<option value="">-- Seleccionar --</option>';
                $.each(data, function(i, prov) { html += '<option value="' + prov.ubigeo + '">' + prov.nombre + '</option>'; });
                $('#provincia_residencia').html(html).prop('disabled', false);
            }).fail(function(xhr) {
                console.error('[editar.js] Error al cargar provincias de residencia (dep=' + dep + '):', xhr.status, xhr.statusText);
                Swal.fire('Error de catálogo', 'No se pudieron cargar las provincias de residencia (HTTP ' + xhr.status + ').', 'error');
            });
        }
    });

    $('#provincia_residencia').on('change', function() {
        var dep = $('#departamento_residencia').val();
        var prov = $(this).val();
        $('#distrito_residencia').prop('disabled', true).html('<option value="">-- Seleccionar --</option>');
        $('#localidad_residencia').prop('disabled', true).html('<option value="">-- Seleccionar --</option>');
        if (dep && prov) {
            $.getJSON(base_url + '/leptospirosis/ubigeo/distritos/' + dep + '/' + prov, function(data) {
                var html = '<option value="">-- Seleccionar --</option>';
                $.each(data, function(i, dist) { html += '<option value="' + dist.ubigeo + '">' + dist.nombre + '</option>'; });
                $('#distrito_residencia').html(html).prop('disabled', false);
            }).fail(function(xhr) {
                console.error('[editar.js] Error al cargar distritos de residencia (dep=' + dep + ', prov=' + prov + '):', xhr.status, xhr.statusText);
                Swal.fire('Error de catálogo', 'No se pudieron cargar los distritos de residencia (HTTP ' + xhr.status + ').', 'error');
            });
        }
    });

    $('#distrito_residencia').on('change', function() {
        var dep = $('#departamento_residencia').val();
        var prov = $('#provincia_residencia').val();
        var dist = $(this).val();
        $('#localidad_residencia').prop('disabled', true).html('<option value="">-- Seleccionar --</option>');
        if (dep && prov && dist) {
            $.getJSON(base_url + '/leptospirosis/ubigeo/localidades/' + dep + '/' + prov + '/' + dist, function(data) {
                var html = '<option value="">-- Seleccionar --</option>';
                $.each(data, function(i, loc) { html += '<option value="' + loc.codloc + '">' + loc.nombre + '</option>'; });
                $('#localidad_residencia').html(html).prop('disabled', false);
            }).fail(function(xhr) {
                console.error('[editar.js] Error al cargar localidades (dep=' + dep + ', prov=' + prov + ', dist=' + dist + '):', xhr.status, xhr.statusText);
                Swal.fire('Error de catálogo', 'No se pudieron cargar las localidades (HTTP ' + xhr.status + ').', 'error');
            });
        }
    });

    $(document).on('change', '.select-departamento', function() {
        var index = $(this).data('index');
        var dep = $(this).val();
        var $prov = $('.select-provincia[data-index="' + index + '"]');
        var $dist = $('.select-distrito[data-index="' + index + '"]');
        var $loc = $('.select-localidad[data-index="' + index + '"]');
        $prov.prop('disabled', true).html('<option value="">-- Seleccionar --</option>');
        $dist.prop('disabled', true).html('<option value="">-- Seleccionar --</option>');
        $loc.prop('disabled', true).html('<option value="">-- Seleccionar --</option>');
        if (dep) {
            $.getJSON(base_url + '/leptospirosis/ubigeo/provincias/' + dep, function(data) {
                var html = '<option value="">-- Seleccionar --</option>';
                $.each(data, function(i, p) { html += '<option value="' + p.ubigeo + '">' + p.nombre + '</option>'; });
                $prov.html(html).prop('disabled', false);
            }).fail(function(xhr) {
                console.error('[editar.js] Error al cargar provincias (bloque exposure, dep=' + dep + '):', xhr.status, xhr.statusText);
                Swal.fire('Error de catálogo', 'No se pudieron cargar las provincias (HTTP ' + xhr.status + ').', 'error');
            });
        }
    });

    $(document).on('change', '.select-provincia', function() {
        var index = $(this).data('index');
        var dep = $('.select-departamento[data-index="' + index + '"]').val();
        var prov = $(this).val();
        var $dist = $('.select-distrito[data-index="' + index + '"]');
        var $loc = $('.select-localidad[data-index="' + index + '"]');
        $dist.prop('disabled', true).html('<option value="">-- Seleccionar --</option>');
        $loc.prop('disabled', true).html('<option value="">-- Seleccionar --</option>');
        if (dep && prov) {
            $.getJSON(base_url + '/leptospirosis/ubigeo/distritos/' + dep + '/' + prov, function(data) {
                var html = '<option value="">-- Seleccionar --</option>';
                $.each(data, function(i, d) { html += '<option value="' + d.ubigeo + '">' + d.nombre + '</option>'; });
                $dist.html(html).prop('disabled', false);
            }).fail(function(xhr) {
                console.error('[editar.js] Error al cargar distritos (bloque exposure, dep=' + dep + ', prov=' + prov + '):', xhr.status, xhr.statusText);
                Swal.fire('Error de catálogo', 'No se pudieron cargar los distritos (HTTP ' + xhr.status + ').', 'error');
            });
        }
    });

    $(document).on('change', '.select-distrito', function() {
        var index = $(this).data('index');
        var dep = $('.select-departamento[data-index="' + index + '"]').val();
        var prov = $('.select-provincia[data-index="' + index + '"]').val();
        var dist = $(this).val();
        var $loc = $('.select-localidad[data-index="' + index + '"]');
        $loc.prop('disabled', true).html('<option value="">-- Seleccionar --</option>');
        if (dep && prov && dist) {
            $.getJSON(base_url + '/leptospirosis/ubigeo/localidades/' + dep + '/' + prov + '/' + dist, function(data) {
                var html = '<option value="">-- Seleccionar --</option>';
                if (data && data.length > 0) {
                    $.each(data, function(i, l) { html += '<option value="' + l.codloc + '">' + l.nombre + '</option>'; });
                } else {
                    html += '<option value="0001">CENTRO POBLADO / CAPITAL DISTRITAL</option>';
                }
                $loc.html(html).prop('disabled', false);
            }).fail(function() {
                $loc.html('<option value="">-- Seleccionar --</option><option value="0001">CENTRO POBLADO / CAPITAL DISTRITAL</option>').prop('disabled', false);
            });
        }
    });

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

    // ========== BOTÓN GUARDAR — AJAX ==========
    $('#btnGuardarCambios').on('click', function(e) {
        console.log("editar.js: Clic en guardar detectado");
        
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
            e.preventDefault();
            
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
                    }, 300);
                }
            });
            return;
        }

        var $form = $('#formEditarLeptospirosis');
        var actionUrl = $form.attr('action');

        console.log("editar.js: URL de acción = " + actionUrl);

        Swal.fire({
            title: '¿Guardar cambios?',
            text: '¿Estás seguro de que deseas guardar los cambios realizados en esta ficha?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Sí, guardar',
            cancelButtonText: 'Cancelar',
            confirmButtonColor: '#28a745',
            cancelButtonColor: '#6c757d'
        }).then(function(result) {
            console.log("editar.js: Swal result =", result);

            if (result.value || result.isConfirmed) {
                console.log("editar.js: Confirmado — enviando AJAX a " + actionUrl);

                var formData = $form.serialize();
                console.log("editar.js: Datos del formulario (primeros 200 chars): " + formData.substring(0, 200));

                $.ajax({
                    url: actionUrl,
                    type: 'POST',
                    data: formData,
                    dataType: 'json',
                    success: function(response) {
                        console.log("editar.js: Respuesta del servidor = ", response);
                        if (response.status === 'success') {
                            Swal.fire({
                                title: '¡Guardado!',
                                text: response.message,
                                icon: 'success',
                                timer: 2500,
                                showConfirmButton: false
                            }).then(function() {
                                window.location.href = base_url + '/leptospirosis/resumen';
                            });
                        } else {
                            Swal.fire('Error', response.message || 'No se pudo guardar', 'error');
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('[editar.js] Error al guardar cambios — HTTP', xhr.status, '|', status, '|', error);
                        console.error('[editar.js] Respuesta raw:', xhr.responseText.substring(0, 500));
                        var msg = xhr.status === 500
                            ? 'Error interno del servidor (500) al guardar la ficha. Revisa los logs del servidor.'
                            : 'Error HTTP ' + xhr.status + ' al guardar la ficha.';
                        Swal.fire('Error al guardar', msg, 'error');
                    }
                });
            }
        });
    });

    // ========== DETALLES DE ANTECEDENTES Y RIESGOS (TABS IV, V Y VI) ==========
    const esPaisPeru = (val) => {
        const v = String(val || '').trim().toUpperCase();
        return v === '' || v === 'PER' || v === '171' || v === 'PERU' || v === 'PERÚ';
    };

    $('#realizo_viaje').on('change', function() {
        var esSi = $(this).val() === '1';
        $('#bloque_viaje_detalle').toggleClass('d-none', !esSi);
        if (!esSi) {
            $('#bloque_viaje_detalle').find('input[type="text"], input[type="date"], select').val('');
            $('#bloque_viaje_detalle').find('select').prop('disabled', true);
        } else {
            var $pais = $('.select-pais-viaje');
            $pais.prop('disabled', false);
            if (!$pais.val()) {
                if ($pais.find('option[value="PER"]').length) {
                    $pais.val('PER');
                } else if ($pais.find('option[value="171"]').length) {
                    $pais.val('171');
                }
            }
            $pais.trigger('change');
        }
    }).trigger('change');

    $('#contacto_agua_estancada').on('change', function() {
        var esSi = $(this).val() === '1';
        $('#bloque_agua_estancada_detalle').toggleClass('d-none', !esSi);
        if (!esSi) {
            $('#bloque_agua_estancada_detalle').find('input[type="checkbox"]').prop('checked', false).trigger('change');
        }
    }).trigger('change');

    $('#actividades_recreativas').on('change', function() {
        var esSi = $(this).val() === '1';
        $('#bloque_actividades_detalle').toggleClass('d-none', !esSi);
        if (!esSi) {
            $('#bloque_actividades_detalle').find('input[type="checkbox"]').prop('checked', false).trigger('change');
        }
    }).trigger('change');

    $('#cria_animales').on('change', function() {
        var esSi = $(this).val() === '1';
        $('#bloque_animales_detalle').toggleClass('d-none', !esSi);
        if (!esSi) {
            $('#bloque_animales_detalle').find('input[type="checkbox"]').prop('checked', false).trigger('change');
        }
    }).trigger('change');

    $('#visto_roedores').on('change', function() {
        var esSi = $(this).val() === '1';
        $('#bloque_roedores_observacion').toggle(esSi);
        if (!esSi) {
            $('#visto_roedores_observacion').val('');
        }
    }).trigger('change');

    const setupToggleEspecificar = (checkboxId, wrapperId, inputId) => {
        const $cb = $('#' + checkboxId);
        const $wrapper = $('#' + wrapperId);
        const $input = $('#' + inputId);
        if ($cb.length && $wrapper.length && $input.length) {
            const toggle = (isInitial = false) => {
                if ($cb.is(':checked')) {
                    $wrapper.show();
                    if (!isInitial) $input.focus();
                } else {
                    $wrapper.hide();
                    if (!isInitial) $input.val('');
                }
            };
            $cb.on('change', () => toggle(false));
            toggle(true);
        }
    };

    setupToggleEspecificar('agua_otro', 'wrapper_agua_otro_especificar', 'agua_otro_especificar');
    setupToggleEspecificar('actividad_otros', 'wrapper_actividad_otros_especificar', 'actividad_otros_especificar');
    setupToggleEspecificar('animal_otro', 'wrapper_animal_otro_especificar', 'animal_otro_especificar');

    // País de viaje (antecedente)
    $(document).on('change', '.select-pais-viaje', function() {
        var isPeru = esPaisPeru($(this).val());
        var index = this.id.split('_').pop();
        var $dep = $('.select-departamento[data-index="' + index + '"]');
        var $prov = $('.select-provincia[data-index="' + index + '"]');
        var $dist = $('.select-distrito[data-index="' + index + '"]');
        var $loc = $('.select-localidad[data-index="' + index + '"]');
        
        if (!isPeru) {
            $dep.val('').prop('disabled', true);
            $prov.html('<option value="">-- Seleccionar --</option>').prop('disabled', true);
            $dist.html('<option value="">-- Seleccionar --</option>').prop('disabled', true);
            $loc.html('<option value="">-- Seleccionar --</option>').prop('disabled', true);
        } else {
            $dep.prop('disabled', false);
            if ($dep.val() && $prov.find('option').length > 1) $prov.prop('disabled', false);
            if ($prov.val() && $dist.find('option').length > 1) $dist.prop('disabled', false);
            if ($dist.val() && $loc.find('option').length > 1) $loc.prop('disabled', false);
        }
    });

    const initPaisViaje = () => {
        $('.select-pais-viaje').each(function() {
            var isPeru = esPaisPeru($(this).val());
            var index = this.id.split('_').pop();
            var $dep = $('.select-departamento[data-index="' + index + '"]');
            var $prov = $('.select-provincia[data-index="' + index + '"]');
            var $dist = $('.select-distrito[data-index="' + index + '"]');
            var $loc = $('.select-localidad[data-index="' + index + '"]');
            if (!isPeru) {
                $dep.prop('disabled', true);
                $prov.prop('disabled', true);
                $dist.prop('disabled', true);
                $loc.prop('disabled', true);
            } else {
                $dep.prop('disabled', false);
            }
        });
    };
    initPaisViaje();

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

    // ========== CÁLCULO: TIEMPO DE ENFERMEDAD (DÍAS) ==========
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

});
