<?php

require_once "ControladorBase.php";
require_once "modelo/dus.modelo.php";
require_once "Log.php";

// SERVICIO ADUANA
include "servicio_aduana/recibe_dus.php";
include "servicio_aduana/consulta_dus.php";
include "servicio_aduana/servicios_aduana.php";
include "app/Helpers/TextNormalizer.php";


class Dus extends ControladorBase
{

  public function showlegalizacion()
  {


    $dus = ModeloDus::showlegalizacion("dus_items", $id["dusmanifiesto"]);

    if (!empty($dus)) {

      $json = array(

        "status" => 200,
        "detalle" => $dus

      );

      echo json_encode($dus, true);
      return;
    } else {

      $json = array(

        "status" => 404,
        "total_registros" => 0,
        "detalles" => "No hay ningún  registrado=>" . $id["dusmanifiesto"]

      );

      echo json_encode($json, true);

      return;
    }
  }


  public function show($id)
  {
    $dus = ModeloDus::showIns("dus", $id["dus"]);

    if (!empty($dus)) {
      $json = array(
        "status" => 200,
        "detalle" => $dus
      );
      echo json_encode($dus, true);
      return;
    } else {
      $json = array(
        "status" => 404,
        "total_registros" => 0,
        "detalles" => "No hay ningún registrado"
      );
      echo json_encode($json, true);
      return;
    }
  }

  public function create()
  {


    $datos = array(
      "ot" => $_POST["ot"],
      "interno" => $_POST["interno"],
      "usuario" => $_POST["usuario"]
    );


    $fecha = date('Y-m-d H:i:s');
    $datos = array(
      "ot" => $datos["ot"],
      "interno" => $datos["interno"],
      "fecha" => $fecha,
      "usuario" => $datos["usuario"]
    );


    $token = $this->validar_token();
    $antes = "N/A";
    $despues = json_encode($datos);
    $tipo = "Creacion Dus";
    $funcion =  "Nuevo";
    $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);

    $create = ModeloDus::create("dus", $datos);

    $json = array(
      "status" => 200,
      "detalle" => $create
    );

    echo json_encode($json, true);

