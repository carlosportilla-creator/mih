<?php
session_start();
require_once "../Controllers/guzzlecontroladorajax.php";
require_once "../Traits/HttpRequestHandlerTrait.php";
class AjaxDus
{
    use HttpRequestHandlerTrait;

    public function obtOT()
    {
        echo $this->makeHttpRequest('GET', "ordentrabajo/" . $_POST["id"]);
    }

    public function roleoUnico()
    {
        $arreglo = array();
        $arreglo[0][0] = "id";
        $arreglo[0][1] = $_POST["id"];
        $arreglo[1][0] = "ot_destino";
        $arreglo[1][1] = $_POST["ot_destino"];

        echo $this->makeHttpRequest('POST', "dusroleo", $arreglo);
    }

    public function manualAceptacionDus()
    {
        $arreglo = array();
        $arreglo[0][0] = "instructivo";
        $arreglo[0][1] = $_POST["instructivo"] ?? "";
        $arreglo[1][0] = "aduanadespacho";
        $arreglo[1][1] = $_POST["aduanadespacho"] ?? "";
        $arreglo[2][0] = "aduanafecha";
        $arreglo[2][1] = $_POST["aduanafecha"] ?? "";
        $arreglo[3][0] = "aduanadv";
        $arreglo[3][1] = $_POST["aduanadv"] ?? "";
        $arreglo[4][0] = "aduanaenc";
        $arreglo[4][1] = $_POST["aduanaenc"] ?? "";
        $arreglo[5][0] = "numerointernodedespacho";
        $arreglo[5][1] = $_POST["numerointernodedespacho"] ?? "";

        echo $this->makeHttpRequest('POST', "dusmanualaceptacion", $arreglo);
    }

    public function avisosDus()
    {
        echo $this->makeHttpRequest('GET', "avisosproceso/" . $_POST["interno"]);
    }

    public function crearRegDus()
    {

        $arreglo = array();
        $arreglo[0][0] = "ot";
        $arreglo[0][1] = $_POST["ot"];
        $arreglo[1][0] = "interno";
        $arreglo[1][1] = $_POST["interno"];
        $arreglo[2][0] = "usuario";
        $arreglo[2][1] = $_SESSION["idusuario"];

        echo $this->makeHttpRequest('POST', "dus", $arreglo);
    }

    public function crearRegDeclarados()
    {


        $arreglo[0][0] = "instructivo";
        $arreglo[0][1] = $_POST["instructivo"];
        $arreglo[1][0] = "usuario";
        $arreglo[1][1] = $_SESSION["idusuario"];

        echo $this->makeHttpRequest('POST', "dusdeclarados", $arreglo);
    }

    /*=============================================
    CREAR REG ENCABEZADO
	=============================================*/
    public function crearRegEncabezado()
    {

        $arreglo[0][0] = "numeroDus";
        $arreglo[0][1] = $_POST["numeroDus"];
        $arreglo[1][0] = "instructivo";
        $arreglo[1][1] = $_POST["instructivo"];
        $arreglo[2][0] = "TipoEnvio";
        $arreglo[2][1] = $_POST["TipoEnvio"];
        $arreglo[3][0] = "CodigoDespachador";
        $arreglo[3][1] = $_POST["CodigoDespachador"];
        $arreglo[4][0] = "CodigoOficinaAduana";
        $arreglo[4][1] = $_POST["CodigoOficinaAduana"];
        $arreglo[5][0] = "CodigoTipoOperacion";
        $arreglo[5][1] = $_POST["CodigoTipoOperacion"];
        $arreglo[6][0] = "IndicaDocumentoParcialDus";
        $arreglo[6][1] = $_POST["IndicaDocumentoParcialDus"];
        $arreglo[7][0] = "numerointernodepacho";
        $arreglo[7][1] = $_POST["numerointernodepacho"];
        $arreglo[8][0] = "usuario";
        $arreglo[8][1] = $_SESSION["idusuario"];
        $arreglo[9][0] = "tipoespecie";
        $arreglo[9][1] = $_POST["tipoespecie"];
        $arreglo[10][0] = "broker";
        $arreglo[10][1] = $_POST["broker"];



        echo $this->makeHttpRequest('POST', "dusencabezado", $arreglo);
    }

    public function crearRegTemperaturas()
    {

        $arreglo[0][0] = "instructivo";
        $arreglo[0][1] = $_POST["instructivo"];
        echo $this->makeHttpRequest('POST', "dustemperatura", $arreglo);
    }

    /*=============================================
  CREAR REGISTRO EXPORTADOR PARA DUS
	=============================================*/
    public function crearRegExportador()
    {


        $arreglo[0][0] = "numeroDus";
        $arreglo[0][1] = $_POST["numeroDus"];
        $arreglo[1][0] = "instructivo";
        $arreglo[1][1] = $_POST["instructivo"];
        $arreglo[2][0] = "dusExportador";
        $arreglo[2][1] = $_POST["dusExportador"];
        $arreglo[3][0] = "CodigoTipoDocumentoIdentificacion";
        $arreglo[3][1] = $_POST["CodigoTipoDocumentoIdentificacion"];
        $arreglo[4][0] = "RutExportador";
        $arreglo[4][1] = $_POST["RutExportador"];
        $arreglo[5][0] = "NombreExportador";
        $arreglo[5][1] = $_POST["NombreExportador"];
        $arreglo[6][0] = "ApellidoExportador";
        $arreglo[6][1] = $_POST["ApellidoExportador"];
        $arreglo[7][0] = "comuna";
        $arreglo[7][1] = $_POST["comuna"];
        $arreglo[8][0] = "booking";
        $arreglo[8][1] = $_POST["booking"];
        $arreglo[9][0] = "nombre";
        $arreglo[9][1] = $_POST["nombre"];
        $arreglo[10][0] = "referencia";
        $arreglo[10][1] = $_POST["referencia"];
        $arreglo[11][0] = "idagente";
        $arreglo[11][1] = $_POST["idagente"];
        $arreglo[12][0] = "dusAgentenombre";
        $arreglo[12][1] = $_POST["dusAgentenombre"];
        $arreglo[13][0] = "CodigoDespachador";
        $arreglo[13][1] = $_POST["CodigoDespachador"];
        $arreglo[14][0] = "direccion";
        $arreglo[14][1] = $_POST["direccion"];
        $arreglo[15][0] = "usuario";
        $arreglo[15][1] = $_SESSION["idusuario"];
        $arreglo[16][0] = "porcentaje";
        $arreglo[16][1] = $_POST["porcentaje"];
        $arreglo[17][0] = "correo";
        $arreglo[17][1] = $_POST["correo"];


        echo $this->makeHttpRequest('POST', "dusexportador", $arreglo);
    }


    /*=============================================
  ELIMINAR ITEM  PARA DUS
	=============================================*/





