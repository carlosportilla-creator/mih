<?php
session_start();
require_once "../Controllers/guzzlecontroladorajax.php";
require_once "../Traits/HttpRequestHandlerTrait.php";

class AjaxClientes
{

  use HttpRequestHandlerTrait;

  public function nuevoCliente()
  {


    $arreglo = array();
    $arreglo[0][0] = "razon";
    $arreglo[0][1] = $_POST["razon"];
    $arreglo[1][0] = "rut";
    $arreglo[1][1] = $_POST["rut"];
    $arreglo[2][0] = "nombre";
    $arreglo[2][1] = $_POST["nombre"];
    $arreglo[3][0] = "giro";
    $arreglo[3][1] = $_POST["giro"];
    $arreglo[4][0] = "correo";
    $arreglo[4][1] = $_POST["correo"];
    $arreglo[5][0] = "fono";
    $arreglo[5][1] = $_POST["fono"];
    $arreglo[6][0] = "pais";
    $arreglo[6][1] = $_POST["pais"];
    $arreglo[7][0] = "region";
    $arreglo[7][1] = $_POST["region"];
    $arreglo[8][0] = "comuna";
    $arreglo[8][1] = $_POST["comuna"];
    $arreglo[9][0] = "direccion";
    $arreglo[9][1] = $_POST["direccion"];
    $arreglo[10][0] = "usuario";
    $arreglo[10][1] = $_SESSION["idusuario"];

    echo $this->makeHttpRequest('POST', "clientes", $arreglo);
  }
  public function obtitemsprecio()
  {

    echo $this->makeHttpRequest('GET', "serviciositemsprecio/" . $_POST["id"]);
  }

  public function obtclientes()
  {
    echo $this->makeHttpRequest('GET', "clientes");
  }

  public function obtcliente()
  {
    echo $this->makeHttpRequest('GET', "clientes/" . $_POST["id"]);
  }

  public function obtclienteporrut()
  {
    echo $this->makeHttpRequest('GET', "clientes/rut/" . $_POST["rut"]);
  }

  public function obtvariedades()
  {
    echo $this->makeHttpRequest('GET', "clientesvariedades/" . $_POST["id"]);
  }

  public function obtagentepuerto()
  {
    echo $this->makeHttpRequest('GET', "clientesagentepuerto/" . $_POST["id"]);
  }

  public function obtconsignatarios()
  {
    echo $this->makeHttpRequest('GET', "clientesconsig/" . $_POST["id"]);
  }

  public function obtavisos()
  {
    echo $this->makeHttpRequest('GET', "clientesavisos/" . $_POST["id"]);
  }

  public function obtclientesselect()
  {
    echo $this->makeHttpRequest('GET', "clientesselect");
  }

  public function obtclientesotselect()
  {
    echo $this->makeHttpRequest('GET', "clientesotselect/" . $_POST["id"]);
  }

  public function obtitemcierre()
  {

    $arreglo = array();
    $arreglo[0][0] = "item";
    $arreglo[0][1] = $_POST["item"];
    $arreglo[1][0] = "cliente";
    $arreglo[1][1] = $_POST["cliente"];
    $arreglo[2][0] = "usuario";
    $arreglo[2][1] = $_SESSION["idusuario"];

    echo $this->makeHttpRequest('POST', "obtitemcierre", $arreglo);
  }

  public function actTipoembalaje()
  {

    $arreglo = array();
    $arreglo[0][0] = "id";
    $arreglo[0][1] = $_POST["id"];
    $arreglo[1][0] = "tipo";
    $arreglo[1][1] = $_POST["tipo"];
    $arreglo[2][0] = "usuario";
    $arreglo[2][1] = $_SESSION["idusuario"];


    echo $this->makeHttpRequest('POST', "clientestipoembalaje", $arreglo);
  }
  public function nuevoPrecioItem()
  {

    $arreglo = array();
    $arreglo[0][0] = "item";
    $arreglo[0][1] = $_POST["item"];
    $arreglo[1][0] = "precio";
    $arreglo[1][1] = $_POST["precio"];
    $arreglo[2][0] = "cliente";
    $arreglo[2][1] = $_POST["cliente"];
    $arreglo[3][0] = "usuario";
    $arreglo[3][1] = $_SESSION["idusuario"];


    echo $this->makeHttpRequest('POST', "clientesprecioitem", $arreglo);
  }

  public function actPrecioItem()
  {

    $arreglo = array();
    $arreglo[0][0] = "item";
    $arreglo[0][1] = $_POST["item"];
    $arreglo[1][0] = "precio";
    $arreglo[1][1] = $_POST["precio"];
    $arreglo[2][0] = "cliente";
    $arreglo[2][1] = $_POST["cliente"];
    $arreglo[3][0] = "usuario";
    $arreglo[3][1] = $_SESSION["idusuario"];


    echo $this->makeHttpRequest('POST', "clientesprecioitemact", $arreglo);
  }

