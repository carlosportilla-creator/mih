<?php
require_once "ControladorBase.php";
require_once "modelo/avisos.modelo.php";
require_once "modelo/dus.modelo.php";
require_once "Log.php";


use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';
//TM => Test Martin
class Avisos extends ControladorBase
{

  /*=============================================
    /*======== PROCESO AVISOS   ===============
    =============================================*/

  public function  procesoTM($datos)
  {

    // Instanciar PHPMailer
    $mail = new PHPMailer(true);

    try {
      // ==========================================
      // 1. CONFIGURACIÓN DEL SERVIDOR SMTP (Microsoft)
      // ==========================================
      $mail->isSMTP();
      $mail->Host       = 'smtp.office365.com'; // Servidor de Microsoft (sirve para Outlook, Hotmail y Office365)
      $mail->SMTPAuth   = true;

      // Tus credenciales
      $mail->Username   = 'avisos@mih.cl';
      // IMPORTANTE: Si tienes verificación de 2 pasos, pon aquí tu "Contraseña de aplicación", no tu clave normal.
      $mail->Password   = 'Mih.2022';

      $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;         // Encriptación TLS (Requerido por Microsoft)
      $mail->Port       = 587;                                    // Puerto TCP para TLS

      // Opcional: Descomenta la siguiente línea si quieres ver en pantalla los errores detallados del servidor
      // $mail->SMTPDebug = SMTP::DEBUG_SERVER; 

      // ==========================================
      // 2. CONFIGURACIÓN DEL CORREO
      // ==========================================
      // El 'From' DEBE ser exactamente el mismo correo con el que te autenticaste arriba
      $mail->setFrom('avisos@mih.cl', 'ENVIO MIH');

      // A quién se lo envías
      $mail->addAddress('carlos@ruedaweb.cl', 'Envio Dos');

      // Contenido
      $mail->isHTML(true);
      $mail->Subject = 'Asunto de prueba desde PHP';
      $mail->Body    = '<h1>Hola!</h1><p>Este es un correo enviado usando <b>PHPMailer</b> y SMTP de Microsoft.</p>';
      $mail->AltBody = 'Este es un correo enviado usando PHPMailer y SMTP de Microsoft (texto plano).';

      // ==========================================
      // PARCHE: Ignorar verificación de certificado (SOLO PARA HOSTING RESTRINGIDO)
      // ==========================================
      $mail->SMTPOptions = array(
        'ssl' => array(
          'verify_peer' => false,
          'verify_peer_name' => false,
          'allow_self_signed' => true
        )
      );

      // ==========================================
      // 3. ENVIAR
      // ==========================================
      $mail->send();
      echo 'El correo se envió correctamente.';
    } catch (Exception $e) {
      echo "No se pudo enviar el correo. Error de PHPMailer: {$mail->ErrorInfo}";
    }
    $json = array(
      "status" => 200,
      "detalle" => "desde api"
    );
    echo json_encode($json, true);
    return;
  }


