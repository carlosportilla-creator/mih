<?php 
 session_start();
 require_once "../Controllers/guzzlecontroladorajax.php";
 require_once "../Traits/HttpRequestHandlerTrait.php";
 class AjaxAgentes  
 {
     use HttpRequestHandlerTrait;

     public function obtagentes(){ echo $this->makeHttpRequest('GET', "agentes");}

     public function obtagenteselect(){ echo $this->makeHttpRequest('GET', "agentesselect"); }

     public function obtAgente(){ echo $this->makeHttpRequest('GET', "agentes/" . $_POST["id"]);}

     public function obtcodigosagentedetalle(){ echo $this->makeHttpRequest('GET', "agentescodigosdetalle/" . $_POST["id"]);}

     public function obtprecioagente(){ echo $this->makeHttpRequest('GET', "agentesprecio/" . $_POST["id"]);}

     public function actAgentes(){

            $arreglo[0][0] = "razonsocial";
            $arreglo[0][1] = $_POST["razonsocial"];
            $arreglo[1][0] = "rut";
            $arreglo[1][1] = $_POST["rut"];
            $arreglo[2][0] = "direccion";
            $arreglo[2][1] = $_POST["direccion"];
            $arreglo[3][0] = "fono1";
            $arreglo[3][1] = $_POST["fono1"];
            $arreglo[4][0] = "correo";
            $arreglo[4][1] = $_POST["correo"];
            $arreglo[5][0] = "region";
            $arreglo[5][1] = $_POST["region"];
            $arreglo[6][0] = "comuna";
            $arreglo[6][1] = $_POST["comuna"];
            $arreglo[7][0] = "id";
            $arreglo[7][1] = $_POST["id"];
            $arreglo[8][0] = "usuario";
            $arreglo[8][1] = $_SESSION["idusuario"];

                
            echo $this->makeHttpRequest('POST', "agentesupdate", $arreglo);
       
     } 
         
     public function actAgentsPass(){
         $arreglo = array();
         $arreglo[0][0] = "id";
         $arreglo[0][1] = $_POST["id"];
         $arreglo[1][0] = "user";
         $arreglo[1][1] = $_POST["user"];
         $arreglo[2][0] = "pass";
         $arreglo[2][1] = $_POST["pass"];
         $arreglo[3][0] = "codigo";
         $arreglo[3][1] = $_POST["codigo"];
         $arreglo[4][0] = "usuario";
         $arreglo[4][1] = $_SESSION["idusuario"];
  
         echo $this->makeHttpRequest('POST', "agentespass/" . $_POST["id"], $arreglo);
     }
         
     public function  nuevoPrecio(){
       
         $arreglo = array();
         $arreglo[0][0] = "tipoespecie";
         $arreglo[0][1] = $_POST["tipoespecie"];
         $arreglo[1][0] = "tipoembarque";
         $arreglo[1][1] = $_POST["tipoembarque"];
         $arreglo[2][0] = "precio";
         $arreglo[2][1] = $_POST["precio"];
         $arreglo[3][0] = "agente";
         $arreglo[3][1] = $_POST["agente"];
         $arreglo[4][0] = "viatransporte";
         $arreglo[4][1] = $_POST["viatransporte"];
         $arreglo[5][0] = "cliente";
         $arreglo[5][1] = $_POST["cliente"];
         $arreglo[6][0] = "tipooperacion";
         $arreglo[6][1] = $_POST["tipooperacion"];
         $arreglo[7][0] = "usuario";
         $arreglo[7][1] = $_SESSION["idusuario"];
  
         echo $this->makeHttpRequest('POST', "agentesprecio", $arreglo);
     }

     public function  nuevoCodigosDespacho(){
       
        $arreglo = array();
        $arreglo[0][0] = "inicio";
        $arreglo[0][1] = $_POST["inicio"];
        $arreglo[1][0] = "fin";
        $arreglo[1][1] = $_POST["fin"];
        $arreglo[2][0] = "fin";
        $arreglo[2][1] = $_POST["fin"];
        $arreglo[3][0] = "total";
        $arreglo[3][1] = $_POST["total"];
        $arreglo[4][0] = "agente";
        $arreglo[4][1] = $_POST["agente"];
        $arreglo[5][0] = "usuario";
        $arreglo[5][1] = $_SESSION["idusuario"];
 
        echo $this->makeHttpRequest('POST', "agentescodigosdespacho", $arreglo);
    }

    public function eliminarprecios(){ echo $this->makeHttpRequest('DELETE', "agenteprecio/" . $_POST["id"]); }

    public function eliminarCodigoDespacho()
    {
        $arreglo = array();
        $arreglo[0][0] = "accion";
        $arreglo[0][1] = "delete";
        echo $this->makeHttpRequest('POST', "agentescodigodespachodelete/" . $_POST["id"], $arreglo);
    }
 }

 foreach ($_POST as $campo => $valor) {
         $items = new AjaxAgentes();
         if (method_exists(AjaxAgentes::class, $campo)) {  $items->$campo(); }
 }
