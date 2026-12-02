<?php

if (!function_exists('tienePermiso')) {
    /**
     * Verifica si el usuario en sesión tiene un permiso específico.
     * Los permisos se cargan en la sesión durante el Login.
     *
     * @param string $permiso Nombre del permiso (grabar, modificar, eliminar, descargar, etc.)
     * @return bool
     */
    function tienePermiso($permiso)
    {
        $session = session();
        return (string)$session->get($permiso) === '1';
    }
}
