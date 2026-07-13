<?php
session_start();
class AjaxPaises
{

  /*=============================================
     NUEVo
	=============================================*/
  public function ajaxNuevoPais()
  {
    $uno    = $_POST["codigo"];
    $dos    = $_POST["nombre"];
    $tres   = $_SESSION["idusuario"];

    $curl = curl_init();

    curl_setopt_array($curl, array(
      CURLOPT_URL => $_SESSION["rapi"] . '/paises/',
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_ENCODING => '',
      CURLOPT_MAXREDIRS => 10,
      CURLOPT_TIMEOUT => 0,
      CURLOPT_FOLLOWLOCATION => true,
      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
      CURLOPT_CUSTOMREQUEST => 'POST',
      CURLOPT_POSTFIELDS => 'codigo=' . $uno . '&nombre=' . $dos . '&usuario=' . $tres,
      CURLOPT_HTTPHEADER => array(
        'Authorization: Bearer ' . $_SESSION["token"]
      ),
    ));

    $response = curl_exec($curl);

    curl_close($curl);
    echo $response;
  }

  /*=============================================
  OBTENER 
	=============================================*/
  public function ajaxObtenerPais()
  {
    $uno    = $_POST["id"];

    $curl = curl_init();

    curl_setopt_array($curl, array(
      CURLOPT_URL =>  $_SESSION["rapi"] . '/paises/' . $uno,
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
  ACTUALIZAR 
	=============================================*/
  public function ajaxActPais()
  {

    $uno      = $_POST["codigo"];
    $dos      = $_POST["nombre"];
    $tres     = $_POST["id"];
    $cuatro   = $_SESSION["idusuario"];

    $curl = curl_init();

    curl_setopt_array($curl, array(
      CURLOPT_URL =>  $_SESSION["rapi"] . '/paises/' . $tres,
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_ENCODING => '',
      CURLOPT_MAXREDIRS => 10,
      CURLOPT_TIMEOUT => 0,
      CURLOPT_FOLLOWLOCATION => true,
      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
      CURLOPT_CUSTOMREQUEST => 'PUT',
      CURLOPT_POSTFIELDS => 'codigo=' . $uno . '&nombre=' . $dos . '&usuario=' . $cuatro,
      CURLOPT_HTTPHEADER => array(
        'Authorization: Bearer ' . $_SESSION["token"]
      ),
    ));

    $response = curl_exec($curl);

    curl_close($curl);
    echo $response;
  }



  /*=============================================
  ELIMINAR 
	=============================================*/
  public function ajaxEliminarPais()
  {


    $uno   = $_POST["id"];

    $curl = curl_init();

    curl_setopt_array($curl, array(
      CURLOPT_URL => $_SESSION["rapi"] . '/paises/' . $uno,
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
NUEVA
=============================================*/

if (isset($_POST["nuevoPais"])) {

  $pais = new AjaxPaises();
  $pais->ajaxNuevoPais();
}
/*=============================================
OBTENER 
=============================================*/

if (isset($_POST["obtenerPais"])) {

  $pais = new AjaxPaises();
  $pais->ajaxObtenerPais();
}


/*=============================================
ACTAULIZAR
=============================================*/

if (isset($_POST["actPais"])) {

  $pais = new AjaxPaises();
  $pais->ajaxActPais();
}

/*=============================================
ELIMINAR 
=============================================*/

if (isset($_POST["eliminarPais"])) {

  $pais = new AjaxPaises();
  $pais->ajaxEliminarPais();
}
