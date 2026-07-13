<?php
session_start();
require_once "../Controllers/guzzlecontroladorajax.php";
require_once "../Traits/HttpRequestHandlerTrait.php";
class AjaxControlembarque
{

    use HttpRequestHandlerTrait;
 
    public function obtftpcarga()
    {
        $query = "";
        if (isset($_POST["fechaInicio"]) && isset($_POST["fechaFin"])) {
            $query = "?fechaInicio=" . $_POST["fechaInicio"] . "&fechaFin=" . $_POST["fechaFin"];
        }
        echo $this->makeHttpRequest('GET', "ftpdspcarga" . $query);
    }

    
    public function validarHomologacionEspecie()
    {
        $arreglo = array();
        $arreglo[0][0] = "cliente";
        $arreglo[0][1] = $_POST["cliente"];
        $arreglo[1][0] = "codigo";
        $arreglo[1][1] = $_POST["codigo"];
        echo $this->makeHttpRequest('POST', "controlembarquehomologacionespecie", $arreglo);
    }

    public function validarHomologacionConsignatario()
    {
        $arreglo = array();
        $arreglo[0][0] = "cliente";
        $arreglo[0][1] = $_POST["cliente"];
        $arreglo[1][0] = "codigo";
        $arreglo[1][1] = $_POST["codigo"];
        echo $this->makeHttpRequest('POST', "controlembarquehomologacionconsignatario", $arreglo);
    }

    public function validarHomologacion()
    {

        $arreglo[0][0] = "cliente";
        $arreglo[0][1] = $_POST["cliente"];
        $arreglo[1][0] = "codigo";
        $arreglo[1][1] = $_POST["codigo"];

        echo $this->makeHttpRequest('POST', "controlembarquehomologacion", $arreglo);
    }
    public function nuevoControlembarque_cabproceso() {

        $arreglo = array();
        $arreglo[0][0] = "patentedecarro";
        $arreglo[0][1] = $_POST["patentedecarro"];
        $arreglo[1][0] = "patente";
        $arreglo[1][1] = $_POST["patente"];
        $arreglo[2][0] = "celularchofer";
        $arreglo[2][1] = $_POST["celularchofer"];
        $arreglo[3][0] = "rutchofer";
        $arreglo[3][1] = $_POST["rutchofer"];
        $arreglo[4][0] = "nombrechofer";
        $arreglo[4][1] = $_POST["nombrechofer"];
        $arreglo[5][0] = "totalkb";
        $arreglo[5][1] = $_POST["totalkb"];
        $arreglo[6][0] = "totalkn";
        $arreglo[6][1] = $_POST["totalkn"];
        $arreglo[7][0] = "cajas";
        $arreglo[7][1] = $_POST["cajas"];
        $arreglo[8][0] = "pallets";
        $arreglo[8][1] = $_POST["pallets"];
        $arreglo[9][0] = "horaguia";
        $arreglo[9][1] = $_POST["horaguia"];
        $arreglo[10][0] = "fechaguia";
        $arreglo[10][1] = $_POST["fechaguia"];
        $arreglo[11][0] = "guia";
        $arreglo[11][1] = $_POST["guia"];
        $arreglo[12][0] = "codigodeinspeccion";
        $arreglo[12][1] = $_POST["codigodeinspeccion"];
        $arreglo[13][0] = "descripcioninspeccion";
        $arreglo[13][1] = $_POST["descripcioninspeccion"];
        $arreglo[14][0] = "codigoconsignatario";
        $arreglo[14][1] = $_POST["codigoconsignatario"];
        $arreglo[15][0] = "nombreconsignatario";
        $arreglo[15][1] = $_POST["nombreconsignatario"];
        $arreglo[16][0] = "especie";
        $arreglo[16][1] = $_POST["especie"];
        $arreglo[17][0] = "nombredeplanta";
        $arreglo[17][1] = $_POST["nombredeplanta"];
        $arreglo[18][0] = "vgm";
        $arreglo[18][1] = $_POST["vgm"];
        $arreglo[19][0] = "foliosag";
        $arreglo[19][1] = $_POST["foliosag"];
        $arreglo[20][0] = "nroaocs";
        $arreglo[20][1] = $_POST["nroaocs"];
        $arreglo[21][0] = "selloasdasag";
        $arreglo[21][1] = $_POST["selloasdasag"];
        $arreglo[22][0] = "sellocia";
        $arreglo[22][1] = $_POST["sellocia"];
        $arreglo[23][0] = "contenedor";
        $arreglo[23][1] = $_POST["contenedor"];
        $arreglo[24][0] = "tipocarga";
        $arreglo[24][1] = $_POST["tipocarga"];
        $arreglo[25][0] = "condicion"; 
        $arreglo[25][1] = $_POST["condicion"];
        $arreglo[26][0] = "dus";
        $arreglo[26][1] = $_POST["dus"];
        $arreglo[27][0] = "variedadcodigo";
        $arreglo[27][1] = $_POST["variedadcodigo"];
        $arreglo[28][0] = "variedadnombre";
        $arreglo[28][1] = $_POST["variedadnombre"];
        $arreglo[29][0] = "usuario";
        $arreglo[29][1] = $_SESSION["idusuario"];
        $arreglo[30][0] = "declarado";
        $arreglo[30][1] = $_POST["declarado"];
        $arreglo[31][0] = "pallet1";
        $arreglo[31][1] = $_POST["pallet1"];
        $arreglo[32][0] = "pallet2";
        $arreglo[32][1] = $_POST["pallet2"];
        $arreglo[33][0] = "pallet3";
        $arreglo[33][1] = $_POST["pallet3"];
        $arreglo[34][0] = "termografo1";
        $arreglo[34][1] = $_POST["termografo1"];
        $arreglo[35][0] = "termografo2";
        $arreglo[35][1] = $_POST["termografo2"];
        $arreglo[36][0] = "termografo3";
        $arreglo[36][1] = $_POST["termografo3"];
        $arreglo[37][0] = "transmision";
        $arreglo[37][1] = $_POST["transmision"];
        $arreglo[38][0] = "declarado";
        $arreglo[38][1] = $_POST["declarado"];


        echo $this->makeHttpRequest('POST', "controlembarqueencabezadoproceso", $arreglo);
    }
    public function obtdus(){

         $arreglo = array();
         $arreglo[0][0] = "dus";
         $arreglo[0][1] = $_POST["dus"];
         $arreglo[1][0] = "usuario";
         $arreglo[1][1] = $_SESSION["idusuario"];

         echo $this->makeHttpRequest('POST', "obtdus", $arreglo);
    }

