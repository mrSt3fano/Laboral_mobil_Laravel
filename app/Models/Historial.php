<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Historial extends Model
{
    protected $table = 'historial';

    protected $fillable = [
        'perfil_id',
        'empresa',
        'cargo',
        'sector',
        'fecha_inicio',
        'fecha_fin',
        'añosExperienciaEspecifica'
    ];

    protected $casts = [
        'fecha_inicio' => 'date',
        'fecha_fin' => 'date',
    ];

    //relacion N:1 con perfil
    public function perfil(): BelongsTo
    {
        return $this->belongsTo(Perfil::class, 'perfil_id','id');
    }
}
