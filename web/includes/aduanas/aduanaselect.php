<?php

// $curl = curl_init();

// curl_setopt_array($curl, array(
//   CURLOPT_URL => $_SESSION["rapi"] . '/aduanas',
//   CURLOPT_RETURNTRANSFER => true,
//   CURLOPT_ENCODING => '',
//   CURLOPT_MAXREDIRS => 10,
//   CURLOPT_TIMEOUT => 0,
//   CURLOPT_FOLLOWLOCATION => true,
//   CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
//   CURLOPT_CUSTOMREQUEST => 'GET',
//   CURLOPT_HTTPHEADER => array(
//     'Authorization: Bearer ' . $_SESSION["token"]
//   ),
// ));

// $response = curl_exec($curl);
// curl_close($curl);

// $array = json_decode($response, true);
// echo ' <option value="0">Seleccione</option>';

// if ($opcAduana != "") {
//   foreach ($array as $value) {
//     $seleccionado = "";
//     if ($value["codigo"] == $opcAduana) {
//       $seleccionado = "selected";
//     }
//     echo ' <option value="' . $value["codigo"] . '"  ' . $seleccionado . '>' . $value["nombre"] . '</option>';
//   }
// } else {

//   foreach ($array as $value) {
//     echo ' <option value="' . $value["codigo"] . '">' . $value["nombre"] . '</option>';
//   }
// }


$curl = curl_init();
$apiUrl = $_SESSION["rapi"] . '/aduanas';

curl_setopt_array($curl, array(
  CURLOPT_URL => $apiUrl,
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_ENCODING => '',
  CURLOPT_MAXREDIRS => 10,
  CURLOPT_TIMEOUT => 30,
  CURLOPT_FOLLOWLOCATION => true,
  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
  CURLOPT_CUSTOMREQUEST => 'GET',
  CURLOPT_HTTPHEADER => array(
    'Authorization: Bearer ' . $_SESSION["token"]
  ),
));

$response = curl_exec($curl);

if ($response === false) {
  echo 'Error de CURL: ' . curl_error($curl);
  curl_close($curl);
  exit;
}

curl_close($curl);

$array = json_decode($response, true);
echo '<option value="0">Seleccione</option>';

if (is_array($array)) {
  foreach ($array as $value) {
    if ($value['estado'] === 1) {
      $selected = isset($opcAduana) && $value["codigo"] == $opcAduana ? 'selected' : '';
      echo '<option value="' . htmlspecialchars($value["codigo"]) . '" ' . $selected . '>' . htmlspecialchars($value["nombre"]) . '</option>';
    }
  }
} else {
  echo '<option value="0">No hay datos disponibles</option>';
}