     public function eliminarcarga(){

         $arreglo = array();
         $arreglo[0][0] = "dus";
         $arreglo[0][1] = $_POST["dus"];
         $arreglo[1][0] = "guia";
         $arreglo[1][1] = $_POST["guia"];
         $arreglo[2][0] = "usuario";
         $arreglo[2][1] = $_SESSION["idusuario"];

         echo $this->makeHttpRequest('POST', "eliminarcarga", $arreglo);
    }


    
    public function obtcontroldetalledet()
    {
        echo $this->makeHttpRequest('GET', "controlembarquedetalle/" . $_POST["id"]);
    }

    public function obtcontrolembarque()
    {
        $query = "";
        if (isset($_POST["fechaInicio"]) && isset($_POST["fechaFin"])) {
            $query = "?fechaInicio=" . $_POST["fechaInicio"] . "&fechaFin=" . $_POST["fechaFin"];
        }
        echo $this->makeHttpRequest('GET', "controlembarque" . $query);
    }

    public function obtdetallevariedad()
    {
        echo $this->makeHttpRequest('GET', "obtdetallevariedad/" . $_POST["id"]);
    }

    public function obtcontrolembarqueespecies()
    {
        echo $this->makeHttpRequest('GET', "obtcontrolembarqueespecies/" . $_POST["id"]);
    }

    public function obtcontrolembarqueespecies2()
    {
        echo $this->makeHttpRequest('GET', "obtctrvariedades/" . $_POST["id"]);
    }

