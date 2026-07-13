<?php

require_once "ControladorBase.php";
require_once "modelo/solicitudesdepagoimpo.modelo.php";
require_once "Log.php";

class Solicitudesdepagoimpo extends ControladorBase
{
    public function obtnotasdecobro()
    {
        $token = $this->validar_token();
        $antes = "Listar Registros INDEX";
        $despues = "N/A";
        $tipo = "Solicitudes de Pago";
        $funcion = "Listar Todo";
        $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);
        $certificacion =  ModeloSolicitudesdepagoimpo::obtnotasdecobro("notadecobro");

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
            "observaciones" => $_POST["notas"],
            "cantidad" => $_POST["cantidad"],
            "monto" => $_POST["monto"],
            "usuario_creacion" => $_POST["usuario"]
        );
        $token = $this->validar_token();
        $antes = "N/A";
        $despues = json_encode($datos);
        $tipo = "impo_solicitud_pago";
        $funcion =  "Update";
        $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);
        $create = ModeloSolicitudesdepagoimpo::update("impo_solicitud_pago", $datos);
        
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
        $tipo = "impo_solicitud_pago";
        $funcion =  "Update";
        $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);
        $create = ModeloSolicitudesdepagoimpo::updatenota("impo_solicitud_pago", $datos);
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
        $tipo = "impo_solicitud_pago";
        $funcion =  "ReversarNota";
        $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);
        
        $result = ModeloSolicitudesdepagoimpo::reversarNota("impo_solicitud_pago", $_POST["id"]);
        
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
        $certificacion =  ModeloSolicitudesdepagoimpo::obtsolicitudesdepago("impo_solicitud_pago");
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
        $certificacion =  ModeloSolicitudesdepagoimpo::obtsolicitudesdepagoproc("impo_solicitud_pago");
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
        $usuario = ModeloSolicitudesdepagoimpo::showadjuntos("impo_solicitud_pago_adjunto", $id["solicitudesadjuntos"]);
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
                "detalles" => "No hay ningún usuario registrado " . $id["solicituddetalleimpo"]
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

        $create = ModeloSolicitudesdepagoimpo::createadjunto("impo_solicitud_pago_adjunto", $datos);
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

        $delete = ModeloSolicitudesdepagoimpo::deleteadjunto("impo_solicitud_pago_adjunto", $idAdjunto);

        if ($delete == "ok") {
            $json = array(
                "status" => 200,
                "detalle" => "ok"
            );
        } else {
            $json = array(
                "status" => 404,
                "detalle" => $delete
            );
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
        $tipo = "impo_solicitud_pago";
        $funcion =  "Nuevo nota";
        $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);
        $create = ModeloSolicitudesdepagoimpo::createnota("notadecobro", $datos);
        $json = array(
            "status" => 200,
            "detalle" => $create
        );
        echo json_encode($create, true);
        return;
    }

    public function solicitudesserviciosselect()
    {
        $solicitud =  ModeloSolicitudesdepagoimpo::index("tiposolicitudpago");
        $respuesta = '<option value="0">Seleccione</option>';
        foreach ($solicitud as $key => $value) {
            $respuesta = $respuesta . '<option value="' . $value->id . '"  >' . $value->nombre . '</option>';
        }
        echo  $respuesta;
    }

    public function solicitudestiposerviciosselect()
    {
        $solicitud =  ModeloSolicitudesdepagoimpo::index("tiposervicioproveedores");
        $respuesta = '<option value="0">Seleccione</option>';
        foreach ($solicitud as $key => $value) {
            $respuesta = $respuesta . '<option value="' . $value->id . '"  >' . $value->nombre . '</option>';
        }
        echo  $respuesta;
    }


    public function solicitudesdepagobancosproveedor($id)
    {
        $solicitud =  ModeloSolicitudesdepagoimpo::solicitudesdepagobancosproveedor("proveedores", $id["solicitudesdepagobancosproveedor"]);
        $respuesta = '<option value="0">Seleccione</option>';
        foreach ($solicitud as $key => $value) {
            $respuesta = $respuesta . '<option value="' . $value->id . '"  >' . $value->nombrebanco . '</option>';
        }
        echo  $respuesta;
    }

    public function  solicitudesdepagobooking($id)
    {
        $solicitud =  ModeloSolicitudesdepagoimpo::solicitudesdepagobooking("proveedores", $id["solicitudesdepagobooking"]);
        $respuesta = '<option value="0">Seleccione</option>';
        foreach ($solicitud as $key => $value) {
            $respuesta = $respuesta . '<option value="' . $value->instructivo . '"  >' . $value->booking . '</option>';
        }
        echo  $respuesta;
    }

    public function  solicitudesdepagobooking2($id)
    {
        $solicitud =  ModeloSolicitudesdepagoimpo::solicitudesdepagobooking2("proveedores", $id["solicitudesdepagobooking2"]);
        $respuesta = '<option value="0">Seleccione</option>';
        foreach ($solicitud as $key => $value) {
            $respuesta = $respuesta . '<option value="' . $value->booking . '"  >' . $value->booking . '</option>';
        }
        echo  $respuesta;
    }

    public function  solicitudesdepagoinstructivos2($id)
    {
        $solicitud =  ModeloSolicitudesdepagoimpo::solicitudesdepagoinstructivos2("proveedores", $id["solicitudesdepagoinstructivos2"]);
        $respuesta = '<option value="0">Seleccione</option>';
        foreach ($solicitud as $key => $value) {
            $respuesta = $respuesta . '<option value="' . $value->instructivo . '"  >' . $value->instructivo . '</option>';
        }
        echo  $respuesta;
    }
    public function  solicitudesdepagoinstructivos($id)
    {
        $solicitud =  ModeloSolicitudesdepagoimpo::solicitudesdepagoinstructivos("proveedores", $id["solicitudesdepagoinstructivos"]);
        $respuesta = '<option value="0">Seleccione</option>';
        foreach ($solicitud as $key => $value) {
            $respuesta = $respuesta . '<option value="' . $value->instructivo . '"  >' . $value->instructivo . '</option>';
        }
        echo  $respuesta;
    }

    public function  solicitidesdetalle($id)
    {
        $solicitud =  ModeloSolicitudesdepagoimpo::solicitidesdetalle("proveedores", $id["solicitidesdetalle"]);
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
                "detalles" => "No hay ningún usuario registrado " . $id["solicituddetalleimpo"]
            );
            echo json_encode($json, true);
            return;
        }
    }

    public function solicituddetalle($id)
    {
        $solicitud =  ModeloSolicitudesdepagoimpo::solicituddetalle("proveedores", $id["solicituddetalleimpo"]);
        if (!empty($solicitud)) {
            $json = array(
                "status" => 200,
                "detalle" => $solicitud
            );
            $encoded = json_encode($solicitud, true);
            if ($encoded === false) {
                echo json_encode([["error_sql" => "JSON Encoding Error: " . json_last_error_msg()]]);
                return;
            }
            echo $encoded;
            return;
        } else {
            $json = array(
                "status" => 404,
                "total_registros" => 0,
                "detalles" => "No hay ningún usuario registrado " . $id["solicituddetalleimpo"]
            );
            echo json_encode($json, true);
            return;
        }
    }
    public function solicituddetallenota($id)
    {
        $solicitud =  ModeloSolicitudesdepagoimpo::solicituddetallenota("notasdecobro", $id["solicituddetallenotaimpo"]);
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
                "detalles" => "No hay ningún usuario registrado " . $id["solicituddetalleimpo"]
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
        $solicitud =  ModeloSolicitudesdepagoimpo::solicitudesdepagotipo("proveedores", $datos);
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
        $solicitud =  ModeloSolicitudesdepagoimpo::solicitudesdepagoinfo("proveedores", $datos);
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
                "detalles" => "No hay ningún usuario registrado " . $id["solicituddetalleimpo"]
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
        $solicitud =  ModeloSolicitudesdepagoimpo::solicitudesdepagocuenta("proveedores", $datos);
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
        $tipo = "impo_solicitud_pago";
        $funcion = "Reasignación Admin";
        $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);

        $resultado = ModeloSolicitudesdepagoimpo::updateAsignacionAdmin("impo_solicitud_pago", $datosUpdate);
        
        if ($resultado === "ok") {
            $json = array("status" => 200, "detalle" => "ok");
        } else {
            $json = array("status" => 400, "detalle" => $resultado);
        }
        echo json_encode($json, true);
        return;
    }
}
