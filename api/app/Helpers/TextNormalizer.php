<?php

// namespace App\Helpers;

/**
 * Clase TextNormalizer
 *
 * Proporciona funcionalidad para normalizar texto eliminando caracteres especiales,
 * acentos y símbolos diacríticos, convirtiéndolos a sus equivalentes ASCII básicos.
 *
 * Características:
 * - Utiliza la extensión nativa PHP `intl` (Transliterator) si está disponible para máxima robustez.
 * - Incluye un fallback manual para compatibilidad universal.
 *
 * Esta clase es útil para:
 * - Crear URLs amigables (slugs).
 * - Normalizar nombres de archivos.
 * - Saneamiento de inputs para servicios externos (ej. Aduanas).
 *
 * @package App\Helpers
 * @since 1.1.0 Soporte para intl
 */
class TextNormalizer
{
    /**
     * Normaliza una cadena de texto eliminando caracteres especiales y acentos
     *
     * Convierte caracteres con acentos, diéresis, tildes y otros símbolos diacríticos
     * a sus equivalentes ASCII básicos. Por ejemplo:
     * - 'á' → 'a'
     * - 'ñ' → 'n'
     * - 'ü' → 'u'
     * - 'ç' → 'c'
     *
     * @param string $string La cadena de texto a normalizar
     * @return string La cadena normalizada sin caracteres especiales
     *
     * @example
     * $normalized = TextNormalizer::normalize('Hola señor, ¿cómo está?');
     * // Resultado: "Hola senor, como esta?"
     *
     * @example
     * $normalized = TextNormalizer::normalize('François Müller');
     * // Resultado: "Francois Muller"
     */
    public static function normalize($string)
    {
        // 1. Intentar usar intl para transliteración robusta
        if (extension_loaded('intl') && class_exists('Transliterator')) {
            // NFD descompone caracteres (á -> a + ´)
            // Remove Nonspacing_Mark elimina los acentos
            // NFC vuelve a componer lo que quede (seguridad)
            $transliterator = \Transliterator::create('NFD; [:Nonspacing_Mark:] Remove; NFC');
            if ($transliterator) {
                return $transliterator->transliterate($string);
            }
        }

        // 2. Fallback: mapeo manual de caracteres especiales
        $unwantedArray = [
            // Caracteres especiales mayúsculos
            'Š' => 'S',
            'Ž' => 'Z',
            'À' => 'A',
            'Á' => 'A',
            'Â' => 'A',
            'Ã' => 'A',
            'Ä' => 'A',
            'Å' => 'A',
            'Æ' => 'A',
            'Ç' => 'C',
            'È' => 'E',
            'É' => 'E',
            'Ê' => 'E',
            'Ë' => 'E',
            'Ì' => 'I',
            'Í' => 'I',
            'Î' => 'I',
            'Ï' => 'I',
            'Ñ' => 'N',
            'Ò' => 'O',
            'Ó' => 'O',
            'Ô' => 'O',
            'Õ' => 'O',
            'Ö' => 'O',
            'Ø' => 'O',
            'Ù' => 'U',
            'Ú' => 'U',
            'Û' => 'U',
            'Ü' => 'U',
            'Ý' => 'Y',
            'Þ' => 'B',
            'ß' => 'Ss',

            // Caracteres especiales minúsculos
            'š' => 's',
            'ž' => 'z',
            'à' => 'a',
            'á' => 'a',
            'â' => 'a',
            'ã' => 'a',
            'ä' => 'a',
            'å' => 'a',
            'æ' => 'a',
            'ç' => 'c',
            'è' => 'e',
            'é' => 'e',
            'ê' => 'e',
            'ë' => 'e',
            'ì' => 'i',
            'í' => 'i',
            'î' => 'i',
            'ï' => 'i',
            'ð' => 'o',
            'ñ' => 'n',
            'ò' => 'o',
            'ó' => 'o',
            'ô' => 'o',
            'õ' => 'o',
            'ö' => 'o',
            'ø' => 'o',
            'ù' => 'u',
            'ú' => 'u',
            'û' => 'u',
            'ý' => 'y',
            'þ' => 'b',
            'ÿ' => 'y'
        ];

        return strtr($string, $unwantedArray);
    }

    /**
     * Normaliza una cadena y la convierte en un slug URL-friendly
     *
     * Combina la normalización de caracteres con la conversión a slug:
     * - Elimina caracteres especiales
     * - Convierte espacios a guiones
     * - Convierte a minúsculas
     * - Elimina caracteres no alfanuméricos
     *
     * @param string $string La cadena a convertir en slug
     * @return string El slug normalizado
     *
     * @example
     * $slug = TextNormalizer::toSlug('Hola Mundo! ¿Cómo estás?');
     * // Resultado: "hola-mundo-como-estas"
     */
    public static function toSlug(string $string): string
    {
        // Primero normaliza los caracteres especiales
        $normalized = self::normalize($string);

        // Convierte a minúsculas
        $lowercase = strtolower($normalized);

        // Reemplaza espacios y caracteres especiales con guiones
        $slug = preg_replace('/[^a-z0-9\s-]/', '', $lowercase);

        // Reemplaza espacios múltiples y guiones con un solo guión
        $slug = preg_replace('/[\s-]+/', '-', $slug);

        // Elimina guiones al inicio y final
        return trim($slug, '-');
    }

    /**
     * Normaliza una cadena para uso en nombres de archivos
     *
     * Similar a toSlug() pero mantiene algunos caracteres especiales
     * que son seguros para nombres de archivos
     *
     * @param string $string La cadena a normalizar
     * @return string La cadena normalizada para nombre de archivo
     *
     * @example
     * $filename = TextNormalizer::toFilename('Documento: "Informe Final"');
     * // Resultado: "documento-informe-final"
     */
    public static function toFilename(string $string): string
    {
        // Normaliza caracteres especiales
        $normalized = self::normalize($string);

        // Convierte a minúsculas
        $lowercase = strtolower($normalized);

        // Reemplaza caracteres problemáticos para nombres de archivo
        $filename = preg_replace('/[<>:"\/\\|?*]/', '', $lowercase);

        // Reemplaza barras invertidas restantes
        $filename = str_replace('\\', '', $filename);

        // Reemplaza espacios múltiples con un solo espacio
        $filename = preg_replace('/\s+/', ' ', $filename);

        // Elimina espacios al inicio y final
        $filename = trim($filename);

        // Reemplaza caracteres problemáticos restantes
        $filename = preg_replace('/[&]/', 'y', $filename);

        return $filename;
    }
}
