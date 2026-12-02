<?php

namespace App\Models;

use CodeIgniter\Model;

class Noti_model extends Model
{
    protected $DBGroup = 'individual';
    protected $table = 'individual';
    protected $primaryKey = 'registroId';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $allowedFields = [
        'dni',
        'apepat',
        'apemat',
        'nombres',
        'diagnostic',
        'sub_reg_nt',
        'red',
        'microred',
        'e_salud'
    ];

    public function getCasosNotificados($filtros = [])
    {
        $builder = $this->db->table($this->table);
        $builder->select('registroId as id_ficha, clave, dni, tipo_doc, apepat, apemat, nombres, diagnostic as tipo_dx, sub_reg_nt as diresa, red, microred, e_salud as eess');

        // Filtro de prueba solicitado por el usuario
        $builder->where('diagnostic', 'A27');

        // Solo mostrar casos sin ficha registrada (verifica NULL o 0)
        $builder->groupStart()
            ->where('verifica', 0)
            ->orWhere('verifica IS NULL', null, false)
        ->groupEnd();

        // Solo mostrar registros activos/no anulados en NOTI (estado IS NULL, '' o 0)
        $builder->groupStart()
            ->where('estado IS NULL', null, false)
            ->orWhere('estado', '')
            ->orWhere('estado', '0')
        ->groupEnd();

        // Filtros básicos
        if (!empty($filtros['dni'])) {
            $builder->like('dni', $filtros['dni']);
        }
        if (!empty($filtros['apepat'])) {
            $builder->like('apepat', $filtros['apepat']);
        }
        if (!empty($filtros['apemat'])) {
            $builder->like('apemat', $filtros['apemat']);
        }
        // ... (resto de filtros igual)

        // --- FILTROS GEOGRÁFICOS ---
        $session = session();
        $nivel = (int) $session->get('nivel');

        // 1. Seguridad jerárquica obligatoria según el nivel de sesión
        if ($nivel >= 5 && !empty($session->get('diresa'))) {
            $builder->where('sub_reg_nt', $session->get('diresa'));
        }
        if ($nivel >= 6 && !empty($session->get('red'))) {
            $builder->where('red', $session->get('red'));
        }
        if ($nivel >= 7 && !empty($session->get('microred'))) {
            $builder->where('microred', $session->get('microred'));
        }
        if ($nivel >= 8 && !empty($session->get('establec'))) {
            $builder->where('e_salud', $session->get('establec'));
        }

        // 2. Filtros seleccionados hacia abajo de su jurisdicción
        if (!empty($filtros['diresa']) && $nivel < 5) {
            $builder->where('sub_reg_nt', $filtros['diresa']);
        }
        if (!empty($filtros['red']) && $nivel < 6) {
            $builder->where('red', $filtros['red']);
        }
        if (!empty($filtros['microred']) && $nivel < 7) {
            $builder->where('microred', $filtros['microred']);
        }
        if (!empty($filtros['establec']) && $nivel < 8) {
            $builder->where('e_salud', $filtros['establec']);
        }

        $builder->orderBy('registroId', 'DESC');
        $builder->limit(10); // Límite de seguridad 10 registros

        $query = $builder->get();
        return $query->getResultArray();
    }

    public function getCasoById($clave)
    {
        return $this->db->table($this->table)
            ->where('clave', $clave)
            ->get()
            ->getRowArray();
    }

    public function actualizarVerifica($clave, $valor)
    {
        return $this->db->table($this->table)
            ->where('clave', $clave)
            ->update(['verifica' => $valor]);
    }
}
