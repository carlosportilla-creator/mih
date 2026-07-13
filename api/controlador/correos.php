     /*
     $auxRut="";
     $datos = array(
        "interno" => $_POST["interno"],
        "aviso" => $_POST["tipo"],
        "usuario" => $_POST["usuario"]
     );

    if ($_POST["tipo"] == "3") {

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
      }



      $dusdocumentosdetransporte = ModeloDus::showsIns("dus_documentos_de_transporte", $_POST["interno"]);

      if (!empty($dusdocumentosdetransporte)) {
        foreach ($dusdocumentosdetransporte as $key => $value) {
          $auxNombrenave =   substr($value->nombrenave, 0, 20);
        }
      } else {
        $auxNombrenave = " ";
      }

      $dusdestinoytransporte = ModeloDus::showInsT("dus_destino_y_transporte", $_POST["interno"]);
      if (!empty($dusdestinoytransporte)) {


        $auxPuertoembarque = $dusdestinoytransporte->glosapuertoembarque51;
        $auxPuertodestino  = substr($dusdestinoytransporte->glosapuertodesembarque51, 0, 20);
        $auxCompa = $dusdestinoytransporte->nombrecompaniatransportadora;
      }

      $dusconsignatario = ModeloDus::showInsT("dus_consignatario", $_POST["interno"]);
      if (!empty($dusconsignatario)) {

        $auxRecibidor = $dusconsignatario->nombreconsignatario;
      }

      $dusencabezado = ModeloDus::showInsT("dus_encabezado", $_POST["interno"]);
      if (!empty($dusencabezado)) {
        $auxDus = $dusencabezado->aduanadespacho . "-" . $dusencabezado->aduanadv;
        $auxSps = $dusencabezado->sps;
      } else {
        $auxDus = " ";
        $auxSps = " ";
      }

      $dusdus = ModeloDus::showDus("dus", $_POST["interno"]);
      if (!empty($dusdus)) {
        $auxFecha = $dusdus->fecha;
      } else {
        $auxFecha = " ";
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
      } 
      $auxCorreos="";
      $dusCorreo = ModeloDus::showCorreo("clientes",  $auxExportador);
      if (!empty($dusCorreo)) {
          foreach ($dusCorreo as $key => $value) {
             $auxCorreos = $auxCorreos . $value->correo . ", "
          }

       
      } else {
        $auxCorreos = " ";
      }

      //$auxCorreos = rtrim($auxCorreos, ',');

      return $auxCorreos;

      /*
      include 'templates/email_dus.php';

      $para = 'carlos@ruedaweb.cl, mpereira@mih.cl, ' . $auxCorreos;
      $asunto = 'Aviso Creación de DUS  ' . $auxNombrenave . " - "  . $auxRecibidor;
      $mensaje = 'Generacion DUS ';

      $cabeceras = "MIME-Version: 1.0" . "\r\n";
      $cabeceras .= "Content-type:text/html;charset=UTF-8" . "\r\n";


      if (mail($para, $asunto, $aux_cuerpo, $cabeceras)) {
        echo "Correo enviado correctamente.";
      } else {
        echo "Error al enviar el correo.";
      }
    } else {
      echo "no envio correo ";
    }


    // $para   = 'carlos@ruedaweb.cl, mpereira@mih.cl, maq@mih.cl';



    //  return "ok";
     
    */

  //}


     $stmt = Conexion::conectar()->prepare("SELECT b.correo
                                              FROM clientes  a, clientes_avisos b 
                                              where a.rut = :rut
                                              AND a.id = b.cliente
                                              AND b.estado = 1;");

    $stmt->bindParam(":rut", $rut, PDO::PARAM_STR);

    $stmt->execute();

    return $stmt->fetch(PDO::FETCH_OBJ);

    $stmt->close();

    $stmt -= null;