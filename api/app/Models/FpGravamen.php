<?php

declare(strict_types=1);

namespace App\Models;

/**
 * @mixin \Illuminate\Database\Eloquent\Builder
 * @property int $id
 * @property int $codigo
 * @property string $tipo
 * @property string $sigla
 * @property int $usuario
 * @property int $estado
 */
class FpGravamen extends BaseModel
{
    /**
     * Tabla base del modelo legacy
     */
    protected $table = 'fpgravamenes';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'codigo',
        'tipo',
        'sigla',
        'usuario'
    ];
}
