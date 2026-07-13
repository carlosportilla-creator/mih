<?php

/**
 * Trait HttpRequestHandlerTrait
 * Maneja solicitudes HTTP utilizando un controlador basado en Guzzle.
 */
trait HttpRequestHandlerTrait
{
    /**
     * Realiza una solicitud HTTP utilizando el método y URL proporcionados.
     *
     * @param string $method El método HTTP a usar (GET, POST, DELETE, etc.).
     * @param string $url La URL a la que se realiza la solicitud.
     * @param array|null $data Los datos que se enviarán con la solicitud (usado en POST, PUT, etc.).
     * @return mixed La respuesta de la solicitud HTTP.
     *
     * @throws Exception Si el método HTTP no es válido o el controlador no maneja correctamente la solicitud.
     */
    public function makeHttpRequest($method, $url, $data = null)
    {
        // Instancia del controlador que se encargará de manejar las solicitudes HTTP
        $solicitudes = new guzzleControlador();

        switch ($method) {
            case 'GET':
                // Maneja solicitudes GET
                $respuesta = $solicitudes->useGet($url);
                break;

            case 'POST':
                // Crea y envía datos mediante una solicitud POST
                $datos = $solicitudes->createDatos($data);
               
                $respuesta = $solicitudes->usePost($url, $datos);
                
                
                break;

            case 'DELETE':
                // Maneja solicitudes DELETE
                $respuesta = $solicitudes->useDelete($url, $datos);
                break;

            default:
                // Devuelve un mensaje de error si el método no es válido
                $respuesta = 'Invalid HTTP Method';
                break;
        }

        // Retorna la respuesta de la solicitud HTTP
        return $respuesta;
    }
}
