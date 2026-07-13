<?php
$curl = curl_init();
curl_setopt_array($curl, array(
    CURLOPT_URL => $_SESSION["rapi"] . '/proveedores',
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

if (is_array($array) && isset($array["detalle"])) {
    foreach ($array["detalle"] as $value) {
        $sel = (isset($opcProveedor) && $value["id"] == $opcProveedor) ? "selected" : "";
        echo '<option value="' . $value["id"] . '" data-rut="' . $value["rut"] . '" data-correo="' . $value["email"] . '" ' . $sel . '>' . $value["nombre"] . ' | ' . $value["rut"] . '</option>';
    }
}
?>
