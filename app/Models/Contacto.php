<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Contacto extends Model
{
    protected $table = 'contacto';

    protected $fillable = [
        'usuario_id',
        'correo',
        'celular',
        'linkedin'
    ];

    //relacion N:1 con usuario (la migracion hace que se comporte como una relacion 1:1)
    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }
}
