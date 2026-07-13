<?php
session_start();
require_once "../Controllers/guzzlecontroladorajax.php";
require_once "../Traits/HttpRequestHandlerTrait.php";

class AjaxMemo
{
      use HttpRequestHandlerTrait;

      public function obtmemo()
      {
            //PASO VALORES DE FECHAS POR PARAMETROS POST
            $arreglo[0][0] = "usuario";
            $arreglo[0][1] = $_SESSION["idusuario"];

            echo $this->makeHttpRequest('POST', "memo-create", $arreglo);
      }

      public function obtmemoscreados()
      {
            //PASO VALORES DE FECHAS POR PARAMETROS POST
            $arreglo[0][0] = "usuario";
            $arreglo[0][1] = $_SESSION["idusuario"];

            echo $this->makeHttpRequest('POST', "memo", $arreglo);
      }

      public function obtfacturasmemo()
      {
            //PASO VALORES POST
            $arreglo[0][0] = "id";
            $arreglo[0][1] = $_POST["id"];
            $arreglo[1][0] = "usuario";
            $arreglo[1][1] = $_SESSION["idusuario"];

            echo $this->makeHttpRequest('POST', "obtfacturasmemo", $arreglo);
      }

      public function obtnotasmemo()
      {
            //PASO VALORES POST
            $arreglo[0][0] = "id";
            $arreglo[0][1] = $_POST["id"];
            $arreglo[1][0] = "usuario";
            $arreglo[1][1] = $_SESSION["idusuario"];

            echo $this->makeHttpRequest('POST', "obtnotasmemo", $arreglo);
      }

      public function eliminarfacturasmemo()
      {
            //PASO VALORES POST
            $arreglo[0][0] = "id";
            $arreglo[0][1] = $_POST["id"];
            $arreglo[1][0] = "usuario";
            $arreglo[1][1] = $_SESSION["idusuario"];

            echo $this->makeHttpRequest('POST', "eliminarfacturasmemo", $arreglo);
      }

      public function eliminarnotamemo()
      {
            //PASO VALORES POST
            $arreglo[0][0] = "id";
            $arreglo[0][1] = $_POST["id"];
            $arreglo[1][0] = "usuario";
            $arreglo[1][1] = $_SESSION["idusuario"];

            echo $this->makeHttpRequest('POST', "eliminarnotamemo", $arreglo);
      }

      public function nuevomemo()
      {
            $arreglo[0][0] = "cliente";
            $arreglo[0][1] = $_POST["cliente"];
            $arreglo[1][0] = "usuario";
            $arreglo[1][1] = $_SESSION["idusuario"];

            echo $this->makeHttpRequest('POST', "nuevomemo", $arreglo);
      }

      public function registrarmemofactura()
      {
            $arreglo[0][0] = "id";
            $arreglo[0][1] = $_POST["id"];
            $arreglo[1][0] = "memo";
            $arreglo[1][1] = $_POST["memo"];
            $arreglo[2][0] = "usuario";
            $arreglo[2][1] = $_SESSION["idusuario"];

            echo $this->makeHttpRequest('POST', "registrarmemofactura", $arreglo);
      }

      public function registrarmemonota()
      {
            $arreglo[0][0] = "id";
            $arreglo[0][1] = $_POST["id"];
            $arreglo[1][0] = "memo";
            $arreglo[1][1] = $_POST["memo"];
            $arreglo[2][0] = "usuario";
            $arreglo[2][1] = $_SESSION["idusuario"];

            echo $this->makeHttpRequest('POST', "registrarmemonota", $arreglo);
      }

      public function revertirmemo()
      {
            $arreglo[0][0] = "id";
            $arreglo[0][1] = $_POST["id"];
            $arreglo[1][0] = "usuario";
            $arreglo[1][1] = $_SESSION["idusuario"];

            echo $this->makeHttpRequest('POST', "revertirmemo", $arreglo);
      }

      public function descargar_excel_memo()
      {
            $arreglo[0][0] = "id";
            $arreglo[0][1] = $_POST["id"];

            $binaryContent = $this->makeHttpRequest('POST', "memo-excel", $arreglo);

            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header('Content-Disposition: attachment; filename="Memo_' . $_POST["id"] . '.xlsx"');
            header('Cache-Control: max-age=0');

            if (ob_get_length()) ob_clean();
            
            echo $binaryContent;
            exit;
      }
}

foreach ($_POST as $campo => $valor) {
      $items = new AjaxMemo();
      if (method_exists(AjaxMemo::class, $campo)) {
            $items->$campo();
      }
}
