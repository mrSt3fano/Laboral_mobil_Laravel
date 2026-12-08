<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Aplicacion extends Model
{
    protected $table = 'aplicacion';

    protected $fillable = [
        'usuario_id',
        'trabajo_id',
        'estado',
        'mensaje'
    ];

    //relacion N:1 con user
    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_id','id');
    }

    //relacion N:1 con trabajoo
    public function trabajo(): BelongsTo
    {
        return $this->belongsTo(Trabajo::class, 'trabajo_id','id');
    }
}
