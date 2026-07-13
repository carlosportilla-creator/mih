<?php

require_once __DIR__ . '/../../vendor/autoload.php';
require_once __DIR__ . '/../../config.php';

$openapi = \OpenApi\Generator::scan([
    __DIR__, // Documentación base
    __DIR__ . '/../../controlador', // Controladores
    __DIR__ . '/../../modelo', // Modelos
]);

// Generar documentación en formato JSON
$jsonFile = __DIR__ . '/openapi.json';
file_put_contents($jsonFile, $openapi->toJson());

// Generar documentación en formato YAML
$yamlFile = __DIR__ . '/openapi.yaml';
file_put_contents($yamlFile, $openapi->toYaml());

echo "Documentación generada con éxito!\n";
echo "JSON: $jsonFile\n";
echo "YAML: $yamlFile\n"; 