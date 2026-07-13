<?php

declare(strict_types=1);

namespace App\Helpers;

/**
 * Helper reutilizable para validar esquemas de datos en los controladores modernos.
 * Alineado a normas de ciberseguridad (ISO 27034) para validación estricta de inputs.
 */
class SchemaValidator
{
    /**
     * Valida un arreglo de datos contra una definición de esquema.
     * 
     * @param array<string, mixed> $data Datos a validar (generalmente obtenidos de getParsedBody())
     * @param array<string, array<int, string>> $schema Reglas de validación, ej: ['nombre' => ['required', 'string']]
     * @return array<string, array<int, string>>|null Retorna un arreglo asociativo con los errores de validación, o null si todo es válido.
     * @api
     */
    public static function validate(array $data, array $schema): ?array
    {
        $errors = [];

        foreach ($schema as $field => $rules) {
            $value = $data[$field] ?? null;

            foreach ($rules as $rule) {
                if ($rule === 'required') {
                    if ($value === null || $value === '') {
                        $errors[$field][] = "El campo {$field} es obligatorio.";
                    }
                } elseif ($value !== null && $value !== '') {
                    switch ($rule) {
                        case 'string':
                            if (!is_string($value)) {
                                $errors[$field][] = "El campo {$field} debe ser una cadena de texto.";
                            }
                            break;
                        case 'int':
                            // Validación estricta usando === false previene el bug del string "0" (evaluación débil)
                            if (filter_var($value, FILTER_VALIDATE_INT) === false && !is_int($value)) {
                                $errors[$field][] = "El campo {$field} debe ser un número entero.";
                            }
                            break;
                        case 'float':
                            if (filter_var($value, FILTER_VALIDATE_FLOAT) === false && !is_float($value) && !is_numeric($value)) {
                                $errors[$field][] = "El campo {$field} debe ser un número decimal o numérico.";
                            }
                            break;
                        case 'email':
                            if (filter_var($value, FILTER_VALIDATE_EMAIL) === false) {
                                $errors[$field][] = "El campo {$field} debe ser un correo electrónico válido.";
                            }
                            break;
                    }
                }
            }
        }

        return empty($errors) ? null : $errors;
    }
}
