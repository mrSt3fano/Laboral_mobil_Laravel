<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class DetallesTrabajo extends Model
{
    protected $table = 'detalles_trabajo';

    protected $fillable = [
        'trabajo_id',
        'modalidad',
        'jornada',
        'fechaPublicacion'
    ];

    protected $casts = [
        'fechaPublicacion' => 'datetime',
    ];

    public function trabajo(): BelongsTo
    {
        return $this->belongsTo(Trabajo::class,'trabajo_id','id');
    }
}
