<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @mixin \Illuminate\Database\Eloquent\Builder
 * @property int $id
 * @property string $codigo
 * @property string $nombre
 * @property string $iso
 * @property int $pais
 * @property int $usuario
 * @property int $estado
 */
class Region extends BaseModel
{
    /**
     * Tabla base del modelo legacy
     */
    protected $table = 'regiones';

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
        'nombre',
        'codigo',
        'iso',
        'pais',
        'usuario',
        'estado'
    ];

    /**
     * Relación 1 a Muchos con el modelo Pais
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function paisRel()
    {
        return $this->belongsTo(Pais::class, 'pais');
    }
}
