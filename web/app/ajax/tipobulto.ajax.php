
// DEPRECATED: Reemplazado por Arquitectura V2

session_start();

require_once "../Controllers/guzzlecontroladorajax.php";
require_once "../Traits/HttpRequestHandlerTrait.php";

class AjaxTipobulto
{

   use HttpRequestHandlerTrait;

   public function obttipobulto()
   {

      echo $this->makeHttpRequest('GET', "tipobulto");
   }

   public function obttipobultoselect()
   {

      echo $this->makeHttpRequest('GET', "tipobultoselect");
   }

   public function obtTipobultodet()
   {


      echo $this->makeHttpRequest('GET', "tipobulto/" . $_POST["id"]);
   }

   public function nuevotipobulto()
   {

      $arreglo = array();
      $arreglo[0][0] = "nombre";
      $arreglo[0][1] = $_POST["nombre"];
      $arreglo[1][0] = "codigo";
      $arreglo[1][1] = $_POST["codigo"];
      $arreglo[2][0] = "usuario";
      $arreglo[2][1] = $_SESSION["idusuario"];


      echo $this->makeHttpRequest('POST', "tipobulto", $arreglo);
   }


   public function actTipobulto()
   {

      $arreglo[0][0] = "nombre";
      $arreglo[0][1] = $_POST["nombre"];
      $arreglo[1][0] = "codigo";
      $arreglo[1][1] = $_POST["codigo"];
      $arreglo[2][0] = "estado";
      $arreglo[2][1] = $_POST["estado"];
      $arreglo[3][0] = "id";
      $arreglo[3][1] = $_POST["id"];
      $arreglo[4][0] = "usuario";
      $arreglo[4][1] = $_SESSION["idusuario"];

      echo $this->makeHttpRequest('POST', "tipobultoupdate", $arreglo);
   }

   public function eliminartipobulto()
   {

      echo $this->makeHttpRequest('DELETE', "tipobulto/" . $_POST["id"]);
   }
}

foreach ($_POST as $campo => $valor) {

   $items = new AjaxTipobulto();
   if (method_exists(AjaxTipobulto::class, $campo)) {
      $items->$campo();
   }
}
