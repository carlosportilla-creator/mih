<?php
session_start();

require_once "../Controllers/guzzlecontroladorajax.php";
require_once "../Traits/HttpRequestHandlerTrait.php";

class AjaxSoli
{

   use HttpRequestHandlerTrait;
   public function obtsolicitudesdet(){ echo $this->makeHttpRequest('GET', "soliserviciodet/" . $_POST["id"] ); }
   public function obtsolicitudes(){ 
    
     echo $this->makeHttpRequest('GET', "soliservicio/" . $_POST["id"] ); 

   }
   public function obtsolicitudesservicio(){ 
    
     echo $this->makeHttpRequest('GET', "obtsoliservicio/" . $_POST["id"] ); 

   }
  public function nuevosolicitudesservicio(){
                 
                 $arreglo = array();
                 $arreglo[0][0] = "instructivo";
                 $arreglo[0][1] = $_POST["instructivo"];
                 $arreglo[1][0] = "booking";
                 $arreglo[1][1] = $_POST["booking"];
                 $arreglo[2][0] = "ot";
                 $arreglo[2][1] = $_POST["ot"];
                 $arreglo[3][0] = "motonave";
                 $arreglo[3][1] = $_POST["motonave"];
                 $arreglo[4][0] = "cliente";
                 $arreglo[4][1] = $_POST["cliente"];
                 $arreglo[5][0] = "categoria";
                 $arreglo[5][1] = $_POST["categoria"];
                 $arreglo[6][0] = "subcategoria";
                 $arreglo[6][1] = $_POST["subcategoria"];
                 $arreglo[7][0] = "item";
                 $arreglo[7][1] = $_POST["item"];
                 $arreglo[8][0] = "monto";
                 $arreglo[8][1] = $_POST["monto"];
                 $arreglo[9][0] = "notas";
                 $arreglo[9][1] = $_POST["notas"];
                 $arreglo[10][0] = "usuario";
                 $arreglo[10][1] = $_SESSION["idusuario"];
                 $arreglo[11][0] = "idcliente";
                 $arreglo[11][1] = $_POST["idcliente"];
                
                
                echo $this->makeHttpRequest('POST', "soliservicio", $arreglo);
     }

     /**
      * Elimina (soft-delete) un ítem de solicitudes de servicio.
      * Realiza una solicitud DELETE al endpoint /solicitudesservicio/{id}.
      */
     public function eliminarsoliservicio(){
         echo $this->makeHttpRequest('DELETE', "solicitudesservicio/" . $_POST["id"]);
     }

     public function actsolicitudesservicio(){
                 
                 $arreglo = array();
                 $arreglo[0][0] = "instructivo";
                 $arreglo[0][1] = $_POST["instructivo"];
                 $arreglo[1][0] = "categoria";
                 $arreglo[1][1] = $_POST["categoria"];
                 $arreglo[2][0] = "subcategoria";
                 $arreglo[2][1] = $_POST["subcategoria"];
                 $arreglo[3][0] = "item";
                 $arreglo[3][1] = $_POST["item"];
                 $arreglo[4][0] = "monto";
                 $arreglo[4][1] = $_POST["monto"];
                 $arreglo[5][0] = "notas";
                 $arreglo[5][1] = $_POST["notas"];
                 $arreglo[6][0] = "usuario";
                 $arreglo[6][1] = $_SESSION["idusuario"];
                 $arreglo[7][0] = "id";
                 $arreglo[7][1] = $_POST["id"];
               
                
                
                echo $this->makeHttpRequest('POST', "soliservicioupd", $arreglo);
     }

} 

foreach ($_POST as $campo => $valor) {
  $items = new AjaxSoli();
  if (method_exists(AjaxSoli::class, $campo)) {
    $items->$campo();
  }
}
