<?php
require_once "ControladorBase.php";
require_once "modelo/agentes.modelo.php";
require_once "Log.php";

class Agentes extends ControladorBase
{

    /*============================================= 
    /*======== DELETE  agentes   =============== 
    =============================================*/
    public function delete($params)
    {

        $id = $params["agentes"];
        $token = $this->validar_token();
        $antes = "N/A";
        $despues = "id " . $id;
        $tipo = "agentes";
        $funcion =  "Eliminar";
        $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);
        $delete = ModeloAgentes::delete("agentes", $id);
        if ($delete == "ok") {
            $json = array(
                "status" => 200,
                "detalle" => "Se ha borrado con exito"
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
    public function deleteprecio($params)
    {

        $id = $params["agenteprecio"];
        $token = $this->validar_token();
        $antes = "N/A";
        $despues = "id " . $id;
        $tipo = "agentes";
        $funcion =  "Eliminar precio";
        $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);
        $delete = ModeloAgentes::delete("agentes_precio", $id);
        if ($delete == "ok") {
            $json = array(
                "status" => 200,
                "detalle" => "Se ha borrado con exito"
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
    /*============================================= 
    /*======== CREATE  agentes   =============== 
    =============================================*/
    /**
     * Genera un nuevo lote de códigos de despacho para un agente de forma correlativa.
     * Implementa seguridad de volumen (máx 200) y protección de datos mediante transacciones.
     * 
     * @param array $datos Datos recibidos (aunque se prioriza $_POST por compatibilidad legacy)
     */
    public function createcodigosdespacho($datos)
    {
        // Definimos el límite máximo para evitar inyecciones masivas accidentales en la BD
        $limiteMaximo = 200;

        // Sanitización y captura de parámetros de entrada
        $inicio = (int)($_POST["inicio"] ?? 0);
        $total  = (int)($_POST["total"] ?? 0);
        $agente = $_POST["agente"] ?? null;
        $usuario = $_POST["usuario"] ?? null;

        // Validación 1: Evitar sobrecarga de registros (Seguridad)
        if ($total > $limiteMaximo) {
            echo json_encode(["status" => 400, "detalle" => "No se pueden generar más de $limiteMaximo números a la vez."], true);
            return;
        }

        // Validación 2: Asegurar que los números sean positivos y coherentes
        if ($inicio <= 0 || $total <= 0) {
            echo json_encode(["status" => 400, "detalle" => "Inicio y Total deben ser mayores a cero."], true);
            return;
        }

        // Cálculo automático del rango final (Experiencia de Usuario mejorada)
        $fin = $inicio + $total - 1;

        // Validación 3: Evitar solapamiento de rangos con códigos ya existentes
        $codigosExistentes = ModeloAgentes::validarRangoDespacho($inicio, $fin, $agente);
        if ($codigosExistentes > 0) {
            echo json_encode(["status" => 400, "detalle" => "Error: El rango especificado ($inicio - $fin) contiene códigos que ya han sido generados para este Agente."], true);
            return;
        }

        $datosFinales = array(
            "inicio"  => $inicio,
            "fin"     => $fin,
            "total"   => $total,
            "agente"  => $agente,
            "usuario" => $usuario
        );

        // Validación de sesión y registro de auditoría en logs
        $token = $this->validar_token();
        Log::create($token, "Agentes", "Nuevo Correlativo Despacho", "N/A", json_encode($datosFinales));

        // --- INICIO DE PROCESO ATÓMICO (TRANSACTION) ---
        // Se usa para asegurar que no queden números 'huérfanos' si falla la inserción
        $pdo = Conexion::conectar();
        $pdo->beginTransaction();

        try {
            // 1. Registro del encabezado de la carga
            $create = ModeloAgentes::createcodigosdespacho("agentes_codigosdespacho", $datosFinales);

            // Verificamos si la cabecera se creó correctamente
            if (!$create || !isset($create[0]->id)) {
                throw new Exception("Error al generar la cabecera de códigos.");
            }

            $auxId = $create[0]->id;

            // 2. Generación iterativa de cada número de despacho (Detalle)
            for ($i = $inicio; $i <= $fin; $i++) {
                $statusDetalle = ModeloAgentes::createDetalle("agentes_codigosdespacho_detalle", $auxId, $i);
                
                // Si falla un solo número, lanzamos excepción para disparar el Rollback
                if ($statusDetalle !== "ok") {
                    throw new Exception("Error al generar el detalle número: " . $i);
                }
            }

            // 3. Confirmación final: Todo salió bien, guardamos cambios permanentemente
            $pdo->commit();

            echo json_encode([
                "status" => 200,
                "detalle" => $create
            ], true);

        } catch (Exception $e) {
            // 4. ROLLBACK: Si algo falló, deshacemos todos los cambios realizados en este bloque
            $pdo->rollBack();
            
            echo json_encode([
                "status" => 500,
                "detalle" => "Error crítico: " . $e->getMessage() . ". El proceso fue revertido totalmente."
            ], true);
        }
        
        return;
    }

    public function createprecios($datos)
    {


        $datos = array(
            "tipoespecie" => $_POST["tipoespecie"],
            "tipoembarque" => $_POST["tipoembarque"],
            "precio" => $_POST["precio"],
            "agente" => $_POST["agente"],
            "viatransporte" => $_POST["viatransporte"],
            "cliente" => $_POST["cliente"],
            "tipooperacion" => $_POST["tipooperacion"],
            "usuario" => $_POST["usuario"]
        );

        $token = $this->validar_token();
        $antes = "N/A";
        $despues = json_encode($datos);
        $tipo = "Agentes";
        $funcion =  "Nuevo";
        $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);
        $create = ModeloAgentes::createprecios("agentes_precio", $datos);
        $auxId = $create[0]->id;
        $json = array(
            "status" => 200,
            "detalle" => $create
        );


        echo json_encode($json, true);
        return;
    }
    public function create($datos)
    {


        $datos = array(
            "razonsocial" => $_POST["razonsocial"],
            "rut" => $_POST["rut"],
            "direccion" => $_POST["direccion"],
            "representante" => $_POST["representante"],
            "fono1" => $_POST["fono1"],
            "correo" => $_POST["correo"],
            "region" => $_POST["region"],
            "comuna" => $_POST["comuna"],
            "usuario" => $_POST["usuario"]
        );

        $token = $this->validar_token();
        $antes = "N/A";
        $despues = json_encode($datos);
        $tipo = "Agentes";
        $funcion =  "Nuevo";
        $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);
        $create = ModeloAgentes::create("agentes", $datos);
        $json = array(
            "status" => 200,
            "detalle" => $create
        );
        echo json_encode($json, true);
        return;
    }
    public function update($datos)
    {

        $datos = array(
            "razonsocial" => $_POST["razonsocial"],
            "rut" => $_POST["rut"],
            "direccion" => $_POST["direccion"],
            "fono1" => $_POST["fono1"],
            "correo" => $_POST["correo"],
            "region" => $_POST["region"],
            "comuna" => $_POST["comuna"],
            "usuario" => $_POST["usuario"]
        );


        $Base = ModeloAgentes::show("agentes", $id);
        // REGISTRAR LOG
        $token = $this->validar_token();
        $antes = json_encode($Base);
        $despues = json_encode($datos);
        $tipo = "Agentes";
        $funcion =  "Actualizar";
        $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);
        $update = ModeloAgentes::update("agentes", $datos);
        if ($update == "ok") {
            $json = array(
                "status" => 200,
                "detalle" => "Registro exitoso, ha sido actualizado"
            );
            echo json_encode($json, true);
            return;
        }
    }

    /*============================================= 
    /*======== ACTUALIZAR  agentes   =============== 
    =============================================*/
    public function updatepass($params)
    {

        $id = $params["agentespass"];
        parse_str(file_get_contents('php://input'), $datos);
        if (empty($datos) && !empty($_POST)) {
            $datos = $_POST;
        }



        require_once __DIR__ . '/../utils/Encrypter.php';

        $datos = array(
            "id" => $datos["id"],
            "user" => Encrypter::encrypt($datos["user"]),
            "pass" => Encrypter::encrypt($datos["pass"]),
            "codigo" => $datos["codigo"],
            "usuario" => $datos["usuario"]
        );


        $agentes = ModeloAgentes::show("agentes", $id);
        // REGISTRAR LOG
        $token = $this->validar_token();
        $antes = json_encode($agentes);
        
        $datosLog = $datos;
        $datosLog["pass"] = "*** ENMASCARADO ***";
        $despues = json_encode($datosLog);
        $tipo = "agentes";
        $funcion =  "Actualizar pass";
        $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);
        $update = ModeloAgentes::updatepass("agentes", $datos);

        if ($update == "ok") {

            $json = array(
                "status" => 200,
                "detalle" => "Registro exitoso, ha sido actualizado"
            );
            echo json_encode($json, true);
            return;
        }
    }