    public function obtctrvariedadesupd()
    {
        echo $this->makeHttpRequest('GET', "obtctrvariedadesupd/" . $_POST["id"]);
    }

    public function obtIdDus()
    {
        echo $this->makeHttpRequest('GET', "obtcontrolembarqueiddus/" . $_POST["dus"]);
    }

    public function obtcontrolembarqueselect()
    {
        echo $this->makeHttpRequest('GET', "controlembarqueselect");
    }

    public function obtcontrolembarquedet()
    {
        echo $this->makeHttpRequest('GET', "controlembarquedet/" . $_POST["id"]);
    }

    public function obtcontrolembarquedetupd()
    {
        echo $this->makeHttpRequest('GET', "controlembarquedetupd/" . $_POST["id"]);
    }

    public function obtcontrolembarqueprecabecera()
    {
        echo $this->makeHttpRequest('GET', "controlembarquecabpre/" . $_POST["id"]);
    }

    public function obtcontrolembarquecabecera()
    {
        echo $this->makeHttpRequest('GET', "controlembarquecab/" . $_POST["id"]);
    }

    public function obtcontrolembarqueguias()
    {
        echo $this->makeHttpRequest('GET', "controlembarqueguias/" . $_POST["id"]);
    } 

    public function controlembarquedeclaracion()
    {
        echo $this->makeHttpRequest('GET', "controlembarquedeclaracion/" . $_POST["id"]);
    }

    public function obtdusdeclaracionselect()
    {
        echo $this->makeHttpRequest('GET', "controlembarquedusdeclaracion/" . $_POST["id"]);
    }

    public function obtvariadadesselect()
    {
        echo $this->makeHttpRequest('GET', "controlembarquedusdeclaracion/" . $_POST["id"]);
    }


    public function obtcontrolembarqueguiassd()
    {
        echo $this->makeHttpRequest('GET', "controlembarqueguiassd");
    }

    public function obtvariedadesdus()
    {

        $arreglo = array();
        $arreglo[0][0] = "dus";
        $arreglo[0][1] = $_POST["id"];
        $arreglo[1][0] = "usuario";
        $arreglo[1][1] = $_SESSION["idusuario"];

        echo $this->makeHttpRequest('POST', "obtvariedadesdus", $arreglo);
    }

    public function nuevoDetallevariedad()
    {

        $arreglo = array();
        $arreglo[0][0] = "indice";
        $arreglo[0][1] = $_POST["indice"];
        $arreglo[1][0] = "variedad";
        $arreglo[1][1] = $_POST["variedad"];
        $arreglo[2][0] = "cajasdet";
        $arreglo[2][1] = $_POST["cajasdet"];
        $arreglo[3][0] = "totalkndet";
        $arreglo[3][1] = $_POST["totalkndet"];
        $arreglo[4][0] = "totalkbdet";
        $arreglo[4][1] = $_POST["totalkbdet"];
        $arreglo[5][0] = "usuario";
        $arreglo[5][1] = $_SESSION["idusuario"];
        $arreglo[6][0] = "especie";
        $arreglo[6][1] = $_POST["especie"];
        $arreglo[7][0] = "codigo";
        $arreglo[7][1] = $_POST["codigo"];
        $arreglo[8][0] = "cabecera";
        $arreglo[8][1] = $_POST["cabecera"];

        echo $this->makeHttpRequest('POST', "controlembarquevariedatdet", $arreglo);
    }

    public function actDetallevariedad()
    {

        $arreglo = array();
        $arreglo[0][0] = "indice";
        $arreglo[0][1] = $_POST["id"];
        $arreglo[1][0] = "variedad";
        $arreglo[1][1] = $_POST["variedad"];
        $arreglo[2][0] = "cajasdet";
        $arreglo[2][1] = $_POST["cajasdet"];
        $arreglo[3][0] = "totalkndet";
        $arreglo[3][1] = $_POST["totalkndet"];
        $arreglo[4][0] = "totalkbdet";
        $arreglo[4][1] = $_POST["totalkbdet"];
        $arreglo[5][0] = "usuario";
        $arreglo[5][1] = $_SESSION["idusuario"];
        $arreglo[6][0] = "codigo";
        $arreglo[6][1] = $_POST["codigo"];


        echo $this->makeHttpRequest('POST', "controlembarquevariedatdetupd", $arreglo);
    }

