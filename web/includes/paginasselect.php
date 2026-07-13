<?php

$curl = curl_init();

 curl_setopt_array($curl, array(
    CURLOPT_URL => 'http://rutas-mih.sistemasruedaweb.com/paginas',
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_ENCODING => '',
    CURLOPT_MAXREDIRS => 10,
    CURLOPT_TIMEOUT => 0,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    CURLOPT_CUSTOMREQUEST => 'GET',
  ));
  
                              
  $response = curl_exec($curl);
                               
   curl_close($curl);
                            
   $array = json_decode($response, true);
                            
    foreach ($array as $value) {
        echo ' <option value="'.$value["id"].'">'.$value["nombre"].'</option>';
                                     
                               }                             


 ?>