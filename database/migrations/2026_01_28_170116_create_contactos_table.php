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
        Schema::create('contacto', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('usuario_id')->unique()->nullable();//un contacto para un usuario
            $table->string('correo', 100)->nullable();
            $table->string('celular', 30)->nullable();
            $table->string('linkedin', 100)->nullable();
            $table->timestamps();

            $table->foreign('usuario_id')
                ->references('id')
                ->on('users')
                ->cascadeOnDelete();//para que si se elimina el usuario se eliminen su datos de contactos
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contactos');
    }
};