    public function actCuadrar()
    {

        $arreglo = array();
        $arreglo[0][0] = "id";
        $arreglo[0][1] = $_POST["id"];
        $arreglo[1][0] = "estado";
        $arreglo[1][1] = $_POST["estado"];
        $arreglo[2][0] = "usuario";
        $arreglo[2][1] = $_SESSION["idusuario"];

        if (isset($_POST["origen"])) {
            $arreglo[3][0] = "origen";
            $arreglo[3][1] = $_POST["origen"];
        }

        echo $this->makeHttpRequest('POST', "controlembarcuadrar", $arreglo);
    }

    public function nuevocontrolembarque()
    {

        $arreglo = array();
        $arreglo[0][0] = "nombre";
        $arreglo[0][1] = $_POST["nombre"];
        $arreglo[1][0] = "usuario";
        $arreglo[1][1] = $_SESSION["idusuario"];


        echo $this->makeHttpRequest('POST', "controlembarque", $arreglo);
    }

    public function nuevoControlembarque_cab()
    {

        $arreglo = array();
        $arreglo[0][0] = "patentedecarro";
        $arreglo[0][1] = $_POST["patentedecarro"];
        $arreglo[1][0] = "patente";
        $arreglo[1][1] = $_POST["patente"];
        $arreglo[2][0] = "celularchofer";
        $arreglo[2][1] = $_POST["celularchofer"];
        $arreglo[3][0] = "rutchofer";
        $arreglo[3][1] = $_POST["rutchofer"];
        $arreglo[4][0] = "nombrechofer";
        $arreglo[4][1] = $_POST["nombrechofer"];
        $arreglo[5][0] = "totalkb";
        $arreglo[5][1] = $_POST["totalkb"];
        $arreglo[6][0] = "totalkn";
        $arreglo[6][1] = $_POST["totalkn"];
        $arreglo[7][0] = "cajas";
        $arreglo[7][1] = $_POST["cajas"];
        $arreglo[8][0] = "pallets";
        $arreglo[8][1] = $_POST["pallets"];
        $arreglo[9][0] = "horaguia";
        $arreglo[9][1] = $_POST["horaguia"];
        $arreglo[10][0] = "fechaguia";
        $arreglo[10][1] = $_POST["fechaguia"];
        $arreglo[11][0] = "guia";
        $arreglo[11][1] = $_POST["guia"];
        $arreglo[12][0] = "codigodeinspeccion";
        $arreglo[12][1] = $_POST["codigodeinspeccion"];
        $arreglo[13][0] = "descripcioninspeccion";
        $arreglo[13][1] = $_POST["descripcioninspeccion"];
        $arreglo[14][0] = "codigoconsignatario";
        $arreglo[14][1] = $_POST["codigoconsignatario"];
        $arreglo[15][0] = "nombreconsignatario";
        $arreglo[15][1] = $_POST["nombreconsignatario"];
        $arreglo[16][0] = "especie";
        $arreglo[16][1] = $_POST["especie"];
        $arreglo[17][0] = "nombredeplanta";
        $arreglo[17][1] = $_POST["nombredeplanta"];
        $arreglo[18][0] = "vgm";
        $arreglo[18][1] = $_POST["vgm"];
        $arreglo[19][0] = "foliosag";
        $arreglo[19][1] = $_POST["foliosag"];
        $arreglo[20][0] = "nroaocs";
        $arreglo[20][1] = $_POST["nroaocs"];
        $arreglo[21][0] = "selloasdasag";
        $arreglo[21][1] = $_POST["selloasdasag"];
        $arreglo[22][0] = "sellocia";
        $arreglo[22][1] = $_POST["sellocia"];
        $arreglo[23][0] = "contenedor";
        $arreglo[23][1] = $_POST["contenedor"];
        $arreglo[24][0] = "tipocarga";
        $arreglo[24][1] = $_POST["tipocarga"];
        $arreglo[25][0] = "condicion";
        $arreglo[25][1] = $_POST["condicion"];
        $arreglo[26][0] = "dus";
        $arreglo[26][1] = $_POST["dus"];
        $arreglo[27][0] = "variedadcodigo";
        $arreglo[27][1] = $_POST["variedadcodigo"];
        $arreglo[28][0] = "variedadnombre";
        $arreglo[28][1] = $_POST["variedadnombre"];
        $arreglo[29][0] = "usuario";
        $arreglo[29][1] = $_SESSION["idusuario"];
        $arreglo[30][0] = "declarado";
        $arreglo[30][1] = $_POST["declarado"];
        $arreglo[31][0] = "instructivo";
        $arreglo[31][1] = $_POST["instructivo"];
        echo $this->makeHttpRequest('POST', "controlembarqueencabezado", $arreglo);
    }

