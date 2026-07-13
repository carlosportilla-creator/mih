<?php
session_start();
class AjaxClientes{

  public function eliconsignatarios(){


    $uno   = $_POST["id"];

    $curl = curl_init();

        curl_setopt_array($curl, array(
        CURLOPT_URL => $_SESSION["rapi"] . '/clientesconsig/'.$uno,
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

public function obtconsignatarios(){

  $uno    = $_POST["cliente"];


  $curl = curl_init();

  curl_setopt_array($curl, array(
  CURLOPT_URL => $_SESSION["rapi"] .  '/clientesconsig/'.$uno,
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


  public function obtbrokersporcliente(){

    $uno    = $_POST["cliente"];

    $curl = curl_init();

    curl_setopt_array($curl, array(
    CURLOPT_URL => $_SESSION["rapi"] .  '/brokersporcliente/'.$uno,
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

  function nuevoconsignatario(){

         $cliente  = $_POST["cliente"];
         $id       = $_POST["id"];
         $nombre   = $_POST["nombre"];
         $usuario  = $_SESSION["idusuario"];

         $curl = curl_init();

         curl_setopt_array($curl, array(
          CURLOPT_URL => $_SESSION["rapi"] . '/clientesconsig',
          CURLOPT_RETURNTRANSFER => true,
          CURLOPT_ENCODING => '',
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => 'POST',
          CURLOPT_POSTFIELDS => 'cliente='.$cliente .'&id='.$id. '&nombre='.$nombre.'&usuario='.$usuario,
          CURLOPT_HTTPHEADER => array(
            'Authorization: Bearer ' . $_SESSION["token"]
          ),
        ));

        $response = curl_exec($curl);

        curl_close($curl);
        echo $response;

  }


  /*=============================================
   NUEVA CLIENTE
	=============================================*/
	public function ajaxNuevoCliente(){

        $uno    = $_POST["codigo"];
        $dos    = $_POST["nombre"];
        $tres   = $_SESSION["idusuario"];


        $curl = curl_init();

        curl_setopt_array($curl, array(
          CURLOPT_URL => $_SESSION["rapi"] . '/clientes',
          CURLOPT_RETURNTRANSFER => true,
          CURLOPT_ENCODING => '',
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => 'POST',
          CURLOPT_POSTFIELDS => 'codigo='.$uno .'&nombre='.$dos.'&usuario='.$tres,
          CURLOPT_HTTPHEADER => array(
            'Authorization: Bearer ' . $_SESSION["token"]
          ),
        ));

        $response = curl_exec($curl);

        curl_close($curl);
        echo $response;

    }

  /*=============================================
  OBTENER CLIENTE
	=============================================*/
  public function ajaxObtenerCliente(){

    $uno    = $_POST["id"];


    $curl = curl_init();

    curl_setopt_array($curl, array(
    CURLOPT_URL => $_SESSION["rapi"] .  '/clientes/'.$uno,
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
  ACTUALIZAR CLIENTE
	=============================================*/
  public function ajaxActCliente(){

    $uno      = $_POST["codigo"];
    $dos      = $_POST["razon"];
    $cinco    = $_POST["stat"];
    $tres     = $_POST["id"];
    $cuatro   = $_SESSION["idusuario"];

    $curl = curl_init();

    curl_setopt_array($curl, array(
      CURLOPT_URL => $_SESSION["rapi"] . '/clientes/'.$tres,
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_ENCODING => '',
      CURLOPT_MAXREDIRS => 10,
      CURLOPT_TIMEOUT => 0,
      CURLOPT_FOLLOWLOCATION => true,
      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
      CURLOPT_CUSTOMREQUEST => 'PUT',
      CURLOPT_POSTFIELDS => 'codigo='.$uno.'&razon='.$dos.'&usuario='.$cuatro.'&stat='.$cinco,
      CURLOPT_HTTPHEADER => array(
        'Authorization: Bearer ' . $_SESSION["token"]
      ),
    ));

    $response = curl_exec($curl);

    curl_close($curl);
    echo $response;


  }



     /*=============================================
  ELIMINAR CLIENTE
	=============================================*/
	public function ajaxEliminarCliente(){


		    $uno   = $_POST["id"];

        $curl = curl_init();

            curl_setopt_array($curl, array(
            CURLOPT_URL => $_SESSION["rapi"] . '/clientes/'.$uno,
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
NUEVA CLIENTE
=============================================*/

if(isset($_POST["nuevoCliente"])){

	$clientes = new AjaxClientes();
	$clientes -> ajaxNuevoCliente();

}
/*=============================================
OBTENER CLIENTE
=============================================*/

if(isset($_POST["obtenerCliente"])){

	$clientes = new AjaxClientes();
	$clientes -> ajaxObtenerCliente();

}


/*=============================================
OBTENER CLIENTE
=============================================*/

if(isset($_POST["actCliente"])){

	$clientes = new AjaxClientes();
	$clientes -> ajaxActCliente();

}

/*=============================================
ELIMINAR CLIENTE
=============================================*/

if(isset($_POST["eliminarCliente"])){

	$clientes = new AjaxClientes();
	$clientes -> ajaxEliminarCliente();

}

if(isset($_POST["nuevoconsignatario"])){

	$clientes = new AjaxClientes();
	$clientes -> nuevoconsignatario();

}

if(isset($_POST["obtconsignatarios"])){

	$clientes = new AjaxClientes();
	$clientes -> obtconsignatarios();

}

if(isset($_POST["obtbrokersporcliente"])){

	$clientes = new AjaxClientes();
	$clientes -> obtbrokersporcliente();

}

if(isset($_POST["eliconsignatarios"])){

	$clientes = new AjaxClientes();
	$clientes -> eliconsignatarios();

}
