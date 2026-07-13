<?php

declare(strict_types=1);

namespace App\Models;

/**
 * @mixin \Illuminate\Database\Eloquent\Builder
 * @property int $id
 * @property string $nombre
 * @property int $estado
 */
class TipoAcuerdo extends BaseModel
{
    /**
     * El nombre de la tabla asociada al modelo.
     *
     * @var string
     */
    protected $table = 'tipoacuerdocomercial';

    /**
     * La clave primaria de la tabla.
     *
     * @var string
     */
    protected $primaryKey = 'id';

    /**
     * Los atributos que pueden ser asignados masivamente.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'nombre',
        'estado'
    ];
}
