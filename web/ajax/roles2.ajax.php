<?php
session_start(); 
class AjaxRoles
{
  /*=============================================
     NUEVO ROL
	=============================================*/
  public function ajaxNuevoRol()
  {
    $uno    = $_POST["nombre"];
    $dos    = "1";
    $curl = curl_init();

    curl_setopt_array($curl, array(
      CURLOPT_URL => $_SESSION["rapi"] . '/roles',
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_ENCODING => '',
      CURLOPT_MAXREDIRS => 10,
      CURLOPT_TIMEOUT => 0,
      CURLOPT_FOLLOWLOCATION => true,
      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
      CURLOPT_CUSTOMREQUEST => 'POST',
      CURLOPT_POSTFIELDS => 'nombre=' . $uno . '&usuario=' . $dos,
      CURLOPT_HTTPHEADER => array(
        'Authorization: Bearer ' . $_SESSION["token"]
      ),
    ));

    $response = curl_exec($curl);

    curl_close($curl);
    echo $response;
  }


  /*=============================================
  ELIMINAR ROL
	=============================================*/
  public function ajaxEliminarRol()
  {
    $uno   = $_POST["id"];
    $curl = curl_init();

    curl_setopt_array($curl, array(
      CURLOPT_URL => $_SESSION["rapi"] . '/roles/' . $uno,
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
  OBTENER TIPO NAVE 
	=============================================*/
  public function  ajaxObtenerRol()
  {
    $uno    = $_POST["id"];
    $curl = curl_init();

    curl_setopt_array($curl, array(
      CURLOPT_URL =>  $_SESSION["rapi"] . '/roles/' . $uno,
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
  ACTUALIZAR ROL
	=============================================*/
  public function ajaxActRol()
  {
    $uno    = $_POST["id"];
    $dos     = $_POST["nombre"];
    $curl = curl_init();

    curl_setopt_array($curl, array(
      CURLOPT_URL => $_SESSION["rapi"] . '/roles/' . $uno,
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_ENCODING => '',
      CURLOPT_MAXREDIRS => 10,
      CURLOPT_TIMEOUT => 0,
      CURLOPT_FOLLOWLOCATION => true,
      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
      CURLOPT_CUSTOMREQUEST => 'PUT',
      CURLOPT_POSTFIELDS => '&nombre=' . $dos,
      CURLOPT_HTTPHEADER => array(
        'Authorization: Bearer ' . $_SESSION["token"]
      ),
    ));

    $response = curl_exec($curl);

    curl_close($curl);
    echo $response;
  }

  /*=============================================
   OBTENER PAGINAS
 	 =============================================*/
  public function ajaxObtPaginas()
  {
    $curl = curl_init();

    curl_setopt_array($curl, array(
      CURLOPT_URL => $_SESSION["rapi"] . '/paginas',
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
   REGISTRAR OPCIONES PERMISOS PAGINAS ROL
 	 =============================================*/
  public function ajaxRegistrarOpPagRol()
  {
    $uno    = $_POST["rol"];
    $dos    = $_POST["pagina"];
    $tres   = $_POST["auxcreate"];
    $cuatro = $_POST["auxread"];
    $cinco  = $_POST["auxwrite"];
    $seis   = $_POST["auxdelete"];

    $curl = curl_init();

    curl_setopt_array($curl, array(
      CURLOPT_URL => $_SESSION["rapi"] . '/paginas-roles',
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_ENCODING => '',
      CURLOPT_MAXREDIRS => 10,
      CURLOPT_TIMEOUT => 0,
      CURLOPT_FOLLOWLOCATION => true,
      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
      CURLOPT_CUSTOMREQUEST => 'POST',
      CURLOPT_POSTFIELDS => 'rol=' . $uno . '&pagina=' . $dos . '&auxcreate=' . $tres . '&auxread=' . $cuatro . '&auxwrite=' . $cinco . '&auxdelete=' . $seis,
      CURLOPT_HTTPHEADER => array(
        'Authorization: Bearer ' . $_SESSION["token"]
      ),
    ));

    $response = curl_exec($curl);

    curl_close($curl);
    echo $response;
  }


  /*=============================================
   REGISTRAR OPCIONES PERMISOS PAGINAS ROL
 	 =============================================*/
  public function ajaxObtenerPaginasRol()
  {
    $uno    = $_POST["id"];
    $curl = curl_init();

    curl_setopt_array($curl, array(
      CURLOPT_URL =>  $_SESSION["rapi"] . '/paginas-roles/' . $uno,
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_ENCODING => '',
      CURLOPT_MAXREDIRS => 10,
      CURLOPT_TIMEOUT => 0,
      CURLOPT_FOLLOWLOCATION => true,
      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
      CURLOPT_CUSTOMREQUEST => 'GET',
      CURLOPT_POSTFIELDS => 'id=' . $uno,
      CURLOPT_HTTPHEADER => array(
        'Authorization: Bearer ' . $_SESSION["token"]
      ),
    ));

    $response = curl_exec($curl);

    curl_close($curl);
    echo $response;
  }


  /*=============================================
  MODIFICAR OPCIONES PERMISOS PAGINAS ROL
 	 =============================================*/
  public function ajaxModDetPaginasRol()
  {
    $uno    = $_POST["rol"];
    $dos    = $_POST["pagina"];
    $tres   = $_POST["auxcreate"];
    $cuatro = $_POST["auxread"];
    $cinco  = $_POST["auxupdate"];
    $seis   = $_POST["auxdelete"];

    $curl = curl_init();

    curl_setopt_array($curl, array(
      CURLOPT_URL => $_SESSION["rapi"] . '/paginas-roles/1',
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_ENCODING => '',
      CURLOPT_MAXREDIRS => 10,
      CURLOPT_TIMEOUT => 0,
      CURLOPT_FOLLOWLOCATION => true,
      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
      CURLOPT_CUSTOMREQUEST => 'PUT',
      CURLOPT_POSTFIELDS => 'rol=' . $uno . '&pagina=' . $dos . '&auxcreate=' . $tres . '&auxread=' . $cuatro . '&auxwrite=' . $cinco . '&auxdelete=' . $seis,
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
NUEVO ROL
=============================================*/

if (isset($_POST["nuevoRol"])) {

  $rol = new AjaxRoles();
  $rol->ajaxNuevoRol();
}

/*=============================================
ELIMINAR ROL 
=============================================*/

if (isset($_POST["eliminarRol"])) {

  $rol = new AjaxRoles();
  $rol->ajaxEliminarRol();
}

/*=============================================
OBTENER ROL
=============================================*/

if (isset($_POST["obtenerRol"])) {

  $rol = new AjaxRoles();
  $rol->ajaxObtenerRol();
}

/*=============================================
ACTUALIZAR ROL 
=============================================*/

if (isset($_POST["actRol"])) {

  $rol = new AjaxRoles();
  $rol->ajaxActRol();
}



/*=============================================
OBTENER PAGINAS
=============================================*/

if (isset($_POST["obtPaginas"])) {

  $paginas = new AjaxRoles();
  $paginas->ajaxObtPaginas();
}

/*=============================================
REGISTRAR OPCIONES PERMISOS PAGINAS ROL
=============================================*/

if (isset($_POST["registrarOpPagRol"])) {

  $rol = new AjaxRoles();
  $rol->ajaxRegistrarOpPagRol();
}

/*=============================================
OBTENER PAGINAS PAGINAS ROL
=============================================*/

if (isset($_POST["obtenerPaginasRol"])) {

  $rol = new AjaxRoles();
  $rol->ajaxObtenerPaginasRol();
}
/*=============================================
ACTUALIZACION DETALLE PAGINA ROL
=============================================*/

if (isset($_POST["modDetPaginasRol"])) {

  $rol = new AjaxRoles();
  $rol->ajaxModDetPaginasRol();
}
