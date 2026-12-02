<?php

namespace App\Controllers\leptospirosis;

use App\Controllers\BaseController;
use App\Models\leptospirosis\ResumenModel;
use App\Models\leptospirosis\FichaLeptoAntecedenteModel;
use App\Models\leptospirosis\MaeLeptoSintomaModel;
use Config\Database;

class ResumenController extends BaseController
{
    protected $model;
    protected $auditoria;

    public function __construct()
    {
        $this->model = new ResumenModel();
        helper('audit');
    }

    public function index()
    {
        $codDiresa = session('diresa') ?? '';
        $codRed    = session('red') ?? '';
        $codMicro  = session('microred') ?? '';
        $codEess   = session('establec') ?? '';
        $nivel     = (int)(session('nivel') ?? 1);

        $aniosDisponibles = $this->model->getAniosDisponibles();
        if (empty($aniosDisponibles)) {
            $aniosDisponibles = [(object)['anio' => date('Y')]];
        }

        $dbMaestros = Database::connect('maestros');

        $diresas = ($nivel >= 5 && $codDiresa !== '')
            ? $dbMaestros->query("SELECT codigo, nombre FROM diresas WHERE codigo = ? AND estado = 1 ORDER BY nombre", [$codDiresa])->getResult()
            : $dbMaestros->query("SELECT codigo, nombre FROM diresas WHERE estado = 1 ORDER BY nombre")->getResult();
        $nombreDiresa = $this->getNombre($diresas, $codDiresa);

        $redes = [];
        if ($codDiresa !== '') {
            $redes = ($nivel >= 6 && $codRed !== '')
                ? $dbMaestros->query("SELECT codigo, nombre FROM redes WHERE subregion = ? AND codigo = ? AND estado = 1 ORDER BY nombre", [$codDiresa, $codRed])->getResult()
                : $dbMaestros->query("SELECT codigo, nombre FROM redes WHERE subregion = ? AND estado = 1 ORDER BY nombre", [$codDiresa])->getResult();
        }
        $nombreRed = $this->getNombre($redes, $codRed);

        $micros = [];
        if ($codDiresa !== '' && $codRed !== '') {
            $micros = ($nivel >= 7 && $codMicro !== '')
                ? $dbMaestros->query("SELECT codigo, nombre FROM microred WHERE subregion = ? AND red = ? AND codigo = ? AND estado = 1 ORDER BY nombre", [$codDiresa, $codRed, $codMicro])->getResult()
                : $dbMaestros->query("SELECT codigo, nombre FROM microred WHERE subregion = ? AND red = ? AND estado = 1 ORDER BY nombre", [$codDiresa, $codRed])->getResult();
        }
        $nombreMicro = $this->getNombre($micros, $codMicro);

        $eess = [];
        if ($codDiresa !== '' && $codRed !== '' && $codMicro !== '') {
            $eess = ($nivel >= 8 && $codEess !== '')
                ? $dbMaestros->query("SELECT cod_est, raz_soc FROM renace WHERE subregion = ? AND red = ? AND microred = ? AND cod_est = ? AND estado = 1 ORDER BY raz_soc", [$codDiresa, $codRed, $codMicro, $codEess])->getResult()
                : $dbMaestros->query("SELECT cod_est, raz_soc FROM renace WHERE subregion = ? AND red = ? AND microred = ? AND estado = 1 ORDER BY raz_soc", [$codDiresa, $codRed, $codMicro])->getResult();
        }

        $nombreEess = $this->getNombre($eess, $codEess, 'cod_est', 'raz_soc');

        // Cambiar para usar Esqueleto_view y pasar la vista como 'pagina'
        $data = [
            'title' => ':: Leptospirosis ::',
            'titulo' => 'Resumen de Casos',
            'page_name' => 'leptospirosis/Resumen_view.php',
            'anios' => $aniosDisponibles,
            'diresas' => $diresas,
            'redes' => $redes,
            'micros' => $micros,
            'eess' => $eess,
            'codDiresa' => $codDiresa,
            'codRed' => $codRed,
            'codMicro' => $codMicro,
            'codEess' => $codEess,
            'nivelUsuario' => $nivel,
            'nombreDiresa' => $nombreDiresa,
            'nombreRed' => $nombreRed,
            'nombreMicro' => $nombreMicro,
            'nombreEess' => $nombreEess
        ];

        return view('plantilla', $data);
    }

    public function descargas()
    {
        if (!tienePermiso('descargar')) {
            return redirect()->to('/leptospirosis/resumen')
                ->with('error', 'No tiene permisos para acceder a las descargas de base de datos.');
        }

        $codDiresa = session('diresa') ?? '';
        $codRed    = session('red') ?? '';
        $codMicro  = session('microred') ?? '';
        $codEess   = session('establec') ?? '';
        $nivel     = (int)(session('nivel') ?? 1);

        $aniosDisponibles = $this->model->getAniosDisponibles();
        if (empty($aniosDisponibles)) {
            $aniosDisponibles = [(object)['anio' => date('Y')]];
        }

        $dbMaestros = Database::connect('maestros');

        $diresas = $dbMaestros->query("SELECT codigo, nombre FROM diresas WHERE estado = 1 ORDER BY nombre")->getResult();
        $redes   = $codDiresa ? $dbMaestros->query("SELECT codigo, nombre FROM redes WHERE subregion = ? AND estado = 1 ORDER BY nombre", [$codDiresa])->getResult() : [];
        $micros  = ($codDiresa && $codRed) ? $dbMaestros->query("SELECT codigo, nombre FROM microred WHERE subregion = ? AND red = ? AND estado = 1 ORDER BY nombre", [$codDiresa, $codRed])->getResult() : [];
        $eess    = ($codDiresa && $codRed && $codMicro)
            ? $dbMaestros->query("SELECT cod_est, raz_soc FROM renace WHERE subregion = ? AND red = ? AND microred = ? AND estado = 1 ORDER BY raz_soc", [$codDiresa, $codRed, $codMicro])->getResult()
            : [];

        $wsConfig = trim((string) (env('WS_URL') ?? ''));
        if ($wsConfig === '' || strtolower($wsConfig) === 'auto') {
            $isHttps = $this->request->isSecure()
                || strtolower($this->request->getHeaderLine('X-Forwarded-Proto')) === 'https';
            $scheme = $isHttps ? 'https' : 'http';
            $host   = $this->request->getUri()->getHost() ?: 'localhost';
            $wsPort = trim((string) (env('WS_PORT') ?: '3002'));
            $wsUrl  = "{$scheme}://{$host}:{$wsPort}";
        } else {
            $wsUrl = $wsConfig;
        }

        $data = [
            'title'        => ':: Leptospirosis ::',
            'titulo'       => 'Descarga de Base de Datos',
            'page_name'    => 'leptospirosis/descargas_view.php',
            'anios'        => $aniosDisponibles,
            'diresas'      => $diresas,
            'redes'        => $redes,
            'micros'       => $micros,
            'eess'         => $eess,
            'codDiresa'    => $codDiresa,
            'codRed'       => $codRed,
            'codMicro'     => $codMicro,
            'codEess'      => $codEess,
            'nivel'        => $nivel,
            'wsUrl'        => $wsUrl,
        ];

        return view('plantilla', $data);
    }

    public function filtrar()
    {
        // Obtener datos de sesión para filtrado por nivel
        $nivel = session('nivel');
        $codDiresa = session('diresa');
        $codRed = session('red');
        $codMicro = session('microred');
        $codEess = session('establec');

        // Preparar filtros según el nivel del usuario
        $filtros = [
            'diresa' => $this->request->getPost('diresa') ?? $codDiresa,
            'red' => $this->request->getPost('red') ?? $codRed,
            'microred' => $this->request->getPost('microred') ?? $codMicro,
            'establecimiento' => $this->request->getPost('establecimiento') ?? $codEess,
            'anio' => $this->request->getPost('anio'),
            'tipo_documento' => $this->request->getPost('tipo_documento'),
            'nro_documento' => $this->request->getPost('dni'),
            'nombres' => $this->request->getPost('nombres'),
            'apellido_paterno' => $this->request->getPost('apellido_paterno'),
            'apellido_materno' => $this->request->getPost('apellido_materno'),
            'nivel_sesion' => $nivel,
            'diresa_sesion' => $codDiresa,
            'eess_sesion' => $codEess,
            'red_sesion' => $codRed,
            'micro_sesion' => $codMicro
        ];

        $pacientes = $this->model->filtrarFichas($filtros);

        if (empty($pacientes)) {
            return view('leptospirosis/Tabla_resumen', ['pacientes' => [], 'sinResultados' => true]);
        }

        return view('leptospirosis/Tabla_resumen', ['pacientes' => $pacientes]);
    }

