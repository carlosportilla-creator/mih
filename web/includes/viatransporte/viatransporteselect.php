<?php

$curl = curl_init();

curl_setopt_array($curl, array(
    CURLOPT_URL => $_SESSION["rapi"] . '/viatransporte',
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

if (is_array($array)) {
    foreach ($array as $value) {
        if ($value["estado"] == 1) {
            // Formatear a 2 dígitos para coincidir con la convención del frontend (ej: 01, 04, 07)
            $formatted_value = sprintf("%02d", $value["codigo"]);
            
            // Si la vista de edición o lectura define el arreglo de datos, verificar cuál está seleccionado
            $selected = "";
            if (isset($el_arreglo[0]["tipoviaje"]) && $el_arreglo[0]["tipoviaje"] == $value["codigo"]) {
                $selected = "selected";
            }

            echo '<option value="' . $formatted_value . '" ' . $selected . '>' . mb_strtoupper($value["nombre"]) . '</option>';
        }
    }
}
?>