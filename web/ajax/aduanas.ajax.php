<?php
session_start();
class AjaxAduanas
{

  /*=============================================
     NUEVo
	=============================================*/
  public function ajaxNuevoAduana()
  {
    $uno    = $_POST["codigo"];
    $dos    = $_POST["nombre"];
    $tres   = $_SESSION["idusuario"];

    $curl = curl_init();

    curl_setopt_array($curl, array(
      CURLOPT_URL => $_SESSION["rapi"] . '/aduanas/',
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
  public function ajaxObtenerAduana()
  {
    $uno    = $_POST["id"];

    $curl = curl_init();

    curl_setopt_array($curl, array(
      CURLOPT_URL =>  $_SESSION["rapi"] . '/aduanas/' . $uno,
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
  public function ajaxActAduana()
  {

    $uno      = $_POST["codigo"];
    $dos      = $_POST["nombre"];
    $tres     = $_POST["id"];
    $cuatro   = $_SESSION["idusuario"];

    $curl = curl_init();

    curl_setopt_array($curl, array(
      CURLOPT_URL =>  $_SESSION["rapi"] . '/aduanas/' . $tres,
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
  public function ajaxEliminarAduana()
  {
    $uno   = $_POST["id"];

    $curl = curl_init();

    curl_setopt_array($curl, array(
      CURLOPT_URL => $_SESSION["rapi"] . '/aduanas/' . $uno,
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

if (isset($_POST["nuevoAduana"])) {

  $pais = new AjaxAduanas();
  $pais->ajaxNuevoAduana();
}
/*=============================================
OBTENER
=============================================*/

if (isset($_POST["obtenerAduana"])) {

  $pais = new AjaxAduanas();
  $pais->ajaxObtenerAduana();
}


/*=============================================
ACTAULIZAR
=============================================*/

if (isset($_POST["actAduana"])) {

  $pais = new AjaxAduanas();
  $pais->ajaxActAduana();
}

/*=============================================
ELIMINAR
=============================================*/

if (isset($_POST["eliminarAduana"])) {

  $pais = new AjaxAduanas();
  $pais->ajaxEliminarAduana();
}