    // =====================
    // DESCARGAR CSV
    // =====================
    public function descargar()
    {
        // Señal de finalización para el polling del JS (botón spinner)
        $downloadToken = $this->request->getGet('download_token');
        if (!empty($downloadToken) && preg_match('/^download_\d+$/', $downloadToken)) {
            setcookie($downloadToken, 'done', time() + 60, '/');
        }

        if (!tienePermiso('descargar')) {
            return redirect()->to('/leptospirosis/resumen')->with('error', 'No tiene permisos para descargar datos.');
        }
        // Obtener datos de sesión para filtrado por nivel
        $nivel = session('nivel');
        $codDiresa = session('diresa');
        $codRed = session('red');
        $codMicro = session('microred');
        $codEess = session('establec');

        // Preparar filtros desde GET (igual que filtrar pero con getGet)
        $filtros = [
            'diresa' => $this->request->getGet('diresa') ?? $codDiresa,
            'red' => $this->request->getGet('red') ?? $codRed,
            'microred' => $this->request->getGet('microred') ?? $codMicro,
            'establecimiento' => $this->request->getGet('establecimiento') ?? $codEess,
            'anio' => $this->request->getGet('anio'),
            'tipo_documento' => $this->request->getGet('tipo_documento'),
            'nro_documento' => $this->request->getGet('dni'),
            'nombres' => $this->request->getGet('nombres'),
            'apellido_paterno' => $this->request->getGet('apellido_paterno'),
            'apellido_materno' => $this->request->getGet('apellido_materno'),
            'nivel_sesion' => $nivel,
            'diresa_sesion' => $codDiresa,
            'eess_sesion' => $codEess,
            'red_sesion' => $codRed,
            'micro_sesion' => $codMicro
        ];

        // Obtener datos sin límite para exportar todos
        $pacientes = $this->model->filtrarFichas($filtros, 'exportar');

        if (empty($pacientes)) {
            return redirect()->to('/leptospirosis/resumen')->with('error', 'No hay datos para exportar con los filtros seleccionados.');
        }

        $dbLepto = \Config\Database::connect('leptospirosis');
        $dbMaestros = \Config\Database::connect('maestros');

        // Maestros
        $sintomaModel = new \App\Models\leptospirosis\MaeLeptoSintomaModel();
        $sintomasMaestros = $sintomaModel->listarActivos();
        
        // Mapeos de catálogos para nombres descriptivos en vez de códigos
        $dptos = array_column($dbMaestros->query("SELECT ubigeo, nombre FROM departamento")->getResultArray(), 'nombre', 'ubigeo');
        $provs = array_column($dbMaestros->query("SELECT ubigeo, nombre FROM provincia")->getResultArray(), 'nombre', 'ubigeo');
        $dists = array_column($dbMaestros->query("SELECT ubigeo, nombre FROM distrito")->getResultArray(), 'nombre', 'ubigeo');
        $diresasMap = array_column($dbMaestros->query("SELECT codigo, nombre FROM diresas")->getResultArray(), 'nombre', 'codigo');
        $tiposDocMap = array_column($dbMaestros->query("SELECT valor, nombre FROM parametros WHERE idPadre = 4")->getResultArray(), 'nombre', 'valor');
        $etniasMap = array_column($dbMaestros->query("SELECT registroId as valor, nombre FROM etnias")->getResultArray(), 'nombre', 'valor');
        $paisesMap = array_column($dbMaestros->query("SELECT codigo, nombre FROM paises")->getResultArray(), 'nombre', 'codigo');

        // Redes y microredes: códigos NO son únicos globalmente, se usan claves compuestas codigo|subregion
        $redesRaw = $dbMaestros->query("SELECT codigo, subregion, nombre FROM redes")->getResultArray();
        $redesMap = [];
        foreach ($redesRaw as $r) { $redesMap[$r['codigo'] . '|' . $r['subregion']] = $r['nombre']; }

        $microsRaw = $dbMaestros->query("SELECT codigo, red, subregion, nombre FROM microred")->getResultArray();
        $microsMap = [];
        foreach ($microsRaw as $m) { $microsMap[$m['codigo'] . '|' . $m['red'] . '|' . $m['subregion']] = $m['nombre']; }
        
        $estCodes = [];
        foreach($pacientes as $p) {
            if(!empty($p->establecimiento)) $estCodes[] = $p->establecimiento;
            if(!empty($p->lugar_hospitalizacion)) $estCodes[] = $p->lugar_hospitalizacion;
            if(!empty($p->lugar_referencia)) $estCodes[] = $p->lugar_referencia;
            if(!empty($p->lugar_uci)) $estCodes[] = $p->lugar_uci;
            if(!empty($p->lugar_alta)) $estCodes[] = $p->lugar_alta;
            if(!empty($p->lugar_defuncion)) $estCodes[] = $p->lugar_defuncion;
        }
        $estCodes = array_unique(array_filter($estCodes));
        
        $establecimientos = [];
        if (!empty($estCodes)) {
            $chunks = array_chunk($estCodes, 1000);
            foreach($chunks as $chunk) {
                $in = "'" . implode("','", $chunk) . "'";
                $res = $dbMaestros->query("SELECT r.cod_est, r.raz_soc, i.insti_nombre FROM renace r LEFT JOIN institucion i ON r.insti_rn = i.codigo WHERE r.cod_est IN ($in)")->getResultArray();
                foreach($res as $r) {
                    $establecimientos[$r['cod_est']] = $r;
                }
            }
        }

        // Localidad: solo los códigos presentes en los registros (evitar cargar 108k rows)
        $localidadCodes = array_unique(array_filter(array_column($pacientes, 'localidad_residencia')));
        $localidadMap = [];
        if (!empty($localidadCodes)) {
            $in = "'" . implode("','", $localidadCodes) . "'";
            $locRows = $dbMaestros->query("SELECT codloc, nombre FROM localidad WHERE codloc IN ($in)")->getResultArray();
            foreach ($locRows as $l) { $localidadMap[$l['codloc']] = $l['nombre']; }
        }
        $localidadMap['0001'] = $localidadMap['0001'] ?? 'CENTRO POBLADO / CAPITAL DISTRITAL';

        // Fichas IDs y subtablas
        $fichaIds = array_column($pacientes, 'id_ficha');
        
        $sintomasPorFicha = [];
        $muestrasPorFicha = [];
        $pruebasPorFicha = [];
        $tratamientosPorFicha = [];
        $resultadosPorFicha = [];

        if (!empty($fichaIds)) {
            $sf = $dbLepto->table('ficha_lepto_sintoma')->whereIn('id_ficha', $fichaIds)->where('estado', 1)->get()->getResultArray();
            foreach ($sf as $s) $sintomasPorFicha[$s['id_ficha']][] = $s['id_sintoma'];
            
            $mf = $dbLepto->table('ficha_lepto_muestra')->whereIn('id_ficha', $fichaIds)->where('estado', 1)->get()->getResultArray();
            foreach ($mf as $m) $muestrasPorFicha[$m['id_ficha']][] = $m['id_muestra'];
            
            $pf = $dbLepto->table('ficha_lepto_prueba')->whereIn('id_ficha', $fichaIds)->where('estado', 1)->get()->getResultArray();
            foreach ($pf as $p) $pruebasPorFicha[$p['id_ficha']][] = $p['id_prueba'];
            
            $tf = $dbLepto->table('ficha_lepto_tratamiento')->whereIn('id_ficha', $fichaIds)->where('estado', 1)->orderBy('id_tratamiento', 'ASC')->get()->getResultArray();
            foreach ($tf as $t) $tratamientosPorFicha[$t['id_ficha']][] = $t;
            
            $rf = $dbLepto->table('ficha_lepto_resultado')->whereIn('id_ficha', $fichaIds)->orderBy('nro_muestra', 'ASC')->get()->getResultArray();
            foreach ($rf as $r) $resultadosPorFicha[$r['id_ficha']][] = $r;
        }

        // Estructura de columnas
        $columnas = [
            'id_ficha' => 'N° Ficha',
            // TAB 1
            'subsistema_vigilancia' => 'Subsistema Vigilancia',
            // TAB 2
            'fecha_investigacion' => 'Fecha de Atención',
            'fecha_notificacion' => 'Fecha Notificación',
            'diresa' => 'DIRESA (Cód)',
            'red' => 'Red (Cód)',
            'microred' => 'Microred (Cód)',
            'establecimiento' => 'Establecimiento Notificante',
            'institucion_salud' => 'Institución de Salud',
            // TAB 3
            'historia_clinica' => 'Historia Clínica',
            'tipo_documento' => 'Tipo Documento',
            'nro_documento' => 'Nro Documento',
            'apellido_paterno' => 'Apellido Paterno',
            'apellido_materno' => 'Apellido Materno',
            'nombres' => 'Nombres',
            'fecha_nacimiento' => 'Fecha Nacimiento',
            'edad' => 'Edad',
            'tipo_edad' => 'Tipo Edad',
            'sexo' => 'Sexo',
            'etnia' => 'Etnia',
            'gestante' => 'Gestante',
            'ocupacion' => 'Ocupación',
            'tiene_comorbilidad' => 'Tiene Comorbilidad',
            'comorbilidad_especificar' => 'Especificar Comorbilidad',
            'celular_apoderado' => 'Celular del Apoderado',
            'pais_residencia' => 'País Residencia (Cód)',
            'dep_residencia' => 'Dpto Residencia',
            'prov_residencia' => 'Provincia Residencia',
            'dist_residencia' => 'Distrito Residencia',
            'localidad_residencia' => 'Localidad',
            'zona_residencia' => 'Zona Residencia',
        ];

        // TAB 4: Síntomas y Clínica
        $columnas['clasificacion_clinica'] = 'Clasificación Clínica';
        $columnas['signo_alarma_especificar_1'] = 'Signo de alarma - Especificar shock';
        $columnas['signo_alarma_especificar_2'] = 'Signo de alarma - Especificar hemorragia';
        foreach ($sintomasMaestros as $s) {
            $columnas['sint_' . $s['id_sintoma']] = 'Síntoma: ' . $s['descripcion'];
        }

        // TAB 5: Antecedentes
        $columnas['realizo_viaje'] = 'Realizó Viaje (0/1)';
        $columnas['contacto_agua_estancada'] = 'Contacto Agua Estancada (0/1)';
        $columnas['actividades_recreativas'] = 'Actividades Recreativas (0/1)';
        $columnas['visto_roedores'] = 'Visto Roedores (0/1)';
        $columnas['cria_animales'] = 'Cría Animales (0/1)';

        // TAB 7: Laboratorio
        $columnas['muestra_sangre_total'] = 'Muestra: Sangre Total (0/1)';
        $columnas['muestra_suero'] = 'Muestra: Suero (0/1)';
        $columnas['muestra_orina'] = 'Muestra: Orina (0/1)';
        $columnas['muestra_lcr'] = 'Muestra: LCR (0/1)';
        
        $columnas['prueba_cultivo_sangre'] = 'Prueba: Cultivo Sangre (0/1)';
        $columnas['prueba_cultivo_orina'] = 'Prueba: Cultivo Orina (0/1)';
        $columnas['prueba_elisa'] = 'Prueba: ELISA (0/1)';
        $columnas['prueba_mat'] = 'Prueba: MAT (0/1)';
        $columnas['prueba_pcr'] = 'Prueba: PCR (0/1)';

        // Resultados MAT
        for ($m = 1; $m <= 2; $m++) {
            for ($s = 1; $s <= 3; $s++) {
                $columnas["res_m{$m}_serovar{$s}"] = "Muestra $m - Serovar $s";
                $columnas["res_m{$m}_titulo{$s}"] = "Muestra $m - Título $s";
            }
        }

        // TAB 8: Tratamiento
        $columnas['recibio_tratamiento'] = 'Recibió Tratamiento (0/1)';
        for ($t = 1; $t <= 3; $t++) {
            $columnas["trat_{$t}_desc"] = "Tratamiento $t: Descripción";
            $columnas["trat_{$t}_fecha"] = "Tratamiento $t: Fecha";
            $columnas["trat_{$t}_dias"] = "Tratamiento $t: Días";
        }
        $columnas['requirio_dialisis'] = 'Requirió Diálisis (0/1)';

        // TAB 9: Evolución
        $columnas['hospitalizado'] = 'Hospitalizado (0/1)';
        $columnas['fecha_hospitalizacion'] = 'Fecha Hospitalización';
        $columnas['lugar_hospitalizacion'] = 'Lugar Hospitalización';
        $columnas['referido'] = 'Referido (0/1)';
        $columnas['fecha_referencia'] = 'Fecha Referencia';
        $columnas['lugar_referencia'] = 'Lugar Referencia';
        $columnas['ingreso_uci'] = 'Ingreso UCI (0/1)';
        $columnas['fecha_ingreso_uci'] = 'Fecha Ingreso UCI';
        $columnas['alta'] = 'Alta (0/1)';
        $columnas['fecha_alta'] = 'Fecha Alta';
        $columnas['fallecido'] = 'Fallecido (0/1)';
        $columnas['fecha_defuncion'] = 'Fecha Defunción';
        $columnas['causa_muerte'] = 'Causa Muerte';

        $csvData = [];
        $csvData[] = array_values($columnas);

        $subVigMap = ['1' => 'Definición de caso probable', '2' => 'Vigilancia de febriles'];

        $fnSino = function($val) {
            if ($val === null || $val === '') return '';
            return ($val == 1 || $val == '1' || $val === true) ? 'Sí' : 'No';
        };

        foreach ($pacientes as $p) {
            $idF = $p->id_ficha;
            $row = [];
            foreach ($columnas as $colKey => $colLabel) {
                // --- Columnas virtuales (no son campos reales de $p, se resuelven primero) ---
                if ($colKey === 'institucion_salud') {
                    $codEst = $p->establecimiento ?? '';
                    $row[] = isset($establecimientos[$codEst]) ? $establecimientos[$codEst]['insti_nombre'] : '';
                } elseif ($colKey === 'dep_residencia') {
                    $row[] = $dptos[$p->departamento_residencia ?? ''] ?? ($p->departamento_residencia ?? '');
                } elseif ($colKey === 'prov_residencia') {
                    $row[] = $provs[$p->provincia_residencia ?? ''] ?? ($p->provincia_residencia ?? '');
                } elseif ($colKey === 'dist_residencia') {
                    $row[] = $dists[$p->distrito_residencia ?? ''] ?? ($p->distrito_residencia ?? '');
                } elseif (strpos($colKey, 'sint_') === 0) {
                    $idSintoma = str_replace('sint_', '', $colKey);
                    $row[] = (isset($sintomasPorFicha[$idF]) && in_array($idSintoma, $sintomasPorFicha[$idF])) ? 'Sí' : 'No';
                } elseif ($colKey === 'muestra_sangre_total') { $row[] = (isset($muestrasPorFicha[$idF]) && in_array(1, $muestrasPorFicha[$idF])) ? 'Sí' : 'No'; }
                elseif ($colKey === 'muestra_suero') { $row[] = (isset($muestrasPorFicha[$idF]) && in_array(2, $muestrasPorFicha[$idF])) ? 'Sí' : 'No'; }
                elseif ($colKey === 'muestra_orina') { $row[] = (isset($muestrasPorFicha[$idF]) && in_array(3, $muestrasPorFicha[$idF])) ? 'Sí' : 'No'; }
                elseif ($colKey === 'muestra_lcr') { $row[] = (isset($muestrasPorFicha[$idF]) && in_array(5, $muestrasPorFicha[$idF])) ? 'Sí' : 'No'; }
                elseif ($colKey === 'prueba_cultivo_sangre') { $row[] = (isset($pruebasPorFicha[$idF]) && in_array(1, $pruebasPorFicha[$idF])) ? 'Sí' : 'No'; }
                elseif ($colKey === 'prueba_cultivo_orina') { $row[] = (isset($pruebasPorFicha[$idF]) && in_array(2, $pruebasPorFicha[$idF])) ? 'Sí' : 'No'; }
                elseif ($colKey === 'prueba_elisa') { $row[] = (isset($pruebasPorFicha[$idF]) && in_array(3, $pruebasPorFicha[$idF])) ? 'Sí' : 'No'; }
                elseif ($colKey === 'prueba_mat') { $row[] = (isset($pruebasPorFicha[$idF]) && in_array(4, $pruebasPorFicha[$idF])) ? 'Sí' : 'No'; }
                elseif ($colKey === 'prueba_pcr') { $row[] = (isset($pruebasPorFicha[$idF]) && in_array(5, $pruebasPorFicha[$idF])) ? 'Sí' : 'No'; }
                elseif (preg_match('/res_m(\d)_serovar(\d)/', $colKey, $matches)) {
                    $mIdx = $matches[1] - 1; $sIdx = $matches[2];
                    $row[] = isset($resultadosPorFicha[$idF][$mIdx]) ? ($resultadosPorFicha[$idF][$mIdx]['serovar'.$sIdx] ?? '') : '';
                } elseif (preg_match('/res_m(\d)_titulo(\d)/', $colKey, $matches)) {
                    $mIdx = $matches[1] - 1; $sIdx = $matches[2];
                    $row[] = isset($resultadosPorFicha[$idF][$mIdx]) ? ($resultadosPorFicha[$idF][$mIdx]['titulo_serovar'.$sIdx] ?? '') : '';
                } elseif (preg_match('/trat_(\d)_(desc|fecha|dias)/', $colKey, $matches)) {
                    $tIdx = $matches[1] - 1; $tField = $matches[2];
                    if (isset($tratamientosPorFicha[$idF][$tIdx])) {
                        if ($tField === 'desc') $row[] = $tratamientosPorFicha[$idF][$tIdx]['descripcion'] ?? '';
                        if ($tField === 'fecha') $row[] = $tratamientosPorFicha[$idF][$tIdx]['fecha_inicio'] ?? '';
                        if ($tField === 'dias') $row[] = $tratamientosPorFicha[$idF][$tIdx]['dias'] ?? '';
                    } else { $row[] = ''; }
                // --- Columnas reales de $p con traducción de catálogos ---
                } elseif ($colKey === 'establecimiento' || strpos($colKey, 'lugar_') === 0) {
                    $codEst = $p->{$colKey} ?? '';
                    $row[] = isset($establecimientos[$codEst]) ? $establecimientos[$codEst]['raz_soc'] : $codEst;
                } elseif ($colKey === 'diresa') {
                    $row[] = $diresasMap[$p->diresa ?? ''] ?? ($p->diresa ?? '');
                } elseif ($colKey === 'red') {
                    // clave compuesta: codigo|subregion (diresa) — los códigos de red NO son únicos entre regiones
                    $claveRed = ($p->red ?? '') . '|' . ($p->diresa ?? '');
                    $row[] = $redesMap[$claveRed] ?? ($p->red ?? '');
                } elseif ($colKey === 'microred') {
                    // clave compuesta: codigo|red|subregion — los códigos de microred NO son únicos entre redes
                    $claveMicro = ($p->microred ?? '') . '|' . ($p->red ?? '') . '|' . ($p->diresa ?? '');
                    $row[] = $microsMap[$claveMicro] ?? ($p->microred ?? '');
                } elseif ($colKey === 'tipo_documento') {
                    $row[] = $tiposDocMap[$p->tipo_documento ?? ''] ?? ($p->tipo_documento ?? '');
                } elseif ($colKey === 'etnia') {
                    $row[] = $etniasMap[$p->etnia ?? ''] ?? ($p->etnia ?? '');
                } elseif ($colKey === 'pais_residencia') {
                    $row[] = $paisesMap[$p->pais_residencia ?? ''] ?? ($p->pais_residencia ?? '');
                } elseif ($colKey === 'subsistema_vigilancia') {
                    $row[] = $subVigMap[$p->{$colKey} ?? ''] ?? ($p->{$colKey} ?? '');
                } elseif ($colKey === 'sexo') {
                    $row[] = ($p->sexo === 'M') ? 'Masculino' : (($p->sexo === 'F') ? 'Femenino' : ($p->sexo ?? ''));
                } elseif ($colKey === 'tipo_edad') {
                    $mapEdad = ['A' => 'Años', 'M' => 'Meses', 'D' => 'Días'];
                    $row[] = $mapEdad[$p->tipo_edad ?? ''] ?? ($p->tipo_edad ?? '');
                } elseif ($colKey === 'gestante') {
                    $mapGestante = ['S' => 'Sí', 'N' => 'No', 'I' => 'Ignorado'];
                    $row[] = $mapGestante[$p->gestante ?? ''] ?? ($p->gestante ?? '');
                } elseif ($colKey === 'localidad_residencia') {
                    $row[] = $localidadMap[$p->localidad_residencia ?? ''] ?? ($p->localidad_residencia ?? '');
                } elseif ($colKey === 'zona_residencia') {
                    $mapZona = ['U' => 'Urbano', 'R' => 'Rural'];
                    $row[] = $mapZona[$p->zona_residencia ?? ''] ?? ($p->zona_residencia ?? '');
                } elseif (in_array($colKey, ['tiene_comorbilidad', 'realizo_viaje', 'contacto_agua_estancada', 'actividades_recreativas', 'visto_roedores', 'cria_animales', 'recibio_tratamiento', 'requirio_dialisis', 'hospitalizado', 'referido', 'ingreso_uci', 'alta', 'fallecido'])) {
                    $row[] = $fnSino($p->{$colKey} ?? null);
                } else {
                    $row[] = $p->{$colKey} ?? '';
                }
            }
            $csvData[] = $row;
        }

        // Generar contenido CSV
        $output = fopen('php://temp', 'r+');
        foreach ($csvData as $row) {
            fputcsv($output, $row, ';');
        }
        rewind($output);
        $csvContent = stream_get_contents($output);
        fclose($output);

        // Agregar BOM para UTF-8
        $csvContent = "\xEF\xBB\xBF" . $csvContent;

        // Nombre del archivo
        $filename = 'reporte_leptospirosis_' . date('Ymd_His') . '.csv';

        // Señal de finalización para el polling del JS (botón spinner)
        $downloadToken = $this->request->getGet('download_token');
        if (!empty($downloadToken) && preg_match('/^download_\d+$/', $downloadToken)) {
            setcookie($downloadToken, 'done', time() + 60, '/');
        }

        // Enviar respuesta de descarga binaria directamente al navegador
        return $this->response->download($filename, $csvContent);
    }
    // =====================
    // DESCARGAR PDF INDIVIDUAL
    // =====================
    public function pdf($id)
    {
        if (!tienePermiso('descargar')) {
            return redirect()->to('/leptospirosis/resumen')->with('error', 'No tiene permisos para descargar fichas.');
        }

        $dbLepto   = \Config\Database::connect('leptospirosis');
        $dbMaestros = \Config\Database::connect('maestros');

        // Ficha principal
        $ficha = $dbLepto->table('ficha_leptospirosis')->where('id_ficha', $id)->get()->getRowArray();
        if (!$ficha) {
            return redirect()->to('/leptospirosis/resumen')->with('error', 'Ficha no encontrada.');
        }

        // Normalizar fechas vacías
        foreach ($ficha as $k => $v) {
            if ($v === '0000-00-00') $ficha[$k] = '';
        }

        // Completar datos que pertenecen a la notificación base sin permitir que
        // valores vacíos reemplacen lo ya guardado en la ficha.
        if (!empty($ficha['clave'])) {
            $individual = (new \App\Models\Noti_model())->getCasoById($ficha['clave']);
            if ($individual) {
                $origenes = [
                    'dni'=>'nro_documento', 'tipo_doc'=>'tipo_documento', 'apepat'=>'apellido_paterno',
                    'apemat'=>'apellido_materno', 'nombres'=>'nombres', 'sexo'=>'sexo', 'edad'=>'edad',
                    'tipo_edad'=>'tipo_edad', 'etniaproc'=>'etnia', 'direccion'=>'direccion',
                    'num_puerta'=>'num_puerta', 'agrup_rural'=>'agrup_rural', 'tipo_via'=>'tipo_via',
                    'nacionalidad'=>'nacionalidad',
                ];
                foreach ($origenes as $origen => $destino) {
                    if (isset($individual[$origen]) && trim((string)$individual[$origen]) !== '') {
                        $ficha[$destino] = $individual[$origen];
                    }
                }
            }
        }

        // Resolver descripciones antes de imprimir; la vista no debe mostrar códigos.
        $valor = static function ($row, $campo = 'nombre') {
            return is_array($row) ? ($row[$campo] ?? '') : '';
        };
        $ficha['nom_diresa'] = $valor($dbMaestros->table('diresas')->select('nombre')->where('codigo', $ficha['diresa'] ?? '')->get()->getRowArray());
        $ficha['nom_red'] = $valor($dbMaestros->table('redes')->select('nombre')->where('codigo', $ficha['red'] ?? '')->where('subregion', $ficha['diresa'] ?? '')->get()->getRowArray());
        $ficha['nom_microred'] = $valor($dbMaestros->table('microred')->select('nombre')->where('codigo', $ficha['microred'] ?? '')->where('red', $ficha['red'] ?? '')->where('subregion', $ficha['diresa'] ?? '')->get()->getRowArray());

        $establecimiento = [];
        if (!empty($ficha['establecimiento'])) {
            $establecimiento = $dbMaestros->query(
                "SELECT r.cod_est, r.raz_soc, i.insti_nombre FROM renace r LEFT JOIN institucion i ON r.insti_rn = i.codigo WHERE r.cod_est = ?",
                [$ficha['establecimiento']]
            )->getRowArray() ?? [];
        }
        $ficha['nom_eess'] = $establecimiento['raz_soc'] ?? '';
        $ficha['nom_institucion'] = $establecimiento['insti_nombre'] ?? '';

        $resolverIpress = static function ($db, $codigo) {
            if ($codigo === null || trim((string)$codigo) === '') return '';
            $row = $db->table('renace')->select('raz_soc')->where('cod_est', $codigo)->get()->getRowArray();
            return $row['raz_soc'] ?? (string)$codigo;
        };
        foreach (['hospitalizacion', 'referencia', 'uci', 'alta', 'defuncion'] as $destino) {
            $ficha['nom_lugar_' . $destino] = $resolverIpress($dbMaestros, $ficha['lugar_' . $destino] ?? '');
        }

        $parametro = static function ($db, $padre, $codigo) {
            if ($codigo === null || $codigo === '') return '';
            $row = $db->table('parametros')->select('nombre')->where('idPadre', $padre)->where('valor', $codigo)->get()->getRowArray();
            return $row['nombre'] ?? (string)$codigo;
        };
        $pais = static function ($db, $codigo) {
            if ($codigo === null || $codigo === '') return '';
            $row = $db->table('paises')->select('nombre')->where('codigo', $codigo)->get()->getRowArray();
            return $row['nombre'] ?? (string)$codigo;
        };
        $ubigeo = static function ($db, $tabla, $codigo) {
            if ($codigo === null || $codigo === '') return '';
            $row = $db->table($tabla)->select('nombre')->where('ubigeo', $codigo)->get()->getRowArray();
            return $row['nombre'] ?? (string)$codigo;
        };
        $localidad = static function ($db, $codigo) {
            if ($codigo === null || trim((string)$codigo) === '') return '';
            $row = $db->table('localidad')->select('nombre')->where('codloc', $codigo)->get()->getRowArray();
            if ($row && !empty($row['nombre'])) return $row['nombre'];
            if ((string)$codigo === '0001') return 'CENTRO POBLADO / CAPITAL DISTRITAL';
            return (string)$codigo;
        };

        $ficha['nom_tipo_documento'] = $parametro($dbMaestros, 4, $ficha['tipo_documento'] ?? '');
        $ficha['nom_tipo_via'] = $parametro($dbMaestros, 11, $ficha['tipo_via'] ?? '');
        $ficha['nom_agrupamiento'] = $parametro($dbMaestros, 30, $ficha['agrup_rural'] ?? '');
        $ficha['nom_pais_residencia'] = $pais($dbMaestros, $ficha['pais_residencia'] ?? '');
        $ficha['nom_pais_origen'] = $pais($dbMaestros, $ficha['pais_origen'] ?? '');
        $ficha['nom_nacionalidad'] = $pais($dbMaestros, $ficha['nacionalidad'] ?? '');
        $ficha['nom_departamento'] = $ubigeo($dbMaestros, 'departamento', $ficha['departamento_residencia'] ?? '');
        $ficha['nom_provincia'] = $ubigeo($dbMaestros, 'provincia', $ficha['provincia_residencia'] ?? '');
        $ficha['nom_distrito'] = $ubigeo($dbMaestros, 'distrito', $ficha['distrito_residencia'] ?? '');
        $ficha['nom_localidad'] = $localidad($dbMaestros, $ficha['localidad_residencia'] ?? '');
        if ($ficha['nom_localidad'] === (string)($ficha['localidad_residencia'] ?? '') && !empty($individual['localidad'])) {
            $ficha['nom_localidad'] = $individual['localidad'];
        }
        $etnia = $dbMaestros->table('etnias')->select('nombre')->where('registroId', $ficha['etnia'] ?? '')->get()->getRowArray();
        $ficha['nom_etnia'] = $etnia['nombre'] ?? ($ficha['etnia'] ?? '');

        $sintomas = $dbLepto->table('ficha_lepto_sintoma fs')
            ->select('fs.*, ms.descripcion')->join('mae_lepto_sintomas ms', 'ms.id_sintoma = fs.id_sintoma', 'left')
            ->where('fs.id_ficha', $id)->where('fs.estado', 1)->orderBy('ms.id_sintoma')->get()->getResultArray();
        $muestras = $dbLepto->table('ficha_lepto_muestra fm')
            ->select('fm.*, mm.descripcion')->join('mae_lepto_muestra mm', 'mm.id_muestra = fm.id_muestra', 'left')
            ->where('fm.id_ficha', $id)->where('fm.estado', 1)->orderBy('fm.id_ficha_muestra')->get()->getResultArray();
        $pruebas = $dbLepto->table('ficha_lepto_prueba fp')
            ->select('fp.*, mp.descripcion')->join('mae_lepto_prueba mp', 'mp.id_prueba = fp.id_prueba', 'left')
            ->where('fp.id_ficha', $id)->where('fp.estado', 1)->orderBy('fp.id_ficha_prueba')->get()->getResultArray();
        $tratamientos = $dbLepto->table('ficha_lepto_tratamiento')->where('id_ficha', $id)->where('estado', 1)->orderBy('id_tratamiento')->get()->getResultArray();
        $resultados = $dbLepto->table('ficha_lepto_resultado')->where('id_ficha', $id)->orderBy('nro_muestra')->get()->getResultArray();
        $antecedentes = $dbLepto->table('ficha_lepto_antecedente')->where('id_ficha', $id)->where('estado', 1)->orderBy('id_antecedente')->get()->getResultArray();
        foreach ($antecedentes as &$antecedente) {
            $antecedente['nom_pais'] = $pais($dbMaestros, $antecedente['pais'] ?? '');
            $antecedente['nom_departamento'] = $ubigeo($dbMaestros, 'departamento', $antecedente['departamento'] ?? '');
            $antecedente['nom_provincia'] = $ubigeo($dbMaestros, 'provincia', $antecedente['provincia'] ?? '');
            $antecedente['nom_distrito'] = $ubigeo($dbMaestros, 'distrito', $antecedente['distrito'] ?? '');
            $antecedente['nom_localidad'] = $localidad($dbMaestros, $antecedente['localidad'] ?? '');
        }
        unset($antecedente);

        return view('leptospirosis/pdf_ficha', compact(
            'ficha', 'sintomas', 'muestras', 'pruebas', 'tratamientos', 'resultados', 'antecedentes'
        ));
    }

