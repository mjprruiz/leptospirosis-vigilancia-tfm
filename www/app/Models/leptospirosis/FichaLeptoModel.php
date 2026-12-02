<?php

namespace App\Models\leptospirosis;

use CodeIgniter\Model;

class FichaLeptoModel extends Model
{
    protected $DBGroup = 'leptospirosis';
    protected $table = 'ficha_leptospirosis';
    protected $primaryKey = 'id_ficha';

    protected $allowedFields = [
        'codigo_eess',
        'usuario_registro',
        'fecha_registro',
        'estado'
        // + los campos reales de la ficha
    ];
}
