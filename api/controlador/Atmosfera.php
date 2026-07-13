<?php

require_once "ControladorBase.php";
require_once "modelo/atmosfera.modelo.php";
require_once "Log.php";

class Atmosfera extends ControladorBase{

    public function indexselect(){

        $token = $this->validar_token();
        $antes="Listar Registros INDEX";
        $despues="N/A";
        $tipo = "Atmosfera";
        $funcion = "Listar Todo";
        $registroLog = Log::create($token,$tipo, $funcion, $antes, $despues);
    
    
        $bancos =  ModeloAtmosfera::index("tipoatmosfera");
    
        $respuesta='  <option value="0" selected>Seleccione</option>';
    
    
    
          foreach ($bancos as $key => $value) {
    
    
            $respuesta = $respuesta . '<option value="'.$value->id.'"  >'.$value->nombre.'</option>';
    
          }
    
    
    
          echo  $respuesta;
    
    
    
        return;
    
      }
}