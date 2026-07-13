<?php

$curl = curl_init();

curl_setopt_array($curl, array(
    CURLOPT_URL => $_SESSION["rapi"] . '/puertos',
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
    foreach ($array as $value) {
     
          if ($value["pais"] == "41"){
            echo ' <option value="'.$value["codigo"].'" value2="'.$value["id"].'">'.$value["nombre"].'</option>';
    
          }
                                     
                               }                             


 ?>