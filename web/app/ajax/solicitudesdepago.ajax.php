<?php

session_start();
require_once "../Controllers/guzzlecontroladorajax.php";
require_once "../Traits/HttpRequestHandlerTrait.php";

class AjaxSolicitudesdepago
{

   use HttpRequestHandlerTrait;

   public function obtnotasdecobro()
   {
      echo $this->makeHttpRequest('GET', "obtnotasdecobro");
   }

   public function actDetalleSolicitud()
   {

      $arreglo = array();

      $arreglo[0][0] = "id";
      $arreglo[0][1] = $_POST["id"];

      $arreglo[1][0] = "nota";
      $arreglo[1][1] = $_POST["nota"];

      $arreglo[2][0] = "usuario";
      $arreglo[2][1] = $_SESSION["idusuario"];

      echo $this->makeHttpRequest('POST', "solicitudesdepagact", $arreglo);
   }
   public function nuevoNotas()
   {

      $arreglo = array();

      $arreglo[0][0] = "indice";
      $arreglo[0][1] = $_POST["id"];

      $arreglo[1][0] = "total";
      $arreglo[1][1] = $_POST["total"];

      $arreglo[2][0] = "usuario";
      $arreglo[2][1] = $_SESSION["idusuario"];

      echo $this->makeHttpRequest('POST', "solicitudesdepagonota", $arreglo);
   }

   public function obtsolicitudesdepago()
   {
      echo $this->makeHttpRequest('GET', "obtsolicitudesdepagoproc");
   }

   public function obtsolicitudesdepagopanel()
   {
      echo $this->makeHttpRequest('GET', "obtsolicitudesdepago");
   }

   public function nuevoAdjunto()
   {

      $arreglo = array();

      $arreglo[0][0] = "indice";
      $arreglo[0][1] = $_POST["indice"];

      $arreglo[1][0] = "nombre";
      $arreglo[1][1] = $_POST["nombre"];

      $arreglo[2][0] = "ruta";
      $arreglo[2][1] = $_POST["ruta"];

      $arreglo[3][0] = "usuario";
      $arreglo[3][1] = $_SESSION["idusuario"];

      echo $this->makeHttpRequest('POST', "solicitadesadjunto", $arreglo);
   }

   public function obtAdjuntos()
   {
      echo $this->makeHttpRequest('GET', "solicitudesadjuntos/" . $_POST["id"]);
   }

   
   public function eliminarSolicitudPago()
   {
      $arreglo = array();
      $arreglo[0][0] = "accion";
      $arreglo[0][1] = "delete";
      $respuesta = $this->makeHttpRequest("POST", "solicitudesdepagodelete/" . $_POST["id"], $arreglo);
      // Loggear la respuesta al archivo temporal para debug
      file_put_contents("/tmp/debug_delete.txt", "Respuesta API: " . $respuesta . "\nID: " . $_POST["id"]);
      echo $respuesta;
   }

   public function eliminarAdjunto()
   {
      $arreglo = array();
      $arreglo[0][0] = "accion";
      $arreglo[0][1] = "delete";
      echo $this->makeHttpRequest('POST', "solicitudesadjuntodelete/" . $_POST["id"], $arreglo);
   }

   public function obtproveedoresselect()
   {
      echo $this->makeHttpRequest('GET', "proveedoresselect");
   }

   public function obtserviciosselect()
   {
      echo $this->makeHttpRequest('GET', "solicitudesserviciosselect");
   }

   public function obttiposerviciosselect()
   {
      echo $this->makeHttpRequest('GET', "solicitudestiposerviciosselect");
   }


   public function solicituddetallenota()
   {
      echo $this->makeHttpRequest('GET', "solicituddetallenota/" . $_POST["id"]);
   }

   public function obtsolicituddetalle()
   {
      echo $this->makeHttpRequest('GET', "solicituddetalle/" . $_POST["id"]);
   }

   public function obtbooking()
   {
      echo $this->makeHttpRequest('GET', "solicitudesdepagobooking/" . $_POST["id"]);
   }

   public function obtbooking2()
   {
      echo $this->makeHttpRequest('GET', "solicitudesdepagobooking2/" . $_POST["id"]);
   }

   public function obtinstructivos()
   {
      echo $this->makeHttpRequest('GET', "solicitudesdepagoinstructivos2/" . $_POST["id"]);
   }

   public function obtinstructivos1()
   {
      echo $this->makeHttpRequest('GET', "solicitudesdepagoinstructivos/" . $_POST["id"]);
   }

   public function obtbancosproveedor()
   {
      echo $this->makeHttpRequest('GET', "solicitudesdepagobancosproveedor/" . $_POST["id"]);
   }

   public function obtsolicitidesdetalle()
   {
      echo $this->makeHttpRequest('GET', "solicitidesdetalle/" . $_POST["id"]);
   }

   public function obttipocuentaproveedor()
   {

      $arreglo = array();
      $arreglo[0][0] = "proveedor";
      $arreglo[0][1] = $_POST["proveedor"];
      $arreglo[1][0] = "banco";
      $arreglo[1][1] = $_POST["banco"];
      $arreglo[2][0] = "usuario";
      $arreglo[2][1] = $_SESSION["idusuario"];

      echo $this->makeHttpRequest('POST', "solicitudesdepagotipo", $arreglo);
   }

   public function obtcuentaproveedor()
   {

      $arreglo = array();
      $arreglo[0][0] = "proveedor";
      $arreglo[0][1] = $_POST["proveedor"];
      $arreglo[1][0] = "banco";
      $arreglo[1][1] = $_POST["banco"];
      $arreglo[2][0] = "tipocuenta";
      $arreglo[2][1] = $_POST["tipocuenta"];
      $arreglo[3][0] = "usuario";
      $arreglo[3][1] = $_SESSION["idusuario"];

      echo $this->makeHttpRequest('POST', "solicitudesdepagocuenta", $arreglo);
   }

