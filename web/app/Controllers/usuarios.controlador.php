<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Clase ControladorUsuarios
 * Gestiona la lógica relacionada con usuarios, como el inicio de sesión y la validación de URLs.
 */
class ControladorUsuarios
{
    /**
     * Maneja el inicio de sesión del usuario desde un formulario.
     *
     * Este método valida las credenciales del usuario a través de una solicitud HTTP a un servicio externo,
     * gestiona la respuesta y configura la sesión según los resultados.
     *
     * @return void
     */
    public static function ctrIngresoUsuario()
    {
        // Inicialmente se establece que la sesión no ha sido iniciada.
        $_SESSION["iniciarSesion"] = "no";

        // Verifica si se ha enviado un POST desde el formulario de inicio de sesión.
        if (isset($_POST["ingUsuario"])) {
            // Recupera la dirección IP del cliente.
            $auxIp = $_SERVER['REMOTE_ADDR'];

            // Construye un arreglo con las credenciales y la IP para enviarlas al servicio externo.
            $arreglo[0][0] = "usuario";
            $arreglo[0][1] = $_POST["ingUsuario"];
            $arreglo[1][0] = "pass";
            $arreglo[1][1] = $_POST["ingPassword"];
            $arreglo[2][0] = "ip";
            $arreglo[2][1] = $auxIp;

            // Instancia del controlador HTTP y construcción de los datos para la solicitud.
            $usuarios = new guzzleControlador();
            $datos = $usuarios->createDatos($arreglo);

            // Realiza una solicitud POST al servicio de login.
            $respuesta = $usuarios->usePost("login", $datos);

            // Decodifica la respuesta JSON en un array asociativo.
            $array = json_decode($respuesta, true);

            // Inicialmente establece el estado de inicio de sesión como "no".
            $_SESSION["iniciarSesion"] = "no";

            // Verifica si el servicio devolvió un error 404.
            if ($array["status"] == "404") {
                // Ejecuta una función de JavaScript para manejar el error.
                echo '<script>erroringreso();</script>';
            } else {
                // Si el inicio de sesión es exitoso, guarda los datos del usuario en la sesión.
                $_SESSION["nombre"] = $array["nombre"];
                $_SESSION["usuario"] = $array["usuario"];
                $_SESSION["rol"] = $array["rol"];
                $_SESSION["idusuario"] = $array["id"];
                $_SESSION["iniciarSesion"] = "ok";
                $_SESSION["token"] = $array["token"];

                // Redirige al usuario a la página de inicio.
                echo '<script>window.location = "inicio";</script>';
            }
        }
    }

    /**
     * Valida una URL específica asociada al usuario actual.
     *
     * Este método envía la URL y el ID del usuario al servicio externo para verificar si la URL es válida
     * y retorna la respuesta del servidor.
     *
     * @param string $url La URL que se desea validar.
     * @return mixed Detalle de la respuesta del servidor.
     */
    public static function ctrValidarULR($url)
    {
        
        // Construye un arreglo con la URL y el ID del usuario para enviarlos al servicio externo.
        $arreglo[0][0] = "url";
        $arreglo[0][1] = $url;
        $arreglo[1][0] = "usuario";
        $arreglo[1][1] = $_SESSION["idusuario"];

        // Instancia del controlador HTTP y construcción de los datos para la solicitud.
        $usuarios = new guzzleControlador();
        $datos = $usuarios->createDatos($arreglo);


        // Realiza una solicitud POST al servicio de validación de URL.
        $respuesta = $usuarios->usePost("validarurl", $datos);

        // Decodifica la respuesta JSON en un array asociativo.
        $array = json_decode($respuesta, true);


        // Retorna el detalle de la respuesta del servidor.
        return $array["detalle"];
    }
}
