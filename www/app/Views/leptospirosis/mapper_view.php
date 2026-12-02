<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mapeador de Coordenadas PDF</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.16.105/pdf.min.js"></script>
    <style>
        body { background-color: #f8f9fa; height: 100vh; overflow: hidden; }
        .container-fluid { height: 100%; padding: 0; }
        .row { height: 100%; margin: 0; }
        .pdf-container { height: 100%; overflow-y: auto; overflow-x: auto; background: #525659; padding: 20px; text-align: center; position: relative; }
        .canvas-wrapper { position: relative; display: inline-block; box-shadow: 0 5px 15px rgba(0,0,0,0.5); }
        canvas { display: block; cursor: crosshair; }
        .sidebar { height: 100%; overflow-y: auto; background: #fff; border-left: 1px solid #ccc; padding: 15px; }
        .marker { position: absolute; width: 6px; height: 6px; background: red; border-radius: 50%; transform: translate(-50%, -50%); pointer-events: none; z-index: 10; }
        .marker-label { position: absolute; color: red; font-size: 10px; font-weight: bold; transform: translate(5px, -10px); pointer-events: none; z-index: 10; }
        .field-btn { width: 100%; text-align: left; margin-bottom: 5px; font-size: 12px; }
        .field-btn.active { background-color: #0d6efd; color: white; }
        .field-btn.mapped { border-left: 4px solid #198754; background-color: #e9ecef; }
        #codigo-salida { height: 200px; font-family: monospace; font-size: 11px; }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">
        <!-- PDF Viewer (Left) -->
        <div class="col-md-8 pdf-container">
            <div class="mb-3 d-flex justify-content-between text-white">
                <div>
                    <button class="btn btn-sm btn-secondary" id="btn-prev">Anterior</button>
                    <span>Página: <span id="page_num"></span> / <span id="page_count"></span></span>
                    <button class="btn btn-sm btn-secondary" id="btn-next">Siguiente</button>
                </div>
                <div>Zoom: <input type="range" id="zoom-slider" min="1" max="3" step="0.1" value="1.5"></div>
            </div>
            
            <div class="canvas-wrapper" id="canvas-wrapper">
                <canvas id="pdf-render"></canvas>
            </div>
        </div>

        <!-- Sidebar / Variables (Right) -->
        <div class="col-md-4 sidebar">
            <h4>Mapeador FPDI (mm)</h4>
            <p class="text-muted small">1. Haz clic en una variable.<br>2. Haz clic en el PDF para asignar su (X, Y).<br>3. Copia el código generado.</p>
            
            <div class="d-grid gap-2 mb-3">
                <button class="btn btn-success btn-sm" id="btn-generar">Generar Código PHP</button>
                <textarea id="codigo-salida" class="form-control" readonly placeholder="El array PHP aparecerá aquí..."></textarea>
            </div>

            <h5>Sección IV. DATOS CLÍNICOS</h5>
            <div class="variables-list" id="var-list">
                <!-- Se poblará dinámicamente -->
            </div>
        </div>
    </div>
</div>

<script>
    // Construir lista dinámica desde PHP
    // Construir lista dinámica estructurada desde PHP
    const secciones = [
        {
            titulo: "I. SUBSISTEMA DE VIGILANCIA",
            campos: [
                { id: 'subsistema_probable', label: 'a. Definición de caso probable (Check)' },
                { id: 'subsistema_febril', label: 'b. Vigilancia de febriles (Check)' }
            ]
        },
        {
            titulo: "II. DATOS GENERALES",
            campos: [
                { id: 'fecha_atencion', label: '1. Fecha de atención' },
                { id: 'fecha_notificacion', label: '2. Fecha de notificación' },
                { id: 'diresa', label: '3. GERESA/DIRESA/DIRIS' },
                { id: 'red', label: '4. Red/RIS' },
                { id: 'microred', label: '5. Micro Red' },
                { id: 'establecimiento', label: '6. EESS notificante' },
                { id: 'inst_minsa', label: '7. Institución: MINSA' },
                { id: 'inst_essalud', label: '7. Institución: EsSalud' },
                { id: 'inst_pnp', label: '7. Institución: Sanidad PNP' },
                { id: 'inst_ffaa', label: '7. Institución: Sanidad FFAA' },
                { id: 'inst_privado', label: '7. Institución: Privados' }
            ]
        },
        {
            titulo: "III. DATOS DEL PACIENTE",
            campos: [
                { id: 'apellido_paterno', label: '8. Apellido paterno' },
                { id: 'apellido_materno', label: '9. Apellido materno' },
                { id: 'nombres', label: '10. Nombres' },
                { id: 'fecha_nacimiento', label: '11. Fecha de nacimiento' },
                { id: 'edad', label: '12. Edad' },
                { id: 'sexo_m', label: '13. Sexo: M' },
                { id: 'sexo_f', label: '13. Sexo: F' },
                { id: 'telefono', label: '14. Teléfono/Celular' },
                { id: 'historia_clinica', label: '15. Historia clínica N°' },
                { id: 'pais_residencia', label: '16. Nacionalidad' },
                { id: 'doc_dni', label: '17. Documento: DNI' },
                { id: 'doc_ce', label: '17. Documento: CE' },
                { id: 'doc_pas', label: '17. Documento: PAS' },
                { id: 'nro_documento', label: '17. N° documento' },
                { id: 'gestante_si', label: '18. Gestante: Sí' },
                { id: 'gestante_no', label: '18. Gestante: No' },
                { id: 'ocupacion', label: '19. Ocupación' },
                { id: 'comorbilidad_si', label: '20. Tiene comorbilidad: Sí' },
                { id: 'comorbilidad_no', label: '20. Tiene comorbilidad: No' },
                { id: 'comorbilidad_esp', label: '20. Especificar comorbilidad' },
                { id: 'etnia', label: '21. Etnia o raza' },
                { id: 'apoderado', label: '22. Nombre del padre, madre o tutor' },
                { id: 'vinculo', label: '23. Vínculo' },
                { id: 'celular_apoderado', label: '24. Celular' },
                { id: 'departamento', label: '25. Departamento' },
                { id: 'provincia', label: '26. Provincia' },
                { id: 'distrito', label: '27. Distrito' },
                { id: 'localidad', label: '28. Localidad' },
                { id: 'direccion', label: '29. Dirección' },
                { id: 'zona_urbano', label: '30. Zona: Urbano' },
                { id: 'zona_rural', label: '30. Zona: Rural' },
                // ... Faltan los campos 31 al 42 pero dejaremos que el usuario los mapee si los necesita
            ]
        },
        {
            titulo: "IV. DATOS CLÍNICOS",
            campos: [
                { id: 'fecha_inicio_sintomas', label: '43. Fecha de inicio de síntomas' },
                { id: 'tiempo_enfermedad', label: '44. Tiempo de enfermedad' },
                { id: 'forma_brusco', label: '45. Forma de inicio: Brusco' },
                { id: 'forma_insidioso', label: '45. Forma de inicio: Insidioso' },
                { id: 'clasif_leve', label: 'Clasificación clínica: Leve' },
                { id: 'clasif_mod', label: 'Clasificación clínica: Grave' },
                // SÍNTOMAS DINÁMICOS
                <?php foreach ($maeSintomas as $s): ?>
                { id: 'sintoma_<?= $s['id_sintoma'] ?>', label: '46. SÍNTOMA: <?= $s['descripcion'] ?>' },
                <?php endforeach; ?>
            ]
        },
        {
            titulo: "V. ANTECEDENTES EPIDEMIOLÓGICOS",
            campos: [
                { id: 'tuvo_leptospirosis_si', label: '47. ¿Tuvo leptospirosis?: SÍ' },
                { id: 'tuvo_leptospirosis_no', label: '47. ¿Tuvo leptospirosis?: NO' },
                { id: 'anio_leptospirosis', label: '48. Año (Si tuvo leptospirosis)' },
                { id: 'realizo_viaje_si', label: '51. ¿Realizó viaje?: SÍ' },
                { id: 'realizo_viaje_no', label: '51. ¿Realizó viaje?: NO' },
                { id: 'agua_estancada_si', label: '52. Contacto con agua estancada: SÍ' },
                { id: 'agua_estancada_no', label: '52. Contacto con agua estancada: NO' },
                { id: 'visto_roedores_si', label: '55. ¿Ha visto roedores?: SÍ' },
                { id: 'visto_roedores_no', label: '55. ¿Ha visto roedores?: NO' },
                { id: 'cria_animales_si', label: '56. ¿Cría animales?: SÍ' },
                { id: 'cria_animales_no', label: '56. ¿Cría animales?: NO' },
            ]
        },
        {
            titulo: "VI. LABORATORIO",
            campos: [
                // MUESTRAS
                <?php foreach ($maeMuestras as $m): ?>
                { id: 'muestra_<?= $m['id_muestra'] ?>', label: '63. MUESTRA: <?= $m['descripcion'] ?>' },
                <?php endforeach; ?>
                // PRUEBAS
                <?php foreach ($maePruebas as $p): ?>
                { id: 'prueba_<?= $p['id_prueba'] ?>', label: '64. PRUEBA: <?= $p['descripcion'] ?>' },
                <?php endforeach; ?>
            ]
        },
        {
            titulo: "VII. TRATAMIENTO",
            campos: [
                { id: 'tratamiento_si', label: '65. Recibió tratamiento: SÍ' },
                { id: 'tratamiento_no', label: '65. Recibió tratamiento: NO' },
                // Espacios para 3 tratamientos
                { id: 'trat_1_desc', label: '66. Tratamiento 1: Medicamento' },
                { id: 'trat_1_dias', label: '66. Tratamiento 1: N° Días' },
                { id: 'trat_1_fecha', label: '66. Tratamiento 1: Fecha inicio' },
                { id: 'trat_2_desc', label: '66. Tratamiento 2: Medicamento' },
                { id: 'trat_2_dias', label: '66. Tratamiento 2: N° Días' },
                { id: 'trat_2_fecha', label: '66. Tratamiento 2: Fecha inicio' },
                { id: 'trat_3_desc', label: '66. Tratamiento 3: Medicamento' },
                { id: 'trat_3_dias', label: '66. Tratamiento 3: N° Días' },
                { id: 'trat_3_fecha', label: '66. Tratamiento 3: Fecha inicio' },
                
                { id: 'dialisis_si', label: '67. Requirió diálisis: SÍ' },
                { id: 'dialisis_no', label: '67. Requirió diálisis: NO' },
            ]
        },
        {
            titulo: "VIII. RESULTADOS DE LABORATORIO",
            campos: [
                { id: 'fecha_muestra_1', label: 'Fecha 1ra muestra (MAT)' },
                { id: 'res_m1_serovar1', label: '1ra muestra - 1er Serovar' },
                { id: 'res_m1_titulo1', label: '1ra muestra - Título 1' },
                { id: 'res_m1_serovar2', label: '1ra muestra - 2do Serovar' },
                { id: 'res_m1_titulo2', label: '1ra muestra - Título 2' },

                { id: 'fecha_muestra_2', label: 'Fecha 2da muestra (MAT)' },
                { id: 'res_m2_serovar1', label: '2da muestra - 1er Serovar' },
                { id: 'res_m2_titulo1', label: '2da muestra - Título 1' },
                { id: 'res_m2_serovar2', label: '2da muestra - 2do Serovar' },
                { id: 'res_m2_titulo2', label: '2da muestra - Título 2' },
            ]
        },
        {
            titulo: "IX. CONDICIÓN DEL CASO Y EGRESO",
            campos: [
                { id: 'hospitalizado_chk', label: '70. Hospitalizado (Check)' },
                { id: 'hospitalizado_fecha', label: '70. Hospitalizado (Fecha)' },
                { id: 'hospitalizado_lugar', label: '70. Hospitalizado (Lugar)' },
                
                { id: 'referido_chk', label: '71. Referido (Check)' },
                { id: 'referido_fecha', label: '71. Referido (Fecha)' },
                { id: 'referido_lugar', label: '71. Referido (Lugar)' },

                { id: 'uci_chk', label: '72. Ingreso a UCI (Check)' },
                { id: 'uci_fecha', label: '72. Ingreso a UCI (Fecha)' },

                { id: 'alta_chk', label: '73. Alta (Check)' },
                { id: 'alta_fecha', label: '73. Alta (Fecha)' },

                { id: 'fallecido_chk', label: '74. Fallecido (Check)' },
                { id: 'fallecido_fecha', label: '74. Fallecido (Fecha)' },
                { id: 'fallecido_causa', label: '74. Fallecido (Causa de muerte)' },
            ]
        },
        {
            titulo: "XI. OBSERVACIONES",
            campos: [
                { id: 'observaciones', label: 'XI. Observaciones (Caja grande texto)' }
            ]
        }
    ];

    const mappedData = { pagina_1: {}, pagina_2: {} };
    let currentField = null;

    // Poblar lista de botones estructurada
    const varList = document.getElementById('var-list');
    varList.innerHTML = ''; // Limpiar
    
    secciones.forEach(sec => {
        let secDiv = document.createElement('div');
        secDiv.className = 'mb-4';
        
        let secTitle = document.createElement('h6');
        secTitle.className = 'fw-bold border-bottom pb-1 mb-2 text-primary';
        secTitle.innerText = sec.titulo;
        secDiv.appendChild(secTitle);

        sec.campos.forEach(v => {
            let btn = document.createElement('button');
            btn.className = 'btn btn-light border field-btn text-start';
            btn.innerText = v.label;
            btn.id = 'btn_' + v.id;
            btn.onclick = () => selectField(v.id, btn);
            secDiv.appendChild(btn);
        });

        varList.appendChild(secDiv);
    });

    function selectField(id, btnElement) {
        document.querySelectorAll('.field-btn').forEach(b => b.classList.remove('active'));
        btnElement.classList.add('active');
        currentField = id;
    }

    // ==========================================
    // PDF.JS LOGIC
    // ==========================================
    const url = '<?= base_url("public/assets/template_pdf/mapper_template.pdf") ?>';
    
    let pdfDoc = null, pageNum = 1, pageRendering = false, pageNumPending = null, scale = 1.5;
    const canvas = document.getElementById('pdf-render');
    const ctx = canvas.getContext('2d');
    const wrapper = document.getElementById('canvas-wrapper');

    pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.16.105/pdf.worker.min.js';

    function renderPage(num) {
        pageRendering = true;
        pdfDoc.getPage(num).then(function(page) {
            const viewport = page.getViewport({scale: scale});
            canvas.height = viewport.height;
            canvas.width = viewport.width;

            const renderContext = { canvasContext: ctx, viewport: viewport };
            const renderTask = page.render(renderContext);

            renderTask.promise.then(function() {
                pageRendering = false;
                if (pageNumPending !== null) {
                    renderPage(pageNumPending);
                    pageNumPending = null;
                }
                drawMarkers(); // Redibujar marcadores de esta página
            });
        });
        document.getElementById('page_num').textContent = num;
    }

    function queueRenderPage(num) {
        if (pageRendering) { pageNumPending = num; } else { renderPage(num); }
    }

    document.getElementById('btn-prev').addEventListener('click', function() {
        if (pageNum <= 1) return;
        pageNum--;
        queueRenderPage(pageNum);
    });

    document.getElementById('btn-next').addEventListener('click', function() {
        if (pageNum >= pdfDoc.numPages) return;
        pageNum++;
        queueRenderPage(pageNum);
    });

    document.getElementById('zoom-slider').addEventListener('input', function(e) {
        scale = parseFloat(e.target.value);
        queueRenderPage(pageNum);
    });

    pdfjsLib.getDocument(url).promise.then(function(pdfDoc_) {
        pdfDoc = pdfDoc_;
        document.getElementById('page_count').textContent = pdfDoc.numPages;
        renderPage(pageNum);
    });

    // ==========================================
    // MAPPING LOGIC
    // ==========================================
    canvas.addEventListener('click', function(e) {
        if (!currentField) {
            alert('Primero selecciona una variable de la lista derecha.');
            return;
        }

        const rect = canvas.getBoundingClientRect();
        // Coordenadas en píxeles relativos al canvas original
        const xPix = (e.clientX - rect.left);
        const yPix = (e.clientY - rect.top);

        // Convertir de píxeles a Milímetros (A4 = 210 x 297 mm)
        // La escala del PDF mapea ancho/alto al A4 proporcionalmente
        const mmX = (xPix / rect.width) * 210;
        const mmY = (yPix / rect.height) * 297;

        // Guardar coordenadas redondeadas a 1 decimal
        const pageKey = 'pagina_' + pageNum;
        mappedData[pageKey][currentField] = {
            x: parseFloat(mmX.toFixed(1)),
            y: parseFloat(mmY.toFixed(1))
        };

        // Marcar botón como completado y pasar al siguiente
        const activeBtn = document.querySelector('.field-btn.active');
        if (activeBtn) {
            activeBtn.classList.remove('active');
            activeBtn.classList.add('mapped');
            let nextBtn = activeBtn.nextElementSibling;
            if (nextBtn) selectField(nextBtn.id.replace('btn_', ''), nextBtn);
        }

        drawMarkers();
    });

    function drawMarkers() {
        // Limpiar marcadores viejos
        document.querySelectorAll('.marker, .marker-label').forEach(el => el.remove());

        const pageKey = 'pagina_' + pageNum;
        const pageData = mappedData[pageKey];
        if (!pageData) return;

        // Re-calcular píxeles basados en mm y dimensiones actuales del canvas
        const rect = canvas.getBoundingClientRect();

        for (const [key, coords] of Object.entries(pageData)) {
            const xPix = (coords.x / 210) * rect.width;
            const yPix = (coords.y / 297) * rect.height;

            let m = document.createElement('div');
            m.className = 'marker';
            m.style.left = xPix + 'px';
            m.style.top = yPix + 'px';
            wrapper.appendChild(m);

            let l = document.createElement('div');
            l.className = 'marker-label';
            l.style.left = xPix + 'px';
            l.style.top = yPix + 'px';
            l.innerText = key;
            wrapper.appendChild(l);
        }
    }

    document.getElementById('btn-generar').addEventListener('click', function() {
        let out = 'return [\n';
        for (const [page, data] of Object.entries(mappedData)) {
            out += `    '${page}' => [\n`;
            for (const [key, coords] of Object.entries(data)) {
                out += `        '${key}' => ['x' => ${coords.x}, 'y' => ${coords.y}],\n`;
            }
            out += `    ],\n`;
        }
        out += '];';
        document.getElementById('codigo-salida').value = out;
    });

</script>
</body>
</html>
