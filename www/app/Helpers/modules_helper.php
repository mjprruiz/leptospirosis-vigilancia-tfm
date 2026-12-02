<?php

if (!function_exists('obtenerVariableEnv')) {
    /**
     * Obtiene una variable de entorno consultando múltiples fuentes seguras.
     */
    function obtenerVariableEnv(string $clave, $default = null)
    {
        // 1. CI4 env() helper
        if (function_exists('env')) {
            $val = env($clave);
            if ($val !== null) {
                return $val;
            }
        }

        // 2. getenv()
        $val = getenv($clave);
        if ($val !== false && $val !== null) {
            return $val;
        }

        // 3. $_ENV
        if (isset($_ENV[$clave])) {
            return $_ENV[$clave];
        }

        // 4. $_SERVER
        if (isset($_SERVER[$clave])) {
            return $_SERVER[$clave];
        }

        // 5. Lectura directa del archivo .env (evita desfases de caché en Apache / Docker)
        static $envFileVars = null;
        if ($envFileVars === null) {
            $envFileVars = [];
            $posiblesRutas = [
                defined('ROOTPATH') ? ROOTPATH . '.env' : null,
                defined('APPPATH') ? APPPATH . '../.env' : null,
                __DIR__ . '/../../.env',
                '/var/www/html/.env'
            ];
            foreach ($posiblesRutas as $ruta) {
                if ($ruta && file_exists($ruta)) {
                    $lineas = file($ruta, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
                    foreach ($lineas as $linea) {
                        $linea = trim($linea);
                        if ($linea === '' || str_starts_with($linea, '#')) {
                            continue;
                        }
                        if (str_contains($linea, '=')) {
                            [$k, $v] = explode('=', $linea, 2);
                            $k = trim($k);
                            $v = trim(trim($v), "'\"");
                            $envFileVars[$k] = $v;
                        }
                    }
                    break;
                }
            }
        }

        if (isset($envFileVars[$clave])) {
            return $envFileVars[$clave];
        }

        return $default;
    }
}

if (!function_exists('esModuloHabilitado')) {
    /**
     * Determina si un módulo epidemiológico está habilitado en el entorno actual.
     *
     * @param string $modulo Nombre clave del módulo (ej. 'leptospirosis', 'peste', 'carbunco', 'ponzonosos', 'rabia_humana', 'rabia_animal', 'fasciolosis')
     * @return bool
     */
    function esModuloHabilitado(string $modulo): bool
    {
        $modulo = strtolower(trim($modulo));

        // Leptospirosis siempre está habilitado por defecto salvo apagado explícito
        $esLepto = ($modulo === 'leptospirosis');

        // 1. Interruptor global: HABILITAR_TODOS_LOS_MODULOS o ALL_MODULES_ENABLED
        $globales = ['HABILITAR_TODOS_LOS_MODULOS', 'ALL_MODULES_ENABLED', 'FEATURE_ALL_MODULES'];
        foreach ($globales as $varGlobal) {
            $valGlobal = obtenerVariableEnv($varGlobal);
            if ($valGlobal !== null) {
                $boolGlobal = filter_var($valGlobal, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
                if ($boolGlobal === true) {
                    return true;
                }
            }
        }

        // 2. Variantes de nombre de variable por módulo
        $nombreUpper = strtoupper($modulo);
        $clavesModulo = [
            "MODULE_{$nombreUpper}_ENABLED",
            "FEATURE_MODULE_{$nombreUpper}",
            "MODULO_{$nombreUpper}",
            "MODULE_{$nombreUpper}"
        ];

        // Aliases específicos para compatibilidad
        if ($modulo === 'ponzonosos' || $modulo === 'fichas') {
            $clavesModulo[] = 'MODULE_PONZONOSOS_ENABLED';
            $clavesModulo[] = 'MODULE_FICHAS_ENABLED';
        }

        if (strpos($modulo, 'rabia') !== false) {
            $clavesModulo[] = 'MODULE_RABIA_HUMANA_ENABLED';
            $clavesModulo[] = 'MODULE_RABIA_ANIMAL_ENABLED';
            $clavesModulo[] = 'MODULE_RABIA_ENABLED';
            $clavesModulo[] = 'MODULO_RABIA';
        }

        // 3. Verificar si existe configuración explícita para este módulo
        foreach ($clavesModulo as $clave) {
            $valor = obtenerVariableEnv($clave);
            if ($valor !== null) {
                $boolVal = filter_var($valor, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
                if ($boolVal !== null) {
                    return $boolVal;
                }
            }
        }

        // 4. Si no hay variable definida, evaluar según el entorno (ENVIRONMENT)
        $entorno = strtolower((string) (obtenerVariableEnv('ENVIRONMENT') ?? obtenerVariableEnv('CI_ENVIRONMENT', 'production')));

        // En producción: solo Leptospirosis está activo si no fue configurado explícitamente
        if ($entorno === 'production') {
            return $esLepto;
        }

        // En desarrollo / pruebas / local: todos los módulos activos por defecto
        return true;
    }
}