  public function  proceso($datos)
  {

    $respuestaAPI = "SI";

    //AVISO NRO 1 AVISO DE ZARPE
    if ($_POST["aviso"] == "1") {

      $auxcodaviso = $_POST["aviso"];
      //GUARDO PARAMETROS
      $datos = array(
        "manifiesto" => $_POST["manifiesto"],
        "aviso" => $_POST["aviso"],
        "usuario" => $_POST["usuario"]
      );
      //OBTENER CORREOS DE AVISO
      $detCorreos = ModeloAvisos::showcorreostipoaviso("clientes", $_POST["aviso"]);
      $correosbase = $detCorreos[0]->correo;

      //OBTENER DATOS PARA EL ENVIO CORREO
      //SELECT b.id as ot, a.puerto FROM ot_puertoembarque a, ot b WHERE a.manifiesto = 43123123 AND a.estado = 1 AND a.ot = b.id;
      $detinfo = ModeloAvisos::showinfozarpe("clientes", $_POST["manifiesto"]);



      //INFO ETD
      $detinfoetd = ModeloAvisos::showinfoetd("clientes", $_POST["manifiesto"]);
      foreach ($detinfoetd as $key => $value) {
        $auxFecha = $value->fecha;
        $auxHora = $value->hora;
        $auxNombrenave = $value->nombrenave;
      }




      //OBTENER RUT clientes para envioshowrutzarpe
      $detrut = ModeloAvisos::showrutzarpe("clientes",  $_POST["manifiesto"]);

      // var_dump($detrut);
      $auxPuertoDestino = "";
      $auxPaisDestino = "";
      $auxFechaEta = "";
      $auxHoraEta = "";
      $auxPuertoembarque = "";
      foreach ($detrut as $key => $value) {

        $auxCorreos = "";



        $dusCorreo = ModeloAvisos::showCorreo("clientes",  $value->rut);

        $auxeta    = ModeloAvisos::showretazarpe($_POST["manifiesto"], $value->rut);
        foreach ($auxeta as $key => $valueeta) {

          $auxPuertoDestino  = $auxPuertoDestino . " " . $valueeta->puerto . " " . $valueeta->pais . " / ";

          $auxFechaEta  = $auxFechaEta . " " . $valueeta->fecha . " " . $valueeta->hora . " / ";
        }


        if (!empty($dusCorreo)) {

          foreach ($dusCorreo as $key => $value2) {

            if ($auxcodaviso == $value2->aviso) {
              //correos cliente
              $auxCorreos =  $auxCorreos .  $value2->correo . ", ";

              $auxPuertoembarque = $value->glosapuertoembarque51;

              $auxExportador =  $value->nombreexportador;


              include 'templates/email_etd.php';


              $para =  $auxCorreos . $correosbase;

              $asunto = 'Aviso ZARPE ETD  ' . $auxNombrenave . " - "  . $auxRecibidor;

              // MENSAJE CORREO ZARPE
              $cabeceras = "From: avisos@mih.cl" . "\r\n";
              $cabeceras .= "Reply-To: avisos@mih.cl" . "\r\n";
              $cabeceras .= "MIME-Version: 1.0" . "\r\n";
              $cabeceras .= "Content-type:text/html;charset=UTF-8" . "\r\n";

              if (mail($para, $asunto, $aux_cuerpo, $cabeceras)) {
                $respuestaAPI = "SI";
              } else {
                $respuestaAPI = "NO2";
              }

              // no borrar  para visualizar antes de envio
              /*
                                echo "para " . $para . "\n";
                                echo $cabeceras . "\n";
                                echo $aux_cuerpo;
                                echo "*********************************************************** \n";
                           */
              $auxCorreos = "";
            }
          }
        } else {
          $auxCorreos = " ";
          $respuestaAPI = "NO";
        }
      }
    }

    //AVISO NRO 3 AVISO DE DUS
    if ($_POST["aviso"] == "3") {

      $auxcodaviso = $_POST["aviso"];

      $datos = array(
        "interno" => $_POST["interno"],
        "aviso" => $_POST["aviso"],
        "usuario" => $_POST["usuario"]
      );

      $detCorreos = ModeloAvisos::showcorreostipoaviso("clientes", $_POST["aviso"]);
      $correosbase = $detCorreos[0]->correo;

      $dusexportador = ModeloDus::showInsT("dus_exportador",  $_POST["interno"]);

      if (!empty($dusexportador)) {
        $auxExportador = substr($dusexportador->nombreexportador, 0, 70);
        $auxRut  = $dusexportador->rutexportador;
        $auxReferencia = $dusexportador->referencia;
        $auxAgente =  $dusexportador->nombreagente;
        $auxCod =  $dusexportador->codagente;
        $auxBooking = $dusexportador->booking;
      } else {
        $auxExportador = " ";
        $auxReferencia = " ";
        $auxAgente = " ";
        $auxCod = " ";
        $respuestaAPI = "NO";
      }

      $dusdocumentosdetransporte = ModeloDus::showsIns("dus_documentos_de_transporte", $_POST["interno"]);

      if (!empty($dusdocumentosdetransporte)) {
        foreach ($dusdocumentosdetransporte as $key => $value) {
          $auxNombrenave =   substr($value->nombrenave, 0, 20);
        }
      } else {
        $auxNombrenave = " ";
        $respuestaAPI = "NO";
      }

      $dusdestinoytransporte = ModeloDus::showInsT("dus_destino_y_transporte", $_POST["interno"]);
      if (!empty($dusdestinoytransporte)) {


        $auxPuertoembarque = $dusdestinoytransporte->glosapuertoembarque51;
        $auxPuertodestino  = substr($dusdestinoytransporte->glosapuertodesembarque51, 0, 20);
        $auxCompa = $dusdestinoytransporte->nombrecompaniatransportadora;
      } else {
        $respuestaAPI = "NO";
      }

      $dusconsignatario = ModeloDus::showInsT("dus_consignatario", $_POST["interno"]);
      if (!empty($dusconsignatario)) {

        $auxRecibidor = $dusconsignatario->nombreconsignatario;
      } else {
        $respuestaAPI = "NO";
      }



      $dusencabezado = ModeloDus::showInsT("dus_encabezado", $_POST["interno"]);
      if (!empty($dusencabezado)) {
        $auxDus = $dusencabezado->aduanadespacho . "-" . $dusencabezado->aduanadv;
        $auxSps = $dusencabezado->sps;
      } else {
        $auxDus = " ";
        $auxSps = " ";
        $respuestaAPI = "NO";
      }


      $dusdus = ModeloDus::showDus("dus", $_POST["interno"]);
      if (!empty($dusdus)) {
        $auxFecha = $dusdus->fecha;
      } else {
        $auxFecha = " ";
        $respuestaAPI = "NO";
      }

      $dusitems = ModeloDus::showsIns("dus_items",  $_POST["interno"]);
      if (!empty($dusitems)) {
        $auxEspecie = "";
        foreach ($dusitems as $key => $value) {

          if (str_contains($auxEspecie, $value->nombreespecie)) {
          } else {
            $auxEspecie = $auxEspecie . $value->nombreespecie . ", ";
          }
        }
      } else {
        $respuestaAPI = "NO";
      }

      $dusCorreo = ModeloDus::showCorreo("clientes",  $auxRut);
      if (!empty($dusCorreo)) {
        foreach ($dusCorreo as $key => $value) {

          if ($auxcodaviso == $value->aviso) {
            $auxCorreos =  $auxCorreos .  $value->correo . ", ";
          }
        }
      } else {
        $auxCorreos = " ";
        $respuestaAPI = "NO";
      }


      // ENVIO CORREO
      if ($respuestaAPI == "SI") {

        include 'templates/email_dus.php';

        $para =  $auxCorreos . $correosbase;

        $asunto = 'Aviso Creación de DUS  ' . $auxNombrenave . " - "  . $auxRecibidor;
        $mensaje = 'Generacion DUS ';

        $cabeceras = "From: avisos@mih.cl" . "\r\n";
        $cabeceras .= "Reply-To: avisos@mih.cl" . "\r\n";
        $cabeceras .= "MIME-Version: 1.0" . "\r\n";
        $cabeceras .= "Content-type:text/html;charset=UTF-8" . "\r\n";

        if (mail($para, $asunto, $aux_cuerpo, $cabeceras)) {
          $respuestaAPI = "SI";
        } else {
          $respuestaAPI = "NO2";
        }
      }
    }

    //AVISO NRO 7 SOLICITUD DE PAGO
    if ($_POST["aviso"] == "7") {

      $auxcodaviso = $_POST["aviso"];
      $auxid = $_POST["indice"];
      $auxestado = $_POST["estado"];
      //GUARDO PARAMETROS
      $datos = array(
        "indice" => $_POST["indice"],
        "aviso" => $_POST["aviso"],
        "usuario" => $_POST["usuario"]
      );

      //CORREO BASE TIPO DE AVISO 
      $detCorreos = ModeloAvisos::showcorreostipoaviso("clientes", $_POST["aviso"]);
      $correosbase = $detCorreos[0]->correo;

      // CAMBIO DE ESTADO SOLICITUD DE PAGO
      $detCorreos = ModeloAvisos::updateestado("solicitudesdepago", $_POST["indice"], $auxestado);

      $auxPuertoembarque = ""; //
      $auxNombrenave = ""; //
      $auxFecha = "";
      $auxId = ""; //
      $auxCliente = ""; //
      $auxOT = ""; // 
      $auxInstructivo = ""; //;
      $auxTipoOperacion = "";
      $auxBooking = ""; //
      $auxReferencia = "";
      $auxFechaSolicitud = "";
      $auxProveedor = ""; //
      $auxServicio = "";
      $auxCantidad = ""; //
      $auxMonto = ""; //
      $auxBanco = ""; //
      $auxNumeroCuenta = ""; //
      $auxEmailProveedor = ""; //
      $auxNotas = "";
      $auxUsuario = "";
      $auxEstado = "";
      $detsolicitud = ModeloAvisos::showSolicitud("solicitudesdepago", $auxid);
      $auxcab = "";
      foreach ($detsolicitud as $key => $valuesol) {
        $auxPuertoembarque          = $valuesol->nombrepuerto;
        $auxId          = $valuesol->id;
        $auxBooking     = $valuesol->booking;
        $auxNombrenave  = $valuesol->motonave;
        $auxCliente     = $valuesol->cliente;
        $auxInstructivo = $valuesol->instructivo;
        $auxOT          = $valuesol->ot;
        $auxCantidad    = $valuesol->cantidad;
        $auxMonto       = $valuesol->monto;
        $auxProveedor = $valuesol->nombreproveedor . " " .  $valuesol->rutproveedor;
        $auxBanco = $valuesol->nombrebanco;
        $auxNumeroCuenta =  $valuesol->nombretipocuenta . " " .  $valuesol->numerocuenta;
        $auxEmailProveedor = $valuesol->correo;
        $auxNotas  = $valuesol->obs;
        $auxUsuario  = $valuesol->nombreusuario;
        $auxServicio = $valuesol->nombreservicio . " - " . $valuesol->nombretiposervicio;  // . $valuesol->nombretiposervicio;
        $auxReferencia = $valuesol->referencia;
        $auxfechacreacion = $valuesol->fechacreacion;
        $auxfechapagado   = $valuesol->fechapagado;
        $auxrutcliente   = $valuesol->rutexportador;
        if ($auxfechapagado == "2025-01-01") {
          $auxfechapagado = "S/I";
        }

        $auxcabd =  $valuesol->nombreproveedor . "-" .  $valuesol->rutproveedor . " " . $valuesol->nombreservicio . " - " . $valuesol->nombretiposervicio;
        if ($valuesol->estado == "1") {
          $auxEstado = "POR PAGAR";
        }
        if ($valuesol->estado == "2") {
          $auxEstado = "POR PAGAR";
        }
        if ($valuesol->estado == "4") {
          $auxEstado = "PAGADO";
        }
      }


      $auxCorreos = "";
      $correosAvisos = ModeloDus::showCorreo("clientes",  $auxrutcliente);
      if (!empty($correosAvisos)) {
        foreach ($correosAvisos as $key => $value) {

          if ($auxcodaviso == $value->aviso) {
            $auxCorreos =  $auxCorreos .  $value->correo . ", ";
          }
        }
      } else {
        $auxCorreos = " ";
        $respuestaAPI = "NO";
      }



      // solicitudesdepago ."/". $auxid .
      $detadjunto = ModeloAvisos::showAdjunto("solicitudesdepago_adjunto", $auxid);
      $auxcantidadadj = 0;
      foreach ($detadjunto as $key => $valueadj) {

        $archivosAdjuntos[$auxcantidadadj] = $valueadj->ruta;
        $auxruta = $valueadj->ruta;
        $auxcantidadadj++;
      }

      // Archivo a adjuntar


      include 'templates/email_solicitudespago.php';

      // $auxEmailProveedor

      $para = "carlos@ruedaweb.cl," . $auxCorreos . $correosbase;

      $asunto = 'AVISO SOLICITUD DE PAGO  ' . $auxcabd;
      // Límites MIME
      $boundary = uniqid('np_');
      // MENSAJE CORREO ZARPE
      $cabeceras = "From: avisos@mih.cl" . "\r\n";
      $cabeceras .= "Reply-To: avisos@mih.cl" . "\r\n";
      $cabeceras .= "Content-Type: multipart/mixed; boundary=\"$boundary\"\r\n";


      $aux_cuerpo2 .= "--$boundary\r\n";
      $aux_cuerpo2 .= "Content-Type: text/html; charset=UTF-8\r\n";
      $aux_cuerpo2 .= "Content-Transfer-Encoding: 7bit\r\n\r\n";
      $aux_cuerpo2 .= $aux_cuerpo . "\r\n";



      // Adjuntar archivos
      for ($i = 0; $i < $auxcantidadadj; $i++) {
        $file_path = "../client1/solicitudesdepago/" . $auxid . "/" . $archivosAdjuntos[$i];
        $file_name = $archivosAdjuntos[$i];

        if (file_exists($file_path)) {
          $file_content = file_get_contents($file_path);
          $file_encoded = chunk_split(base64_encode($file_content));

          $aux_cuerpo2 .= "--$boundary\r\n";
          $aux_cuerpo2 .= "Content-Type: application/octet-stream; name=\"$file_name\"\r\n";
          $aux_cuerpo2 .= "Content-Transfer-Encoding: base64\r\n";
          $aux_cuerpo2 .= "Content-Disposition: attachment; filename=\"$file_name\"\r\n\r\n";
          $aux_cuerpo2 .= $file_encoded . "\r\n";
        }
      }

      // Cerrar el boundary UNA VEZ después de todos los archivos
      $aux_cuerpo2 .= "--$boundary--";

      if (mail($para, $asunto, $aux_cuerpo2, $cabeceras)) {
        $respuestaAPI = "SI";
      } else {
        $respuestaAPI = "NO2";
      }

      return;
    }


    if ($_POST["aviso"] == "77") {

      $to = "carlos@ruedaweb.cl";
      $subject = "Correo con adjunto ";
      $from = "avisos@mih.cl";


      // Límites MIME
      $boundary = uniqid('np_');

      // Cabeceras
      $headers = "From: $from\r\n";
      $headers .= "MIME-Version: 1.0\r\n";
      $headers .= "Content-Type: multipart/mixed; boundary=\"$boundary\"\r\n";

      // Archivo a adjuntar
      $file_path = "../client1/upload.php";
      $file_name = "avisos.php";
      $file_content = file_get_contents($file_path);
      $file_encoded = chunk_split(base64_encode($file_content));

      // Cuerpo del mensaje
      $body = "--$boundary\r\n";
      $body .= "Content-Type: text/plain; charset=UTF-8\r\n";
      $body .= $nombre_carpeta . " Este es un correo con un archivo adjunto.\r\n\r\n";

      // Adjuntar archivo
      $body .= "--$boundary\r\n";
      $body .= "Content-Type: application/octet-stream; name=\"$file_name\"\r\n";
      $body .= "Content-Transfer-Encoding: base64\r\n";
      $body .= "Content-Disposition: attachment; filename=\"$file_name\"\r\n\r\n";
      $body .= $file_encoded . "\r\n";
      $body .= "--$boundary--";

      // Enviar correo
      if (mail($to, $subject, $body, $headers)) {
        echo "Éxito: Correo enviado.";
      } else {
        echo "Error: No se pudo enviar.";
      }
    }
    $json = array(
      "status" => 200,
      "detalle" => $respuestaAPI
    );
    echo json_encode($json, true);
    return;
  }


