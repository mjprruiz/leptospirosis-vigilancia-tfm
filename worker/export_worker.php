<?php
/**
 * Worker Especializado: Exportación Asíncrona de Fichas de Leptospirosis (TFM)
 * Consume trabajos de RabbitMQ, procesa por lotes desde MariaDB,
 * actualiza estado y progreso en Redis, y publica eventos a WebSocket.
 */
declare(strict_types=1);

$DB_HOST     = getenv('DB_HOST')       ?: 'mariadb-leptospirosis';
$DB_NAME     = getenv('DB_NAME')       ?: 'zoonoticas';
$DB_USER     = getenv('DB_USER')       ?: 'root';
$DB_PASS     = getenv('DB_PASS')       ?: 'password';
$AMQP_HOST   = getenv('RABBITMQ_HOST') ?: 'rabbitmq-leptospirosis';
$REDIS_HOST  = getenv('REDIS_HOST')    ?: 'redis-leptospirosis';
$EXPORTS_DIR = getenv('EXPORTS_DIR')   ?: '/exports';

const BATCH_SIZE  = 500;
const QUEUE_NAME  = 'export_jobs';
const JOB_TTL     = 86400;   // 24 horas en Redis
const PUB_CHANNEL = 'job_progress';

echo "[worker-lepto] Iniciando Worker de Leptospirosis...\n";
echo "[worker-lepto] Conectando a MariaDB ({$DB_HOST}), RabbitMQ ({$AMQP_HOST}) y Redis ({$REDIS_HOST})...\n";

function conectarAMQP(string $host): AMQPConnection
{
    $maxReintentos = 20;
    for ($i = 1; $i <= $maxReintentos; $i++) {
        try {
            $conn = new AMQPConnection([
                'host'     => $host,
                'port'     => 5672,
                'login'    => 'guest',
                'password' => 'guest',
                'vhost'    => '/',
            ]);
            $conn->connect();
            echo "[worker-lepto] Conectado exitosamente a RabbitMQ\n";
            return $conn;
        } catch (Throwable $e) {
            $wait = min(30, $i * 3);
            echo "[worker-lepto] RabbitMQ aún no disponible (intento {$i}/{$maxReintentos}). Reintentando en {$wait}s...\n";
            sleep($wait);
        }
    }
    echo "[worker-lepto] Error fatal: No se pudo conectar a RabbitMQ.\n";
    exit(1);
}

function setState(Redis $redis, string $jobId, array $fields): void
{
    $redis->hMSet("job:{$jobId}", $fields);
    $redis->expire("job:{$jobId}", JOB_TTL);

    $full = $redis->hGetAll("job:{$jobId}");
    $redis->publish(PUB_CHANNEL, json_encode(array_merge($full, ['job_id' => $jobId])));
}

