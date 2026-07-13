<?php
$curl = curl_init();
curl_setopt_array($curl, array(
    CURLOPT_URL => $_SESSION["rapi"] . '/clausulasventa',
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPHEADER => array('Authorization: Bearer ' . $_SESSION["token"])
));
$response = curl_exec($curl);
curl_close($curl);
$array = json_decode($response, true);
echo '<option value="0">Seleccione</option>';                         
foreach ($array as $value) {
    $sel = (isset($opcClausula) && $value["id"] == $opcClausula) ? "selected" : "";
    echo '<option value="'.$value["id"].'" '.$sel.'>'.$value["nombre"].' | '.$value["codigo"].'</option>';
}
?>