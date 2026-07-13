<?php

declare(strict_types=1);

namespace App\Models;

/**
 * Modelo/Controlador class
 *
 * @mixin \Illuminate\Database\Eloquent\Builder
 * @property int $id
 * @property string $codigo
 * @property string $nombre
 * @property int $usuario
 * @property int $estado
 */
class Tipocarga extends BaseModel
{
    /**
     * Tabla base del modelo legacy
     *
     * @var string
     */
    protected $table = 'tipocarga';

    /**
     * La clave primaria de la tabla.
     *
     * @var string
     */
    protected $primaryKey = 'id';

    /**
     * Los atributos que se pueden asignar de manera masiva.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'codigo',
        'nombre',
        'estado'
    ];
}