  public function nuevoEspecieVariedad()
  {

    $arreglo = array();
    $arreglo[0][0] = "cliente";
    $arreglo[0][1] = $_POST["cliente"];
    $arreglo[1][0] = "variedad";
    $arreglo[1][1] = $_POST["variedad"];
    $arreglo[2][0] = "homologacion";
    $arreglo[2][1] = $_POST["homologacion"];
    $arreglo[3][0] = "homologacion_especie";
    $arreglo[3][1] = isset($_POST["homologacion_especie"]) ? $_POST["homologacion_especie"] : "S/I";
    $arreglo[4][0] = "usuario";
    $arreglo[4][1] = $_SESSION["idusuario"];


    echo $this->makeHttpRequest('POST', "clientesvariedad", $arreglo);
  }
  public function nuevoAgentePuerto()
  {

    $arreglo = array();
    $arreglo[0][0] = "cliente";
    $arreglo[0][1] = $_POST["cliente"];
    $arreglo[1][0] = "agente";
    $arreglo[1][1] = $_POST["agente"];
    $arreglo[2][0] = "puerto";
    $arreglo[2][1] = $_POST["puerto"];
    $arreglo[3][0] = "usuario";
    $arreglo[3][1] = $_SESSION["idusuario"];

    echo $this->makeHttpRequest('POST', "clientesagentepuerto", $arreglo);
  }

  public function eliminaragentepuerto()
  {

    echo $this->makeHttpRequest('DELETE', "clientesagentepuerto/" . $_POST["id"]);
  }

  public function eliminaraconsignatario()
  {

    echo $this->makeHttpRequest('DELETE', "clientesconsignatario/" . $_POST["id"]);
  }

  public function eliminaraviso()
  {

    echo $this->makeHttpRequest('DELETE', "clientesaviso/" . $_POST["id"]);
  }

  public function nuevoAviso()
  {

    $arreglo = array();
    $arreglo[0][0] = "cliente";
    $arreglo[0][1] = $_POST["cliente"];
    $arreglo[1][0] = "nombre";
    $arreglo[1][1] = $_POST["nombre"];
    $arreglo[2][0] = "correo";
    $arreglo[2][1] = $_POST["correo"];
    $arreglo[3][0] = "tipo";
    $arreglo[3][1] = $_POST["tipo"];
    $arreglo[4][0] = "usuario";
    $arreglo[4][1] = $_SESSION["idusuario"] ?? "0";

    echo $this->makeHttpRequest('POST', "clientesavisos", $arreglo);
  }
  public function nuevoConsignatario()
  {

    $arreglo = array();
    $arreglo[0][0] = "cliente";
    $arreglo[0][1] = $_POST["cliente"];
    $arreglo[1][0] = "consignatario";
    $arreglo[1][1] = $_POST["consignatario"];
    $arreglo[2][0] = "codigo";
    $arreglo[2][1] = isset($_POST["codigo"]) ? $_POST["codigo"] : "";
    $arreglo[3][0] = "usuario";
    $arreglo[3][1] = $_SESSION["idusuario"];

    echo $this->makeHttpRequest('POST', "clientesconsignatario", $arreglo);
  }

  /**/
  public function nuevocategoria()
  {

    $arreglo = array();
    $arreglo[0][0] = "nombre";
    $arreglo[0][1] = $_POST["nombre"];
    $arreglo[1][0] = "usuario";
    $arreglo[1][1] = $_SESSION["idusuario"];


    echo $this->makeHttpRequest('POST', "servicioscategoria", $arreglo);
  }



  public function nuevoItem()
  {

    $arreglo = array();
    $arreglo[0][0] = "item";
    $arreglo[0][1] = $_POST["item"];
    $arreglo[1][0] = "precio";
    $arreglo[1][1] = $_POST["precio"];
    $arreglo[2][0] = "categoria";
    $arreglo[2][1] = $_POST["categoriaitem"];
    $arreglo[3][0] = "subcategoria";
    $arreglo[3][1] = $_POST["subcategoriaitem"];
    $arreglo[4][0] = "usuario";
    $arreglo[4][1] = $_SESSION["idusuario"];


    echo $this->makeHttpRequest('POST', "serviciositem", $arreglo);
  }


  public function obtcategorias()
  {

    echo $this->makeHttpRequest('GET', "servicioscategorias");
  }
  public function obtsubcategorias()
  {

    echo $this->makeHttpRequest('GET', "serviciossubcategorias");
  }

  public function obtcategoriasselect()
  {

    echo $this->makeHttpRequest('GET', "servicioscategoriasselect");
  }


  public function obtsubcatsel()
  {

    echo $this->makeHttpRequest('GET', "serviciosobtsubcatsel/" . $_POST["id"]);
  }


  public function eliminaritem()
  {

    echo $this->makeHttpRequest('DELETE', "serviciositem/" . $_POST["id"]);
  }
  public function eliminarvariedad()
  {

    echo $this->makeHttpRequest('DELETE', "clientesvariedad/" . $_POST["id"]);
  }
  /** */