    public function actControlembarque_cabdet()
    {

        $arreglo[0][0] = "id";
        $arreglo[0][1] = $_POST["id"];
        $arreglo[1][0] = "aleatorio";
        $arreglo[1][1] = $_POST["aleatorio"];

        echo $this->makeHttpRequest('POST', "controlembarqueencabezadoupddet", $arreglo);
    }

    public function actControlembarqueEncabezado()
    {
        $arreglo[0][0] = "patentedecarro";
        $arreglo[0][1] = $_POST["patentedecarro"];
        $arreglo[1][0] = "patente";
        $arreglo[1][1] = $_POST["patente"];
        $arreglo[2][0] = "celularchofer";
        $arreglo[2][1] = $_POST["celularchofer"];
        $arreglo[3][0] = "rutchofer";
        $arreglo[3][1] = $_POST["rutchofer"];
        $arreglo[4][0] = "nombrechofer";
        $arreglo[4][1] = $_POST["nombrechofer"];
        $arreglo[5][0] = "totalkb";
        $arreglo[5][1] = $_POST["totalkb"];
        $arreglo[6][0] = "totalkn";
        $arreglo[6][1] = $_POST["totalkn"];
        $arreglo[7][0] = "cajas";
        $arreglo[7][1] = $_POST["cajas"];
        $arreglo[8][0] = "pallets";
        $arreglo[8][1] = $_POST["pallets"];
        $arreglo[9][0] = "horaguia";
        $arreglo[9][1] = $_POST["horaguia"];
        $arreglo[10][0] = "fechaguia";
        $arreglo[10][1] = $_POST["fechaguia"];
        $arreglo[11][0] = "guia";
        $arreglo[11][1] = $_POST["guia"];
        $arreglo[12][0] = "codigodeinspeccion";
        $arreglo[12][1] = $_POST["codigodeinspeccion"];
        $arreglo[13][0] = "descripcioninspeccion";
        $arreglo[13][1] = $_POST["descripcioninspeccion"];
        $arreglo[14][0] = "codigoconsignatario";
        $arreglo[14][1] = $_POST["codigoconsignatario"];
        $arreglo[15][0] = "nombreconsignatario";
        $arreglo[15][1] = $_POST["nombreconsignatario"];
        $arreglo[16][0] = "especie";
        $arreglo[16][1] = $_POST["especie"];
        $arreglo[17][0] = "nombredeplanta";
        $arreglo[17][1] = $_POST["nombredeplanta"];
        $arreglo[18][0] = "vgm";
        $arreglo[18][1] = $_POST["vgm"];
        $arreglo[19][0] = "foliosag";
        $arreglo[19][1] = $_POST["foliosag"];
        $arreglo[20][0] = "nroaocs";
        $arreglo[20][1] = $_POST["nroaocs"];
        $arreglo[21][0] = "selloasdasag";
        $arreglo[21][1] = $_POST["selloasdasag"];
        $arreglo[22][0] = "sellocia";
        $arreglo[22][1] = $_POST["sellocia"];
        $arreglo[23][0] = "contenedor";
        $arreglo[23][1] = $_POST["contenedor"];
        $arreglo[24][0] = "tipocarga";
        $arreglo[24][1] = $_POST["tipocarga"];
        $arreglo[25][0] = "condicion";
        $arreglo[25][1] = $_POST["condicion"];
        $arreglo[26][0] = "dus";
        $arreglo[26][1] = $_POST["dus"];
        $arreglo[27][0] = "estado";
        $arreglo[27][1] = $_POST["estado"];
        $arreglo[28][0] = "id";
        $arreglo[28][1] = $_POST["id"];
        $arreglo[29][0] = "usuario";
        $arreglo[29][1] = $_SESSION["idusuario"];
        $arreglo[30][0] = "pallet1";
        $arreglo[30][1] = $_POST["pallet1"];
        $arreglo[31][0] = "pallet2";
        $arreglo[31][1] = $_POST["pallet2"];
        $arreglo[32][0] = "pallet3";
        $arreglo[32][1] = $_POST["pallet3"];
        $arreglo[33][0] = "termografo1";
        $arreglo[33][1] = $_POST["termografo1"];
        $arreglo[34][0] = "termografo2";
        $arreglo[34][1] = $_POST["termografo2"];
        $arreglo[35][0] = "termografo3";
        $arreglo[35][1] = $_POST["termografo3"];
        $arreglo[36][0] = "variedad";
        $arreglo[36][1] = $_POST["variedad"];
        $arreglo[37][0] = "referencia";
        $arreglo[37][1] = $_POST["referencia"];
        $arreglo[38][0] = "puertodeembarque";
        $arreglo[38][1] = $_POST["puertodeembarque"];
        $arreglo[39][0] = "codigopuertoembarque";
        $arreglo[39][1] = $_POST["codigopuertoembarque"];

        echo $this->makeHttpRequest('POST', "controlembarqueencabezadoupd", $arreglo);
    }