    public function mapper()
    {
        if ((int) session('nivel') !== 1) {
            return redirect()->to('/leptospirosis/resumen')
                ->with('error', 'Acceso restringido: el mapeador de plantilla PDF está habilitado únicamente para el Administrador (Nivel Central).');
        }

        $dbLepto = \Config\Database::connect('leptospirosis');
        $data['maeSintomas'] = $dbLepto->table('mae_lepto_sintomas')->where('estado', '1')->get()->getResultArray();
        $data['maeMuestras'] = $dbLepto->table('mae_lepto_muestra')->where('estado', '1')->get()->getResultArray();
        $data['maePruebas'] = $dbLepto->table('mae_lepto_prueba')->where('estado', '1')->get()->getResultArray();

        return view('leptospirosis/mapper_view', $data);
    }

    public function editar($id)
    {
        if (!tienePermiso('modificar')) {
            return redirect()->to('/leptospirosis/resumen')->with('error', 'No tiene permisos para editar fichas.');
        }

        $dbLepto = \Config\Database::connect('leptospirosis');
        $dbMaestros = \Config\Database::connect('maestros');

        // Buscar ficha principal
        $ficha = $dbLepto->table('ficha_leptospirosis')->where('id_ficha', $id)->get()->getRowArray();

        if (!$ficha) {
            return redirect()->back()->with('error', 'Ficha no encontrada.');
        }

        // Normalizar fechas 0000-00-00 para evitar error en inputs de tipo date
        foreach ($ficha as $key => $value) {
            if ($value === '0000-00-00') {
                $ficha[$key] = '';
            }
        }

        // Datos de sesión
        $codDiresa = session('diresa');
        $codRed = session('red');
        $codMicro = session('microred');
        $codEess = session('establec');
        $nivel = session('nivel');

        // Nombres de la ubicación institucional
        $nombreDiresa = $this->getNombre($dbMaestros->query("SELECT codigo, nombre FROM diresas WHERE codigo = ?", [$codDiresa])->getResult(), $codDiresa);
        $nombreRed = $this->getNombre($dbMaestros->query("SELECT codigo, nombre FROM redes WHERE subregion = ? AND codigo = ?", [$codDiresa, $codRed])->getResult(), $codRed);
        $nombreMicro = $this->getNombre($dbMaestros->query("SELECT codigo, nombre FROM microred WHERE subregion = ? AND red = ? AND codigo = ?", [$codDiresa, $codRed, $codMicro])->getResult(), $codMicro);
        
        $nombreEess = '';
        $institucionEess = '';
        $estCodigo = $ficha['establecimiento'] ?? $codEess;
        if ($estCodigo) {
            $eessRow = $dbMaestros->query("
                SELECT r.raz_soc, i.insti_nombre
                FROM renace r
                LEFT JOIN institucion i ON i.codigo = r.insti_rn
                WHERE r.cod_est = ?
            ", [$estCodigo])->getRow();
            if ($eessRow) {
                $nombreEess = $eessRow->raz_soc;
                $institucionEess = $eessRow->insti_nombre;
            }
        }

        // Fetch selected establishment names for egreso/condition fields to pre-populate in Select2
        $lugarCampos = [
            'lugar_hospitalizacion',
            'lugar_referencia',
            'lugar_uci',
            'lugar_alta',
            'lugar_defuncion'
        ];
        foreach ($lugarCampos as $cam) {
            $codEst = $ficha[$cam] ?? '';
            $ficha[$cam . '_nombre'] = '';
            if (!empty($codEst)) {
                $estName = $dbMaestros->query("SELECT raz_soc FROM renace WHERE cod_est = ?", [$codEst])->getRowArray();
                if ($estName) {
                    $ficha[$cam . '_nombre'] = $estName['raz_soc'];
                } else {
                    $ficha[$cam . '_nombre'] = $codEst; // Fallback
                }
            }
        }

        // Catálogos desde tabla parametros
        $sexos = $dbMaestros->query("SELECT valor, nombre FROM parametros WHERE idPadre = 1 AND estado = 1")->getResult();
        $tiposDocumento = $dbMaestros->query("SELECT valor, nombre FROM parametros WHERE idPadre = 4 AND estado = 1")->getResult();
        $etnias = $dbMaestros->query("SELECT registroId AS valor, nombre FROM etnias ORDER BY nombre")->getResult();
        $agrupamientos = $dbMaestros->query("SELECT valor, nombre FROM parametros WHERE idPadre = 30 AND estado = 1 ORDER BY nombre")->getResult();

        // Tipos de edad hardcodeados
        $tiposEdad = [
            (object)['codigo' => 'A', 'descripcion' => 'Años'],
            (object)['codigo' => 'M', 'descripcion' => 'Meses'],
            (object)['codigo' => 'D', 'descripcion' => 'Días']
        ];

        // Síntomas maestros
        $sintomaModel = new MaeLeptoSintomaModel();
        $sintomasMaestros = $sintomaModel->listarActivos();

        // Síntomas de la ficha
        $sintomasFicha = $dbLepto->table('ficha_lepto_sintoma')
            ->where('id_ficha', $id)
            ->where('estado', 1)
            ->get()->getResultArray();

        // Antecedentes de la ficha
        $antecedentesFicha = $dbLepto->table('ficha_lepto_antecedente')
            ->where('id_ficha', $id)
            ->where('estado', 1)
            ->get()->getResultArray();

        // Cargar nombres de ubigeo para cada antecedente
        foreach ($antecedentesFicha as &$ant) {
            $ant['nombre_departamento'] = '';
            $ant['nombre_provincia'] = '';
            $ant['nombre_distrito'] = '';
            $ant['provincias'] = [];
            $ant['distritos'] = [];
            $ant['localidades'] = [];

            if (!empty($ant['departamento'])) {
                $dep = $dbMaestros->query(
                    "SELECT nombre FROM departamento WHERE ubigeo = ?",
                    [$ant['departamento']]
                )->getRow();
                $ant['nombre_departamento'] = $dep->nombre ?? '';

                // Cargar provincias para este departamento
                $ant['provincias'] = $dbMaestros->query(
                    "SELECT ubigeo, nombre FROM provincia WHERE departamento = ? ORDER BY nombre",
                    [$ant['departamento']]
                )->getResult();
            }

            if (!empty($ant['departamento']) && !empty($ant['provincia'])) {
                $prov = $dbMaestros->query(
                    "SELECT nombre FROM provincia WHERE departamento = ? AND ubigeo = ?",
                    [$ant['departamento'], $ant['provincia']]
                )->getRow();
                $ant['nombre_provincia'] = $prov->nombre ?? '';

                // Cargar distritos para esta provincia
                $ant['distritos'] = $dbMaestros->query(
                    "SELECT ubigeo, nombre FROM distrito WHERE departamento = ? AND provinci = ? ORDER BY nombre",
                    [$ant['departamento'], $ant['provincia']]
                )->getResult();
            }

            if (!empty($ant['departamento']) && !empty($ant['provincia']) && !empty($ant['distrito'])) {
                $dist = $dbMaestros->query(
                    "SELECT nombre FROM distrito WHERE departamento = ? AND provinci = ? AND ubigeo = ?",
                    [$ant['departamento'], $ant['provincia'], $ant['distrito']]
                )->getRow();
                $ant['nombre_distrito'] = $dist->nombre ?? '';

                $ant['localidades'] = $dbMaestros->query(
                    "SELECT codloc, nombre FROM localidad WHERE coddep = ? AND codprov = ? AND ubigeo = ? ORDER BY nombre",
                    [$ant['departamento'], $ant['provincia'], $ant['distrito']]
                )->getResult();
            }
        }
        unset($ant); // Importante: romper referencia

        // Resultados de laboratorio (tab 6)
        $resultadosFicha = $dbLepto->table('ficha_lepto_resultado')
            ->where('id_ficha', $id)
            ->orderBy('nro_muestra', 'asc')
            ->get()->getResultArray();

        // Mergear resultados en el array ficha para la vista
        foreach ($resultadosFicha as $r) {
            $nro = $r['nro_muestra'];
            $ficha['elisa_igm_' . $nro] = $r['elisa_igm'] ?? '';
            $ficha['pcr_' . $nro] = $r['pcr'] ?? '';
            $ficha['mat_' . $nro] = $r['mat'] ?? '';
            $ficha['serovar1_' . $nro] = $r['serovar1'] ?? '';
            $ficha['titulo_serovar1_' . $nro] = $r['titulo_serovar1'] ?? '';
            $ficha['serovar2_' . $nro] = $r['serovar2'] ?? '';
            $ficha['titulo_serovar2_' . $nro] = $r['titulo_serovar2'] ?? '';
            $ficha['serovar3_' . $nro] = $r['serovar3'] ?? '';
            $ficha['titulo_serovar3_' . $nro] = $r['titulo_serovar3'] ?? '';
            $ficha['unidad_lepto_' . $nro] = $r['unidad_lepto'] ?? '';
        }

        // Tratamientos (tab 7)
        $tratamientosFicha = $dbLepto->table('ficha_lepto_tratamiento')
            ->where('id_ficha', $id)
            ->where('estado', 1)
            ->orderBy('id_tratamiento', 'asc')
            ->get()->getResultArray();

        // Mergear tratamientos en el array ficha para la vista (sin depender de id_tratamiento)
        $idx = 1;
        foreach ($tratamientosFicha as $t) {
            if ($idx > 3) break; // Solo hasta 3 tratamientos
            $ficha['tratamiento_' . $idx] = $t['descripcion'] ?? '';
            $ficha['tratamiento_' . $idx . '_dias'] = $t['dias'] ?? '';
            $ficha['tratamiento_' . $idx . '_fecha'] = $t['fecha_inicio'] ?? '';
            $idx++;
        }

        // Muestras (tab 5 - Laboratorio)
        $muestrasFicha = $dbLepto->table('ficha_lepto_muestra')
            ->where('id_ficha', $id)
            ->where('estado', 1)
            ->get()->getResultArray();

        // Mergear muestras en el array ficha para la vista
        $muestrasMap = [
            1 => 'muestra_sangre_total',
            2 => 'muestra_suero',
            3 => 'muestra_orina',
            4 => 'muestra_gota_gruesa',
            5 => 'muestra_lcr',
        ];
        foreach ($muestrasMap as $idMuestra => $field) {
            $ficha[$field] = 0;
        }
        $ficha['fecha_muestra'] = '';
        foreach ($muestrasFicha as $m) {
            $idM = $m['id_muestra'];
            if (isset($muestrasMap[$idM])) {
                $ficha[$muestrasMap[$idM]] = 1;
            }
            if (!empty($m['fecha_muestra']) && $m['fecha_muestra'] !== '0000-00-00') {
                $ficha['fecha_muestra'] = $m['fecha_muestra'];
            }
        }

        // Pruebas (tab 5 - Laboratorio)
        $pruebasFicha = $dbLepto->table('ficha_lepto_prueba')
            ->where('id_ficha', $id)
            ->where('estado', 1)
            ->get()->getResultArray();

        // Mergear pruebas en el array ficha para la vista
        $pruebasMap = [
            1 => 'prueba_cultivo_sangre',
            2 => 'prueba_cultivo_orina',
            3 => 'prueba_elisa',
            4 => 'prueba_mat',
            5 => 'prueba_pcr',
        ];
        foreach ($pruebasMap as $idPrueba => $field) {
            $ficha[$field] = 0;
        }
        foreach ($pruebasFicha as $p) {
            $idP = $p['id_prueba'];
            if (isset($pruebasMap[$idP])) {
                $ficha[$pruebasMap[$idP]] = 1;
            }
        }

        // Antecedentes tipos (maestro) - desde la tabla mae_lepto_antecedente_tipo
        $antecedentesMaestro = $dbLepto->query(
            "SELECT id_tipo_antecedente, descripcion FROM mae_lepto_antecedente_tipo ORDER BY id_tipo_antecedente"
        )->getResult();

        // =========================================================================
        // LÓGICA DE "LIVE MERGE": Traer datos actualizados de la tabla 'individual' (NOTI)
        // =========================================================================
        if (!empty($ficha['clave'])) {
            $notiModel = new \App\Models\Noti_model();
            $datosIndividual = $notiModel->getCasoById($ficha['clave']);
            
            if ($datosIndividual) {
                // Sobrescribimos en el objeto $ficha los campos que pertenecen a NOTI
                // para que la vista siempre muestre la "fuente de verdad" actualizada.
                $ficha['nro_documento'] = $datosIndividual['dni'] ?? $ficha['nro_documento'];
                $ficha['tipo_documento'] = $datosIndividual['tipo_doc'] ?? $ficha['tipo_documento'];
                $ficha['apellido_paterno'] = $datosIndividual['apepat'] ?? $ficha['apellido_paterno'];
                $ficha['apellido_materno'] = $datosIndividual['apemat'] ?? $ficha['apellido_materno'];
                $ficha['nombres'] = $datosIndividual['nombres'] ?? $ficha['nombres'];
                $ficha['sexo'] = $datosIndividual['sexo'] ?? $ficha['sexo'];
                $ficha['edad'] = $datosIndividual['edad'] ?? $ficha['edad'];
                $ficha['tipo_edad'] = $datosIndividual['tipo_edad'] ?? $ficha['tipo_edad'];
                $ficha['etnia'] = $datosIndividual['etniaproc'] ?? $ficha['etnia'];

                // Calcular tiempo_enfermedad en el Live Merge
                $fechaNot = !empty($datosIndividual['fecha_not']) ? substr($datosIndividual['fecha_not'], 0, 10) : null;
                $fechaIni = !empty($datosIndividual['fecha_ini']) ? substr($datosIndividual['fecha_ini'], 0, 10) : null;
                if ($fechaNot && $fechaIni) {
                    $diff = (strtotime($fechaNot) - strtotime($fechaIni)) / 86400;
                    $ficha['tiempo_enfermedad'] = ($diff > 0) ? (int)round($diff) : 0;
                }

                // Mapeo descriptivo para Nacionalidad
                $nac = $datosIndividual['nacionalidad'] ?? '';
                if (!empty($nac)) {
                    $paisRow = $dbMaestros->table('paises')
                        ->select('nombre')
                        ->where('codigo', $nac)
                        ->get()
                        ->getRowArray();
                    $ficha['nom_nacionalidad'] = $paisRow['nombre'] ?? '';
                } else {
                    $ficha['nom_nacionalidad'] = '';
                }

                $ficha['direccion'] = $datosIndividual['direccion'] ?? ($ficha['nombre_via'] ?? '');
                $ficha['num_puerta'] = $datosIndividual['num_puerta'] ?? '';
                $ficha['agrup_rural'] = $datosIndividual['agrup_rural'] ?? '';
                $ficha['tipo_via'] = $datosIndividual['tipo_via'] ?? ($ficha['tipo_via'] ?? '');

                // Datos de Residencia (NOTI)
                // Datos de Residencia (NOTI)
                if (!empty($datosIndividual['ubigeo_dir'])) {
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
                        $ficha['departamento_residencia'] = $locRow['coddep'];
                        $ficha['provincia_residencia'] = $locRow['codprov'];
                        $ficha['distrito_residencia'] = $locRow['coddist'];
                        $ficha['pais_residencia'] = $datosIndividual['paiscod'] ?? '171';
                    }
                }
            }
        }

        // Resolve nom_tipo_via para la vista (idPadre = 11)
        $tipoVia = $ficha['tipo_via'] ?? '';
        $ficha['nom_tipo_via'] = '';
        if (!empty($tipoVia)) {
            $tvRow = $dbMaestros->table('parametros')
                ->select('nombre')
                ->where('idPadre', 11)
                ->where('valor', $tipoVia)
                ->get()
                ->getRowArray();
            $ficha['nom_tipo_via'] = $tvRow['nombre'] ?? '';
        }

        // Recalcular selectores con los datos (posiblemente) actualizados de individual
        $depSel  = $ficha['departamento_residencia'] ?? '';
        $provSel = $ficha['provincia_residencia'] ?? '';
        $distSel = $ficha['distrito_residencia'] ?? '';
        $locSel  = $ficha['localidad_residencia'] ?? '';

        $departamentos = $dbMaestros->query("SELECT ubigeo, nombre FROM departamento ORDER BY nombre")->getResult();

        // Cargar listas dependientes para los selectores de la vista
        $provincias = [];
        if (!empty($depSel)) {
            $provincias = $dbMaestros->query(
                "SELECT ubigeo, nombre FROM provincia WHERE departamento = ? ORDER BY nombre",
                [$depSel]
            )->getResult();
        }

        $distritos = [];
        if (!empty($depSel) && !empty($provSel)) {
            $distritos = $dbMaestros->query(
                "SELECT ubigeo, nombre FROM distrito WHERE departamento = ? AND provinci = ? ORDER BY nombre",
                [$depSel, $provSel]
            )->getResult();
        }

        $localidades = [];
        if (!empty($depSel) && !empty($provSel) && !empty($distSel)) {
            $localidades = $dbMaestros->query(
                "SELECT codloc, nombre FROM localidad WHERE coddep = ? AND codprov = ? AND ubigeo = ? ORDER BY nombre",
                [$depSel, $provSel, $distSel]
            )->getResult();
        }

        // Catálogo de países
        $paises = $dbMaestros->query("SELECT codigo, nombre FROM paises ORDER BY nombre")->getResult();

        // Combinar todos los datos
        $data = [
            'ficha' => $ficha,
            'sintomasMaestros' => $sintomasMaestros,
            'sintomasFicha' => $sintomasFicha,
            'antecedentesMaestro' => $antecedentesMaestro,
            'antecedentesFicha' => $antecedentesFicha,
            'resultadosFicha' => $resultadosFicha,
            'tratamientosFicha' => $tratamientosFicha,
            'sexos' => $sexos,
            'tiposDocumento' => $tiposDocumento,
            'tiposEdad' => $tiposEdad,
            'etnias' => $etnias,
            'agrupamientos' => $agrupamientos,
            'departamentos' => $departamentos,
            'provincias' => $provincias,
            'distritos' => $distritos,
            'localidades' => $localidades,
            'depSel' => $depSel,
            'provSel' => $provSel,
            'distSel' => $distSel,
            'locSel' => $locSel,
            'codDiresa' => $codDiresa,
            'codRed' => $codRed,
            'codMicro' => $codMicro,
            'codEess' => $codEess,
            'nombreDiresa' => $nombreDiresa,
            'nombreRed' => $nombreRed,
            'nombreMicro' => $nombreMicro,
            'nombreEess' => $nombreEess,
            'institucionEess' => $institucionEess,
            'nivelUsuario' => $nivel,
            'paises' => $paises,
            'esPrefill' => !empty($ficha['clave']),
            'datosIndividual' => $datosIndividual ?? null
        ];

        $data['title'] = ':: Leptospirosis ::';
        $data['titulo'] = 'Editar Ficha';
        $data['page_name'] = 'leptospirosis/Editar_view.php';
        return view('plantilla', $data);
    }

