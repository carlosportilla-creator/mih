<?php
require_once "ControladorBase.php";
require_once "modelo/companiatransportadora.modelo.php";
require_once "Log.php";

/**
 * Controlador de Compañía Transportadora
 *
 * Gestiona las operaciones CRUD para compañías transportadoras.
 *
 * @package Controladores
 * @author MIHSystem
 * @version 1.0
 * @since 2024
 */
class Companiatransportadora extends ControladorBase
{

    /**
     * Eliminar una compañía transportadora
     *
     * @param array $params Parámetros de la solicitud (id)
     * @return void
     */
    public function delete($params)
    {
        $id = $params["companiatransportadora"];
        $token = $this->validar_token();

        $antes = "N/A";
        $despues = "id " . $id;
        $tipo = "companiatransportadora";
        $funcion = "Eliminar";

        Log::create($token, $tipo, $funcion, $antes, $despues);

        $delete = ModeloCompaniatransportadora::delete("companiatransportadora", $id);

        if ($delete == "ok") {
            echo json_encode([
                "status" => 200,
                "detalle" => "Se ha borrado con exito"
            ]);
        } else {
            echo json_encode([
                "status" => 404,
                "detalle" => "No está autorizado para borrar o no se encontró el registro"
            ]);
        }
        return;
    }

    /**
     * Crear una nueva compañía transportadora
     *
     * @param array $datos Datos de la solicitud
     * @return void
     */
    public function create($datos)
    {
        // Validación de campos
        $campos = ["nombre", "abreviatura", "rut", "tipo", "pais", "usuario"];
        foreach ($campos as $campo) {
            if (isset($_POST[$campo]) && !preg_match('/^[a-zA-Z0-9ñÑáéíóúÁÉÍÓÚ\s\.\,\-\&\(\)]+$/', $_POST[$campo])) {
                echo json_encode([
                    "status" => 400,
                    "detalle" => "Error en el campo " . $campo
                ]);
                return;
            }
        }

        // Validación de longitud
        if (strlen($_POST["nombre"]) > 50) {
            echo json_encode(["status" => 400, "detalle" => "El nombre no puede exceder los 50 caracteres"]);
            return;
        }

        $datos = [
            "nombre" => $_POST["nombre"],
            "abreviatura" => $_POST["abreviatura"],
            "rut" => str_replace('.', '', $_POST["rut"]),
            "tipo" => $_POST["tipo"],
            "pais" => $_POST["pais"],
            "usuario" => $_POST["usuario"]
        ];

        $token = $this->validar_token();
        $antes = "N/A";
        $despues = json_encode($datos);
        $tipo = "companiatransportadora";
        $funcion = "Nuevo";

        Log::create($token, $tipo, $funcion, $antes, $despues);

        $create = ModeloCompaniatransportadora::create("companiatransportadora", $datos);

        echo json_encode([
            "status" => 200,
            "detalle" => $create
        ]);
        return;
    }

    /**
     * Actualizar una compañía transportadora
     *
     * @param array $datos Datos de la solicitud
     * @return void
     */
    public function update($datos)
    {
        // Validación básica 
        if (!isset($_POST["id"])) {
            echo json_encode(["status" => 400, "detalle" => "Falta ID"]);
            return;
        }

        // Validación de longitud
        if (strlen($_POST["nombre"]) > 50) {
            echo json_encode(["status" => 400, "detalle" => "El nombre no puede exceder los 50 caracteres"]);
            return;
        }

        $datos = [
            "nombre" => $_POST["nombre"],
            "abreviatura" => $_POST["abreviatura"],
            "rut" => str_replace('.', '', $_POST["rut"]),
            "tipo" => $_POST["tipo"],
            "pais" => $_POST["pais"],
            "estado" => $_POST["estado"],
            "id" => $_POST["id"]
        ];

        $companiatransportadora = ModeloCompaniatransportadora::show("companiatransportadora", $_POST["id"]);

        $token = $this->validar_token();
        $antes = json_encode($companiatransportadora);
        $despues = json_encode($datos);
        $tipo = "companiatransportadora";
        $funcion = "Actualizar";

        Log::create($token, $tipo, $funcion, $antes, $despues);

        $update = ModeloCompaniatransportadora::update("companiatransportadora", $datos);

        if ($update == "ok") {
            echo json_encode([
                "status" => 200,
                "detalle" => "Registro exitoso, ha sido actualizado"
            ]);
        } else {
            echo json_encode([
                "status" => 500,
                "detalle" => "Error al actualizar el registro"
            ]);
        }
        return;
    }

