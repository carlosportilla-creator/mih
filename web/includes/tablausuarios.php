<?php
$curl = curl_init();

curl_setopt_array($curl, array(
  CURLOPT_URL => $_SESSION["rapi"] . '/usuarios',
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

foreach ($array as $value) {

  if ($auxDspBorrar == "1") {
    $detDepBorrar = '<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnEliUsuario(' . $value["id"] . ')">
        <i data-feather="trash-2"></i></button>';
  } else {
    $detDepBorrar = '';
  }

  if ($auxDspLeer == "1") {
    $detDepLeer = ' <button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnVerUsuario(' . $value["id"] . ')">
                    <i data-feather="clipboard"></i></button>';
  } else {
    $detDepLeer = '';
  }
  if ($auxDspActualizar == "1") {
    $detDepActualizar = '<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnActUsuario(' . $value["id"] . ')">
                <i data-feather="edit"></i></button>';
    $detDepLeer = "";
  } else {
    $detDepActualizar = '';
  }



  echo '<tr class="text-truncate">';
  echo '<td>' . $value["id"] . '</td>';
  echo '<td>' . $value["nombre"] . '</td>';
  echo '<td><a href="mailto:' . $value["usuario"] . '">' . $value["usuario"] . '</a></td>';
  echo '<td>' . $value["nombrerol"] . '</td>';
  echo '<td>' . $value["fecha"] . '</td>';
  echo '<td>' . $value["fechamodificacion"] . '</td>';
  echo '<td>' . $detDepLeer . $detDepActualizar . $detDepBorrar . '</td>';
  echo '</tr>';
}
