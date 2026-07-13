<html>

<?php
//session_start();
//require_once "app/Controllers/guzzlecontroladorajax.php"";
//require_once "capp/Traits/carga.php";
require_once "app/ajax/controlembarque.ajax.php";
//use HttpRequestHandlerTrait;

echo "Inicio Proceso En RuedaWEb <br>";

//$_SESSION["rapi"] = "https://api-v1.mihsystem.cl";

$directorio = 'archivos/';
$subir_archivo = $directorio . basename($_FILES['subir_archivo']['name']);


//tipodeenvio;tipodecarga;
//$aux = "dus;numerodeguia;fechaemisionguia;referenciaexportador;motonave;codigopuertoembarque;puertodeembarque;codigopuertodestino;puertodestino;patente;codigodeinspeccion;descripcioninspeccion;foliosag;nombredeplanta;codigoconsignatario;nombreconsignatario;rutchofer;nombrechofer;celularchofer;vgm;patentedecarro;tiposdepallet";
$aux = "dus;guia;fechaguia;referencia;motonave;codigopuertoembarque;puertodeembarque;codigopuertodestino;puertodestino;Patente;codigodeinspeccion;descripcioninspeccion;foliosag;nombredeplanta;aux;codigoconsignatario;nombreconsignatario;rutchofer;nombrechofer;celularchofer;vgm;patentedecarro";
$auxdet = "numerodeguia;numerodepallet;secuenciapallet;codigodeespecie;nombreespecie;codigovariedad;nombrevariedad;codigobasepallet;descripcionbasepallet;productor;etiquetas;unidades;calibre;categoria;kilosnetoscaja;kilosbrutoscaja;fechaembalaje;contenedor;sellocia;termografo;palletchep";
$auxsag = "Folio Origen;Código FDA Planta;Patente Camión;Código Reg.Prov.Comuna;Nombre Comuna;Guía;Código de Especie;Nombre de Especie;Cantidad;Total Kilos Netos;Tratamiento;Código Planta;";
$auxtotal = "Cantidad de Guías;Cantidad de Pallets;Cantidad de Cajas";

//echo   $subir_archivo;

if (move_uploaded_file($_FILES['subir_archivo']['tmp_name'], 'archivos/uno.txt')) {
} else {
    echo "La subida ha fallado";
}
$fp = fopen("archivos/uno.txt", "r");

