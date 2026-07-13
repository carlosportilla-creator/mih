<?php

$idcli = (isset($idcliente)) ? (int)$idcliente : -1;

$endpoint = ($idcli > 0) ? '/clientesconsig/' . $idcli : '/consignatarios';

$curl = curl_init();
curl_setopt_array($curl, array(
  CURLOPT_URL => $_SESSION["rapi"] . $endpoint,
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

// Fallback: Si el filtro por cliente no devuelve nada o no es un array, cargar lista completa
if ($idcli > 0 && (empty($array) || !is_array($array))) {
  $curl = curl_init();
  curl_setopt_array($curl, array(
    CURLOPT_URL => $_SESSION["rapi"] . '/consignatarios',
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
}

// Normalizar datos (asegurar campos 'id' y 'nombre')
if (is_array($array)) {
  foreach ($array as &$item) {
    if (isset($item['idconsignatario'])) {
      $item['id'] = $item['idconsignatario'];
    }
    if (isset($item['nombreconsig'])) {
      $item['nombre'] = $item['nombreconsig'];
    }
    // Asegurar que existan como strings para evitar errores de mb_strtoupper
    if (!isset($item['nombre'])) $item['nombre'] = '';
    if (!isset($item['id'])) $item['id'] = 0;
  }
}

// Ordenar alfabéticamente por nombre
if (is_array($array)) {
  usort($array, function ($a, $b) {
    return strcasecmp($a['nombre'] ?? '', $b['nombre'] ?? '');
  });
}

if ($idcli === 0) {
  echo ' <option value="0">Seleccione Exportador primero</option>';
  return;
} else {
  echo ' <option value="0">Seleccione</option>';
}

if ($opcConsig != "") {
  if (is_array($array)) {
    foreach ($array as $value) {
      $seleccionado = "";
      if ($value["nombre"] == $opcConsig) {
        $seleccionado = "selected";
      }
      echo ' <option value="' . $value["id"] . '" ' . $seleccionado . '>' . mb_strtoupper($value["nombre"]) . '</option>';
    }
  }
} else {
  if (is_array($array)) {
    foreach ($array as $value) {
      echo ' <option value="' . $value["id"] . '">' . mb_strtoupper($value["nombre"]) . '</option>';
    }
  }
}
