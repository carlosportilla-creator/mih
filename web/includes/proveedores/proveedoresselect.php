<?php

$curl = curl_init();

curl_setopt_array($curl, array(
    CURLOPT_URL => $_SESSION["rapi"] . '/proveedoresselect',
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

// La API en /proveedores/indexselect devuelve directamente el HTML de los <option>
// Pero debemos gestionar si hay una opción preseleccionada. Como la API la devuelve plana,
// podemos usar JS para seleccionar, o simplemente imprimir el HTML y listo.
echo $response;
?>
