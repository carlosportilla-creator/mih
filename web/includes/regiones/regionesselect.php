<?php

// Iniciar cURL
$curl = curl_init();

// Establecer las opciones para cURL
curl_setopt_array($curl, array(
  CURLOPT_URL => $_SESSION["rapi"] . '/regiones',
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

// Inicializar las variables para seleccionar
$auxDspSelect = "";
$auxValorSelect = "0";

// Verificar si la región está definida y asignar a auxValorSelect
if ($el_arreglo['detalle'][0]['region'] > 0) {
  $auxValorSelect = $el_arreglo['detalle'][0]['region'];
}

// Ejecutar cURL
$response = curl_exec($curl);

// Cerrar cURL
curl_close($curl);

// Decodificar respuesta JSON
$array = json_decode($response, true);

// Imprimir la opción por defecto
echo '<option value="0">Seleccione</option>';

// Recorrer el array e imprimir las opciones
foreach ($array as $value) {
  if ($auxValorSelect == $value["codigo"]) {
    echo '<option selected value="' . $value["codigo"] . '">' . $value["nombre"] . '</option>';
  } else {
    echo '<option value="' . $value["codigo"] . '">' . $value["nombre"] . '</option>';
  }
}
