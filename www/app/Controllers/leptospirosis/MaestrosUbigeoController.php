<?php

namespace App\Controllers\leptospirosis;

use CodeIgniter\Controller;
use Config\Database;

class MaestrosUbigeoController extends Controller
{
    protected $db;

    public function __construct()
    {
        $this->db = Database::connect('maestros');
    }

    // =========================
    // 1. PAÍSES
    // =========================
    public function paises()
    {
        try {
            $data = $this->db->table('paises')
                ->select('codigo, nombre')
                ->orderBy('nombre')
                ->get()
                ->getResultArray();

            return $this->response->setJSON($data);
        } catch (\Throwable $e) {
            log_message('error', '[MaestrosUbigeoController::paises] Error: ' . $e->getMessage());
            return $this->response->setStatusCode(500)->setJSON([
                'status'  => 'error',
                'message' => 'Error al obtener los países.'
            ]);
        }
    }

    // =========================
    // 2. DEPARTAMENTOS (PERÚ)
    // =========================
    public function departamentos()
    {
        try {
            $data = $this->db->table('departamento')
                ->select('ubigeo, nombre')
                ->orderBy('nombre')
                ->get()
                ->getResultArray();

            return $this->response->setJSON($data);
        } catch (\Throwable $e) {
            log_message('error', '[MaestrosUbigeoController::departamentos] Error: ' . $e->getMessage());
            return $this->response->setStatusCode(500)->setJSON([
                'status'  => 'error',
                'message' => 'Error al obtener los departamentos.'
            ]);
        }
    }

    // =========================
    // 3. PROVINCIAS
    // =========================
    public function provincias($codDep)
    {
        try {
            $data = $this->db->table('provincia')
                ->select('ubigeo, nombre')
                ->where('departamento', $codDep)
                ->orderBy('nombre')
                ->get()
                ->getResultArray();

            return $this->response->setJSON($data);
        } catch (\Throwable $e) {
            log_message('error', '[MaestrosUbigeoController::provincias] Error: ' . $e->getMessage());
            return $this->response->setStatusCode(500)->setJSON([
                'status'  => 'error',
                'message' => 'Error al obtener las provincias.'
            ]);
        }
    }

    // =========================
    // 4. DISTRITOS
    // =========================
    public function distritos($codDep, $codProv)
    {
        try {
            $data = $this->db->table('distrito')
                ->select('ubigeo, nombre')
                ->where('departamento', $codDep)
                ->where('provinci', $codProv)
                ->orderBy('nombre')
                ->get()
                ->getResultArray();

            return $this->response->setJSON($data);
        } catch (\Throwable $e) {
            log_message('error', '[MaestrosUbigeoController::distritos] Error: ' . $e->getMessage());
            return $this->response->setStatusCode(500)->setJSON([
                'status'  => 'error',
                'message' => 'Error al obtener los distritos.'
            ]);
        }
    }

    // =========================
    // 5. LOCALIDADES
    // =========================
    public function localidades($codDep, $codProv, $codDist)
    {
        try {
            $data = $this->db->table('localidad')
                ->select('codloc, nombre')
                ->where('coddep', $codDep)
                ->where('codprov', $codProv)
                ->where('ubigeo', $codDist)
                ->orderBy('nombre')
                ->get()
                ->getResultArray();

            return $this->response->setJSON($data);
        } catch (\Throwable $e) {
            log_message('error', '[MaestrosUbigeoController::localidades] Error: ' . $e->getMessage());
            return $this->response->setStatusCode(500)->setJSON([
                'status'  => 'error',
                'message' => 'Error al obtener las localidades.'
            ]);
        }
    }

    // =========================
    // 6. ESTABLECIMIENTOS (SELECT2 AJAX)
    // =========================
    public function establecimientos()
    {
        try {
            $q = $this->request->getGet('q') ?? '';

            $builder = $this->db->table('renace')
                ->select('cod_est as id, raz_soc as text')
                ->orderBy('raz_soc', 'ASC');

            if (!empty($q)) {
                $builder->groupStart()
                    ->like('raz_soc', $q)
                    ->orLike('cod_est', $q)
                    ->groupEnd();
            }

            $data = $builder->limit(30)->get()->getResultArray();

            return $this->response->setJSON([
                'results' => $data
            ]);
        } catch (\Throwable $e) {
            log_message('error', '[MaestrosUbigeoController::establecimientos] Error: ' . $e->getMessage());
            return $this->response->setStatusCode(500)->setJSON([
                'status'  => 'error',
                'message' => 'Error al obtener los establecimientos.'
            ]);
        }
    }
}
