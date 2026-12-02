<?php

namespace App\Controllers\leptospirosis;

use App\Controllers\BaseController;
use App\Models\leptospirosis\FichaLeptoModel;
use App\Models\leptospirosis\MaeLeptoSintomaModel;
use App\Models\leptospirosis\FichaLeptoAntecedenteModel;
class FichaController extends BaseController
{
    public function __construct()
    {
        helper('audit');
    }

    // =========================
    // FORMULARIO
    // =========================
    public function index()
    {
        $dbMaestros = \Config\Database::connect('maestros');

        // ===== Pre-llenado (Noti) =====
        $clave = $this->request->getGet('clave');
        
        if (!$clave) {
            return redirect()->to(base_url('noti/casosNotificados'))
                ->with('errors', ['Debe seleccionar un caso notificado para ingresar una ficha.']);
        }

        $notiModel = new \App\Models\Noti_model();
        $prefill = $notiModel->getCasoById($clave);

        if (!$prefill) {
            return redirect()->to(base_url('noti/casosNotificados'))
                ->with('errors', ['El caso notificado no existe.']);
        }

        // ===== Sesión y Regresión Jerárquica =====
        $codDiresa    = session('diresa');
        $codRed       = session('red');
        $codMicro     = session('microred');
        $codEess      = session('establec') ?: ($prefill['e_salud'] ?? null);
        $nivelUsuario = session('nivel');

        // Regresión jerárquica a partir del establecimiento (fuente de verdad)
        if ($codEess) {
            $eessRow = $dbMaestros->query("
                SELECT subregion, red, microred
                FROM renace
                WHERE cod_est = ?
            ", [$codEess])->getRow();
            if ($eessRow) {
                $codDiresa = $eessRow->subregion;
                $codRed    = $eessRow->red;
                $codMicro  = $eessRow->microred;
            }
        }

        $data['codDiresa'] = $codDiresa;
        $data['codRed']    = $codRed;
        $data['codMicro']  = $codMicro;
        $data['codEess']   = $codEess;
        $data['nivelUsuario'] = $nivelUsuario;

        // ===== DIRESA =====
        $data['diresas'] = ($nivelUsuario >= 5 && !empty($codDiresa))
            ? $dbMaestros->query("SELECT codigo, nombre FROM diresas WHERE codigo = ? AND estado = 1 ORDER BY nombre", [$codDiresa])->getResult()
            : $dbMaestros->query("SELECT codigo, nombre FROM diresas WHERE estado = 1 ORDER BY nombre")->getResult();
        $data['nombreDiresa'] = $this->getNombre($data['diresas'], $data['codDiresa']);

        // ===== RED =====
        $data['redes'] = [];
        if ($data['codDiresa']) {
            $data['redes'] = ($nivelUsuario >= 6 && !empty(session('red')))
                ? $dbMaestros->query("SELECT codigo, nombre FROM redes WHERE subregion = ? AND codigo = ? AND estado = 1 ORDER BY nombre", [$data['codDiresa'], session('red')])->getResult()
                : $dbMaestros->query("SELECT codigo, nombre FROM redes WHERE subregion = ? AND estado = 1 ORDER BY nombre", [$data['codDiresa']])->getResult();
        }
        $data['nombreRed'] = $this->getNombre($data['redes'], $data['codRed']);

        // ===== MICRORED =====
        $data['micros'] = [];
        if ($data['codDiresa'] && $data['codRed']) {
            $data['micros'] = ($nivelUsuario >= 7 && !empty(session('microred')))
                ? $dbMaestros->query("SELECT codigo, nombre FROM microred WHERE subregion = ? AND red = ? AND codigo = ? AND estado = 1 ORDER BY nombre", [$data['codDiresa'], $data['codRed'], session('microred')])->getResult()
                : $dbMaestros->query("SELECT codigo, nombre FROM microred WHERE subregion = ? AND red = ? AND estado = 1 ORDER BY nombre", [$data['codDiresa'], $data['codRed']])->getResult();
        }
        $data['nombreMicro'] = $this->getNombre($data['micros'], $data['codMicro']);

        // ===== EESS =====
        $data['eess'] = [];
        if ($data['codDiresa'] && $data['codRed'] && $data['codMicro']) {
            $data['eess'] = ($nivelUsuario >= 8 && !empty(session('establec')))
                ? $dbMaestros->query("
                    SELECT r.cod_est, r.raz_soc, i.insti_nombre
                    FROM renace r
                    LEFT JOIN institucion i ON i.codigo = r.insti_rn
                    WHERE r.subregion = ? AND r.red = ? AND r.microred = ? AND r.cod_est = ? AND r.estado = 1
                    ORDER BY r.raz_soc
                ", [$data['codDiresa'], $data['codRed'], $data['codMicro'], session('establec')])->getResult()
                : $dbMaestros->query("
                    SELECT r.cod_est, r.raz_soc, i.insti_nombre
                    FROM renace r
                    LEFT JOIN institucion i ON i.codigo = r.insti_rn
                    WHERE r.subregion = ? AND r.red = ? AND r.microred = ? AND r.estado = 1
                    ORDER BY r.raz_soc
                ", [$data['codDiresa'], $data['codRed'], $data['codMicro']])->getResult();
        }
        $data['nombreEess'] = $this->getNombre($data['eess'], $data['codEess'], 'cod_est', 'raz_soc');

        $data['institucionEess'] = '';
        if ($data['codEess']) {
            $eessRow = $dbMaestros->query("
                SELECT r.raz_soc, i.insti_nombre
                FROM renace r
                LEFT JOIN institucion i ON i.codigo = r.insti_rn
                WHERE r.cod_est = ?
            ", [$data['codEess']])->getRow();
            if ($eessRow) {
                $data['institucionEess'] = $eessRow->insti_nombre;
            }
        }

        // ===== Catálogos =====
        $data['tiposDocumento'] = $dbMaestros
            ->query("SELECT valor, nombre FROM parametros WHERE idPadre = 4 AND estado = 1")->getResult();

        $data['sexos'] = $dbMaestros
            ->query("SELECT valor, nombre FROM parametros WHERE idPadre = 1 AND estado = 1")->getResult();

        $data['agrupamientos'] = $dbMaestros
            ->query("SELECT valor, nombre FROM parametros WHERE idPadre = 30 AND estado = 1 ORDER BY nombre")->getResult();
        // ===== Catálogos de ubicación =====
        $data['paises'] = $dbMaestros->query("SELECT codigo, nombre FROM paises ORDER BY nombre")->getResult();
        $data['departamentos'] = $dbMaestros->query("SELECT ubigeo, nombre FROM departamento ORDER BY nombre")->getResult();

        // ===== ETNIA =====
        $data['etnias'] = $dbMaestros->query("SELECT registroId AS valor, nombre FROM etnias ORDER BY nombre")->getResult();


        // ===== Síntomas =====
        $sintomaModel = new MaeLeptoSintomaModel();
        $data['sintomas'] = $sintomaModel->listarActivos();

        $data['prefill'] = $prefill;

            if ($data['prefill']) {
                $dbMaestros = \Config\Database::connect('maestros');

                // Si tiene ubigeo_dir (proveniente de la tabla individual),
                // buscamos su mapeo de departamento, provincia y distrito
                if (!empty($data['prefill']['ubigeo_dir'])) {
                    $locRow = $dbMaestros->table('distrito dist')
                        ->select('
                            dist.departamento as coddep, d.nombre as nomdep,
                            dist.provinci as codprov, p.nombre as nomprov,
                            dist.ubigeo as coddist, dist.nombre as nomdist
                        ')
                        ->join('departamento d', 'd.ubigeo = dist.departamento', 'inner')
                        ->join('provincia p', 'p.ubigeo = dist.provinci', 'inner')
                        ->where('dist.ubigeo', $data['prefill']['ubigeo_dir'])
                        ->get()
                        ->getRowArray();

                    if ($locRow) {
                        $data['prefill'] = array_merge($data['prefill'], $locRow);
                    }
                }

                // Calcular tiempo_enfermedad
                $fechaNot = !empty($data['prefill']['fecha_not']) ? substr($data['prefill']['fecha_not'], 0, 10) : null;
                $fechaIni = !empty($data['prefill']['fecha_ini']) ? substr($data['prefill']['fecha_ini'], 0, 10) : null;
                if ($fechaNot && $fechaIni) {
                    $diff = (strtotime($fechaNot) - strtotime($fechaIni)) / 86400;
                    $data['prefill']['tiempo_enfermedad'] = ($diff > 0) ? (int)round($diff) : 0;
                }

                // Mapeo descriptivo para Tipo Vía (idPadre = 11)
                $tipoVia = $data['prefill']['tipo_via'] ?? '';
                if (!empty($tipoVia)) {
                    $tvRow = $dbMaestros->table('parametros')
                        ->select('nombre')
                        ->where('idPadre', 11)
                        ->where('valor', $tipoVia)
                        ->get()
                        ->getRowArray();
                    $data['prefill']['nom_tipo_via'] = $tvRow['nombre'] ?? '';
                }

                // Mapeo descriptivo para Nacionalidad
                $nac = $data['prefill']['nacionalidad'] ?? '';
                if (!empty($nac)) {
                    $paisRow = $dbMaestros->table('paises')
                        ->select('nombre')
                        ->where('codigo', $nac)
                        ->get()
                        ->getRowArray();
                    $data['prefill']['nom_nacionalidad'] = $paisRow['nombre'] ?? '';
                }

                // Mapeo descriptivo para Agrupamiento Humano (39)
                $agrupRural = $data['prefill']['agrup_rural'] ?? '';
                if (!empty($agrupRural)) {
                    $agRow = $dbMaestros->table('parametros')
                        ->select('nombre')
                        ->where('idPadre', 30)
                        ->where('valor', $agrupRural)
                        ->get()
                        ->getRowArray();
                    $data['prefill']['nom_agrupamiento'] = $agRow['nombre'] ?? '';
                }

                foreach ($data['prefill'] as $key => $value) {
                    if ($value === '0000-00-00' || $value === '0000-00-00 00:00:00') {
                        $data['prefill'][$key] = '';
                    }
                }
            }

        $data['title'] = ':: Leptospirosis ::';
        $data['titulo'] = 'Registro de Ficha';
        $data['page_name'] = 'leptospirosis/registro_view.php';
        return view('plantilla', $data);
    }

    // =========================
    // GUARDAR FICHA
    // =========================
    public function guardar()
    {
        log_message('error', 'ENTRÓ A GUARDAR()');

        // ==================================================
        // 2. OBTENER DATOS
        // ==================================================
        $post  = $this->request->getPost();
        $nivel = session('nivel');

        // ==================================================
        // 2.1 RELEER CAMPOS DE 'individual' DESDE EL SERVIDOR
        // Los campos que vienen de la tabla 'individual' NO se
        // toman del POST (para evitar manipulación por frontend).
        // Se re-consultan directamente de la BD usando la 'clave'.
        // ==================================================
        $clave = $post['clave'] ?? null;
        $datosIndividual = null;
        if ($clave) {
            $notiModel = new \App\Models\Noti_model();
            $datosIndividual = $notiModel->getCasoById($clave);

            if ($datosIndividual && !empty($datosIndividual['ubigeo_dir'])) {
                $dbMaestros = \Config\Database::connect('maestros');
                $locRow = $dbMaestros->table('distrito dist')
                    ->select('
                        dist.departamento as coddep, d.nombre as nomdep,
                        dist.provinci as codprov, p.nombre as nomprov,
                        dist.ubigeo as coddist, dist.nombre as nomdist
                    ')
                    ->join('departamento d', 'd.ubigeo = dist.departamento', 'inner')
                    ->join('provincia p', 'p.ubigeo = dist.provinci', 'inner')
                    ->where('dist.ubigeo', $datosIndividual['ubigeo_dir'])
                    ->get()
                    ->getRowArray();
                if ($locRow) {
                    $datosIndividual = array_merge($datosIndividual, $locRow);
                }
            }
        }

        // ==================================================
        // 3. NORMALIZAR Y VALIDAR CAMPOS DE TEXTO (Global)
        // ==================================================
        foreach ($post as $key => $value) {
            if (is_string($value)) {
                $post[$key] = mb_strtoupper(trim($value), 'UTF-8');
            }
        }

        // Restricciones específicas de solo letras
        $soloLetras = [
            'nombres'          => 'Nombres',
            'apellido_paterno' => 'Apellido paterno',
            'apellido_materno' => 'Apellido materno',
            'ocupacion'        => 'Ocupación',
            'vinculo_apoderado'=> 'Vínculo con el paciente',
            'nombre_apoderado' => 'Nombre del apoderado',
        ];

        foreach ($soloLetras as $campo => $label) {
            if (!empty($post[$campo]) && !preg_match('/^[\p{L}\s]+$/u', $post[$campo])) {
                return $this->response->setJSON([
                    'status'  => 'error',
                    'message' => "$label solo debe contener letras."
                ]);
            }
        }

        // ==================================================
        // 4. VALIDACIÓN DOCUMENTO (DNI=8, CE=20)
        // ==================================================
        if (empty($post['nro_documento'])) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Debe ingresar un número de documento.'
            ]);
        }

        if ($post['tipo_documento'] == "1") { // DNI
            if (!preg_match('/^[0-9]{8}$/', $post['nro_documento'])) {
                return $this->response->setJSON([
                    'status'  => 'error',
                    'message' => 'DNI debe tener exactamente 8 números.'
                ]);
            }
        } else if ($post['tipo_documento'] == "3") { // Carnet Extranjería
            if (!preg_match('/^[0-9]{1,20}$/', $post['nro_documento'])) {
                return $this->response->setJSON([
                    'status'  => 'error',
                    'message' => 'Carnet de Extranjería debe tener máximo 20 números.'
                ]);
            }
        }

        // ==================================================
        // 5. RESOLVER ESTABLECIMIENTO
        // ==================================================
        $codigoEess = ($nivel == 8)
            ? session('establec')
            : ($post['establecimiento'] ?? null);

        if (!$codigoEess) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Debe seleccionar un establecimiento.'
            ]);
        }

        // Resolviendo la jerarquía actual a partir de $codigoEess (fuente de verdad)
        $dbMaestros = \Config\Database::connect('maestros');
        $diresaFicha = null;
        $redFicha = null;
        $microredFicha = null;

        $eessRow = $dbMaestros->table('renace')
            ->select('subregion, red, microred')
            ->where('cod_est', $codigoEess)
            ->get()
            ->getRow();
        if ($eessRow) {
            $diresaFicha = $eessRow->subregion;
            $redFicha = $eessRow->red;
            $microredFicha = $eessRow->microred;
        }

        // Las coordenadas son opcionales y admiten valores negativos.
        // Se validan por su rango geográfico antes de aplicar la regla general.
        $rangosCoordenadas = [
            'longitud' => ['min' => -180, 'max' => 180, 'label' => 'longitud'],
            'latitud'  => ['min' => -90,  'max' => 90,  'label' => 'latitud'],
        ];

        foreach ($rangosCoordenadas as $campo => $rango) {
            $valor = $post[$campo] ?? null;
            if ($valor === null || trim((string)$valor) === '') {
                continue;
            }

            if (!is_numeric($valor) || (float)$valor < $rango['min'] || (float)$valor > $rango['max']) {
                return $this->response->setJSON([
                    'status'  => 'error',
                    'message' => "El campo '{$rango['label']}' debe estar entre {$rango['min']} y {$rango['max']}.",
                ]);
            }
        }

        // --- REGLA GENERAL: NO NÚMEROS NEGATIVOS ---
        foreach ($post as $key => $value) {
            if (array_key_exists($key, $rangosCoordenadas)) {
                continue;
            }

            // Buscamos campos de edad, días o tiempo
            if (is_numeric($value)) {
                $valNum = (float)$value;
                if ($valNum < 0) {
                    $labelNum = str_replace(['_', 'nro'], [' ', 'N°'], $key);
                    return $this->response->setJSON([
                        'status'  => 'error',
                        'message' => "El campo '$labelNum' no puede ser negativo."
                    ]);
                }
            }
        }

        // ==================================================
        // 6. VALIDACIONES SELECT (Sexo, Edad, Apoderado)
        // ==================================================
        if (!in_array($post['sexo'] ?? null, ['M', 'F'], true)) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Sexo inválido.'
            ]);
        }

        $edad = (int)($post['edad'] ?? 0);
        $tipoEdad = $post['tipo_edad'] ?? 'A';
        $esMenor = false;

        // Validar rangos de edad
        if ($tipoEdad == 'A' && ($edad < 0 || $edad > 120)) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Edad en años debe estar entre 0 y 120.'
            ]);
        } else if ($tipoEdad == 'M' && ($edad < 0 || $edad > 12)) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Edad en meses debe estar entre 0 y 12.'
            ]);
        } else if ($tipoEdad == 'D' && ($edad < 0 || $edad > 31)) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Edad en días debe estar entre 0 y 31.'
            ]);
        }

        // Determinar si es menor para apoderado obligatorio
        if ($tipoEdad == 'A' && $edad < 18) $esMenor = true;
        else if ($tipoEdad == 'M' || $tipoEdad == 'D') $esMenor = true;

        if ($esMenor) {
            if (empty($post['vinculo_apoderado']) || empty($post['nombre_apoderado'])) {
                return $this->response->setJSON([
                    'status'  => 'error',
                    'message' => 'Los datos del apoderado son obligatorios para menores de 18 años.'
                ]);
            }
        }

        // --- Validar Tiempo de enfermedad (Tab 3) ---
        if (!empty($post['tiempo_enfermedad']) && !is_numeric($post['tiempo_enfermedad'])) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Tiempo de enfermedad debe ser un número.'
            ]);
        }

        // --- REGLA GLOBAL: NO FECHAS FUTURAS ---
        $hoy = date('Y-m-d');
        foreach ($post as $key => $value) {
            // Buscamos campos que parezcan fechas YYYY-MM-DD
            if (is_string($value) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) {
                if ($value > $hoy) {
                    $labelFecha = str_replace('_', ' ', $key);
                    return $this->response->setJSON([
                        'status'  => 'error',
                        'message' => "La fecha '$labelFecha' no puede ser futura."
                    ]);
                }
            }
        }

        // ==================================================
        // 7. VALIDACIÓN MAESTROS
        // ==================================================
        $validaTipoDoc = $dbMaestros->table('parametros')
            ->where('idPadre', 4)
            ->where('valor', $post['tipo_documento'])
            ->where('estado', 1)
            ->countAllResults();

        if ($validaTipoDoc === 0) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Tipo de documento inválido.'
            ]);
        }

        // ==================================================
        // 7.1 NORMALIZAR CHECKBOX
        // ==================================================
        $checks = [
            'ingreso_desde_otro_pais',
            'muestra_sangre_total',
            'muestra_suero',
            'muestra_orina',
            'muestra_gota_gruesa',
            'muestra_lcr',
            'prueba_cultivo_sangre',
            'prueba_cultivo_orina',
            'prueba_elisa',
            'prueba_mat',
            'prueba_pcr',
            'muestra_previa',
            'recibio_tratamiento',
            'requirio_dialisis',
            'antibiotico_previo_dialisis',
            'hospitalizado',
            'referido',
            'ingreso_uci',
            'alta',
            'fallecido'
        ];

        foreach ($checks as $c) {
            $post[$c] = isset($post[$c]) ? 1 : 0;
        }

        // Fechas provenientes de individual tienen prioridad sobre el POST.
        $i = $datosIndividual ?? [];
        $hospitalizadoIndividual = !empty($i['fecha_hos'])
            && substr((string)$i['fecha_hos'], 0, 10) !== '0000-00-00';
        $hospitalizadoActivo = $hospitalizadoIndividual || !empty($post['hospitalizado']);

        if ($hospitalizadoActivo && empty($post['lugar_hospitalizacion'])) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Debe seleccionar el lugar de hospitalización.',
            ]);
        }

        $fechaValidaIndividual = static function ($valor): ?string {
            if (empty($valor)) {
                return null;
            }
            $fecha = substr((string)$valor, 0, 10);
            return $fecha !== '0000-00-00' ? $fecha : null;
        };
        $fechaPost = static function (array $datos, string $campo): ?string {
            return !empty($datos[$campo]) ? substr((string)$datos[$campo], 0, 10) : null;
        };

        $fechaAtencion = $fechaPost($post, 'fecha_investigacion');
        if (empty($fechaAtencion)) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'La fecha de atención es obligatoria.',
            ]);
        }
        $fechaInicioSintomas = $fechaValidaIndividual($i['fecha_ini'] ?? null)
            ?? $fechaPost($post, 'fecha_inicio_sintomas');
        if ($fechaInicioSintomas && $fechaAtencion < $fechaInicioSintomas) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'La fecha de atención no puede ser anterior a la fecha de inicio de síntomas.',
            ]);
        }
        $fechaHospitalizacion = $fechaValidaIndividual($i['fecha_hos'] ?? null)
            ?? $fechaPost($post, 'fecha_hospitalizacion');

        $reglasFechas = [
            ['fecha' => $fechaPost($post, 'fecha_referencia'), 'label' => 'La fecha de referencia', 'bases' => [
                ['fecha' => $fechaAtencion, 'label' => 'la fecha de atención'],
                ['fecha' => $fechaHospitalizacion, 'label' => 'la fecha de hospitalización'],
            ]],
            ['fecha' => $fechaPost($post, 'fecha_ingreso_uci'), 'label' => 'La fecha de ingreso a UCI', 'bases' => [
                ['fecha' => $fechaAtencion, 'label' => 'la fecha de atención'],
                ['fecha' => $fechaHospitalizacion, 'label' => 'la fecha de hospitalización'],
            ]],
            ['fecha' => $fechaPost($post, 'fecha_alta'), 'label' => 'La fecha de alta médica', 'bases' => [
                ['fecha' => $fechaHospitalizacion, 'label' => 'la fecha de hospitalización'],
            ]],
            ['fecha' => $fechaValidaIndividual($i['fecha_def'] ?? null) ?? $fechaPost($post, 'fecha_defuncion'), 'label' => 'La fecha de defunción', 'bases' => [
                ['fecha' => $fechaInicioSintomas, 'label' => 'la fecha de inicio de síntomas'],
            ]],
        ];

        foreach ($reglasFechas as $regla) {
            if (!$regla['fecha']) {
                continue;
            }
            foreach ($regla['bases'] as $base) {
                if ($base['fecha'] && $regla['fecha'] < $base['fecha']) {
                    return $this->response->setJSON([
                        'status'  => 'error',
                        'message' => "{$regla['label']} no puede ser anterior a {$base['label']}.",
                    ]);
                }
            }
        }

        // ==================================================
        // 8. INICIAR TRANSACCIÓN
        // ==================================================
        $db = \Config\Database::connect('leptospirosis');

        try {

        $db->transStart();

        // ==================================================
        // 9. INSERTAR FICHA GENERAL
        // ==================================================
        // Campos mapeados según la estructura definida en
        // docker/mysql/02_leptospirosis.sql (tabla ficha_leptospirosis)
        // Campos que vienen de individual (fuente de verdad: BD, no el POST)
        // Validar si signos de shock (42) y hemorragia (43) están seleccionados para guardar sus especificaciones
        $sintomasRecibidos = !empty($post['sintomas']) && is_array($post['sintomas']) ? array_column($post['sintomas'], 'id_sintoma') : [];
        $tieneShock = in_array(42, $sintomasRecibidos) || in_array('42', $sintomasRecibidos);
        $tieneHemo  = in_array(43, $sintomasRecibidos) || in_array('43', $sintomasRecibidos);
        $signoShock = $tieneShock ? (($v = trim((string)($post['signo_alarma_especificar_1'] ?? ''))) !== '' ? $v : null) : null;
        $signoHemo  = $tieneHemo  ? (($v = trim((string)($post['signo_alarma_especificar_2'] ?? ''))) !== '' ? $v : null) : null;

        $dataFicha = [
            'clave'               => $clave ?? null,  // Llave de unión con individual

            'diresa'              => $diresaFicha,
            'red'                 => $redFicha,
            'microred'            => $microredFicha,
            'establecimiento'     => $codigoEess,

            'nro_ficha'           => $post['nro_ficha'] ?? null,
            'subsistema_vigilancia' => $post['subsistema_vigilancia'] ?? 1,
            // Campo de 'individual' (servidor), no del POST
            'fecha_notificacion'  => isset($i['fecha_not']) ? substr($i['fecha_not'], 0, 10) : date('Y-m-d'),
            // Fecha de atención propia de la ficha (no de individual)
            'fecha_investigacion' => $fechaAtencion,

            // Campos tomados de 'individual' (servidor)
            'tipo_documento'      => $i['tipo_doc'] ?? null,
            'nro_documento'       => $i['dni'] ?? null,
            'fecha_nacimiento'    => !empty($post['fecha_nacimiento']) ? $post['fecha_nacimiento'] : null,
            'historia_clinica'    => $i['hc'] ?? null,
            // Editable por el usuario (no viene de individual)
            'telefono'            => $post['telefono_paciente'] ?? null,

            // Campos tomados de 'individual' (servidor)
            'apellido_paterno'    => $i['apepat'] ?? null,
            'apellido_materno'    => $i['apemat'] ?? null,
            'nombres'             => $i['nombres'] ?? null,

            // Campos tomados de 'individual' (servidor)
            'sexo'                => $i['sexo'] ?? null,
            'edad'                => $i['edad'] ?? null,
            'tipo_edad'           => $i['tipo_edad'] ?? null,
            'etnia'               => $i['etniaproc'] ?? null,
            'gestante'            => $post['gestante'] ?? null,
            // Editable por el usuario
            'ocupacion'           => $post['ocupacion'] ?? null,
            'tiene_comorbilidad'  => $post['tiene_comorbilidad'] ?? null,
            'comorbilidad_especificar' => $post['comorbilidad_especificar'] ?? null,

            'vinculo_apoderado'   => $post['vinculo_apoderado'] ?? null,
            'nombre_apoderado'    => $post['nombre_apoderado'] ?? null,
            'celular_apoderado'   => ($valor = trim((string)($post['celular_apoderado'] ?? ''))) !== '' ? $valor : null,

            // Ubicación de residencia tomada de 'individual' (servidor)
            'pais_residencia'         => $i['paiscod'] ?? null,
            'departamento_residencia' => $i['coddep'] ?? null,
            'provincia_residencia'    => $i['codprov'] ?? null,
            'distrito_residencia'     => $i['coddist'] ?? null,
            'localidad_residencia'    => $post['localidad_residencia'] ?? null,

            // Dirección tomada de 'individual' (servidor)
            'zona_residencia'     => $i['zona'] ?? null,
            'tipo_via'            => $i['tipo_via'] ?? null,
            'nombre_via'          => $i['direccion'] ?? null,
            'agrupamiento'        => $i['nombre_agrup'] ?? null,
            'manzana'             => $i['manzana'] ?? null,
            'lote'                => $i['lote'] ?? null,
            'interior'            => $i['interior'] ?? null,
            'kilometro'           => $i['kilometro'] ?? null,
            'block'               => $i['block'] ?? null,
            'referencia'          => $post['referencia'] ?? null,
            'longitud'            => $i['longitud'] ?? null,
            'latitud'             => $i['latitud'] ?? null,
            'altitud'             => $post['altitud'] ?? null,

            'ingreso_otro_pais'   => $post['ingreso_desde_otro_pais'] ?? 0,
            'pais_origen'         => $post['pais_origen'] ?? null,
            'fecha_ingreso_pais'  => $post['fecha_ingreso_pais'] ?? null,

            // Fecha de inicio de síntomas tomada de 'individual' (servidor)
            'fecha_inicio_sintomas' => isset($i['fecha_ini']) ? substr($i['fecha_ini'], 0, 10) : null,
            'tiempo_enfermedad'     => $post['tiempo_enfermedad'] ?? null,
            'forma_inicio'          => $post['forma_inicio'] ?? null,
            'clasificacion_clinica' => (!empty($signoShock) || !empty($signoHemo))
                ? 'MODERADA_SEVERA'
                : ($post['clasificacion_clinica'] ?? null),
            'signo_alarma_especificar_1' => $signoShock,
            'signo_alarma_especificar_2' => $signoHemo,

            // Antecedentes epidemiológicos adicionales (Q47-50, Q52-58)
            'tuvo_leptospirosis_anteriormente' => in_array($post['tuvo_leptospirosis_anteriormente'] ?? '', ['0', '1']) ? $post['tuvo_leptospirosis_anteriormente'] : null,
            'tuvo_leptospirosis_ano'          => (!empty($post['tuvo_leptospirosis_ano']) && is_numeric($post['tuvo_leptospirosis_ano'])) ? (int)$post['tuvo_leptospirosis_ano'] : null,
            'vacuna_dengue'                    => in_array($post['vacuna_dengue'] ?? '', ['0', '1']) ? $post['vacuna_dengue'] : null,
            'vacuna_fiebre_amarilla'           => in_array($post['vacuna_fiebre_amarilla'] ?? '', ['0', '1']) ? $post['vacuna_fiebre_amarilla'] : null,
            'realizo_viaje'                    => in_array($post['realizo_viaje'] ?? '', ['0', '1']) ? $post['realizo_viaje'] : null,
            'contacto_agua_estancada'          => in_array($post['contacto_agua_estancada'] ?? '', ['0', '1']) ? $post['contacto_agua_estancada'] : null,
            'agua_inundaciones'                => isset($post['agua_inundaciones']) ? 1 : 0,
            'agua_letrina'                     => isset($post['agua_letrina']) ? 1 : 0,
            'agua_otro'                        => isset($post['agua_otro']) ? 1 : 0,
            'agua_otro_especificar'            => $post['agua_otro_especificar'] ?? null,
            'actividades_recreativas'          => in_array($post['actividades_recreativas'] ?? '', ['0', '1']) ? $post['actividades_recreativas'] : null,
            'actividad_rio'                    => isset($post['actividad_rio']) ? 1 : 0,
            'actividad_lago'                   => isset($post['actividad_lago']) ? 1 : 0,
            'actividad_piscina'                => isset($post['actividad_piscina']) ? 1 : 0,
            'actividad_canales'                => isset($post['actividad_canales']) ? 1 : 0,
            'actividad_charco'                 => isset($post['actividad_charco']) ? 1 : 0,
            'actividad_corral'                 => isset($post['actividad_corral']) ? 1 : 0,
            'actividad_otros'                  => isset($post['actividad_otros']) ? 1 : 0,
            'actividad_otros_especificar'      => $post['actividad_otros_especificar'] ?? null,
            'visto_roedores'                   => in_array($post['visto_roedores'] ?? '', ['0', '1']) ? $post['visto_roedores'] : null,
            'visto_roedores_observacion'       => $post['visto_roedores_observacion'] ?? null,
            'cria_animales'                    => in_array($post['cria_animales'] ?? '', ['0', '1']) ? $post['cria_animales'] : null,
            'animal_perro'                     => isset($post['animal_perro']) ? 1 : 0,
            'animal_gatos'                     => isset($post['animal_gatos']) ? 1 : 0,
            'animal_bovinos'                   => isset($post['animal_bovinos']) ? 1 : 0,
            'animal_porcinos'                  => isset($post['animal_porcinos']) ? 1 : 0,
            'animal_equinos'                   => isset($post['animal_equinos']) ? 1 : 0,
            'animal_otro'                      => isset($post['animal_otro']) ? 1 : 0,
            'animal_otro_especificar'          => $post['animal_otro_especificar'] ?? null,

            'fecha_muestra_1'       => $post['fecha_muestra_1'] ?? null,
            'fecha_muestra_2'       => $post['fecha_muestra_2'] ?? null,

            'hemograma'           => $post['hemograma'] ?? null,
            'recuento_plaquetas'  => $post['recuento_plaquetas'] ?? null,
            'hto'                 => $post['hto'] ?? null,
            'proteinas_orina'     => $post['proteinas_orina'] ?? null,

            'hospitalizado'          => (!empty($i['fecha_hos']) && substr($i['fecha_hos'], 0, 10) !== '0000-00-00') ? 1 : ($post['hospitalizado'] ?? 0),
            'fecha_hospitalizacion'  => (!empty($i['fecha_hos']) && substr($i['fecha_hos'], 0, 10) !== '0000-00-00') ? substr($i['fecha_hos'], 0, 10) : (!empty($post['fecha_hospitalizacion']) ? $post['fecha_hospitalizacion'] : null),
            'tiempo_hospitalizacion' => $post['tiempo_hospitalizacion'] ?? null,
            'lugar_hospitalizacion'  => !empty($post['lugar_hospitalizacion']) ? $post['lugar_hospitalizacion'] : null,
            'referido'               => $post['referido'] ?? 0,
            'fecha_referencia'       => !empty($post['fecha_referencia']) ? $post['fecha_referencia'] : null,
            'lugar_referencia'       => $post['lugar_referencia'] ?? null,
            'ingreso_uci'            => $post['ingreso_uci'] ?? 0,
            'fecha_ingreso_uci'      => !empty($post['fecha_ingreso_uci']) ? $post['fecha_ingreso_uci'] : null,
            'lugar_uci'              => $post['lugar_uci'] ?? null,
            'alta'                   => $post['alta'] ?? 0,
            'fecha_alta'             => !empty($post['fecha_alta']) ? $post['fecha_alta'] : null,
            'lugar_alta'             => $post['lugar_alta'] ?? null,
            'fallecido'              => (!empty($i['fecha_def']) && substr($i['fecha_def'], 0, 10) !== '0000-00-00') ? 1 : ($post['fallecido'] ?? 0),
            'fecha_defuncion'        => (!empty($i['fecha_def']) && substr($i['fecha_def'], 0, 10) !== '0000-00-00') ? substr($i['fecha_def'], 0, 10) : (!empty($post['fecha_defuncion']) ? $post['fecha_defuncion'] : null),
            'lugar_defuncion'        => $post['lugar_defuncion'] ?? null,
            'causa_muerte'           => $post['causa_muerte'] ?? null,

            'clas_leptospirosis'       => !empty($post['clas_leptospirosis']) ? $post['clas_leptospirosis'] : null,
            'clas_dengue_sin_alarma'   => !empty($post['clas_dengue_sin_alarma']) ? $post['clas_dengue_sin_alarma'] : null,
            'clas_dengue_con_alarma'   => !empty($post['clas_dengue_con_alarma']) ? $post['clas_dengue_con_alarma'] : null,
            'clas_dengue_grave'        => !empty($post['clas_dengue_grave']) ? $post['clas_dengue_grave'] : null,
            'clas_fiebre_amarilla'     => !empty($post['clas_fiebre_amarilla']) ? $post['clas_fiebre_amarilla'] : null,
            'clas_malaria'             => !empty($post['clas_malaria']) ? $post['clas_malaria'] : null,
            'clas_otro'                => !empty($post['clas_otro']) ? $post['clas_otro'] : null,
            'clas_otro_especificar'    => !empty($post['clas_otro_especificar']) ? $post['clas_otro_especificar'] : null,

            'requirio_dialisis'      => $post['requirio_dialisis'] ?? null,
            'dialisis_dias'          => $post['dialisis_dias'] ?? null,
            'dialisis_fecha_inicio'  => $post['dialisis_fecha_inicio'] ?? null,
            'antibiotico_previo_dialisis' => $post['antibiotico_previo_dialisis'] ?? null,

            'muestra_previa'            => $post['muestra_previa'] ?? 0,
            'fecha_muestra_previa'      => $post['fecha_muestra_previa'] ?? null,
            'resultado_laboratorio'     => $post['resultado_laboratorio'] ?? null,
            'prueba_resultado'          => $post['prueba_resultado'] ?? null,
            'otras_pruebas_muestra'     => $post['otras_pruebas_muestra'] ?? null,
            'otras_pruebas_laboratorio' => $post['otras_pruebas_laboratorio'] ?? null,

            'recibio_tratamiento'    => $post['recibio_tratamiento'] ?? 0,

            'resultado_gota_gruesa'     => !empty($post['resultado_gota_gruesa']) ? $post['resultado_gota_gruesa'] : null,
            'resultado_lcr'             => !empty($post['resultado_lcr']) ? $post['resultado_lcr'] : null,
            'responsable_nombre'        => !empty($post['responsable_nombre']) ? $post['responsable_nombre'] : null,
            'responsable_cargo'         => !empty($post['responsable_cargo']) ? $post['responsable_cargo'] : null,
            'responsable_celular'       => !empty($post['responsable_celular']) ? $post['responsable_celular'] : null,

            'observaciones'     => is_array($post['observaciones'] ?? null) ? implode(' | ', $post['observaciones']) : ($post['observaciones'] ?? null),
        ];
        // Insertar ficha principal
        $db->table('ficha_leptospirosis')->insert($dataFicha);

        // Verificar si realmente se insertó
        if ($db->affectedRows() <= 0) {

            $error = $db->error();
            $db->transRollback();

            log_message('error', 'ERROR INSERT FICHA: ' . json_encode($error));

            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Error al registrar en base de datos: ' . ($error['message'] ?? 'Error desconocido')
            ]);
        }

        // Obtener ID generado
        $idFicha = $db->insertID();



        // ==================================================
        // 9.1 AUDITORÍA
        // ==================================================
        // $this->auditoria->guardar(
        //     'I',
        //     $idFicha,
        //     $dataFicha['usuario_creacion'],
        //     $dataFicha
        // );

        // ==================================================
        // 9.2 DETALLE DE SÍNTOMAS
        // ==================================================
        if (!empty($post['sintomas']) && is_array($post['sintomas'])) {
            $detalleSintomas = [];
            foreach ($post['sintomas'] as $s) {
                if (empty($s['id_sintoma'])) continue;
                $detalleSintomas[] = [
                    'id_ficha'   => $idFicha,
                    'id_sintoma' => $s['id_sintoma'],
                    'eval_1'     => isset($s['eval1']) ? $s['eval1'] : null,
                    'eval_2'     => isset($s['eval2']) ? $s['eval2'] : null,
                    'otro_sintoma' => isset($s['otro_sintoma']) ? $s['otro_sintoma'] : null,
                    'fecha_registro' => date('Y-m-d H:i:s'),
                ];
            }
            if (!empty($detalleSintomas)) {
                $db->table('ficha_lepto_sintoma')->insertBatch($detalleSintomas);
            }
        }

        // ==================================================
        // 9.3 DETALLE DE ANTECEDENTES
        // ==================================================
        if (!empty($post['antecedente']) && is_array($post['antecedente'])) {
            $detalleAntecedentes = [];
            foreach ($post['antecedente'] as $index => $a) {
                // Solo procesar si tiene datos (pais, fecha, departamento, provincia, distrito, localidad o dias)
                if (empty($a['pais']) && empty($a['fecha']) && empty($a['departamento']) && empty($a['provincia']) && empty($a['distrito']) && empty($a['localidad']) && empty($a['dias'])) continue;

                // El índice 0-7 se mapea a los IDs 1-8 de la tabla mae_lepto_antecedente_tipo
                $id_antecedente_tipo = $index + 1;
                $fechaVal = !empty($a['fecha']) ? $a['fecha'] : null;

                $detalleAntecedentes[] = [
                    'id_ficha'            => $idFicha,
                    'id_antecedente_tipo' => $id_antecedente_tipo,
                    'pais'                => $a['pais'] ?? null,
                    'fecha'               => $fechaVal,
                    'fecha_exposicion'    => $fechaVal,
                    'departamento'        => $a['departamento'] ?? null,
                    'provincia'           => $a['provincia'] ?? null,
                    'distrito'            => $a['distrito'] ?? null,
                    'localidad'           => $a['localidad'] ?? null,
                    'dias_permanencia'    => $a['dias'] ?? null,
                    'estado'              => 1,
                    'fecha_registro'      => date('Y-m-d H:i:s'),
                ];
            }
            if (!empty($detalleAntecedentes)) {
                $db->table('ficha_lepto_antecedente')->insertBatch($detalleAntecedentes);
            }
        }

        // ==================================================
        // 9.4 DETALLE DE RESULTADOS (TAB 6)
        // ==================================================
        $resultados = [
            1 => [
                'elisa_igm' => $post['elisa_igm_1'] ?? null,
                'pcr' => $post['pcr_1'] ?? null,
                'mat' => $post['mat_1'] ?? null,
                'serovar1' => $post['serovar1_1'] ?? null,
                'titulo_serovar1' => $post['titulo_serovar1_1'] ?? null,
                'serovar2' => $post['serovar2_1'] ?? null,
                'titulo_serovar2' => $post['titulo_serovar2_1'] ?? null,
                'serovar3' => $post['serovar3_1'] ?? null,
                'titulo_serovar3' => $post['titulo_serovar3_1'] ?? null,
                'unidad_lepto' => $post['unidad_lepto_1'] ?? null,
            ],
            2 => [
                'elisa_igm' => $post['elisa_igm_2'] ?? null,
                'pcr' => $post['pcr_2'] ?? null,
                'mat' => $post['mat_2'] ?? null,
                'serovar1' => $post['serovar1_2'] ?? null,
                'titulo_serovar1' => $post['titulo_serovar1_2'] ?? null,
                'serovar2' => $post['serovar2_2'] ?? null,
                'titulo_serovar2' => $post['titulo_serovar2_2'] ?? null,
                'serovar3' => $post['serovar3_2'] ?? null,
                'titulo_serovar3' => $post['titulo_serovar3_2'] ?? null,
                'unidad_lepto' => $post['unidad_lepto_2'] ?? null,
            ]
        ];
        foreach ($resultados as $nro_muestra => $res) {
            $hayDatos = false;
            foreach ($res as $v) {
                if (!empty($v)) {
                    $hayDatos = true;
                    break;
                }
            }
            if ($hayDatos) {
                $row = array_merge([
                    'id_ficha' => $idFicha,
                    'nro_muestra' => $nro_muestra,
                    'fecha_registro' => date('Y-m-d H:i:s'),
                ], $res);
                $db->table('ficha_lepto_resultado')->insert($row);
            }
        }

        // ==================================================
        // 9.5 DETALLE DE TRATAMIENTOS (TAB 7)
        // ==================================================
        for ($i = 1; $i <= 3; $i++) {
            $desc = $post['tratamiento_' . $i] ?? null;
            $dias = $post['tratamiento_' . $i . '_dias'] ?? null;
            $fecha = $post['tratamiento_' . $i . '_fecha'] ?? null;
            if (!empty($desc)) {
                $row = [
                    'id_ficha' => $idFicha,
                    'descripcion' => $desc,
                    'dias' => $dias,
                    'fecha_inicio' => $fecha,
                    'estado' => 1,
                    'fecha_registro' => date('Y-m-d H:i:s'),
                ];
                $db->table('ficha_lepto_tratamiento')->insert($row);
            }
        }

        // ==================================================
        // 9.6 DETALLE DE MUESTRAS (TAB 5 - Laboratorio)
        // ==================================================
        // Mapeo: ID maestro -> nombre campo POST
        $muestras = [
            1 => 'muestra_sangre_total',   // Sangre total
            2 => 'muestra_suero',           // Suero
            3 => 'muestra_orina',           // Orina
            4 => 'muestra_gota_gruesa',     // Gota gruesa / frotis
            5 => 'muestra_lcr',             // LCR
            6 => 'muestra_otro',            // Otro
        ];
        $fechaMuestra = $post['fecha_muestra'] ?? null;

        foreach ($muestras as $id_muestra => $campo_post) {
            if (!empty($post[$campo_post])) {
                $db->table('ficha_lepto_muestra')->insert([
                    'id_ficha'     => $idFicha,
                    'id_muestra'  => $id_muestra,
                    'fecha_muestra' => $fechaMuestra,
                    'estado'      => 1,
                    'fecha_registro' => date('Y-m-d H:i:s'),
                ]);
            }
        }

        // ==================================================
        // 9.7 DETALLE DE PRUEBAS (TAB 5 - Laboratorio)
        // ==================================================
        // Mapeo: ID maestro -> nombre campo POST
        $pruebas = [
            1 => 'prueba_cultivo_sangre',   // Cultivo de sangre
            2 => 'prueba_cultivo_orina',    // Cultivo de orina
            3 => 'prueba_elisa',            // ELISA
            4 => 'prueba_mat',              // MAT
            5 => 'prueba_pcr',              // PCR
            6 => 'prueba_otro',             // Otro
        ];

        foreach ($pruebas as $id_prueba => $campo_post) {
            if (!empty($post[$campo_post])) {
                $db->table('ficha_lepto_prueba')->insert([
                    'id_ficha'    => $idFicha,
                    'id_prueba'   => $id_prueba,
                    'estado'      => 1,
                    'fecha_registro' => date('Y-m-d H:i:s'),
                ]);
            }
        }

            // ==================================================
            // MARCAR CASO COMO VERIFICADO EN INDIVIDUAL
            // Actualiza verifica=1 para que el caso ya no aparezca
            // en la lista de notificaciones pendientes de ficha.
            // ==================================================
            if ($clave) {
                $dbNoti = \Config\Database::connect('individual');
                $dbNoti->table('individual')->where('clave', $clave)->update(['verifica' => 1]);
            }

            // ==================================================
            // 10. CONFIRMAR TRANSACCIÓN
            // ==================================================
            $db->transComplete();

            if ($db->transStatus() === false) {
                $dbErr = $db->error();
                $errDetail = !empty($dbErr['message']) ? $dbErr['message'] : 'Fallo en la transacción de base de datos.';
                log_message('error', '[FichaController::guardar] Fallo en transacción BD: ' . $errDetail);
                return $this->response->setJSON([
                    'status'  => 'error',
                    'message' => 'Error al guardar en base de datos: ' . $errDetail
                ]);
            }

        } catch (\Throwable $e) {
            $db->transRollback();
            log_message('error', '[FichaController::guardar] Excepción inesperada: '
                . $e->getMessage() . ' | Archivo: ' . $e->getFile() . ':' . $e->getLine());
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Error inesperado al guardar la ficha: ' . $e->getMessage()
            ]);
        }

        // LOG DE AUDITORÍA (ARCHIVO)
        log_request(
            'INFO',
            session('usuario') ?? 'SYSTEM',
            'GUARDAR',
            'Leptospirosis',
            'Ficha ID ' . $idFicha . ' registrada correctamente.'
        );

        // LOG: Guardar un resumen de lo insertado (DATOS COMPLETOS PARA DEBUG)
        $logData = [
            // DATOS ORIGINALES RECIBIDOS DEL FORMULARIO
            'post_recibido' => $post,

            // DATOS QUE SE GUARDARON EN LA FICHA PRINCIPAL
            'ficha_guardada' => $dataFicha,

            // ID GENERADO
            'id_ficha_generado' => $idFicha,

            // DETALLES GUARDADOS (pueden ser null si no hubo datos)
            'sintomas_guardados' => $detalleSintomas ?? null,
            'antecedentes_guardados' => $detalleAntecedentes ?? null,
            'muestras_guardadas' => [
                'muestra_sangre_total' => $post['muestra_sangre_total'] ?? 0,
                'muestra_suero' => $post['muestra_suero'] ?? 0,
                'muestra_orina' => $post['muestra_orina'] ?? 0,
                'muestra_gota_gruesa' => $post['muestra_gota_gruesa'] ?? 0,
                'muestra_lcr' => $post['muestra_lcr'] ?? 0,
                'fecha_muestra' => $post['fecha_muestra'] ?? null,
            ],
            'pruebas_guardadas' => [
                'prueba_cultivo_sangre' => $post['prueba_cultivo_sangre'] ?? 0,
                'prueba_cultivo_orina' => $post['prueba_cultivo_orina'] ?? 0,
                'prueba_elisa' => $post['prueba_elisa'] ?? 0,
                'prueba_mat' => $post['prueba_mat'] ?? 0,
                'prueba_pcr' => $post['prueba_pcr'] ?? 0,
            ],
            'resultados_guardados' => $resultados ?? null,
            'tratamientos_guardados' => [
                $post['tratamiento_1'] ?? null,
                $post['tratamiento_2'] ?? null,
                $post['tratamiento_3'] ?? null
            ],

            // RESUMEN DE CAMPOS GUARDADOS VS NO GUARDADOS
            'resumen' => [
                'total_campos_post' => count($post),
                'total_campos_ficha' => count($dataFicha),
                'sintomas_recibidos' => !empty($post['sintomas']) ? count($post['sintomas']) : 0,
                'sintomas_guardados' => !empty($detalleSintomas) ? count($detalleSintomas) : 0,
                'antecedentes_recibidos' => !empty($post['antecedente']) ? count($post['antecedente']) : 0,
                'antecedentes_guardados' => !empty($detalleAntecedentes) ? count($detalleAntecedentes) : 0,
            ]
        ];
        $this->debugLog('GUARDADO_FICHA', $logData);

        return $this->response->setJSON([
            'status'  => 'success',
            'message' => 'Ficha registrada correctamente.'
        ]);
    }

    // =========================
    // VER FICHA
    // =========================
    public function ver($idFicha)
    {
        $db = \Config\Database::connect('leptospirosis');

        // ===== FICHA =====
        $data['ficha'] = $db->table('ficha_leptospirosis')
            ->where('id', $idFicha)
            ->get()
            ->getRow();

        if (empty($data['ficha'])) {
            return redirect()->back()->with('errors', ['Ficha no encontrada.']);
        }

        // ===== AUDITORÍA =====
        $data['auditoria'] = [];

        // ===== DETALLE SÍNTOMAS =====
        $data['sintomas'] = $db->table('ficha_lepto_sintoma')
            ->where('ficha', $idFicha)
            ->get()
            ->getResult();

        // ===== DETALLE ANTECEDENTES =====
        $data['antecedentes'] = $db->table('ficha_lepto_antecedente')
            ->where('ficha', $idFicha)
            ->get()
            ->getResult();

        // ===== ARCHIVOS =====
        $data['archivos'] = $db->table('ficha_lepto_archivos')
            ->where('ficha', $idFicha)
            ->get()
            ->getResult();

        $data['title'] = ':: Leptospirosis ::';
        $data['titulo'] = 'Detalle de Ficha';
        $data['page_name'] = 'leptospirosis/ficha_view.php';
        return view('plantilla', $data);
    }

    // =========================
    // LISTAR FICHAS
    // =========================
    public function listar()
    {
        $db = \Config\Database::connect('leptospirosis');

        // ===== FICHAS =====
        $data['fichas'] = $db->table('ficha_leptospirosis')
            ->select('ficha_leptospirosis.*, usuarios.nombre as nombre_usuario')
            ->join('usuarios', 'usuarios.id = ficha_leptospirosis.usuario_creacion', 'left')
            ->orderBy('ficha_leptospirosis.fecha_creacion', 'DESC')
            ->get()
            ->getResult();

        $data['title'] = ':: Leptospirosis ::';
        $data['titulo'] = 'Listado de Fichas';
        $data['page_name'] = 'leptospirosis/lista_view.php';
        return view('plantilla', $data);
    }

    // =========================
    // ELIMINAR FICHA
    // =========================
    public function eliminar($idFicha)
    {
        log_message('error', 'ENTRÓ A ELIMINAR()');

        // ==================================================
        // 1. VALIDACIÓN DE PERMISOS
        // ==================================================
        if (!tienePermiso('eliminar')) {
            log_message('error', 'NO TIENE PERMISOS');
            return redirect()->back()
                ->with('errors', ['No tiene permisos para eliminar fichas.']);
        }

        // ==================================================
        // 2. OBTENER FICHA
        // ==================================================
        $db = \Config\Database::connect('leptospirosis');

        $ficha = $db->table('ficha_leptospirosis')
            ->where('id', $idFicha)
            ->get()
            ->getRow();

        if (empty($ficha)) {
            return redirect()->back()->with('errors', ['Ficha no encontrada.']);
        }

        try {
            $db->transStart();

            // ==================================================
            // 3. ELIMINAR ARCHIVOS ASOCIADOS
            // ==================================================
            $this->eliminarArchivos($idFicha);

            // ==================================================
            // 4. ELIMINAR DETALLE SÍNTOMAS
            // ==================================================
            $db->table('ficha_lepto_sintoma')
                ->where('ficha', $idFicha)
                ->delete();

            // ==================================================
            // 5. ELIMINAR DETALLE ANTECEDENTES
            // ==================================================
            $db->table('ficha_lepto_antecedente')
                ->where('ficha', $idFicha)
                ->delete();

            // ==================================================
            // 6. ELIMINAR FICHA
            // ==================================================
            $db->table('ficha_leptospirosis')
                ->where('id', $idFicha)
                ->delete();

            $db->transComplete();

            if ($db->transStatus() === false) {
                return redirect()->back()
                    ->with('errors', ['Error al eliminar la ficha de la base de datos.']);
            }
        } catch (\Throwable $e) {
            $db->transRollback();
            log_message('error', '[FichaController::eliminar] Excepción: ' . $e->getMessage());
            return redirect()->back()
                ->with('errors', ['Error inesperado al eliminar la ficha: ' . $e->getMessage()]);
        }

        // ==================================================
        // 7. AUDITORÍA (LOG DE ARCHIVO)
        // ==================================================
        log_request(
            'INFO',
            session('usuario') ?? 'SYSTEM',
            'ELIMINAR',
            'Leptospirosis',
            'Ficha ID ' . $idFicha . ' eliminada correctamente.'
        );

        return redirect()->to(base_url('leptospirosis/ficha/listar'))
            ->with('mensaje', 'Ficha eliminada con éxito.');
    }

    // =========================
    // EXPORTAR FICHAS
    // =========================
    // public function exportar()
    // {
    //     $db = \Config\Database::connect('leptospirosis');

    //     // ===== FICHAS =====
    //     $fichas = $db->table('ficha_leptospirosis')
    //         ->select('ficha_leptospirosis.*, usuarios.nombre as nombre_usuario')
    //         ->join('usuarios', 'usuarios.id = ficha_leptospirosis.usuario_creacion', 'left')
    //         ->orderBy('ficha_leptospirosis.fecha_creacion', 'DESC')
    //         ->get()
    //         ->getResult();

    //     // Cargar la librería PHPExcel
    //     require_once(APPPATH . 'ThirdParty/PHPExcel.php');

    //     // Crear nuevo objeto PHPExcel
    //     $objPHPExcel = new \PHPExcel();

    //     // Establecer propiedades del documento
    //     $objPHPExcel->getProperties()->setCreator("Sistema")
    //         ->setLastModifiedBy("Sistema")
    //         ->setTitle("Listado de Fichas")
    //         ->setSubject("Listado de Fichas")
    //         ->setDescription("Listado de fichas registradas en el sistema.")
    //         ->setKeywords("fichas leptospirosis")
    //         ->setCategory("Reporte Excel");

    //     // Agregar hoja
    //     $objPHPExcel->setActiveSheetIndex(0);
    //     $sheet = $objPHPExcel->getActiveSheet();
    //     $sheet->setTitle("Fichas");

    //     // Encabezados de columna
    //     $sheet->setCellValue('A1', 'NRO. FICHA')
    //         ->setCellValue('B1', 'DIRESA')
    //         ->setCellValue('C1', 'RED')
    //         ->setCellValue('D1', 'MICRORED')
    //         ->setCellValue('E1', 'ESTABLECIMIENTO')
    //         ->setCellValue('F1', 'NOMBRES')
    //         ->setCellValue('G1', 'APELLIDO PATERNO')
    //         ->setCellValue('H1', 'APELLIDO MATERNO')
    //         ->setCellValue('I1', 'TIPO DOCUMENTO')
    //         ->setCellValue('J1', 'NRO. DOCUMENTO')
    //         ->setCellValue('K1', 'TELEFONO')
    //         ->setCellValue('L1', 'CELULAR')
    //         ->setCellValue('M1', 'EMAIL')
    //         ->setCellValue('N1', 'NOMBRE CONTACTO')
    //         ->setCellValue('O1', 'TELEFONO CONTACTO')
    //         ->setCellValue('P1', 'DIRECCION')
    //         ->setCellValue('Q1', 'REFERENCIA')
    //         ->setCellValue('R1', 'SEXO')
    //         ->setCellValue('S1', 'FECHA NACIMIENTO')
    //         ->setCellValue('T1', 'EDAD')
    //         ->setCellValue('U1', 'TIPO EDAD')
    //         ->setCellValue('V1', 'PROCEDENCIA')
    //         ->setCellValue('W1', 'LUGAR PROCEDENCIA')
    //         ->setCellValue('X1', 'FILIACIÓN/ASEGURAMIENTO')
    //         ->setCellValue('Y1', 'TIPO AFILIACION')
    //         ->setCellValue('Z1', 'NUMERO AFILIACION')
    //         ->setCellValue('AA1', 'ANTECEDENTES PERSONALES')
    //         ->setCellValue('AB1', 'ANTECEDENTES FAMILIARES')
    //         ->setCellValue('AC1', 'VACUNAS')
    //         ->setCellValue('AD1', 'FECHA VACUNA')
    //         ->setCellValue('AE1', 'LUGAR VACUNA')
    //         ->setCellValue('AF1', 'MOTIVO CONSULTA')
    //         ->setCellValue('AG1', 'SINTOMAS')
    //         ->setCellValue('AH1', 'EXAMEN FISICO')
    //         ->setCellValue('AI1', 'DIAGNOSTICO')
    //         ->setCellValue('AJ1', 'TRATAMIENTO')
    //         ->setCellValue('AK1', 'OBSERVACIONES')
    //         ->setCellValue('AL1', 'USUARIO CREACION')
    //         ->setCellValue('AM1', 'FECHA CREACION');

    //     // Establecer ancho de columnas
    //     foreach (range('A', 'M') as $column) {
    //         $sheet->getColumnDimension($column)->setAutoSize(true);
    //     }

    //     // Agregar datos de fichas
    //     $row = 2;
    //     foreach ($fichas as $ficha) {
    //         $sheet->setCellValue('A' . $row, $ficha->nro_ficha)
    //             ->setCellValue('B' . $row, $ficha->diresa)
    //             ->setCellValue('C' . $row, $ficha->red)
    //             ->setCellValue('D' . $row, $ficha->microred)
    //             ->setCellValue('E' . $row, $ficha->establecimiento)
    //             ->setCellValue('F' . $row, $ficha->nombres)
    //             ->setCellValue('G' . $row, $ficha->apellido_paterno)
    //             ->setCellValue('H' . $row, $ficha->apellido_materno)
    //             ->setCellValue('I' . $row, $ficha->tipo_documento)
    //             ->setCellValue('J' . $row, $ficha->nro_documento)
    //             ->setCellValue('K' . $row, $ficha->telefono)
    //             ->setCellValue('L' . $row, $ficha->celular)
    //             ->setCellValue('M' . $row, $ficha->email)
    //             ->setCellValue('N' . $row, $ficha->nombre_contacto)
    //             ->setCellValue('O' . $row, $ficha->telefono_contacto)
    //             ->setCellValue('P' . $row, $ficha->direccion)
    //             ->setCellValue('Q' . $row, $ficha->referencia)
    //             ->setCellValue('R' . $row, $ficha->sexo)
    //             ->setCellValue('S' . $row, $ficha->fecha_nacimiento)
    //             ->setCellValue('T' . $row, $ficha->edad)
    //             ->setCellValue('U' . $row, $ficha->tipo_edad)
    //             ->setCellValue('V' . $row, $ficha->procedencia)
    //             ->setCellValue('W' . $row, $ficha->lugar_procedencia)
    //             ->setCellValue('X' . $row, $ficha->filiacion_aseguramiento)
    //             ->setCellValue('Y' . $row, $ficha->tipo_afiliacion)
    //             ->setCellValue('Z' . $row, $ficha->numero_afiliacion)
    //             ->setCellValue('AA' . $row, $ficha->antecedentes_personales)
    //             ->setCellValue('AB' . $row, $ficha->antecedentes_familiares)
    //             ->setCellValue('AC' . $row, $ficha->vacunas)
    //             ->setCellValue('AD' . $row, $ficha->fecha_vacuna)
    //             ->setCellValue('AE' . $row, $ficha->lugar_vacuna)
    //             ->setCellValue('AF' . $row, $ficha->motivo_consulta)
    //             ->setCellValue('AG' . $row, $ficha->sintomas)
    //             ->setCellValue('AH' . $row, $ficha->examen_fisico)
    //             ->setCellValue('AI' . $row, $ficha->diagnostico)
    //             ->setCellValue('AJ' . $row, $ficha->tratamiento)
    //             ->setCellValue('AK' . $row, $ficha->observaciones)
    //             ->setCellValue('AL' . $row, $ficha->usuario_creacion)
    //             ->setCellValue('AM' . $row, $ficha->fecha_creacion);

    //         $row++;
    //     }

    //     // Descargar archivo Excel
    //     $filename = 'fichas_leptospirosis_' . date('YmdHis') . '.xlsx';
    //     $objWriter = new \PHPExcel_Writer_Excel2007($objPHPExcel);
    //     $objWriter->save('php://output');

    //     // Forzar descarga
    //     header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    //     header('Content-Disposition: attachment; filename="' . $filename . '"');
    //     header('Cache-Control: max-age=0');
    //     header('Expires: 0');
    //     header('Pragma: public');

    //     exit;
    // }

    // =========================
    // FUNCIONES AUXILIARES
    // =========================
    private function getNombre($lista, $codigo, $campoCodigo = 'codigo', $campoNombre = 'nombre')
    {
        foreach ($lista as $item) {
            if ($item->$campoCodigo == $codigo) {
                return $item->$campoNombre;
            }
        }

        return null;
    }

    private function debugLog($titulo, $datos)
    {
        $logFile = WRITEPATH . 'logs/debug_' . date('Ymd') . '.log';
        $mensaje = "[$titulo] " . print_r($datos, true) . "\n";

        file_put_contents($logFile, $mensaje, FILE_APPEND);
    }

    private function guardarArchivos($idFicha, $post)
    {
        $db = \Config\Database::connect('leptospirosis');

        // ==================================================
        // ARCHIVO: Ficha (PDF)
        // ==================================================
        if (!empty($post['archivo_ficha'])) {
            $archivo = $post['archivo_ficha'];

            $nombreArchivo = $archivo->getName();
            $extension = $archivo->getClientExtension();
            $nuevoNombre = "ficha_$idFicha.$extension";

            // Mover archivo a la carpeta correspondiente
            $rutaDestino = WRITEPATH . "uploads/fichas/$nuevoNombre";

            if ($archivo->move(WRITEPATH . 'uploads/fichas', $nuevoNombre)) {
                // Guardar en base de datos
                $db->table('ficha_lepto_archivos')->insert([
                    'ficha'     => $idFicha,
                    'tipo'      => 'ficha',
                    'nombre'    => $nuevoNombre,
                    'ruta'      => $rutaDestino,
                    'usuario'   => session('usuario'),
                    'fecha'     => date('Y-m-d H:i:s'),
                ]);
            }
        }

        // ==================================================
        // ARCHIVO: Otros (ZIP)
        // ==================================================
        if (!empty($post['archivo_otros'])) {
            $archivo = $post['archivo_otros'];

            $nombreArchivo = $archivo->getName();
            $extension = $archivo->getClientExtension();
            $nuevoNombre = "otros_$idFicha.$extension";

            // Mover archivo a la carpeta correspondiente
            $rutaDestino = WRITEPATH . "uploads/fichas/$nuevoNombre";

            if ($archivo->move(WRITEPATH . 'uploads/fichas', $nuevoNombre)) {
                // Guardar en base de datos
                $db->table('ficha_lepto_archivos')->insert([
                    'ficha'     => $idFicha,
                    'tipo'      => 'otros',
                    'nombre'    => $nuevoNombre,
                    'ruta'      => $rutaDestino,
                    'usuario'   => session('usuario'),
                    'fecha'     => date('Y-m-d H:i:s'),
                ]);
            }
        }
    }

    private function eliminarArchivos($idFicha)
    {
        $db = \Config\Database::connect('leptospirosis');

        // Obtener archivos asociados a la ficha
        $archivos = $db->table('ficha_lepto_archivos')
            ->where('ficha', $idFicha)
            ->get()
            ->getResult();

        // Eliminar archivos del sistema
        foreach ($archivos as $archivo) {
            if (file_exists($archivo->ruta)) {
                unlink($archivo->ruta);
            }
        }

        // Eliminar registros de la base de datos
        $db->table('ficha_lepto_archivos')
            ->where('ficha', $idFicha)
            ->delete();
    }
}
