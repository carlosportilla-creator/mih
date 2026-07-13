<?php
session_start();

require_once "../Controllers/guzzlecontroladorajax.php";
require_once "../Traits/HttpRequestHandlerTrait.php";

class AjaxOrdenTrabajo
{

  use HttpRequestHandlerTrait;


  public function avisoZarpe()
  {


    $arreglo = array();
    $arreglo[0][0] = "manifiesto";
    $arreglo[0][1] = $_POST["manifiesto"];
    $arreglo[1][0] = "aviso";
    $arreglo[1][1] = $_POST["aviso"];
    $arreglo[2][0] = "usuario";
    $arreglo[2][1] = "0";

    $res = $this->makeHttpRequest('POST', "enviar_correo", $arreglo);
    error_log("avisoZarpe RESPONSE: " . $res);
    echo json_encode(array("detalle" => trim($res)));
  }

  /*=============================================
     NUEVO
	=============================================*/
  public function ajaxNuevoInstOT()
  {

    $uno    = $_POST["id"];
    $tres   = $_SESSION["idusuario"];


    $curl = curl_init();

    curl_setopt_array($curl, array(
      CURLOPT_URL => $_SESSION["rapi"] . '/instructivo',
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_ENCODING => '',
      CURLOPT_MAXREDIRS => 10,
      CURLOPT_TIMEOUT => 0,
      CURLOPT_FOLLOWLOCATION => true,
      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
      CURLOPT_CUSTOMREQUEST => 'POST',
      CURLOPT_POSTFIELDS => 'ot=' . $uno . '&usuario=' . $tres,
      CURLOPT_HTTPHEADER => array(
        'Authorization: Bearer ' . $_SESSION["token"]
      ),
    ));

    $response = curl_exec($curl);

    curl_close($curl);
    echo $response;
  }

  /*=============================================
  NUEVO OT
	=============================================*/
  public function nuevoOrdenTrabajo()
  {


    $arreglo = array();

    $arreglo[0][0] = "tipo";
    $arreglo[0][1] = $_POST["tipo"];
    $arreglo[1][0] = "operador";
    $arreglo[1][1] = $_POST["operador"];
    $arreglo[2][0] = "tipoviaje";
    $arreglo[2][1] = $_POST["tipoviaje"];
    $arreglo[3][0] = "nave";
    $arreglo[3][1] = $_POST["nave"];
    $arreglo[4][0] = "puertoembarque";
    $arreglo[4][1] = $_POST["puertoembarque"];
    $arreglo[5][0] = "puertodestino";
    $arreglo[5][1] = $_POST["puertodestino"];
    $arreglo[6][0] = "compania";
    $arreglo[6][1] = $_POST["compania"];
    $arreglo[7][0] = "obs";
    $arreglo[7][1] = $_POST["obs"];
    $arreglo[8][0] = "usuario";
    $arreglo[8][1] = $_SESSION["idusuario"];

    echo $this->makeHttpRequest('POST', "ordentrabajo", $arreglo);
  }


  public function obtordentrabajo()
  {
    if (isset($_POST["fechaInicio"]) && isset($_POST["fechaFin"])) {
      $arreglo = array();
      $arreglo[0][0] = "fechaInicio";
      $arreglo[0][1] = $_POST["fechaInicio"];
      $arreglo[1][0] = "fechaFin";
      $arreglo[1][1] = $_POST["fechaFin"];

      echo $this->makeHttpRequest('POST', "obtordentrabajo", $arreglo);
    } else {
      echo $this->makeHttpRequest('GET', "ordentrabajo");
    }
  }

  /*=============================================
     NUEVO OT DETALLE
	=============================================*/

