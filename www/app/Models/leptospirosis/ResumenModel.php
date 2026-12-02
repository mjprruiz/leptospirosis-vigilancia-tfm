<?php

namespace App\Models\leptospirosis;

use CodeIgniter\Model;

class ResumenModel extends Model
{
    protected $table      = 'ficha_leptospirosis';
    protected $primaryKey = 'id_ficha';

    protected $allowedFields = [
        'tipo_documento',
        'nro_documento',
        'apellido_paterno',
        'apellido_materno',
        'nombres',
        'edad',
        'tipo_edad',
        'sexo',
        'establecimiento'
    ];

    public function filtrarFichas($filtros, $modo = 'vista')
    {
        $builder = $this->db->table('ficha_leptospirosis fl');
        $builder->select('fl.*');

        // Determinar si hay filtros de búsqueda activos
        $hayFiltrosBusqueda = !empty($filtros['anio']) ||
            !empty($filtros['apellido_paterno']) ||
            !empty($filtros['apellido_materno']) ||
            !empty($filtros['nombres']) ||
            !empty($filtros['tipo_documento']) ||
            !empty($filtros['nro_documento']);

        // ==========================================
        // FILTROS POR NIVEL DE USUARIO (SEGURIDAD JERÁRQUICA)
        // ==========================================
        $nivel = (int) ($filtros['nivel_sesion'] ?? 0);

        // Solo mostrar fichas activas (eliminación lógica)
        $builder->where('fl.estado', 1);

        if ($nivel >= 5) {
            $diresaSeg = $filtros['diresa_sesion'] ?? ($filtros['diresa'] ?? '');
            if ($diresaSeg !== '') {
                $builder->where('fl.diresa', $diresaSeg);
            }
        }
        if ($nivel >= 6 && !empty($filtros['red_sesion'])) {
            $builder->where('fl.red', $filtros['red_sesion']);
        }
        if ($nivel >= 7 && !empty($filtros['micro_sesion'])) {
            $builder->where('fl.microred', $filtros['micro_sesion']);
        }
        if ($nivel >= 8 && !empty($filtros['eess_sesion'])) {
            $builder->where('fl.establecimiento', $filtros['eess_sesion']);
        }

        // Filtros jurisdiccionales seleccionados por el usuario (hacia abajo de su ámbito)
        if (!empty($filtros['diresa']) && $nivel < 5) {
            $builder->where('fl.diresa', $filtros['diresa']);
        }
        if (!empty($filtros['red']) && $nivel < 6) {
            $builder->where('fl.red', $filtros['red']);
        }
        if (!empty($filtros['microred']) && $nivel < 7) {
            $builder->where('fl.microred', $filtros['microred']);
        }
        if (!empty($filtros['establecimiento']) && $nivel < 8) {
            $builder->where('fl.establecimiento', $filtros['establecimiento']);
        }

        // Filtros de búsqueda
        if (!empty($filtros['anio'])) {
            $builder->where('YEAR(fl.fecha_notificacion)', $filtros['anio']);
        }

        if (!empty($filtros['apellido_paterno'])) {
            $builder->like('fl.apellido_paterno', $filtros['apellido_paterno']);
        }

        if (!empty($filtros['apellido_materno'])) {
            $builder->like('fl.apellido_materno', $filtros['apellido_materno']);
        }

        if (!empty($filtros['nombres'])) {
            $builder->like('fl.nombres', $filtros['nombres']);
        }

        if (!empty($filtros['tipo_documento'])) {
            $builder->where('fl.tipo_documento', $filtros['tipo_documento']);
        }

        if (!empty($filtros['nro_documento'])) {
            $builder->like('fl.nro_documento', $filtros['nro_documento']);
        }

        // Ordenar
        $builder->orderBy('fl.id_ficha', 'DESC');

        // Si modo es 'exportar', no aplicar límite
        if ($modo !== 'exportar') {
            // Se limita a 10 registros para optimizar el rendimiento de la vista
            $builder->limit(10);
        }

        return $builder->get()->getResult();
    }

    public function getAniosDisponibles()
    {
        return $this->db->table('ficha_leptospirosis')
            ->select("DISTINCT YEAR(fecha_notificacion) as anio")
            ->where('estado', 1)
            ->orderBy('anio', 'DESC')
            ->get()
            ->getResult();
    }
}
