<?php

require_once "conexion.php";

/**
 * Modelo de Usuarios
 * 
 * Clase que gestiona todas las operaciones SQL y consultas de base de datos
 * para la tabla de usuarios y sus perfiles relacionados (agentes, empleados, clientes, consignatarios).
 */
class ModeloUsuarios {

    /**
     * Valida si un usuario posee privilegios para acceder a una URL específica.
     * 
     * @param string $tabla Nombre de la tabla (no utilizada en consulta fija).
     * @param string $url URL a validar.
     * @param int $usuario ID del usuario.
     * @return array
     */
    static public function validarurl($tabla, $url, $usuario){
        $stmt = Conexion::conectar()->prepare("SELECT 1 as cantidad, c.crear, c.leer, c.actualizar, c.borrar
                          FROM usuarios a
                          INNER JOIN roles b ON a.rol = b.id
                          INNER JOIN paginasrol c ON b.id = c.rol
                          INNER JOIN paginas d ON d.id = c.pagina
                          WHERE a.id = :id
                            AND d.urlpagina = :url");
     
        $stmt->bindParam(":id", $usuario, PDO::PARAM_INT);
        $stmt->bindParam(":url", $url, PDO::PARAM_STR);
     
        $stmt->execute();
        $resultado = $stmt->fetchAll();
        $stmt->closeCursor();
        $stmt = null;
        return $resultado;
    }

    /**
     * Obtiene todos los usuarios activos y sus roles.
     * 
     * @param string $tabla Nombre de la tabla de usuarios.
     * @return array
     */
    static public function index($tabla){
        $stmt = Conexion::conectar()->prepare("SELECT a.id, a.nombre, a.usuario, a.rol, a.tipo, a.estado, a.fecha, a.fechamodificacion, b.nombre as nombrerol
                                                FROM $tabla a
                                                INNER JOIN roles b ON a.rol = b.id
                                                WHERE a.estado = 1");

        $stmt->execute();
        $resultado = $stmt->fetchAll(PDO::FETCH_CLASS);
        $stmt->closeCursor();
        $stmt = null;
        return $resultado;
    }

    /**
     * Registra un nuevo usuario en la base de datos.
     * 
     * @param string $tabla Nombre de la tabla de usuarios.
     * @param array $datos Datos del nuevo usuario.
     * @return array
     */
    static public function create($tabla, $datos){
        $stmt = Conexion::conectar()->prepare("INSERT INTO $tabla(nombre, usuario, pass, rol, tipo, estado) VALUES (:nombre, :correo, :pass, :rol, :tipo, 1)");

        $stmt->bindParam(":nombre", $datos["nombre"], PDO::PARAM_STR);
        $stmt->bindParam(":correo", $datos["correo"], PDO::PARAM_STR);
        $stmt->bindParam(":pass", $datos["pass1"], PDO::PARAM_STR);
        $stmt->bindParam(":rol", $datos["rol"], PDO::PARAM_INT);
        $stmt->bindParam(":tipo", $datos["tipo"], PDO::PARAM_INT);

        if ($stmt->execute()) {
            $lastId = Conexion::conectar()->lastInsertId();
            $stmt->closeCursor();
            $stmt = null;

            $obj = new stdClass();
            $obj->id = $lastId;
            return [$obj];
        } else {
            $errorInfo = $stmt->errorInfo();
            $json = array(
                "status" => 404,
                "detalle" => isset($errorInfo[2]) ? $errorInfo[2] : "Error al insertar el usuario."
            );
            echo json_encode($json, true);
            $stmt->closeCursor();
            $stmt = null;
            return null;
        }
    }

    /**
     * Obtiene los datos detallados de un usuario específico.
     * 
     * @param string $tabla Nombre de la tabla de usuarios.
     * @param int $id ID del usuario.
     * @return array
     */
    static public function show($tabla, $id){
        $stmt = Conexion::conectar()->prepare("SELECT * FROM $tabla WHERE id = :id");
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);

        $stmt->execute();
        $resultado = $stmt->fetchAll(PDO::FETCH_CLASS);
        $stmt->closeCursor();
        $stmt = null;
        return $resultado;
    }

    /**
     * Desactiva lógicamente un usuario (cambia estado a 0).
     * 
     * @param string $tabla Nombre de la tabla de usuarios.
     * @param int $id ID del usuario a eliminar.
     * @return string
     */
    static public function delete($tabla, $id){
        $stmt = Conexion::conectar()->prepare("UPDATE $tabla SET estado = 0, fechamodificacion = NOW() WHERE id = :id");
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);

        if ($stmt->execute()) {
            $stmt->closeCursor();
            $stmt = null;
            return "ok";
        } else {
            $stmt->closeCursor();
            $stmt = null;
            return "error";
        }
    }

