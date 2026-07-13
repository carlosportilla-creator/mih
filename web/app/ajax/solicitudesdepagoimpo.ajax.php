<?php

session_start();
require_once "../Controllers/guzzlecontroladorajax.php";
require_once "../Traits/HttpRequestHandlerTrait.php";

class AjaxSolicitudesdepagoimpo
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

      echo $this->makeHttpRequest('POST', "solicitudesdepagoimpoact", $arreglo);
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

      echo $this->makeHttpRequest('POST', "solicitudesdepagoimponota", $arreglo);
   }

   public function obtsolicitudesdepago()
   {
      echo $this->makeHttpRequest('GET', "obtsolicitudesdepagoimpoproc");
   }

   public function obtsolicitudesdepagopanel()
   {
      echo $this->makeHttpRequest('GET', "obtsolicitudesdepagoimpo");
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

      echo $this->makeHttpRequest('POST', "solicitadesadjuntoimpo", $arreglo);
   }

   public function obtAdjuntos()
   {
      echo $this->makeHttpRequest('GET', "solicitudesadjuntosimpo/" . $_POST["id"]);
   }

   public function eliminarAdjunto()
   {
      $arreglo = array();
      $arreglo[0][0] = "accion";
      $arreglo[0][1] = "delete";
      echo $this->makeHttpRequest('POST', "solicitudesadjuntodeleteimpo/" . $_POST["id"], $arreglo);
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
      echo $this->makeHttpRequest('GET', "solicituddetallenotaimpo/" . $_POST["id"]);
   }

   public function obtsolicituddetalle()
   {
      echo $this->makeHttpRequest('GET', "solicituddetalleimpo/" . $_POST["id"]);
   }



   public function obtbancosproveedor()
   {
      echo $this->makeHttpRequest('GET', "solicitudesdepagoimpobancosproveedor/" . $_POST["id"]);
   }

   public function obtsolicitidesdetalle()
   {
      echo $this->makeHttpRequest('GET', "solicitidesdetalleimpo/" . $_POST["id"]);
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

      echo $this->makeHttpRequest('POST', "solicitudesdepagoimpotipo", $arreglo);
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

      echo $this->makeHttpRequest('POST', "solicitudesdepagoimpocuenta", $arreglo);
   }

   public function obtinfosolicitudes()
   {

      $arreglo = array();
      $arreglo[0][0] = "instructivo";
      $arreglo[0][1] = $_POST["instructivo"];
      $arreglo[1][0] = "usuario";
      $arreglo[1][1] = $_SESSION["idusuario"];

      echo $this->makeHttpRequest('POST', "solicitudesdepagoimpoinfo", $arreglo);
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

      echo $this->makeHttpRequest('POST', "solicitudesdepagoimpoact", $arreglo);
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

      echo $this->makeHttpRequest('POST', "reversarNotaimpo", $arreglo);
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

      echo $this->makeHttpRequest('POST', "solicitudesdepagoimporeasignar", $arreglo);
   }
}

foreach ($_POST as $campo => $valor) {

   $items = new AjaxSolicitudesdepagoimpo();
   if (method_exists(AjaxSolicitudesdepagoimpo::class, $campo)) {
      $items->$campo();
   }
}
