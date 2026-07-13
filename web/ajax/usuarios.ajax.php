<?php
session_start();
class AjaxUsuarios
{

  /*=============================================
   REGISTRAR USUARIO
 	 =============================================*/
  public function ajaxRegistrarUsuario()
  {

    $uno    = $_POST["nombre"];
    $dos    = $_POST["correo"];
    $tres   = $_POST["pass1"];
    $cuatro = $_POST["rol"];
    $cinco  = $_POST["tipo"];


    $curl = curl_init();

    curl_setopt_array($curl, array(
      CURLOPT_URL => $_SESSION["rapi"] . '/usuarios',
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_ENCODING => '',
      CURLOPT_MAXREDIRS => 10,
      CURLOPT_TIMEOUT => 0,
      CURLOPT_FOLLOWLOCATION => true,
      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
      CURLOPT_CUSTOMREQUEST => 'POST',
      CURLOPT_POSTFIELDS => 'nombre=' . $uno . '&correo=' . $dos . '&pass1=' . $tres . '&rol=' . $cuatro . '&tipo=' . $cinco,
      CURLOPT_HTTPHEADER => array(
        'Authorization: Bearer ' . $_SESSION["token"]
      ),
    ));

    $response = curl_exec($curl);

    curl_close($curl);
    echo $response;
  }

