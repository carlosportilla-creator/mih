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

  /**
   * Procesa la operación de roleoUnico.
   *
   * @return mixed
   * @api
   */
  public function roleoUnico()
  {
    $id = $_POST["id"] ?? null;
    $ot_destino = $_POST["ot_destino"] ?? null;

    if (empty($id) || empty($ot_destino)) {
      echo json_encode(["status" => 400, "detalle" => "Faltan parámetros obligatorios"], true);
      return;
    }

    $datos = array(
      "id" => $id,
      "ot_destino" => $ot_destino
    );

    $respuesta = ModeloDus::roleoUnico($datos);

    // Si es un array y tiene resultado ok
    if (is_array($respuesta) && $respuesta["resultado"] == "ok") {

      // DISPARAR NOTIFICACIÓN DE ROLEO (Aviso 5)
      try {
        require_once "CorreosGraph.php";
        $correos = new CorreosGraph();
        $datosCorreo = array(
          "aviso" => "8",
          "id" => $id,
          "origen" => $respuesta["origen"],
          "destino" => $respuesta["destino"]
        );
        $correos->ejecutarAvisoRoleoDus($datosCorreo);
      } catch (\Throwable $e) {
        // Loggear error pero no bloquear la respuesta al usuario
        error_log("Error al enviar correo de roleo: " . $e->getMessage());
      }

      $json = array(
        "status" => 200,
        "detalle" => "El instructivo ha sido roleado exitosamente."
      );
    } else {
      $json = array(
        "status" => 400,
        "detalle" => is_array($respuesta) ? ($respuesta["detalle"] ?? "Error desconocido") : $respuesta
      );
    }

    if (!headers_sent()) {
      header('Content-Type: application/json; charset=utf-8');
    }
    echo json_encode($json);
    return;
  }

  /**
   * Procesa la operación de showlegalizacion.
   *
   * @return mixed
   * @api
   */
  public function showlegalizacion()
  {


    $dus = ModeloDus::showlegalizacion("dus_items", $id["dusmanifiesto"]);

    if (!empty($dus)) {

      $json = array(

        "status" => 200,
        "detalle" => $dus

      );

      if (!headers_sent()) {
        header('Content-Type: application/json; charset=utf-8');
      }
      echo json_encode($dus);
      return;
    } else {

      $json = array(

        "status" => 404,
        "total_registros" => 0,
        "detalles" => "No hay ningún  registrado=>" . $id["dusmanifiesto"]

      );

      if (!headers_sent()) {
        header('Content-Type: application/json; charset=utf-8');
      }
      echo json_encode($json);

      return;
    }
  }


  /**
   * Procesa la operación de show.
   *
   * @param mixed $id Parámetros de la petición.
   * @return mixed
   * @api
   */
  public function show($id)
  {
    $dus = ModeloDus::showIns("dus", $id["dus"]);

    if (!empty($dus)) {
      $json = array(
        "status" => 200,
        "detalle" => $dus
      );
      if (!headers_sent()) {
        header('Content-Type: application/json; charset=utf-8');
      }
      echo json_encode($dus);
      return;
    } else {
      $json = array(
        "status" => 404,
        "total_registros" => 0,
        "detalles" => "No hay ningún registrado"
      );
      if (!headers_sent()) {
        header('Content-Type: application/json; charset=utf-8');
      }
      echo json_encode($json);
      return;
    }
  }

  /**
   * Procesa la operación de create.
   * Valida que la OT no haya zarpado antes de crear.
   * @return mixed
   * @api
   */
  public function create()
  {
    $token = $this->validar_token();

    $ot = $_POST["ot"] ?? null;
    if ($ot) {
      $stmt = Conexion::conectar()->prepare("SELECT MAX(fechaedt) as fecha_zarpe FROM ot_puertoembarque WHERE ot = :ot AND estado = 1");
      $stmt->bindParam(":ot", $ot, PDO::PARAM_INT);
      $stmt->execute();
      $zarpe = $stmt->fetch(PDO::FETCH_ASSOC);
      $stmt->closeCursor();

      if (!empty($zarpe["fecha_zarpe"]) && $zarpe["fecha_zarpe"] < date("Y-m-d")) {
        $rol_usuario = \Token::obtener_atributo_token($token, 'rol_usuario');
        if ($rol_usuario != 1) {
          $json = array(
            "status" => 403,
            "detalle" => "Error: La OT ya posee una fecha de zarpe pasada. No es posible crear nuevos instructivos."
          );
          if (!headers_sent()) {
            header('Content-Type: application/json; charset=utf-8');
          }
          echo json_encode($json);
          return;
        } else if (empty($_POST["admin_override"])) {
          $json = array(
            "status" => 403,
            "detalle" => "REQUIRE_ADMIN_OVERRIDE",
            "mensaje" => "La OT ya posee una fecha de zarpe pasada. Como Administrador, ¿deseas forzar la creación del Instructivo bajo tu responsabilidad?"
          );
          if (!headers_sent()) {
            header('Content-Type: application/json; charset=utf-8');
          }
          echo json_encode($json);
          return;
        }
      }
    }

    $datos = array(
      "ot" => $ot,
      "interno" => $_POST["interno"] ?? null,
      "usuario" => \Token::obtener_atributo_token($token, 'id')
    );

    $fecha = date('Y-m-d H:i:s');
    $datos["fecha"] = $fecha;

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

    if (!headers_sent()) {
      header('Content-Type: application/json; charset=utf-8');
    }
    echo json_encode($json);

    return;
  }

  /**
   * Procesa la operación de showencabezado.
   *
   * @param mixed $id Parámetros de la petición.
   * @return mixed
   * @api
   */
  public function showencabezado($id)
  {
    $dus = ModeloDus::showIns("dus_encabezado", $id["encabezado"]);

    if (!empty($dus)) {
      $json = array(
        "status" => 200,
        "detalle" => $dus
      );
      if (!headers_sent()) {
        header('Content-Type: application/json; charset=utf-8');
      }
      echo json_encode($dus);
      return;
    } else {
      $json = array(
        "status" => 404,
        "total_registros" => 0,
        "detalles" => "No hay ningún registrado"
      );
      if (!headers_sent()) {
        header('Content-Type: application/json; charset=utf-8');
      }
      echo json_encode($json);
      return;
    }
  }

  /**
   * Procesa la operación de showanulacion.
   *
   * @param mixed $id Parámetros de la petición.
   * @return mixed
   * @api
   */
  public function showanulacion($id)
  {
    $respuesta = ModeloDus::showAnulacion($id["dusanulacion"]);
    if (!headers_sent()) {
      header('Content-Type: application/json; charset=utf-8');
    }
    echo json_encode($respuesta);
    return;
  }

  /**
   * Procesa la operación de showobservaciones.
   *
   * @param mixed $id Parámetros de la petición.
   * @return mixed
   * @api
   */
  public function showobservaciones($id)
  {

    $dus = ModeloDus::showobservaciones("dus_comentarios", $id["dusobservaciones"]);
    if (!headers_sent()) {
      header('Content-Type: application/json; charset=utf-8');
    }
    echo json_encode($dus);
    return;
  }

  /**
   * Procesa la operación de showdeclarados.
   *
   * @param mixed $id Parámetros de la petición.
   * @return mixed
   * @api
   */
  public function showdeclarados($id)
  {
    $dus = ModeloDus::showIns("dus_declarados", $id["obtdeclarados"]);

    if (!empty($dus)) {

      $json = array("status" => 200, "detalle" => $dus);
      if (!headers_sent()) {
        header('Content-Type: application/json; charset=utf-8');
      }
      echo json_encode($dus);
      return;
    } else {

      $json = array(
        "status" => 404,
        "total_registros" => 0,
        "detalles" => "No hay ningún  registrado"
      );

      if (!headers_sent()) {
        header('Content-Type: application/json; charset=utf-8');
      }
      echo json_encode($json);

      return;
    }
  }

  /**
   * Procesa la operación de showtemperatura.
   *
   * @param mixed $id Parámetros de la petición.
   * @return mixed
   * @api
   */
  public function showtemperatura($id)
  {
    $dus = ModeloDus::showIns("dus_temperaturas", $id["obttemperatura"]);

    if (!empty($dus)) {

      $json = array("status" => 200, "detalle" => $dus);
      if (!headers_sent()) {
        header('Content-Type: application/json; charset=utf-8');
      }
      echo json_encode($dus);
      return;
    } else {

      $json = array(
        "status" => 404,
        "total_registros" => 0,
        "detalles" => "No hay ningún  registrado"
      );

      if (!headers_sent()) {
        header('Content-Type: application/json; charset=utf-8');
      }
      echo json_encode($json);

      return;
    }
  }

  /**
   * Procesa la operación de showtotales.
   *
   * @param mixed $id Parámetros de la petición.
   * @return mixed
   * @api
   */
  public function showtotales($id)
  {

    $dus = ModeloDus::show("dus_totales", $id["totales"]);

    if (!empty($dus)) {

      $json = array("status" => 200, "detalle" => $dus);
      if (!headers_sent()) {
        header('Content-Type: application/json; charset=utf-8');
      }
      echo json_encode($json);
      return;
    } else {

      $json = array("status" => 404, "total_registros" => 0, "detalles" => "No hay ningún  registrado");

      if (!headers_sent()) {
        header('Content-Type: application/json; charset=utf-8');
      }
      echo json_encode($json);

      return;
    }
  }

  /**
   * Procesa la operación de showexportador.
   *
   * @param mixed $id Parámetros de la petición.
   * @return mixed
   * @api
   */
  public function showexportador($id)
  {



    $dus = ModeloDus::showIns("dus_exportador", $id["exportador"]);

    if (!empty($dus)) {

      $json = array(

        "status" => 200,
        "detalle" => $dus

      );

      if (!headers_sent()) {
        header('Content-Type: application/json; charset=utf-8');
      }
      echo json_encode($dus);
      return;
    } else {

      $json = array(

        "status" => 404,
        "total_registros" => 0,
        "detalles" => "No hay ningún  registrado"

      );

      if (!headers_sent()) {
        header('Content-Type: application/json; charset=utf-8');
      }
      echo json_encode($json);

      return;
    }
  }


  /**
   * Procesa la operación de showconsignatario.
   *
   * @param mixed $id Parámetros de la petición.
   * @return mixed
   * @api
   */
  public function showconsignatario($id)
  {



    $dus = ModeloDus::showIns("dus_consignatario", $id["consignatario"]);

    if (!empty($dus)) {

      $json = array(
        "status" => 200,
        "detalle" => $dus
      );

      if (!headers_sent()) {
        header('Content-Type: application/json; charset=utf-8');
      }
      echo json_encode($json);
      return;
    } else {

      $json = array(

        "status" => 404,
        "total_registros" => 0,
        "detalles" => "No hay ningún  registrado"

      );

      if (!headers_sent()) {
        header('Content-Type: application/json; charset=utf-8');
      }
      echo json_encode($json);

      return;
    }
  }


  /**
   * Procesa la operación de showdestinoytransporte.
   *
   * @param mixed $id Parámetros de la petición.
   * @return mixed
   * @api
   */
  public function showdestinoytransporte($id)
  {



    $dus = ModeloDus::showIns("dus_destino_y_transporte", $id["destinoytransporte"]);

    if (!empty($dus)) {

      $json = array(

        "status" => 200,
        "detalle" => $dus

      );

      if (!headers_sent()) {
        header('Content-Type: application/json; charset=utf-8');
      }
      echo json_encode($dus);
      return;
    } else {

      $json = array(

        "status" => 404,
        "total_registros" => 0,
        "detalles" => "No hay ningún  registrado"

      );

      if (!headers_sent()) {
        header('Content-Type: application/json; charset=utf-8');
      }
      echo json_encode($json);

      return;
    }
  }

  /**
   * Procesa la operación de showbultos.
   *
   * @param mixed $id Parámetros de la petición.
   * @return mixed
   * @api
   */
  public function showbultos($id)
  {



    $dus = ModeloDus::showsIns("dus_bultos", $id["bultos"]);

    if (!empty($dus)) {

      $json = array(

        "status" => 200,
        "detalle" => $dus

      );

      if (!headers_sent()) {
        header('Content-Type: application/json; charset=utf-8');
      }
      echo json_encode($dus);
      return;
    } else {

      $json = array(

        "status" => 404,
        "total_registros" => 0,
        "detalles" => "No hay ningún  registrado"

      );

      if (!headers_sent()) {
        header('Content-Type: application/json; charset=utf-8');
      }
      echo json_encode($json);

      return;
    }
  }

  /**
   * Procesa la operación de showDusbultos.
   *
   * @param mixed $id Parámetros de la petición.
   * @return mixed
   * @api
   */
  public function showDusbultos($id)
  {



    $dus = ModeloDus::showsIns("dus_bultos", $id);

    if (!empty($dus)) {

      $json = array(

        "status" => 200,
        "detalle" => $dus

      );

      if (!headers_sent()) {
        header('Content-Type: application/json; charset=utf-8');
      }
      echo json_encode($dus);
      return;
    } else {

      $json = array(

        "status" => 404,
        "total_registros" => 0,
        "detalles" => "No hay ningún  registrado"

      );

      if (!headers_sent()) {
        header('Content-Type: application/json; charset=utf-8');
      }
      echo json_encode($json);

      return;
    }
  }
  /**
   * Procesa la operación de showdocumentosdetransporte.
   *
   * @param mixed $id Parámetros de la petición.
   * @return mixed
   * @api
   */
  public function showdocumentosdetransporte($id)
  {


    $dus = ModeloDus::showInsDoc("dus_documentos_de_transporte", $id["documentosdetransporte"]);

    if (!empty($dus)) {

      $json = array(

        "status" => 200,
        "detalle" => $dus

      );

      if (!headers_sent()) {
        header('Content-Type: application/json; charset=utf-8');
      }
      echo json_encode($dus);
      return;
    } else {

      $json = array(

        "status" => 404,
        "total_registros" => 0,
        "detalles" => "No hay ningún  registrado"

      );

      if (!headers_sent()) {
        header('Content-Type: application/json; charset=utf-8');
      }
      echo json_encode($json);

      return;
    }
  }

  /**
   * Procesa la operación de showdocumentosdetransportedet.
   *
   * @param mixed $id Parámetros de la petición.
   * @return mixed
   * @api
   */
  public function showdocumentosdetransportedet($id)
  {


    $dus = ModeloDus::showsIns("dus_documentos_de_transporte", $id["documentosdetransportedet"]);

    if (!empty($dus)) {

      $json = array(

        "status" => 200,
        "detalle" => $dus

      );

      if (!headers_sent()) {
        header('Content-Type: application/json; charset=utf-8');
      }
      echo json_encode($json);
      return;
    } else {

      $json = array(

        "status" => 404,
        "total_registros" => 0,
        "detalles" => "No hay ningún  registrado"

      );

      if (!headers_sent()) {
        header('Content-Type: application/json; charset=utf-8');
      }
      echo json_encode($json);

      return;
    }
  }
  /**
   * Procesa la operación de showcontenedor.
   *
   * @param mixed $id Parámetros de la petición.
   * @return mixed
   * @api
   */
  public function showcontenedor($id)
  {


    $dus = ModeloDus::showsIns("dus_contenedores", $id["contenedor"]);

    if (!empty($dus)) {

      $json = array(

        "status" => 200,
        "detalle" => $dus

      );

      if (!headers_sent()) {
        header('Content-Type: application/json; charset=utf-8');
      }
      echo json_encode($dus);
      return;
    } else {

      $json = array(

        "status" => 404,
        "total_registros" => 0,
        "detalles" => "No hay ningún  registrado"

      );

      if (!headers_sent()) {
        header('Content-Type: application/json; charset=utf-8');
      }
      echo json_encode($json);

      return;
    }
  }
  /**
   * Procesa la operación de showantecedentesfinancieros.
   *
   * @param mixed $id Parámetros de la petición.
   * @return mixed
   * @api
   */
  public function showantecedentesfinancieros($id)
  {



    $dus = ModeloDus::showIns("dus_antecedentes_financieros", $id["antecedentesfinancieros"]);

    if (!empty($dus)) {

      $json = array(

        "status" => 200,
        "detalle" => $dus

      );

      if (!headers_sent()) {
        header('Content-Type: application/json; charset=utf-8');
      }
      echo json_encode($dus);
      return;
    } else {

      $json = array(

        "status" => 404,
        "total_registros" => 0,
        "detalles" => "No hay ningún  registrado"

      );

      if (!headers_sent()) {
        header('Content-Type: application/json; charset=utf-8');
      }
      echo json_encode($json);

      return;
    }
  }

  /**
   * Procesa la operación de showvb.
   *
   * @param mixed $id Parámetros de la petición.
   * @return mixed
   * @api
   */
  public function showvb($id)
  {



    $dus = ModeloDus::showIns("dus_vistosbuenos", $id["vb"]);

    if (!empty($dus)) {

      $json = array(

        "status" => 200,
        "detalle" => $dus

      );

      if (!headers_sent()) {
        header('Content-Type: application/json; charset=utf-8');
      }
      echo json_encode($dus);
      return;
    } else {

      $json = array(

        "status" => 404,
        "total_registros" => 0,
        "detalles" => "No hay ningún  registrado"

      );

      if (!headers_sent()) {
        header('Content-Type: application/json; charset=utf-8');
      }
      echo json_encode($json);

      return;
    }
  }

  /**
   * Procesa la operación de showitems.
   *
   * @param mixed $id Parámetros de la petición.
   * @return mixed
   * @api
   */
  public function showitems($id)
  {



    $dus = ModeloDus::showIns("dus_items", $id["items"]);

    if (!empty($dus)) {

      $json = array(

        "status" => 200,
        "detalle" => $dus

      );

      if (!headers_sent()) {
        header('Content-Type: application/json; charset=utf-8');
      }
      echo json_encode($dus);
      return;
    } else {

      $json = array(

        "status" => 404,
        "total_registros" => 0,
        "detalles" => "No hay ningún  registrado"

      );

      if (!headers_sent()) {
        header('Content-Type: application/json; charset=utf-8');
      }
      echo json_encode($json);

      return;
    }
  }


  /**
   * Procesa la operación de showsitems.
   *
   * @param mixed $id Parámetros de la petición.
   * @return mixed
   * @api
   */
  public function showsitems($id)
  {



    $dus = ModeloDus::showsInsItem("dus_items", $id["items"]);

    if (!empty($dus)) {

      $json = array(

        "status" => 200,
        "detalle" => $dus

      );

      if (!headers_sent()) {
        header('Content-Type: application/json; charset=utf-8');
      }
      echo json_encode($dus);
      return;
    } else {

      $json = array(

        "status" => 404,
        "total_registros" => 0,
        "detalles" => "No hay ningún  registrado"

      );

      if (!headers_sent()) {
        header('Content-Type: application/json; charset=utf-8');
      }
      echo json_encode($json);

      return;
    }
  }

  /**
   * Procesa la operación de showsobsitems.
   *
   * @param mixed $id Parámetros de la petición.
   * @return mixed
   * @api
   */
  public function showsobsitems($id)
  {



    $dus = ModeloDus::showInsDetobs("dus_item_Observaciones", $id["obsitems"]);

    if (!empty($dus)) {

      $json = array(

        "status" => 200,
        "detalle" => $dus

      );

      if (!headers_sent()) {
        header('Content-Type: application/json; charset=utf-8');
      }
      echo json_encode($dus);
      return;
    } else {

      $json = array(

        "status" => 404,
        "total_registros" => 0,
        "detalles" => "No hay ningún  registrado"

      );

      if (!headers_sent()) {
        header('Content-Type: application/json; charset=utf-8');
      }
      echo json_encode($json);

      return;
    }
  }


  /**
   * Procesa la operación de showstotales.
   *
   * @param mixed $id Parámetros de la petición.
   * @return mixed
   * @api
   */
  public function showstotales($id)
  {



    $dus = ModeloDus::showIns("dus_totales", $id["totalesd"]);

    if (!empty($dus)) {

      $json = array(

        "status" => 200,
        "detalle" => $dus

      );

      if (!headers_sent()) {
        header('Content-Type: application/json; charset=utf-8');
      }
      echo json_encode($dus);
      return;
    } else {

      $json = array(

        "status" => 404,
        "total_registros" => 0,
        "detalles" => "No hay ningún  registrado"

      );

      if (!headers_sent()) {
        header('Content-Type: application/json; charset=utf-8');
      }
      echo json_encode($json);

      return;
    }
  }


  /**
   * Procesa la operación de showtdus3.
   *
   * @param mixed $id Parámetros de la petición.
   * @return mixed
   * @api
   */
  public function showtdus3($id)
  {


    $dus = ModeloDus::showtdus3("dus_items", $id["tdus3"]);

    if (!empty($dus)) {

      $json = array(

        "status" => 200,
        "detalle" => $dus

      );

      if (!headers_sent()) {
        header('Content-Type: application/json; charset=utf-8');
      }
      echo json_encode($dus);
      return;
    } else {

      $json = array(

        "status" => 404,
        "total_registros" => 0,
        "detalles" => "No hay ningún  registrado=>" . $id["tdus3"]

      );

      if (!headers_sent()) {
        header('Content-Type: application/json; charset=utf-8');
      }
      echo json_encode($json);

      return;
    }
  }

  /**
   * Procesa la operación de dusmanifiesto.
   *
   * @param mixed $id Parámetros de la petición.
   * @return mixed
   * @api
   */
  public function dusmanifiesto($id)
  {

    $dus = ModeloDus::dusmanifiesto("dus_items", $id["dusmanifiesto"]);

    if (!empty($dus)) {

      $json = array(

        "status" => 200,
        "detalle" => $dus

      );

      if (!headers_sent()) {
        header('Content-Type: application/json; charset=utf-8');
      }
      echo json_encode($dus);
      return;
    } else {

      $json = array(

        "status" => 404,
        "total_registros" => 0,
        "detalles" => "No hay ningún  registrado=>" . $id["dusmanifiesto"]

      );

      if (!headers_sent()) {
        header('Content-Type: application/json; charset=utf-8');
      }
      echo json_encode($json);

      return;
    }
  }



  /**
   * Procesa la operación de showtdus2.
   *
   * @param mixed $id Parámetros de la petición.
   * @return mixed
   * @api
   */
  public function showtdus2($id)
  {
    $tipo_envio = "AT";
    $numero_interno = $id["tdus2"];

    $stmt = Conexion::conectar()->prepare("SELECT codigodespachador FROM dus_encabezado WHERE numerointernodedespacho = :id AND estado = 1 LIMIT 1");
    $stmt->execute(['id' => $numero_interno]);
    $dusencabezado = $stmt->fetch(PDO::FETCH_OBJ);

    $cd_despachador = !empty($dusencabezado->codigodespachador) ? trim($dusencabezado->codigodespachador) : null;

    $time_start = microtime(true);

    $consulta_dus = new ConsultaDUS();
    $xml_consulta = $consulta_dus->obt_xml($tipo_envio, $cd_despachador, $numero_interno);

    $serv2 = $this->instanciarServiciosAduana($cd_despachador ?? null);
    $resp = $serv2->consulta_dus($xml_consulta, $numero_interno);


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

      if (!headers_sent()) {
        header('Content-Type: application/json; charset=utf-8');
      }
      echo json_encode($json);
      return;
    } else {

      $json = array(

        "status" => 404,
        "total_registros" => 0,
        "detalles" => "No hay ningún  registrado"

      );

      if (!headers_sent()) {
        header('Content-Type: application/json; charset=utf-8');
      }
      echo json_encode($json);

      return;
    }
  }

  // Realizar primer envio 
  private static function validarLimiteItems($items, $proceso = "El Instructivo")
  {
    if (is_array($items) && count($items) > 100) {
      $resp = [
        "cd_error" => -1,
        "txt_error" => "Error de Blindaje: " . $proceso . " excede el límite máximo de 100 ítems. Para garantizar la estabilidad, por favor distribuya la carga en un nuevo instructivo.",
        "respuesta" => []
      ];
      header('Content-Type: application/json; charset=utf-8');
      die(json_encode($resp));
    }
  }

  /**
   * Procesa la operación de tdusf.
   *
   * @return mixed
   * @api
   */
  public function tdusf()
  {

    $id = $_POST["instructivo"];
    $booking = isset($_POST["booking"]) ? trim($_POST["booking"]) : "";

    $instructivo = $id;

    // OBTENER TOTALES
    $auxobsgenerales = "";
    $dustotales = ModeloDus::showInsT("dus_totales", $instructivo);
    $dusitems_temp = ModeloDus::showsIns("dus_items", $instructivo);
    $dusbultos_temp = ModeloDus::showsIns("dus_bulto", $instructivo);

    $real_items = is_array($dusitems_temp) ? count($dusitems_temp) : 0;
    $total_items_final = max(1, (int)$dustotales->totalitems, $real_items);

    $suma_pesos_reales = 0;
    if (is_array($dusitems_temp)) {
      foreach ($dusitems_temp as $it) {
        $suma_pesos_reales += (float)$it->pesobrutoitem;
      }
    }

    $suma_bultos_reales = 0;
    if (is_array($dusbultos_temp)) {
      foreach ($dusbultos_temp as $b) {
        $suma_bultos_reales += (int)$b->cantidadbultos;
      }
    }

    if (!empty($dustotales)) {
      $totales = array(
        "TotalItems"            => $total_items_final,
        "TotalBultos"           => max(1, (int)$dustotales->totalbultos, $suma_bultos_reales),
        "PesoTotalDeclaracion"  => round((float)$suma_pesos_reales, 2)
      );

      // TIPO 202: Forzamos totales a 0 para servicios (Regla Anexo 35)
      $dusencabezado_temp = ModeloDus::showInsT("dus_encabezado", $instructivo);
      if (!empty($dusencabezado_temp) && trim($dusencabezado_temp->codigotipooperacion) == "202") {
        unset($totales["TotalBultos"]);
        unset($totales["PesoTotalDeclaracion"]);
      } elseif (isset($totales["TotalBultos"]) && (int)$totales["TotalBultos"] < 1) {
        // Solo quitamos TotalBultos si es menor a 1 y NO ES 201
        if (trim($dusencabezado_temp->codigotipooperacion) != "201") {
          unset($totales["TotalBultos"]);
        }
      }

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

    // TIPO 202: Exportación de Servicios no tramita Primer Mensaje (AT).
    // Redireccionamos directamente al flujo de Legalización (LEG).
    if (!empty($dusencabezado) && trim($dusencabezado->codigotipooperacion) == "202") {
      return $this->duslegalizacion();
    }

    $auxtipooperacion = "";
    //COMENTARIOS PARCIAL QUITAR COMENTARIOS EN CASO DE DUS PARCIAL
    if (!empty($dusencabezado)) {
      $auxtipooperacion = $dusencabezado->codigotipooperacion;
      $parcialValue = trim(strtoupper($dusencabezado->indicadocumentoparcialdus));
      if ($parcialValue == "1") $parcialValue = "SI";
      if ($parcialValue == "2" || $parcialValue == "") $parcialValue = "NO";

      if (empty($dusencabezado->numerointernodedespacho)) {
        header('Content-Type: application/json; charset=utf-8');
        die(json_encode([
          "cd_error" => 400,
          "txt_error" => "Error de validación: El DUS no tiene asignado un Número Interno de Despacho (Valor vacío o S/I).",
          "respuesta" => []
        ]));
      }

      $encabezado   = array(
        "TipoEnvio"                 => $dusencabezado->tipoenvio,
        "CodigoDespachador"         => $dusencabezado->codigodespachador,
        "CodigoOficinaAduana"       => $dusencabezado->codigooficinaaduana,
        "CodigoTipoOperacion"       => $dusencabezado->codigotipooperacion,
        "NumeroInternoDeDespacho"   => $dusencabezado->numerointernodedespacho,
        "IndicaDocumentoParcialDus" => $parcialValue
      );

      if ($parcialValue == "SI") {
        $encabezado["CorrelativoParcialidadDus"] = $dusencabezado->numeroparcial;
        $encabezado["TotalDocumentosParcialesDus"] = $dusencabezado->totalparcial;
      }

      $encabezado["ObservacionesGenerales"] = $auxobsgenerales;
    } else {
      echo "no";
    }

    //obtener arreglo exportador
    $dusexportador = ModeloDus::showInsT("dus_exportador", $instructivo);
    if (!empty($dusexportador)) {
      $exportador = array(
        "CodigoTipoDocumentoIdentificacion" => substr($dusexportador->codigotipodocumentoidentificacion, -1),
        "RutExportador"                     => $dusexportador->rutexportador,
        "NombreExportador"                  => "", // Dejar vacio NombreExportador, solo enviar ApellidoExportador
        "ApellidoExportador"                => substr(\TextNormalizer::normalize($dusexportador->nombreexportador), 0, 70),
        "PorcentajeExportador"              => round((float)$dusexportador->porcentajeexportador, 1),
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
        "NombreConsignatario" => substr(\TextNormalizer::normalize($dusconsignatario->nombreconsignatario), 0, 70)
      );
    }


    //obtener arreglo exportador
    $dusdestinoytransporte = ModeloDus::showInsT("dus_destino_y_transporte", $instructivo);
    if (!empty($dusdestinoytransporte)) {
      // Tipo de Operacion 227: REEXPORTACIÓN
      if ($auxtipooperacion == "227") {
        $destino_y_transporte = array(
          "CodigoPuertoEmbarque51"                => $dusdestinoytransporte->codigopuertoembarque51,
          "GlosaPuertoEmbarque51"                 => substr(\TextNormalizer::normalize($dusdestinoytransporte->glosapuertoembarque51), 0, 20),
          "TipoCarga"                             => $dusdestinoytransporte->tipocarga,
          "ViaTransporte"                         => $dusdestinoytransporte->viatransporte,
          "CodigoPuertoDeDesembarque51"           => $dusdestinoytransporte->codigopuertodedesembarque51,
          "GlosaPuertoDesembarque51"              => substr(\TextNormalizer::normalize($dusdestinoytransporte->glosapuertodesembarque51), 0, 20),
          "CodigoPaisDestino51"                   => $dusdestinoytransporte->codigopaisdestino51,
          "GlosaPaisDestino51"                    => $dusdestinoytransporte->glosapaisdestino51,
          "NombreCompaniaTransportadora"          => $dusdestinoytransporte->nombrecompaniatransportadora,
          "CodigoPaisCompaniaTransportadora51"    => $dusdestinoytransporte->codigopaiscompaniatransportadora51,
          "RUTCompaniaTransportadora"             => $dusdestinoytransporte->rutcompaniatransportadora,
          "EmisorDocumentoTransporte"             => $dusdestinoytransporte->emisordocumentotransporte,
          "RUTEmisorDocumentoTransporte"          => $dusdestinoytransporte->rutemisordocumentotransporte
        );
        // Tipo de Operacion 211: RANCHO DE EXPORTACIÓN
      } elseif ($auxtipooperacion == "211") {

        $destino_y_transporte = array(
          "CodigoPuertoEmbarque51"                => $dusdestinoytransporte->codigopuertoembarque51,
          "GlosaPuertoEmbarque51"                 => substr(\TextNormalizer::normalize($dusdestinoytransporte->glosapuertoembarque51), 0, 20),
          "RegionOrigen"                          => $dusdestinoytransporte->regionorigen,
          "TipoCarga"                             => $dusdestinoytransporte->tipocarga,
          "ViaTransporte"                         => $dusdestinoytransporte->viatransporte,
          "NombreCompaniaTransportadora"          => $dusdestinoytransporte->nombrecompaniatransportadora,
          "CodigoPaisCompaniaTransportadora51"    => $dusdestinoytransporte->codigopaiscompaniatransportadora51,
          "RUTCompaniaTransportadora"             => $dusdestinoytransporte->rutcompaniatransportadora,
          "EmisorDocumentoTransporte"             => $dusdestinoytransporte->emisordocumentotransporte,
          "RUTEmisorDocumentoTransporte"          => $dusdestinoytransporte->rutemisordocumentotransporte
        );
      } elseif ($auxtipooperacion == "220") {
        $destino_y_transporte = array(
          "CodigoPuertoEmbarque51"                => $dusdestinoytransporte->codigopuertoembarque51,
          "GlosaPuertoEmbarque51"                 => substr(\TextNormalizer::normalize($dusdestinoytransporte->glosapuertoembarque51), 0, 20),
          "TipoCarga"                             => $dusdestinoytransporte->tipocarga,
          "ViaTransporte"                         => $dusdestinoytransporte->viatransporte,
          "CodigoPuertoDeDesembarque51"           => $dusdestinoytransporte->codigopuertodedesembarque51,
          "GlosaPuertoDesembarque51"              => substr(\TextNormalizer::normalize($dusdestinoytransporte->glosapuertodesembarque51), 0, 20),
          "CodigoPaisDestino51"                   => $dusdestinoytransporte->codigopaisdestino51,
          "GlosaPaisDestino51"                    => $dusdestinoytransporte->glosapaisdestino51,
          "NombreCompaniaTransportadora"          => $dusdestinoytransporte->nombrecompaniatransportadora,
          "CodigoPaisCompaniaTransportadora51"    => $dusdestinoytransporte->codigopaiscompaniatransportadora51,
          "RUTCompaniaTransportadora"             => $dusdestinoytransporte->rutcompaniatransportadora,
          "EmisorDocumentoTransporte"             => $dusdestinoytransporte->emisordocumentotransporte,
          "RUTEmisorDocumentoTransporte"          => $dusdestinoytransporte->rutemisordocumentotransporte
        );
      } elseif ($auxtipooperacion == "201") {
        // Tipo de Operacion 201: SALIDA DE MERCANCÍAS SIN CARÁCTER COMERCIAL
        $destino_y_transporte = array(
          "CodigoPuertoEmbarque51"                => $dusdestinoytransporte->codigopuertoembarque51,
          "GlosaPuertoEmbarque51"                 => substr(\TextNormalizer::normalize($dusdestinoytransporte->glosapuertoembarque51), 0, 20),
          "ViaTransporte"                         => $dusdestinoytransporte->viatransporte,
          "CodigoPuertoDeDesembarque51"           => $dusdestinoytransporte->codigopuertodedesembarque51,
          "GlosaPuertoDesembarque51"              => substr(\TextNormalizer::normalize($dusdestinoytransporte->glosapuertodesembarque51), 0, 20),
          "CodigoPaisDestino51"                   => $dusdestinoytransporte->codigopaisdestino51,
          "GlosaPaisDestino51"                    => $dusdestinoytransporte->glosapaisdestino51,
          "NombreCompaniaTransportadora"          => $dusdestinoytransporte->nombrecompaniatransportadora,
          "CodigoPaisCompaniaTransportadora51"    => $dusdestinoytransporte->codigopaiscompaniatransportadora51,
          "RUTCompaniaTransportadora"             => $dusdestinoytransporte->rutcompaniatransportadora,
          "EmisorDocumentoTransporte"             => $dusdestinoytransporte->emisordocumentotransporte,
          "RUTEmisorDocumentoTransporte"          => $dusdestinoytransporte->rutemisordocumentotransporte
        );
      } else {
        // Tipo de Operacion 200: EXPORTACIÓN NORMAL (DEFAULT)
        $destino_y_transporte = array(
          "CodigoPuertoEmbarque51"                => $dusdestinoytransporte->codigopuertoembarque51,
          "GlosaPuertoEmbarque51"                 => substr(\TextNormalizer::normalize($dusdestinoytransporte->glosapuertoembarque51), 0, 20),
          "RegionOrigen"                          => $dusdestinoytransporte->regionorigen,
          "TipoCarga"                             => $dusdestinoytransporte->tipocarga,
          "ViaTransporte"                         => $dusdestinoytransporte->viatransporte,
          "CodigoPuertoDeDesembarque51"           => $dusdestinoytransporte->codigopuertodedesembarque51,
          "GlosaPuertoDesembarque51"              => substr(\TextNormalizer::normalize($dusdestinoytransporte->glosapuertodesembarque51), 0, 20),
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
        // Anexo 51-23: Tipo de Bulto: 80 - PALLET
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

            // Anexo 51-2: Tipos de Operación: 227 - REEXPORTACIÓN
            if ($auxtipooperacion == "227") {

              $bultos[] =  array(
                "SecuencialBulto"   => $value->secuencialbulto,
                "CodigoBulto51"     => $value->codigobulto51,
                "CantidadBultos"    => $value->cantidadbultos,
                "IdentificacionBulto"  =>  $value->nombre,
                "Subcontinente"     => $value->subcontinente
              );
              // Anexo 51-2: Tipos de Operación: 211 - RANCHO DE EXPORTACIÓN
            } elseif ($auxtipooperacion == "211") {
              $bultos[] =  array(
                "SecuencialBulto"   => $value->secuencialbulto,
                "CodigoBulto51"     => $value->codigobulto51,
                "CantidadBultos"    => $value->cantidadbultos,
                "IdentificacionBulto"  =>  $value->nombre
              );
            } elseif ($auxtipooperacion == "220") {
              $bultos[] =  array(
                "SecuencialBulto"   => $value->secuencialbulto,
                "CodigoBulto51"     => $value->codigobulto51,
                "CantidadBultos"    => $value->cantidadbultos,
                "IdentificacionBulto"  =>  $value->nombre
              );
            } else {

              $bulto_tmp =  array(
                "SecuencialBulto"   => $value->secuencialbulto,
                "CodigoBulto51"     => $value->codigobulto51,
                "CantidadBultos"    => $value->cantidadbultos
              );

              // IdentificacionBulto debe ir ANTES de Subcontinente según XSD
              // Anexo 51-23: Tipo de Bulto: 13 - ROLLO, 22 - CAJA CARTON o Tipo de Operación: 200, 201 (Obligatorio)
              // Aduana: NO DEBE CONSIGNAR IDENTIFICACION DE BULTOS CUANDO SE TRATA DE CONTENEDORES (73, 74, 75, 76, 77, 78)
              $contenedores = ["73", "74", "75", "76", "77", "78"];
              $isContenedor = in_array($value->codigobulto51, $contenedores);

              if (!$isContenedor && (in_array($value->codigobulto51, ["13", "22"]) || in_array($auxtipooperacion, ["200", "201"]))) {
                $bulto_tmp["IdentificacionBulto"] = !empty($value->nombre) ? $value->nombre : (!empty($value->bultodsc) ? $value->bultodsc : "SIN MARCA");
              }

              if (!empty($value->subcontinente)) {
                $bulto_tmp["Subcontinente"] = $value->subcontinente;
              }

              $bultos[] = $bulto_tmp;
            }


            $auxestado++;
          } else {

            $bulto_tmp = array(
              "SecuencialBulto"   => $value->secuencialbulto,
              "CodigoBulto51"     => $value->codigobulto51,
              "CantidadBultos"    => $value->cantidadbultos
            );

            $contenedores = ["73", "74", "75", "76", "77", "78"];
            if (!in_array($value->codigobulto51, $contenedores)) {
              $bulto_tmp["IdentificacionBulto"] = !empty($value->nombre) ? $value->nombre : (!empty($value->bultodsc) ? $value->bultodsc : "SIN MARCA");
            }

            if (!empty($value->subcontinente)) {
              $bulto_tmp["Subcontinente"] = $value->subcontinente;
            }

            array_push($bultos, $bulto_tmp);
          }
        }
      }
    } else {

      //   echo "no llega bults";
    }



    // Validación Aduana: NO DEBE CONSIGNAR IDENTIFICACION DE BULTOS PARA REEXPORTACION (227)
    if ($auxtipooperacion == "227") {
      if (!empty($bultos)) {
        foreach ($bultos as &$bulto_arr) {
          if (isset($bulto_arr["IdentificacionBulto"])) {
            unset($bulto_arr["IdentificacionBulto"]);
          }
        }
        unset($bulto_arr);
      }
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
          $doc_transporte = array("NombreNave" => $nombrenave);
          if (!isset($destino_y_transporte["ViaTransporte"]) || $destino_y_transporte["ViaTransporte"] != "3") {
            $doc_transporte["RutaNumeroDeNave"] = substr(trim($value->rutanumerodenave), 0, 10);
          }
          $documentos_de_transporte[] = $doc_transporte;

          $auxestado++;
        } else {

          $doc_transporte = array("NombreNave" => $value->nombrenave);
          if (!isset($destino_y_transporte["ViaTransporte"]) || $destino_y_transporte["ViaTransporte"] != "3") {
            $doc_transporte["RutaNumeroDeNave"] = substr(trim($value->rutanumerodenave), 0, 10);
          }
          array_push($documentos_de_transporte, $doc_transporte);
        }
      }
    } else {

      // no llega doc transporte
      // Fix para Tipo 211: RANCHO DE EXPORTACIÓN (Aduana exige Docto Transporte aunque sea Rancho)
      if ($auxtipooperacion == "211") {
        $nombrenave = "S/N";
        if (isset($destino_y_transporte["NombreCompaniaTransportadora"]) && !empty($destino_y_transporte["NombreCompaniaTransportadora"])) {
          $nombrenave = substr(trim($destino_y_transporte["NombreCompaniaTransportadora"]), 0, 20);
        }
        $documentos_de_transporte = array();
        $documentos_de_transporte[] = array(
          "NombreNave" => $nombrenave
        );
      }
    }


    //obtener arreglo antecedentesfinancieros
    $dusantecedentesfinancieros = ModeloDus::showInsTAF("dus_antecedentes_financieros", $instructivo);
    $auxregsusp = !empty($dusantecedentesfinancieros) ? $dusantecedentesfinancieros->regsusp : "";
    if (!empty($dusantecedentesfinancieros)) {
      // Anexo 51-2: Tipos de Operación: 211 - RANCHO DE EXPORTACIÓN
      if ($auxtipooperacion == "211") {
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
    // BLINDAJE BACKEND: Límite de 100 ítems
    self::validarLimiteItems($dusitems, "El Instructivo");

    if (!empty($dusitems)) {

      $auxestado = 1;
      foreach ($dusitems as $key => $value) {

        // OBTENER OBSERVACIONES DEL ITEM
        $itemsobs = null;
        $itemslista = null;
        $auxid = $value->id;
        $auxvariedad  = $value->nombrevariedad;

        $dusitemsobs = ModeloDus::showsitemobs("dus_item_Observaciones", $auxvariedad, $instructivo);

        //observaciones aogrupadas para variedades repetidas

        /*
        $dusitemsobs2 = ModeloDus::showsitemobs2("dus_item_Observaciones", $auxvariedad, $instructivo);
       


        if (!empty($dusitemsobs)) {
          $auxestado2 = 1;
          foreach ($dusitemsobs as $key => $value2) {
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
      */
        $auxitemid = $value->id;
        $dusitemsobs = ModeloDus::showsitemobs3("dus_item_Observaciones",  $auxitemid, $instructivo);

        //SOLUCION VARIEDADES DUPLICADAS
        $cantidadvariedad = 1;
        $auxestado2 = 1;


        if (!empty($dusitemsobs)) {
          $auxestado2 = 1;
          foreach ($dusitemsobs as $key => $value2) {

            // Filtrar observaciones inválidas según XSD (minInclusive 1)
            if (empty($value2->codigoobservacion) || (int)$value2->codigoobservacion < 1) {
              continue;
            }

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
            } elseif ($value2->codigoobservacion == "95") {
              $valorObs = trim($value2->valorobservacion);
              $glosaObs = trim($value2->glosaobservacion);
              if ($auxtipooperacion == "220") {
                if ($valorObs == "CR") {
                  $glosaObs = "REPARACION";
                } elseif ($valorObs == "CP") {
                  $glosaObs = "PROCESAMIENTO";
                }
              }

              if ($auxestado2 == 1) {
                $itemsobs[] =  array(
                  "CodigoObservacion" => "95",
                  "ValorObservacion"  => substr($valorObs, 0, 10),
                  "GlosaObservacion"  => $glosaObs
                );

                $auxestado2++;
              } else {

                array_push($itemsobs,  array(
                  "CodigoObservacion" => "95",
                  "ValorObservacion"  => substr($valorObs, 0, 10),
                  "GlosaObservacion"  => $glosaObs
                ));
              }
            } else {

              if ($auxestado2 == 1) {
                $itemsobs[] =  array(
                  "CodigoObservacion" => $value2->codigoobservacion,
                  "ValorObservacion"  => substr(trim($value2->valorobservacion), 0, 10),
                  "GlosaObservacion"  => $value2->glosaobservacion
                );

                $auxestado2++;
              } else {

                array_push($itemsobs,  array(
                  "CodigoObservacion" => $value2->codigoobservacion,
                  "ValorObservacion"  => substr(trim($value2->valorobservacion), 0, 10),
                  "GlosaObservacion"  => $value2->glosaobservacion
                ));
              }
            }
          }
        }

        // BLINDAJE: Asegurar Observación 61 (Booking) en el primer ítem (Secuencia 0)
        // Según Anexo 35, debe ir obligatoriamente en el primer ítem para transporte marítimo.
        $found61 = false;
        if (!empty($itemsobs)) {
          foreach ($itemsobs as $obs) {
            if ($obs["CodigoObservacion"] == "61") {
              $found61 = true;
              break;
            }
          }
        }

        if ($key === 0 && !$found61 && !empty($booking)) {
          $newObs61 = array(
            "CodigoObservacion" => "61",
            "GlosaObservacion"  => $booking
          );
          if (empty($itemsobs)) {
            $itemsobs = array($newObs61);
          } else {
            array_push($itemsobs, $newObs61);
          }
        }

        $auxAtribAT = \TextNormalizer::normalize($value->descriptor);
        $longitudItemAT = mb_strlen($auxAtribAT);
        $itemslista = array();

        if ($longitudItemAT <= 70) {
          $itemslista = array(
            "SecuenciaAtributo" => "1",
            "NombreAtributo" => "NOMBRE",
            "ValorAtributo" => $auxAtribAT
          );
        } else {
          $itemslista[] = array(
            "SecuenciaAtributo" => "1",
            "NombreAtributo"    => "NOMBRE",
            "ValorAtributo"     => mb_substr($auxAtribAT, 0, 70)
          );
          $offsetAT = 70;
          $secuenciaAT = 2;
          while ($offsetAT < $longitudItemAT && $secuenciaAT <= 7) {
            $itemslista[] = array(
              "SecuenciaAtributo" => (string)$secuenciaAT,
              "NombreAtributo"    => "ATRIBUTO " . str_pad($secuenciaAT - 1, 2, "0", STR_PAD_LEFT),
              "ValorAtributo"     => mb_substr($auxAtribAT, $offsetAT, 30)
            );
            $offsetAT += 30;
            $secuenciaAT++;
          }
        }


        $auxpesobruto =  $value->pesobrutoitem;
        $auxpesobruto = str_pad($auxpesobruto, 12, '0', STR_PAD_LEFT);

        $auxfobus = $value->fobus;
        $auxfobus = str_pad($auxfobus, 12, '0', STR_PAD_LEFT);
        $auxfobunitario = $value->fobunitario;
        if ((float)$value->pesonetoitem > 0) {
          $auxfobunitario = round((float)$value->fobus / (float)$value->pesonetoitem, 6);
        }
        $auxfobunitario =  Dus::formatearcampo($auxfobunitario, 16, "0");

        $auxfobus   =  Dus::formatearcampo($auxfobus, 12, "0");

        $auxpesobruto   =  Dus::formatearcampo($auxpesobruto, 12, "0");

        $item_array = array(
          "SecuencialItem" => $value->secuencialitem,
          "CodigoArancel" => $value->codigoarancel,
          "CodigoArancelUDM" => $value->codigoaranceludm,
          "CantidadDeMercancias" =>  round((float)$value->pesonetoitem, 4),
        );
        // Aduana exige NO consignar FobUnitario para la Op 201, solo FobUs
        if ($auxtipooperacion != "201") {
          $item_array["FobUnitario"] = round((float)$auxfobunitario, 6);
        }
        $item_array["FobUs"] = round((float)($auxestado == 1 ? $auxfobus : $value->fobus), 2);
        $item_array["PesoBrutoItem"] = round((float)($auxestado == 1 ? $auxpesobruto : $value->pesobrutoitem), 2);
        $item_array["Observaciones"] = $itemsobs;
        $item_array["ListaDeAtributoProducto"] = $itemslista;

        if ($auxestado == 1) {
          $items[] = $item_array;
        } else {
          array_push($items, $item_array);
        }
      }
    } else {

      // echo "no llega items... ";
    }

    //var_dump($items);
    //exit;



    //obtener vistos buenos
    $vb = array();
    // No se envían en el primer envío si la Tipo de Especie es id = 2 (CONGELADOS)
    if ($dusencabezado->tipoespecie != 2) {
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
      }
    }
    if ($auxtipooperacion == "220") {
      $RegSus = array("PlazoVigenciaRegSusp"  => (!empty($auxregsusp) ? $auxregsusp : "0"));
    }

    // Anexo 51-2 Tipo de Operacion: 227 - REEXPORTACIÓN
    $arreglo_datos = array(
      "Encabezado"             => $encabezado,
      "Totales"                => $totales,
      "Exportador"             => $exportador,
      "Consignatario"          => $consignatario,
      "DestinoyTransporte"     => $destino_y_transporte,
      "AntecedentesFinancieros" => $antecedentesfinancieros,
      "Items"                  => $items
    );
    if ($auxtipooperacion == "227") {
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
      // Tipo de Operacion 211: RANCHO DE EXPORTACIÓN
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
    } elseif ($auxtipooperacion == "220") {
      $arreglo_datos = array(
        "Encabezado"                => $encabezado,
        "Totales"                   => $totales,
        "Exportador"                => $exportador,
        "Consignatario"             => $consignatario,
        "DestinoyTransporte"        => $destino_y_transporte,
        "Bultos"                    => $bultos,
        "DocumentosDeTransporte"    => $documentos_de_transporte,
        "RegimenSuspensivo"         => $RegSus,
        "Items"                     => $items,
        "VistosBuenos"              => $vb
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

    if ($auxtipooperacion == "201") {
      unset($arreglo_datos["AntecedentesFinancieros"]);
    } elseif ($auxtipooperacion == "227") {
      // Reexportación (227) exige enviar ValorTotalFOB aunque no los demás antecedentes
      $arreglo_datos["AntecedentesFinancieros"] = array(
        "ValorTotalFOB" => isset($antecedentesfinancieros["ValorTotalFOB"]) ? $antecedentesfinancieros["ValorTotalFOB"] : 0
      );
    } elseif ($auxtipooperacion == "220") {
      $arreglo_datos["AntecedentesFinancieros"] = array(
        "ValorTotalFOB" => isset($antecedentesfinancieros["ValorTotalFOB"]) ? $antecedentesfinancieros["ValorTotalFOB"] : 0
      );
      if (isset($arreglo_datos["DestinoyTransporte"])) {
        unset($arreglo_datos["DestinoyTransporte"]["RegionOrigen"]);
        unset($arreglo_datos["DestinoyTransporte"]["CodigoPaisAdquisicion51"]);
      }
    }

    $time_start = microtime(true);

    /**  LLAMAMIENTO A LA ADUANA */
    ob_start();
    $recibe_dus = new RecibeDUS();
    $xml = $recibe_dus->obt_xml($arreglo_datos);

    $serv = $this->instanciarServiciosAduana($dusencabezado->codigodespachador ?? null);

    $resp = $serv->recibe_dus($xml, $instructivo);
    $debug_output = ob_get_clean();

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
    $registroaduana = ModeloDus::registroaduana("log_aduana", $id, $texto_resp, "SI", "AT-1");
    //********************** */

    echo json_encode($resp);
    // file_put_contents($logPath, "[" . date("Y-m-d H:i:s") . "] XML AT: $instructivo \n" . $xml . "\n\n", FILE_APPEND);

    return;
  }

  /**
   * Genera el XML y consume WS Aduana para DUS Tipo 202 (Exportación de Servicios).
   *
   * @param int $id ID del instructivo a legalizar
   * @return void
   * @api
   */

  /**
   * Construye el arreglo de datos XML para DUS Tipo 202 (Exportación de Servicios).
   * 
   * @api
   * @param int|string $instructivo ID del instructivo
   * @return array
   */
  public function buildArregloDatos202($instructivo)
  {
    // 1. OBTENER DATOS
    $dustotales = ModeloDus::showInsT("dus_totales", $instructivo);
    $dusencabezado = ModeloDus::showInsT("dus_encabezado", $instructivo);
    $dusexportador = ModeloDus::showInsT("dus_exportador", $instructivo);
    $dusconsignatario = ModeloDus::showInsT("dus_consignatario", $instructivo);
    $dusdestinoytransporte = ModeloDus::showInsT("dus_destino_y_transporte", $instructivo);
    $dusaf = ModeloDus::showInsT("dus_antecedentes_financieros", $instructivo);
    $dusitems = ModeloDus::showsIns("dus_items", $instructivo);

    // BLINDAJE BACKEND: Límite de 100 ítems
    self::validarLimiteItems($dusitems, "La Exportación de Servicios");

    if (empty($dusencabezado)) {
      throw new \Exception("ERROR: DUS no encontrado para instructivo " . $instructivo);
    }

    // 2. ENCABEZADO (Iniciamos con LEG para servicios)
    $encabezado = array(
      "TipoEnvio"                 => "LEG",
      "CodigoDespachador"         => $dusencabezado->codigodespachador,
      "CodigoOficinaAduana"       => $dusencabezado->codigooficinaaduana,
      "CodigoTipoOperacion"       => "202",
      "NumeroInternoDeDespacho"   => $dusencabezado->numerointernodedespacho,
      "IndicaDocumentoParcialDus" => "NO",
      "ObservacionesGenerales"    => $dustotales->obsgenerales
    );

    // 3. TOTALES
    $dusitems_temp = ModeloDus::showsIns("dus_items", $instructivo);
    $real_items = is_array($dusitems_temp) ? count($dusitems_temp) : 0;
    $total_items_final = max(1, (int)$dustotales->totalitems, $real_items);
    $totales = array("TotalItems" => $total_items_final);

    // 4. EXPORTADOR
    $exportador = array(
      "CodigoTipoDocumentoIdentificacion" => substr($dusexportador->codigotipodocumentoidentificacion, -1),
      "RutExportador"                     => $dusexportador->rutexportador,
      "NombreExportador"                  => "",
      "ApellidoExportador"                => substr(strtoupper(\TextNormalizer::normalize($dusexportador->nombreexportador)), 0, 70),
      "PorcentajeExportador"              => round((float)$dusexportador->porcentajeexportador, 1),
      "DireccionExportador"               => substr(strtoupper(\TextNormalizer::normalize($dusexportador->direccionexportador)), 0, 50),
      "ComunaExportador"                  => substr(strtoupper(\TextNormalizer::normalize($dusexportador->comunaexportador)), 0, 20),
      "EmailExportador"                   => substr(strtoupper(\TextNormalizer::normalize($dusexportador->emailexportador)), 0, 20)
    );

    // 5. CONSIGNATARIO
    $consignatario = array("NombreConsignatario" => strtoupper($dusconsignatario->nombreconsignatario));

    // 6. DESTINO Y TRANSPORTE (Minimalista para Servicios)
    $destino_y_transporte = array(
      "RegionOrigen"           => $dusdestinoytransporte->regionorigen,
      "CodigoPaisDestino51"    => $dusdestinoytransporte->codigopaisdestino51,
      "GlosaPaisDestino51"     => strtoupper(mb_substr($dusdestinoytransporte->glosapaisdestino51, 0, 20)),
      "CodigoPaisAdquisicion51" => $dusdestinoytransporte->codigopaisadquisicion51
    );
    // Error 951: ViaTransporte debe ser omitido para servicios.

    // 7. ANTECEDENTES FINANCIEROS (Consistencia 202)
    // Se calcula sumando los items para evitar error si dus_totales.valorfobtotal está en 0
    $sumFobItems = 0;
    if (is_array($dusitems_temp)) {
      foreach ($dusitems_temp as $it) {
        $sumFobItems += (float)$it->fobus;
      }
    }
    $fob_total = round($sumFobItems, 2);

    // Equivalencia financiera estricta: Sin soporte material, CIF = FOB.
    // Exigido por auditoría matemática Aduana (Anexo 35) en etapa LEG (Evita: TOTAL VALOR CIF ERRONEO).
    $antecedentesfinancieros = array(
      "FechaPagoOperacion"         => $dusaf->fechapago, // Requerido como Fecha Informe (Error 603)
      "CodigoMoneda51"             => $dusaf->codigomoneda51,
      "ModalidadVenta"             => $dusaf->modalidadventa,
      "ClausulaVentaTransaccion51" => $dusaf->clausulaventatransaccion51,
      "CodigoFormaPago"            => $dusaf->codigoformapago,
      "ValorClausulaVenta"         => $fob_total,
      "ValorLiquidoRetorno"        => $fob_total, // Debe igualar FOB (Error 341)
      "ValorTotalFOB"              => $fob_total,
      "MontoTotalCif"              => $fob_total  // Cuadratura financiera LEG obligatoria
    );

    // Se eliminan: Comisiones, OtrosGastos.

    // 8. ITEMS
    $items = array();
    foreach ($dusitems as $item) {
      $auxDescriptorItem = $item->descriptor;
      $auxAtribpre = $auxDescriptorItem;

      // ERROR 942 y 946: Formato estricto para nombre de servicio (Anexo 35).
      // Espacios 1 al 8: Código.
      // Espacios 9 al 16: Blancos (Exactamente 8 espacios).
      // Espacios 17 en adelante: Glosa.
      $partes = explode(";", $auxDescriptorItem);
      if (count($partes) > 1) {
        $codigo_servicio = substr(trim($partes[0]), 0, 8);
        // Retener todo el resto de la descripción ingresada por el usuario
        $descripcion = trim(implode(";", array_slice($partes, 1)));
      } else {
        $codigo_servicio = substr(trim($item->codigoarancel), 0, 8);
        $descripcion = trim($auxDescriptorItem);
      }
      // Construimos el bloque de 16 caracteres iniciales (Código 8 + Blancos 8)
      $auxAtribpre = str_pad($codigo_servicio, 8, " ", STR_PAD_RIGHT) . str_repeat(" ", 8) . $descripcion;

      // Fragmentación dinámica (Aduana permite hasta Atributo 06 / Secuencia 7)
      $auxAtrib = mb_substr($auxAtribpre, 0, 249);
      $longitudItem = mb_strlen($auxAtrib);
      $itemslista = array();

      if ($longitudItem <= 70) {
        $itemslista = array(
          "SecuenciaAtributo" => "1",
          "NombreAtributo"    => "NOMBRE",
          "ValorAtributo"     => $auxAtrib
        );
      } else {
        $itemslista[] = array(
          "SecuenciaAtributo" => "1",
          "NombreAtributo"    => "NOMBRE",
          "ValorAtributo"     => mb_substr($auxAtrib, 0, 70)
        );
        $offset = 70;
        $secuencia = 2;
        while ($offset < $longitudItem && $secuencia <= 7) {
          $itemslista[] = array(
            "SecuenciaAtributo" => (string)$secuencia,
            "NombreAtributo"    => "ATRIBUTO " . str_pad($secuencia - 1, 2, "0", STR_PAD_LEFT),
            "ValorAtributo"     => mb_substr($auxAtrib, $offset, 30)
          );
          $offset += 30;
          $secuencia++;
        }
      }

      // Obtener observaciones del item (solo por si en un futuro aplica otra validación, pero por ahora se ignora Valor)
      $auxitemid = $item->id;
      $dusitemsobs = ModeloDus::showsitemobs3("dus_item_Observaciones", $auxitemid, $instructivo);

      // Por normativa para Tipo 202 SOLO se enviará el código de observación 82 y NO se envía VALOR
      $obs82 = array(
        "CodigoObservacion" => "82",
        "GlosaObservacion"  => substr(strtoupper(\TextNormalizer::normalize("Servicio sin soporte material")), 0, 30)
      );

      $itemsobs = array($obs82);

      $items[] = array(
        "SecuencialItem"          => $item->secuencialitem,
        "CodigoArancel"           => $item->codigoarancel,
        "FobUs"                   => round((float)$item->fobus, 2),
        "Observaciones"           => $itemsobs,
        "ListaDeAtributoProducto" => $itemslista
      );
    }

    // 9. VISTOS BUENOS (Opcional para servicios)
    $dusvb = ModeloDus::showsInsVB("dus_vistosbuenos", $instructivo);
    $vb = array();
    if (!empty($dusvb)) {
      $aux_seq_vb = 1;
      foreach ($dusvb as $v) {
        if ($v->seleccionado == 1) {
          $vb[] = array(
            "SecuencialVistoBueno"      => $aux_seq_vb++,
            "CodigoVistoBueno51"        => $v->codigo,
            "ResolucionVistoBueno"      => $v->serie,
            "FechaResolucionVistoBueno" => $v->fechavb,
            "GlosaVistoBueno51"         => $v->glosa
          );
        }
      }
    }

    // 10. DOCUMENTOS DE TRANSPORTE (Factura para 202)
    $dusdoctrans = ModeloDus::showsIns("dus_documentos_de_transporte", $instructivo);
    $doctos_transp = array();
    if (!empty($dusdoctrans)) {
      $seq_dt = 1;
      foreach ($dusdoctrans as $dt) {
        $doctos_transp[] = array(
          "SecuencialDocTransporte"             => $seq_dt++,
          "NumeroDocumentoTransporte"           => substr(trim($dt->numerodocumento), 0, 35),
          "FechaGeneracionDocumentoTransporte"  => $dt->fecha
        );
      }
    }

    $arreglo_datos = array(
      "Encabezado"             => $encabezado,
      "Totales"                => $totales,
      "Exportador"             => $exportador,
      "Consignatario"          => $consignatario,
      "DestinoyTransporte"     => $destino_y_transporte,
      "AntecedentesFinancieros" => $antecedentesfinancieros,
      "Items"                  => $items
    );

    if (!empty($vb)) {
      $arreglo_datos["VistosBuenos"] = $vb;
    }

    if (!empty($doctos_transp)) {
      $arreglo_datos["DocumentosDeTransporte"] = $doctos_transp;
    }


    return $arreglo_datos;
  }

  public function tdusf202($id)
  {
    $instructivo = $id;

    $arreglo_datos = $this->buildArregloDatos202($instructivo);

    // 11. ENVÍO A ADUANA (Legalización Directa para Servicios)
    $arreglo_datos["Encabezado"]["TipoEnvio"] = "LEG";

    // Regla Anexo 35 (Servicios Intangibles): Puerto Embarque debe quedar en blanco.
    unset($arreglo_datos["DestinoyTransporte"]["CodigoPuertoEmbarque51"]);
    unset($arreglo_datos["DestinoyTransporte"]["GlosaPuertoEmbarque51"]);
    $recibe_dus = new RecibeDUS();
    $xml = $recibe_dus->obt_xml($arreglo_datos);

    // FIX: Obtener el encabezado para inyectar correctamente el código de despachador
    $dusencabezado = ModeloDus::showInsT("dus_encabezado", $instructivo);

    $serv = $this->instanciarServiciosAduana($dusencabezado->codigodespachador ?? null);

    $resp = $serv->recibe_dus($xml, $instructivo);

    ModeloDus::registroaduana("log_aduana", $id, json_encode($resp), "si", "LEG-202");

    // Retornamos la respuesta inmediata. El usuario utilizará el botón de Consulta para el polling.
    echo json_encode($resp);
    return;
  }

  /**
   * Procesa la operación de tdusfXML.
   *
   * @return mixed
   * @api
   */
  public function tdusfXML()
  {


    $id = $_POST["instructivo"];

    $instructivo = $id;



    //OBTENER ENCABEZADO
    $dusencabezado = ModeloDus::showInsT("dus_encabezado", $instructivo);
    $auxtipooperacion = "";

    if (!empty($dusencabezado)) {
      $auxtipooperacion = $dusencabezado->codigotipooperacion;

      $parcialValue = trim(strtoupper($dusencabezado->indicadocumentoparcialdus));
      if ($parcialValue == "1") $parcialValue = "SI";
      if ($parcialValue == "2" || $parcialValue == "") $parcialValue = "NO";

      $encabezado   = array(
        "TipoEnvio"                 => $dusencabezado->tipoenvio,
        "CodigoDespachador"         => $dusencabezado->codigodespachador,
        "CodigoOficinaAduana"       => $dusencabezado->codigooficinaaduana,
        "CodigoTipoOperacion"       => $dusencabezado->codigotipooperacion,
        "NumeroInternoDeDespacho"   => $dusencabezado->numerointernodedespacho,
        "IndicaDocumentoParcialDus" => $parcialValue
      );

      if ($parcialValue == "SI") {
        $encabezado["CorrelativoParcialidadDus"] = $dusencabezado->numeroparcial;
        $encabezado["TotalDocumentosParcialesDus"] = $dusencabezado->totalparcial;
      }
    } else {
      echo "no";
    }




    if ($auxtipooperacion == "202") {
      $arreglo_datos = $this->buildArregloDatos202($instructivo);
      $arreglo_datos["Encabezado"]["TipoEnvio"] = $dusencabezado->tipoenvio ?: "AT";
      unset($arreglo_datos["DestinoyTransporte"]["CodigoPuertoEmbarque51"]);
      unset($arreglo_datos["DestinoyTransporte"]["GlosaPuertoEmbarque51"]);
      $recibe_dus = new RecibeDUS();
      $xml = $recibe_dus->obt_xml($arreglo_datos);
      echo $xml;
      return;
    }

    //obtener arreglo totales
    $dustotales = ModeloDus::showInsT("dus_totales", $instructivo);
    $dusitems_temp = ModeloDus::showsIns("dus_items", $instructivo);
    $real_items = is_array($dusitems_temp) ? count($dusitems_temp) : 0;
    $total_items_final = max(1, (int)$dustotales->totalitems, $real_items);

    if (!empty($dustotales)) {
      $totales = array(
        "TotalItems"            => $total_items_final,
        "TotalBultos"           => $dustotales->totalbultos,
        "PesoTotalDeclaracion"  => round((float)$dustotales->pesototaldeclaracion, 2)
      );
      if ((int)$totales["TotalBultos"] < 1) {
        unset($totales["TotalBultos"]);
      }
    }
    //  var_dump($totales);
    // return;

    //obtener arreglo exportador
    $dusexportador = ModeloDus::showInsT("dus_exportador", $instructivo);
    if (!empty($dusexportador)) {
      $exportador = array(
        "CodigoTipoDocumentoIdentificacion" => substr($dusexportador->codigotipodocumentoidentificacion, -1),
        "RutExportador"                     => $dusexportador->rutexportador,
        "NombreExportador"                  => "", // Dejar vacio NombreExportador, solo enviar ApellidoExportador
        "ApellidoExportador"                => substr($dusexportador->apellidoexportador, 0, 70),
        "PorcentajeExportador"              => round((float)$dusexportador->porcentajeexportador, 1),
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

      if ($auxtipooperacion == "220") {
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
          "NombreCompaniaTransportadora"          => $dusdestinoytransporte->nombrecompaniatransportadora,
          "CodigoPaisCompaniaTransportadora51"    => $dusdestinoytransporte->codigopaiscompaniatransportadora51,
          "RUTCompaniaTransportadora"             => $dusdestinoytransporte->rutcompaniatransportadora,
          "EmisorDocumentoTransporte"             => $dusdestinoytransporte->emisordocumentotransporte,
          "RUTEmisorDocumentoTransporte"          => $dusdestinoytransporte->rutemisordocumentotransporte
        );
      } elseif ($auxtipooperacion == "201") {
        $destino_y_transporte = array(
          "CodigoPuertoEmbarque51"                => $dusdestinoytransporte->codigopuertoembarque51,
          "GlosaPuertoEmbarque51"                 => $dusdestinoytransporte->glosapuertoembarque51,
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
      } else {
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
          $bulto_tmp = array(
            "SecuencialBulto"   => $value->secuencialbulto,
            "CodigoBulto51"     => $value->codigobulto51,
            "CantidadBultos"    => $value->cantidadbultos,
          );
          if ($value->codigobulto51 == "13" || $auxtipooperacion == "201") {
            $bulto_tmp["IdentificacionBulto"] = !empty($value->nombre) ? $value->nombre : (!empty($value->bultodsc) ? $value->bultodsc : "SIN MARCA");
          }
          if (!empty($value->subcontinente)) {
            $bulto_tmp["Subcontinente"] = $value->subcontinente;
          }

          if ($auxestado == 1) {
            $bultos[] = $bulto_tmp;
            $auxestado++;
          } else {
            array_push($bultos, $bulto_tmp);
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
            "RutaNumeroDeNave"     => substr(trim($value->rutanumerodenave), 0, 10)
          );

          $auxestado++;
        } else {

          array_push($documentos_de_transporte,  array(
            "NombreNave"   => $value->nombrenave,
            "RutaNumeroDeNave"     => substr(trim($value->rutanumerodenave), 0, 10)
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
      foreach ($dusitems as $key => $value) {

        // OBTENER OBSERVACIONES DEL ITEM
        $itemsobs = null;
        $itemslista = null;
        $auxid = $value->id;
        $auxvariedad = $value->nombrevariedad;

        $dusitemsobs = ModeloDus::showsitemobs("dus_item_Observaciones", $auxvariedad, $instructivo);




        if (!empty($dusitemsobs)) {
          $auxestado2 = 1;
          foreach ($dusitemsobs as $key => $value2) {

            // Filtrar observaciones inválidas según XSD (minInclusive 1)
            if (empty($value2->codigoobservacion) || (int)$value2->codigoobservacion < 1) {
              continue;
            }
            if ($value2->codigoobservacion == "95") {
              $valorObs = trim($value2->valorobservacion);
              $glosaObs = trim($value2->glosaobservacion);
              if ($auxtipooperacion == "220") {
                if ($valorObs == "CR") {
                  $glosaObs = "REPARACION";
                } elseif ($valorObs == "CP") {
                  $glosaObs = "PROCESAMIENTO";
                }
              }

              if ($auxestado2 == 1) {
                $itemsobs[] =  array(
                  "CodigoObservacion" => "95",
                  "ValorObservacion"  => substr($valorObs, 0, 10),
                  "GlosaObservacion"  => $glosaObs
                );

                $auxestado2++;
              } else {

                array_push($itemsobs,  array(
                  "CodigoObservacion" => "95",
                  "ValorObservacion"  => substr($valorObs, 0, 10),
                  "GlosaObservacion"  => $glosaObs
                ));
              }
            } else {
              if ($auxestado2 == 1) {
                $itemsobs[] =  array(
                  "CodigoObservacion" => $value2->codigoobservacion,
                  "ValorObservacion"  => substr(trim($value2->valorobservacion), 0, 10),
                  "GlosaObservacion"  =>  $value2->glosaobservacion
                );

                $auxestado2++;
              } else {

                array_push($itemsobs,  array(
                  "CodigoObservacion" => $value2->codigoobservacion,
                  "ValorObservacion"  => substr(trim($value2->valorobservacion), 0, 10),
                  "GlosaObservacion"  => $value2->glosaobservacion
                ));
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

        $auxAtribAT = \TextNormalizer::normalize($value->descriptor);
        $longitudItemAT = mb_strlen($auxAtribAT);
        $itemslista = array();

        if ($longitudItemAT <= 70) {
          $itemslista = array(
            "SecuenciaAtributo" => "1",
            "NombreAtributo" => "NOMBRE",
            "ValorAtributo" => $auxAtribAT
          );
        } else {
          $itemslista[] = array(
            "SecuenciaAtributo" => "1",
            "NombreAtributo"    => "NOMBRE",
            "ValorAtributo"     => mb_substr($auxAtribAT, 0, 70)
          );
          $offsetAT = 70;
          $secuenciaAT = 2;
          while ($offsetAT < $longitudItemAT && $secuenciaAT <= 7) {
            $itemslista[] = array(
              "SecuenciaAtributo" => (string)$secuenciaAT,
              "NombreAtributo"    => "ATRIBUTO " . str_pad($secuenciaAT - 1, 2, "0", STR_PAD_LEFT),
              "ValorAtributo"     => mb_substr($auxAtribAT, $offsetAT, 30)
            );
            $offsetAT += 30;
            $secuenciaAT++;
          }
        }

        $auxpesobruto =  $value->pesobrutoitem;
        $auxpesobruto = str_pad($auxpesobruto, 12, '0', STR_PAD_LEFT);

        $auxfobus = $value->fobus;
        $auxfobus = str_pad($auxfobus, 12, '0', STR_PAD_LEFT);
        $auxfobunitario = $value->fobunitario;
        if ((float)$value->pesonetoitem > 0) {
          $auxfobunitario = round((float)$value->fobus / (float)$value->pesonetoitem, 6);
        }
        $auxfobunitario =  Dus::formatearcampo($auxfobunitario, 16, "0");

        $auxfobus   =  Dus::formatearcampofobus($auxfobus, 12, "0");

        $auxpesobruto   =  Dus::formatearcampo($auxpesobruto, 12, "0");

        $item_array = array(
          "SecuencialItem" => $value->secuencialitem,
          "CodigoArancel" => $value->codigoarancel,
          "CodigoArancelUDM" => $value->codigoaranceludm,
          "CantidadDeMercancias" =>  round((float)$value->pesonetoitem, 4),
        );
        if ($auxtipooperacion != "201") {
          $item_array["FobUnitario"] = round((float)$auxfobunitario, 6);
        }
        $item_array["FobUs"] = round((float)($auxestado == 1 ? $auxfobus : $value->fobus), 2);
        $item_array["PesoBrutoItem"] = round((float)($auxestado == 1 ? $auxpesobruto : $value->pesobrutoitem), 2);
        $item_array["Observaciones"] = $itemsobs;
        $item_array["ListaDeAtributoProducto"] = $itemslista;

        if ($auxestado == 1) {
          $items[] = $item_array;
        } else {
          array_push($items, $item_array);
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

    if ($auxtipooperacion == "211") {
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

    if ($auxtipooperacion == "201") {
      unset($arreglo_datos["AntecedentesFinancieros"]);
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

  /**
   * Consulta el estado de un DUS en Aduana.
   * 
   * @param array $params Arreglo con la clave 'consultadus' (ID del DUS).
   * @return void
   */
  public function consultadus($params)
  {
    $idDUS = $params["consultadus"];

    // 1. Intentar obtener por ID técnico (instructivo)
    $dusencabezado = ModeloDus::showInsT("dus_encabezado", $idDUS);

    // 2. Si no se encuentra, intentar buscar por numerointernodedespacho (Soporte para 94962)
    if (empty($dusencabezado)) {
      $stmt = Conexion::conectar()->prepare("SELECT * FROM dus_encabezado WHERE numerointernodedespacho = :id LIMIT 1");
      $stmt->execute(['id' => $idDUS]);
      $dusencabezado = $stmt->fetch(PDO::FETCH_OBJ);
    }

    $tipoEnvio = "AT"; // Por defecto consulta Primer Mensaje
    $despachoXML = $idDUS;
    $idLog = $idDUS;

    if (!empty($dusencabezado)) {
      $idLog = $dusencabezado->instructivo;
      $despachoXML = $dusencabezado->numerointernodedespacho;

      // REGLA: Para Tipo 202 (Servicios) o si se configuró LEG en DB, usamos LEG
      if (trim($dusencabezado->codigotipooperacion) == "202" || trim($dusencabezado->tipoenvio) == "LEG") {
        $tipoEnvio = "LEG";
      }
    }

    $codigoDespachador = !empty($dusencabezado->codigodespachador) ? trim($dusencabezado->codigodespachador) : null;

    $consulta = new ConsultaDUS();
    $xml_consulta = $consulta->obt_xml($tipoEnvio, $codigoDespachador, $despachoXML);

    $serv = $this->instanciarServiciosAduana($codigoDespachador ?? null);
    
    $resp = $serv->consulta_dus($xml_consulta, $idLog);

    // Registro de respuesta de consulta
    $texto_resp = json_encode($resp);
    ModeloDus::registroaduana("log_aduana", $idLog, $texto_resp, "si", "AT-2");

    echo json_encode($resp);
  }

  /**
   * Proceso manual para inyectar datos de aceptación de Aduana en un DUS.
   * Se utiliza cuando se obtiene la aceptación por medios externos.
   * 
   * @return void
   */
  public function manualAceptacionDus()
  {
    // Debugging
    error_log("manualAceptacionDus called with: " . json_encode($_POST));

    // Verificación básica de entrada (campos obligatorios)
    if (
      !isset($_POST["instructivo"]) ||
      !isset($_POST["aduanadespacho"]) ||
      !isset($_POST["aduanafecha"])
    ) {
      echo json_encode(array(
        "status" => 400,
        "detalle" => "Faltan parámetros obligatorios: instructivo, aduanadespacho, aduanafecha"
      ));
      return;
    }

    $datos = array(
      "interno"         => $_POST["instructivo"],
      "numero_interno"  => (!empty($_POST["numerointernodedespacho"])) ? $_POST["numerointernodedespacho"] : $_POST["instructivo"],
      "ident"           => $_POST["aduanadespacho"],
      "dvd"             => $_POST["aduanadv"] ?? "",
      "encriptado"      => $_POST["aduanaenc"] ?? "",
      "fecha"           => $_POST["aduanafecha"]
    );

    $respuesta = ModeloDus::manualUpdateAceptacion($datos);
    error_log("manualAceptacionDus model response: " . json_encode($respuesta));

    if (is_array($respuesta) && $respuesta["status"] == "ok") {
      echo json_encode(array(
        "status" => 200,
        "detalle" => "DUS actualizado con éxito",
        "info" => "Enc: {$respuesta['affected_enc']}, Dus: {$respuesta['affected_dus']}"
      ));
    } else {
      echo json_encode(array(
        "status" => 500,
        "detalle" => "Error en la persistencia de datos",
        "error" => $respuesta
      ));
    }
  }

  /**
   * Procesa la operación de consultadusleg.
   *
   * @param mixed $id Parámetros de la petición.
   * @return mixed
   * @api
   */
  public function consultadusleg($id)
  {
    $tipo_envio = "LEG";
    $idDUS =  $id["consultadusleg"];

    // 1. Intentar obtener por ID técnico (instructivo)
    $dusencabezado = ModeloDus::showInsT("dus_encabezado", $idDUS);

    // 2. Si no se encuentra, intentar buscar por numerointernodedespacho
    if (empty($dusencabezado)) {
      $stmt = Conexion::conectar()->prepare("SELECT * FROM dus_encabezado WHERE numerointernodedespacho = :id LIMIT 1");
      $stmt->execute(['id' => $idDUS]);
      $dusencabezado = $stmt->fetch(PDO::FETCH_OBJ);
    }

    $cd_despachador = $_POST["codigodespachador"] ?? (!empty($dusencabezado->codigodespachador) ? trim($dusencabezado->codigodespachador) : null);

    $despachoXML = $idDUS;
    $idLog = $idDUS;

    if (!empty($dusencabezado)) {
      $idLog = $dusencabezado->instructivo;
      $despachoXML = $dusencabezado->numerointernodedespacho;
    }

    $time_start = microtime(true);

    $consulta_dus = new ConsultaDUS();
    $xml_consulta = $consulta_dus->obt_xml($tipo_envio, $cd_despachador, $despachoXML);

    $serv2 = $this->instanciarServiciosAduana($cd_despachador ?? null);
    $resp = $serv2->consulta_dus($xml_consulta, $numero_interno);

    $time_end = microtime(true);
    $execution_time = ($time_end - $time_start);

    // REGISTRO RESPUESTA ADUANA
    $texto_resp = json_encode($resp);
    // IMPORTANTE: Capturamos la salida para evitar corromper el JSON si falla
    ob_start();
    ModeloDus::registroaduana("log_aduana", $idLog, $texto_resp, "si", "LEG-2");
    $posibleError = ob_get_clean();

    // Solo retornamos la respuesta de la aduana
    echo json_encode($resp);
    die();

    //** FIN LLAMADAS SERVICIO ADUANA  */

    $dus = ModeloDus::show("dus_items", $id["tdus2"]);

    if (!empty($dus)) {

      $json = array(

        "status" => 200,
        "detalle" => $dus

      );

      if (!headers_sent()) {
        header('Content-Type: application/json; charset=utf-8');
      }
      echo json_encode($json);
      return;
    } else {

      $json = array(

        "status" => 404,
        "total_registros" => 0,
        "detalles" => "No hay ningún  registrado"

      );

      if (!headers_sent()) {
        header('Content-Type: application/json; charset=utf-8');
      }
      echo json_encode($json);

      return;
    }
  }

  /**
   * Procesa la operación de formatearcampo.
   *
   * @param mixed $campo, $largo, $relleno Parámetros de la petición.
   * @return mixed
   * @api
   */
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

  /**
   * Procesa la operación de formatearcampofobus.
   *
   * @param mixed $campo, $largo, $relleno Parámetros de la petición.
   * @return mixed
   * @api
   */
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


  /**
   * Procesa la operación de duslegalizacion.
   *
   * @return mixed
   * @api
   */
  public function duslegalizacion()
  {
    $id = $_POST["instructivo"];
    $booking = isset($_POST["booking"]) ? trim($_POST["booking"]) : "";
    $instructivo = $id;
    $CodigoTipoOperacion = "";

    // TIPO 202: Redirección obligatoria para centralizar lógica (Anexo 35)
    $dusenc = ModeloDus::showInsT("dus_encabezado", $instructivo);
    if (!empty($dusenc) && trim($dusenc->codigotipooperacion) == "202") {
      return $this->tdusf202($instructivo);
    }
    
    // Inicializar variables para evitar undefined warnings en PHP 8
    $totales = array();
    $totales2 = array();
    $encabezado = array();
    $exportador = array();
    $consignatario = array();
    $destino_y_transporte = array();
    $bultos = array();
    $contenedores = array();
    $documentos_de_transporte = array();
    $RegSus = array();
    $antecedentesfinancieros = array();
    $items = array();
    $vb = array();

    //obtener arreglo totales
    $dustotales = ModeloDus::showInsT("dus_totales", $instructivo);
    $auxvalorseguro = 0;
    $auxvalortotalfob = 0;
    $auxpesototaldeclaracion = $dustotales->pesototaldeclaracion;
    $montototalcif = $dustotales->valorciftotal;

    $dusitems_temp = ModeloDus::showsIns("dus_items", $instructivo);
    $real_items = is_array($dusitems_temp) ? count($dusitems_temp) : 0;
    $total_items_final = max(1, (int)$dustotales->totalitems, $real_items);

    if (!empty($dustotales)) {
      $totales = array(
        "TotalItems"            => $total_items_final,
        "TotalBultos"           => $dustotales->totalbultos,
        "PesoTotalDeclaracion"  => round((float)$auxpesototaldeclaracion, 2)
      );
      $totales2 = array(
        "TotalItems"            => $total_items_final,
        "TotalBultos"           => $dustotales->totalbultos,
        "PesoTotalDeclaracion"  => round((float)$auxpesototaldeclaracion, 2),
        "ObservacionesGenerales"  => $dustotales->obsgenerales
      );
      if ((int)$totales["TotalBultos"] < 1) {
        unset($totales["TotalBultos"]);
      }
      if ((int)$totales2["TotalBultos"] < 1) {
        unset($totales2["TotalBultos"]);
      }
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
      $CodigoTipoOperacion = trim($dusencabezado->codigotipooperacion);
      $parcialValue = trim(strtoupper($dusencabezado->indicadocumentoparcialdus));
      if ($parcialValue == "1") $parcialValue = "SI";
      if ($parcialValue == "2" || $parcialValue == "") $parcialValue = "NO";
      $encabezado = array(
        "TipoEnvio"                 => "LEG",
        "CodigoDespachador"         => $dusencabezado->codigodespachador,
        "CodigoOficinaAduana"       => $dusencabezado->codigooficinaaduana,
        "CodigoTipoOperacion"       => $dusencabezado->codigotipooperacion,
        "NumeroInternoDeDespacho"   => $dusencabezado->numerointernodedespacho,
        "CodigoAceptacion"          => $dusencabezado->aduanadespacho,
        "DvCodigoAceptacion"        => $dusencabezado->aduanadv,
        "FechaAceptacion"           => $dusencabezado->aduanafecha,
        "CodigoEncriptadoDus"       => $dusencabezado->aduanaenc,
        "IndicaDocumentoParcialDus" => $parcialValue
      );
      if ($parcialValue == "SI") {
        $encabezado["CorrelativoParcialidadDus"] = $dusencabezado->numeroparcial;
        $encabezado["TotalDocumentosParcialesDus"] = $dusencabezado->totalparcial;
      }
      $encabezado["ObservacionesGenerales"] = $totales2["ObservacionesGenerales"];
      // Normalización del código de operación para comparaciones seguras.
      $CodigoTipoOperacion = trim($dusencabezado->codigotipooperacion);
    } else {
      echo "ERROR Encabezado";
    }

    //obtener arreglo exportador
    $dusexportador = ModeloDus::showInsT("dus_exportador", $instructivo);

    $auxcorreo =  $dusexportador->emailexportador;
    if (!empty($dusexportador)) {
      $exportador = array(
        "CodigoTipoDocumentoIdentificacion" => substr($dusexportador->codigotipodocumentoidentificacion, -1),
        "RutExportador"                     => $dusexportador->rutexportador,
        "NombreExportador"                  => "",
        "ApellidoExportador"                => $dusexportador->nombreexportador,
        "PorcentajeExportador"              => round((float)$dusexportador->porcentajeexportador, 1),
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
      // Tipo de Operacion 211: RANCHO DE EXPORTACIÓN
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
      // Tipo de Operacion 211: RANCHO DE EXPORTACIÓN
      if ($CodigoTipoOperacion == "211") {
        $destino_y_transporte = array(
          "CodigoPuertoEmbarque51"                => $dusdestinoytransporte->codigopuertoembarque51,
          "GlosaPuertoEmbarque51"                 => substr($dusdestinoytransporte->glosapuertoembarque51, 0, 20),
          "RegionOrigen"                          => $dusdestinoytransporte->regionorigen,
          "TipoCarga"                             => $dusdestinoytransporte->tipocarga,
          "ViaTransporte"                         => $dusdestinoytransporte->viatransporte,
          "CodigoPaisDestino51"                   => $dusdestinoytransporte->codigopaisdestino51,
          "GlosaPaisDestino51"                    => $dusdestinoytransporte->glosapaisdestino51,
          "NombreCompaniaTransportadora"          => $dusdestinoytransporte->nombrecompaniatransportadora,
          "CodigoPaisCompaniaTransportadora51"    => $dusdestinoytransporte->codigopaiscompaniatransportadora51,
          "RUTCompaniaTransportadora"             => $dusdestinoytransporte->rutcompaniatransportadora,
          "EmisorDocumentoTransporte"             => $dusdestinoytransporte->emisordocumentotransporte,
          "RUTEmisorDocumentoTransporte"          => $dusdestinoytransporte->rutemisordocumentotransporte
        );
        // Tipo de Operacion 227: REEXPORTACIÓN
      } elseif ($CodigoTipoOperacion == "227") {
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
      } elseif ($CodigoTipoOperacion == "201") {
        $destino_y_transporte = array(
          "CodigoPuertoEmbarque51"                => $auxcodpuerto,
          "GlosaPuertoEmbarque51"                 => $auxglosapuerto,
          "ViaTransporte"                         => $dusdestinoytransporte->viatransporte,
          "CodigoPuertoDeDesembarque51"           => $dusdestinoytransporte->codigopuertodedesembarque51,
          "GlosaPuertoDesembarque51"              => substr($dusdestinoytransporte->glosapuertodesembarque51, 0, 20),
          "CodigoPaisDestino51"                   => $auxcodpaisdestino,
          "GlosaPaisDestino51"                    => $auxglosapaisdestino,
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
        // Tipo de Operacion 211: RANCHO DE EXPORTACIÓN
        if ($CodigoTipoOperacion == "211") {
          if ($auxestado == 1) {
            $bultos[] =  array(
              "SecuencialBulto"   => $value->secuencialbulto,
              "CodigoBulto51"     => $value->codigobulto51,
              "CantidadBultos"    => $value->cantidadbultos,
              "IdentificacionBulto"    => $value->nombre
            );
            $auxestado++;
          } else {
            array_push($bultos,  array(
              "SecuencialBulto"   => $value->secuencialbulto,
              "CodigoBulto51"     => $value->codigobulto51,
              "CantidadBultos"    => $value->cantidadbultos,
              "IdentificacionBulto"    => $value->nombre
            ));
          }
        } else {
          if ($auxestado == 1) {
            $bultos[] =  array(
              "SecuencialBulto"   => $value->secuencialbulto,
              "CodigoBulto51"     => $value->codigobulto51,
              "CantidadBultos"    => $value->cantidadbultos,
              "IdentificacionBulto"    => !empty($value->nombre) ? $value->nombre : (!empty($value->bultodsc) ? $value->bultodsc : "SIN MARCA"),
              "Subcontinente"     => $value->subcontinente
            );
            $auxestado++;
          } else {
            array_push($bultos,  array(
              "SecuencialBulto"   => $value->secuencialbulto,
              "CodigoBulto51"     => $value->codigobulto51,
              "CantidadBultos"    => $value->cantidadbultos,
              "IdentificacionBulto"    => !empty($value->nombre) ? $value->nombre : (!empty($value->bultodsc) ? $value->bultodsc : "SIN MARCA"),
              "Subcontinente"     => $value->subcontinente
            ));
          }
        }
      }
    } else {

      echo "ERROR no llega bultos";
    }

    // Validación Aduana: NO DEBE CONSIGNAR IDENTIFICACION DE BULTOS PARA REEXPORTACION (227)
    if ($CodigoTipoOperacion == "227") {
      if (!empty($bultos)) {
        foreach ($bultos as &$bulto_arr) {
          if (isset($bulto_arr["IdentificacionBulto"])) {
            unset($bulto_arr["IdentificacionBulto"]);
          }
        }
        unset($bulto_arr);
      }
    }

    // Cargar antecedentes financieros al inicio para tener sus propiedades disponibles
    $dusantecedentesfinancieros = ModeloDus::showInsT("dus_antecedentes_financieros", $instructivo);
    $auxregsusp = !empty($dusantecedentesfinancieros) ? $dusantecedentesfinancieros->regsusp : "";
    //  var_dump($antecedentesfinancieros);
    //   exit;

    //obtener arreglo dus_item
    $dusitems = ModeloDus::showsIns("dus_items", $instructivo);

    // BLINDAJE BACKEND: Límite de 100 ítems
    self::validarLimiteItems($dusitems, "El proceso de Legalización");

    //$itemsobs="no";
    if (!empty($dusitems)) {
      $auxestado = 1;
      foreach ($dusitems as $key => $value) {
        // OBTENER OBSERVACIONES DEL ITEM
        $itemslista = null;
        $itemsobs = array();
        $auxid = $value->id;
        $auxNomvar =  $value->nombrevariedad;
        $auxDescriptorItem = $value->descriptor;
        $auxsecuenciaitem =  $value->secuencialitem;
        $auxitemid = $value->id;

        $dusitemsobs = ModeloDus::showsitemobs3("dus_item_Observaciones",  $auxitemid, $instructivo);

        //SOLUCION VARIEDADES DUPLICADAS
        $cantidadvariedad = 1;
        $auxestado2 = 1;

        if (!empty($dusitemsobs)) {
          $auxestado2 = 1;
          foreach ($dusitemsobs as $key => $value2) {

            // Filtrar observaciones inválidas según XSD (minInclusive 1)
            if (empty($value2->codigoobservacion) || (int)$value2->codigoobservacion < 1) {
              continue;
            }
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
            } elseif ($value2->codigoobservacion == "95") {
              $valorObs = trim($value2->valorobservacion);
              $glosaObs = trim($value2->glosaobservacion);
              if ($CodigoTipoOperacion == "220") {
                if ($valorObs == "CR") {
                  $glosaObs = "REPARACION";
                } elseif ($valorObs == "CP") {
                  $glosaObs = "PROCESAMIENTO";
                }
              }

              if ($auxestado2 == 1) {
                $itemsobs[] =  array(
                  "CodigoObservacion" => "95",
                  "ValorObservacion"  => substr($valorObs, 0, 10),
                  "GlosaObservacion"  => $glosaObs
                );
                $auxestado2++;
              } else {
                array_push($itemsobs,  array(
                  "CodigoObservacion" => "95",
                  "ValorObservacion"  => substr($valorObs, 0, 10),
                  "GlosaObservacion"  => $glosaObs
                ));
              }
            } else {
              if ($auxestado2 == 1) {
                $itemsobs[] =  array(
                  "CodigoObservacion" => $value2->codigoobservacion,
                  "ValorObservacion"  => substr(trim($value2->valorobservacion), 0, 10),
                  "GlosaObservacion"  => $value2->glosaobservacion
                );
                $auxestado2++;
              } else {
                array_push($itemsobs,  array(
                  "CodigoObservacion" => $value2->codigoobservacion,
                  "ValorObservacion"  => substr(trim($value2->valorobservacion), 0, 10),
                  "GlosaObservacion"  => $value2->glosaobservacion
                ));
              }
            }
          }
        }

        // BLINDAJE: Asegurar Observación 61 (Booking) en el primer ítem (Secuencia 0)
        // Según Anexo 35, debe ir obligatoriamente en el primer ítem para transporte marítimo.
        $found61 = false;
        if (!empty($itemsobs)) {
          foreach ($itemsobs as $obs) {
            if ($obs["CodigoObservacion"] == "61") {
              $found61 = true;
              break;
            }
          }
        }

        if ($key === 0 && !$found61 && !empty($booking)) {
          $newObs61 = array(
            "CodigoObservacion" => "61",
            "GlosaObservacion"  => $booking
          );
          if (empty($itemsobs)) {
            $itemsobs = array($newObs61);
          } else {
            array_push($itemsobs, $newObs61);
          }
        }

        //OBTENER LISTA ATRIBUTOS
        $auxestado = 1;
        $dusitemlista = ModeloDus::showlistaatrib("dus_item_listadeatributoproducto", $auxsecuenciaitem, $instructivo);
        $auxAtribpre =  $auxDescriptorItem;

        //VALIDACION VALOR LARGO  MAXIMO STRING
        if (mb_strlen($auxAtribpre) > 249) {
          $auxAtrib = mb_substr($auxAtribpre, 0, 249);
        } else {
          $auxAtrib =  $auxAtribpre;
        }

        // Habilitar fragmentación para Tipo 202 o si hay atributos en BD
        if (!empty($dusitemlista)) {
          $longitudItem = mb_strlen($auxAtrib);
          if ($longitudItem <= 70) {
            $itemslista = array(
              "SecuenciaAtributo" => "1",
              "NombreAtributo" => "NOMBRE",
              "ValorAtributo" => $auxAtrib
            );
          } else {
            // Fragmentación dinámica: El primer bloque (NOMBRE) permite 70 caracteres.
            // Los siguientes bloques (ATRIBUTO XX) permiten 30 caracteres cada uno.
            $itemslista = array();
            $itemslista[] = array(
              "SecuenciaAtributo" => "1",
              "NombreAtributo"    => "NOMBRE",
              "ValorAtributo"     => mb_substr($auxAtrib, 0, 70)
            );
            $offset = 70;
            $secuencia = 2;
            // Aduana permite hasta el Atributo 06 (Secuencia 7) según el estándar general.
            while ($offset < $longitudItem && $secuencia <= 7) {
              $nombreAtrib = "ATRIBUTO " . str_pad($secuencia - 1, 2, "0", STR_PAD_LEFT);
              $itemslista[] = array(
                "SecuenciaAtributo" => (string)$secuencia,
                "NombreAtributo"    => $nombreAtrib,
                "ValorAtributo"     => mb_substr($auxAtrib, $offset, 30)
              );
              $offset += 30;
              $secuencia++;
            }
          }
        }

        $auxpesobruto =  $value->pesobrutoitem;
        $auxpesobruto = str_pad($auxpesobruto, 12, '0', STR_PAD_LEFT);
        $auxfobus = $value->fobus;
        $auxfobus = str_pad($auxfobus, 12, '0', STR_PAD_LEFT);
        $auxfobunitario = $value->fobunitario;
        if ((float)$value->pesonetoitem > 0) {
          $auxfobunitario = round((float)$value->fobus / (float)$value->pesonetoitem, 6);
        }
        if (strpos($auxfobunitario, '.') !== false) {
          $auxfobunitario = number_format((float)$auxfobunitario, 6, '.', '');
        }
        $posicionPunto = strpos($auxfobunitario, '.');
        $parteDecimal = substr($auxfobunitario, $posicionPunto + 1, 6);
        $resultado = substr($auxfobunitario, 0, $posicionPunto + 1) . $parteDecimal;
        $auxfobunitario =  Dus::formatearcampo($resultado, 16, "0");
        $auxfobus   =  Dus::formatearcampofobus($auxfobus, 12, "0");
        $auxpesobruto   =  Dus::formatearcampo($auxpesobruto, 12, "0");

        $item_array = array(
          "SecuencialItem" => $value->secuencialitem,
          "CodigoArancel" => $value->codigoarancel,
          "CodigoArancelUDM" => $value->codigoaranceludm,
          "CantidadDeMercancias" =>  round((float)$value->pesonetoitem, 4),
        );
        if ($CodigoTipoOperacion != "201") {
          $item_array["FobUnitario"] = round((float)$auxfobunitario, 6);
        }
        $item_array["FobUs"] = round((float)($auxestado == 1 ? $auxfobus : $value->fobus), 2);
        $item_array["PesoBrutoItem"] = round((float)($auxestado == 1 ? $auxpesobruto : $value->pesobrutoitem), 2);
        $item_array["Observaciones"] = $itemsobs;
        $item_array["ListaDeAtributoProducto"] = $itemslista;

        // Errores 118, 119, 120, 121: Campos no permitidos para servicios. Lógica centralizada en tdusf202().

        if ($auxestado == 1) {
          $items[] = $item_array;
        } else {
          array_push($items, $item_array);
        }
      }
    } else {

      echo "ERROR no llega items... ";
    }
    // Recalcular Total FOB desde los ítems procesados para asegurar cuadratura (Evita Error 500)
    $sumFobItems = 0;
    if (!empty($items)) {
      foreach ($items as $it) {
        $sumFobItems += (float)$it['FobUs'];
      }
    }

    $auxCodigoFormaPago = "";
    if (!empty($dusantecedentesfinancieros)) {
      // Tipo de Operacion 211: RANCHO DE EXPORTACIÓN
      if ($CodigoTipoOperacion == "211") {
        $antecedentesfinancieros = array(
          "CodigoMoneda51"                => $dusantecedentesfinancieros->codigomoneda51,
          "ModalidadVenta"                => $dusantecedentesfinancieros->modalidadventa,
          "ClausulaVentaTransaccion51"    => $dusantecedentesfinancieros->clausulaventatransaccion51,
          "CodigoFormaPago"               => $dusantecedentesfinancieros->codigoformapago,
          "ComisionesEnElExterior"        => round($dusantecedentesfinancieros->comisionesenelexterior, 2),
          "ValorTotalFOB"                 => round($sumFobItems, 2),
          "ValorFlete"                    => round($dusantecedentesfinancieros->valorflete, 2),
          "ValorSeguro"                   => round($auxvalorseguro, 2)
        );
        // Tipo de Operacion 227: REEXPORTACIÓN
      } elseif ($CodigoTipoOperacion == "227") {
        $antecedentesfinancieros = array("ValorTotalFOB" => round($sumFobItems, 2));
      } else {
        // Sincronización Financiera Estricta según Anexo 51 (1=CIF, 2=C&F, 5=FOB)
        $finalFob     = round((float)$sumFobItems, 2);
        $clausulaCode = (string)$dusantecedentesfinancieros->clausulaventatransaccion51;
        $finalComis   = round((float)$dusantecedentesfinancieros->comisionesenelexterior, 2);

        // Lógica de Saneamiento según Anexo 35
        if ($clausulaCode == "5") { // FOB (5)
          $finalFlete   = 0;
          $finalSeguro  = 0;
          $finalOtros   = 0;
          $finalCif     = $finalFob;
          $finalValorClausula = $finalFob;
        } else {
          $finalFlete   = isset($dusantecedentesfinancieros->ValorFlete) ? round((float)$dusantecedentesfinancieros->ValorFlete, 2) : 0;
          $finalSeguro  = isset($dusantecedentesfinancieros->valorseguro) ? round((float)$dusantecedentesfinancieros->valorseguro, 2) : 0;
          $finalCif     = round($finalFob + $finalFlete + $finalSeguro, 2);

          $finalInternacion = isset($dusantecedentesfinancieros->otros) ? round((float)$dusantecedentesfinancieros->otros, 2) : 0;
          if ($finalInternacion <= 0 && $clausulaCode == "9" && isset($dusantecedentesfinancieros->valorclausulaventa)) {
            $finalInternacion = round((float)$dusantecedentesfinancieros->valorclausulaventa - $finalCif, 2);
            if ($finalInternacion < 0) {
              $finalInternacion = 0;
            }
          }

          if ($clausulaCode == "1") { // CIF (1)
            $finalValorClausula = $finalCif;
            // Según Anexo 35 (10.10): Otros Gastos DEBE incluir flete y seguro en cláusulas que los contemplen
            $finalOtros = round($finalFlete + $finalSeguro, 2);
          } elseif ($clausulaCode == "9") { // DDP (9)
            // DDP = CIF + Gastos de Internación
            $finalValorClausula = round($finalCif + $finalInternacion, 2);
            // Otros Gastos = Flete + Seguro + Gastos de Internación
            $finalOtros = round($finalFlete + $finalSeguro + $finalInternacion, 2);
          } elseif ($clausulaCode == "2") { // C&F
            $finalValorClausula = round($finalFob + $finalFlete, 2);
            $finalOtros = $finalFlete;
          } else {
            $finalValorClausula = $finalFob;
            $finalOtros = 0;
          }
        }

        // REGLA DE RETORNO (Anexo 35 pto 10.11): Líquido Retorno = Valor Cláusula - Comisiones - Otros Gastos
        $finalLiquido = round($finalValorClausula - $finalComis - $finalOtros, 2);
        $antecedentesfinancieros = array(
          "FechaPagoOperacion"            => !empty($dusantecedentesfinancieros->fechapago) ? $dusantecedentesfinancieros->fechapago : date("Y-m-d"),
          "CodigoMoneda51"                => $dusantecedentesfinancieros->codigomoneda51,
          "ModalidadVenta"                => $dusantecedentesfinancieros->modalidadventa,
          "ClausulaVentaTransaccion51"    => $dusantecedentesfinancieros->clausulaventatransaccion51,
          "CodigoFormaPago"               => $dusantecedentesfinancieros->codigoformapago,
          "ValorClausulaVenta"            => $finalValorClausula,
          "ComisionesEnElExterior"        => $finalComis,
          "OtrosGastosDeducibles"         => $finalOtros,
          "ValorLiquidoRetorno"           => $finalLiquido,
          "ValorTotalFOB"                 => $finalFob
        );

        // REGLA LEG: Enviar valores de transporte pero OMITIR los códigos (Resuelve Errores 419, 421)
        if ($clausulaCode != "5") {
          if ($finalFlete > 0) {
            // Se omite CodigoFlete por exigencia del mensaje 419
            $antecedentesfinancieros["ValorFlete"]  = $finalFlete;
          }
          if ($finalSeguro > 0) {
            // Se omite CodigoSeguro por exigencia del mensaje 421
            $antecedentesfinancieros["ValorSeguro"]  = $finalSeguro;
          }
        }
        // REGLA NORMATIVA (Anexo 35 pto 13.7): MontoTotalCIF solo en Legalización si la cláusula es CIF o superior.
        // Se excluye para cláusulas inferiores como FOB (5) o CFR (2) según reporte de Aduana.
        if ($clausulaCode == "1" || $clausulaCode == "9") {
          $antecedentesfinancieros["MontoTotalCif"] = $finalCif;
        }

        // Regla: No enviar plazo si no hay régimen suspensivo (Evita Error 319)
        if (!empty($dusantecedentesfinancieros->codigoregimensuspensivo51) && $dusantecedentesfinancieros->codigoregimensuspensivo51 > 0) {
          $antecedentesfinancieros["CodigoRegimenSuspensivo51"] = $dusantecedentesfinancieros->codigoregimensuspensivo51;
          $antecedentesfinancieros["PlazoRegimenSuspensivo"]    = $dusantecedentesfinancieros->plazoregimensuspensivo;
        }
      }
      $auxCodigoFormaPago = $dusantecedentesfinancieros->codigoformapago;
    } else {
      echo "ERROR en Antecedentes financieros";
    }

    //obtener arreglo contenedores
    $dusvb = ModeloDus::showsInsVB("dus_vistosbuenos", $instructivo);

    $vb = array();
    if (!empty($dusvb)) {
      $auxestado = 1;
      foreach ($dusvb as $key => $value) {
        // Solo los Vistos buenos seleccionados TRUE, se envian a la aduana a legalizar 
        // Por defecto todos los Vistos buenos vienen seleccionados TRUE (Incorporacion 17-03-2026)
        if ($value->seleccionado == 1) {
          if ($auxestado == 1) {
            $vb[] =  array(
              "SecuencialVistoBueno"  => $auxestado,
              "CodigoVistoBueno51"    => $value->codigo,
              "ResolucionVistoBueno"  => $value->serie,
              "FechaResolucionVistoBueno"  => $value->fechavb,
              "GlosaVistoBueno51"     => $value->glosa
            );
            $auxestado++;
          } else {
            array_push($vb,  array(
              "SecuencialVistoBueno"  => $auxestado,
              "CodigoVistoBueno51"    => $value->codigo,
              "ResolucionVistoBueno"  => $value->serie,
              "FechaResolucionVistoBueno"  => $value->fechavb,
              "GlosaVistoBueno51"     => $value->glosa
            ));
            $auxestado++;
          }
        }
      }
    }

    //obtener arreglo contenedores
    $duscontenedores = ModeloDus::showsIns("dus_contenedores", $instructivo);
    if (!empty($duscontenedores)) {
      foreach ($duscontenedores as $key => $value) {
        
        // Asegurar que lleve el guión antes del último dígito para Aduana
        $siglaLimpia = strtoupper(preg_replace('/[^A-Z0-9]/', '', $value->sigla));
        if (strlen($siglaLimpia) > 1 && strpos($value->sigla, '-') === false) {
          // Inyectar el guión antes del último carácter
          $siglaAduana = substr($siglaLimpia, 0, -1) . '-' . substr($siglaLimpia, -1);
        } else {
          // Usar la sigla original manteniendo el guión
          $siglaAduana = strtoupper(preg_replace('/[^A-Z0-9-]/', '', $value->sigla));
        }

        $contenedores[] =  array(
          "SecuencialContenedor"  => $value->secuencia,
          "SiglaContenedor"       => $siglaAduana
        );
      }
    } else {
      // No hay contenedores para este instructivo (típico en transporte terrestre)
    }
    //obtener arreglo dus_documentos_de_transporte
    $dusdocumentosdetransporte = ModeloDus::showsIns("dus_documentos_de_transporte", $instructivo);
    if (!empty($dusdocumentosdetransporte)) {

      $auxestado = 1;
      foreach ($dusdocumentosdetransporte as $key => $value) {
        // Tipo de Operacion 211: RANCHO DE EXPORTACIÓN
        if ($CodigoTipoOperacion == "211") {
          // ruta es manifiesto
          if ($auxestado == 1) {
            $documentos_de_transporte[] =  array(
              "SecuencialDocTransporte"   => $value->secuencia,
              "NombreNave"   => substr($value->nombrenave, 0, 20),
              "RutaNumeroDeNave"     => substr(trim($value->rutanumerodenave), 0, 10)
            );
            $auxestado++;
          } else {
            array_push($documentos_de_transporte,  array(
              "SecuencialDocTransporte"   => $value->secuencia,
              "NombreNave"   => substr($value->nombrenave, 0, 20),
              "RutaNumeroDeNave"     => substr(trim($value->rutanumerodenave), 0, 10)
            ));
          }
        } else {

          if ($auxestado == 1) {
            $documentos_de_transporte[] =  array(
              "SecuencialDocTransporte"   => $value->secuencia,
              "NombreNave"   => substr($value->nombrenave, 0, 20),
              "RutaNumeroDeNave"     => substr(trim($value->rutanumerodenave), 0, 10),
              "NumeroDocumentoTransporte"     => $value->numerodocumento,
              "FechaGeneracionDocumentoTransporte"     => $value->fecha
            );
            $auxestado++;
          } else {
            array_push($documentos_de_transporte,  array(
              "SecuencialDocTransporte"   => $value->secuencia,
              "NombreNave"   => substr($value->nombrenave, 0, 20),
              "RutaNumeroDeNave"     => substr(trim($value->rutanumerodenave), 0, 10),
              "NumeroDocumentoTransporte"     => $value->numerodocumento,
              "FechaGeneracionDocumentoTransporte"     => $value->fecha
            ));
          }
        }
      }
    } else {
      // Fix para Tipo 211: RANCHO DE EXPORTACIÓN (Aduana exige Docto Transporte aunque sea Rancho)
      if ($CodigoTipoOperacion == "211") {
        $nombrenave = "S/N";
        if (isset($destino_y_transporte["NombreCompaniaTransportadora"]) && !empty($destino_y_transporte["NombreCompaniaTransportadora"])) {
          $nombrenave = substr(trim($destino_y_transporte["NombreCompaniaTransportadora"]), 0, 20);
        }
        $documentos_de_transporte = array();
        $documentos_de_transporte[] = array(
          "SecuencialDocTransporte" => "1",
          "NombreNave" => $nombrenave
        );
      }
    }
    //200 - 201 - 202 codigos tipo de operacion en duro esta 200, de agrgaran varios, cambio estructura de codigos forma de pago

    // Tipo de Operacion 200 EXPORTACION NORMAL (DEFAULT)
    if ($CodigoTipoOperacion == "200") {
      // Formas de Pago 01: Cobranza hasta 1 año - COB1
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

    // Tipo de Operacion 201: SALIDA DE MERCANCÍAS SIN CARÁCTER COMERCIAL
    if ($CodigoTipoOperacion == "201") {
      $RegSus = array("PlazoVigenciaRegSusp"  => 0);
    }
    // Tipo de Operacion 202: EXPORTACIÓN DE SERVICIOS. Lógica centralizada en tdusf202().
    // Tipo de Operacion 215: SALIDA TEMPORAL
    if ($CodigoTipoOperacion == "215") {
      $RegSus = array("PlazoVigenciaRegSusp"  => (!empty($auxregsusp) ? $auxregsusp : "210"));
    }
    // Tipo de Operacion 220: SALIDA TEMPORAL PARA PERFECCIONAMIENTO PASIVO
    if ($CodigoTipoOperacion == "220") {
      $RegSus = array("PlazoVigenciaRegSusp"  => (!empty($auxregsusp) ? $auxregsusp : "0"));
    }

    // Formas de Pago 11: Acreditivo hasta 1 año - ACRED
    // Formas de Pago 32: Pago anticipado a la fecha de embarque - ANTICIPO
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
      // Tipo de Operacion 211: RANCHO DE EXPORTACIÓN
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
        // Tipo de Operacion 227: REEXPORTACIÓN
      } elseif ($CodigoTipoOperacion == "227") {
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
        // Tipo de Operacion 200: EXPORTACIÓN NORMAL (DEFAULT)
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
      // Tipo de Operacion: 202 
      if ($CodigoTipoOperacion == "201") {
        unset($arreglo_datos["AntecedentesFinancieros"]);
      } elseif ($CodigoTipoOperacion == "227") {
        // Tipo de Operacion: 227 - REEXPORTACIÓN, exige enviar ValorTotalFOB aunque no los demás antecedentes
        $arreglo_datos["AntecedentesFinancieros"] = array(
          "ValorTotalFOB" => isset($antecedentesfinancieros["ValorTotalFOB"]) ? $antecedentesfinancieros["ValorTotalFOB"] : 0
        );
      } elseif ($CodigoTipoOperacion == "220") {
        $arreglo_datos["AntecedentesFinancieros"] = array(
          "ValorTotalFOB" => isset($antecedentesfinancieros["ValorTotalFOB"]) ? $antecedentesfinancieros["ValorTotalFOB"] : 0
        );
        if (isset($arreglo_datos["DestinoyTransporte"])) {
          unset($arreglo_datos["DestinoyTransporte"]["RegionOrigen"]);
          unset($arreglo_datos["DestinoyTransporte"]["CodigoPaisAdquisicion51"]);
        }
      }
    }

    //  var_dump($items);
    //  return;
    //var_dump($arreglo_datos);
    //return;


    $time_start = microtime(true);

    /**  LLAMAMIENTO A LA ADUANA */
    ob_start();
    $recibe_dus = new RecibeDUSLEG();
    $xml = $recibe_dus->obt_xml($arreglo_datos);

    // file_put_contents($logPath, "[" . date("Y-m-d H:i:s") . "] XML Recibe DUS LEG (Servicios): " . $instructivo . "\n" . $xml . "\n\n", FILE_APPEND);

    $serv = $this->instanciarServiciosAduana($dusencabezado->codigodespachador ?? null);

    try {
      $resp = $serv->recibe_dus($xml, $instructivo);
      $debug_output = ob_get_clean();
      
    } catch (Throwable $e) {
      $debug_output = ob_get_clean();
      
      ServiciosAduana::registrarLog("recibe", "RecibeDus", "LEG", 0, "ERROR", -1, $instructivo . " | Excepcion: " . $e->getMessage());
      
      $resp = array(
        "cd_error" => -1,
        "txt_error" => "Excepción interna: " . $e->getMessage(),
        "respuesta" => array(
          "codigo" => -1,
          "descripcion" => "Error interno en llamada a Aduana"
        )
      );
    }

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

    // REGISTRO RESPUESTA ADUANA
    $texto_resp = json_encode($resp);
    ModeloDus::registroaduana("log_aduana", $id, $texto_resp, "si", "LEG-1");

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
      "fecha" => $datos["encriptado"],
      "instructivo" => $id
    );
    $update = ModeloDus::update("dus_encabezado", $datos);
    if ($update == "ok") {
      $json = array(
        "status" => 200,
        "detalle" => "Registro exitoso, ha sido actualizado"
      );
      if (!headers_sent()) {
        header('Content-Type: application/json; charset=utf-8');
      }
      echo json_encode($json);

      return;
    }
  }

  /**
   * Procesa la operación de createid.
   *
   * @return mixed
   * @api
   */
  public function createid()
  {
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
      if (!headers_sent()) {
        header('Content-Type: application/json; charset=utf-8');
      }
      echo json_encode($json);

      return;
    }
  }


  /**
   * Procesa la operación de createencabezado.
   *
   * @return mixed
   * @api
   */
  public function createencabezado()
  {
    $fecha = date('Y-m-d H:i:s');
    $datos = array(
      "numeroDus" => $_POST["numeroDus"],
      "instructivo" => $_POST["instructivo"],
      "TipoEnvio" => (isset($_POST["CodigoTipoOperacion"]) && trim($_POST["CodigoTipoOperacion"]) === '202') ? "LEG" : $_POST["TipoEnvio"],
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

    if (!headers_sent()) {
      header('Content-Type: application/json; charset=utf-8');
    }
    echo json_encode($json);

    return;
  }

  /**
   * Procesa la operación de createtemperatura.
   *
   * @return mixed
   * @api
   */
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

    if (!headers_sent()) {
      header('Content-Type: application/json; charset=utf-8');
    }
    echo json_encode($json);

    return;
  }

  /**
   * Procesa la operación de actencabezado.
   *
   * @return mixed
   * @api
   */
  public function actencabezado()
  {
    $fecha = date('Y-m-d H:i:s');
    $datos = array(
      "numerodus" => $_POST["numerodus"],
      "instructivo" => $_POST["instructivo"],
      "TipoEnvio" => (isset($_POST["CodigoTipoOperacion"]) && trim($_POST["CodigoTipoOperacion"]) === '202') ? "LEG" : $_POST["TipoEnvio"],
      "CodigoOficinaAduana" => $_POST["CodigoOficinaAduana"],
      "CodigoTipoOperacion" => $_POST["CodigoTipoOperacion"],
      "IndicaDocumentoParcialDus" => $_POST["IndicaDocumentoParcialDus"],
      "numerointernodepacho" => $_POST["numerointernodepacho"],
      "numeroparcial" => $_POST["numeroparcial"],
      "totalparcial" => $_POST["totalparcial"],
      "porcentaje" => $_POST["porcentaje"],
      "CodigoDespachador" => $_POST["CodigoDespachador"],
      "sps" => $_POST["sps"],
      "status_proceso" => $_POST["status_proceso"],
      "tipoespecie" => $_POST["tipoespecie"],
      "broker" => $_POST["broker"],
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

    if (!headers_sent()) {
      header('Content-Type: application/json; charset=utf-8');
    }
    echo json_encode($json);

    return;
  }

  /**
   * Procesa la operación de actencabezadoleg.
   *
   * @return mixed
   * @api
   */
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

    if (!headers_sent()) {
      header('Content-Type: application/json; charset=utf-8');
    }
    echo json_encode($json);

    return;
  }

  /**
   * Procesa la operación de createdocumentot.
   *
   * @return mixed
   * @api
   */
  public function createdocumentot()
  {
    $fecha = date('Y-m-d H:i:s');

    $datos = array(
      "numeroDus" => isset($_POST["numeroDus"]) ? $_POST["numeroDus"] : null,
      "instructivo" => (isset($_POST["instructivo"]) && !in_array($_POST["instructivo"], ["", "null", "undefined"], true)) ? $_POST["instructivo"] : null,
      "ot" => isset($_POST["ot"]) ? $_POST["ot"] : null,
      "puerto" => isset($_POST["puerto"]) ? $_POST["puerto"] : null,
      "secuencia" => (isset($_POST["secuencia"]) && !in_array($_POST["secuencia"], ["", "null", "undefined"], true)) ? $_POST["secuencia"] : null,
      "nombrenave" => isset($_POST["nombrenave"]) ? $_POST["nombrenave"] : null,
      "rutanave" => isset($_POST["rutanave"]) ? $_POST["rutanave"] : null,
      "numerodocumeot" => isset($_POST["numerodocumeot"]) ? $_POST["numerodocumeot"] : null,
      "fechadocumento" => isset($_POST["fechadocumento"]) ? $_POST["fechadocumento"] : null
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

    if (!headers_sent()) {
      header('Content-Type: application/json; charset=utf-8');
    }
    echo json_encode($json);

    return;
  }
  /**
   * Procesa la operación de createdoc.
   *
   * @return mixed
   * @api
   */
  public function createdoc()
  {

    $datos = array(
      "numeroDus" => isset($_POST["numeroDus"]) ? $_POST["numeroDus"] : null,
      "instructivo" => (isset($_POST["instructivo"]) && !in_array($_POST["instructivo"], ["", "null", "undefined"], true)) ? $_POST["instructivo"] : null,
      "secuencia" => (isset($_POST["secuencia"]) && !in_array($_POST["secuencia"], ["", "null", "undefined"], true)) ? $_POST["secuencia"] : null,
      "nombrenave" => isset($_POST["nombrenave"]) ? $_POST["nombrenave"] : null,
      "rutanave" => isset($_POST["rutanave"]) ? $_POST["rutanave"] : null,
      "numerodocumeot" => isset($_POST["numerodocumeot"]) ? $_POST["numerodocumeot"] : null,
      "fechadocumento" => isset($_POST["fechadocumento"]) ? $_POST["fechadocumento"] : null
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

    if (!headers_sent()) {
      header('Content-Type: application/json; charset=utf-8');
    }
    echo json_encode($json);

    return;
  }


  /**
   * Procesa la operación de createdocleg.
   *
   * @return mixed
   * @api
   */
  public function createdocleg()
  {
    $datos = array(
      "numeroDus" => isset($_POST["numeroDus"]) ? $_POST["numeroDus"] : null,
      "instructivo" => (isset($_POST["instructivo"]) && !in_array($_POST["instructivo"], ["", "null", "undefined"], true)) ? $_POST["instructivo"] : null,
      "secuencia" => (isset($_POST["secuencia"]) && !in_array($_POST["secuencia"], ["", "null", "undefined"], true)) ? $_POST["secuencia"] : null,
      "nombrenave" => isset($_POST["nombrenave"]) ? $_POST["nombrenave"] : null,
      "rutanave" => isset($_POST["rutanave"]) ? $_POST["rutanave"] : null,
      "numerodocumeot" => isset($_POST["numerodocumeot"]) ? $_POST["numerodocumeot"] : null,
      "fechadocumento" => isset($_POST["fechadocumento"]) ? $_POST["fechadocumento"] : null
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

    if (!headers_sent()) {
      header('Content-Type: application/json; charset=utf-8');
    }
    echo json_encode($json);

    return;
  }

  /**
   * Procesa la operación de createcontenedor.
   *
   * @return mixed
   * @api
   */
  public function createcontenedor()
  {

    $datos = array(
      "numeroDus" => $_POST["numeroDus"],
      "instructivo" => $_POST["instructivo"],
      "secuencia" => $_POST["secuencia"],
      "sigla" => $_POST["sigla"],
      "old_sigla" => isset($_POST["old_sigla"]) ? $_POST["old_sigla"] : null,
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

    if (!headers_sent()) {
      header('Content-Type: application/json; charset=utf-8');
    }
    echo json_encode($json);

    return;
  }

  /**
   * Procesa la operación de createexportador.
   *
   * @return mixed
   * @api
   */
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

    if (!headers_sent()) {
      header('Content-Type: application/json; charset=utf-8');
    }
    echo json_encode($json);

    return;
  }

  /**
   * Procesa la operación de actexportador.
   *
   * @return mixed
   * @api
   */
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

    if (!headers_sent()) {
      header('Content-Type: application/json; charset=utf-8');
    }
    echo json_encode($json);

    return;
  }


  /**
   * Procesa la operación de actvistobueno.
   *
   * @return mixed
   * @api
   */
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
      "idusuario" => $_POST["idusuario"],
      "seleccionado" => (isset($_POST["seleccionado"]) && $_POST["seleccionado"] !== "") ? $_POST["seleccionado"] : 1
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

    if (!headers_sent()) {
      header('Content-Type: application/json; charset=utf-8');
    }
    echo json_encode($json);

    return;
  }

  /*=============================================
/*======== CREATE  Base   ===============
=============================================*/
  public function createobsitem($datos)
  {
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
      "iditem" => $_POST["iditem"],
      "usuario" => $_POST["usuario"]
    );
    foreach ($datos as $key => $valueDatos) {
      if (isset($valueDatos) && !preg_match('/^[(\)\=\&\$\;\-\_\*\"\<\>\?\¿\!\¡\:\,\.\0-9a-zA-ZñÑáéíóúÁÉÍÓÚ ]+$/', $valueDatos)) {
        $json = array(
          "status" => 404,
          "detalle" => "Error en el campo " . $key
        );
        if (!headers_sent()) {
          header('Content-Type: application/json; charset=utf-8');
        }
        echo json_encode($json);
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
    if (!headers_sent()) {
      header('Content-Type: application/json; charset=utf-8');
    }
    echo json_encode($json);
    return;
  }




  /**
   * Procesa la operación de actantecedentesfinancieros.
   *
   * @return mixed
   * @api
   */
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
      "totalcif" => $_POST["totalcif"],
      "otros" => $_POST["otros"]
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

    if (!headers_sent()) {
      header('Content-Type: application/json; charset=utf-8');
    }
    echo json_encode($json);

    return;
  }

  /**
   * Procesa la operación de actdustotales.
   *
   * @return mixed
   * @api
   */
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
    if (!headers_sent()) {
      header('Content-Type: application/json; charset=utf-8');
    }
    echo json_encode($json);

    return;
  }

  /**
   * Procesa la operación de actcoddesp.
   *
   * @return mixed
   * @api
   */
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
    if (!headers_sent()) {
      header('Content-Type: application/json; charset=utf-8');
    }
    echo json_encode($json);

    return;
  }

  /**
   * Procesa la operación de actdustemperatura.
   *
   * @return mixed
   * @api
   */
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
    if (!headers_sent()) {
      header('Content-Type: application/json; charset=utf-8');
    }
    echo json_encode($json);

    return;
  }


  /**
   * Procesa la operación de createconsignatario.
   *
   * @return mixed
   * @api
   */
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

    if (!headers_sent()) {
      header('Content-Type: application/json; charset=utf-8');
    }
    echo json_encode($json);

    return;
  }

  /**
   * Procesa la operación de createdeclarados.
   *
   * @return mixed
   * @api
   */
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

    if (!headers_sent()) {
      header('Content-Type: application/json; charset=utf-8');
    }
    echo json_encode($json);

    return;
  }

  /**
   * Procesa la operación de actconsignatario.
   *
   * @return mixed
   * @api
   */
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

    if (!headers_sent()) {
      header('Content-Type: application/json; charset=utf-8');
    }
    echo json_encode($json);

    return;
  }

  /**
   * Procesa la operación de actdeclarados.
   *
   * @return mixed
   * @api
   */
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

    if (!headers_sent()) {
      header('Content-Type: application/json; charset=utf-8');
    }
    echo json_encode($json);

    return;
  }

  /**
   * Procesa la operación de actdocumentos.
   *
   * @return mixed
   * @api
   */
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

    if (!headers_sent()) {
      header('Content-Type: application/json; charset=utf-8');
    }
    echo json_encode($json);

    return;
  }

  /**
   * Procesa la operación de createdestinotransporte.
   *
   * @return mixed
   * @api
   */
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

    if (!headers_sent()) {
      header('Content-Type: application/json; charset=utf-8');
    }
    echo json_encode($json);

    return;
  }


  /**
   * Procesa la operación de actdestinotransporte.
   *
   * @return mixed
   * @api
   */
  public function actdestinotransporte()
  {
    $fecha = date('Y-m-d H:i:s');
    $instructivo = $_POST["instructivo"];

    // LÓGICA DE NEGOCIO (MVC): Validar el estado del DUS para proteger campos en etapa de Legalización
    // Modificado el 24-06-2026: Autorizado por Marjorie Vera. Se permite edición con estado <= 2.
    // Re-modificado: Se permite edición en cualquier estado para solucionar el bloqueo en Legalización.
    /*
    $estadoEncabezado = ModeloDus::showIns("dus_encabezado", $instructivo);
    if ($estadoEncabezado && $estadoEncabezado->estado > 2) {
      $transporteActual = ModeloDus::showIns("dus_destino_y_transporte", $instructivo);
      if ($transporteActual) {
        // Sobrescribir con los valores actuales para ignorar los cambios enviados
        $_POST["puertoembarque"] = $transporteActual->codigopuertoembarque51;
        $_POST["dusRegion"] = $transporteActual->regionorigen;
        $_POST["GlosaPuertoEmbarque51"] = $transporteActual->glosapuertoembarque51;
        $_POST["dusTipoCarga"] = $transporteActual->tipocarga;
      }
    }
    */

    $datos = array(
      "numeroDus" => $_POST["numeroDus"],
      "instructivo" => $instructivo,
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
      "RUTEmisorDocumentoTransporte" => $_POST["RUTEmisorDocumentoTransporte"],
      "iddusPuertoDestino" => $_POST["iddusPuertoDestino"]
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

    if (!headers_sent()) {
      header('Content-Type: application/json; charset=utf-8');
    }
    echo json_encode($json);

    return;
  }

  /**
   * Procesa la operación de createitem.
   *
   * @return mixed
   * @api
   */
  public function createitem()
  {
    $fecha = date('Y-m-d H:i:s');

    if (isset($_POST["pesobrutoitem"]) && isset($_POST["pesoneto"])) {
      if ((float)$_POST["pesobrutoitem"] < (float)$_POST["pesoneto"]) {
        $json = array(
          "status" => 400,
          "detalle" => "El Peso Bruto (" . $_POST["pesobrutoitem"] . ") no puede ser menor al Peso Neto / Cantidad de Mercancías (" . $_POST["pesoneto"] . ")."
        );
        if (!headers_sent()) {
          header('Content-Type: application/json; charset=utf-8');
        }
        echo json_encode($json);
        return;
      }
    }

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

    if (!headers_sent()) {
      header('Content-Type: application/json; charset=utf-8');
    }
    echo json_encode($json);

    return;
  }

  /**
   * Procesa la operación de createobservaciones.
   *
   * @return mixed
   * @api
   */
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

  /**
   * Procesa la operación de createbulto.
   *
   * @return mixed
   * @api
   */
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

    if (!headers_sent()) {
      header('Content-Type: application/json; charset=utf-8');
    }
    echo json_encode($json);

    return;
  }

  /**
   * Procesa la operación de createtotal.
   *
   * @return mixed
   * @api
   */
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

    if (!headers_sent()) {
      header('Content-Type: application/json; charset=utf-8');
    }
    echo json_encode($json);

    return;
  }

  /**
   * Procesa la operación de createvb.
   *
   * @return mixed
   * @api
   */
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
      "fechavistobueno" => $_POST["fechavistobueno"],
      "seleccionado" => (isset($_POST["seleccionado"]) && $_POST["seleccionado"] !== "") ? $_POST["seleccionado"] : 1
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

    if (!headers_sent()) {
      header('Content-Type: application/json; charset=utf-8');
    }
    echo json_encode($json);

    return;
  }

  /**
   * Procesa la operación de createantecedentesfinancieros.
   *
   * @return mixed
   * @api
   */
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

    if (!headers_sent()) {
      header('Content-Type: application/json; charset=utf-8');
    }
    echo json_encode($json);

    return;
  }

  /**
   * Procesa la operación de delete.
   *
   * @param mixed $params Parámetros de la petición.
   * @return mixed
   * @api
   */
  public function delete($params)
  {
    $id = $params["dus"];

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

      if (!headers_sent()) {
        header('Content-Type: application/json; charset=utf-8');
      }
      echo json_encode($json);

      return;
    } else {

      $json = array(

        "status" => 404,
        "detalle" => "No está autorizado para borrar "

      );

      if (!headers_sent()) {
        header('Content-Type: application/json; charset=utf-8');
      }
      echo json_encode($json);

      return;
    }
  }

  /*=============================================
    ELIMINAR ITEM
  =============================================*/
  public function deleteitem($params)
  {
    $id = $params["dusitem"];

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

      if (!headers_sent()) {
        header('Content-Type: application/json; charset=utf-8');
      }
      echo json_encode($json);

      return;
    } else {
      $json = array(
        "status" => 404,
        "detalle" => "No está autorizado para borrar "
      );
      if (!headers_sent()) {
        header('Content-Type: application/json; charset=utf-8');
      }
      echo json_encode($json);

      return;
    }
  }

  /**
   * Procesa la operación de deleteitemins.
   *
   * @param mixed $params Parámetros de la petición.
   * @return mixed
   * @api
   */
  public function deleteitemins($params)
  {
    $id = $params["dusitemins"];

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
      if (!headers_sent()) {
        header('Content-Type: application/json; charset=utf-8');
      }
      echo json_encode($json);

      return;
    } else {
      $json = array(
        "status" => 404,
        "detalle" => "No está autorizado para borrar "
      );
      if (!headers_sent()) {
        header('Content-Type: application/json; charset=utf-8');
      }
      echo json_encode($json);

      return;
    }
  }

  /*=============================================
  Anular Instructivo (Status = 4)
  =============================================*/
  public function anularInstructivo()
  {
    $id = $_POST["id"];
    $estado = isset($_POST["estado"]) ? $_POST["estado"] : 0;
    $resolucion = isset($_POST["resolucion"]) ? $_POST["resolucion"] : 0;
    $motivo = isset($_POST["motivo"]) ? $_POST["motivo"] : "";

    // REGISTRAR LOG
    $token = $this->validar_token();
    $antes = "N/A";
    $despues = "Anulando instructivo ID: " . $id . " | Resolución: " . $resolucion;
    $tipo = "Dus";
    $funcion =  "Anular Instructivo";
    Log::create($token, $tipo, $funcion, $antes, $despues);

    $respuesta = ModeloDus::anularInstructivo($id, $estado, $resolucion, $motivo);

    if ($respuesta == "ok") {
      // Notificación automática de Anulación vía Microsoft Graph
      try {
        require_once "CorreosGraph.php";
        $notificador = new CorreosGraph();
        $notificador->ejecutarAvisoAnulacionDus(["id" => $id]);
      } catch (\Exception $e) {
        error_log("Error al enviar notificación de anulación para ID $id: " . $e->getMessage());
      }

      $json = array(
        "status" => 200,
        "detalle" => "Instructivo anulado con exito"
      );
      if (!headers_sent()) {
        header('Content-Type: application/json; charset=utf-8');
      }
      echo json_encode($json);
    } else if ($respuesta == "resolucion_duplicada") {
      $json = array(
        "status" => 400,
        "detalle" => "El N° de Resolución ya fue utilizado."
      );
      if (!headers_sent()) {
        header('Content-Type: application/json; charset=utf-8');
      }
      echo json_encode($json);
    } else if (strpos($respuesta, "error_db_") !== false) {
      $json = array(
        "status" => 500,
        "detalle" => "Error de Base de Datos: " . str_replace("error_db_", "", $respuesta)
      );
      if (!headers_sent()) {
        header('Content-Type: application/json; charset=utf-8');
      }
      echo json_encode($json);
    } else if ($respuesta == "condicion_no_cumplida") {
      $json = array(
        "status" => 400,
        "detalle" => "No se pudo anular. Verifique que el registro posea información de DUS vinculada."
      );
      if (!headers_sent()) {
        header('Content-Type: application/json; charset=utf-8');
      }
      echo json_encode($json);
    } else {
      $json = array(
        "status" => 404,
        "detalle" => "Error al procesar la anulación."
      );
      if (!headers_sent()) {
        header('Content-Type: application/json; charset=utf-8');
      }
      echo json_encode($json);
    }
    return;
  }

  /**
   * Helper centralizado para instanciar ServiciosAduana con las credenciales
   * dinámicas del Agente en Producción o del .env en Testing.
   */


  private function instanciarServiciosAduana($codigodespachador = null)
  {
    require_once __DIR__ . '/../utils/Encrypter.php';
    $db_user = null;
    $db_pass = null;

    $is_sandbox = false;
    if (defined('URL_BASE')) {
      $url_base = URL_BASE;
      if (str_contains($url_base, 'localhost') || str_contains($url_base, '127.0.0.1') || str_contains($url_base, 'test') || str_contains($url_base, 'staging')) {
        $is_sandbox = true;
      }
    }
    if (isset($_ENV['ADUANA_ENV'])) {
      $is_sandbox = (strtolower($_ENV['ADUANA_ENV']) === 'testing' || strtolower($_ENV['ADUANA_ENV']) === 'sandbox');
    }

    if (!$is_sandbox && !empty($codigodespachador)) {
      require_once __DIR__ . '/../modelo/agentes.modelo.php';
      $agenteData = ModeloAgentes::showByCodigo("agentes", $codigodespachador);
      if ($agenteData) {
        $db_user = Encrypter::decrypt($agenteData->user);
        $db_pass = Encrypter::decrypt($agenteData->pass);
      }
    }

    return new ServiciosAduana($db_user, $db_pass);
  }

  /**
   * Recibe la petición inline para actualizar/crear un documento de transporte
   */
  public function actualizarDocumentoTransporteInline()
  {
    $datos = array(
      "instructivo" => $_POST["instructivo"],
      "secuencia" => $_POST["secuencia"],
      "nombrenave" => $_POST["nombrenave"],
      "rutanumerodenave" => $_POST["rutanave"],
      "numerodocumento" => $_POST["numerodocumento"],
      "fecha" => $_POST["fecha"]
    );

    $respuesta = ModeloDus::actualizarDocTransporteInline($datos);
    
    if ($respuesta == "ok") {
      $json = array("status" => 200, "detalle" => "ok");
    } else {
      $json = array("status" => 400, "detalle" => "error al actualizar");
    }
    
    echo json_encode($json, true);
    return;
  }
}