    public function nuevodetalle()
    {
        $arreglo = array();
        $arreglo[0][0] = "numerodeguia";
        $arreglo[0][1] = $_POST["numerodeguia"];
        $arreglo[1][0] = "numerodepallet";
        $arreglo[1][1] = $_POST["numerodepallet"];
        $arreglo[2][0] = "secuenciapallet";
        $arreglo[2][1] = $_POST["secuenciapallet"];
        $arreglo[3][0] = "codigodeespecie";
        $arreglo[3][1] = $_POST["codigodeespecie"];
        $arreglo[4][0] = "nombreespecie";
        $arreglo[4][1] = $_POST["nombreespecie"];
        $arreglo[5][0] = "codigovariedad";
        $arreglo[5][1] = $_POST["codigovariedad"];
        $arreglo[6][0] = "nombrevariedad";
        $arreglo[6][1] = $_POST["nombrevariedad"];
        $arreglo[7][0] = "codigobasepallet";
        $arreglo[7][1] = $_POST["codigobasepallet"];
        $arreglo[8][0] = "descripcionbasepallet";
        $arreglo[8][1] = $_POST["descripcionbasepallet"];
        $arreglo[9][0] = "productor";
        $arreglo[9][1] = $_POST["productor"];
        $arreglo[10][0] = "etiquetas";
        $arreglo[10][1] = $_POST["etiquetas"];
        $arreglo[11][0] = "unidades";
        $arreglo[11][1] = $_POST["unidades"];
        $arreglo[12][0] = "calibre";
        $arreglo[12][1] = $_POST["calibre"];
        $arreglo[13][0] = "categoria";
        $arreglo[13][1] = $_POST["categoria"];
        $arreglo[14][0] = "kilosnetoscaja";
        $arreglo[14][1] = $_POST["kilosnetoscaja"];
        $arreglo[15][0] = "kilosbrutoscaja";
        $arreglo[15][1] = $_POST["kilosbrutoscaja"];
        $arreglo[16][0] = "fechaembalaje";
        $arreglo[16][1] = $_POST["fechaembalaje"];
        $arreglo[17][0] = "contenedor";
        $arreglo[17][1] = $_POST["contenedor"];
        $arreglo[18][0] = "sellocia";
        $arreglo[18][1] = $_POST["sellocia"];
        $arreglo[19][0] = "termografo";
        $arreglo[19][1] = $_POST["termografo"];
        $arreglo[20][0] = "cabecera";
        $arreglo[20][1] = $_POST["id"];
        $arreglo[21][0] = "usuario";
        $arreglo[21][1] = $_SESSION["idusuario"];
        echo $this->makeHttpRequest('POST', "controlembarquedetalle", $arreglo);
    }