  /*=============================================
   REGISTRAR USUARIO
 	 =============================================*/
  public function ajaxObtUsuario()
  {
    $uno    = $_POST["id"];
    $curl = curl_init();

    curl_setopt_array($curl, array(
      CURLOPT_URL => $_SESSION["rapi"] . '/usuarios/' . $uno,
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
   MODIFICAR USUARIO
 	 =============================================*/
  public function ajaxModUsuario()
  {
    $uno    = $_POST["id"];
    $dos    = $_POST["nombre"];
    $tres   = $_POST["correo"];
    $cuatro = $_POST["rol"];
    $cinco  = $_POST["tipo"];

    $curl = curl_init();

    curl_setopt_array($curl, array(
      CURLOPT_URL => $_SESSION["rapi"] . '/usuarios/' . $uno,
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_ENCODING => '',
      CURLOPT_MAXREDIRS => 10,
      CURLOPT_TIMEOUT => 0,
      CURLOPT_FOLLOWLOCATION => true,
      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
      CURLOPT_CUSTOMREQUEST => 'PUT',
      CURLOPT_POSTFIELDS => 'nombre=' . $dos . '&correo=' . $tres . '&rol=' . $cuatro . '&tipo=' . $cinco,
      CURLOPT_HTTPHEADER => array(
        'Authorization: Bearer ' . $_SESSION["token"]
      ),
    ));

    $response = curl_exec($curl);

    curl_close($curl);
    echo $response;
  }

  /*=============================================
   MODIFICAR USUARIO
 	 =============================================*/
  public function ajaxModPassUsuario()
  {
    $uno    = $_POST["id"];
    $dos    = $_POST["pass"];

    $curl = curl_init();

    curl_setopt_array($curl, array(
      CURLOPT_URL => $_SESSION["rapi"] . '/usuariosp/' . $uno,
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_ENCODING => '',
      CURLOPT_MAXREDIRS => 10,
      CURLOPT_TIMEOUT => 0,
      CURLOPT_FOLLOWLOCATION => true,
      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
      CURLOPT_CUSTOMREQUEST => 'PUT',
      CURLOPT_POSTFIELDS => 'pass=' . $dos,
      CURLOPT_HTTPHEADER => array(
        'Authorization: Bearer ' . $_SESSION["token"]
      ),
    ));

    $response = curl_exec($curl);

    curl_close($curl);
    echo $response;
  }



  /*=============================================
  ELIMINAR USUARIO
	=============================================*/
  public function ajaxEliminarUsuario()
  {
    $uno    = $_POST["id"];

    $curl = curl_init();

    curl_setopt_array($curl, array(
      CURLOPT_URL => $_SESSION["rapi"] . '/usuarios/' . $uno,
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
  OBTENER DETALLE USUARIO AGENTE
	=============================================*/
  public function  ajaxObtAgente()
  {
    $uno    = $_POST["id"];

    $curl = curl_init();

    curl_setopt_array($curl, array(
      CURLOPT_URL => $_SESSION["rapi"] . '/usuariosagente/' . $uno,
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
  ACTUALIZAR DETALLE USUARIO AGENTE
	=============================================*/
  public function ajaxModDetUsuarioAgente()
  {
    $uno    = $_POST["id"];
    $dos    = $_POST["codigo"];
    $tres   = $_POST["rut"];
    $cuatro = $_POST["razon"];
    $cinco  = $_POST["direccion"];
    $seis   = $_POST["representante"];
    $siete  = $_POST["region"];
    $ocho   = $_POST["provincia"];
    $nueve  = $_POST["comuna"];
    $diez   = $_POST["fono1"];
    $once   = $_POST["fono2"];
    $doce   = $_POST["fax"];
    $trece  = $_POST["correo"];
    $cato   = $_POST["carnet"];
    $quin   = $_POST["despacho"];

    $curl = curl_init();

    curl_setopt_array($curl, array(
      CURLOPT_URL => $_SESSION["rapi"] . '/usuarioagente/' . $uno,
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_ENCODING => '',
      CURLOPT_MAXREDIRS => 10,
      CURLOPT_TIMEOUT => 0,
      CURLOPT_FOLLOWLOCATION => true,
      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
      CURLOPT_CUSTOMREQUEST => 'PUT',
      CURLOPT_POSTFIELDS => 'codigo=' . $dos . '&rut=' . $tres . '&razon=' . $cuatro . '&direccion=' . $cinco . '&representante=' . $seis . '&region=' . $siete . '&provincia=' . $ocho . '&comuna=' . $nueve . '&fono1=' . $diez . '&fono2=' . $once . '&fax=' . $doce . '&correo=' . $trece . '&carnet=' . $cato . '&despacho=' . $quin,
      CURLOPT_HTTPHEADER => array(
        'Authorization: Bearer ' . $_SESSION["token"]
      ),
    ));

    $response = curl_exec($curl);

    curl_close($curl);
    echo $response;
  }

  /*=============================================
  OBTENER DETALLE USUARIO EMPLEADO
	=============================================*/
  public function  ajaxObtEmpleado()
  {

    $uno    = $_POST["id"];

    $curl = curl_init();

    curl_setopt_array($curl, array(
      CURLOPT_URL => $_SESSION["rapi"] . '/usuariosemplea/' . $uno,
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
  ACTUALIZAR DETALLE USUARIO EMPLADO
	=============================================*/
  public function ajaxModDetUsuarioEmpleado()
  {

    $uno    = $_POST["id"];
    $dos    = $_POST["rut"];
    $tres   = $_POST["fechaIng"];
    $cuatro = $_POST["fechaNac"];
    $cinco  = $_POST["apePat"];
    $seis   = $_POST["apeMat"];
    $siete  = $_POST["nombres"];
    $ocho   = $_POST["direccion"];
    $nueve  = $_POST["region"];
    $diez   = $_POST["provincia"];
    $once   = $_POST["comuna"];
    $doce   = $_POST["fono1"];
    $trece  = $_POST["fono2"];
    $cato   = $_POST["area"];
    $quin   = $_POST["cargo"];
    $die6   = $_POST["correo"];
    $die7   = $_POST["seccion"];

    $curl = curl_init();

    curl_setopt_array($curl, array(
      CURLOPT_URL => $_SESSION["rapi"] . '/usuarioemplea/' . $uno,
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_ENCODING => '',
      CURLOPT_MAXREDIRS => 10,
      CURLOPT_TIMEOUT => 0,
      CURLOPT_FOLLOWLOCATION => true,
      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
      CURLOPT_CUSTOMREQUEST => 'PUT',
      CURLOPT_POSTFIELDS => 'rut=' . $dos . '&fechaIng=' . $tres . '&fechaNac=' . $cuatro . '&apePat=' . $cinco . '&apeMat=' . $seis . '&nombres=' . $siete . '&direccion=' . $ocho . '&region=' . $nueve . '&provincia=' . $diez . '&comuna=' . $once . '&fono1=' . $doce . '&fono2=' . $trece . '&area=' . $cato . '&cargo=' . $quin . '&correo=' . $die6 . '&seccion=' . $die7,
      CURLOPT_HTTPHEADER => array(
        'Authorization: Bearer ' . $_SESSION["token"]
      ),
    ));

    $response = curl_exec($curl);

    curl_close($curl);
    echo $response;
  }


  /*=============================================
  OBTENER DETALLE USUARIO CONSIGNATARIO
	=============================================*/
  public function  ajaxObtCliente()
  {

    $uno    = $_POST["id"];

    $curl = curl_init();

    curl_setopt_array($curl, array(
      CURLOPT_URL => $_SESSION["rapi"] . '/usuariosclient/' . $uno,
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
  ACTUALIZAR DETALLE USUARIO CLIENTE
	=============================================*/
  public function ajaxModDetUsuarioCliente()
  {
    $uno    = $_POST["id"];
    $dos    = $_POST["rut"];
    $tres   = $_POST["rutInter"];
    $cuatro = $_POST["comercial"];
    $cinco  = $_POST["razon"];
    $seis   = $_POST["nombres"];
    $siete  = $_POST["idCli"];
    $ocho   = $_POST["broker"];

    $curl = curl_init();

    curl_setopt_array($curl, array(
      CURLOPT_URL => $_SESSION["rapi"] . '/usuarioclient/' . $uno,
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_ENCODING => '',
      CURLOPT_MAXREDIRS => 10,
      CURLOPT_TIMEOUT => 0,
      CURLOPT_FOLLOWLOCATION => true,
      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
      CURLOPT_CUSTOMREQUEST => 'PUT',
      CURLOPT_POSTFIELDS => 'rut=' . $dos . '&rutInter=' . $tres . '&comercial=' . $cuatro . '&razon=' . $cinco . '&nombres=' . $seis . '&idCli=' . $siete . '&brokerc=' . $ocho,
      CURLOPT_HTTPHEADER => array(
        'Authorization: Bearer ' . $_SESSION["token"]
      ),
    ));

    $response = curl_exec($curl);

    curl_close($curl);
    echo $response;
  }


  /*=============================================
  OBTENER DETALLE USUARIO CONSIGNATARIO
	=============================================*/
  public function  ajaxObtConsignatario()
  {
    $uno    = $_POST["id"];

    $curl = curl_init();

    curl_setopt_array($curl, array(
      CURLOPT_URL => $_SESSION["rapi"] . '/usuariosconsig/' . $uno,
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
  ACTUALIZAR DETALLE USUARIO CONSIGNATARIO
	=============================================*/
  public function ajaxModDetUsuarioConsignatario()
  {
    $uno    = $_POST["id"];
    $dos    = $_POST["nombre"];
    $tres   = $_POST["pais"];
    $cuatro = $_POST["direccion"];

    $curl = curl_init();

    curl_setopt_array($curl, array(
      CURLOPT_URL => $_SESSION["rapi"] . '/usuarioconsig/' . $uno,
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_ENCODING => '',
      CURLOPT_MAXREDIRS => 10,
      CURLOPT_TIMEOUT => 0,
      CURLOPT_FOLLOWLOCATION => true,
      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
      CURLOPT_CUSTOMREQUEST => 'PUT',
      CURLOPT_POSTFIELDS => 'nombre=' . $dos . '&pais=' . $tres . '&direccion=' . $cuatro,
      CURLOPT_HTTPHEADER => array(
        'Authorization: Bearer ' . $_SESSION["token"]
      ),
    ));

    $response = curl_exec($curl);

    curl_close($curl);
    echo $response;
  }


  /*=============================================
 ENVIAR NUEVA CONTRASEÑA
	=============================================*/
  public function ajaxEnviarPass()
  {
    $uno    = $_POST["correo"];

    $curl = curl_init();

    curl_setopt_array($curl, array(
      CURLOPT_URL => $_SESSION["rapi"] . '/usuariosnp',
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_ENCODING => '',
      CURLOPT_MAXREDIRS => 10,
      CURLOPT_TIMEOUT => 0,
      CURLOPT_FOLLOWLOCATION => true,
      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
      CURLOPT_CUSTOMREQUEST => 'POST',
      CURLOPT_POSTFIELDS => 'correo=' . $uno,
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
REGISTRAR USUARIOS
=============================================*/

if (isset($_POST["registrarUsuario"])) {

  $usuario = new AjaxUsuarios();
  $usuario->ajaxRegistrarUsuario();
}

/*=============================================
REGISTRAR USUARIOS
=============================================*/

if (isset($_POST["obtUsuario"])) {

  $usuario = new AjaxUsuarios();
  $usuario->ajaxObtUsuario();
}
/*=============================================
modificar USUARIOS
=============================================*/

if (isset($_POST["modUsuario"])) {

  $usuario = new AjaxUsuarios();
  $usuario->ajaxModUsuario();
}

/*=============================================
modificar contraseña USUARIOS
=============================================*/

if (isset($_POST["modPassUsuario"])) {

  $usuario = new AjaxUsuarios();
  $usuario->ajaxModPassUsuario();
}



/*=============================================
ELIMINAR USUARIO
=============================================*/

if (isset($_POST["eliminarUsuario"])) {

  $usuario = new AjaxUsuarios();
  $usuario->ajaxEliminarUsuario();
}

/*=============================================
OBTENER USUARIO AGENTE
=============================================*/

if (isset($_POST["obtAgente"])) {

  $usuario = new AjaxUsuarios();
  $usuario->ajaxObtAgente();
}
/*=============================================
ACTUALIZAR DETALLE USUARIO AGENTE
=============================================*/

if (isset($_POST["modDetUsuarioAgente"])) {

  $usuario = new AjaxUsuarios();
  $usuario->ajaxModDetUsuarioAgente();
}

/*=============================================
ACTUALIZAR DETALLE USUARIO EMPLEADO
=============================================*/

if (isset($_POST["modDetUsuarioEmpleado"])) {

  $usuario = new AjaxUsuarios();
  $usuario->ajaxModDetUsuarioEmpleado();
}

/*=============================================
OBTENER USUARIO EMPLEADO
=============================================*/

if (isset($_POST["obtEmpleado"])) {

  $usuario = new AjaxUsuarios();
  $usuario->ajaxObtEmpleado();
}

/*=============================================
ACTUALIZAR DETALLE USUARIO CLIENTE
=============================================*/

if (isset($_POST["modDetUsuarioCliente"])) {

  $usuario = new AjaxUsuarios();
  $usuario->ajaxModDetUsuarioCliente();
}


/*=============================================
OBTENER USUARIO CONSIGNATARIO
=============================================*/

if (isset($_POST["obtCliente"])) {

  $usuario = new AjaxUsuarios();
  $usuario->ajaxObtCliente();
}



/*=============================================
OBTENER USUARIO CONSIGNATARIO
=============================================*/

if (isset($_POST["obtConsignatario"])) {

  $usuario = new AjaxUsuarios();
  $usuario->ajaxObtConsignatario();
}

/*=============================================
ACTUALIZAR DETALLE USUARIO CONSIGNATARIO
=============================================*/

if (isset($_POST["modDetUsuarioConsignatario"])) {

  $usuario = new AjaxUsuarios();
  $usuario->ajaxModDetUsuarioConsignatario();
}

/*=============================================
ENVIAR NUEVA CONTRASEÑA
=============================================*/

if (isset($_POST["enviarPass"])) {

  $usuario = new AjaxUsuarios();
  $usuario->ajaxEnviarPass();
}
