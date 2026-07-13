<?php
session_start();
require_once "../Controllers/guzzlecontroladorajax.php";
require_once "../Traits/HttpRequestHandlerTrait.php";
class AjaxLiquidacion
{

      use HttpRequestHandlerTrait;

      public function obtliquidacion()
      {
            echo $this->makeHttpRequest('GET', "liquidacion");
      }

      public function obtliquidacionfinal()
      {
            echo $this->makeHttpRequest('GET', "liquidacionfinal");
      }

      public function obtliquidado()
      {
            $queryString = "";
            if (isset($_POST["fecha_inicio"]) && isset($_POST["fecha_fin"])) {
                  $queryString = "?fecha_inicio=" . urlencode($_POST["fecha_inicio"]) . "&fecha_fin=" . urlencode($_POST["fecha_fin"]);
            }
            echo $this->makeHttpRequest('GET', "liquidado" . $queryString);
      }



      public function obtliquidado2()
      {
            $queryString = "";
            if (isset($_POST["fecha_inicio"]) && isset($_POST["fecha_fin"])) {
                  $queryString = "?fecha_inicio=" . urlencode($_POST["fecha_inicio"]) . "&fecha_fin=" . urlencode($_POST["fecha_fin"]);
            }
            echo $this->makeHttpRequest('GET', "liquidado2" . $queryString);
      }

      public function nuevoLiquidado()
      {

            $arreglo[0][0] = "id";
            $arreglo[0][1] = $_POST["id"];
            $arreglo[1][0] = "tipo";
            $arreglo[1][1] = $_POST["tipo"];
            $arreglo[2][0] = "factura";
            $arreglo[2][1] = $_POST["factura"];
            $arreglo[3][0] = "dolar";
            $arreglo[3][1] = $_POST["dolar"];
            $arreglo[4][0] = "usuario";
            $arreglo[4][1] = $_SESSION["idusuario"];
            echo $this->makeHttpRequest('POST', "nuevoliquidado", $arreglo);
      }

      public function nuevoLiquidadoDetalle()
      {

            $arreglo[0][0] = "liquidado";
            $arreglo[0][1] = $_POST["liquidado"];
            $arreglo[1][0] = "item";
            $arreglo[1][1] = $_POST["item"];
            $arreglo[2][0] = "dus";
            $arreglo[2][1] = $_POST["dus"];
            $arreglo[3][0] = "puertoembarque";
            $arreglo[3][1] = $_POST["puertoembarque"];
            $arreglo[4][0] = "referencia";
            $arreglo[4][1] = $_POST["referencia"];
            $arreglo[5][0] = "especie";
            $arreglo[5][1] = $_POST["especie"];
            $arreglo[6][0] = "tarifa";
            $arreglo[6][1] = $_POST["tarifa"];
            $arreglo[7][0] = "cajas";
            $arreglo[7][1] = $_POST["cajas"];
            $arreglo[8][0] = "pallets";
            $arreglo[8][1] = $_POST["pallets"];
            $arreglo[9][0] = "honorario";
            $arreglo[9][1] = isset($_POST["honorario"]) ? $_POST["honorario"] : 0;
            $arreglo[10][0] = "usuario";
            $arreglo[10][1] = $_SESSION["idusuario"];

            echo $this->makeHttpRequest('POST', "nuevoliquidadodetalle", $arreglo);
      }




      public function obthonorario()
      {
            $arreglo[0][0] = "dus";
            $arreglo[0][1] = $_POST["dus"];
            $arreglo[1][0] = "tipocarga";
            $arreglo[1][1] = $_POST["tipocarga"];
            $arreglo[2][0] = "usuario";
            $arreglo[2][1] = $_SESSION["idusuario"];

            echo $this->makeHttpRequest('POST', "obthonorario", $arreglo);
      }
      public function obthonorarioitem()
      {
            $arreglo[0][0] = "dus";
            $arreglo[0][1] = $_POST["dus"];
            $arreglo[1][0] = "puerto";
            $arreglo[1][1] = $_POST["puerto"];
            $arreglo[2][0] = "usuario";
            $arreglo[2][1] = $_SESSION["idusuario"];

            echo $this->makeHttpRequest('POST', "obthonorarioitem", $arreglo);
      }
      //HONORARIOS
      public function obtdetalle()
      {
            $arreglo[0][0] = "liquidacion";
            $arreglo[0][1] = $_POST["liquidacion"];
            $arreglo[1][0] = "usuario";
            $arreglo[1][1] = $_SESSION["idusuario"];

            echo $this->makeHttpRequest('POST', "obtliquidacion", $arreglo);
      }

      public function obtdetalleid()
      {
            $arreglo[0][0] = "liquidacion";
            $arreglo[0][1] = $_POST["liquidacion"];
            $arreglo[1][0] = "usuario";
            $arreglo[1][1] = $_SESSION["idusuario"];

            echo $this->makeHttpRequest('POST', "obtliquidacionid", $arreglo);
      }

      public function obtdetallefinal2()
      {

            $arreglo[0][0] = "liquidacion";
            $arreglo[0][1] = $_POST["liquidacion"];
            $arreglo[1][0] = "usuario";
            $arreglo[1][1] = $_SESSION["idusuario"];

            echo $this->makeHttpRequest('POST', "obtliquidacionfinal", $arreglo);
      }

      public function obtdetalleConsolidado()
      {
            $arreglo[0][0] = "liquidacion";
            $arreglo[0][1] = $_POST["liquidacion"];
            $arreglo[1][0] = "usuario";
            $arreglo[1][1] = $_SESSION["idusuario"];

            echo $this->makeHttpRequest('POST', "obtdetalleconsolidado", $arreglo);
      }

      public function obtliquidacionfinalConsolidado()
      {
            $arreglo[0][0] = "liquidacion";
            $arreglo[0][1] = $_POST["liquidacion"];
            $arreglo[1][0] = "usuario";
            $arreglo[1][1] = $_SESSION["idusuario"];

            echo $this->makeHttpRequest('POST', "obtliquidacionfinalconsolidado", $arreglo);
      }

}


// [DEBUG INJECT]
file_put_contents(__DIR__ . '/debug_post.log', date('Y-m-d H:i:s') . " POST: " . json_encode($_POST) . "\n", FILE_APPEND);

foreach ($_POST as $campo => $valor) {

      $items = new AjaxLiquidacion();
      if (method_exists(AjaxLiquidacion::class, $campo)) {
            $items->$campo();
      }
}
