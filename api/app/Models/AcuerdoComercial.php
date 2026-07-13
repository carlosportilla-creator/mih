<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $tipoacuerdo
 * @property int $pais
 * @property string $sigla
 * @property string $nombre
 * @property string $codigo
 * @property int $estado
 */
class AcuerdoComercial extends BaseModel
{
    /**
     * Tabla base del modelo legacy
     *
     * @var string
     */
    protected $table = 'acuerdoscomerciales';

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
        'tipoacuerdo',
        'pais',
        'sigla',
        'nombre',
        'codigo',
        'estado'
    ];

    /**
     * Relación 1 a Muchos, con País
     * 
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function paisRel(): BelongsTo
    {
        return $this->belongsTo(Pais::class, 'pais', 'id');
    }

    /**
     * Relación 1 a Muchos, con Tipo de Acuerdo
     * 
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function tipoAcuerdoRel(): BelongsTo
    {
        return $this->belongsTo(TipoAcuerdo::class, 'tipoacuerdo', 'id');
    }
}
