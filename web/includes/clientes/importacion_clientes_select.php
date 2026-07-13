<?php

$curl = curl_init();

curl_setopt_array($curl, array(
    CURLOPT_URL => $_SESSION["rapi"] . '/clientes',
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
   echo ' <option value="">Seleccione</option>';


   if (isset($opcCli) && $opcCli !=""){

    foreach ($array as $value) {
      $seleccionado="";
      if ($value["razon"]==$opcCli || $value["id"] == $opcCli || $value["rut"] == $opcCli){
        $seleccionado="selected";
      }
      $displayName = $value["razon"];
      echo ' <option value="'.$value["id"].'" value-direccion="'.$value["direccion"].'" value-comuna="'.$value["codigocomuna"].'" '.$seleccionado.'>'.$displayName.' | '.$value["rut"].'</option>';

    }

}else{

  foreach ($array as $value) {
      $displayName = $value["razon"];
       echo ' <option value="'.$value["id"].'"  value-direccion="'.$value["direccion"].'" value-comuna="'.$value["codigocomuna"].'" >'.$displayName.' | '.$value["rut"].'</option>';
  }

}

?>
