<?php
$curl = curl_init();
curl_setopt_array($curl, array(
    CURLOPT_URL => $_SESSION["rapi"] . '/puertosembarque/'.$uno,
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
  $array2 = json_decode($response, true);
  if (!is_array($array2)) {
      $array2 = [];
  } else if (count($array2) > 0 && !isset($array2[0])) {
      $array2 = [$array2];
  }

  echo '<option value="0">Seleccione</option>';
  if ($opcSelect>0){
       foreach ($array2 as $value) {
        //  if ($value["manifiesto"]==$maniaux){
                $seleccionado="";
                if ($value["codigo"]==$opcSelect){ $seleccionado="selected";   }
                echo ' <option value="'.$value["codigo"].'" value2="'.$value["id"].'" '.$seleccionado.'>'.$value["nombre"].'</option>';
                $auxcodpuerto = $value["codigo"];
     // }
      }    
  }else{
      foreach ($array2 as $value) {
      //  if ($value["manifiesto"]==$maniaux){
          $seleccionado="selected";
          echo ' <option value="'.$value["codigo"].'" value2="'.$value["id"].'" '.$seleccionado.'>'.$value["nombre"].'</option>';
          $auxcodpuerto = $value["codigo"];
  //   }
      }     
   }
