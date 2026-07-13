<?php

$curl = curl_init();

curl_setopt_array($curl, array(
    CURLOPT_URL => $_SESSION["rapi"] . '/provincias',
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
/*
    foreach ($array as $value) {
        echo ' <option value="'.$value["id"].'">'.$value["nombre"].'</option>';

                               }

*/
     if ($opcSelect>0){
                           echo ' <option value="0">Seleccione</option>'; 
                                                   
                                foreach ($array as $value) {
                                      $seleccionado="";
                                      if ($value["id"]==$opcSelect){ 
                                        $seleccionado="selected";  
                                       }
                                      echo ' <option value="'.$value["id"].'" '.$seleccionado.'>'.$value["nombre"].'</option>';
                                     
                                }                             
                      
                         }else{
                               echo ' <option value="0">Seleccione</option>';                       
                               foreach ($array as $value) {
                                  echo ' <option value="'.$value["id"].'">'.$value["nombre"].'</option>';
                               }                             
                      
                      
                         }                             
