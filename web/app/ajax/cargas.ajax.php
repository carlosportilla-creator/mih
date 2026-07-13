<?php
session_start();
require_once "../Controllers/guzzlecontroladorajax.php";
require_once "../Traits/HttpRequestHandlerTrait.php";
class AjaxCargas{
    
    use HttpRequestHandlerTrait;

    public function obtftp(){ echo $this->makeHttpRequest('GET', "ftpdsp"); }

     public function cargaEnvio(){  echo $this->makeHttpRequest('GET', "avisostm");  }

     public function obtCargaCab(){echo $this->makeHttpRequest('GET', "ftpdspcab/" . $_POST["id"]); }

     public function obtCargaDet(){echo $this->makeHttpRequest('GET', "ftpdspdet/" . $_POST["id"]); }

     public function obtCargaSag(){echo $this->makeHttpRequest('GET', "ftpdspsag/" . $_POST["id"]); }

     public function obtCargaTot(){echo $this->makeHttpRequest('GET', "ftpdsptot/" . $_POST["id"]); }

     public function actcabproceso(){echo $this->makeHttpRequest('GET', "actcabproceso/" . $_POST["id"]); }

}

foreach ($_POST as $campo => $valor) {

     $items = new AjaxCargas(); 
     if (method_exists(AjaxCargas::class, $campo)) { $items->$campo();  }
}
?>