    public function guardarEdicion($id)
    {
        if (!tienePermiso('modificar')) {
            return redirect()->to('/leptospirosis/resumen')->with('error', 'No tiene permisos para guardar cambios.');
        }

        $db = \Config\Database::connect('leptospirosis');
        $post = $this->request->getPost();

        // Convertir checks a booleanos
        $checks = [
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

        // =========================================================================
        // LÓGICA DE "LIVE MERGE" AL GUARDAR:
        // No confiamos en lo que venga por POST para campos protegidos (NOTI).
        // Consultamos la tabla 'individual' antes de procesar el UPDATE.
        // =========================================================================
        $fichaOriginal = $db->table('ficha_leptospirosis')->where('id_ficha', $id)->get()->getRowArray();
        $clave = $fichaOriginal['clave'] ?? null;
        $datosNoti = [];

        if ($clave) {
            $notiModel = new \App\Models\Noti_model();
            $datosNoti = $notiModel->getCasoById($clave);

            if ($datosNoti && !empty($datosNoti['ubigeo_dir'])) {
                $dbMaestros = \Config\Database::connect('maestros');
                $locRow = $dbMaestros->table('distrito dist')
                    ->select('
                        dist.departamento as coddep, d.nombre as nomdep,
                        dist.provinci as codprov, p.nombre as nomprov,
                        dist.ubigeo as coddist, dist.nombre as nomdist
                    ')
                    ->join('departamento d', 'd.ubigeo = dist.departamento', 'inner')
                    ->join('provincia p', 'p.ubigeo = dist.provinci', 'inner')
                    ->where('dist.ubigeo', $datosNoti['ubigeo_dir'])
                    ->get()
                    ->getRowArray();
                if ($locRow) {
                    $datosNoti = array_merge($datosNoti, $locRow);
                }
            }
        }

        // Validar si signos de shock (42) y hemorragia (43) están seleccionados para guardar sus especificaciones
        $sintomasRecibidos = !empty($post['sintomas']) && is_array($post['sintomas']) ? array_column($post['sintomas'], 'id_sintoma') : [];
        $tieneShock = in_array(42, $sintomasRecibidos) || in_array('42', $sintomasRecibidos);
        $tieneHemo  = in_array(43, $sintomasRecibidos) || in_array('43', $sintomasRecibidos);
        $signoShock = $tieneShock ? (($v = trim((string)($post['signo_alarma_especificar_1'] ?? ''))) !== '' ? $v : null) : null;
        $signoHemo  = $tieneHemo  ? (($v = trim((string)($post['signo_alarma_especificar_2'] ?? ''))) !== '' ? $v : null) : null;

        // Preparar datos de la ficha
        $dataFicha = [
            'nro_ficha'           => $post['nro_ficha'] ?? ($fichaOriginal['nro_ficha'] ?? null),
            'subsistema_vigilancia' => $post['subsistema_vigilancia'] ?? ($fichaOriginal['subsistema_vigilancia'] ?? 1),
            'fecha_notificacion'  => $datosNoti['fecha_not'] ?? ($post['fecha_notificacion'] ?? $fichaOriginal['fecha_notificacion']),
            'fecha_investigacion' => !empty($post['fecha_investigacion']) ? substr((string)$post['fecha_investigacion'], 0, 10) : ($fichaOriginal['fecha_investigacion'] ?? null),

            // Campos de 'individual' (Snapshot protegido)
            'tipo_documento'      => $datosNoti['tipo_doc'] ?? ($post['tipo_documento'] ?? $fichaOriginal['tipo_documento']),
            'nro_documento'       => $datosNoti['dni'] ?? ($post['nro_documento'] ?? $fichaOriginal['nro_documento']),
            'fecha_nacimiento'    => !empty($post['fecha_nacimiento']) ? $post['fecha_nacimiento'] : ($fichaOriginal['fecha_nacimiento'] ?? null),
            'apellido_paterno'    => $datosNoti['apepat'] ?? ($post['apellido_paterno'] ?? $fichaOriginal['apellido_paterno']),
            'apellido_materno'    => $datosNoti['apemat'] ?? ($post['apellido_materno'] ?? $fichaOriginal['apellido_materno']),
            'nombres'             => $datosNoti['nombres'] ?? ($post['nombres'] ?? $fichaOriginal['nombres']),
            'sexo'                => $datosNoti['sexo'] ?? ($post['sexo'] ?? $fichaOriginal['sexo']),
            'edad'                => $datosNoti['edad'] ?? ($post['edad'] ?? $fichaOriginal['edad']),
            'tipo_edad'           => $datosNoti['tipo_edad'] ?? ($post['tipo_edad'] ?? $fichaOriginal['tipo_edad']),
            'etnia'               => $datosNoti['etniaproc'] ?? ($post['etnia'] ?? $fichaOriginal['etnia']),
            'gestante'            => $post['gestante'] ?? ($fichaOriginal['gestante'] ?? null),

            // Ubicación de Noti (Snapshot protegido)
            'pais_residencia'         => $datosNoti['paiscod'] ?? ($post['pais_residencia'] ?? $fichaOriginal['pais_residencia']),
            'departamento_residencia' => $datosNoti['coddep'] ?? ($post['departamento_residencia'] ?? $fichaOriginal['departamento_residencia']),
            'provincia_residencia'    => $datosNoti['codprov'] ?? ($post['provincia_residencia'] ?? $fichaOriginal['provincia_residencia']),
            'distrito_residencia'     => $datosNoti['coddist'] ?? ($post['distrito_residencia'] ?? $fichaOriginal['distrito_residencia']),
            'localidad_residencia'    => $post['localidad_residencia'] ?? $fichaOriginal['localidad_residencia'],

            // Campos de procedencia detallados (Snapshot protegido)
            'zona_residencia'          => $datosNoti['zona'] ?? ($post['zona_residencia'] ?? $fichaOriginal['zona_residencia']),
            'tipo_via'                 => $datosNoti['tipo_via'] ?? ($post['tipo_via'] ?? $fichaOriginal['tipo_via']),
            'nombre_via'               => $datosNoti['direccion'] ?? ($post['nombre_via'] ?? $fichaOriginal['nombre_via']),
            'agrupamiento'             => $datosNoti['nombre_agrup'] ?? ($post['agrupamiento'] ?? $fichaOriginal['agrupamiento']),
            'manzana'                  => $datosNoti['manzana'] ?? ($post['manzana'] ?? $fichaOriginal['manzana']),
            'lote'                     => $datosNoti['lote'] ?? ($post['lote'] ?? $fichaOriginal['lote']),
            'interior'                 => $datosNoti['interior'] ?? ($post['interior'] ?? $fichaOriginal['interior']),
            'kilometro'                => $datosNoti['kilometro'] ?? ($post['kilometro'] ?? $fichaOriginal['kilometro']),
            'block'                    => $datosNoti['block'] ?? ($post['block'] ?? $fichaOriginal['block']),
            'referencia'               => $post['referencia'] ?? ($fichaOriginal['referencia'] ?? null),
            'longitud'                 => $datosNoti['longitud'] ?? ($post['longitud'] ?? $fichaOriginal['longitud']),
            'latitud'                  => $datosNoti['latitud'] ?? ($post['latitud'] ?? $fichaOriginal['latitud']),

            // Campos editables en Leptospirosis
            'historia_clinica'    => $datosNoti['hc'] ?? ($post['nro_historia_clinica'] ?? $fichaOriginal['historia_clinica']),
            'telefono'            => $post['telefono_paciente'] ?? ($datosNoti['telefono'] ?? $fichaOriginal['telefono']),
            'ocupacion'           => $post['ocupacion'] ?? ($datosNoti['ocupacion'] ?? $fichaOriginal['ocupacion']),
            'tiene_comorbilidad'  => $post['tiene_comorbilidad'] ?? ($fichaOriginal['tiene_comorbilidad'] ?? null),
            'comorbilidad_especificar' => $post['comorbilidad_especificar'] ?? ($fichaOriginal['comorbilidad_especificar'] ?? null),
            'vinculo_apoderado'   => $post['vinculo_apoderado'] ?? ($fichaOriginal['vinculo_apoderado'] ?? null),
            'nombre_apoderado'    => $post['nombre_apoderado'] ?? ($fichaOriginal['nombre_apoderado'] ?? null),
            'celular_apoderado'   => array_key_exists('celular_apoderado', $post)
                ? (($valor = trim((string)$post['celular_apoderado'])) !== '' ? $valor : null)
                : ($fichaOriginal['celular_apoderado'] ?? null),
            'altitud'             => $post['altitud'] ?? ($fichaOriginal['altitud'] ?? null),

            'ingreso_otro_pais'   => $post['ingreso_desde_otro_pais'] ?? ($fichaOriginal['ingreso_otro_pais'] ?? 0),
            'pais_origen'         => $post['pais_origen'] ?? ($fichaOriginal['pais_origen'] ?? null),
            'fecha_ingreso_pais'  => $post['fecha_ingreso_pais'] ?? ($fichaOriginal['fecha_ingreso_pais'] ?? null),

            'fecha_inicio_sintomas' => $datosNoti['fecha_ini'] ?? ($post['fecha_inicio_sintomas'] ?? $fichaOriginal['fecha_inicio_sintomas']),
            'tiempo_enfermedad'     => $post['tiempo_enfermedad'] ?? ($fichaOriginal['tiempo_enfermedad'] ?? null),
            'forma_inicio'          => $post['forma_inicio'] ?? ($fichaOriginal['forma_inicio'] ?? null),
            'clasificacion_clinica' => (!empty($signoShock) || !empty($signoHemo))
                ? 'MODERADA_SEVERA'
                : ($post['clasificacion_clinica'] ?? ($fichaOriginal['clasificacion_clinica'] ?? null)),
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

            'fecha_muestra_1'       => $post['fecha_muestra_1'] ?? ($fichaOriginal['fecha_muestra_1'] ?? null),
            'fecha_muestra_2'       => $post['fecha_muestra_2'] ?? ($fichaOriginal['fecha_muestra_2'] ?? null),

            'hemograma'          => $post['hemograma'] ?? ($fichaOriginal['hemograma'] ?? null),
            'recuento_plaquetas' => $post['recuento_plaquetas'] ?? ($fichaOriginal['recuento_plaquetas'] ?? null),
            'hto'                => $post['hto'] ?? ($fichaOriginal['hto'] ?? null),
            'proteinas_orina'    => $post['proteinas_orina'] ?? ($fichaOriginal['proteinas_orina'] ?? null),

            'hospitalizado'         => (!empty($datosNoti['fecha_hos']) && substr($datosNoti['fecha_hos'], 0, 10) !== '0000-00-00') ? 1 : ($post['hospitalizado'] ?? 0),
            'fecha_hospitalizacion' => (!empty($datosNoti['fecha_hos']) && substr($datosNoti['fecha_hos'], 0, 10) !== '0000-00-00') ? substr($datosNoti['fecha_hos'], 0, 10) : (!empty($post['fecha_hospitalizacion']) ? $post['fecha_hospitalizacion'] : null),
            'tiempo_hospitalizacion' => $post['tiempo_hospitalizacion'] ?? ($fichaOriginal['tiempo_hospitalizacion'] ?? null),
            'lugar_hospitalizacion' => !empty($post['lugar_hospitalizacion']) ? $post['lugar_hospitalizacion'] : ($fichaOriginal['lugar_hospitalizacion'] ?? null),
            'referido'             => $post['referido'] ?? ($fichaOriginal['referido'] ?? 0),
            'fecha_referencia'      => !empty($post['fecha_referencia']) ? $post['fecha_referencia'] : ($fichaOriginal['fecha_referencia'] ?? null),
            'lugar_referencia'      => $post['lugar_referencia'] ?? ($fichaOriginal['lugar_referencia'] ?? null),
            'ingreso_uci'          => $post['ingreso_uci'] ?? ($fichaOriginal['ingreso_uci'] ?? 0),
            'fecha_ingreso_uci'     => !empty($post['fecha_ingreso_uci']) ? $post['fecha_ingreso_uci'] : ($fichaOriginal['fecha_ingreso_uci'] ?? null),
            'lugar_uci'             => $post['lugar_uci'] ?? ($fichaOriginal['lugar_uci'] ?? null),
            'alta'                 => $post['alta'] ?? ($fichaOriginal['alta'] ?? 0),
            'fecha_alta'            => !empty($post['fecha_alta']) ? $post['fecha_alta'] : ($fichaOriginal['fecha_alta'] ?? null),
            'lugar_alta'            => $post['lugar_alta'] ?? ($fichaOriginal['lugar_alta'] ?? null),
            'fallecido'            => $post['fallecido'] ?? ($fichaOriginal['fallecido'] ?? 0),
            'fecha_defuncion'       => !empty($post['fecha_defuncion']) ? $post['fecha_defuncion'] : ($fichaOriginal['fecha_defuncion'] ?? null),
            'lugar_defuncion'       => $post['lugar_defuncion'] ?? ($fichaOriginal['lugar_defuncion'] ?? null),
            'causa_muerte'          => $post['causa_muerte'] ?? ($fichaOriginal['causa_muerte'] ?? null),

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

            'muestra_previa'          => $post['muestra_previa'] ?? 0,
            'fecha_muestra_previa'   => $post['fecha_muestra_previa'] ?? null,
            'resultado_laboratorio'  => $post['resultado_laboratorio'] ?? null,
            'prueba_resultado'       => $post['prueba_resultado'] ?? null,
            'otras_pruebas_muestra'  => $post['otras_pruebas_muestra'] ?? null,
            'otras_pruebas_laboratorio' => $post['otras_pruebas_laboratorio'] ?? null,

            'recibio_tratamiento'    => $post['recibio_tratamiento'] ?? 0,

            'resultado_gota_gruesa'     => $post['resultado_gota_gruesa'] ?? ($fichaOriginal['resultado_gota_gruesa'] ?? null),
            'resultado_lcr'             => $post['resultado_lcr'] ?? ($fichaOriginal['resultado_lcr'] ?? null),
            'responsable_nombre'        => $post['responsable_nombre'] ?? ($fichaOriginal['responsable_nombre'] ?? null),
            'responsable_cargo'         => $post['responsable_cargo'] ?? ($fichaOriginal['responsable_cargo'] ?? null),
            'responsable_celular'       => $post['responsable_celular'] ?? ($fichaOriginal['responsable_celular'] ?? null),

            'observaciones'            => $post['observaciones'] ?? null,
        ];

        // Iniciar transacción
        try {

        $db->transStart();

        // Actualizar ficha
        $db->table('ficha_leptospirosis')->where('id_ficha', $id)->update($dataFicha);

        // Obtener síntomas existentes de esta ficha
        $sintomasExistentes = $db->table('ficha_lepto_sintoma')
            ->where('id_ficha', $id)
            ->get()->getResultArray();

        // Mapear id_sintoma real
        $mapSintomas = [];
        foreach ($sintomasExistentes as $s) {
            $mapSintomas[$s['id_sintoma']] = $s['id_sintoma'];
        }

        // Actualizar/crear síntomas
        if (!empty($post['sintomas']) && is_array($post['sintomas'])) {
            foreach ($post['sintomas'] as $s) {
                $idSintoma = $s['id_sintoma'] ?? null;
                if (empty($idSintoma)) continue;

                if (isset($mapSintomas[$idSintoma])) {
                    // Ya existe, actualizar
                    $db->table('ficha_lepto_sintoma')
                        ->where('id_ficha', $id)
                        ->where('id_sintoma', $idSintoma)
                        ->update([
                            'eval_1' => $s['eval1'] ?? 0,
                            'eval_2' => $s['eval2'] ?? 0,
                            'otro_sintoma' => isset($s['otro_sintoma']) ? $s['otro_sintoma'] : null,
                            'estado' => 1,
                        ]);
                } else {
                    // No existe, insertar
                    $db->table('ficha_lepto_sintoma')->insert([
                        'id_ficha'   => $id,
                        'id_sintoma' => $idSintoma,
                        'eval_1'     => $s['eval1'] ?? 0,
                        'eval_2'     => $s['eval2'] ?? 0,
                        'otro_sintoma' => isset($s['otro_sintoma']) ? $s['otro_sintoma'] : null,
                        'estado'     => 1,
                    ]);
                }
            }
        }

        // Eliminar síntomas que ya no están seleccionados
        if (!empty($post['sintomas']) && is_array($post['sintomas'])) {
            $sintomasEnviados = array_column($post['sintomas'], 'id_sintoma');
            foreach ($sintomasExistentes as $s) {
                if (!in_array($s['id_sintoma'], $sintomasEnviados)) {
                    $db->table('ficha_lepto_sintoma')
                        ->where('id_ficha', $id)
                        ->where('id_sintoma', $s['id_sintoma'])
                        ->delete();
                }
            }
        } else {
            // Si no hay síntomas, eliminar todos los existentes
            $db->table('ficha_lepto_sintoma')->where('id_ficha', $id)->delete();
        }

        // Obtener antecedentes existentes de esta ficha
        $antecedentesExistentes = $db->table('ficha_lepto_antecedente')
            ->where('id_ficha', $id)
            ->get()->getResultArray();

        // Mapear id_antecedente_tipo real
        $mapAntecedentes = [];
        foreach ($antecedentesExistentes as $a) {
            $mapAntecedentes[$a['id_antecedente_tipo']] = $a['id_antecedente_tipo'];
        }

        // Actualizar/crear antecedentes
        if (!empty($post['antecedente']) && is_array($post['antecedente'])) {
            foreach ($post['antecedente'] as $i => $a) {
                if (empty($a['pais']) && empty($a['fecha']) && empty($a['distrito']) && empty($a['departamento'])) continue;

                $tipoId = ((int) $i) + 1;

                if (isset($mapAntecedentes[$tipoId])) {
                    // Ya existe, actualizar
                    $db->table('ficha_lepto_antecedente')
                        ->where('id_ficha', $id)
                        ->where('id_antecedente_tipo', $tipoId)
                        ->update([
                            'pais'                => $a['pais'] ?? null,
                            'fecha'               => $a['fecha'] ?? null,
                            'departamento'        => $a['departamento'] ?? null,
                            'provincia'           => $a['provincia'] ?? null,
                            'distrito'            => $a['distrito'] ?? null,
                            'localidad'           => $a['localidad'] ?? null,
                            'dias_permanencia'    => $a['dias'] ?? null,
                            'estado'              => 1
                        ]);
                } else {
                    // No existe, insertar
                    $db->table('ficha_lepto_antecedente')->insert([
                        'id_ficha'            => $id,
                        'id_antecedente_tipo' => $tipoId,
                        'pais'                => $a['pais'] ?? null,
                        'fecha'               => $a['fecha'] ?? null,
                        'departamento'        => $a['departamento'] ?? null,
                        'provincia'           => $a['provincia'] ?? null,
                        'distrito'            => $a['distrito'] ?? null,
                        'localidad'           => $a['localidad'] ?? null,
                        'dias_permanencia'    => $a['dias'] ?? null,
                        'estado'              => 1
                    ]);
                }
            }
        }

        // Obtener muestras existentes de esta ficha
        $muestrasExistentes = $db->table('ficha_lepto_muestra')
            ->where('id_ficha', $id)
            ->get()->getResultArray();

        // Mapear id_muestra real
        $mapMuestras = [];
        foreach ($muestrasExistentes as $m) {
            $mapMuestras[$m['id_muestra']] = $m['id_muestra'];
        }

        // Actualizar/crear muestras
        $fechaMuestra = $post['fecha_muestra'] ?? null;
        $muestrasMap = [
            1 => 'muestra_sangre_total',
            2 => 'muestra_suero',
            3 => 'muestra_orina',
            4 => 'muestra_gota_gruesa',
            5 => 'muestra_lcr',
        ];
        foreach ($muestrasMap as $idMuestra => $field) {
            if (!empty($post[$field])) {
                if (isset($mapMuestras[$idMuestra])) {
                    // Ya existe, actualizar
                    $db->table('ficha_lepto_muestra')
                        ->where('id_ficha', $id)
                        ->where('id_muestra', $idMuestra)
                        ->update([
                            'fecha_muestra' => $fechaMuestra,
                            'estado'        => 1,
                        ]);
                } else {
                    // No existe, insertar
                    $db->table('ficha_lepto_muestra')->insert([
                        'id_ficha'      => $id,
                        'id_muestra'    => $idMuestra,
                        'fecha_muestra' => $fechaMuestra,
                        'estado'        => 1,
                    ]);
                }
            } elseif (isset($mapMuestras[$idMuestra])) {
                // Está desmarcado, eliminar
                $db->table('ficha_lepto_muestra')
                    ->where('id_ficha', $id)
                    ->where('id_muestra', $idMuestra)
                    ->delete();
            }
        }

        // Obtener pruebas existentes de esta ficha
        $pruebasExistentes = $db->table('ficha_lepto_prueba')
            ->where('id_ficha', $id)
            ->get()->getResultArray();

        // Mapear id_prueba real
        $mapPruebas = [];
        foreach ($pruebasExistentes as $p) {
            $mapPruebas[$p['id_prueba']] = $p['id_prueba'];
        }

        // Actualizar/crear pruebas
        $pruebasMap = [
            1 => 'prueba_cultivo_sangre',
            2 => 'prueba_cultivo_orina',
            3 => 'prueba_elisa',
            4 => 'prueba_mat',
            5 => 'prueba_pcr',
        ];
        foreach ($pruebasMap as $idPrueba => $field) {
            if (!empty($post[$field])) {
                if (isset($mapPruebas[$idPrueba])) {
                    // Ya existe, actualizar
                    $db->table('ficha_lepto_prueba')
                        ->where('id_ficha', $id)
                        ->where('id_prueba', $idPrueba)
                        ->update(['estado' => 1]);
                } else {
                    // No existe, insertar
                    $db->table('ficha_lepto_prueba')->insert([
                        'id_ficha'    => $id,
                        'id_prueba'   => $idPrueba,
                        'estado'      => 1,
                    ]);
                }
            } elseif (isset($mapPruebas[$idPrueba])) {
                // Está desmarcado, eliminar
                $db->table('ficha_lepto_prueba')
                    ->where('id_ficha', $id)
                    ->where('id_prueba', $idPrueba)
                    ->delete();
            }
        }

        // Obtener resultados existentes de esta ficha
        $resultadosExistentes = $db->table('ficha_lepto_resultado')
            ->where('id_ficha', $id)
            ->get()->getResultArray();

        // Mapear nro_muestra real
        $mapResultados = [];
        foreach ($resultadosExistentes as $r) {
            $mapResultados[$r['nro_muestra']] = $r['nro_muestra'];
        }

        // Actualizar/crear resultados (muestra 1 y 2)
        for ($nroMuestra = 1; $nroMuestra <= 2; $nroMuestra++) {
            $resultadoData = [
                'elisa_igm' => $post['elisa_igm_' . $nroMuestra] ?? null,
                'pcr' => $post['pcr_' . $nroMuestra] ?? null,
                'mat' => $post['mat_' . $nroMuestra] ?? null,
                'serovar1' => $post['serovar1_' . $nroMuestra] ?? null,
                'titulo_serovar1' => $post['titulo_serovar1_' . $nroMuestra] ?? null,
                'serovar2' => $post['serovar2_' . $nroMuestra] ?? null,
                'titulo_serovar2' => $post['titulo_serovar2_' . $nroMuestra] ?? null,
                'serovar3' => $post['serovar3_' . $nroMuestra] ?? null,
                'titulo_serovar3' => $post['titulo_serovar3_' . $nroMuestra] ?? null,
                'unidad_lepto' => $post['unidad_lepto_' . $nroMuestra] ?? null,
            ];

            // Verificar si hay datos
            $hayDatos = false;
            foreach ($resultadoData as $v) {
                if (!empty($v)) {
                    $hayDatos = true;
                    break;
                }
            }

            if ($hayDatos) {
                if (isset($mapResultados[$nroMuestra])) {
                    // Ya existe, actualizar
                    $db->table('ficha_lepto_resultado')
                        ->where('id_ficha', $id)
                        ->where('nro_muestra', $nroMuestra)
                        ->update($resultadoData);
                } else {
                    // No existe, insertar
                    $row = array_merge([
                        'id_ficha'   => $id,
                        'nro_muestra' => $nroMuestra,
                    ], $resultadoData);
                    $db->table('ficha_lepto_resultado')->insert($row);
                }
            } elseif (isset($mapResultados[$nroMuestra])) {
                // Está vacío, eliminar
                $db->table('ficha_lepto_resultado')
                    ->where('id_ficha', $id)
                    ->where('nro_muestra', $nroMuestra)
                    ->delete();
            }
        }

        // Obtener todos los tratamientos existentes de esta ficha
        $tratamientosExistentes = $db->table('ficha_lepto_tratamiento')
            ->where('id_ficha', $id)
            ->get()->getResultArray();

        // Mapear id_tratamiento real para cada posición (1, 2, 3)
        $mapTratamientos = [];
        $idx = 1;
        foreach ($tratamientosExistentes as $t) {
            if ($idx <= 3) {
                $mapTratamientos[$idx] = $t['id_tratamiento'];
                $idx++;
            }
        }

        // Actualizar tratamientos existentes
        for ($i = 1; $i <= 3; $i++) {
            $desc = $post['tratamiento_' . $i] ?? null;
            $dias = $post['tratamiento_' . $i . '_dias'] ?? null;
            $fecha = $post['tratamiento_' . $i . '_fecha'] ?? null;

            // Si ya existe un tratamiento en esta posición, actualizar
            if (isset($mapTratamientos[$i])) {
                $idTratamientoReal = $mapTratamientos[$i];

                if (!empty($desc)) {
                    // Actualizar registro existente
                    $data = [
                        'descripcion'  => $desc,
                        'dias'         => !empty($dias) ? $dias : null,
                        'fecha_inicio' => !empty($fecha) ? $fecha : null,
                    ];
                    $db->table('ficha_lepto_tratamiento')
                        ->where('id_tratamiento', $idTratamientoReal)
                        ->update($data);
                } else {
                    // Si está vacío, eliminar el registro
                    $db->table('ficha_lepto_tratamiento')
                        ->where('id_tratamiento', $idTratamientoReal)
                        ->delete();
                }
            } elseif (!empty($desc)) {
                // No existe tratamiento en esta posición, crear nuevo
                $data = [
                    'id_ficha'        => $id,
                    'descripcion'     => $desc,
                    'dias'            => !empty($dias) ? $dias : null,
                    'fecha_inicio'    => !empty($fecha) ? $fecha : null,
                    'estado'          => 1,
                ];
                $db->table('ficha_lepto_tratamiento')->insert($data);
            }
        }

        // Finalizar transacción
        $db->transComplete();

        if ($db->transStatus() === false) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Error al guardar los cambios en la base de datos.'
            ]);
        }

        } catch (\Throwable $e) {
            $db->transRollback();
            log_message('error', '[ResumenController::guardarEdicion] Excepción inesperada (ficha=' . $id . '): '
                . $e->getMessage() . ' | Archivo: ' . $e->getFile() . ':' . $e->getLine());
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Error inesperado al guardar los cambios: ' . $e->getMessage()
            ]);
        }

        // Auditoría (LOG DE ARCHIVO)
        log_request(
            'INFO',
            session('usuario') ?? 'SYSTEM',
            'EDITAR',
            'Leptospirosis',
            'Ficha ID ' . $id . ' editada correctamente.'
        );

        return $this->response->setJSON([
            'status'  => 'success',
            'message' => 'La ficha N° ' . $id . ' ha sido actualizada correctamente.'
        ]);
    }

    // =====================
    // ENDPOINTS AJAX CATÁLOGOS
    // =====================
    public function provinciasPorDepartamento()
    {
        $dbMaestros = \Config\Database::connect('maestros');
        $dep = $this->request->getGet('departamento');
        $provincias = [];
        if ($dep) {
            $provincias = $dbMaestros->query(
                "SELECT ubigeo, nombre FROM provincia WHERE departamento = ? ORDER BY nombre",
                [$dep]
            )->getResult();
        }
        return $this->response->setJSON($provincias);
    }

    public function distritosPorProvincia()
    {
        $dbMaestros = \Config\Database::connect('maestros');
        $dep = $this->request->getGet('departamento');
        $prov = $this->request->getGet('provincia');
        $distritos = [];
        if ($dep && $prov) {
            $distritos = $dbMaestros->query(
                "SELECT ubigeo, nombre FROM distrito WHERE departamento = ? AND provinci = ? ORDER BY nombre",
                [$dep, $prov]
            )->getResult();
        }
        return $this->response->setJSON($distritos);
    }

    public function localidadesPorDistrito()
    {
        $dbMaestros = \Config\Database::connect('maestros');
        $dist = $this->request->getGet('distrito');
        $localidades = [];
        if ($dist) {
            $localidades = $dbMaestros->query(
                "SELECT ubigeo, nombre FROM localidad WHERE distrito = ? ORDER BY nombre",
                [$dist]
            )->getResult();
        }
        return $this->response->setJSON($localidades);
    }

    private function getNombre($result, $codigo, $colCod = 'codigo', $colNom = 'nombre')
    {
        foreach ($result as $r) {
            if (isset($r->$colCod) && $r->$colCod == $codigo) {
                return $r->$colNom;
            }
        }
        return '';
    }

    // ==================================================
    // ELIMINACIÓN LÓGICA DE FICHA
    // ==================================================
    public function eliminar($id)
    {
        if (!tienePermiso('eliminar')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'No tiene permisos para eliminar fichas.'
            ]);
        }

        $db = \Config\Database::connect('leptospirosis');

        // Verificar que la ficha existe y obtener la clave para revertir en individual
        $ficha = $db->table('ficha_leptospirosis')
            ->select('id_ficha, clave')
            ->where('id_ficha', $id)
            ->get()->getRowArray();

        if (!$ficha) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Ficha no encontrada.'
            ]);
        }

        try {
            $db->transStart();

            // Eliminación lógica: estado = 0 en todas las tablas relacionadas
            $db->table('ficha_leptospirosis')->where('id_ficha', $id)->update(['estado' => 0]);
            $db->table('ficha_lepto_sintoma')->where('id_ficha', $id)->update(['estado' => 0]);
            $db->table('ficha_lepto_antecedente')->where('id_ficha', $id)->update(['estado' => 0]);
            $db->table('ficha_lepto_muestra')->where('id_ficha', $id)->update(['estado' => 0]);
            $db->table('ficha_lepto_prueba')->where('id_ficha', $id)->update(['estado' => 0]);
            $db->table('ficha_lepto_resultado')->where('id_ficha', $id)->update(['estado' => 0]);
            $db->table('ficha_lepto_tratamiento')->where('id_ficha', $id)->update(['estado' => 0]);

            // Revertir verifica en individual: el caso vuelve a la lista de notificados
            if (!empty($ficha['clave'])) {
                $dbIndividual = \Config\Database::connect('individual');
                $dbIndividual->table('individual')
                    ->where('clave', $ficha['clave'])
                    ->update(['verifica' => 0]);
            }

            $db->transComplete();

            if ($db->transStatus() === false) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Error al eliminar la ficha.'
                ]);
            }
        } catch (\Throwable $e) {
            $db->transRollback();
            log_message('error', '[ResumenController::eliminar] Error al eliminar ficha ' . $id . ': ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error inesperado al eliminar la ficha: ' . $e->getMessage()
            ]);
        }

        log_request(
            'INFO',
            session('usuario') ?? 'SYSTEM',
            'ELIMINAR',
            'Leptospirosis',
            'Ficha ID ' . $id . ' eliminada correctamente (lógica).'
        );

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Ficha eliminada correctamente. El caso regresó a la lista de notificados.'
        ]);
    }

    // ------------------------------------------------------
    // POST /leptospirosis/encolar-exportacion (AJAX)
    // ------------------------------------------------------
    public function encolarExportacion(): \CodeIgniter\HTTP\ResponseInterface
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403)->setJSON(['error' => 'Acceso no permitido']);
        }

        $filtros = [
            'diresa'          => trim($this->request->getPost('diresa')          ?? ''),
            'red'             => trim($this->request->getPost('red')             ?? ''),
            'microred'        => trim($this->request->getPost('microred')        ?? ''),
            'establecimiento' => trim($this->request->getPost('establecimiento') ?? ''),
            'ano'             => trim($this->request->getPost('ano')             ?? ''),
            'base'            => 'leptospirosis',
        ];
        $labels = [
            'diresaTxt'   => trim($this->request->getPost('diresaTxt')   ?? ''),
            'redTxt'      => trim($this->request->getPost('redTxt')      ?? ''),
            'microredTxt' => trim($this->request->getPost('microredTxt') ?? ''),
            'eessTxt'     => trim($this->request->getPost('eessTxt')     ?? ''),
            'baseTxt'     => trim($this->request->getPost('baseTxt')     ?? 'Leptospirosis'),
        ];

        // Forzar filtros según nivel de sesión
        $session = session();
        $nivel   = (int)($session->get('nivel') ?? 1);
        if ($nivel >= 5) { $filtros['diresa']          = $session->get('diresa') ?? ''; }
        if ($nivel >= 6) { $filtros['red']             = $session->get('red') ?? ''; }
        if ($nivel >= 7) { $filtros['microred']        = $session->get('microred') ?? ''; }
        if ($nivel >= 8) { $filtros['establecimiento'] = $session->get('establec') ?? ''; }

        // UUID v4
        $jobId = sprintf(
            '%04x%04x-%04x-%04x-%04x-%04x%04x%04x',
            mt_rand(0, 0xffff), mt_rand(0, 0xffff),
            mt_rand(0, 0xffff),
            mt_rand(0, 0x0fff) | 0x4000,
            mt_rand(0, 0x3fff) | 0x8000,
            mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff)
        );

        $now = date('Y-m-d H:i:s');

        // Redis
        try {
            $redis = new \Redis();
            $redis->connect(env('REDIS_HOST', 'redis-leptospirosis'), 6379);
            $redis->hMSet("job:{$jobId}", [
                'status'       => 'queued',
                'progress'     => 0,
                'total'        => 0,
                'processed'    => 0,
                'filters'      => json_encode($filtros),
                'labels'       => json_encode($labels),
                'filename'     => '',
                'error'        => '',
                'created_at'   => $now,
                'started_at'   => '',
                'completed_at' => '',
            ]);
            $redis->expire("job:{$jobId}", 86400);
            $redis->close();
        } catch (\Throwable $e) {
            return $this->response->setJSON(['success' => false, 'mensaje' => 'Error Redis: ' . $e->getMessage()]);
        }

        // RabbitMQ
        try {
            $conn = new \AMQPConnection([
                'host'     => env('RABBITMQ_HOST', 'rabbitmq-leptospirosis'),
                'port'     => 5672,
                'login'    => 'guest',
                'password' => 'guest',
                'vhost'    => '/',
            ]);
            $conn->connect();
            $channel = new \AMQPChannel($conn);

            $queue = new \AMQPQueue($channel);
            $queue->setName('export_jobs');
            $queue->setFlags(AMQP_DURABLE);
            $queue->declareQueue();

            $exchange = new \AMQPExchange($channel);
            $exchange->setName('');
            $exchange->publish(
                json_encode(['job_id' => $jobId, 'base' => 'leptospirosis', 'filtros' => $filtros, 'labels' => $labels]),
                'export_jobs',
                AMQP_NOPARAM,
                ['delivery_mode' => AMQP_DURABLE, 'content_type' => 'application/json']
            );
            $conn->disconnect();
        } catch (\Throwable $e) {
            return $this->response->setJSON(['success' => false, 'mensaje' => 'Error AMQP: ' . $e->getMessage()]);
        }

        return $this->response->setJSON([
            'success'    => true,
            'job_id'     => $jobId,
            'status'     => 'queued',
            'created_at' => $now,
        ]);
    }

    public function estadoTrabajo(string $jobId): \CodeIgniter\HTTP\ResponseInterface
    {
        if (!preg_match('/^[0-9a-f\-]{36}$/i', $jobId)) {
            return $this->response->setStatusCode(400)->setJSON(['error' => 'ID de trabajo inválido']);
        }

        try {
            $redis = new \Redis();
            $redis->connect(env('REDIS_HOST', 'redis-leptospirosis'), 6379);
            $data = $redis->hGetAll("job:{$jobId}");
            $redis->close();

            if (empty($data)) {
                return $this->response->setStatusCode(404)->setJSON(['error' => 'Trabajo no encontrado o expirado']);
            }

            return $this->response->setJSON([
                'success' => true,
                'job_id'  => $jobId,
                'data'    => array_merge($data, ['job_id' => $jobId]),
            ]);
        } catch (\Throwable $e) {
            return $this->response->setJSON(['success' => false, 'mensaje' => $e->getMessage()]);
        }
    }

    public function descargarExportacion(string $jobId): \CodeIgniter\HTTP\ResponseInterface
    {
        if (!preg_match('/^[0-9a-f\-]{36}$/i', $jobId)) {
            return $this->response->setStatusCode(400)->setJSON(['error' => 'ID inválido']);
        }

        try {
            $redis = new \Redis();
            $redis->connect(env('REDIS_HOST', 'redis-leptospirosis'), 6379);
            $data = $redis->hGetAll("job:{$jobId}");
            $redis->close();
        } catch (\Throwable $e) {
            return $this->response->setStatusCode(500)->setJSON(['error' => $e->getMessage()]);
        }

        if (empty($data) || ($data['status'] ?? '') !== 'completed') {
            return $this->response->setStatusCode(404)->setJSON(['error' => 'Archivo no disponible']);
        }

        $filename = $data['filename'] ?? '';
        $path     = WRITEPATH . 'exports/' . $filename;

        if (!$filename || !file_exists($path)) {
            return $this->response->setStatusCode(404)->setJSON(['error' => 'Archivo no encontrado en disco']);
        }

        $ext         = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        $contentType = match ($ext) {
            'zip'   => 'application/zip',
            'csv'   => 'text/csv; charset=UTF-8',
            default => 'application/octet-stream',
        };

        return $this->response
            ->setHeader('Content-Type', $contentType)
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setHeader('Content-Length', (string) filesize($path))
            ->setHeader('Cache-Control', 'no-cache, no-store')
            ->setHeader('X-Total-Records', (string)($data['processed'] ?? 0))
            ->setHeader('Access-Control-Expose-Headers', 'X-Total-Records')
            ->setBody((string) file_get_contents($path));
    }
}
