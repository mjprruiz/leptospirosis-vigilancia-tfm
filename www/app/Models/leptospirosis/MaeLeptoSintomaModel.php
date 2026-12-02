<?php

namespace App\Models\leptospirosis;

use CodeIgniter\Model;

class MaeLeptoSintomaModel extends Model
{
    protected $DBGroup = 'leptospirosis';
    protected $table = 'mae_lepto_sintomas';
    protected $primaryKey = 'id_sintoma';

    protected $allowedFields = [
        'descripcion',
        'estado'
    ];

    public function __construct()
    {
        parent::__construct();

        // Conexión explícita al esquema del módulo
        $this->db = \Config\Database::connect('leptospirosis');
    }

    public function listarActivos()
    {
        return $this->select('id_sintoma, descripcion')
            ->where('estado', 1)
            ->orderBy('id_sintoma', 'ASC')
            ->findAll();
    }
}