  public function obtserviciosselect()
  {

    echo $this->makeHttpRequest('GET', "serviciosselect");
  }

  public function obtbanco()
  {

    echo $this->makeHttpRequest('GET', "servicios/" . $_POST["id"]);
  }



  public function actCliente()
  {
    $arreglo = array();
    $arreglo[0][0] = "id";
    $arreglo[0][1] = $_POST["id"];
    $arreglo[1][0] = "razon";
    $arreglo[1][1] = $_POST["razon"];
    $arreglo[2][0] = "codigo";
    $arreglo[2][1] = $_POST["rut"];
    $arreglo[3][0] = "nombre";
    $arreglo[3][1] = $_POST["nombre"];
    $arreglo[4][0] = "giro";
    $arreglo[4][1] = $_POST["giro"];
    $arreglo[5][0] = "correo";
    $arreglo[5][1] = $_POST["correo"];
    $arreglo[6][0] = "fono";
    $arreglo[6][1] = $_POST["fono"];
    $arreglo[7][0] = "pais";
    $arreglo[7][1] = $_POST["pais"];
    $arreglo[8][0] = "region";
    $arreglo[8][1] = $_POST["region"];
    $arreglo[9][0] = "comuna";
    $arreglo[9][1] = $_POST["comuna"];
    $arreglo[10][0] = "direccion";
    $arreglo[10][1] = $_POST["direccion"];
    $arreglo[11][0] = "stat";
    $arreglo[11][1] = $_POST["estado"];
    $arreglo[12][0] = "credito";
    $arreglo[12][1] = $_POST["credito"];
    $arreglo[13][0] = "usuario";
    $arreglo[13][1] = $_SESSION["idusuario"];

    echo $this->makeHttpRequest("POST", "clientesupdate/" . $_POST["id"], $arreglo);
  }


  public function actBanco()
  {

    $arreglo[0][0] = "nombre";
    $arreglo[0][1] = $_POST["nombre"];
    $arreglo[1][0] = "estado";
    $arreglo[1][1] = $_POST["estado"];
    $arreglo[2][0] = "id";
    $arreglo[2][1] = $_POST["id"];
    $arreglo[3][0] = "usuario";
    $arreglo[3][1] = $_SESSION["idusuario"];

    echo $this->makeHttpRequest('POST', "serviciosupdate", $arreglo);
  }

  public function eliminarservicios()
  {

    echo $this->makeHttpRequest('DELETE', "servicios/" . $_POST["id"]);
  }

  public function actConsignatarioHomologacion()
  {
    $arreglo = array();
    $arreglo[0][0] = "codigo";
    $arreglo[0][1] = isset($_POST["codigo"]) ? $_POST["codigo"] : "";
    $arreglo[1][0] = "usuario";
    $arreglo[1][1] = $_SESSION["idusuario"];

    echo $this->makeHttpRequest('POST', "clientesconsignatariohomo/" . $_POST["id"], $arreglo);
  }

  public function actEspecieVariedadHomologacion()
  {
    $arreglo = array();
    $arreglo[0][0] = "homologacion";
    $arreglo[0][1] = isset($_POST["homologacion"]) ? $_POST["homologacion"] : "S/I";
    $arreglo[1][0] = "homologacion_especie";
    $arreglo[1][1] = isset($_POST["homologacion_especie"]) ? $_POST["homologacion_especie"] : "S/I";
    $arreglo[2][0] = "usuario";
    $arreglo[2][1] = $_SESSION["idusuario"];

    echo $this->makeHttpRequest('POST', "clientesvariedadeshomo/" . $_POST["id"], $arreglo);
  }

  public function guardarBrokersCliente()
  {
    $arreglo = array();
    $arreglo[0][0] = "cliente";
    $arreglo[0][1] = $_POST["cliente"];
    $arreglo[1][0] = "brokers"; // JSON array of broker IDs that are optional
    $arreglo[1][1] = $_POST["brokers"];
    $arreglo[2][0] = "broker_default"; // ID of the default broker
    $arreglo[2][1] = $_POST["broker_default"];
    $arreglo[3][0] = "usuario";
    $arreglo[3][1] = $_SESSION["idusuario"];

    echo $this->makeHttpRequest('POST', "clientesbrokers", $arreglo);
  }

  public function obtenerBrokersCliente()
  {
    echo $this->makeHttpRequest('GET', "clientesbrokers/" . $_POST["cliente"]);
  }

  public function obtbrokersporcliente()
  {
    echo $this->makeHttpRequest('GET', "brokersporcliente/" . $_POST["cliente"]);
  }
}

foreach ($_POST as $campo => $valor) {

  $items = new AjaxClientes();
  if (method_exists(AjaxClientes::class, $campo)) {
    $items->$campo();
  }
}
