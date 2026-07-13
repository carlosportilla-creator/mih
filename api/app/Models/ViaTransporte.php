<?php

declare(strict_types=1);

namespace App\Models;

/**
 * @property int $id
 * @property string $codigo
 * @property string $nombre
 * @property int $usuario
 * @property int $estado
 * @property-read \App\Models\Usuario $usuarioRel
 */
class ViaTransporte extends BaseModel
{
    protected $table = 'viatransporte';
    protected $primaryKey = 'id';

    protected $fillable = [
        'codigo',
        'nombre',
        'estado'
    ];
}
