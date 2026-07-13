<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @mixin \Illuminate\Database\Eloquent\Builder
 * @property int $id
 * @property string $codigo
 * @property int $tipo
 * @property int $usuario
 * @property int $estado
 */
class Fleteyseguro extends BaseModel
{
    /**
     * Tabla base del modelo legacy
     */
    protected $table = 'fleteyseguro';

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
        'tipo',
        'estado'
    ];
}
