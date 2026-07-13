<?php

declare(strict_types=1);

namespace App\Models;

/**
 * Modelo Eloquent para Forma de Pago (V2)
 *
 * Representa la tabla `formapago` en la base de datos.
 *
 * @property int $id
 * @property string $codigo
 * @property string $nombre
 * @property int $usuario
 * @property int $estado
 *
 * @api V2
 */
class FormaPago extends BaseModel
{
    /**
     * @var string
     */
    protected $table = 'formapago';

    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'codigo',
        'nombre',
        'usuario',
        'estado'
    ];

    /**
     * @var bool
     */
    public $timestamps = false;
}
