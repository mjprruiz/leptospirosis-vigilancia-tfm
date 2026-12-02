<?php

namespace App\Models\leptospirosis;

use CodeIgniter\Model;

class AuditoriaLeptoModel extends Model
{
    protected $DBGroup = 'leptospirosis'; // Conexión al esquema del módulo
    protected $table = 'auditoria';
    protected $primaryKey = 'id_auditoria';

    protected $allowedFields = [
        'idAplicacion',
        'usuario',
        'accion',
        'registroid',
        'ipentrada',
        'browser',
        'ejecuta',
        'pagina',
        'fecha',
        'anio',
        'mes',
        'data_enviada',
        'estado'
    ];
    public function __construct()
    {
        parent::__construct();
        $this->db = \Config\Database::connect('leptospirosis');
    }

    public function auditoria(array $dato): bool
    {
        $ejecuta   = $_SERVER['REQUEST_URI'] ?? '';
        $pagina    = $_SERVER['HTTP_REFERER'] ?? '';
        $browser   = $_SERVER['HTTP_USER_AGENT'] ?? '';

        // IP real
        if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
            $ip = $_SERVER['HTTP_CLIENT_IP'];
        } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
        } else {
            $ip = $_SERVER['REMOTE_ADDR'] ?? null;
        }

        $data = [
            'idAplicacion' => 103, // leptospirosis
            'usuario'      => $dato['usuario'] ?? null,
            'accion'       => $dato['accion'] ?? null,
            'registroid'   => $dato['registroid'] ?? null,
            'ipentrada'    => $ip,
            'browser'      => $browser,
            'ejecuta'      => $ejecuta,
            'pagina'       => $pagina,
            'fecha'        => date('Y-m-d H:i:s'),
            'anio'         => date('Y'),
            'mes'          => date('m'),
            'estado'       => 1,
            'data_enviada' => isset($dato['data_enviada'])
                ? json_encode($dato['data_enviada'], JSON_UNESCAPED_UNICODE)
                : null,
        ];

        return $this->insert($data) !== false;
    }
}
