<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class gerente extends Seeder
{
    public function run(): void
    {
        User::create([
            'codigo'            => 'D1',
            'id_ubicacion'      => null,
            'name'              => 'Jose',
            'apellidos'         => 'Sistema',
            'email'             => 'jose@gerencia.com',
            'email_verified_at' => now(),
            'password'          => Hash::make('password123'), // Siempre encriptada
            'rol'               => 1, // Superadmin
            'pdf'               => null,
            'enabled'           => 1,
            'remember_token'    => null,
        ]);
    }
}