  function nuevoOrdenTrabajoDet()
  {

    $arreglo = array();
    $arreglo[0][0] = "tipo";
    $arreglo[0][1] = $_POST["tipo"];
    $arreglo[1][0] = "ot";
    $arreglo[1][1] = $_POST["ot"];
    $arreglo[2][0] = "codigo";
    $arreglo[2][1] = $_POST["codigo"];
    $arreglo[3][0] = "manifiesto";
    $arreglo[3][1] = $_POST["manifiesto"];
    $arreglo[4][0] = "fechamanifiesto";
    $arreglo[4][1] = $_POST["fechamanifiesto"];
    $arreglo[5][0] = "horamanifiesto";
    $arreglo[5][1] = $_POST["horamanifiesto"];
    $arreglo[6][0] = "idcodigo";
    $arreglo[6][1] = $_POST["idcodigo"];

    echo $this->makeHttpRequest('POST', "ordentrabajodet", $arreglo);
  }
  /*=============================================
  OBTENER
	=============================================*/
  public function ajaxObtenerOrdenTrabajo()
  {

    $uno    = $_POST["id"];


    $curl = curl_init();

    curl_setopt_array($curl, array(
      CURLOPT_URL => $_SESSION["rapi"] .  '/ordentrabajo/' . $uno,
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
  OBTENER
	=============================================*/
  public function ajaxObtenerInstructivosOT()
  {

    $uno    = $_POST["ot"];


    $curl = curl_init();

    curl_setopt_array($curl, array(
      CURLOPT_URL => $_SESSION["rapi"] .  '/tdus3/' . $uno,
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
  public function ajaxActOrdenTrabajo()
  {

    $operador =  $_POST["operador"];
    $tipoviaje =  $_POST["tipoviaje"];
    $nave =  $_POST["nave"];
    $obs =  $_POST["obs"];
    $id =  $_POST["id"];
    $usuario =  $_SESSION["idusuario"];



    $curl = curl_init();

    curl_setopt_array($curl, array(
      CURLOPT_URL => $_SESSION["rapi"] . '/ordentrabajo/' . $id,
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_ENCODING => '',
      CURLOPT_MAXREDIRS => 10,
      CURLOPT_TIMEOUT => 0,
      CURLOPT_FOLLOWLOCATION => true,
      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
      CURLOPT_CUSTOMREQUEST => 'PUT',
      CURLOPT_POSTFIELDS => 'operador=' . $operador . '&tipoviaje=' . $tipoviaje . '&nave=' . $nave . '&obs=' . $obs . '&id=' . $id . '&usuario=' . $usuario,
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
  public function ajaxEliminarOrdenTrabajo()
  {


    $uno   = $_POST["id"];

    $curl = curl_init();

    curl_setopt_array($curl, array(
      CURLOPT_URL => $_SESSION["rapi"] . '/ordentrabajo/' . $uno,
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


  public function modManifiesto()
  {

    $id         =  $_POST["id"];
    $manifiesto =  $_POST["manifiesto"];
    $ot =  $_POST["ot"];

    $curl = curl_init();

    curl_setopt_array($curl, array(
      CURLOPT_URL => $_SESSION["rapi"] . '/modmanifiesto/' . $id,
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_ENCODING => '',
      CURLOPT_MAXREDIRS => 10,
      CURLOPT_TIMEOUT => 0,
      CURLOPT_FOLLOWLOCATION => true,
      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
      CURLOPT_CUSTOMREQUEST => 'PUT',
      CURLOPT_POSTFIELDS => 'manifiesto=' . $manifiesto . '&ot=' . $ot . '&usuario=' . $usuario,
      CURLOPT_HTTPHEADER => array(
        'Authorization: Bearer ' . $_SESSION["token"]
      ),
    ));
    $response = curl_exec($curl);
    curl_close($curl);
    echo $response;
  }


  public function puertosembarque()
  {
    echo $this->makeHttpRequest('GET', "puertosembarque/" . $_POST["id"]);
  }

  public function puertosdestino()
  {
    echo $this->makeHttpRequest('GET', "puertosdestino/" . $_POST["id"]);
  }
  public function companiaot()
  {
    echo $this->makeHttpRequest('GET', "companiaot/" . $_POST["id"]);
  }
  public function eliminarOrdenTrabajoDet()
  {
    echo $this->makeHttpRequest('GET', "eliminarordentrabajodet/" . $_POST["id"]);
  }


  public function consultamanifiesto()
  {

    $arreglo = array();
    $arreglo[0][0] = "manifiesto";
    $arreglo[0][1] = $_POST["manifiesto"];

    echo $this->makeHttpRequest('POST', "consultamanifiesto", $arreglo);
  }

  public function consultamanifiestoot()
  {

    $arreglo = array();
    $arreglo[0][0] = "manifiesto";
    $arreglo[0][1] = $_POST["manifiesto"];
    $arreglo[1][0] = "ot";
    $arreglo[1][1] = $_POST["ot"];

    echo $this->makeHttpRequest('POST', "consultamanifiestoot", $arreglo);
  }


  public function actDeclaracionCarga()
  {

    $arreglo = array();
    $arreglo[0][0] = "ot";
    $arreglo[0][1] = $_POST["ot"];
    $arreglo[1][0] = "manifiesto";
    $arreglo[1][1] = $_POST["manifiesto"];
    $arreglo[2][0] = "cliente";
    $arreglo[2][1] = $_POST["cliente"];
    $arreglo[3][0] = "tipo";
    $arreglo[3][1] = $_POST["tipo"];
    $arreglo[4][0] = "unidades";
    $arreglo[4][1] = $_POST["unidades"];


    echo $this->makeHttpRequest('POST', "actdeclaracioncarga", $arreglo);
  }
  public function obtdeclarados()
  {
    $arreglo = array();
    $arreglo[0][0] = "ot";
    $arreglo[0][1] = $_POST["ot"];
    $arreglo[1][0] = "manifiesto";
    $arreglo[1][1] = $_POST["manifiesto"];
    echo $this->makeHttpRequest('POST', "obtdeclarados", $arreglo);
  }
  public function actdeclarados()
  {
    $arreglo = array();
    $arreglo[0][0] = "id";
    $arreglo[0][1] = $_POST["id"];
    $arreglo[1][0] = "unidades";
    $arreglo[1][1] = $_POST["unidades"];
    echo $this->makeHttpRequest('POST', "actdeclarados", $arreglo);
  }

  public function contarInstructivosPorOT()
  {
    $otId = $_POST['otId'];
    echo $this->makeHttpRequest('POST', "contarInstructivosPorOT", ["otId" => $otId]);
  }
}

if (isset($_POST["obtdeclarados"])) {

  $ordenTrabajo = new AjaxOrdenTrabajo();
  $ordenTrabajo->obtdeclarados();
}
if (isset($_POST["actdeclarados"])) {

  $ordenTrabajo = new AjaxOrdenTrabajo();
  $ordenTrabajo->actdeclarados();
}
if (isset($_POST["actDeclaracionCarga"])) {

  $ordenTrabajo = new AjaxOrdenTrabajo();
  $ordenTrabajo->actDeclaracionCarga();
}
/*=============================================

=============================================*/
if (isset($_POST["eliminarOrdenTrabajoDet"])) {

  $ordenTrabajo = new AjaxOrdenTrabajo();
  $ordenTrabajo->eliminarOrdenTrabajoDet();
}
/*=============================================

=============================================*/
if (isset($_POST["modManifiesto"])) {

  $ordenTrabajo = new AjaxOrdenTrabajo();
  $ordenTrabajo->modManifiesto();
}
/*=============================================
NUEVO OT
=============================================*/
if (isset($_POST["nuevoOrdenTrabajo"])) {

  $ordenTrabajo = new AjaxOrdenTrabajo();
  $ordenTrabajo->nuevoOrdenTrabajo();
}

/*===============================================
NUEVO DET=> PUERTO DESTINO/EMBARQUE & COMPANIA
=================================================*/
if (isset($_POST["nuevoOrdenTrabajoDet"])) {

  $ordenTrabajo = new AjaxOrdenTrabajo();
  $ordenTrabajo->nuevoOrdenTrabajoDet();
}

/*=============================================
OBTENER
=============================================*/

if (isset($_POST["obtenerOrdenTrabajo"])) {

  $ordenTrabajo = new AjaxOrdenTrabajo();
  $ordenTrabajo->ajaxObtenerOrdenTrabajo();
}

/*=============================================
OBTENER INTR
=============================================*/

if (isset($_POST["obtenerInstructivosOT"])) {

  $ordenTrabajo = new AjaxOrdenTrabajo();
  $ordenTrabajo->ajaxObtenerInstructivosOT();
}


/*=============================================
ACTUALIZAR
=============================================*/

if (isset($_POST["actOrdenTrabajo"])) {

  $ordenTrabajo = new AjaxOrdenTrabajo();
  $ordenTrabajo->ajaxActOrdenTrabajo();
}

/*=============================================
ELIMINAR
=============================================*/

if (isset($_POST["eliminarOrdenTrabajo"])) {

  $ordenTrabajo = new AjaxOrdenTrabajo();
  $ordenTrabajo->ajaxEliminarOrdenTrabajo();
}

/*=============================================
NUEVO INTRS
=============================================*/

if (isset($_POST["nuevoInstOT"])) {

  $ordenTrabajo = new AjaxOrdenTrabajo();
  $ordenTrabajo->ajaxNuevoInstOT();
}

/*=============================================

=============================================*/

if (isset($_POST["obtordentrabajo"])) {

  $ordenTrabajo = new AjaxOrdenTrabajo();
  $ordenTrabajo->obtordentrabajo();
}
if (isset($_POST["puertosembarque"])) {

  $ordenTrabajo = new AjaxOrdenTrabajo();
  $ordenTrabajo->puertosembarque();
}

if (isset($_POST["puertosdestino"])) {

  $ordenTrabajo = new AjaxOrdenTrabajo();
  $ordenTrabajo->puertosdestino();
}

if (isset($_POST["companiaot"])) {

  $ordenTrabajo = new AjaxOrdenTrabajo();
  $ordenTrabajo->companiaot();
}

if (isset($_POST["avisoZarpe"])) {

  $ordenTrabajo = new AjaxOrdenTrabajo();
  $ordenTrabajo->avisoZarpe();
}


if (isset($_POST["consultamanifiesto"])) {

  $ordenTrabajo = new AjaxOrdenTrabajo();
  $ordenTrabajo->consultamanifiesto();
}
if (isset($_POST["consultamanifiestoot"])) {

  $ordenTrabajo = new AjaxOrdenTrabajo();
  $ordenTrabajo->consultamanifiestoot();
}
