<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @mixin \Illuminate\Database\Eloquent\Builder
 * @property int $id
 * @property string|int $pais
 * @property string $nombre
 * @property string $codigo
 * @property int $usuario
 * @property int $estado
 */
class Puerto extends BaseModel
{
    /**
     * Tabla base del modelo legacy
     */
    protected $table = 'puertos';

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
        'pais',
        'nombre',
        'codigo',
        'usuario',
        'estado'
    ];

    /**
     * Relación con el país del puerto.
     */
    public function paisRel(): BelongsTo
    {
        return $this->belongsTo(Pais::class, 'pais', 'id');
    }

    /**
     * Relación con el usuario autor.
     */
    public function usuarioRel(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'usuario', 'id');
    }
}
