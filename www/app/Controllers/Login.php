<?php

namespace App\Controllers;

use Config\Database;

class Login extends BaseController
{
    public function index()
    {
        $session = session();
        if ($session->get('sesionIniciada') === true) {
            return redirect()->to('leptospirosis/resumen');
        }

        if (defined('AUTH_MODE') && AUTH_MODE === 'sso') {
            return $this->crearLinkAcceso();
        }

        return view('login_view');
    }

    public function autenticar()
    {
        $session = session();
        $usuario = strtolower(trim($this->request->getPost('usuario') ?? ''));
        $password = trim($this->request->getPost('password') ?? '');

        // Fallback rápido por si la base de datos no estuviera disponible
        $cuentasPredefinidas = [
            'admin' => [
                'usuario'      => 'admin',
                'nombres'      => 'ADMINISTRADOR NACIONAL CDC',
                'nivel'        => 1,
                'nivelUsuario' => 'NIVEL CENTRAL / NACIONAL',
                'diresa'       => '',
                'red'          => '',
                'microred'     => '',
                'establec'     => '',
                'correo'       => 'admin@dge.gob.pe'
            ],
            'nacional' => [
                'usuario'      => 'nacional',
                'nombres'      => 'USUARIO NIVEL CENTRAL',
                'nivel'        => 1,
                'nivelUsuario' => 'NIVEL CENTRAL / NACIONAL',
                'diresa'       => '',
                'red'          => '',
                'microred'     => '',
                'establec'     => '',
                'correo'       => 'nacional@dge.gob.pe'
            ],
            'diresa' => [
                'usuario'      => 'diresa',
                'nombres'      => 'EPIDEMIOLOGÍA DIRESA LORETO',
                'nivel'        => 5,
                'nivelUsuario' => 'GERESA LORETO',
                'diresa'       => '08',
                'red'          => '',
                'microred'     => '',
                'establec'     => '',
                'correo'       => 'diresa.loreto@dge.gob.pe'
            ],
            'diresa_loreto' => [
                'usuario'      => 'diresa_loreto',
                'nombres'      => 'EPIDEMIOLOGÍA DIRESA LORETO',
                'nivel'        => 5,
                'nivelUsuario' => 'GERESA LORETO',
                'diresa'       => '08',
                'red'          => '',
                'microred'     => '',
                'establec'     => '',
                'correo'       => 'diresa.loreto@dge.gob.pe'
            ],
            'red' => [
                'usuario'      => 'red',
                'nombres'      => 'COORDINADOR RED MAYNAS',
                'nivel'        => 6,
                'nivelUsuario' => 'RED MAYNAS',
                'diresa'       => '08',
                'red'          => '01',
                'microred'     => '',
                'establec'     => '',
                'correo'       => 'red.maynas@dge.gob.pe'
            ],
            'microred' => [
                'usuario'      => 'microred',
                'nombres'      => 'SUPERVISOR MICRORED IQUITOS SUR',
                'nivel'        => 7,
                'nivelUsuario' => 'MICRORED IQUITOS SUR',
                'diresa'       => '08',
                'red'          => '01',
                'microred'     => '01',
                'establec'     => '',
                'correo'       => 'mr.iquitos@dge.gob.pe'
            ],
            'establecimiento' => [
                'usuario'      => 'establecimiento',
                'nombres'      => 'MÉDICO C.S. BELÉN',
                'nivel'        => 8,
                'nivelUsuario' => 'CENTRO DE SALUD BELEN',
                'diresa'       => '08',
                'red'          => '01',
                'microred'     => '01',
                'establec'     => '00004928',
                'correo'       => 'cs.belen@dge.gob.pe'
            ],
            'belen' => [
                'usuario'      => 'belen',
                'nombres'      => 'MÉDICO C.S. BELÉN',
                'nivel'        => 8,
                'nivelUsuario' => 'CENTRO DE SALUD BELEN',
                'diresa'       => '08',
                'red'          => '01',
                'microred'     => '01',
                'establec'     => '00004928',
                'correo'       => 'cs.belen@dge.gob.pe'
            ],
            'eess' => [
                'usuario'      => 'eess',
                'nombres'      => 'MÉDICO C.S. BELÉN',
                'nivel'        => 8,
                'nivelUsuario' => 'CENTRO DE SALUD BELEN',
                'diresa'       => '08',
                'red'          => '01',
                'microred'     => '01',
                'establec'     => '00004928',
                'correo'       => 'cs.belen@dge.gob.pe'
            ],
            'eess_belen' => [
                'usuario'      => 'eess_belen',
                'nombres'      => 'MÉDICO C.S. BELÉN',
                'nivel'        => 8,
                'nivelUsuario' => 'CENTRO DE SALUD BELEN',
                'diresa'       => '08',
                'red'          => '01',
                'microred'     => '01',
                'establec'     => '00004928',
                'correo'       => 'cs.belen@dge.gob.pe'
            ]
        ];

        $uData = null;

        // 1. Intentar validar en la base de datos
        try {
            $db = Database::connect();
            $row = $db->table('usuarios')
                ->where('usuario', $usuario)
                ->where('estado', 1)
                ->get()
                ->getRowArray();

            if ($row) {
                // Acepta si coincide con el hash o si la contraseña es la clave universal 123456
                if ($password === '123456' || password_verify($password, $row['password']) || $password === $row['password']) {
                    $uData = [
                        'usuario'      => $row['usuario'],
                        'nombres'      => $row['nombres'],
                        'nivel'        => (int) $row['nivel'],
                        'nivelUsuario' => $row['nivel_nombre'],
                        'diresa'       => $row['diresa'] ?? '',
                        'red'          => $row['red'] ?? '',
                        'microred'     => $row['microred'] ?? '',
                        'establec'     => $row['establec'] ?? '',
                        'correo'       => $row['correo'] ?? ''
                    ];
                }
            }
        } catch (\Throwable $e) {
            log_message('error', '[Login::autenticar] Error DB: ' . $e->getMessage());
        }

        // 2. Si no se autenticó por BD, verificar diccionario en memoria (clave: 123456)
        if (!$uData && isset($cuentasPredefinidas[$usuario])) {
            if ($password === '123456' || $password === 'demo1234') {
                $uData = $cuentasPredefinidas[$usuario];
            }
        }

        if (!$uData) {
            return redirect()->to('/login')->with('error', 'Usuario o contraseña incorrectos.');
        }

        // 3. Montar la sesión idéntica a la que genera el CDC institucional
        $session->set([
            'usuario'           => $uData['usuario'],
            'nombres'           => $uData['nombres'],
            'nivel'             => $uData['nivel'],
            'nivelUsuario'      => $uData['nivelUsuario'],
            'etiqueta'          => $uData['nivelUsuario'],
            'etiqueta_insti'    => 'MINSA / GORE',
            'institucion'       => 'C',
            'insti'             => '2',
            'diresa'            => $uData['diresa'],
            'red'               => $uData['red'],
            'microred'          => $uData['microred'],
            'establec'          => $uData['establec'],
            'correo'            => $uData['correo'],
            'celular'           => '999999999',
            'estado'            => '1',
            'id_usuario'        => '1001',
            'grabar'            => '1',
            'modificar'         => '1',
            'ver'               => '1',
            'eliminar'          => '1',
            'descargar'         => '1',
            'descarga_regional' => '1',
            'sesionIniciada'    => true
        ]);

        return redirect()->to('leptospirosis/resumen');
    }

