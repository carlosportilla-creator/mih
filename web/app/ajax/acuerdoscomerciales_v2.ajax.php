<?php
session_start();

require_once __DIR__ . '/../Services/AcuerdoComercialService.php';

class AjaxAcuerdoComercialV2 {

    private $service;

    public function __construct()
    {
        $this->service = new AcuerdoComercialService();
    }

    public function obtenerTodos()
    {
        echo $this->service->getAll();
    }

    public function obtenerUno($id)
    {
        echo $this->service->getById($id);
    }

    public function crear($datos)
    {
        echo $this->service->create($datos);
    }

    public function actualizar($datos)
    {
        echo $this->service->update($datos);
    }

    public function eliminar($id)
    {
        echo $this->service->delete($id);
    }

    public function obtenerTiposSelect()
    {
        $response = $this->service->getTipos();
        $data = json_decode($response, true);
        
        $html = '<option value="0">Seleccione</option>';
        if (is_array($data) && !isset($data['status'])) { // Si no es un error
            foreach ($data as $item) {
                $html .= '<option value="' . $item['id'] . '">' . htmlspecialchars($item['nombre']) . '</option>';
            }
        }
        echo $html;
    }
}

// ==========================================
// RUTEO DE PETICIONES DESDE JS
// ==========================================
$ajax = new AjaxAcuerdoComercialV2();

if (isset($_POST["obtacuerdoscomerciales"])) {
    $ajax->obtenerTodos();
} 
elseif (isset($_POST["nuevoAcuerdoscomerciales"])) {
    $datos = [
        "tipoacuerdo" => $_POST["tipoacuerdo"],
        "pais" => $_POST["pais"],
        "sigla" => $_POST["sigla"],
        "nombre" => $_POST["nombre"],
        "codigo" => $_POST["codigo"],
        "usuario" => $_SESSION["idusuario"] ?? 1
    ];
    $ajax->crear($datos);
} 
elseif (isset($_POST["actAcuerdoscomerciales"])) {
    $datos = [
        "id" => $_POST["id"],
        "tipoacuerdo" => $_POST["tipoacuerdo"],
        "pais" => $_POST["pais"],
        "sigla" => $_POST["sigla"],
        "nombre" => $_POST["nombre"],
        "codigo" => $_POST["codigo"],
        "estado" => $_POST["estado"],
        "usuario" => $_SESSION["idusuario"] ?? 1
    ];
    $ajax->actualizar($datos);
} 
elseif (isset($_POST["eliminarAcuerdocomercial"]) || isset($_POST["btnEliAcuerdoscomerciales"])) {
    $id = $_POST["id"] ?? $_POST["id_eliminar"] ?? null;
    if ($id) {
        $ajax->eliminar($id);
    }
} 
elseif (isset($_POST["obtAcuerdoscomercialesdet"])) {
    $id = $_POST["id"];
    $ajax->obtenerUno($id);
} 
elseif (isset($_POST["obtTipacuerdoscomercialesselect"])) {
    $ajax->obtenerTiposSelect();
}
