<?php
session_start();
class AjaxFormaPago
{



  /*=============================================
     NUEVO TIPO Bulto
	=============================================*/
  public function ajaxNuevoFormaPago()
  {
    $uno    = $_POST["codigo"];
    $dos    = $_POST["nombre"];
    $tres   = $_SESSION["idusuario"];

    $curl = curl_init();

    curl_setopt_array($curl, array(
      CURLOPT_URL => $_SESSION["rapi"] . '/formapago',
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
  OBTENER  TIPO Bulto
	=============================================*/
  public function ajaxObtenerFormaPago()
  {
    $uno    = $_POST["id"];

    $curl = curl_init();

    curl_setopt_array($curl, array(
      CURLOPT_URL => $_SESSION["rapi"] .  '/formapago/' . $uno,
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
  public function ajaxActFormaPago()
  {
    $uno      = $_POST["codigo"];
    $dos      = $_POST["nombre"];
    $tres     = $_POST["id"];
    $cuatro   = $_SESSION["idusuario"];

    $curl = curl_init();

    curl_setopt_array($curl, array(
      CURLOPT_URL => $_SESSION["rapi"] . '/formapago/' . $tres,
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
  public function ajaxEliminarFormaPago()
  {
    $uno   = $_POST["id"];

    $curl = curl_init();

    curl_setopt_array($curl, array(
      CURLOPT_URL => $_SESSION["rapi"] . '/formapago/' . $uno,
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
NUEVO TIPO Bulto
=============================================*/

if (isset($_POST["nuevoFormaPago"])) {

  $formaPago = new AjaxFormaPago();
  $formaPago->ajaxNuevoFormaPago();
}
/*=============================================
OBTENER TIPO Bulto
=============================================*/

if (isset($_POST["obtenerFormaPago"])) {

  $formaPago = new AjaxFormaPago();
  $formaPago->ajaxObtenerFormaPago();
}


/*=============================================
ACTUALIZAR
=============================================*/

if (isset($_POST["actFormaPago"])) {

  $formaPago = new AjaxFormaPago();
  $formaPago->ajaxActFormaPago();
}

/*=============================================
ELIMINAR
=============================================*/

if (isset($_POST["eliminarFormaPago"])) {

  $formaPago = new AjaxFormaPago();
  $formaPago->ajaxEliminarFormaPago();
}