    /*============================================= 
    /*======== ACTUALIZAR  agentes   =============== 
    =============================================*/


    /*============================================= 
    /*======== SOLO UN  agentes   =============== 
    =============================================*/
    public function show($id)
    {

        $token = $this->validar_token();
        $antes = "N/A";
        $despues = " id " . $id["agentes"];
        $tipo = "agentes";
        $funcion =  "Ver Registro";
        $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);
        $agentes = ModeloAgentes::show("agentes", $id["agentes"]);
        if (!empty($agentes)) {
            $json = array(
                "status" => 200,
                "detalle" => $agentes
            );
            echo json_encode($json, true);
            return;
        } else {
            $json = array(
                "status" => 404,
                "total_registros" => 0,
                "detalles" => "No hay ningún  registrado"
            );
            echo json_encode($json, true);
            return;
        }
    }

    public function showcodigos($id)
    {

        $token = $this->validar_token();
        $antes = "N/A";
        $despues = " id " . $id["agentescodigosdetalle"];
        $tipo = "agentes";
        $funcion =  "Ver Registro";
        $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);
        $agentes = ModeloAgentes::showcodigos("agentes", $id["agentescodigosdetalle"]);
        if (!empty($agentes)) {
            $json = array(
                "status" => 200,
                "detalle" => $agentes
            );
            echo json_encode($agentes, true);
            return;
        } else {
            $json = array(
                "status" => 404,
                "total_registros" => 0,
                "detalles" => "No hay ningún  registrado"
            );
            echo json_encode($json, true);
            return;
        }
    }
    public function showprecios($id)
    {

        $token = $this->validar_token();
        $antes = "N/A";
        $despues = " id " . $id["agentesprecio"];
        $tipo = "agentes";
        $funcion =  "Ver Registro";
        $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);
        $agentes = ModeloAgentes::showprecios("agentes", $id["agentesprecio"]);
        if (!empty($agentes)) {
            $json = array(
                "status" => 200,
                "detalle" => $agentes
            );
            echo json_encode($agentes, true);
            return;
        } else {
            $json = array(
                "status" => 404,
                "total_registros" => 0,
                "detalles" => "No hay ningún  registrado"
            );
            echo json_encode($json, true);
            return;
        }
    }
    /*============================================= 
    /*======== SOLO UN  agentes   =============== 
    =============================================*/
    public function showinst($datos)
    {



        $datos = array(
            "puerto" => $_POST["puerto"],
            "exportador" => $_POST["exportador"],
            "usuario" => $_POST["usuario"]
        );


        $token = $this->validar_token();
        $antes = "N/A";
        $despues = " N/A ";
        $tipo = "agentes";
        $funcion =  "OBT  Registro";
        $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);
        $agentes = ModeloAgentes::showinst("agentes", $datos);
        if (!empty($agentes)) {
            $json = array(
                "status" => 200,
                "detalle" => $agentes
            );
            echo json_encode($json, true);
            return;
        } else {
            $json = array(
                "status" => 404,
                "total_registros" => 0,
                "detalles" => "No hay ningún  registrado"
            );
            echo json_encode($json, true);
            return;
        }
    }


    /*============================================= 
    /*======== DESPLEGAR  agentes   =============== 
    =============================================*/
    public function index()
    {

        $token = $this->validar_token();
        $antes = "Listar Registros INDEX";
        $despues = "N/A";
        $tipo = "agentes";
        $funcion =  "Listar Todo";
        $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);
        $agentes = ModeloAgentes::index("agentes");
        if (!empty($agentes)) {
            $json = array(
                "status" => 200,
                "detalle" => $agentes
            );
            echo json_encode($agentes, true);
            return;
        } else {
            $json = array(
                "status" => 404,
                "total_registros" => 0,
                "detalles" => "No hay ningún  registrado"
            );
            echo json_encode($json, true);
            return;
        }
    }


    public function indexselect()
    {

        $token = $this->validar_token();
        $antes = "Listar Registros INDEX";
        $despues = "N/A";
        $tipo = "agentes";
        $funcion =  "Listar Todo";
        $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);
        $agentes = ModeloAgentes::index("agentes");
        $respuesta = '  <option value="0">Seleccione</option>';



        foreach ($agentes as $key => $value) {


            $respuesta = $respuesta . '<option value="' . $value->codigoagente . '"  value2="' . $value->id . '"  >' . $value->razonsocial . '</option>';
        }



        echo  $respuesta;



        return;
    }

    public function deleteCodigoDespacho($id)
    {
        // Enrutador nativo pasa el id como array asociativo
        $idDetalle = $id["agentescodigodespachodelete"];

        $delete = ModeloAgentes::deleteCodigoDespacho($idDetalle);

        if ($delete == "ok") {
            $json = array(
                "status" => 200,
                "detalle" => "ok"
            );
        } else {
            $json = array(
                "status" => 400,
                "detalle" => $delete
            );
        }
        echo json_encode($json, true);
        return;
    }
}
