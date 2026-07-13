<?php
require_once "ControladorBase.php";
require_once "modelo/usuarios.modelo.php";
require_once "modelo/paginasroles.modelo.php";
require_once "modelo/usuariospaginas.modelo.php";
require_once "Log.php";

/**
 * Controlador de Usuarios
 * 
 * Clase que gestiona la lógica de negocio y endpoints para el módulo de usuarios,
 * incluyendo autenticación, registro, perfiles de agentes/empleados/clientes y permisos.
 */
class Usuarios extends ControladorBase
{
    /**
     * Muestra la información detallada de un usuario específico.
     * 
     * @param array $id Parámetros de la ruta que contienen el ID del usuario ('usuarios').
     * @return void
     */
    public function show($id)
    {
        // REGISTRAR LOG
        $token = $this->validar_token();
        $antes = "N/A";
        $despues = " id " . $id["usuarios"];
        $tipo = "Usuarios";
        $funcion =  "Ver Registro";
        $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);

        $usuario = ModeloUsuarios::show("usuarios", $id["usuarios"]);

        if (!empty($usuario)) {
            $json = array(
                "status" => 200,
                "detalle" => $usuario
            );

            echo json_encode($json, true);
            return;
        } else {
            $json = array(
                "status" => 404,
                "total_registros" => 0,
                "detalles" => "No hay ningún usuario registrado " . $id[id]
            );
            echo json_encode($json, true);

            return;
        }
    }

    /**
     * Lista todos los usuarios activos y sus roles asociados.
     * 
     * @return void
     */
    public function index()
    {

        $token = $this->validar_token();
        $antes = "Listar Registros INDEX";
        $despues = "N/A";
        $tipo = "Usuarios";
        $funcion = "Listar Todo";
        $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);

        $usuarios =  ModeloUsuarios::index("usuarios");

        $json = array(

            "status" => 200,
            "detalle" => $usuarios

        );


        echo json_encode($usuarios, true);

        return;
    }

    /**
     * Registra un nuevo usuario en el sistema.
     * 
     * Genera automáticamente una contraseña aleatoria de 12 caracteres, la guarda encriptada,
     * asigna los permisos del rol al usuario y le envía un correo de bienvenida.
     * Si el envío del correo falla, realiza un rollback eliminando los datos insertados.
     * 
     * @param array $datos Parámetros adicionales (no utilizados, lee de $_POST).
     * @return void
     */
    public function create($datos)
    {

        $randomPassword = "";
        $chars = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789";
        $charLength = strlen($chars);
        for ($i = 0; $i < 12; $i++) {
            $randomPassword .= $chars[random_int(0, $charLength - 1)];
        }

        $encriptar = crypt($randomPassword, '$2a$07$asxx54ahjppf45sd87a5a4dDDGsystemdev$');
        $datos = array(
            "nombre" => $_POST["nombre"],
            "correo" => $_POST["usuario"],
            "pass1" => $encriptar,
            "rol" => $_POST["rol"],
            "tipo" => $_POST["tipo"]
        );

        $create = ModeloUsuarios::create("usuarios", $datos);
        $idUsuario = null;
        if (!empty($create) && is_array($create)) {
            foreach ($create as $key => $value) {
                $idUsuario = $value->id;
            }
        }

        if (!$idUsuario) {
            $json = array(
                "status" => 404,
                "detalle" => "Error al registrar el usuario en la base de datos."
            );
            echo json_encode($json, true);
            return;
        }

        // obtener registros de paginas rol   rol,pagina, crear, leer, actualizar, borrar, estado

        $paginasrol = ModeloPaginasRoles::show("paginasrol", $_POST["rol"]);

        // REGISTRAR LOG
        $token = $this->validar_token();
        $antes = "N/A";
        $despues = json_encode($paginasrol);
        $tipo = "Usuarios";
        $funcion =  "Nuevo";
        $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);

        foreach ($paginasrol as $key => $value) {

            $datos2 = array(
                "usuario" => $idUsuario,
                "rol" => $_POST["rol"],
                "pagina" => $value->pagina,
                "crear" => $value->crear,
                "leer" => $value->leer,
                "actualizar" => $value->actualizar,
                "borrar" => $value->borrar
            );

            $create2 = ModeloUsuariosPaginas::create("usuariospaginas", $datos2);
        }

        $emailEnviado = false;
        $mensajeErrorEmail = "";
        try {
            require_once "app/Services/MicrosoftGraphService.php";
            $graphService = new \App\Services\MicrosoftGraphService();
            $fromEmail = getenv('MS_GRAPH_USER_ID') ?: 'avisos@mih.cl';
            $destRecipients = trim($_POST["usuario"]);

            $asunto = "Bienvenido a MIHSystem - Credenciales de Acceso";

            $cuerpo = '<!DOCTYPE html>
                    <html> 
                    <head>
                      <title>BIENVENIDA MIHSYSTEM</title>
                    </head>
                    <body style="margin:0; padding:0; font-family:Arial, sans-serif; color:#646464;">
                      <table width="750" border="0" cellspacing="0" cellpadding="0" align="center" style="max-width:750px; width:100%;">
                        <!-- Header -->
                        <tr>
                          <td style="border-bottom:3px solid #f59d27; padding:15px 0;">
                            <table border="0" cellspacing="0" cellpadding="0" width="100%">
                              <tr>
                                <td width="60" valign="middle" style="padding-right:15px;">
                                  <img src="' . (defined('EMAIL_LOGO_URL') ? EMAIL_LOGO_URL : 'https://mihsystem.cl/assets/images/logo-mih.png') . '" alt="Logo de la Empresa" width="60" height="60" style="display:block; width:60px; height:auto;">
                                </td>
                                <td valign="middle">
                                  <p style="margin:0; font-size:18px; line-height:1.4; font-weight:bold; color:#f59d27;">MIHSystem</p>
                                  <p style="margin:5px 0 0 0; font-size:14px; line-height:1.4; color:#646464;">Credenciales de Acceso al Sistema</p>
                                </td>
                              </tr>
                            </table>
                          </td>
                        </tr>

                        <!-- Contenido principal -->
                        <tr>
                          <td style="padding:20px 15px; border:1px solid #ccc; margin-top:20px; border-top:none;">
                            <p style="font-size:14px; line-height:1.6; margin:0 0 15px 0;">Hola <strong>' . htmlspecialchars($_POST["nombre"], ENT_QUOTES, 'UTF-8') . '</strong>,</p>
                            <p style="font-size:14px; line-height:1.6; margin:0 0 15px 0;">Te damos la bienvenida a <strong>MIHSystem</strong>. Tu cuenta ha sido creada exitosamente por el administrador.</p>
                            <p style="font-size:14px; line-height:1.6; margin:0 0 20px 0;">Para ingresar al sistema, utiliza las siguientes credenciales de acceso:</p>
                            
                            <table width="100%" border="0" cellspacing="0" cellpadding="0" style="border-collapse:collapse; font-size:13px; margin-bottom:20px;">
                              <tr>
                                <td width="30%" style="padding:10px; border:1px solid #ccc; text-align:left; font-weight:bold; background-color:#fcfcfc;">Usuario/Email:</td>
                                <td width="70%" style="padding:10px; border:1px solid #ccc; text-align:left; font-family:monospace; font-size:14px; color:#333;">' . htmlspecialchars($_POST["usuario"], ENT_QUOTES, 'UTF-8') . '</td>
                              </tr>
                              <tr>
                                <td style="padding:10px; border:1px solid #ccc; text-align:left; font-weight:bold; background-color:#fcfcfc;">Contraseña:</td>
                                <td style="padding:10px; border:1px solid #ccc; text-align:left; font-family:monospace; font-size:14px; font-weight:bold; color:#e03e2d;">' . htmlspecialchars($randomPassword, ENT_QUOTES, 'UTF-8') . '</td>
                              </tr>
                            </table>

                            <div style="text-align:center; margin:25px 0;">
                              <a href="https://mihsystem.cl" target="_blank" style="background-color:#f59d27; color:#ffffff; padding:12px 25px; text-decoration:none; font-weight:bold; font-size:14px; border-radius:4px; display:inline-block;">
                                Acceder al Sistema (mihsystem.cl)
                              </a>
                            </div>
                          </td>
                        </tr>

                        <!-- Footer -->
                        <tr>
                          <td style="padding-top:20px;">
                            <p style="font-size:12px; text-align:left; color:#73a331; font-weight:bold; margin:0 0 10px 0;">Por favor, no imprimas este correo si no es necesario. Piensa en el medio ambiente</p>
                            <p style="color:grey; font-size:10px; margin:0 0 10px 0; line-height:1.2; text-align:left; border-bottom:1px solid #ccc; padding-bottom:8px;">
                              <strong>AVISO LEGAL:</strong> La presente información se envía únicamente a la persona a la que va dirigida
                              y puede contener información de carácter confidencial o privilegiada. Cualquier modificación, retransmisión,
                              difusión u otro uso de esta información por personas o entidades distintas a la persona a la que va dirigida
                              esta prohibida. Si usted lo ha recibido por error, por favor contacte con el remitente y borre el mensaje de
                              cualquier ordenador. <strong>Agencia de Embarques MIH</strong>, no asume ninguna responsabilidad derivada
                              del hecho de que terceras personas puedan llegar a conocer el contenido de este mensaje durante su
                              transmisión.
                            </p>
                          </td>
                        </tr>
                      </table>
                    </body>
                    </html>';

            $graphService->sendMail($fromEmail, $asunto, $cuerpo, $destRecipients);
            $emailEnviado = true;

            // Enviar correo de notificación a administradores sin contraseña
            try {
                $asuntoAviso = "Notificación - Nuevo Usuario Creado en MIHSystem";
                $cuerpoAviso = '<!DOCTYPE html>
                        <html> 
                        <head>
                          <title>AVISO DE NUEVO USUARIO</title>
                        </head>
                        <body style="margin:0; padding:0; font-family:Arial, sans-serif; color:#646464;">
                          <table width="750" border="0" cellspacing="0" cellpadding="0" align="center" style="max-width:750px; width:100%;">
                            <!-- Header -->
                            <tr>
                              <td style="border-bottom:3px solid #f59d27; padding:15px 0;">
                                <table border="0" cellspacing="0" cellpadding="0" width="100%">
                                  <tr>
                                    <td width="60" valign="middle" style="padding-right:15px;">
                                      <img src="' . (defined('EMAIL_LOGO_URL') ? EMAIL_LOGO_URL : 'https://mihsystem.cl/assets/images/logo-mih.png') . '" alt="Logo de la Empresa" width="60" height="60" style="display:block; width:60px; height:auto;">
                                    </td>
                                    <td valign="middle">
                                      <p style="margin:0; font-size:18px; line-height:1.4; font-weight:bold; color:#f59d27;">MIHSystem</p>
                                      <p style="margin:5px 0 0 0; font-size:14px; line-height:1.4; color:#646464;">Notificación de Registro</p>
                                    </td>
                                  </tr>
                                </table>
                              </td>
                            </tr>

                            <!-- Contenido principal -->
                            <tr>
                              <td style="padding:20px 15px; border:1px solid #ccc; margin-top:20px; border-top:none;">
                                <p style="font-size:14px; line-height:1.6; margin:0 0 15px 0;">Estimados,</p>
                                <p style="font-size:14px; line-height:1.6; margin:0 0 15px 0;">Se ha registrado un nuevo usuario en la plataforma <strong>MIHSystem</strong> con los siguientes datos:</p>
                                
                                <table width="100%" border="0" cellspacing="0" cellpadding="0" style="border-collapse:collapse; font-size:13px; margin-bottom:20px;">
                                  <tr>
                                    <td width="30%" style="padding:10px; border:1px solid #ccc; text-align:left; font-weight:bold; background-color:#fcfcfc;">Nombre:</td>
                                    <td width="70%" style="padding:10px; border:1px solid #ccc; text-align:left; font-family:monospace; font-size:14px; color:#333;">' . htmlspecialchars($_POST["nombre"], ENT_QUOTES, 'UTF-8') . '</td>
                                  </tr>
                                  <tr>
                                    <td style="padding:10px; border:1px solid #ccc; text-align:left; font-weight:bold; background-color:#fcfcfc;">Usuario/Email:</td>
                                    <td style="padding:10px; border:1px solid #ccc; text-align:left; font-family:monospace; font-size:14px; color:#333;">' . htmlspecialchars($_POST["usuario"], ENT_QUOTES, 'UTF-8') . '</td>
                                  </tr>
                                </table>

                                <div style="text-align:center; margin:25px 0;">
                                  <a href="https://mihsystem.cl" target="_blank" style="background-color:#f59d27; color:#ffffff; padding:12px 25px; text-decoration:none; font-weight:bold; font-size:14px; border-radius:4px; display:inline-block;">
                                    Ir a la plataforma (mihsystem.cl)
                                  </a>
                                </div>
                              </td>
                            </tr>

                            <!-- Footer -->
                            <tr>
                              <td style="padding-top:20px;">
                                <p style="font-size:12px; text-align:left; color:#73a331; font-weight:bold; margin:0 0 10px 0;">Por favor, no imprimas este correo si no es necesario. Piensa en el medio ambiente</p>
                                <p style="color:grey; font-size:10px; margin:0 0 10px 0; line-height:1.2; text-align:left; border-bottom:1px solid #ccc; padding-bottom:8px;">
                                  <strong>AVISO LEGAL:</strong> La presente información se envía únicamente a la persona a la que va dirigida
                                  y puede contener información de carácter confidencial o privilegiada. Cualquier modificación, retransmisión,
                                  difusión u otro uso de esta información por personas o entidades distintas a la persona a la que va dirigida
                                  esta prohibida. Si usted lo ha recibido por error, por favor contacte con el remitente y borre el mensaje de
                                  cualquier ordenador. <strong>Agencia de Embarques MIH</strong>, no asume ninguna responsabilidad derivada
                                  del hecho de que terceras personas puedan llegar a conocer el contenido de este mensaje durante su
                                  transmisión.
                                </p>
                              </td>
                            </tr>
                          </table>
                        </body>
                        </html>';
                $avisosRecipients = "mpereira@mih.cl,maq@mih.cl";
                $graphService->sendMail($fromEmail, $asuntoAviso, $cuerpoAviso, $avisosRecipients);
            } catch (\Throwable $exAviso) {
                error_log("ADVERTENCIA: No se pudo enviar notificación de creación de usuario a administradores: " . $exAviso->getMessage());
            }
        } catch (\Throwable $e) {
            $mensajeErrorEmail = $e->getMessage();
            error_log("ERROR ENVIANDO CORREO DE BIENVENIDA A " . $_POST["usuario"] . ": " . $mensajeErrorEmail);
        }

        if (!$emailEnviado) {
            // Revertir creación de usuariospaginas
            $stmtDelPages = Conexion::conectar()->prepare("DELETE FROM usuariospaginas WHERE usuario = :usuario_id");
            $stmtDelPages->bindParam(":usuario_id", $idUsuario, PDO::PARAM_INT);
            $stmtDelPages->execute();

            // Revertir creación de usuario (borrado físico)
            $stmtDelUser = Conexion::conectar()->prepare("DELETE FROM usuarios WHERE id = :id");
            $stmtDelUser->bindParam(":id", $idUsuario, PDO::PARAM_INT);
            $stmtDelUser->execute();

            $json = array(
                "status" => 500,
                "detalle" => "Error al registrar el usuario: No se pudo enviar el correo de bienvenida. Detalle: " . $mensajeErrorEmail
            );
            echo json_encode($json, true);
            return;
        }

        $json = array(
            "status" => 200,
            "detalle" => $create
        );
        echo json_encode($json, true);
    }

    /**
     * Desactiva (elimina lógicamente) un usuario en el sistema.
     * 
     * @param array $params Parámetros de la ruta que contienen el ID del usuario ('usuarios').
     * @return void
     */
    public function delete($params)
    {

        $id = $params["usuarios"];

        // REGISTRAR LOG
        $token = $this->validar_token();
        $antes = "N/A";
        $despues = "id " . $id;
        $tipo = "Usuarios";
        $funcion =  "Eliminar";
        $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);


        $delete = ModeloUsuarios::delete("usuarios", $id);

        /*=============================================
			Respuesta del modelo
		 =============================================*/

        if ($delete == "ok") {
            $json = array(
                "status" => 200,
                "detalle" => "Se ha borrado su Usuario con exito"
            );

            echo json_encode($json, true);

            return;
        } else {

            $json = array(

                "status" => 404,
                "detalle" => "No está autorizado para borrar "

            );

            echo json_encode($json, true);

            return;
        }
    }

    /**
     * Actualiza la información básica de un usuario.
     * 
     * @param array $datos Datos enviados en la petición (no utilizados, lee de $_POST).
     * @return void
     */
    public function update($datos)
    {

        $datos = array(
            "id" => $_POST["id"],
            "nombre" => $_POST["nombre"],
            "correo" => $_POST["correo"],
            "usuario" => $_POST["usuario"],
            "rol" => $_POST["rol"],
            "tipo" => $_POST["tipo"]
        );



        $usuario = ModeloUsuarios::show("usuarios", $_POST["id"]);


        $token = $this->validar_token();
        $antes = json_encode($usuario);
        $despues = json_encode($datos);
        $tipo = "Usuarios";
        $funcion =  "Actualizar";
        $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);

        $update = ModeloUsuarios::update("usuarios", $datos);



        if ($update == "ok") {

            $json = array(
                "status" => 200,
                "detalle" => "Registro exitoso, su Usuario ha sido actualizado"

            );

            echo json_encode($json, true);

            return;
        }
    }

    /**
     * Actualiza la contraseña de un usuario.
     * 
     * @param array $datos Datos enviados en la petición (no utilizados, lee de $_POST).
     * @return void
     */
    public function updatepass($datos)
    {
        $datos = array(
            "id" => $_POST["id"],
            "pass" => $_POST["pass"],
            "correo" => $_POST["usuario"]
        );
        $id = $_POST["id"];
        $pass = $_POST["pass"];
        $pass = trim($pass);
        $encriptar = crypt($pass, '$2a$07$asxx54ahjppf45sd87a5a4dDDGsystemdev$');
        $datos = array("id" => $id, "pass" => $encriptar);
        $update = ModeloUsuarios::updatepass("usuarios", $datos);

        if ($update == "ok") {

            $json = array(
                "status" => 200,
                "detalle" => "Registro exitoso, Password Usuario ha sido actualizado"
            );
            echo json_encode($json, true);
        }
        return;
    }

    /**
     * Método heredado para actualizar la contraseña (deshabilitado/sin uso).
     * 
     * @param array $params Parámetros de la petición.
     * @return void
     */
    public function updatepass2($params)
    {
        // 
    }

    /**
     * Muestra la información del perfil de agente de un usuario.
     * 
     * Si no existe, lo inicializa de forma preventiva en la tabla.
     * 
     * @param array $id Parámetros de la ruta que contienen el ID del usuario ('usuariosagente').
     * @return void
     */
    public function showagente($id)
    {

        // REGISTRAR LOG
        $token = $this->validar_token();
        $antes = "N/A";
        $despues = " id " . $id["usuariosagente"];
        $tipo = "Usuarios";
        $funcion =  "Ver Registro Agente";
        $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);

        $usuario = ModeloUsuarios::showagente("usuarioagente", $id["usuariosagente"]);

        if (!empty($usuario)) {

            $json = array(

                "status" => 200,
                "detalle" => $usuario

            );

            echo json_encode($json, true);
            return;
        } else {

            $usuarioCrear = ModeloUsuarios::createagente("usuarioagente", $id["usuariosagente"]);
            $usuario = ModeloUsuarios::showagente("usuarioagente", $id["usuariosagente"]);
            if (!empty($usuario)) {

                $json = array(

                    "status" => 200,
                    "detalle" => $usuario

                );
                echo json_encode($json, true);
                return;
            }
        }
    }

    /**
     * Actualiza la información del perfil de agente de un usuario.
     * 
     * @param array $params Parámetros de la ruta que contienen el ID del usuario ('usuarioagente').
     * @return void
     */
    public function updateagente($params)
    {

        $id = $params["usuarioagente"];
        parse_str(file_get_contents('php://input'), $datos);

        $datos = array(
            "id" => $id,
            "codigo" => $datos["codigo"],
            "rut" => $datos["rut"],
            "razon" => $datos["razon"],
            "direccion" => $datos["direccion"],
            "representante" => $datos["representante"],
            "region" => $datos["region"],
            "provincia" => $datos["provincia"],
            "comuna" => $datos["comuna"],
            "fono1" => $datos["fono1"],
            "fono2" => $datos["fono2"],
            "fax" => $datos["fax"],
            "correo" => $datos["correo"],
            "carnet" => $datos["carnet"],
            "despacho" => $datos["despacho"]
        );

        $agente = ModeloUsuarios::showagente("usuarioagente", $id);


        $token = $this->validar_token();
        $antes = json_encode($agente);
        $despues = json_encode($datos);
        $tipo = "Usuarios";
        $funcion =  "Actualizar agente";
        $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);

        $update = ModeloUsuarios::updateagente("usuarioagente", $datos);

        /*=============================================
							Respuesta del modelo
							=============================================*/

        if ($update == "ok") {

            $json = array(
                "status" => 200,
                "detalle" => "Registro exitoso, Password Usuario ha sido actualizado"

            );

            echo json_encode($json, true);

            return;
        }
    }

    /**
     * Muestra la información del perfil de empleado de un usuario.
     * 
     * Si no existe, lo inicializa de forma preventiva en la tabla.
     * 
     * @param array $id Parámetros de la ruta que contienen el ID del usuario ('usuariosemplea').
     * @return void
     */
    public function showempleado($id)
    {

        $usuario = ModeloUsuarios::showempleado("usuariosempleados", $id["usuariosemplea"]);

        if (!empty($usuario)) {

            $json = array(

                "status" => 200,
                "detalle" => $usuario

            );

            echo json_encode($json, true);
            return;
        } else {

            $usuarioCrear = ModeloUsuarios::createempleado("usuariosempleados", $id["usuariosemplea"]);
            $usuario = ModeloUsuarios::showempleado("usuariosempleados", $id["usuariosemplea"]);
            if (!empty($usuario)) {

                $json = array(

                    "status" => 200,
                    "detalle" => $usuario

                );
                echo json_encode($json, true);
                return;
            }
        }
    }


    /**
     * Actualiza la información del perfil de empleado de un usuario.
     * 
     * @param array $params Parámetros de la ruta que contienen el ID del usuario ('usuarioemplea').
     * @return void
     */
    public function updateempleado($params)
    {

        $id = $params["usuarioemplea"];


        parse_str(file_get_contents('php://input'), $datos);

        $datos = array(
            "id" => $id,
            "rut" => $datos["rut"],
            "fechaIng" => $datos["fechaIng"],
            "fechaNac" => $datos["fechaNac"],
            "apePat" => $datos["apePat"],
            "apeMat" => $datos["apeMat"],
            "nombres" => $datos["nombres"],
            "direccion" => $datos["direccion"],
            "region" => $datos["region"],
            "provincia" => $datos["provincia"],
            "comuna" => $datos["comuna"],
            "fono1" => $datos["fono1"],
            "fono2" => $datos["fono2"],
            "area" => $datos["area"],
            "cargo" => $datos["cargo"],
            "correo" => $datos["correo"],
            "seccion" => $datos["seccion"]
        );






        $update = ModeloUsuarios::updateempleado("usuariosempleados", $datos);

        /*=============================================
							Respuesta del modelo
							=============================================*/

        if ($update == "ok") {

            $json = array(
                "status" => 200,
                "detalle" => "Registro exitoso, Password Usuario ha sido actualizado"

            );

            echo json_encode($json, true);

            return;
        }
    }

    /**
     * Actualiza la información del perfil de cliente de un usuario.
     * 
     * @param array $params Parámetros de la ruta que contienen el ID del usuario ('usuarioclient').
     * @return void
     */
    public function updatecliente($params)
    {

        $id = $params["usuarioclient"];



        parse_str(file_get_contents('php://input'), $datos);


        $datos = array(
            "id" => $id,
            "rut" => $datos["rut"],
            "rutInter" => $datos["rutInter"],
            "comercial" => $datos["comercial"],
            "razon" => $datos["razon"],
            "nombres" => $datos["nombres"],
            "idCli" => $datos["idCli"],
            "brokerc" => $datos["brokerc"]
        );






        $update = ModeloUsuarios::updatecliente("usuariosclientes", $datos);

        /*=============================================
							Respuesta del modelo
							=============================================*/

        if ($update == "ok") {

            $json = array(
                "status" => 200,
                "detalle" => "Registro exitoso,  Usuario ha sido actualizado"

            );

            echo json_encode($json, true);

            return;
        }
    }



    /**
     * Muestra la información del perfil de consignatario de un usuario.
     * 
     * Si no existe, lo inicializa de forma preventiva en la tabla.
     * 
     * @param array $id Parámetros de la ruta que contienen el ID del usuario ('usuariosconsig').
     * @return void
     */
    public function showconsiganatario($id)
    {

        $usuario = ModeloUsuarios::showconsignatario("usuariosconsignatario", $id["usuariosconsig"]);

        if (!empty($usuario)) {

            $json = array(

                "status" => 200,
                "detalle" => $usuario

            );

            echo json_encode($json, true);
            return;
        } else {

            $usuarioCrear = ModeloUsuarios::createconsignatario("usuariosconsignatario", $id["usuariosconsig"]);
            $usuario = ModeloUsuarios::showconsignatario("usuariosconsignatario", $id["usuariosconsig"]);
            if (!empty($usuario)) {

                $json = array(

                    "status" => 200,
                    "detalle" => $usuario

                );
                echo json_encode($json, true);
                return;
            }
        }
    }



    /**
     * Actualiza la información del perfil de consignatario de un usuario.
     * 
     * @param array $params Parámetros de la ruta que contienen el ID del usuario ('usuarioconsig').
     * @return void
     */
    public function updateconsignatario($params)
    {

        $id = $params["usuarioconsig"];



        parse_str(file_get_contents('php://input'), $datos);


        $datos = array(
            "id" => $id,
            "nombre" => $datos["nombre"],
            "pais" => $datos["pais"],
            "direccion" => $datos["direccion"]
        );






        $update = ModeloUsuarios::updateconsignatario("usuariosconsignatario", $datos);

        /*=============================================
							Respuesta del modelo
							=============================================*/

        if ($update == "ok") {

            $json = array(
                "status" => 200,
                "detalle" => "Registro exitoso,  Usuario ha sido actualizado"

            );

            echo json_encode($json, true);

            return;
        }
    }


    /**
     * Muestra la información del perfil de cliente de un usuario.
     * 
     * Si no existe, lo inicializa de forma preventiva en la tabla.
     * 
     * @param array $id Parámetros de la ruta que contienen el ID del usuario ('usuariosclient').
     * @return void
     */
    public function showcliente($id)
    {

        $usuario = ModeloUsuarios::showcliente("usuariosclientes", $id["usuariosclient"]);

        if (!empty($usuario)) {

            $json = array(

                "status" => 200,
                "detalle" => $usuario

            );

            echo json_encode($json, true);
            return;
        } else {

            $usuarioCrear = ModeloUsuarios::createcliente("usuariosclientes", $id["usuariosclient"]);
            $usuario = ModeloUsuarios::showcliente("usuariosclientes", $id["usuariosclient"]);
            if (!empty($usuario)) {

                $json = array(

                    "status" => 200,
                    "detalle" => $usuario

                );
                echo json_encode($json, true);
                return;
            }
        }
    }



    /**
     * Genera una nueva contraseña temporal de forma aleatoria y la envía por email (recuperación).
     * 
     * @return void
     */
    public function createnp()
    {

        $numero_aleatorio = rand(1, 99999);

        $encriptar = crypt($numero_aleatorio, '$2a$07$asxx54ahjppf45sd87a5a4dDDGsystemdev$');

        $usuarioCrearNP = ModeloUsuarios::createnp("usuarios", $_POST["correo"], $encriptar);

        // El mensaje
        $mensaje = "Su nuevo Pass es " . $numero_aleatorio;

        // Enviarlo
        mail($_POST["correo"], 'Nuevo Password', $mensaje);

        $json = array(

            "status" => 404,
            "detalle" => $usuarioCrearNP,
        );

        echo json_encode($json, true);

        return;
    }


    /**
     * Valida si un usuario posee privilegios (leer, crear, actualizar, borrar) para acceder a una URL.
     * 
     * @param array $datos Datos enviados en la petición (no utilizados, lee de $_POST).
     * @return void
     */
    public function validarurl($datos)
    {

        $porciones = explode("-", $_POST["url"]);
        $cantidad = count($porciones);


        $url = "";
        if ($cantidad == "1") {
            $url = $porciones[0];
        }
        if ($cantidad == "2") {
            $url2 = $porciones[1];
        }
        if ($cantidad == "3") {
            $url = $porciones[0] . "-" . $porciones[1];
        }
        $url = $porciones[0];
        $url2 = isset($porciones[1]) ? $porciones[1] : "";

        $urlBase = $porciones[0];
        $urlAccion = isset($porciones[1]) ? $porciones[1] : "";

        // Módulos que no requieren validación de privilegios
        // 
        $bypassModules = ["instructivo", "reporteivv", "reporterae", "controloperativocliente", "saldosfavorproveedor", "ratificacionembarque", "controlgastos", "controldocumental", "reportedus"];

        // Si es un módulo de reporte especial, permitimos el acceso directamente
        if (in_array($urlBase, $bypassModules) && $urlAccion != "update") {
            $json = array(
                "status" => 200,
                "detalle" => $urlBase
            );
            echo json_encode($json, true);
            return;
        }

        if ($urlBase == "") {
            $url = "error";
        } else {
            $url = $urlBase;
        }

        $usuario = ModeloUsuarios::validarurl("usuarios", $url, $_POST["usuario"]);

        $acceso = $usuario[0][0];
        $contadorceros = 0;
        $urlacceso = "error";
        if ($acceso == "1") {

            $urlacceso = "error";


            if ($url2 == "create") {
                if ($usuario[0][1] == "1") {
                    $urlacceso = $porciones[0] . "-" . $porciones[1];
                } else {
                    $urlacceso = "error";
                }
            }
            if ($url2 == "read") {
                if ($usuario[0][2] == "1") {
                    $urlacceso = $porciones[0] . "-" . $porciones[1];
                } else {
                    $urlacceso = "error";
                }
            }
            if ($url2 == "update") {
                if ($usuario[0][3] == "1") {
                    $urlacceso = $porciones[0] . "-" . $porciones[1];
                } else {
                    $urlacceso = "error";
                }
            }
            if ($url2 == "delete") {
                if ($usuario[0][4] == "1") {
                    $urlacceso = $porciones[0] . "-" . $porciones[1];
                } else {
                    $urlacceso = "error";
                }
            }
            //validar solo control embarque
            if ($url2 == "detalle") {
                if ($usuario[0][1] == "1") {
                    $urlacceso = $porciones[0] . "-" . $porciones[1];
                } else {
                    $urlacceso = "error";
                }
            }
            if ($url2 == "detalleupdate") {
                if ($usuario[0][1] == "1") {
                    $urlacceso = $porciones[0] . "-" . $porciones[1];
                } else {
                    $urlacceso = "error";
                }
            }
            if ($url2 == "detallenew") {
                if ($usuario[0][1] == "1") {
                    $urlacceso = $porciones[0] . "-" . $porciones[1];
                } else {
                    $urlacceso = "error";
                }
            }
            if ($url2 == "encabezado") {
                if ($usuario[0][1] == "1") {
                    $urlacceso = $porciones[0] . "-" . $porciones[1];
                } else {
                    $urlacceso = "error";
                }
            }
            if ($url2 == "encabezadoupdate") {
                if ($usuario[0][1] == "1") {
                    $urlacceso = $porciones[0] . "-" . $porciones[1];
                } else {
                    $urlacceso = "error";
                }
            }
            if ($url2 == "encabezadover") {
                if ($usuario[0][1] == "1") {
                    $urlacceso = $porciones[0] . "-" . $porciones[1];
                } else {
                    $urlacceso = "error";
                }
            }
            if ($url2 == "guias") {
                if ($usuario[0][1] == "1") {
                    $urlacceso = $porciones[0] . "-" . $porciones[1];
                } else {
                    $urlacceso = "error";
                }
            }
            if ($url2 == "guiassindus") {
                if ($usuario[0][1] == "1") {
                    $urlacceso = $porciones[0] . "-" . $porciones[1];
                } else {
                    $urlacceso = "error";
                }
            }
            if ($url2 == "carga") {
                if ($usuario[0][1] == "1") {
                    $urlacceso = $porciones[0] . "-" . $porciones[1];
                } else {
                    $urlacceso = "error";
                }
            }
            if ($url2 == "honorarios") {
                if ($usuario[0][1] == "1") {
                    $urlacceso = $porciones[0] . "-" . $porciones[1];
                } else {
                    $urlacceso = "error";
                }
            }
            if ($url2 == "honorariosdetalle") {
                if ($usuario[0][1] == "1") {
                    $urlacceso = $porciones[0] . "-" . $porciones[1];
                } else {
                    $urlacceso = "error";
                }
            }
            if ($url2 == "servicios") {
                if ($usuario[0][1] == "1") {
                    $urlacceso = $porciones[0] . "-" . $porciones[1];
                } else {
                    $urlacceso = "error";
                }
            }

            if ($url == "instructivoembarque") {
                if ($url2 == "create") {
                    if ($usuario[0][1] == "1") {
                        $urlacceso = $porciones[0] . "-" . $porciones[1];
                    } else {
                        $urlacceso = "error";
                    }
                } else if (($url2 == "update")) {
                    $urlacceso = $porciones[0] . "-" . $porciones[1];
                } else {
                    if ($usuario[0][1] == "1") {
                        $urlacceso = $porciones[0];
                    } else {
                        $urlacceso = "error";
                    }
                }
            }

            if ($url2 == "") {
                if ($usuario[0][1] == "1" ||  $usuario[0][2] == "1" ||  $usuario[0][3] == "1" ||  $usuario[0][4] == "1") {
                    $urlacceso = $porciones[0];
                } else {
                    $urlacceso = "error";
                }
            }
        } else {
            $urlacceso = "error";
        }

        if (!empty($usuario)) {

            $json = array(

                "status" => 200,
                "detalle" => $urlacceso

            );

            echo json_encode($json, true);
            return;
        } else {
            $json = array(

                "status" => 200,
                "detalle" => $urlacceso

            );

            echo json_encode($json, true);

            return;
        }
    }
}
