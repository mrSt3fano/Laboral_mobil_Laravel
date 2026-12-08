<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Ubicacion extends Model
{
    protected $table = 'ubicacion';

    protected $fillable = [
        'distrito',
        'departamento'
    ];

    //relacion 1:1 con usuario
    public function usuarios(): HasOne
    {
        return $this->hasOne(User::class, 'id_ubicacion','id');
    }
}
