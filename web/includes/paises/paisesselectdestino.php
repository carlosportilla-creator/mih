<?php

$curl = curl_init();

curl_setopt_array($curl, array(
  CURLOPT_URL => $_SESSION["rapi"] . '/paisesdestino/' . $uno,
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
foreach ($array["detalle"] as $value) {

  $auxopc = "";

  // paisOpc was likely not defined in this scope before, but if it is we keep it
  $paisActual = isset($paisOpc) ? $paisOpc : null;

  if ($value["codigo"] == $paisActual) {
    $auxopc = "selected";
  }

  if (isset($value["estado"]) && $value["estado"] == 1 || $value["codigo"] == $paisActual) {
    echo ' <option value="' . $value["codigo"] . '" ' . $auxopc . '>' . $value["nombre"] . '</option>';
  }
}
