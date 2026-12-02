<?php

if (!function_exists('log_request')) {
    /**
     * Registra auditoría e historial del sistema en archivos log locales.
     *
     * @param string $level Nivel de log (INFO, WARNING, ERROR, etc.)
     * @param string|int $user_id ID o username del usuario
     * @param string $action_type Tipo de acción (LOGIN, CONSULTA, GUARDAR, EDITAR, ELIMINAR, etc.)
     * @param string $application_module Módulo de la aplicación (Leptospirosis, etc.)
     * @param string $status_message Mensaje de estado descriptivo
     * @return bool
     */
    function log_request($level, $user_id, $action_type, $application_module, $status_message) {
        $key = 'ga(9RA^58^W!';
        $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? 'UNKNOWN';

        $ip_address = 'UNKNOWN';
        if (isset($_SERVER['HTTP_CLIENT_IP'])) {
            $ip_address = $_SERVER['HTTP_CLIENT_IP'];
        } elseif (isset($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            $ip_address = $_SERVER['HTTP_X_FORWARDED_FOR'];
        } elseif (isset($_SERVER['HTTP_X_FORWARDED'])) {
            $ip_address = $_SERVER['HTTP_X_FORWARDED'];
        } elseif (isset($_SERVER['HTTP_FORWARDED_FOR'])) {
            $ip_address = $_SERVER['HTTP_FORWARDED_FOR'];
        } elseif (isset($_SERVER['HTTP_FORWARDED'])) {
            $ip_address = $_SERVER['HTTP_FORWARDED'];
        } elseif (isset($_SERVER['REMOTE_ADDR'])) {
            $ip_address = $_SERVER['REMOTE_ADDR'];
        }

        $referrer = $_SERVER['HTTP_REFERER'] ?? 'Direct Access';
        $endpoint = $_SERVER['REQUEST_URI'] ?? 'UNKNOWN';
        $method   = $_SERVER['REQUEST_METHOD'] ?? 'UNKNOWN';

        // Captura automática de datos enviados en la solicitud (GET, POST o JSON)
        $request = \Config\Services::request();
        $payloadData = $request->getPost();
        if (empty($payloadData)) {
            $payloadData = $request->getJSON(true) ?: $request->getGet();
        }

        $request_payload = '';
        if (!empty($payloadData)) {
            $request_payload = encrypt_data(json_encode($payloadData, JSON_UNESCAPED_UNICODE), $key);
        }

        // Directorio de los logs (Soporta Windows/Desarrollo y Linux/Producción)
        $log_dir = '/tmp/auditoria';
        if (DIRECTORY_SEPARATOR === '\\') {
            $log_dir = WRITEPATH . 'logs/auditoria';
        }

        if (!file_exists($log_dir)) {
            @mkdir($log_dir, 0777, true);
        }

        if (!file_exists($log_dir) || !is_writable($log_dir)) {
            error_log("Error: No es posible escribir en " . $log_dir);
            return false;
        }

        // Nombre del archivo basado en la fecha actual
        $log_file = $log_dir . '/log_' . date('Y-m-d') . '.log';

        // Estructura del log en JSON
        $log_entry = [
            "log_id"             => uniqid('log_', true),
            "timestamp"          => date('Y-m-d\TH:i:s'),
            "level"              => $level,
            "user_id"            => $user_id,
            "user_agent"         => $user_agent,
            "ip_address"         => $ip_address,
            "referrer"           => $referrer,
            "endpoint"           => $endpoint,
            "method"             => $method,
            "request_payload"    => $request_payload,
            "action_type"        => $action_type,
            "application_module" => $application_module,
            "status_message"     => $status_message
        ];

        $log_line = json_encode($log_entry, JSON_UNESCAPED_UNICODE) . PHP_EOL;

        if (file_put_contents($log_file, $log_line, FILE_APPEND) === false) {
            error_log("Error: No se pudo escribir en el archivo de log {$log_file}");
            return false;
        }

        return true;
    }
}

if (!function_exists('generate_hmac')) {
    function generate_hmac($log_entry, $secret_key) {
        return hash_hmac('sha256', json_encode($log_entry), $secret_key);
    }
}

if (!function_exists('encrypt_data')) {
    function encrypt_data($data, $key) {
        $iv_length = openssl_cipher_iv_length('aes-256-cbc');
        $iv = openssl_random_pseudo_bytes($iv_length);
        $encrypted_data = openssl_encrypt($data, 'aes-256-cbc', $key, 0, $iv);
        return base64_encode($iv . $encrypted_data);
    }
}
