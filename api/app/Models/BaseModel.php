<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model as EloquentModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Clase Base para los modelos del sistema que utilizan Eloquent ORM.
 * Hereda todas las funcionalidades de Illuminate\Database\Eloquent\Model.
 * @mixin \Illuminate\Database\Eloquent\Builder
 * @property int $estado
 */
abstract class BaseModel extends EloquentModel
{
    /**
     * El sistema legacy por defecto no utiliza las columnas created_at y updated_at.
     */
    public $timestamps = false;

    /**
     * Blindaje: Sobreescribimos el método delete para asegurar que
     * NUNCA se realice una eliminación física (Hard Delete).
     *
     * @return bool
     */
    public function delete()
    {
        // Forzamos el borrado lógico seteando estado a 0
        $this->estado = 0;
        return $this->save();
    }

    /**
     * Global Scope: Por defecto, todas las consultas filtrarán solo registros activos (estado > 0).
     */
    protected static function booted()
    {
        static::addGlobalScope('active', function (\Illuminate\Database\Eloquent\Builder $builder) {
            $builder->where('estado', '>', 0);
        });
    }

    /**
     * Método para incluir registros "borrados" (estado = 0) en la consulta.
     * Simula el comportamiento de withTrashed() de Laravel.
     */
    public static function withInactive(): \Illuminate\Database\Eloquent\Builder
    {
        return static::withoutGlobalScope('active');
    }

    /**
     * Relación transversal con el usuario creador/editor.
     *
     * @return BelongsTo
     */
    public function usuarioRel(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'usuario', 'id');
    }
}