    return;
  }

  /*=============================================
showencabezado
=============================================*/
  public function showencabezado($id)
  {

    $dus = ModeloDus::showIns("dus_encabezado", $id["encabezado"]);

    if (!empty($dus)) {

      $json = array(
        "status" => 200,
        "detalle" => $dus
      );

      echo json_encode($dus, true);
      return;
    } else {
      $json = array(
        "status" => 404,
        "total_registros" => 0,
        "detalles" => "No hay ningún  registrado"
      );

      echo json_encode($json, true);

      return;
    }
  }

  public function showobservaciones($id)
  {

    $dus = ModeloDus::showobservaciones("dus_comentarios", $id["dusobservaciones"]);
    echo json_encode($dus, true);
    return;
  }

  public function showdeclarados($id)
  {
    $dus = ModeloDus::showIns("dus_declarados", $id["obtdeclarados"]);

    if (!empty($dus)) {

      $json = array("status" => 200, "detalle" => $dus);
      echo json_encode($dus, true);
      return;
    } else {

      $json = array(
        "status" => 404,
        "total_registros" => 0,
        "detalles" => "No hay ningún  registrado"
      );

      echo json_encode($json, true);

      return;
    }
  }

  public function showtemperatura($id)
  {
    $dus = ModeloDus::showIns("dus_temperaturas", $id["obttemperatura"]);

    if (!empty($dus)) {

      $json = array("status" => 200, "detalle" => $dus);
      echo json_encode($dus, true);
      return;
    } else {

      $json = array(
        "status" => 404,
        "total_registros" => 0,
        "detalles" => "No hay ningún  registrado"
      );

      echo json_encode($json, true);

      return;
    }
  }

  public function showtotales($id)
  {

    $dus = ModeloDus::show("dus_totales", $id["totales"]);

    if (!empty($dus)) {

      $json = array("status" => 200, "detalle" => $dus);
      echo json_encode($json, true);
      return;
    } else {

      $json = array("status" => 404, "total_registros" => 0, "detalles" => "No hay ningún  registrado");

      echo json_encode($json, true);

      return;
    }
  }

  /*=============================================
showencabezado
=============================================*/
  public function showexportador($id)
  {



    $dus = ModeloDus::showIns("dus_exportador", $id["exportador"]);

    if (!empty($dus)) {

      $json = array(

        "status" => 200,
        "detalle" => $dus

      );

      echo json_encode($dus, true);
      return;
    } else {

      $json = array(

        "status" => 404,
        "total_registros" => 0,
        "detalles" => "No hay ningún  registrado"

      );

      echo json_encode($json, true);

      return;
    }
  }


  /*=============================================
showencabezado
=============================================*/
  public function showconsignatario($id)
  {



    $dus = ModeloDus::showIns("dus_consignatario", $id["consignatario"]);

    if (!empty($dus)) {

      $json = array(

        "status" => 200,
        "detalle" => $dus

      );

      echo json_encode($dus, true);
      return;
    } else {

      $json = array(

        "status" => 404,
        "total_registros" => 0,
        "detalles" => "No hay ningún  registrado"

      );

      echo json_encode($json, true);

      return;
    }
  }


  /*=============================================
showencabezado
=============================================*/
  public function showdestinoytransporte($id)
  {



    $dus = ModeloDus::showIns("dus_destino_y_transporte", $id["destinoytransporte"]);

    if (!empty($dus)) {

      $json = array(

        "status" => 200,
        "detalle" => $dus

      );

      echo json_encode($dus, true);
      return;
    } else {

      $json = array(

        "status" => 404,
        "total_registros" => 0,
        "detalles" => "No hay ningún  registrado"

      );

      echo json_encode($json, true);

      return;
    }
  }

  /*=============================================
showencabezado
=============================================*/
  public function showbultos($id)
  {



    $dus = ModeloDus::showsIns("dus_bultos", $id["bultos"]);

    if (!empty($dus)) {

      $json = array(

        "status" => 200,
        "detalle" => $dus

      );

      echo json_encode($dus, true);
      return;
    } else {

      $json = array(

        "status" => 404,
        "total_registros" => 0,
        "detalles" => "No hay ningún  registrado"

      );

      echo json_encode($json, true);

      return;
    }
  }

  public function showDusbultos($id)
  {



    $dus = ModeloDus::showsIns("dus_bultos", $id);

    if (!empty($dus)) {

      $json = array(

        "status" => 200,
        "detalle" => $dus

      );

      echo json_encode($dus, true);
      return;
    } else {

      $json = array(

        "status" => 404,
        "total_registros" => 0,
        "detalles" => "No hay ningún  registrado"

      );

      echo json_encode($json, true);

      return;
    }
  }
  /*=============================================
showencabezado
=============================================*/
  public function showdocumentosdetransporte($id)
  {


    $dus = ModeloDus::showInsDoc("dus_documentos_de_transporte", $id["documentosdetransporte"]);

    if (!empty($dus)) {

      $json = array(

        "status" => 200,
        "detalle" => $dus

      );

      echo json_encode($dus, true);
      return;
    } else {

      $json = array(

        "status" => 404,
        "total_registros" => 0,
        "detalles" => "No hay ningún  registrado"

      );

      echo json_encode($json, true);

      return;
    }
  }

  public function showdocumentosdetransportedet($id)
  {


    $dus = ModeloDus::showsIns("dus_documentos_de_transporte", $id["documentosdetransportedet"]);

    if (!empty($dus)) {

      $json = array(

        "status" => 200,
        "detalle" => $dus

      );

      echo json_encode($dus, true);
      return;
    } else {

      $json = array(

        "status" => 404,
        "total_registros" => 0,
        "detalles" => "No hay ningún  registrado"

      );

      echo json_encode($json, true);

      return;
    }
  }
  public function showcontenedor($id)
  {


    $dus = ModeloDus::showsIns("dus_contenedores", $id["contenedor"]);

    if (!empty($dus)) {

      $json = array(

        "status" => 200,
        "detalle" => $dus

      );

      echo json_encode($dus, true);
      return;
    } else {

      $json = array(

        "status" => 404,
        "total_registros" => 0,
        "detalles" => "No hay ningún  registrado"

      );

      echo json_encode($json, true);

      return;
    }
  }
  /*=============================================
showencabezado
=============================================*/
  public function showantecedentesfinancieros($id)
  {



    $dus = ModeloDus::showIns("dus_antecedentes_financieros", $id["antecedentesfinancieros"]);

    if (!empty($dus)) {

      $json = array(

        "status" => 200,
        "detalle" => $dus

      );

      echo json_encode($dus, true);
      return;
    } else {

      $json = array(

        "status" => 404,
        "total_registros" => 0,
        "detalles" => "No hay ningún  registrado"

      );

      echo json_encode($json, true);

      return;
    }
  }

  /*=============================================
showencabezado
=============================================*/
  public function showvb($id)
  {



    $dus = ModeloDus::showIns("dus_vistosbuenos", $id["vb"]);

    if (!empty($dus)) {

      $json = array(

        "status" => 200,
        "detalle" => $dus

      );

      echo json_encode($dus, true);
      return;
    } else {

      $json = array(

        "status" => 404,
        "total_registros" => 0,
        "detalles" => "No hay ningún  registrado"

      );

      echo json_encode($json, true);

      return;
    }
  }

  /*=============================================
showencabezado
=============================================*/
  public function showitems($id)
  {



    $dus = ModeloDus::showIns("dus_items", $id["items"]);

    if (!empty($dus)) {

      $json = array(

        "status" => 200,
        "detalle" => $dus

      );

      echo json_encode($dus, true);
      return;
    } else {

      $json = array(

        "status" => 404,
        "total_registros" => 0,
        "detalles" => "No hay ningún  registrado"

      );

      echo json_encode($json, true);

      return;
    }
  }


  public function showsitems($id)
  {



    $dus = ModeloDus::showsInsItem("dus_items", $id["items"]);

    if (!empty($dus)) {

      $json = array(

        "status" => 200,
        "detalle" => $dus

      );

      echo json_encode($dus, true);
      return;
    } else {

      $json = array(

        "status" => 404,
        "total_registros" => 0,
        "detalles" => "No hay ningún  registrado"

      );

      echo json_encode($json, true);

      return;
    }
  }

  public function showsobsitems($id)
  {



    $dus = ModeloDus::showInsDetobs("dus_item_Observaciones", $id["obsitems"]);

    if (!empty($dus)) {

      $json = array(

        "status" => 200,
        "detalle" => $dus

      );

      echo json_encode($dus, true);
      return;
    } else {

      $json = array(

        "status" => 404,
        "total_registros" => 0,
        "detalles" => "No hay ningún  registrado"

      );

      echo json_encode($json, true);

      return;
    }
  }


  public function showstotales($id)
  {



    $dus = ModeloDus::showIns("dus_totales", $id["totalesd"]);

    if (!empty($dus)) {

      $json = array(

        "status" => 200,
        "detalle" => $dus

      );

      echo json_encode($dus, true);
      return;
    } else {

      $json = array(

        "status" => 404,
        "total_registros" => 0,
        "detalles" => "No hay ningún  registrado"

      );

      echo json_encode($json, true);

      return;
    }
  }


  public function showtdus3($id)
  {


    $dus = ModeloDus::showtdus3("dus_items", $id["tdus3"]);

    if (!empty($dus)) {

      $json = array(

        "status" => 200,
        "detalle" => $dus

      );

      echo json_encode($dus, true);
      return;
    } else {

      $json = array(

        "status" => 404,
        "total_registros" => 0,
        "detalles" => "No hay ningún  registrado=>" . $id["tdus3"]

      );

      echo json_encode($json, true);

      return;
    }
  }

  public function dusmanifiesto($id)
  {

    $dus = ModeloDus::dusmanifiesto("dus_items", $id["dusmanifiesto"]);

    if (!empty($dus)) {

      $json = array(

        "status" => 200,
        "detalle" => $dus

      );

      echo json_encode($dus, true);
      return;
    } else {

      $json = array(

        "status" => 404,
        "total_registros" => 0,
        "detalles" => "No hay ningún  registrado=>" . $id["dusmanifiesto"]

      );

      echo json_encode($json, true);

      return;
    }
  }



  public function showtdus2($id)
  {



    $tipo_envio = "AT";
    $cd_despachador = "B74";
    $numero_interno = $id["tdus2"];

    $time_start = microtime(true);

    $consulta_dus = new ConsultaDUS();
    $xml_consulta = $consulta_dus->obt_xml($tipo_envio, $cd_despachador, $numero_interno);

    $serv2 = new ServiciosAduana();
    $resp = $serv2->consulta_dus($xml_consulta);


    $time_end = microtime(true);
    $execution_time = ($time_end - $time_start);

    /*
    $resp2 += [
        "tipo_envio" => $tipo_envio,
        "cod_despachador" => $cod_despachador,
        "num_interno" => $num_interno,
        "tiempo_proceso" => number_format((float) $execution_time, 10)
    ];
    */

    // header('Content-Type: application/json; charset=utf-8');
    echo json_encode($resp);
    die();

    //** FIN LLAMADAS SERVICIO ADUANA  */

    $dus = ModeloDus::show("dus_items", $id["tdus2"]);

    if (!empty($dus)) {

      $json = array(

        "status" => 200,
        "detalle" => $dus

      );

      echo json_encode($json, true);
      return;
    } else {

      $json = array(

        "status" => 404,
        "total_registros" => 0,
        "detalles" => "No hay ningún  registrado"

      );

      echo json_encode($json, true);

      return;
    }
  }

  // Realizar primer envio 
  public function tdusf()
  {

    $id = $_POST["instructivo"];

    $instructivo = $id;

    //OBTENER TOTALES 
    $auxobsgenerales = "";
    $dustotales = ModeloDus::showInsT("dus_totales", $instructivo);
    if (!empty($dustotales)) {
      $totales = array(
        "TotalItems"            => $dustotales->totalitems,
        "TotalBultos"           => $dustotales->totalbultos,
        "PesoTotalDeclaracion"  => $dustotales->pesototaldeclaracion
      );
      $auxobsgenerales = $dustotales->obsgenerales;
    }


    //OBTENER ENCABEZADO   
    $dusencabezado = ModeloDus::showInsT("dus_encabezado", $instructivo);

    $dusencabezado2 = ModeloDus::showcodigodespachador("agentes_codigosdespacho_detalle", $instructivo);

    $aux_codigodespacho = $dusencabezado2->numero;
    $aux_codigodespacho_indice = $dusencabezado2->idnumero;
    $aux_user = $dusencabezado2->user;
    $aux_pass = $dusencabezado2->pass;

    // $dusencabezado3 = ModeloDus::actcodigodespachado("agentes_codigosdespacho_detalle", $dusencabezado2->idnumero, $instructivo, "2");

    //ACTUALIZAR EL CODIGO DESPACHADOR A USADO
    $dusencabezado3 = ModeloDus::actcodigodespachado("agentes_codigosdespacho_detalle", $dusencabezado->numerointernodedespacho, $instructivo, "2");

    $auxtipooperacion = "";
    //COMENTARIOS PARCIAL QUITAR COMENTARIOS EN CASO DE DUS PARCIAL
    if (!empty($dusencabezado)) {
      $auxtipooperacion = $dusencabezado->codigotipooperacion;
      $encabezado   = array(
        "TipoEnvio"                 => $dusencabezado->tipoenvio,
        "CodigoDespachador"         => $dusencabezado->codigodespachador,
        "CodigoOficinaAduana"       => $dusencabezado->codigooficinaaduana,
        "CodigoTipoOperacion"       => $dusencabezado->codigotipooperacion,
        "NumeroInternoDeDespacho"   => $dusencabezado->numerointernodedespacho,
        // "NumeroInternoDeDespacho"   =>  $aux_codigodespacho,
        //PARCIAL   "IndicaDocumentoParcialDus" => $dusencabezado->indicadocumentoparcialdus,
        //PARCIAL   "CorrelativoParcialidadDus" => $dusencabezado->numeroparcial,
        //PARCIAL   "TotalDocumentosParcialesDus" => $dusencabezado->totalparcial,
        "ObservacionesGenerales" => $auxobsgenerales
      );
    } else {
      echo "no";
    }

    //obtener arreglo exportador
    $dusexportador = ModeloDus::showInsT("dus_exportador", $instructivo);
    if (!empty($dusexportador)) {
      $exportador = array(
        "CodigoTipoDocumentoIdentificacion" => $dusexportador->codigotipodocumentoidentificacion,
        "RutExportador"                     => $dusexportador->rutexportador,
        "NombreExportador"                  => "", // Dejar vacio NombreExportador, solo enviar ApellidoExportador
        "ApellidoExportador"                => substr($dusexportador->nombreexportador, 0, 70),
        "PorcentajeExportador"              => $dusexportador->porcentajeexportador,
        "DireccionExportador"               => $dusexportador->direccionexportador,
        "ComunaExportador"                  => $dusexportador->comunaexportador,
        "EmailExportador"                   => $dusexportador->emailexportador
      );
      //  $auxnombre = $dusexportador->nombre;
      //  $auxbooking= $dusexportador->booking;
    }


    $dusconsignatario = ModeloDus::showInsT("dus_consignatario", $instructivo);
    if (!empty($dusconsignatario)) {
      $consignatario = array(
        "NombreConsignatario" => $dusconsignatario->nombreconsignatario
      );
    }


    //obtener arreglo exportador
    $dusdestinoytransporte = ModeloDus::showInsT("dus_destino_y_transporte", $instructivo);
    if (!empty($dusdestinoytransporte)) {

      if ($auxtipooperacion == "227") {
        $destino_y_transporte = array(
          "CodigoPuertoEmbarque51"                => $dusdestinoytransporte->codigopuertoembarque51,
          "GlosaPuertoEmbarque51"                 => substr($dusdestinoytransporte->glosapuertoembarque51, 0, 20),
          "TipoCarga"                             => $dusdestinoytransporte->tipocarga,
          "ViaTransporte"                         => $dusdestinoytransporte->viatransporte,
          "CodigoPuertoDeDesembarque51"           => $dusdestinoytransporte->codigopuertodedesembarque51,
          "GlosaPuertoDesembarque51"              => substr($dusdestinoytransporte->glosapuertodesembarque51, 0, 20),
          "CodigoPaisDestino51"                   => $dusdestinoytransporte->codigopaisdestino51,
          "GlosaPaisDestino51"                    => $dusdestinoytransporte->glosapaisdestino51,
          "NombreCompaniaTransportadora"          => $dusdestinoytransporte->nombrecompaniatransportadora,
          "CodigoPaisCompaniaTransportadora51"    => $dusdestinoytransporte->codigopaiscompaniatransportadora51,
          "RUTCompaniaTransportadora"             => $dusdestinoytransporte->rutcompaniatransportadora,
          "EmisorDocumentoTransporte"             => $dusdestinoytransporte->emisordocumentotransporte,
          "RUTEmisorDocumentoTransporte"          => $dusdestinoytransporte->rutemisordocumentotransporte
        );
      } elseif ($auxtipooperacion == "211") {

        $destino_y_transporte = array(
          "CodigoPuertoEmbarque51"                => $dusdestinoytransporte->codigopuertoembarque51,
          "GlosaPuertoEmbarque51"                 => substr($dusdestinoytransporte->glosapuertoembarque51, 0, 20),
          "RegionOrigen"                          => $dusdestinoytransporte->regionorigen,
          "TipoCarga"                             => $dusdestinoytransporte->tipocarga,
          "ViaTransporte"                         => $dusdestinoytransporte->viatransporte,
          "NombreCompaniaTransportadora"          => $dusdestinoytransporte->nombrecompaniatransportadora,
          "CodigoPaisCompaniaTransportadora51"    => $dusdestinoytransporte->codigopaiscompaniatransportadora51,
          "RUTCompaniaTransportadora"             => $dusdestinoytransporte->rutcompaniatransportadora,
          "EmisorDocumentoTransporte"             => $dusdestinoytransporte->emisordocumentotransporte,
          "RUTEmisorDocumentoTransporte"          => $dusdestinoytransporte->rutemisordocumentotransporte
        );
      } else {
        $destino_y_transporte = array(
          "CodigoPuertoEmbarque51"                => $dusdestinoytransporte->codigopuertoembarque51,
          "GlosaPuertoEmbarque51"                 => substr($dusdestinoytransporte->glosapuertoembarque51, 0, 20),
          "RegionOrigen"                          => $dusdestinoytransporte->regionorigen,
          "TipoCarga"                             => $dusdestinoytransporte->tipocarga,
          "ViaTransporte"                         => $dusdestinoytransporte->viatransporte,
          "CodigoPuertoDeDesembarque51"           => $dusdestinoytransporte->codigopuertodedesembarque51,
          "GlosaPuertoDesembarque51"              => substr($dusdestinoytransporte->glosapuertodesembarque51, 0, 20),
          "CodigoPaisDestino51"                   => $dusdestinoytransporte->codigopaisdestino51,
          "GlosaPaisDestino51"                    => $dusdestinoytransporte->glosapaisdestino51,
          "CodigoPaisAdquisicion51"               => $dusdestinoytransporte->codigopaisadquisicion51,
          "NombreCompaniaTransportadora"          => $dusdestinoytransporte->nombrecompaniatransportadora,
          "CodigoPaisCompaniaTransportadora51"    => $dusdestinoytransporte->codigopaiscompaniatransportadora51,
          "RUTCompaniaTransportadora"             => $dusdestinoytransporte->rutcompaniatransportadora,
          "EmisorDocumentoTransporte"             => $dusdestinoytransporte->emisordocumentotransporte,
          "RUTEmisorDocumentoTransporte"          => $dusdestinoytransporte->rutemisordocumentotransporte
        );
      }
    }

    //obtener arreglo bultos
    $dusbultos = ModeloDus::showsIns("dus_bultos", $instructivo);

    if (!empty($dusbultos)) {

      $auxestado = 1;
      foreach ($dusbultos as $key => $value) {

        if ($value->codigobulto51 == "80") {
          if ($auxestado == 1) {
            $bultos[] =  array(
              "SecuencialBulto"   => $value->secuencialbulto,
              "CodigoBulto51"     => $value->codigobulto51,
              "CantidadBultos"    => $value->cantidadbultos,
              "IdentificacionBulto"  =>  "Descripcion Bulto",
              "Subcontinente"     => $value->subcontinente
            );

            $auxestado++;
          } else {

            array_push($bultos,  array(
              "SecuencialBulto"   => $value->secuencialbulto,
              "CodigoBulto51"     => $value->codigobulto51,
              "CantidadBultos"    => $value->cantidadbultos,
              "IdentificacionBulto"  =>  "Descripcion Bulto",
              "Subcontinente"     => $value->subcontinente
            ));
          }
        } else {


          if ($auxestado == 1) {

            // si tipo oprecion es 227   se agrega por ser 211
            if ($auxtipooperacion == "227") {

              $bultos[] =  array(
                "SecuencialBulto"   => $value->secuencialbulto,
                "CodigoBulto51"     => $value->codigobulto51,
                "CantidadBultos"    => $value->cantidadbultos,
                "IdentificacionBulto"  =>  $value->nombre,
                "Subcontinente"     => $value->subcontinente
              );
            } elseif ($auxtipooperacion == "211") {
              $bultos[] =  array(
                "SecuencialBulto"   => $value->secuencialbulto,
                "CodigoBulto51"     => $value->codigobulto51,
                "CantidadBultos"    => $value->cantidadbultos,
                "IdentificacionBulto"  =>  $value->nombre
              );
            } else {

              $bultos[] =  array(
                "SecuencialBulto"   => $value->secuencialbulto,
                "CodigoBulto51"     => $value->codigobulto51,
                "CantidadBultos"    => $value->cantidadbultos,
                "Subcontinente"     => $value->subcontinente
              );
            }


            $auxestado++;
          } else {

            array_push($bultos,  array(
              "SecuencialBulto"   => $value->secuencialbulto,
              "CodigoBulto51"     => $value->codigobulto51,
              "CantidadBultos"    => $value->cantidadbultos,
              "Subcontinente"     => $value->subcontinente
            ));
          }
        }
      }
    } else {

      //   echo "no llega bults";
    }



    //obtener arreglo dus_documentos_de_transporte
    $dusdocumentosdetransporte = ModeloDus::showsIns("dus_documentos_de_transporte", $instructivo);

    if (!empty($dusdocumentosdetransporte)) {

      $auxestado = 1;
      foreach ($dusdocumentosdetransporte as $key => $value) {

        if ($value->id == "7") {
          $fecha_actual = date("d/m/Y");
          $nombrenave = "T" .  $fecha_actual;
        } else {
          $nombrenave =   substr($value->nombrenave, 0, 20);
        }

        if ($auxestado == 1) {
          $documentos_de_transporte[] =  array(
            "NombreNave"   => $nombrenave,
            "RutaNumeroDeNave"     => $value->rutanumerodenave
          );

          $auxestado++;
        } else {

          array_push($documentos_de_transporte,  array(
            "NombreNave"   => $value->nombrenave,
            "RutaNumeroDeNave"     => $value->rutanumerodenave
          ));
        }
      }
    } else {

      //    echo "no llega doc transporte ";
    }



    //obtener arreglo antecedentesfinancieros
    $dusantecedentesfinancieros = ModeloDus::showInsTAF("dus_antecedentes_financieros", $instructivo);
    if (!empty($dusantecedentesfinancieros)) {
      if ($CodigoTipoOperacion == "211") {
        $antecedentesfinancieros = array(
          "CodigoMoneda51"                => $dusantecedentesfinancieros->codigomoneda51,
          "ModalidadVenta"                => $dusantecedentesfinancieros->modalidadventa,
          "ClausulaVentaTransaccion51"    => $dusantecedentesfinancieros->clausulaventatransaccion51,
          "CodigoFormaPago"               => $dusantecedentesfinancieros->codigoformapago,
          "ComisionesEnElExterior"        => $dusantecedentesfinancieros->comisionesenelexterior,
          "ValorTotalFOB"                 => $dusantecedentesfinancieros->valft
        );
      } else {
        $antecedentesfinancieros = array(
          "CodigoMoneda51"                => $dusantecedentesfinancieros->codigomoneda51,
          "ModalidadVenta"                => $dusantecedentesfinancieros->modalidadventa,
          "ClausulaVentaTransaccion51"    => $dusantecedentesfinancieros->clausulaventatransaccion51,
          "CodigoFormaPago"               => $dusantecedentesfinancieros->codigoformapago,
          "ValorClausulaVenta"            => $dusantecedentesfinancieros->valorclausulaventa,
          "ComisionesEnElExterior"        => $dusantecedentesfinancieros->comisionesenelexterior,
          "ValorTotalFOB"                 => $dusantecedentesfinancieros->valft
        );
      }
    }

    //  var_dump($antecedentesfinancieros);
    //  return;


    //obtener arreglo dus_item
    $dusitems = ModeloDus::showsIns("dus_items", $instructivo);


    //$itemsobs="no";
    if (!empty($dusitems)) {

      // Arreglo para llevar el conteo de ocurrencias de cada variedad y evitar observaciones repetidas
      $conteoVariedades = array();

      foreach ($dusitems as $key => $value) {

        // OBTENER OBSERVACIONES DEL ITEM
        $itemsobs = null;
        $itemslista = null;
        $auxid = $value->id;
        $auxvariedad  = $value->nombrevariedad;

        // Incrementar el contador para esta variedad específica
        if (!isset($conteoVariedades[$auxvariedad])) {
          $conteoVariedades[$auxvariedad] = 1;
        } else {
          $conteoVariedades[$auxvariedad]++;
        }
        $cantidadvariedadActual = $conteoVariedades[$auxvariedad];

        $dusitemsobs = ModeloDus::showsitemobs("dus_item_Observaciones", $auxvariedad, $instructivo);

        // observaciones agrupadas para variedades repetidas
        $dusitemsobs2 = ModeloDus::showsitemobs2("dus_item_Observaciones", $auxvariedad, $instructivo);

        $auxestado2 = 1;

        if (!empty($dusitemsobs2)) {
          // identifico si existen variedades de igual nombre
          $gruposUnicos = [];
          foreach ($dusitemsobs2 as $keyObs => $value3) {
            $codigo = trim($value3->numero_grupo);
            if (!in_array($codigo, $gruposUnicos)) {
              $gruposUnicos[] = $codigo;
            }
          }

          $totalGrupos = count($gruposUnicos);

          if ($totalGrupos > 1) {
            // SI EXISTEN MULTIPLES GRUPOS PARA LA MISMA VARIEDAD
            foreach ($dusitemsobs2 as $keyObs2 => $value4) {
              if ($value4->numero_grupo == $cantidadvariedadActual) {
                if ($auxestado2 == 1) {
                  $itemsobs[] =  array(
                    "CodigoObservacion" => $value4->codigoobservacion,
                    "ValorObservacion"  => $value4->valorobservacion,
                    "GlosaObservacion"  => $value4->glosaobservacion
                  );
                  $auxestado2++;
                } else {
                  array_push($itemsobs,  array(
                    "CodigoObservacion" => $value4->codigoobservacion,
                    "ValorObservacion"  => $value4->valorobservacion,
                    "GlosaObservacion"  => $value4->glosaobservacion
                  ));
                }
              }
            }
          } else {
            // SI NO EXISTEN MULTIPLES GRUPOS
            if (!empty($dusitemsobs)) {
              foreach ($dusitemsobs as $keyObs3 => $value2) {
                if ($auxestado2 == 1) {
                  $itemsobs[] =  array(
                    "CodigoObservacion" => $value2->codigoobservacion,
                    "ValorObservacion"  => $value2->valorobservacion,
                    "GlosaObservacion"  => $value2->glosaobservacion
                  );
                  $auxestado2++;
                } else {
                  array_push($itemsobs,  array(
                    "CodigoObservacion" => $value2->codigoobservacion,
                    "ValorObservacion"  => $value2->valorobservacion,
                    "GlosaObservacion"  => $value2->glosaobservacion
                  ));
                }
              }
            }
          }
        }


        $itemslista = array(
          "SecuenciaAtributo" => "1",
          "NombreAtributo" => "NOMBRE",
          "ValorAtributo" => substr(\TextNormalizer::normalize($value->descriptor), 0, 70)
        );


        $auxpesobruto =  $value->pesobrutoitem;
        $auxpesobruto = str_pad($auxpesobruto, 12, '0', STR_PAD_LEFT);

        $auxfobus = $value->fobus;
        $auxfobus = str_pad($auxfobus, 12, '0', STR_PAD_LEFT);
        $auxfobunitario = $value->fobunitario;




        $auxfobunitario =  Dus::formatearcampo($auxfobunitario, 16, "0");

        $auxfobus   =  Dus::formatearcampo($auxfobus, 12, "0");

        $auxpesobruto   =  Dus::formatearcampo($auxpesobruto, 12, "0");

        if ($auxestado == 1) {
          $items[] =  array(
            "SecuencialItem" => $value->secuencialitem,
            "CodigoArancel" => $value->codigoarancel,
            "CodigoArancelUDM" => $value->codigoaranceludm,
            "CantidadDeMercancias" =>  $value->pesonetoitem,
            "FobUnitario" => $auxfobunitario,
            "FobUs" => $auxfobus,
            "PesoBrutoItem" => $auxpesobruto,
            "Observaciones" => $itemsobs,
            "ListaDeAtributoProducto" => $itemslista,
          );

          //  $auxestado++;

        } else {

          array_push($items,  array(
            "SecuencialItem" => $value->secuencialitem,
            "CodigoArancel" => $value->codigoarancel,
            "CodigoArancelUDM" => $value->codigoaranceludm,
            "CantidadDeMercancias" => $value->pesonetoitem,
            "FobUnitario" => $auxfobunitario,
            "FobUs" => $value->fobus,
            "PesoBrutoItem" => $value->pesobrutoitem,
            "Observaciones" => $itemsobs,
            "ListaDeAtributoProducto" => $itemslista,
          ));
        }
      }
    } else {

      // echo "no llega items... ";
    }

    //var_dump($items);
    //exit;



    //obtener vistos buenos
    $dusvb = ModeloDus::showsIns("dus_vistosbuenos", $instructivo);

    if (!empty($dusvb)) {

      $auxestado = 1;
      foreach ($dusvb as $key => $value) {


        if ($auxestado == 1) {
          $vb[] = array(
            "SecuencialVistoBueno"  => $value->secuencia,
            "CodigoVistoBueno51"    => $value->codigo,
            "ResolucionVistoBueno"  => $value->resolucion,
            "GlosaVistoBueno51"     => $value->glosa
          );

          $auxestado++;
        } else {

          array_push($vb,  array(
            "SecuencialVistoBueno"  => $value->secuencia,
            "CodigoVistoBueno51"    => $value->codigo,
            "ResolucionVistoBueno"  => $value->resolucion,
            "GlosaVistoBueno51"     => $value->glosa
          ));
        }
      }
    } else {

      //    echo "no llega doc transporte ";
    }
    // si tipo oprecion es 227
    if ($auxtipooperacion == "227") {
      $arreglo_datos = array(
        "Encabezado"                => $encabezado,
        "Totales"                   => $totales,
        "Exportador"                => $exportador,
        "Consignatario"             => $consignatario,
        "DestinoyTransporte"        => $destino_y_transporte,
        "Bultos"                    => $bultos,
        "DocumentosDeTransporte"    => $documentos_de_transporte,
        "Items"                     => $items,
        "VistosBuenos"              => $vb

      );
    } elseif ($auxtipooperacion == "211") {
      $arreglo_datos = array(
        "Encabezado"                => $encabezado,
        "Totales"                   => $totales,
        "Exportador"                => $exportador,
        "DestinoyTransporte"        => $destino_y_transporte,
        "Bultos"                    => $bultos,
        "DocumentosDeTransporte"    => $documentos_de_transporte,
        "AntecedentesFinancieros"   => $antecedentesfinancieros,
        "Items"                     => $items

      );
    } else {
      $arreglo_datos = array(
        "Encabezado"                => $encabezado,
        "Totales"                   => $totales,
        "Exportador"                => $exportador,
        "Consignatario"             => $consignatario,
        "DestinoyTransporte"        => $destino_y_transporte,
        "Bultos"                    => $bultos,
        "DocumentosDeTransporte"    => $documentos_de_transporte,
        "AntecedentesFinancieros"   => $antecedentesfinancieros,
        "Items"                     => $items,
        "VistosBuenos"              => $vb

      );
    }


    $time_start = microtime(true);

    /**  LLAMAMIENTO A LA ADUANA */
    $recibe_dus = new RecibeDUS();
    $xml = $recibe_dus->obt_xml($arreglo_datos);

    // echo $xml;
    // return;

    $serv = new ServiciosAduana();
    $resp = $serv->recibe_dus($xml);



    // hubo un error en comunicacion?
    if ($resp["cd_error"] != 0) {

      header('Content-Type: application/json; charset=utf-8');
      die(json_encode($resp));
    }

    // hubo un error retornado por WS Aduana?
    if ($resp["respuesta"]["codigo"] != 0) {

      header('Content-Type: application/json; charset=utf-8');
      die(json_encode($resp));
    }

    sleep(5);

    //REGISTRO RESPUESTA ADUANA
    //********************** */
    $texto_resp = json_encode($resp);
    $registroaduana = ModeloDus::registroaduana("log_aduana", $id, $texto_resp, "AT-1");
    //********************** */

    echo json_encode($resp);

    return;
  }


  public function tdusfXML()
  {


    $id = $_POST["instructivo"];

    $instructivo = $id;



    //OBTENER ENCABEZADO
    $dusencabezado = ModeloDus::showInsT("dus_encabezado", $instructivo);

    if (!empty($dusencabezado)) {

      $encabezado   = array(
        "TipoEnvio"                 => $dusencabezado->tipoenvio,
        "CodigoDespachador"         => $dusencabezado->codigodespachador,
        "CodigoOficinaAduana"       => $dusencabezado->codigooficinaaduana,
        "CodigoTipoOperacion"       => $dusencabezado->codigotipooperacion,
        "NumeroInternoDeDespacho"   => $dusencabezado->numerointernodedespacho,
        "IndicaDocumentoParcialDus" => $dusencabezado->indicadocumentoparcialdus
      );
    } else {
      echo "no";
    }



    //obtener arreglo totales
    $dustotales = ModeloDus::showInsT("dus_totales", $instructivo);
    if (!empty($dustotales)) {
      $totales = array(
        "TotalItems"            => $dustotales->totalitems,
        "TotalBultos"           => $dustotales->totalbultos,
        "PesoTotalDeclaracion"  => $dustotales->pesototaldeclaracion
      );
    }
    //  var_dump($totales);
    // return;

    //obtener arreglo exportador
    $dusexportador = ModeloDus::showInsT("dus_exportador", $instructivo);
    if (!empty($dusexportador)) {
      $exportador = array(
        "CodigoTipoDocumentoIdentificacion" => $dusexportador->codigotipodocumentoidentificacion,
        "RutExportador"                     => $dusexportador->rutexportador,
        "NombreExportador"                  => "", // Dejar vacio NombreExportador, solo enviar ApellidoExportador
        "ApellidoExportador"                => substr($dusexportador->apellidoexportador, 0, 70),
        "PorcentajeExportador"              => $dusexportador->porcentajeexportador,
        "DireccionExportador"               => $dusexportador->direccionexportador . "," . $dusexportador->emailexportador,
        "ComunaExportador"                  => $dusexportador->comunaexportador,
        "EmailExportador"                   => $dusexportador->emailexportador
      );
      //  $auxnombre = $dusexportador->nombre;
      //  $auxbooking= $dusexportador->booking;
    }




    $dusconsignatario = ModeloDus::showInsT("dus_consignatario", $instructivo);
    if (!empty($dusconsignatario)) {
      $consignatario = array(
        "NombreConsignatario" => $dusconsignatario->nombreconsignatario
      );
    }





    //obtener arreglo exportador
    $dusdestinoytransporte = ModeloDus::showInsT("dus_destino_y_transporte", $instructivo);
    if (!empty($dusdestinoytransporte)) {
      $destino_y_transporte = array(
        "CodigoPuertoEmbarque51"                => $dusdestinoytransporte->codigopuertoembarque51,
        "GlosaPuertoEmbarque51"                 => $dusdestinoytransporte->glosapuertoembarque51,
        "RegionOrigen"                          => $dusdestinoytransporte->regionorigen,
        "TipoCarga"                             => $dusdestinoytransporte->tipocarga,
        "ViaTransporte"                         => $dusdestinoytransporte->viatransporte,
        "CodigoPuertoDeDesembarque51"           => $dusdestinoytransporte->codigopuertodedesembarque51,
        "GlosaPuertoDesembarque51"              => substr($dusdestinoytransporte->glosapuertodesembarque51, 0, 20),
        "CodigoPaisDestino51"                   => $dusdestinoytransporte->codigopaisdestino51,
        "GlosaPaisDestino51"                    => $dusdestinoytransporte->glosapaisdestino51,
        "CodigoPaisAdquisicion51"               => $dusdestinoytransporte->codigopaisadquisicion51,
        "NombreCompaniaTransportadora"          => $dusdestinoytransporte->nombrecompaniatransportadora,
        "CodigoPaisCompaniaTransportadora51"    => $dusdestinoytransporte->codigopaiscompaniatransportadora51,
        "RUTCompaniaTransportadora"             => $dusdestinoytransporte->rutcompaniatransportadora,
        "EmisorDocumentoTransporte"             => $dusdestinoytransporte->emisordocumentotransporte,
        "RUTEmisorDocumentoTransporte"          => $dusdestinoytransporte->rutemisordocumentotransporte
      );
    }





    //obtener arreglo bultos
    $dusbultos = ModeloDus::showsIns("dus_bultos", $instructivo);

    if (!empty($dusbultos)) {

      $auxestado = 1;
      foreach ($dusbultos as $key => $value) {

        if ($value->codigobulto51 == "80") {
          if ($auxestado == 1) {
            $bultos[] =  array(
              "SecuencialBulto"   => $value->secuencialbulto,
              "CodigoBulto51"     => $value->codigobulto51,
              "CantidadBultos"    => $value->cantidadbultos,
              "IdentificacionBulto"  =>  "Descripcion Bulto",
              "Subcontinente"     => $value->subcontinente
            );

            $auxestado++;
          } else {

            array_push($bultos,  array(
              "SecuencialBulto"   => $value->secuencialbulto,
              "CodigoBulto51"     => $value->codigobulto51,
              "CantidadBultos"    => $value->cantidadbultos,
              "IdentificacionBulto"  =>  "Descripcion Bulto",
              "Subcontinente"     => $value->subcontinente
            ));
          }
        } else {


          if ($auxestado == 1) {
            $bultos[] =  array(
              "SecuencialBulto"   => $value->secuencialbulto,
              "CodigoBulto51"     => $value->codigobulto51,
              "CantidadBultos"    => $value->cantidadbultos,
              "Subcontinente"     => $value->subcontinente
            );

            $auxestado++;
          } else {

            array_push($bultos,  array(
              "SecuencialBulto"   => $value->secuencialbulto,
              "CodigoBulto51"     => $value->codigobulto51,
              "CantidadBultos"    => $value->cantidadbultos,
              "Subcontinente"     => $value->subcontinente
            ));
          }
        }
      }
    } else {

      //   echo "no llega bults";
    }



    //obtener arreglo dus_documentos_de_transporte
    $dusdocumentosdetransporte = ModeloDus::showsIns("dus_documentos_de_transporte", $instructivo);

    if (!empty($dusdocumentosdetransporte)) {

      $auxestado = 1;
      foreach ($dusdocumentosdetransporte as $key => $value) {

        if ($value->id == "1") {
          $fecha_actual = date("d/m/Y");
          $nombrenave = "T" .  $fecha_actual;
        } else {
          $nombrenave =  $value->nombrenave;
        }

        if ($auxestado == 1) {
          $documentos_de_transporte[] =  array(
            "NombreNave"   => $nombrenave,
            "RutaNumeroDeNave"     => $value->rutanumerodenave
          );

          $auxestado++;
        } else {

          array_push($documentos_de_transporte,  array(
            "NombreNave"   => $value->nombrenave,
            "RutaNumeroDeNave"     => $value->rutanumerodenave
          ));
        }
      }
    } else {

      //    echo "no llega doc transporte ";
    }



    //obtener arreglo antecedentesfinancieros
    $dusantecedentesfinancieros = ModeloDus::showInsTAF("dus_antecedentes_financieros", $instructivo);
    if (!empty($dusantecedentesfinancieros)) {
      $antecedentesfinancieros = array(
        "CodigoMoneda51"                => $dusantecedentesfinancieros->codigomoneda51,
        "ModalidadVenta"                => $dusantecedentesfinancieros->modalidadventa,
        "ClausulaVentaTransaccion51"    => $dusantecedentesfinancieros->clausulaventatransaccion51,
        "CodigoFormaPago"               => $dusantecedentesfinancieros->codigoformapago,
        "ValorClausulaVenta"            => $dusantecedentesfinancieros->valorclausulaventa,
        "ComisionesEnElExterior"        => $dusantecedentesfinancieros->comisionesenelexterior,
        "ValorTotalFOB"                 => $dusantecedentesfinancieros->valft
      );
    }

    //  var_dump($antecedentesfinancieros);
    //  return;


    //obtener arreglo dus_item
    $dusitems = ModeloDus::showsIns("dus_items", $instructivo);


    //$itemsobs="no";
    if (!empty($dusitems)) {

      $auxestado = 1;
      // Arreglo para llevar el conteo de ocurrencias de cada variedad y evitar observaciones repetidas
      $conteoVariedades = array();

      foreach ($dusitems as $key => $value) {

        // OBTENER OBSERVACIONES DEL ITEM
        $itemsobs = null;
        $itemslista = null;
        $auxid = $value->id;
        $auxvariedad = $value->nombrevariedad;

        // Incrementar el contador para esta variedad específica
        if (!isset($conteoVariedades[$auxvariedad])) {
          $conteoVariedades[$auxvariedad] = 1;
        } else {
          $conteoVariedades[$auxvariedad]++;
        }
        $cantidadvariedadActual = $conteoVariedades[$auxvariedad];

        $dusitemsobs = ModeloDus::showsitemobs("dus_item_Observaciones", $auxvariedad, $instructivo);

        // observaciones agrupadas para variedades repetidas
        $dusitemsobs2 = ModeloDus::showsitemobs2("dus_item_Observaciones", $auxvariedad, $instructivo);

        $auxestado2 = 1;

        if (!empty($dusitemsobs2)) {
          // identifico si existen variedades de igual nombre
          $gruposUnicos = [];
          foreach ($dusitemsobs2 as $keyObs => $value3) {
            $codigo = trim($value3->numero_grupo);
            if (!in_array($codigo, $gruposUnicos)) {
              $gruposUnicos[] = $codigo;
            }
          }

          $totalGrupos = count($gruposUnicos);

          if ($totalGrupos > 1) {
            // SI EXISTEN MULTIPLES GRUPOS PARA LA MISMA VARIEDAD
            foreach ($dusitemsobs2 as $keyObs2 => $value4) {
              if ($value4->numero_grupo == $cantidadvariedadActual) {
                if ($auxestado2 == 1) {
                  $itemsobs[] =  array(
                    "CodigoObservacion" => $value4->codigoobservacion,
                    "ValorObservacion"  => $value4->valorobservacion,
                    "GlosaObservacion"  => $value4->glosaobservacion
                  );
                  $auxestado2++;
                } else {
                  array_push($itemsobs,  array(
                    "CodigoObservacion" => $value4->codigoobservacion,
                    "ValorObservacion"  => $value4->valorobservacion,
                    "GlosaObservacion"  => $value4->glosaobservacion
                  ));
                }
              }
            }
          } else {
            // SI NO EXISTEN MULTIPLES GRUPOS
            if (!empty($dusitemsobs)) {
              foreach ($dusitemsobs as $keyObs3 => $value2) {
                if ($auxestado2 == 1) {
                  $itemsobs[] =  array(
                    "CodigoObservacion" => $value2->codigoobservacion,
                    "ValorObservacion"  => $value2->valorobservacion,
                    "GlosaObservacion"  => $value2->glosaobservacion
                  );
                  $auxestado2++;
                } else {
                  array_push($itemsobs,  array(
                    "CodigoObservacion" => $value2->codigoobservacion,
                    "ValorObservacion"  => $value2->valorobservacion,
                    "GlosaObservacion"  => $value2->glosaobservacion
                  ));
                }
              }
            }
          }
        }







        //OBTENER LISTA ATRIBUTOS

        $auxestado = 1;
        /*        $dusitemlista= ModeloDus::showlista("dus_item_listadeatributoproducto",$auxid, $instructivo );
    if(!empty($dusitemlista)){
     $itemslista = array(
        "SecuenciaAtributo" =>"1",
        "NombreAtributo" => "NOMBRE",
        "ValorAtributo" => $value->descriptor
        );
    }*/

        $itemslista = array(
          "SecuenciaAtributo" => "1",
          "NombreAtributo" => "NOMBRE",
          "ValorAtributo" => substr($value->descriptor, 0, 70)
        );


        $auxpesobruto =  $value->pesobrutoitem;
        $auxpesobruto = str_pad($auxpesobruto, 12, '0', STR_PAD_LEFT);

        $auxfobus = $value->fobus;
        $auxfobus = str_pad($auxfobus, 12, '0', STR_PAD_LEFT);
        $auxfobunitario = $value->fobunitario;




        $auxfobunitario =  Dus::formatearcampo($auxfobunitario, 16, "0");

        $auxfobus   =  Dus::formatearcampofobus($auxfobus, 12, "0");

        $auxpesobruto   =  Dus::formatearcampo($auxpesobruto, 12, "0");

        if ($auxestado == 1) {
          $items[] =  array(
            "SecuencialItem" => $value->secuencialitem,
            "CodigoArancel" => $value->codigoarancel,
            "CodigoArancelUDM" => $value->codigoaranceludm,
            "CantidadDeMercancias" =>  $value->pesonetoitem,
            "FobUnitario" => $auxfobunitario,
            "FobUs" => $auxfobus,
            "PesoBrutoItem" => $auxpesobruto,
            "Observaciones" => $itemsobs,
            "ListaDeAtributoProducto" => $itemslista,
          );

          //  $auxestado++;

        } else {

          array_push($items,  array(
            "SecuencialItem" => $value->secuencialitem,
            "CodigoArancel" => $value->codigoarancel,
            "CodigoArancelUDM" => $value->codigoaranceludm,
            "CantidadDeMercancias" => $value->pesonetoitem,
            "FobUnitario" => $auxfobunitario,
            "FobUs" => $value->fobus,
            "PesoBrutoItem" => $value->pesobrutoitem,
            "Observaciones" => $itemsobs,
            "ListaDeAtributoProducto" => $itemslista,
          ));
        }
      }
    } else {

      // echo "no llega items... ";
    }

    //var_dump($items);
    //exit;



    //obtener vistos buenos
    $dusvb = ModeloDus::showsIns("dus_vistosbuenos", $instructivo);

    if (!empty($dusvb)) {

      $auxestado = 1;
      foreach ($dusvb as $key => $value) {


        if ($auxestado == 1) {
          $vb[] = array(
            "SecuencialVistoBueno"  => $value->secuencia,
            "CodigoVistoBueno51"    => $value->codigo,
            "ResolucionVistoBueno"  => $value->resolucion,
            "GlosaVistoBueno51"     => $value->glosa
          );

          $auxestado++;
        } else {

          array_push($vb,  array(
            "SecuencialVistoBueno"  => $value->secuencia,
            "CodigoVistoBueno51"    => $value->codigo,
            "ResolucionVistoBueno"  => $value->resolucion,
            "GlosaVistoBueno51"     => $value->glosa
          ));
        }
      }
    } else {

      //    echo "no llega doc transporte ";
    }

    if ($CodigoTipoOperacion == "211") {
      $arreglo_datos = array(
        "Encabezado"                => $encabezado,
        "Totales"                   => $totales,
        "Exportador"                => $exportador,
        "DestinoyTransporte"        => $destino_y_transporte,
        "Bultos"                    => $bultos,
        "DocumentosDeTransporte"    => $documentos_de_transporte,
        "AntecedentesFinancieros"   => $antecedentesfinancieros,
        "Items"                     => $items

      );
    } else {
      $arreglo_datos = array(
        "Encabezado"                => $encabezado,
        "Totales"                   => $totales,
        "Exportador"                => $exportador,
        "Consignatario"             => $consignatario,
        "DestinoyTransporte"        => $destino_y_transporte,
        "Bultos"                    => $bultos,
        "DocumentosDeTransporte"    => $documentos_de_transporte,
        "AntecedentesFinancieros"   => $antecedentesfinancieros,
        "Items"                     => $items,
        "VistosBuenos"              => $vb

      );
    }




    $time_start = microtime(true);

    /**  LLAMAMIENTO A LA ADUANA */
    $recibe_dus = new RecibeDUS();
    $xml = $recibe_dus->obt_xml($arreglo_datos);

    $nombre = (string)$xml;
    $aux = json_encode($arreglo_datos);
    // Función para enviar el correo
    $aux = mail("carlos@ruedaweb.cl", "DUS XML", "Detalle : " . $aux);

    echo $xml; // json_encode($arreglo_datos);


    return;
  }


  /*=============================================
CONSULTA DUS
=============================================*/
  // public function consultadus($id)
  // {

  //   $tipo_envio = "AT";
  //   $cd_despachador = "C60";
  //   $numero_interno =  $id["consultadus"];

  //   $auxnuemro =  $numero_interno;
  //   $time_start = microtime(true);

  //   $consulta_dus = new ConsultaDUS();
  //   $xml_consulta = $consulta_dus->obt_xml($tipo_envio, $cd_despachador, $auxnuemro);

  //   $serv2 = new ServiciosAduana();
  //   $resp = $serv2->consulta_dus($xml_consulta);




  //   $time_end = microtime(true);
  //   $execution_time = ($time_end - $time_start);


  //   $time_start = microtime(true);

  //   $consulta_dus = new ConsultaDUS();
  //   $xml_consulta = $consulta_dus->obt_xml($tipo_envio, $cd_despachador, $auxnuemro);

  //   $serv2 = new ServiciosAduana();
  //   $resp = $serv2->consulta_dus($xml_consulta);



  //   //REGISTRO RESPUESTA ADUANA
  //   //********************** */
  //   $texto_resp = json_encode($resp);
  //   $registroaduana = ModeloDus::registroaduana("log_aduana", $auxnuemro, $texto_resp, "AT-2");
  //   //********************** */


  //   $time_end = microtime(true);
  //   $execution_time = ($time_end - $time_start);
  //   echo json_encode($resp);
  //   die();
  // }
  /**
   * Consulta el estado de un DUS en Aduana.
   * 
   * @param array $params Arreglo con la clave 'consultadus' (ID del DUS).
   * @return void
   */
  public function consultadus($params)
  {
    $idDUS = $params["consultadus"];
    $tipoEnvio = "AT";
    $codigoDespachador = "C60"; // Valor estándar configurado

    $consulta = new ConsultaDUS();
    $xml_consulta = $consulta->obt_xml($tipoEnvio, $codigoDespachador, $idDUS);

    $serv = new ServiciosAduana();
    $resp = $serv->consulta_dus($xml_consulta);

    // Registro de respuesta de consulta
    $texto_resp = json_encode($resp);
    ModeloDus::registroaduana("log_aduana", $idDUS, $texto_resp, "AT-2"); // Consulta DUS

    echo json_encode($resp);
  }

  public function consultadusleg($id)
  {


    $tipo_envio = "LEG";
    $cd_despachador = "C60";
    $numero_interno =  $id["consultadusleg"];



    $time_start = microtime(true);

    $consulta_dus = new ConsultaDUS();
    $xml_consulta = $consulta_dus->obt_xml($tipo_envio, $cd_despachador, $numero_interno);

    //echo "=>" .  $xml_consulta;

    //return;

    $serv2 = new ServiciosAduana();
    $resp = $serv2->consulta_dus($xml_consulta);


    $time_end = microtime(true);
    $execution_time = ($time_end - $time_start);

    /*
   $resp2 += [
       "tipo_envio" => $tipo_envio,
       "cod_despachador" => $cod_despachador,
       "num_interno" => $num_interno,
       "tiempo_proceso" => number_format((float) $execution_time, 10)
   ];
   */

    // header('Content-Type: application/json; charset=utf-8');
    echo json_encode($resp);
    die();

    //** FIN LLAMADAS SERVICIO ADUANA  */

    $dus = ModeloDus::show("dus_items", $id["tdus2"]);

    if (!empty($dus)) {

      $json = array(

        "status" => 200,
        "detalle" => $dus

      );

      echo json_encode($json, true);
      return;
    } else {

      $json = array(

        "status" => 404,
        "total_registros" => 0,
        "detalles" => "No hay ningún  registrado"

      );

      echo json_encode($json, true);

      return;
    }
  }

  public function formatearcampo($campo, $largo, $relleno)
  {
    // $campo = substr($campo, 0, 6);

    $ayxfu = explode(".", $campo);

    $auxdetpos = $ayxfu[0];
    $auxlargo1 = strlen($auxdetpos);
    $auxlargo2 = strlen($campo);
    $auxlargo3 = $auxlargo2 - $auxlargo1;
    $auxlargo3 = $auxlargo3 + $largo;
    $respuesta = str_pad($campo, $auxlargo3, $relleno, STR_PAD_LEFT);

    return $respuesta;
  }

  public function formatearcampofobus($campo, $largo, $relleno)
  {
    // $campo = substr($campo, 0, 6);
    //
    $resultadocampo =  number_format(round((float)$campo, 2), 2, '.', '');
    $campo = (string) $resultadocampo;

    $ayxfu = explode(".", $campo);

    $auxdetpos = $ayxfu[0];
    $auxlargo1 = strlen($auxdetpos);
    $auxlargo2 = strlen($campo);
    $auxlargo3 = $auxlargo2 - $auxlargo1;
    $auxlargo3 = $auxlargo3 + $largo;
    $respuesta = str_pad($campo, $auxlargo3, $relleno, STR_PAD_LEFT);

    return $respuesta;
  }


  public function duslegalizacion()
  {

    $id = $_POST["instructivo"];

    $instructivo = $id;


    //obtener arreglo totales
    $dustotales = ModeloDus::showInsT("dus_totales", $instructivo);
    $auxvalorseguro = 0;
    $auxvalortotalfob = 0;
    $auxpesototaldeclaracion = $dustotales->pesototaldeclaracion;
    $montototalcif = $dustotales->valorciftotal;
    if (!empty($dustotales)) {

      $totales = array(
        "TotalItems"            => $dustotales->totalitems,
        "TotalBultos"           => $dustotales->totalbultos,
        "PesoTotalDeclaracion"  => $auxpesototaldeclaracion
      );

      $totales2 = array(
        "TotalItems"            => $dustotales->totalitems,
        "TotalBultos"           => $dustotales->totalbultos,
        "PesoTotalDeclaracion"  => $auxpesototaldeclaracion,
        "ObservacionesGenerales"  => $dustotales->obsgenerales
      );

      $auxvalorseguro = $dustotales->segurototal;
      $auxvalortotalfob = $dustotales->valorfobtotal;
    } else {
      echo "ERROR en Totales ";
    }

    // var_dump($totales);

    //exit;

    //OBTENER ENCABEZADO
    $dusencabezado = ModeloDus::showInsT("dus_encabezado", $instructivo);


    if (!empty($dusencabezado)) {

      $encabezado = array(
        "TipoEnvio"                 => "LEG",
        "CodigoDespachador"         => $dusencabezado->codigodespachador,
        "CodigoOficinaAduana"       => $dusencabezado->codigooficinaaduana,
        "CodigoTipoOperacion"       => $dusencabezado->codigotipooperacion,
        "NumeroInternoDeDespacho"   => $dusencabezado->numerointernodedespacho,
        "CodigoAceptacion"          => $dusencabezado->aduanadespacho,
        "DvCodigoAceptacion"        => $dusencabezado->aduanadv,
        "FechaAceptacion"           => $dusencabezado->aduanafecha,
        "CodigoEncriptadoDus"   => $dusencabezado->aduanaenc,
        "IndicaDocumentoParcialDus" => $dusencabezado->indicadocumentoparcialdus,
        "ObservacionesGenerales" => $totales2["ObservacionesGenerales"]
      );

      $CodigoTipoOperacion =   $dusencabezado->codigotipooperacion;
    } else {
      echo "ERROR Encabezado";
    }


    //obtener arreglo exportador
    $dusexportador = ModeloDus::showInsT("dus_exportador", $instructivo);

    $auxcorreo =  $dusexportador->emailexportador;
    if (!empty($dusexportador)) {
      $exportador = array(
        "CodigoTipoDocumentoIdentificacion" => $dusexportador->codigotipodocumentoidentificacion,
        "RutExportador"                     => $dusexportador->rutexportador,
        "NombreExportador"                  => "",
        "ApellidoExportador"                => $dusexportador->nombreexportador,
        "PorcentajeExportador"              => $dusexportador->porcentajeexportador,
        "DireccionExportador"               => $dusexportador->direccionexportador,
        "ComunaExportador"                  => $dusexportador->comunaexportador,
        "EmailExportador"                   => $dusexportador->emailexportador
      );


      //  $auxnombre = $dusexportador->nombre;
      //  $auxbooking= $dusexportador->booking;
    } else {
      echo "ERROR en exportador";
    }




    $dusconsignatario = ModeloDus::showInsT("dus_consignatario", $instructivo);
    if (!empty($dusconsignatario)) {
      //SOLO TIPO OPERACION 211
      if ($CodigoTipoOperacion == "211") {
        $consignatario = array("NombreConsignatario" => "");
      } else {
        $consignatario = array("NombreConsignatario" => $dusconsignatario->nombreconsignatario);
      }
    } else {
      echo "ERROR en consignatario";
    }

    //obtener arreglo exportador
    $dusdestinoytransporte = ModeloDus::showInsT("dus_destino_y_transporte", $instructivo);
    if (!empty($dusdestinoytransporte)) {

      //SOLO TIPO OPERACION 211

      if ($CodigoTipoOperacion == "211") {
        $auxcodpuerto = "";
        $auxglosapuerto = "";
        $auxcodpaisdestino = "";
        $auxglosapaisdestino = "";
      } else {
        $auxcodpuerto = $dusdestinoytransporte->codigopuertoembarque51;
        $auxglosapuerto = $dusdestinoytransporte->glosapuertoembarque51;
        $auxcodpaisdestino = $dusdestinoytransporte->codigopaisdestino51;
        $auxglosapaisdestino = $dusdestinoytransporte->glosapaisdestino51;
      }

      if ($CodigoTipoOperacion == "211") {
        $destino_y_transporte = array(
          "RegionOrigen"                          => $dusdestinoytransporte->regionorigen,
          "TipoCarga"                             => $dusdestinoytransporte->tipocarga,
          "ViaTransporte"                         => $dusdestinoytransporte->viatransporte,
          "CodigoPuertoDeDesembarque51"           => $dusdestinoytransporte->codigopuertodedesembarque51,
          "GlosaPuertoDesembarque51"              => substr($dusdestinoytransporte->glosapuertodesembarque51, 0, 20),
          "CodigoPaisAdquisicion51"               => $dusdestinoytransporte->codigopaisadquisicion51,
          "NombreCompaniaTransportadora"          => $dusdestinoytransporte->nombrecompaniatransportadora,
          "CodigoPaisCompaniaTransportadora51"    => $dusdestinoytransporte->codigopaiscompaniatransportadora51,
          "RUTCompaniaTransportadora"             => $dusdestinoytransporte->rutcompaniatransportadora,
          "EmisorDocumentoTransporte"             => $dusdestinoytransporte->emisordocumentotransporte,
          "RUTEmisorDocumentoTransporte"          => $dusdestinoytransporte->rutemisordocumentotransporte
        );
      } else {

        $destino_y_transporte = array(
          "CodigoPuertoEmbarque51"                => $auxcodpuerto,
          "GlosaPuertoEmbarque51"                 => $auxglosapuerto,
          "RegionOrigen"                          => $dusdestinoytransporte->regionorigen,
          "TipoCarga"                             => $dusdestinoytransporte->tipocarga,
          "ViaTransporte"                         => $dusdestinoytransporte->viatransporte,
          "CodigoPuertoDeDesembarque51"           => $dusdestinoytransporte->codigopuertodedesembarque51,
          "GlosaPuertoDesembarque51"              => substr($dusdestinoytransporte->glosapuertodesembarque51, 0, 20),
          "CodigoPaisDestino51"                   => $auxcodpaisdestino,
          "GlosaPaisDestino51"                    => $auxglosapaisdestino,
          "CodigoPaisAdquisicion51"               => $dusdestinoytransporte->codigopaisadquisicion51,
          "NombreCompaniaTransportadora"          => $dusdestinoytransporte->nombrecompaniatransportadora,
          "CodigoPaisCompaniaTransportadora51"    => $dusdestinoytransporte->codigopaiscompaniatransportadora51,
          "RUTCompaniaTransportadora"             => $dusdestinoytransporte->rutcompaniatransportadora,
          "EmisorDocumentoTransporte"             => $dusdestinoytransporte->emisordocumentotransporte,
          "RUTEmisorDocumentoTransporte"          => $dusdestinoytransporte->rutemisordocumentotransporte
        );
      }
    } else {
      echo "ERROR en destino y transporte";
    }




    //obtener arreglo bultos
    $dusbultos = ModeloDus::showsIns("dus_bultos", $instructivo);

    if (!empty($dusbultos)) {

      $auxestado = 1;
      foreach ($dusbultos as $key => $value) {


        if ($auxestado == 1) {
          $bultos[] =  array(
            "SecuencialBulto"   => $value->secuencialbulto,
            "CodigoBulto51"     => $value->codigobulto51,
            "CantidadBultos"    => $value->cantidadbultos,
            "IdentificacionBulto"    => $value->nombre,
            "Subcontinente"     => $value->subcontinente
          );

          $auxestado++;
        } else {

          array_push($bultos,  array(
            "SecuencialBulto"   => $value->secuencialbulto,
            "CodigoBulto51"     => $value->codigobulto51,
            "CantidadBultos"    => $value->cantidadbultos,
            "IdentificacionBulto"    => $value->nombre,
            "Subcontinente"     => $value->subcontinente
          ));
        }
      }
    } else {

      echo "ERROR no llega bultos";
    }


    $auxCodigoFormaPago = "";
    //obtener arreglo antecedentesfinancieros
    $dusantecedentesfinancieros = ModeloDus::showInsT("dus_antecedentes_financieros", $instructivo);
    if (!empty($dusantecedentesfinancieros)) {

      if ($CodigoTipoOperacion == "211") {
        $antecedentesfinancieros = array(
          "CodigoMoneda51"                => $dusantecedentesfinancieros->codigomoneda51,
          "ModalidadVenta"                => $dusantecedentesfinancieros->modalidadventa,
          "ClausulaVentaTransaccion51"    => $dusantecedentesfinancieros->clausulaventatransaccion51,
          "CodigoFormaPago"               => $dusantecedentesfinancieros->codigoformapago,
          "ComisionesEnElExterior"        => $dusantecedentesfinancieros->comisionesenelexterior,
          "ValorTotalFOB"                 => $dusantecedentesfinancieros->ValorLiquidoRetorno,
          "ValorFlete"                    => $dusantecedentesfinancieros->ValorFlete,
          "ValorSeguro"                   => $auxvalorseguro,
          "MontoTotalCif"                 => $montototalcif
        );
      } else {
        $antecedentesfinancieros = array(
          "FechaPagoOperacion"            => $dusantecedentesfinancieros->fechapago,
          "CodigoMoneda51"                => $dusantecedentesfinancieros->codigomoneda51,
          "ModalidadVenta"                => $dusantecedentesfinancieros->modalidadventa,
          "ClausulaVentaTransaccion51"    => $dusantecedentesfinancieros->clausulaventatransaccion51,
          "CodigoFormaPago"               => $dusantecedentesfinancieros->codigoformapago,
          "ValorClausulaVenta"            => $dusantecedentesfinancieros->valorclausulaventa,
          "ComisionesEnElExterior"        => $dusantecedentesfinancieros->comisionesenelexterior,
          "OtrosGastosDeducibles"         => $dusantecedentesfinancieros->OtrosGastosDeducibles,
          "ValorLiquidoRetorno"           => $dusantecedentesfinancieros->ValorLiquidoRetorno,
          "ValorTotalFOB"                 => $dusantecedentesfinancieros->ValorLiquidoRetorno,
          "ValorFlete"                    => $dusantecedentesfinancieros->ValorFlete,
          "ValorSeguro"                   => $auxvalorseguro,
          "MontoTotalCif"                 => $montototalcif
        );
      }


      $auxCodigoFormaPago = $dusantecedentesfinancieros->codigoformapago;
    } else {
      echo "ERROR en Antecedentes financieros";
    }


    $auxregsusp = $dusantecedentesfinancieros->regsusp;
    //  var_dump($antecedentesfinancieros);
    //   exit;

    //obtener arreglo dus_item
    $dusitems = ModeloDus::showsIns("dus_items", $instructivo);


    //$itemsobs="no";
    if (!empty($dusitems)) {

      $auxestado = 1;
      // Arreglo para llevar el conteo de ocurrencias de cada variedad y evitar observaciones repetidas
      $conteoVariedades = array();

      foreach ($dusitems as $key => $value) {

        // OBTENER OBSERVACIONES DEL ITEM
        $itemsobs = null;
        $itemslista = null;
        $auxid = $value->id;
        $auxNomvar =  $value->nombrevariedad;

        // Incrementar el contador para esta variedad específica
        if (!isset($conteoVariedades[$auxNomvar])) {
          $conteoVariedades[$auxNomvar] = 1;
        } else {
          $conteoVariedades[$auxNomvar]++;
        }
        $cantidadvariedadActual = $conteoVariedades[$auxNomvar];

        $auxDescriptorItem = $value->descriptor;
        $auxsecuenciaitem =  $value->secuencialitem;
        $dusitemsobs = ModeloDus::showsitemobs("dus_item_Observaciones", $auxNomvar, $instructivo);

        // observaciones agrupadas para variedades repetidas
        $dusitemsobs2 = ModeloDus::showsitemobs2("dus_item_Observaciones", $auxNomvar, $instructivo);

        // SOLUCION VARIEDADES DUPLICADAS
        $auxestado2 = 1;
        if (!empty($dusitemsobs2)) {
          // identifico si existen variedades de igual nombre
          $gruposUnicos = [];
          foreach ($dusitemsobs2 as $keyObs => $value3) {
            $codigo = trim($value3->numero_grupo);
            if (!in_array($codigo, $gruposUnicos)) {
              $gruposUnicos[] = $codigo;
            }
          }

          $totalGrupos = count($gruposUnicos);

          if ($totalGrupos > 1) {
            // SI EXISTEN MULTIPLES GRUPOS PARA LA MISMA VARIEDAD
            foreach ($dusitemsobs2 as $keyObs2 => $value4) {
              if ($value4->numero_grupo == $cantidadvariedadActual) {
                if ($auxestado2 == 1) {
                  if ($value4->codigoobservacion == "61") {
                    $itemsobs[] =  array(
                      "CodigoObservacion" => $value4->codigoobservacion,
                      "GlosaObservacion"  => $value4->glosaobservacion
                    );
                  } else {
                    $itemsobs[] =  array(
                      "CodigoObservacion" => $value4->codigoobservacion,
                      "ValorObservacion"  => $value4->valorobservacion,
                      "GlosaObservacion"  => $value4->glosaobservacion
                    );
                  }
                  $auxestado2++;
                } else {
                  if ($value4->codigoobservacion == "61") {
                    array_push($itemsobs,  array(
                      "CodigoObservacion" => $value4->codigoobservacion,
                      "GlosaObservacion"  => $value4->glosaobservacion
                    ));
                  } else {
                    array_push($itemsobs,  array(
                      "CodigoObservacion" => $value4->codigoobservacion,
                      "ValorObservacion"  => $value4->valorobservacion,
                      "GlosaObservacion"  => $value4->glosaobservacion
                    ));
                  }
                }
              }
            }
          } else {
            // SI NO EXISTEN MULTIPLES GRUPOS (VARIEDAD UNICA O MISMA OBSERVACION)
            if (!empty($dusitemsobs)) {
              foreach ($dusitemsobs as $keyObs3 => $value2) {
                if ($auxestado2 == 1) {
                  if ($value2->codigoobservacion == "61") {
                    $itemsobs[] =  array(
                      "CodigoObservacion" => $value2->codigoobservacion,
                      "GlosaObservacion"  => $value2->glosaobservacion
                    );
                  } else {
                    $itemsobs[] =  array(
                      "CodigoObservacion" => $value2->codigoobservacion,
                      "ValorObservacion"  => $value2->valorobservacion,
                      "GlosaObservacion"  => $value2->glosaobservacion
                    );
                  }
                  $auxestado2++;
                } else {
                  if ($value2->codigoobservacion == "61") {
                    array_push($itemsobs,  array(
                      "CodigoObservacion" => $value2->codigoobservacion,
                      "GlosaObservacion"  => $value2->glosaobservacion
                    ));
                  } else {
                    array_push($itemsobs,  array(
                      "CodigoObservacion" => $value2->codigoobservacion,
                      "ValorObservacion"  => $value2->valorobservacion,
                      "GlosaObservacion"  => $value2->glosaobservacion
                    ));
                  }
                }
              }
            }
          }
        }





        /*
                      if (!empty($dusitemsobs)) {
                        $auxestado2 = 1;
                        foreach ($dusitemsobs as $key => $value2) {

                              if ($value2->codigoobservacion == "61") {
                  
                                      if ($auxestado2 == 1) {
                                            $itemsobs[] =  array(
                                              "CodigoObservacion" => $value2->codigoobservacion,
                                              "GlosaObservacion"  => $value2->glosaobservacion
                                            );

                                            $auxestado2++;
                                      } else {

                                            array_push($itemsobs,  array(
                                              "CodigoObservacion" => $value2->codigoobservacion,
                                              "GlosaObservacion"  => $value2->glosaobservacion
                                            ));
                                      }
                              } else {

                                      if ($auxestado2 == 1) {
                                        $itemsobs[] =  array(
                                          "CodigoObservacion" => $value2->codigoobservacion,
                                          "ValorObservacion"  => $value2->valorobservacion,
                                          "GlosaObservacion"  => $value2->glosaobservacion
                                        );

                                        $auxestado2++;
                                      } else {

                                        array_push($itemsobs,  array(
                                          "CodigoObservacion" => $value2->codigoobservacion,
                                          "ValorObservacion"  => $value2->valorobservacion,
                                          "GlosaObservacion"  => $value2->glosaobservacion
                                        ));
                                      }
                              }
                        }
                    }

                  */



        //OBTENER LISTA ATRIBUTOS

        $auxestado = 1;
        $dusitemlista = ModeloDus::showlistaatrib("dus_item_listadeatributoproducto", $auxsecuenciaitem, $instructivo);


        if (!empty($dusitemlista)) {

          $auxAtribpre =  $auxDescriptorItem;

          //VALIDACION VALOR LARGO  MAXIMO STRING
          if (mb_strlen($auxAtribpre) > 249) {
            $auxAtrib = mb_substr($auxAtribpre, 0, 249);
          } else {
            $auxAtrib = $auxAtribpre;
          }

          $longitudItem = strlen($auxAtrib);
          $arreglo = explode(";", $auxAtrib);



          if ($longitudItem < 70) {

            $itemslista = array(
              "SecuenciaAtributo" => "1",
              "NombreAtributo" => "NOMBRE",
              "ValorAtributo" => $dusitemlista->valoratributo
            );
          }

          if ($longitudItem > 69 && $longitudItem < 101) {

            $primeros70 = substr($auxAtrib, 0, 70);
            $posicionInicial = 69; // Punto de partida 

            $siguientes30 = substr($auxAtrib, $posicionInicial, 30);


            $itemslista[] =  array(
              "SecuenciaAtributo" => "1",
              "NombreAtributo"    => "NOMBRE",
              "ValorAtributo"     => $primeros70
            );
            array_push($itemslista,  array(
              "SecuenciaAtributo" => "2",
              "NombreAtributo"    => "ATRIBUTO 01",
              "ValorAtributo"     => $siguientes30
            ));
          }

          if ($longitudItem > 100 && $longitudItem < 131) {

            $primeros70 = substr($auxAtrib, 0, 70);
            $posicionInicial = 69; // Punto de partida
            $siguientes30_1 = substr($auxAtrib, $posicionInicial, 30);
            $posicionInicial = 99;
            $siguientes30_2 = substr($auxAtrib, $posicionInicial, 30);

            $itemslista = [
              [
                "SecuenciaAtributo" => "1",
                "NombreAtributo" => "NOMBRE",
                "ValorAtributo" => $primeros70
              ],
              [
                "SecuenciaAtributo" => "2",
                "NombreAtributo" => "ATRIBUTO 01",
                "ValorAtributo" => $siguientes30_1
              ],
              [
                "SecuenciaAtributo" => "3",
                "NombreAtributo" => "ATRIBUTO 02",
                "ValorAtributo" => $siguientes30_2
              ]
            ];
          }

          if ($longitudItem > 130 && $longitudItem < 161) {

            $primeros70 = substr($auxAtrib, 0, 69);
            $posicionInicial = 69; // Punto de partida
            $siguientes30_1 = substr($auxAtrib, $posicionInicial, 30);
            $posicionInicial = 99;
            $siguientes30_2 = substr($auxAtrib, $posicionInicial, 30);
            $posicionInicial = 129;
            $siguientes30_3 = substr($auxAtrib, $posicionInicial, 30);

            $itemslista[] = array(
              "SecuenciaAtributo" => "1",
              "NombreAtributo" => "NOMBRE",
              "ValorAtributo" => $primeros70
            );

            array_push($itemslista,  array(
              "SecuenciaAtributo" => "2",
              "NombreAtributo" => "ATRIBUTO 01",
              "ValorAtributo" => $siguientes30_1
            ));

            array_push($itemslista,  array(
              "SecuenciaAtributo" => "3",
              "NombreAtributo" => "ATRIBUTO 02",
              "ValorAtributo" => $siguientes30_2
            ));

            array_push($itemslista,  array(
              "SecuenciaAtributo" => "4",
              "NombreAtributo" => "ATRIBUTO 03",
              "ValorAtributo" => $siguientes30_3
            ));
          }

          if ($longitudItem > 160 && $longitudItem < 191) {

            $primeros70 = substr($auxAtrib, 0, 69);
            $posicionInicial = 69; // Punto de partida
            $siguientes30_1 = substr($auxAtrib, $posicionInicial, 30);
            $posicionInicial = 99;
            $siguientes30_2 = substr($auxAtrib, $posicionInicial, 30);
            $posicionInicial = 129;
            $siguientes30_3 = substr($auxAtrib, $posicionInicial, 30);
            $posicionInicial = 159;
            $siguientes30_4 = substr($auxAtrib, $posicionInicial, 30);

            $itemslista[] = array(
              "SecuenciaAtributo" => "1",
              "NombreAtributo" => "NOMBRE",
              "ValorAtributo" => $primeros70
            );

            array_push($itemslista,  array(
              "SecuenciaAtributo" => "2",
              "NombreAtributo" => "ATRIBUTO 01",
              "ValorAtributo" => $siguientes30_1
            ));

            array_push($itemslista,  array(
              "SecuenciaAtributo" => "3",
              "NombreAtributo" => "ATRIBUTO 02",
              "ValorAtributo" => $siguientes30_2
            ));

            array_push($itemslista,  array(
              "SecuenciaAtributo" => "4",
              "NombreAtributo" => "ATRIBUTO 03",
              "ValorAtributo" => $siguientes30_3
            ));

            array_push($itemslista,  array(
              "SecuenciaAtributo" => "5",
              "NombreAtributo" => "ATRIBUTO 04",
              "ValorAtributo" => $siguientes30_4
            ));
          }

          if ($longitudItem > 190 && $longitudItem < 221) {

            $primeros70 = substr($auxAtrib, 0, 69);
            $posicionInicial = 69; // Punto de partida
            $siguientes30_1 = substr($auxAtrib, $posicionInicial, 30);
            $posicionInicial = 99;
            $siguientes30_2 = substr($auxAtrib, $posicionInicial, 30);
            $posicionInicial = 129;
            $siguientes30_3 = substr($auxAtrib, $posicionInicial, 30);
            $posicionInicial = 159;
            $siguientes30_4 = substr($auxAtrib, $posicionInicial, 30);
            $posicionInicial = 189;
            $siguientes30_5 = substr($auxAtrib, $posicionInicial, 30);

            $itemslista[] = array(
              "SecuenciaAtributo" => "1",
              "NombreAtributo" => "NOMBRE",
              "ValorAtributo" => $primeros70
            );

            array_push($itemslista,  array(
              "SecuenciaAtributo" => "2",
              "NombreAtributo" => "ATRIBUTO 01",
              "ValorAtributo" => $siguientes30_1
            ));

            array_push($itemslista,  array(
              "SecuenciaAtributo" => "3",
              "NombreAtributo" => "ATRIBUTO 02",
              "ValorAtributo" => $siguientes30_2
            ));

            array_push($itemslista,  array(
              "SecuenciaAtributo" => "4",
              "NombreAtributo" => "ATRIBUTO 03",
              "ValorAtributo" => $siguientes30_3
            ));

            array_push($itemslista,  array(
              "SecuenciaAtributo" => "5",
              "NombreAtributo" => "ATRIBUTO 04",
              "ValorAtributo" => $siguientes30_4
            ));

            array_push($itemslista,  array(
              "SecuenciaAtributo" => "6",
              "NombreAtributo" => "ATRIBUTO 05",
              "ValorAtributo" => $siguientes30_5
            ));
          }


          if ($longitudItem > 220 && $longitudItem < 251) {

            $primeros70 = substr($auxAtrib, 0, 69);
            $posicionInicial = 69; // Punto de partida
            $siguientes30_1 = substr($auxAtrib, $posicionInicial, 30);
            $posicionInicial = 99;
            $siguientes30_2 = substr($auxAtrib, $posicionInicial, 30);
            $posicionInicial = 129;
            $siguientes30_3 = substr($auxAtrib, $posicionInicial, 30);
            $posicionInicial = 159;
            $siguientes30_4 = substr($auxAtrib, $posicionInicial, 30);
            $posicionInicial = 189;
            $siguientes30_5 = substr($auxAtrib, $posicionInicial, 30);
            $posicionInicial = 219;
            $siguientes30_6 = substr($auxAtrib, $posicionInicial, 30);

            $itemslista[] = array(
              "SecuenciaAtributo" => "1",
              "NombreAtributo" => "NOMBRE",
              "ValorAtributo" => $primeros70
            );

            array_push($itemslista,  array(
              "SecuenciaAtributo" => "2",
              "NombreAtributo" => "ATRIBUTO 01",
              "ValorAtributo" => $siguientes30_1
            ));

            array_push($itemslista,  array(
              "SecuenciaAtributo" => "3",
              "NombreAtributo" => "ATRIBUTO 02",
              "ValorAtributo" => $siguientes30_2
            ));

            array_push($itemslista,  array(
              "SecuenciaAtributo" => "4",
              "NombreAtributo" => "ATRIBUTO 03",
              "ValorAtributo" => $siguientes30_3
            ));

            array_push($itemslista,  array(
              "SecuenciaAtributo" => "5",
              "NombreAtributo" => "ATRIBUTO 04",
              "ValorAtributo" => $siguientes30_4
            ));

            array_push($itemslista,  array(
              "SecuenciaAtributo" => "6",
              "NombreAtributo" => "ATRIBUTO 05",
              "ValorAtributo" => $siguientes30_5
            ));

            array_push($itemslista,  array(
              "SecuenciaAtributo" => "7",
              "NombreAtributo" => "ATRIBUTO 06",
              "ValorAtributo" => $siguientes30_6
            ));
          }
        }






        // Filtrar observaciones con CodigoObservacion no válido (ej. 0)
        if (!empty($itemsobs)) {
          $filtered_obs = array();
          foreach ($itemsobs as $obs) {
            if (!empty($obs['CodigoObservacion']) && $obs['CodigoObservacion'] != '0') {
              $filtered_obs[] = $obs;
            }
          }
          $itemsobs = $filtered_obs;
        }

        $auxpesobruto =  $value->pesobrutoitem;
        $auxpesobruto = str_pad($auxpesobruto, 12, '0', STR_PAD_LEFT);

        $auxfobus = $value->fobus;
        $auxfobus = str_pad($auxfobus, 12, '0', STR_PAD_LEFT);
        $auxfobunitario = $value->fobunitario;




        $posicionPunto = strpos($auxfobunitario, '.');
        $parteDecimal = substr($auxfobunitario, $posicionPunto + 1, 6);
        $resultado = substr($auxfobunitario, 0, $posicionPunto + 1) . $parteDecimal;


        $auxfobunitario =  Dus::formatearcampo($resultado, 16, "0");

        $auxfobus   =  Dus::formatearcampofobus($auxfobus, 12, "0");

        $auxpesobruto   =  Dus::formatearcampo($auxpesobruto, 12, "0");


        if ($auxestado == 1) {
          $items[] =  array(
            "SecuencialItem" => $value->secuencialitem,
            "CodigoArancel" => $value->codigoarancel,
            "CodigoArancelUDM" => $value->codigoaranceludm,
            "CantidadDeMercancias" =>  $value->pesonetoitem,
            "FobUnitario" => $auxfobunitario,
            "FobUs" => $auxfobus,
            "PesoBrutoItem" => $auxpesobruto,
            "Observaciones" => $itemsobs,
            "ListaDeAtributoProducto" => $itemslista,
          );

          //  $auxestado++;

        } else {

          array_push($items,  array(
            "SecuencialItem" => $value->secuencialitem,
            "CodigoArancel" => $value->codigoarancel,
            "CodigoArancelUDM" => $value->codigoaranceludm,
            "CantidadDeMercancias" => $value->pesonetoitem,
            "FobUnitario" => $auxfobunitario,
            "FobUs" => $value->fobus,
            "PesoBrutoItem" => $value->pesobrutoitem,
            "Observaciones" => $itemsobs,
            "ListaDeAtributoProducto" => $itemslista,
          ));
        }
      }
    } else {

      echo "ERROR no llega items... ";
    }
    //echo "fin items;";
    // return;
    //  var_dump($items);
    //  return;
    //   exit;
    //obtener arreglo totales
    /*
              $dusvb = ModeloDus::showInsT("dus_vistosbuenos", $instructivo);
              if (!empty($dustotales)) {
                $vb[] = array(
                  "SecuencialVistoBueno"  => $dusvb->secuencia,
                  "CodigoVistoBueno51"    => $dusvb->codigo,
                  "ResolucionVistoBueno"  => $dusvb->serie,
                  "FechaResolucionVistoBueno"  => $dusvb->fechavb,
                  "GlosaVistoBueno51"     => $dusvb->glosa
                );
              }
          */
    //obtener arreglo vb

    //obtener arreglo contenedores
    $dusvb = ModeloDus::showsInsVB("dus_vistosbuenos", $instructivo);


    if (!empty($dusvb)) {

      $auxestado = 1;
      foreach ($dusvb as $key => $value) {


        if ($auxestado == 1) {
          $vb[] =  array(
            "SecuencialVistoBueno"  => $value->secuencia,
            "CodigoVistoBueno51"    => $value->codigo,
            "ResolucionVistoBueno"  => $value->serie,
            "FechaResolucionVistoBueno"  => $value->fechavb,
            "GlosaVistoBueno51"     => $value->glosa
          );

          $auxestado++;
        } else {

          array_push($vb,  array(
            "SecuencialVistoBueno"  => $value->secuencia,
            "CodigoVistoBueno51"    => $value->codigo,
            "ResolucionVistoBueno"  => $value->serie,
            "FechaResolucionVistoBueno"  => $value->fechavb,
            "GlosaVistoBueno51"     => $value->glosa
          ));
        }
      }
    } else {
    }




    //obtener arreglo contenedores
    $duscontenedores = ModeloDus::showsIns("dus_contenedores", $instructivo);


    if (!empty($duscontenedores)) {

      $auxestado = 1;
      foreach ($duscontenedores as $key => $value) {


        if ($auxestado == 1) {
          $contenedores[] =  array(
            "SecuencialContenedor"  => $value->secuencia,
            "SiglaContenedor"     => $value->sigla
          );

          $auxestado++;
        } else {

          array_push($contenedores,  array(
            "SecuencialContenedor"  => $value->secuencia,
            "SiglaContenedor"     => $value->sigla
          ));
        }
      }
    } else {

      //  echo "ERROR no llegan contenedores";
    }



    //obtener arreglo dus_documentos_de_transporte
    $dusdocumentosdetransporte = ModeloDus::showsIns("dus_documentos_de_transporte", $instructivo);

    if (!empty($dusdocumentosdetransporte)) {

      $auxestado = 1;
      foreach ($dusdocumentosdetransporte as $key => $value) {


        if ($auxestado == 1) {
          $documentos_de_transporte[] =  array(
            "SecuencialDocTransporte"   => $value->secuencia,
            "NombreNave"   => substr($value->nombrenave, 0, 20),
            "RutaNumeroDeNave"     => $value->rutanumerodenave,
            "NumeroDocumentoTransporte"     => $value->numerodocumento,
            "FechaGeneracionDocumentoTransporte"     => $value->fecha
          );

          $auxestado++;
        } else {

          array_push($documentos_de_transporte,  array(
            "SecuencialDocTransporte"   => $value->secuencia,
            "NombreNave"   => substr($value->nombrenave, 0, 20),
            "RutaNumeroDeNave"     => $value->rutanumerodenave,
            "NumeroDocumentoTransporte"     => $value->numerodocumento,
            "FechaGeneracionDocumentoTransporte"     => $value->fecha
          ));
        }
      }
    } else {

      echo "ERROR no llega doc transporte ";
    }

    //200 - 201 - 202 codigos tipo de operacion en duro esta 200, de agrgaran varios, cambio estructura de codigos forma de pago

    if ($CodigoTipoOperacion == "200") {
      if ($auxCodigoFormaPago == "01") {
        $RegSus = array(
          "PlazoVigenciaRegSusp"  => 210
        );
      } else {
        $RegSus = array(
          "PlazoVigenciaRegSusp"  => 0
        );
      }
    }


    if ($CodigoTipoOperacion == "201") {
      $RegSus = array("PlazoVigenciaRegSusp"  => 0);
    }

    if ($CodigoTipoOperacion == "202") {
      $RegSus = array("PlazoVigenciaRegSusp"  => 0);
    }

    if ($CodigoTipoOperacion == "215") {
      $RegSus = array("PlazoVigenciaRegSusp"  => $auxregsusp);
    }


    if ($auxCodigoFormaPago == "11" || $auxCodigoFormaPago == "32") {

      $arreglo_datos = array(
        "Encabezado"                => $encabezado,
        "Totales"                   => $totales,
        "Exportador"                => $exportador,
        "Consignatario"             => $consignatario,
        "DestinoyTransporte"        => $destino_y_transporte,
        "Bultos"                    => $bultos,
        "Contenedores"              => $contenedores,
        "DocumentosDeTransporte"    => $documentos_de_transporte,
        //"RegimenSuspensivo"         => $RegSus,
        "AntecedentesFinancieros"   => $antecedentesfinancieros,
        "Items"                     => $items,
        "VistosBuenos"              => $vb

      );
    } else {

      if ($CodigoTipoOperacion == "211") {
        $arreglo_datos = array(
          "Encabezado"                => $encabezado,
          "Totales"                   => $totales,
          "Exportador"                => $exportador,
          "Consignatario"             => $consignatario,
          "DestinoyTransporte"        => $destino_y_transporte,
          "Bultos"                    => $bultos,
          "Contenedores"              => $contenedores,
          "DocumentosDeTransporte"    => $documentos_de_transporte,
          "AntecedentesFinancieros"   => $antecedentesfinancieros,
          "Items"                     => $items
        );
      } else {
        $arreglo_datos = array(
          "Encabezado"                => $encabezado,
          "Totales"                   => $totales,
          "Exportador"                => $exportador,
          "Consignatario"             => $consignatario,
          "DestinoyTransporte"        => $destino_y_transporte,
          "Bultos"                    => $bultos,
          "Contenedores"              => $contenedores,
          "DocumentosDeTransporte"    => $documentos_de_transporte,
          "RegimenSuspensivo"         => $RegSus,
          "AntecedentesFinancieros"   => $antecedentesfinancieros,
          "Items"                     => $items,
          "VistosBuenos"              => $vb
        );
      }
    }


    //  var_dump($items);
    //  return;
    //var_dump($arreglo_datos);
    //return;


    $time_start = microtime(true);

    //  var_dump($arreglo_datos);
    $recibe_dus = new RecibeDUSLEG();
    $xml = $recibe_dus->obt_xml($arreglo_datos);
    // imprimir XML sin enviar DUS AT

    //echo "llego de recibo dus";
    //  var_dump($xml);
    //  return;


    $serv = new ServiciosAduana();
    $resp = $serv->recibe_dus($xml);


    // hubo un erro  en comunicacion?
    if ($resp["cd_error"] != 0) {
      header('Content-Type: application/json; charset=utf-8');
      die(json_encode($resp));
    }


    // hubo un error retornado por WS Aduana?
    if ($resp["respuesta"]["codigo"] != 0) {
      header('Content-Type: application/json; charset=utf-8');
      die(json_encode($resp));
    }


    sleep(3);

    echo json_encode($resp);

    return;
  }



  /*=============================================
  Editar un cargos
  =============================================*/

  public function update($params)
  {



    $id = $params["tdus"];


    parse_str(file_get_contents('php://input'), $datos);




    $datos = array(
      "interno" => $datos["interno"],
      "ident" => $datos["ident"],
      "dvd" => $datos["dvd"],
      "encriptado" => $datos["encriptado"],
      "fecha" => $datos["encriptado"]
    );





    $update = ModeloDus::update("dus_encabezado", $datos);


    if ($update == "ok") {

      $json = array(
        "status" => 200,
        "detalle" => "Registro exitoso, ha sido actualizado"

      );

      echo json_encode($json, true);

      return;
    }
  }
  public function createid()
  {

    //$dusencabezado2 = ModeloDus::showcodigodespachador("agentes_codigosdespacho_detalle", $instructivo);


    // echo "=>"  .  $dusencabezado2;


    // echo "=>" .  $aux_codigodespacho;
    //  $fecha = date('Y-m-d H:i:s');
    $datos = array(
      "interno" => $_POST["interno"],
      "ident" => $_POST["ident"],
      "dvd" => $_POST["dvd"],
      "encriptado" => $_POST["encriptado"],
      "instructivo" => $_POST["instructivo"],
      "fecha" => $_POST["fecha"]
    );



    $update = ModeloDus::update("dus_encabezado", $datos);


    if ($update == "ok") {

      $json = array(
        "status" => 200,
        "detalle" => "Registro exitoso, ha sido actualizado"

      );

      echo json_encode($json, true);



      return;
    }
  }


  public function createencabezado()
  {
    $fecha = date('Y-m-d H:i:s');

    $datos = array(
      "numeroDus" => $_POST["numeroDus"],
      "instructivo" => $_POST["instructivo"],
      "TipoEnvio" => $_POST["TipoEnvio"],
      "CodigoDespachador" => $_POST["CodigoDespachador"],
      "CodigoOficinaAduana" => $_POST["CodigoOficinaAduana"],
      "CodigoTipoOperacion" => $_POST["CodigoTipoOperacion"],
      "IndicaDocumentoParcialDus" => $_POST["IndicaDocumentoParcialDus"],
      "numerointernodepacho" => $_POST["numerointernodepacho"],
      "fecha" => $fecha,
      "tipoespecie" => $_POST["tipoespecie"],
      "broker" => $_POST["broker"],
      "idusuario" => $_POST["idusuario"]
    );



    $token = $this->validar_token();
    $antes = "N/A";
    $despues = json_encode($datos);
    $tipo = "Creacion Dus Encabezado";
    $funcion =  "Nuevo";
    $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);

    $create = ModeloDus::createencabezado("dus_encabezado", $datos);

    $json = array(
      "status" => 200,
      "detalle" => $create
    );

    echo json_encode($json, true);

    return;
  }

  public function createtemperatura()
  {

    $datos = array(
      "instructivo" => $_POST["instructivo"]
    );



    $token = $this->validar_token();
    $antes = "N/A";
    $despues = json_encode($datos);
    $tipo = "Creacion Dus temperatura";
    $funcion =  "Nuevo";
    $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);

    $create = ModeloDus::createtemperatura("dus_temperaturas", $datos);






    $json = array(
      "status" => 200,
      "detalle" => $create
    );

    echo json_encode($json, true);

    return;
  }

  public function actencabezado()
  {
    $fecha = date('Y-m-d H:i:s');

    $datos = array(
      "numerodus" => $_POST["numerodus"],
      "instructivo" => $_POST["instructivo"],
      "TipoEnvio" => $_POST["TipoEnvio"],
      "CodigoOficinaAduana" => $_POST["CodigoOficinaAduana"],
      "CodigoTipoOperacion" => $_POST["CodigoTipoOperacion"],
      "numerointernodepacho" => $_POST["numerointernodepacho"],
      "numeroparcial" => $_POST["numeroparcial"],
      "totalparcial" => $_POST["totalparcial"],
      "porcentaje" => $_POST["porcentaje"],
      "CodigoDespachador" => $_POST["CodigoDespachador"],
      "sps" => $_POST["sps"],
      "status_proceso" => $_POST["status_proceso"],
      "fecha" => $fecha
    );



    $token = $this->validar_token();
    $antes = "N/A";
    $despues = json_encode($datos);
    $tipo = "Act Dus Encabezado";
    $funcion =  "Nuevo";
    $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);

    $create = ModeloDus::actencabezado("dus_encabezado", $datos);






    $json = array(
      "status" => 200,
      "detalle" => $create
    );

    echo json_encode($json, true);

    return;
  }

  public function actencabezadoleg()
  {


    $datos = array(
      "instructivo" => $_POST["instructivo"],
      "fechaleg" => $_POST["fechaleg"],
      "textoleg" => $_POST["textoleg"]
    );



    $token = $this->validar_token();
    $antes = "N/A";
    $despues = json_encode($datos);
    $tipo = "Act Dus Encabezado LEG";
    $funcion =  "Nuevo";
    $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);

    $create = ModeloDus::actencabezadoleg("dus_encabezado", $datos);






    $json = array(
      "status" => 200,
      "detalle" => $create
    );

    echo json_encode($json, true);

    return;
  }

  public function createdocumentot()
  {
    $fecha = date('Y-m-d H:i:s');

    $datos = array(
      "numeroDus" => $_POST["numeroDus"],
      "instructivo" => $_POST["instructivo"],
      "ot" => $_POST["ot"],
      "puerto" => $_POST["puerto"]
    );


    $token = $this->validar_token();
    $antes = "N/A";
    $despues = json_encode($datos);
    $tipo = "Creacion Dus Documento Tranposte";
    $funcion =  "Nuevo";
    $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);

    $create = ModeloDus::createdocumentot("dus_documentos_de_transporte", $datos);

    $json = array(
      "status" => 200,
      "detalle" => $create
    );

    echo json_encode($json, true);

    return;
  }
  public function createdoc()
  {

    $datos = array(
      "numeroDus" => $_POST["numeroDus"],
      "instructivo" => $_POST["instructivo"],
      "secuencia" => $_POST["secuencia"],
      "nombrenave" => $_POST["nombrenave"],
      "rutanave" => $_POST["rutanave"],
      "numerodocumeot" => $_POST["numerodocumeot"],
      "fechadocumento" => $_POST["fechadocumento"]
    );


    $token = $this->validar_token();
    $antes = "N/A";
    $despues = json_encode($datos);
    $tipo = "Creacion Dus Documento Tranposte";
    $funcion =  "Nuevo";
    $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);

    $create = ModeloDus::createdocumentot("dus_documentos_de_transporte", $datos);

    $json = array(
      "status" => 200,
      "detalle" => $create
    );

    echo json_encode($json, true);

    return;
  }


  public function createdocleg()
  {

    $datos = array(
      "numeroDus" => $_POST["numeroDus"],
      "instructivo" => $_POST["instructivo"],
      "secuencia" => $_POST["secuencia"],
      "nombrenave" => $_POST["nombrenave"],
      "rutanave" => $_POST["rutanave"],
      "numerodocumeot" => $_POST["numerodocumeot"],
      "fechadocumento" => $_POST["fechadocumento"]
    );


    $token = $this->validar_token();
    $antes = "N/A";
    $despues = json_encode($datos);
    $tipo = "Creacion Dus Documento Tranposte";
    $funcion =  "Nuevo";
    $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);

    $create = ModeloDus::createdocumentoleg("dus_documentos_de_transporte", $datos);

    $json = array(
      "status" => 200,
      "detalle" => $create
    );

    echo json_encode($json, true);

    return;
  }

  public function createcontenedor()
  {

    $datos = array(
      "numeroDus" => $_POST["numeroDus"],
      "instructivo" => $_POST["instructivo"],
      "secuencia" => $_POST["secuencia"],
      "sigla" => $_POST["sigla"],
    );


    $token = $this->validar_token();
    $antes = "N/A";
    $despues = json_encode($datos);
    $tipo = "Creacion Dus Documento Tranposte";
    $funcion =  "Nuevo";
    $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);

    $create = ModeloDus::createcontenedor("dus_contenedores", $datos);
    //createdocumentot




    $json = array(
      "status" => 200,
      "detalle" => $create
    );

    echo json_encode($json, true);

    return;
  }
  public function createexportador()
  {
    $fecha = date('Y-m-d H:i:s');

    $datos = array(
      "numeroDus" => $_POST["numeroDus"],
      "instructivo" => $_POST["instructivo"],
      "referencia" => $_POST["referencia"],
      "dusExportador" => $_POST["dusExportador"],
      "CodigoTipoDocumentoIdentificacion" => $_POST["CodigoTipoDocumentoIdentificacion"],
      "RutExportador" => $_POST["RutExportador"],
      "NombreExportador" => $_POST["NombreExportador"],
      "ApellidoExportador" => $_POST["ApellidoExportador"],
      "comuna" => $_POST["comuna"],
      "fecha" => $fecha,
      "booking" => $_POST["booking"],
      "nombre" => $_POST["nombre"],
      "idagente" => $_POST["idagente"],
      "dusAgentenombre" => $_POST["dusAgentenombre"],
      "CodigoDespachador" => $_POST["CodigoDespachador"],
      "direccion" => $_POST["direccion"],
      "porcentaje" => $_POST["porcentaje"],
      "correo" => $_POST["correo"],
      "idusuario" => $_POST["usuario"]
    );


    $token = $this->validar_token();
    $antes = "N/A";
    $despues = json_encode($datos);
    $tipo = "Creacion Dus Exportador";
    $funcion =  "Nuevo";
    $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);

    $create = ModeloDus::createexportador("dus_exportador", $datos);





    $json = array(
      "status" => 200,
      "detalle" => $create
    );

    echo json_encode($json, true);

    return;
  }

  public function actexportador()
  {
    $fecha = date('Y-m-d H:i:s');

    $datos = array(
      "numeroDus" => $_POST["numeroDus"],
      "instructivo" => $_POST["instructivo"],
      "dusExportador" => $_POST["dusExportador"],
      "CodigoTipoDocumentoIdentificacion" => $_POST["CodigoTipoDocumentoIdentificacion"],
      "RutExportador" => $_POST["RutExportador"],
      "NombreExportador" => $_POST["NombreExportador"],
      "ApellidoExportador" => $_POST["ApellidoExportador"],
      "comuna" => $_POST["comuna"],
      "nombre" => $_POST["nombre"],
      "booking" => $_POST["booking"],
      "codigoAgente" => $_POST["codigoAgente"],
      "descripcionAgente" => $_POST["descripcionAgente"],
      "idAgente" => $_POST["idAgente"],
      "fecha" => $fecha,
      "referencia" => $_POST["referencia"],
      "correo" => $_POST["correo"],
      "idusuario" => $_POST["idusuario"]
    );


    $token = $this->validar_token();
    $antes = "N/A";
    $despues = json_encode($datos);
    $tipo = "Act Dus Exportador";
    $funcion =  "Actualizar";
    $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);

    $create = ModeloDus::actexportador("dus_exportador", $datos);





    $json = array(
      "status" => 200,
      "detalle" => $create
    );

    echo json_encode($json, true);

    return;
  }


  public function actvistobueno()
  {


    $fecha = date('Y-m-d H:i:s');

    $datos = array(
      "numeroDus" => $_POST["numeroDus"],
      "instructivo" => $_POST["instructivo"],
      "secuenciavistobueno" => $_POST["secuenciavistobueno"],
      "codigovistobueno" => $_POST["codigovistobueno"],
      "resolucionvistobueno" => $_POST["resolucionvistobueno"],
      "glosavistobueno" => $_POST["glosavistobueno"],
      "serievistobueno" => $_POST["serievistobueno"],
      "fecha" => $_POST["fechavistobueno"],
      "idusuario" => $_POST["idusuario"]
    );



    $token = $this->validar_token();
    $antes = "N/A";
    $despues = json_encode($datos);
    $tipo = "Act Dus Exportador";
    $funcion =  "Actualizar";
    $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);

    $create = ModeloDus::actvistobueno("dus_vistosbuenos", $datos);





    $json = array(
      "status" => 200,
      "detalle" => $create
    );

    echo json_encode($json, true);

    return;
  }

  /*=============================================
/*======== CREATE  Base   ===============
=============================================*/
  public function createobsitem($datos)
  {



    echo  "en ctr";
    $datos = array(
      "numerodus" => $_POST["numerodus"],
      "instructivo" => $_POST["instructivo"],
      "obs1" => $_POST["obs1"],
      "valor1" => $_POST["valor1"],
      "glosa1" => $_POST["glosa1"],
      "obs2" => $_POST["obs2"],
      "valor2" => $_POST["valor2"],
      "glosa2" => $_POST["glosa2"],
      "obs3" => $_POST["obs3"],
      "valor3" => $_POST["valor3"],
      "glosa3" => $_POST["glosa3"],
      "variedad" => $_POST["variedad"],
      "usuario" => $_POST["usuario"]
    );
    foreach ($datos as $key => $valueDatos) {
      if (isset($valueDatos) && !preg_match('/^[(\)\=\&\$\;\-\_\*\"\<\>\?\¿\!\¡\:\,\.\0-9a-zA-ZñÑáéíóúÁÉÍÓÚ ]+$/', $valueDatos)) {
        $json = array(
          "status" => 404,
          "detalle" => "Error en el campo " . $key
        );
        echo json_encode($json, true);
        return;
      }
    }
    $token = $this->validar_token();
    $antes = "N/A";
    $despues = json_encode($datos);
    $tipo = "Base";
    $funcion =  "Nuevo";
    $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);
    $create = ModeloDus::createobsitem("dus_item_Observaciones", $datos);
    $json = array(
      "status" => 200,
      "detalle" => $create
    );
    echo json_encode($json, true);
    return;
  }




  public function actantecedentesfinancieros()
  {


    $fecha = date('Y-m-d H:i:s');

    $datos = array(
      "numeroDus" => $_POST["numeroDus"],
      "instructivo" => $_POST["instructivo"],
      "dusMoneda" => $_POST["dusMoneda"],
      "ModalidadVenta" => $_POST["ModalidadVenta"],
      "ClausulaVentaTransaccion51" => $_POST["ClausulaVentaTransaccion51"],
      "CodigoFormaPago" => $_POST["CodigoFormaPago"],
      "ValorClausulaVenta" => $_POST["ValorClausulaVenta"],
      "ComisionesEnElExterior" => $_POST["ComisionesEnElExterior"],
      "ValorTotalFOB" => $_POST["ValorTotalFOB"],
      "otrosClausulaVenta" => $_POST["otrosgastosdeducibles"],
      "fechapago" => $_POST["fechapago"],
      "valorliquidoretorno" => $_POST["valorliquidoretorno"],
      "fecha" => $fecha,
      "idusuario" => $_POST["idusuario"],
      "regsusp" => $_POST["regsusp"],
      "flete" => $_POST["flete"],
      "seguro" => $_POST["seguro"],
      "totalcif" => $_POST["totalcif"]
    );


    $token = $this->validar_token();
    $antes = "N/A";
    $despues = json_encode($datos);
    $tipo = "Act Dus Exportador";
    $funcion =  "Actualizar";
    $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);

    $create = ModeloDus::actantecedentesfinancieros("dus_antecedentes_financieros", $datos);





    $json = array(
      "status" => 200,
      "detalle" => $create
    );

    echo json_encode($json, true);

    return;
  }

  public function actdustotales()
  {


    $datos = array(
      "instructivo" => $_POST["instructivo"],
      "totalitems" => $_POST["totalitems"],
      "totalbultos" => $_POST["totalbultos"],
      "pesototal" => $_POST["pesototal"],
      "valorfobtotal" => $_POST["valorfobtotal"],
      "segurototal" => $_POST["segurototal"],
      "fletetotal" => $_POST["fletetotal"],
      "valorciftotal" => $_POST["valorciftotal"],
      "obsgenerales" => $_POST["obsgenerales"],
      "usuario" => $_POST["usuario"]
    );



    $token = $this->validar_token();
    $antes = "N/A";
    $despues = json_encode($datos);
    $tipo = "DUS TOTALES";
    $funcion =  "Nuevo";
    $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);
    $create = ModeloDus::actdustotales("dus_totales", $datos);
    $json = array(
      "status" => 200,
      "detalle" => $create
    );
    echo json_encode($json, true);

    return;
  }

  public function actcoddesp()
  {

    $datos = array(
      "instructivo" => $_POST["instructivo"],
      "numero" => $_POST["numero"],
      "usuario" => $_POST["usuario"]
    );

    $token = $this->validar_token();
    $antes = "N/A";
    $despues = json_encode($datos);
    $tipo = "DUS ACT CODIGO DESPACHO";
    $funcion =  "Nuevo";
    $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);
    $create = ModeloDus::actcoddesp("dus_encabezado", $datos);
    $json = array("status" => 200, "detalle" => $create);
    echo json_encode($json, true);

    return;
  }

  public function actdustemperatura()
  {


    $datos = array(
      "instructivo" => $_POST["instructivo"],
      "humedad" => $_POST["humedad"],
      "co2" => $_POST["co2"],
      "o2" => $_POST["o2"],
      "atmosfera" => $_POST["atmosfera"],
      "frio" => $_POST["frio"],
      "gcelsius" => $_POST["gcelsius"],
      "ventilacion" => $_POST["ventilacion"],
      "opcventilacion" => $_POST["opcventilacion"],
      "usuario" => $_POST["usuario"]
    );




    $token = $this->validar_token();
    $antes = "N/A";
    $despues = json_encode($datos);
    $tipo = "DUS Temperatura";
    $funcion =  "ACT";
    $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);
    $create = ModeloDus::actdustemperatura("dus_temperaturas", $datos);
    $json = array(
      "status" => 200,
      "detalle" => $create
    );
    echo json_encode($json, true);

    return;
  }


  public function createconsignatario()
  {
    $fecha = date('Y-m-d H:i:s');

    $datos = array(
      "numeroDus" => $_POST["numeroDus"],
      "instructivo" => $_POST["instructivo"],
      "NombreConsignatario" => $_POST["NombreConsignatario"]
    );


    $token = $this->validar_token();
    $antes = "N/A";
    $despues = json_encode($datos);
    $tipo = "Creacion Dus Consignatario";
    $funcion =  "Nuevo";
    $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);

    $create = ModeloDus::createconsignatario("dus_consignatario", $datos);





    $json = array(
      "status" => 200,
      "detalle" => $create
    );

    echo json_encode($json, true);

    return;
  }

  public function createdeclarados()
  {


    $fecha = date('Y-m-d H:i:s');

    $datos = array(

      "instructivo" => $_POST["instructivo"],
      "usuario" => $_POST["usuario"]
    );


    $token = $this->validar_token();
    $antes = "N/A";
    $despues = json_encode($datos);
    $tipo = "Creacion Dus Declarados";
    $funcion =  "Nuevo";
    $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);

    $create = ModeloDus::createdeclarados("dus_declarados", $datos);





    $json = array(
      "status" => 200,
      "detalle" => $create
    );

    echo json_encode($json, true);

    return;
  }

  public function actconsignatario()
  {
    $fecha = date('Y-m-d H:i:s');

    $datos = array(
      "numeroDus" => $_POST["numeroDus"],
      "instructivo" => $_POST["instructivo"],
      "NombreConsignatario" => $_POST["NombreConsignatario"]
    );


    $token = $this->validar_token();
    $antes = "N/A";
    $despues = json_encode($datos);
    $tipo = "ACT Dus Consignatario";
    $funcion =  "ACT";
    $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);

    $create = ModeloDus::actconsignatario("dus_consignatario", $datos);





    $json = array(
      "status" => 200,
      "detalle" => $create
    );

    echo json_encode($json, true);

    return;
  }
  public function actdeclarados()
  {
    $fecha = date('Y-m-d H:i:s');

    $datos = array(
      "instructivo" => $_POST["instructivo"],
      "tipo" => $_POST["tipo"],
      "cantidad" => $_POST["cantidad"]
    );


    $token = $this->validar_token();
    $antes = "N/A";
    $despues = json_encode($datos);
    $tipo = "ACT Dus Declarados";
    $funcion =  "ACT";
    $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);

    $create = ModeloDus::actdeclarados("dus_declarados", $datos);





    $json = array(
      "status" => 200,
      "detalle" => $create
    );

    echo json_encode($json, true);

    return;
  }
  public function actdocumentos()
  {
    $fecha = date('Y-m-d H:i:s');

    $datos = array(
      "instructivo" => $_POST["instructivo"],
      "numerodocumeot" => $_POST["numerodocumeot"],
      "fechadocumento" => $_POST["fechadocumento"]
    );


    $token = $this->validar_token();
    $antes = "N/A";
    $despues = json_encode($datos);
    $tipo = "ACT Dus Declarados";
    $funcion =  "ACT";
    $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);

    $create = ModeloDus::actdocumentos("dus_documentos_de_transporte", $datos);





    $json = array(
      "status" => 200,
      "detalle" => $create
    );

    echo json_encode($json, true);

    return;
  }
  public function createdestinotransporte()
  {
    $fecha = date('Y-m-d H:i:s');

    $datos = array(
      "numeroDus" => $_POST["numeroDus"],
      "instructivo" => $_POST["instructivo"],
      "puertoembarque" => $_POST["puertoembarque"],
      "dusRegion" => $_POST["dusRegion"],
      "GlosaPuertoEmbarque51" => $_POST["GlosaPuertoEmbarque51"],
      "dusTipoCarga" => $_POST["dusTipoCarga"],
      "dusViaTransporte" => $_POST["dusViaTransporte"],
      "CodigoPuertoDeDesembarque51" => $_POST["CodigoPuertoDeDesembarque51"],
      "GlosaPuertoDesembarque51" => $_POST["GlosaPuertoDesembarque51"],
      "CodigoPaisDestino51" => $_POST["CodigoPaisDestino51"],
      "GlosaPaisDestino51" => $_POST["GlosaPaisDestino51"],
      "CodigoPaisAdquisicion51" => $_POST["CodigoPaisAdquisicion51"],
      "NombreCompaniaTransportadora" => $_POST["dusCompaniaTrans"],
      "CodigoPaisCompaniaTransportadora51" => $_POST["CodigoPaisCompaniaTransportadora51"],
      "RUTCompaniaTransportadora" => $_POST["RUTCompaniaTransportadora"],
      "EmisorDocumentoTransporte" => $_POST["EmisorDocumentoTransporte"],
      "RUTEmisorDocumentoTransporte" => $_POST["RUTEmisorDocumentoTransporte"]
    );



    $token = $this->validar_token();
    $antes = "N/A";
    $despues = json_encode($datos);
    $tipo = "Creacion Dus Consignatario";
    $funcion =  "Nuevo";
    $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);

    $create = ModeloDus::createdestinotransporte("dus_destino_y_transporte", $datos);





    $json = array(
      "status" => 200,
      "detalle" => $create
    );

    echo json_encode($json, true);

    return;
  }


  public function actdestinotransporte()
  {
    $fecha = date('Y-m-d H:i:s');

    $datos = array(
      "numeroDus" => $_POST["numeroDus"],
      "instructivo" => $_POST["instructivo"],
      "puertoembarque" => $_POST["puertoembarque"],
      "dusRegion" => $_POST["dusRegion"],
      "GlosaPuertoEmbarque51" => $_POST["GlosaPuertoEmbarque51"],
      "dusTipoCarga" => $_POST["dusTipoCarga"],
      "dusViaTransporte" => $_POST["dusViaTransporte"],
      "CodigoPuertoDeDesembarque51" => $_POST["CodigoPuertoDeDesembarque51"],
      "GlosaPuertoDesembarque51" => $_POST["GlosaPuertoDesembarque51"],
      "CodigoPaisDestino51" => $_POST["CodigoPaisDestino51"],
      "GlosaPaisDestino51" => $_POST["GlosaPaisDestino51"],
      "CodigoPaisAdquisicion51" => $_POST["CodigoPaisAdquisicion51"],
      "NombreCompaniaTransportadora" => $_POST["NombreCompaniaTransportadora"],
      "CodigoPaisCompaniaTransportadora51" => $_POST["CodigoPaisCompaniaTransportadora51"],
      "RUTCompaniaTransportadora" => $_POST["RUTCompaniaTransportadora"],
      "EmisorDocumentoTransporte" => $_POST["EmisorDocumentoTransporte"],
      "RUTEmisorDocumentoTransporte" => $_POST["RUTEmisorDocumentoTransporte"]
    );



    $token = $this->validar_token();
    $antes = "N/A";
    $despues = json_encode($datos);
    $tipo = "ACT Destino y Transporte";
    $funcion =  "ACT";
    $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);

    $create = ModeloDus::actdestinotransporte("dus_destino_y_transporte", $datos);





    $json = array(
      "status" => 200,
      "detalle" => $create
    );

    echo json_encode($json, true);

    return;
  }

  public function createitem()
  {
    $fecha = date('Y-m-d H:i:s');

    $datos = array(
      "numeroDus" => $_POST["numeroDus"],
      "kn" => $_POST["kn"],
      "instructivo" => $_POST["instructivo"],
      "secuencia" => $_POST["secuencia"],
      "codigoarancel" => $_POST["codigoarancel"],
      "codigoaranceludm" => $_POST["codigoaranceludm"],
      "cantidaddemercancias" => $_POST["cantidaddemercancias"],
      "fobunitario" => $_POST["fobunitario"],
      "fobus" => $_POST["fobus"],
      "pesobrutoitem" => $_POST["pesobrutoitem"],
      "pesoneto" => $_POST["pesoneto"],
      "especie" => $_POST["especie"],
      "variedad" => $_POST["variedad"],
      "nombre" => $_POST["nombre"],
      "descriptor" => $_POST["descriptor"],
      "fobcaja" => $_POST["fobcaja"],
      "kb" => $_POST["kb"],
      "bultoitem" => $_POST["bultoitem"],
      "leg" => $_POST["leg"]
    );

    $token = $this->validar_token();
    $antes = "N/A";
    $despues = json_encode($datos);
    $tipo = "Creacion Dus ITEM";
    $funcion =  "Nuevo";
    $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);

    $create = ModeloDus::createitem("dus_items", $datos);

    $json = array(
      "status" => 200,
      "detalle" => $create
    );

    echo json_encode($json, true);

    return;
  }
  public function createobservaciones()
  {
    //  echo "por aca ando";
    // return "oka";

    $fecha = date('Y-m-d H:i:s');

    $datos = array(
      "instructivo" => $_POST["instructivo"],
      "comentarios" => $_POST["comentarios"],
      "usuario"     => $_POST["usuario"],
      "fecha"       => $fecha
    );

    $token = $this->validar_token();
    $antes = "N/A";
    $despues = json_encode($datos);
    $tipo = "Creacion Dus BULTOS";
    $funcion =  "Nuevo";
    $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);

    $create = ModeloDus::createobservaciones("dus_comentarios", $datos);

    return $create;
  }

  public function createbulto()
  {
    $fecha = date('Y-m-d H:i:s');

    $datos = array(
      "numeroDus" => $_POST["numeroDus"],
      "instructivo" => $_POST["instructivo"],
      "secuencia" => $_POST["secuencia"],
      "codigobulto51" => $_POST["codigobulto51"],
      "cantidadbultos" => $_POST["cantidadbultos"],
      "nombre" => $_POST["nombre"],
      "subcontinente" => $_POST["subcontinente"],
      "bultoembalaje" => $_POST["bultoembalaje"],
      "bultoembalajecod" => $_POST["bultoembalajecod"],
      "bultocantidad" => $_POST["bultocantidad"],
      "bultodsc" => $_POST["bultodsc"]
    );


    $token = $this->validar_token();
    $antes = "N/A";
    $despues = json_encode($datos);
    $tipo = "Creacion Dus BULTOS";
    $funcion =  "Nuevo";
    $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);

    $create = ModeloDus::createbulto("dus_bultos", $datos);

    $json = array(
      "status" => 200,
      "detalle" => $create
    );

    echo json_encode($json, true);

    return;
  }

  public function createtotal()
  {
    $fecha = date('Y-m-d H:i:s');

    $datos = array(
      "numeroDus" => $_POST["numeroDus"],
      "instructivo" => $_POST["instructivo"],
      "totalitems" => $_POST["totalitems"],
      "totalbultos" => $_POST["totalbultos"],
      "pesototal" => $_POST["pesototal"],
      "obs" => $_POST["obs"]
    );


    $token = $this->validar_token();
    $antes = "N/A";
    $despues = json_encode($datos);
    $tipo = "Creacion Dus total";
    $funcion =  "Nuevo";
    $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);

    $create = ModeloDus::createtotal("dus_totales", $datos);





    $json = array(
      "status" => 200,
      "detalle" => $create
    );

    echo json_encode($json, true);

    return;
  }

  public function createvb()
  {
    $fecha = date('Y-m-d H:i:s');

    $datos = array(
      "numeroDus" => $_POST["numeroDus"],
      "instructivo" => $_POST["instructivo"],
      "secuenciavistobueno" => $_POST["secuenciavistobueno"],
      "codigovistobueno" => $_POST["codigovistobueno"],
      "resolucionvistobueno" => $_POST["resolucionvistobueno"],
      "glosavistobueno" => $_POST["glosavistobueno"],
      "serievistobueno" => $_POST["serievistobueno"],
      "fechavistobueno" => $_POST["fechavistobueno"]
    );





    $token = $this->validar_token();
    $antes = "N/A";
    $despues = json_encode($datos);
    $tipo = "Creacion Dus VistoBueno";
    $funcion =  "Nuevo";
    $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);

    $create = ModeloDus::createvb("dus_vistosbuenos", $datos);





    $json = array(
      "status" => 200,
      "detalle" => $create
    );

    echo json_encode($json, true);

    return;
  }
  public function createantecedentesfinancieros()
  {
    $fecha = date('Y-m-d H:i:s');

    $datos = array(
      "numeroDus" => $_POST["numeroDus"],
      "instructivo" => $_POST["instructivo"],
      "dusMoneda" => $_POST["dusMoneda"],
      "ModalidadVenta" => $_POST["ModalidadVenta"],
      "ClausulaVentaTransaccion51" => $_POST["ClausulaVentaTransaccion51"],
      "CodigoFormaPago" => $_POST["CodigoFormaPago"],
      "ValorClausulaVenta" => $_POST["ValorClausulaVenta"],
      "ComisionesEnElExterior" => $_POST["ComisionesEnElExterior"],
      "ValorTotalFOB" => $_POST["ValorTotalFOB"]
    );




    $token = $this->validar_token();
    $antes = "N/A";
    $despues = json_encode($datos);
    $tipo = "Creacion Dus Antecedentes financieros";
    $funcion =  "Nuevo";
    $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);

    $create = ModeloDus::createantecedentesfinancieros("dus_antecedentes_financieros", $datos);





    $json = array(
      "status" => 200,
      "detalle" => $create
    );

    echo json_encode($json, true);

    return;
  }



  /*=============================================
ELIMINAR
=============================================*/
  public function delete($params)
  {



    $id = $params["dus"];


    /*=============================================
 l modelo
=============================================*/

    // REGISTRAR LOG
    $token = $this->validar_token();
    $antes = "N/A";
    $despues = "id " . $id;
    $tipo = "Dus";
    $funcion =  "Eliminar";
    $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);


    $delete = ModeloDus::delete("dus", $id);

    /*=============================================
  Respuesta del modelo
 =============================================*/

    if ($delete == "ok") {
      $json = array(
        "status" => 200,
        "detalle" => "Se ha borrado con exito"
      );

      echo json_encode($json, true);

      return;
    } else {

      $json = array(

        "status" => 404,
        "detalle" => "No está autorizado para borrar "

      );

      echo json_encode($json, true);

      return;
    }
  }

  /*=============================================
ELIMINAR
=============================================*/
  public function deleteitem($params)
  {


    $id = $params["dusitem"];


    /*=============================================
       modelo
     =============================================*/

    // REGISTRAR LOG
    $token = $this->validar_token();
    $antes = "N/A";
    $despues = "id " . $id;
    $tipo = "Dus";
    $funcion =  "Eliminar item ";
    $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);


    $delete = ModeloDus::deleteitem("dusitem", $id);

    /*=============================================
  Respuesta del modelo
 =============================================*/

    if ($delete == "ok") {
      $json = array(
        "status" => 200,
        "detalle" => "Se ha borrado con exito"
      );

      echo json_encode($json, true);

      return;
    } else {

      $json = array(

        "status" => 404,
        "detalle" => "No está autorizado para borrar "

      );

      echo json_encode($json, true);

      return;
    }
  }

  public function deleteitemins($params)
  {


    $id = $params["dusitemins"];


    /*=============================================
       modelo
     =============================================*/

    // REGISTRAR LOG
    $token = $this->validar_token();
    $antes = "N/A";
    $despues = "id " . $id;
    $tipo = "Dus";
    $funcion =  "Eliminar item ";
    $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);


    $delete = ModeloDus::deleteitemins("dusitem", $id);

    /*=============================================
  Respuesta del modelo
 =============================================*/

    if ($delete == "ok") {
      $json = array(
        "status" => 200,
        "detalle" => "Se ha borrado con exito"
      );

      echo json_encode($json, true);

      return;
    } else {

      $json = array(

        "status" => 404,
        "detalle" => "No está autorizado para borrar "

      );

      echo json_encode($json, true);

      return;
    }
  }

  /*=============================================
  Anular Instructivo (Status = 4)
  =============================================*/
  // public function anularInstructivo()
  // {
  //   $id = $_POST["id"];
  //   $estado = isset($_POST["estado"]) ? $_POST["estado"] : 0; // Por defecto soft delete (0)

  //   // REGISTRAR LOG
  //   $token = $this->validar_token();
  //   $antes = "N/A";
  //   $despues = "Anulando instructivo ID: " . $id;
  //   $tipo = "Dus";
  //   $funcion =  "Anular Instructivo";
  //   Log::create($token, $tipo, $funcion, $antes, $despues);

  //   $respuesta = ModeloDus::anularInstructivo($id, $estado);

  //   if ($respuesta == "ok") {
  //     $json = array(
  //       "status" => 200,
  //       "detalle" => "Instructivo anulado con exito"
  //     );
  //     echo json_encode($json, true);
  //   } else if ($respuesta == "condicion_no_cumplida") {
  //     $json = array(
  //       "status" => 400,
  //       "detalle" => "No se puede anular el instructivo porque no cumple con las condiciones (debe estar en estado 2)."
  //     );
  //     echo json_encode($json, true);
  //   } else {
  //     $json = array(
  //       "status" => 404,
  //       "detalle" => "Error al anular instructivo"
  //     );
  //     echo json_encode($json, true);
  //   }
  //   return;
  // }
}
