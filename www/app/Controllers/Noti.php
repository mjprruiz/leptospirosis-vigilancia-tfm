<?php

namespace App\Controllers;

use App\Models\Noti_model;
use Config\Database;

class Noti extends BaseController
{
    public function casosNotificados()
    {
        $notiModel = new Noti_model();

        $filtros = [
            'dni'      => $this->request->getPost('nroDocumento'),
            'apepat'   => $this->request->getPost('apellidoPaterno'),
            'apemat'   => $this->request->getPost('apellidoMaterno'),
            'tipo_dx'  => $this->request->getPost('tipoDx'),
            'diresa'   => $this->request->getPost('mis_diresas'),
            'red'      => $this->request->getPost('mis_redes'),
            'microred' => $this->request->getPost('mis_microredes'),
            'establec' => $this->request->getPost('mis_establecimientos'),
        ];

        $casos = $notiModel->getCasosNotificados($filtros);

        $docTypeMap = [
            '1' => 'DNI',
            '2' => 'CE',
            '3' => 'PASAPORTE',
            '4' => 'SD',
            '5' => 'CÉDULA',
            '6' => 'PPT'
        ];

        $dbMaestros = Database::connect('maestros');
        foreach ($casos as &$caso) {
            $caso['nom_tipo_doc'] = $docTypeMap[$caso['tipo_doc'] ?? ''] ?? 'DNI';
            $diresaName = '';
            $redName = '';
            $microredName = '';
            $eessName = '';

            if (!empty($caso['diresa'])) {
                $row = $dbMaestros->table('diresas')->select('nombre')->where('codigo', $caso['diresa'])->get()->getRowArray();
                $diresaName = $row['nombre'] ?? $caso['diresa'];
            }
            if (!empty($caso['diresa']) && !empty($caso['red'])) {
                $row = $dbMaestros->table('redes')->select('nombre')->where('subregion', $caso['diresa'])->where('codigo', $caso['red'])->get()->getRowArray();
                $redName = $row['nombre'] ?? $caso['red'];
            }
            if (!empty($caso['diresa']) && !empty($caso['red']) && !empty($caso['microred'])) {
                $row = $dbMaestros->table('microred')->select('nombre')->where('subregion', $caso['diresa'])->where('red', $caso['red'])->where('codigo', $caso['microred'])->get()->getRowArray();
                $microredName = $row['nombre'] ?? $caso['microred'];
            }
            if (!empty($caso['eess'])) {
                $row = $dbMaestros->table('renace')->select('raz_soc')->where('cod_est', $caso['eess'])->get()->getRowArray();
                $eessName = $row['raz_soc'] ?? $caso['eess'];
            }

            $caso['nom_diresa'] = $diresaName;
            $caso['nom_red'] = $redName;
            $caso['nom_microred'] = $microredName;
            $caso['nom_eess'] = $eessName;
        }

        if ($this->request->isAJAX()) {
            return $this->response->setJSON($casos);
        }

        $session = session();
        $nivel = (int) ($session->get('nivel') ?? 1);
        $codDiresa = $filtros['diresa'] ?: $session->get('diresa');
        $codRed    = $filtros['red'] ?: $session->get('red');
        $codMicro  = $filtros['microred'] ?: $session->get('microred');
        $codEess   = $filtros['establec'] ?: $session->get('establec');

        // Precarga directa en servidor de la jurisdicción completa
        $diresasBuilder = $dbMaestros->table('diresas')->orderBy('nombre', 'ASC');
        if ($nivel >= 5 && !empty($session->get('diresa'))) {
            $diresasBuilder->where('codigo', $session->get('diresa'));
        }
        $data['diresas'] = $diresasBuilder->get()->getResult();

        $data['redes'] = [];
        if (!empty($codDiresa)) {
            $redesBuilder = $dbMaestros->table('redes')->where('subregion', $codDiresa)->where('estado', '1')->orderBy('nombre', 'ASC');
            if ($nivel >= 6 && !empty($session->get('red'))) {
                $redesBuilder->where('codigo', $session->get('red'));
            }
            $data['redes'] = $redesBuilder->get()->getResult();
        }

        $data['microredes'] = [];
        if (!empty($codDiresa) && !empty($codRed)) {
            $microBuilder = $dbMaestros->table('microred')->where('subregion', $codDiresa)->where('red', $codRed)->where('estado', '1')->orderBy('nombre', 'ASC');
            if ($nivel >= 7 && !empty($session->get('microred'))) {
                $microBuilder->where('codigo', $session->get('microred'));
            }
            $data['microredes'] = $microBuilder->get()->getResult();
        }

        $data['establecimientos'] = [];
        if (!empty($codDiresa) && !empty($codRed) && !empty($codMicro)) {
            $eessBuilder = $dbMaestros->table('renace')->where('subregion', $codDiresa)->where('red', $codRed)->where('microred', $codMicro)->where('estado', '1')->orderBy('raz_soc', 'ASC');
            if ($nivel >= 8 && !empty($session->get('establec'))) {
                $eessBuilder->where('cod_est', $session->get('establec'));
            }
            $data['establecimientos'] = $eessBuilder->get()->getResult();
        }

        $data['codDiresa'] = $codDiresa;
        $data['codRed']    = $codRed;
        $data['codMicro']  = $codMicro;
        $data['codEess']   = $codEess;
        $data['nivel']     = $nivel;

        $data['casos'] = $casos;
        $data['tipo_dx'] = [];
        $data['title'] = ':: Leptospirosis ::';
        $data['titulo'] = 'Casos Notificados (NotiWeb)';
        $data['page_name'] = 'Noti/CasosNotificados_view.php';
        return view('plantilla', $data);
    }

