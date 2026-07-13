<?php
// DEPRECATED: Reemplazado por Arquitectura V2
session_start();
class AjaxUM
{
  /*=============================================
     NUEVA UM
	=============================================*/
  public function ajaxNuevaUM()
  {
    $uno    = $_POST["codigo"];
    $dos    = $_POST["nombre"];
    $tres   = $_POST["descripcion"];
    $cuatro = $_SESSION["idusuario"];
    //  echo $uno ."-". $dos ."-". $tres  ."-". $cuatro;
    $curl = curl_init();

    curl_setopt_array($curl, array(
      CURLOPT_URL => $_SESSION["rapi"] . '/unidadmedida',
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_ENCODING => '',
      CURLOPT_MAXREDIRS => 10,
      CURLOPT_TIMEOUT => 0,
      CURLOPT_FOLLOWLOCATION => true,
      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
      CURLOPT_CUSTOMREQUEST => 'POST',
      CURLOPT_POSTFIELDS => 'codigo=' . $uno . '&nombre=' . $dos . '&descripcion=' . $tres . '&usuario=' . $cuatro,
      CURLOPT_HTTPHEADER => array(
        'Authorization: Bearer ' . $_SESSION["token"]
      ),
    ));

    $response = curl_exec($curl);

    curl_close($curl);
    echo $response;
  }

  /*=============================================
  OBTENER UM
	=============================================*/
  public function ajaxObtenerUM()
  {
    $uno    = $_POST["id"];

    $curl = curl_init();

    curl_setopt_array($curl, array(
      CURLOPT_URL =>  $_SESSION["rapi"] . '/unidadmedida/' . $uno,
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_ENCODING => '',
      CURLOPT_MAXREDIRS => 10,
      CURLOPT_TIMEOUT => 0,
      CURLOPT_FOLLOWLOCATION => true,
      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
      CURLOPT_CUSTOMREQUEST => 'GET',
      CURLOPT_HTTPHEADER => array(
        'Authorization: Bearer ' . $_SESSION["token"]
      ),
    ));

    $response = curl_exec($curl);

    curl_close($curl);
    echo $response;
  }


  /*=============================================
  ACTUALIZAR UM
	=============================================*/
  public function ajaxActUM()
  {
    $uno      = $_POST["codigo"];
    $dos      = $_POST["nombre"];
    $tres     = $_POST["descripcion"];
    $cuatro   = $_POST["id"];
    $cinco    = $_SESSION["idusuario"];

    $curl = curl_init();

    curl_setopt_array($curl, array(
      CURLOPT_URL => $_SESSION["rapi"] . '/unidadmedida/' . $cuatro,
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_ENCODING => '',
      CURLOPT_MAXREDIRS => 10,
      CURLOPT_TIMEOUT => 0,
      CURLOPT_FOLLOWLOCATION => true,
      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
      CURLOPT_CUSTOMREQUEST => 'PUT',
      CURLOPT_POSTFIELDS => 'codigo=' . $uno . '&nombre=' . $dos . '&descripcion=' . $tres . '&usuario=' . $cinco,
      CURLOPT_HTTPHEADER => array(
        'Authorization: Bearer ' . $_SESSION["token"]
      ),
    ));

    $response = curl_exec($curl);

    curl_close($curl);
    echo $response;
  }



  /*=============================================
  ELIMINAR UM
	=============================================*/
  public function ajaxEliminarUM()
  {
    $uno   = $_POST["id"];

    $curl = curl_init();

    curl_setopt_array($curl, array(
      CURLOPT_URL => $_SESSION["rapi"] . '/unidadmedida/' . $uno,
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_ENCODING => '',
      CURLOPT_MAXREDIRS => 10,
      CURLOPT_TIMEOUT => 0,
      CURLOPT_FOLLOWLOCATION => true,
      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
      CURLOPT_CUSTOMREQUEST => 'DELETE',
      CURLOPT_HTTPHEADER => array(
        'Authorization: Bearer ' . $_SESSION["token"]
      ),
    ));

    $response = curl_exec($curl);

    curl_close($curl);

    echo $response;
  }
}

/*=============================================
NUEVA UM
=============================================*/

if (isset($_POST["nuevaUM"])) {

  $um = new AjaxUM();
  $um->ajaxNuevaUM();
}
/*=============================================
OBTENER UM
=============================================*/

if (isset($_POST["obtenerUM"])) {

  $um = new AjaxUM();
  $um->ajaxObtenerUM();
}


/*=============================================
ACTUALIZAR UM
=============================================*/

if (isset($_POST["actUM"])) {

  $um = new AjaxUM();
  $um->ajaxActUM();
}

/*=============================================
ELIMINAR UM
=============================================*/

if (isset($_POST["eliminarUM"])) {

  $um = new AjaxUM();
  $um->ajaxEliminarUM();
}