    /**
     * Actualiza la información básica de un usuario.
     * 
     * @param string $tabla Nombre de la tabla de usuarios.
     * @param array $datos Datos a actualizar.
     * @return string|void
     */
    static public function update($tabla, $datos){
        $stmt = Conexion::conectar()->prepare("UPDATE $tabla
                                                SET nombre = :nombre,
                                                    usuario = :correo,
                                                    rol = :rol,
                                                    tipo = :tipo,
                                                    fechamodificacion = NOW()
                                                WHERE id = :id");

        $stmt->bindParam(":nombre", $datos["nombre"], PDO::PARAM_STR);
        $stmt->bindParam(":correo", $datos["correo"], PDO::PARAM_STR);
        $stmt->bindParam(":rol", $datos["rol"], PDO::PARAM_STR);
        $stmt->bindParam(":tipo", $datos["tipo"], PDO::PARAM_STR);
        $stmt->bindParam(":id", $datos["id"], PDO::PARAM_INT);

        if ($stmt->execute()) {
            $stmt->closeCursor();
            $stmt = null;
            return "ok";
        } else {
            $errorInfo = $stmt->errorInfo();
            $json = array(
                "status" => 404,
                "detalle" => isset($errorInfo[2]) ? $errorInfo[2] : "Error al actualizar el usuario."
            );
            echo json_encode($json, true);
            $stmt->closeCursor();
            $stmt = null;
            return;
        }
    }

    /**
     * Actualiza la contraseña encriptada de un usuario.
     * 
     * @param string $tabla Nombre de la tabla de usuarios.
     * @param array $datos Datos que contienen la nueva contraseña y el ID.
     * @return string|void
     */
    static public function updatepass($tabla, $datos){
        $stmt = Conexion::conectar()->prepare("UPDATE $tabla SET pass = :pass, fechamodificacion = NOW() WHERE id = :id");
        $stmt->bindParam(":pass", $datos["pass"], PDO::PARAM_STR);
        $stmt->bindParam(":id", $datos["id"], PDO::PARAM_INT);

        if ($stmt->execute()) {
            $stmt->closeCursor();
            $stmt = null;
            return "ok";
        } else {
            $errorInfo = $stmt->errorInfo();
            $json = array(
                "status" => 404,
                "detalle" => isset($errorInfo[2]) ? $errorInfo[2] : "Error al actualizar la contraseña."
            );
            echo json_encode($json, true);
            $stmt->closeCursor();
            $stmt = null;
            return;
        }
    }

    /**
     * Obtiene la información del perfil de agente de un usuario.
     * 
     * @param string $tabla Nombre de la tabla de agentes.
     * @param int $id ID de usuario asociado.
     * @return array
     */
    static public function showagente($tabla, $id){
        $stmt = Conexion::conectar()->prepare("SELECT * FROM $tabla WHERE usuario = :id");
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);

        $stmt->execute();
        $resultado = $stmt->fetchAll(PDO::FETCH_CLASS);
        $stmt->closeCursor();
        $stmt = null;
        return $resultado;
    }

    /**
     * Inicializa un perfil de agente para un usuario.
     * 
     * @param string $tabla Nombre de la tabla de agentes.
     * @param int $usuario ID del usuario.
     * @return string|void
     */
    static public function createagente($tabla, $usuario){
        $stmt = Conexion::conectar()->prepare("INSERT INTO $tabla(usuario, estado) VALUES (:usuario, 1)");
        $stmt->bindParam(":usuario", $usuario, PDO::PARAM_INT);

        if ($stmt->execute()) {
            $stmt->closeCursor();
            $stmt = null;
            return "ok";
        } else {
            $errorInfo = $stmt->errorInfo();
            $json = array(
                "status" => 404,
                "detalle" => isset($errorInfo[2]) ? $errorInfo[2] : "Error al inicializar agente."
            );
            echo json_encode($json, true);
            $stmt->closeCursor();
            $stmt = null;
            return;
        }
    }