    public function infoCaso()
    {
        $id_ficha = $this->request->getPost('clave');
        $notiModel = new Noti_model();
        $caso = $notiModel->getCasoById($id_ficha);
        return $this->response->setJSON($caso ?: []);
    }

    public function cargarMaestros()
    {
        $data['diresas'] = $this->cargarDiresasMaestros() ?? [];
        return $this->response->setJSON($data);
    }

    private function cargarDiresasMaestros()
    {
        $session = session();
        $nivel = (int) $session->get('nivel');
        $codDiresa = $session->get('diresa');
        $db = Database::connect('maestros');

        $builder = $db->table('diresas')->orderBy('nombre', 'ASC');

        if ($nivel >= 5 && !empty($codDiresa)) {
            $builder->where('codigo', $codDiresa);
        }
        return $builder->get()->getResult();
    }

    public function cargarRedes()
    {
        $session = session();
        $nivel = (int) $session->get('nivel');
        $codigoDiresa = $this->request->getPost('codigo_diresa');
        $db = Database::connect('maestros');

        if (!$codigoDiresa) return $this->response->setJSON([]);

        $builder = $db->table('redes')
                      ->where('subregion', $codigoDiresa)
                      ->where('estado', '1')
                      ->orderBy('nombre', 'ASC');

        if ($nivel >= 6 && $session->get('diresa') == $codigoDiresa && !empty($session->get('red'))) {
            $builder->where('codigo', $session->get('red'));
        }

        return $this->response->setJSON($builder->get()->getResult() ?: []);
    }

    public function cargarMicroredes()
    {
        $session = session();
        $nivel = (int) $session->get('nivel');
        $codigoRed = $this->request->getPost('codigo_red');
        $codigoDiresa = $this->request->getPost('codigo_diresa');
        $db = Database::connect('maestros');

        if (!$codigoRed || !$codigoDiresa) return $this->response->setJSON([]);

        $builder = $db->table('microred')
                      ->where('subregion', $codigoDiresa)
                      ->where('red', $codigoRed)
                      ->where('estado', '1')
                      ->orderBy('nombre', 'ASC');

        if ($nivel >= 7 && $session->get('diresa') == $codigoDiresa && $session->get('red') == $codigoRed && !empty($session->get('microred'))) {
            $builder->where('codigo', $session->get('microred'));
        }

        return $this->response->setJSON($builder->get()->getResult() ?: []);
    }

    public function cargarEstablecimientos()
    {
        $session = session();
        $nivel = (int) $session->get('nivel');
        $codigoMicrored = $this->request->getPost('codigo_microred');
        $codigoDiresa = $this->request->getPost('codigo_diresa');
        $codigoRed = $this->request->getPost('codigo_red');
        $db = Database::connect('maestros');

        if (!$codigoMicrored) return $this->response->setJSON([]);

        $builder = $db->table('renace r')
                      ->select('r.*, i.insti_nombre')
                      ->join('institucion i', 'i.codigo = r.insti_rn', 'left')
                      ->where('r.subregion', $codigoDiresa)
                      ->where('r.red', $codigoRed)
                      ->where('r.microred', $codigoMicrored)
                      ->where('r.estado', '1')
                      ->orderBy('r.raz_soc', 'ASC');

        if ($nivel >= 8 && !empty($session->get('establec'))) {
            $builder->where('r.cod_est', $session->get('establec'));
        }

        return $this->response->setJSON($builder->get()->getResult() ?: []);
    }
}