    /*=============================================
  OBTENER ENCABEZADO
	=============================================*/
    public function ajaxObtenerEncabezado()
    {

        $uno    = $_POST["id"];


        $curl = curl_init();
        //  encabezado totales exportador consignatario   destinoytransporte bultos documentosdetransporte
        // antecedentesfinancieros items showtdus
        curl_setopt_array($curl, array(
            CURLOPT_URL => $_SESSION["rapi"] .  '/encabezado/' . $uno,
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
    public function ajaxObtenerExportador()
    {

        $uno    = $_POST["id"];


        $curl = curl_init();
        //  encabezado totales exportador consignatario   destinoytransporte bultos documentosdetransporte
        // antecedentesfinancieros items showtdus
        curl_setopt_array($curl, array(
            CURLOPT_URL => $_SESSION["rapi"] .  '/exportador/' . $uno,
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
    public function ajaxObtenerConsignatario()
    {

        $uno    = $_POST["id"];


        $curl = curl_init();
        //  encabezado totales exportador consignatario   destinoytransporte bultos documentosdetransporte
        // antecedentesfinancieros items showtdus
        curl_setopt_array($curl, array(
            CURLOPT_URL => $_SESSION["rapi"] .  '/consignatario/' . $uno,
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
    public function ajaxObtenerDestinoTransporte()
    {

        $uno    = $_POST["id"];


        $curl = curl_init();
        //  encabezado totales exportador consignatario   destinoytransporte bultos documentosdetransporte
        // antecedentesfinancieros items showtdus
        curl_setopt_array($curl, array(
            CURLOPT_URL => $_SESSION["rapi"] .  '/destinoytransporte/' . $uno,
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
    public function ajaxObtenerBultos()
    {

        $uno    = $_POST["id"];


        $curl = curl_init();
        //  encabezado totales exportador consignatario   destinoytransporte bultos documentosdetransporte
        // antecedentesfinancieros items showtdus
        curl_setopt_array($curl, array(
            CURLOPT_URL => $_SESSION["rapi"] .  '/bultos/' . $uno,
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
    public function ajaxObtenerVB()
    {

        $uno    = $_POST["id"];


        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => $_SESSION["rapi"] .  '/vistosbuenosdus/' . $uno,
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
    public function obtenerDocumentosTransporte()
    {

        echo $this->makeHttpRequest('GET', "documentosdetransporte/" . $_POST["instructivo"]);
    }
    public function obtenerDocumentosTransporteDet()
    {

        echo $this->makeHttpRequest('GET', "documentosdetransportedet/" . $_POST["instructivo"]);
    }

    public function obtenerContenedores()
    {

        echo $this->makeHttpRequest('GET', "contenedor/" . $_POST["instructivo"]);
    }

    /*=============================================
  OBTENER  antecedentesfinancieros
	=============================================*/
    public function ajaxObtenerAntecedentesFinancieros()
    {

        $uno    = $_POST["id"];


        $curl = curl_init();
        //  encabezado totales exportador consignatario   destinoytransporte bultos documentosdetransporte
        // antecedentesfinancieros items showtdus
        curl_setopt_array($curl, array(
            CURLOPT_URL => $_SESSION["rapi"] .  '/antecedentesfinancieros/' . $uno,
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
    public function ajaxObtenerItems()
    {

        $uno    = $_POST["id"];


        $curl = curl_init();
        //  encabezado totales exportador consignatario   destinoytransporte bultos documentosdetransporte
        // antecedentesfinancieros items showtdus
        curl_setopt_array($curl, array(
            CURLOPT_URL => $_SESSION["rapi"] .  '/items/' . $uno,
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
    public function ajaxObtenerObsItems()
    {

        $uno    = $_POST["id"];


        $curl = curl_init();
        //  encabezado totales exportador consignatario   destinoytransporte bultos documentosdetransporte
        // antecedentesfinancieros items showtdus
        curl_setopt_array($curl, array(
            CURLOPT_URL => $_SESSION["rapi"] .  '/obsitems/' . $uno,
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
    public function ajaxPrimerEnvio()
    {

        $interno        = $_POST["interno"];
        $instructivo    = $_POST["instructivo"];

        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => $_SESSION["rapi"] . '/tdusf',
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

    public function generarXml()
    {


        $interno        = $_POST["interno"];
        $instructivo    = $_POST["instructivo"];

        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => $_SESSION["rapi"] . '/tdusfxml',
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
    }
    /*=============================================
  PRIMER ENVIO
	=============================================*/
    public function ajaxObtPrimerEnvio()
    {

        $uno    = $_POST["id"];


        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => $_SESSION["rapi"] .  '/tdus/' . $uno,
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
    public function ajaxPrimerEnvioR()
    {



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
    public function ajaxConsultaDus()
    {

        $uno    = $_POST["id"];


        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => $_SESSION["rapi"] .  '/consultadus/' . $uno,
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
    public function ajaxConsultaDusleg()
    {

        $uno    = $_POST["id"];


        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => $_SESSION["rapi"] .  '/consultadusleg/' . $uno,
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
  ACT REG ENCABEZADO
	=============================================*/
    public function actRegEncabezado()
    {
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
        $id =  $_POST["id"];
        $sps =  $_POST["sps"];
        $status_proceso =  $_POST["status_proceso"];
        $tipoespecie = $_POST["tipoespecie"];
        $broker = $_POST["broker"];
        $IndicaDocumentoParcialDus = $_POST["IndicaDocumentoParcialDus"];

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
            CURLOPT_POSTFIELDS => 'numerodus=' . $numerodus . '&sps=' . $sps .  '&status_proceso=' . $status_proceso . '&instructivo=' . $instructivo . '&TipoEnvio=' . $TipoEnvio . '&CodigoOficinaAduana=' . $CodigoOficinaAduana . '&CodigoTipoOperacion=' . $CodigoTipoOperacion . '&numerointernodepacho=' . $numerointernodepacho . '&numeroparcial=' . $numeroparcial . '&totalparcial=' . $totalparcial . '&porcentaje=' . $porcentaje . '&CodigoDespachador=' . $CodigoDespachador . '&id=' . $id . '&usuario=' . $usuario . '&tipoespecie=' . $tipoespecie . '&broker=' . $broker . '&IndicaDocumentoParcialDus=' . $IndicaDocumentoParcialDus,
            CURLOPT_HTTPHEADER => array(
                'Authorization: Bearer ' . $_SESSION["token"]
            ),
        ));
        $response = curl_exec($curl);
        curl_close($curl);
        echo $response;
    }


    /*=============================================
  CREAR REG DOCUMENTO TRANSPORTE
	=============================================*/
    public function crearRegDocumentoTransporte()
    {

        $arreglo[0][0] = "numeroDus";
        $arreglo[0][1] = $_POST["numeroDus"];
        $arreglo[1][0] = "instructivo";
        $arreglo[1][1] = $_POST["instructivo"];
        $arreglo[2][0] = "ot";
        $arreglo[2][1] = $_POST["ot"];
        $arreglo[3][0] = "puerto";
        $arreglo[3][1] = $_POST["puerto"];

        echo $this->makeHttpRequest('POST', "dusdocumentot", $arreglo);
    }

    public function crearRegDoc()
    {

        $arreglo[0][0] = "numeroDus";
        $arreglo[0][1] = $_POST["numeroDus"];
        $arreglo[1][0] = "instructivo";
        $arreglo[1][1] = $_POST["instructivo"];
        $arreglo[2][0] = "secuencia";
        $arreglo[2][1] = $_POST["secuencia"];
        $arreglo[3][0] = "nombrenave";
        $arreglo[3][1] = $_POST["nombrenave"];
        $arreglo[4][0] = "rutanave";
        $arreglo[4][1] = $_POST["rutanave"];
        $arreglo[5][0] = "numerodocumeot";
        $arreglo[5][1] = $_POST["numerodocumeot"];
        $arreglo[6][0] = "fechadocumento";
        $arreglo[6][1] = $_POST["fechadocumento"];

        echo $this->makeHttpRequest('POST', "dusdocleg", $arreglo);
    }

    public function crearRegDocLeg()
    {

        $arreglo[0][0] = "numeroDus";
        $arreglo[0][1] = $_POST["numeroDus"];
        $arreglo[1][0] = "instructivo";
        $arreglo[1][1] = $_POST["instructivo"];
        $arreglo[2][0] = "secuencia";
        $arreglo[2][1] = $_POST["secuencia"];
        $arreglo[3][0] = "nombrenave";
        $arreglo[3][1] = $_POST["nombrenave"];
        $arreglo[4][0] = "rutanave";
        $arreglo[4][1] = $_POST["rutanave"];
        $arreglo[5][0] = "numerodocumeot";
        $arreglo[5][1] = $_POST["numerodocumeot"];
        $arreglo[6][0] = "fechadocumento";
        $arreglo[6][1] = $_POST["fechadocumento"];

        echo $this->makeHttpRequest('POST', "dusdocleg", $arreglo);
    }

    public function crearRegContenedor()
    {

        $arreglo[0][0] = "numeroDus";
        $arreglo[0][1] = $_POST["numeroDus"];
        $arreglo[1][0] = "instructivo";
        $arreglo[1][1] = $_POST["instructivo"];
        $arreglo[2][0] = "secuencia";
        $arreglo[2][1] = $_POST["secuencia"];
        $arreglo[3][0] = "sigla";
        $arreglo[3][1] = $_POST["sigla"];
        $arreglo[4][0] = "old_sigla";
        $arreglo[4][1] = isset($_POST["old_sigla"]) ? $_POST["old_sigla"] : "";

        echo $this->makeHttpRequest('POST', "duscontenedor", $arreglo);
    }


    /*=============================================
  ACTUALIZAR  EXPORTADOR PARA DUS
	=============================================*/
    public function actRegExportador()
    {

        $arreglo[0][0] = "numeroDus";
        $arreglo[0][1] = $_POST["numeroDus"];
        $arreglo[1][0] = "instructivo";
        $arreglo[1][1] = $_POST["instructivo"];
        $arreglo[2][0] = "dusExportador";
        $arreglo[2][1] = $_POST["dusExportador"];
        $arreglo[3][0] = "CodigoTipoDocumentoIdentificacion";
        $arreglo[3][1] = $_POST["CodigoTipoDocumentoIdentificacion"];
        $arreglo[4][0] = "RutExportador";
        $arreglo[4][1] = $_POST["RutExportador"];
        $arreglo[5][0] = "NombreExportador";
        $arreglo[5][1] = $_POST["NombreExportador"];
        $arreglo[6][0] = "ApellidoExportador";
        $arreglo[6][1] = $_POST["ApellidoExportador"];
        $arreglo[7][0] = "comuna";
        $arreglo[7][1] = $_POST["comuna"];
        $arreglo[8][0] = "booking";
        $arreglo[8][1] = $_POST["booking"];
        $arreglo[9][0] = "nombre";
        $arreglo[9][1] = substr($_POST["nombrecorto"], 0, 19);
        $arreglo[10][0] = "referencia";
        $arreglo[10][1] = $_POST["referencia"];
        $arreglo[11][0] = "idagente";
        $arreglo[11][1] = $_POST["idagente"];
        $arreglo[12][0] = "dusAgentenombre";
        $arreglo[12][1] = $_POST["dusAgentenombre"];
        $arreglo[13][0] = "CodigoDespachador";
        $arreglo[13][1] = $_POST["CodigoDespachador"];
        $arreglo[14][0] = "direccion";
        $arreglo[14][1] = $_POST["direccion"];
        $arreglo[15][0] = "codigoAgente";
        $arreglo[15][1] = $_POST["codigoAgente"];
        $arreglo[16][0] = "descripcionAgente";
        $arreglo[16][1] = $_POST["descripcionAgente"];
        $arreglo[17][0] = "correo";
        $arreglo[17][1] = $_POST["correo"];
        $arreglo[18][0] = "usuario";
        $arreglo[18][1] = $_SESSION["idusuario"];



        echo $this->makeHttpRequest('POST', "dusexportadoract", $arreglo);
    }

    public function ajaxActVistosBuenos()
    {


        $numeroDus    = $_POST["numeroDus"];
        $instructivo    = $_POST["instructivo"];
        $secuenciavistobueno    = $_POST["secuenciavistobueno"];
        $codigovistobueno    = $_POST["codigovistobueno"];
        $resolucionvistobueno    = $_POST["resolucionvistobueno"];
        $glosavistobueno    = $_POST["glosavistobueno"];
        $serievistobueno    = $_POST["serievistobueno"];
        $fechavistobueno    = $_POST["fechavistobueno"];
        $seleccionado    = $_POST["seleccionado"];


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
            CURLOPT_POSTFIELDS => 'numeroDus=' . $numeroDus . '&instructivo=' . $instructivo . '&secuenciavistobueno=' . $secuenciavistobueno . '&codigovistobueno=' . $codigovistobueno .
                '&resolucionvistobueno=' . $resolucionvistobueno . '&glosavistobueno=' . $glosavistobueno . '&serievistobueno=' . $serievistobueno . '&fechavistobueno=' . $fechavistobueno . '&seleccionado=' . $seleccionado . '&idusuario=' . $idusuario,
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
    public function crearRegConsignatario()
    {


        $arreglo[0][0] = "numeroDus";
        $arreglo[0][1] = $_POST["numeroDus"];
        $arreglo[1][0] = "instructivo";
        $arreglo[1][1] = $_POST["instructivo"];
        $arreglo[2][0] = "NombreConsignatario";
        $arreglo[2][1] = $_POST["NombreConsignatario"];


        echo $this->makeHttpRequest('POST', "dusconsignatario", $arreglo);
    }


    /*=============================================
  ACTUALIZAR REG EXPORTADOR PARA DUS
	=============================================*/
    public function actRegConsignatario()
    {

        $arreglo[0][0] = "numeroDus";
        $arreglo[0][1] = $_POST["numeroDus"];
        $arreglo[1][0] = "instructivo";
        $arreglo[1][1] = $_POST["instructivo"];
        $arreglo[2][0] = "NombreConsignatario";
        $arreglo[2][1] = $_POST["NombreConsignatario"];
        $arreglo[3][0] = "usuario";
        $arreglo[3][1] = $_SESSION["idusuario"];

        echo $this->makeHttpRequest('POST', "dusconsignatarioact", $arreglo);
    }

    /*=============================================
  CREAR REG DESTINO TRANSPORTE
	=============================================*/
    public function crearRegDestinoTranporte()
    {

        $arreglo[0][0] = "numeroDus";
        $arreglo[0][1] = $_POST["numeroDus"];
        $arreglo[1][0] = "instructivo";
        $arreglo[1][1] = $_POST["instructivo"];
        $arreglo[2][0] = "puertoembarque";
        $arreglo[2][1] = $_POST["puertoembarque"];
        $arreglo[3][0] = "GlosaPuertoEmbarque51";
        $arreglo[3][1] = $_POST["GlosaPuertoEmbarque51"];
        $arreglo[4][0] = "dusRegion";
        $arreglo[4][1] = $_POST["dusRegion"];
        $arreglo[5][0] = "dusTipoCarga";
        $arreglo[5][1] = $_POST["dusTipoCarga"];
        $arreglo[6][0] = "dusViaTransporte";
        $arreglo[6][1] = $_POST["dusViaTransporte"];
        $arreglo[7][0] = "dusPuertoDestino";
        $arreglo[7][1] = $_POST["dusPuertoDestino"];
        $arreglo[8][0] = "CodigoPuertoDeDesembarque51";
        $arreglo[8][1] = $_POST["CodigoPuertoDeDesembarque51"];
        $arreglo[9][0] = "GlosaPuertoDesembarque51";
        $arreglo[9][1] = $_POST["GlosaPuertoDesembarque51"];
        $arreglo[10][0] = "dusPaisDestino";
        $arreglo[10][1] = $_POST["dusPaisDestino"];
        $arreglo[11][0] = "CodigoPaisDestino51";
        $arreglo[11][1] = $_POST["CodigoPaisDestino51"];
        $arreglo[12][0] = "GlosaPaisDestino51";
        $arreglo[12][1] = $_POST["GlosaPaisDestino51"];
        $arreglo[13][0] = "dusPaisAdquisicion";
        $arreglo[13][1] = $_POST["dusPaisAdquisicion"];
        $arreglo[14][0] = "CodigoPaisAdquisicion51";
        $arreglo[14][1] = $_POST["CodigoPaisAdquisicion51"];
        $arreglo[15][0] = "dusCompaniaTrans";
        $arreglo[15][1] = $_POST["dusCompaniaTrans"];
        $arreglo[16][0] = "CodigoPaisCompaniaTransportadora51";
        $arreglo[16][1] = $_POST["CodigoPaisCompaniaTransportadora51"];
        $arreglo[17][0] = "NombreCompaniaTransportadora";
        $arreglo[17][1] = $_POST["NombreCompaniaTransportadora"];
        $arreglo[18][0] = "RUTCompaniaTransportadora";
        $arreglo[18][1] = $_POST["RUTCompaniaTransportadora"];
        $arreglo[19][0] = "EmisorDocumentoTransporte";
        $arreglo[19][1] = $_POST["EmisorDocumentoTransporte"];
        $arreglo[20][0] = "RUTEmisorDocumentoTransporte";
        $arreglo[20][1] = $_POST["RUTEmisorDocumentoTransporte"];

        echo $this->makeHttpRequest('POST', "dusdestinotransporte", $arreglo);
    }

    /*=============================================
  ACTUALIZAR REG DESTINO TRANSPORTE
	=============================================*/
    public function actRegDestinoTranporte()
    {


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
        $NombreCompaniaTransportadora = $_POST["dusCompaniaTrans"];
        $CodigoPaisCompaniaTransportadora51 = $_POST["CodigoPaisCompaniaTransportadora51"];
        $RUTCompaniaTransportadora = $_POST["RUTCompaniaTransportadora"];
        $EmisorDocumentoTransporte = $_POST["EmisorDocumentoTransporte"];
        $RUTEmisorDocumentoTransporte = $_POST["RUTEmisorDocumentoTransporte"];
        $iddusPuertoDestino = $_POST["iddusPuertoDestino"];



        $arreglo[0][0] = "numeroDus";
        $arreglo[0][1] = $_POST["numeroDus"];
        $arreglo[1][0] = "instructivo";
        $arreglo[1][1] = $_POST["instructivo"];
        $arreglo[2][0] = "puertoembarque";
        $arreglo[2][1] = $_POST["puertoembarque"];
        $arreglo[3][0] = "GlosaPuertoEmbarque51";
        $arreglo[3][1] = $_POST["GlosaPuertoEmbarque51"];
        $arreglo[4][0] = "dusRegion";
        $arreglo[4][1] = $_POST["dusRegion"];
        $arreglo[5][0] = "dusTipoCarga";
        $arreglo[5][1] = $_POST["dusTipoCarga"];
        $arreglo[6][0] = "dusViaTransporte";
        $arreglo[6][1] = $_POST["dusViaTransporte"];
        $arreglo[7][0] = "CodigoPuertoDeDesembarque51";
        $arreglo[7][1] = $_POST["CodigoPuertoDeDesembarque51"];
        $arreglo[8][0] = "GlosaPuertoDesembarque51";
        $arreglo[8][1] = $_POST["GlosaPuertoDesembarque51"];
        $arreglo[9][0] = "CodigoPaisDestino51";
        $arreglo[9][1] = $_POST["CodigoPaisDestino51"];
        $arreglo[10][0] = "GlosaPaisDestino51";
        $arreglo[10][1] = $_POST["GlosaPaisDestino51"];
        $arreglo[11][0] = "CodigoPaisAdquisicion51";
        $arreglo[11][1] = $_POST["CodigoPaisAdquisicion51"];
        $arreglo[12][0] = "NombreCompaniaTransportadora";
        $arreglo[12][1] = $_POST["NombreCompaniaTransportadora"];
        $arreglo[13][0] = "CodigoPaisCompaniaTransportadora51";
        $arreglo[13][1] = $_POST["CodigoPaisCompaniaTransportadora51"];
        $arreglo[14][0] = "RUTCompaniaTransportadora";
        $arreglo[14][1] = $_POST["RUTCompaniaTransportadora"];
        $arreglo[15][0] = "EmisorDocumentoTransporte";
        $arreglo[15][1] = $_POST["EmisorDocumentoTransporte"];
        $arreglo[16][0] = "RUTEmisorDocumentoTransporte";
        $arreglo[16][1] = $_POST["RUTEmisorDocumentoTransporte"];
        $arreglo[17][0] = "usuario";
        $arreglo[17][1] = $_SESSION["idusuario"];
        $arreglo[18][0] = "iddusPuertoDestino";
        $arreglo[18][1] = $_POST["iddusPuertoDestino"];
 
        

        echo $this->makeHttpRequest('POST', "dusdestinotransporteact", $arreglo);
    }


    /*=============================================
  CREAR REG ANTECEDENTES FINANCIEROS

	=============================================*/
    public function crearRegAntecedentesFinancieros()
    {


        $arreglo[0][0] = "numeroDus";
        $arreglo[0][1] = $_POST["numeroDus"];
        $arreglo[1][0] = "instructivo";
        $arreglo[1][1] = $_POST["instructivo"];
        $arreglo[2][0] = "dusMoneda";
        $arreglo[2][1] = $_POST["dusMoneda"];
        $arreglo[3][0] = "ModalidadVenta";
        $arreglo[3][1] = $_POST["ModalidadVenta"];
        $arreglo[4][0] = "ClausulaVentaTransaccion51";
        $arreglo[4][1] = $_POST["ClausulaVentaTransaccion51"];
        $arreglo[5][0] = "CodigoFormaPago";
        $arreglo[5][1] = $_POST["CodigoFormaPago"];
        $arreglo[6][0] = "ValorClausulaVenta";
        $arreglo[6][1] = $_POST["ValorClausulaVenta"];
        $arreglo[7][0] = "ComisionesEnElExterior";
        $arreglo[7][1] = $_POST["ComisionesEnElExterior"];
        $arreglo[8][0] = "ValorTotalFOB";
        $arreglo[8][1] = $_POST["ValorTotalFOB"];

        echo $this->makeHttpRequest('POST', "dusantecedentesfinancieros", $arreglo);
    }

    public function actAntecedentesFinancieros()
    {


        $numeroDus      = $_POST["numeroDus"];
        $instructivo    = $_POST["instructivo"];
        $idusuario      = $_SESSION["idusuario"];
        $dusMoneda      = $_POST["dusMoneda"];
        $ModalidadVenta    = $_POST["ModalidadVenta"];
        $ClausulaVentaTransaccion51    = $_POST["ClausulaVentaTransaccion51"];
        $CodigoFormaPago       = $_POST["CodigoFormaPago"];
        $ValorClausulaVenta    = $_POST["ValorClausulaVenta"];
        $ComisionesEnElExterior  = $_POST["ComisionesEnElExterior"];
        $ValorTotalFOB           = $_POST["ValorTotalFOB"];
        $otrosgastosdeducibles   = $_POST["otrosgastosdeducibles"];
        $fechapago               = $_POST["fechapago"];
        $valorliquidoretorno     = $_POST["valorliquidoretorno"];
        $regsusp     = $_POST["regsusp"];
        $flete      = $_POST["flete"];
        $seguro     = $_POST["seguro"];


        $arreglo[0][0] = "numeroDus";
        $arreglo[0][1] = $_POST["numeroDus"];
        $arreglo[1][0] = "instructivo";
        $arreglo[1][1] = $_POST["instructivo"];
        $arreglo[2][0] = "dusMoneda";
        $arreglo[2][1] = $_POST["dusMoneda"];
        $arreglo[3][0] = "ModalidadVenta";
        $arreglo[3][1] = $_POST["ModalidadVenta"];
        $arreglo[4][0] = "ClausulaVentaTransaccion51";
        $arreglo[4][1] = $_POST["ClausulaVentaTransaccion51"];
        $arreglo[5][0] = "CodigoFormaPago";
        $arreglo[5][1] = $_POST["CodigoFormaPago"];
        $arreglo[6][0] = "ValorClausulaVenta";
        $arreglo[6][1] = $_POST["ValorClausulaVenta"];
        $arreglo[7][0] = "ComisionesEnElExterior";
        $arreglo[7][1] = $_POST["ComisionesEnElExterior"];
        $arreglo[8][0] = "ValorTotalFOB";
        $arreglo[8][1] = $_POST["ValorTotalFOB"];
        $arreglo[9][0] = "otrosgastosdeducibles";
        $arreglo[9][1] = $_POST["otrosgastosdeducibles"];
        $arreglo[10][0] = "fechapago";
        $arreglo[10][1] = $_POST["fechapago"];
        $arreglo[11][0] = "valorliquidoretorno";
        $arreglo[11][1] = $_POST["valorliquidoretorno"];
        $arreglo[12][0] = "usuario";
        $arreglo[12][1] = $_SESSION["idusuario"];
        $arreglo[13][0] = "regsusp";
        $arreglo[13][1] = $_POST["regsusp"];
        $arreglo[14][0] = "flete";
        $arreglo[14][1] = $_POST["flete"];
        $arreglo[15][0] = "seguro";
        $arreglo[15][1] = $_POST["seguro"];
        $arreglo[16][0] = "totalcif";
        $arreglo[16][1] = $_POST["totalcif"];



        echo $this->makeHttpRequest('POST', "dusantecedentesfinancierosact", $arreglo);
    }

    /*=============================================
  CREAR REG ITEM
	=============================================*/
    public function crearRegItem()
    {


        $arreglo[0][0] = "numeroDus";
        $arreglo[0][1] = $_POST["numeroDus"];
        $arreglo[1][0] = "instructivo";
        $arreglo[1][1] = $_POST["instructivo"];
        $arreglo[2][0] = "secuencia";
        $arreglo[2][1] = $_POST["secuencia"];
        $arreglo[3][0] = "codigoarancel";
        $arreglo[3][1] = $_POST["codigoarancel"];
        $arreglo[4][0] = "codigoaranceludm";
        $arreglo[4][1] = $_POST["codigoaranceludm"];
        $arreglo[5][0] = "cantidaddemercancias";
        $arreglo[5][1] = $_POST["cantidaddemercancias"];
        $arreglo[6][0] = "fobunitario";
        $arreglo[6][1] = $_POST["fobunitario"];
        $arreglo[7][0] = "fobus";
        $arreglo[7][1] = $_POST["fobus"];
        $arreglo[8][0] = "pesoneto";
        $arreglo[8][1] = $_POST["pesoneto"];
        $arreglo[9][0] = "pesobrutoitem";
        $arreglo[9][1] = $_POST["pesobrutoitem"];
        $arreglo[10][0] = "especie";
        $arreglo[10][1] = $_POST["especie"];
        $arreglo[11][0] = "variedad";
        $arreglo[11][1] = $_POST["variedad"];
        $arreglo[12][0] = "descriptor";
        $arreglo[12][1] = $_POST["descriptor"];
        $arreglo[13][0] = "fobcaja";
        $arreglo[13][1] = $_POST["fobcaja"];
        $arreglo[14][0] = "kn";
        $arreglo[14][1] = $_POST["kiloneto"];
        $arreglo[15][0] = "kb";
        $arreglo[15][1] = $_POST["kilobruto"];
        $arreglo[16][0] = "bultoitem";
        $arreglo[16][1] = $_POST["bultoitem"];
        $arreglo[17][0] = "leg";
        $arreglo[17][1] = $_POST["leg"];
        $arreglo[18][0] = "bultoitem";
        $arreglo[18][1] = $_POST["bultoitem"];
        $arreglo[19][0] = "usuario";
        $arreglo[19][1] = $_SESSION["idusuario"];

        echo $this->makeHttpRequest('POST', "dusitem", $arreglo);
    }

    /*=============================================
  CREAR REG ITEM
	=============================================*/
    public function ajaxActRegItem()
    {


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
        $descriptor  = $_POST["descriptor"];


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
            CURLOPT_POSTFIELDS => 'numeroDus=' . $numeroDus . '&instructivo=' . $instructivo . '&secuencia=' . $secuencia . '&codigoarancel=' . $codigoarancel . '&codigoaranceludm=' .
                $codigoaranceludm . '&cantidaddemercancias=' . $cantidaddemercancias . '&fobunitario=' . $fobunitario . '&fobus=' . $fobus . '&pesobrutoitem=' . $pesobrutoitem
                . '&especie=' . $especie . '&variedad=' . $variedad . '&descriptor=' . urlencode($descriptor),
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
    public function actRegTotales()
    {

        $obsgenerales =  $_POST["obsgenerales"];

        if ($obsgenerales == "") {
            $obsgenerales = " ";
        }

        $arreglo[0][0] = "numeroDus";
        $arreglo[0][1] = $_POST["numeroDus"];
        $arreglo[1][0] = "instructivo";
        $arreglo[1][1] = $_POST["instructivo"];
        $arreglo[2][0] = "totalitems";
        $arreglo[2][1] = $_POST["totalitems"];
        $arreglo[3][0] = "totalbultos";
        $arreglo[3][1] = $_POST["totalbultos"];
        $arreglo[4][0] = "pesototal";
        $arreglo[4][1] = $_POST["pesototal"];
        $arreglo[5][0] = "valorfobtotal";
        $arreglo[5][1] = $_POST["valorfobtotal"];
        $arreglo[6][0] = "segurototal";
        $arreglo[6][1] = $_POST["segurototal"];
        $arreglo[7][0] = "fletetotal";
        $arreglo[7][1] = $_POST["fletetotal"];
        $arreglo[8][0] = "valorciftotal";
        $arreglo[8][1] = $_POST["valorciftotal"];
        $arreglo[9][0] = "obsgenerales";
        $arreglo[9][1] = $_POST["obsgenerales"];
        $arreglo[10][0] = "obsgenerales";
        $arreglo[10][1] = $obsgenerales;
        $arreglo[11][0] = "usuario";
        $arreglo[11][1] = $_SESSION["idusuario"];

        echo $this->makeHttpRequest('POST', "dustotalesact", $arreglo);
    }
    public function actRegTempreratura()
    {
        $arreglo[0][0] = "instructivo";
        $arreglo[0][1] = $_POST["instructivo"];
        $arreglo[1][0] = "humedad";
        $arreglo[1][1] = $_POST["humedad"];
        $arreglo[2][0] = "co2";
        $arreglo[2][1] = $_POST["co2"];
        $arreglo[3][0] = "o2";
        $arreglo[3][1] = $_POST["o2"];
        $arreglo[4][0] = "atmosfera";
        $arreglo[4][1] = $_POST["atmosfera"];
        $arreglo[5][0] = "frio";
        $arreglo[5][1] = $_POST["frio"];
        $arreglo[6][0] = "usuario";
        $arreglo[6][1] = $_SESSION["idusuario"];
        $arreglo[7][0] = "gcelsius";
        $arreglo[7][1] = $_POST["gcelsius"];
        $arreglo[8][0] = "ventilacion";
        $arreglo[8][1] = $_POST["ventilacion"];
        $arreglo[9][0] = "opcventilacion";
        $arreglo[9][1] = $_POST["opcventilacion"];


        echo $this->makeHttpRequest('POST', "dustemperaturaact", $arreglo);
    }
    public function  actDeclarados()
    {

        $arreglo[0][0] = "instructivo";
        $arreglo[0][1] = $_POST["instructivo"];
        $arreglo[1][0] = "tipo";
        $arreglo[1][1] = $_POST["tipo"];
        $arreglo[2][0] = "cantidad";
        $arreglo[2][1] = $_POST["cantidad"];
        $arreglo[3][0] = "usuario";
        $arreglo[3][1] = $_SESSION["idusuario"];

        echo $this->makeHttpRequest('POST', "dusdeclaradosact", $arreglo);
    }

    public function  actDocumento()
    {


        $arreglo[0][0] = "instructivo";
        $arreglo[0][1] = $_POST["instructivo"];
        $arreglo[1][0] = "numerodocumeot";
        $arreglo[1][1] = $_POST["numerodocumeot"];
        $arreglo[2][0] = "fechadocumento";
        $arreglo[2][1] = $_POST["fechadocumento"];
        $arreglo[3][0] = "usuario";
        $arreglo[3][1] = $_SESSION["idusuario"];

        echo $this->makeHttpRequest('POST', "dusdocumentosact", $arreglo);
    }


    /*=============================================
  CREAR REG ITEM
	=============================================*/
    public function crearRegBulto()
    {
        $numeroDus    = $_POST["numeroDus"];
        $instructivo  = $_POST["instructivo"];
        $secuencia    = $_POST["secuencia"];
        $codigobulto51    = $_POST["codigobulto51"];
        $cantidadbultos    = $_POST["cantidadbultos"];
        $subcontinente   = $_POST["subcontinente"];
        $nombre   = $_POST["nombre"];

        $arreglo[0][0] = "numeroDus";
        $arreglo[0][1] = $_POST["numeroDus"];
        $arreglo[1][0] = "instructivo";
        $arreglo[1][1] = $_POST["instructivo"];

        $arreglo[2][0] = "secuencia";
        $arreglo[2][1] = $_POST["secuencia"];
        $arreglo[3][0] = "codigobulto51";
        $arreglo[3][1] = $_POST["codigobulto51"];
        $arreglo[4][0] = "cantidadbultos";
        $arreglo[4][1] = $_POST["cantidadbultos"];
        $arreglo[5][0] = "subcontinente";
        $arreglo[5][1] = $_POST["subcontinente"];
        $arreglo[6][0] = "nombre";
        $arreglo[6][1] = $_POST["nombre"];

        $arreglo[7][0] = "bultoembalaje";
        $arreglo[7][1] = $_POST["bultoembalaje"];
        $arreglo[8][0] = "bultoembalajecod";
        $arreglo[8][1] = $_POST["bultoembalajecod"];
        $arreglo[9][0] = "bultocantidad";
        $arreglo[9][1] = $_POST["bultocantidad"];

        $arreglo[10][0] = "bultodsc";
        $arreglo[10][1] = $_POST["bultodsc"];
        /*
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
*/
        echo $this->makeHttpRequest('POST', "dusbulto", $arreglo);
    }
    /*=============================================
  CREAR REG totales
	=============================================*/
    public function crearRegTotales()
    {

        $arreglo[0][0] = "numeroDus";
        $arreglo[0][1] = $_POST["numeroDus"];
        $arreglo[1][0] = "instructivo";
        $arreglo[1][1] = $_POST["instructivo"];
        $arreglo[2][0] = "totalitems";
        $arreglo[2][1] = $_POST["totalitems"];
        $arreglo[3][0] = "totalbultos";
        $arreglo[3][1] = $_POST["totalbultos"];
        $arreglo[4][0] = "pesototal";
        $arreglo[4][1] = $_POST["pesototal"];
        $arreglo[5][0] = "obs";
        $arreglo[5][1] = $_POST["obs"];



        echo $this->makeHttpRequest('POST', "dustotal", $arreglo);
    }

    /*=============================================
  ELIMINAR INSTRUCTIVO DE EMBARQUE
	=============================================*/
    public function ajaxEliminarInsEmb()
    {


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
    public function  ajaxObtCodDespAg()
    {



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
    public function  ajaxCrearVistosBuenos()
    {



        $arreglo[0][0] = "numeroDus";
        $arreglo[0][1] = $_POST["numeroDus"];
        $arreglo[1][0] = "instructivo";
        $arreglo[1][1] = $_POST["instructivo"];
        $arreglo[2][0] = "secuenciavistobueno";
        $arreglo[2][1] = $_POST["secuenciavistobueno"];
        $arreglo[3][0] = "codigovistobueno";
        $arreglo[3][1] = $_POST["codigovistobueno"];
        $arreglo[4][0] = "resolucionvistobueno";
        $arreglo[4][1] = $_POST["resolucionvistobueno"];
        $arreglo[5][0] = "glosavistobueno";
        $arreglo[5][1] = $_POST["glosavistobueno"];
        $arreglo[6][0] = "serievistobueno";
        $arreglo[6][1] = $_POST["serievistobueno"];
        $arreglo[7][0] = "fechavistobueno";
        $arreglo[7][1] = $_POST["fechavistobueno"];
        $arreglo[8][0] = "seleccionado";
        $arreglo[8][1] = $_POST["seleccionado"];
        $arreglo[9][0] = "usuario";
        $arreglo[9][1] = $_SESSION["idusuario"];



        echo $this->makeHttpRequest('POST', "dusvb", $arreglo);
    }



    public function crearObservacion()
    {

        $arreglo[0][0] = "instructivo";
        $arreglo[0][1] = $_POST["instructivo"];
        $arreglo[1][0] = "comentarios";
        $arreglo[1][1] = $_POST["comentarios"];
        $arreglo[2][0] = "usuario";
        $arreglo[2][1] = $_SESSION["idusuario"];

        echo $this->makeHttpRequest('POST', "dusobservaciones", $arreglo);
    }

    public function cargarObservacion()
    {

        echo $this->makeHttpRequest('GET', "dusobservaciones/" . $_POST["instructivo"]);
    }

    public function newObsItem()
    {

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

        $arreglo[0][0] = "numeroDus";
        $arreglo[0][1] = $_POST["numeroDus"];
        $arreglo[1][0] = "instructivo";
        $arreglo[1][1] = $_POST["instructivo"];

        $arreglo[2][0] = "obs1";
        $arreglo[2][1] = $_POST["obs1"];
        $arreglo[3][0] = "valor1";
        $arreglo[3][1] = $_POST["valor1"];
        $arreglo[4][0] = "glosa1";
        $arreglo[4][1] = $_POST["glosa1"];

        $arreglo[5][0] = "obs2";
        $arreglo[5][1] = $_POST["obs2"];
        $arreglo[6][0] = "valor2";
        $arreglo[6][1] = $_POST["valor2"];
        $arreglo[7][0] = "glosa2";
        $arreglo[7][1] = $_POST["glosa2"];

        $arreglo[8][0] = "obs3";
        $arreglo[8][1] = $_POST["obs3"];
        $arreglo[9][0] = "valor3";
        $arreglo[9][1] = $_POST["valor3"];
        $arreglo[10][0] = "glosa3";
        $arreglo[10][1] = $_POST["glosa3"];

        $arreglo[11][0] = "variedad";
        $arreglo[11][1] = $_POST["variedad"];

        $arreglo[12][0] = "iditem";
        $arreglo[12][1] = $_POST["iditem"];

        $arreglo[13][0] = "usuario";
        $arreglo[13][1] = $_SESSION["idusuario"];


        echo $this->makeHttpRequest('POST', "dusobsitem", $arreglo);
    }



    public function ajaxActLegalizacion()
    {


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
            CURLOPT_POSTFIELDS => 'instructivo=' . $instructivo . '&usuario=' . $_SESSION["idusuario"],
            CURLOPT_HTTPHEADER => array(
                'Authorization: Bearer ' . $_SESSION["token"]
            ),
        ));
        $response = curl_exec($curl);
        curl_close($curl);
        echo $response;
    }

    public function obtdeclarados()
    {

        echo $this->makeHttpRequest('GET', "obtdeclarados/" . $_POST["instructivo"]);
    }
    public function obttemperatura()
    {

        echo $this->makeHttpRequest('GET', "obttemperatura/" . $_POST["instructivo"]);
    }

    public function obtantecedentesfinancieros()
    {

        echo $this->makeHttpRequest('GET', "antecedentesfinancieros/" . $_POST["instructivo"]);
    }

    /*=============================================
    ANULAR INSTRUCTIVO
    =============================================*/
    public function ajaxAnularInstructivo()
    {
        $id = $_POST["id"];
        $estado = isset($_POST["estado"]) ? $_POST["estado"] : 0;
        $resolucion = isset($_POST["resolucion"]) ? $_POST["resolucion"] : 0;
        $motivo = isset($_POST["motivo"]) ? $_POST["motivo"] : "";

        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => $_SESSION["rapi"] . '/dusanular',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => http_build_query(array(
                'id' => $id,
                'estado' => $estado,
                'resolucion' => $resolucion,
                'motivo' => $motivo
            )),
            CURLOPT_HTTPHEADER => array(
                'Authorization: Bearer ' . $_SESSION["token"],
                'Content-Type: application/x-www-form-urlencoded'
            ),
        ));

        $response = curl_exec($curl);
        curl_close($curl);
        echo $response;
    }

    public function ajaxActualizarDocumentoTransporteInline(){
      $curl = curl_init();
      curl_setopt_array($curl, array(
        CURLOPT_URL => $_SESSION["rapi"] . '/actualizardocumentotransporteinline',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_POSTFIELDS => array(
          "instructivo" => $_POST["instructivo"],
          "secuencia" => $_POST["secuencia"],
          "nombrenave" => $_POST["nombrenave"],
          "rutanave" => $_POST["rutanave"],
          "numerodocumento" => $_POST["numerodocumento"],
          "fecha" => $_POST["fecha"]
        ),
        CURLOPT_HTTPHEADER => array(
          'Token: ' . $_SESSION["rtoken"]
        ),
      ));
      $response = curl_exec($curl);
      curl_close($curl);
      echo $response;
    }
}

if(isset($_POST["actualizarDocumentoInline"])){
	$dus = new AjaxDus();
	$dus -> ajaxActualizarDocumentoTransporteInline();
}

if (isset($_POST["cargarObservacion"])) {

    $dus = new AjaxDus();
    $dus->cargarObservacion();
}

if (isset($_POST["crearObservacion"])) {

    $dus = new AjaxDus();
    $dus->crearObservacion();
}

if (isset($_POST["crearRegDoc"])) {

    $dus = new AjaxDus();
    $dus->crearRegDoc();
}
if (isset($_POST["crearRegDocLeg"])) {

    $dus = new AjaxDus();
    $dus->crearRegDocLeg();
}
if (isset($_POST["obtenerContenedores"])) {

    $dus = new AjaxDus();
    $dus->obtenerContenedores();
}
if (isset($_POST["crearRegContenedor"])) {

    $dus = new AjaxDus();
    $dus->crearRegContenedor();
}
if (isset($_POST["obtantecedentesfinancieros"])) {

    $dus = new AjaxDus();
    $dus->obtantecedentesfinancieros();
}

if (isset($_POST["obtdeclarados"])) {

    $dus = new AjaxDus();
    $dus->obtdeclarados();
}
if (isset($_POST["obttemperatura"])) {

    $dus = new AjaxDus();
    $dus->obttemperatura();
}
/*=============================================
LEGALIZACION
=============================================*/

if (isset($_POST["actLegalizacion"])) {

    $dus = new AjaxDus();
    $dus->ajaxActLegalizacion();
}

if (isset($_POST["actDocumento"])) {

    $dus = new AjaxDus();
    $dus->actDocumento();
}

/*=============================================
crear registro ITEM
=============================================*/

if (isset($_POST["crearRegItem"])) {

    $dus = new AjaxDus();
    $dus->crearRegItem();
}

if (isset($_POST["actRegItem"])) {

    $dus = new AjaxDus();
    $dus->ajaxActRegItem();
}

if (isset($_POST["actRegTotales"])) {

    $dus = new AjaxDus();
    $dus->actRegTotales();
}

if (isset($_POST["actRegTempreratura"])) {

    $dus = new AjaxDus();
    $dus->actRegTempreratura();
}


/*=============================================
crear registro BULTO
=============================================*/

if (isset($_POST["crearRegBulto"])) {

    $dus = new AjaxDus();
    $dus->crearRegBulto();
}

/*=============================================
crear VISTO BUENO
=============================================*/

if (isset($_POST["crearVistosBuenos"])) {

    $dus = new AjaxDus();
    $dus->ajaxCrearVistosBuenos();
}

/*=============================================
crear registro totales
=============================================*/

if (isset($_POST["crearRegTotales"])) {

    $dus = new AjaxDus();
    $dus->crearRegTotales();
}


/*=============================================
 ACTUALIZAR EXPORTADOR PARA DUS
=============================================*/

if (isset($_POST["actRegExportador"])) {

    $dus = new AjaxDus();
    $dus->actRegExportador();
}
/*=============================================
act registro
=============================================*/

if (isset($_POST["actAntecedentesFinancieros"])) {

    $dus = new AjaxDus();
    $dus->actAntecedentesFinancieros();
}

/*=============================================
act
=============================================*/

if (isset($_POST["actVistosBuenos"])) {

    $dus = new AjaxDus();
    $dus->ajaxActVistosBuenos();
}

/*=============================================
crear registro ANTECEDENTES FINANCIEROS
=============================================*/

if (isset($_POST["crearRegAntecedentesFinancieros"])) {

    $dus = new AjaxDus();
    $dus->crearRegAntecedentesFinancieros();
}

/*=============================================
crear registro DESTINOTRANSPORTE
=============================================*/

if (isset($_POST["crearRegDestinoTranporte"])) {

    $dus = new AjaxDus();
    $dus->crearRegDestinoTranporte();
}
/*=============================================
Actalizar registro DESTINOTRANSPORTE
=============================================*/

if (isset($_POST["actRegDestinoTranporte"])) {

    $dus = new AjaxDus();
    $dus->actRegDestinoTranporte();
}
/*=============================================
crear registro CONSIGNATARIO
=============================================*/

if (isset($_POST["crearRegConsignatario"])) {

    $dus = new AjaxDus();
    $dus->crearRegConsignatario();
}
/*=============================================
crear registro CONSIGNATARIO
=============================================*/

if (isset($_POST["actRegConsignatario"])) {

    $dus = new AjaxDus();
    $dus->actRegConsignatario();
}


/*=============================================
crear registro EXPORTADOR
=============================================*/

if (isset($_POST["crearRegExportador"])) {

    $dus = new AjaxDus();
    $dus->crearRegExportador();
}

/*=============================================
crear registro ENCABEZADO
=============================================*/

if (isset($_POST["crearRegEncabezado"])) {

    $dus = new AjaxDus();
    $dus->crearRegEncabezado();
}

if (isset($_POST["crearRegTemperaturas"])) {

    $dus = new AjaxDus();
    $dus->crearRegTemperaturas();
}


/*=============================================
crear registro ENCABEZADO
=============================================*/

if (isset($_POST["actRegEncabezado"])) {

    $dus = new AjaxDus();
    $dus->actRegEncabezado();
}

/*=============================================
crear registro dus
=============================================*/

if (isset($_POST["crearRegDus"])) {

    $dus = new AjaxDus();
    $dus->crearRegDus();
}
/*=============================================
OBTENER ENCABEZADO
=============================================*/

if (isset($_POST["obtenerEncabezado"])) {

    $dus = new AjaxDus();
    $dus->ajaxObtenerEncabezado();
}

/*=============================================
OBTENER  EXPORTADOR
=============================================*/

if (isset($_POST["obtenerExportador"])) {

    $dus = new AjaxDus();
    $dus->ajaxObtenerExportador();
}

/*=============================================
OBTENER  CONSIGNATARIO
=============================================*/

if (isset($_POST["obtenerConsignatario"])) {

    $dus = new AjaxDus();
    $dus->ajaxObtenerConsignatario();
}


/*=============================================
OBTENER  DESTINO Y TRANSPORTE
=============================================*/

if (isset($_POST["obtenerDestinoTransporte"])) {

    $dus = new AjaxDus();
    $dus->ajaxObtenerDestinoTransporte();
}
/*=============================================
OBTENER  BULTOS
=============================================*/

if (isset($_POST["obtenerBultos"])) {

    $dus = new AjaxDus();
    $dus->ajaxObtenerBultos();
}

/*=============================================
OBTENER  VB
=============================================*/

if (isset($_POST["obtenerVB"])) {

    $dus = new AjaxDus();
    $dus->ajaxObtenerVB();
}

/*=============================================
OBTENER documentos de transporte
=============================================*/

if (isset($_POST["obtenerDocumentosTransporte"])) {

    $dus = new AjaxDus();
    $dus->obtenerDocumentosTransporte();
}
if (isset($_POST["obtenerDocumentosTransporteDet"])) {

    $dus = new AjaxDus();
    $dus->obtenerDocumentosTransporteDet();
}

if (isset($_POST["obtenerContenedor"])) {

    $dus = new AjaxDus();
    $dus->obtenerContenedor();
}

/*=============================================
OBTENER antecedentes_financieros
=============================================*/

if (isset($_POST["obtenerAntecedentesFinancieros"])) {

    $dus = new AjaxDus();
    $dus->ajaxObtenerAntecedentesFinancieros();
}

/*=============================================
OBTENER items
=============================================*/

if (isset($_POST["obtenerItems"])) {

    $dus = new AjaxDus();
    $dus->ajaxObtenerItems();
}

/*=============================================
primer envio
=============================================*/

if (isset($_POST["primerEnvio"])) {

    $dus = new AjaxDus();
    $dus->ajaxPrimerEnvio();
}
/*=============================================
primer envio
=============================================*/

if (isset($_POST["primerObtEnvio"])) {

    $dus = new AjaxDus();
    $dus->ajaxObtPrimerEnvio();
}


/*=============================================
primer envio
=============================================*/

if (isset($_POST["primerEnvioR"])) {

    $dus = new AjaxDus();
    $dus->ajaxPrimerEnvioR();
}

/*=============================================
OBTENER CODIGO DESPACHO  AGENTE
=============================================*/

if (isset($_POST["obtCodDespAg"])) {

    $dus = new AjaxDus();
    $dus->ajaxObtCodDespAg();
}


/*=============================================
ELIMINAR INSTRCTIVO EMBARQUE
=============================================*/

if (isset($_POST["eliminarInsEmb"])) {

    $dus = new AjaxDus();
    $dus->ajaxEliminarInsEmb();
}


/*=============================================
CREAR REG DOCUMENTO DE TRANSPORTE
=============================================*/

if (isset($_POST["crearRegDocumentoTransporte"])) {

    $dus = new AjaxDus();
    $dus->crearRegDocumentoTransporte();
}

/*=============================================
CONSULTA DUS
=============================================*/

if (isset($_POST["consultaDus"])) {

    $dus = new AjaxDus();
    $dus->ajaxConsultaDus();
}

if (isset($_POST["consultaDusleg"])) {

    $dus = new AjaxDus();
    $dus->ajaxConsultaDusleg();
}

/*=============================================
NUEVO REGISTRO OBS ITEM
=============================================*/

if (isset($_POST["newObsItem"])) {

    $dus = new AjaxDus();
    $dus->newObsItem();
}

/*=============================================
OBTENER OBS items
=============================================*/

if (isset($_POST["obtenerObsItems"])) {

    $dus = new AjaxDus();
    $dus->ajaxObtenerObsItems();
}

/*=============================================
OBTENER OBS items
=============================================*/

if (isset($_POST["obtOT"])) {

    $dus = new AjaxDus();
    $dus->obtOT();
}

if (isset($_POST["crearRegDeclarados"])) {

    $dus = new AjaxDus();
    $dus->crearRegDeclarados();
}

if (isset($_POST["actDeclarados"])) {

    $dus = new AjaxDus();
    $dus->actDeclarados();
}

if (isset($_POST["avisosDus"])) {

    $dus = new AjaxDus();
    $dus->avisosDus();
}
if (isset($_POST["generarXML"])) {

    $dus = new AjaxDus();
    $dus->generarXml();
}

/*=============================================
ANULAR INSTRUCTIVO
=============================================*/
if (isset($_POST["anularInstructivo"])) {

    $dus = new AjaxDus();
    $dus->ajaxAnularInstructivo();
}

if (isset($_POST["roleoUnico"])) {

    $dus = new AjaxDus();
    $dus->roleoUnico();
}

if (isset($_POST["manualAceptacion"])) {

    $dus = new AjaxDus();
    $dus->manualAceptacionDus();
}