   public function obtinfosolicitudes()
   {

      $arreglo = array();
      $arreglo[0][0] = "instructivo";
      $arreglo[0][1] = $_POST["instructivo"];
      $arreglo[1][0] = "usuario";
      $arreglo[1][1] = $_SESSION["idusuario"];

      echo $this->makeHttpRequest('POST', "solicitudesdepagoinfo", $arreglo);
   }

   public function nuevosolicitudesdepago(){
      $arreglo = array();
      $arreglo[0][0] = "booking";
      $arreglo[0][1] = $_POST["booking"];
      $arreglo[1][0] = "estado";
      $arreglo[1][1] = $_POST["estado"];
      $arreglo[2][0] = "prioridad";
      $arreglo[2][1] = $_POST["prioridad"];
      $arreglo[3][0] = "instructivo";
      $arreglo[3][1] = $_POST["instructivo"];
      $arreglo[4][0] = "cliente";
      $arreglo[4][1] = $_POST["cliente"];
      $arreglo[5][0] = "motonave";
      $arreglo[5][1] = $_POST["motonave"];
      $arreglo[6][0] = "tipoembarque";
      $arreglo[6][1] = $_POST["tipoembarque"];
      $arreglo[7][0] = "ot";
      $arreglo[7][1] = $_POST["ot"];
      $arreglo[8][0] = "servicio";
      $arreglo[8][1] = $_POST["servicio"];
      $arreglo[9][0] = "cantidad";
      $arreglo[9][1] = $_POST["cantidad"];
      $arreglo[10][0] = "monto";
      $arreglo[10][1] = $_POST["monto"];
      $arreglo[11][0] = "proveedor";
      $arreglo[11][1] = $_POST["proveedor"];
      $arreglo[12][0] = "correo";
      $arreglo[12][1] = $_POST["correo"];
      $arreglo[13][0] = "rut";
      $arreglo[13][1] = $_POST["rut"];
      $arreglo[14][0] = "banco";
      $arreglo[14][1] = $_POST["banco"];
      $arreglo[15][0] = "tipocuenta";
      $arreglo[15][1] = $_POST["tipocuenta"];
      $arreglo[16][0] = "cuenta";
      $arreglo[16][1] = $_POST["cuenta"];
      $arreglo[17][0] = "tiposervicio";
      $arreglo[17][1] = $_POST["tiposervicio"];
      $arreglo[18][0] = "notas";
      $arreglo[18][1] = $_POST["notas"];
      $arreglo[19][0] = "rut_cliente";
      $arreglo[19][1] = $_POST["rut_cliente"];
      $arreglo[20][0] = "usuario";
      $arreglo[20][1] = $_SESSION["idusuario"];

      echo $this->makeHttpRequest('POST', "solicitudesdepago", $arreglo);
   }
   public function actsolicitudesdepago()
   {

      $arreglo = array();
      $arreglo[0][0] = "id";
      $arreglo[0][1] = $_POST["id"];
      $arreglo[1][0] = "correo";
      $arreglo[1][1] = $_POST["correo"];
      $arreglo[2][0] = "notas";
      $arreglo[2][1] = $_POST["notas"];
      $arreglo[3][0] = "cantidad";
      $arreglo[3][1] = $_POST["cantidad"];
      $arreglo[4][0] = "monto";
      $arreglo[4][1] = $_POST["monto"];
      $arreglo[5][0] = "rut_cliente";
      $arreglo[5][1] = $_POST["rut_cliente"];
      $arreglo[6][0] = "usuario";
      $arreglo[6][1] = $_SESSION["idusuario"];

      echo $this->makeHttpRequest('POST', "solicitudesdepagoact", $arreglo);
   }

   public function avisoSolicitudes()
   {

      $arreglo = array();
      $arreglo[0][0] = "indice";
      $arreglo[0][1] = $_POST["indice"];
      $arreglo[1][0] = "aviso";
      $arreglo[1][1] = $_POST["aviso"];
      $arreglo[2][0] = "usuario";
      $arreglo[2][1] = $_SESSION["idusuario"];
      $arreglo[3][0] = "estado";
      $arreglo[3][1] = $_POST["estado"];

      echo $this->makeHttpRequest('POST', "enviar_correo", $arreglo);
   }

   public function reversarNota()
   {
      $arreglo = array();
      $arreglo[0][0] = "id";
      $arreglo[0][1] = $_POST["id"];
      $arreglo[1][0] = "usuario";
      $arreglo[1][1] = $_SESSION["idusuario"];

      echo $this->makeHttpRequest('POST', "reversarNota", $arreglo);
   }
   public function solicitudesdepagoreasignar()
   {
      $arreglo = array();
      $arreglo[0][0] = "id";
      $arreglo[0][1] = $_POST["id"];
      $arreglo[1][0] = "instructivo";
      $arreglo[1][1] = $_POST["instructivo"];
      $arreglo[2][0] = "cliente";
      $arreglo[2][1] = $_POST["cliente"];
      $arreglo[3][0] = "rut_cliente";
      $arreglo[3][1] = $_POST["rut_cliente"];
      $arreglo[4][0] = "booking";
      $arreglo[4][1] = $_POST["booking"];
      $arreglo[5][0] = "usuario";
      $arreglo[5][1] = $_SESSION["idusuario"];

      echo $this->makeHttpRequest('POST', "solicitudesdepagoreasignar", $arreglo);
   }
}

foreach ($_POST as $campo => $valor) {

   $items = new AjaxSolicitudesdepago();
   if (method_exists(AjaxSolicitudesdepago::class, $campo)) {
      $items->$campo();
   }
}
