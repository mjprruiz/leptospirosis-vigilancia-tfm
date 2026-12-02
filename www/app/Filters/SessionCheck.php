<?php

namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;
use Config\Services;

class SessionCheck implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        // Verificar si la sesión está activa
        $session = session();
        if (!$session->has('sesionIniciada')) {
                // Si es una solicitud POST y no hay sesión, devolver un error 503
                if ($request->getMethod() === 'POST') {
                    return Services::response()
                        ->setStatusCode(401)
                        ->setJSON(['detail' => 'Session expired, service unavailable']);
                }
                // Si no hay sesión, redirigir al login
                return redirect()->to('/login');
        }else{
            if ($session->get('sesionIniciada') !== true) {
                // Si es una solicitud POST y no hay sesión, devolver un error 503
                if ($request->getMethod() === 'POST') {
                    return Services::response()
                        ->setStatusCode(401)
                        ->setJSON(['detail' => 'Session expired, service unavailable']);
                }
                // Si no hay sesión, redirigir al login
                return redirect()->to('/login');
            }
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Prevent browser caching for authenticated routes so the back button doesn't reveal them after logout
        $response->setHeader('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
        $response->setHeader('Cache-Control', 'post-check=0, pre-check=0', false);
        $response->setHeader('Pragma', 'no-cache');
        return $response;
    }
}
