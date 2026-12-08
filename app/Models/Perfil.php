<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\{
    BelongsTo, HasMany
};

class Perfil extends Model
{
    protected $table = 'perfil';

    protected $fillable = [
        'usuario_id',
        'carrera',
        'grado',
        'posgrado',
        'fechaPosgrado',
        'universidad',
        'disponibilidad',
        'añosExperienciaGeneral'
    ];

    protected $casts = [
        'fechaPosgrado' => 'date',
        'disponibilidad' => 'boolean',
    ];

    //relacion 1:1 con usuario
    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_id','id');
    }

    //relacion 1:N con historial
    public function historial(): HasMany
    {
        return $this->hasMany(Historial::class, 'perfil_id','id');
    }
}
