<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('trabajo', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('usuario_id')->nullable();
            $table->string('titulo', 50)->nullable();
            $table->string('empresa')->nullable();
            $table->text('descripcion')->nullable();
            $table->text('requisitos')->nullable();
            $table->string('ubicacion', 80)->nullable();
            $table->enum('departamento', ['Amazonas', 'Ancash', 'Apurimac', 'Arequipa', 'Ayacucho', 'Cajamarca', 'Callao', 'Cusco', 'Huancavelica', 'Huanuco', 'Ica', 'Junin', 'La Libertad', 'Lambayeque', 'Lima', 'Loreto', 'Madre de Dios', 'Moquegua', 'Pasco', 'Piura', 'Puno', 'San Martin', 'Tacna', 'Tumbes', 'Ucayali'])->nullable();
            $table->float('salario')->nullable();
            $table->enum('area', ['ventas', 'callcenter','atencion','almacen','produccion','administracion'])->nullable();
            $table->string('web', 80)->nullable();
            $table->string('numContacto', 20)->nullable();
            $table->enum('estado', ['activo', 'inactivo'])->nullable();

            $table->timestamps();
            $table->foreign('usuario_id')
                ->references('id')
                ->on('users')
                ->cascadeOnDelete();//para que cuando se elimine el usuario publicador
                                    //tambien se eliminen sus ofertas publicadas
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('trabajos');
    }
};
