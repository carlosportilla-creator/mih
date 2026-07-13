<?php
require_once "ControladorBase.php";
require_once "modelo/tipooperacion.modelo.php";
require_once "Log.php"; 

/**
 * Controlador para la gestión de Tipo de Operación
 *
 * @api
 */
class Tipooperacion extends ControladorBase{

    /**
     * Retorna listado de tipos de operación en formato HTML (Legacy)
     *
     * @return void
     */
     public function indexselect(){
        
         $token = $this->validar_token();
         $antes="Listar Registros INDEX";
         $despues="N/A";
         $tipo = "Tipo Operacion";
         $funcion = "Listar Todo";
         $registroLog = Log::create($token,$tipo, $funcion, $antes, $despues);
         
         $tipo =  ModeloTipooperacion::index("tipooperacion");
         $respuesta='  <option value="0">Seleccione</option>';
         foreach ($tipo as $key => $value) { $respuesta = $respuesta . '<option value="'.$value->codigo.'"  >'.$value->codigo ."-". $value->nombre.'</option>';  }
         echo  $respuesta;
         return;
     }

}
?>