<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Trabajo;
use App\Models\DetallesTrabajo;
use App\Models\Aplicacion;
use Illuminate\Support\Facades\Hash;

class gerente extends Seeder
{
    public function run(): void
    {
        // 1. Gerente (Rol 1 - Publicador)
        $gerente = User::forceCreate([
            'codigo'            => 'D1',
            'id_ubicacion'      => null,
            'name'              => 'Jose',
            'apellidos'         => 'Sistema',
            'email'             => 'jose@gerencia.com',
            'email_verified_at' => now(),
            'password'          => Hash::make('password123'),
            'rol'               => 1,
            'pdf'               => null,
            'enabled'           => 1,
            'remember_token'    => null,
        ]);

        // 2. 5 Postulantes (Rol 3)
        $datosPostulantes = [
            ['codigo' => 'P1', 'name' => 'Carlos', 'apellidos' => 'Mendoza Quispe', 'email' => 'carlos.mendoza@correo.com'],
            ['codigo' => 'P2', 'name' => 'Lucia',  'apellidos' => 'Rojas Paredes',  'email' => 'lucia.rojas@correo.com'],
            ['codigo' => 'P3', 'name' => 'Diego',  'apellidos' => 'Vargas Huaman',  'email' => 'diego.vargas@correo.com'],
            ['codigo' => 'P4', 'name' => 'Valeria','apellidos' => 'Torres Salazar', 'email' => 'valeria.torres@correo.com'],
            ['codigo' => 'P5', 'name' => 'Mateo',  'apellidos' => 'Chavez Flores',  'email' => 'mateo.chavez@correo.com'],
        ];

        $postulantes = [];
        foreach ($datosPostulantes as $p) {
            $postulantes[] = User::forceCreate([
                'codigo'            => $p['codigo'],
                'id_ubicacion'      => null,
                'name'              => $p['name'],
                'apellidos'         => $p['apellidos'],
                'email'             => $p['email'],
                'email_verified_at' => now(),
                'password'          => Hash::make('password'),
                'rol'               => 3,
                'pdf'               => null,
                'enabled'           => 1,
                'remember_token'    => null,
            ]);
        }

        // 3. 10 Trabajos + sus DetallesTrabajo
        $datosTrabajos = [
            [
                'titulo' => 'Asesor de Ventas Retail',
                'empresa' => 'Comercial Andina SAC',
                'descripcion' => 'Atención en tienda, cierre de ventas y reposición de mercadería.',
                'requisitos' => 'Experiencia mínima de 6 meses en ventas y disponibilidad inmediata.',
                'ubicacion' => 'Av. Real 450, Huancayo',
                'departamento' => 'Junin',
                'salario' => 1350,
                'area' => 'ventas',
                'web' => 'https://comercialandina.pe',
                'numContacto' => '964112233',
                'modalidad' => 'presencial',
                'jornada' => 'tiempo_completo',
            ],
            [
                'titulo' => 'Ejecutivo de Call Center',
                'empresa' => 'Conecta Peru EIRL',
                'descripcion' => 'Gestión de llamadas entrantes y soporte comercial a clientes.',
                'requisitos' => 'Buena fluidez verbal, manejo de PC nivel usuario.',
                'ubicacion' => 'Av. Javier Prado 1200, San Isidro',
                'departamento' => 'Lima',
                'salario' => 1250,
                'area' => 'callcenter',
                'web' => 'https://conectaperu.pe',
                'numContacto' => '987654321',
                'modalidad' => 'remoto',
                'jornada' => 'medio_tiempo',
            ],
            [
                'titulo' => 'Auxiliar de Almacen',
                'empresa' => 'Logistica Central SAC',
                'descripcion' => 'Recepción, inventario y despacho de pedidos diarios.',
                'requisitos' => 'Secundaria completa, orden y puntualidad.',
                'ubicacion' => 'Jr. Ferrocarril 890, El Tambo',
                'departamento' => 'Junin',
                'salario' => 1400,
                'area' => 'almacen',
                'web' => 'https://logisticacentral.pe',
                'numContacto' => '951223344',
                'modalidad' => 'presencial',
                'jornada' => 'tiempo_completo',
            ],
            [
                'titulo' => 'Asistente Administrativo',
                'empresa' => 'Grupo Inmobiliario Sur',
                'descripcion' => 'Control documentario, facturación y apoyo a gerencia.',
                'requisitos' => 'Egresado de Administración o Contabilidad, Excel intermedio.',
                'ubicacion' => 'Calle Mercaderes 310, Arequipa',
                'departamento' => 'Arequipa',
                'salario' => 1800,
                'area' => 'administracion',
                'web' => 'https://gruposur.pe',
                'numContacto' => '959887766',
                'modalidad' => 'hibrido',
                'jornada' => 'tiempo_completo',
            ],
            [
                'titulo' => 'Operario de Produccion',
                'empresa' => 'Alimentos del Valle SAC',
                'descripcion' => 'Apoyo en línea de envasado, control de calidad y empaque.',
                'requisitos' => 'Disponibilidad para turnos rotativos y carnet de sanidad.',
                'ubicacion' => 'Carretera Central Km 12, Ate',
                'departamento' => 'Lima',
                'salario' => 1500,
                'area' => 'produccion',
                'web' => 'https://alimentosdelvalle.pe',
                'numContacto' => '944556677',
                'modalidad' => 'presencial',
                'jornada' => 'tiempo_completo',
            ],
            [
                'titulo' => 'Recepcionista y Atencion al Cliente',
                'empresa' => 'Clinica Dental Sonrisa',
                'descripcion' => 'Agendamiento de citas, cobros en caja y orientación a pacientes.',
                'requisitos' => 'Trato amable, manejo de WhatsApp Business y Office.',
                'ubicacion' => 'Jr. Puno 540, Huancayo',
                'departamento' => 'Junin',
                'salario' => 1200,
                'area' => 'atencion',
                'web' => 'https://clinicasonrisa.pe',
                'numContacto' => '964998877',
                'modalidad' => 'presencial',
                'jornada' => 'medio_tiempo',
            ],
            [
                'titulo' => 'Vendedor de Campo Corporativo',
                'empresa' => 'Distribuidora Norte SAC',
                'descripcion' => 'Captación de nuevos clientes B2B y seguimiento de cartera.',
                'requisitos' => 'Experiencia mínima de 1 año en ventas de campo.',
                'ubicacion' => 'Av. España 720, Trujillo',
                'departamento' => 'La Libertad',
                'salario' => 2100,
                'area' => 'ventas',
                'web' => 'https://distribuidoranorte.pe',
                'numContacto' => '948112200',
                'modalidad' => 'hibrido',
                'jornada' => 'tiempo_completo',
            ],
            [
                'titulo' => 'Teleoperador de Cobranzas',
                'empresa' => 'Financiera Impulso',
                'descripcion' => 'Seguimiento telefónico de cuotas y acuerdos de pago.',
                'requisitos' => 'Experiencia en cobranzas o call center de 3 meses.',
                'ubicacion' => 'Av. Arequipa 2450, Lince',
                'departamento' => 'Lima',
                'salario' => 1300,
                'area' => 'callcenter',
                'web' => 'https://financieraimpulso.pe',
                'numContacto' => '991234567',
                'modalidad' => 'remoto',
                'jornada' => 'tiempo_completo',
            ],
            [
                'titulo' => 'Encargado de Inventario',
                'empresa' => 'Ferreteria Industrial Cusco',
                'descripcion' => 'Registro de entradas y salidas en sistema, conteo cíclico.',
                'requisitos' => 'Conocimiento de Kardex y Excel básico.',
                'ubicacion' => 'Av. La Cultura 1500, Cusco',
                'departamento' => 'Cusco',
                'salario' => 1650,
                'area' => 'almacen',
                'web' => 'https://ferreteriacusco.pe',
                'numContacto' => '984332211',
                'modalidad' => 'presencial',
                'jornada' => 'tiempo_completo',
            ],
            [
                'titulo' => 'Asistente de Atencion Digital',
                'empresa' => 'Tienda Online Express',
                'descripcion' => 'Respuesta a consultas por redes sociales y seguimiento de envíos.',
                'requisitos' => 'Buena redacción, internet estable y PC propia.',
                'ubicacion' => 'Av. Grau 320, Piura',
                'departamento' => 'Piura',
                'salario' => 1150,
                'area' => 'atencion',
                'web' => 'https://onlineexpress.pe',
                'numContacto' => '969778899',
                'modalidad' => 'remoto',
                'jornada' => 'medio_tiempo',
            ],
        ];

        $trabajos = [];
        foreach ($datosTrabajos as $index => $t) {
            $trabajo = Trabajo::create([
                'usuario_id'   => $gerente->id,
                'titulo'       => $t['titulo'],
                'empresa'      => $t['empresa'],
                'descripcion'  => $t['descripcion'],
                'requisitos'   => $t['requisitos'],
                'ubicacion'    => $t['ubicacion'],
                'departamento' => $t['departamento'],
                'salario'      => $t['salario'],
                'area'         => $t['area'],
                'web'          => $t['web'],
                'numContacto'  => $t['numContacto'],
                'estado'       => 'activo',
            ]);

            DetallesTrabajo::create([
                'trabajo_id'       => $trabajo->id,
                'modalidad'        => $t['modalidad'],
                'jornada'          => $t['jornada'],
                'fechaPublicacion' => now()->subDays(10 - $index),
            ]);

            $trabajos[] = $trabajo;
        }

        // 4. Postulaciones aleatorias (entre 1 y 10 trabajos distintos por postulante)
        $estados = ['postulado', 'aceptado', 'rechazado'];
        $mensajes = [
            'Estoy interesado en el puesto y cuento con disponibilidad inmediata.',
            'Adjunto mi perfil para su evaluación, tengo experiencia en el área.',
            'Me gustaría formar parte de su equipo de trabajo.',
            'Cumplo con los requisitos solicitados para la vacante.',
        ];

        foreach ($postulantes as $postulante) {
            $cantidad = rand(1, count($trabajos));
            $trabajosAleatorios = collect($trabajos)->shuffle()->take($cantidad);

            foreach ($trabajosAleatorios as $trabajo) {
                Aplicacion::create([
                    'usuario_id' => $postulante->id,
                    'trabajo_id' => $trabajo->id,
                    'estado'     => $estados[array_rand($estados)],
                    'mensaje'    => $mensajes[array_rand($mensajes)],
                ]);
            }
        }
    }
}