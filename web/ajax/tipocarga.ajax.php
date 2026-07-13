<?php
// DEPRECATED: Reemplazado por Arquitectura V2

session_start();
class AjaxTipoCarga
{



  /*=============================================
     NUEVO TIPO Carga
	=============================================*/
  public function ajaxNuevoTipoCarga()
  {

    $uno    = $_POST["codigo"];
    $dos    = $_POST["nombre"];
    $tres   = $_SESSION["idusuario"];


    $curl = curl_init();

    curl_setopt_array($curl, array(
      CURLOPT_URL => $_SESSION["rapi"] . '/tipocarga',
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
  OBTENER  TIPO Carga
	=============================================*/
  public function ajaxObtenerTipoCarga()
  {

    $uno    = $_POST["id"];


    $curl = curl_init();

    curl_setopt_array($curl, array(
      CURLOPT_URL => $_SESSION["rapi"] .  '/tipocarga/' . $uno,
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

    // Adaptador V2 -> V1
    $json = json_decode($response, true);
    if (isset($json['detalle']) && is_array($json['detalle'])) {
      if (array_keys($json['detalle']) !== range(0, count($json['detalle']) - 1)) {
        $json['detalle'] = [$json['detalle']];
      }
      echo json_encode($json);
    } else {
      echo $response;
    }
  }


  /*=============================================
  ACTUALIZAR
	=============================================*/
  public function ajaxActTipoCarga()
  {

    $uno      = $_POST["codigo"];
    $dos      = $_POST["nombre"];
    $tres     = $_POST["id"];
    $cuatro   = $_SESSION["idusuario"];

    $curl = curl_init();

    curl_setopt_array($curl, array(
      CURLOPT_URL => $_SESSION["rapi"] . '/tipocarga/' . $tres,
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
  public function ajaxEliminarTipoCarga()
  {


    $uno   = $_POST["id"];

    $curl = curl_init();

    curl_setopt_array($curl, array(
      CURLOPT_URL => $_SESSION["rapi"] . '/tipocarga/' . $uno,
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
NUEVO TIPO Carga
=============================================*/

if (isset($_POST["nuevoTipoCarga"])) {

  $tipoCarga = new AjaxTipoCarga();
  $tipoCarga->ajaxNuevoTipoCarga();
}
/*=============================================
OBTENER TIPO Carga
=============================================*/

if (isset($_POST["obtenerTipoCarga"])) {

  $tipoCarga = new AjaxTipoCarga();
  $tipoCarga->ajaxObtenerTipoCarga();
}


/*=============================================
ACTUALIZAR
=============================================*/

if (isset($_POST["actTipoCarga"])) {

  $tipoCarga = new AjaxTipoCarga();
  $tipoCarga->ajaxActTipoCarga();
}

/*=============================================
ELIMINAR 
=============================================*/

if (isset($_POST["eliminarTipoCarga"])) {

  $tipoCarga = new AjaxTipoCarga();
  $tipoCarga->ajaxEliminarTipoCarga();
}