  /*=============================================
    /*======== DELETE  avisos   ===============
    =============================================*/
  public function delete($params)
  {

    $id = $params["avisos"];
    $token = $this->validar_token();
    $antes = "N/A";
    $despues = "id " . $id;
    $tipo = "avisos";
    $funcion =  "Eliminar";
    $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);
    $delete = ModeloAvisos::delete("avisos", $id);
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
    /*======== CREATE  avisos   ===============
    =============================================*/
  public function create($datos)
  {


    $datos = array(
      "nombre" => $_POST["nombre"],
      "descripcion" => $_POST["descripcion"],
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
    $tipo = "avisos";
    $funcion =  "Nuevo";
    $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);
    $create = ModeloAvisos::create("avisos", $datos);
    $json = array(
      "status" => 200,
      "detalle" => $create
    );
    echo json_encode($json, true);
    return;
  }

  /*=============================================
    /*======== ACTUALIZAR  avisos   ===============
    =============================================*/
  public function update($params)
  {

    $id = $params["avisos"];
    parse_str(file_get_contents('php://input'), $datos);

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

    $datos = array(
      "nombre" => $_POST["nombre"],
      "descripcion" => $_POST["descripcion"]
    );
    $avisos = ModeloAvisos::show("avisos", $id);
    // REGISTRAR LOG
    $token = $this->validar_token();
    $antes = json_encode($avisos);
    $despues = json_encode($datos);
    $tipo = "avisos";
    $funcion =  "Actualizar";
    $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);
    $update = ModeloAvisos::update("avisos", $datos);

    if ($update == "ok") {

      $json = array(
        "status" => 200,
        "detalle" => "Registro exitoso, ha sido actualizado"
      );
      echo json_encode($json, true);
      return;
    }
  }

  /*=============================================
    /*======== SOLO UN  avisos   ===============
    =============================================*/
  public function show($id)
  {

    $token = $this->validar_token();
    $antes = "N/A";
    $despues = " id " . $id["avisos"];
    $tipo = "avisos";
    $funcion =  "Ver Registro";
    $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);
    $avisos = ModeloAvisos::show("avisos", $id["avisos"]);
    if (!empty($avisos)) {
      $json = array(
        "status" => 200,
        "detalle" => $avisos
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

  /*=============================================
    /*======== DESPLEGAR  avisos   ===============
    =============================================*/
  public function index()
  {

    $token = $this->validar_token();
    $antes = "Listar Registros INDEX";
    $despues = "N/A";
    $tipo = "avisos";
    $funcion =  "Listar Todo";
    $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);
    $avisos = ModeloAvisos::index("avisos");
    if (!empty($avisos)) {
      $json = array(
        "status" => 200,
        "detalle" => $avisos
      );
      echo json_encode($avisos, true);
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
}
