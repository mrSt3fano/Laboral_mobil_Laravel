<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Relations\{
    HasOne, HasMany, BelongsTo, BelongsToMany
};


class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'codigo',
        'apellidos',
        'enabled',
        'id_ubicacion',
        'pdf',
        'fecha_referencia'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'id_ubicacion',
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed'
    ];



/** Relaciones */

    //relacion 1:1 con ubicacion
    public function ubicacion(): BelongsTo
    {
        return $this->belongsTo(Ubicacion::class, 'id_ubicacion','id');
    }

    //relacion 1:N con contacto
    public function contacto(): HasMany
    {
        return $this->hasMany(Contacto::class, 'usuario_id','id');
    }

    //relacion 1:1 con perfil
    public function perfil(): HasOne
    {
        return $this->hasOne(Perfil::class, 'usuario_id','id');
    }

    //relacion 1:N con aplicaciones
    public function aplicaciones(): HasMany
    {
        return $this->hasMany(Aplicacion::class, 'usuario_id');
    }

    //relacion 1:N con trabajo
    public function trabajo():HasMany
    {
        return $this->hasMany(Trabajo::class,'usuario_id','id');
    }


    // public function roles(): BelongsToMany
    // {
    //     return $this->belongsToMany(
    //         Rol::class,
    //         'usuario_rol',
    //         'usuario_id',
    //         'rol_id'
    //     );
    // }


}
