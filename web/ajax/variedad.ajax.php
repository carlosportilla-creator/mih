<?php
session_start();
class AjaxVariedad
{
  /*=============================================
     NUEVA REGION
	=============================================*/
  public function ajaxNuevaVariedad()
  {
    $uno    = $_POST["especie"];
    $dos    = $_POST["descripcion"];
    $tres   = $_SESSION["idusuario"];
    $cuatro = $_POST["plu"];
    $cinco  = $_POST["nombre"];
    $seis   = $_POST["arancel"];
    $siete  = $_POST["partida"];

    $curl = curl_init(); 

    curl_setopt_array($curl, array(
      CURLOPT_URL => $_SESSION["rapi"] . '/variedades',
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_ENCODING => '',
      CURLOPT_MAXREDIRS => 10,
      CURLOPT_TIMEOUT => 0,
      CURLOPT_FOLLOWLOCATION => true,
      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
      CURLOPT_CUSTOMREQUEST => 'POST',
      CURLOPT_POSTFIELDS => 'especie=' . $uno . '&descripcion=' . $dos . '&usuario=' . $tres . '&plu=' . $cuatro . '&nombre=' . $cinco . '&arancel=' . $seis . '&partida=' . $siete,
      CURLOPT_HTTPHEADER => array(
        'Content-Type: application/x-www-form-urlencoded'
      ),
    ));

    $response = curl_exec($curl);

    curl_close($curl);
    echo $response;
  }

  /*=============================================
  OBTENER VARIEDAD
	=============================================*/
  public function ajaxObtenerVariedad()
  {
    $uno    = $_POST["id"];

    $curl = curl_init();

    curl_setopt_array($curl, array(
      CURLOPT_URL => $_SESSION["rapi"] . "/variedades/" . $uno,
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_ENCODING => '',
      CURLOPT_MAXREDIRS => 10,
      CURLOPT_TIMEOUT => 0,
      CURLOPT_FOLLOWLOCATION => true,
      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
      CURLOPT_CUSTOMREQUEST => 'GET',
    ));

    $response = curl_exec($curl);

    curl_close($curl);
    echo $response;
  }

    /*=============================================
  OBTENER VARIEDADES ESPECIE
	=============================================*/
  public function ajaxObtenerVariedadesEspecie()
  {
    $uno    = $_POST["codigo"];

    $curl = curl_init();

    curl_setopt_array($curl, array(
      CURLOPT_URL => $_SESSION["rapi"] . "/variedadesespecie/" . $uno,
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_ENCODING => '',
      CURLOPT_MAXREDIRS => 10,
      CURLOPT_TIMEOUT => 0,
      CURLOPT_FOLLOWLOCATION => true,
      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
      CURLOPT_CUSTOMREQUEST => 'GET',
    ));

    $response = curl_exec($curl);

    curl_close($curl);
    echo $response;
    
  }
  

  /*=============================================
  ACTUALIZAR REGION
	=============================================*/
  public function ajaxActVariedad()
  {
    $ocho     = $_POST["id"];

    $uno    = $_POST["especie"];
    $dos    = $_POST["descripcion"];
    $tres   = $_SESSION["idusuario"];
    $cuatro = $_POST["plu"];
    $cinco  = $_POST["nombre"];
    $seis   = $_POST["arancel"];
    $siete  = $_POST["partida"];

    $curl = curl_init();

    curl_setopt_array($curl, array(
      CURLOPT_URL => $_SESSION["rapi"] . "/variedades/" . $ocho,
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_ENCODING => '',
      CURLOPT_MAXREDIRS => 10,
      CURLOPT_TIMEOUT => 0,
      CURLOPT_FOLLOWLOCATION => true,
      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
      CURLOPT_CUSTOMREQUEST => 'PUT',
      CURLOPT_POSTFIELDS => 'especie=' . $uno . '&descripcion=' . $dos . '&usuario=' . $tres . '&plu=' . $cuatro . '&nombre=' . $cinco . '&arancel=' . $seis . '&partida=' . $siete,
      CURLOPT_HTTPHEADER => array(
        'Content-Type: application/x-www-form-urlencoded'
      ),
    ));

    $response = curl_exec($curl);

    curl_close($curl);
    echo $response;
  }



  /*=============================================
  ELIMINAR VARIEDAD
	=============================================*/
  public function ajaxEliminarVariedad()
  {
    $uno   = $_POST["id"];

    $curl = curl_init();

    curl_setopt_array($curl, array(
      CURLOPT_URL => $_SESSION["rapi"] . "/variedades/" . $uno,
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_ENCODING => '',
      CURLOPT_MAXREDIRS => 10,
      CURLOPT_TIMEOUT => 0,
      CURLOPT_FOLLOWLOCATION => true,
      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
      CURLOPT_CUSTOMREQUEST => 'DELETE',
    ));

    $response = curl_exec($curl);

    curl_close($curl);

    echo $response;
  }
}

/*=============================================
NUEVA VARIEDAD
=============================================*/

if (isset($_POST["nuevaVariedad"])) {

  $variedad = new AjaxVariedad();
  $variedad->ajaxNuevaVariedad();
}
/*=============================================
OBTENER VARIEDAD
=============================================*/

if (isset($_POST["obtenerVariedad"])) {

  $variedad = new AjaxVariedad();
  $variedad->ajaxObtenerVariedad();
}

/*=============================================
OBTENER VARIEDADES-ESPECIES
=============================================*/

if (isset($_POST["obtenerVariedadesEspecie"])) {

  $variedad = new AjaxVariedad();
  $variedad->ajaxObtenerVariedadesEspecie();
}

/*=============================================
OBTENER VARIEDAD
=============================================*/

if (isset($_POST["actVariedad"])) {

  $region = new AjaxVariedad();
  $region->ajaxActVariedad();
}

/*=============================================
ELIMINAR VARIEDAD
=============================================*/

if (isset($_POST["eliminarVariedad"])) {

  $region = new AjaxVariedad();
  $region->ajaxEliminarVariedad();
}
