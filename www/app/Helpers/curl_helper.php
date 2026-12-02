<?php

if (!function_exists('curl_request')) {
    /**
     * Perform a CURL request
     *
     * @param string $url
     * @param string $method
     * @param array $data
     * @param array $headers
     * @return array
     */
    function curl_request(string $url, array $data = [],  string $token = '' , string $metodo = 'GET'): array
    {
       

        // Hacer una solicitud curl a la API en FastAPI
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);

        if($metodo == 'POST'){
          curl_setopt($ch, CURLOPT_POST, true);
          curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        }


        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: Bearer ' . $token,
            'Content-Type: application/json'
        ]);

        $response = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curl_error = curl_error($ch);
        curl_close($ch);

        // Manejo de errores de curl y códigos de estado HTTP
        if ($curl_error) {
            // Error de curl
            return [
                'status' => 500,
                'data' => ['detail' => 'Error en la solicitud cURL: ' . $curl_error]
            ];
            // return $this->response
            //             ->setStatusCode(500)
            //             ->setJSON(['detail' => 'Error en la solicitud cURL: ' . $curl_error]);
        }

        if($http_code == "401"){
            $session = session();
            $sesiones = array('usuario', 'nombres', 'sesionIniciada', 'nivel', 'correo', 'estado');
            $session->remove($sesiones);
            $session->destroy();
        }

        // return $this->response
        //             ->setStatusCode($http_code)
        //             ->setJSON($response);
        return [
            'status' => $http_code,
            'data' => $response
        ];
    }
}



function curl_oauth(string $url, array $data = []): array
{
   

    // Hacer una solicitud curl a la API en FastAPI
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
	curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data)); // Asignar los datos POST
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json'
    ]);

    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curl_error = curl_error($ch);
    curl_close($ch);

    // Manejo de errores de curl y códigos de estado HTTP
    if ($curl_error) {
        return [
            'status' => 500,
            'data' => ['detail' => 'Error en la solicitud cURL: ' . $curl_error]
        ];

    }
         
    return [
        'status' => $http_code,
        'data' => $response
    ];
}

