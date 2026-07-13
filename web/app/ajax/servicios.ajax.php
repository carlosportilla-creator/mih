<?php
session_start();

require_once "../Controllers/guzzlecontroladorajax.php";
require_once "../Traits/HttpRequestHandlerTrait.php";

class AjaxServicios
{
 
  use HttpRequestHandlerTrait;

   public function nuevoServicio(){
    
     $arreglo = array();
     $arreglo[0][0] = "indice";
     $arreglo[0][1] = $_POST["indice"];
     $arreglo[1][0] = "categoria";
     $arreglo[1][1] = $_POST["categoria"];
     $arreglo[2][0] = "subcategoria";
     $arreglo[2][1] = $_POST["subcategoria"];
     $arreglo[3][0] = "subcategoria";
     $arreglo[3][1] = $_POST["subcategoria"];
     $arreglo[4][0] = "item";
     $arreglo[4][1] = $_POST["item"];
     $arreglo[5][0] = "valor";
     $arreglo[5][1] = $_POST["valor"];
     $arreglo[6][0] = "usuario";
     $arreglo[6][1] = $_SESSION["idusuario"];
     
      echo $this->makeHttpRequest('POST', "servicios", $arreglo);

    } 

     public function obtDetalle(){
        
        $arreglo = array();
        $arreglo[0][0] = "indice";
        $arreglo[0][1] = $_POST["indice"];
        $arreglo[1][0] = "usuario";
        $arreglo[1][1] = $_SESSION["idusuario"];
                  echo $this->makeHttpRequest('POST', "serviciosdetalle", $arreglo);

    }

  public function obtservicios(){

       echo $this->makeHttpRequest('GET', "servicios");

  }

  public function nuevocategoria()
  {

    $arreglo = array();
    $arreglo[0][0] = "nombre";
    $arreglo[0][1] = $_POST["nombre"];
    $arreglo[1][0] = "usuario";
    $arreglo[1][1] = $_SESSION["idusuario"];


    echo $this->makeHttpRequest('POST', "servicioscategoria", $arreglo);
  }

  public function nuevosubcategoria()
  {

    $arreglo = array();
    $arreglo[0][0] = "cateroria";
    $arreglo[0][1] = $_POST["categoria"];
    $arreglo[1][0] = "subcategoria";
    $arreglo[1][1] = $_POST["subcategoria"];
    $arreglo[2][0] = "usuario";
    $arreglo[2][1] = $_SESSION["idusuario"];


    echo $this->makeHttpRequest('POST', "serviciossubcategoria", $arreglo);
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

  public function obtitems()
  {

    echo $this->makeHttpRequest('GET', "serviciositems");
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

  /** */

  public function obtserviciosselect()
  {

    echo $this->makeHttpRequest('GET', "serviciosselect");
  }



  public function eliminarservicio(){

    echo $this->makeHttpRequest('DELETE', "servicios/" . $_POST["id"]);
  }
}

foreach ($_POST as $campo => $valor) {

  $items = new AjaxServicios();
  if (method_exists(AjaxServicios::class, $campo)) {
    $items->$campo();
  }
}