function procesarJobLeptospirosis(
    array  $payload,
    string $DB_HOST, string $DB_NAME, string $DB_USER, string $DB_PASS,
    string $REDIS_HOST, string $EXPORTS_DIR
): void {
    $jobId   = $payload['job_id']  ?? null;
    $filtros = $payload['filtros'] ?? [];

    if (!$jobId) {
        echo "[worker-lepto] Mensaje ignorado: sin job_id.\n";
        return;
    }

    echo "[worker-lepto] Procesando Job Leptospirosis: {$jobId}\n";

    // Conexión Redis
    $redis = new Redis();
    try {
        $redis->connect($REDIS_HOST, 6379);
    } catch (Throwable $e) {
        echo "[worker-lepto] Error de conexión Redis: " . $e->getMessage() . "\n";
        throw $e;
    }

    setState($redis, $jobId, [
        'status'     => 'processing',
        'started_at' => date('Y-m-d H:i:s'),
        'progress'   => 0,
    ]);

    // Conexión PDO
    try {
        $pdo = new PDO(
            "mysql:host={$DB_HOST};dbname={$DB_NAME};charset=utf8mb4",
            $DB_USER, $DB_PASS,
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );
    } catch (Throwable $e) {
        setState($redis, $jobId, ['status' => 'error', 'error' => 'DB: ' . $e->getMessage()]);
        $redis->close();
        return;
    }

    // Cargar catálogos maestros para enriquecer el CSV (mostrar descripciones, no códigos)
    $dptosMap    = [];
    $provsMap    = [];
    $distsMap    = [];
    $locsMap     = [];
    $diresasMap  = [];
    $redesMap    = [];
    $microsMap   = [];
    $eessMap     = [];
    $tiposDocMap = [];
    $sexosMap    = [];
    $etniasMap   = [];
    $paisesMap   = [];
    $sintomasMaestros = [];

    try {
        foreach ($pdo->query("SELECT ubigeo, nombre FROM maestros.departamento")->fetchAll(PDO::FETCH_ASSOC) as $r) { $dptosMap[$r['ubigeo']] = $r['nombre']; }
        foreach ($pdo->query("SELECT ubigeo, nombre FROM maestros.provincia")->fetchAll(PDO::FETCH_ASSOC) as $r) { $provsMap[$r['ubigeo']] = $r['nombre']; }
        foreach ($pdo->query("SELECT ubigeo, nombre FROM maestros.distrito")->fetchAll(PDO::FETCH_ASSOC) as $r) { $distsMap[$r['ubigeo']] = $r['nombre']; }
        foreach ($pdo->query("SELECT codloc, nombre FROM maestros.localidad")->fetchAll(PDO::FETCH_ASSOC) as $r) { $locsMap[$r['codloc']] = $r['nombre']; }
        $locsMap['0001'] = $locsMap['0001'] ?? 'CENTRO POBLADO / CAPITAL DISTRITAL';
        foreach ($pdo->query("SELECT codigo, nombre FROM maestros.diresas")->fetchAll(PDO::FETCH_ASSOC) as $r) { $diresasMap[$r['codigo']] = $r['nombre']; }
        foreach ($pdo->query("SELECT subregion, codigo, nombre FROM maestros.redes")->fetchAll(PDO::FETCH_ASSOC) as $r) {
            $redesMap["{$r['subregion']}|{$r['codigo']}"] = $r['nombre'];
            $redesMap[$r['codigo']] = $redesMap[$r['codigo']] ?? $r['nombre'];
        }
        foreach ($pdo->query("SELECT subregion, red, codigo, nombre FROM maestros.microred")->fetchAll(PDO::FETCH_ASSOC) as $r) {
            $microsMap["{$r['subregion']}|{$r['red']}|{$r['codigo']}"] = $r['nombre'];
            $microsMap[$r['codigo']] = $microsMap[$r['codigo']] ?? $r['nombre'];
        }
        foreach ($pdo->query("SELECT cod_est, raz_soc FROM maestros.renace")->fetchAll(PDO::FETCH_ASSOC) as $r) {
            $eessMap[$r['cod_est']] = $r['raz_soc'];
            $eessMap[ltrim($r['cod_est'], '0')] = $r['raz_soc'];
        }
        foreach ($pdo->query("SELECT valor, nombre FROM maestros.parametros WHERE idPadre = 4")->fetchAll(PDO::FETCH_ASSOC) as $r) { $tiposDocMap[$r['valor']] = $r['nombre']; }
        foreach ($pdo->query("SELECT valor, nombre FROM maestros.parametros WHERE idPadre = 1")->fetchAll(PDO::FETCH_ASSOC) as $r) { $sexosMap[$r['valor']] = $r['nombre']; }
        foreach ($pdo->query("SELECT registroId as valor, nombre FROM maestros.etnias")->fetchAll(PDO::FETCH_ASSOC) as $r) { $etniasMap[$r['valor']] = $r['nombre']; }
        foreach ($pdo->query("SELECT codigo, nombre FROM maestros.paises")->fetchAll(PDO::FETCH_ASSOC) as $r) { $paisesMap[$r['codigo']] = $r['nombre']; }
        $sintomasMaestros = $pdo->query("SELECT id_sintoma, descripcion FROM mae_lepto_sintomas WHERE estado = 1")->fetchAll(PDO::FETCH_ASSOC);
    } catch (Throwable $e) {
        echo "[worker-lepto] Advertencia al precargar catálogos: " . $e->getMessage() . "\n";
    }

    // Construcción de filtros dinámicos
    $where = ['f.estado = 1'];
    $params = [];

    if (!empty($filtros['diresa']))          { $where[] = 'f.diresa = ?';          $params[] = $filtros['diresa']; }
    if (!empty($filtros['red']))             { $where[] = 'f.red = ?';             $params[] = $filtros['red']; }
    if (!empty($filtros['microred']))        { $where[] = 'f.microred = ?';        $params[] = $filtros['microred']; }
    if (!empty($filtros['establecimiento'])) { $where[] = 'f.establecimiento = ?'; $params[] = $filtros['establecimiento']; }
    if (!empty($filtros['ano']))             { $where[] = 'YEAR(f.fecha_notificacion) = ?'; $params[] = $filtros['ano']; }

    $whereSQL = 'WHERE ' . implode(' AND ', $where);

    try {
        $st = $pdo->prepare("SELECT COUNT(*) AS total, COALESCE(MAX(f.id_ficha), 0) AS max_id FROM ficha_leptospirosis f {$whereSQL}");
        $st->execute($params);
        $meta  = $st->fetch(PDO::FETCH_ASSOC);
        $total = (int) ($meta['total'] ?? 0);
        $maxId = (int) ($meta['max_id'] ?? 0);
    } catch (Throwable $e) {
        setState($redis, $jobId, ['status' => 'error', 'error' => 'COUNT: ' . $e->getMessage()]);
        $redis->close();
        return;
    }

    if ($total === 0) {
        setState($redis, $jobId, [
            'status'       => 'no_data',
            'progress'     => 100,
            'total'        => 0,
            'processed'    => 0,
            'filename'     => '',
            'error'        => '',
            'completed_at' => date('Y-m-d H:i:s')
        ]);
        echo "[worker-lepto] Job {$jobId}: sin registros para los filtros seleccionados.\n";
        $redis->close();
        return;
    }

    setState($redis, $jobId, ['total' => $total, 'processed' => 0, 'progress' => 0]);

    if (!is_dir($EXPORTS_DIR)) {
        mkdir($EXPORTS_DIR, 0755, true);
    }

    $filename = "fichas_leptospirosis_{$jobId}.csv";
    $filepath = "{$EXPORTS_DIR}/{$filename}";
    $fh = fopen($filepath, 'w');

    if (!$fh) {
        setState($redis, $jobId, ['status' => 'error', 'error' => 'No se pudo crear archivo en disco']);
        $redis->close();
        return;
    }

    fwrite($fh, "\xEF\xBB\xBF"); // UTF-8 BOM para apertura nativa en Microsoft Excel

    // Cabeceras de columnas del reporte epidemiológico
    $columnas = [
        'id_ficha' => 'N° Ficha',
        'subsistema_vigilancia' => 'Subsistema Vigilancia',
        'diresa' => 'DIRESA',
        'red' => 'Red',
        'microred' => 'Microred',
        'establecimiento' => 'Establecimiento',
        'fecha_notificacion' => 'Fecha Notificación',
        'fecha_investigacion' => 'Fecha Investigación',
        'tipo_documento' => 'Tipo Documento',
        'nro_documento' => 'N° Documento',
        'nombres_completos' => 'Apellidos y Nombres',
        'sexo' => 'Sexo',
        'edad' => 'Edad',
        'departamento_res' => 'Dpto. Residencia',
        'provincia_res' => 'Prov. Residencia',
        'distrito_res' => 'Dist. Residencia',
        'localidad_res' => 'Localidad Residencia',
        'fecha_inicio_sintomas' => 'Fecha Inicio Síntomas',
        'tiempo_enfermedad' => 'Tiempo Enfermedad (días)',
        'clasificacion_clinica' => 'Clasificación Clínica',
        'contacto_agua' => 'Contacto Agua Estancada',
        'actividad_recreativa' => 'Actividad Recreativa',
        'visto_roedores' => 'Avistamiento Roedores',
        'cria_animales' => 'Crianza Animales',
        'hospitalizado' => 'Hospitalizado',
        'ingreso_uci' => 'Ingreso UCI',
        'condicion_egreso' => 'Condición Egreso',
        'fecha_registro' => 'Fecha Registro'
    ];

    fputcsv($fh, array_values($columnas), ';');

    // Paginación por cursor (keyset pagination) con punto de corte (snapshot max_id):
    // evita duplicados o saltos si se insertan fichas nuevas durante la descarga y escala en O(1) por lote.
    $selectSQL = "
        SELECT f.*
        FROM ficha_leptospirosis f
        {$whereSQL} AND f.id_ficha > ? AND f.id_ficha <= ?
        ORDER BY f.id_ficha ASC
        LIMIT ?
    ";

    $fnSino = function($val) {
        if ($val === null || $val === '') return '';
        return ($val == 1 || $val == '1' || $val === true) ? 'Sí' : 'No';
    };

    $processed = 0;
    $lastId    = 0;
    $errorMsg  = null;

    while ($lastId < $maxId) {
        try {
            $st = $pdo->prepare($selectSQL);
            $i = 1;
            foreach ($params as $p) { $st->bindValue($i++, $p); }
            $st->bindValue($i++, $lastId, PDO::PARAM_INT);
            $st->bindValue($i++, $maxId, PDO::PARAM_INT);
            $st->bindValue($i++, BATCH_SIZE, PDO::PARAM_INT);
            $st->execute();
            $filas = $st->fetchAll(PDO::FETCH_ASSOC);
        } catch (Throwable $e) {
            $errorMsg = 'SELECT lote: ' . $e->getMessage();
            break;
        }

        if (empty($filas)) break;

        foreach ($filas as $f) {
            $codDiresa = trim((string)($f['diresa'] ?? ''));
            $codRed    = trim((string)($f['red'] ?? ''));
            $codMicro  = trim((string)($f['microred'] ?? ''));
            $codEess   = trim((string)($f['establecimiento'] ?? ''));

            $nomDpto   = $dptosMap[$f['departamento_residencia']] ?? $f['departamento_residencia'];
            $nomProv   = $provsMap[$f['provincia_residencia']]    ?? $f['provincia_residencia'];
            $nomDist   = $distsMap[$f['distrito_residencia']]     ?? $f['distrito_residencia'];
            $codLoc    = trim((string)($f['localidad_residencia'] ?? ''));
            $nomLoc    = $locsMap[$codLoc] ?? $codLoc;
            $nomDiresa = $diresasMap[$codDiresa] ?? $codDiresa;
            $nomRed    = $redesMap["{$codDiresa}|{$codRed}"] ?? $redesMap[$codRed] ?? $codRed;
            $nomMicro  = $microsMap["{$codDiresa}|{$codRed}|{$codMicro}"] ?? $microsMap[$codMicro] ?? $codMicro;
            $nomEess   = $eessMap[$codEess] ?? $eessMap[ltrim($codEess, '0')] ?? $codEess;

            $nomSexo   = $sexosMap[$f['sexo'] ?? ''] ?? (($f['sexo'] ?? '') === 'M' ? 'MASCULINO' : (($f['sexo'] ?? '') === 'F' ? 'FEMENINO' : ($f['sexo'] ?? '')));
            $tipoEdadTxt = match ($f['tipo_edad'] ?? 'A') {
                'A' => 'Años',
                'M' => 'Meses',
                'D' => 'Días',
                default => (string)($f['tipo_edad'] ?? '')
            };
            $clasifTxt = match ($f['clasificacion_clinica'] ?? '') {
                'LEVE'            => 'Leptospirosis leve',
                'MODERADA_SEVERA' => 'Leptospirosis grave',
                default           => (string)($f['clasificacion_clinica'] ?? '')
            };

            $filaCSV = [
                $f['id_ficha'],
                ($f['subsistema_vigilancia'] == 2) ? 'Vigilancia de Febriles' : 'Definición de Caso Probable',
                $nomDiresa,
                $nomRed,
                $nomMicro,
                $nomEess,
                $f['fecha_notificacion'],
                $f['fecha_investigacion'],
                $tiposDocMap[$f['tipo_documento']] ?? $f['tipo_documento'],
                $f['nro_documento'],
                trim("{$f['apellido_paterno']} {$f['apellido_materno']} {$f['nombres']}"),
                $nomSexo,
                trim("{$f['edad']} {$tipoEdadTxt}"),
                $nomDpto,
                $nomProv,
                $nomDist,
                $nomLoc,
                $f['fecha_inicio_sintomas'],
                $f['tiempo_enfermedad'],
                $clasifTxt,
                $fnSino($f['contacto_agua_estancada']),
                $fnSino($f['actividades_recreativas']),
                $fnSino($f['visto_roedores']),
                $fnSino($f['cria_animales']),
                $fnSino($f['hospitalizado']),
                $fnSino($f['ingreso_uci']),
                $f['condicion_egreso'] ?: 'VIVO',
                $f['fecha_registro']
            ];

            fputcsv($fh, $filaCSV, ';');
            $processed++;
        }

        $lastId   = (int) end($filas)['id_ficha'];
        $progreso = (int) min(90, round(($processed / max(1, $total)) * 90)); // 90% para compresión final
        setState($redis, $jobId, ['progress' => $progreso, 'processed' => $processed]);
    }

    fclose($fh);

    if ($errorMsg) {
        setState($redis, $jobId, ['status' => 'error', 'error' => $errorMsg]);
    } else {
        // Empaquetar a ZIP comprimido
        $zipFilename = "fichas_leptospirosis_{$jobId}.zip";
        $zipFilepath = "{$EXPORTS_DIR}/{$zipFilename}";
        $finalFilename = $zipFilename;

        $zip = new ZipArchive();
        if ($zip->open($zipFilepath, ZipArchive::CREATE | ZipArchive::OVERWRITE) === true) {
            $csvInside = 'fichas_leptospirosis_' . date('Ymd_His') . '.csv';
            $zip->addFile($filepath, $csvInside);
            $zip->close();
            @unlink($filepath);
        } else {
            $finalFilename = $filename;
        }

        setState($redis, $jobId, [
            'status'       => 'completed',
            'progress'     => 100,
            'processed'    => $processed,
            'filename'     => $finalFilename,
            'completed_at' => date('Y-m-d H:i:s'),
            'error'        => '',
        ]);
        echo "[worker-lepto] Job Leptospirosis completado: {$jobId} -> {$finalFilename} ({$processed} registros)\n";
    }

    $redis->close();
}

// Bucle principal de escucha en RabbitMQ
$amqpConn = conectarAMQP($AMQP_HOST);
$channel  = new AMQPChannel($amqpConn);

$queue = new AMQPQueue($channel);
$queue->setName(QUEUE_NAME);
$queue->setFlags(AMQP_DURABLE);
$queue->declareQueue();

$channel->qos(0, 1, false);

echo "[worker-lepto] Escuchando activamente la cola: " . QUEUE_NAME . "\n";

$queue->consume(function (AMQPEnvelope $msg, AMQPQueue $q) use (
    $DB_HOST, $DB_NAME, $DB_USER, $DB_PASS, $REDIS_HOST, $EXPORTS_DIR
) {
    try {
        $payload = json_decode($msg->getBody(), true);
        procesarJobLeptospirosis($payload, $DB_HOST, $DB_NAME, $DB_USER, $DB_PASS, $REDIS_HOST, $EXPORTS_DIR);
        $q->ack($msg->getDeliveryTag());
    } catch (Throwable $e) {
        echo "[worker-lepto] Error en ejecución de mensaje: " . $e->getMessage() . "\n";
        $q->nack($msg->getDeliveryTag(), AMQP_REQUEUE);
    }
});
