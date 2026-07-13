<?php

declare(strict_types=1);

namespace App\Models;

class Usuario extends BaseModel
{
    /**
     * Tabla base del modelo legacy
     *
     * @var string
     */
    protected $table = 'usuarios';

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
        'usuario',
        'perfil',
        'estado'
    ];
}
