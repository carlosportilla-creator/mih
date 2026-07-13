<?php

require_once "ControladorBase.php";
require_once "modelo/solicitudesdepago.modelo.php";
require_once "Log.php";

class Solicitudesdepago extends ControladorBase
{
    public function obtnotasdecobro()
    {
        $token = $this->validar_token();
        $antes = "Listar Registros INDEX";
        $despues = "N/A";
        $tipo = "Solicitudes de Pago";
        $funcion = "Listar Todo";
        $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);
        $certificacion =  ModeloSolicitudesdepago::obtnotasdecobro("notadecobro");

        $json = array(
            "status" => 200,
            "detalle" => $certificacion
        );
        echo json_encode($certificacion, true);
        return;
    }

    public function update($datos)
    {
        $datos = array(
            "id" => $_POST["id"],
            "correo" => $_POST["correo"],
            "rut_cliente" => $_POST["rut_cliente"],
            "notas" => $_POST["notas"],
            "cantidad" => $_POST["cantidad"],
            "monto" => $_POST["monto"],
            "usuario" => $_POST["usuario"]
        );
        $token = $this->validar_token();
        $antes = "N/A";
        $despues = json_encode($datos);
        $tipo = "solicitudesdepago";
        $funcion =  "Update";
        $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);
        $create = ModeloSolicitudesdepago::update("solicitudesdepago", $datos);
        
        if ($create === "ok") {
            $json = array(
                "status" => 200,
                "detalle" => $create
            );
        } else {
            $json = array(
                "status" => 400,
                "detalle" => $create
            );
        }
        
        echo json_encode($json, true);
        return;
    }
    public function updatenota($datos)
    {
        $datos = array(
            "id" => $_POST["id"],
            "nota" => $_POST["nota"],
            "usuario" => $_POST["usuario"]
        );
        $token = $this->validar_token();
        $antes = "N/A";
        $despues = json_encode($datos);
        $tipo = "solicitudesdepago";
        $funcion =  "Update";
        $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);
        $create = ModeloSolicitudesdepago::updatenota("solicitudesdepago", $datos);
        $json = array(
            "status" => 200,
            "detalle" => $create
        );
        echo json_encode($json, true);

        return;
    }

    public function reversarNota($datos)
    {
        $token = $this->validar_token();
        $antes = "Folio: " . $_POST["id"];
        $despues = "Reversado por usuario: " . $_POST["usuario"];
        $tipo = "solicitudesdepago";
        $funcion =  "ReversarNota";
        $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);
        
        $result = ModeloSolicitudesdepago::reversarNota("solicitudesdepago", $_POST["id"]);
        
        if ($result == "ok") {
            echo json_encode("ok");
        } else {
            echo json_encode($result);
        }
        return;
    }

    public function obtsolicitudesdepago()
    {
        $token = $this->validar_token();
        $antes = "Listar Registros INDEX";
        $despues = "N/A";
        $tipo = "Solicitudes de Pago";
        $funcion = "Listar Todo";
        $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);
        $certificacion =  ModeloSolicitudesdepago::obtsolicitudesdepago("solicitudesdepago");
        $json = array(
            "status" => 200,
            "detalle" => $certificacion
        );
        echo json_encode($certificacion, true);
        return;
    }

    public function obtsolicitudesdepagoproc()
    {
        $token = $this->validar_token();
        $antes = "Listar Registros INDEX";
        $despues = "N/A";
        $tipo = "Solicitudes de Pago";
        $funcion = "Listar Todo";
        $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);
        $certificacion =  ModeloSolicitudesdepago::obtsolicitudesdepagoproc("solicitudesdepago");
        $json = array(
            "status" => 200,
            "detalle" => $certificacion
        );
        echo json_encode($certificacion, true);
        return;
    }
    public function showadjuntos($id)
    {
        $token = $this->validar_token();
        $antes = "N/A";
        $despues = " id " . $id["siniestroadjuntos"];
        $tipo = "Eventos";
        $funcion =  "Ver Registro";
        $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);
        $usuario = ModeloSolicitudesdepago::showadjuntos("solicitudesdepago_adjunto", $id["solicitudesadjuntos"]);
        if (!empty($usuario)) {
            $json = array(
                "status" => 200,
                "detalle" => $usuario
            );
            echo json_encode($usuario, true);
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

    public function createadjunto($datos)
    {
        $datos = array(
            "indice" => $_POST["indice"],
            "nombre" => $_POST["nombre"],
            "ruta" => $_POST["ruta"],
            "usuario" => $_POST["usuario"]
        );

        $create = ModeloSolicitudesdepago::createadjunto("solicitudesdepago_adjunto", $datos);
        foreach ($create as $key => $value) {
            $idUsuario = $value->id;
        }
        $json = array(
            "status" => 200,
            "detalle" => $idUsuario
        );
        echo json_encode($create, true);
        return;
        echo json_encode($create, true);
        if ($create == "ok") {
            $json = array(
                "status" => 200,
                "detalle" => "Registro exitoso, ha sido creado"
            );
            echo json_encode($create, true);
            return;
        } else {
            $json = array(
                "status" => 200,
                "detalle" => "error al registrar"
            );
            echo json_encode($json, true);
            return;
        }
    }

    public function deleteadjunto($id)
    {
        $idAdjunto = $id["solicitudesadjuntodelete"];

        $delete = ModeloSolicitudesdepago::deleteadjunto("solicitudesdepago_adjunto", $idAdjunto);

        if ($delete == "ok") {
            $json = array(
                "status" => 200,
                "detalle" => $delete
            );
            if (!headers_sent()) {
                header('Content-Type: application/json; charset=utf-8');
            }
            echo json_encode($json);
            return;
        }
    }

    /**
     * Elimina lógicamente una solicitud de pago en estado Borrador (1).
     * @param array $id Arreglo con el ID a eliminar
     * @return void
     * @api
     */
    public function delete($id)
    {
        $idSP = $id["solicitudesdepagodelete"];

        // Verificar el estado de la solicitud
        $stmt = Conexion::conectar()->prepare("SELECT estado FROM solicitudesdepago WHERE id = :id");
        $stmt->bindParam(":id", $idSP, PDO::PARAM_INT);
        $stmt->execute();
        $registro = $stmt->fetch(PDO::FETCH_ASSOC);
        $stmt->closeCursor();

        if (!$registro) {
            $json = array("status" => 404, "detalle" => "Solicitud no encontrada.");
            echo json_encode($json);
            return;
        }

        if ($registro["estado"] != 1 && $registro["estado"] != 0) {
            $json = array(
                "status" => 403,
                "detalle" => "La solicitud no puede ser eliminada porque no se encuentra en estado Borrador."
            );
            if (!headers_sent()) {
                header('Content-Type: application/json; charset=utf-8');
            }
            echo json_encode($json);
            return;
        }

        $delete = ModeloSolicitudesdepago::delete("solicitudesdepago", $idSP);

        if ($delete == "ok") {
            $json = array(
                "status" => 200,
                "detalle" => "Solicitud eliminada exitosamente."
            );
            if (!headers_sent()) {
                header('Content-Type: application/json; charset=utf-8');
            }
            echo json_encode($json);
            return;
        } else {
            $json = array(
                "status" => 500,
                "detalle" => "Error interno al eliminar en base de datos.",
                "error" => $delete
            );
            if (!headers_sent()) {
                header('Content-Type: application/json; charset=utf-8');
            }
            echo json_encode($json);
            return;
        }
    }

    /**
     * Procesa la operación de creación de solicitudes de pago.
     * Valida que la OT no haya zarpado sin tener DUS asignado, salvo que sea Administrador.
     * @param mixed $datos Datos del form
     * @return mixed
     * @api
     */
    public function create($datos)
    {
        $ot = $_POST["ot"] ?? null;
        $instructivo = $_POST["instructivo"] ?? null;

        if ($ot && $instructivo) {
            $stmt = Conexion::conectar()->prepare("SELECT MAX(fechaedt) as fecha_zarpe FROM ot_puertoembarque WHERE ot = :ot AND estado = 1");
            $stmt->bindParam(":ot", $ot, PDO::PARAM_INT);
            $stmt->execute();
            $zarpe = $stmt->fetch(PDO::FETCH_ASSOC);
            $stmt->closeCursor();

            if (!empty($zarpe["fecha_zarpe"]) && $zarpe["fecha_zarpe"] < date("Y-m-d")) {
                $stmtDus = Conexion::conectar()->prepare("SELECT id FROM dus WHERE ot = :ot AND estado = 1 LIMIT 1");
                $stmtDus->bindParam(":ot", $ot, PDO::PARAM_INT);
                $stmtDus->execute();
                $hasDus = $stmtDus->fetch(PDO::FETCH_ASSOC);
                $stmtDus->closeCursor();

                if (!$hasDus) {
                    if ($_SESSION["rol"] != 1) {
                        $json = array(
                            "status" => 403,
                            "detalle" => "Error: La nave ya zarpó (fecha pasada) y el instructivo no posee DUS asociado. Solicitud rechazada."
                        );
                        if (!headers_sent()) {
                            header('Content-Type: application/json; charset=utf-8');
                        }
                        echo json_encode($json);
                        return;
                    } else if (empty($_POST["admin_override"])) {
                        // Es administrador, pedir confirmación explícita
                        $json = array(
                            "status" => 403,
                            "detalle" => "REQUIRE_ADMIN_OVERRIDE",
                            "mensaje" => "La nave ya zarpó (fecha pasada) y el instructivo no posee DUS asociado. Como Administrador, ¿deseas forzar la creación de la SP bajo tu responsabilidad?"
                        );
                        if (!headers_sent()) {
                            header('Content-Type: application/json; charset=utf-8');
                        }
                        echo json_encode($json);
                        return;
                    }
                }
            }
        }

        $datos = array(
            "booking" => $_POST["booking"],
            "estado" => $_POST["estado"],
            "prioridad" => $_POST["prioridad"],
            "instructivo" => $_POST["instructivo"],
            "cliente" => $_POST["cliente"],
            "rut_cliente" => $_POST["rut_cliente"],
            "motonave" => $_POST["motonave"],
            "tipoembarque" => $_POST["tipoembarque"],
            "ot" => $_POST["ot"],
            "servicio" => $_POST["servicio"],
            "cantidad" => $_POST["cantidad"],
            "monto" => $_POST["monto"],
            "proveedor" => $_POST["proveedor"],
            "correo" => $_POST["correo"],
            "rut" => $_POST["rut"],
            "banco" => $_POST["banco"],
            "tipocuenta" => $_POST["tipocuenta"],
            "cuenta" => $_POST["cuenta"],
            "tiposervicio" => $_POST["tiposervicio"],
            "notas" => $_POST["notas"],
            "usuario" => $_POST["usuario"]
        );
        $token = $this->validar_token();
        $antes = "N/A";
        $despues = json_encode($datos);
        $tipo = "solicitudesdepago";
        $funcion =  "Nuevo";
        $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);
        $create = ModeloSolicitudesdepago::create("solicitudesdepago", $datos);
        $json = array(
            "status" => 200,
            "detalle" => $create
        );
        if (!headers_sent()) {
            header('Content-Type: application/json; charset=utf-8');
        }
        echo json_encode($json, true);
        return;
    }

    public function createnota($datos)
    {
        $datos = array(
            "indice" => $_POST["indice"],
            "total" => $_POST["total"],
            "usuario" => $_POST["usuario"]
        );
        $token = $this->validar_token();
        $antes = "N/A";
        $despues = json_encode($datos);
        $tipo = "solicitudesdepago";
        $funcion =  "Nuevo nota";
        $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);
        $create = ModeloSolicitudesdepago::createnota("notadecobro", $datos);
        $json = array(
            "status" => 200,
            "detalle" => $create
        );
        echo json_encode($create, true);
        return;
    }

    public function solicitudesserviciosselect()
    {
        $solicitud =  ModeloSolicitudesdepago::index("tiposolicitudpago");
        $respuesta = '<option value="0">Seleccione</option>';
        foreach ($solicitud as $key => $value) {
            $respuesta = $respuesta . '<option value="' . $value->id . '"  >' . $value->nombre . '</option>';
        }
        echo  $respuesta;
    }

    public function solicitudestiposerviciosselect()
    {
        $solicitud =  ModeloSolicitudesdepago::index("tiposervicioproveedores");
        $respuesta = '<option value="0">Seleccione</option>';
        foreach ($solicitud as $key => $value) {
            $respuesta = $respuesta . '<option value="' . $value->id . '"  >' . $value->nombre . '</option>';
        }
        echo  $respuesta;
    }


    public function solicitudesdepagobancosproveedor($id)
    {
        $solicitud =  ModeloSolicitudesdepago::solicitudesdepagobancosproveedor("proveedores", $id["solicitudesdepagobancosproveedor"]);
        $respuesta = '<option value="0">Seleccione</option>';
        foreach ($solicitud as $key => $value) {
            $respuesta = $respuesta . '<option value="' . $value->id . '"  >' . $value->nombrebanco . '</option>';
        }
        echo  $respuesta;
    }

    public function  solicitudesdepagobooking($id)
    {
        $solicitud =  ModeloSolicitudesdepago::solicitudesdepagobooking("proveedores", $id["solicitudesdepagobooking"]);
        $respuesta = '<option value="0">Seleccione</option>';
        foreach ($solicitud as $key => $value) {
            $respuesta = $respuesta . '<option value="' . $value->instructivo . '"  >' . $value->booking . '</option>';
        }
        echo  $respuesta;
    }

    public function  solicitudesdepagobooking2($id)
    {
        $solicitud =  ModeloSolicitudesdepago::solicitudesdepagobooking2("proveedores", $id["solicitudesdepagobooking2"]);
        $respuesta = '<option value="0">Seleccione</option>';
        foreach ($solicitud as $key => $value) {
            $respuesta = $respuesta . '<option value="' . $value->booking . '"  >' . $value->booking . '</option>';
        }
        echo  $respuesta;
    }

    public function  solicitudesdepagoinstructivos2($id)
    {
        $solicitud =  ModeloSolicitudesdepago::solicitudesdepagoinstructivos2("proveedores", $id["solicitudesdepagoinstructivos2"]);
        $respuesta = '<option value="0">Seleccione</option>';
        foreach ($solicitud as $key => $value) {
            $respuesta = $respuesta . '<option value="' . $value->instructivo . '"  >' . $value->instructivo . '</option>';
        }
        echo  $respuesta;
    }
    public function  solicitudesdepagoinstructivos($id)
    {
        $solicitud =  ModeloSolicitudesdepago::solicitudesdepagoinstructivos("proveedores", $id["solicitudesdepagoinstructivos"]);
        $respuesta = '<option value="0">Seleccione</option>';
        foreach ($solicitud as $key => $value) {
            $respuesta = $respuesta . '<option value="' . $value->instructivo . '"  >' . $value->instructivo . '</option>';
        }
        echo  $respuesta;
    }

    public function  solicitidesdetalle($id)
    {
        $solicitud =  ModeloSolicitudesdepago::solicitidesdetalle("proveedores", $id["solicitidesdetalle"]);
        if (!empty($solicitud)) {
            $json = array(
                "status" => 200,
                "detalle" => $solicitud
            );
            echo json_encode($solicitud, true);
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

    public function solicituddetalle($id)
    {
        $solicitud =  ModeloSolicitudesdepago::solicituddetalle("proveedores", $id["solicituddetalle"]);
        if (!empty($solicitud)) {
            $json = array(
                "status" => 200,
                "detalle" => $solicitud
            );
            echo json_encode($solicitud, true);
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
    public function solicituddetallenota($id)
    {
        $solicitud =  ModeloSolicitudesdepago::solicituddetallenota("notasdecobro", $id["solicituddetallenota"]);
        if (!empty($solicitud)) {
            $json = array(
                "status" => 200,
                "detalle" => $solicitud
            );
            echo json_encode($solicitud, true);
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

    public function solicitudesdepagotipo($datos)
    {
        $datos = array(
            "proveedor" => $_POST["proveedor"],
            "banco" => $_POST["banco"],
            "usuario" => $_POST["usuario"]
        );
        $solicitud =  ModeloSolicitudesdepago::solicitudesdepagotipo("proveedores", $datos);
        $respuesta = '<option value="0">Seleccione</option>';
        foreach ($solicitud as $key => $value) {
            $respuesta = $respuesta . '<option value="' . $value->id . '"  >' . $value->nombre . '</option>';
        }
        echo  $respuesta;
        return;
    }
    public function solicitudesdepagoinfo($datos)
    {
        $datos = array(
            "instructivo" => $_POST["instructivo"],
            "usuario" => $_POST["usuario"]
        );
        $solicitud =  ModeloSolicitudesdepago::solicitudesdepagoinfo("proveedores", $datos);
        if (!empty($solicitud)) {
            $json = array(
                "status" => 200,
                "detalle" => $solicitud
            );
            echo json_encode($solicitud, true);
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
    public function solicitudesdepagocuenta($datos)
    {
        $datos = array(
            "proveedor" => $_POST["proveedor"],
            "banco" => $_POST["banco"],
            "tipocuenta" => $_POST["tipocuenta"],
            "usuario" => $_POST["usuario"]
        );
        $solicitud =  ModeloSolicitudesdepago::solicitudesdepagocuenta("proveedores", $datos);
        $respuesta = '<option value="0">Seleccione</option>';
        foreach ($solicitud as $key => $value) {
            $respuesta = $respuesta . '<option value="' . $value->id . '"  >' . $value->numero . '</option>';
        }
        echo  $respuesta;
        return;
    }
    public function updateAsignacionAdmin($datos)
    {
        $token = $this->validar_token();
        $rol = \Token::obtener_atributo_token($token, "rol_usuario");
        if ($rol != 1) {
            $json = array("status" => 403, "detalle" => "Acceso denegado. Se requiere rol de administrador.");
            echo json_encode($json, true);
            return;
        }

        $datosUpdate = array(
            "id" => $_POST["id"],
            "cliente" => $_POST["cliente"],
            "instructivo" => $_POST["instructivo"],
            "booking" => $_POST["booking"]
        );

        $antes = "ID: " . $_POST["id"];
        $despues = json_encode($datosUpdate);
        $tipo = "solicitudesdepago";
        $funcion = "Reasignación Admin";
        $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);

        $resultado = ModeloSolicitudesdepago::updateAsignacionAdmin("solicitudesdepago", $datosUpdate);
        
        if ($resultado === "ok") {
            $json = array("status" => 200, "detalle" => "ok");
        } else {
            $json = array("status" => 400, "detalle" => $resultado);
        }
        echo json_encode($json, true);
        return;
    }
}
