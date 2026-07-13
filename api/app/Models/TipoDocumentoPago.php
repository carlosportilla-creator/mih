<?php

declare(strict_types=1);

namespace App\Models;

/**
 * @property int $id
 * @property string $codigo
 * @property string $tipo
 * @property int $usuario
 * @property int $estado
 * @property-read \App\Models\Usuario $usuarioRel
 */
class TipoDocumentoPago extends BaseModel
{
    protected $table = 'tipodocumentopago';
    protected $primaryKey = 'id';

    protected $fillable = [
        'codigo',
        'tipo',
        'estado'
    ];
}
