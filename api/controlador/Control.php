<?php  
 require_once "ControladorBase.php";
 class Control extends ControladorBase{   
     public function index(){ 

        $control="aaaaaaaaaaaaaaaa";
        echo json_encode($control, true);
        return;
     }
}