    /**
     * Actualiza el perfil de agente asociado a un usuario.
     * 
     * @param string $tabla Nombre de la tabla de agentes.
     * @param array $datos Datos a actualizar.
     * @return string|void
     */
    static public function updateagente($tabla, $datos){
        $stmt = Conexion::conectar()->prepare("UPDATE $tabla
                                                SET  codigo = :codigo,
                                                     rut = :rut,
                                                     razonsocial = :razon,
                                                     direccion = :direccion,
                                                     representante = :representante,
                                                     fono1 = :fono1,
                                                     fono2 = :fono2,
                                                     fax = :fax,
                                                     correo = :correo,
                                                     carnet = :carnet,
                                                     despacho = :despacho,
                                                     region = :region,
                                                     provincia = :provincia,
                                                     comuna = :comuna
                                                WHERE usuario = :id");

        $stmt->bindParam(":codigo", $datos["codigo"], PDO::PARAM_STR);
        $stmt->bindParam(":rut", $datos["rut"], PDO::PARAM_STR);
        $stmt->bindParam(":razon", $datos["razon"], PDO::PARAM_STR);
        $stmt->bindParam(":direccion", $datos["direccion"], PDO::PARAM_STR);
        $stmt->bindParam(":representante", $datos["representante"], PDO::PARAM_STR);
        $stmt->bindParam(":fono1", $datos["fono1"], PDO::PARAM_STR);
        $stmt->bindParam(":fono2", $datos["fono2"], PDO::PARAM_STR);
        $stmt->bindParam(":fax", $datos["fax"], PDO::PARAM_STR);
        $stmt->bindParam(":correo", $datos["correo"], PDO::PARAM_STR);
        $stmt->bindParam(":carnet", $datos["carnet"], PDO::PARAM_STR);
        $stmt->bindParam(":despacho", $datos["despacho"], PDO::PARAM_STR);
        $stmt->bindParam(":region", $datos["region"], PDO::PARAM_INT);
        $stmt->bindParam(":provincia", $datos["provincia"], PDO::PARAM_INT);
        $stmt->bindParam(":comuna", $datos["comuna"], PDO::PARAM_INT);
        $stmt->bindParam(":id", $datos["id"], PDO::PARAM_INT);

        if ($stmt->execute()) {
            $stmt->closeCursor();
            $stmt = null;
            return "ok";
        } else {
            $errorInfo = $stmt->errorInfo();
            $json = array(
                "status" => 404,
                "detalle" => isset($errorInfo[2]) ? $errorInfo[2] : "Error al actualizar agente."
            );
            echo json_encode($json, true);
            $stmt->closeCursor();
            $stmt = null;
            return;
        }
    }

    /**
     * Obtiene la información del perfil de empleado de un usuario.
     * 
     * @param string $tabla Nombre de la tabla de empleados.
     * @param int $id ID de usuario asociado.
     * @return array
     */
    static public function showempleado($tabla, $id){
        $stmt = Conexion::conectar()->prepare("SELECT * FROM $tabla WHERE usuario = :id");
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);

        $stmt->execute();
        $resultado = $stmt->fetchAll(PDO::FETCH_CLASS);
        $stmt->closeCursor();
        $stmt = null;
        return $resultado;
    }

    /**
     * Inicializa un perfil de empleado para un usuario.
     * 
     * @param string $tabla Nombre de la tabla de empleados.
     * @param int $usuario ID del usuario.
     * @return string|void
     */
    static public function createempleado($tabla, $usuario){
        $stmt = Conexion::conectar()->prepare("INSERT INTO $tabla(usuario, estado) VALUES (:usuario, 1)");
        $stmt->bindParam(":usuario", $usuario, PDO::PARAM_INT);

        if ($stmt->execute()) {
            $stmt->closeCursor();
            $stmt = null;
            return "ok";
        } else {
            $errorInfo = $stmt->errorInfo();
            $json = array(
                "status" => 404,
                "detalle" => isset($errorInfo[2]) ? $errorInfo[2] : "Error al inicializar empleado."
            );
            echo json_encode($json, true);
            $stmt->closeCursor();
            $stmt = null;
            return;
        }
    }