    public function actDetalle()
    {

        $arreglo[0][0] = "numerodeguia";
        $arreglo[0][1] = $_POST["numerodeguia"];
        $arreglo[1][0] = "numerodepallet";
        $arreglo[1][1] = $_POST["numerodepallet"];
        $arreglo[2][0] = "secuenciapallet";
        $arreglo[2][1] = $_POST["secuenciapallet"];
        $arreglo[3][0] = "codigodeespecie";
        $arreglo[3][1] = $_POST["codigodeespecie"];
        $arreglo[4][0] = "nombreespecie";
        $arreglo[4][1] = $_POST["nombreespecie"];
        $arreglo[5][0] = "codigovariedad";
        $arreglo[5][1] = $_POST["codigovariedad"];
        $arreglo[6][0] = "nombrevariedad";
        $arreglo[6][1] = $_POST["nombrevariedad"];
        $arreglo[7][0] = "codigobasepallet";
        $arreglo[7][1] = $_POST["codigobasepallet"];
        $arreglo[8][0] = "descripcionbasepallet";
        $arreglo[8][1] = $_POST["descripcionbasepallet"];
        $arreglo[9][0] = "productor";
        $arreglo[9][1] = $_POST["productor"];
        $arreglo[10][0] = "etiquetas";
        $arreglo[10][1] = $_POST["etiquetas"];
        $arreglo[11][0] = "unidades";
        $arreglo[11][1] = $_POST["unidades"];
        $arreglo[12][0] = "calibre";
        $arreglo[12][1] = $_POST["calibre"];
        $arreglo[13][0] = "categoria";
        $arreglo[13][1] = $_POST["categoria"];
        $arreglo[14][0] = "kilosnetoscaja";
        $arreglo[14][1] = $_POST["kilosnetoscaja"];
        $arreglo[15][0] = "kilosbrutoscaja";
        $arreglo[15][1] = $_POST["kilosbrutoscaja"];
        $arreglo[16][0] = "fechaembalaje";
        $arreglo[16][1] = $_POST["fechaembalaje"];
        $arreglo[17][0] = "contenedor";
        $arreglo[17][1] = $_POST["contenedor"];
        $arreglo[18][0] = "sellocia";
        $arreglo[18][1] = $_POST["sellocia"];
        $arreglo[19][0] = "termografo";
        $arreglo[19][1] = $_POST["termografo"];
        $arreglo[20][0] = "estado";
        $arreglo[20][1] = $_POST["estado"];
        $arreglo[21][0] = "id";
        $arreglo[21][1] = $_POST["id"];
        $arreglo[22][0] = "usuario";
        $arreglo[22][1] = $_SESSION["idusuario"];
        echo $this->makeHttpRequest('POST', "controlembarquedetalleupd", $arreglo);
    }

    public function eliminarcontrolembarque()
    {

        echo $this->makeHttpRequest('DELETE', "controlembarque/" . $_POST["id"]);
    }

    public function eliminarcontrolembarqueftp(){

        echo $this->makeHttpRequest('DELETE', "controlembarqueftp/" . $_POST["id"]);
    }

    public function eliminarcontroldetalle()
    {

        echo $this->makeHttpRequest('DELETE', "controlembarquedetalle/" . $_POST["id"]);
    }
}

foreach ($_POST as $campo => $valor) {

    $items = new AjaxControlembarque();
    if (method_exists(AjaxControlembarque::class, $campo)) {
        $items->$campo();
    }
}
