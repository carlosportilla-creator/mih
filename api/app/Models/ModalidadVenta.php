<?php
declare(strict_types=1);

namespace App\Models;

class ModalidadVenta extends BaseModel
{
    /**
     * @var string
     */
    protected $table = 'modalidadventa';

    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'nombre',
        'codigo',
        'usuario',
        'estado'
    ];
}
