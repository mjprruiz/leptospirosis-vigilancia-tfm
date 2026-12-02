<?php

namespace App\Models\leptospirosis;

use CodeIgniter\Model;

class FichaLeptoAntecedenteModel extends Model
{
    protected $DBGroup = 'leptospirosis';
    protected $table = 'ficha_lepto_antecedente';
    protected $primaryKey = 'id_antecedente_reg';

    protected $allowedFields = [
        'id_ficha',
        'tipo_antecedente',
        'fecha',
        'distrito',
        'provincia',
        'departamento',
        'dias_permanencia',
        'detalle',
        'estado'
    ];
}
