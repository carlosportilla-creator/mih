<?php

$nombreArchivo = $_POST['nombre'];
$archivoTemporal = $_FILES['archivo']['tmp_name'];

$infoArchivo = pathinfo($_FILES['archivo']['name']);
$extension = $infoArchivo['extension'];

$fecha_hora_numerica = date("YmdHis");
$numero_aleatorio = rand(10000, 99999);

$string_final = $fecha_hora_numerica . $numero_aleatorio;

$nuevoNombre = $nombreArchivo . "-". $string_final . '.' . $extension;

$nuevoNombre = str_replace(" ", "-", $nuevoNombre);

$carpeta = "../../solicitudesdepagoimpo/".$_POST['indice'] . "/";

if (!file_exists($carpeta)) { mkdir($carpeta, 0755, true);  }

if (move_uploaded_file($archivoTemporal, $carpeta . $nuevoNombre)) {
       // echo "Archivo subido correctamente.";
    } else {
       // echo "Error al subir el archivo.";
    }

echo $nuevoNombre;