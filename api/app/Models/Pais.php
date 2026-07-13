<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @mixin \Illuminate\Database\Eloquent\Builder
 * @property int $id
 * @property string $codigo
 * @property string $nombre
 * @property string $nombrecorto
 * @property string $iso
 * @property int $usuario
 * @property int $estado
 */
class Pais extends BaseModel
{
    /**
     * Tabla base del modelo legacy
     *
     * @var string
     */
    protected $table = 'paises';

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
        'nombrecorto',
        'iso',
        'estado'
    ];
}
