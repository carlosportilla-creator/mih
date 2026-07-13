<?php
session_start();

require_once "../Controllers/guzzlecontroladorajax.php";
require_once "../Traits/HttpRequestHandlerTrait.php";

class AjaxInstructivoembarque
{

    use HttpRequestHandlerTrait;

    public function obtinstructivosmanifiesto()
    {   
      
        echo $this->makeHttpRequest('GET', "dusmanifiesto/" . $_POST["manifiesto"]);
    }
}

foreach ($_POST as $campo => $valor) {

    $items = new AjaxInstructivoembarque();
    if (method_exists(AjaxInstructivoembarque::class, $campo)) {
        $items->$campo();
    }
}
