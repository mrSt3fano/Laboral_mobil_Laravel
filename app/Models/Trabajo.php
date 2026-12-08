<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Trabajo extends Model
{
    protected $table = 'trabajo';

    protected $fillable = [
        'titulo',
        'empresa',
        'descripcion',
        'requisitos',
        'ubicacion',
        'departamento',
        'salario',
        'area',
        'web',
        'numContacto',
        'estado',
        'usuario_id'
    ];

    //relacion 1:1 con detallestrabajo
    public function detalles(): HasOne
    {
        return $this->hasOne(DetallesTrabajo::class,'trabajo_id','id');
    }

    //relacion 1:N con aplicacion
    public function aplicaciones(): HasMany
    {
        return $this->hasMany(Aplicacion::class, 'trabajo_id','id');
    }

    //relacion N:1 con user
    public function usuarios():BelongsTo
    {
        return $this->belongsTo(User::class,'usuario_id','id');
    }
}