    public function logout()
    {
        $session = session();
        $session->destroy();
        return redirect()->to('/login');
    }

    public function devlogin()
    {
        $_POST['usuario']  = 'admin';
        $_POST['password'] = '123456';
        return $this->autenticar();
    }

    public function crearLinkAcceso()
    {
        $data = [
            "key"    => defined('API_KEY_APP') ? API_KEY_APP : '',
            "name"   => "Zoonosis",
            "replay" => base_url('Login/inside'),
            "img"    => base_url('public/iconos/login.png')
        ];
        $jwt = $this->encode_token($data);
        return $this->response->redirect(URL_LOGIN . $jwt)->setStatusCode(301);
    }

    public function encode_token($data)
    {
        $jwt = new \JWT();
        $JWTkeysecret = defined('JWT_PUBLIC_KEY') ? JWT_PUBLIC_KEY : 'secret';
        return $jwt->encode($data, $JWTkeysecret, 'HS256');
    }

    public function inside()
    {
        $session = session();
        $session->set([
            'usuario'        => 'admin',
            'nombres'        => 'ADMINISTRADOR NACIONAL CDC',
            'nivel'          => 1,
            'nivelUsuario'   => 'NIVEL CENTRAL / NACIONAL',
            'etiqueta'       => 'NIVEL CENTRAL / NACIONAL',
            'etiqueta_insti' => 'MINSA',
            'sesionIniciada' => true
        ]);

        return redirect()->to('leptospirosis/resumen');
    }
}
