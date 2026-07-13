<?php
session_start();
class AjaxDus{
  
     /*=============================================
  OBTENER ENCABEZADO
	=============================================*/
  public function ajaxObtenerEncabezado(){

    $uno    = $_POST["id"];


    $curl = curl_init();
   //  encabezado totales exportador consignatario   destinoytransporte bultos documentosdetransporte
   // antecedentesfinancieros items showtdus
    curl_setopt_array($curl, array(
    CURLOPT_URL => $_SESSION["rapi"] .  '/encabezado/'.$uno,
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
  OBTENER exportador
	=============================================*/
  public function ajaxObtenerExportador(){

    $uno    = $_POST["id"];


    $curl = curl_init();
   //  encabezado totales exportador consignatario   destinoytransporte bultos documentosdetransporte
   // antecedentesfinancieros items showtdus
    curl_setopt_array($curl, array(
    CURLOPT_URL => $_SESSION["rapi"] .  '/exportador/'.$uno,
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
  OBTENER  consignatario
	=============================================*/
  public function ajaxObtenerConsignatario(){

    $uno    = $_POST["id"];


    $curl = curl_init();
   //  encabezado totales exportador consignatario   destinoytransporte bultos documentosdetransporte
   // antecedentesfinancieros items showtdus
    curl_setopt_array($curl, array(
    CURLOPT_URL => $_SESSION["rapi"] .  '/consignatario/'.$uno,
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
  OBTENER  DESTINO Y TRANSPORTE
	=============================================*/
  public function ajaxObtenerDestinoTransporte(){

    $uno    = $_POST["id"];


    $curl = curl_init();
   //  encabezado totales exportador consignatario   destinoytransporte bultos documentosdetransporte
   // antecedentesfinancieros items showtdus
    curl_setopt_array($curl, array(
    CURLOPT_URL => $_SESSION["rapi"] .  '/destinoytransporte/'.$uno,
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
  OBTENER  BULTOS
	=============================================*/
  public function ajaxObtenerBultos(){

    $uno    = $_POST["id"];


    $curl = curl_init();
   //  encabezado totales exportador consignatario   destinoytransporte bultos documentosdetransporte
   // antecedentesfinancieros items showtdus
    curl_setopt_array($curl, array(
    CURLOPT_URL => $_SESSION["rapi"] .  '/bultos/'.$uno,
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
  OBTENER  BULTOS
	=============================================*/
  public function ajaxObtenerVB(){

    $uno    = $_POST["id"];


    $curl = curl_init();
   //  encabezado totales exportador consignatario   destinoytransporte bultos documentosdetransporte
   // antecedentesfinancieros items showtdus
    curl_setopt_array($curl, array(
    CURLOPT_URL => $_SESSION["rapi"] .  '/vistosbuenosdus/'.$uno,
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

	=============================================*/
  public function ajaxObtenerDocumentosTransporte(){

    $uno    = $_POST["id"];


    $curl = curl_init();
   //  encabezado totales exportador consignatario   destinoytransporte bultos documentosdetransporte
   // antecedentesfinancieros items showtdus
    curl_setopt_array($curl, array(
    CURLOPT_URL => $_SESSION["rapi"] .  '/documentosdetransporte/'.$uno,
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
  OBTENER  antecedentesfinancieros
	=============================================*/
  public function ajaxObtenerAntecedentesFinancieros(){

    $uno    = $_POST["id"];


    $curl = curl_init();
   //  encabezado totales exportador consignatario   destinoytransporte bultos documentosdetransporte
   // antecedentesfinancieros items showtdus
    curl_setopt_array($curl, array(
    CURLOPT_URL => $_SESSION["rapi"] .  '/antecedentesfinancieros/'.$uno,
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
  OBTENER  ITEMS
	=============================================*/
  public function ajaxObtenerItems(){
 
    $uno    = $_POST["id"];

    $curl = curl_init();
    //  encabezado totales exportador consignatario   destinoytransporte bultos documentosdetransporte
    // antecedentesfinancieros items showtdus
    curl_setopt_array($curl, array(
    CURLOPT_URL => $_SESSION["rapi"] .  '/items/'.$uno,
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
  OBTENER  ITEMS
	=============================================*/
  public function ajaxObtenerObsItems(){

    $uno    = $_POST["id"];


    $curl = curl_init();
   //  encabezado totales exportador consignatario   destinoytransporte bultos documentosdetransporte
   // antecedentesfinancieros items showtdus
    curl_setopt_array($curl, array(
    CURLOPT_URL => $_SESSION["rapi"] .  '/obsitems/'.$uno,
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
  PRIMER ENVIO
	=============================================*/
public function ajaxPrimerEnvio(){

  $interno        = $_POST["interno"];
  $instructivo    = $_POST["instructivo"];

  $curl = curl_init();

  curl_setopt_array($curl, array(
    CURLOPT_URL => $_SESSION["rapi"] . '/tdusf/',
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_ENCODING => '',
    CURLOPT_MAXREDIRS => 10,
    CURLOPT_TIMEOUT => 0,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    CURLOPT_CUSTOMREQUEST => 'POST',
    CURLOPT_POSTFIELDS => 'interno=' . $interno . '&instructivo=' . $instructivo,
    CURLOPT_HTTPHEADER => array(
      'Authorization: Bearer ' . $_SESSION["token"]
    ),
  ));

  $response = curl_exec($curl);

  curl_close($curl);
  echo $response;
//  echo json_encode($response);



}
 /*=============================================
  PRIMER ENVIO
	=============================================*/
  public function ajaxObtPrimerEnvio(){

    $uno    = $_POST["id"];


    $curl = curl_init();

    curl_setopt_array($curl, array(
    CURLOPT_URL => $_SESSION["rapi"] .  '/tdus/'.$uno,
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
  //  echo json_encode($response);



  }
public function ajaxPrimerEnvioR(){



  $interno    = $_POST["interno"];
  $ident      = $_POST["ident"];
  $dvd        = $_POST["dvd"];
  $encriptado = $_POST["encriptado"];
  $fecha = $_POST["fecha"];
  $instructivo = $_POST["instructivo"];



  $curl = curl_init();

    curl_setopt_array($curl, array(
      CURLOPT_URL => $_SESSION["rapi"] . '/tdus/',
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_ENCODING => '',
      CURLOPT_MAXREDIRS => 10,
      CURLOPT_TIMEOUT => 0,
      CURLOPT_FOLLOWLOCATION => true,
      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
      CURLOPT_CUSTOMREQUEST => 'POST',
      CURLOPT_POSTFIELDS => 'interno=' . $interno . '&ident=' . $ident . '&dvd=' . $dvd . '&encriptado=' . $encriptado . '&fecha=' . $fecha . '&instructivo=' . $instructivo,
      CURLOPT_HTTPHEADER => array(
        'Authorization: Bearer ' . $_SESSION["token"]
      ),
    ));

    $response = curl_exec($curl);

    curl_close($curl);
    echo $response;



}


/*=============================================
  CONSULTA DUS
	=============================================*/
  public function ajaxConsultaDus(){

    $uno    = $_POST["id"];


    $curl = curl_init();

    curl_setopt_array($curl, array(
    CURLOPT_URL => $_SESSION["rapi"] .  '/consultadus/'.$uno,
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
  //  echo json_encode($response);



  }

  /*=============================================
  CONSULTA DUS
	=============================================*/
  public function ajaxConsultaDusleg(){

    $uno    = $_POST["id"];


    $curl = curl_init();

    curl_setopt_array($curl, array(
    CURLOPT_URL => $_SESSION["rapi"] .  '/consultadusleg/'.$uno,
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
  //  echo json_encode($response);



  }

 /*=============================================
  PRIMER ENVIO
	=============================================*/
  public function ajaxCrearRegDus(){


    $uno    = $_POST["ot"];
    $dos    = $_POST["interno"];
    $tres   = $_SESSION["idusuario"];

    $curl = curl_init();

    curl_setopt_array($curl, array(
      CURLOPT_URL => $_SESSION["rapi"] . '/dus/',
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_ENCODING => '',
      CURLOPT_MAXREDIRS => 10,
      CURLOPT_TIMEOUT => 0,
      CURLOPT_FOLLOWLOCATION => true,
      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
      CURLOPT_CUSTOMREQUEST => 'POST',
      CURLOPT_POSTFIELDS => 'ot=' . $uno . '&interno=' . $dos . '&usuario=' . $tres,
      CURLOPT_HTTPHEADER => array(
        'Authorization: Bearer ' . $_SESSION["token"]
      ),
    ));

    $response = curl_exec($curl);

    curl_close($curl);
  //  echo json_encode($response);
  echo $response;

  }

   /*=============================================
  CREAR REG ENCABEZADO
	=============================================*/
  public function ajaxCrearRegEncabezado(){


    $instructivo    = $_POST["instructivo"];
    $numeroDus    = $_POST["numeroDus"];
    $TipoEnvio    = $_POST["TipoEnvio"];
    $CodigoDespachador    = $_POST["CodigoDespachador"];
    $CodigoOficinaAduana    = $_POST["CodigoOficinaAduana"];
    $CodigoTipoOperacion    = $_POST["CodigoTipoOperacion"];
    $IndicaDocumentoParcialDus   = $_POST["IndicaDocumentoParcialDus"];
    $numerointernodepacho    = $_POST["numerointernodepacho"];
    $idusuario  = $_SESSION["idusuario"];

    $curl = curl_init();

    curl_setopt_array($curl, array(
      CURLOPT_URL => $_SESSION["rapi"] . '/dusencabezado/',
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_ENCODING => '',
      CURLOPT_MAXREDIRS => 10,
      CURLOPT_TIMEOUT => 0,
      CURLOPT_FOLLOWLOCATION => true,
      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
      CURLOPT_CUSTOMREQUEST => 'POST',
      CURLOPT_POSTFIELDS => 'numeroDus=' . $numeroDus . '&instructivo=' . $instructivo .  '&TipoEnvio=' . $TipoEnvio . '&CodigoDespachador=' . $CodigoDespachador.'&CodigoOficinaAduana=' . $CodigoOficinaAduana .
      '&CodigoTipoOperacion=' . $CodigoTipoOperacion . '&IndicaDocumentoParcialDus=' . $IndicaDocumentoParcialDus . '&numerointernodepacho=' . $numerointernodepacho . '&idusuario=' . $idusuario,
      CURLOPT_HTTPHEADER => array(
        'Authorization: Bearer ' . $_SESSION["token"]
      ),
    ));

    $response = curl_exec($curl);

    curl_close($curl);
  //  echo json_encode($response);
  echo $response;

  }

     /*=============================================
  ACT REG ENCABEZADO
	=============================================*/
  public function ajaxActRegEncabezado(){


    $numerodus =  $_POST["numerodus"];
    $instructivo =  $_POST["instructivo"];
    $TipoEnvio =  $_POST["TipoEnvio"];
    $CodigoOficinaAduana =  $_POST["CodigoOficinaAduana"];
    $CodigoTipoOperacion =  $_POST["CodigoTipoOperacion"];
    $numerointernodepacho =  $_POST["numerointernodepacho"];
    $numeroparcial =  $_POST["numeroparcial"];
    $totalparcial =  $_POST["totalparcial"];
    $porcentaje =  $_POST["porcentaje"];
    $CodigoDespachador =  $_POST["CodigoDespachador"];
    $IndicaDocumentoParcialDus = $_POST["IndicaDocumentoParcialDus"];
    $id =  $_POST["id"];
    $usuario =  $_SESSION["idusuario"];

    $curl = curl_init();

    curl_setopt_array($curl, array(
      CURLOPT_URL => $_SESSION["rapi"] . "/dusencabezadoact/",
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_ENCODING => '',
      CURLOPT_MAXREDIRS => 10,
      CURLOPT_TIMEOUT => 0,
      CURLOPT_FOLLOWLOCATION => true,
      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
      CURLOPT_CUSTOMREQUEST => 'POST',
      CURLOPT_POSTFIELDS =>'numerodus='. $numerodus.'&instructivo='. $instructivo.'&TipoEnvio='. $TipoEnvio.'&CodigoOficinaAduana='. $CodigoOficinaAduana.'&CodigoTipoOperacion='. $CodigoTipoOperacion.'&numerointernodepacho='. $numerointernodepacho.'&numeroparcial='. $numeroparcial.'&totalparcial='. $totalparcial.'&porcentaje='. $porcentaje.'&CodigoDespachador='. $CodigoDespachador.'&IndicaDocumentoParcialDus='.$IndicaDocumentoParcialDus.'&id='. $id.'&usuario='. $usuario,
      CURLOPT_HTTPHEADER => array(
       'Authorization: Bearer ' . $_SESSION["token"]
  ),
  ));
  $response = curl_exec($curl);
  curl_close($curl);
  echo $response;



  }



   /*=============================================
  CREAR REG EXPORTADOR
	=============================================*/
  public function ajaxCrearRegExportador(){


    $numeroDus    = $_POST["numeroDus"];
    $instructivo  = $_POST["instructivo"];
    $referencia   = $_POST["referencia"];
    $dusExportador    = $_POST["dusExportador"];
    $CodigoTipoDocumentoIdentificacion    = $_POST["CodigoTipoDocumentoIdentificacion"];
    $RutExportador    = $_POST["RutExportador"];
    $NombreExportador    = $_POST["NombreExportador"];
    $ApellidoExportador    = $_POST["ApellidoExportador"];
    $comuna    = $_POST["comuna"];
    $idusuario  = $_SESSION["idusuario"];
    $booking    = $_POST["booking"];
    $nombre     = $_POST["nombre"];


    $curl = curl_init();

    curl_setopt_array($curl, array(
      CURLOPT_URL => $_SESSION["rapi"] . '/dusexportador/',
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_ENCODING => '',
      CURLOPT_MAXREDIRS => 10,
      CURLOPT_TIMEOUT => 0,
      CURLOPT_FOLLOWLOCATION => true,
      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
      CURLOPT_CUSTOMREQUEST => 'POST',
      CURLOPT_POSTFIELDS => 'numeroDus=' . $numeroDus . '&instructivo=' . $instructivo . '&dusExportador=' . $dusExportador . '&CodigoTipoDocumentoIdentificacion=' . $CodigoTipoDocumentoIdentificacion.'&RutExportador=' . $RutExportador .
      '&NombreExportador=' . $NombreExportador . '&ApellidoExportador=' . $ApellidoExportador . '&idusuario=' . $idusuario  . '&comuna=' . $comuna . '&booking=' .$booking . '&nombre=' .$nombre . '&referencia=' .$referencia,
      CURLOPT_HTTPHEADER => array(
        'Authorization: Bearer ' . $_SESSION["token"]
      ),
    ));

    $response = curl_exec($curl);

    curl_close($curl);
  //  echo json_encode($response);
  echo $response;

  }




   /*=============================================
  CREAR REG DOCUMENTO TRANSPORTE
	=============================================*/
  public function ajaxCrearRegDocumentoTransporte(){


    $numeroDus    = $_POST["numeroDus"];
    $instructivo  = $_POST["instructivo"];
    $ot           = $_POST["ot"];
    $puerto       = $_POST["puerto"];


    $curl = curl_init();

    curl_setopt_array($curl, array(
      CURLOPT_URL => $_SESSION["rapi"] . '/dusdocumentot/',
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_ENCODING => '',
      CURLOPT_MAXREDIRS => 10,
      CURLOPT_TIMEOUT => 0,
      CURLOPT_FOLLOWLOCATION => true,
      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
      CURLOPT_CUSTOMREQUEST => 'POST',
      CURLOPT_POSTFIELDS => 'numeroDus=' . $numeroDus . '&instructivo=' . $instructivo . '&ot=' . $ot . '&puerto=' . $puerto,
      CURLOPT_HTTPHEADER => array(
        'Authorization: Bearer ' . $_SESSION["token"]
      ),
    ));

    $response = curl_exec($curl);

    curl_close($curl);
  //  echo json_encode($response);
  echo $response;

  }


     /*=============================================
  ACTUALIZAR REG EXPORTADOR
	=============================================*/
  public function ajaxActRegExportador(){


    $numeroDus    = $_POST["numeroDus"];
    $instructivo    = $_POST["instructivo"];
    $dusExportador    = $_POST["dusExportador"];
    $CodigoTipoDocumentoIdentificacion    = $_POST["CodigoTipoDocumentoIdentificacion"];
    $RutExportador    = $_POST["RutExportador"];
    $NombreExportador    = $_POST["NombreExportador"];
    $ApellidoExportador    = $_POST["ApellidoExportador"];
    $comuna    = $_POST["comuna"];
    $nombre    = $_POST["nombrecorto"];
    $booking   = $_POST["booking"];
    $codigoAgente   = $_POST["codigoAgente"];
    $descripcionAgente   = $_POST["descripcionAgente"];
    $idAgente   = $_POST["idAgente"];
    $idusuario  = $_SESSION["idusuario"];
    $referencia  = $_POST["Referencia"];


    $curl = curl_init();

    curl_setopt_array($curl, array(
      CURLOPT_URL => $_SESSION["rapi"] . '/dusexportadoract/',
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_ENCODING => '',
      CURLOPT_MAXREDIRS => 10,
      CURLOPT_TIMEOUT => 0,
      CURLOPT_FOLLOWLOCATION => true,
      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
      CURLOPT_CUSTOMREQUEST => 'POST',
      CURLOPT_POSTFIELDS => 'numeroDus=' . $numeroDus . '&instructivo=' . $instructivo . '&dusExportador=' . $dusExportador . '&CodigoTipoDocumentoIdentificacion=' . $CodigoTipoDocumentoIdentificacion.'&RutExportador=' . $RutExportador .
      '&NombreExportador=' . $NombreExportador . '&ApellidoExportador=' . $ApellidoExportador . '&idusuario=' . $idusuario  . '&comuna=' . $comuna . '&nombre=' . $nombre . '&booking=' . $booking
      . '&codigoAgente=' . $codigoAgente . '&descripcionAgente=' . $descripcionAgente . '&idAgente=' . $idAgente . '&referencia22=' . $referencia,
      CURLOPT_HTTPHEADER => array(
        'Authorization: Bearer ' . $_SESSION["token"]
      ),
    ));

    $response = curl_exec($curl);

    curl_close($curl);
  //  echo json_encode($response);
  echo $response;

  }

  public function ajaxActVistosBuenos(){


    $numeroDus    = $_POST["numeroDus"];
    $instructivo    = $_POST["instructivo"];
    $secuenciavistobueno    = $_POST["secuenciavistobueno"];
    $codigovistobueno    = $_POST["codigovistobueno"];
    $resolucionvistobueno    = $_POST["resolucionvistobueno"];
    $glosavistobueno    = $_POST["glosavistobueno"];
    $serievistobueno    = $_POST["serievistobueno"];
    $fechavistobueno    = $_POST["fechavistobueno"];


    $idusuario  = $_SESSION["idusuario"];



    $curl = curl_init();

    curl_setopt_array($curl, array(
      CURLOPT_URL => $_SESSION["rapi"] . '/dusvistobuenoact/',
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_ENCODING => '',
      CURLOPT_MAXREDIRS => 10,
      CURLOPT_TIMEOUT => 0,
      CURLOPT_FOLLOWLOCATION => true,
      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
      CURLOPT_CUSTOMREQUEST => 'POST',
      CURLOPT_POSTFIELDS => 'numeroDus=' . $numeroDus . '&instructivo=' . $instructivo . '&secuenciavistobueno=' . $secuenciavistobueno . '&codigovistobueno=' . $codigovistobueno.
      '&resolucionvistobueno=' . $resolucionvistobueno . '&glosavistobueno=' . $glosavistobueno . '&serievistobueno=' . $serievistobueno . '&fechavistobueno=' . $fechavistobueno . '&idusuario=' . $idusuario ,
      CURLOPT_HTTPHEADER => array(
        'Authorization: Bearer ' . $_SESSION["token"]
      ),
    ));

    $response = curl_exec($curl);

    curl_close($curl);
  //  echo json_encode($response);
  echo $response;

  }


     /*=============================================
  CREAR REG EXPORTADOR
	=============================================*/
  public function ajaxCrearRegConsignatario(){


    $numeroDus    = $_POST["numeroDus"];
    $instructivo    = $_POST["instructivo"];
    $NombreConsignatario    = $_POST["NombreConsignatario"];



    $curl = curl_init();

    curl_setopt_array($curl, array(
      CURLOPT_URL => $_SESSION["rapi"] . '/dusconsignatario/',
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_ENCODING => '',
      CURLOPT_MAXREDIRS => 10,
      CURLOPT_TIMEOUT => 0,
      CURLOPT_FOLLOWLOCATION => true,
      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
      CURLOPT_CUSTOMREQUEST => 'POST',
      CURLOPT_POSTFIELDS => 'numeroDus=' . $numeroDus . '&instructivo=' . $instructivo . '&NombreConsignatario=' . $NombreConsignatario,
      CURLOPT_HTTPHEADER => array(
        'Authorization: Bearer ' . $_SESSION["token"]
      ),
    ));

    $response = curl_exec($curl);

    curl_close($curl);
  //  echo json_encode($response);
  echo $response;

  }


       /*=============================================
  ACTUALIZAR REG EXPORTADOR
	=============================================*/
  public function ajaxActRegConsignatario(){


    $numeroDus    = $_POST["numeroDus"];
    $instructivo    = $_POST["instructivo"];
    $NombreConsignatario    = $_POST["NombreConsignatario"];



    $curl = curl_init();

    curl_setopt_array($curl, array(
      CURLOPT_URL => $_SESSION["rapi"] . '/dusconsignatarioact/',
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_ENCODING => '',
      CURLOPT_MAXREDIRS => 10,
      CURLOPT_TIMEOUT => 0,
      CURLOPT_FOLLOWLOCATION => true,
      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
      CURLOPT_CUSTOMREQUEST => 'POST',
      CURLOPT_POSTFIELDS => 'numeroDus=' . $numeroDus . '&instructivo=' . $instructivo . '&NombreConsignatario=' . $NombreConsignatario,
      CURLOPT_HTTPHEADER => array(
        'Authorization: Bearer ' . $_SESSION["token"]
      ),
    ));

    $response = curl_exec($curl);

    curl_close($curl);
  //  echo json_encode($response);
  echo $response;

  }

       /*=============================================
  CREAR REG DESTINO TRANSPORTE
	=============================================*/
  public function ajaxCrearRegDestinoTranporte(){


    $numeroDus    = $_POST["numeroDus"];
    $instructivo  = $_POST["instructivo"];
    $puertoembarque = $_POST["puertoembarque"];
    $GlosaPuertoEmbarque51 = $_POST["GlosaPuertoEmbarque51"];
    $dusRegion = $_POST["dusRegion"];
    $dusTipoCarga = $_POST["dusTipoCarga"];
    $dusViaTransporte = $_POST["dusViaTransporte"];
    $CodigoPuertoDeDesembarque51 = $_POST["CodigoPuertoDeDesembarque51"];
    $GlosaPuertoDesembarque51 = $_POST["GlosaPuertoDesembarque51"];
    $CodigoPaisDestino51 = $_POST["CodigoPaisDestino51"];
    $GlosaPaisDestino51 = $_POST["GlosaPaisDestino51"];
    $dusCompaniaTrans = $_POST["dusCompaniaTrans"];

    $CodigoPaisAdquisicion51 = $_POST["CodigoPaisAdquisicion51"];
    $NombreCompaniaTransportadora = $_POST["NombreCompaniaTransportadora"];
    $CodigoPaisCompaniaTransportadora51 = $_POST["CodigoPaisCompaniaTransportadora51"];
    $RUTCompaniaTransportadora = $_POST["RUTCompaniaTransportadora"];
    $EmisorDocumentoTransporte = $_POST["EmisorDocumentoTransporte"];
    $RUTEmisorDocumentoTransporte = $_POST["RUTEmisorDocumentoTransporte"];



    $curl = curl_init();

    curl_setopt_array($curl, array(
      CURLOPT_URL => $_SESSION["rapi"] . '/dusdestinotransporte/',
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_ENCODING => '',
      CURLOPT_MAXREDIRS => 10,
      CURLOPT_TIMEOUT => 0,
      CURLOPT_FOLLOWLOCATION => true,
      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
      CURLOPT_CUSTOMREQUEST => 'POST',
      CURLOPT_POSTFIELDS => 'numeroDus=' . $numeroDus . '&instructivo=' . $instructivo . '&puertoembarque=' . $puertoembarque. '&dusRegion=' . $dusRegion .'&GlosaPuertoEmbarque51=' .$GlosaPuertoEmbarque51 .
                            '&dusTipoCarga=' .$dusTipoCarga . '&dusViaTransporte='. $dusViaTransporte . '&CodigoPuertoDeDesembarque51='.$CodigoPuertoDeDesembarque51 . '&dusCompaniaTrans=' . $dusCompaniaTrans .
                            '&GlosaPuertoDesembarque51=' .$GlosaPuertoDesembarque51 .'&CodigoPaisDestino51='.$CodigoPaisDestino51 . '&GlosaPaisDestino51='  . $GlosaPaisDestino51 .
                            '&CodigoPaisAdquisicion51=' . $CodigoPaisAdquisicion51 . '&NombreCompaniaTransportadora=' . $NombreCompaniaTransportadora . '&CodigoPaisCompaniaTransportadora51=' . $CodigoPaisCompaniaTransportadora51 .
                            '&RUTCompaniaTransportadora='. $RUTCompaniaTransportadora . '&EmisorDocumentoTransporte=' . $EmisorDocumentoTransporte .'&RUTEmisorDocumentoTransporte='.$RUTEmisorDocumentoTransporte,
      CURLOPT_HTTPHEADER => array(
        'Authorization: Bearer ' . $_SESSION["token"]
      ),
    ));

    $response = curl_exec($curl);

    curl_close($curl);
  //  echo json_encode($response);
  echo $response;

  }

         /*=============================================
  ACTUALIZAR REG DESTINO TRANSPORTE
	=============================================*/
  public function ajaxaCTRegDestinoTranporte(){


    $numeroDus    = $_POST["numeroDus"];
    $instructivo  = $_POST["instructivo"];
    $puertoembarque = $_POST["puertoembarque"];
    $GlosaPuertoEmbarque51 = $_POST["GlosaPuertoEmbarque51"];
    $dusRegion = $_POST["dusRegion"];
    $dusTipoCarga = $_POST["dusTipoCarga"];
    $dusViaTransporte = $_POST["dusViaTransporte"];
    $CodigoPuertoDeDesembarque51 = $_POST["CodigoPuertoDeDesembarque51"];
    $GlosaPuertoDesembarque51 = $_POST["GlosaPuertoDesembarque51"];
    $CodigoPaisDestino51 = $_POST["CodigoPaisDestino51"];
    $GlosaPaisDestino51 = $_POST["GlosaPaisDestino51"];

    $CodigoPaisAdquisicion51 = $_POST["CodigoPaisAdquisicion51"];
    $NombreCompaniaTransportadora = $_POST["NombreCompaniaTransportadora"];
    $CodigoPaisCompaniaTransportadora51 = $_POST["CodigoPaisCompaniaTransportadora51"];
    $RUTCompaniaTransportadora = $_POST["RUTCompaniaTransportadora"];
    $EmisorDocumentoTransporte = $_POST["EmisorDocumentoTransporte"];
    $RUTEmisorDocumentoTransporte = $_POST["RUTEmisorDocumentoTransporte"];



    $curl = curl_init();

    curl_setopt_array($curl, array(
      CURLOPT_URL => $_SESSION["rapi"] . '/dusdestinotransporteact/',
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_ENCODING => '',
      CURLOPT_MAXREDIRS => 10,
      CURLOPT_TIMEOUT => 0,
      CURLOPT_FOLLOWLOCATION => true,
      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
      CURLOPT_CUSTOMREQUEST => 'POST',
      CURLOPT_POSTFIELDS => 'numeroDus=' . $numeroDus . '&instructivo=' . $instructivo . '&puertoembarque=' . $puertoembarque. '&dusRegion=' . $dusRegion .'&GlosaPuertoEmbarque51=' .$GlosaPuertoEmbarque51 .
                            '&dusTipoCarga=' .$dusTipoCarga . '&dusViaTransporte='. $dusViaTransporte . '&CodigoPuertoDeDesembarque51='.$CodigoPuertoDeDesembarque51 .
                            '&GlosaPuertoDesembarque51=' .$GlosaPuertoDesembarque51 .'&CodigoPaisDestino51='.$CodigoPaisDestino51 . '&GlosaPaisDestino51='  . $GlosaPaisDestino51 .
                            '&CodigoPaisAdquisicion51=' . $CodigoPaisAdquisicion51 . '&NombreCompaniaTransportadora=' . $NombreCompaniaTransportadora . '&CodigoPaisCompaniaTransportadora51=' . $CodigoPaisCompaniaTransportadora51 .
                            '&RUTCompaniaTransportadora='. $RUTCompaniaTransportadora . '&EmisorDocumentoTransporte=' . $EmisorDocumentoTransporte .'&RUTEmisorDocumentoTransporte='.$RUTEmisorDocumentoTransporte,
      CURLOPT_HTTPHEADER => array(
        'Authorization: Bearer ' . $_SESSION["token"]
      ),
    ));

    $response = curl_exec($curl);

    curl_close($curl);
  //  echo json_encode($response);
  echo $response;

  }


        /*=============================================
  CREAR REG ANTECEDENTES FINANCIEROS

	=============================================*/
  public function ajaxCrearRegAntecedentesFinancieros(){


    $numeroDus    = $_POST["numeroDus"];
    $instructivo  = $_POST["instructivo"];
    $dusMoneda = $_POST["dusMoneda"];
    $ModalidadVenta = $_POST["ModalidadVenta"];
    $ClausulaVentaTransaccion51 = $_POST["ClausulaVentaTransaccion51"];
    $CodigoFormaPago = $_POST["CodigoFormaPago"];
    $ValorClausulaVenta = $_POST["ValorClausulaVenta"];
    $ComisionesEnElExterior = $_POST["ComisionesEnElExterior"];
    $ValorTotalFOB = $_POST["ValorTotalFOB"];




    $curl = curl_init();

    curl_setopt_array($curl, array(
      CURLOPT_URL => $_SESSION["rapi"] . '/dusantecedentesfinancieros/',
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_ENCODING => '',
      CURLOPT_MAXREDIRS => 10,
      CURLOPT_TIMEOUT => 0,
      CURLOPT_FOLLOWLOCATION => true,
      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
      CURLOPT_CUSTOMREQUEST => 'POST',
      CURLOPT_POSTFIELDS => 'numeroDus=' . $numeroDus . '&instructivo=' . $instructivo . '&dusMoneda=' . $dusMoneda . '&ModalidadVenta=' . $ModalidadVenta . '&ClausulaVentaTransaccion51=' . $ClausulaVentaTransaccion51
                            . '&CodigoFormaPago=' . $CodigoFormaPago . '&ValorClausulaVenta=' . $ValorClausulaVenta . '&ComisionesEnElExterior=' . $ComisionesEnElExterior . '&ValorTotalFOB=' . $ValorTotalFOB ,
      CURLOPT_HTTPHEADER => array(
        'Authorization: Bearer ' . $_SESSION["token"]
      ),
    ));

    $response = curl_exec($curl);

    curl_close($curl);
  //  echo json_encode($response);
  echo $response;

  }

  public function ajaxActAntecedentesFinancieros(){


    $numeroDus    = $_POST["numeroDus"];
    $instructivo    = $_POST["instructivo"];
    $idusuario  = $_SESSION["idusuario"];
    $dusMoneda    = $_POST["dusMoneda"];
    $ModalidadVenta    = $_POST["ModalidadVenta"];
    $ClausulaVentaTransaccion51    = $_POST["ClausulaVentaTransaccion51"];
    $CodigoFormaPago    = $_POST["CodigoFormaPago"];
    $ValorClausulaVenta    = $_POST["ValorClausulaVenta"];
    $ComisionesEnElExterior    = $_POST["ComisionesEnElExterior"];
    $ValorTotalFOB    = $_POST["ValorTotalFOB"];
    $otrosgastosdeducibles   = $_POST["otrosgastosdeducibles"];
    $fechapago   = $_POST["fechapago"];
    $valorliquidoretorno   = $_POST["valorliquidoretorno"];
    $otros = $_POST["otros"];




    $curl = curl_init();

    curl_setopt_array($curl, array(
      CURLOPT_URL => $_SESSION["rapi"] . '/dusantecedentesfinancierosact/',
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_ENCODING => '',
      CURLOPT_MAXREDIRS => 10,
      CURLOPT_TIMEOUT => 0,
      CURLOPT_FOLLOWLOCATION => true,
      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
      CURLOPT_CUSTOMREQUEST => 'POST',
      CURLOPT_POSTFIELDS => 'numeroDus=' . $numeroDus . '&instructivo=' . $instructivo . '&idusuario=' . $idusuario .'&dusMoneda=' .$dusMoneda  .'&fechapago=' .$fechapago . '&valorliquidoretorno=' . $valorliquidoretorno
                              . '&ModalidadVenta=' . $ModalidadVenta  . '&ClausulaVentaTransaccion51=' . $ClausulaVentaTransaccion51
                              . '&CodigoFormaPago=' .$CodigoFormaPago . '&ValorClausulaVenta=' . $ValorClausulaVenta
                              . '&ComisionesEnElExterior=' . $ComisionesEnElExterior . '&ValorTotalFOB=' . $ValorTotalFOB . '&otrosgastosdeducibles=' . $otrosgastosdeducibles . '&otros=' . $otros,
      CURLOPT_HTTPHEADER => array(
        'Authorization: Bearer ' . $_SESSION["token"]
      ),
    ));

    $response = curl_exec($curl);

    curl_close($curl);
  //  echo json_encode($response);
  echo $response;

  }

  /*=============================================
  CREAR REG ITEM
	=============================================*/
  public function ajaxCrearRegItem(){


    $numeroDus    = $_POST["numeroDus"];
    $instructivo  = $_POST["instructivo"];
    $secuencia    = $_POST["secuencia"];
    $codigoarancel    = $_POST["codigoarancel"];
    $codigoaranceludm    = $_POST["codigoaranceludm"];
    $cantidaddemercancias   = $_POST["cantidaddemercancias"];
    $fobunitario    = $_POST["fobunitario"];
    $fobus    = $_POST["fobus"];
    $pesoneto    = $_POST["pesoneto"];
    $pesobrutoitem    = $_POST["pesobrutoitem"];
    $especie    = $_POST["especie"];
    $variedad    = $_POST["variedad"];
    $descriptor    = $_POST["descriptor"];
    $fobcaja    = $_POST["fobcaja"];
    $pesouno    = $_POST["kiloneto"];
    $pesodos    = $_POST["kilobruto"];


    $curl = curl_init();

    curl_setopt_array($curl, array(
      CURLOPT_URL => $_SESSION["rapi"] . '/dusitem/',
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_ENCODING => '',
      CURLOPT_MAXREDIRS => 10,
      CURLOPT_TIMEOUT => 0,
      CURLOPT_FOLLOWLOCATION => true,
      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
      CURLOPT_CUSTOMREQUEST => 'POST',
      CURLOPT_POSTFIELDS => 'numeroDus=' . $fobcaja  .'&kn=' .$pesouno .'&kb=' . $pesodos . '&instructivo=' . $instructivo . '&secuencia=' . $secuencia . '&codigoarancel='.$codigoarancel . '&codigoaranceludm='.
                        $codigoaranceludm . '&cantidaddemercancias=' .$cantidaddemercancias .'&fobunitario=' .$fobunitario .'&fobus='.$fobus .'&pesobrutoitem=' .$pesobrutoitem .'&pesoneto='. $pesoneto
                        .'&especie=' .$especie .'&variedad=' .$variedad .'&descriptor=' .$descriptor .'&fobcaja =' .$fobcaja ,
      CURLOPT_HTTPHEADER => array(
        'Authorization: Bearer ' . $_SESSION["token"]
      ),
    ));

    $response = curl_exec($curl);

    curl_close($curl);
  //  echo json_encode($response);
  echo $response;

  }

    /*=============================================
  CREAR REG ITEM
	=============================================*/
  public function ajaxActRegItem(){


    $numeroDus    = $_POST["numeroDus"];
    $instructivo  = $_POST["instructivo"];
    $secuencia    = $_POST["secuencia"];
    $codigoarancel    = $_POST["codigoarancel"];
    $codigoaranceludm    = $_POST["codigoaranceludm"];
    $cantidaddemercancias   = $_POST["cantidaddemercancias"];
    $fobunitario    = $_POST["fobunitario"];
    $fobus    = $_POST["fobus"];
    $pesobrutoitem    = $_POST["pesobrutoitem"];
    $especie    = $_POST["especie"];
    $variedad    = $_POST["variedad"];


    $curl = curl_init();

    curl_setopt_array($curl, array(
      CURLOPT_URL => $_SESSION["rapi"] . '/dusitem/',
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_ENCODING => '',
      CURLOPT_MAXREDIRS => 10,
      CURLOPT_TIMEOUT => 0,
      CURLOPT_FOLLOWLOCATION => true,
      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
      CURLOPT_CUSTOMREQUEST => 'POST',
      CURLOPT_POSTFIELDS => 'numeroDus=' . $numeroDus . '&instructivo=' . $instructivo . '&secuencia=' . $secuencia . '&codigoarancel='.$codigoarancel . '&codigoaranceludm='.
                        $codigoaranceludm . '&cantidaddemercancias=' .$cantidaddemercancias .'&fobunitario=' .$fobunitario .'&fobus='.$fobus .'&pesobrutoitem=' .$pesobrutoitem
                        .'&especie=' .$especie .'&variedad=' .$variedad,
      CURLOPT_HTTPHEADER => array(
        'Authorization: Bearer ' . $_SESSION["token"]
      ),
    ));

    $response = curl_exec($curl);

    curl_close($curl);
  //  echo json_encode($response);
  echo $response;

  }



    /*=============================================
  CREAR REG ITEM
	=============================================*/
  public function ajaxActRegTotales(){


    $numerodus =  $_POST["numerodus"];
    $instructivo =  $_POST["instructivo"];
    $totalitems =  $_POST["totalitems"];
    $totalbultos =  $_POST["totalbultos"];
    $pesototal =  $_POST["pesototal"];
    $valorfobtotal =  $_POST["valorfobtotal"];
    $segurototal =  $_POST["segurototal"];
    $fletetotal =  $_POST["fletetotal"];
    $valorciftotal =  $_POST["valorciftotal"];
    $obsgenerales =  $_POST["obsgenerales"];
    $id =  $_POST["id"];
    $usuario =  $_SESSION["idusuario"];


    if($obsgenerales==""){$obsgenerales=" ";}

    $curl = curl_init();

    curl_setopt_array($curl, array(
      CURLOPT_URL => $_SESSION["rapi"] . "/dustotalesact/",
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_ENCODING => '',
      CURLOPT_MAXREDIRS => 10,
      CURLOPT_TIMEOUT => 0,
      CURLOPT_FOLLOWLOCATION => true,
      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
      CURLOPT_CUSTOMREQUEST => 'POST',
      CURLOPT_POSTFIELDS =>'numerodus='. $numerodus.'&instructivo='. $instructivo.'&totalitems='. $totalitems.'&totalbultos='. $totalbultos.'&pesototal='. $pesototal.'&valorfobtotal='. $valorfobtotal.'&segurototal='. $segurototal.'&fletetotal='. $fletetotal.'&valorciftotal='. $valorciftotal. '&obsgenerales='. $obsgenerales .'&id='. $id.'&usuario='. $usuario,
      CURLOPT_HTTPHEADER => array(
       'Authorization: Bearer ' . $_SESSION["token"]
  ),
  ));
  $response = curl_exec($curl);
  curl_close($curl);
  echo $response;

  }






    /*=============================================
  CREAR REG ITEM
	=============================================*/
  public function ajaxCrearRegBulto(){


    $numeroDus      = $_POST["numeroDus"];
    $instructivo    = $_POST["instructivo"];
    $secuencia      = $_POST["secuencia"];
    $codigobulto51  = $_POST["codigobulto51"];
    $cantidadbultos = $_POST["cantidadbultos"];
    $subcontinente  = $_POST["subcontinente"];
     $nombre        = $_POST["nombre"];


    $curl = curl_init();

    curl_setopt_array($curl, array(
      CURLOPT_URL => $_SESSION["rapi"] . '/dusbulto/',
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_ENCODING => '',
      CURLOPT_MAXREDIRS => 10,
      CURLOPT_TIMEOUT => 0,
      CURLOPT_FOLLOWLOCATION => true,
      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
      CURLOPT_CUSTOMREQUEST => 'POST',
      CURLOPT_POSTFIELDS => 'numeroDus=' . $numeroDus . '&instructivo=' . $instructivo . '&secuencia=' . $secuencia . '&codigobulto51='.$codigobulto51 . '&cantidadbultos='.
                        $cantidadbultos . '&subcontinente=' .$subcontinente . '&nombre=' . $nombre,
      CURLOPT_HTTPHEADER => array(
        'Authorization: Bearer ' . $_SESSION["token"]
      ),
    ));

    $response = curl_exec($curl);

    curl_close($curl);
  //  echo json_encode($response);
  echo $response;

  }
      /*=============================================
  CREAR REG totales
	=============================================*/
  public function ajaxCrearRegTotales(){


    $numeroDus    = $_POST["numeroDus"];
    $instructivo  = $_POST["instructivo"];
    $totalitems    = $_POST["totalitems"];
    $totalbultos    = $_POST["totalbultos"];
    $pesototal   = $_POST["pesototal"];


    $curl = curl_init();

    curl_setopt_array($curl, array(
      CURLOPT_URL => $_SESSION["rapi"] . '/dustotal/',
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_ENCODING => '',
      CURLOPT_MAXREDIRS => 10,
      CURLOPT_TIMEOUT => 0,
      CURLOPT_FOLLOWLOCATION => true,
      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
      CURLOPT_CUSTOMREQUEST => 'POST',
      CURLOPT_POSTFIELDS => 'numeroDus=' . $numeroDus . '&instructivo=' . $instructivo . '&totalitems=' . $totalitems . '&totalbultos='.$totalbultos . '&pesototal='. $pesototal,
      CURLOPT_HTTPHEADER => array(
        'Authorization: Bearer ' . $_SESSION["token"]
      ),
    ));

    $response = curl_exec($curl);

    curl_close($curl);
  //  echo json_encode($response);
  echo $response;

  }

     /*=============================================
  ELIMINAR INSTRUCTIVO DE EMBARQUE
	=============================================*/
   public function ajaxEliminarInsEmb(){


    $uno   = $_POST["id"];

    $curl = curl_init();

    curl_setopt_array($curl, array(
      CURLOPT_URL => $_SESSION["rapi"] . '/dus/' . $uno,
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
  OBTENER CODIGO DESPACHO AGENTE
	=============================================*/
   public function  ajaxObtCodDespAg(){



          $agente    = $_POST["agente"];

       //   echo  "agente  => " . $agente;
          //obtener numero interno despcho
          $curl = curl_init();

          curl_setopt_array($curl, array(
            CURLOPT_URL => $_SESSION["rapi"] . '/piscinadag',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => 'agente=' . $agente,
            CURLOPT_HTTPHEADER => array(
              'Authorization: Bearer ' . $_SESSION["token"]
            ),
          ));

          $response = curl_exec($curl);


          curl_close($curl);

       // echo json_decode($response, true);
        echo $response;


   }




         /*=============================================
  CREAR VISTO BUENO
	=============================================*/
  public function  ajaxCrearVistosBuenos(){


    $numeroDus    = $_POST["numeroDus"];
    $instructivo  = $_POST["instructivo"];
    $secuenciavistobueno    = $_POST["secuenciavistobueno"];
    $codigovistobueno    = $_POST["codigovistobueno"];
    $resolucionvistobueno   = $_POST["resolucionvistobueno"];
    $glosavistobueno   = $_POST["glosavistobueno"];
    $serievistobueno   = $_POST["serievistobueno"];
    $fechavistobueno   = $_POST["fechavistobueno"];


    $curl = curl_init();

    curl_setopt_array($curl, array(
      CURLOPT_URL => $_SESSION["rapi"] . '/dusvb/',
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_ENCODING => '',
      CURLOPT_MAXREDIRS => 10,
      CURLOPT_TIMEOUT => 0,
      CURLOPT_FOLLOWLOCATION => true,
      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
      CURLOPT_CUSTOMREQUEST => 'POST',
      CURLOPT_POSTFIELDS => 'numeroDus=' . $numeroDus . '&instructivo=' . $instructivo . '&secuenciavistobueno=' . $secuenciavistobueno . '&codigovistobueno='.$codigovistobueno .
                            '&resolucionvistobueno='. $resolucionvistobueno . '&glosavistobueno='. $glosavistobueno . '&serievistobueno='. $serievistobueno . '&fechavistobueno='. $fechavistobueno,
      CURLOPT_HTTPHEADER => array(
        'Authorization: Bearer ' . $_SESSION["token"]
      ),
    ));

    $response = curl_exec($curl);

    curl_close($curl);
  //  echo json_encode($response);
  echo $response;

  }







  public function ajaxEliminarItemBultos(){



    $uno   = $_POST["instructivo"];

    $curl = curl_init();

    curl_setopt_array($curl, array(
      CURLOPT_URL => $_SESSION["rapi"] . '/dusitem/' . $uno,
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
    /*======== NUEVA  Base===============
    =============================================*/
    public function ajaxNewObsItem(){



      $numerodus =  $_POST["numerodus"];
      $instructivo =  $_POST["instructivo"];
      $obs1 =  $_POST["obs1"];
      $valor1 =  $_POST["valor1"];
      $glosa1 =  $_POST["glosa1"];
      $obs2 =  $_POST["obs2"];
      $valor2 =  $_POST["valor2"];
      $glosa2 =  $_POST["glosa2"];
      $obs3 =  $_POST["obs3"];
      $valor3 =  $_POST["valor3"];
      $glosa3 =  $_POST["glosa3"];
      $variedad =  $_POST["variedad"];

      $curl = curl_init();

      curl_setopt_array($curl, array(
        CURLOPT_URL => $_SESSION["rapi"] . '/dusobsitem',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_POSTFIELDS =>'numerodus='. $numerodus.'&instructivo='. $instructivo.'&obs1='. $obs1.'&valor1='. $valor1.'&glosa1='. $glosa1.'&obs2='. $obs2.'&valor2='. $valor2.'&glosa2='. $glosa2.'&obs3='. $obs3.'&valor3='. $valor3.'&glosa3='. $glosa3 .'&variedad='. $variedad.'&usuario='.$_SESSION["idusuario"],
        CURLOPT_HTTPHEADER => array(
         'Authorization: Bearer ' . $_SESSION["token"]
    ),
    ));
    $response = curl_exec($curl);
    curl_close($curl);
    echo $response;

}



    public function ajaxActLegalizacion(){


      $instructivo =  $_POST["instructivo"];

      $curl = curl_init();

      curl_setopt_array($curl, array(
        CURLOPT_URL => $_SESSION["rapi"] . '/duslegalizacion',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_POSTFIELDS =>'instructivo='. $instructivo.'&usuario='.$_SESSION["idusuario"],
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
LEGALIZACION
=============================================*/

if(isset($_POST["actLegalizacion"])){

	$dus = new AjaxDus();
	$dus -> ajaxActLegalizacion();

}


/*=============================================
crear registro ITEM
=============================================*/

if(isset($_POST["crearRegItem"])){

	$dus = new AjaxDus();
	$dus -> ajaxCrearRegItem();

}

if(isset($_POST["actRegItem"])){

	$dus = new AjaxDus();
	$dus -> ajaxActRegItem();

}

if(isset($_POST["actRegTotales"])){

	$dus = new AjaxDus();
	$dus -> ajaxActRegTotales();

}


/*=============================================
crear registro BULTO
=============================================*/

if(isset($_POST["crearRegBulto"])){

	$dus = new AjaxDus();
	$dus -> ajaxCrearRegBulto();

}

/*=============================================
crear VISTO BUENO
=============================================*/

if(isset($_POST["crearVistosBuenos"])){

	$dus = new AjaxDus();
	$dus -> ajaxCrearVistosBuenos();

}

/*=============================================
crear registro totales
=============================================*/

if(isset($_POST["crearRegTotales"])){

	$dus = new AjaxDus();
	$dus -> ajaxCrearRegTotales();

}


/*=============================================
act registro EXPORTADOR
=============================================*/

if(isset($_POST["actRegExportador"])){

	$dus = new AjaxDus();
	$dus -> ajaxActRegExportador();

}
/*=============================================
act registro
=============================================*/

if(isset($_POST["actAntecedentesFinancieros"])){

	$dus = new AjaxDus();
	$dus -> ajaxActAntecedentesFinancieros();

}

/*=============================================
act
=============================================*/

if(isset($_POST["actVistosBuenos"])){

	$dus = new AjaxDus();
	$dus -> ajaxActVistosBuenos();

}

/*=============================================
crear registro ANTECEDENTES FINANCIEROS
=============================================*/

if(isset($_POST["crearRegAntecedentesFinancieros"])){

	$dus = new AjaxDus();
	$dus -> ajaxCrearRegAntecedentesFinancieros();

}

/*=============================================
crear registro DESTINOTRANSPORTE
=============================================*/

if(isset($_POST["crearRegDestinoTranporte"])){

	$dus = new AjaxDus();
	$dus -> ajaxCrearRegDestinoTranporte();

}
/*=============================================
Actalizar registro DESTINOTRANSPORTE
=============================================*/

if(isset($_POST["actRegDestinoTranporte"])){

	$dus = new AjaxDus();
	$dus -> ajaxActRegDestinoTranporte();

}
/*=============================================
crear registro CONSIGNATARIO
=============================================*/

if(isset($_POST["crearRegConsignatario"])){

	$dus = new AjaxDus();
	$dus -> ajaxCrearRegConsignatario();

}
/*=============================================
crear registro CONSIGNATARIO
=============================================*/

if(isset($_POST["actRegConsignatario"])){

	$dus = new AjaxDus();
	$dus -> ajaxActRegConsignatario();

}


/*=============================================
crear registro EXPORTADOR
=============================================*/

if(isset($_POST["crearRegExportador"])){

	$dus = new AjaxDus();
	$dus -> ajaxCrearRegExportador();

}

/*=============================================
crear registro ENCABEZADO
=============================================*/

if(isset($_POST["crearRegEncabezado"])){

	$dus = new AjaxDus();
	$dus -> ajaxCrearRegEncabezado();

}


/*=============================================
crear registro ENCABEZADO
=============================================*/

if(isset($_POST["actRegEncabezado"])){

	$dus = new AjaxDus();
	$dus -> ajaxActRegEncabezado();

}

/*=============================================
crear registro dus
=============================================*/

if(isset($_POST["crearRegDus"])){

	$dus = new AjaxDus();
	$dus -> ajaxCrearRegDus();

}
/*=============================================
OBTENER ENCABEZADO
=============================================*/

if(isset($_POST["obtenerEncabezado"])){

	$dus = new AjaxDus();
	$dus -> ajaxObtenerEncabezado();

}

/*=============================================
OBTENER  EXPORTADOR
=============================================*/

if(isset($_POST["obtenerExportador"])){

	$dus = new AjaxDus();
	$dus -> ajaxObtenerExportador();

}

/*=============================================
OBTENER  CONSIGNATARIO
=============================================*/

if(isset($_POST["obtenerConsignatario"])){

	$dus = new AjaxDus();
	$dus -> ajaxObtenerConsignatario();

}


/*=============================================
OBTENER  DESTINO Y TRANSPORTE
=============================================*/

if(isset($_POST["obtenerDestinoTransporte"])){

	$dus = new AjaxDus();
	$dus -> ajaxObtenerDestinoTransporte();

}
/*=============================================
OBTENER  BULTOS
=============================================*/

if(isset($_POST["obtenerBultos"])){

	$dus = new AjaxDus();
	$dus -> ajaxObtenerBultos();

}

/*=============================================
OBTENER  VB
=============================================*/

if(isset($_POST["obtenerVB"])){

	$dus = new AjaxDus();
	$dus -> ajaxObtenerVB();

}

/*=============================================
OBTENER documentos de transporte
=============================================*/

if(isset($_POST["obtenerDocumentosTransporte"])){

	$dus = new AjaxDus();
	$dus -> ajaxObtenerDocumentosTransporte();

}

/*=============================================
OBTENER antecedentes_financieros
=============================================*/

if(isset($_POST["obtenerAntecedentesFinancieros"])){

	$dus = new AjaxDus();
	$dus -> ajaxObtenerAntecedentesFinancieros();

}

/*=============================================
OBTENER items
=============================================*/

if(isset($_POST["obtenerItems"])){

	$dus = new AjaxDus();
	$dus -> ajaxObtenerItems();

}

/*=============================================
primer envio
=============================================*/

if(isset($_POST["primerEnvio"])){

	$dus = new AjaxDus();
	$dus -> ajaxPrimerEnvio();

}
/*=============================================
primer envio
=============================================*/

if(isset($_POST["primerObtEnvio"])){

	$dus = new AjaxDus();
	$dus -> ajaxObtPrimerEnvio();

}


/*=============================================
primer envio
=============================================*/

if(isset($_POST["primerEnvioR"])){

	$dus = new AjaxDus();
	$dus -> ajaxPrimerEnvioR();

}

/*=============================================
OBTENER CODIGO DESPACHO  AGENTE
=============================================*/

if(isset($_POST["obtCodDespAg"])){

	$dus = new AjaxDus();
	$dus -> ajaxObtCodDespAg();

}


/*=============================================
ELIMINAR INSTRCTIVO EMBARQUE
=============================================*/

if(isset($_POST["eliminarInsEmb"])){

	$dus = new AjaxDus();
	$dus -> ajaxEliminarInsEmb();

}

/*=============================================
ELIMINAR INSTRCTIVO EMBARQUE
=============================================*/

if(isset($_POST["eliminarItemBultos"])){

	$dus = new AjaxDus();
	$dus -> ajaxEliminarItemBultos();

}

/*=============================================
CREAR REG DOCUMENTO DE TRANSPORTE
=============================================*/

if(isset($_POST["CrearRegDocumentoTransporte"])){

	$dus = new AjaxDus();
	$dus -> ajaxCrearRegDocumentoTransporte();

}

/*=============================================
CONSULTA DUS
=============================================*/

if(isset($_POST["consultaDus"])){

	$dus = new AjaxDus();
	$dus -> ajaxConsultaDus();

}

if(isset($_POST["consultaDusleg"])){

	$dus = new AjaxDus();
	$dus -> ajaxConsultaDusleg();

}

/*=============================================
NUEVO REGISTRO OBS ITEM
=============================================*/

if(isset($_POST["newObsItem"])){

	$dus = new AjaxDus();
	$dus -> ajaxNewObsItem();

}

/*=============================================
OBTENER OBS items
=============================================*/

if(isset($_POST["obtenerObsItems"])){

	$dus = new AjaxDus();
	$dus -> ajaxObtenerObsItems();

}