    /**
     * Actualiza el perfil de empleado asociado a un usuario.
     * 
     * @param string $tabla Nombre de la tabla de empleados.
     * @param array $datos Datos a actualizar.
     * @return string|void
     */
    static public function updateempleado($tabla, $datos){
        $stmt = Conexion::conectar()->prepare("UPDATE $tabla
                                                SET  rut = :rut,
                                                     fechaingreso = :fechaIng,
                                                     fechanacimiento = :fechaNac,
                                                     apellidopaterno = :apePat,
                                                     apellidomaterno = :apeMat,
                                                     nombres = :nombres,
                                                     direccion = :direccion,
                                                     region = :region,
                                                     provincia = :provincia,
                                                     comuna = :comuna,
                                                     fono1 = :fono1,
                                                     fono2 = :fono2,
                                                     area = :area,
                                                     cargo = :cargo,
                                                     email = :correo,
                                                     seccion = :seccion
                                                WHERE usuario = :id");

        $stmt->bindParam(":rut", $datos["rut"], PDO::PARAM_STR);
        $stmt->bindParam(":fechaIng", $datos["fechaIng"], PDO::PARAM_STR);
        $stmt->bindParam(":fechaNac", $datos["fechaNac"], PDO::PARAM_STR);
        $stmt->bindParam(":apePat", $datos["apePat"], PDO::PARAM_STR);
        $stmt->bindParam(":apeMat", $datos["apeMat"], PDO::PARAM_STR);
        $stmt->bindParam(":nombres", $datos["nombres"], PDO::PARAM_STR);
        $stmt->bindParam(":direccion", $datos["direccion"], PDO::PARAM_STR);
        $stmt->bindParam(":region", $datos["region"], PDO::PARAM_STR);
        $stmt->bindParam(":provincia", $datos["provincia"], PDO::PARAM_STR);
        $stmt->bindParam(":comuna", $datos["comuna"], PDO::PARAM_STR);
        $stmt->bindParam(":fono1", $datos["fono1"], PDO::PARAM_STR);
        $stmt->bindParam(":fono2", $datos["fono2"], PDO::PARAM_STR);
        $stmt->bindParam(":area", $datos["area"], PDO::PARAM_INT);
        $stmt->bindParam(":cargo", $datos["cargo"], PDO::PARAM_INT);
        $stmt->bindParam(":correo", $datos["correo"], PDO::PARAM_STR);
        $stmt->bindParam(":seccion", $datos["seccion"], PDO::PARAM_STR);
        $stmt->bindParam(":id", $datos["id"], PDO::PARAM_INT);

        if ($stmt->execute()) {
            $stmt->closeCursor();
            $stmt = null;
            return "ok";
        } else {
            $errorInfo = $stmt->errorInfo();
            $json = array(
                "status" => 404,
                "detalle" => isset($errorInfo[2]) ? $errorInfo[2] : "Error al actualizar empleado."
            );
            echo json_encode($json, true);
            $stmt->closeCursor();
            $stmt = null;
            return;
        }
    }

    /**
     * Actualiza el perfil de cliente asociado a un usuario.
     * 
     * @param string $tabla Nombre de la tabla de clientes.
     * @param array $datos Datos a actualizar.
     * @return string|void
     */
    static public function updatecliente($tabla, $datos){
        $stmt = Conexion::conectar()->prepare("UPDATE $tabla
                                                SET  rut = :rut,
                                                     rutinter = :rutInter,
                                                     comercial = :comercial,
                                                     razon = :razon,
                                                     nombres = :nombres,
                                                     idcliente = :idCli,
                                                     brokerc = :brokerc
                                                WHERE usuario = :id");

        $stmt->bindParam(":rut", $datos["rut"], PDO::PARAM_STR);
        $stmt->bindParam(":rutInter", $datos["rutInter"], PDO::PARAM_STR);
        $stmt->bindParam(":comercial", $datos["comercial"], PDO::PARAM_STR);
        $stmt->bindParam(":razon", $datos["razon"], PDO::PARAM_STR);
        $stmt->bindParam(":nombres", $datos["nombres"], PDO::PARAM_STR);
        $stmt->bindParam(":idCli", $datos["idCli"], PDO::PARAM_STR);
        $stmt->bindParam(":brokerc", $datos["brokerc"], PDO::PARAM_STR);
        $stmt->bindParam(":id", $datos["id"], PDO::PARAM_INT);

        if ($stmt->execute()) {
            $stmt->closeCursor();
            $stmt = null;
            return "ok";
        } else {
            $errorInfo = $stmt->errorInfo();
            $json = array(
                "status" => 404,
                "detalle" => isset($errorInfo[2]) ? $errorInfo[2] : "Error al actualizar cliente."
            );
            echo json_encode($json, true);
            $stmt->closeCursor();
            $stmt = null;
            return;
        }
    }

    /**
     * Obtiene la información del perfil de consignatario de un usuario.
     * 
     * @param string $tabla Nombre de la tabla de consignatarios.
     * @param int $id ID de usuario asociado.
     * @return array
     */
    static public function showconsignatario($tabla, $id){
        $stmt = Conexion::conectar()->prepare("SELECT * FROM $tabla WHERE usuario = :id");
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);

        $stmt->execute();
        $resultado = $stmt->fetchAll(PDO::FETCH_CLASS);
        $stmt->closeCursor();
        $stmt = null;
        return $resultado;
    }

    /**
     * Inicializa un perfil de consignatario para un usuario.
     * 
     * @param string $tabla Nombre de la tabla de consignatarios.
     * @param int $usuario ID del usuario.
     * @return string|void
     */
    static public function createconsignatario($tabla, $usuario){
        $stmt = Conexion::conectar()->prepare("INSERT INTO $tabla(usuario, estado) VALUES (:usuario, 1)");
        $stmt->bindParam(":usuario", $usuario, PDO::PARAM_INT);

        if ($stmt->execute()) {
            $stmt->closeCursor();
            $stmt = null;
            return "ok";
        } else {
            $errorInfo = $stmt->errorInfo();
            $json = array(
                "status" => 404,
                "detalle" => isset($errorInfo[2]) ? $errorInfo[2] : "Error al inicializar consignatario."
            );
            echo json_encode($json, true);
            $stmt->closeCursor();
            $stmt = null;
            return;
        }
    }

    /**
     * Actualiza el perfil de consignatario asociado a un usuario.
     * 
     * @param string $tabla Nombre de la tabla de consignatarios.
     * @param array $datos Datos a actualizar.
     * @return string|void
     */
    static public function updateconsignatario($tabla, $datos){
        $stmt = Conexion::conectar()->prepare("UPDATE $tabla
                                                SET  nombre = :nombre,
                                                     paisdestino = :pais,
                                                     direccion = :direccion
                                                WHERE usuario = :id");

        $stmt->bindParam(":nombre", $datos["nombre"], PDO::PARAM_STR);
        $stmt->bindParam(":pais", $datos["pais"], PDO::PARAM_INT);
        $stmt->bindParam(":direccion", $datos["direccion"], PDO::PARAM_STR);
        $stmt->bindParam(":id", $datos["id"], PDO::PARAM_INT);

        if ($stmt->execute()) {
            $stmt->closeCursor();
            $stmt = null;
            return "ok";
        } else {
            $errorInfo = $stmt->errorInfo();
            $json = array(
                "status" => 404,
                "detalle" => isset($errorInfo[2]) ? $errorInfo[2] : "Error al actualizar consignatario."
            );
            echo json_encode($json, true);
            $stmt->closeCursor();
            $stmt = null;
            return;
        }
    }

    /**
     * Obtiene la información del perfil de cliente de un usuario.
     * 
     * @param string $tabla Nombre de la tabla de clientes.
     * @param int $id ID de usuario asociado.
     * @return array
     */
    static public function showcliente($tabla, $id){
        $stmt = Conexion::conectar()->prepare("SELECT * FROM $tabla WHERE usuario = :id");
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);

        $stmt->execute();
        $resultado = $stmt->fetchAll(PDO::FETCH_CLASS);
        $stmt->closeCursor();
        $stmt = null;
        return $resultado;
    }

    /**
     * Inicializa un perfil de cliente para un usuario.
     * 
     * @param string $tabla Nombre de la tabla de clientes.
     * @param int $usuario ID del usuario.
     * @return string|void
     */
    static public function createcliente($tabla, $usuario){
        $stmt = Conexion::conectar()->prepare("INSERT INTO $tabla(usuario, estado) VALUES (:usuario, 1)");
        $stmt->bindParam(":usuario", $usuario, PDO::PARAM_INT);

        if ($stmt->execute()) {
            $stmt->closeCursor();
            $stmt = null;
            return "ok";
        } else {
            $errorInfo = $stmt->errorInfo();
            $json = array(
                "status" => 404,
                "detalle" => isset($errorInfo[2]) ? $errorInfo[2] : "Error al inicializar cliente."
            );
            echo json_encode($json, true);
            $stmt->closeCursor();
            $stmt = null;
            return;
        }
    }

    /**
     * Genera una nueva contraseña temporal y la asocia al correo del usuario.
     * 
     * @param string $tabla Nombre de la tabla de usuarios.
     * @param string $correo Correo del usuario.
     * @param string $pass Contraseña encriptada.
     * @return string
     */
    static public function createnp($tabla, $correo, $pass){
        $stmt = Conexion::conectar()->prepare("UPDATE $tabla SET pass = :pass, fechamodificacion = NOW() WHERE usuario = :correo");

        $stmt->bindParam(":pass", $pass, PDO::PARAM_STR);
        $stmt->bindParam(":correo", $correo, PDO::PARAM_STR);

        if ($stmt->execute()) {
            $stmt->closeCursor();
            $stmt = null;
            return "ok";
        } else {
            $stmt->closeCursor();
            $stmt = null;
            return "error";
        }
    }
}