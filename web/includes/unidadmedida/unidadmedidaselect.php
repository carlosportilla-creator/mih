<?php

$curl = curl_init();

curl_setopt_array($curl, array(
    CURLOPT_URL => $_SESSION["rapi"] . '/unidadmedida',
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_ENCODING => '',
    CURLOPT_MAXREDIRS => 10,
    CURLOPT_TIMEOUT => 0,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    CURLOPT_CUSTOMREQUEST => 'GET',
    CURLOPT_HTTPHEADER => array(
      'Authorization: Bearer ' . $_SESSION["token"]
    ),
  ));
  
                               
  $response = curl_exec($curl);
                               
   curl_close($curl);
                            
   $array = json_decode($response, true);
   echo ' <option value="0">Seleccione</option>';  
   
   
   if ($opcCli !=""){
    
    foreach ($array as $value) {
      $seleccionado="";
      if ($value["codigo"]==$opcCli){ 
        $seleccionado="selected";  
      }
      echo ' <option value="'.$value["codigo"].'" '. $seleccionado.'>'.$value["nombre"].' ' . $value["descripcion"] . '</option>';
 
    }    

}else{

  foreach ($array as $value) {
       echo ' <option value="'.$value["codigo"].'">'.$value["nombre"].' ' . $value["descripcion"] . '</option>';
  }     

}                            

                        


 ?>