$auxcontador = 0;
$sw = 0;
$aux1 = 0;
$aux2 = 0;
$aux3 = 0;
$aux4 = 0;
$aux5 = 0;
$paramCab = "";
$auxX = "";
while (!feof($fp)) {



    $linea = fgets($fp);


    if ((substr($linea, 0, 7) != "[GUIAS]") || (substr($linea, 0, 7) != "[ANEXO]") || (substr($linea, 0, 5) != "[SAG]") || (substr($linea, 0, 9) != "[TOTALES]") || (substr($linea, 0, 5) != "[FIN]")) {

        $largolinea = strlen($linea);
        $indi = intval($largolinea);
        $indi =  $indi - 3;
        $auxcad = str_split($linea, 1);
        echo  "****************************************************************<br>";
        echo "linea =>" . $largolinea . "-" . $linea[$indi] . "-" . $indi . "<br>";
        echo  "ultimo caracter " . $linea[$indi] . "<br>";
        echo  "****************************************************************<br>";

        if ($linea[$indi] != ";") {
            $linea[$indi + 1] = ";<br>";
        };

        //[GUIAS]
        $auxestado = "1";
        if ($aux1 == "1") {
            echo $linea . "<br>";
            $array = explode(";", $linea);
            $array2 = explode(";", $aux);
            $longitud = count($array);
            $indice = 0;
            if ($longitud > 1) {
                //  echo "=>[GUIAS]<br>";
                $arreglo = array();
                for ($i = 1; $i < $longitud; $i++) {

                    //   echo $array2[$i - 1] . "->" . $array[$i - 1] . "<br>";
                    $auxX = $auxX . $array2[$i - 1] . "-";

                    if ($auxestado == "1") {

                        $arreglo[$indice][0] = $array2[$i - 1];
                        $arreglo[$indice][1] = $array[$i - 1];
                        $indice++;
                        $paramCab = $paramCab . $array2[$i - 1] . "=" . $array[$i - 1];
                        $auxestado = "2";
                    } else {
                        $paramCab = $paramCab . "&" . $array2[$i - 1] . "=" . $array[$i - 1];
                        $arreglo[$indice][0] = $array2[$i - 1];
                        $arreglo[$indice][1] = $array[$i - 1];
                        $indice++;
                    }
                }

                echo "aca se envia cabecera <br>";
                $arreglo[$indice][0] = "tipocarga";
                $arreglo[$indice][1] = "2";
                $indice++;
                $arreglo[$indice][0] = "usuario";
                $arreglo[$indice][1] = "0";
                $indice++;
                $arreglo[$indice][0] = "pallets";
                $arreglo[$indice][1] = "0";
                $indice++;
                $arreglo[$indice][0] = "cajas";
                $arreglo[$indice][1] = "0";
                $indice++;
                $arreglo[$indice][0] = "cajas";
                $arreglo[$indice][1] = "0";
                $indice++;
                $arreglo[$indice][0] = "totalkn";
                $arreglo[$indice][1] = "0";
                $indice++;
                $arreglo[$indice][0] = "totalkb";
                $arreglo[$indice][1] = "0";
                $indice++;
                $arreglo[$indice][0] = "id";
                $arreglo[$indice][1] = "0";
                $indice++;
                $arreglo[$indice][0] = "especie";
                $arreglo[$indice][1] = "0";
                var_dump($arreglo);
                echo "<br>";

                echo $this->makeHttpRequest('POST', "controlembarqueencabezado", $arreglo);



                $aux1 = 0;
            }
            //     echo $paramCab . "-<br>-";
            echo  "<br>Preparacion para Envio-<br>";
            var_dump($paramCab);
            echo  "-<br>";

            echo "token";
            echo $_POST["idtoken"];

            /*
                $curl = curl_init();

                curl_setopt_array($curl, array(
                  CURLOPT_URL =>  $_POST["rapi"] . '/controlembarqueencabezado',
                  CURLOPT_RETURNTRANSFER => true,
                  CURLOPT_ENCODING => '',
                  CURLOPT_MAXREDIRS => 10,
                  CURLOPT_TIMEOUT => 0,
                  CURLOPT_FOLLOWLOCATION => true,
                  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                  CURLOPT_CUSTOMREQUEST => 'POST',
                  CURLOPT_POSTFIELDS => $paramCab,
                  CURLOPT_HTTPHEADER => array(
                    'Authorization: Bearer ' . $_POST["idtoken"]
                  ),
                ));

                $response = curl_exec($curl);
                //$array = json_decode($response, true);
                curl_close($curl);

                echo "=>" . $response . "--<br>";

                echo var_dump($response) . "<br>";

                $idcab = intval($response);

                echo "=>" . $idcab . "<br>";
                $aux1 = "2";
                 */
        }

        //[ANEXO]
        /*
    $auxX = "";
    $auxestado = "1";
    $paramDet = "";
    $dd = '';
    if ($aux2 == "1") {
      $array = explode(";", $linea);
      $array2 = explode(";", $auxdet);
      $longitud = count($array);
      if ($longitud > 1) {
        echo "=>[ANEXO]<br>";
        for ($i = 1; $i < $longitud; $i++) {
          echo $array2[$i - 1] . "->" .  $array[$i - 1] . "<br>";
          $auxX = $auxX . $array2[$i - 1] . "-";


          $dd = $dd . '<div class="col-xl-3 col-sm-3">
									  <div class="form-group mb-3">
										  <label class="small mb-1">' . $array2[$i - 1] . '</label>
										  <input type="text" class="form-control" id="' . $array2[$i - 1] . '" value="<?php echo $el_arreglo[detalle][0][' . $array2[$i - 1] . '] ?>">
											</div>
								  </div>';
          if ($auxestado == "1") {
            $paramDet = $paramDet . "cabecera=" . $idcab . "&" . $array2[$i - 1] . "=" . $array[$i - 1];
            $auxestado = "2";
          } else {
            $paramDet = $paramDet . "&" . $array2[$i - 1] . "=" . $array[$i - 1];
          }
        }
      }

      echo "aca se envia detalle <br>";

      echo "*****************************************************************************<br>";
      echo "<br>" . $dd . "<br>";
      var_dump($paramDet);


      $curl = curl_init();

      curl_setopt_array($curl, array(
        CURLOPT_URL =>  $_POST["rapi"] . '/cargadet',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_POSTFIELDS => $paramDet,
        CURLOPT_HTTPHEADER => array(
          'Authorization: Bearer ' . $_POST["idtoken"]
        ),
      ));

      $response = curl_exec($curl);
      //$array = json_decode($response, true);
      curl_close($curl);
      //$aux2="2";

    }

    */
        //[SAG]
        /*
    if ($aux3 == "1") {
      $array = explode(";", $linea);
      $array2 = explode(";", $auxsag);
      $longitud = count($array);
      if ($longitud > 1) {
        echo "=>[SAG]<br>";
        for ($i = 1; $i < $longitud; $i++) {
          echo $array2[$i - 1] . "->" .  $array[$i - 1] . "<br>";
        }
      }

      $aux3 = "2";
    }
   */
        //[TOTALES]
        /*
    if ($aux4 == "1") {
      $array = explode(";", $linea);
      $array2 = explode(";", $auxtotal);
      $longitud = count($array);
      if ($longitud > 1) {
        echo "=>[TOTALES]<br>";
        for ($i = 1; $i < $longitud; $i++) {
          echo $array2[$i - 1] . "->" .  $array[$i - 1] . "<br>";
        }
      }

      $aux4 = "2";
    }
  }
  */
        //[FIN]
        /*
  if ($aux5 == "1") {
    $array = explode(";", $linea);
    $array2 = explode(";", $auxtotal);
    $longitud = count($array);
    if ($longitud > 1) {
      echo "=>[FIN]<br>";
      for ($i = 1; $i < $longitud; $i++) {
        echo $array2[$i - 1] . "->" .  $array[$i - 1] . "<br>";
      }
    }

    $aux4 = "2";
  }

  */









        //LECTURA CABECERA
        if (substr($linea, 0, 7) == "[GUIAS]") {
            $aux1 = "1";
        }
        if (substr($linea, 0, 7) == "[ANEXO]") {
            $aux2 = "1";
            $aux1 = "0";
        }
        if (substr($linea, 0, 5) == "[SAG]") {
            $aux3 = "1";
            $aux2 = "2";
            $aux1 = "0";
        }
        if (substr($linea, 0, 9) == "[TOTALES]") {
            $aux4 = "1";
            $aux3 = "2";
            $aux1 = "0";
        }
        if (substr($linea, 0, 5) == "[FIN]") {
            $aux5 = "1";
            $aux4 = "2";
            $aux1 = "0";
        }


        $auxcontador = $auxcontador + 1;
    }
}


fclose($fp);



echo "Salida OK";

?>
<script>
    window.location = 'https://system-test.mih.cl/controlembarque';
</script>

</html>