    /**
     * Mostrar una compañía transportadora
     *
     * @param array $id Parámetros de la URL (id)
     * @return void
     */
    public function show($id)
    {
        $token = $this->validar_token();
        $idCompania = $id["companiatransportadora"];

        $antes = "N/A";
        $despues = "id " . $idCompania;
        $tipo = "companiatransportadora";
        $funcion = "Ver Registro";

        Log::create($token, $tipo, $funcion, $antes, $despues);

        $companiatransportadora = ModeloCompaniatransportadora::show("companiatransportadora", $idCompania);

        if (!empty($companiatransportadora)) {
            echo json_encode([
                "status" => 200,
                "detalle" => $companiatransportadora
            ]);
        } else {
            echo json_encode([
                "status" => 404,
                "total_registros" => 0,
                "detalles" => "No hay ningún registrado"
            ]);
        }
        return;
    }

    /**
     * Listar todas las compañías transportadoras
     *
     * @return void
     */
    public function index()
    {
        $token = $this->validar_token();

        // Filtros
        $filtros = [];
        // Revisar params en POST o REQUEST ya que callAjax suele usar POST
        if (isset($_REQUEST["estado"]) && $_REQUEST["estado"] !== "") {
            $filtros["estado"] = $_REQUEST["estado"];
        }

        $antes = "Listar Registros INDEX";
        $despues = "Filtros: " . json_encode($filtros);
        $tipo = "companiatransportadora";
        $funcion = "Listar Todo";

        Log::create($token, $tipo, $funcion, $antes, $despues);

        $companiatransportadora = ModeloCompaniatransportadora::index("companiatransportadora", $filtros);

        if (!empty($companiatransportadora)) {
            echo json_encode([
                "status" => 200,
                "detalle" => $companiatransportadora
            ]); // Estructura corregida, el original devolvía solo el array a veces
        } else {
            echo json_encode([
                "status" => 404,
                "total_registros" => 0,
                "detalles" => "No hay ningún registrado"
            ]);
        }
        return;
    }

    /**
     * Listar compañías para select (JSON)
     *
     * @return void
     */
    public function indexselect()
    {
        $token = $this->validar_token();
        $antes = "Listar Registros INDEX";
        $despues = "N/A";
        $tipo = "companiatransportadora";
        $funcion = "Listar Todo";

        Log::create($token, $tipo, $funcion, $antes, $despues);

        $companiatransportadora = ModeloCompaniatransportadora::indexselect("companiatransportadora");

        if (!empty($companiatransportadora)) {
            echo json_encode([
                "status" => 200,
                "detalle" => $companiatransportadora
            ]);
        } else {
            echo json_encode([
                "status" => 404,
                "total_registros" => 0,
                "detalles" => "No hay ningún registrado"
            ]);
        }
        return;
    }

    /**
     * Listar compañías para select (HTML Options)
     *
     * @return void
     */
    public function indexselectt()
    {
        $token = $this->validar_token();

        // Se asume que usa indexselect del modelo correcto, originalmente llamaba a 'tipocompaniatransportadora' en modelo companiatransportadora, 
        // pero indexselect en el modelo usa $tabla. Ajustado para usar la tabla correcta si es necesario, 
        // pero mantengo lógica original si apuntaba a otra tabla, aunque parece error copy-paste.
        // CORRECCIÓN: El usuario confirmó que esto carga "Via de Transporte" (tipos), por lo que DEBE ser tipocompaniatransportadora.
        $companiatransportadora = ModeloCompaniatransportadora::indexselect("tipocompaniatransportadora");

        $respuesta = '<option value="0">Seleccione</option>';

        if ($companiatransportadora) {
            foreach ($companiatransportadora as $value) {
                $respuesta .= '<option value="' . $value->id . '">' . $value->nombre . '</option>';
            }
        }

        echo $respuesta;
        return;
    }

    /**
     * Listar tipos (posiblemente legacy o error copy-paste, se mantiene limpio)
     *
     * @return void
     */
    public function indext()
    {
        $token = $this->validar_token();
        $companiatransportadora = ModeloCompaniatransportadora::index("tipocompaniatransportadora");

        if (!empty($companiatransportadora)) {
            echo json_encode([
                "status" => 200,
                "detalle" => $companiatransportadora
            ]);
        } else {
            echo json_encode([
                "status" => 404,
                "total_registros" => 0,
                "detalles" => "No hay ningún registrado"
            ]);
        }
        return;
    }

    /**
     * Listar HTML para tabla (Legacy)
     *
     * @return void
     */
    public function indexhtml()
    {
        $token = $this->validar_token();
        $companiatransportadora = ModeloCompaniatransportadora::index("companiatransportadora");

        $respuestahtml = "";
        if ($companiatransportadora) {
            foreach ($companiatransportadora as $value) {
                $respuestahtml .= '<tr class="text-truncate">' .
                    '<td>' . $value->id . '</td>' .
                    '<td></td>' .
                    '<td></td>' .
                    '</tr>';
            }
        }

        echo $respuestahtml;
        return;
    }
}
