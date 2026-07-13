<?php

/**
 * Componente para mostrar fechas en español
 * Reutilizable en todas las vistas del sistema
 */

class FechaEspanol
{

    private static $dias = [
        'Monday' => 'Lunes',
        'Tuesday' => 'Martes',
        'Wednesday' => 'Miércoles',
        'Thursday' => 'Jueves',
        'Friday' => 'Viernes',
        'Saturday' => 'Sábado',
        'Sunday' => 'Domingo'
    ];

    private static $meses = [
        'January' => 'enero',
        'February' => 'febrero',
        'March' => 'marzo',
        'April' => 'abril',
        'May' => 'mayo',
        'June' => 'junio',
        'July' => 'julio',
        'August' => 'agosto',
        'September' => 'septiembre',
        'October' => 'octubre',
        'November' => 'noviembre',
        'December' => 'diciembre'
    ];

    /**
     * Obtiene el día de la semana en español
     * @param int $timestamp Timestamp opcional, por defecto usa time()
     * @return string Día de la semana en español
     */
    public static function getDiaSemana($timestamp = null)
    {
        if ($timestamp === null) {
            $timestamp = time();
        }
        $diaIngles = date('l', $timestamp);
        return self::$dias[$diaIngles];
    }

    /**
     * Obtiene el mes en español
     * @param int $timestamp Timestamp opcional, por defecto usa time()
     * @return string Mes en español
     */
    public static function getMes($timestamp = null)
    {
        if ($timestamp === null) {
            $timestamp = time();
        }
        $mesIngles = date('F', $timestamp);
        return self::$meses[$mesIngles];
    }

    /**
     * Obtiene la fecha completa en español
     * @param int $timestamp Timestamp opcional, por defecto usa time()
     * @param string $formato Formato: 'completa', 'corta', 'dia-mes', 'mes-ano'
     * @return string Fecha formateada en español
     */
    public static function getFechaCompleta($timestamp = null, $formato = 'completa')
    {
        if ($timestamp === null) {
            $timestamp = time();
        }

        $dia = date('j', $timestamp);
        $mes = self::getMes($timestamp);
        $ano = date('Y', $timestamp);
        $diaSemana = self::getDiaSemana($timestamp);

        switch ($formato) {
            case 'completa':
                return $diaSemana . ' ' . $dia . ' ' . $mes . ' ' . $ano;
            case 'corta':
                return $dia . ' ' . $mes . ' ' . $ano;
            case 'dia-mes':
                return $diaSemana . ' ' . $dia . ' ' . $mes;
            case 'mes-ano':
                return $mes . ' ' . $ano;
            default:
                return $diaSemana . ' ' . $dia . ' ' . $mes . ' ' . $ano;
        }
    }

    /**
     * Obtiene solo el día de la semana
     * @param int $timestamp Timestamp opcional
     * @return string Día de la semana en español
     */
    public static function soloDia($timestamp = null)
    {
        return self::getDiaSemana($timestamp);
    }

    /**
     * Obtiene solo la fecha (día mes año)
     * @param int $timestamp Timestamp opcional
     * @return string Fecha en español
     */
    public static function soloFecha($timestamp = null)
    {
        if ($timestamp === null) {
            $timestamp = time();
        }
        $dia = date('j', $timestamp);
        $mes = self::getMes($timestamp);
        $ano = date('Y', $timestamp);
        return $dia . ' ' . $mes . ' ' . $ano;
    }

    /**
     * Calcula el tiempo transcurrido de forma legible
     * @param string $datetime Fecha y hora
     * @param bool $full Si true muestra todas las unidades, si false solo la mayor
     * @return string Tiempo transcurrido
     */
    public static function timeElapsed($datetime, $full = false)
    {
        try {
            $now = new DateTime();
            $ago = new DateTime($datetime);
            $diff = $now->diff($ago);

            $diff->w = floor($diff->d / 7);
            $diff->d -= $diff->w * 7;

            $string = array(
                'y' => 'año',
                'm' => 'mes',
                'w' => 'semana',
                'd' => 'día',
                'h' => 'hora',
                'i' => 'minuto',
                's' => 'segundo',
            );
            foreach ($string as $k => &$v) {
                if ($diff->$k) {
                    $v = $diff->$k . ' ' . $v . ($diff->$k > 1 ? 's' : '');
                } else {
                    unset($string[$k]);
                }
            }

            if (!$full) $string = array_slice($string, 0, 1);
            return $string ? 'Hace ' . implode(', ', $string) : 'justo ahora';
        } catch (Exception $e) {
            return "hace un momento";
        }
    }
}

// Funciones de conveniencia para uso rápido
function fechaEspanol($formato = 'completa', $timestamp = null)
{
    return FechaEspanol::getFechaCompleta($timestamp, $formato);
}

function diaEspanol($timestamp = null)
{
    return FechaEspanol::soloDia($timestamp);
}

function fechaSolo($timestamp = null)
{
    return FechaEspanol::soloFecha($timestamp);
}

function timeElapsed($datetime, $full = false)
{
    return FechaEspanol::timeElapsed($datetime, $full);
}

// Solo el día de la semana
// echo diaEspanol(); // "Lunes"

// Solo la fecha (día mes año)
// echo fechaSolo(); // "7 octubre 2024"

// Fecha completa con formato personalizable
// echo fechaEspanol('completa'); // "Lunes 7 octubre 2024"
// echo fechaEspanol('corta');    // "7 octubre 2024"
// echo fechaEspanol('dia-mes');  // "Lunes 7 octubre"
// echo fechaEspanol('mes-ano');  // "octubre 2024"

// Diferentes formatos
// echo FechaEspanol::getFechaCompleta(); // Fecha completa
// echo FechaEspanol::getDiaSemana();     // Solo día
// echo FechaEspanol::getMes();           // Solo mes

// Con timestamp específico
// echo FechaEspanol::getFechaCompleta(strtotime('2024-12-25'));

// En cualquier parte de la vista
// Hoy es: <?php echo fechaEspanol('completa');
