<?php
session_start();

class AjaxAvisos
{
  /*=============================================
    /*======== ELI  avisos===============
    =============================================*/
  public function ajaxEliminarAvisos()
  {

    $uno =  $_POST["id"];

    $curl = curl_init();

    curl_setopt_array($curl, array(
      CURLOPT_URL => $_SESSION["rapi"] . "/correosgraph/" . $uno,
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
  /*=============================================
    /*======== ACT  avisos===============
    =============================================*/
  public function ajaxActAvisos()
  {

    $nombre =  $_POST["nombre"];
    $descripcion =  $_POST["descripcion"];
    $id =  $_POST["id"];
    $usuario =  $_SESSION["idusuario"];

    $curl = curl_init();

    curl_setopt_array($curl, array(
      CURLOPT_URL => $_SESSION["rapi"] . "/correosgraph/" . $id,
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_ENCODING => '',
      CURLOPT_MAXREDIRS => 10,
      CURLOPT_TIMEOUT => 0,
      CURLOPT_FOLLOWLOCATION => true,
      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
      CURLOPT_CUSTOMREQUEST => 'PUT',
      CURLOPT_POSTFIELDS => 'nombre=' . $nombre . '&descripcion=' . $descripcion . '&id=' . $id . '&usuario=' . $usuario,
      CURLOPT_HTTPHEADER => array(
        'Authorization: Bearer ' . $_SESSION["token"]
      ),
    ));
    $response = curl_exec($curl);
    curl_close($curl);
    echo $response;
  }
  /*=============================================
    /*======== PROCESO AVISOS       ===============
    =============================================*/
  public function ajaxProcesoAvisos()
  {

    $uno =  $_POST["id"];

    $curl = curl_init();

    curl_setopt_array($curl, array(
      CURLOPT_URL => $_SESSION["rapi"] . "/enviar_correo/" . $uno,
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_ENCODING => '',
      CURLOPT_MAXREDIRS => 10,
      CURLOPT_TIMEOUT => 0,
      CURLOPT_FOLLOWLOCATION => true,
      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
      CURLOPT_CUSTOMREQUEST => 'GET',          CURLOPT_HTTPHEADER => array(
        'Authorization: Bearer ' . $_SESSION["token"]
      ),
    ));
    $response = curl_exec($curl);
    curl_close($curl);
    echo $response;
  }


  /*=============================================
    /*======== OBT  avisos===============
    =============================================*/
  public function ajaxObtAvisos()
  {

    $uno =  $_POST["id"];

    $curl = curl_init();

    curl_setopt_array($curl, array(
      CURLOPT_URL => $_SESSION["rapi"] . "/correosgraph/" . $uno,
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_ENCODING => '',
      CURLOPT_MAXREDIRS => 10,
      CURLOPT_TIMEOUT => 0,
      CURLOPT_FOLLOWLOCATION => true,
      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
      CURLOPT_CUSTOMREQUEST => 'GET',          CURLOPT_HTTPHEADER => array(
        'Authorization: Bearer ' . $_SESSION["token"]
      ),
    ));
    $response = curl_exec($curl);
    curl_close($curl);
    echo $response;
  }
  /*=============================================
    /*======== NUEVA  avisos===============
    =============================================*/
  public function ajaxNewAvisos()
  {

    $nombre =  $_POST["nombre"];
    $descripcion =  $_POST["descripcion"];

    $curl = curl_init();

    curl_setopt_array($curl, array(
      CURLOPT_URL => $_SESSION["rapi"] . '/correosgraph',
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_ENCODING => '',
      CURLOPT_MAXREDIRS => 10,
      CURLOPT_TIMEOUT => 0,
      CURLOPT_FOLLOWLOCATION => true,
      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
      CURLOPT_CUSTOMREQUEST => 'POST',
      CURLOPT_POSTFIELDS => 'nombre=' . $nombre . '&descripcion=' . $descripcion . '&usuario=' . $_SESSION["idusuario"],
      CURLOPT_HTTPHEADER => array(
        'Authorization: Bearer ' . $_SESSION["token"]
      ),
    ));
    $response = curl_exec($curl);
    curl_close($curl);
    echo $response;
  }
}
/*=============================================*/
/*======== NEW  avisos=============== */
/*=============================================*/
if (isset($_POST["newAvisos"])) {
  $avisos = new AjaxAvisos();
  $avisos->ajaxNewAvisos();
}
/*=============================================*/
/*======== OBT  avisos=============== */
/*=============================================*/
if (isset($_POST["obtAvisos"])) {
  $avisos = new AjaxAvisos();
  $avisos->ajaxObtAvisos();
}
/*=============================================*/
/*======== ACT  avisos=============== */
/*=============================================*/
if (isset($_POST["actAvisos"])) {
  $avisos = new AjaxAvisos();
  $avisos->ajaxActAvisos();
}
/*=============================================*/
/*======== ELI  avisos=============== */
/*=============================================*/
if (isset($_POST["eliminarAvisos"])) {
  $avisos = new AjaxAvisos();
  $avisos->ajaxEliminarAvisos();
}
/*=============================================*/
/*======== proceso avisos       =============== */
/*=============================================*/
if (isset($_POST["procesoAvisos"])) {
  $avisos = new AjaxAvisos();
  $avisos->ajaxProcesoAvisos();
}
